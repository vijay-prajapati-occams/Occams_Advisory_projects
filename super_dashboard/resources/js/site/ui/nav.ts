import { $, $$, animators, trapFocus } from '../util';

/** Sticky header: gains a shadow once scrolled and tucks away while scrolling down. */
export function initHeader(): void {
    const header = $('[data-header]');
    if (!header) return;

    let lastY = window.scrollY;
    let ticking = false;

    const update = (): void => {
        const y = window.scrollY;
        header.classList.toggle('is-scrolled', y > 24);
        // Hide only after the hero fold and only when moving down decisively.
        header.classList.toggle('is-hidden', y > 480 && y > lastY + 4 && !document.body.classList.contains('is-locked'));
        if (y < lastY - 4) header.classList.remove('is-hidden');
        lastY = y;
        ticking = false;
    };

    window.addEventListener(
        'scroll',
        () => {
            if (!ticking) {
                ticking = true;
                requestAnimationFrame(update);
            }
        },
        { passive: true },
    );

    // Keyboard users must never lose the header while tabbing through it.
    header.addEventListener('focusin', () => header.classList.remove('is-hidden'));
    update();
}

/**
 * Mobile navigation. The panel also opens without JS via :target; here it becomes a proper
 * modal menu: focus is trapped, Escape closes, page scroll is locked, focus returns to the toggle.
 */
export function initMobileNav(): void {
    const panel = $('[data-nav-panel]');
    const toggles = $$<HTMLElement>('[data-nav-toggle]');
    if (!panel || !toggles.length) return;

    let release: (() => void) | null = null;
    let opener: HTMLElement | null = null;

    const setExpanded = (expanded: boolean): void => {
        toggles.forEach((toggle) => {
            toggle.setAttribute('aria-expanded', String(expanded));
            toggle.setAttribute('aria-label', expanded ? 'Close menu' : 'Open menu');
        });
    };

    const open = (source: HTMLElement): void => {
        opener = source;
        panel.classList.add('is-open');
        panel.setAttribute('role', 'dialog');
        panel.setAttribute('aria-modal', 'true');
        document.body.classList.add('is-locked');
        setExpanded(true);
        release = trapFocus(panel);
        animators.navOpen?.(panel);
        $<HTMLElement>('[data-nav-close]', panel)?.focus();
    };

    const close = (): void => {
        if (!panel.classList.contains('is-open')) return;

        const finish = (): void => {
            panel.classList.remove('is-open');
            document.body.classList.remove('is-locked');
            release?.();
            release = null;
            opener?.focus();
        };

        setExpanded(false);
        animators.navClose ? animators.navClose(panel, finish) : finish();
    };

    toggles.forEach((toggle) => {
        toggle.addEventListener('click', (event) => {
            event.preventDefault();
            panel.classList.contains('is-open') ? close() : open(toggle);
        });
        toggle.addEventListener('keydown', (event) => {
            if (event.key === ' ') {
                event.preventDefault();
                toggle.click();
            }
        });
    });

    $$<HTMLElement>('[data-nav-close]', panel).forEach((button) =>
        button.addEventListener('click', (event) => {
            event.preventDefault();
            close();
        }),
    );

    panel.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') close();
    });

    // Following a link closes the menu (matters for same-page anchors and bfcache restores).
    $$<HTMLAnchorElement>('a[href]:not([data-nav-close])', panel).forEach((link) => link.addEventListener('click', () => close()));

    window.matchMedia('(min-width: 960px)').addEventListener('change', (query) => query.matches && close());
}
