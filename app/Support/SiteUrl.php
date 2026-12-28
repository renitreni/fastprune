<?php

namespace App\Support;

use Illuminate\Http\Request;

final class SiteUrl
{
    /**
     * Resolve the public base URL for the current request.
     *
     * A real APP_URL (for example https://fastprune.com) always wins so that
     * generated sitemaps, llms.txt links, and MCP cards stay canonical even
     * when the app is reached through an internal hostname or proxy. Local
     * defaults fall back to the request host, which keeps development and
     * preview deployments self-consistent.
     */
    public static function base(?Request $request = null): string
    {
        $configured = rtrim((string) config('app.url'), '/');
        $host = $configured !== '' ? parse_url($configured, PHP_URL_HOST) : null;

        $isLocal = $host === null || in_array(strtolower((string) $host), [
            'localhost',
            '127.0.0.1',
            '::1',
            '0.0.0.0',
        ], true);

        if (! $isLocal) {
            return $configured;
        }

        $request ??= request();

        return rtrim($request->getSchemeAndHttpHost(), '/');
    }

    public static function path(string $path = '', ?Request $request = null): string
    {
        return self::base($request).'/'.ltrim($path, '/');
    }
}
