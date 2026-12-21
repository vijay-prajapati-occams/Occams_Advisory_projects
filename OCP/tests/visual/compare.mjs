// Visual comparison: original site vs. local static export.
//
//   node tests/visual/compare.mjs [--routes /,/about/] [--widths 1440,390] [--ref https://occamscapital.com] [--local http://localhost:4173]
//
// For every route × width it captures full-page screenshots of the
// reference and the local build, then writes to tests/__screenshots__/:
//   reference/<slug>-<w>.png, current/<slug>-<w>.png,
//   diff/<slug>-<w>.png (reference | local | pixel diff side by side)
// and a summary.json with mismatch ratios and page heights.
// Nondeterministic content is neutralised on both sides before capture:
// hero video and carousel captions are hidden, the rotating word is
// frozen, entrance animations are completed, the reCAPTCHA badge and
// scroll-to-top button are hidden.
import fs from 'node:fs';
import path from 'node:path';
import { chromium } from 'playwright';
import pixelmatch from 'pixelmatch';
import { PNG } from 'pngjs';

const args = Object.fromEntries(
  process.argv.slice(2).reduce((acc, a, i, all) => (a.startsWith('--') ? [...acc, [a.slice(2), all[i + 1]]] : acc), []),
);
const ROUTES = (args.routes || '/,/about/,/our-services/,/debt-capital-advisory/,/smb-ma-and-strategic-advisory/,/principal-investing/,/our-team/,/contacts/,/terms-conditions/,/privacy-policy/').split(',');
const WIDTHS = (args.widths || '1440,1024,768,390').split(',').map(Number);
const REF = args.ref || 'https://occamscapital.com';
const LOCAL = args.local || 'http://localhost:4173';
const OUT = path.resolve('tests/__screenshots__');
for (const d of ['reference', 'current', 'diff']) fs.mkdirSync(path.join(OUT, d), { recursive: true });

const NEUTRALISE_CSS = `
  video, .oc-hero-video video { visibility: hidden !important; }
  rs-layer, .oc-hero-caption { visibility: hidden !important; }
  #word-display, .oc-word { visibility: hidden !important; }
  .grecaptcha-badge, .trx_addons_scroll_to_top, .oc-scroll-top { display: none !important; }
  *, *::before, *::after { transition: none !important; animation-delay: 0s !important; animation-duration: 0s !important; caret-color: transparent !important; }
  .elementor-invisible { visibility: visible !important; opacity: 1 !important; }
  [data-reveal] { opacity: 1 !important; transform: none !important; }
  iframe[src*="google.com/maps"], iframe[title*="map" i] { visibility: hidden !important; }
`;

async function capture(browser, base, route, width, file) {
  const page = await browser.newPage({ viewport: { width, height: 900 } });
  await page.goto(base + route, { waitUntil: 'networkidle', timeout: 90000 }).catch(() => {});
  // Scroll through to trigger lazy content / entrance animations, then return to top.
  await page.evaluate(async () => {
    for (let y = 0; y < document.body.scrollHeight; y += 400) {
      window.scrollTo(0, y);
      await new Promise((r) => setTimeout(r, 60));
    }
    window.scrollTo(0, 0);
  });
  await page.addStyleTag({ content: NEUTRALISE_CSS });
  await page.evaluate(() => document.fonts.ready);
  await page.waitForTimeout(1500);
  await page.evaluate(() => window.scrollTo(0, 0));
  await page.waitForTimeout(500);
  await page.screenshot({ path: file, fullPage: true });
  const height = await page.evaluate(() => document.documentElement.scrollHeight);
  await page.close();
  return height;
}

function sideBySide(refFile, curFile, outFile) {
  const a = PNG.sync.read(fs.readFileSync(refFile));
  const b = PNG.sync.read(fs.readFileSync(curFile));
  const w = Math.max(a.width, b.width);
  const h = Math.max(a.height, b.height);
  const pad = (img) => {
    const p = new PNG({ width: w, height: h });
    p.data.fill(255);
    PNG.bitblt(img, p, 0, 0, img.width, img.height, 0, 0);
    return p;
  };
  const pa = pad(a);
  const pb = pad(b);
  const diff = new PNG({ width: w, height: h });
  const mismatched = pixelmatch(pa.data, pb.data, diff.data, w, h, { threshold: 0.15, includeAA: false });
  const gap = 12;
  const sheet = new PNG({ width: w * 3 + gap * 2, height: h });
  sheet.data.fill(255);
  PNG.bitblt(pa, sheet, 0, 0, w, h, 0, 0);
  PNG.bitblt(pb, sheet, 0, 0, w, h, w + gap, 0);
  PNG.bitblt(diff, sheet, 0, 0, w, h, (w + gap) * 2, 0);
  fs.writeFileSync(outFile, PNG.sync.write(sheet));
  return { mismatched, ratio: mismatched / (w * h), refH: a.height, curH: b.height };
}

const browser = await chromium.launch();
const summaryFile = path.join(OUT, 'summary.json');
const summary = fs.existsSync(summaryFile) ? JSON.parse(fs.readFileSync(summaryFile, 'utf8')) : {};
for (const route of ROUTES) {
  const slug = route === '/' ? 'home' : route.replace(/^\/|\/$/g, '').replace(/\//g, '__');
  for (const width of WIDTHS) {
    const ref = path.join(OUT, 'reference', `${slug}-${width}.png`);
    const cur = path.join(OUT, 'current', `${slug}-${width}.png`);
    if (!fs.existsSync(ref) || args.refresh === 'true') await capture(browser, REF, route, width, ref);
    await capture(browser, LOCAL, route, width, cur);
    const r = sideBySide(ref, cur, path.join(OUT, 'diff', `${slug}-${width}.png`));
    summary[`${route} @${width}`] = { ...r, ratio: Number(r.ratio.toFixed(4)) };
    console.log(`${route} @${width}: mismatch ${(r.ratio * 100).toFixed(2)}%  height ref=${r.refH} local=${r.curH}`);
  }
}
await browser.close();
fs.writeFileSync(summaryFile, JSON.stringify(summary, null, 2));
