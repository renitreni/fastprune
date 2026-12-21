import { ArrowUpRight, Check, Code2, FileArchive, FileText, Image as ImageIcon } from 'lucide-react';
import { TOOLS } from '../data/landingData';

const ICONS = { image: ImageIcon, pdf: FileText, zip: FileArchive, minify: Code2 };

export default function ToolsGrid({ routes = {} }) {
    return (
        <section id="tools" className="py-20 sm:py-24">
            <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div className="mb-12 flex flex-col justify-between gap-4 md:flex-row md:items-end">
                    <div className="max-w-2xl">
                        <p className="font-mono text-xs font-semibold uppercase tracking-widest text-[var(--fp-accent)]">
                            Compression Workbench
                        </p>
                        <h2 className="mt-2 font-display text-3xl font-bold tracking-tight sm:text-4xl">
                            Four specialized engines. Zero friction.
                        </h2>
                        <p className="mt-3 text-base text-[var(--fp-text-muted)]">
                            Pick the exact optimizer for your file type—no account creation, no daily quota, and up to 200MB per file.
                        </p>
                    </div>
                    <span className="font-mono text-xs text-[var(--fp-text-muted)]">
                        ALL TOOLS 100% FREE · NO WATERMARKS
                    </span>
                </div>

                <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-4" data-testid="tools-grid">
                    {TOOLS.map((tool) => {
                        const Icon = ICONS[tool.id];
                        const href = routes[tool.routeKey] || tool.href;

                        return (
                            <article
                                key={tool.id}
                                className="fp-card fp-card-interactive flex flex-col justify-between rounded-2xl p-6"
                            >
                                <div>
                                    <div className="mb-5 flex items-center justify-between gap-2">
                                        <span className="flex h-11 w-11 items-center justify-center rounded-xl bg-[var(--fp-accent-soft)] text-[var(--fp-accent)]">
                                            <Icon className="h-5 w-5" aria-hidden="true" />
                                        </span>
                                        <span className="rounded-full border border-[var(--fp-border)] bg-[var(--fp-surface-muted)] px-2.5 py-1 font-mono text-[11px] font-semibold text-[var(--fp-accent)]">
                                            {tool.badge}
                                        </span>
                                    </div>

                                    <h3 className="font-display text-xl font-bold">{tool.name}</h3>
                                    <p className="mt-2 text-sm leading-relaxed text-[var(--fp-text-muted)]">{tool.tagline}</p>

                                    <div className="mt-4 flex flex-wrap gap-1.5">
                                        {tool.formats.slice(0, 4).map((format) => (
                                            <span
                                                key={format}
                                                className="rounded-md bg-[var(--fp-surface-muted)] px-2 py-0.5 font-mono text-[11px] font-medium text-[var(--fp-text-muted)]"
                                            >
                                                {format}
                                            </span>
                                        ))}
                                        {tool.formats.length > 4 && (
                                            <span className="rounded-md bg-[var(--fp-surface-muted)] px-2 py-0.5 font-mono text-[11px] font-medium text-[var(--fp-text-muted)]">
                                                +{tool.formats.length - 4}
                                            </span>
                                        )}
                                    </div>

                                    <ul className="mt-5 space-y-2 border-t border-[var(--fp-border)] pt-4 text-xs text-[var(--fp-text-muted)]">
                                        {tool.highlights.map((item) => (
                                            <li key={item} className="flex items-center gap-2">
                                                <Check className="h-3.5 w-3.5 shrink-0 text-[var(--fp-accent)]" aria-hidden="true" />
                                                <span>{item}</span>
                                            </li>
                                        ))}
                                    </ul>
                                </div>

                                <a
                                    href={href}
                                    className="mt-6 inline-flex w-full items-center justify-center gap-2 rounded-xl border border-[var(--fp-border-strong)] bg-[var(--fp-surface-muted)] px-4 py-2.5 text-sm font-semibold text-[var(--fp-text)] transition-colors hover:border-emerald-600 hover:bg-emerald-600 hover:text-white"
                                >
                                    <span>{tool.ctaLabel}</span>
                                    <ArrowUpRight className="h-4 w-4" aria-hidden="true" />
                                </a>
                            </article>
                        );
                    })}
                </div>
            </div>
        </section>
    );
}