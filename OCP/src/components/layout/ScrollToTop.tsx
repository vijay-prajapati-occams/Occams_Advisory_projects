'use client';

import { Glyph } from '@/components/ui/Glyph';

/** Fixed "back to top" button; visibility is driven by html[data-scrolled] (set in HeaderController). */
export function ScrollToTop() {
  return (
    <a
      href="#top"
      className="oc-scroll-top fixed right-[34px] bottom-[-4em] z-[100001] flex h-[43px] w-[43px] items-center justify-center bg-scroll-top text-white opacity-0 transition-[bottom,opacity,background-color] duration-300 ease-in-out hover:bg-navy"
      aria-label="Scroll to top"
      onClick={(e) => {
        e.preventDefault();
        const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' });
        document.getElementById('top')?.focus({ preventScroll: true });
      }}
    >
      <Glyph name="up" size={11} className="h-[16px] w-auto" />
    </a>
  );
}
