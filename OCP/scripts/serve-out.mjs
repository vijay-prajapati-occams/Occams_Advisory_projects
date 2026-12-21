// Minimal static server for the exported site in ./out, mimicking the
// Apache/LiteSpeed behaviour on Hostinger: directory requests serve
// index.html, paths without a trailing slash redirect (301) to the
// slash form, unknown paths return out/404.html with status 404.
// Usage: node scripts/serve-out.mjs [port]
import { createReadStream, existsSync, statSync } from 'node:fs';
import { createServer } from 'node:http';
import { extname, join, normalize, resolve } from 'node:path';

const root = resolve('out');
const port = Number(process.argv[2] || process.env.PORT || 4173);

const types = {
  '.html': 'text/html; charset=utf-8',
  '.css': 'text/css; charset=utf-8',
  '.js': 'text/javascript; charset=utf-8',
  '.json': 'application/json; charset=utf-8',
  '.txt': 'text/plain; charset=utf-8',
  '.xml': 'application/xml; charset=utf-8',
  '.svg': 'image/svg+xml',
  '.png': 'image/png',
  '.jpg': 'image/jpeg',
  '.jpeg': 'image/jpeg',
  '.webp': 'image/webp',
  '.avif': 'image/avif',
  '.ico': 'image/x-icon',
  '.woff2': 'font/woff2',
  '.webm': 'video/webm',
  '.mp4': 'video/mp4',
};

function send(res, status, file) {
  const type = types[extname(file)] || 'application/octet-stream';
  res.writeHead(status, { 'Content-Type': type, 'Content-Length': statSync(file).size });
  createReadStream(file).pipe(res);
}

createServer((req, res) => {
  const url = new URL(req.url, 'http://localhost');
  let path = decodeURIComponent(url.pathname);
  const notFound = join(root, '404.html');
  // Mirrors the .htaccess rule: Next.js export artifacts are not public pages.
  if (/^\/(404|_not-found)(\/|$)/.test(path)) return send(res, 404, notFound);
  const target = normalize(join(root, path));
  if (!target.startsWith(root)) {
    res.writeHead(400).end();
    return;
  }
  if (existsSync(target) && statSync(target).isDirectory()) {
    if (!path.endsWith('/')) {
      res.writeHead(301, { Location: `${path}/${url.search}` }).end();
      return;
    }
    const index = join(target, 'index.html');
    if (existsSync(index)) return send(res, 200, index);
  } else if (existsSync(target) && statSync(target).isFile()) {
    return send(res, 200, target);
  }
  if (existsSync(notFound)) return send(res, 404, notFound);
  res.writeHead(404).end('Not found');
}).listen(port, () => {
  console.log(`Serving ${root} at http://localhost:${port}`);
});
