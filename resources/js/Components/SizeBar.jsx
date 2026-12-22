export default function SizeBar({ label, value, widthPct, accent = false, valueTestId }) {
    return (
        <div className="fp-sim__bar">
            <div className="fp-sim__barline">
                <span className={accent ? 'text-[var(--color-accent)] font-medium' : 'text-[var(--color-muted)]'}>
                    {label}
                </span>
                <span
                    className={`font-outlier ${accent ? 'font-medium text-[var(--color-accent)]' : ''}`}
                    data-testid={valueTestId}
                >
                    {value}
                </span>
            </div>
            <div className="fp-sim__track">
                <div
                    className={`fp-sim__fill ${accent ? '' : 'fp-sim__fill--rest'}`}
                    style={{ transform: `scaleX(${widthPct / 100})` }}
                />
            </div>
        </div>
    );
}
