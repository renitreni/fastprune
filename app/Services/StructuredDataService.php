<?php

namespace App\Services;

use App\Http\Middleware\PageMetadata;
use App\Support\SiteUrl;
use Illuminate\Http\Request;

/**
 * Builds the site-wide JSON-LD graph: the business entity, the website, the
 * current page, the product, breadcrumbs, the tool catalogue, and the FAQ.
 */
class StructuredDataService
{
    public function __construct(private readonly PageMetadata $pageMetadata) {}

    /**
     * @return array<string, mixed>
     */
    public function forRequest(Request $request): array
    {
        $base = SiteUrl::base($request);
        $name = (string) config('site.name');
        $routeName = $request->route()?->getName() ?? 'home';
        $slug = in_array($routeName, AgentContentService::PAGES, true) ? $routeName : 'home';
        $meta = $this->pageMetadata->metadataFor($slug);
        $canonical = $base.($slug === 'home' ? '/' : '/'.$slug);
        $organizationId = $base.'/#organization';
        $websiteId = $base.'/#website';
        $applicationId = $base.'/#app';

        $organization = [
            '@type' => 'Organization',
            '@id' => $organizationId,
            'name' => $name,
            'url' => $base.'/',
            'logo' => [
                '@type' => 'ImageObject',
                '@id' => $base.'/#logo',
                'url' => $base.'/vendor/theme/assets/img/logo.png',
                'contentUrl' => $base.'/vendor/theme/assets/img/logo.png',
                'width' => 140,
                'height' => 140,
                'caption' => $name,
            ],
            'description' => (string) config('site.description'),
            'email' => (string) config('site.contact_email'),
            'slogan' => (string) config('site.tagline'),
            'knowsAbout' => [
                'File compression',
                'Image compression',
                'PDF optimization',
                'ZIP archives',
                'JavaScript minification',
                'CSS minification',
            ],
            'contactPoint' => [
                [
                    '@type' => 'ContactPoint',
                    '@id' => $base.'/#contact',
                    'contactType' => 'customer support',
                    'email' => (string) config('site.contact_email'),
                    'url' => $base.'/contact',
                    'availableLanguage' => ['English'],
                ],
            ],
        ];

        $sameAs = array_values(config('site.same_as', []));

        if ($sameAs !== []) {
            $organization['sameAs'] = $sameAs;
        }

        $website = [
            '@type' => 'WebSite',
            '@id' => $websiteId,
            'url' => $base.'/',
            'name' => $name,
            'description' => (string) config('site.short_description'),
            'inLanguage' => 'en',
            'publisher' => ['@id' => $organizationId],
        ];

        $pageType = match ($slug) {
            'about' => 'AboutPage',
            'contact' => 'ContactPage',
            default => 'WebPage',
        };

        $webPage = [
            '@type' => $pageType,
            '@id' => $canonical.'#webpage',
            'url' => $canonical,
            'name' => (string) ($meta['title'] ?? $name),
            'description' => (string) ($meta['metaDescription'] ?? config('site.description')),
            'isPartOf' => ['@id' => $websiteId],
            'about' => ['@id' => $organizationId],
            'publisher' => ['@id' => $organizationId],
            'inLanguage' => 'en',
            'breadcrumb' => ['@id' => $canonical.'#breadcrumb'],
        ];

        if (in_array($slug, ['image', 'pdf', 'zip', 'minify'], true)) {
            $webPage['mainEntity'] = ['@id' => $applicationId];
        }

        $lastModified = $this->lastModified();

        if ($lastModified !== null) {
            $webPage['dateModified'] = $lastModified;
        }

        $application = [
            '@type' => 'SoftwareApplication',
            '@id' => $applicationId,
            'name' => $name,
            'url' => $base.'/',
            'description' => (string) config('site.description'),
            'applicationCategory' => 'UtilitiesApplication',
            'applicationSubCategory' => 'File compression and minification',
            'operatingSystem' => 'Any (web browser)',
            'browserRequirements' => 'Requires JavaScript and a modern web browser',
            'softwareVersion' => (string) config('site.version'),
            'isAccessibleForFree' => true,
            'inLanguage' => 'en',
            'offers' => [
                '@type' => 'Offer',
                'price' => '0',
                'priceCurrency' => 'USD',
                'availability' => 'https://schema.org/InStock',
                'url' => $base.'/',
            ],
            'featureList' => [
                'Image compression (JPG, PNG, WebP, GIF, BMP, TIFF, SVG)',
                'PDF optimization',
                'ZIP archive creation',
                'JavaScript and CSS minification',
                'No registration, watermark, or usage caps',
                'Files automatically deleted after 24 hours',
                'Browser-based uploads up to 200 MB per file',
            ],
            'publisher' => ['@id' => $organizationId],
            'provider' => ['@id' => $organizationId],
        ];

        $breadcrumb = [
            '@type' => 'BreadcrumbList',
            '@id' => $canonical.'#breadcrumb',
            'itemListElement' => $this->breadcrumbs($base, $slug),
        ];

        $graph = [$organization, $website, $webPage, $application, $breadcrumb];

        if ($slug === 'home') {
            $graph[] = [
                '@type' => 'ItemList',
                '@id' => $base.'/#tools',
                'name' => $name.' file compression tools',
                'numberOfItems' => count(config('site.tools', [])),
                'itemListElement' => collect(config('site.tools', []))
                    ->values()
                    ->map(fn (array $tool, int $index): array => [
                        '@type' => 'ListItem',
                        'position' => $index + 1,
                        'name' => $tool['name'],
                        'url' => $base.$tool['path'],
                    ])
                    ->all(),
            ];

            $graph[] = [
                '@type' => 'FAQPage',
                '@id' => $base.'/#faq',
                'url' => $base.'/#faq',
                'name' => $name.' frequently asked questions',
                'mainEntity' => collect(config('site.faq', []))
                    ->map(fn (array $item): array => [
                        '@type' => 'Question',
                        'name' => $item['question'],
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => $item['answer'],
                        ],
                    ])
                    ->all(),
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@graph' => $graph,
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function breadcrumbs(string $base, string $slug): array
    {
        $items = [
            [
                '@type' => 'ListItem',
                'position' => 1,
                'name' => 'Home',
                'item' => $base.'/',
            ],
        ];

        if ($slug === 'home') {
            return $items;
        }

        $labels = [
            'image' => 'Image Compressor',
            'pdf' => 'PDF Optimizer',
            'zip' => 'ZIP Compressor',
            'minify' => 'JS / CSS Minifier',
            'about' => 'About',
            'contact' => 'Contact',
            'privacy' => 'Privacy Policy',
            'terms' => 'Terms of Service',
            'cookies' => 'Cookie Policy',
            'refund' => 'Refund Policy',
        ];

        $items[] = [
            '@type' => 'ListItem',
            'position' => 2,
            'name' => $labels[$slug] ?? ucfirst($slug),
            'item' => $base.'/'.$slug,
        ];

        return $items;
    }

    private function lastModified(): ?string
    {
        $configured = config('site.last_modified');

        if (is_string($configured) && $configured !== '') {
            $timestamp = strtotime($configured);

            if ($timestamp !== false) {
                return date(DATE_ATOM, $timestamp);
            }
        }

        return null;
    }
}
