# Contact-form service

Cloudflare Worker that receives submissions from the static site's contact form
(`src/components/sections/ContactForm.tsx`) and emails them via the Resend API.

- Server-side validation (required email, format, length limits, no header injection)
- Spam handling: honeypot field `website`, minimum fill time (`elapsedMs` ≥ 3 s), optional Cloudflare Turnstile
- Per-IP rate limiting (Workers Rate Limiting binding, 5 per minute)
- CORS restricted to `ALLOWED_ORIGINS`
- Secrets only in Worker environment; submission content is never logged

Request: `POST` JSON `{ name, company, email, message, website, elapsedMs, pageUrl, pageTitle, turnstileToken }`.
Response: `{ "ok": true }` or `{ "ok": false, "error": "…" }` with 4xx/5xx.

Deploy and configuration: see `../DEPLOYMENT.md §3`. Tests: `node --test test/`.
Local run (email stubbed): `node ../scripts/local-form-service.mjs`.
