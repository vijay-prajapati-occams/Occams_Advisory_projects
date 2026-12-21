import fs from 'node:fs';
import path from 'node:path';
import { expect, test } from '@playwright/test';
import pixelmatch from 'pixelmatch';
import { PNG } from 'pngjs';
import { routes } from '../src/content/routes';

/**
 * Pixel comparison of the local export against the original site (or against
 * reference screenshots already stored in tests/__screenshots__/reference).
 * Nondeterministic content (video, carousel captions, rotating word, map,
 * third-party badges) is hidden on both sides before capture.
 */
const REF = process.env.REF_URL || 'https://occamscapital.com';
const OUT = path.resolve('tests/__screenshots__');
const WIDTHS = [1440, 1366, 1024, 390];
// 768px is not compared: the original renders broken layouts there that were
// intentionally not reproduced (MIGRATION_AUDIT.md §5). On these tablet pages the
// original repeats a block of content; the rebuild shows it once, so only the part
// above the removed duplicate is compared.
const CROP: Record<string, number> = {
  '/our-services/@1024': 780,
  '/debt-capital-advisory/@1024': 830,
  '/smb-ma-and-strategic-advisory/@1024': 800,
};

const NEUTRALISE = `
  video, rs-layer, .oc-hero-caption, #word-display, .oc-word { visibility: hidden !important; }
  .grecaptcha-badge, .trx_addons_scroll_to_top, .oc-scroll-top { display: none !important; }
  *, *::before, *::after { transition: none !important; animation-duration: 0s !important; animation-delay: 0s !important; }
  .elementor-invisible, [data-reveal] { visibility: visible !important; opacity: 1 !important; transform: none !important; }
  iframe[src*="google.com/maps"] { visibility: hidden !important; }
`;

async function shot(page: import('@playwright/test').Page, url: string, file: string) {
  await page.goto(url, { waitUntil: 'networkidle' });
  await page.evaluate(async () => {
    for (let y = 0; y < document.body.scrollHeight; y += 400) {
      window.scrollTo(0, y);
      await new Promise((r) => setTimeout(r, 50));
    }
    window.scrollTo(0, 0);
  });
  await page.addStyleTag({ content: NEUTRALISE });
  await page.evaluate(() => document.fonts.ready);
  await page.waitForTimeout(1200);
  await page.screenshot({ path: file, fullPage: true });
}

test.describe('visual parity with the original site', () => {
  for (const route of routes) {
    for (const width of WIDTHS) {
      test(`${route} @${width}`, async ({ page }) => {
        test.skip(test.info().project.name !== 'desktop', 'runs once; viewport is set per case');
        await page.setViewportSize({ width, height: 900 });
        const slug = route === '/' ? 'home' : route.replace(/^\/|\/$/g, '');
        fs.mkdirSync(path.join(OUT, 'reference'), { recursive: true });
        fs.mkdirSync(path.join(OUT, 'current'), { recursive: true });
        const ref = path.join(OUT, 'reference', `${slug}-${width}.png`);
        const cur = path.join(OUT, 'current', `${slug}-${width}.png`);
        if (!fs.existsSync(ref)) await shot(page, REF + route, ref);
        await shot(page, route, cur);
        const a = PNG.sync.read(fs.readFileSync(ref));
        const b = PNG.sync.read(fs.readFileSync(cur));
        const crop = CROP[`${route}@${width}`];
        const w = Math.max(a.width, b.width);
        const h = crop ?? Math.max(a.height, b.height);
        const pad = (img: PNG) => {
          const p = new PNG({ width: w, height: h });
          p.data.fill(255);
          PNG.bitblt(img, p, 0, 0, img.width, Math.min(img.height, h), 0, 0);
          return p;
        };
        const ratio = pixelmatch(pad(a).data, pad(b).data, undefined, w, h, { threshold: 0.15, includeAA: false }) / (w * h);
        test.info().annotations.push({ type: 'mismatch', description: `${(ratio * 100).toFixed(2)}% (ref ${a.height}px, local ${b.height}px)` });
        expect(ratio).toBeLessThan(width <= 480 ? 0.05 : 0.03);
        if (!crop) expect(Math.abs(a.height - b.height)).toBeLessThanOrEqual(8);
      });
    }
  }
});
