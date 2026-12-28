<?php

it('publishes a complete organization, website, product, and page graph on the homepage', function () {
    $response = $this->get('/')->assertOk();
    $graph = jsonLdGraph($response->getContent());

    expect($graph)->not->toBeEmpty();

    $organization = jsonLdNode($graph, 'Organization');

    expect($organization)->not->toBeNull()
        ->and($organization['@id'])->toEndWith('/#organization')
        ->and($organization['name'])->toBe(config('site.name'))
        ->and($organization['url'])->toEndWith('/')
        ->and($organization['logo']['url'])->toContain('logo.png')
        ->and($organization['description'])->not->toBeEmpty()
        ->and($organization['email'])->toBe(config('site.contact_email'))
        ->and($organization['sameAs'])->toContain('https://github.com/renitreni/fastprune')
        ->and($organization['contactPoint'][0]['email'])->toBe(config('site.contact_email'));

    $website = jsonLdNode($graph, 'WebSite');
    expect($website)->not->toBeNull()
        ->and($website['publisher']['@id'])->toBe($organization['@id']);

    $application = jsonLdNode($graph, 'SoftwareApplication');
    expect($application)->not->toBeNull()
        ->and($application['applicationCategory'])->toBe('UtilitiesApplication')
        ->and($application['offers']['price'])->toBe('0')
        ->and($application['featureList'])->not->toBeEmpty()
        ->and($application['publisher']['@id'])->toBe($organization['@id']);

    $webPage = jsonLdNode($graph, 'WebPage');
    expect($webPage)->not->toBeNull()
        ->and($webPage['name'])->not->toBeEmpty()
        ->and($webPage['description'])->not->toBeEmpty()
        ->and($webPage['breadcrumb']['@id'])->toEndWith('/#breadcrumb');

    $breadcrumb = jsonLdNode($graph, 'BreadcrumbList');
    expect($breadcrumb)->not->toBeNull()
        ->and($breadcrumb['itemListElement'][0]['name'])->toBe('Home');

    $toolList = jsonLdNode($graph, 'ItemList');
    expect($toolList)->not->toBeNull()
        ->and($toolList['numberOfItems'])->toBe(count(config('site.tools')))
        ->and($toolList['itemListElement'])->toHaveCount(count(config('site.tools')));

    $faq = jsonLdNode($graph, 'FAQPage');
    expect($faq)->not->toBeNull()
        ->and($faq['mainEntity'])->toHaveCount(count(config('site.faq')));

    $types = array_values(array_filter(array_map(
        static fn (array $node): ?string => is_string($node['@type'] ?? null) ? $node['@type'] : null,
        $graph
    )));

    expect($types)->toContain('Organization', 'WebSite', 'WebPage', 'SoftwareApplication', 'BreadcrumbList', 'ItemList', 'FAQPage');
});

it('publishes a valid entity graph and page metadata on every public page', function (string $path) {
    $response = $this->get($path)->assertOk();
    $html = $response->getContent();
    $graph = jsonLdGraph($html);

    expect($graph)->not->toBeEmpty();

    $organization = jsonLdNode($graph, 'Organization');
    $website = jsonLdNode($graph, 'WebSite');
    $webPage = jsonLdNode($graph, 'WebPage') ?? jsonLdNode($graph, 'AboutPage') ?? jsonLdNode($graph, 'ContactPage');
    $breadcrumb = jsonLdNode($graph, 'BreadcrumbList');

    expect($organization)->not->toBeNull()
        ->and($organization['sameAs'])->not->toBeEmpty()
        ->and($website)->not->toBeNull()
        ->and($webPage)->not->toBeNull()
        ->and($breadcrumb)->not->toBeNull();

    expect(preg_match('/<title[^>]*>(.*?)<\/title>/s', $html, $title))->toBe(1);
    expect(trim(strip_tags($title[1])))->not->toBe('');

    expect(preg_match('/<meta name="description" content="([^"]*)"/', $html, $description))->toBe(1);
    expect($description[1])->not->toBe('');

    expect(preg_match('/<link rel="canonical" href="([^"]*)"/', $html, $canonical))->toBe(1);
    expect($canonical[1])->not->toBe('');

    expect(substr_count(strtolower($html), '<h1'))->toBe(1);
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

it('uses the right page type and breadcrumb trail for each section', function (string $path, string $expectedType) {
    $graph = jsonLdGraph($this->get($path)->assertOk()->getContent());

    $page = jsonLdNode($graph, $expectedType);

    expect($page)->not->toBeNull();

    $breadcrumb = jsonLdNode($graph, 'BreadcrumbList');
    expect($breadcrumb)->not->toBeNull();

    if ($path === '/') {
        expect($breadcrumb['itemListElement'])->toHaveCount(1);
    } else {
        expect($breadcrumb['itemListElement'])->toHaveCount(2)
            ->and($breadcrumb['itemListElement'][1]['item'])->toEndWith($path);
    }
})->with([
    ['/', 'WebPage'],
    ['/image', 'WebPage'],
    ['/pdf', 'WebPage'],
    ['/zip', 'WebPage'],
    ['/minify', 'WebPage'],
    ['/about', 'AboutPage'],
    ['/contact', 'ContactPage'],
    ['/privacy', 'WebPage'],
    ['/terms', 'WebPage'],
    ['/cookies', 'WebPage'],
    ['/refund', 'WebPage'],
]);

it('marks up every tool page with the product entity', function (string $path) {
    $graph = jsonLdGraph($this->get($path)->assertOk()->getContent());
    $page = jsonLdNode($graph, 'WebPage');

    expect($page)->not->toBeNull()
        ->and($page['mainEntity']['@id'] ?? null)->toEndWith('/#app');
})->with(['/image', '/pdf', '/zip', '/minify']);

it('links about, contact, privacy, and terms pages from the rendered HTML', function (string $path) {
    $html = $this->get($path)->assertOk()->getContent();

    foreach (['about', 'contact', 'privacy', 'terms'] as $route) {
        expect($html)->toContain('href="'.route($route).'"');
    }
})->with(['/', '/image', '/pdf']);

it('exposes contact details as text and in structured data', function () {
    $html = $this->get('/image')->assertOk()->getContent();

    expect($html)->toContain('mailto:'.config('site.contact_email'));

    $graph = jsonLdGraph($html);
    $organization = jsonLdNode($graph, 'Organization');

    expect($organization['email'])->toBe(config('site.contact_email'));
});
