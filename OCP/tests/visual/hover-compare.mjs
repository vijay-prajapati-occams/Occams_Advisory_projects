// Compares computed styles of interactive elements in hover state, original vs local.
import { chromium } from 'playwright';
const REF = 'https://occamscapital.com';
const LOCAL = 'http://localhost:4173';
const cases = [
  { route: '/about/', name: 'nav link (Contact) underline', ref: 'header .sc_layouts_menu_nav > li:nth-child(4) > a', loc: 'header nav[aria-label=Primary] li:nth-child(4) > a', pseudo: '::after', props: ['width', 'height', 'backgroundColor'] },
  { route: '/about/', name: 'current nav item underline', ref: 'header .sc_layouts_menu_nav > li.current-menu-item > a', loc: 'header nav[aria-label=Primary] a[aria-current=page]', pseudo: '::after', props: ['height', 'backgroundColor'], noHover: true },
  { route: '/', name: 'Learn More button', ref: 'a.sc_button', loc: 'main a[href="/our-services/"]', props: ['backgroundColor', 'color'] },
  { route: '/', name: 'footer Terms link', ref: 'footer a[href*="terms"]', loc: 'footer a[href="/terms-conditions/"]', props: ['color'] },
  { route: '/', name: 'footer email link', ref: 'footer a[href^=mailto]', loc: 'footer a[href^=mailto]', props: ['color'] },
  { route: '/', name: 'footer LinkedIn icon', ref: 'footer a[href*=linkedin] .social_icon', loc: 'footer a[href*=linkedin]', props: ['color'] },
  { route: '/debt-capital-advisory/', name: 'service icon card', ref: '.sc_icons_item', loc: '.oc-icon-card', props: ['backgroundColor', 'boxShadow'] },
  { route: '/debt-capital-advisory/', name: 'service icon card title', ref: '.sc_icons_item .sc_icons_item_title', loc: '.oc-icon-card .oc-icon-card-title', hoverParent: true, props: ['color'] },
  { route: '/smb-ma-and-strategic-advisory/', name: 'submenu link', ref: 'header .sc_layouts_menu_nav > li:nth-child(2) > ul li:nth-child(1) a', loc: 'header nav[aria-label=Primary] li:nth-child(2) ul li:nth-child(1) a', props: ['color'], openMenu: true },
];
const b = await chromium.launch();
for (const c of cases) {
  const out = [];
  for (const [base, sel, menu] of [[REF, c.ref, 'header .sc_layouts_menu_nav > li:nth-child(2) > a'], [LOCAL, c.loc, 'header nav[aria-label=Primary] li:nth-child(2) > a']]) {
    const p = await b.newPage({ viewport: { width: 1440, height: 900 } });
    await p.goto(base + c.route, { waitUntil: 'networkidle' });
    await p.addStyleTag({ content: '*{transition-duration:0s!important;transition-delay:0s!important} .elementor-invisible,[data-reveal]{opacity:1!important;visibility:visible!important;animation:none!important}' });
    const el = p.locator(sel).first();
    if (c.openMenu) { await p.locator(menu).first().hover(); await p.waitForTimeout(400); }
    else await el.scrollIntoViewIfNeeded();
    if (!c.noHover) { await (c.hoverParent ? el.locator('xpath=ancestor::*[contains(@class,"sc_icons_item") or contains(@class,"oc-icon-card")][1]') : el).hover(); }
    await p.waitForTimeout(500);
    out.push(await el.evaluate((e, { pseudo, props }) => { const s = getComputedStyle(e, pseudo || null); return props.map((k) => s[k]).join(' | '); }, { pseudo: c.pseudo, props: c.props }));
    await p.close();
  }
  console.log(`${out[0] === out[1] ? 'MATCH' : 'DIFF '}  ${c.name}\n   ref:   ${out[0]}\n   local: ${out[1]}`);
}
await b.close();
