/**
 * Atlas Elite – theme choreography.
 *
 * Two small, functional details on top of the shared data-attribute motion system:
 *   1. a single indicator that glides between the header navigation links (pointer devices, desktop);
 *   2. a progress line on the hero frame that shows how long the current slide has left, mirroring
 *      exactly when the shared slider (ui/hero.ts) runs, pauses and restarts its timer.
 *
 * Both are transform/opacity only, live inside gsap.matchMedia() so they are torn down and rebuilt on
 * breakpoint changes, and neither is created at all for visitors who prefer reduced motion
 * (the CSS underline and the plain slide dots remain as the complete, static experience).
 */
import { $, $$, prefersReducedMotion } from '../util';

type Gsap = typeof import('gsap').gsap;

export default function atlasElite(): void {
    if (prefersReducedMotion()) return;

    import('gsap')
        .then(({ gsap }) => {
            const mm = gsap.matchMedia();

            mm.add('(prefers-reduced-motion: no-preference) and (min-width: 960px) and (hover: hover)', () => navIndicator(gsap));
            mm.add('(prefers-reduced-motion: no-preference)', () => heroProgress(gsap));

            window.addEventListener('pagehide', (event) => { if (!event.persisted) mm.revert(); }, { once: true });
        })
        .catch(() => undefined);
}

/* --- 1. Navigation indicator ----------------------------------------------------------------- */
function navIndicator(gsap: Gsap): (() => void) | void {
    const list = $<HTMLElement>('[data-ae-nav]');
    const nav = list?.parentElement;
    if (!list || !nav) return;

    const links = $$<HTMLElement>('.nav__link', list);
    if (!links.length) return;

    const active = links.find((link) => link.classList.contains('is-active')) ?? null;
    const bar = document.createElement('span');
    bar.className = 'ae-nav-indicator';
    bar.setAttribute('aria-hidden', 'true');
    nav.style.position = 'relative';
    nav.append(bar);
    list.classList.add('has-indicator');

    let shown = false;

    const moveTo = (link: HTMLElement | null, instant = false): void => {
        if (!link) {
            shown = false;
            gsap.to(bar, { autoAlpha: 0, duration: 0.2, overwrite: true });
            return;
        }

        const style = getComputedStyle(link);
        const padLeft = parseFloat(style.paddingLeft) || 0;
        const padRight = parseFloat(style.paddingRight) || 0;
        const rect = link.getBoundingClientRect();
        const x = rect.left - nav.getBoundingClientRect().left + padLeft;
        const width = Math.max(0, rect.width - padLeft - padRight);

        if (!shown || instant) {
            // First appearance: place it, then fade – never fly in from the edge of the header.
            gsap.set(bar, { x, scaleX: width });
            gsap.to(bar, { autoAlpha: 1, duration: instant ? 0 : 0.2, overwrite: 'auto' });
        } else {
            gsap.to(bar, { x, scaleX: width, autoAlpha: 1, duration: 0.35, ease: 'power3.out', overwrite: true });
        }
        shown = true;
    };

    const home = (): void => moveTo(active);
    const settle = (): void => moveTo(active, true);
    const onFocusOut = (event: FocusEvent): void => {
        if (!list.contains(event.relatedTarget as Node | null)) home();
    };
    const enter = new Map<HTMLElement, () => void>();

    links.forEach((link) => {
        const handler = (): void => moveTo(link);
        enter.set(link, handler);
        link.addEventListener('mouseenter', handler);
        link.addEventListener('focus', handler);
    });
    list.addEventListener('mouseleave', home);
    list.addEventListener('focusout', onFocusOut);
    window.addEventListener('resize', settle);
    document.fonts?.ready.then(settle).catch(() => undefined);
    settle();

    return () => {
        links.forEach((link) => {
            const handler = enter.get(link);
            if (!handler) return;
            link.removeEventListener('mouseenter', handler);
            link.removeEventListener('focus', handler);
        });
        list.removeEventListener('mouseleave', home);
        list.removeEventListener('focusout', onFocusOut);
        window.removeEventListener('resize', settle);
        gsap.killTweensOf(bar);
        bar.remove();
        nav.style.removeProperty('position');
        list.classList.remove('has-indicator');
    };
}

/* --- 2. Hero slide progress -------------------------------------------------------------------- */
function heroProgress(gsap: Gsap): (() => void) | void {
    const cleanups: Array<() => void> = [];

    $$<HTMLElement>('.ae-hero[data-hero-slider]').forEach((hero) => {
        const slides = $$<HTMLElement>('[data-hero-slide]', hero);
        const controls = $<HTMLElement>('[data-hero-controls]', hero);
        const pause = $<HTMLElement>('[data-hero-pause]', hero);
        if (slides.length < 2 || !controls) return;

        const interval = Math.max(3, Number(hero.dataset.interval) || 6);
        const bars = slides.map((slide) => {
            const bar = document.createElement('span');
            bar.className = 'ae-hero__progress';
            bar.setAttribute('aria-hidden', 'true');
            slide.querySelector('.ae-hero__frame')?.append(bar);
            return bar;
        });

        let hovering = false;
        let tween: gsap.core.Tween | undefined;

        // Same conditions the slider uses to decide whether its timer is running.
        const isPaused = (): boolean => (pause ? pause.getAttribute('aria-pressed') === 'true' : hero.dataset.autoplay !== 'true');

        const stop = (): void => {
            tween?.kill();
            tween = undefined;
            gsap.set(bars, { scaleX: 0 });
        };

        const start = (): void => {
            stop();
            if (isPaused() || hovering || document.hidden) return;
            const index = slides.findIndex((slide) => slide.classList.contains('is-active'));
            if (index < 0) return;
            tween = gsap.fromTo(bars[index], { scaleX: 0 }, { scaleX: 1, duration: interval, ease: 'none' });
        };

        const onEnter = (): void => { hovering = true; stop(); };
        const onLeave = (): void => { hovering = false; start(); };

        hero.addEventListener('mouseenter', onEnter);
        hero.addEventListener('mouseleave', onLeave);
        hero.addEventListener('focusin', stop);
        hero.addEventListener('focusout', start);
        controls.addEventListener('click', start);
        document.addEventListener('visibilitychange', start);

        // The slider advanced on its own timer: restart in step with it.
        const observer = new MutationObserver(start);
        slides.forEach((slide) => observer.observe(slide, { attributes: true, attributeFilter: ['class'] }));

        start();

        cleanups.push(() => {
            hero.removeEventListener('mouseenter', onEnter);
            hero.removeEventListener('mouseleave', onLeave);
            hero.removeEventListener('focusin', stop);
            hero.removeEventListener('focusout', start);
            controls.removeEventListener('click', start);
            document.removeEventListener('visibilitychange', start);
            observer.disconnect();
            tween?.kill();
            bars.forEach((bar) => bar.remove());
        });
    });

    return () => cleanups.forEach((cleanup) => cleanup());
}
