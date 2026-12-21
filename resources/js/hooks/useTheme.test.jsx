import { act, renderHook } from '@testing-library/react';
import { beforeEach, describe, expect, it } from 'vitest';
import { useTheme } from './useTheme';

describe('useTheme', () => {
    beforeEach(() => {
        window.localStorage.clear();
        document.documentElement.classList.remove('dark');
    });

    it('defaults to light mode when no preference is stored', () => {
        const { result } = renderHook(() => useTheme());

        expect(result.current.theme).toBe('light');
        expect(result.current.isDark).toBe(false);
        expect(document.documentElement.classList.contains('dark')).toBe(false);
    });

    it('reads persisted dark theme from localStorage', () => {
        window.localStorage.setItem('fastprune-theme', 'dark');

        const { result } = renderHook(() => useTheme());

        expect(result.current.theme).toBe('dark');
        expect(result.current.isDark).toBe(true);
        expect(document.documentElement.classList.contains('dark')).toBe(true);
    });

    it('toggles theme and updates both DOM class and localStorage', () => {
        const { result } = renderHook(() => useTheme());

        act(() => {
            result.current.toggleTheme();
        });

        expect(result.current.isDark).toBe(true);
        expect(document.documentElement.classList.contains('dark')).toBe(true);
        expect(window.localStorage.getItem('fastprune-theme')).toBe('dark');

        act(() => {
            result.current.toggleTheme();
        });

        expect(result.current.isDark).toBe(false);
        expect(document.documentElement.classList.contains('dark')).toBe(false);
        expect(window.localStorage.getItem('fastprune-theme')).toBe('light');
    });
});