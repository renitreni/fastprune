import { Moon, Sun } from 'lucide-react';

export default function ThemeToggle({ isDark, onToggle, className = '' }) {
    return (
        <button
            type="button"
            onClick={onToggle}
            aria-label={isDark ? 'Switch to light theme' : 'Switch to dark theme'}
            aria-pressed={isDark}
            className={`inline-flex h-9 w-9 items-center justify-center rounded-lg border border-[var(--fp-border)] bg-[var(--fp-surface)] text-[var(--fp-text)] transition-colors hover:border-[var(--fp-accent)] hover:text-[var(--fp-accent)] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[var(--fp-accent)] cursor-pointer ${className}`}
        >
            {isDark ? <Sun className="h-4 w-4" aria-hidden="true" /> : <Moon className="h-4 w-4" aria-hidden="true" />}
        </button>
    );
}