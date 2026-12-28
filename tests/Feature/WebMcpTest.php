<?php

it('loads the WebMCP bridge and agent data on every public page', function (string $path) {
    $response = $this->get($path)->assertOk();
    $html = $response->getContent();

    expect($html)->toContain('id="fp-agent-data"')
        ->toContain('navigator.modelContext')
        ->toContain('registerTool');

    expect(preg_match('/<script type="application\/json" id="fp-agent-data">(.*?)<\/script>/s', $html, $matches))->toBe(1);

    $data = json_decode($matches[1], true, 512, JSON_THROW_ON_ERROR);

    expect($data['name'])->toBe('Fastprune')
        ->and($data['contactEmail'])->toBe(config('site.contact_email'))
        ->and($data['tools'])->toHaveCount(4)
        ->and($data['pages'])->toHaveCount(11)
        ->and($data['faq'])->toHaveCount(count(config('site.faq')))
        ->and($data['agent']['mcp'])->toEndWith('/mcp')
        ->and($data['agent']['serverCard'])->toEndWith('/.well-known/mcp/server-card.json')
        ->and($data['agent']['llms'])->toEndWith('/llms.txt');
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

it('ships a WebMCP script that registers tools on page load', function () {
    $path = public_path('js/webmcp.js');

    expect(file_exists($path))->toBeTrue();

    $script = file_get_contents($path);

    expect($script)
        ->toContain('navigator.modelContext')
        ->toContain('registerTool')
        ->toContain('document.modelContext')
        ->toContain('inputSchema')
        ->toContain('execute')
        ->toContain('provideContext')
        ->toContain('open_fastprune_tool')
        ->toContain('get_fastprune_page');
});

it('annotates the contact form for declarative WebMCP agents', function () {
    $contact = file_get_contents(resource_path('js/Pages/Contact.jsx'));

    expect($contact)
        ->toContain('toolname="send_contact_message"')
        ->toContain('tooldescription=');
});

it('embeds the same public tool facts used by the MCP server in the page', function () {
    $html = $this->get('/')->assertOk()->getContent();

    expect(preg_match('/<script type="application\/json" id="fp-agent-data">(.*?)<\/script>/s', $html, $matches))->toBe(1);

    $data = json_decode($matches[1], true, 512, JSON_THROW_ON_ERROR);

    expect($data['limits']['max_file_mb'])->toBe(200)
        ->and($data['limits']['retention_hours'])->toBe(24)
        ->and(collect($data['tools'])->pluck('key')->all())->toBe(['image', 'pdf', 'zip', 'minify'])
        ->and($data['agent']['sitemap'])->toEndWith('/sitemap.xml');
});
