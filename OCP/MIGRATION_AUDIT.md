# Migration Audit — occamscapital.com

Audit of the live WordPress site at https://occamscapital.com/, performed 2026-10-28 with
curl and Playwright (Chromium 156) before and during the rebuild. Everything below was observed
on the public site; items that could not be verified are marked **Unverified**.

Evidence (raw HTML, extracted CSS, per-element computed-style dumps, interaction probes and
screenshots at 1440/1366/1024/768/390 px) was captured during the audit. Reference screenshots
of the original are kept in `tests/__screenshots__/reference/`.

---

## 1. Platform found

| Item | Finding |
|---|---|
| CMS | WordPress 7.1.3, theme **Wizors Investments** (ThemeREX) + **trx_addons**, **Elementor** |
| Plugins visible in markup | Slider Revolution 6.6.20, Popup Builder 4.4.5, WPForms Lite, Contact Form 7 (unused form markup), WooCommerce, The Events Calendar, WP GDPR Compliance (`wpgdprc`, no visible banner), Google reCAPTCHA v3 (invisible badge) |
| Analytics | Google Tag Manager container **GTM-THFNPR9S** (head script + body noscript iframe) |
| Fonts | Google Fonts **DM Sans** 400/500/700 + italics (requested *without* the optical-size axis); **Roboto 500** for the homepage carousel |
| Icon fonts | theme `fontello`, `trx_addons_icons` |
| Server | nginx, PHP (`x-httpd-modphp`) |

## 2. Route inventory

### 2.1 Public pages in navigation (migrated)

| URL | Page title (`<title>`, verbatim) | Linked from |
|---|---|---|
| `/` | `Independent Investment Bank  – Occams Capital Partners` | logo |
| `/about/` | `About – Independent Investment Bank ` | main nav |
| `/our-services/` | `Our Services – Independent Investment Bank ` | main nav, home CTA |
| `/debt-capital-advisory/` | `DEBT CAPITAL ADVISORY  – Independent Investment Bank ` (contains NBSP) | Services dropdown, Services CTA |
| `/smb-ma-and-strategic-advisory/` | `SMB M&A and Strategic Advisory – Independent Investment Bank ` | Services dropdown, Services CTA |
| `/principal-investing/` | `PRINCIPAL INVESTING  – Independent Investment Bank ` (contains NBSP) | Services dropdown, Services CTA |
| `/our-team/` | `Our Team – Independent Investment Bank ` | main nav |
| `/contacts/` | `Contact – Independent Investment Bank ` | main nav |
| `/terms-conditions/` | `Terms & Conditions – Independent Investment Bank ` | footer |
| `/privacy-policy/` | `Privacy Policy – Independent Investment Bank ` | footer, Terms |
| any unknown URL | `Page not found – Independent Investment Bank ` (status 404, header title "URL not found") | — |

### 2.2 Other URLs found (sitemap `wp-sitemap.xml`, all returned 200)

None of these are linked from the site's navigation, footer or page content.

| URL(s) | What it is | Decision |
|---|---|---|
| `/team/aashish-makkar/`, `/team/ramki-ramanarayanan/`, `/team/anupam-satyasheel/`, `/team/david-king/` | Theme "team member" single pages with **older, conflicting** bios/titles (e.g. Aashish shown as "SENIOR ADVISOR") | Not migrated (would publish outdated titles). 301 → `/our-team/`. **Needs owner confirmation.** |
| `/privacy-policy-2/` | Unfinished privacy draft with blanks (`Last updated __________`) | 301 → `/privacy-policy/` |
| `/sidemap/` | Empty "Sitemap" page | 301 → `/` |
| `/home/`, `/business-analyst/`, `/financial-advisor/` | Theme demo pages (Lorem Ipsum, "Professional Personal Accountants", London phone number, shop) | 301 → `/` |
| `/testimonials/` | Theme demo testimonials ("Kevin Finch, Business Owner"…) — fabricated, and a compliance risk for a FINRA-member broker-dealer context | 301 → `/` |
| `/faqs/` | Theme demo FAQ ("What is a strategic block?") | 301 → `/` |
| `/events/`, `/events/category/lessons/` | Events Calendar demo ("The Lecture 'Goal Achievement'") | 301 → `/` |
| `/portfolio/*` (23), `/portfolio_group/*` (4) | Theme demo portfolio | 301 → `/` |
| `/product/*` (8), `/product-category/*` (4), `/product-tag/*` (8) | WooCommerce demo shop | 301 → `/` |
| `/layouts/*` (20), `/layouts_group/*` | Theme layout templates | 301 → `/` |
| `/tag/*`, `/author/anupams/`, `/team_group/financiers/`, `/testimonials_group/*` | Archives | 301 → `/` or `/our-team/` |
| `/wp-sitemap*.xml`, `/feed/`, `/comments/feed/` | WordPress system URLs | sitemap → `/sitemap.xml`, feeds → `/` |

All redirects are in `public/.htaccess`. `robots.txt` on the original pointed to `/wp-sitemap.xml`
and disallowed WooCommerce/wp-admin paths; the new one allows everything and points to `/sitemap.xml`.

### 2.3 Hidden markup present on every original page (not migrated)

- Mobile-menu copy of the navigation (rebuilt as the mobile menu).
- Popup Builder content for five bios, including **"Leonard Rodman — Strategic Advisor" with Lorem
  Ipsum text** and an image on `dev.occams.capital` (no trigger anywhere). Omitted.
- A hidden Contact Form 7 form (`your-name`, `company`, `your-email`, `your-message`, "Get In Touch").
  Only the visible WPForms form was rebuilt.
- A second, hidden "To make finance work … goals." heading on About (visible text has no period).

## 3. Global elements

### 3.1 Header
- **Desktop (≥1280 px):** row 112 px (109 px at 1280–1439 px), padding 20 px 55 px. Logo `Asset-8.png`
  (inner pages) / `Asset-4@3x.png` white (home), max-height 50 px. Nav links DM Sans 500 16/24 px, padding
  0.9em (0.8em at 1280–1439). Home: nav starts right after the logo, white text, navy underline. Inner pages:
  nav right-aligned, `#313335`, **gold `#D5AF66` 2 px underline** grows from 0 → 100 % on hover/current (0.2 s).
- **Dropdown (Our Services):** white panel 180 px wide, padding 12 px 0, shadow `1px 1px 2px rgba(0,0,0,.2)`,
  links 12/18 px `#000`, hover `#002857`, items "Debt Capital Advisory", "SMB M&A and Strategic Advisory",
  "Principal Investing".
- **Fixed header (desktop):** separate white 72 px row, shadow `0 3px 10px rgba(0,0,0,.1)`, logo 305×45.
  Appears when `scrollY > 112 + max(300, 0.75 × viewport height)`, slides in; hidden when scrolling down more
  than 50 px past 1.5 × viewport height, re-shown on scrolling up (trx_addons algorithm, re-implemented).
- **Tablet/mobile (<1280 px):** logo + burger (fontello `e9d7`). Row 77 px (768–1279) / 62 px (<768).
  Same fixed behaviour; when fixed the home row turns **orange `#F16A21`**, inner pages white.
- **Mobile menu:** full-screen navy panel opening with a 0.45 s height transition; white logo, close icon;
  centred links DM Sans 700 22/33 px; "Our Services" has an arrow toggle revealing the three sub-links
  (16 px); LinkedIn icon below a rule. On the original the LinkedIn link pointed to `#`.
- **Page title block (inner pages):** H1 57/57 px, −1.8 px letter-spacing (46 px at 1024–1279, 38/42 at
  768–1023, 30/35 at 480–767, 27/31 below), followed by the inline chevron SVG.

### 3.2 Footer (all pages, verbatim)
- White logo, LinkedIn circle (45 px, border `rgba(255,255,255,.15)`, hover orange) → `https://www.linkedin.com/company/occamscapital/`.
- **Address:** Occams Capital Partners LLC / (At Rockefeller Center) / 1270 Ave of the Americas, 7th Fl -1150 / New York, NY 10020 / United States
- **Contact:** team@occamscapital.com
- **Disclosure:** "Securities Products and Investment Banking Services are offered through BA Securities, LLC,
  member FINRA, SIPC. Occams Capital Partners LLC and BA Securities, LLC are separate, unaffiliated entities.
  To learn more about the professional background of Occams Capital Partners LLC and our Registered
  Representatives, please visit FINRA BrokerCheck. Past performance, awards, or testimonials are not
  indicative of future results. No guarantee of future performance or success is implied."
  (links: basecuritiesllc.com, finra.org, sipc.org, brokercheck.finra.org; two non-breaking spaces in "LLC and").
- "Occams Capital © 2026. All Rights Reserved." (year is generated; rebuilt to use the build year),
  "Terms & Conditions | Privacy Policy".
- Scroll-to-top button (`#4C4951`, 43 px, appears after 100 px of scroll).

### 3.3 Design tokens (from the theme scheme)
| Token | Value |
|---|---|
| Navy | `#002856` |
| Orange (hover / accents) | `#F16A21`; icon-card hover `#FF781D` |
| Gold underline | `#D5AF66` |
| Page background | `#F5F4EF`; borders `#E5E2D8` |
| Text dark / body / muted | `#313335` / `#656565` / `#909090` |
| Footer text / copyright / rule / disclosure | `#9D9C99` / `#7A7F91` / `#535257` / `#B9B4B4` |
| Form | button `#066AAB`, error `#D63637` |
| Root font size | 17 px ≥768 px, 16 px below; body line-height 1.647em |
| Breakpoints | 480, 768, 1024, 1280, 1440 (theme "laptop" tier 1280–1439), 1680 |
| Containers | 1320 px (≥1440), 1130 px (1280–1439), full width below |

## 4. Page inventories

All copy below is reproduced exactly in the rebuild (source files in `src/app/**` and `src/content/**`).

### `/` Home
1. **Hero** (navy, full viewport height ≥768): Slider Revolution carousel with 3 captions — "Trusted
   Advisors to Middle Market and SMBs", "Bespoke solutions for our clients", "Confidantes to Business Owners
   and Leaders" (Roboto 500, 40/46 px at 850 px grid, scaled to column width). Timing measured: 2.0 s dwell,
   1.5 s ease-out slide, captions fade in ~150 ms after arrival; caption 1 fades out after 1.4 s; rewinds
   3→1. Intro text (14 px, max 731 px): "We are an independent investment banking and merchant banking firm
   specializing in providing / strategic advisory and capital markets services to help our clients succeed
   and to maximize shareholder value". Right: looping muted video `2338079_Usa_United_Tourism_1080x1080_1.webmhd-2.webm`
   (width `43.9vw − 65px`, 1 : 1.48 crop, pinned right).
2. **Image + services:** photo `img-11-copyright` (520×642) with navy caption box "Maximizing Strategic
   Success and Shareholder Value"; list (H5) "DEBT CAPITAL ADVISORY", "SMB M&A STRATEGIC ADVISORY",
   "PRINCIPAL INVESTING"; "Learn More" → `/our-services/`. Photo and caption use the fade-in-up entrance.
3. **Statement (H1):** "We leverage over five decades of senior leadership advisory experience, driven by
   <u>loyalty. / integrity. / excellence.</u>" — the word swaps every 1.5 s (inline script on the original).

### `/about/`
- **Mission** (navy half + photo `About-Page_Mission`): H2 "Mission", "To make finance work in accomplishing clients’ strategic vision and goals".
- **Values** (white): H1 "Values"; Loyalty — "Always place our clients’ interests first"; Excellence —
  "Passionately navigating client success leveraging our institutional expertise and relationships";
  Integrity — "Objective advice, transparent process" (fontello icons on rotated cream blobs).
- **Our Experience By Numbers:** "$25B+ in cumulative deal value†", "50+ deals closed†", "5+ decades of
  cumulative senior leadership advisory experience" (cover images, bottom gradient; hover swaps to a 60 % black
  overlay). Footnote: "† Includes transactions completed by the firm’s professionals at prior firms".

### `/our-services/`
Three rows (image + text): DEBT CAPITAL ADVISORY (Debt Arranging, Transaction Execution Advisory, Corporate
Finance Advisory), SMB M&A AND STRATEGIC ADVISORY (Sell-side Advisory, Buy-side Advisory, Life Cycle
Advisory), PRINCIPAL INVESTING — each with "Learn More" to its page. Image alts kept from the media library.

### `/debt-capital-advisory/`
- **Debt Arranging** — "Raise debt from traditional and alternative capital sources"; Credit Positioning,
  Introduce Capital Sources, Negotiate Commercial Issues, Tactical Deal Decisions; **"$20B+ capital raised †"**;
  "† Includes transactions completed by the firm’s professionals at prior firms"; cards: Bank & Asset-Backed
  Facilities, Subordinated/ Mezzanine Debt, Private Credit, ARR Loans.
- **Transaction Execution Advisory** — "Advise on syndicate formation, organization, and implement best
  practices to create competitive tension driving optimal client outcome"; Syndicate Organization, Prioritize
  & Negotiate Transaction Issues, Lender Approach Strategy, Process Management; cards: Bonds, Equity,
  Convertibles, Liability Management.
- **Corporate Finance Advisory** — "Advise on financial policy decisions to optimize access to capital and
  investor engagement"; Capital Instrument Selection, Liquidity Planning, Financial Policy Decisions, Investor
  Communication Strategies; cards: Capital Structure Review, Financial Roadmap, Capital Allocation, Investor Positioning.
- Cards: white, icon (inline SVG, evenodd fill), hover → `#FF781D` background, white icon/title.

### `/smb-ma-and-strategic-advisory/`
- **Sell-Side Advisory** — "Advise business owners on finding the ideal partner and buyer for full or partial
  liquidity"; Strategic Alternatives Analysis, Valuation Assessment & Positioning, Develop Map of Potential
  Buyers and Partners, Negotiate Commercial Terms; cards: Full or Partial Sale, Recapitalization, Divestitures,
  Joint Ventures & Alliances.
- **Buy-Side Advisory** — "Advise clients to strategize and execute on corporate development opportunities";
  Develop Acquisition Roadmap, Target Identification & Introduction, Strategic Due Diligence Support, Tactical
  Deal Negotiations; cards: Sector Assessment, Approach & Negotiations, Target Identification, Acquisition Deal Close.
- **Life Cycle Advisory** — "Provide client-life-cycle based advisory services to plan and accomplish strategic
  goals"; Strategic Assessment & Execution Roadmap, Exit/Succession Planning, Turnaround Strategy & Interim
  C-Level Support, Strategic CFO Advisory & Support; cards: Situation Assessment, Exit Planning, Turnaround
  Advisory, Growth Planning.

### `/principal-investing/`
"We invest our own capital in selected opportunities by:" — Partnering with management teams and owners;
Leveraging our relationships to identify proprietary opportunities which fit our investment goals; Providing
flexible and bespoke capital solutions across the capital stack.

### `/our-team/`
Navy intro band (same intro text, 20 px). Four cards (photo 330×462 ratio, navy caption box):
| Name | Title | LinkedIn | Bio pop-up extras |
|---|---|---|---|
| Aashish Makkar | President & Head of Investment Banking | linkedin.com/in/aashishmakkar | email aashish.makkar@occamscapital.com; compliance line "Aashish is Registered Representative of BA Securities, LLC, member FINRA, SIPC" |
| Ramki Ramanarayanan | Managing Director & Head of Strategic Advisory | linkedin.com/in/ramki-ramanarayanan-a629a5 | email ramki.ramanarayanan@occamscapital.com |
| Anupam Satyasheel | Strategic Advisor | linkedin.com/in/anupamsatyasheel | "Follow on Linked In" |
| David King | Strategic Advisor | linkedin.com/in/thekingconsulting | "Follow on Linked In" |

Desktop: "Read more | Linkedin" slides into the caption box on hover; below 1280 px always visible.
"Read more" opens the bio pop-up (navy, close button image, Esc/overlay close). Full bios: `src/content/team.ts`.

### `/contacts/`
Navy intro band; Google Maps embed (`maps.google.com/maps?…q=1270+Ave+of+the+Americas…`, 800 px tall on
desktop); H3 "Request a complimentary consultation with an investment banking professional"; WPForms form
#24502: **Full Name**, **Company**, **Email \*** (required), **Your Message**, button **Submit**
(`#066AAB`, "Sending..." while submitting). Messages: "This field is required.", "Please enter a valid
email address." Notification (provided by the owner): to **admin@occamscapital.com**, subject "New Enquiry - {Full Name}", from "Contact Form <team@occamscapital.com>", Reply-To the visitor, body "Hello Team Occams Capital, / Please find new submission on our contact us page / Full Name / Company / Email / Message" — reproduced by the form service. Success text: **Unverified** (server-side setting; sending a real enquiry to observe it
was not appropriate) — the rebuild uses the WPForms default "Thanks for contacting us! We will be in touch
with you shortly." **Confirm with the owner.**

### `/terms-conditions/` and `/privacy-policy/`
Full documents copied from the rich-text widgets (`src/content/legal/*.html`): Terms "Last Modified: March 19,
2024"; Privacy (Termly) "Last updated 5th March 2024", with table of contents anchors and the CCPA category
table. Only editor attributes (`data-*`, Office class names) were removed; text and inline styles are unchanged.

## 5. Defects found on the original and how they were handled

| # | Original behaviour | Handling in the rebuild |
|---|---|---|
| D1 | At 768–899 px the footer Address column collapses to ~8 px, rendering one character per line (page becomes ~3,000 px taller). | Not reproduced: sane three-column footer. |
| D2 | At 768–1023 px the About "Mission" text column collapses to 39 px wide. | Not reproduced: proportional padding. |
| D3 | At 768–1279 px the **Transaction Execution Advisory** (Debt) and **Buy-Side Advisory** (SMB) blocks are shown **twice**, and the SMB image on Our Services is shown twice. | Shown once (no accidental duplicate content). |
| D4 | Team "Read more" links for Ramki, Anupam, David point to `dev.occams.capital` (intercepted by JS to open the pop-up). | Buttons opening the pop-up; no dev-domain links. |
| D5 | Pop-up LinkedIn image `occamsadvisory.com/blog/…/Group-5544@2x.png` returns **404** (broken image). | The site's own LinkedIn glyph is used. |
| D6 | Terms links to `http://websiteprivacypolicyurl/` (×2), `http://dev.occams.capital/dev/privacy-policy`, `http://draftcopyrightpolicyhere/`, `bookmark://Content_Standards`. | Repointed to `/privacy-policy/` and the in-page "Content Standards" heading; "Copyright Policy" kept as plain text (no such page exists). **Legal text unchanged — please confirm.** |
| D7 | `http://www.sipc.org/` does not respond over plain HTTP. | Footer and bio use `https://www.sipc.org/` (same destination). |
| D8 | Mobile-menu LinkedIn link `href="#"`. | Links to the company LinkedIn page used in the footer. |
| D9 | Our Team page scrolls horizontally by 15 px at desktop widths. | Not reproduced. |
| D10 | Home photo alt text is the filename `img-11-copyright`; About Mission image has empty alt. | Descriptive alt text added (no visible change). |
| D11 | Contact page `og:description` contains the WPForms "Please enable JavaScript…" noscript text. | That fragment removed; rest of the excerpt kept. |

## 6. SEO metadata (preserved)

- `<title>` strings exactly as in §2.1; `<link rel="canonical">` to the same `https://occamscapital.com/…/` URLs;
  `<meta name="robots" content="max-image-preview:large">`; `og:type`, `og:site_name` ("Independent Investment
  Bank "), `og:url`, `og:title`, `og:description` (original auto-generated excerpts, whitespace collapsed);
  homepage `og:image` (logo). Favicon/apple-touch icon `Asset-6-1.png` (97×97).
- The original had **no meta descriptions and no JSON-LD**; none were invented (see recommendations in
  `MIGRATION_REPORT.md`).
- Heading levels follow the original (e.g. H1 statement on home, H4/H5/H6 card headings, H6 footer titles).

## 7. Asset inventory (all downloaded from the public site; no stock or generated images)

| Local path | Original |
|---|---|
| `public/assets/logo/logo-white.png` | `/wp-content/uploads/2022/01/Asset-4@3x.png` (2219×327) |
| `public/assets/logo/logo-color.png` | `/wp-content/uploads/2024/02/Asset-8.png` (740×109) |
| `public/assets/logo/logo-color.svg` | `/wp-content/uploads/2024/02/Occams-Capital-Logo.svg` |
| `public/assets/logo/site-icon.png`, `public/favicon.ico` | `/wp-content/uploads/2024/01/Asset-6-1.png` |
| `public/assets/video/home-hero.webm` | `/wp-content/uploads/2024/01/2338079_Usa_United_Tourism_1080x1080_1.webmhd-2.webm` |
| `public/assets/img/home-strategic-success.jpg` | `elementor/thumbs/img-11-copyright-…jpg` (520×642) |
| `public/assets/img/about-mission*.jpg` | `2024/01/About-Page_Mission(-410x273/-768x512/-1536x1024).jpg` |
| `public/assets/img/about-25b.jpg`, `about-50-deals.jpg`, `about-5-decades.jpg` | `2020/05/25B.jpg`, `50Deals-close.jpg`, `close-up-business-people-hands-together-teamwork-concept-1.jpg` |
| `public/assets/img/services-*.jpg` | `elementor/thumbs/DEBT-CAPITAL-ADVISORY_1-copy-…`, `SMB-MA-STRATEGIC-ADVISORY_2-…`, `shutterstock_2114929001-scaled-…` |
| `public/assets/team/*.jpg` | `2020/05/Aashish-M-1.jpg`, `2020/01/RR.jpg`, `2020/01/Anupan-Stayasheel.jpg`, `2020/01/Occams-Day-1-Westin-9-copy.jpg` |
| `public/assets/icons/envelope-solid.png` | `2024/03/envelope-solid-3.png` |
| `public/assets/icons/popup-close.png` | `plugins/popup-builder/public/img/theme_6/close.png` |
| `src/content/icons.ts` | 24 service SVGs (inline on the Debt/SMB pages) + 9 fontello glyph outlines extracted from `fontello.ttf` |
| `src/content/decor404.ts` | 404 page decorative SVGs |
| `public/assets/fonts/*.woff2` | Google Fonts files for the exact request the site made (DM Sans, Roboto 500) — SIL OFL 1.1, licences included |

WebP copies (same dimensions, quality 82) were generated for every photo and are served via `<picture>`/`image-set()`
with the original JPEG as fallback. **Not provided:** a WordPress media-library backup; full-resolution
originals were not available beyond what the public site serves.

## 8. Third-party integrations

| Integration | Original | Rebuild |
|---|---|---|
| Google Tag Manager `GTM-THFNPR9S` | yes | kept (env `NEXT_PUBLIC_GTM_ID`, default on). Container contents not visible to the audit (**Unverified** which tags fire). |
| Google Maps embed | yes | kept (lazy-loaded iframe) |
| reCAPTCHA v3 (WPForms) | badge on every page | removed; spam protection moved server-side (honeypot, timing, rate limit, optional Cloudflare Turnstile) |
| Cookie consent | none visible (wpgdprc assets only) | none |
| Form processing | WPForms (WordPress/PHP) | external service — see `form-service/` and `DEPLOYMENT.md` |
