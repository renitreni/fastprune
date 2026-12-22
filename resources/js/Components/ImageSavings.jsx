import { useState } from 'react';
import { ArrowRight } from 'lucide-react';
import { TOOLS } from '../data/landingData';
import { calculateCompressionEstimate, formatFileSize } from '../utils/compression';
import SizeBar from './SizeBar';

const IMAGE = TOOLS.find((tool) => tool.id === 'image');

export default function ImageSavings() {
    const [strength, setStrength] = useState(75);
    const est = calculateCompressionEstimate(IMAGE.originalSizeKb, strength, IMAGE.minReductionPct, IMAGE.maxReductionPct);
    const barPct = Math.max(8, Math.round((est.compressedSizeKb / est.originalSizeKb) * 100));

    return (
        <div className="fp-sim" data-testid="image-savings-simulator">
            <div className="fp-sim__head">
                <span className="fp-sim__label">Savings preview</span>
                <span className="fp-sim__save">-{est.savingsPct}% saved</span>
            </div>

            <div className="fp-sim__well">
                <div className="fp-sim__file">
                    <span>{IMAGE.sampleFile}</span>
                    <span>Saved {formatFileSize(est.savedKb)}</span>
                </div>
                <div className="fp-sim__bars">
                    <SizeBar label="Original" value={formatFileSize(est.originalSizeKb)} widthPct={100} />
                    <SizeBar
                        label="After Fastprune"
                        value={formatFileSize(est.compressedSizeKb)}
                        widthPct={barPct}
                        accent
                        valueTestId="image-savings-size"
                    />
                </div>
            </div>

            <div className="fp-sim__level">
                <div className="fp-sim__levelrow">
                    <label htmlFor="image-savings-strength">Optimization level</label>
                    <span className="font-outlier font-medium">{strength}%</span>
                </div>
                <input
                    id="image-savings-strength"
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

            <a href="#image-workspace" className="fp-btn fp-btn--primary fp-sim__cta">
                <span>Compress your images, free</span>
                <ArrowRight className="h-4 w-4" aria-hidden="true" />
            </a>
        </div>
    );
}
