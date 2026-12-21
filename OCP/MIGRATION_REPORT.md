# Migration Report — occamscapital.com (WordPress → Next.js static)

Date: 2026-10-28 · Status: **ready for staging**. Not deployed. One external dependency (contact-form
delivery) and four content confirmations are outstanding — see §4 and §5.

## 1. What was delivered

| # | Deliverable | Where |
|---|---|---|
| 1 | Next.js 16 App Router project (React 19, TypeScript, Tailwind CSS 4), static export | repository root, `src/` |
| 2 | Page and content inventory of the original site | `MIGRATION_AUDIT.md` |
| 3 | Original visual assets stored locally (logos, photos, video, icons, fonts) + WebP copies | `public/assets/`, `src/content/icons.ts` |
| 4 | All 10 public pages + 404 migrated and visually matched | `src/app/*` |
| 5 | Responsive implementation matching the theme's tiers (<480, 480–767, 768–1023, 1024–1279, 1280–1439, ≥1440, ≥1680) | |
| 6 | SEO: original titles, canonicals, robots, Open Graph; `sitemap.xml`, `robots.txt`, favicon; 301s for retired URLs | `src/content/seo.ts`, `src/app/sitemap.ts`, `public/.htaccess` |
| 7 | Contact form (same fields, labels, messages) + secure form service with tests | `src/components/sections/ContactForm.tsx`, `form-service/` |
| 8 | Playwright functional and visual tests, comparison tools | `tests/`, `playwright.config.ts` |
| 9 | Production static export | `out/` (see §6 for how it was built) |
| 10 | Hostinger deployment, cut-over and rollback guide | `DEPLOYMENT.md` |
| 11 | This report and QA evidence | `MIGRATION_REPORT.md`, `MIGRATION_QA.md` |

No WordPress, PHP, Elementor, jQuery, plugin code or database is used at runtime. The client-side
JavaScript is limited to: fixed header, mobile menu, carousel, rotating word, entrance animations,
team bio dialog, contact form, GTM.

## 2. Verified results

- **Visual parity:** 40/40 route × width comparisons against the live site pass (≤3 % pixel mismatch on
  desktop/tablet, ≤5 % on mobile, page height within 8 px; most pages within 0–3 px). Spot checks at
  320, 360, 1100, 1280, 1300, 1420, 1600, 1680 and 1920 px: within 3 px. Details: `MIGRATION_QA.md §2`.
- **Interactions:** hover/active colours, underline, dropdown, fixed header timing, mobile menu, carousel
  timing, team caption reveal and bio pop-ups, icon-card and stat-card hovers reproduced from measurements
  of the original; 9/9 compared hover states are identical.
- **Content:** all copy, statistics ($25B+, 50+, 5+ decades, $20B+), daggers and footnotes, bios,
  compliance lines (BA Securities / FINRA / SIPC / BrokerCheck), contact details and legal documents copied
  verbatim. Theme demo content, the Lorem Ipsum bio and hidden template markup were not migrated.
- **Functional:** 125/125 Playwright tests pass (every route on desktop and mobile; links, images, metadata,
  no-JS rendering, 404, sitemap, navigation, dialog, form). Type check and lint clean. Form service 12/12.
- **Contact form:** end-to-end submission proven locally (browser → Worker → email payload). Live delivery
  requires deploying the Worker (§4).
- **Performance:** Lighthouse desktop 98–99, CLS 0 on all tested pages; photos 2.2 MB → 0.6 MB via WebP.

## 3. Intentional differences from the original (need sign-off)

1. **Broken tablet layouts not reproduced** (768–1023 px footer address one character wide; About Mission
   text 39 px wide).
2. **Duplicate content removed** at 768–1279 px (Transaction Execution Advisory and Buy-Side Advisory blocks
   and the Our Services SMB image appeared twice).
3. **Broken links fixed without changing legal text:** Terms' placeholder links (`websiteprivacypolicyurl`,
   `dev.occams.capital`, `bookmark://`) now point to `/privacy-policy/` and the in-page "Content Standards"
   section; "Copyright Policy" is plain text because no such policy exists. SIPC links use `https://`.
   **Legal/compliance should confirm.**
4. Team "Read more" no longer links to the dev domain; pop-up LinkedIn uses the site's own icon (the
   original image was a 404); mobile-menu LinkedIn link goes to the company page instead of `#`.
5. reCAPTCHA badge removed; spam protection is server-side.
6. Descriptive alt text on two images that had a filename / empty alt.
7. `/team/*` single pages (outdated titles) and theme demo URLs 301-redirect instead of being migrated.
8. Copyright year is set at build time.

## 4. Unresolved dependencies (blocking for a fully working launch)

| Item | Owner action | Until done |
|---|---|---|
| **Contact-form delivery** | Create Cloudflare + Resend accounts, verify the sending domain, deploy `form-service/` (DEPLOYMENT.md §3), set `NEXT_PUBLIC_FORM_ENDPOINT`, rebuild. | The form validates input but, on submit, shows an error with team@occamscapital.com. **Submissions are not live.** |
| CSP origin | Put the Worker origin into `.htaccess` (`FORM_ENDPOINT_ORIGIN`); CSP ships as Report-Only. | Report-only, no enforcement |

## 5. Items to confirm with the owner

1. Contact success message — the original's server-side text could not be observed without sending a real
   enquiry; the WPForms default "Thanks for contacting us! We will be in touch with you shortly." is used.
2. Redirecting `/team/<name>/` pages to `/our-team/` (they showed older titles such as "SENIOR ADVISOR").
3. GTM container `GTM-THFNPR9S` is kept; its tags were not inspectable. If it loads tags needing consent,
   a consent banner is a separate decision (none existed on the original).
4. The Terms link fixes in §3.3.

## 6. Build that is in `out/`

`out/` is a **production** build (`npm run build`): GTM `GTM-THFNPR9S` enabled, no form endpoint
configured yet (so the form shows its "could not be sent — email us" message on submit). Once the form
service is deployed, rebuild with the endpoint and upload:

```bash
NEXT_PUBLIC_FORM_ENDPOINT=https://<your-worker>.workers.dev/ npm run build
```

For staging, build with `NEXT_PUBLIC_GTM_ID=` (empty) so test traffic is not recorded. To re-run the
test suite locally use `npm run qa:build && npm test`. Follow `DEPLOYMENT.md`; do not remove WordPress
until staging passes.

## 7. Recommendations (not done — would change content or behaviour)

- Add meta descriptions per page (the original had none; Lighthouse SEO 85–92 is mostly this).
- Consider JSON-LD `Organization` / `FinancialService` markup.
- Footer copyright colour `#7A7F91` on navy fails WCAG AA contrast; "Learn More" links lack context for
  screen readers; heading levels skip (original structure). All kept for fidelity.
- Provide a poster frame for the hero video to improve mobile LCP and data use.
- Remove the old WordPress demo content from Google's index faster by submitting the new sitemap and
  monitoring Search Console after cut-over.
