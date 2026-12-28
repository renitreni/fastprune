<?php

it('publishes the SEP-1649 MCP Server Card with endpoint and capabilities', function () {
    $response = $this->get('/.well-known/mcp/server-card.json')->assertOk();

    expect(str_starts_with((string) $response->headers->get('Content-Type'), 'application/json'))->toBeTrue();
    expect($response->headers->get('Access-Control-Allow-Origin'))->toBe('*');
    expect($response->headers->get('Cache-Control'))->toContain('max-age=3600');

    $card = $response->json();

    expect($card['name'])->toBe('fastprune')
        ->and($card['version'])->toBe('1.0')
        ->and($card['protocolVersion'])->toBe('2025-06-18')
        ->and($card['serverInfo']['name'])->toBe('fastprune')
        ->and($card['serverInfo']['version'])->toBe(config('site.version'))
        ->and($card['description'])->not->toBeEmpty()
        ->and($card['endpoint'])->toEndWith('/mcp')
        ->and($card['transport']['type'])->toBe('streamable-http')
        ->and($card['transport']['endpoint'])->toBe('/mcp')
        ->and($card['remotes'][0]['type'])->toBe('streamable-http')
        ->and($card['remotes'][0]['url'])->toEndWith('/mcp')
        ->and($card['capabilities']['tools']['listChanged'])->toBeFalse()
        ->and($card['capabilities']['resources']['subscribe'])->toBeFalse()
        ->and($card['tools'])->toBe('dynamic');
});

it('also publishes the newer well-known MCP discovery card', function () {
    $response = $this->get('/.well-known/mcp.json')->assertOk();

    $card = $response->json();

    expect($card['name'])->toBe('fastprune')
        ->and($card['version'])->toBe(config('site.version'))
        ->and($card['description'])->not->toBeEmpty()
        ->and($card['remotes'][0]['type'])->toBe('streamable-http')
        ->and($card['remotes'][0]['url'])->toEndWith('/mcp');
});

it('completes the MCP initialize handshake', function () {
    $response = $this->postJson('/mcp', [
        'jsonrpc' => '2.0',
        'id' => 1,
        'method' => 'initialize',
        'params' => [
            'protocolVersion' => '2025-06-18',
            'capabilities' => (object) [],
            'clientInfo' => ['name' => 'fastprune-test', 'version' => '1.0.0'],
        ],
    ])->assertOk();

    $response
        ->assertJsonPath('jsonrpc', '2.0')
        ->assertJsonPath('id', 1)
        ->assertJsonPath('result.protocolVersion', '2025-06-18')
        ->assertJsonPath('result.serverInfo.name', 'fastprune')
        ->assertJsonPath('result.serverInfo.version', config('site.version'))
        ->assertJsonPath('result.capabilities.tools.listChanged', false)
        ->assertJsonPath('result.capabilities.resources.subscribe', false);

    expect($response->headers->get('Access-Control-Allow-Origin'))->toBe('*');
});

it('lists the read-only MCP tools with JSON schemas', function () {
    $response = $this->postJson('/mcp', [
        'jsonrpc' => '2.0',
        'id' => 2,
        'method' => 'tools/list',
    ])->assertOk();

    $tools = collect($response->json('result.tools'));

    expect($tools->pluck('name')->all())->toBe([
        'list_fastprune_tools',
        'get_fastprune_site_info',
        'get_fastprune_page',
        'get_fastprune_faq',
    ]);

    foreach ($tools as $tool) {
        expect($tool['description'])->not->toBeEmpty()
            ->and($tool['inputSchema']['type'])->toBe('object');
    }

    $pageTool = $tools->firstWhere('name', 'get_fastprune_page');
    expect($pageTool['inputSchema']['required'])->toContain('path')
        ->and($pageTool['inputSchema']['properties']['path']['enum'])->toContain('/image');
});

it('executes the tool list and Markdown page tools', function () {
    $listResponse = $this->postJson('/mcp', [
        'jsonrpc' => '2.0',
        'id' => 3,
        'method' => 'tools/call',
        'params' => [
            'name' => 'list_fastprune_tools',
            'arguments' => (object) [],
        ],
    ])->assertOk();

    $listResponse->assertJsonPath('result.isError', false);

    $tools = json_decode($listResponse->json('result.content.0.text'), true, 512, JSON_THROW_ON_ERROR);

    expect($tools['tools'])->toHaveCount(4)
        ->and(collect($tools['tools'])->pluck('name')->all())->toContain('Image Compressor', 'PDF Optimizer', 'ZIP Compressor', 'JS / CSS Minifier');

    $pageResponse = $this->postJson('/mcp', [
        'jsonrpc' => '2.0',
        'id' => 4,
        'method' => 'tools/call',
        'params' => [
            'name' => 'get_fastprune_page',
            'arguments' => ['path' => '/image'],
        ],
    ])->assertOk();

    $pageResponse->assertJsonPath('result.isError', false);

    expect($pageResponse->json('result.content.0.text'))->toContain('# Image Compression Tool');
});

it('returns an in-band tool error for an unknown page', function () {
    $response = $this->postJson('/mcp', [
        'jsonrpc' => '2.0',
        'id' => 5,
        'method' => 'tools/call',
        'params' => [
            'name' => 'get_fastprune_page',
            'arguments' => ['path' => '/does-not-exist'],
        ],
    ])->assertOk();

    $response->assertJsonPath('result.isError', true);
    expect($response->json('result.content.0.text'))->toContain('Unknown page');
});

it('returns JSON-RPC errors for unknown tools and methods', function () {
    $unknownTool = $this->postJson('/mcp', [
        'jsonrpc' => '2.0',
        'id' => 6,
        'method' => 'tools/call',
        'params' => ['name' => 'not_a_real_tool', 'arguments' => (object) []],
    ])->assertOk();

    $unknownTool->assertJsonPath('error.code', -32602);

    $unknownMethod = $this->postJson('/mcp', [
        'jsonrpc' => '2.0',
        'id' => 7,
        'method' => 'notifications/nope',
    ])->assertOk();

    $unknownMethod->assertJsonPath('error.code', -32601);
});

it('answers ping with an empty object and accepts notifications with 202', function () {
    $ping = $this->postJson('/mcp', [
        'jsonrpc' => '2.0',
        'id' => 8,
        'method' => 'ping',
    ])->assertOk();

    expect($ping->getContent())->toContain('"result":{}');

    $notification = $this->postJson('/mcp', [
        'jsonrpc' => '2.0',
        'method' => 'notifications/initialized',
    ]);

    $notification->assertStatus(202);
    expect($notification->getContent())->toBe('');
});

it('exposes the server card as an MCP resource', function () {
    $response = $this->postJson('/mcp', [
        'jsonrpc' => '2.0',
        'id' => 9,
        'method' => 'resources/read',
        'params' => ['uri' => 'mcp://server-card.json'],
    ])->assertOk();

    $card = json_decode($response->json('result.contents.0.text'), true, 512, JSON_THROW_ON_ERROR);

    expect($card['name'])->toBe('fastprune')
        ->and($response->json('result.contents.0.mimeType'))->toBe('application/json');
});

it('advertises CORS for browser-based MCP clients', function () {
    $response = $this->call('OPTIONS', '/mcp');

    $response->assertStatus(204);
    expect($response->headers->get('Access-Control-Allow-Origin'))->toBe('*');
    expect($response->headers->get('Access-Control-Allow-Methods'))->toContain('POST');
    expect($response->headers->get('Access-Control-Allow-Headers'))->toContain('Content-Type');
});

it('returns a JSON-RPC parse error for malformed bodies', function () {
    $response = $this->call(
        'POST',
        '/mcp',
        [],
        [],
        [],
        ['CONTENT_TYPE' => 'application/json', 'HTTP_ACCEPT' => 'application/json'],
        '{"jsonrpc":'
    );

    $response->assertStatus(400);
    $response->assertJsonPath('error.code', -32700);
});
