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
        <section id="formats" className="fp-section">
            <div className="container">
                <div className="fp-formats__head">
                    <h2>Built for every web &amp; office asset</h2>

                    <div className="fp-tabs" role="tablist" aria-label="Filter supported formats">
                        {FORMAT_GROUPS.map((group) => {
                            const selected = group.id === activeGroup.id;
                            return (
                                <button
                                    key={group.id}
                                    type="button"
                                    role="tab"
                                    aria-selected={selected}
                                    onClick={() => setActiveGroupId(group.id)}
                                    className="fp-tab"
                                >
                                    {group.label}
                                </button>
                            );
                        })}
                    </div>
                </div>

                <div className="fp-format-grid">
                    {activeGroup.formats.map((item) => (
                        <div key={item.ext} className="fp-format">
                            <span className="fp-format__ext">{item.ext}</span>
                            <p>{item.note}</p>
                        </div>
                    ))}
                </div>

                <div className="mt-6">
                    <a
                        href={routeMap[activeGroup.toolHref] || activeGroup.toolHref}
                        className="fp-link"
                    >
                        <span>Open {activeGroup.label} optimizer</span>
                        <ArrowRight className="h-4 w-4" aria-hidden="true" />
                    </a>
                </div>
            </div>
        </section>
    );
}
