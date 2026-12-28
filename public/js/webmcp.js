/*
 * WebMCP bridge for Fastprune.
 *
 * Registers read-only site tools (and a navigation tool) with the browser's
 * model context so in-browser agents can discover and use the site. If the
 * user agent does not expose WebMCP, this file is a no-op.
 */
(function () {
    'use strict';

    function init() {
        var dataNode = document.getElementById('fp-agent-data');

        if (!dataNode) {
            return;
        }

        var site;

        try {
            site = JSON.parse(dataNode.textContent || '{}');
        } catch (error) {
            return;
        }

        var tools = Array.isArray(site.tools) ? site.tools : [];
        var pages = Array.isArray(site.pages) ? site.pages : [];
        var faq = Array.isArray(site.faq) ? site.faq : [];

        function toText(value) {
            if (typeof value === 'string') {
                return value;
            }

            try {
                return JSON.stringify(value, null, 2);
            } catch (error) {
                return String(value);
            }
        }

        function findPage(path) {
            var normalized = String(path || '/').trim();

            if (normalized === '') {
                normalized = '/';
            }

            if (normalized.charAt(0) !== '/') {
                normalized = '/' + normalized;
            }

            normalized = normalized.split('?')[0].split('#')[0];

            if (normalized === '/index.md') {
                normalized = '/';
            }

            if (normalized.slice(-3) === '.md') {
                normalized = normalized.slice(0, -3) || '/';
            }

            if (normalized === '/index' || normalized === '/home') {
                normalized = '/';
            }

            for (var index = 0; index < pages.length; index += 1) {
                if (pages[index].path === normalized) {
                    return pages[index];
                }
            }

            return null;
        }

        var browserTools = [
            {
                name: 'open_fastprune_tool',
                description: 'Open one of the four free Fastprune file tools in this browser tab. Use this when the user wants to upload and compress a file. Available tools: '
                    + tools.map(function (tool) { return tool.key; }).join(', ') + '.',
                inputSchema: {
                    type: 'object',
                    properties: {
                        tool: {
                            type: 'string',
                            description: 'Which Fastprune tool to open.',
                            enum: tools.map(function (tool) { return tool.key; }),
                        },
                    },
                    required: ['tool'],
                    additionalProperties: false,
                },
                annotations: {
                    readOnlyHint: false,
                    destructiveHint: false,
                    idempotentHint: true,
                },
                execute: async function (input) {
                    var key = input && input.tool;
                    var tool = null;

                    for (var index = 0; index < tools.length; index += 1) {
                        if (tools[index].key === key || tools[index].name === key) {
                            tool = tools[index];
                            break;
                        }
                    }

                    if (!tool) {
                        return 'Unknown tool "' + String(key) + '". Available tools: '
                            + tools.map(function (item) { return item.key; }).join(', ') + '.';
                    }

                    window.location.assign(tool.url);

                    return 'Opening ' + tool.name + ' at ' + tool.url;
                },
            },
            {
                name: 'list_fastprune_tools',
                description: 'List the free Fastprune file tools with their URLs, supported formats, and usage steps. Read-only.',
                inputSchema: {
                    type: 'object',
                    properties: {},
                    additionalProperties: false,
                },
                annotations: {
                    readOnlyHint: true,
                },
                execute: async function () {
                    return toText({ name: site.name, tools: tools });
                },
            },
            {
                name: 'get_fastprune_site_info',
                description: 'Return Fastprune site details: description, contact email, limits, page URLs, and agent discovery endpoints. Read-only.',
                inputSchema: {
                    type: 'object',
                    properties: {},
                    additionalProperties: false,
                },
                annotations: {
                    readOnlyHint: true,
                },
                execute: async function () {
                    return toText({
                        name: site.name,
                        description: site.description,
                        url: site.url,
                        contactEmail: site.contactEmail,
                        sameAs: site.sameAs,
                        limits: site.limits,
                        pages: pages,
                        agent: site.agent,
                    });
                },
            },
            {
                name: 'get_fastprune_page',
                description: 'Return the Markdown representation of a Fastprune page. Use this to read the tools, about, contact, and legal pages without HTML. Read-only.',
                inputSchema: {
                    type: 'object',
                    properties: {
                        path: {
                            type: 'string',
                            description: 'Page path to read, such as "/", "/image", or "/privacy".',
                            enum: pages.map(function (page) { return page.path; }),
                        },
                    },
                    required: ['path'],
                    additionalProperties: false,
                },
                annotations: {
                    readOnlyHint: true,
                },
                execute: async function (input) {
                    var page = findPage(input && input.path);

                    if (!page) {
                        return 'Unknown page "' + String(input && input.path) + '". Available pages: '
                            + pages.map(function (item) { return item.path; }).join(', ') + '.';
                    }

                    try {
                        var response = await fetch(page.markdownUrl, {
                            headers: { Accept: 'text/markdown' },
                            credentials: 'same-origin',
                        });

                        if (!response.ok) {
                            return 'Could not load ' + page.markdownUrl + ' (HTTP ' + response.status + ').';
                        }

                        return await response.text();
                    } catch (error) {
                        return 'Could not load ' + page.markdownUrl + ' from this browser.';
                    }
                },
            },
            {
                name: 'get_fastprune_faq',
                description: 'Return the frequently asked questions about file limits, retention, pricing, quality, and commercial use. Read-only.',
                inputSchema: {
                    type: 'object',
                    properties: {},
                    additionalProperties: false,
                },
                annotations: {
                    readOnlyHint: true,
                },
                execute: async function () {
                    return toText({ name: site.name, faq: faq });
                },
            },
        ];

        function register(context) {
            if (!context) {
                return;
            }

            if (typeof context.registerTool === 'function') {
                browserTools.forEach(function (tool) {
                    try {
                        var pending = context.registerTool(tool);

                        if (pending && typeof pending.catch === 'function') {
                            pending.catch(function () {});
                        }
                    } catch (error) {
                        // Ignore a tool that this user agent cannot register.
                    }
                });

                return;
            }

            // Legacy shape kept for user agents that only expose provideContext.
            if (typeof context.provideContext === 'function') {
                try {
                    var pendingContext = context.provideContext({ tools: browserTools });

                    if (pendingContext && typeof pendingContext.catch === 'function') {
                        pendingContext.catch(function () {});
                    }
                } catch (error) {
                    // WebMCP is optional; never break the page.
                }
            }
        }

        var navigatorContext = (typeof navigator !== 'undefined') ? navigator.modelContext : null;
        var documentContext = (typeof document !== 'undefined') ? document.modelContext : null;

        if (navigatorContext) {
            // Original API surface documented by the audit: navigator.modelContext.registerTool({ ... }).
            if (typeof navigator.modelContext.registerTool === 'function') {
                register(navigatorContext);
            } else {
                register(navigatorContext);
            }
        }

        // Current Chrome builds expose the same registry on document.modelContext.
        if (documentContext && documentContext !== navigatorContext) {
            register(documentContext);
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init, { once: true });
    } else {
        init();
    }
})();
