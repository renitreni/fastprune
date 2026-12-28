<?php

namespace App\Services;

use App\Support\SiteUrl;
use Illuminate\Http\Request;

/**
 * Single source of truth for the tools exposed through MCP and WebMCP.
 *
 * The HTTP MCP endpoint and the in-browser WebMCP bridge expose the same
 * read-only capabilities. The browser additionally gets a navigation tool.
 */
class AgentToolService
{
    public function __construct(private readonly AgentContentService $content) {}

    /**
     * Tool definitions for an MCP tools/list response.
     *
     * @return list<array<string, mixed>>
     */
    public function definitions(): array
    {
        return [
            [
                'name' => 'list_fastprune_tools',
                'title' => 'List Fastprune tools',
                'description' => 'List the free Fastprune file tools with their URLs, supported formats, and usage steps. Read-only.',
                'inputSchema' => [
                    'type' => 'object',
                    'properties' => (object) [],
                    'additionalProperties' => false,
                ],
                'annotations' => [
                    'title' => 'List Fastprune tools',
                    'readOnlyHint' => true,
                    'destructiveHint' => false,
                    'idempotentHint' => true,
                    'openWorldHint' => false,
                ],
            ],
            [
                'name' => 'get_fastprune_site_info',
                'title' => 'Get Fastprune site information',
                'description' => 'Return Fastprune site details: description, contact email, limits, legal page URLs, and agent discovery endpoints. Read-only.',
                'inputSchema' => [
                    'type' => 'object',
                    'properties' => (object) [],
                    'additionalProperties' => false,
                ],
                'annotations' => [
                    'title' => 'Get Fastprune site information',
                    'readOnlyHint' => true,
                    'destructiveHint' => false,
                    'idempotentHint' => true,
                    'openWorldHint' => false,
                ],
            ],
            [
                'name' => 'get_fastprune_page',
                'title' => 'Read a Fastprune page as Markdown',
                'description' => 'Return the Markdown representation of a Fastprune page. Use this to read the tools, about, contact, and legal pages without HTML. Read-only.',
                'inputSchema' => [
                    'type' => 'object',
                    'properties' => [
                        'path' => [
                            'type' => 'string',
                            'description' => 'Page path to read, such as "/", "/image", or "/privacy".',
                            'enum' => ['/', '/image', '/pdf', '/zip', '/minify', '/about', '/contact', '/privacy', '/terms', '/cookies', '/refund'],
                        ],
                    ],
                    'required' => ['path'],
                    'additionalProperties' => false,
                ],
                'annotations' => [
                    'title' => 'Read a Fastprune page as Markdown',
                    'readOnlyHint' => true,
                    'destructiveHint' => false,
                    'idempotentHint' => true,
                    'openWorldHint' => false,
                ],
            ],
            [
                'name' => 'get_fastprune_faq',
                'title' => 'Get the Fastprune FAQ',
                'description' => 'Return the frequently asked questions about file limits, retention, pricing, quality, and commercial use. Read-only.',
                'inputSchema' => [
                    'type' => 'object',
                    'properties' => (object) [],
                    'additionalProperties' => false,
                ],
                'annotations' => [
                    'title' => 'Get the Fastprune FAQ',
                    'readOnlyHint' => true,
                    'destructiveHint' => false,
                    'idempotentHint' => true,
                    'openWorldHint' => false,
                ],
            ],
        ];
    }

    /**
     * Execute a tool and shape the result for an MCP tools/call response.
     *
     * @param  array<string, mixed>  $arguments
     * @return array{content: list<array{type: string, text: string}>, isError: bool}
     */
    public function call(string $name, array $arguments = [], ?Request $request = null): array
    {
        $request ??= request();

        $result = match ($name) {
            'list_fastprune_tools' => $this->listTools($request),
            'get_fastprune_site_info' => $this->siteInfo($request),
            'get_fastprune_page' => $this->pageTool($arguments, $request),
            'get_fastprune_faq' => $this->faq(),
            default => null,
        };

        if ($result === null) {
            return $this->text('Unknown Fastprune tool: '.$name, true);
        }

        if (is_string($result)) {
            return $this->text($result);
        }

        if (isset($result['__toolError'])) {
            return $this->text((string) $result['__toolError'], true);
        }

        return $this->text($this->encode($result));
    }

    /**
     * Data embedded in each page for the in-browser WebMCP bridge.
     *
     * @return array<string, mixed>
     */
    public function browserData(?Request $request = null): array
    {
        $request ??= request();
        $base = SiteUrl::base($request);

        $pages = [];

        foreach (AgentContentService::PAGES as $slug) {
            $pages[] = [
                'slug' => $slug,
                'path' => $slug === 'home' ? '/' : '/'.$slug,
                'title' => $this->content->title($slug),
                'markdownUrl' => $base.$this->content->markdownPath($slug),
            ];
        }

        return [
            'name' => (string) config('site.name'),
            'description' => (string) config('site.description'),
            'contactEmail' => (string) config('site.contact_email'),
            'url' => $base.'/',
            'limits' => config('site.limits'),
            'tools' => collect(config('site.tools', []))->map(fn (array $tool): array => [
                'key' => $tool['key'],
                'name' => $tool['name'],
                'url' => $base.$tool['path'],
                'path' => $tool['path'],
                'description' => $tool['description'],
                'formats' => $tool['formats'],
                'howTo' => $tool['how_to'],
            ])->all(),
            'pages' => $pages,
            'faq' => config('site.faq', []),
            'sameAs' => array_values(config('site.same_as', [])),
            'agent' => [
                'llms' => $base.'/llms.txt',
                'llmsFull' => $base.'/llms-full.txt',
                'sitemap' => $base.'/sitemap.xml',
                'mcp' => $base.config('site.mcp_path', '/mcp'),
                'serverCard' => $base.'/.well-known/mcp/server-card.json',
                'card' => $base.'/.well-known/mcp.json',
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function listTools(Request $request): array
    {
        $base = SiteUrl::base($request);

        return [
            'name' => (string) config('site.name'),
            'tools' => collect(config('site.tools', []))->map(fn (array $tool): array => [
                'name' => $tool['name'],
                'path' => $tool['path'],
                'url' => $base.$tool['path'],
                'description' => $tool['description'],
                'formats' => $tool['formats'],
                'howTo' => $tool['how_to'],
                'maxFileMb' => config('site.limits.max_file_mb'),
                'retentionHours' => config('site.limits.retention_hours'),
            ])->all(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function siteInfo(Request $request): array
    {
        $base = SiteUrl::base($request);

        return [
            'name' => (string) config('site.name'),
            'tagline' => (string) config('site.tagline'),
            'description' => (string) config('site.description'),
            'url' => $base.'/',
            'contactEmail' => (string) config('site.contact_email'),
            'sameAs' => array_values(config('site.same_as', [])),
            'limits' => config('site.limits'),
            'pages' => collect(AgentContentService::PAGES)
                ->map(fn (string $slug): array => [
                    'path' => $slug === 'home' ? '/' : '/'.$slug,
                    'url' => $base.($slug === 'home' ? '/' : '/'.$slug),
                    'markdown' => $base.$this->content->markdownPath($slug),
                ])
                ->all(),
            'agent' => [
                'llmsTxt' => $base.'/llms.txt',
                'llmsFullTxt' => $base.'/llms-full.txt',
                'sitemap' => $base.'/sitemap.xml',
                'mcpServerCard' => $base.'/.well-known/mcp/server-card.json',
                'mcpCard' => $base.'/.well-known/mcp.json',
                'mcpEndpoint' => $base.config('site.mcp_path', '/mcp'),
            ],
        ];
    }

    /**
     * @param  array<string, mixed>  $arguments
     * @return array<string, mixed>|string
     */
    private function pageTool(array $arguments, Request $request): array|string
    {
        $path = $arguments['path'] ?? null;

        if (! is_string($path) || trim($path) === '') {
            return ['__toolError' => 'The "path" argument is required. Use one of: /, /image, /pdf, /zip, /minify, /about, /contact, /privacy, /terms, /cookies, /refund.'];
        }

        $normalized = '/'.trim($path, '/');

        if (str_ends_with($normalized, '.md')) {
            $normalized = substr($normalized, 0, -3);
        }

        if ($normalized === '/index' || $normalized === '/home') {
            $normalized = '/';
        }

        $slug = $normalized === '/' ? 'home' : ltrim($normalized, '/');

        if (! in_array($slug, AgentContentService::PAGES, true)) {
            return ['__toolError' => 'Unknown page "'.$path.'". Use one of: /, /image, /pdf, /zip, /minify, /about, /contact, /privacy, /terms, /cookies, /refund.'];
        }

        $page = $this->content->page($slug, $request);

        return [
            'path' => $slug === 'home' ? '/' : '/'.$slug,
            'title' => $page['title'],
            'description' => $page['description'],
            'markdownUrl' => SiteUrl::base($request).$this->content->markdownPath($slug),
            'markdown' => $page['markdown'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function faq(): array
    {
        return [
            'name' => (string) config('site.name'),
            'faq' => collect(config('site.faq', []))
                ->map(fn (array $item): array => [
                    'question' => $item['question'],
                    'answer' => $item['answer'],
                ])
                ->all(),
        ];
    }

    /**
     * @return array{content: list<array{type: string, text: string}>, isError: bool}
     */
    private function text(string $text, bool $isError = false): array
    {
        return [
            'content' => [
                [
                    'type' => 'text',
                    'text' => $text,
                ],
            ],
            'isError' => $isError,
        ];
    }

    private function encode(mixed $data): string
    {
        return json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?: '{}';
    }
}
