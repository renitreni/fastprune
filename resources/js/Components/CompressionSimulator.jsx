import { useState } from 'react';
import { ArrowRight, Code2, FileArchive, FileText, Image as ImageIcon } from 'lucide-react';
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
        <div className="fp-sim" data-testid="compression-simulator">
            <div className="fp-sim__head">
                <span className="fp-sim__label">Savings preview</span>
                <span className="fp-sim__save">-{est.savingsPct}% saved</span>
            </div>

            <div role="tablist" aria-label="Select file type to preview" className="fp-sim__tabs">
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
                            className="fp-sim__tab"
                        >
                            <Icon className="h-3.5 w-3.5 shrink-0" aria-hidden="true" />
                            <span>{item.shortName}</span>
                        </button>
                    );
                })}
            </div>

            <div className="fp-sim__well">
                <div className="fp-sim__file">
                    <span data-testid="simulator-filename">{tool.sampleFile}</span>
                    <span>Saved {formatFileSize(est.savedKb)}</span>
                </div>
                <div className="fp-sim__bars">
                    <SizeBar label="Original" value={formatFileSize(est.originalSizeKb)} widthPct={100} />
                    <SizeBar
                        label="After Fastprune"
                        value={formatFileSize(est.compressedSizeKb)}
                        widthPct={barPct}
                        accent
                        valueTestId="simulator-compressed-size"
                    />
                </div>
            </div>

            <div className="fp-sim__level">
                <div className="fp-sim__levelrow">
                    <label htmlFor="compression-strength">Optimization level</label>
                    <span className="font-outlier font-medium">{strength}%</span>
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
                <div className="fp-sim__levelrow mt-1">
                    <span>Balanced</span>
                    <span>Maximum prune</span>
                </div>
            </div>

            <a
                href={href}
                data-testid="simulator-launch-cta"
                className="fp-btn fp-btn--primary fp-sim__cta"
            >
                <span>{tool.ctaLabel} now, free</span>
                <ArrowRight className="h-4 w-4" aria-hidden="true" />
            </a>
        </div>
    );
}
