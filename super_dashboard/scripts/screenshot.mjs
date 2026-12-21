#!/usr/bin/env node
/**
 * Capture screenshots of running pages with the locally installed Chrome (via Playwright).
 *
 *   node scripts/screenshot.mjs <url> <output.png> [--width=1440] [--height=900] [--full] [--mobile]
 *                               [--reduced-motion] [--wait=1200] [--scroll] [--login=email:password]
 *                               [--click=<css selector>] [--eval=<js expression>]
 *
 * --scroll steps through the page first so scroll-triggered content has entered before a full-page capture.
 */
import { chromium } from 'playwright';

const args = process.argv.slice(2);
const [url, output] = args.filter((a) => !a.startsWith('--'));
const flag = (name, fallback = undefined) => {
    const hit = args.find((a) => a === `--${name}` || a.startsWith(`--${name}=`));
    if (!hit) return fallback;
    return hit.includes('=') ? hit.split('=').slice(1).join('=') : true;
};

if (!url || !output) {
    console.error('Usage: node scripts/screenshot.mjs <url> <output.png> [options]');
    process.exit(1);
}

const mobile = flag('mobile', false);
const width = Number(flag('width', mobile ? 390 : 1440));
const height = Number(flag('height', mobile ? 844 : 900));

const browser = await chromium.launch({ channel: 'chrome', args: ['--host-resolver-rules=MAP *.localhost 127.0.0.1'] });
const context = await browser.newContext({
    viewport: { width, height },
    deviceScaleFactor: mobile ? 2 : 1,
    isMobile: Boolean(mobile),
    hasTouch: Boolean(mobile),
    reducedMotion: flag('reduced-motion', false) ? 'reduce' : 'no-preference',
});

const page = await context.newPage();
const errors = [];
page.on('pageerror', (e) => errors.push(`pageerror: ${e.message}`));
page.on('console', (m) => m.type() === 'error' && errors.push(`console: ${m.text()}`));
page.on('requestfailed', (r) => errors.push(`requestfailed: ${r.url()} ${r.failure()?.errorText}`));

// Dashboard pages: sign in first (same origin as the target URL).
const login = flag('login');
if (login) {
    const [email, ...rest] = String(login).split(':');
    await page.goto(new URL('/login', url).href, { waitUntil: 'networkidle' });
    await page.fill('input[type="email"]', email);
    await page.fill('input[type="password"]', rest.join(':'));
    await Promise.all([page.waitForURL((u) => !u.pathname.startsWith('/login'), { timeout: 15000 }), page.click('button[type="submit"]')]);
}

const response = await page.goto(url, { waitUntil: 'networkidle', timeout: 45000 });

if (flag('click')) {
    await page.click(String(flag('click')));
    await page.waitForTimeout(500);
}
if (flag('eval')) {
    await page.evaluate(String(flag('eval')));
    await page.waitForTimeout(400);
}

if (flag('scroll', false)) {
    await page.evaluate(async () => {
        const step = window.innerHeight * 0.7;
        for (let y = 0; y < document.documentElement.scrollHeight; y += step) {
            window.scrollTo(0, y);
            await new Promise((r) => setTimeout(r, 220));
        }
        window.scrollTo(0, 0);
    });
}

await page.waitForTimeout(Number(flag('wait', 1200)));
await page.screenshot({ path: output, fullPage: Boolean(flag('full', false)), type: output.endsWith('.jpg') ? 'jpeg' : 'png', ...(output.endsWith('.jpg') ? { quality: 82 } : {}) });

console.log(JSON.stringify({ status: response?.status(), title: await page.title(), errors: errors.slice(0, 8) }));
await browser.close();
