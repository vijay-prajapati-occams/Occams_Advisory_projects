# Migration QA — evidence

Run date: 2026-10-28. Build: `npm run qa:build` (contact form pointed at the local Worker, GTM off),
served from `out/` by `scripts/serve-out.mjs` (Apache-like: directory index, trailing-slash 301, 404 page).
Reference: the live WordPress site https://occamscapital.com/ at the same time.

## 1. Summary

| Check | Result |
|---|---|
| `npm run typecheck` (tsc) | **Pass** — 0 errors |
| `npm run lint` (ESLint, next/core-web-vitals + typescript) | **Pass** — 0 errors, 0 warnings |
| `npm run build` (static export) | **Pass** — 10 pages + 404 + robots.txt + sitemap.xml |
| `npm run test:form-service` (node:test) | **Pass** — 12/12 |
| `npm test` (Playwright, desktop 1440 + mobile 390) | **Pass** — 125 passed, 0 failed, 0 flaky (43 skipped = device-specific cases on the other project) |
| Visual parity, 10 routes × 4 widths (1440, 1366, 1024, 390) | **Pass** — 40/40 within threshold (≤3 % desktop/tablet, ≤5 % mobile; page height within 8 px) |
| Hover / interaction states vs original (9 elements) | **Pass** — computed styles identical |
| Horizontal overflow sweep, 11 routes × 19 widths (320–2560) | **Pass** — none (original overflows by 15 px on Our Team) |
| End-to-end form submission (browser → Worker → mail outbox) | **Pass** — validation messages, success message, email payload with Reply-To |
| WordPress/PHP runtime references in source/output | **None** (only `.htaccess` redirect rules for old media URLs) |

## 2. Visual parity (pixelmatch, threshold 0.15, nondeterministic regions masked)

Masked on both sides: hero video, carousel captions, rotating word, Google Map, reCAPTCHA badge,
scroll-to-top button; entrance animations forced to their end state.

| Route | 1440 | 1366 | 1024 | 390 |
|---|---|---|---|---|
| `/` | 0.17 % · 2588/2588 | 0.37 % · 2501/2501 | 0.59 % · 2379/2380 | 0.89 % · 2700/2700 |
| `/about/` | 0.41 % · 2255/2255 | 1.22 % · 2130/2129 | 0.50 % · 2944/2944 | 3.96 % · 3109/3106 |
| `/our-services/` | 0.08 % · 2775/2775 | 1.51 % · 2631/2631 | 0.02 %* · 2997/2355 | 1.90 % · 2836/2836 |
| `/debt-capital-advisory/` | 0.22 % · 2298/2298 | 1.69 % · 2304/2307 | 0.17 %* · 2803/2338 | 2.45 % · 4487/4490 |
| `/smb-ma-and-strategic-advisory/` | 1.24 % · 2262/2264 | 1.54 % · 2221/2223 | 0.32 %* · 2745/2320 | 2.69 % · 4439/4444 |
| `/principal-investing/` | 0.19 % · 984/984 | 0.25 % · 941/941 | 1.22 % · 907/908 | 3.01 % · 1211/1209 |
| `/our-team/` | 0.13 % · 1436/1436 | 0.20 % · 1357/1357 | 0.25 % · 1236/1236 | 1.31 % · 3381/3380 |
| `/contacts/` | 0.84 % · 1820/1821 | 0.42 % · 1785/1785 | 0.11 % · 2223/2223 | 2.15 % · 2312/2311 |
| `/terms-conditions/` | 0.28 % · 9441/9441 | 0.65 % · 10304/10304 | 0.11 % · 10165/10166 | 1.73 % · 18788/18787 |
| `/privacy-policy/` | 0.39 % · 12443/12443 | 0.89 % · 12744/12747 | 0.10 % · 12900/12901 | 2.36 % · 22396/22395 |
| 404 page | 0.18 % · 1559/1559 | 0.95 % · 1406/1407 | 0.63 % · 1290/1290 | 2.81 % · 1225/1223 |

Format: mismatch · reference height / local height (px).
\* Compared above the point where the original repeats content at tablet widths (MIGRATION_AUDIT.md D3);
the page is shorter because the duplicate is shown once.

Residual mismatch is sub-pixel text antialiasing and 1–3 px vertical offsets; mobile percentages are
higher because the screenshots are narrow (the same pixel count is a larger share).

Additional widths checked by page height (text-geometry diff, `tests/visual/textdiff.mjs`):
1280, 1300, 1420, 1600, 1680, 1920, 320, 360 — all pages within 3 px; 1100 — all pages within 3 px except
the three tablet duplicate pages. 480–767 px: Terms exact, other pages within 6–93 px (small spacing differences
in the theme's 480–767 tier, see §6).

**768 px:** not compared pixel-for-pixel — the original renders broken layouts there (footer address one
character wide, Mission text 39 px wide; pages 2,000–3,000 px taller). Our 768 px renders were reviewed
directly (tablet header, 4-column team grid, 2-column cards, three-column footer).

Diff images: `npm run compare` writes reference | local | diff sheets to `tests/__screenshots__/diff/`.

## 3. Interaction states (original vs local computed styles, `tests/visual/hover-compare.mjs`)

| Element | State | Result |
|---|---|---|
| Nav link underline | hover | 61.58 px × 2 px `#D5AF66` — match |
| Current nav item | static | 2 px `#D5AF66` — match |
| "Learn More" button | hover | `#F16A21` / white — match |
| Footer Terms / email links | hover | white — match |
| Footer LinkedIn icon | hover | `#F16A21` — match |
| Service icon card | hover | `#FF781D`, `0 3px 30px rgba(0,0,0,.05)` — match |
| Service icon card title | hover | white — match |
| Dropdown link | hover | `#002857` — match |

Behaviours verified by Playwright (`tests/functional.spec.ts`): desktop dropdown + navigation, fixed
header show/hide thresholds, mobile menu open/expand/Escape/focus return/navigation, scroll-to-top,
hero carousel caption + rotating word, team bio dialog (content, email link, Escape, close button)
for all four members, contact form validation and submission, map embed.
Measured against the original during development: carousel timing (2.0 s dwell, 1.5 s slide), fixed
header trigger formula, team caption hover reveal, stats-card overlay swap (gradient 0.6 → black 0.6).

## 4. Route checks (both projects)

For each of the 10 routes: HTTP 200; `<title>`, canonical, robots, `og:description` equal to the
original; `lang="en-US"`; full footer disclosure present; every rendered image loaded and has an `alt`
attribute; main content present with JavaScript disabled. Also: all internal links return 200; every
`target="_blank"` link has `rel="noopener"`; no links to `dev.occams.capital` or placeholder URLs;
Privacy table-of-contents anchors all resolve; `#content-standards` exists in Terms; unknown URL →
404 status with the 404 page; `sitemap.xml` lists all 10 URLs; `robots.txt` references it.

## 5. Performance and accessibility (Lighthouse 12, local static server)

| Page | Desktop perf | Mobile perf (simulated) | Mobile perf (devtools throttling) | CLS | Best practices | A11y |
|---|---|---|---|---|---|---|
| `/` | 99 | 77 | 94 (LCP 1.9 s) | 0 | 100 | 94 |
| `/about/` | 98 | 75 | 81 (LCP 3.7 s) | 0 | 100 | 94 |
| `/our-team/` | 99 | 81 | — | 0 | 100 | 94 |
| `/contacts/` | 99 | 78 | — | 0 | 100 | 95 |
| `/debt-capital-advisory/` | 98 | 80 | — | 0 | 100 | 95 |

Photos are served as WebP (2.2 MB → 0.6 MB). The homepage's largest asset is the original 3.8 MB hero
video (unchanged). Remaining Lighthouse flags come from original content/design and were left as-is:
no meta descriptions (SEO 85–92), "Learn More" link text, heading order (original H-levels), footer
copyright contrast (`#7A7F91` on navy).

Keyboard: skip links, logical tab order, visible focus ring (orange), dropdown opens on focus, mobile
menu traps focus and closes on Escape, bio dialog is a native modal `<dialog>`. `prefers-reduced-motion`
disables the entrance animations, carousel sliding and word rotation.

## 6. Known remaining differences

| Area | Difference |
|---|---|
| 768–1023 px | Footer and About Mission use sane layouts instead of the original's collapsed columns (D1, D2). |
| 768–1279 px | Duplicated blocks on Our Services, Debt and SMB are shown once (D3). |
| 480–767 px | Some sections differ from the original by 6–93 px in total page height (spacing values of the theme's large-phone tier were not all individually measured). Layout and content are the same. |
| All pages | No reCAPTCHA badge (anti-spam is server-side). |
| Team pop-ups | LinkedIn icon shown instead of the original's broken image (D5). |
| Contact | Success message text is the WPForms default (original not observable). |
| Copyright year | Rendered at build time; rebuild yearly or at any content update. |
