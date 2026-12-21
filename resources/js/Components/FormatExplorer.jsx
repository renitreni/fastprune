import { useState } from 'react';
import { ArrowRight } from 'lucide-react';
import { FORMAT_GROUPS } from '../data/landingData';

export default function FormatExplorer({ routes = {} }) {
    const [activeGroupId, setActiveGroupId] = useState(FORMAT_GROUPS[0].id);
    const activeGroup = FORMAT_GROUPS.find((g) => g.id === activeGroupId) ?? FORMAT_GROUPS[0];

    const routeMap = {
        '/image': routes.image || '/image',
        '/pdf': routes.pdf || '/pdf',
        '/minify': routes.minify || '/minify',
    };

    return (
        <section id="formats" className="py-20 sm:py-24">
            <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div className="mb-10 flex flex-col justify-between gap-6 md:flex-row md:items-end">
                    <div className="max-w-xl">
                        <p className="font-mono text-xs font-semibold uppercase tracking-widest text-[var(--fp-accent)]">
                            Supported Formats
                        </p>
                        <h2 className="mt-2 font-display text-3xl font-bold tracking-tight sm:text-4xl">
                            Built for every web &amp; office asset
                        </h2>
                    </div>

                    <div className="inline-flex flex-wrap gap-2 rounded-xl border border-[var(--fp-border)] bg-[var(--fp-surface)] p-1.5" role="tablist" aria-label="Filter supported formats">
                        {FORMAT_GROUPS.map((group) => {
                            const selected = group.id === activeGroup.id;
                            return (
                                <button
                                    key={group.id}
                                    type="button"
                                    role="tab"
                                    aria-selected={selected}
                                    onClick={() => setActiveGroupId(group.id)}
                                    className={`rounded-lg px-3.5 py-2 text-xs font-semibold transition-colors cursor-pointer sm:text-sm ${
                                        selected
                                            ? 'bg-emerald-600 text-white'
                                            : 'text-[var(--fp-text-muted)] hover:text-[var(--fp-text)]'
                                    }`}
                                >
                                    {group.label}
                                </button>
                            );
                        })}
                    </div>
                </div>

                <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    {activeGroup.formats.map((item) => (
                        <div key={item.ext} className="fp-card rounded-xl p-5">
                            <span className="inline-block rounded-md bg-[var(--fp-accent-soft)] px-2.5 py-1 font-mono text-xs font-semibold text-[var(--fp-accent)]">
                                {item.ext}
                            </span>
                            <p className="mt-3 text-sm text-[var(--fp-text-muted)]">{item.note}</p>
                        </div>
                    ))}
                </div>

                <div className="mt-6">
                    <a
                        href={routeMap[activeGroup.toolHref] || activeGroup.toolHref}
                        className="inline-flex items-center gap-2 text-sm font-semibold text-[var(--fp-accent)] hover:underline"
                    >
                        <span>Open {activeGroup.label} optimizer</span>
                        <ArrowRight className="h-4 w-4" aria-hidden="true" />
                    </a>
                </div>
            </div>
        </section>
    );
}