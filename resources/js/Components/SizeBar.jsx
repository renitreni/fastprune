export default function SizeBar({ label, value, widthPct, accent = false, valueTestId }) {
    return (
        <div className="space-y-1 text-xs">
            <div className="flex justify-between">
                <span className={accent ? 'font-medium text-[var(--fp-accent)]' : 'text-[var(--fp-text-muted)]'}>
                    {label}
                </span>
                <span
                    className={`font-mono ${accent ? 'font-semibold text-[var(--fp-accent)]' : 'font-medium'}`}
                    data-testid={valueTestId}
                >
                    {value}
                </span>
            </div>
            <div className="h-2.5 overflow-hidden rounded-full bg-[var(--fp-border)]">
                <div
                    className={`h-full rounded-full transition-all duration-300 ${
                        accent ? 'bg-emerald-500' : 'bg-slate-400/70 dark:bg-slate-600'
                    }`}
                    style={{ width: `${widthPct}%` }}
                />
            </div>
        </div>
    );
}