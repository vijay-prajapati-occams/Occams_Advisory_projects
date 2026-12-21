# Occams Capital Partners — website

Static rebuild of https://occamscapital.com/ (previously WordPress/Elementor) with Next.js 16
(App Router, static export), React 19, TypeScript and Tailwind CSS 4. The design, copy, URLs and
SEO metadata match the original; see `MIGRATION_AUDIT.md` for what was found and `MIGRATION_REPORT.md`
for the outcome.

## Quick start

```bash
npm ci
npm run dev                 # http://localhost:3000 (development server)
npm run build               # static export into out/
npm run serve               # serve out/ like Hostinger does: http://localhost:4173
```

## Checks

```bash
npm run typecheck && npm run lint
npm run test:form-service   # unit tests for the contact-form Worker
npm run qa:build            # build pointing the form at the local Worker, GTM off
npm test                    # Playwright: functional (desktop + mobile) and visual parity vs the live site
npm run compare -- --routes /about/ --widths 1440,390   # side-by-side diff images in tests/__screenshots__/diff
```

## Layout

```
src/app/                 one folder per route (page.tsx), not-found.tsx, sitemap.ts, robots.ts
src/components/layout/   Header (+ fixed-header controller, mobile menu), Footer, PageShell, ScrollToTop
src/components/sections/ page sections (hero carousel, advisory rows, team grid + bio dialog, contact form, legal)
src/components/ui/       Button, Picture (WebP + JPEG), Glyph (original icon-font glyphs), ServiceIcon, CheckList
src/content/             all copy and data: site.ts, team.ts, seo.ts, routes.ts, icons.ts, legal/*.html
src/styles/globals.css   fonts, design tokens, theme-derived base styles and the few non-utility rules
public/assets/           original images, logos, video, fonts (self-hosted, OFL)
public/.htaccess         Hostinger config: redirects, security headers, caching
form-service/            Cloudflare Worker that receives contact-form submissions
scripts/                 serve-out.mjs (local static server), local-form-service.mjs
tests/                   Playwright specs and visual comparison tools
```

Breakpoints mirror the original theme: `sm` 480, `md` 768, `lg` 1024, `xl` 1280, plus `lp:` for the
theme's 1280–1439 px "laptop" tier (defined in `globals.css`).

Deployment, the form service and rollback are documented in `DEPLOYMENT.md`.
