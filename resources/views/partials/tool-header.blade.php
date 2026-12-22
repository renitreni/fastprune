<header
    class="fp-nav"
    x-data="{ open: false }"
    x-on:keydown.escape.window="open = false"
    x-on:fp:nav-dialog-open.window="open = false"
>
    <div class="container fp-nav__bar">
        <a
            href="{{ route('home') }}"
            class="fp-brand"
            aria-label="{{ $appName }} Homepage"
        >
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

        <nav aria-label="Main navigation" class="fp-navlinks">
            @foreach ($toolTabs as $tab)
                <a
                    href="{{ route($tab['route']) }}"
                    class="fp-navlink"
                    data-nav-dialog="{{ $tab['route'] }}"
                    aria-haspopup="dialog"
                    aria-controls="fp-nav-dialog"
                    @if (request()->routeIs($tab['route'])) aria-current="page" @endif
                >{{ $tab['shortLabel'] }}</a>
            @endforeach
            <a href="{{ route('about') }}" class="fp-navlink" data-nav-dialog="about" aria-haspopup="dialog" aria-controls="fp-nav-dialog">About</a>
            <a href="{{ route('contact') }}" class="fp-navlink" data-nav-dialog="contact" aria-haspopup="dialog" aria-controls="fp-nav-dialog">Contact</a>
        </nav>

        <div class="fp-nav__actions">
            <button
                type="button"
                id="fp-theme-toggle"
                aria-label="Toggle light and dark theme"
                class="fp-iconbtn cursor-pointer"
            >
                <svg class="hidden h-4 w-4 dark:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="4" />
                    <path d="M12 2v2" /><path d="M12 20v2" /><path d="m4.93 4.93 1.41 1.41" /><path d="m17.66 17.66 1.41 1.41" /><path d="M2 12h2" /><path d="M20 12h2" /><path d="m6.34 17.66-1.41 1.41" /><path d="m19.07 4.93-1.41 1.41" />
                </svg>
                <svg class="block h-4 w-4 dark:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z" />
                </svg>
            </button>

            <a href="{{ route('home') }}" class="fp-btn fp-btn--primary fp-btn--small fp-navcta">All tools</a>

            <button
                type="button"
                x-on:click="open = ! open"
                x-bind:aria-expanded="open.toString()"
                aria-expanded="false"
                aria-controls="tool-mobile-nav"
                aria-label="Toggle navigation menu"
                class="fp-iconbtn fp-navtoggle"
            >
                <svg x-show="!open" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 5h16" /><path d="M4 12h16" /><path d="M4 19h16" />
                </svg>
                <svg x-show="open" x-cloak class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M18 6 6 18" /><path d="m6 6 12 12" />
                </svg>
            </button>
        </div>
    </div>

    <div id="tool-mobile-nav" x-show="open" x-cloak class="fp-mobile">
        <nav aria-label="Mobile navigation" class="flex flex-col">
            @foreach ($toolTabs as $tab)
                <a
                    href="{{ route($tab['route']) }}"
                    class="text-[var(--color-ink)]"
                    data-nav-dialog="{{ $tab['route'] }}"
                    aria-haspopup="dialog"
                    aria-controls="fp-nav-dialog"
                    @if (request()->routeIs($tab['route'])) aria-current="page" @endif
                >{{ $tab['label'] }}</a>
            @endforeach
            <a href="{{ route('about') }}" class="text-[var(--color-ink)]" data-nav-dialog="about" aria-haspopup="dialog" aria-controls="fp-nav-dialog">About</a>
            <a href="{{ route('contact') }}" class="text-[var(--color-ink)]" data-nav-dialog="contact" aria-haspopup="dialog" aria-controls="fp-nav-dialog">Contact</a>
        </nav>
    </div>
</header>
