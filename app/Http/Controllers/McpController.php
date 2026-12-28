<?php

namespace App\Http\Controllers;

use App\Services\AgentToolService;
use App\Services\McpCardService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Throwable;

/**
 * A small, stateless Model Context Protocol endpoint (Streamable HTTP,
 * JSON responses) plus the two server discovery cards.
 */
class McpController extends Controller
{
    /**
     * Versions this endpoint can speak. Newer versions are stateless; the
     * legacy initialize handshake is still supported for older clients.
     */
    private const SUPPORTED_VERSIONS = [
        '2026-07-28',
        '2025-11-25',
        '2025-06-18',
        '2025-03-26',
    ];

    private const DEFAULT_VERSION = '2025-11-25';

    public function __construct(
        private readonly AgentToolService $tools,
        private readonly McpCardService $cards,
    ) {}

    public function serverCard(Request $request): JsonResponse
    {
        return response()->json($this->cards->serverCard($request), 200, $this->cardHeaders());
    }

    public function discoveryCard(Request $request): JsonResponse
    {
        return response()->json($this->cards->discoveryCard($request), 200, $this->cardHeaders());
    }

    public function options(): Response
    {
        return response('', 204)->withHeaders($this->corsHeaders());
    }

    public function handle(Request $request): JsonResponse|Response
    {
        $raw = $request->getContent();

        if (trim($raw) === '') {
            return $this->errorResponse(null, -32700, 'Parse error', 400);
        }

        $payload = json_decode($raw, true);

        if (json_last_error() !== JSON_ERROR_NONE || ! is_array($payload)) {
            return $this->errorResponse(null, -32700, 'Parse error', 400);
        }

        if ($payload !== [] && array_is_list($payload)) {
            $responses = [];

            foreach ($payload as $message) {
                if (! is_array($message)) {
                    $responses[] = $this->errorPayload(null, -32600, 'Invalid Request');

                    continue;
                }

                $response = $this->process($message, $request);

                if ($response !== null) {
                    $responses[] = $response;
                }
            }

            return $responses === []
                ? $this->accepted()
                : $this->jsonResponse($responses);
        }

        $response = $this->process($payload, $request);

        return $response === null ? $this->accepted() : $this->jsonResponse($response);
    }

    /**
     * @param  array<string, mixed>  $message
     * @return array<string, mixed>|null Null for a JSON-RPC notification.
     */
    private function process(array $message, Request $request): ?array
    {
        $hasId = array_key_exists('id', $message) && $message['id'] !== null;
        $id = $message['id'] ?? null;

        if (($message['jsonrpc'] ?? null) !== '2.0' || ! isset($message['method']) || ! is_string($message['method'])) {
            return $hasId ? $this->errorPayload($id, -32600, 'Invalid Request') : null;
        }

        $method = $message['method'];
        $params = is_array($message['params'] ?? null) ? $message['params'] : [];

        if (! $hasId) {
            // Notifications (for example notifications/initialized) need no body.
            return null;
        }

        try {
            return match ($method) {
                'initialize' => $this->successPayload($id, $this->initializeResult($request, $params)),
                'ping' => $this->successPayload($id, (object) []),
                'tools/list' => $this->successPayload($id, [
                    'tools' => $this->tools->definitions(),
                ]),
                'tools/call' => $this->toolsCall($id, $params, $request),
                'resources/list' => $this->successPayload($id, [
                    'resources' => [
                        [
                            'uri' => 'mcp://server-card.json',
                            'name' => 'server-card',
                            'title' => 'Fastprune MCP Server Card',
                            'description' => 'The MCP Server Card for this endpoint.',
                            'mimeType' => 'application/json',
                        ],
                    ],
                ]),
                'resources/templates/list' => $this->successPayload($id, [
                    'resourceTemplates' => [],
                ]),
                'resources/read' => $this->resourcesRead($id, $params, $request),
                default => $this->errorPayload($id, -32601, 'Method not found: '.$method),
            };
        } catch (Throwable $exception) {
            report($exception);

            return $this->errorPayload($id, -32603, 'Internal error');
        }
    }

    /**
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    private function initializeResult(Request $request, array $params): array
    {
        $requested = $params['protocolVersion']
            ?? ($params['_meta']['io.modelcontextprotocol/protocolVersion'] ?? null)
            ?? $request->header('MCP-Protocol-Version');

        $protocol = is_string($requested) && in_array($requested, self::SUPPORTED_VERSIONS, true)
            ? $requested
            : self::DEFAULT_VERSION;

        return [
            'protocolVersion' => $protocol,
            'capabilities' => [
                'tools' => [
                    'listChanged' => false,
                ],
                'resources' => [
                    'subscribe' => false,
                    'listChanged' => false,
                ],
            ],
            'serverInfo' => [
                'name' => 'fastprune',
                'title' => (string) config('site.name'),
                'version' => (string) config('site.version'),
            ],
            'instructions' => 'Read-only tools for Fastprune, a free file compression toolkit. Use get_fastprune_page to read any public page as Markdown, list_fastprune_tools to discover the tools, and get_fastprune_faq for common questions. No authentication is required.',
        ];
    }

    /**
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    private function toolsCall(mixed $id, array $params, Request $request): array
    {
        $name = $params['name'] ?? null;
        $arguments = $params['arguments'] ?? [];

        if (! is_string($name) || $name === '') {
            return $this->errorPayload($id, -32602, 'Invalid params: tool name is required.');
        }

        if (! is_array($arguments)) {
            return $this->errorPayload($id, -32602, 'Invalid params: arguments must be an object.');
        }

        $known = array_column($this->tools->definitions(), 'name');

        if (! in_array($name, $known, true)) {
            return $this->errorPayload($id, -32602, 'Unknown tool: '.$name);
        }

        return $this->successPayload($id, $this->tools->call($name, $arguments, $request));
    }

    /**
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    private function resourcesRead(mixed $id, array $params, Request $request): array
    {
        $uri = $params['uri'] ?? null;

        if ($uri !== 'mcp://server-card.json') {
            return $this->errorPayload($id, -32602, 'Unknown resource: '.(is_string($uri) ? $uri : ''));
        }

        return $this->successPayload($id, [
            'contents' => [
                [
                    'uri' => 'mcp://server-card.json',
                    'mimeType' => 'application/json',
                    'text' => json_encode($this->cards->serverCard($request), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT),
                ],
            ],
        ]);
    }

    /**
     * @param  array<string, mixed>|list<mixed>  $result
     * @return array<string, mixed>
     */
    private function successPayload(mixed $id, array|object $result): array
    {
        return [
            'jsonrpc' => '2.0',
            'id' => $id,
            'result' => $result,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function errorPayload(mixed $id, int $code, string $message): array
    {
        return [
            'jsonrpc' => '2.0',
            'id' => $id,
            'error' => [
                'code' => $code,
                'message' => $message,
            ],
        ];
    }

    private function errorResponse(mixed $id, int $code, string $message, int $status): JsonResponse
    {
        return response()->json($this->errorPayload($id, $code, $message), $status, $this->corsHeaders() + [
            'Cache-Control' => 'no-store',
        ]);
    }

    /**
     * @param  array<string, mixed>|list<mixed>  $payload
     */
    private function jsonResponse(array $payload): JsonResponse
    {
        return response()->json($payload, 200, $this->corsHeaders() + [
            'Cache-Control' => 'no-store',
        ]);
    }

    private function accepted(): Response
    {
        return response('', 202)->withHeaders($this->corsHeaders() + [
            'Cache-Control' => 'no-store',
        ]);
    }

    /**
     * @return array<string, string>
     */
    private function cardHeaders(): array
    {
        return $this->corsHeaders() + [
            'Cache-Control' => 'public, max-age=3600',
        ];
    }

    /**
     * @return array<string, string>
     */
    private function corsHeaders(): array
    {
        return [
            'Access-Control-Allow-Origin' => '*',
            'Access-Control-Allow-Methods' => 'GET, POST, OPTIONS',
            'Access-Control-Allow-Headers' => 'Content-Type, Authorization, MCP-Protocol-Version, Mcp-Session-Id',
        ];
    }
}
