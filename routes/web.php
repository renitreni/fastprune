<?php

use App\Http\Controllers\AgentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\McpController;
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

/*
|--------------------------------------------------------------------------
| Agent discovery resources
|--------------------------------------------------------------------------
|
| Sitemap, robots.txt (including the Content-Signal directive), llms.txt,
| and Markdown representations of every public page.
|
*/
Route::get('/sitemap.xml', [AgentController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [AgentController::class, 'robots'])->name('robots');
Route::get('/llms.txt', [AgentController::class, 'llmsTxt'])->name('llms');
Route::get('/llms-full.txt', [AgentController::class, 'llmsFullTxt'])->name('llms.full');
Route::get('/index.md', [AgentController::class, 'markdown'])
    ->defaults('slug', 'home')
    ->name('markdown.home');
Route::get('/{page}.md', [AgentController::class, 'markdown'])
    ->whereIn('page', ['image', 'pdf', 'zip', 'minify', 'about', 'contact', 'privacy', 'terms', 'cookies', 'refund'])
    ->name('markdown.page');

// MCP Server Cards and the Streamable HTTP endpoint
Route::get('/.well-known/mcp/server-card.json', [McpController::class, 'serverCard'])->name('mcp.card.sep1649');
Route::get('/.well-known/mcp.json', [McpController::class, 'discoveryCard'])->name('mcp.card');
Route::post('/mcp', [McpController::class, 'handle'])->name('mcp');
Route::options('/mcp', [McpController::class, 'options'])->name('mcp.options');
