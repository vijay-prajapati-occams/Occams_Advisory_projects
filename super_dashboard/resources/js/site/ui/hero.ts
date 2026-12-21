import { $, $$, animators, prefersReducedMotion } from '../util';

/**
 * Hero slideshow. Slides cross-fade with CSS; when the motion layer is present it also
 * choreographs the incoming text. Follows the WAI-ARIA carousel pattern:
 * autoplay pauses on hover, on focus, when the tab is hidden, and can be stopped with a button.
 * With reduced motion, autoplay never starts.
 */
export function initHeroSliders(): void {
    $$<HTMLElement>('[data-hero-slider]').forEach((hero) => {
        const slides = $$<HTMLElement>('[data-hero-slide]', hero);
        const controls = $<HTMLElement>('[data-hero-controls]', hero);
        if (slides.length < 2 || !controls) return;

        const dots = $$<HTMLButtonElement>('[data-hero-dot]', hero);
        const pauseButton = $<HTMLButtonElement>('[data-hero-pause]', hero);
        const interval = Math.max(3, Number(hero.dataset.interval) || 6) * 1000;

        let index = 0;
        let timer: number | undefined;
        let userPaused = prefersReducedMotion() || hero.dataset.autoplay !== 'true';
        let hovering = false;

        controls.hidden = false;

        const go = (next: number): void => {
            const target = (next + slides.length) % slides.length;
            if (target === index) return;

            const outgoing = slides[index];
            const incoming = slides[target];

            outgoing.classList.remove('is-active');
            outgoing.setAttribute('aria-hidden', 'true');
            $$<HTMLElement>('a, button', outgoing).forEach((el) => el.setAttribute('tabindex', '-1'));

            incoming.classList.add('is-active');
            incoming.removeAttribute('aria-hidden');
            $$<HTMLElement>('a, button', incoming).forEach((el) => el.removeAttribute('tabindex'));

            dots.forEach((dot, i) => (i === target ? dot.setAttribute('aria-current', 'true') : dot.removeAttribute('aria-current')));

            animators.heroSlide?.(incoming, outgoing);
            index = target;
        };

        const stop = (): void => {
            window.clearInterval(timer);
            timer = undefined;
        };

        const start = (): void => {
            stop();
            if (userPaused || hovering || document.hidden) return;
            timer = window.setInterval(() => go(index + 1), interval);
        };

        const syncPauseButton = (): void => {
            if (!pauseButton) return;
            pauseButton.setAttribute('aria-pressed', String(userPaused));
            pauseButton.setAttribute('aria-label', userPaused ? 'Play slideshow' : 'Pause slideshow');
            pauseButton.innerHTML = userPaused
                ? '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>'
                : '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M7 5h3v14H7zM14 5h3v14h-3z"/></svg>';
        };

        $<HTMLElement>('[data-hero-prev]', hero)?.addEventListener('click', () => { go(index - 1); start(); });
        $<HTMLElement>('[data-hero-next]', hero)?.addEventListener('click', () => { go(index + 1); start(); });
        dots.forEach((dot, i) => dot.addEventListener('click', () => { go(i); start(); }));

        pauseButton?.addEventListener('click', () => {
            userPaused = !userPaused;
            syncPauseButton();
            start();
        });

        hero.addEventListener('mouseenter', () => { hovering = true; stop(); });
        hero.addEventListener('mouseleave', () => { hovering = false; start(); });
        hero.addEventListener('focusin', stop);
        hero.addEventListener('focusout', start);
        document.addEventListener('visibilitychange', start);

        // Swipe.
        let startX = 0;
        hero.addEventListener('touchstart', (event) => (startX = event.touches[0].clientX), { passive: true });
        hero.addEventListener('touchend', (event) => {
            const delta = event.changedTouches[0].clientX - startX;
            if (Math.abs(delta) > 60) { go(index + (delta < 0 ? 1 : -1)); start(); }
        });

        syncPauseButton();
        start();
    });
}

/**
 * Decorative hero video: loaded only after the page is idle, never on reduced motion,
 * save-data or small screens (the poster image stays), and always pausable.
 */
export function initHeroVideos(): void {
    $$<HTMLVideoElement>('video[data-hero-video]').forEach((video) => {
        const nav = navigator as Navigator & { connection?: { saveData?: boolean } };
        const controls = video.closest('.hero')?.querySelector<HTMLElement>('[data-hero-video-controls]');
        const toggle = controls?.querySelector<HTMLButtonElement>('[data-hero-video-toggle]');

        if (prefersReducedMotion() || nav.connection?.saveData || window.innerWidth < 720 || !video.dataset.src) {
            video.remove();
            return;
        }

        const load = (): void => {
            video.src = video.dataset.src!;
            video.play().then(() => controls && (controls.hidden = false)).catch(() => video.remove());
        };

        'requestIdleCallback' in window ? requestIdleCallback(load, { timeout: 2500 }) : setTimeout(load, 1200);

        toggle?.addEventListener('click', () => {
            const paused = !video.paused;
            paused ? video.pause() : void video.play();
            toggle.setAttribute('aria-pressed', String(paused));
            toggle.setAttribute('aria-label', paused ? 'Play background video' : 'Pause background video');
        });
    });
}
