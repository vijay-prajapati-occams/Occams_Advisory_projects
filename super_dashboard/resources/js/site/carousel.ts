/**
 * Carousels. The markup is a native horizontal scroll-snap list, which is already usable by
 * touch, trackpad and keyboard. Swiper is layered on top for buttons, dragging and a11y messages.
 */
import Swiper from 'swiper';
import { A11y, Keyboard, Navigation } from 'swiper/modules';
import 'swiper/css';
import { $, $$ } from './util';

export function initCarousels(): void {
    $$<HTMLElement>('[data-carousel]').forEach((el) => {
        const name = el.dataset.carousel;
        const nav = $<HTMLElement>(`[data-carousel-nav="${name}"]`);
        const slides = Array.from(el.children) as HTMLElement[];
        if (slides.length < 2) return;

        // Restructure into Swiper's wrapper/slide layout.
        const wrapper = document.createElement('div');
        wrapper.className = 'swiper-wrapper';
        slides.forEach((slide) => {
            slide.classList.add('swiper-slide');
            wrapper.append(slide);
        });
        el.classList.add('swiper');
        el.append(wrapper);

        if (nav) nav.hidden = false;

        new Swiper(el, {
            modules: [Navigation, Keyboard, A11y],
            slidesPerView: 1.15,
            spaceBetween: 16,
            grabCursor: true,
            watchOverflow: true,
            keyboard: { enabled: true, onlyInViewport: true },
            navigation: nav
                ? { prevEl: nav.querySelector<HTMLElement>('[data-carousel-prev]'), nextEl: nav.querySelector<HTMLElement>('[data-carousel-next]') }
                : false,
            a11y: { enabled: true },
            breakpoints: {
                640: { slidesPerView: 2.1, spaceBetween: 20 },
                1040: { slidesPerView: 3, spaceBetween: 28 },
            },
        });
    });
}
