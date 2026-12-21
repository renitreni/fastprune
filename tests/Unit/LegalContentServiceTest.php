<?php

use App\Services\LegalContentService;

uses(Tests\TestCase::class);

it('returns structured legal content for every supported slug', function (string $slug, string $expectedHeading) {
    $service = new LegalContentService;

    $page = $service->getPage($slug);

    expect($page)->toHaveKeys(['heading', 'updatedAt', 'sections'])
        ->and($page['heading'])->toBe($expectedHeading)
        ->and($page['updatedAt'])->not->toBeEmpty()
        ->and($page['sections'])->toBeArray()->not->toBeEmpty();
})->with([
    'privacy' => ['privacy', 'Privacy Policy'],
    'terms' => ['terms', 'Terms of Service'],
    'cookies' => ['cookies', 'Cookie Policy'],
    'refund' => ['refund', 'Refund Policy'],
]);

it('throws an InvalidArgumentException for an unknown legal slug', function () {
    $service = new LegalContentService;

    expect(fn () => $service->getPage('unknown-policy'))
        ->toThrow(InvalidArgumentException::class, 'Unknown legal page slug: unknown-policy');
});
