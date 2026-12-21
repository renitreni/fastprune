import { Link } from '@inertiajs/react';
import { CheckCircle2, Lock, ShieldCheck } from 'lucide-react';
import { HOW_IT_WORKS_STEPS } from '../data/landingData';

const PRIVACY_POINTS = [
    'Encrypted HTTPS / TLS 1.3 transfer for every upload and download',
    'Uploaded & optimized files automatically deleted after 24 hours',
    'We never view, inspect, share, or train on your file contents',
    'Zero registration, zero tracking pixels, zero invasive cookies',
];

export function WorkflowSection() {
    return (
        <section className="border-y border-[var(--fp-border)] bg-[var(--fp-surface)] py-20 sm:py-24">
            <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div className="mb-12 max-w-2xl">
                    <p className="font-mono text-xs font-semibold uppercase tracking-widest text-[var(--fp-accent)]">
                        3-Step Workflow
                    </p>
                    <h2 className="mt-2 font-display text-3xl font-bold tracking-tight sm:text-4xl">
                        From bloated to blazing fast in seconds
                    </h2>
                </div>

                <div className="grid gap-6 md:grid-cols-3">
                    {HOW_IT_WORKS_STEPS.map((item) => (
                        <div key={item.step} className="rounded-2xl border border-[var(--fp-border)] bg-[var(--fp-bg)] p-6">
                            <span className="font-mono text-2xl font-bold text-[var(--fp-accent)]">{item.step}</span>
                            <h3 className="mt-4 font-display text-xl font-bold">{item.title}</h3>
                            <p className="mt-2 text-sm leading-relaxed text-[var(--fp-text-muted)]">{item.description}</p>
                        </div>
                    ))}
                </div>
            </div>
        </section>
    );
}

export function PrivacySection({ routes = {} }) {
    return (
        <section className="border-y border-[var(--fp-border)] bg-[var(--fp-surface)] py-20 sm:py-24">
            <div className="mx-auto grid max-w-7xl items-center gap-10 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
                <div className="lg:col-span-7">
                    <p className="font-mono text-xs font-semibold uppercase tracking-widest text-[var(--fp-accent)]">
                        Privacy Architecture
                    </p>
                    <h2 className="mt-2 font-display text-3xl font-bold tracking-tight sm:text-4xl">
                        Built for sensitive files. Deleted on schedule.
                    </h2>
                    <p className="mt-3 text-base text-[var(--fp-text-muted)]">
                        You shouldn&apos;t trade privacy for smaller files. Every upload is isolated and purged automatically.
                    </p>
                    <ul className="mt-6 space-y-3">
                        {PRIVACY_POINTS.map((point) => (
                            <li key={point} className="flex items-start gap-3 text-sm text-[var(--fp-text)]">
                                <CheckCircle2 className="mt-0.5 h-4 w-4 shrink-0 text-[var(--fp-accent)]" aria-hidden="true" />
                                <span>{point}</span>
                            </li>
                        ))}
                    </ul>
                    <Link
                        href={routes.privacy || '/privacy'}
                        className="mt-7 inline-flex items-center gap-2 rounded-xl border border-[var(--fp-border-strong)] px-4 py-2.5 text-sm font-semibold transition-colors hover:border-[var(--fp-accent)] hover:text-[var(--fp-accent)]"
                    >
                        <ShieldCheck className="h-4 w-4" aria-hidden="true" />
                        <span>Read Privacy Policy</span>
                    </Link>
                </div>

                <div className="lg:col-span-5">
                    <div className="rounded-2xl border border-[var(--fp-border)] bg-[var(--fp-bg)] p-6">
                        <div className="flex items-center gap-3">
                            <span className="flex h-12 w-12 items-center justify-center rounded-xl bg-[var(--fp-accent-soft)] text-[var(--fp-accent)]">
                                <Lock className="h-6 w-6" aria-hidden="true" />
                            </span>
                            <div>
                                <p className="font-display text-lg font-bold">24-Hour Auto-Wipe</p>
                                <p className="font-mono text-xs text-[var(--fp-text-muted)]">ZERO PERMANENT RETENTION</p>
                            </div>
                        </div>
                        <div className="mt-6 space-y-3 font-mono text-xs">
                            <div className="flex justify-between rounded-lg bg-[var(--fp-surface)] px-3.5 py-2.5">
                                <span className="text-[var(--fp-text-muted)]">Transport</span>
                                <span className="font-semibold text-[var(--fp-accent)]">TLS 1.3</span>
                            </div>
                            <div className="flex justify-between rounded-lg bg-[var(--fp-surface)] px-3.5 py-2.5">
                                <span className="text-[var(--fp-text-muted)]">Tracking Cookies</span>
                                <span className="font-semibold text-[var(--fp-accent)]">0 / None</span>
                            </div>
                            <div className="flex justify-between rounded-lg bg-[var(--fp-surface)] px-3.5 py-2.5">
                                <span className="text-[var(--fp-text-muted)]">Retention Window</span>
                                <span className="font-semibold text-[var(--fp-accent)]">&le; 24 Hours</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    );
}