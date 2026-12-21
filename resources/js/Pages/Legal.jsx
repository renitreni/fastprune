import { Link, usePage } from '@inertiajs/react';
import DefaultLayout from './Layouts/Default';

export default function Legal({ heading, updatedAt, sections = [], meta = {} }) {
    const page = usePage();
    const appName = page?.props?.app?.name || 'Fastprune';
    const routes = page?.props?.routes || {};

    return (
        <DefaultLayout title={meta.title || `${heading} - ${appName}`} description={meta.metaDescription}>
            <article className="mx-auto max-w-4xl px-4 py-16 sm:px-6 lg:px-8">
                <header className="mb-10 border-b border-[var(--fp-border)] pb-8">
                    <p className="font-mono text-xs font-semibold uppercase tracking-widest text-[var(--fp-accent)]">Legal</p>
                    <h1 className="mt-2 font-display text-4xl font-extrabold tracking-tight">{heading}</h1>
                    {updatedAt && (
                        <p className="mt-2 font-mono text-xs text-[var(--fp-text-muted)]">Last updated: {updatedAt}</p>
                    )}
                </header>

                <div className="space-y-8">
                    {sections.map((section) => (
                        <section key={section.title} className="fp-card rounded-2xl p-6">
                            <h2 className="font-display text-xl font-bold">{section.title}</h2>
                            {section.paragraphs?.map((paragraph, idx) => (
                                <p key={idx} className="mt-3 text-sm leading-relaxed text-[var(--fp-text-muted)] sm:text-base">
                                    {paragraph}
                                </p>
                            ))}
                            {section.bullets && section.bullets.length > 0 && (
                                <ul className="mt-3 list-disc space-y-1.5 pl-5 text-sm text-[var(--fp-text-muted)] sm:text-base">
                                    {section.bullets.map((bullet) => (
                                        <li key={bullet}>{bullet}</li>
                                    ))}
                                </ul>
                            )}
                        </section>
                    ))}
                </div>

                <div className="mt-10 text-sm text-[var(--fp-text-muted)]">
                    Questions?{' '}
                    <Link href={routes.contact || '/contact'} className="font-semibold text-[var(--fp-accent)] hover:underline">
                        Contact our team
                    </Link>
                    .
                </div>
            </article>
        </DefaultLayout>
    );
}