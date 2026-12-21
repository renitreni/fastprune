import { Link, usePage } from '@inertiajs/react';
import { Heart, Infinity as InfinityIcon, ShieldCheck, Zap } from 'lucide-react';
import DefaultLayout from './Layouts/Default';

const VALUES = [
    { icon: ShieldCheck, title: 'Privacy', text: 'Your files are yours. We never view, share, or analyze them.' },
    { icon: Zap, title: 'Performance', text: 'Fast, precision compression without compromising visual quality.' },
    { icon: Heart, title: 'Simplicity', text: 'No bloated settings panels. Drop, prune, download.' },
    { icon: InfinityIcon, title: 'Accessibility', text: 'Free for everyone, everywhere, with zero account barriers.' },
];

export default function About({ meta = {} }) {
    const page = usePage();
    const appName = page?.props?.app?.name || 'Fastprune';
    const email = page?.props?.app?.contactEmail || 'support@example.com';
    const routes = page?.props?.routes || {};

    return (
        <DefaultLayout title={meta.title || `About ${appName}`} description={meta.metaDescription}>
            <section className="mx-auto max-w-4xl px-4 py-16 sm:px-6 lg:px-8">
                <header className="mb-12 border-b border-[var(--fp-border)] pb-8">
                    <p className="font-mono text-xs font-semibold uppercase tracking-widest text-[var(--fp-accent)]">About</p>
                    <h1 className="mt-2 font-display text-4xl font-extrabold tracking-tight">About {appName}</h1>
                    <p className="mt-3 text-lg text-[var(--fp-text-muted)]">Your files. Just lighter.</p>
                </header>

                <div className="space-y-10 text-base leading-relaxed text-[var(--fp-text-muted)]">
                    <div>
                        <h2 className="font-display text-2xl font-bold text-[var(--fp-text)]">Our Mission</h2>
                        <p className="mt-3">
                            We believe storage and speed shouldn&apos;t come at the cost of quality. Our smart compression technology helps you shrink images, PDFs, ZIP archives, and code effortlessly—saving space, accelerating websites, and keeping every detail intact.
                        </p>
                    </div>

                    <div>
                        <h2 className="font-display text-2xl font-bold text-[var(--fp-text)]">Our Values</h2>
                        <div className="mt-4 grid gap-4 sm:grid-cols-2">
                            {VALUES.map(({ icon: Icon, title, text }) => (
                                <div key={title} className="fp-card rounded-xl p-5">
                                    <Icon className="h-5 w-5 text-[var(--fp-accent)]" aria-hidden="true" />
                                    <h3 className="mt-3 font-display text-lg font-bold text-[var(--fp-text)]">{title}</h3>
                                    <p className="mt-1.5 text-sm">{text}</p>
                                </div>
                            ))}
                        </div>
                    </div>

                    <div className="fp-card rounded-2xl p-6">
                        <h2 className="font-display text-xl font-bold text-[var(--fp-text)]">Get in Touch</h2>
                        <p className="mt-2 text-sm">
                            Questions, feedback, or feature requests? Reach out through our{' '}
                            <Link href={routes.contact || '/contact'} className="font-semibold text-[var(--fp-accent)] hover:underline">
                                contact form
                            </Link>{' '}
                            or email{' '}
                            <a href={`mailto:${email}`} className="font-semibold text-[var(--fp-accent)] hover:underline">
                                {email}
                            </a>.
                        </p>
                    </div>
                </div>
            </section>
        </DefaultLayout>
    );
}