import { useState } from 'react';
import { ChevronDown } from 'lucide-react';

export default function FaqAccordion({ items = [] }) {
    const [openId, setOpenId] = useState(items[0]?.id ?? null);

    const toggleItem = (id) => {
        setOpenId((current) => (current === id ? null : id));
    };

    return (
        <div className="divide-y divide-[var(--fp-border)] overflow-hidden rounded-2xl border border-[var(--fp-border)] bg-[var(--fp-surface)]">
            {items.map((item) => {
                const isOpen = openId === item.id;
                const panelId = `faq-panel-${item.id}`;
                const buttonId = `faq-button-${item.id}`;

                return (
                    <div key={item.id} className="group">
                        <h3>
                            <button
                                id={buttonId}
                                type="button"
                                aria-expanded={isOpen}
                                aria-controls={panelId}
                                onClick={() => toggleItem(item.id)}
                                className="flex w-full items-center justify-between gap-4 px-6 py-5 text-left font-display text-base font-semibold text-[var(--fp-text)] transition-colors hover:text-[var(--fp-accent)] cursor-pointer sm:text-lg"
                            >
                                <span>{item.question}</span>
                                <ChevronDown
                                    className={`h-5 w-5 shrink-0 text-[var(--fp-text-muted)] transition-transform duration-200 ${
                                        isOpen ? 'rotate-180 text-[var(--fp-accent)]' : ''
                                    }`}
                                    aria-hidden="true"
                                />
                            </button>
                        </h3>
                        {isOpen && (
                            <div
                                id={panelId}
                                role="region"
                                aria-labelledby={buttonId}
                                className="px-6 pb-5 text-sm leading-relaxed text-[var(--fp-text-muted)] sm:text-base"
                            >
                                {item.answer}
                            </div>
                        )}
                    </div>
                );
            })}
        </div>
    );
}