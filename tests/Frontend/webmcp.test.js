import { readFileSync } from 'node:fs';
import { resolve } from 'node:path';
import { beforeEach, describe, expect, it, vi } from 'vitest';

const scriptSource = readFileSync(resolve(process.cwd(), 'public/js/webmcp.js'), 'utf8');

const agentData = {
    name: 'Fastprune',
    description: 'Free file compression tools.',
    contactEmail: 'hello@fastprune.test',
    url: 'http://localhost/',
    limits: { max_file_mb: 200, retention_hours: 24 },
    tools: [
        {
            key: 'image',
            name: 'Image Compressor',
            url: 'http://localhost/image',
            path: '/image',
            description: 'Compress images.',
            formats: ['JPG'],
            howTo: ['Upload an image.'],
        },
    ],
    pages: [
        { slug: 'home', path: '/', title: 'Home', markdownUrl: 'http://localhost/index.md' },
        { slug: 'image', path: '/image', title: 'Image', markdownUrl: 'http://localhost/image.md' },
    ],
    faq: [{ question: 'Q', answer: 'A' }],
    sameAs: ['https://github.com/renitreni/fastprune'],
    agent: {
        llms: 'http://localhost/llms.txt',
        llmsFull: 'http://localhost/llms-full.txt',
        sitemap: 'http://localhost/sitemap.xml',
        mcp: 'http://localhost/mcp',
        serverCard: 'http://localhost/.well-known/mcp/server-card.json',
        card: 'http://localhost/.well-known/mcp.json',
    },
};

function runBridge() {
    document.body.innerHTML = '<script type="application/json" id="fp-agent-data">'
        + JSON.stringify(agentData)
        + '</script>';
    // The script is a plain IIFE with no imports, so evaluating it mirrors a page load.
    new Function(scriptSource)();
}

function toolFrom(registerTool, name) {
    return registerTool.mock.calls.map(([tool]) => tool).find((tool) => tool.name === name);
}

describe('WebMCP bridge', () => {
    beforeEach(() => {
        document.body.innerHTML = '';
        Object.defineProperty(document, 'readyState', { configurable: true, value: 'complete' });
        Object.defineProperty(navigator, 'modelContext', { configurable: true, value: undefined });
        Object.defineProperty(document, 'modelContext', { configurable: true, value: undefined });
        vi.unstubAllGlobals();
    });

    it('registers all tools through navigator.modelContext.registerTool on page load', () => {
        const registerTool = vi.fn().mockResolvedValue(undefined);
        Object.defineProperty(navigator, 'modelContext', { configurable: true, value: { registerTool } });

        runBridge();

        expect(registerTool).toHaveBeenCalledTimes(5);

        const tools = registerTool.mock.calls.map(([tool]) => tool);

        expect(tools.map((tool) => tool.name)).toEqual(expect.arrayContaining([
            'open_fastprune_tool',
            'list_fastprune_tools',
            'get_fastprune_site_info',
            'get_fastprune_page',
            'get_fastprune_faq',
        ]));

        for (const tool of tools) {
            expect(tool.name).toBeTruthy();
            expect(tool.description).toBeTruthy();
            expect(tool.inputSchema).toBeTruthy();
            expect(tool.inputSchema.type).toBe('object');
            expect(typeof tool.execute).toBe('function');
        }
    });

    it('also registers with document.modelContext when that is the available API', () => {
        const registerTool = vi.fn().mockResolvedValue(undefined);
        Object.defineProperty(document, 'modelContext', { configurable: true, value: { registerTool } });

        runBridge();

        expect(registerTool).toHaveBeenCalledTimes(5);
        expect(toolFrom(registerTool, 'get_fastprune_page').inputSchema.properties.path.enum).toContain('/image');
    });

    it('executes the read-only tools with site data', async () => {
        const registerTool = vi.fn().mockResolvedValue(undefined);
        Object.defineProperty(navigator, 'modelContext', { configurable: true, value: { registerTool } });

        runBridge();

        const tools = await toolFrom(registerTool, 'list_fastprune_tools').execute({});
        expect(JSON.parse(tools).tools).toHaveLength(1);

        const info = await toolFrom(registerTool, 'get_fastprune_site_info').execute({});
        expect(JSON.parse(info).contactEmail).toBe('hello@fastprune.test');

        const faq = await toolFrom(registerTool, 'get_fastprune_faq').execute({});
        expect(JSON.parse(faq).faq[0].question).toBe('Q');
    });

    it('reads a page as Markdown through the .md endpoint', async () => {
        const registerTool = vi.fn().mockResolvedValue(undefined);
        Object.defineProperty(navigator, 'modelContext', { configurable: true, value: { registerTool } });
        const fetchMock = vi.fn().mockResolvedValue({ ok: true, text: async () => '# Image\n\nMarkdown body.' });
        vi.stubGlobal('fetch', fetchMock);

        runBridge();

        const markdown = await toolFrom(registerTool, 'get_fastprune_page').execute({ path: '/image' });

        expect(markdown).toBe('# Image\n\nMarkdown body.');
        expect(fetchMock).toHaveBeenCalledWith('http://localhost/image.md', expect.objectContaining({
            headers: expect.objectContaining({ Accept: 'text/markdown' }),
        }));
    });

    it('falls back to provideContext on user agents without registerTool', () => {
        const provideContext = vi.fn();
        Object.defineProperty(navigator, 'modelContext', { configurable: true, value: { provideContext } });

        runBridge();

        expect(provideContext).toHaveBeenCalledTimes(1);
        expect(provideContext.mock.calls[0][0].tools).toHaveLength(5);
    });
});
