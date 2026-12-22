<?php

use App\Livewire\ImageOptimizer;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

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
    ['/image', 'images', 'image/*'],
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
})->with(['/zip', '/pdf', '/minify']);

it('builds /image as a dedicated image studio page with its new features', function () {
    $response = $this->get('/image');

    $response->assertOk()
        ->assertSee('id="image-workspace"', false)
        ->assertSee('id="image-stage-mount"', false)
        ->assertSee('id="image-savings-mount"', false)
        ->assertSee('wire:model="images"', false)
        ->assertSee('multiple', false)
        ->assertSee('Lighter images, in one pass')
        ->assertSee('Upload and Optimize');

    $content = $response->getContent();

    expect(substr_count($content, '<h1'))->toBe(1)
        ->and(strpos($content, 'id="hero"'))->toBeLessThan(strpos($content, 'id="image-workspace"'))
        ->and(strpos($content, 'id="image-workspace"'))->toBeLessThan(strpos($content, 'wire:submit.prevent="save"'))
        ->and($content)->toContain('aria-current="page"');
});

it('optimizes a batch of images and returns a before and after result for each', function () {
    Storage::fake('public');

    $component = Livewire::test(ImageOptimizer::class)
        ->set('images', [
            UploadedFile::fake()->image('one.jpg', 320, 200)->size(120),
            UploadedFile::fake()->image('two.png', 300, 200)->size(90),
        ])
        ->call('save')
        ->assertHasNoErrors();

    $results = $component->get('results');

    expect($results)->toHaveCount(2)
        ->and($results[0]['name'])->toBe('one.jpg')
        ->and($results[1]['name'])->toBe('two.png')
        ->and($results[0]['savedPct'])->toBeGreaterThan(0)
        ->and($results[0]['beforeUrl'])->toContain('/storage/originals/')
        ->and($results[0]['afterUrl'])->toContain('/storage/');

    $component->assertSee('Before and after')
        ->assertSee('fp-compare__before', false);
});
