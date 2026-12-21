// Runs the Cloudflare Worker from form-service/ on a local Node HTTP server so the
// contact form can be exercised end to end without deploying anything.
// Email delivery is replaced by a stub that records the message (no data leaves the machine).
//   node scripts/local-form-service.mjs [port]     (default 8787)
// Env: ALLOWED_ORIGINS (default http://localhost:4173)
import { createServer } from 'node:http';
import worker from '../form-service/src/worker.js';

const port = Number(process.argv[2] || 8787);
const env = {
  ALLOWED_ORIGINS: process.env.ALLOWED_ORIGINS || 'http://localhost:4173',
  RESEND_API_KEY: 'local-stub',
  MAIL_TO: 'admin@occamscapital.com',
  MAIL_FROM: 'Local Test <test@localhost>',
};
export const outbox = [];
const stubFetch = async (url, init) => {
  if (url === 'https://api.resend.com/emails') {
    const msg = JSON.parse(init.body);
    outbox.push(msg);
    console.log(`[local-form-service] email queued: subject="${msg.subject}" reply_to=${msg.reply_to}`);
    return new Response(JSON.stringify({ id: `local-${outbox.length}` }), { status: 200 });
  }
  return fetch(url, init);
};

createServer(async (req, res) => {
  if (req.url === '/__outbox') {
    res.writeHead(200, { 'Content-Type': 'application/json' }).end(JSON.stringify(outbox));
    return;
  }
  const chunks = [];
  for await (const c of req) chunks.push(c);
  const body = chunks.length ? Buffer.concat(chunks) : undefined;
  const request = new Request(`http://localhost:${port}${req.url}`, {
    method: req.method,
    headers: { ...req.headers, 'cf-connecting-ip': req.socket.remoteAddress || '' },
    body: req.method === 'GET' || req.method === 'HEAD' || req.method === 'OPTIONS' ? undefined : body,
  });
  const response = await worker.fetch(request, env, {}, stubFetch);
  res.writeHead(response.status, Object.fromEntries(response.headers));
  res.end(Buffer.from(await response.arrayBuffer()));
}).listen(port, () => console.log(`[local-form-service] listening on http://localhost:${port}`));
