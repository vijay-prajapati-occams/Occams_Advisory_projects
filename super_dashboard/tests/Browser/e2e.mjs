#!/usr/bin/env node
/**
 * End-to-end browser checks (Playwright, real Chrome) against a RUNNING, SEEDED app.
 *
 *   php artisan migrate:fresh --seed && php artisan serve --port=8000   (+ `npm run build` or `npm run dev`)
 *   node tests/Browser/e2e.mjs [--base=http://localhost:8000] [--headed] [--only=wizard,responsive,motion,forms,isolation]
 *
 * Covers the acceptance scenarios that need a real browser:
 *   wizard      – create a website through the 7-step wizard UI, get a live URL, then archive + delete it
 *   responsive  – every theme at desktop / tablet / mobile: no horizontal overflow, key UI usable, mobile menu works
 *   motion      – prefers-reduced-motion: content visible, motion layer off; without it, animations settle and reveal content
 *   forms       – submit an inquiry on an agency site and find it under that agency (only) in the dashboard
 *   isolation   – dashboard unreachable on agency hosts; unknown hosts serve nothing
 *
 * Exit code 0 = all checks passed.
 */
import { chromium } from 'playwright';

const args = process.argv.slice(2);
const flag = (name, fallback) => {
    const hit = args.find((a) => a === `--${name}` || a.startsWith(`--${name}=`));
    return hit ? (hit.includes('=') ? hit.split('=').slice(1).join('=') : true) : fallback;
};

const BASE = String(flag('base', 'http://localhost:8000'));
const ONLY = flag('only') ? String(flag('only')).split(',') : null;
const base = new URL(BASE);
const site = (slug, path = '/') => `${base.protocol}//${slug}.${base.hostname}${base.port ? `:${base.port}` : ''}${path}`;
const ADMIN = { email: process.env.ADMIN_EMAIL ?? 'admin@example.com', password: process.env.ADMIN_PASSWORD ?? 'password' };

const THEMES = [
    { key: 'luxe-voyage', slug: 'royal-horizon' },
    { key: 'nova-travel', slug: 'bluewave' },
    { key: 'explore-wild', slug: 'paradise' },
    { key: 'atlas-elite', slug: 'meridian' },
];
const VIEWPORTS = [
    { name: 'desktop', width: 1440, height: 900 },
    { name: 'tablet', width: 834, height: 1112 },
    { name: 'mobile', width: 390, height: 844, isMobile: true, hasTouch: true },
];

let passed = 0;
const failures = [];

function check(name, condition, detail = '') {
    if (condition) {
        passed++;
        console.log(`  ✓ ${name}`);
    } else {
        failures.push(`${name}${detail ? ` — ${detail}` : ''}`);
        console.log(`  ✗ ${name}${detail ? ` — ${detail}` : ''}`);
    }
}

const browser = await chromium.launch({ channel: 'chrome', headless: !flag('headed', false), args: ['--host-resolver-rules=MAP *.localhost 127.0.0.1'] });

async function newPage(options = {}) {
    const context = await browser.newContext({ viewport: { width: 1440, height: 900 }, ...options });
    const page = await context.newPage();
    const errors = [];
    page.on('pageerror', (e) => errors.push(e.message));
    page.on('console', (m) => m.type() === 'error' && !/favicon|ERR_ABORTED/.test(m.text()) && errors.push(m.text()));
    return { context, page, errors };
}

async function login(page) {
    await page.goto(`${BASE}/login`, { waitUntil: 'networkidle' });
    await page.fill('input[type="email"]', ADMIN.email);
    await page.fill('input[type="password"]', ADMIN.password);
    await Promise.all([page.waitForURL((u) => !u.pathname.startsWith('/login'), { timeout: 20000 }), page.click('button[type="submit"]')]);
}

const overflow = (page) => page.evaluate(() => document.documentElement.scrollWidth - window.innerWidth);
const run = (name) => !ONLY || ONLY.includes(name);

/* ------------------------------------------------------------------------------------------- */
if (run('isolation')) {
    console.log('\nIsolation');
    const { context, page } = await newPage();

    const admin = await page.goto(site('royal-horizon', '/admin'));
    check('dashboard is a 404 on an agency hostname', admin.status() === 404);
    const loginOnTenant = await page.goto(site('royal-horizon', '/login'));
    check('login is a 404 on an agency hostname', loginOnTenant.status() === 404);
    const unknown = await page.goto(site('no-such-agency-xyz', '/'));
    check('unknown hostname serves no website', unknown.status() === 404 && !(await page.content()).includes('data-theme='));

    const a = await page.goto(site('royal-horizon', '/packages'));
    const royalHtml = await page.content();
    await page.goto(site('bluewave', '/packages'));
    const blueHtml = await page.content();
    check('each agency shows only its own destination packages', a.ok() && /Dubai/.test(royalHtml) && !/Phuket/.test(royalHtml) && /Phuket|Bangkok/.test(blueHtml) && !/Dubai City Lights/.test(blueHtml));
    await context.close();
}

/* ------------------------------------------------------------------------------------------- */
if (run('responsive')) {
    console.log('\nResponsive (acceptance test 9)');
    for (const theme of THEMES) {
        for (const viewport of VIEWPORTS) {
            const { context, page, errors } = await newPage({ viewport: { width: viewport.width, height: viewport.height }, isMobile: viewport.isMobile ?? false, hasTouch: viewport.hasTouch ?? false });
            const label = `${theme.key} @ ${viewport.name}`;

            for (const path of ['/', '/packages', '/contact']) {
                const response = await page.goto(site(theme.slug, path), { waitUntil: 'networkidle' });
                const extra = await overflow(page);
                check(`${label} ${path} renders without horizontal overflow`, response.ok() && extra <= 1, `status ${response.status()}, overflow ${extra}px`);
            }

            // Package detail: reach it by clicking a real card link.
            await page.goto(site(theme.slug, '/packages'), { waitUntil: 'networkidle' });
            const href = await page.locator('a[href*="/packages/"]').first().getAttribute('href');
            const detail = await page.goto(new URL(href, site(theme.slug)).href, { waitUntil: 'networkidle' });
            check(`${label} package detail usable (h1, price action, itinerary)`,
                detail.ok() && (await page.locator('h1').count()) === 1 && (await page.locator('[data-modal-open="quote"]').count()) > 0 && (await page.locator('details').count()) > 0 && (await overflow(page)) <= 1);

            if (viewport.name === 'mobile') {
                await page.goto(site(theme.slug, '/'), { waitUntil: 'networkidle' });
                const toggle = page.locator('[data-nav-toggle]').first();
                check(`${label} mobile menu toggle is visible`, await toggle.isVisible());
                await toggle.click();
                await page.waitForTimeout(900);
                const panel = page.locator('[data-nav-panel]');
                check(`${label} mobile menu opens with navigation links`, (await panel.isVisible()) && (await panel.locator('a[href]').count()) >= 3);
                await page.keyboard.press('Escape');
                await page.waitForTimeout(700);
                check(`${label} mobile menu closes with Escape`, !(await panel.isVisible()));

                const small = await page.evaluate(() => [...document.querySelectorAll('main a.btn, main button.btn')].filter((el) => el.offsetParent && el.getBoundingClientRect().height < 40).length);
                check(`${label} primary buttons are comfortably tappable`, small === 0, `${small} buttons under 40px`);
            }

            check(`${label} has no JavaScript errors`, errors.length === 0, errors.slice(0, 2).join(' | '));
            await context.close();
        }
    }
}

/* ------------------------------------------------------------------------------------------- */
if (run('motion')) {
    console.log('\nMotion accessibility (acceptance test 10)');
    for (const theme of THEMES) {
        // Reduced motion: the motion layer must stay off and every piece of content must be visible.
        const reduced = await newPage({ reducedMotion: 'reduce' });
        await reduced.page.goto(site(theme.slug, '/'), { waitUntil: 'networkidle' });
        await reduced.page.waitForTimeout(600);
        const state = await reduced.page.evaluate(() => {
            const hidden = [...document.querySelectorAll('main h1, main h2, main h3, main p, main img, [data-reveal], [data-reveal-item], [data-split]')].filter((el) => {
                if (!el.offsetParent) return false;                 // not rendered at all (e.g. inactive slide) is fine
                const style = getComputedStyle(el);
                return style.visibility === 'hidden' || Number(style.opacity) < 0.99 || (style.clipPath !== 'none' && /inset\(0(px)? 0(px)? 100%/.test(style.clipPath));
            });
            return {
                hasMotionClass: document.documentElement.classList.contains('has-motion'),
                hidden: hidden.length,
                canvases: document.querySelectorAll('canvas').length,
                pinned: document.querySelectorAll('.pin-spacer').length,
            };
        });
        check(`${theme.key} reduced motion: motion layer disabled`, !state.hasMotionClass);
        check(`${theme.key} reduced motion: all content visible`, state.hidden === 0, `${state.hidden} hidden elements`);
        check(`${theme.key} reduced motion: no WebGL scene, no pinned scroll sections`, state.canvases === 0 && state.pinned === 0);
        check(`${theme.key} reduced motion: no script errors`, reduced.errors.length === 0, reduced.errors.slice(0, 2).join(' | '));
        await reduced.context.close();

        // Default motion: animations run and then leave everything revealed (nothing stuck invisible).
        const full = await newPage();
        await full.page.goto(site(theme.slug, '/'), { waitUntil: 'networkidle' });
        await full.page.evaluate(async () => {
            for (let y = 0; y <= document.documentElement.scrollHeight; y += window.innerHeight * 0.6) {
                window.scrollTo(0, y);
                await new Promise((r) => setTimeout(r, 260));
            }
        });
        await full.page.waitForTimeout(1800);
        const after = await full.page.evaluate(() => ({
            ready: window.__siteMotionReady === true,
            stuck: [...document.querySelectorAll('[data-reveal], [data-reveal-item]')].filter((el) => el.offsetParent && Number(getComputedStyle(el).opacity) < 0.9).length,
        }));
        check(`${theme.key} motion: GSAP layer initialised`, after.ready);
        check(`${theme.key} motion: every scroll reveal completed`, after.stuck === 0, `${after.stuck} elements still hidden`);
        check(`${theme.key} motion: no script errors`, full.errors.length === 0, full.errors.slice(0, 2).join(' | '));
        await full.context.close();
    }
}

/* ------------------------------------------------------------------------------------------- */
if (run('forms')) {
    console.log('\nInquiry form → dashboard (acceptance test 5)');
    const stamp = Date.now();
    const customer = `E2E Visitor ${stamp}`;
    const { context, page, errors } = await newPage();

    await page.goto(site('bluewave', '/contact'), { waitUntil: 'networkidle' });
    const form = page.locator('form[data-inquiry-form]').first();
    await form.locator('input[name="name"]').fill(customer);
    await form.locator('input[name="email"]').fill(`e2e-${stamp}@example.com`);
    await form.locator('textarea[name="message"]').fill('Browser test inquiry – please ignore.');
    await Promise.all([page.waitForURL(/thank-you/, { timeout: 20000 }), form.locator('button[type="submit"]').click()]);
    check('inquiry submits and lands on the thank-you page', /thank-you/.test(page.url()));

    // Server-side validation is surfaced inline.
    await page.goto(site('bluewave', '/contact'), { waitUntil: 'networkidle' });
    const invalid = page.locator('form[data-inquiry-form]').first();
    await invalid.locator('input[name="name"]').fill('X');
    await invalid.locator('button[type="submit"]').click();
    await page.waitForSelector('[data-error-for="name"]:not(:empty), [data-error-for="email"]:not(:empty)', { timeout: 10000 });
    check('invalid inquiry shows field errors without leaving the page', /contact/.test(page.url()));

    await login(page);
    await page.goto(`${BASE}/admin/leads?search=${encodeURIComponent(customer)}`, { waitUntil: 'networkidle' });
    const body = await page.locator('main').innerText();
    check('lead appears in the dashboard under Bluewave Holidays', body.includes(customer) && body.includes('Bluewave Holidays') && !body.includes('Royal Horizon Travels'));
    check('no JavaScript errors during the inquiry flow', errors.length === 0, errors.slice(0, 2).join(' | '));
    await context.close();
}

/* ------------------------------------------------------------------------------------------- */
if (run('wizard')) {
    console.log('\nOne-click website wizard (acceptance tests 1 & 2)');
    const stamp = String(Date.now()).slice(-6);
    const name = `E2E Lagoon Travel ${stamp}`;
    const { context, page, errors } = await newPage({ viewport: { width: 1600, height: 1000 } });

    await login(page);
    await page.goto(`${BASE}/admin/websites/create?new=1`, { waitUntil: 'networkidle' });

    // Step 1 – agency information
    await page.getByLabel('Agency name').fill(name);
    await page.getByLabel('Tagline').fill('Island time, well planned');
    await page.getByRole('button', { name: 'Continue' }).click();

    // Step 2 – destination (Thailand)
    await page.getByRole('option', { name: /Thailand/ }).click();
    await page.getByRole('button', { name: 'Continue' }).click();

    // Step 3 – theme (Nova Travel)
    await page.getByRole('radio', { name: /Nova Travel/ }).click();
    await page.getByRole('button', { name: 'Continue' }).click();

    // Step 4 – colours: pick a palette, the live preview must pick it up without reloading
    await page.getByRole('button', { name: /Lagoon Teal/ }).click();
    await page.waitForTimeout(1200);
    const previewPrimary = await page.frameLocator('iframe[title="Website preview"]').locator('html').evaluate((el) => getComputedStyle(el).getPropertyValue('--c-primary').trim());
    check('live preview reflects the chosen palette instantly', previewPrimary.toLowerCase() === '#0b8a8f', `--c-primary = ${previewPrimary}`);
    await page.getByRole('button', { name: 'Continue' }).click();

    // Step 5 – packages (suggested)
    check('suggested Thailand packages are pre-selected', (await page.locator('main').innerText()).includes('Phuket'));
    await page.getByRole('button', { name: 'Continue' }).click();

    // Step 6 – live preview with device switcher
    await page.waitForTimeout(2500);
    const frame = page.frameLocator('iframe[title="Website preview"]');
    check('live preview shows the new agency, theme and destination', (await frame.locator('html').getAttribute('data-theme')) === 'nova-travel' && (await frame.locator('body').innerText()).includes(name));
    await page.getByRole('button', { name: 'Mobile' }).click();
    await page.waitForTimeout(600);
    check('preview switches to a phone-sized viewport', (await page.locator('iframe[title="Website preview"]').getAttribute('width')) === '390');
    await page.getByRole('button', { name: /continue/i }).click();

    // Step 7 – generate
    await page.getByRole('button', { name: /generate my website/i }).click();
    await page.waitForURL(/\/done$/, { timeout: 30000 });
    const done = await page.locator('main').innerText();
    check('success screen reports the website as created', done.includes('Website Created Successfully') && done.includes(name));

    const url = (await page.locator('a[href*=".localhost"]').first().getAttribute('href')) ?? '';
    check('a unique website URL is returned', /e2e-lagoon-travel/.test(url), url);

    const visitor = await newPage();
    const live = await visitor.page.goto(url, { waitUntil: 'networkidle' });
    const liveHtml = await visitor.page.content();
    check('the generated URL serves the new website', live.ok() && liveHtml.includes(name) && liveHtml.includes('data-theme="nova-travel"'));
    await visitor.page.goto(new URL('/packages', url).href, { waitUntil: 'networkidle' });
    const packages = await visitor.page.locator('main').innerText();
    check('it lists Thailand packages only', /Phuket|Bangkok|Chiang/.test(packages) && !/Dubai City Lights/.test(packages));
    await visitor.context.close();

    // Clean up through the UI: archive, then delete (typed confirmation).
    await page.getByRole('link', { name: 'Open website overview' }).click();
    await page.waitForURL(/\/admin\/agencies\/\d+$/);
    const agencyId = page.url().split('/').pop();
    await page.getByRole('button', { name: 'Archive', exact: true }).click();
    await page.getByRole('alertdialog').getByRole('button', { name: 'Archive' }).click();
    await page.waitForTimeout(1500);
    const gone = await (await newPage()).page.goto(url);
    check('archived website is no longer served', gone.status() === 410 || gone.status() === 404, `status ${gone.status()}`);

    await page.getByRole('button', { name: 'Delete website' }).click();
    const slug = new URL(url).hostname.split('.')[0];
    await page.getByRole('alertdialog').locator('input').fill(slug);
    await page.getByRole('alertdialog').getByRole('button', { name: 'Delete website' }).click();
    await page.waitForURL(/\/admin\/agencies$/, { timeout: 15000 });
    check('website deleted and removed from the list', !(await page.locator('main').innerText()).includes(name), `agency ${agencyId}`);

    check('no JavaScript errors in the wizard flow', errors.length === 0, errors.slice(0, 3).join(' | '));
    await context.close();
}

await browser.close();

console.log(`\n${passed} passed, ${failures.length} failed`);
if (failures.length) {
    console.log('\nFailures:');
    failures.forEach((failure) => console.log(`  - ${failure}`));
    process.exit(1);
}
