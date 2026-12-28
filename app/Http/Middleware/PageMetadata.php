<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PageMetadata
{
    protected $metadata = [
        'home' => [
            'title' => 'Fastprune - Fast & Free File Compression Online',
            'metaDescription' => 'Compress images, PDFs & files online for free. Reduce size by up to 80% without quality loss. No registration required - start compressing now!',
            'metaKeywords' => 'compress files online, image compressor, PDF compressor, reduce file size, optimize images, free compression tool, zip compressor, js minifier, css minifier',
            'ogTitle' => 'Fastprune - Compress Images & Files Online',
            'ogDescription' => 'Compress images and files online for free. Reduce file sizes by up to 80% without losing quality.',
            'twitterTitle' => 'Fastprune - Compress Images & Files Online',
            'twitterDescription' => 'Compress images and files online for free. Reduce file sizes by up to 80% without losing quality.',
            'canonical' => '/',
            'robots' => 'index, follow',
        ],
        'image' => [
            'title' => 'Image Compression Tool - Optimize Your Images Online',
            'metaDescription' => 'Compress your images online for free. Reduce image file size by up to 80% without losing quality. Fast, secure, and no registration required.',
            'metaKeywords' => 'image compression, image optimizer, compress images, reduce image size, online image compression, free image compressor',
            'ogTitle' => 'Image Compression Tool - Optimize Your Images Online',
            'ogDescription' => 'Compress your images online for free. Reduce image file size by up to 80% without losing quality.',
            'twitterTitle' => 'Image Compression Tool - Optimize Your Images Online',
            'twitterDescription' => 'Compress your images online for free. Reduce image file size by up to 80% without losing quality.',
            'canonical' => '/image',
            'robots' => 'index, follow',
        ],
        'pdf' => [
            'title' => 'PDF Optimization Tool - Compress Your PDF Files Online',
            'metaDescription' => 'Optimize your PDF files online for free. Reduce PDF file size without losing quality. Fast, secure, and no registration required.',
            'metaKeywords' => 'pdf optimization, pdf compressor, compress pdf, reduce pdf size, online pdf compression, free pdf optimizer',
            'ogTitle' => 'PDF Optimization Tool - Compress Your PDF Files Online',
            'ogDescription' => 'Optimize your PDF files online for free. Reduce PDF file size without losing quality.',
            'twitterTitle' => 'PDF Optimization Tool - Compress Your PDF Files Online',
            'twitterDescription' => 'Optimize your PDF files online for free. Reduce PDF file size without losing quality.',
            'canonical' => '/pdf',
            'robots' => 'index, follow',
        ],
        'zip' => [
            'title' => 'ZIP File Compression Tool - Compress Your Files Online',
            'metaDescription' => 'Compress your ZIP files online for free. Reduce file size quickly and easily. Fast, secure, and no registration required.',
            'metaKeywords' => 'zip compression, file compression, compress files, reduce file size, online file compression, free zip compressor',
            'ogTitle' => 'ZIP File Compression Tool - Compress Your Files Online',
            'ogDescription' => 'Compress your ZIP files online for free. Reduce file size quickly and easily.',
            'twitterTitle' => 'ZIP File Compression Tool - Compress Your Files Online',
            'twitterDescription' => 'Compress your ZIP files online for free. Reduce file size quickly and easily.',
            'canonical' => '/zip',
            'robots' => 'index, follow',
        ],
        'minify' => [
            'title' => 'JS/CSS Minifier Tool - Minify Your Code Online',
            'metaDescription' => 'Minify your JavaScript and CSS files online for free. Reduce file size and improve website performance. Fast, secure, and no registration required.',
            'metaKeywords' => 'js minifier, css minifier, minify javascript, minify css, code minification, online minifier, free minifier',
            'ogTitle' => 'JS/CSS Minifier Tool - Minify Your Code Online',
            'ogDescription' => 'Minify your JavaScript and CSS files online for free. Reduce file size and improve website performance.',
            'twitterTitle' => 'JS/CSS Minifier Tool - Minify Your Code Online',
            'twitterDescription' => 'Minify your JavaScript and CSS files online for free. Reduce file size and improve website performance.',
            'canonical' => '/minify',
            'robots' => 'index, follow',
        ],
        'privacy' => [
            'title' => 'Privacy Policy - Fastprune',
            'metaDescription' => 'Learn how Fastprune protects your privacy. Files auto-deleted after 24 hours. No tracking, no registration required.',
            'metaKeywords' => 'privacy policy, data protection, file privacy, GDPR',
            'ogTitle' => 'Privacy Policy - Fastprune',
            'ogDescription' => 'Learn how Fastprune protects your privacy.',
            'twitterTitle' => 'Privacy Policy - Fastprune',
            'twitterDescription' => 'Learn how Fastprune protects your privacy.',
            'canonical' => '/privacy',
            'robots' => 'index, follow',
        ],
        'terms' => [
            'title' => 'Terms of Service - Fastprune',
            'metaDescription' => 'Read the Terms of Service for Fastprune. Free file compression tools with no registration required.',
            'metaKeywords' => 'terms of service, terms and conditions, legal',
            'ogTitle' => 'Terms of Service - Fastprune',
            'ogDescription' => 'Read the Terms of Service for Fastprune.',
            'twitterTitle' => 'Terms of Service - Fastprune',
            'twitterDescription' => 'Read the Terms of Service for Fastprune.',
            'canonical' => '/terms',
            'robots' => 'index, follow',
        ],
        'cookies' => [
            'title' => 'Cookie Policy - Fastprune',
            'metaDescription' => 'Fastprune Cookie Policy. We use only essential cookies for session management and CSRF protection.',
            'metaKeywords' => 'cookie policy, cookies, essential cookies, session cookies',
            'ogTitle' => 'Cookie Policy - Fastprune',
            'ogDescription' => 'Fastprune Cookie Policy.',
            'twitterTitle' => 'Cookie Policy - Fastprune',
            'twitterDescription' => 'Fastprune Cookie Policy.',
            'canonical' => '/cookies',
            'robots' => 'index, follow',
        ],
        'refund' => [
            'title' => 'Refund Policy - Fastprune',
            'metaDescription' => 'Fastprune is a free service with no paid tiers, so no refunds apply.',
            'metaKeywords' => 'refund policy, free service, no charges',
            'ogTitle' => 'Refund Policy - Fastprune',
            'ogDescription' => 'Fastprune is a free service with no paid tiers.',
            'twitterTitle' => 'Refund Policy - Fastprune',
            'twitterDescription' => 'Fastprune is a free service with no paid tiers.',
            'canonical' => '/refund',
            'robots' => 'index, follow',
        ],
        'about' => [
            'title' => 'About Fastprune',
            'metaDescription' => 'Learn about Fastprune - free online file compression tools for images, PDFs, ZIP, and code.',
            'metaKeywords' => 'about us, company, mission, values',
            'ogTitle' => 'About Fastprune',
            'ogDescription' => 'Learn about Fastprune.',
            'twitterTitle' => 'About Fastprune',
            'twitterDescription' => 'Learn about Fastprune.',
            'canonical' => '/about',
            'robots' => 'index, follow',
        ],
        'contact' => [
            'title' => 'Contact Us - Fastprune',
            'metaDescription' => 'Get in touch with the Fastprune team. We\'d love to hear from you.',
            'metaKeywords' => 'contact, support, help, feedback',
            'ogTitle' => 'Contact Us - Fastprune',
            'ogDescription' => 'Get in touch with the Fastprune team.',
            'twitterTitle' => 'Contact Us - Fastprune',
            'twitterDescription' => 'Get in touch with the Fastprune team.',
            'canonical' => '/contact',
            'robots' => 'index, follow',
        ],
    ];

    /**
     * Resolve the metadata for a named route.
     *
     * Exposed so the structured-data and agent-content services reuse the
     * exact same titles, descriptions, and canonical paths as the <head>.
     *
     * @return array<string, string>
     */
    public function metadataFor(?string $routeName): array
    {
        return $this->metadata[$routeName ?? 'home'] ?? $this->metadata['home'];
    }

    public function handle(Request $request, Closure $next): Response
    {
        $routeName = $request->route()?->getName() ?? 'home';
        $metadata = $this->metadataFor($routeName);

        // Share metadata with all views
        view()->share('pageMetadata', $metadata);

        // Also share individual variables for backward compatibility
        foreach ($metadata as $key => $value) {
            view()->share($key, $value);
        }

        return $next($request);
    }
}
