import { ArrowRight } from 'lucide-react';
import { USE_CASES } from '../data/landingData';

export function UseCasesSection({ appName = 'Fastprune', routes = {} }) {
    const resolveHref = (href) => {
        if (href === '/image') return routes.image || '/image';
        if (href === '/pdf') return routes.pdf || '/pdf';
        if (href === '/minify') return routes.minify || '/minify';
        return href;
    };

    return (
        <section className="fp-section">
            <div className="container">
                <div className="fp-section-head">
                    <h2>Practical speedups for every workflow</h2>
                    <p className="fp-lead">Who uses {appName}.</p>
                </div>

                <div className="fp-usecases">
                    {USE_CASES.map((item) => (
                        <article key={item.role} className="fp-usecase">
                            <span className="fp-usecase__role">{item.role}</span>
                            <h3>{item.headline}</h3>
                            <p className="fp-usecase__desc">{item.description}</p>
                            <div className="fp-usecase__foot">
                                <p className="fp-usecase__metric">{item.metric}</p>
                                <a
                                    href={resolveHref(item.href)}
                                    className="fp-link"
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
        <section className="fp-close">
            <div className="container fp-close__inner">
                <div className="fp-close__head">
                    <h2>Stop sending oversized files.</h2>
                </div>
                <div className="fp-close__body">
                    <p className="fp-lead">
                        Compress images, PDFs, ZIPs, and code for free with {appName}: no registration, no watermarks, no friction.
                    </p>
                    <div className="fp-close__actions">
                        <a
                            href={routes.image || '/image'}
                            className="fp-btn fp-btn--primary"
                        >
                            <span>Start compressing images</span>
                            <ArrowRight className="h-4 w-4" aria-hidden="true" />
                        </a>
                        <a
                            href={routes.pdf || '/pdf'}
                            className="fp-link"
                        >
                            <span>Compress PDFs</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    );
}
