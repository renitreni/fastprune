import { describe, expect, it } from 'vitest';
import { calculateCompressionEstimate, formatFileSize } from './compression';

describe('calculateCompressionEstimate', () => {
    it('calculates minimum reduction at level 0', () => {
        const result = calculateCompressionEstimate(1000, 0, 30, 80);

        expect(result.originalSizeKb).toBe(1000);
        expect(result.compressedSizeKb).toBe(700);
        expect(result.savedKb).toBe(300);
        expect(result.savingsPct).toBe(30);
    });

    it('calculates maximum reduction at level 100', () => {
        const result = calculateCompressionEstimate(1000, 100, 30, 80);

        expect(result.compressedSizeKb).toBe(200);
        expect(result.savedKb).toBe(800);
        expect(result.savingsPct).toBe(80);
    });

    it('clamps out-of-range level and invalid original sizes safely', () => {
        const overMax = calculateCompressionEstimate(500, 150, 20, 60);
        const underMin = calculateCompressionEstimate(500, -40, 20, 60);
        const zeroOriginal = calculateCompressionEstimate(0, 50, 20, 60);

        expect(overMax.compressedSizeKb).toBe(200);
        expect(underMin.compressedSizeKb).toBe(400);
        expect(zeroOriginal.originalSizeKb).toBe(1);
        expect(zeroOriginal.compressedSizeKb).toBeGreaterThanOrEqual(1);
    });
});

describe('formatFileSize', () => {
    it('formats values below 1024 KB in KB', () => {
        expect(formatFileSize(512)).toBe('512 KB');
        expect(formatFileSize(0)).toBe('0 KB');
    });

    it('formats values at or above 1024 KB in MB with two decimals', () => {
        expect(formatFileSize(1024)).toBe('1.00 MB');
        expect(formatFileSize(4820)).toBe('4.71 MB');
    });

    it('handles negative or non-finite values gracefully', () => {
        expect(formatFileSize(-50)).toBe('0 KB');
        expect(formatFileSize(Number.NaN)).toBe('0 KB');
    });
});