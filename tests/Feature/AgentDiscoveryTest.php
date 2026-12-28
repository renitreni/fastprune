<?php

use Illuminate\Support\Facades\Config;

it('serves robots.txt with a sitemap and content signals', function () {
    Config::set('app.url', 'https://example.com');

    $response = $this->get('/robots.txt')->assertOk();

    expect($response->headers->get('Content-Type'))->toContain('text/plain');

    $content = $response->getContent();

    expect($content)
        ->toContain('User-agent: *')
        ->toContain('Allow: /')
        ->toContain('Content-Signal: search=yes, ai-input=yes, ai-train=no')
        ->toContain('Sitemap: https://example.com/sitemap.xml')
        ->not->toContain('your-domain');
});

it('publishes a sitemap listing every public page', function () {
    Config::set('app.url', 'https://example.com');

    $response = $this->get('/sitemap.xml')->assertOk();

    expect($response->headers->get('Content-Type'))->toBe('application/xml');

    $content = $response->getContent();

    expect($content)
        ->toContain('<?xml version="1.0" encoding="UTF-8"?>')
        ->toContain('<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">')
        ->toContain('</urlset>');

    foreach (['/', '/image', '/zip', '/pdf', '/minify', '/about', '/contact', '/privacy', '/terms', '/cookies', '/refund'] as $path) {
        expect($content)->toContain('<loc>https://example.com'.$path.'</loc>');
    }
});

it('serves an llms.txt summary linking the key pages and agent resources', function () {
    Config::set('app.url', 'https://example.com');

    $response = $this->get('/llms.txt')->assertOk();

    expect($response->headers->get('Content-Type'))->toContain('text/plain');

    $content = $response->getContent();

    expect($content)
        ->toContain('# Fastprune')
        ->toContain('> ')
        ->toContain('## Tools')
        ->toContain('[Image Compressor](https://example.com/image)')
        ->toContain('[PDF Optimizer](https://example.com/pdf)')
        ->toContain('[ZIP Compressor](https://example.com/zip)')
        ->toContain('[JS / CSS Minifier](https://example.com/minify)')
        ->toContain('[About Fastprune](https://example.com/about)')
        ->toContain('[Contact](https://example.com/contact)')
        ->toContain('https://example.com/llms-full.txt')
        ->toContain('https://example.com/.well-known/mcp/server-card.json')
        ->toContain('https://example.com/mcp')
        ->toContain('mailto:');
});

it('serves llms-full.txt with the Markdown of every page', function () {
    Config::set('app.url', 'https://example.com');

    $response = $this->get('/llms-full.txt')->assertOk();

    expect($response->headers->get('Content-Type'))->toContain('text/plain');

    $content = $response->getContent();

    expect($content)
        ->toContain('# Fastprune — full documentation')
        ->toContain('# Image Compression Tool')
        ->toContain('# PDF Optimization Tool')
        ->toContain('# ZIP File Compression Tool')
        ->toContain('# JS/CSS Minifier Tool')
        ->toContain('# About Fastprune')
        ->toContain('# Privacy Policy')
        ->toContain('# Terms of Service');
});

it('serves Markdown versions of public pages', function (string $path, string $expected) {
    $response = $this->get($path)->assertOk();

    expect(str_starts_with((string) $response->headers->get('Content-Type'), 'text/markdown'))->toBeTrue();

    $content = $response->getContent();

    expect(str_starts_with($content, '# '))->toBeTrue();
    expect($content)->toContain($expected);
})->with([
    ['/index.md', 'Fastprune'],
    ['/image.md', 'Image Compression Tool'],
    ['/pdf.md', 'PDF Optimization Tool'],
    ['/zip.md', 'ZIP File Compression Tool'],
    ['/minify.md', 'JS/CSS Minifier Tool'],
    ['/about.md', 'About Fastprune'],
    ['/contact.md', 'Contact Us'],
    ['/privacy.md', 'Privacy Policy'],
    ['/terms.md', 'Terms of Service'],
    ['/cookies.md', 'Cookie Policy'],
    ['/refund.md', 'Refund Policy'],
]);

it('advertises the Markdown alternate on HTML responses', function () {
    Config::set('app.url', 'https://example.com');

    $response = $this->get('/about')->assertOk();

    expect($response->headers->get('Content-Type'))->toContain('text/html');
    expect($response->headers->get('Vary'))->toContain('Accept');
    expect($response->headers->get('Link'))->toContain('https://example.com/about.md');
    expect($response->getContent())->toContain('rel="alternate" type="text/markdown"');
});

it('negotiates Markdown from the Accept header and the format query', function () {
    Config::set('app.url', 'https://example.com');

    $response = $this->get('/about', ['Accept' => 'text/markdown, text/html;q=0.8'])->assertOk();

    expect(str_starts_with((string) $response->headers->get('Content-Type'), 'text/markdown'))->toBeTrue();
    expect($response->getContent())->toContain('# About Fastprune');

    $queryResponse = $this->get('/image?format=md')->assertOk();

    expect(str_starts_with((string) $queryResponse->headers->get('Content-Type'), 'text/markdown'))->toBeTrue();
    expect($queryResponse->getContent())->toContain('# Image Compression Tool');
});

it('does not serve Markdown when the agent rejects it', function () {
    $response = $this->get('/about', ['Accept' => 'text/markdown;q=0, text/html'])->assertOk();

    expect($response->headers->get('Content-Type'))->toContain('text/html');
});

it('returns Markdown for every public page when an agent asks for it', function (string $path) {
    $response = $this->get($path, ['Accept' => 'text/markdown'])->assertOk();

    expect(str_starts_with((string) $response->headers->get('Content-Type'), 'text/markdown'))->toBeTrue();
    expect($response->getContent())->toContain('# ');
})->with([
    '/',
    '/image',
    '/pdf',
    '/zip',
    '/minify',
    '/about',
    '/contact',
    '/privacy',
    '/terms',
    '/cookies',
    '/refund',
]);

it('does not expose a placeholder robots.txt in the public directory', function () {
    expect(file_exists(public_path('robots.txt')))->toBeFalse();
});
