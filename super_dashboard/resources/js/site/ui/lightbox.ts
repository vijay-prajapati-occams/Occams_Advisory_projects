import { $$ } from '../util';

interface Slide {
    src: string;
    caption: string;
    alt: string;
}

/**
 * Image lightbox on a native <dialog>: arrow keys, Escape, swipe and focus return.
 * Created lazily on first use so pages without a gallery pay nothing.
 */
export function initLightbox(): void {
    const groups = $$<HTMLElement>('[data-lightbox-group]');
    if (!groups.length || typeof HTMLDialogElement === 'undefined') return;

    let dialog: HTMLDialogElement | null = null;
    let image: HTMLImageElement;
    let caption: HTMLElement;
    let slides: Slide[] = [];
    let index = 0;
    let opener: HTMLElement | null = null;

    const icon = (path: string): string =>
        `<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${path}</svg>`;

    const build = (): HTMLDialogElement => {
        const el = document.createElement('dialog');
        el.className = 'lightbox';
        el.setAttribute('aria-label', 'Image viewer');
        el.innerHTML = `
            <div class="lightbox__stage"><img class="lightbox__img" alt=""></div>
            <p class="lightbox__caption" aria-live="polite"></p>
            <button class="lightbox__btn lightbox__btn--close" type="button" aria-label="Close image viewer">${icon('<path d="M18 6 6 18"/><path d="m6 6 12 12"/>')}</button>
            <button class="lightbox__btn lightbox__btn--prev" type="button" aria-label="Previous image">${icon('<path d="m12 19-7-7 7-7"/><path d="M19 12H5"/>')}</button>
            <button class="lightbox__btn lightbox__btn--next" type="button" aria-label="Next image">${icon('<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>')}</button>`;
        document.body.appendChild(el);

        image = el.querySelector('.lightbox__img')!;
        caption = el.querySelector('.lightbox__caption')!;

        el.querySelector('.lightbox__btn--close')!.addEventListener('click', () => el.close());
        el.querySelector('.lightbox__btn--prev')!.addEventListener('click', () => show(index - 1));
        el.querySelector('.lightbox__btn--next')!.addEventListener('click', () => show(index + 1));

        el.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowLeft') show(index - 1);
            if (event.key === 'ArrowRight') show(index + 1);
        });

        el.addEventListener('click', (event) => {
            if ((event.target as HTMLElement).classList.contains('lightbox__stage')) el.close();
        });

        let startX = 0;
        el.addEventListener('touchstart', (event) => (startX = event.touches[0].clientX), { passive: true });
        el.addEventListener('touchend', (event) => {
            const delta = event.changedTouches[0].clientX - startX;
            if (Math.abs(delta) > 50) show(index + (delta < 0 ? 1 : -1));
        });

        el.addEventListener('close', () => {
            document.body.classList.remove('is-locked');
            opener?.focus();
        });

        return el;
    };

    const show = (next: number): void => {
        index = (next + slides.length) % slides.length;
        const slide = slides[index];
        image.src = slide.src;
        image.alt = slide.alt;
        caption.textContent = slide.caption ? `${slide.caption} (${index + 1} / ${slides.length})` : `${index + 1} / ${slides.length}`;
    };

    groups.forEach((group) => {
        const items = $$<HTMLElement>('[data-lightbox]', group);

        items.forEach((item, i) => {
            item.addEventListener('click', (event) => {
                event.preventDefault();
                dialog ??= build();
                opener = item;
                slides = items.map((el) => ({
                    src: el.dataset.lightbox ?? '',
                    caption: el.dataset.caption ?? '',
                    alt: el.querySelector('img')?.alt ?? '',
                }));
                const single = slides.length < 2;
                dialog.querySelectorAll<HTMLElement>('.lightbox__btn--prev, .lightbox__btn--next').forEach((b) => (b.hidden = single));
                show(i);
                dialog.showModal();
                document.body.classList.add('is-locked');
            });
        });
    });
}
