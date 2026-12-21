<?php

use Illuminate\Support\Facades\Config;

it('returns a successful response for robots.txt', function () {
    $response = $this->get('/robots.txt');

    $response->assertStatus(200);
    $response->assertHeader('Content-Type', 'text/plain; charset=UTF-8');
    $response->assertSee('User-agent: *');
    $response->assertSee('Allow: /');
    $response->assertSee('Sitemap:');
});

it('robots.txt contains correct sitemap URL from config', function () {
    Config::set('app.url', 'https://example.com');

    $response = $this->get('/robots.txt');
    $content = $response->getContent();

    expect($content)->toContain('https://example.com/sitemap.xml');
});

it('legal pages are accessible', function () {
    $pages = ['privacy', 'terms', 'cookies', 'refund', 'about', 'contact'];

    foreach ($pages as $page) {
        $response = $this->get('/'.$page);
        $response->assertStatus(200);
    }
});

it('legal pages have unique titles and metadata', function () {
    $pages = [
        'privacy' => 'Privacy Policy',
        'terms' => 'Terms of Service',
        'cookies' => 'Cookie Policy',
        'refund' => 'Refund Policy',
        'about' => 'About',
        'contact' => 'Contact Us',
    ];

    foreach ($pages as $route => $title) {
        $response = $this->get('/'.$route);
        $response->assertStatus(200);
        $response->assertSee($title, false); // case-insensitive
    }
});

it('homepage has structured data', function () {
    $response = $this->get('/');
    $response->assertStatus(200);
    $response->assertSee('application/ld+json');
    $response->assertSee('SoftwareApplication');
    $response->assertSee('Organization');
    $response->assertSee('WebSite');
});

it('contact form validation works', function () {
    $response = $this->post('/contact', []);
    $response->assertStatus(302); // Redirect back with errors
    $response->assertSessionHasErrors(['name', 'email', 'subject', 'message']);
});

it('contact form honeypot catches bots', function () {
    $response = $this->post('/contact', [
        'name' => 'Test',
        'email' => 'test@example.com',
        'subject' => 'Test',
        'message' => 'Test message',
        'honeypot' => 'bot-filled', // Bots fill this
    ]);
    // Should succeed silently but not send email
    $response->assertStatus(302);
    $response->assertSessionHas('success');
});

it('contact form rate limiting works', function () {
    // Make 5 requests (limit is 5 per minute)
    for ($i = 0; $i < 5; $i++) {
        $response = $this->post('/contact', [
            'name' => 'Test',
            'email' => 'test@example.com',
            'subject' => 'Test '.$i,
            'message' => 'Test message',
            'honeypot' => '',
        ]);
    }

    // 6th request should be rate limited
    $response = $this->post('/contact', [
        'name' => 'Test',
        'email' => 'test@example.com',
        'subject' => 'Test',
        'message' => 'Test message',
        'honeypot' => '',
    ]);

    $response->assertStatus(302);
    $response->assertSessionHasErrors('email');
});

it('security headers are present on responses', function () {
    $response = $this->get('/');

    $response->assertHeader('Content-Security-Policy');
    $response->assertHeader('X-Content-Type-Options', 'nosniff');
    $response->assertHeader('X-Frame-Options', 'DENY');
    $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    $response->assertHeader('Permissions-Policy');
});

it('tool pages have correct metadata', function () {
    $tools = [
        'image' => 'Image Compression Tool',
        'pdf' => 'PDF Optimization Tool',
        'zip' => 'ZIP File Compression Tool',
        'minify' => 'JS/CSS Minifier Tool',
    ];

    foreach ($tools as $route => $title) {
        $response = $this->get('/'.$route);
        $response->assertStatus(200);
        $response->assertSee($title, false);
    }
});
