'use client';

import { useEffect } from 'react';

/**
 * Re-implements the original theme's fixed-header behaviour (trx_addons
 * "delay fixed" rows) without jQuery:
 *  - a row becomes fixed once the page has scrolled past its natural
 *    position plus max(300px, 75% of the viewport height);
 *  - while fixed, scrolling down by more than 50px beyond 1.5× the
 *    viewport height hides it, and scrolling up by 50px shows it again.
 * State is exposed as data attributes on <html> and styled in CSS.
 */
export function HeaderController() {
  useEffect(() => {
    const root = document.documentElement;
    let lastOffset = -1;
    let hidden = false;
    let frame = 0;

    const markerTop = () => (window.innerWidth >= 1280 ? 112 : 0);

    const update = () => {
      frame = 0;
      const y = window.scrollY;
      const vh = window.innerHeight;
      const delay = Math.max(300, (vh / 4) * 3);
      const fixed = y > markerTop() + delay;

      if (lastOffset >= 0) {
        if (y > lastOffset + 50) {
          if (y > vh * 1.5) hidden = true;
          lastOffset = y;
        } else if (y < lastOffset - 50) {
          hidden = false;
          lastOffset = y;
        }
      } else {
        lastOffset = y;
      }

      root.dataset.headerFixed = fixed ? 'true' : 'false';
      root.dataset.headerHidden = fixed && hidden ? 'true' : 'false';
      root.dataset.scrolled = y > 100 ? 'true' : 'false';
    };

    const onScroll = () => {
      if (!frame) frame = window.requestAnimationFrame(update);
    };

    update();
    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll);
    return () => {
      window.removeEventListener('scroll', onScroll);
      window.removeEventListener('resize', onScroll);
      if (frame) window.cancelAnimationFrame(frame);
    };
  }, []);

  return null;
}
