import { ArrowRight, Zap } from 'lucide-react';
import { USE_CASES } from '../data/landingData';

export function UseCasesSection({ appName = 'Fastprune', routes = {} }) {
    const resolveHref = (href) => {
        if (href === '/image') return routes.image || '/image';
        if (href === '/pdf') return routes.pdf || '/pdf';
        if (href === '/minify') return routes.minify || '/minify';
        return href;
    };

    return (
        <section className="py-20 sm:py-24">
            <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div className="mb-12 max-w-2xl">
                    <p className="font-mono text-xs font-semibold uppercase tracking-widest text-[var(--fp-accent)]">
                        Who Uses {appName}
                    </p>
                    <h2 className="mt-2 font-display text-3xl font-bold tracking-tight sm:text-4xl">
                        Practical speedups for every workflow
                    </h2>
                </div>

                <div className="grid gap-6 md:grid-cols-3">
                    {USE_CASES.map((item) => (
                        <article key={item.role} className="fp-card flex flex-col justify-between rounded-2xl p-6">
                            <div>
                                <span className="font-mono text-xs font-semibold text-[var(--fp-accent)]">{item.role}</span>
                                <h3 className="mt-2 font-display text-xl font-bold">{item.headline}</h3>
                                <p className="mt-3 text-sm leading-relaxed text-[var(--fp-text-muted)]">{item.description}</p>
                            </div>
                            <div className="mt-6 border-t border-[var(--fp-border)] pt-4">
                                <p className="font-mono text-xs font-semibold text-[var(--fp-text)]">{item.metric}</p>
                                <a
                                    href={resolveHref(item.href)}
                                    className="mt-2 inline-flex items-center gap-1.5 text-sm font-semibold text-[var(--fp-accent)] hover:underline"
                                >
                                    <span>{item.cta}</span>
                                    <ArrowRight className="h-3.5 w-3.5" aria-hidden="true" />
                                </a>
                            </div>
                        </article>
                    ))}
                </div>
            </div>
        </section>
    );
}

export function FinalCtaSection({ appName = 'Fastprune', routes = {} }) {
    return (
        <section className="py-20 sm:py-24">
            <div className="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
                <div className="relative overflow-hidden rounded-3xl border border-emerald-500/30 bg-emerald-950 px-6 py-14 text-center text-white shadow-2xl sm:px-12">
                    <div className="mx-auto inline-flex items-center gap-2 rounded-full bg-emerald-500/20 px-3.5 py-1 font-mono text-xs font-semibold text-emerald-300">
                        <Zap className="h-3.5 w-3.5" aria-hidden="true" />
                        <span>Ready in one click</span>
                    </div>
                    <h2 className="mt-4 font-display text-3xl font-extrabold tracking-tight sm:text-4xl">
                        Stop sending oversized files.
                    </h2>
                    <p className="mx-auto mt-3 max-w-xl text-sm text-emerald-100/80 sm:text-base">
                        Compress images, PDFs, ZIPs, and code for free with {appName}—no registration, no watermarks, no friction.
                    </p>
                    <div className="mt-8 flex flex-wrap justify-center gap-3">
                        <a
                            href={routes.image || '/image'}
                            className="inline-flex items-center gap-2 rounded-xl bg-emerald-500 px-6 py-3.5 text-sm font-semibold text-emerald-950 transition-colors hover:bg-emerald-400"
                        >
                            <span>Start Compressing Images</span>
                            <ArrowRight className="h-4 w-4" aria-hidden="true" />
                        </a>
                        <a
                            href={routes.pdf || '/pdf'}
                            className="inline-flex items-center gap-2 rounded-xl border border-emerald-400/40 px-6 py-3.5 text-sm font-semibold text-white transition-colors hover:bg-emerald-900"
                        >
                            <span>Compress PDFs</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    );
}