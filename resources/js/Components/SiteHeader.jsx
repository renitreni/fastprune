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
        { label: 'Images', href: routes.image || '/image' },
        { label: 'PDF', href: routes.pdf || '/pdf' },
        { label: 'ZIP', href: routes.zip || '/zip' },
        { label: 'JS / CSS', href: routes.minify || '/minify' },
        { label: 'About', href: routes.about || '/about' },
        { label: 'Contact', href: routes.contact || '/contact' },
    ];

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
                            aria-current={isActive(item.href) ? 'page' : undefined}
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
                                onClick={() => setMobileOpen(false)}
                                className="text-[var(--color-ink)]"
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
