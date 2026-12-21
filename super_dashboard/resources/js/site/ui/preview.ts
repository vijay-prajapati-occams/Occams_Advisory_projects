/**
 * Live-preview bridge for the dashboard (wizard, branding manager, page builder).
 * Only active when the page is rendered in preview mode inside a same-origin iframe:
 * the parent posts colour tokens and the preview updates instantly without a reload.
 */
const TOKEN_KEYS = ['primary', 'secondary', 'accent', 'header', 'footer', 'button', 'text', 'background'];
const ON_KEYS = ['primary', 'secondary', 'accent', 'header', 'footer', 'button'];

function luminance(hex: string): number {
    const channel = (i: number): number => {
        const c = parseInt(hex.slice(i, i + 2), 16) / 255;
        return c <= 0.03928 ? c / 12.92 : ((c + 0.055) / 1.055) ** 2.4;
    };
    return 0.2126 * channel(1) + 0.7152 * channel(3) + 0.0722 * channel(5);
}

export function initPreviewBridge(): void {
    if (document.body.dataset.preview !== 'true' || window.parent === window) return;

    window.addEventListener('message', (event) => {
        if (event.origin !== window.location.origin) return; // same-origin dashboard only

        const data = event.data as { type?: string; tokens?: Record<string, string> };
        if (data?.type !== 'taf:tokens' || !data.tokens) return;

        const root = document.documentElement.style;

        TOKEN_KEYS.forEach((key) => {
            const value = data.tokens![key];
            if (typeof value !== 'string' || !/^#[0-9a-f]{6}$/i.test(value)) return;

            root.setProperty(`--c-${key}`, value);
            root.setProperty(`--c-${key}-rgb`, [1, 3, 5].map((i) => parseInt(value.slice(i, i + 2), 16)).join(' '));

            if (ON_KEYS.includes(key)) {
                root.setProperty(`--c-on-${key}`, luminance(value) > 0.45 ? '#14181f' : '#ffffff');
            }
        });
    });

    // Tell the dashboard the preview is ready and report navigation inside it.
    window.parent.postMessage({ type: 'taf:preview-ready', path: window.location.pathname }, window.location.origin);
}
