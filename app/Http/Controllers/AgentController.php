<?php

namespace App\Http\Controllers;

use App\Services\AgentContentService;
use App\Support\SiteUrl;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * Machine-readable discovery resources: sitemap, robots.txt, llms.txt,
 * llms-full.txt, and the Markdown versions of every public page.
 */
class AgentController extends Controller
{
    public function __construct(private readonly AgentContentService $content) {}

    public function sitemap(Request $request): Response
    {
        $baseUrl = SiteUrl::base($request);
        $lastModified = $this->lastModified();

        $pages = [
            ['url' => '/', 'changefreq' => 'daily', 'priority' => '1.0'],
            ['url' => '/image', 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['url' => '/zip', 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['url' => '/pdf', 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['url' => '/minify', 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['url' => '/about', 'changefreq' => 'monthly', 'priority' => '0.6'],
            ['url' => '/contact', 'changefreq' => 'monthly', 'priority' => '0.6'],
            ['url' => '/privacy', 'changefreq' => 'monthly', 'priority' => '0.5'],
            ['url' => '/terms', 'changefreq' => 'monthly', 'priority' => '0.5'],
            ['url' => '/cookies', 'changefreq' => 'monthly', 'priority' => '0.5'],
            ['url' => '/refund', 'changefreq' => 'monthly', 'priority' => '0.5'],
        ];

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";

        foreach ($pages as $page) {
            $loc = $baseUrl.$page['url'];

            $xml .= '  <url>'."\n";
            $xml .= '    <loc>'.htmlspecialchars($loc, ENT_XML1 | ENT_QUOTES, 'UTF-8').'</loc>'."\n";
            $xml .= '    <lastmod>'.$lastModified.'</lastmod>'."\n";
            $xml .= '    <changefreq>'.$page['changefreq'].'</changefreq>'."\n";
            $xml .= '    <priority>'.$page['priority'].'</priority>'."\n";
            $xml .= '  </url>'."\n";
        }

        $xml .= '</urlset>';

        return response($xml, 200)
            ->header('Content-Type', 'application/xml');
    }

    public function robots(Request $request): Response
    {
        $baseUrl = SiteUrl::base($request);

        $content = implode("\n", [
            'User-agent: *',
            'Allow: /',
            '',
            '# Content Signals Policy: https://contentsignals.org/',
            'Content-Signal: '.config('site.content_signal'),
            '',
            '# Machine-readable resources',
            '# llms.txt: '.$baseUrl.'/llms.txt',
            '# MCP Server Card: '.$baseUrl.'/.well-known/mcp/server-card.json',
            '',
            'Sitemap: '.$baseUrl.'/sitemap.xml',
            '',
        ]);

        return response($content, 200)
            ->header('Content-Type', 'text/plain');
    }

    public function llmsTxt(Request $request): Response
    {
        return response($this->content->llmsTxt($request), 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function llmsFullTxt(Request $request): Response
    {
        return response($this->content->llmsFullTxt($request), 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function markdown(Request $request, string $slug = 'home'): Response
    {
        abort_unless(in_array($slug, AgentContentService::PAGES, true), 404);

        $page = $this->content->page($slug, $request);
        $base = SiteUrl::base($request);
        $canonical = $base.($slug === 'home' ? '/' : '/'.$slug);

        return response($page['markdown'], 200, [
            'Content-Type' => 'text/markdown; charset=UTF-8',
            'Content-Location' => $base.$this->content->markdownPath($slug),
            'Cache-Control' => 'public, max-age=3600',
            'Vary' => 'Accept',
            'Link' => '<'.$canonical.'>; rel="canonical", <'.$base.'/llms.txt>; rel="describedby"; type="text/plain"',
        ]);
    }

    private function lastModified(): string
    {
        $configured = config('site.last_modified');

        if (is_string($configured) && $configured !== '') {
            $timestamp = strtotime($configured);

            if ($timestamp !== false) {
                return date(DATE_ATOM, $timestamp);
            }
        }

        return now()->toAtomString();
    }
}
