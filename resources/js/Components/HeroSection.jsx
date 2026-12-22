import { ArrowRight } from 'lucide-react';
import { TRUST_PILLARS } from '../data/landingData';
import CompressionStage from '../stageshow/CompressionStage';

export default function HeroSection({ routes = {} }) {
    return (
        <section className="fp-hero fp-sheet-grid">
            <div className="container fp-hero__grid">
                <div className="fp-hero__copy">
                    <h1 className="fp-hero__title">Your files. Just lighter.</h1>

                    <p className="fp-lead fp-hero__lead">
                        Shrink images, PDFs, ZIPs and code by up to 80%.
                    </p>

                    <div className="fp-hero__actions">
                        <a href={routes.image || '/image'} className="fp-btn fp-btn--primary">
                            <span>Compress images</span>
                            <ArrowRight className="h-4 w-4" aria-hidden="true" />
                        </a>
                        <a href="#tools" className="fp-link">
                            <span>See all four tools</span>
                        </a>
                    </div>

                    <dl className="fp-hero__facts">
                        {TRUST_PILLARS.map((item) => (
                            <div key={item.label}>
                                <dt>{item.label}</dt>
                                <dd>{item.value}</dd>
                            </div>
                        ))}
                    </dl>
                </div>

                <div className="fp-hero__stage">
                    <CompressionStage />
                </div>
            </div>
        </section>
    );
}
