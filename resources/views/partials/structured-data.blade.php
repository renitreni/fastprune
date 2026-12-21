<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'Organization',
            '@id' => url('/') . '#organization',
            'name' => config('app.name', 'Fastprune'),
            'url' => url('/'),
            'logo' => [
                '@type' => 'ImageObject',
                'url' => asset('vendor/theme/assets/img/logo.png'),
                'width' => 140,
                'height' => 140,
            ],
            'description' => 'Free online file compression tools for images, PDFs, ZIP archives, and code minification.',
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'contactType' => 'customer service',
                'availableLanguage' => ['English'],
                'email' => config('mail.from.address', 'support@example.com'),
            ],
        ],
        [
            '@type' => 'WebSite',
            '@id' => url('/') . '#website',
            'name' => config('app.name', 'Fastprune'),
            'url' => url('/'),
            'publisher' => ['@id' => url('/') . '#organization'],
        ],
        [
            '@type' => 'SoftwareApplication',
            '@id' => url('/') . '#software',
            'name' => config('app.name', 'Fastprune'),
            'description' => 'Compress images, PDFs, ZIP files, and minify JavaScript/CSS online for free. Reduce file sizes by up to 80% without quality loss. No registration required.',
            'url' => url('/'),
            'applicationCategory' => 'UtilitiesApplication',
            'operatingSystem' => 'Web Browser',
            'offers' => [
                '@type' => 'Offer',
                'price' => '0',
                'priceCurrency' => 'USD',
                'availability' => 'https://schema.org/InStock',
            ],
            'featureList' => [
                'Image compression (JPG, PNG, WebP, GIF, BMP, TIFF, SVG)',
                'PDF optimization',
                'ZIP file compression',
                'JavaScript minification',
                'CSS minification',
                'No registration required',
                'Files auto-deleted after 24 hours',
            ],
            'publisher' => ['@id' => url('/') . '#organization'],
        ],
    ],
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>