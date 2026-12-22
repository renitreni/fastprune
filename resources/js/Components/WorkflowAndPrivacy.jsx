import { Link } from '@inertiajs/react';
import { Check, Lock } from 'lucide-react';
import { HOW_IT_WORKS_STEPS } from '../data/landingData';

const PRIVACY_POINTS = [
    'Encrypted HTTPS / TLS 1.3 transfer for every upload and download',
    'Uploaded & optimized files automatically deleted after 24 hours',
    'We never view, inspect, share, or train on your file contents',
    'Zero registration, zero tracking pixels, zero invasive cookies',
];

export function WorkflowSection() {
    return (
        <section className="fp-section">
            <div className="container">
                <div className="fp-section-head">
                    <h2>From bloated to blazing fast in seconds</h2>
                    <p className="fp-lead">Three passes, no account.</p>
                </div>

                <ol className="fp-steps">
                    {HOW_IT_WORKS_STEPS.map((item) => (
                        <li key={item.step} className="fp-step">
                            <span className="fp-step__no">{item.step}</span>
                            <h3>{item.title}</h3>
                            <p>{item.description}</p>
                        </li>
                    ))}
                </ol>
            </div>
        </section>
    );
}

export function PrivacySection({ routes = {} }) {
    return (
        <section className="fp-section fp-section--wide fp-section--rule">
            <div className="container fp-privacy">
                <div className="fp-privacy__copy">
                    <h2>Built for sensitive files. Deleted on schedule.</h2>
                    <p className="fp-lead">
                        You shouldn&apos;t trade privacy for smaller files. Every upload is isolated and purged automatically.
                    </p>

                    <ul className="fp-checklist">
                        {PRIVACY_POINTS.map((point) => (
                            <li key={point}>
                                <Check className="h-4 w-4" aria-hidden="true" />
                                <span>{point}</span>
                            </li>
                        ))}
                    </ul>

                    <Link href={routes.privacy || '/privacy'} className="fp-link mt-8">
                        <span>Read Privacy Policy</span>
                    </Link>
                </div>

                <div className="fp-privacy__panel">
                    <dl className="fp-ledger">
                        <div className="fp-ledger__head">
                            <Lock className="h-5 w-5" aria-hidden="true" />
                            <div>
                                <h3>24-Hour Auto-Wipe</h3>
                                <p className="fp-ledger__sub">Zero permanent retention</p>
                            </div>
                        </div>
                        <div className="fp-ledger__row">
                            <dt>Transport</dt>
                            <dd>TLS 1.3</dd>
                        </div>
                        <div className="fp-ledger__row">
                            <dt>Tracking Cookies</dt>
                            <dd>0 / None</dd>
                        </div>
                        <div className="fp-ledger__row">
                            <dt>Retention Window</dt>
                            <dd>&le; 24 Hours</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </section>
    );
}
