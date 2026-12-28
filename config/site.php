<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Site identity
    |--------------------------------------------------------------------------
    |
    | Shared facts about the Fastprune product. These values feed the JSON-LD
    | graph, the llms.txt files, the MCP tools, and the visible page chrome so
    | agents and humans always see the same information.
    |
    */

    'name' => env('APP_NAME', 'Fastprune'),

    'tagline' => 'Your files. Just lighter.',

    'short_description' => 'Free online file compression for images, PDFs, ZIP archives, and JavaScript/CSS code. No account, no watermark.',

    'description' => 'Fastprune is a free, privacy-first online toolkit for compressing images and PDFs, creating ZIP archives, and minifying JavaScript and CSS. No account or watermark is required, and uploaded files are automatically deleted after 24 hours.',

    'contact_email' => env('SITE_CONTACT_EMAIL', env('MAIL_FROM_ADDRESS', 'hello@fastprune.com')),

    /*
    |--------------------------------------------------------------------------
    | Public business details
    |--------------------------------------------------------------------------
    |
    | These values fill the Organization JSON-LD node. Hostinger's AI
    | readiness check (and Google's Organization guidance) requires a public
    | telephone number and postal address alongside the name and URL. Leave a
    | value empty when it is not a real, publishable business detail so the
    | schema never states something the business cannot stand behind.
    |
    */
    'business' => [
        'name' => env('SITE_BUSINESS_NAME', env('APP_NAME', 'Fastprune')),
        'telephone' => env('SITE_BUSINESS_PHONE', ''),
        'street_address' => env('SITE_BUSINESS_STREET', ''),
        'address_locality' => env('SITE_BUSINESS_CITY', ''),
        'address_region' => env('SITE_BUSINESS_REGION', ''),
        'postal_code' => env('SITE_BUSINESS_POSTAL_CODE', ''),
        'address_country' => env('SITE_BUSINESS_COUNTRY', ''),
        'address' => env('SITE_BUSINESS_ADDRESS', ''),
    ],

    /*
    | External profiles that confirm this is the same Fastprune entity.
    | Comma-separated environment variable so additional profiles can be added
    | without touching code. The GitHub repository is the canonical source.
    */
    'same_as' => array_values(array_filter(array_map('trim', explode(',', (string) env(
        'SITE_SAME_AS',
        'https://github.com/renitreni/fastprune'
    ))))),

    'version' => env('SITE_VERSION', '1.0.0'),

    'last_modified' => env('SITE_LAST_MODIFIED'),

    'content_signal' => env('SITE_CONTENT_SIGNAL', 'search=yes, ai-input=yes, ai-train=no'),

    'mcp_path' => '/mcp',

    'limits' => [
        'max_file_mb' => 200,
        'retention_hours' => 24,
    ],

    'tools' => [
        [
            'key' => 'image',
            'name' => 'Image Compressor',
            'path' => '/image',
            'description' => 'Compress JPG, PNG, WebP, GIF, BMP, TIFF, and SVG images up to 200 MB per file, with before/after previews and batch downloads.',
            'formats' => ['JPG', 'JPEG', 'PNG', 'WebP', 'GIF', 'BMP', 'TIFF', 'SVG'],
            'how_to' => [
                'Open the Image Compressor at /image.',
                'Drop in one or more images, up to 200 MB each.',
                'Compare the before/after sizes, then download individual files or the whole batch as a ZIP.',
            ],
        ],
        [
            'key' => 'pdf',
            'name' => 'PDF Optimizer',
            'path' => '/pdf',
            'description' => 'Reduce PDF file size while keeping text sharp. Supports PDF files up to 200 MB.',
            'formats' => ['PDF'],
            'how_to' => [
                'Open the PDF Optimizer at /pdf.',
                'Upload a PDF up to 200 MB.',
                'Optimize it and download the smaller file.',
            ],
        ],
        [
            'key' => 'zip',
            'name' => 'ZIP Compressor',
            'path' => '/zip',
            'description' => 'Pack files up to 200 MB into a downloadable ZIP archive for easier sharing.',
            'formats' => ['Any file up to 200 MB'],
            'how_to' => [
                'Open the ZIP tool at /zip.',
                'Upload the file you want to pack, up to 200 MB.',
                'Download the resulting ZIP archive.',
            ],
        ],
        [
            'key' => 'minify',
            'name' => 'JS / CSS Minifier',
            'path' => '/minify',
            'description' => 'Minify JavaScript and CSS files up to 200 MB by stripping comments and unnecessary whitespace.',
            'formats' => ['JS', 'CSS'],
            'how_to' => [
                'Open the JS/CSS Minifier at /minify.',
                'Upload a .js or .css file up to 200 MB.',
                'Download the minified version.',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Frequently asked questions
    |--------------------------------------------------------------------------
    |
    | Single source of truth for the visible FAQ accordion, the FAQPage
    | JSON-LD node, the llms.txt documents, and the MCP FAQ tool.
    |
    */

    'faq' => [
        [
            'id' => 'size-limit',
            'question' => 'Is there a file size limit?',
            'answer' => 'Each file can be up to 200MB. For files larger than 200MB, we recommend splitting them before uploading.',
        ],
        [
            'id' => 'storage-duration',
            'question' => 'How long are my files stored?',
            'answer' => 'Uploaded and processed files are automatically and permanently deleted from our servers after 24 hours. We never keep backups.',
        ],
        [
            'id' => 'account-needed',
            'question' => 'Do I need to create an account or pay?',
            'answer' => 'No. Every tool on Fastprune is 100% free with no registration, credit card, email capture, or watermark.',
        ],
        [
            'id' => 'daily-limit',
            'question' => 'Is there a cap on how many files I can compress?',
            'answer' => 'No daily or monthly caps. Compress as many files as you need, whenever you need them.',
        ],
        [
            'id' => 'quality-impact',
            'question' => 'Will compression noticeably degrade quality?',
            'answer' => 'Our optimizers prioritize perceptual fidelity. Images typically shrink up to 80% with negligible visual change, and PDF optimization preserves sharp vector text.',
        ],
        [
            'id' => 'commercial-use',
            'question' => 'Can I use compressed files for commercial projects?',
            'answer' => 'Yes. You retain full ownership of your files and may use them for personal, client, or commercial work.',
        ],
    ],

];
