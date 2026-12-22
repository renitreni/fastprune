import { Moon, Sun } from 'lucide-react';

export default function ThemeToggle({ isDark, onToggle, className = '' }) {
    return (
        <button
            type="button"
            onClick={onToggle}
            aria-label={isDark ? 'Switch to light theme' : 'Switch to dark theme'}
            aria-pressed={isDark}
            className={`fp-iconbtn cursor-pointer ${className}`}
        >
            {isDark ? <Sun className="h-4 w-4" aria-hidden="true" /> : <Moon className="h-4 w-4" aria-hidden="true" />}
        </button>
    );
}
