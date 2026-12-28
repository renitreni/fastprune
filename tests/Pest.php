<?php

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| The closure you provide to your test functions is always bound to a specific PHPUnit test
| case class. By default, that class is "PHPUnit\Framework\TestCase". Of course, you may
| need to change it using the "pest()" function to bind a different classes or traits.
|
*/

pest()->extend(Tests\TestCase::class)
 // ->use(Illuminate\Foundation\Testing\RefreshDatabase::class)
    ->in('Feature');

/*
|--------------------------------------------------------------------------
| Expectations
|--------------------------------------------------------------------------
|
| When you're writing tests, you often need to check that values meet certain conditions. The
| "expect()" function gives you access to a set of "expectations" methods that you can use
| to assert different things. Of course, you may extend the Expectation API at any time.
|
*/

expect()->extend('toBeOne', function () {
    return $this->toBe(1);
});

/*
|--------------------------------------------------------------------------
| Functions
|--------------------------------------------------------------------------
|
| While Pest is very powerful out-of-the-box, you may have some testing code specific to your
| project that you don't want to repeat in every file. Here you can also expose helpers as
| global functions to help you to reduce the number of lines of code in your test files.
|
*/

function something()
{
    // ..
}

/**
 * Decode every JSON-LD block on a page and flatten the @graph nodes.
 *
 * @return list<array<string, mixed>>
 */
function jsonLdGraph(string $html): array
{
    preg_match_all('/<script[^>]*type="application\/ld\+json"[^>]*>(.*?)<\/script>/s', $html, $matches);

    $nodes = [];

    foreach ($matches[1] as $json) {
        $data = json_decode($json, true, 512, JSON_THROW_ON_ERROR);

        foreach (($data['@graph'] ?? [$data]) as $node) {
            $nodes[] = $node;
        }
    }

    return $nodes;
}

/**
 * Find the first JSON-LD node with the given schema.org type.
 *
 * @param  list<array<string, mixed>>  $graph
 * @return array<string, mixed>|null
 */
function jsonLdNode(array $graph, string $type): ?array
{
    foreach ($graph as $node) {
        $types = (array) ($node['@type'] ?? []);

        if (in_array($type, $types, true)) {
            return $node;
        }
    }

    return null;
}
