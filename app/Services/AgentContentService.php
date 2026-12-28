<?php

namespace App\Services;

use App\Http\Middleware\PageMetadata;
use App\Support\SiteUrl;
use Illuminate\Http\Request;

/**
 * Produces the human- and agent-readable representations of the site:
 * llms.txt, llms-full.txt, and a Markdown version of every public page.
 *
 * All facts come from config/site.php, PageMetadata, and LegalContentService
 * so the Markdown never drifts from the rendered HTML.
 */
class AgentContentService
{
    /**
     * Public pages in navigation order. The key is the page slug, which is
     * also the route name and the ".md" filename.
     *
     * @var list<string>
     */
    public const PAGES = [
        'home',
        'image',
        'pdf',
        'zip',
        'minify',
        'about',
        'contact',
        'privacy',
        'terms',
        'cookies',
        'refund',
    ];

    public function __construct(
        private readonly LegalContentService $legalContent,
        private readonly PageMetadata $pageMetadata,
    ) {}

    /**
     * Map a route name to an agent-readable page slug.
     */
    public function routeSlug(?string $routeName): ?string
    {
        if ($routeName === null) {
            return null;
        }

        return in_array($routeName, self::PAGES, true) ? $routeName : null;
    }

    public function markdownPath(string $slug): string
    {
        return $slug === 'home' ? '/index.md' : '/'.$slug.'.md';
    }

    public function title(string $slug): string
    {
        return (string) ($this->pageMetadata->metadataFor($slug)['title'] ?? config('site.name'));
    }

    /**
     * Absolute Markdown URL for the current HTML page, or null when the page
     * has no agent representation.
     */
    public function markdownUrl(Request $request): ?string
    {
        $slug = $this->routeSlug($request->route()?->getName());

        return $slug === null ? null : SiteUrl::path($this->markdownPath($slug), $request);
    }

    /**
     * @return array{title: string, description: string, markdown: string}
     */
    public function page(string $slug, ?Request $request = null): array
    {
        $request ??= request();
        $base = SiteUrl::base($request);
        $meta = $this->pageMetadata->metadataFor($slug);
        $title = (string) ($meta['title'] ?? config('site.name'));
        $description = (string) ($meta['metaDescription'] ?? config('site.description'));

        $markdown = match ($slug) {
            'home' => $this->homeMarkdown($base, $title, $description),
            'about' => $this->aboutMarkdown($base, $title, $description),
            'contact' => $this->contactMarkdown($base, $title, $description),
            'privacy', 'terms', 'cookies', 'refund' => $this->legalMarkdown($slug, $base, $title, $description),
            default => $this->toolMarkdown($slug, $base, $title, $description),
        };

        return [
            'title' => $title,
            'description' => $description,
            'markdown' => $markdown,
        ];
    }

    /**
     * Concise llms.txt following https://llmstxt.org/.
     */
    public function llmsTxt(?Request $request = null): string
    {
        $request ??= request();
        $base = SiteUrl::base($request);
        $name = config('site.name');
        $email = config('site.contact_email');
        $lines = [
            '# '.$name,
            '',
            '> '.config('site.short_description'),
            '',
            config('site.description'),
            '',
            'Contact: ['.$email.'](mailto:'.$email.') · [Contact page]('.$base.'/contact)',
            '',
            '## Tools',
            '',
        ];

        foreach (config('site.tools', []) as $tool) {
            $lines[] = '- ['.$tool['name'].']('.$base.$tool['path'].'): '.$tool['description'];
        }

        $lines = array_merge($lines, [
            '',
            '## Company and legal',
            '',
            '- [About '.$name.']('.$base.'/about): mission, values, and the technology behind the service.',
            '- [Contact]('.$base.'/contact): send a message or email the team.',
            '- [Privacy Policy]('.$base.'/privacy): file handling, auto-deletion, cookies, and security.',
            '- [Terms of Service]('.$base.'/terms): permitted use and service scope.',
            '- [Cookie Policy]('.$base.'/cookies): the essential cookies the site uses.',
            '- [Refund Policy]('.$base.'/refund): the service is free, so no payments or refunds apply.',
            '',
            '## For AI agents',
            '',
            '- [Full documentation]('.$base.'/llms-full.txt): the Markdown version of every public page in one file.',
            '- [Markdown index]('.$base.'/index.md): every page is also available as Markdown. Append `.md` to a page URL, or request it with `Accept: text/markdown`.',
            '- [Sitemap]('.$base.'/sitemap.xml): canonical list of public pages.',
            '- [MCP Server Card]('.$base.'/.well-known/mcp/server-card.json): SEP-1649 discovery document.',
            '- [MCP endpoint]('.$base.'/mcp): streamable HTTP JSON-RPC endpoint with read-only tools.',
            '',
            '## Optional',
            '',
        ]);

        foreach (config('site.same_as', []) as $profile) {
            $lines[] = '- ['.(parse_url($profile, PHP_URL_HOST) ?: 'External profile').']('.$profile.'): external profile for the same entity.';
        }

        $lines[] = '- [Source code](https://github.com/renitreni/fastprune): the open-source repository behind the site.';

        return rtrim(implode("\n", $lines))."\n";
    }

    /**
     * Every public page as Markdown, concatenated into one file.
     */
    public function llmsFullTxt(?Request $request = null): string
    {
        $request ??= request();
        $base = SiteUrl::base($request);

        $parts = [
            '# '.config('site.name').' — full documentation',
            '',
            '> '.config('site.short_description'),
            '',
            'This file contains the Markdown representation of every public page.',
            'Canonical URLs below use '.$base.'.',
        ];

        foreach (self::PAGES as $slug) {
            $parts[] = '';
            $parts[] = '---';
            $parts[] = '';
            $parts[] = trim($this->page($slug, $request)['markdown']);
        }

        return implode("\n", $parts)."\n";
    }

    private function homeMarkdown(string $base, string $title, string $description): string
    {
        $lines = [
            '# '.$title,
            '',
            '> '.$description,
            '',
            config('site.description'),
            '',
            '## Tools',
            '',
        ];

        foreach (config('site.tools', []) as $tool) {
            $lines[] = '- ['.$tool['name'].']('.$base.$tool['path'].') — '.$tool['description'];
        }

        $lines = array_merge($lines, [
            '',
            '## How it works',
            '',
            '1. Choose one of the four tools.',
            '2. Upload a file of up to 200 MB. No account, email address, or credit card is required.',
            '3. Download the optimized result. Uploaded and processed files are deleted automatically after 24 hours.',
            '',
            '## Privacy',
            '',
            '- No registration, no watermark, and no daily or monthly usage cap.',
            '- All transfers use HTTPS/TLS. Only essential session and CSRF cookies are used.',
            '- Files are never inspected, shared, or kept as backups, and are permanently deleted after 24 hours.',
            '',
            '## Frequently asked questions',
            '',
        ]);

        foreach (config('site.faq', []) as $item) {
            $lines[] = '### '.$item['question'];
            $lines[] = '';
            $lines[] = $item['answer'];
            $lines[] = '';
        }

        $lines = array_merge($lines, [
            '## Company and legal',
            '',
            '- [About Fastprune]('.$base.'/about)',
            '- [Contact]('.$base.'/contact)',
            '- [Privacy Policy]('.$base.'/privacy)',
            '- [Terms of Service]('.$base.'/terms)',
            '- [Cookie Policy]('.$base.'/cookies)',
            '- [Refund Policy]('.$base.'/refund)',
            '',
            '## For AI agents',
            '',
            '- [llms.txt]('.$base.'/llms.txt)',
            '- [Full documentation]('.$base.'/llms-full.txt)',
            '- [Markdown version of this page]('.$base.'/index.md)',
            '- [Sitemap]('.$base.'/sitemap.xml)',
            '- [MCP Server Card]('.$base.'/.well-known/mcp/server-card.json)',
            '- [MCP endpoint]('.$base.'/mcp)',
        ]);

        return rtrim(implode("\n", $lines))."\n";
    }

    private function toolMarkdown(string $slug, string $base, string $title, string $description): string
    {
        $tool = collect(config('site.tools', []))->firstWhere('key', $slug);

        if (! is_array($tool)) {
            return '# '.$title."\n\n> ".$description."\n";
        }

        $url = $base.$tool['path'];
        $lines = [
            '# '.$title,
            '',
            '> '.$description,
            '',
            '- **Tool URL:** '.$url,
            '- **Supported formats:** '.implode(', ', $tool['formats']),
            '- **File size limit:** '.config('site.limits.max_file_mb').' MB per file',
            '- **File retention:** '.config('site.limits.retention_hours').' hours, then automatic deletion',
            '- **Price:** Free. No account, watermark, or usage cap.',
            '',
            '## How to use',
            '',
        ];

        foreach ($tool['how_to'] as $index => $step) {
            $lines[] = ($index + 1).'. '.$step;
        }

        $lines = array_merge($lines, [
            '',
            '## Supported formats',
            '',
            implode(', ', $tool['formats']),
            '',
            '## Privacy and limits',
            '',
            '- Files are processed only for the requested operation and are permanently deleted after 24 hours.',
            '- HTTPS/TLS protects uploads and downloads.',
            '- No registration or email address is required.',
            '- [Read the Privacy Policy]('.$base.'/privacy).',
            '',
            '## Related tools',
            '',
        ]);

        foreach (config('site.tools', []) as $related) {
            if ($related['key'] === $slug) {
                continue;
            }

            $lines[] = '- ['.$related['name'].']('.$base.$related['path'].')';
        }

        $lines = array_merge($lines, [
            '',
            '## Contact',
            '',
            'Questions or feedback? [Contact the team]('.$base.'/contact) or email ['.config('site.contact_email').'](mailto:'.config('site.contact_email').').',
            '',
            '## For AI agents',
            '',
            '- [Markdown version of this page]('.$base.$this->markdownPath($slug).')',
            '- [llms.txt]('.$base.'/llms.txt)',
            '- [Sitemap]('.$base.'/sitemap.xml)',
        ]);

        return rtrim(implode("\n", $lines))."\n";
    }

    private function aboutMarkdown(string $base, string $title, string $description): string
    {
        return '# '.$title."\n\n"
            .'> '.$description."\n\n"
            ."## Our mission\n\n"
            ."Fastprune believes storage and speed should not come at the cost of quality. Its compression tools shrink images, PDFs, ZIP archives, and web code so files are lighter and pages load faster, while keeping the details that matter.\n\n"
            ."Whether you are a business, a developer, or an everyday user, Fastprune is designed to make your digital life lighter, faster, and easier.\n\n"
            ."## What we believe\n\n"
            ."- **Privacy:** Your files are yours. They are never viewed, shared, or analyzed, and are deleted after 24 hours.\n"
            ."- **Performance:** Precision compression without compromising visual quality.\n"
            ."- **Simplicity:** No bloated settings. Drop, prune, download.\n"
            ."- **Accessibility:** Free for everyone, with no account required.\n\n"
            ."## What we offer\n\n"
            ."- Free forever: no hidden costs, premium tiers, or subscriptions.\n"
            ."- No registration, no email capture, and no watermark.\n"
            ."- Images, PDFs, ZIP archives, JavaScript, and CSS.\n"
            ."- Files up to 200 MB each.\n"
            ."- HTTPS/TLS encryption for transfers.\n\n"
            ."## Technology\n\n"
            ."- Laravel 12 (PHP 8.2+)\n"
            ."- Livewire 3 and Inertia.js with React\n"
            ."- Intervention Image for image processing\n"
            ."- MostafaZNV PDF Optimizer for PDF compression\n"
            ."- MatthiasMullie Minify for JavaScript/CSS minification\n\n"
            ."## Contact\n\n"
            .'Questions, feedback, or feature requests? Use the [contact form]('.$base.'/contact) or email ['.config('site.contact_email').'](mailto:'.config('site.contact_email').").\n\n"
            ."## Related\n\n"
            .'- [Home]('.$base."/)\n"
            .'- [Privacy Policy]('.$base."/privacy)\n"
            .'- [Terms of Service]('.$base."/terms)\n";
    }

    private function contactMarkdown(string $base, string $title, string $description): string
    {
        $email = config('site.contact_email');

        return '# '.$title."\n\n"
            .'> '.$description."\n\n"
            .'- **Email:** ['.$email.'](mailto:'.$email.")\n"
            .'- **Contact form:** '.$base."/contact\n"
            .'- **General questions:** ['.$email.'](mailto:'.$email.")\n"
            .'- **Security reports:** ['.$email.'](mailto:'.$email.")\n"
            .'- **Abuse reports:** ['.$email.'](mailto:'.$email.")\n\n"
            ."Use the contact form or email the team with questions, bug reports, security reports, or feature requests. Include the tool you were using and, when relevant, the file type and size; never send the contents of a private file.\n\n"
            ."## Related\n\n"
            .'- [About Fastprune]('.$base."/about)\n"
            .'- [Privacy Policy]('.$base."/privacy)\n"
            .'- [Terms of Service]('.$base."/terms)\n";
    }

    private function legalMarkdown(string $slug, string $base, string $title, string $description): string
    {
        $page = $this->legalContent->getPage($slug);
        $heading = $page['heading'] ?? $title;

        $lines = [
            '# '.$heading,
            '',
            '> '.$description,
            '',
            '_Last updated: '.$page['updatedAt'].'_',
            '',
        ];

        foreach ($page['sections'] as $section) {
            $lines[] = '## '.$section['title'];
            $lines[] = '';

            foreach ($section['paragraphs'] ?? [] as $paragraph) {
                $lines[] = $paragraph;
                $lines[] = '';
            }

            foreach ($section['bullets'] ?? [] as $bullet) {
                $lines[] = '- '.$bullet;
            }

            if (! empty($section['bullets'])) {
                $lines[] = '';
            }
        }

        $lines = array_merge($lines, [
            '## Related',
            '',
            '- [Privacy Policy]('.$base.'/privacy)',
            '- [Terms of Service]('.$base.'/terms)',
            '- [Cookie Policy]('.$base.'/cookies)',
            '- [Refund Policy]('.$base.'/refund)',
            '- [Contact]('.$base.'/contact)',
        ]);

        return rtrim(implode("\n", $lines))."\n";
    }
}
