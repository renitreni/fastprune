<?php

namespace App\Http\Middleware;

use App\Services\AgentContentService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Serves a Markdown representation of a public page when an agent asks for
 * one, either with "Accept: text/markdown" or "?format=md". HTML responses
 * advertise the alternate representation with a Link header and Vary: Accept.
 */
class NegotiateMarkdown
{
    public function __construct(private readonly AgentContentService $content) {}

    public function handle(Request $request, Closure $next): Response
    {
        if (! $this->isReadableRequest($request)) {
            return $next($request);
        }

        $slug = $this->content->routeSlug($request->route()?->getName());

        if ($slug !== null && $this->prefersMarkdown($request)) {
            $page = $this->content->page($slug, $request);
            $markdownUrl = (string) $this->content->markdownUrl($request);

            return response($page['markdown'], 200, [
                'Content-Type' => 'text/markdown; charset=UTF-8',
                'Content-Location' => $markdownUrl,
                'Cache-Control' => 'public, max-age=3600',
                'Vary' => 'Accept',
                'Link' => '<'.$markdownUrl.'>; rel="alternate"; type="text/markdown"',
            ]);
        }

        $response = $next($request);

        if ($slug !== null && $response->getStatusCode() === 200) {
            $contentType = strtolower((string) $response->headers->get('Content-Type'));

            if (str_contains($contentType, 'text/html')) {
                $markdownUrl = $this->content->markdownUrl($request);

                if ($markdownUrl !== null) {
                    $response->headers->set(
                        'Vary',
                        $this->appendVary($response->headers->get('Vary'), 'Accept')
                    );

                    $link = '<'.$markdownUrl.'>; rel="alternate"; type="text/markdown"';
                    $existing = $response->headers->get('Link');
                    $response->headers->set('Link', $existing ? $existing.', '.$link : $link);
                }
            }
        }

        return $response;
    }

    private function isReadableRequest(Request $request): bool
    {
        return $request->isMethod('GET') || $request->isMethod('HEAD');
    }

    private function prefersMarkdown(Request $request): bool
    {
        $format = $request->query('format');

        if (is_string($format) && in_array(strtolower($format), ['md', 'markdown'], true)) {
            return true;
        }

        $accept = (string) $request->headers->get('Accept', '');

        foreach (explode(',', $accept) as $part) {
            $segments = explode(';', trim($part));
            $type = strtolower(trim((array_shift($segments) ?? '')));

            if (! in_array($type, ['text/markdown', 'text/x-markdown', 'application/markdown'], true)) {
                continue;
            }

            $quality = 1.0;

            foreach ($segments as $segment) {
                if (preg_match('/^q\s*=\s*([0-9.]+)$/i', trim($segment), $matches) === 1) {
                    $quality = (float) $matches[1];
                }
            }

            if ($quality > 0) {
                return true;
            }
        }

        return false;
    }

    private function appendVary(?string $current, string $value): string
    {
        $items = array_values(array_filter(array_map('trim', explode(',', (string) $current))));
        $lower = array_map('strtolower', $items);

        if (! in_array(strtolower($value), $lower, true)) {
            $items[] = $value;
        }

        return implode(', ', $items);
    }
}
