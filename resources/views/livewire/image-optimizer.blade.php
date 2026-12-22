<div>
    <section id="hero" class="fp-hero fp-image-hero fp-sheet-grid">
        <div class="container fp-hero__grid">
            <div class="fp-hero__copy">
                <h1 class="fp-hero__title">
                    <span class="block">Compress images.</span>
                    <span class="block">Keep every pixel crisp.</span>
                </h1>

                <p class="fp-lead fp-hero__lead">
                    Shrink JPG, PNG, WebP, GIF, and SVG images by up to 80% with zero registration.
                </p>

                <div class="fp-hero__actions">
                    <a href="#image-workspace" class="fp-btn fp-btn--primary">
                        <span>Choose images</span>
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14" /><path d="m12 5 7 7-7 7" />
                        </svg>
                    </a>
                    <a href="#image-savings" class="fp-link">See the saving first</a>
                </div>

                <dl class="fp-hero__facts">
                    <div><dt>Max file size</dt><dd>200 MB</dd></div>
                    <div><dt>Registration</dt><dd>None</dd></div>
                    <div><dt>Auto-deletion</dt><dd>24 Hours</dd></div>
                    <div><dt>Transport security</dt><dd>TLS 1.3</dd></div>
                </dl>
            </div>

            <div class="fp-hero__stage">
                <div id="image-stage-mount" wire:ignore></div>
            </div>
        </div>
    </section>

    <section id="image-workspace" class="fp-image-workspace fp-section" aria-labelledby="image-workspace-title">
        <div class="container">
            <div class="fp-section-head">
                <h2 id="image-workspace-title">Lighter images, in one pass</h2>
                <p class="fp-lead">Upload several images at once, then compare before and after.</p>
            </div>

            @include('livewire.partials.image-uploader')
        </div>
    </section>

    @if (count($results))
        <section id="image-results" class="fp-image-results fp-section" aria-labelledby="image-results-title">
            <div class="container">
                <div class="fp-section-head">
                    <h2 id="image-results-title">Before and after</h2>
                    <p class="fp-lead">Drag the divider to compare, then download the lighter file.</p>
                </div>

                <div class="fp-results">
                    @foreach ($results as $index => $result)
                        <article class="fp-result" wire:key="image-result-{{ $index }}">
                            <div class="fp-result__head">
                                <h3>{{ $result['name'] }}</h3>
                                <p class="fp-result__sizes">
                                    <span>{{ $result['beforeSize'] }}</span>
                                    <span aria-hidden="true">&rarr;</span>
                                    <span>{{ $result['afterSize'] }}</span>
                                    @if ($result['improved'])
                                        <span class="fp-result__save">{{ $result['savedPct'] }}% smaller</span>
                                    @else
                                        <span class="fp-result__save">Kept original</span>
                                    @endif
                                </p>
                            </div>

                            <div class="fp-compare-wrap" x-data="{ split: 50 }">
                                <div class="fp-compare" x-bind:style="'--split: ' + split + '%'">
                                    <img src="{{ $result['afterUrl'] }}" alt="Optimized version of {{ $result['name'] }}" loading="lazy">
                                    <img src="{{ $result['beforeUrl'] }}" alt="Original {{ $result['name'] }}" class="fp-compare__before" loading="lazy">
                                    <span class="fp-compare__tag fp-compare__tag--before">Before</span>
                                    <span class="fp-compare__tag fp-compare__tag--after">After</span>
                                    <span class="fp-compare__line" x-bind:style="'left: ' + split + '%'" aria-hidden="true"></span>
                                </div>

                                <label class="fp-compare__label" for="fp-compare-{{ $index }}">Drag to compare before and after</label>
                                <input
                                    id="fp-compare-{{ $index }}"
                                    type="range"
                                    min="0"
                                    max="100"
                                    x-model="split"
                                    class="fp-slider w-full"
                                >
                            </div>

                            <div class="fp-result__actions">
                                <a href="{{ $result['afterUrl'] }}" download="{{ $result['downloadName'] }}" class="fp-btn fp-btn--primary fp-btn--small">
                                    <span>Download optimized image</span>
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                        <polyline points="7 10 12 15 17 10" />
                                        <line x1="12" x2="12" y1="15" y2="3" />
                                    </svg>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section id="image-savings" class="fp-section fp-section--wide fp-section--rule" aria-labelledby="image-savings-title">
        <div class="container fp-simsheet">
            <div>
                <h2 id="image-savings-title">See the saving first</h2>
                <p class="fp-lead">Move the slider. The estimate updates.</p>
            </div>
            <div>
                <div id="image-savings-mount" wire:ignore></div>
            </div>
        </div>
    </section>

    @include('partials.tool-highlights', ['appName' => config('app.name', 'Fastprune')])
</div>
