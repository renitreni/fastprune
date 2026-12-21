import { useState } from 'react';
import { ArrowRight, Code2, FileArchive, FileText, Image as ImageIcon, Sparkles } from 'lucide-react';
import { TOOLS } from '../data/landingData';
import { calculateCompressionEstimate, formatFileSize } from '../utils/compression';
import SizeBar from './SizeBar';

const ICONS = { image: ImageIcon, pdf: FileText, zip: FileArchive, minify: Code2 };

export default function CompressionSimulator({ routes = {} }) {
    const [selectedId, setSelectedId] = useState(TOOLS[0].id);
    const [strength, setStrength] = useState(75);

    const tool = TOOLS.find((t) => t.id === selectedId) ?? TOOLS[0];
    const est = calculateCompressionEstimate(tool.originalSizeKb, strength, tool.minReductionPct, tool.maxReductionPct);
    const href = routes[tool.routeKey] || tool.href;
    const barPct = Math.max(8, Math.round((est.compressedSizeKb / est.originalSizeKb) * 100));

    return (
        <div className="fp-card rounded-2xl p-5 shadow-2xl sm:p-6" data-testid="compression-simulator">
            <div className="mb-4 flex items-center justify-between gap-2 border-b border-[var(--fp-border)] pb-4">
                <div className="flex items-center gap-2">
                    <span className="h-2.5 w-2.5 rounded-full bg-emerald-500" aria-hidden="true" />
                    <span className="font-mono text-xs uppercase tracking-wider text-[var(--fp-text-muted)]">
                        Savings Preview
                    </span>
                </div>
                <span className="inline-flex items-center gap-1 rounded-full bg-[var(--fp-accent-soft)] px-2.5 py-0.5 font-mono text-xs font-semibold text-[var(--fp-accent)]">
                    <Sparkles className="h-3 w-3" aria-hidden="true" />
                    -{est.savingsPct}% saved
                </span>
            </div>

            <div role="tablist" aria-label="Select file type to preview" className="mb-5 grid grid-cols-2 gap-2 sm:grid-cols-4">
                {TOOLS.map((item) => {
                    const Icon = ICONS[item.id];
                    const active = item.id === tool.id;
                    return (
                        <button
                            key={item.id}
                            type="button"
                            role="tab"
                            aria-selected={active}
                            onClick={() => setSelectedId(item.id)}
                            className={`flex items-center justify-center gap-1.5 rounded-xl border px-2 py-2 text-xs font-semibold cursor-pointer ${
                                active
                                    ? 'border-[var(--fp-accent)] bg-[var(--fp-accent-soft)] text-[var(--fp-accent)]'
                                    : 'border-[var(--fp-border)] bg-[var(--fp-surface-muted)] text-[var(--fp-text-muted)]'
                            }`}
                        >
                            <Icon className="h-3.5 w-3.5 shrink-0" aria-hidden="true" />
                            <span>{item.shortName}</span>
                        </button>
                    );
                })}
            </div>

            <div className="space-y-3 rounded-xl border border-[var(--fp-border)] bg-[var(--fp-surface-muted)] p-4">
                <div className="flex flex-wrap justify-between gap-2 font-mono text-xs">
                    <span className="font-medium" data-testid="simulator-filename">{tool.sampleFile}</span>
                    <span className="text-[var(--fp-text-muted)]">Saved {formatFileSize(est.savedKb)}</span>
                </div>
                <SizeBar label="Original" value={formatFileSize(est.originalSizeKb)} widthPct={100} />
                <SizeBar
                    label="After Fastprune"
                    value={formatFileSize(est.compressedSizeKb)}
                    widthPct={barPct}
                    accent
                    valueTestId="simulator-compressed-size"
                />
            </div>

            <div className="mt-4">
                <div className="mb-2 flex justify-between text-xs">
                    <label htmlFor="compression-strength" className="font-medium text-[var(--fp-text-muted)]">
                        Optimization level
                    </label>
                    <span className="font-mono font-semibold">{strength}%</span>
                </div>
                <input
                    id="compression-strength"
                    type="range"
                    min="0"
                    max="100"
                    value={strength}
                    onChange={(e) => setStrength(Number(e.target.value))}
                    className="fp-slider w-full"
                />
                <div className="mt-1 flex justify-between font-mono text-[11px] text-[var(--fp-text-muted)]">
                    <span>Balanced</span>
                    <span>Maximum prune</span>
                </div>
            </div>

            <a
                href={href}
                data-testid="simulator-launch-cta"
                className="mt-5 flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-3 text-sm font-semibold text-white hover:bg-emerald-500"
            >
                <span>{tool.ctaLabel} Now — Free</span>
                <ArrowRight className="h-4 w-4" aria-hidden="true" />
            </a>
        </div>
    );
}