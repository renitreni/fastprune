export const TOOLS = [
    {
        id: 'image',
        name: 'Image Compressor',
        shortName: 'Images',
        routeKey: 'image',
        href: '/image',
        tagline: 'Shrink JPG, PNG, WebP, GIF & SVG by up to 80% with zero visible artifacts.',
        badge: 'Up to 80% smaller',
        formats: ['JPG', 'PNG', 'WebP', 'GIF', 'BMP', 'TIFF', 'SVG'],
        sampleFile: 'hero-banner-4k.png',
        originalSizeKb: 4820,
        minReductionPct: 48,
        maxReductionPct: 82,
        ctaLabel: 'Compress Images',
        highlights: ['Up to 200MB per file', 'Smart visual preservation', 'Instant download'],
    },
    {
        id: 'pdf',
        name: 'PDF Optimizer',
        shortName: 'PDFs',
        routeKey: 'pdf',
        href: '/pdf',
        tagline: 'Make heavy decks, scans, and reports email-ready while keeping vector text sharp.',
        badge: 'Up to 74% smaller',
        formats: ['PDF'],
        sampleFile: 'q4-product-deck.pdf',
        originalSizeKb: 18400,
        minReductionPct: 35,
        maxReductionPct: 74,
        ctaLabel: 'Optimize PDFs',
        highlights: ['Crisp vector text retained', 'Up to 200MB per file', 'Ready for web & email'],
    },
    {
        id: 'zip',
        name: 'ZIP Compressor',
        shortName: 'ZIP Archives',
        routeKey: 'zip',
        href: '/zip',
        tagline: 'Bundle folders and mixed project assets into tight, portable ZIP archives in seconds.',
        badge: 'Up to 65% smaller',
        formats: ['ZIP', 'Any file'],
        sampleFile: 'release-assets-bundle.zip',
        originalSizeKb: 42600,
        minReductionPct: 28,
        maxReductionPct: 65,
        ctaLabel: 'Create ZIP Archive',
        highlights: ['Supports any file type', 'Multi-file bundling', 'Fast server deflation'],
    },
    {
        id: 'minify',
        name: 'JS / CSS Minifier',
        shortName: 'JS & CSS',
        routeKey: 'minify',
        href: '/minify',
        tagline: 'Strip whitespace, comments, and bloat from production scripts and stylesheets safely.',
        badge: 'Up to 58% smaller',
        formats: ['JS', 'CSS'],
        sampleFile: 'storefront-bundle.js',
        originalSizeKb: 640,
        minReductionPct: 24,
        maxReductionPct: 58,
        ctaLabel: 'Minify Code',
        highlights: ['Modern ES6+ & CSS', 'Syntax-safe output', 'Faster Core Web Vitals'],
    },
];

export const TRUST_PILLARS = [
    { label: 'Max File Size', value: '200 MB', detail: 'Per upload' },
    { label: 'Registration', value: 'None', detail: 'Zero signups or paywalls' },
    { label: 'Auto-Deletion', value: '24 Hours', detail: 'Files wiped automatically' },
    { label: 'Transport Security', value: 'TLS 1.3', detail: 'Encrypted in transit' },
];

export const HOW_IT_WORKS_STEPS = [
    {
        step: '01',
        title: 'Drop your file',
        description: 'Pick an image, PDF, archive, or stylesheet up to 200MB. No login wall or queue tokens.',
    },
    {
        step: '02',
        title: 'Automatic precision pruning',
        description: 'Our compression engines strip redundant metadata, optimize encoding, and preserve clarity.',
    },
    {
        step: '03',
        title: 'Download & forget',
        description: 'Grab your lighter file immediately. Originals and outputs self-destruct after 24 hours.',
    },
];

export const FORMAT_GROUPS = [
    {
        id: 'images',
        label: 'Images',
        toolHref: '/image',
        formats: [
            { ext: 'JPG / JPEG', note: 'Progressive photo optimization' },
            { ext: 'PNG', note: 'Smart palette & chunk pruning' },
            { ext: 'WebP', note: 'Next-gen web image compression' },
            { ext: 'GIF', note: 'Lightweight animated assets' },
            { ext: 'BMP', note: 'Uncompressed bitmap shrinking' },
            { ext: 'TIFF', note: 'High-res print & scan assets' },
            { ext: 'SVG', note: 'Clean vector path optimization' },
        ],
    },
    {
        id: 'documents',
        label: 'Documents & Archives',
        toolHref: '/pdf',
        formats: [
            { ext: 'PDF', note: 'Sharp vector text + compressed embedded media' },
            { ext: 'ZIP', note: 'Multi-file archive compression for any format' },
        ],
    },
    {
        id: 'code',
        label: 'Web Code',
        toolHref: '/minify',
        formats: [
            { ext: 'JavaScript (.js)', note: 'ES6+ syntax-preserving minification' },
            { ext: 'CSS (.css)', note: 'Whitespace, comment & shorthand pruning' },
        ],
    },
];

export const USE_CASES = [
    {
        role: 'Developers & Indie Builders',
        headline: 'Ship faster pages without wrestling build pipelines',
        description: 'Optimize hero imagery, minify standalone JS/CSS assets, and trim release ZIPs to keep Lighthouse scores green.',
        metric: 'Up to 2.4x faster asset load',
        href: '/minify',
        cta: 'Open JS/CSS Minifier',
    },
    {
        role: 'Designers & Content Teams',
        headline: 'Keep every pixel crisp at a fraction of the weight',
        description: 'Shrink 4K product shots, social media graphics, and client lookbooks without muddying typography or gradients.',
        metric: 'Up to 80% lighter images',
        href: '/image',
        cta: 'Open Image Compressor',
    },
    {
        role: 'Operations & Businesses',
        headline: 'Bypass attachment limits and cut cloud storage bills',
        description: 'Turn bloated proposals, scanned contracts, and onboarding packs into sleek PDFs and ZIP bundles.',
        metric: '200MB single-file limit',
        href: '/pdf',
        cta: 'Open PDF Optimizer',
    },
];

export const FAQ_ITEMS = [
    {
        id: 'size-limit',
        question: 'Is there a file size limit?',
        answer: 'Each file can be up to 200MB. For files larger than 200MB, we recommend splitting them before uploading.',
    },
    {
        id: 'storage-duration',
        question: 'How long are my files stored?',
        answer: 'Uploaded and processed files are automatically and permanently deleted from our servers after 24 hours. We never keep backups.',
    },
    {
        id: 'account-needed',
        question: 'Do I need to create an account or pay?',
        answer: 'No. Every tool on Fastprune is 100% free with no registration, credit card, email capture, or watermark.',
    },
    {
        id: 'daily-limit',
        question: 'Is there a cap on how many files I can compress?',
        answer: 'No daily or monthly caps. Compress as many files as you need, whenever you need them.',
    },
    {
        id: 'quality-impact',
        question: 'Will compression noticeably degrade quality?',
        answer: 'Our optimizers prioritize perceptual fidelity. Images typically shrink up to 80% with negligible visual change, and PDF optimization preserves sharp vector text.',
    },
    {
        id: 'commercial-use',
        question: 'Can I use compressed files for commercial projects?',
        answer: 'Yes. You retain full ownership of your files and may use them for personal, client, or commercial work.',
    },
];