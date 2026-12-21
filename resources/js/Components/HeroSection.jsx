import { ArrowRight, Sparkles } from 'lucide-react';
import { TRUST_PILLARS } from '../data/landingData';
import CompressionSimulator from './CompressionSimulator';

export default function HeroSection({ routes = {} }) {
    return (
        <section className="fp-grid-bg fp-radial-glow relative overflow-hidden border-b border-[var(--fp-border)]">
            <div className="mx-auto grid max-w-7xl items-center gap-12 px-4 py-16 sm:px-6 sm:py-24 lg:grid-cols-12 lg:px-8">
                <div className="fp-reveal lg:col-span-6">
                    <div className="mb-6 inline-flex items-center gap-2 rounded-full border border-[var(--fp-border)] bg-[var(--fp-surface)] px-3.5 py-1.5 text-xs font-semibold text-[var(--fp-text-muted)] shadow-sm">
                        <Sparkles className="h-3.5 w-3.5 text-[var(--fp-accent)]" aria-hidden="true" />
                        <span>Free online optimizer · Up to 200MB · No signup</span>
                    </div>

                    <h1 className="font-display text-4xl font-extrabold leading-[1.06] tracking-tight sm:text-5xl lg:text-6xl">
                        Your files. <span className="text-[var(--fp-accent)]">Just lighter.</span>
                    </h1>

                    <p className="mt-5 max-w-xl text-base leading-relaxed text-[var(--fp-text-muted)] sm:text-lg">
                        Shrink heavy JPGs, PNGs, PDFs, ZIP bundles, and JS/CSS assets by up to 80% without losing crisp quality. Drop a file, prune the bloat, download in seconds.
                    </p>

                    <div className="mt-8 flex flex-wrap items-center gap-3">
                        <a
                            href={routes.image || '/image'}
                            className="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-6 py-3.5 text-sm font-semibold text-white shadow-lg shadow-emerald-600/20 transition-all hover:bg-emerald-500"
                        >
                            <span>Compress Images</span>
                            <ArrowRight className="h-4 w-4" aria-hidden="true" />
                        </a>
                        <a
                            href={routes.pdf || '/pdf'}
                            className="inline-flex items-center gap-2 rounded-xl border border-[var(--fp-border-strong)] bg-[var(--fp-surface)] px-6 py-3.5 text-sm font-semibold text-[var(--fp-text)] transition-colors hover:border-[var(--fp-accent)] hover:text-[var(--fp-accent)]"
                        >
                            <span>Optimize PDFs</span>
                        </a>
                        <a
                            href="#tools"
                            className="inline-flex items-center px-3 py-2 text-sm font-semibold text-[var(--fp-text-muted)] hover:text-[var(--fp-accent)]"
                        >
                            View all 4 tools &darr;
                        </a>
                    </div>

                    <dl className="mt-10 grid grid-cols-2 gap-4 border-t border-[var(--fp-border)] pt-6 sm:grid-cols-4">
                        {TRUST_PILLARS.map((item) => (
                            <div key={item.label}>
                                <dt className="text-xs text-[var(--fp-text-muted)]">{item.label}</dt>
                                <dd className="mt-0.5 font-mono text-base font-bold text-[var(--fp-text)]">{item.value}</dd>
                            </div>
                        ))}
                    </dl>
                </div>

                <div className="fp-reveal fp-reveal-delay-1 lg:col-span-6">
                    <CompressionSimulator routes={routes} />
                </div>
            </div>
        </section>
    );
}