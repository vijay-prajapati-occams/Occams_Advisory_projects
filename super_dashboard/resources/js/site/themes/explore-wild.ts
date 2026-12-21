/**
 * EXPLORE WILD – theme choreography.
 *
 * Everything here is an enhancement of server-rendered content:
 *
 *   1. Destination story   On desktop the destinations block stays in view (CSS `position: sticky`,
 *                          track height reserved in the stylesheet) while one scrubbed ScrollTrigger
 *                          steps through the stops: the globe turns to each place, its photograph
 *                          cross-fades in and a progress line fills.
 *   2. Background flood    The framed deep-green destinations block eases open to the full width of
 *                          the page as it arrives, and closes again as it leaves.
 *   3. Trails              "Why choose us" steps and the package itinerary draw their trail line as
 *                          you scroll and light each waypoint when it is reached.
 *   4. Pointer label       A small label follows the cursor over package cards and gallery photos.
 *
 * Rules: transforms / opacity / paint-only properties, no layout changes after first render,
 * one ScrollTrigger per job, all of it inside gsap.matchMedia() so it is reverted on breakpoint or
 * motion-preference changes. Visitors who prefer reduced motion never load GSAP from this file and
 * get the plain stacked layout; touch and small screens get the same.
 */
import { $, $$, prefersReducedMotion } from '../util';

type Gsap = typeof import('gsap').gsap;
type ScrollTriggerStatic = typeof import('gsap/ScrollTrigger').ScrollTrigger;
type Cleanup = () => void;

/** Must match the story media query in resources/css/themes/explore-wild.css. */
const STORY_QUERY = '(min-width: 1024px) and (min-height: 700px) and (hover: hover) and (pointer: fine)';

export default function exploreWild(): void {
    const releaseStops = destinationStops();

    if (prefersReducedMotion()) return;

    // motion.ts already owns the GSAP chunk and has registered ScrollTrigger – reuse it.
    import('../motion')
        .then(({ gsap, ScrollTrigger }) => {
            const mm = gsap.matchMedia();

            mm.add(
                {
                    motion: '(prefers-reduced-motion: no-preference)',
                    story: STORY_QUERY,
                    pointer: '(hover: hover) and (pointer: fine)',
                },
                (context) => {
                    const { motion, story, pointer } = context.conditions as Record<string, boolean>;
                    if (!motion) return;

                    const cleanups: Cleanup[] = [trails(gsap, ScrollTrigger), flood(ScrollTrigger)];
                    if (story) cleanups.push(destinationStory(gsap, ScrollTrigger));
                    if (pointer) cleanups.push(pointerLabel(gsap));

                    return () => cleanups.forEach((cleanup) => cleanup());
                },
            );

            window.addEventListener(
                'pagehide',
                (event) => {
                    if (event.persisted) return;
                    mm.revert();
                    releaseStops();
                },
                { once: true },
            );
        })
        .catch(() => undefined);
}

/* ---------------------------------------------------------------------------------------------
 | Destination list ↔ photographs. Runs for everyone (no animation library): hovering or focusing
 | a stop marks it current and shows its print. The globe (when mounted) listens to the same
 | events on the same links and turns to the place.
 * ------------------------------------------------------------------------------------------- */
function destinationStops(): Cleanup {
    const cleanups: Cleanup[] = [];

    $$<HTMLElement>('[data-xw-story]').forEach((root) => {
        const links = $$<HTMLElement>('[data-globe-link]', root);
        const plates = $$<HTMLElement>('[data-xw-plate]', root);

        links.forEach((link, index) => {
            const activate = (): void => {
                links.forEach((other) => other.classList.toggle('is-active', other === link));
                plates.forEach((plate) => plate.classList.toggle('is-active', plate.dataset.xwPlate === String(index)));
                root.dataset.xwActive = String(index);
            };

            link.addEventListener('mouseenter', activate);
            link.addEventListener('focus', activate);
            cleanups.push(() => {
                link.removeEventListener('mouseenter', activate);
                link.removeEventListener('focus', activate);
            });
        });
    });

    return () => cleanups.forEach((cleanup) => cleanup());
}

/* --- 1. Destination story ---------------------------------------------------------------------- */
function destinationStory(gsap: Gsap, ScrollTrigger: ScrollTriggerStatic): Cleanup {
    const cleanups: Cleanup[] = [];

    $$<HTMLElement>('[data-xw-story]').forEach((root) => {
        const section = root.closest<HTMLElement>('[data-xw-dest]');
        const track = root.parentElement;
        const links = $$<HTMLElement>('[data-globe-link]', root);
        const bar = $<HTMLElement>('[data-xw-story-bar]', root);
        const counter = $<HTMLElement>('[data-xw-story-current]', root);
        if (!section || !track || links.length < 2) return;

        let stickyTop = 0;
        let current = -1;

        /** Centre the block in the space under the header – or drop back to the plain layout when it cannot fit. */
        const measure = (): void => {
            const height = root.offsetHeight;
            const headerBottom = $<HTMLElement>('[data-header]')?.offsetHeight ?? 0;
            const available = window.innerHeight - headerBottom - 24;
            const fits = height <= available;
            section.classList.toggle('is-plain', !fits);
            section.classList.toggle('is-story', fits);
            stickyTop = Math.round(headerBottom + Math.max(8, (available - height) / 2));
            root.style.setProperty('--xw-story-top', `${stickyTop}px`);
        };

        const show = (index: number): void => {
            if (index === current) return;
            current = index;
            // The globe and the photo prints both react to the list's own hover event.
            links[index]?.dispatchEvent(new Event('mouseenter'));
            if (counter) counter.textContent = String(index + 1).padStart(2, '0');
        };

        measure();
        ScrollTrigger.addEventListener('refreshInit', measure);

        const tween = gsap.fromTo(
            bar,
            { scaleX: 0 },
            {
                scaleX: 1,
                ease: 'none',
                scrollTrigger: {
                    trigger: track,
                    start: () => `top ${stickyTop}px`,
                    end: () => `bottom ${stickyTop + root.offsetHeight}px`,
                    scrub: 0.3,
                    invalidateOnRefresh: true,
                    onUpdate: (self) => {
                        if (section.classList.contains('is-plain')) return;
                        show(Math.min(links.length - 1, Math.floor(self.progress * links.length)));
                    },
                },
            },
        );

        // If the globe mounts after a step was chosen (deep link / reload mid-page), point it at that step.
        const observer = new MutationObserver(() => {
            if (!root.classList.contains('is-enhanced')) return;
            observer.disconnect();
            if (current > 0) links[current]?.dispatchEvent(new Event('mouseenter'));
        });
        observer.observe(root, { attributes: true, attributeFilter: ['class'] });

        cleanups.push(() => {
            observer.disconnect();
            ScrollTrigger.removeEventListener('refreshInit', measure);
            tween.scrollTrigger?.kill();
            tween.kill();
            if (bar) gsap.set(bar, { clearProps: 'transform' });
            section.classList.remove('is-story');
            section.classList.remove('is-plain');
            root.style.removeProperty('--xw-story-top');
        });
    });

    // The reserved track height depends on the fit check above.
    ScrollTrigger.refresh();

    return () => cleanups.forEach((cleanup) => cleanup());
}

/* --- 2. Background flood ------------------------------------------------------------------------- */
function flood(ScrollTrigger: ScrollTriggerStatic): Cleanup {
    const sections = $$<HTMLElement>('[data-xw-dest]');
    const clamp = (value: number): number => Math.min(1, Math.max(0, value));

    // One trigger per section: --xw-open rises 0 → 1 while the block arrives and falls back as it leaves.
    const triggers = sections.map((section) =>
        ScrollTrigger.create({
            trigger: section,
            start: 'top bottom',
            end: 'bottom top',
            onUpdate: (self) => {
                const viewport = window.innerHeight;
                const scroll = self.scroll();
                const top = viewport - (scroll - self.start); // section top, relative to the viewport
                const bottom = self.end - scroll; // section bottom, relative to the viewport
                const arriving = clamp((viewport * 0.85 - top) / (viewport * 0.6));
                const leaving = clamp((bottom - viewport * 0.15) / (viewport * 0.6));
                section.style.setProperty('--xw-open', Math.min(arriving, leaving).toFixed(3));
            },
        }),
    );

    return () => {
        triggers.forEach((trigger) => trigger.kill());
        sections.forEach((section) => section.style.removeProperty('--xw-open'));
    };
}

/* --- 3. Trails ------------------------------------------------------------------------------------- */
function trails(gsap: Gsap, ScrollTrigger: ScrollTriggerStatic): Cleanup {
    const cleanups: Cleanup[] = [];

    $$<HTMLElement>('[data-xw-trail]').forEach((trail) => {
        const steps = $$<HTMLElement>('[data-xw-step]', trail);
        if (!steps.length) return;

        trail.classList.add('is-tracking');

        const line = gsap.fromTo(
            trail,
            { '--xw-trail': 0 },
            { '--xw-trail': 1, ease: 'none', scrollTrigger: { trigger: trail, start: 'top 60%', end: 'bottom 60%', scrub: 0.4 } },
        );

        const waypoints = steps.map((step) =>
            ScrollTrigger.create({
                trigger: step,
                start: 'top 60%',
                onEnter: () => step.classList.add('is-reached'),
                onLeaveBack: () => step.classList.remove('is-reached'),
            }),
        );

        cleanups.push(() => {
            line.scrollTrigger?.kill();
            line.kill();
            waypoints.forEach((waypoint) => waypoint.kill());
            steps.forEach((step) => step.classList.remove('is-reached'));
            trail.classList.remove('is-tracking');
            trail.style.removeProperty('--xw-trail');
        });
    });

    return () => cleanups.forEach((cleanup) => cleanup());
}

/* --- 4. Pointer label -------------------------------------------------------------------------------- */
function pointerLabel(gsap: Gsap): Cleanup {
    const targets = '[data-xw-cursor], .gallery__item';
    if (!document.querySelector(targets)) return () => undefined;

    const label = document.createElement('div');
    label.className = 'xw-cursor';
    label.setAttribute('aria-hidden', 'true');
    document.body.append(label);

    const moveX = gsap.quickTo(label, 'x', { duration: 0.35, ease: 'power3.out' });
    const moveY = gsap.quickTo(label, 'y', { duration: 0.35, ease: 'power3.out' });

    const onMove = (event: PointerEvent): void => {
        moveX(event.clientX);
        moveY(event.clientY);
    };

    const onOver = (event: PointerEvent): void => {
        const target = event.pointerType === 'mouse' ? (event.target as Element | null)?.closest<HTMLElement>(targets) : null;
        if (target) label.textContent = target.dataset.xwCursor || 'View';
        label.classList.toggle('is-on', Boolean(target));
    };

    const hide = (): void => label.classList.remove('is-on');

    document.addEventListener('pointermove', onMove, { passive: true });
    document.addEventListener('pointerover', onOver, { passive: true });
    document.addEventListener('pointerdown', hide, { passive: true });
    window.addEventListener('scroll', hide, { passive: true });

    return () => {
        document.removeEventListener('pointermove', onMove);
        document.removeEventListener('pointerover', onOver);
        document.removeEventListener('pointerdown', hide);
        window.removeEventListener('scroll', hide);
        label.remove();
    };
}
