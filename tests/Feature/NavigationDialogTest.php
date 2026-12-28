<?php

it('renders the shared navigation preview dialog on every primary page', function (string $path) {
    $this->get($path)
        ->assertOk()
        ->assertSee('id="fp-nav-dialog"', false)
        ->assertSee('id="fp-nav-dialog-data"', false);
})->with(['/', '/image', '/pdf', '/zip', '/minify', '/about', '/contact']);

it('renders dialog triggers in the server-rendered tool header on every tool page', function (string $path) {
    $this->get($path)
        ->assertOk()
        ->assertSee('aria-haspopup="dialog"', false)
        ->assertSee('data-nav-dialog="image"', false)
        ->assertSee('data-nav-dialog="contact"', false)
        ->assertSee('aria-controls="fp-nav-dialog"', false);
})->with(['/image', '/pdf', '/zip', '/minify']);

it('provides popup content for all six navigation links with their real destinations', function () {
    $content = $this->get('/image')->assertOk()->getContent();

    expect(preg_match('/<script type="application\/json" id="fp-nav-dialog-data">(.*?)<\/script>/s', $content, $matches))
        ->toBe(1);

    $dialogs = json_decode($matches[1], true, 512, JSON_THROW_ON_ERROR);

    expect(array_keys($dialogs))->toBe(['image', 'pdf', 'zip', 'minify', 'about', 'contact'])
        ->and($dialogs['image']['href'])->toBe(route('image'))
        ->and($dialogs['pdf']['href'])->toBe(route('pdf'))
        ->and($dialogs['zip']['href'])->toBe(route('zip'))
        ->and($dialogs['minify']['href'])->toBe(route('minify'))
        ->and($dialogs['about']['href'])->toBe(route('about'))
        ->and($dialogs['contact']['href'])->toBe(route('contact'))
        ->and($dialogs['image']['title'])->toBe('Compress images.')
        ->and($dialogs['image']['action'])->toBe('Open image compressor')
        ->and($dialogs['contact']['facts'][0]['value'])->toBe(config('site.contact_email'));
});

it('keeps the navigation links as working fallback links without relying on javascript', function () {
    $this->get('/image')
        ->assertOk()
        ->assertSee('href="'.route('image').'"', false)
        ->assertSee('href="'.route('pdf').'"', false)
        ->assertSee('href="'.route('zip').'"', false)
        ->assertSee('href="'.route('minify').'"', false)
        ->assertSee('href="'.route('about').'"', false)
        ->assertSee('href="'.route('contact').'"', false);
});
