# Deployment — Hostinger static hosting

The site is a fully static export (`out/`). It needs no PHP, database or Node.js on the server.
The only runtime dependency outside Hostinger is the **contact-form service** (§3).

> Do **not** delete or overwrite the live WordPress installation until the staging validation in
> §5 has passed and the owner has approved the cut-over.

---

## 1. Prerequisites

- Node.js ≥ 20.9 (tested with Node 26) and npm.
- Hostinger hPanel access (File Manager or FTP/SFTP) for the domain.
- For the contact form: a Cloudflare account (free plan is enough) and a transactional email
  provider account (the provided service uses **Resend**; any provider can be swapped in).

## 2. Build

```bash
npm ci
cp .env.example .env.production.local   # then edit, see below
npm run typecheck && npm run lint
npm run build                           # writes out/
```

`.env.production.local` (values are compiled into the public JavaScript — **never put secrets here**):

| Variable | Required | Meaning |
|---|---|---|
| `NEXT_PUBLIC_FORM_ENDPOINT` | yes, for a working form | HTTPS URL of the deployed form service, e.g. `https://occams-contact-form.<account>.workers.dev/` |
| `NEXT_PUBLIC_TURNSTILE_SITE_KEY` | optional | Cloudflare Turnstile site key (then also set `TURNSTILE_SECRET` on the Worker) |
| `NEXT_PUBLIC_GTM_ID` | optional | Defaults to the original container `GTM-THFNPR9S`. Set it to an empty value for **staging** builds. |

If `NEXT_PUBLIC_FORM_ENDPOINT` is empty, the form validates input but on submit shows
"Sorry, your message could not be sent … email us at team@occamscapital.com". It never pretends
to have sent anything.

## 3. Contact-form service (`form-service/`)

A Cloudflare Worker that validates submissions server-side, rejects spam (honeypot field,
minimum fill time, optional Turnstile), rate-limits per IP (5/minute), allows only listed origins
(CORS), and emails the enquiry through Resend with `Reply-To` set to the visitor. It does not log
submission content. Unit tests: `npm run test:form-service`.

1. Verify `occamscapital.com` as a sending domain in Resend (add the DNS records it shows in hPanel → DNS) and create an API key.
   The email reproduces the WPForms notification: to `admin@occamscapital.com`, subject "New Enquiry - {Full Name}",
   from "Contact Form <team@occamscapital.com>", Reply-To the visitor.
2. Deploy:
   ```bash
   cd form-service
   cp wrangler.toml.example wrangler.toml      # MAIL_TO / MAIL_FROM preset to the WPForms values; set ALLOWED_ORIGINS
   npx wrangler login
   npx wrangler secret put RESEND_API_KEY
   npx wrangler secret put TURNSTILE_SECRET    # only if you use Turnstile
   npx wrangler deploy
   ```
   `ALLOWED_ORIGINS` must contain every origin that will host the form (production and staging),
   e.g. `https://occamscapital.com,https://staging.occamscapital.com`.
3. Put the Worker URL in `NEXT_PUBLIC_FORM_ENDPOINT` and rebuild.
4. In `public/.htaccess` replace `FORM_ENDPOINT_ORIGIN` in the CSP header with the Worker origin.
5. Send one real test enquiry and confirm it arrives at `MAIL_TO`.

**Alternative without Cloudflare:** any HTTPS endpoint that accepts the JSON body
`{name, company, email, message, website, elapsedMs, pageUrl, pageTitle, turnstileToken}` and answers
`{"ok": true}` (HTTP 2xx) works, e.g. a Formspree form endpoint (`https://formspree.io/f/<id>`). In that
case server-side validation/rate limiting are the provider's, and the honeypot/time checks are not enforced.

**Local end-to-end test:** `npm run qa:build`, then `npm run serve` and `npm run form:local` (the Worker
running on `localhost:8787` with email delivery stubbed) — or simply `npm test`, which starts both.

## 4. Upload to Hostinger

1. **Back up first** (see §7): download a full backup of `public_html` and the WordPress database from
   hPanel → Files → Backups (or Website → Backups).
2. Build for **staging** (recommended: a subdomain such as `staging.occamscapital.com`, created in
   hPanel → Domains → Subdomains). Upload the **contents** of `out/` (not the folder itself) into that
   subdomain's document root. Include the hidden file **`.htaccess`**.
   - File Manager: upload a zip of `out/` contents and use "Extract".
   - SFTP: `rsync -av --delete out/ user@host:domains/<domain>/public_html/` (staging root first).
3. In hPanel → Security → SSL, make sure the certificate is active. If the canonical-host redirect in
   `.htaccess` causes a redirect loop (some proxy set-ups do not expose `HTTPS`), remove that block and
   enable **Force HTTPS** in hPanel instead.
4. Expected structure on the server:
   ```
   public_html/
     .htaccess  404.html  index.html  robots.txt  sitemap.xml  favicon.ico
     about/index.html  our-services/index.html  …  _next/static/…  assets/…
   ```

## 5. Staging validation (must pass before cut-over)

Run the automated suites against staging:

```bash
BASE_URL=https://staging.occamscapital.com npx playwright test tests/functional.spec.ts
REF_URL=https://occamscapital.com BASE_URL=https://staging.occamscapital.com npm run test:visual
```

Manual checklist:

- [ ] Every URL in `sitemap.xml` loads with and without the trailing slash (the latter 301-redirects).
- [ ] `/home/`, `/team/david-king/`, `/privacy-policy-2/`, `/wp-sitemap.xml` return 301 to the targets in `MIGRATION_AUDIT.md §2.2`.
- [ ] An unknown URL shows the 404 page with status 404; `/404/` also returns 404.
- [ ] Contact form: send a real test enquiry; it arrives; the success message appears.
- [ ] Response headers include `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`.
- [ ] Browser console shows no CSP report-only violations except expected third parties (then enforce, §6).
- [ ] GTM: in Tag Assistant, the container loads on production builds (not on staging builds).
- [ ] Mobile menu, team pop-ups, fixed header, map and video work on a real phone.

## 6. After launch: harden headers

1. When the CSP shows no unexpected violations for a few days, rename the header in `.htaccess` from
   `Content-Security-Policy-Report-Only` to `Content-Security-Policy`.
2. Once HTTPS is confirmed on the final domain, uncomment the `Strict-Transport-Security` line.
3. Re-submit `https://occamscapital.com/sitemap.xml` in Google Search Console and watch the
   "Pages" report for 404s from old WordPress URLs; add redirects to `.htaccess` as needed.

## 7. DNS / cut-over

The domain already points at Hostinger. Two options:

- **Same hosting account (typical):** after staging passes, move WordPress files out of `public_html`
  into a dated folder **outside** the web root (e.g. `~/wp-backup-2026-10-28/`) — do not delete them —
  then upload `out/` contents into `public_html`. Downtime is the copy time (seconds to a minute).
  Keep the WordPress database untouched.
- **New hosting/plan:** deploy and validate on the new plan with a temporary domain, then change the
  domain's A/AAAA records (or nameservers) in hPanel → DNS. Lower the TTL to 300 s a day before.

Immediately after cut-over: run the §5 checklist against `https://occamscapital.com`, then check
Search Console and analytics for the next week.

## 8. Rollback

- **Same account:** move the static files out of `public_html` (e.g. into `~/static-site-<date>/`) and
  move the WordPress files from `~/wp-backup-<date>/` back into `public_html`. The database was never
  changed, so WordPress resumes as before.
- **Backup restore:** hPanel → Backups → restore the files backup taken in §4.1.
- **DNS option:** point the records back to the previous IP.

Keep the WordPress backup for at least 30 days after launch.

## 9. Updating content later

Content lives in `src/content/*` (site-wide text, team bios, SEO metadata, legal HTML) and the page files in
`src/app/*/page.tsx`. Edit, run `npm run build` and the tests, then upload `out/` again
(`rsync --delete` keeps the server in sync). Do not edit files on the server.

## 10. External dependencies

| Dependency | Needed for | If unavailable |
|---|---|---|
| Form service + email provider | contact form delivery | form shows an error with the email address |
| Google Fonts files | none (self-hosted) | — |
| Google Maps | map on Contact | map area stays blank; address remains in the footer |
| Google Tag Manager | analytics | no tracking; site unaffected |
| LinkedIn, FINRA, SIPC, BA Securities, BrokerCheck | outbound links | — |
