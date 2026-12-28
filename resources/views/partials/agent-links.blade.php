@php
    $agentContent = app(\App\Services\AgentContentService::class);
    $agentMarkdownUrl = $agentContent->markdownUrl(request());
    $agentSiteBase = \App\Support\SiteUrl::base(request());
@endphp
@if ($agentMarkdownUrl)
<link rel="alternate" type="text/markdown" href="{{ $agentMarkdownUrl }}" title="Markdown version of this page">
@endif
<link rel="describedby" type="text/plain" href="{{ $agentSiteBase }}/llms.txt" title="Fastprune llms.txt">
