<?php

namespace App\Services;

use InvalidArgumentException;

class LegalContentService
{
    /**
     * Build structured content for a legal documentation page.
     *
     * @return array{heading: string, updatedAt: string, sections: array<int, array<string, mixed>>}
     */
    public function getPage(string $slug): array
    {
        $appName = config('app.name', 'Fastprune');
        $updatedAt = now()->format('F d, Y');

        return match ($slug) {
            'privacy' => [
                'heading' => 'Privacy Policy',
                'updatedAt' => $updatedAt,
                'sections' => [
                    [
                        'title' => '1. Introduction',
                        'paragraphs' => [
                            "{$appName} respects your privacy and is committed to protecting your personal data while delivering fast, free file compression tools.",
                        ],
                    ],
                    [
                        'title' => '2. Files You Upload & Auto-Deletion',
                        'paragraphs' => [
                            'Uploaded files are processed solely to perform the compression or minification you requested.',
                        ],
                        'bullets' => [
                            'Processed files remain available for download for up to 24 hours.',
                            'After 24 hours, all uploaded and processed files are automatically and permanently deleted.',
                            'We never view, inspect, share, or keep backups of your file contents.',
                        ],
                    ],
                    [
                        'title' => '3. Data Security & Cookies',
                        'bullets' => [
                            'All transfers use HTTPS / TLS 1.3 encryption.',
                            'No third-party analytics, tracking pixels, or advertising cookies on tool pages.',
                            'Only essential session and CSRF cookies are used for secure uploads and contact forms.',
                        ],
                    ],
                ],
            ],
            'terms' => [
                'heading' => 'Terms of Service',
                'updatedAt' => $updatedAt,
                'sections' => [
                    [
                        'title' => '1. Acceptance of Terms',
                        'paragraphs' => [
                            "By accessing and using {$appName}, you agree to these Terms of Service. If you disagree, please discontinue use of the service.",
                        ],
                    ],
                    [
                        'title' => '2. Service Scope & License',
                        'paragraphs' => [
                            'We provide free online image compression, PDF optimization, ZIP compression, and JS/CSS minification up to 200MB per file for personal or commercial use.',
                        ],
                        'bullets' => [
                            'You retain full intellectual property rights to all files you upload and download.',
                            'Do not upload malware, illegal content, or attempt to disrupt service availability.',
                        ],
                    ],
                    [
                        'title' => '3. Warranty Disclaimer',
                        'paragraphs' => [
                            'The service is provided "as is" and "as available" without warranties of any kind. Always retain originals of critical files before processing.',
                        ],
                    ],
                ],
            ],
            'cookies' => [
                'heading' => 'Cookie Policy',
                'updatedAt' => $updatedAt,
                'sections' => [
                    [
                        'title' => '1. Essential Cookies Only',
                        'paragraphs' => [
                            "{$appName} uses only strictly necessary cookies required for security and file uploads.",
                        ],
                        'bullets' => [
                            'laravel_session — maintains session state during uploads.',
                            'XSRF-TOKEN — protects forms against cross-site request forgery.',
                            'We do not use advertising, marketing, or third-party tracking cookies.',
                        ],
                    ],
                    [
                        'title' => '2. Managing Preferences',
                        'paragraphs' => [
                            'You can manage or clear cookies in your browser settings at any time. Blocking essential cookies may prevent file uploads from functioning.',
                        ],
                    ],
                ],
            ],
            'refund' => [
                'heading' => 'Refund Policy',
                'updatedAt' => $updatedAt,
                'sections' => [
                    [
                        'title' => '1. Completely Free Service',
                        'paragraphs' => [
                            "{$appName} is a 100% free service with no paid tiers, subscriptions, or per-file charges. Because no payments are collected, no refunds apply.",
                        ],
                        'bullets' => [
                            'No setup fees or recurring subscriptions.',
                            'No per-file fees or hidden upgrade walls.',
                        ],
                    ],
                ],
            ],
            default => throw new InvalidArgumentException("Unknown legal page slug: {$slug}"),
        };
    }
}
