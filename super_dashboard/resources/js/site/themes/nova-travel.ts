/**
 * Nova Travel — theme behaviour on top of the shared site script.
 *
 * Functional (runs for everyone, no animation library):
 *   - filter panel: pill groups and selects apply immediately; the result list dims while the next page loads
 *   - search bar: marks fields that hold a choice so they stay highlighted
 *
 * Decorative (only when motion is allowed and a fine pointer is present; loaded lazily with GSAP's
 * matchMedia so everything is reverted on breakpoint / preference changes):
 *   - a soft glow that follows the pointer across package and service cards (paint only, no layout)
 */
import { $, $$, prefersReducedMotion } from '../util';

function initFilters(): void {
    const form = $<HTMLFormElement>('form[data-nv-filters]');
    const results = $<HTMLElement>('[data-nv-results]');

    const markPending = (): void => results?.classList.add('is-pending');

    if (form) {
        // Pills and selects are deliberate, single-step choices: apply them straight away.
        // Free-text and price inputs wait for the submit button / Enter.
        form.addEventListener('change', (event) => {
            const target = event.target as HTMLElement;
            if (target instanceof HTMLSelectElement || (target instanceof HTMLInputElement && target.type === 'radio')) {
                form.requestSubmit();
            }
        });
        form.addEventListener('submit', markPending);
    }

    $$<HTMLFormElement>('form[data-auto-submit]').forEach((sort) => sort.addEventListener('submit', markPending));

    // Coming back through the bfcache must not leave the list dimmed.
    window.addEventListener('pageshow', () => results?.classList.remove('is-pending'));
}

function initSearchBars(): void {
    $$<HTMLFormElement>('form[data-nv-search]').forEach((form) => {
        const sync = (): void => {
            $$<HTMLElement>('.nv-search__field', form).forEach((field) => {
                const control = field.querySelector<HTMLSelectElement | HTMLInputElement>('.nv-search__control');
                field.classList.toggle('is-filled', Boolean(control?.value));
            });
        };

        form.addEventListener('change', sync);
        form.addEventListener('input', sync);
        window.addEventListener('pageshow', sync);
        sync();
    });
}

function initCardGlow(): void {
    if (prefersReducedMotion()) return;

    import('../motion')
        .then(({ gsap }) => {
            const mm = gsap.matchMedia();

            mm.add('(hover: hover) and (pointer: fine) and (prefers-reduced-motion: no-preference)', () => {
                const cards = $$<HTMLElement>('.pkg-card, .feature--card');
                const cleanups: Array<() => void> = [];

                cards.forEach((card) => {
                    let frame = 0;
                    let x = 0;
                    let y = 0;

                    const paint = (): void => {
                        frame = 0;
                        const rect = card.getBoundingClientRect();
                        card.style.setProperty('--mx', `${x - rect.left}px`);
                        card.style.setProperty('--my', `${y - rect.top}px`);
                    };

                    const onMove = (event: PointerEvent): void => {
                        x = event.clientX;
                        y = event.clientY;
                        if (!frame) frame = requestAnimationFrame(paint);
                    };

                    card.addEventListener('pointermove', onMove, { passive: true });

                    cleanups.push(() => {
                        card.removeEventListener('pointermove', onMove);
                        if (frame) cancelAnimationFrame(frame);
                        card.style.removeProperty('--mx');
                        card.style.removeProperty('--my');
                    });
                });

                return () => cleanups.forEach((cleanup) => cleanup());
            });

            window.addEventListener('pagehide', (event) => { if (!event.persisted) mm.revert(); }, { once: true });
        })
        .catch(() => undefined);
}

export default function novaTravel(): void {
    initFilters();
    initSearchBars();
    initCardGlow();
}
