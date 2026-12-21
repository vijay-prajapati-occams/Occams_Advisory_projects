/**
 * Motion layer – GSAP + ScrollTrigger.
 *
 * Loaded only when the visitor has NOT asked for reduced motion. Everything is declarative:
 * templates opt in with data attributes and this module wires them up.
 *
 *   data-reveal[="up|fade|left|right|scale"]   element fades/slides in when it enters the viewport
 *   data-reveal-group + data-reveal-item       children enter with a stagger
 *   data-split                                 heading revealed line by line (accessible: real text stays in the a11y tree)
 *   data-mask                                  image wipe reveal (clip-path)
 *   data-parallax="0.12"                       subtle scroll parallax (desktop pointers only)
 *   data-counter="120"                         count-up to the number already in the markup
 *   data-hero-content / -title / -item         hero entrance choreography
 *
 * Engineering rules kept here:
 *   - transforms + opacity only (GPU friendly, no layout thrash, no CLS: nothing changes size)
 *   - one ScrollTrigger per element / batch, created inside gsap.matchMedia() so they are
 *     reverted and rebuilt cleanly on breakpoint or motion-preference changes
 *   - `once: true` wherever a trigger has done its job, so it is killed and frees memory
 *   - a pagehide handler reverts everything (bfcache-safe, no leaked tweens)
 */
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { $$, animators } from './util';

gsap.registerPlugin(ScrollTrigger);

const EASE = 'power3.out';

export function initMotion(): void {
    const root = document.documentElement;
    const mm = gsap.matchMedia();

    gsap.defaults({ ease: EASE, duration: 0.9 });
    ScrollTrigger.config({ ignoreMobileResize: true });

    mm.add(
        {
            motion: '(prefers-reduced-motion: no-preference)',
            desktop: '(min-width: 900px) and (hover: hover)',
        },
        (context) => {
            const { motion, desktop } = context.conditions as { motion: boolean; desktop: boolean };

            if (!motion) {
                // Preference changed while the page was open: show everything, animate nothing.
                root.classList.remove('has-motion');
                return;
            }

            root.classList.add('has-motion');

            splitHeadings();
            heroEntrance();
            reveals();
            revealGroups();
            maskReveals();
            counters();
            if (desktop) parallax();

            return () => {
                // gsap.matchMedia reverts tweens/ScrollTriggers; restore split headings to plain text.
                $$<HTMLElement>('[data-split].is-split').forEach(unsplit);
            };
        },
    );

    registerAnimators();

    // Fonts and late images change layout: refresh trigger positions once they settle.
    document.fonts?.ready.then(() => ScrollTrigger.refresh()).catch(() => undefined);
    window.addEventListener('load', () => ScrollTrigger.refresh(), { once: true });
    window.addEventListener('pagehide', (event) => { if (!event.persisted) mm.revert(); }, { once: true });

    window.__siteMotionReady = true;
}

/* ---------------------------------------------------------------------------------------------
 | Split-text headings (no paid plugin): words are wrapped in spans and grouped into visual lines.
 | The heading keeps an aria-label with the full sentence and the pieces are aria-hidden, so
 | assistive technology reads it once, as written.
 * ------------------------------------------------------------------------------------------- */
function splitHeadings(): void {
    $$<HTMLElement>('[data-split]:not(.is-split)').forEach((heading) => {
        // Hero titles are choreographed with the rest of the hero, not on scroll.
        const inHero = heading.closest('[data-hero-content]') !== null;
        const lines = split(heading);
        if (!lines.length) return;

        gsap.set(lines, { yPercent: 110 });

        if (inHero) return;

        gsap.to(lines, {
            yPercent: 0,
            duration: 1.1,
            ease: 'power4.out',
            stagger: 0.09,
            scrollTrigger: { trigger: heading, start: 'top 88%', once: true },
        });
    });
}

function split(heading: HTMLElement): HTMLElement[] {
    const text = (heading.textContent ?? '').replace(/\s+/g, ' ').trim();
    if (!text) return [];

    heading.dataset.splitOriginal = text;
    heading.setAttribute('aria-label', text);
    heading.textContent = '';

    // 1. One span per word, measured in place to discover the natural line breaks.
    const words = text.split(' ').map((word) => {
        const span = document.createElement('span');
        span.className = 'split-word';
        span.textContent = word;
        heading.append(span, ' ');
        return span;
    });

    const rows: HTMLElement[][] = [];
    let top: number | null = null;
    words.forEach((word) => {
        if (top === null || Math.abs(word.offsetTop - top) > 4) {
            rows.push([]);
            top = word.offsetTop;
        }
        rows[rows.length - 1].push(word);
    });

    // 2. Re-wrap each visual line in an overflow-hidden mask with a moving inner span.
    heading.textContent = '';
    const inners = rows.map((row) => {
        const line = document.createElement('span');
        line.className = 'split-line';
        line.setAttribute('aria-hidden', 'true');
        const inner = document.createElement('span');
        inner.className = 'split-word';
        inner.style.display = 'block';
        inner.textContent = row.map((w) => w.textContent).join(' ');
        line.append(inner);
        heading.append(line);
        return inner;
    });

    heading.classList.add('is-split');

    return inners;
}

function unsplit(heading: HTMLElement): void {
    if (heading.dataset.splitOriginal === undefined) return;
    heading.textContent = heading.dataset.splitOriginal;
    heading.removeAttribute('aria-label');
    heading.classList.remove('is-split');
}

/* --- Hero ----------------------------------------------------------------------------------- */
function heroTimeline(content: HTMLElement, delay = 0): gsap.core.Timeline {
    const title = content.querySelector<HTMLElement>('[data-hero-title]');
    const items = $$<HTMLElement>('[data-hero-item]', content);
    const tl = gsap.timeline({ delay });

    if (title) {
        const lines = title.classList.contains('is-split')
            ? $$<HTMLElement>('.split-line > .split-word', title)
            : split(title);
        tl.fromTo(lines, { yPercent: 110 }, { yPercent: 0, duration: 1.25, ease: 'power4.out', stagger: 0.1 }, 0);
    }

    if (items.length) {
        tl.fromTo(items, { autoAlpha: 0, y: 26 }, { autoAlpha: 1, y: 0, duration: 0.95, stagger: 0.09 }, title ? 0.25 : 0);
    }

    return tl;
}

function heroEntrance(): void {
    // First hero / banner on the page: play immediately. Slow ken-burns settle on its image.
    $$<HTMLElement>('.hero__slide.is-active [data-hero-content], .banner [data-hero-content]').forEach((content, i) => {
        if (i > 0) return;
        heroTimeline(content, 0.15);

        const media = content.closest('.hero__slide, .banner')?.querySelector<HTMLElement>('.hero__media img');
        if (media) gsap.fromTo(media, { scale: 1.12 }, { scale: 1, duration: 2.4, ease: 'power2.out' });
    });

    // Package detail hero.
    $$<HTMLElement>('.pkg-hero__content').forEach((content) => {
        const title = content.querySelector<HTMLElement>('[data-split]');
        if (title) {
            gsap.to($$<HTMLElement>('.split-line > .split-word', title), { yPercent: 0, duration: 1.2, ease: 'power4.out', stagger: 0.1, delay: 0.15 });
        }
    });
}

/* --- Scroll reveals ---------------------------------------------------------------------------- */
const FROM: Record<string, gsap.TweenVars> = {
    up: { y: 36 },
    fade: {},
    left: { x: -40 },
    right: { x: 40 },
    scale: { scale: 0.94 },
};

function reveals(): void {
    $$<HTMLElement>('[data-reveal]').forEach((el) => {
        const from = FROM[el.dataset.reveal || 'up'] ?? FROM.up;

        gsap.fromTo(
            el,
            { autoAlpha: 0, ...from },
            {
                autoAlpha: 1, x: 0, y: 0, scale: 1,
                delay: Number(el.dataset.revealDelay) || 0,
                onStart: () => el.classList.add('is-revealed'),
                clearProps: 'transform,willChange',
                scrollTrigger: { trigger: el, start: 'top 90%', once: true },
            },
        );
    });
}

function revealGroups(): void {
    $$<HTMLElement>('[data-reveal-group]').forEach((group) => {
        const items = $$<HTMLElement>('[data-reveal-item]', group).filter((item) => item.closest('[data-reveal-group]') === group);
        if (!items.length) return;

        gsap.fromTo(
            items,
            { autoAlpha: 0, y: 34 },
            {
                autoAlpha: 1, y: 0, duration: 0.85,
                stagger: { each: 0.08, from: 'start' },
                onStart: () => group.classList.add('is-revealed'),
                clearProps: 'transform,willChange',
                scrollTrigger: { trigger: group, start: 'top 86%', once: true },
            },
        );
    });
}

function maskReveals(): void {
    $$<HTMLElement>('[data-mask]').forEach((el) => {
        const image = el.querySelector('img');
        const tl = gsap.timeline({
            scrollTrigger: { trigger: el, start: 'top 85%', once: true },
            onStart: () => el.classList.add('is-revealed'),
        });

        tl.fromTo(el, { clipPath: 'inset(0 0 100% 0)' }, { clipPath: 'inset(0 0 0% 0)', duration: 1.3, ease: 'power4.inOut' });
        if (image) tl.fromTo(image, { scale: 1.25 }, { scale: 1, duration: 1.6, ease: 'power3.out' }, 0);
    });
}

function counters(): void {
    $$<HTMLElement>('[data-counter]').forEach((el) => {
        const target = Number(el.dataset.counter);
        if (!Number.isFinite(target) || target <= 0) return;

        const state = { value: 0 };
        const format = new Intl.NumberFormat();
        el.setAttribute('aria-label', el.textContent ?? String(target)); // screen readers get the final figure, not the ticking

        gsap.to(state, {
            value: target,
            duration: Math.min(2.2, 0.9 + target / 400),
            ease: 'power2.out',
            snap: { value: 1 },
            onUpdate: () => (el.textContent = format.format(state.value)),
            scrollTrigger: { trigger: el, start: 'top 90%', once: true },
        });
    });
}

function parallax(): void {
    $$<HTMLElement>('[data-parallax]').forEach((el) => {
        const strength = Math.min(0.3, Math.abs(Number(el.dataset.parallax)) || 0.1);
        const trigger = el.closest<HTMLElement>('section, .media, .hero__slide') ?? el;

        gsap.fromTo(
            el,
            { yPercent: -strength * 50 },
            { yPercent: strength * 50, ease: 'none', scrollTrigger: { trigger, start: 'top bottom', end: 'bottom top', scrub: 0.6 } },
        );
    });
}

/* --- UI animators (called by ui/*.ts when present) ------------------------------------------- */
function registerAnimators(): void {
    animators.navOpen = (panel) => {
        const items = $$<HTMLElement>('[data-nav-item]', panel);
        gsap.killTweensOf([panel, ...items]);
        gsap.fromTo(panel, { clipPath: 'inset(0 0 100% 0)' }, { clipPath: 'inset(0 0 0% 0)', duration: 0.7, ease: 'power4.inOut' });
        gsap.fromTo(items, { autoAlpha: 0, y: 40 }, { autoAlpha: 1, y: 0, duration: 0.7, stagger: 0.06, delay: 0.25 });
    };

    animators.navClose = (panel, done) => {
        gsap.to(panel, { clipPath: 'inset(0 0 100% 0)', duration: 0.5, ease: 'power3.inOut', onComplete: () => { done(); gsap.set(panel, { clearProps: 'clipPath' }); } });
    };

    animators.modalOpen = (dialog) => {
        gsap.fromTo(dialog, { autoAlpha: 0, y: 28, scale: 0.97 }, { autoAlpha: 1, y: 0, scale: 1, duration: 0.5, ease: 'power3.out', clearProps: 'transform' });
    };

    animators.modalClose = (dialog, done) => {
        gsap.to(dialog, { autoAlpha: 0, y: 16, scale: 0.98, duration: 0.25, ease: 'power2.in', onComplete: () => { done(); gsap.set(dialog, { clearProps: 'all' }); } });
    };

    animators.accordionOpen = (panel) => {
        gsap.killTweensOf(panel);
        gsap.fromTo(panel, { height: 0, autoAlpha: 0, overflow: 'hidden' }, { height: 'auto', autoAlpha: 1, duration: 0.5, ease: 'power3.out', clearProps: 'height,overflow', onComplete: () => ScrollTrigger.refresh() });
    };

    animators.accordionClose = (panel, done) => {
        gsap.killTweensOf(panel);
        gsap.to(panel, { height: 0, autoAlpha: 0, overflow: 'hidden', duration: 0.35, ease: 'power2.inOut', onComplete: () => { done(); gsap.set(panel, { clearProps: 'all' }); ScrollTrigger.refresh(); } });
    };

    animators.heroSlide = (incoming) => {
        const content = incoming.querySelector<HTMLElement>('[data-hero-content]');
        const media = incoming.querySelector<HTMLElement>('.hero__media img');
        if (content) heroTimeline(content, 0.25);
        if (media) gsap.fromTo(media, { scale: 1.1 }, { scale: 1, duration: 2.2, ease: 'power2.out' });
    };
}

export { gsap, ScrollTrigger };
