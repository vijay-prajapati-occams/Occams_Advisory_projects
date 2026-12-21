// Server-side validation for contact-form submissions. Pure functions so they
// can be unit-tested without the Workers runtime.

export const LIMITS = { name: 200, company: 200, email: 254, message: 5000 };

// Same rule the form applies client-side (local@domain.tld), without spaces.
const EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
// Reject header-injection characters in single-line fields.
const SINGLE_LINE = /[\r\n]/;

/**
 * @param {unknown} body Parsed JSON body.
 * @param {{ minElapsedMs?: number }} [opts]
 * @returns {{ ok: true, data: { name: string, company: string, email: string, message: string, pageUrl: string } } | { ok: false, status: number, error: string, spam?: boolean }}
 */
export function validateSubmission(body, opts = {}) {
  const minElapsedMs = opts.minElapsedMs ?? 3000;
  if (!body || typeof body !== 'object' || Array.isArray(body)) return { ok: false, status: 400, error: 'Invalid payload.' };
  const b = /** @type {Record<string, unknown>} */ (body);
  const str = (k) => (typeof b[k] === 'string' ? /** @type {string} */ (b[k]).trim() : '');

  // Honeypot filled or form submitted implausibly fast: treat as spam.
  if (str('website') !== '') return { ok: false, status: 200, error: 'spam', spam: true };
  const elapsed = Number(b.elapsedMs);
  if (!Number.isFinite(elapsed) || elapsed < minElapsedMs) return { ok: false, status: 200, error: 'spam', spam: true };

  const data = {
    name: str('name'),
    company: str('company'),
    email: str('email'),
    message: str('message'),
    pageUrl: str('pageUrl').slice(0, 500),
  };
  if (!data.email) return { ok: false, status: 422, error: 'This field is required.' };
  if (!EMAIL_RE.test(data.email)) return { ok: false, status: 422, error: 'Please enter a valid email address.' };
  for (const [k, max] of Object.entries(LIMITS)) {
    if (data[k].length > max) return { ok: false, status: 422, error: `Field "${k}" is too long.` };
  }
  if (SINGLE_LINE.test(data.name) || SINGLE_LINE.test(data.company) || SINGLE_LINE.test(data.email)) {
    return { ok: false, status: 422, error: 'Invalid characters.' };
  }
  return { ok: true, data };
}

/** Escape text for safe inclusion in the HTML email body. */
export function escapeHtml(s) {
  return s.replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c]);
}
