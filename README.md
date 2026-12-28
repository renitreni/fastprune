### Packages Supported

- **[zanysoft/laravel-zip](https://github.com/zanysoft/laravel-zip)**
- **[fahlisaputra/laravel-minify](https://github.com/fahlisaputra/laravel-minify)**
- **[intervention/image](https://image.intervention.io/v3/basics/image-output)**

## Agent discovery and AI readability

Fastprune is designed to be read and used by AI agents as well as people. The following resources are generated from the same content as the HTML pages, so they stay in sync.

| Resource | URL | Purpose |
| --- | --- | --- |
| Sitemap | `/sitemap.xml` | Canonical list of every public page. |
| Robots | `/robots.txt` | Crawl rules, sitemap location, and a `Content-Signal` policy. |
| llms.txt | `/llms.txt` | Concise Markdown summary with links to the tools, company pages, and agent resources. |
| Full documentation | `/llms-full.txt` | Markdown representation of every public page in one file. |
| Markdown pages | `/index.md`, `/image.md`, `/pdf.md`, `/zip.md`, `/minify.md`, `/about.md`, `/contact.md`, `/privacy.md`, `/terms.md`, `/cookies.md`, `/refund.md` | Token-efficient representations of each page. |
| Markdown negotiation | Any public page with `Accept: text/markdown` or `?format=md` | Returns Markdown instead of HTML. HTML responses advertise the alternate with a `Link` header and `<link rel="alternate" type="text/markdown">`. |
| MCP Server Card (SEP-1649) | `/.well-known/mcp/server-card.json` | Machine-readable server metadata and capabilities. |
| MCP discovery card | `/.well-known/mcp.json` | Newer discovery shape pointing at the same endpoint. |
| MCP endpoint | `/mcp` | Stateless Streamable HTTP JSON-RPC endpoint exposing read-only tools. |
| WebMCP | Inline bridge, sourced from `public/js/webmcp.js` | Registers browser tools on page load; the contact form is also annotated with `toolname`/`tooldescription`. |

### MCP tools

- `list_fastprune_tools` — tools, URLs, formats, limits, and usage steps
- `get_fastprune_site_info` — description, contact email, limits, and agent endpoints
- `get_fastprune_page` — any public page as Markdown
- `get_fastprune_faq` — the common questions about limits, retention, pricing, and usage

### Configuration

Set these in `.env` (see `.env.example`):

```dotenv
APP_URL=https://your-domain.example
SITE_CONTACT_EMAIL="hello@your-domain.example"
SITE_SAME_AS="https://github.com/renitreni/fastprune,https://social.example/fastprune"
SITE_CONTENT_SIGNAL="search=yes, ai-input=yes, ai-train=no"
# public business identity used by the Organization JSON-LD node
SITE_BUSINESS_NAME="Your Public Business Name"
SITE_BUSINESS_PHONE="+1 555 010 1000"
SITE_BUSINESS_STREET="123 Main St"
SITE_BUSINESS_CITY="Springfield"
SITE_BUSINESS_REGION="IL"
SITE_BUSINESS_POSTAL_CODE="62701"
SITE_BUSINESS_COUNTRY="US"
# alternatively, one full address string
SITE_BUSINESS_ADDRESS=
# optional, ISO date used for sitemap lastmod and JSON-LD dateModified
SITE_LAST_MODIFIED=
```

`APP_URL` should be the public origin in production so sitemap, `llms.txt`, the server cards, and the MCP endpoint all emit absolute production URLs. When it is left at `localhost`, those resources fall back to the incoming request host.

Hostinger's AI readiness audit requires both a `telephone` and an `address` on the Organization node. Set `SITE_BUSINESS_PHONE` and the address variables above to real, publishable business details; when they are empty the fields are omitted rather than fabricated.

There is intentionally no static `public/robots.txt`; the Laravel route serves it dynamically so the sitemap and content policy use the configured origin.

### Frontend assets

The React pages (home, about, contact, legal) live in `resources/js`. After changing them, rebuild the Vite assets:

```bash
npm run build
```

The server-rendered agent resources do not depend on the Vite build.

### Tests

```bash
php artisan test
npm test
```

Feature coverage for agent discovery lives in `tests/Feature/AgentDiscoveryTest.php`, `McpTest.php`, `StructuredDataTest.php`, and `WebMcpTest.php`. The WebMCP bridge has its own Vitest suite in `tests/Frontend/webmcp.test.js`.
