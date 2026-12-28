@php
    $fallbackRoute = request()->route()?->getName() ?? 'home';
    $fallbackContent = app(\App\Services\AgentContentService::class);
    $fallbackSlug = $fallbackContent->routeSlug($fallbackRoute) ?? 'home';
    $fallbackPage = $fallbackContent->page($fallbackSlug, request());
    $fallbackBase = \App\Support\SiteUrl::base(request());
@endphp
<noscript>
    <main id="no-script-fallback">
        <h1>{{ $fallbackPage['title'] }}</h1>
        <p>{{ $fallbackPage['description'] }}</p>
        <p>
            This page uses JavaScript for its interactive tools. The same information is available as
            <a href="{{ $fallbackBase.$fallbackContent->markdownPath($fallbackSlug) }}">Markdown</a>
            and in the <a href="{{ $fallbackBase }}/llms.txt">site summary for AI agents</a>.
        </p>
        <p>
            Contact: <a href="mailto:{{ config('site.contact_email') }}">{{ config('site.contact_email') }}</a>
        </p>
        <nav aria-label="Site pages">
            <ul>
                @foreach (config('site.tools', []) as $tool)
                    <li><a href="{{ url($tool['path']) }}">{{ $tool['name'] }}</a></li>
                @endforeach
                <li><a href="{{ route('about') }}">About</a></li>
                <li><a href="{{ route('contact') }}">Contact</a></li>
                <li><a href="{{ route('privacy') }}">Privacy Policy</a></li>
                <li><a href="{{ route('terms') }}">Terms of Service</a></li>
            </ul>
        </nav>
    </main>
</noscript>
