<?php

it('returns a successful response for sitemap.xml', function () {
    $response = $this->get('/sitemap.xml');

    $response->assertStatus(200);
    $response->assertHeader('Content-Type', 'application/xml');
});

it('contains all expected page URLs in sitemap', function () {
    $response = $this->get('/sitemap.xml');

    $content = $response->getContent();

    // Check XML structure
    expect($content)->toContain('<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">');
    expect($content)->toContain('</urlset>');

    // Check all pages are present
    $expectedUrls = [
        '/',
        '/image',
        '/zip',
        '/pdf',
        '/minify',
        '/privacy',
        '/terms',
        '/cookies',
        '/refund',
        '/about',
        '/contact',
    ];

    foreach ($expectedUrls as $url) {
        expect($content)->toContain(config('app.url').$url);
    }

    // Check required sitemap elements
    expect($content)->toContain('<lastmod>');
    expect($content)->toContain('<changefreq>');
    expect($content)->toContain('<priority>');
});

it('uses the correct base URL from app config', function () {
    // Test with a custom APP_URL
    config(['app.url' => 'https://example.com']);

    $response = $this->get('/sitemap.xml');
    $content = $response->getContent();

    expect($content)->toContain('https://example.com/');
    expect($content)->toContain('https://example.com/image');
    expect($content)->toContain('https://example.com/zip');
    expect($content)->toContain('https://example.com/pdf');
    expect($content)->toContain('https://example.com/minify');
    expect($content)->toContain('https://example.com/privacy');
    expect($content)->toContain('https://example.com/terms');
    expect($content)->toContain('https://example.com/contact');
});
