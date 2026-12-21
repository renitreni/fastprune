<?php

use Illuminate\Support\Facades\Mail;
use Inertia\Testing\AssertableInertia as Assert;

it('renders the Home Inertia page with complete route props', function () {
    $this->get('/')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Home')
            ->where('app.name', config('app.name'))
            ->where('routes.image', route('image'))
            ->where('routes.pdf', route('pdf'))
            ->where('routes.zip', route('zip'))
            ->where('routes.minify', route('minify'))
        );
});

it('renders the About Inertia page', function () {
    $this->get('/about')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('About')
            ->has('meta.title')
        );
});

it('renders the Contact Inertia page', function () {
    $this->get('/contact')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Contact')
            ->has('meta.title')
        );
});

it('renders all legal pages via the Legal Inertia component', function (string $path, string $heading) {
    $this->get($path)
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Legal')
            ->where('heading', $heading)
            ->has('sections')
            ->has('updatedAt')
        );
})->with([
    ['/privacy', 'Privacy Policy'],
    ['/terms', 'Terms of Service'],
    ['/cookies', 'Cookie Policy'],
    ['/refund', 'Refund Policy'],
]);

it('accepts a valid contact submission and flashes a success message', function () {
    Mail::fake();

    $response = $this->from('/contact')->post('/contact', [
        'name' => 'Alex Rivera',
        'email' => 'alex@example.com',
        'subject' => 'Great tool',
        'message' => 'Thanks for building Fastprune!',
        'honeypot' => '',
    ]);

    $response->assertRedirect('/contact');
    $response->assertSessionHas('success');
});
