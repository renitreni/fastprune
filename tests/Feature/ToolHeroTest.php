<?php

it('places the compression workspace inside the hero on every tool page', function (string $path, string $heading, string $buttonText) {
    $response = $this->get($path);

    $response->assertOk()
        ->assertSee($heading)
        ->assertSee($buttonText)
        ->assertSee('Drag &amp; drop your file here', false)
        ->assertSee('id="tool-workspace"', false)
        ->assertSee('wire:submit.prevent="save"', false)
        ->assertSee('aria-current="page"', false);

    $content = $response->getContent();

    expect(substr_count($content, '<h1'))->toBe(1)
        ->and(strpos($content, 'id="hero"'))->toBeLessThan(strpos($content, 'id="tool-workspace"'))
        ->and(strpos($content, 'id="tool-workspace"'))->toBeLessThan(strpos($content, 'wire:submit.prevent="save"'));
})->with([
    ['/image', 'Compress images.', 'Upload and Optimize'],
    ['/zip', 'Pack & compress.', 'Upload and Compress'],
    ['/pdf', 'Optimize PDFs.', 'Upload and Optimize'],
    ['/minify', 'Minify web code.', 'Upload and Minify'],
]);

it('preserves the expected upload constraints in the redesigned forms', function (string $path, string $model, ?string $accept) {
    $response = $this->get($path);

    $response->assertOk()
        ->assertSee('wire:model="'.$model.'"', false)
        ->assertSee('Max 200MB');

    if ($accept !== null) {
        $response->assertSee('accept="'.$accept.'"', false);
    }
})->with([
    ['/image', 'image', 'image/*'],
    ['/zip', 'file', null],
    ['/pdf', 'file', 'application/pdf'],
    ['/minify', 'file', '.js,.css'],
]);

it('uses the shared page grid and the home tool order on every tool page', function (string $path) {
    $content = $this->get($path)->assertOk()->getContent();

    expect(substr_count($content, 'class="container'))->toBeGreaterThanOrEqual(4)
        ->and($content)->toContain('fp-tool-hero')
        ->and($content)->toContain('aria-controls="tool-mobile-nav"');

    $positions = array_map(
        fn (string $label) => strpos($content, '<span>'.$label.'</span>'),
        ['Images', 'PDF', 'ZIP', 'JS / CSS'],
    );
    $sorted = $positions;
    sort($sorted);

    expect($positions)->toBe($sorted);
})->with(['/image', '/zip', '/pdf', '/minify']);
