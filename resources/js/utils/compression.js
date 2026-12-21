/**
 * Computes simulated compressed output metrics for the interactive hero estimator.
 */
export function calculateCompressionEstimate(originalSizeKb, level, minReductionPct = 30, maxReductionPct = 80) {
    const safeOriginal = Math.max(1, Number(originalSizeKb) || 1);
    const clampedLevel = Math.min(100, Math.max(0, Number(level) || 0));
    const clampedMin = Math.min(95, Math.max(1, Number(minReductionPct) || 1));
    const clampedMax = Math.min(98, Math.max(clampedMin, Number(maxReductionPct) || clampedMin));

    const reductionPct = clampedMin + ((clampedMax - clampedMin) * clampedLevel) / 100;
    const compressedSizeKb = Math.max(1, Math.round(safeOriginal * (1 - reductionPct / 100)));
    const savedKb = Math.max(0, safeOriginal - compressedSizeKb);
    const actualSavingsPct = Number(((savedKb / safeOriginal) * 100).toFixed(1));

    return {
        originalSizeKb: safeOriginal,
        compressedSizeKb,
        savedKb,
        savingsPct: actualSavingsPct,
    };
}

/**
 * Formats a kilobyte value into a concise human-readable unit (KB or MB).
 */
export function formatFileSize(sizeKb) {
    const numeric = Number(sizeKb);
    if (!Number.isFinite(numeric) || numeric < 0) {
        return '0 KB';
    }
    if (numeric >= 1024) {
        return `${(numeric / 1024).toFixed(2)} MB`;
    }
    return `${Math.round(numeric)} KB`;
}