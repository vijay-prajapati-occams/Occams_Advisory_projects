// Layout diff by text: matches visible text-bearing elements between the
// reference site and the local build and reports geometry/typography deltas.
//   node tests/visual/textdiff.mjs <route> <width> [--all] [--ref URL] [--local URL]
import { chromium } from 'playwright';

const [route = '/', width = '1440', ...rest] = process.argv.slice(2);
const flag = (n) => rest.includes(n);
const opt = (n, d) => (rest.indexOf(n) >= 0 ? rest[rest.indexOf(n) + 1] : d);
const REF = opt('--ref', 'https://occamscapital.com');
const LOCAL = opt('--local', 'http://localhost:4173');

async function grab(browser, base) {
  const page = await browser.newPage({ viewport: { width: Number(width), height: 900 } });
  await page.goto(base + route, { waitUntil: 'networkidle', timeout: 90000 }).catch(() => {});
  await page.addStyleTag({ content: '*{transition:none!important;animation:none!important} .elementor-invisible,[data-reveal]{visibility:visible!important;opacity:1!important;transform:none!important}' });
  await page.waitForTimeout(800);
  const items = await page.evaluate(() => {
    const out = [];
    const skip = (el) => el.closest('.menu_mobile, .sgpb-popup-dialog-main-div-wrapper, [role=dialog], script, style, noscript, rs-layer, .oc-hero-caption, #word-display, .oc-word');
    for (const el of document.querySelectorAll('body *')) {
      if (skip(el)) continue;
      const own = [...el.childNodes].filter((n) => n.nodeType === 3).map((n) => n.textContent).join('').replace(/\s+/g, ' ').trim();
      if (!own || own.length < 2) continue;
      const r = el.getBoundingClientRect();
      const s = getComputedStyle(el);
      if (!r.width || !r.height || s.visibility === 'hidden' || s.display === 'none') continue;
      if (r.right < 0 || r.left > window.innerWidth) continue;
      out.push({ t: own.slice(0, 40), x: Math.round(r.x), y: Math.round(r.y + scrollY), w: Math.round(r.width), h: Math.round(r.height), fs: s.fontSize, lh: s.lineHeight, fw: s.fontWeight, c: s.color, ls: s.letterSpacing });
    }
    return { items: out, H: document.documentElement.scrollHeight };
  });
  await page.close();
  return items;
}

const browser = await chromium.launch();
const [ref, loc] = await Promise.all([grab(browser, REF), grab(browser, LOCAL)]);
await browser.close();
console.log(`${route} @${width}  height ref=${ref.H} local=${loc.H}`);
const used = new Set();
for (const a of ref.items) {
  const idx = loc.items.findIndex((b, i) => !used.has(i) && b.t === a.t);
  if (idx < 0) {
    console.log(`MISSING  "${a.t}" @${a.x},${a.y}`);
    continue;
  }
  used.add(idx);
  const b = loc.items[idx];
  const d = [];
  for (const k of ['x', 'y', 'w', 'h']) if (Math.abs(a[k] - b[k]) > 1) d.push(`${k}:${a[k]}→${b[k]}`);
  for (const k of ['fs', 'lh', 'fw', 'c', 'ls']) if (a[k] !== b[k] && !(k === 'lh' && Math.abs(parseFloat(a[k]) - parseFloat(b[k])) < 0.6) && !(k === 'fs' && Math.abs(parseFloat(a[k]) - parseFloat(b[k])) < 0.1)) d.push(`${k}:${a[k]}→${b[k]}`);
  if (d.length || flag('--all')) console.log(`${d.length ? 'DIFF ' : 'ok   '} "${a.t}"  ${d.join('  ')}`);
}
loc.items.forEach((b, i) => {
  if (!used.has(i)) console.log(`EXTRA    "${b.t}" @${b.x},${b.y}`);
});
