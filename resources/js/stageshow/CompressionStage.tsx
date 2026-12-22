import { ArrowRight, Check, Download, Image as ImageIcon } from 'lucide-react';
import { Stage, type Act } from './kit/stage';
import { Window } from './kit/window';
import { Count } from './kit/motion';
import { Meter } from './kit/parts';
import { Button, Tabs } from './kit/controls';
import './compression-stage.css';

type Phase = 'ready' | 'working' | 'done' | 'saved';
type S = { phase: Phase; progress: number };

const initial: S = { phase: 'ready', progress: 0 };
const poster: S = { phase: 'done', progress: 100 };

async function script(a: Act<S>) {
    await a.wait(900);
    a.mark('compress');
    await a.click('compress');
    await a.set({ phase: 'working', progress: 8 });
    for (const progress of [28, 54, 78, 100]) {
        await a.set({ progress });
        await a.wait(420);
    }
    await a.set({ phase: 'done' });
    a.mark('done');
    await a.wait(2400);
    a.mark('download');
    await a.click('download');
    await a.wait(650);
    await a.set({ phase: 'saved' });
    a.mark('saved');
    await a.wait(1600);
    a.mark('again');
    await a.click('again');
    await a.set({ phase: 'ready', progress: 0 });
    await a.wait(800);
}

const look = {
    '--ss-canvas': 'var(--color-paper)',
    '--ss-surface': 'var(--color-paper)',
    '--ss-chrome': 'var(--color-paper-2)',
    '--ss-well': 'var(--color-paper-2)',
    '--ss-raised': 'var(--color-paper)',
    '--ss-line': 'var(--color-rule-2)',
    '--ss-line-faint': 'var(--color-rule-2)',
    '--ss-text-strong': 'var(--color-ink)',
    '--ss-text': 'var(--color-ink-2)',
    '--ss-text-faint': 'var(--color-muted)',
    '--ss-icon': 'var(--color-ink-2)',
    '--ss-icon-faint': 'var(--color-muted)',
    '--ss-accent': 'var(--color-accent)',
    '--ss-accent-2': 'var(--color-accent-2)',
    '--ss-accent-soft': 'var(--color-accent-soft)',
    '--ss-accent-text': 'var(--color-accent)',
    '--ss-success': 'var(--color-accent)',
    '--ss-success-soft': 'var(--color-accent-soft)',
    '--ss-success-text': 'var(--color-accent)',
    '--ss-font': 'var(--font-body)',
    '--ss-mono': 'var(--font-outlier)',
    '--ss-radius-sm': '0px',
    '--ss-radius-md': '0px',
    '--ss-radius-lg': '0px',
    '--ss-radius-window': '0px',
    '--ss-radius-pill': '0px',
    '--ss-shadow-window': 'none',
    '--ss-shadow-hero': 'none',
} as const;

export default function CompressionStage() {
    return (
        <Stage<S>
            className="fp-stage"
            width={720}
            height={380}
            compact={{ below: 560, width: 358, height: 370 }}
            initial={initial}
            poster={poster}
            script={script}
            theme="light"
            tokens={look}
            cursor={{ at: 'compress' }}
            keys={{ wide: 'bottom-left', compact: 'bottom' }}
        >
            {(s, _rect, layout) => (
                <Window
                    className="cs-window"
                    url="fastprune.com/image"
                    nav
                    style={
                        layout === 'wide'
                            ? { left: 20, top: 20, width: 680, height: 340 }
                            : { left: 10, top: 10, width: 338, height: 400 }
                    }
                    body={{ className: 'cs-body' }}
                >
                    <div className="cs-top">
                        <Tabs items={['Images', 'PDF', 'ZIP', 'JS / CSS']} value={0} />
                        <span className="cs-limit">Max 200 MB</span>
                    </div>

                    <div className="cs-work">
                        <div className="cs-file">
                            <span className="cs-file__icon">
                                <ImageIcon size={16} strokeWidth={1.75} aria-hidden="true" />
                            </span>
                            <span className="cs-file__name">hero-banner-4k.png</span>
                            <span className="cs-file__size">
                                {s.phase === 'done' || s.phase === 'saved' ? '1.25 MB' : '4.82 MB'}
                            </span>
                        </div>

                        {s.phase === 'ready' && (
                            <>
                                <p className="cs-prompt">Drop an image to optimize</p>
                                <div className="cs-actions">
                                    <span data-target="compress">
                                        <Button variant="primary" size="large" trailingIcon={<ArrowRight size={16} />}>
                                            Upload and Optimize
                                        </Button>
                                    </span>
                                </div>
                            </>
                        )}

                        {s.phase === 'working' && (
                            <div className="cs-progress" role="status">
                                <div className="cs-progress__row">
                                    <span>Optimizing</span>
                                    <span className="cs-num">
                                        <Count value={s.progress} duration={320} format={(n) => `${Math.round(n)}%`} />
                                    </span>
                                </div>
                                <Meter value={s.progress / 100} />
                            </div>
                        )}

                        {s.phase === 'done' && (
                            <div className="cs-result">
                                <div className="cs-result__figures">
                                    <span className="cs-result__was">4.82 MB</span>
                                    <ArrowRight size={16} aria-hidden="true" />
                                    <span className="cs-result__now">1.25 MB</span>
                                    <span className="cs-result__cut">74% smaller</span>
                                </div>
                                <div className="cs-actions">
                                    <span data-target="download">
                                        <Button variant="primary" size="large" icon={<Download size={16} />}>
                                            Download image
                                        </Button>
                                    </span>
                                </div>
                                <div className="cs-again" data-target="again">
                                    <Button variant="tertiary" size="medium">
                                        Compress another file
                                    </Button>
                                </div>
                            </div>
                        )}

                        {s.phase === 'saved' && (
                            <div className="cs-result">
                                <p className="cs-saved">
                                    <Check size={16} aria-hidden="true" />
                                    <span>Saved to Downloads</span>
                                </p>
                                <div className="cs-actions">
                                    <span data-target="again">
                                        <Button variant="secondary" size="large">
                                            Compress another file
                                        </Button>
                                    </span>
                                </div>
                            </div>
                        )}
                    </div>
                </Window>
            )}
        </Stage>
    );
}
