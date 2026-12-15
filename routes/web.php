<?php

use App\Http\Controllers\HomeController;
use App\Livewire\ImageOptimizer;
use App\Livewire\JsCssMinifier;
use App\Livewire\PdfOptimizer;
use App\Livewire\ZipCompressor;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index']);

Route::get('/image', ImageOptimizer::class)->name('image');
Route::get('/zip', ZipCompressor::class)->name('zip');
Route::get('/pdf', PdfOptimizer::class)->name('pdf');
Route::get('/minify', JsCssMinifier::class)->name('minify');

Route::get('/sitemap.xml', function () {
    $baseUrl = rtrim(config('app.url'), '/');
    $pages = [
        ['url' => '/', 'changefreq' => 'daily', 'priority' => '1.0'],
        ['url' => '/image', 'changefreq' => 'weekly', 'priority' => '0.9'],
        ['url' => '/zip', 'changefreq' => 'weekly', 'priority' => '0.9'],
        ['url' => '/pdf', 'changefreq' => 'weekly', 'priority' => '0.9'],
        ['url' => '/minify', 'changefreq' => 'weekly', 'priority' => '0.9'],
    ];

    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

    foreach ($pages as $page) {
        $xml .= '  <url>' . "\n";
        $xml .= '    <loc>' . $baseUrl . $page['url'] . '</loc>' . "\n";
        $xml .= '    <lastmod>' . now()->toISOString() . '</lastmod>' . "\n";
        $xml .= '    <changefreq>' . $page['changefreq'] . '</changefreq>' . "\n";
        $xml .= '    <priority>' . $page['priority'] . '</priority>' . "\n";
        $xml .= '  </url>' . "\n";
    }

    $xml .= '</urlset>';

    return response($xml, 200)
        ->header('Content-Type', 'application/xml');
})->name('sitemap');
