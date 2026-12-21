import { useState } from 'react';
import { Link } from '@inertiajs/react';
import { Menu, Scissors, X } from 'lucide-react';
import ThemeToggle from './ThemeToggle';

export default function SiteHeader({ appName = 'Fastprune', routes = {}, isDark, onToggleTheme }) {
    const [mobileOpen, setMobileOpen] = useState(false);

    const toolLinks = [
        { label: 'Images', href: routes.image || '/image' },
        { label: 'PDF', href: routes.pdf || '/pdf' },
        { label: 'ZIP', href: routes.zip || '/zip' },
        { label: 'JS/CSS', href: routes.minify || '/minify' },
    ];

    return (
        <header className="sticky top-0 z-40 border-b border-[var(--fp-border)] bg-[var(--fp-bg)]/85 backdrop-blur-md">
            <div className="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
                <Link
                    href={routes.home || '/'}
                    className="flex items-center gap-2.5 font-display text-lg font-bold tracking-tight text-[var(--fp-text)]"
                >
                    <span className="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-600 text-white shadow-sm shadow-emerald-600/30">
                        <Scissors className="h-4 w-4" aria-hidden="true" />
                    </span>
                    <span>{appName}</span>
                </Link>

                <nav aria-label="Main navigation" className="hidden items-center gap-1 md:flex">
                    {toolLinks.map((item) => (
                        <a
                            key={item.label}
                            href={item.href}
                            className="rounded-lg px-3 py-2 text-sm font-medium text-[var(--fp-text-muted)] transition-colors hover:bg-[var(--fp-surface-muted)] hover:text-[var(--fp-text)]"
                        >
                            {item.label}
                        </a>
                    ))}
                    <Link
                        href={routes.about || '/about'}
                        className="rounded-lg px-3 py-2 text-sm font-medium text-[var(--fp-text-muted)] transition-colors hover:bg-[var(--fp-surface-muted)] hover:text-[var(--fp-text)]"
                    >
                        About
                    </Link>
                    <Link
                        href={routes.contact || '/contact'}
                        className="rounded-lg px-3 py-2 text-sm font-medium text-[var(--fp-text-muted)] transition-colors hover:bg-[var(--fp-surface-muted)] hover:text-[var(--fp-text)]"
                    >
                        Contact
                    </Link>
                </nav>

                <div className="flex items-center gap-2">
                    <ThemeToggle isDark={isDark} onToggle={onToggleTheme} />
                    <a
                        href={routes.image || '/image'}
                        className="hidden rounded-lg bg-emerald-600 px-3.5 py-2 text-sm font-semibold text-white transition-colors hover:bg-emerald-500 sm:inline-flex"
                    >
                        Start Compressing
                    </a>
                    <button
                        type="button"
                        onClick={() => setMobileOpen((prev) => !prev)}
                        aria-label="Toggle navigation menu"
                        aria-expanded={mobileOpen}
                        className="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-[var(--fp-border)] bg-[var(--fp-surface)] text-[var(--fp-text)] md:hidden cursor-pointer"
                    >
                        {mobileOpen ? <X className="h-4 w-4" /> : <Menu className="h-4 w-4" />}
                    </button>
                </div>
            </div>

            {mobileOpen && (
                <div className="border-t border-[var(--fp-border)] bg-[var(--fp-surface)] px-4 py-4 md:hidden">
                    <div className="flex flex-col gap-1">
                        {toolLinks.map((item) => (
                            <a
                                key={item.label}
                                href={item.href}
                                className="rounded-lg px-3 py-2.5 text-sm font-medium text-[var(--fp-text)] hover:bg-[var(--fp-surface-muted)]"
                            >
                                {item.label} Compressor
                            </a>
                        ))}
                        <Link
                            href={routes.about || '/about'}
                            onClick={() => setMobileOpen(false)}
                            className="rounded-lg px-3 py-2.5 text-sm font-medium text-[var(--fp-text)] hover:bg-[var(--fp-surface-muted)]"
                        >
                            About
                        </Link>
                        <Link
                            href={routes.contact || '/contact'}
                            onClick={() => setMobileOpen(false)}
                            className="rounded-lg px-3 py-2.5 text-sm font-medium text-[var(--fp-text)] hover:bg-[var(--fp-surface-muted)]"
                        >
                            Contact
                        </Link>
                    </div>
                </div>
            )}
        </header>
    );
}