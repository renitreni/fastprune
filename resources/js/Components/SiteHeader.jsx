import { useState } from 'react';
import { Link, usePage } from '@inertiajs/react';
import { Menu, Scissors, X } from 'lucide-react';
import ThemeToggle from './ThemeToggle';

export default function SiteHeader({ appName = 'Fastprune', routes = {}, isDark, onToggleTheme }) {
    const [mobileOpen, setMobileOpen] = useState(false);
    const page = usePage();
    const currentPath = (page.url || '/').split('?')[0];
    const isActive = (href) => currentPath === href;

    const links = [
        { key: 'image', label: 'Images', href: routes.image || '/image' },
        { key: 'pdf', label: 'PDF', href: routes.pdf || '/pdf' },
        { key: 'zip', label: 'ZIP', href: routes.zip || '/zip' },
        { key: 'minify', label: 'JS / CSS', href: routes.minify || '/minify' },
        { key: 'about', label: 'About', href: routes.about || '/about' },
        { key: 'contact', label: 'Contact', href: routes.contact || '/contact' },
    ];

    const openPreview = (event, key) => {
        if (
            event.defaultPrevented ||
            event.button !== 0 ||
            event.metaKey ||
            event.ctrlKey ||
            event.shiftKey ||
            event.altKey
        ) return;

        event.preventDefault();
        window.dispatchEvent(new CustomEvent('fp:open-nav-dialog', {
            detail: { key, trigger: event.currentTarget },
        }));
    };

    return (
        <header className="fp-nav">
            <div className="container fp-nav__bar">
                <Link
                    href={routes.home || '/'}
                    className="fp-brand"
                >
                    <span className="fp-brand__mark">
                        <Scissors className="h-4 w-4" aria-hidden="true" />
                    </span>
                    <span>{appName}</span>
                </Link>

                <nav aria-label="Main navigation" className="fp-navlinks">
                    {links.map((item) => (
                        <Link
                            key={item.label}
                            href={item.href}
                            className="fp-navlink"
                            data-nav-dialog={item.key}
                            aria-haspopup="dialog"
                            aria-controls="fp-nav-dialog"
                            aria-current={isActive(item.href) ? 'page' : undefined}
                            onClick={(event) => openPreview(event, item.key)}
                        >
                            {item.label}
                        </Link>
                    ))}
                </nav>

                <div className="fp-nav__actions">
                    <ThemeToggle isDark={isDark} onToggle={onToggleTheme} />
                    <a
                        href={routes.image || '/image'}
                        className="fp-btn fp-btn--primary fp-btn--small fp-navcta"
                    >
                        Compress images
                    </a>
                    <button
                        type="button"
                        onClick={() => setMobileOpen((prev) => !prev)}
                        aria-label="Toggle navigation menu"
                        aria-expanded={mobileOpen}
                        aria-controls="site-mobile-nav"
                        className="fp-iconbtn fp-navtoggle"
                    >
                        {mobileOpen ? <X className="h-4 w-4" aria-hidden="true" /> : <Menu className="h-4 w-4" aria-hidden="true" />}
                    </button>
                </div>
            </div>

            {mobileOpen && (
                <div id="site-mobile-nav" className="fp-mobile">
                    <nav aria-label="Mobile navigation" className="flex flex-col">
                        {links.map((item) => (
                            <Link
                                key={item.label}
                                href={item.href}
                                onClick={(event) => {
                                    setMobileOpen(false);
                                    openPreview(event, item.key);
                                }}
                                className="text-[var(--color-ink)]"
                                data-nav-dialog={item.key}
                                aria-haspopup="dialog"
                                aria-controls="fp-nav-dialog"
                                aria-current={isActive(item.href) ? 'page' : undefined}
                            >
                                {item.label}
                            </Link>
                        ))}
                    </nav>
                </div>
            )}
        </header>
    );
}
