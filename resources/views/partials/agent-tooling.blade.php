@php
    $agentToolData = app(\App\Services\AgentToolService::class)->browserData(request());
    $agentToolScript = file_get_contents(public_path('js/webmcp.js'));
@endphp
<script type="application/json" id="fp-agent-data">{!! json_encode($agentToolData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
{{-- WebMCP bridge, inlined from public/js/webmcp.js so agents that do not execute external scripts can still discover it. --}}
<script>
{!! $agentToolScript !!}
</script>
