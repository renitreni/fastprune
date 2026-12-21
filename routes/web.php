<?php

use App\Http\Controllers\HomeController;
use App\Livewire\ImageOptimizer;
use App\Livewire\JsCssMinifier;
use App\Livewire\PdfOptimizer;
use App\Livewire\ZipCompressor;
use Illuminate\Support\Facades\Route;

// Homepage - returns 200 with full landing page content
Route::get('/', [HomeController::class, 'index'])->name('home');

// Tool pages
Route::get('/image', ImageOptimizer::class)->name('image');
Route::get('/zip', ZipCompressor::class)->name('zip');
Route::get('/pdf', PdfOptimizer::class)->name('pdf');
Route::get('/minify', JsCssMinifier::class)->name('minify');

// Legal & informational pages (Inertia + React)
Route::get('/privacy', [HomeController::class, 'legal'])->defaults('page', 'privacy')->name('privacy');
Route::get('/terms', [HomeController::class, 'legal'])->defaults('page', 'terms')->name('terms');
Route::get('/cookies', [HomeController::class, 'legal'])->defaults('page', 'cookies')->name('cookies');
Route::get('/refund', [HomeController::class, 'legal'])->defaults('page', 'refund')->name('refund');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [HomeController::class, 'sendContact'])->name('contact.send');

// Sitemap
Route::get('/sitemap.xml', function () {
    $baseUrl = rtrim(config('app.url'), '/');
    $pages = [
        ['url' => '/', 'changefreq' => 'daily', 'priority' => '1.0'],
        ['url' => '/image', 'changefreq' => 'weekly', 'priority' => '0.9'],
        ['url' => '/zip', 'changefreq' => 'weekly', 'priority' => '0.9'],
        ['url' => '/pdf', 'changefreq' => 'weekly', 'priority' => '0.9'],
        ['url' => '/minify', 'changefreq' => 'weekly', 'priority' => '0.9'],
        ['url' => '/privacy', 'changefreq' => 'monthly', 'priority' => '0.5'],
        ['url' => '/terms', 'changefreq' => 'monthly', 'priority' => '0.5'],
        ['url' => '/cookies', 'changefreq' => 'monthly', 'priority' => '0.5'],
        ['url' => '/refund', 'changefreq' => 'monthly', 'priority' => '0.5'],
        ['url' => '/about', 'changefreq' => 'monthly', 'priority' => '0.5'],
        ['url' => '/contact', 'changefreq' => 'monthly', 'priority' => '0.5'],
    ];

    $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";

    foreach ($pages as $page) {
        $xml .= '  <url>'."\n";
        $xml .= '    <loc>'.$baseUrl.$page['url'].'</loc>'."\n";
        $xml .= '    <lastmod>'.now()->toISOString().'</lastmod>'."\n";
        $xml .= '    <changefreq>'.$page['changefreq'].'</changefreq>'."\n";
        $xml .= '    <priority>'.$page['priority'].'</priority>'."\n";
        $xml .= '  </url>'."\n";
    }

    $xml .= '</urlset>';

    return response($xml, 200)
        ->header('Content-Type', 'application/xml');
})->name('sitemap');

// Robots.txt
Route::get('/robots.txt', function () {
    $baseUrl = rtrim(config('app.url'), '/');
    $content = "User-agent: *\n";
    $content .= "Allow: /\n\n";
    $content .= "Sitemap: {$baseUrl}/sitemap.xml\n";

    return response($content, 200)
        ->header('Content-Type', 'text/plain');
})->name('robots');
