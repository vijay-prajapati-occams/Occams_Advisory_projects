import { $, $$, animators } from '../util';

/**
 * Native <details> accordions. Without the motion layer they behave exactly as the browser
 * provides; with it, opening and closing is animated. Keyboard and screen-reader behaviour
 * always comes from the native element.
 */
export function initAccordions(): void {
    $$<HTMLElement>('[data-accordion]').forEach((group) => {
        $$<HTMLDetailsElement>('details', group).forEach((item) => {
            const summary = $<HTMLElement>('summary', item);
            const panel = $<HTMLElement>('[data-accordion-panel]', item);
            if (!summary || !panel) return;

            summary.addEventListener('click', (event) => {
                // No animator registered (reduced motion, or motion chunk still loading): native toggle.
                if (!animators.accordionOpen || !animators.accordionClose) return;

                event.preventDefault();

                if (item.open) {
                    animators.accordionClose(panel, () => (item.open = false));
                } else {
                    item.open = true;
                    animators.accordionOpen(panel);
                }
            });
        });
    });
}
