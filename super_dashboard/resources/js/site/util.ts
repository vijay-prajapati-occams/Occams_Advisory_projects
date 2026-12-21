export function $<T extends Element = HTMLElement>(selector: string, root: ParentNode = document): T | null {
    return root.querySelector<T>(selector);
}

export function $$<T extends Element = HTMLElement>(selector: string, root: ParentNode = document): T[] {
    return Array.from(root.querySelectorAll<T>(selector));
}

export function prefersReducedMotion(): boolean {
    return window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}

/** True on devices where heavy WebGL scenes are likely to hurt more than help. */
export function isConstrainedDevice(): boolean {
    const nav = navigator as Navigator & { deviceMemory?: number; connection?: { saveData?: boolean; effectiveType?: string } };

    return (
        nav.connection?.saveData === true ||
        /(^|-)2g$/.test(nav.connection?.effectiveType ?? '') ||
        (nav.deviceMemory !== undefined && nav.deviceMemory < 4) ||
        (navigator.hardwareConcurrency !== undefined && navigator.hardwareConcurrency < 4)
    );
}

export function supportsWebGL(): boolean {
    try {
        const canvas = document.createElement('canvas');
        return !!(window.WebGLRenderingContext && (canvas.getContext('webgl2') || canvas.getContext('webgl')));
    } catch {
        return false;
    }
}

const FOCUSABLE = 'a[href], button:not([disabled]), input:not([disabled]):not([type="hidden"]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])';

export function focusableIn(root: HTMLElement): HTMLElement[] {
    return $$<HTMLElement>(FOCUSABLE, root).filter((el) => el.offsetParent !== null || el === document.activeElement);
}

/** Keeps Tab / Shift+Tab inside `root`. Returns a function that removes the trap. */
export function trapFocus(root: HTMLElement): () => void {
    const onKeydown = (event: KeyboardEvent): void => {
        if (event.key !== 'Tab') return;

        const items = focusableIn(root);
        if (!items.length) return;

        const first = items[0];
        const last = items[items.length - 1];

        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first.focus();
        }
    };

    root.addEventListener('keydown', onKeydown);

    return () => root.removeEventListener('keydown', onKeydown);
}

/** Lightweight pub/sub so the optional motion layer can hook into UI state changes. */
type Handler = (detail: any) => void;
const handlers = new Map<string, Set<Handler>>();

export function on(event: string, handler: Handler): () => void {
    if (!handlers.has(event)) handlers.set(event, new Set());
    handlers.get(event)!.add(handler);

    return () => handlers.get(event)?.delete(handler);
}

export function emit(event: string, detail?: unknown): void {
    handlers.get(event)?.forEach((handler) => handler(detail));
}

/** Animators registered by motion.ts. UI modules call them when present and fall back to instant changes. */
export const animators: {
    navOpen?: (panel: HTMLElement) => void;
    navClose?: (panel: HTMLElement, done: () => void) => void;
    modalOpen?: (dialog: HTMLDialogElement) => void;
    modalClose?: (dialog: HTMLDialogElement, done: () => void) => void;
    accordionOpen?: (panel: HTMLElement) => void;
    accordionClose?: (panel: HTMLElement, done: () => void) => void;
    heroSlide?: (incoming: HTMLElement, outgoing: HTMLElement | null) => void;
} = {};
