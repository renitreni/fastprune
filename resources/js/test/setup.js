import '@testing-library/jest-dom/vitest';
import { cleanup } from '@testing-library/react';
import { afterEach, vi } from 'vitest';

afterEach(() => {
    cleanup();
});

if (typeof window !== 'undefined' && !window.matchMedia) {
    Object.defineProperty(window, 'matchMedia', {
        writable: true,
        value: vi.fn().mockImplementation((query) => ({
            matches: false,
            media: query,
            onchange: null,
            addListener: vi.fn(),
            removeListener: vi.fn(),
            addEventListener: vi.fn(),
            removeEventListener: vi.fn(),
            dispatchEvent: vi.fn(),
        })),
    });
}

if (typeof window !== 'undefined' && !('IntersectionObserver' in window)) {
    class IntersectionObserverStub {
        constructor(callback) { this.callback = callback; }
        observe(target) { this.callback([{ isIntersecting: false, target, intersectionRatio: 0 }], this); }
        unobserve() {}
        disconnect() {}
        takeRecords() { return []; }
    }
    window.IntersectionObserver = IntersectionObserverStub;
    globalThis.IntersectionObserver = IntersectionObserverStub;
}


if (typeof window !== 'undefined' && !('ResizeObserver' in window)) {
    class ResizeObserverStub {
        observe() {}
        unobserve() {}
        disconnect() {}
    }
    window.ResizeObserver = ResizeObserverStub;
    globalThis.ResizeObserver = ResizeObserverStub;
}
