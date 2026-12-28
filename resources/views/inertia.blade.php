<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <title inertia>{{ $pageMetadata['title'] ?? config('app.name', 'Fastprune') . ' - Fast & Free File Compression Online' }}</title>
    <meta name="title" content="{{ $pageMetadata['title'] ?? config('app.name', 'Fastprune') . ' - Fast & Free File Compression Online' }}">
    <meta name="description" content="{{ $pageMetadata['metaDescription'] ?? 'Compress images, PDFs & files online for free. Reduce size by up to 80% without quality loss. No signup required - start compressing now!' }}">
    <meta name="keywords" content="{{ $pageMetadata['metaKeywords'] ?? 'compress files online, image compressor, PDF compressor, reduce file size, optimize images, free compression tool' }}">
    <meta name="author" content="{{ config('app.name', 'Fastprune') }}">
    <meta name="robots" content="{{ $pageMetadata['robots'] ?? 'index, follow' }}">
    <link rel="alternate" hreflang="en" href="{{ url('/') }}">
    <link rel="canonical" href="{{ isset($pageMetadata['canonical']) ? url($pageMetadata['canonical']) : url()->current() }}">

    @include('partials.agent-links')

    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $pageMetadata['ogTitle'] ?? config('app.name', 'Fastprune') . ' - Compress Images & Files Online' }}">
    <meta property="og:description" content="{{ $pageMetadata['ogDescription'] ?? 'Compress images and files online for free. Reduce file sizes by up to 80% without losing quality.' }}">
    <meta property="og:image" content="{{ asset('vendor/theme/assets/img/og-image.jpg') }}">
    <meta property="og:site_name" content="{{ config('app.name', 'Fastprune') }}">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageMetadata['twitterTitle'] ?? config('app.name', 'Fastprune') . ' - Compress Images & Files Online' }}">
    <meta name="twitter:description" content="{{ $pageMetadata['twitterDescription'] ?? 'Compress images and files online for free. Reduce file sizes by up to 80% without losing quality.' }}">
    <meta name="twitter:image" content="{{ asset('vendor/theme/assets/img/twitter-card.jpg') }}">

    @if (env('GOOGLE_SITE_VERIFICATION'))
        <meta name="google-site-verification" content="{{ env('GOOGLE_SITE_VERIFICATION') }}">
    @endif

    <meta name="theme-color" content="#059669">

    <link href="{{ asset('favicon.ico') }}" rel="icon" sizes="any">
    <link href="{{ asset('favicon.svg') }}" rel="icon" type="image/svg+xml">
    <link href="{{ asset('site.webmanifest') }}" rel="manifest">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,600;12..96,700;12..96,800&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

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

    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/app.jsx'])
    @inertiaHead
    @include('partials.hallmark-stamp')
</head>
<body class="min-h-screen antialiased">
    @include('partials.noscript-fallback')
    @inertia
    @include('partials.navigation-dialog')
    @include('partials.agent-tooling')
</body>
</html>
