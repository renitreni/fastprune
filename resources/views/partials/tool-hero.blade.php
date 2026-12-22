<section id="hero" class="fp-tool-hero fp-sheet-grid">
    <div class="container">
        <div class="fp-tool-hero__intro">
            <h1 class="fp-tool-hero__title">
                <span class="block">{{ $activeTool['headline'] }}</span>
                <span class="block">{{ $activeTool['accent'] }}</span>
            </h1>
            <p class="fp-lead fp-tool-hero__lead">{{ $activeTool['subtitle'] }}</p>
            <p class="fp-tool-hero__saving">{{ $activeTool['savings'] }}</p>
        </div>
    </div>
</section>

<section class="fp-tool-workspace-section">
    <div class="container">
        <div id="tool-workspace" class="fp-workspace">
            <div class="fp-workspace__tabs">
                <nav aria-label="Compression tools" class="fp-tabs">
                    @foreach ($toolTabs as $tab)
                        <a
                            href="{{ route($tab['route']) }}"
                            class="fp-tab"
                            @if (request()->routeIs($tab['route'])) aria-current="page" @endif
                        >{{ $tab['label'] }}</a>
                    @endforeach
                </nav>
            </div>

            <div class="fp-workspace__body">
                {!! $slotContent !!}
            </div>

            <div class="fp-workspace__foot">
                <span>Encrypted transfer (TLS 1.3). Auto-deleted after 24 hours.</span>
                <span class="font-outlier">{{ $activeTool['badge'] }}</span>
            </div>
        </div>
    </div>
</section>

<section class="fp-tool-facts">
    <div class="container">
        <dl class="fp-hero__facts fp-tool-hero__facts">
            <div>
                <dt>Max file size</dt>
                <dd>200 MB</dd>
            </div>
            <div>
                <dt>Registration</dt>
                <dd>None</dd>
            </div>
            <div>
                <dt>Auto-deletion</dt>
                <dd>24 Hours</dd>
            </div>
            <div>
                <dt>Transport security</dt>
                <dd>TLS 1.3</dd>
            </div>
        </dl>
    </div>
</section>
