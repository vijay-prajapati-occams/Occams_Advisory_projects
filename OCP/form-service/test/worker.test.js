import assert from 'node:assert/strict';
import { test } from 'node:test';
import { validateSubmission } from '../src/validate.js';
import worker from '../src/worker.js';

const ORIGIN = 'https://occamscapital.com';
const env = { ALLOWED_ORIGINS: ORIGIN, RESEND_API_KEY: 'test-key', MAIL_TO: 'team@example.com', MAIL_FROM: 'Site <site@example.com>' };
const valid = { name: 'Jane Doe', company: 'Acme', email: 'jane@example.com', message: 'Hello\nthere', website: '', elapsedMs: 8000, pageUrl: `${ORIGIN}/contacts/` };

function req(body, { origin = ORIGIN, method = 'POST', ip = '203.0.113.1' } = {}) {
  return new Request('https://forms.example.workers.dev/', {
    method,
    headers: { Origin: origin, 'Content-Type': 'application/json', 'CF-Connecting-IP': ip },
    body: method === 'POST' ? JSON.stringify(body) : undefined,
  });
}

function mockFetch(status = 200) {
  const calls = [];
  const fn = async (url, init) => {
    calls.push({ url, init });
    return new Response(JSON.stringify({ id: 'x' }), { status });
  };
  fn.calls = calls;
  return fn;
}

test('validation: requires email and validates format', () => {
  assert.equal(validateSubmission({ ...valid, email: '' }).error, 'This field is required.');
  assert.equal(validateSubmission({ ...valid, email: 'nope' }).error, 'Please enter a valid email address.');
  assert.equal(validateSubmission(valid).ok, true);
});

test('validation: flags honeypot and too-fast submissions as spam', () => {
  assert.equal(validateSubmission({ ...valid, website: 'http://spam' }).spam, true);
  assert.equal(validateSubmission({ ...valid, elapsedMs: 500 }).spam, true);
});

test('validation: rejects header injection and oversized fields', () => {
  assert.equal(validateSubmission({ ...valid, name: 'a\r\nBcc: x@y.z' }).ok, false);
  assert.equal(validateSubmission({ ...valid, message: 'x'.repeat(5001) }).ok, false);
});

test('worker: sends email for a valid submission', async () => {
  const f = mockFetch();
  const res = await worker.fetch(req(valid), env, {}, f);
  assert.equal(res.status, 200);
  assert.deepEqual(await res.json(), { ok: true });
  assert.equal(f.calls.length, 1);
  assert.equal(f.calls[0].url, 'https://api.resend.com/emails');
  const payload = JSON.parse(f.calls[0].init.body);
  assert.equal(payload.reply_to, 'jane@example.com');
  assert.match(payload.html, /Hello<br>there/);
  assert.equal(payload.subject, 'New Enquiry - Jane Doe');
  assert.equal(payload.text, 'Hello Team Occams Capital,\n\nPlease find new submission on our contact us page\n\nFull Name: Jane Doe\nCompany: Acme\nEmail: jane@example.com\nMessage: Hello\nthere\n');
  assert.equal(res.headers.get('Access-Control-Allow-Origin'), ORIGIN);
});

test('worker: escapes HTML in submissions', async () => {
  const f = mockFetch();
  await worker.fetch(req({ ...valid, message: '<script>alert(1)</script>' }), env, {}, f);
  assert.doesNotMatch(JSON.parse(f.calls[0].init.body).html, /<script>/);
});

test('worker: spam gets a silent success and no email', async () => {
  const f = mockFetch();
  const res = await worker.fetch(req({ ...valid, website: 'bot' }), env, {}, f);
  assert.equal(res.status, 200);
  assert.equal(f.calls.length, 0);
});

test('worker: rejects disallowed origins and non-POST', async () => {
  const f = mockFetch();
  assert.equal((await worker.fetch(req(valid, { origin: 'https://evil.example' }), env, {}, f)).status, 403);
  assert.equal((await worker.fetch(req(null, { method: 'GET' }), env, {}, f)).status, 405);
  assert.equal(f.calls.length, 0);
});

test('worker: answers CORS preflight for allowed origin', async () => {
  const res = await worker.fetch(new Request('https://x/', { method: 'OPTIONS', headers: { Origin: ORIGIN } }), env, {});
  assert.equal(res.status, 204);
  assert.equal(res.headers.get('Access-Control-Allow-Methods'), 'POST, OPTIONS');
});

test('worker: returns 422 with the field message for invalid email', async () => {
  const res = await worker.fetch(req({ ...valid, email: 'bad' }), env, {}, mockFetch());
  assert.equal(res.status, 422);
  assert.equal((await res.json()).error, 'Please enter a valid email address.');
});

test('worker: enforces rate limit binding', async () => {
  const limited = { ...env, RATE_LIMITER: { limit: async () => ({ success: false }) } };
  const res = await worker.fetch(req(valid), limited, {}, mockFetch());
  assert.equal(res.status, 429);
});

test('worker: requires Turnstile token when configured', async () => {
  const withTs = { ...env, TURNSTILE_SECRET: 'secret' };
  const res = await worker.fetch(req(valid), withTs, {}, mockFetch());
  assert.equal(res.status, 403);
});

test('worker: reports provider failure as 502 and 503 when unconfigured', async () => {
  assert.equal((await worker.fetch(req(valid), env, {}, mockFetch(500))).status, 502);
  assert.equal((await worker.fetch(req(valid), { ALLOWED_ORIGINS: ORIGIN }, {}, mockFetch())).status, 503);
});
