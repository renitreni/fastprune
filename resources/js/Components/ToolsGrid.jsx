import { ArrowUpRight } from 'lucide-react';
import { TOOLS } from '../data/landingData';

export default function ToolsGrid({ routes = {} }) {
    return (
        <section id="tools" className="fp-section fp-section--wide">
            <div className="container">
                <div className="fp-section-head">
                    <h2>Four specialized engines. Zero friction.</h2>
                    <p className="fp-lead">Pick your file type. No account, no quota.</p>
                </div>

                <ol className="fp-register" data-testid="tools-grid">
                    {TOOLS.map((tool) => {
                        const href = routes[tool.routeKey] || tool.href;

                        return (
                            <li key={tool.id} className="fp-register__row">
                                <div>
                                    <h3>{tool.name}</h3>
                                    <span className="fp-register__formats">{tool.formats.join(', ')}</span>
                                </div>

                                <div>
                                    <p className="fp-register__desc">{tool.tagline}</p>
                                    <ul className="fp-register__highlights">
                                        {tool.highlights.map((item) => (
                                            <li key={item}>{item}</li>
                                        ))}
                                    </ul>
                                </div>

                                <p className="fp-register__claim">{tool.badge}</p>

                                <a href={href} className="fp-link fp-register__cta">
                                    <span>{tool.ctaLabel}</span>
                                    <ArrowUpRight className="h-4 w-4" aria-hidden="true" />
                                </a>
                            </li>
                        );
                    })}
                </ol>

                <p className="fp-register__note">All four tools are free. No watermarks.</p>
            </div>
        </section>
    );
}
