<?php

namespace App\Services;

use App\Support\SiteUrl;
use Illuminate\Http\Request;

/**
 * Builds the two discovery cards:
 *
 * - serverCard(): the SEP-1649 card at /.well-known/mcp/server-card.json
 * - discoveryCard(): the newer /.well-known/mcp.json card (SEP-2127 shape)
 *
 * Both point at the same live Streamable HTTP endpoint.
 */
class McpCardService
{
    public function serverCard(?Request $request = null): array
    {
        $request ??= request();
        $base = SiteUrl::base($request);
        $endpoint = $base.config('site.mcp_path', '/mcp');

        return [
            '$schema' => 'https://static.modelcontextprotocol.io/schemas/mcp-server-card/v1.json',
            'version' => '1.0',
            'protocolVersion' => '2025-06-18',
            'name' => 'fastprune',
            'serverInfo' => [
                'name' => 'fastprune',
                'title' => (string) config('site.name'),
                'version' => (string) config('site.version'),
            ],
            'description' => (string) config('site.description'),
            'homepage' => $base.'/',
            'documentationUrl' => $base.'/llms.txt',
            'endpoint' => $endpoint,
            'transport' => [
                'type' => 'streamable-http',
                'endpoint' => config('site.mcp_path', '/mcp'),
                'url' => $endpoint,
            ],
            'remotes' => [
                [
                    'type' => 'streamable-http',
                    'url' => $endpoint,
                ],
            ],
            'capabilities' => [
                'tools' => [
                    'listChanged' => false,
                ],
                'resources' => [
                    'subscribe' => false,
                    'listChanged' => false,
                ],
            ],
            'authentication' => [
                'required' => false,
                'schemes' => [],
            ],
            'instructions' => 'Fastprune exposes read-only tools for discovering its free file compression tools and reading every public page as Markdown. No authentication is required.',
            'tools' => 'dynamic',
            'resources' => [
                [
                    'name' => 'server-card',
                    'title' => 'Fastprune MCP Server Card',
                    'uri' => 'mcp://server-card.json',
                    'description' => 'The MCP Server Card for this endpoint.',
                    'mimeType' => 'application/json',
                ],
            ],
        ];
    }

    /**
     * SEP-2127 discovery shape for clients that read /.well-known/mcp.json.
     *
     * @return array<string, mixed>
     */
    public function discoveryCard(?Request $request = null): array
    {
        $request ??= request();
        $endpoint = SiteUrl::base($request).config('site.mcp_path', '/mcp');

        return [
            '$schema' => 'https://static.modelcontextprotocol.io/schemas/2025-10-17/server.schema.json',
            'name' => 'fastprune',
            'description' => (string) config('site.short_description'),
            'version' => (string) config('site.version'),
            'remotes' => [
                [
                    'type' => 'streamable-http',
                    'url' => $endpoint,
                ],
            ],
        ];
    }
}
