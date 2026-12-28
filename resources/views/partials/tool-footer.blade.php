<footer class="fp-footer">
    <div class="container fp-footer__inner">
        <div class="fp-footer__brand">
            <a href="{{ route('home') }}" class="fp-brand">
                <span class="fp-brand__mark">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="6" cy="6" r="3" />
                        <path d="M8.12 8.12 12 12" />
                        <path d="M20 4 8.12 15.88" />
                        <circle cx="6" cy="18" r="3" />
                        <path d="M14.8 14.8 20 20" />
                    </svg>
                </span>
                <span>{{ $appName }}</span>
            </a>
            <p>
                Fast, free, privacy-first file compression for images, PDFs, ZIP archives, and web code. No registration required.
            </p>
            <p class="fp-footer__note inline-flex items-center gap-2">
                <svg class="h-3.5 w-3.5 text-[var(--color-accent)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z" />
                    <path d="m9 12 2 2 4-4" />
                </svg>
                <span>Files auto-deleted after 24 hours</span>
            </p>
            <p class="fp-footer__contact">
                <a href="mailto:{{ config('site.contact_email') }}">{{ config('site.contact_email') }}</a>
            </p>
            @if (! empty(config('site.same_as', [])))
                <p class="fp-footer__social">
                    @foreach (config('site.same_as', []) as $profile)
                        <a href="{{ $profile }}" rel="me noopener" target="_blank">{{ parse_url($profile, PHP_URL_HOST) }}</a>
                    @endforeach
                </p>
            @endif
        </div>

        <div class="fp-footer__cols">
            <div>
                <p class="fp-footer__label">Tools</p>
                <ul>
                    <li><a href="{{ route('image') }}">Image Compressor</a></li>
                    <li><a href="{{ route('pdf') }}">PDF Optimizer</a></li>
                    <li><a href="{{ route('zip') }}">ZIP Compressor</a></li>
                    <li><a href="{{ route('minify') }}">JS/CSS Minifier</a></li>
                </ul>
            </div>

            <div>
                <p class="fp-footer__label">Company &amp; Legal</p>
                <ul>
                    <li><a href="{{ route('about') }}">About</a></li>
                    <li><a href="{{ route('contact') }}">Contact</a></li>
                    <li><a href="{{ route('privacy') }}">Privacy Policy</a></li>
                    <li><a href="{{ route('terms') }}">Terms of Service</a></li>
                    <li><a href="{{ route('cookies') }}">Cookie Policy</a></li>
                    <li><a href="{{ route('refund') }}">Refund Policy</a></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="container fp-footer__legal">
        &copy; {{ date('Y') }} <strong class="font-medium">{{ $appName }}</strong>
    </div>
</footer>
