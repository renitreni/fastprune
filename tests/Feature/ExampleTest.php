<?php

use Inertia\Testing\AssertableInertia as Assert;

it('returns a successful Inertia response for homepage', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
    $response->assertInertia(fn (Assert $page) => $page
        ->component('Home')
        ->has('app.name')
        ->has('routes.image')
        ->has('routes.pdf')
        ->has('routes.zip')
        ->has('routes.minify')
        ->has('meta.title')
    );
});
