import { useState } from 'react';
import { ChevronDown } from 'lucide-react';

export default function FaqAccordion({ items = [] }) {
    const [openId, setOpenId] = useState(items[0]?.id ?? null);

    const toggleItem = (id) => {
        setOpenId((current) => (current === id ? null : id));
    };

    return (
        <div className="fp-faq__list">
            {items.map((item) => {
                const isOpen = openId === item.id;
                const panelId = `faq-panel-${item.id}`;
                const buttonId = `faq-button-${item.id}`;

                return (
                    <div key={item.id} className="fp-faq__item">
                        <h3>
                            <button
                                id={buttonId}
                                type="button"
                                aria-expanded={isOpen}
                                aria-controls={panelId}
                                onClick={() => toggleItem(item.id)}
                                className="fp-faq__q"
                            >
                                <span>{item.question}</span>
                                <ChevronDown
                                    className={`h-5 w-5 shrink-0 text-[var(--color-muted)] transition-transform duration-200 ${
                                        isOpen ? 'rotate-180 text-[var(--color-accent)]' : ''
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
                                className="fp-faq__a"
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
