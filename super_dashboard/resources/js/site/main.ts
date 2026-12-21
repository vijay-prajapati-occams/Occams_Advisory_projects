/**
 * Public agency-website script.
 *
 * Progressive enhancement throughout: every page is complete, readable and usable from the
 * server-rendered HTML alone. This file adds interaction (navigation, dialogs, AJAX forms) and
 * then lazy-loads the heavier, optional layers only when they are needed and allowed:
 *   - motion.ts   GSAP + ScrollTrigger (skipped entirely for prefers-reduced-motion)
 *   - carousel.ts Swiper (only when a carousel is on the page)
 *   - globe.ts    Three.js (only when a globe scrolls into view on a capable device)
 */
import { initAccordions } from './ui/accordion';
import { initForms } from './ui/forms';
import { initHeader, initMobileNav } from './ui/nav';
import { initHeroSliders, initHeroVideos } from './ui/hero';
import { initLightbox } from './ui/lightbox';
import { initModals } from './ui/modal';
import { initPreviewBridge } from './ui/preview';
import { $$, prefersReducedMotion } from './util';

declare global {
    interface Window {
        __siteMotionReady?: boolean;
    }
}

function boot(): void {
    initHeader();
    initMobileNav();
    initModals();
    initForms();
    initAccordions();
    initLightbox();
    initHeroSliders();
    initHeroVideos();
    initAutoSubmit();
    initVideoEmbeds();
    initScrollSpy();
    initPreviewBridge();

    if ($$('[data-carousel]').length) {
        import('./carousel').then((m) => m.initCarousels()).catch(() => undefined);
    }

    if ($$('[data-globe]').length) {
        import('./globe-loader').then((m) => m.observeGlobes()).catch(() => undefined);
    }

    if (!prefersReducedMotion()) {
        import('./motion')
            .then((m) => m.initMotion())
            .catch(() => document.documentElement.classList.remove('has-motion'));
    }

    // Optional per-theme choreography (code-split; a theme without a module simply has none).
    const themeModules = import.meta.glob('./themes/*.ts');
    const themeModule = themeModules[`./themes/${document.documentElement.dataset.theme}.ts`];
    if (themeModule) {
        themeModule().then((m) => (m as { default?: () => void }).default?.()).catch(() => undefined);
    }
}

/** Sort / filter selects submit their form on change (a submit button remains for no-JS). */
function initAutoSubmit(): void {
    $$<HTMLFormElement>('form[data-auto-submit]').forEach((form) => {
        form.addEventListener('change', () => form.requestSubmit());
    });
}

/** Click-to-load video embeds: no third-party requests until the visitor asks for the video. */
function initVideoEmbeds(): void {
    $$<HTMLElement>('[data-video-embed]').forEach((frame) => {
        const trigger = frame.querySelector<HTMLAnchorElement>('[data-video-play]');
        trigger?.addEventListener('click', (event) => {
            event.preventDefault();
            const iframe = document.createElement('iframe');
            iframe.src = frame.dataset.videoEmbed ?? '';
            iframe.title = frame.dataset.videoTitle ?? 'Video';
            iframe.allow = 'autoplay; fullscreen; picture-in-picture';
            iframe.allowFullscreen = true;
            iframe.referrerPolicy = 'strict-origin-when-cross-origin';
            frame.replaceChildren(iframe);
            iframe.focus();
        });
    });
}

/** Highlights the in-page navigation link of the section currently in view. */
function initScrollSpy(): void {
    $$<HTMLElement>('[data-scrollspy]').forEach((nav) => {
        const links = $$<HTMLAnchorElement>('a[href^="#"]', nav);
        const targets = links
            .map((link) => document.getElementById(decodeURIComponent(link.hash.slice(1))))
            .filter((el): el is HTMLElement => el !== null);

        if (!targets.length || !('IntersectionObserver' in window)) return;

        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    links.forEach((link) => link.classList.toggle('is-active', link.hash === `#${entry.target.id}`));
                });
            },
            { rootMargin: '-35% 0px -60% 0px' },
        );

        targets.forEach((target) => observer.observe(target));
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot, { once: true });
} else {
    boot();
}
