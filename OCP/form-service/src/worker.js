// Cloudflare Worker: receives contact-form submissions from the static site,
// validates them server-side, applies anti-spam and rate limiting, and sends
// the enquiry by email through the Resend API. No submission content is logged.
//
// Environment (set with `wrangler secret put` / dashboard — never in the site):
//   RESEND_API_KEY     secret   Resend API key
//   MAIL_TO            var      recipient (WPForms used admin@occamscapital.com)
//   MAIL_FROM          var      verified sender (WPForms used "Contact Form <team@occamscapital.com>")
//   ALLOWED_ORIGINS    var      comma-separated, e.g. https://occamscapital.com,https://staging.example.com
//   TURNSTILE_SECRET   secret   optional; when set, a valid Turnstile token is required
//   RATE_LIMITER       binding  optional Workers Rate Limiting binding (see wrangler.toml)
import { escapeHtml, validateSubmission } from './validate.js';

const json = (status, body, headers) =>
  new Response(JSON.stringify(body), { status, headers: { 'Content-Type': 'application/json', ...headers } });

function corsHeaders(request, env) {
  const origin = request.headers.get('Origin') || '';
  const allowed = (env.ALLOWED_ORIGINS || '').split(',').map((s) => s.trim()).filter(Boolean);
  if (!allowed.includes(origin)) return null;
  return {
    'Access-Control-Allow-Origin': origin,
    'Access-Control-Allow-Methods': 'POST, OPTIONS',
    'Access-Control-Allow-Headers': 'Content-Type, Accept',
    'Access-Control-Max-Age': '86400',
    Vary: 'Origin',
  };
}

async function verifyTurnstile(token, ip, secret, fetchImpl) {
  if (!token) return false;
  const form = new FormData();
  form.append('secret', secret);
  form.append('response', token);
  if (ip) form.append('remoteip', ip);
  const res = await fetchImpl('https://challenges.cloudflare.com/turnstile/v0/siteverify', { method: 'POST', body: form });
  const out = await res.json().catch(() => ({}));
  return out.success === true;
}

const worker = {
  async fetch(request, env, ctx, fetchImpl = fetch) {
    const cors = corsHeaders(request, env);
    if (request.method === 'OPTIONS') return new Response(null, { status: cors ? 204 : 403, headers: cors || {} });
    if (!cors) return json(403, { ok: false, error: 'Origin not allowed.' });
    if (request.method !== 'POST') return json(405, { ok: false, error: 'Method not allowed.' }, cors);

    const length = Number(request.headers.get('Content-Length') || 0);
    if (length > 20000) return json(413, { ok: false, error: 'Payload too large.' }, cors);
    if (!(request.headers.get('Content-Type') || '').includes('application/json')) {
      return json(415, { ok: false, error: 'Unsupported content type.' }, cors);
    }

    const ip = request.headers.get('CF-Connecting-IP') || '';
    if (env.RATE_LIMITER) {
      const { success } = await env.RATE_LIMITER.limit({ key: `contact:${ip}` });
      if (!success) return json(429, { ok: false, error: 'Too many requests. Please try again later.' }, cors);
    }

    let body;
    try {
      body = await request.json();
    } catch {
      return json(400, { ok: false, error: 'Invalid JSON.' }, cors);
    }

    const result = validateSubmission(body);
    if (!result.ok) {
      // Spam is acknowledged as success so bots get no signal; nothing is sent.
      if (result.spam) return json(200, { ok: true }, cors);
      return json(result.status, { ok: false, error: result.error }, cors);
    }

    if (env.TURNSTILE_SECRET) {
      const human = await verifyTurnstile(body.turnstileToken, ip, env.TURNSTILE_SECRET, fetchImpl);
      if (!human) return json(403, { ok: false, error: 'Verification failed.' }, cors);
    }

    if (!env.RESEND_API_KEY || !env.MAIL_TO || !env.MAIL_FROM) {
      return json(503, { ok: false, error: 'Service not configured.' }, cors);
    }

    // Same notification as the original WPForms "Default Notification":
    // subject "New Enquiry - {Full Name}", Reply-To the visitor, fixed greeting and field list.
    const d = result.data;
    const rows = [
      ['Full Name', d.name],
      ['Company', d.company],
      ['Email', d.email],
      ['Message', d.message],
    ];
    const intro = ['Hello Team Occams Capital,', 'Please find new submission on our contact us page'];
    const text = `${intro.join('\n\n')}\n\n${rows.map(([k, v]) => `${k}: ${v}`).join('\n')}\n`;
    const html = `<p>${intro[0]}</p><p>${intro[1]}</p><p>${rows
      .map(([k, v]) => `${k}: ${escapeHtml(v).replace(/\n/g, '<br>')}`)
      .join('<br>')}</p>`;

    const send = await fetchImpl('https://api.resend.com/emails', {
      method: 'POST',
      headers: { Authorization: `Bearer ${env.RESEND_API_KEY}`, 'Content-Type': 'application/json' },
      body: JSON.stringify({
        from: env.MAIL_FROM,
        to: env.MAIL_TO.split(',').map((s) => s.trim()),
        reply_to: d.email,
        subject: `New Enquiry - ${d.name}`,
        html,
        text,
      }),
    });
    if (!send.ok) {
      // Log only the status, never the submission.
      console.error('Email provider error', send.status);
      return json(502, { ok: false, error: 'Message could not be sent.' }, cors);
    }
    return json(200, { ok: true }, cors);
  },
};

export default worker;
