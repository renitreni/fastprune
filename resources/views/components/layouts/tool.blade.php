<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- Primary Meta Tags -->
    <title>{{ $pageMetadata['title'] ?? $title ?? config('app.name', 'Fastprune') . ' - Fast & Free File Compression Online' }}</title>
    <meta name="title" content="{{ $pageMetadata['metaTitle'] ?? $metaTitle ?? $pageMetadata['title'] ?? config('app.name', 'Fastprune') . ' - Compress Images & Files Online' }}">
    <meta name="description" content="{{ $pageMetadata['metaDescription'] ?? $metaDescription ?? 'Compress images, PDFs & files online for free. Reduce size by 80% without quality loss. No signup required - start compressing now!' }}">
    <meta name="keywords" content="{{ $pageMetadata['metaKeywords'] ?? $metaKeywords ?? 'compress files online, image compressor, PDF compressor, reduce file size, optimize images, free compression tool' }}">
    <meta name="author" content="{{ config('app.name', 'Fastprune') }}">
    <meta name="publisher" content="{{ config('app.name', 'Fastprune') }}">
    <meta name="robots" content="{{ $pageMetadata['robots'] ?? $robots ?? 'index, follow' }}">
    <meta name="last-modified" content="{{ now()->toISOString() }}">
    <link rel="alternate" hreflang="en" href="{{ url('/') }}">
    <link rel="canonical" href="{{ isset($pageMetadata['canonical']) ? url($pageMetadata['canonical']) : ($canonical ?? url()->current()) }}">

    @include('partials.agent-links')

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $pageMetadata['ogTitle'] ?? $ogTitle ?? config('app.name', 'Laravel') . ' - Compress Images & Files Online' }}">
    <meta property="og:description" content="{{ $pageMetadata['ogDescription'] ?? $ogDescription ?? 'Compress images and files online for free. Reduce file sizes by up to 80% without losing quality.' }}">
    <meta property="og:image" content="{{ $ogImage ?? asset('vendor/theme/assets/img/og-image.jpg') }}">
    <meta property="og:image:alt" content="{{ $ogImageAlt ?? 'File compression tool interface showing before and after file sizes' }}">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:site_name" content="{{ config('app.name', 'Laravel') }}">
    <meta property="og:locale" content="{{ app()->getLocale() }}">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ url()->current() }}">
    <meta name="twitter:title" content="{{ $pageMetadata['twitterTitle'] ?? $twitterTitle ?? config('app.name', 'Laravel') . ' - Compress Images & Files Online' }}">
    <meta name="twitter:description" content="{{ $pageMetadata['twitterDescription'] ?? $twitterDescription ?? 'Compress images and files online for free. Reduce file sizes by up to 80% without losing quality.' }}">
    <meta name="twitter:image" content="{{ $twitterImage ?? asset('vendor/theme/assets/img/twitter-card.jpg') }}">
    <meta name="twitter:creator" content="{{ $twitterCreator ?? '@yourhandle' }}">

    @if (env('GOOGLE_SITE_VERIFICATION'))
    <meta name="google-site-verification" content="{{ env('GOOGLE_SITE_VERIFICATION') }}">
    @endif

    <!-- Additional SEO Meta Tags -->
    <meta name="theme-color" content="#059669">
    <meta name="msapplication-TileColor" content="#059669">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="format-detection" content="telephone=no">

    <!-- Favicons -->
    <link href="{{ asset('favicon.ico') }}" rel="icon" sizes="any">
    <link href="{{ asset('favicon.svg') }}" rel="icon" type="image/svg+xml">
    <link href="{{ asset('vendor/theme/assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon" sizes="180x180">
    <link href="{{ asset('vendor/theme/assets/img/favicon-32x32.png') }}" rel="icon" type="image/png" sizes="32x32">
    <link href="{{ asset('vendor/theme/assets/img/favicon-16x16.png') }}" rel="icon" type="image/png" sizes="16x16">
    <link href="{{ asset('site.webmanifest') }}" rel="manifest">

    <!-- Fonts matching Fastprune design system -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,600;12..96,700;12..96,800&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Prevent theme flash -->
    <script>
        (function () {
            try {
                var stored = localStorage.getItem('fastprune-theme');
                var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
                if (stored === 'dark' || (!stored && prefersDark)) {
                    document.documentElement.classList.add('dark');
                }
            } catch (e) {}
        })();
    </script>

    @include('partials.structured-data')

    @vite(['resources/css/app.css'])
    @if (request()->routeIs('image'))
        @vite('resources/js/image-studio.jsx')
    @endif
    @include('partials.hallmark-stamp')
</head>

@php
    $appName = config('app.name', 'Fastprune');
    $toolTabs = [
        [
            'route' => 'image',
            'label' => 'Images',
            'shortLabel' => 'Images',
            'badge' => 'JPG · PNG · WebP · GIF · BMP · TIFF · SVG',
            'headline' => 'Compress images.',
            'accent' => 'Keep every pixel crisp.',
            'subtitle' => 'Shrink heavy JPG, PNG, WebP, GIF, and SVG assets by up to 80% with zero registration.',
            'savings' => 'Up to 80% smaller',
        ],
        [
            'route' => 'pdf',
            'label' => 'PDF',
            'shortLabel' => 'PDF',
            'badge' => 'Vector text preserved',
            'headline' => 'Optimize PDFs.',
            'accent' => 'Email-ready in seconds.',
            'subtitle' => 'Trim bloated pitch decks, scanned contracts, and reports without muddying typography.',
            'savings' => 'Up to 74% smaller',
        ],
        [
            'route' => 'zip',
            'label' => 'ZIP',
            'shortLabel' => 'ZIP',
            'badge' => 'Any file · Up to 200MB',
            'headline' => 'Pack & compress.',
            'accent' => 'Ready to share fast.',
            'subtitle' => 'Bundle and deflate project files into lightweight, portable ZIP archives in seconds.',
            'savings' => 'Up to 65% smaller',
        ],
        [
            'route' => 'minify',
            'label' => 'JS / CSS',
            'shortLabel' => 'JS / CSS',
            'badge' => 'ES6+ & Modern CSS',
            'headline' => 'Minify web code.',
            'accent' => 'Ship leaner bundles.',
            'subtitle' => 'Strip comments, whitespace, and bloat from JavaScript and CSS files safely.',
            'savings' => 'Up to 58% smaller',
        ],
    ];
    $activeTool = collect($toolTabs)->first(fn ($tab) => request()->routeIs($tab['route'])) ?? $toolTabs[0];
    $slotContent = $slot ?? '';
@endphp

<body class="flex min-h-screen flex-col bg-[var(--fp-bg)] text-[var(--fp-text)] antialiased">

    @include('partials.tool-header', ['appName' => $appName, 'toolTabs' => $toolTabs])
    @include('partials.navigation-dialog')

    <main id="main-content" class="flex-1">
        @if (request()->routeIs('image'))
            {!! $slotContent !!}
        @else
            @include('partials.tool-hero', ['activeTool' => $activeTool, 'toolTabs' => $toolTabs, 'slotContent' => $slotContent])
            @yield('content')
            @include('partials.tool-highlights', ['appName' => $appName])
        @endif
    </main>

    @include('partials.tool-footer', ['appName' => $appName])

    <script>
        (function () {
            var btn = document.getElementById('fp-theme-toggle');
            if (!btn) return;
            btn.addEventListener('click', function () {
                var isDark = document.documentElement.classList.toggle('dark');
                try {
                    localStorage.setItem('fastprune-theme', isDark ? 'dark' : 'light');
                } catch (e) {}
            });
        })();
    </script>

    @include('partials.agent-tooling')

</body>

</html>
