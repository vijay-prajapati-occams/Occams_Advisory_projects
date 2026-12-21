/**
 * Decides IF and WHEN the Three.js globe is loaded.
 *
 * The destination list rendered by the server is the real content; the globe is an optional
 * visual layer on top of it. three.js is fetched only when a globe is about to scroll into view,
 * and never for reduced-motion visitors, save-data / low-memory devices or browsers without WebGL.
 */
import { $$, isConstrainedDevice, prefersReducedMotion, supportsWebGL } from './util';

export function observeGlobes(): void {
    const globes = $$<HTMLElement>('[data-globe]');
    if (!globes.length) return;

    if (prefersReducedMotion() || isConstrainedDevice() || !supportsWebGL() || !('IntersectionObserver' in window)) {
        globes.forEach((globe) => globe.classList.add('is-static'));
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                observer.unobserve(entry.target);
                import('./globe')
                    .then((m) => m.mountGlobe(entry.target as HTMLElement))
                    .catch(() => entry.target.classList.add('is-static'));
            });
        },
        { rootMargin: '300px 0px' },
    );

    globes.forEach((globe) => observer.observe(globe));
}
