import { expect, test } from '@playwright/test';
import { routes } from '../src/content/routes';
import { seo } from '../src/content/seo';

const isDesktop = (name: string) => name === 'desktop';

test.describe('every route', () => {
  for (const route of routes) {
    test(`renders ${route} with preserved SEO metadata`, async ({ page }) => {
      const res = await page.goto(route);
      expect(res?.status()).toBe(200);
      const s = seo[route];
      await expect(page).toHaveTitle(s.title.replace(/\s+/g, ' ').trim());
      await expect(page.locator('link[rel=canonical]')).toHaveAttribute('href', s.canonical);
      await expect(page.locator('meta[name=robots]')).toHaveAttribute('content', 'max-image-preview:large');
      await expect(page.locator('meta[property="og:description"]')).toHaveAttribute('content', s.ogDescription);
      await expect(page.locator('html')).toHaveAttribute('lang', 'en-US');
      // Footer regulatory disclosure is present on every page.
      await expect(page.locator('footer')).toContainText('Securities Products and Investment Banking Services are offered through');
      await expect(page.locator('footer')).toContainText('No guarantee of future performance or success is implied.');
    });

    test(`${route}: all images load and have alt attributes`, async ({ page }) => {
      await page.goto(route, { waitUntil: 'networkidle' });
      await page.evaluate(async () => {
        for (let y = 0; y < document.body.scrollHeight; y += 500) {
          window.scrollTo(0, y);
          await new Promise((r) => setTimeout(r, 30));
        }
      });
      const broken = await page.$$eval('img', (imgs) =>
        imgs.filter((i) => i.getBoundingClientRect().width > 0 && (!i.complete || i.naturalWidth === 0)).map((i) => i.src),
      );
      expect(broken).toEqual([]);
      const missingAlt = await page.$$eval('img', (imgs) => imgs.filter((i) => !i.hasAttribute('alt')).map((i) => i.src));
      expect(missingAlt).toEqual([]);
    });

    test(`${route}: important text is in the HTML without JavaScript`, async ({ browser }) => {
      const ctx = await browser.newContext({ javaScriptEnabled: false });
      const page = await ctx.newPage();
      await page.goto(route);
      await expect(page.locator('main')).not.toBeEmpty();
      const visibleText = await page.locator('main').innerText();
      expect(visibleText.length).toBeGreaterThan(40);
      await ctx.close();
    });
  }
});

test('no broken internal links and safe external links', async ({ page, request, baseURL }) => {
  const origin = new URL(baseURL!).origin;
  const seen = new Set<string>();
  const external = new Map<string, string>();
  for (const route of routes) {
    await page.goto(route);
    const links = await page.$$eval('a[href]', (as) => as.map((a) => ({ href: (a as HTMLAnchorElement).href, target: a.getAttribute('target'), rel: a.getAttribute('rel') || '' })));
    for (const l of links) {
      const u = new URL(l.href);
      if (u.origin === origin) seen.add(u.pathname);
      else if (u.protocol.startsWith('http')) {
        external.set(l.href, l.rel);
        if (l.target === '_blank') expect(l.rel, `${l.href} opens in new tab without noopener`).toContain('noopener');
      }
    }
  }
  for (const path of seen) {
    const res = await request.get(path);
    expect(res.status(), `internal link ${path}`).toBe(200);
  }
  // No links to the retired WordPress dev domain or placeholder URLs.
  for (const href of external.keys()) {
    expect(href).not.toMatch(/dev\.occams\.capital|websiteprivacypolicyurl|draftcopyrightpolicyhere|bookmark:/);
  }
});

test('legal pages keep their in-page anchors working', async ({ page }) => {
  await page.goto('/privacy-policy/');
  const anchors = await page.$$eval('main a[href^="#"]', (as) => as.map((a) => a.getAttribute('href')!.slice(1)));
  expect(anchors.length).toBeGreaterThan(10);
  for (const id of anchors) expect(await page.locator(`[id="${id}"]`).count(), `#${id}`).toBeGreaterThan(0);
  await page.goto('/terms-conditions/');
  await expect(page.locator('#content-standards')).toHaveCount(1);
});

test('unknown URL returns the 404 page', async ({ page }) => {
  const res = await page.goto('/does-not-exist/');
  expect(res?.status()).toBe(404);
  await expect(page.getByRole('heading', { name: 'URL not found' })).toBeVisible();
  await expect(page.getByRole('link', { name: 'Homepage' })).toHaveAttribute('href', '/');
});

test('sitemap and robots are generated', async ({ request }) => {
  const sm = await (await request.get('/sitemap.xml')).text();
  for (const r of routes) expect(sm).toContain(`<loc>https://occamscapital.com${r}</loc>`);
  const robots = await (await request.get('/robots.txt')).text();
  expect(robots).toContain('Sitemap: https://occamscapital.com/sitemap.xml');
});

test.describe('navigation', () => {
  test('desktop nav, dropdown and active state', async ({ page }, info) => {
    test.skip(!isDesktop(info.project.name));
    await page.goto('/about/');
    const nav = page.getByRole('navigation', { name: 'Primary' }).first();
    await expect(nav.getByRole('link', { name: 'About' })).toHaveAttribute('aria-current', 'page');
    await nav.getByRole('link', { name: 'Our Services' }).hover();
    const sub = nav.getByRole('link', { name: 'SMB M&A and Strategic Advisory' });
    await expect(sub).toBeVisible();
    await sub.click();
    await expect(page).toHaveURL(/\/smb-ma-and-strategic-advisory\/$/);
  });

  test('desktop fixed header appears after scrolling and hides on fast scroll down', async ({ page }, info) => {
    test.skip(!isDesktop(info.project.name));
    await page.goto('/terms-conditions/');
    const fixedRow = page.locator('.oc-fixed-desktop');
    await expect(fixedRow).toBeHidden();
    await page.evaluate(() => window.scrollTo(0, 1000));
    await expect(fixedRow).toBeVisible();
    await page.evaluate(() => window.scrollTo(0, 3000));
    await expect(page.locator('html')).toHaveAttribute('data-header-hidden', 'true');
    await page.evaluate(() => window.scrollTo(0, 2800));
    await expect(page.locator('html')).toHaveAttribute('data-header-hidden', 'false');
    await page.evaluate(() => window.scrollTo(0, 0));
    await expect(fixedRow).toBeHidden();
  });

  test('mobile menu opens, expands services, navigates and closes', async ({ page }, info) => {
    test.skip(isDesktop(info.project.name));
    await page.goto('/');
    await page.getByRole('button', { name: 'Open menu' }).click();
    const dialog = page.getByRole('dialog', { name: 'Menu' });
    await expect(dialog).toBeVisible();
    await dialog.getByRole('button', { name: /Expand Our Services submenu/ }).click();
    await expect(dialog.getByRole('link', { name: 'Principal Investing' })).toBeVisible();
    await page.keyboard.press('Escape');
    await expect(page.getByRole('button', { name: 'Open menu' })).toBeFocused();
    await page.getByRole('button', { name: 'Open menu' }).click();
    await dialog.getByRole('link', { name: 'Our Team' }).click();
    await expect(page).toHaveURL(/\/our-team\/$/);
  });

  test('scroll-to-top button', async ({ page }) => {
    await page.goto('/privacy-policy/');
    await page.evaluate(() => window.scrollTo(0, 2000));
    const btn = page.getByRole('link', { name: 'Scroll to top' });
    await expect(page.locator('html')).toHaveAttribute('data-scrolled', 'true');
    await btn.click();
    await expect.poll(() => page.evaluate(() => window.scrollY)).toBeLessThan(5);
  });
});

test.describe('home page', () => {
  test('hero carousel cycles captions and statement word rotates', async ({ page }) => {
    await page.goto('/');
    await expect(page.locator('.oc-hero-caption').first()).toHaveText('Trusted Advisors to Middle Market and SMBs');
    const word = page.locator('.oc-word');
    const first = await word.textContent();
    await expect.poll(() => word.textContent(), { timeout: 4000 }).not.toBe(first);
    await expect(page.locator('video')).toHaveAttribute('src', '/assets/video/home-hero.webm');
  });
});

test.describe('team', () => {
  test('bio dialog opens with the full biography and closes with Escape', async ({ page }) => {
    await page.goto('/our-team/');
    await page.locator('.oc-team-card').first().hover();
    await page.getByRole('button', { name: 'Read more about Aashish Makkar' }).click();
    const dialog = page.getByRole('dialog', { name: 'Aashish Makkar biography' });
    await expect(dialog).toBeVisible();
    await expect(dialog).toContainText('Aashish is Registered Representative of BA Securities, LLC, member FINRA, SIPC');
    await expect(dialog.getByRole('link', { name: 'Email Aashish Makkar' })).toHaveAttribute('href', 'mailto:aashish.makkar@occamscapital.com');
    await page.keyboard.press('Escape');
    await expect(dialog).toBeHidden();
  });

  test('each team member has a bio and LinkedIn link', async ({ page }) => {
    await page.goto('/our-team/');
    for (const name of ['Aashish Makkar', 'Ramki Ramanarayanan', 'Anupam Satyasheel', 'David King']) {
      await expect(page.getByRole('link', { name: `${name} on LinkedIn (opens in a new tab)` }).first()).toHaveAttribute('href', /linkedin\.com\/in\//);
      await page.locator('.oc-team-card', { hasText: name }).hover();
      await page.getByRole('button', { name: `Read more about ${name}` }).click();
      await expect(page.getByRole('dialog', { name: `${name} biography` }).locator('.oc-bio-text').first()).not.toBeEmpty();
      await page.getByRole('button', { name: 'Close' }).click();
    }
  });
});

test.describe('contact form', () => {
  test('shows the original validation messages', async ({ page }) => {
    await page.goto('/contacts/');
    await page.getByRole('button', { name: 'Submit' }).click();
    await expect(page.locator('#cf-email-error')).toHaveText('This field is required.');
    await page.getByLabel('Email').fill('not-an-email');
    await page.getByRole('button', { name: 'Submit' }).click();
    await expect(page.locator('#cf-email-error')).toHaveText('Please enter a valid email address.');
    await expect(page.getByLabel('Email')).toHaveAttribute('aria-invalid', 'true');
  });

  test('submits to the form service and shows confirmation', async ({ page, request }, info) => {
    test.skip(!!process.env.BASE_URL, 'uses the local form-service outbox; send a real test enquiry on deployments');
    const name = `Playwright QA ${info.project.name} ${Date.now()}`;
    await page.goto('/contacts/');
    await page.getByLabel('Full Name').fill(name);
    await page.getByLabel('Company').fill('QA Co');
    await page.getByLabel('Email').fill('qa@example.com');
    await page.getByLabel('Your Message').fill('Automated test enquiry');
    await page.waitForTimeout(3100); // the service rejects implausibly fast submissions
    await page.getByRole('button', { name: 'Submit' }).click();
    await expect(page.getByRole('status')).toHaveText('Thanks for contacting us! We will be in touch with you shortly.');
    const outbox: { subject: string; reply_to: string; to: string[] }[] = await (await request.get('http://localhost:8787/__outbox')).json();
    const mail = outbox.find((m) => m.subject === `New Enquiry - ${name}`);
    expect(mail?.reply_to).toBe('qa@example.com');
    expect(mail?.to).toEqual(['admin@occamscapital.com']);
  });

  test('map embed is present and lazy-loaded', async ({ page }) => {
    await page.goto('/contacts/');
    const map = page.locator('iframe[title^="Map"]');
    await expect(map).toHaveAttribute('src', /maps\.google\.com\/maps\?.*1270\+Ave\+of\+the\+Americas/);
    await expect(map).toHaveAttribute('loading', 'lazy');
  });
});
