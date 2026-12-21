'use client';

import { useEffect, useState } from 'react';

const SLIDES = [
  'Trusted Advisors to Middle Market and SMBs',
  'Bespoke solutions for our clients',
  'Confidantes to Business Owners and Leaders',
];

/*
 * Timeline measured on the original Slider Revolution carousel:
 * each slide dwells 2.0s after arriving, then the track moves for 1.5s
 * (ease-out). Caption text fades in ~150ms after arrival; the first
 * slide's caption fades out 1.4s after arrival, the others travel with
 * their slide and fade out when the next slide arrives.
 */
const DWELL = 2000;
const MOVE = 1500;

export function HeroCarousel() {
  const [index, setIndex] = useState(0);
  const [visible, setVisible] = useState<number[]>([0]);

  useEffect(() => {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      // No sliding or fading (CSS disables the transitions); captions simply change.
      let i = 0;
      const id = window.setInterval(() => {
        i = (i + 1) % SLIDES.length;
        setIndex(i);
        setVisible([i]);
      }, DWELL + MOVE);
      return () => window.clearInterval(id);
    }

    const timers: number[] = [];
    const at = (ms: number, fn: () => void) => timers.push(window.setTimeout(fn, ms));
    let cancelled = false;

    const run = (start: number) => {
      if (cancelled) return;
      // start = arrival time of slide 0 (relative to now)
      at(start + 150, () => setVisible([0]));
      at(start + 1400, () => setVisible([]));
      at(start + DWELL, () => setIndex(1));
      at(start + DWELL + MOVE + 150, () => setVisible([1]));
      at(start + 2 * DWELL + MOVE, () => setIndex(2));
      at(start + 2 * (DWELL + MOVE) + 150, () => setVisible([2]));
      at(start + 3 * DWELL + 2 * MOVE, () => setIndex(0));
      at(start + 3 * (DWELL + MOVE), () => {
        timers.length = 0;
        run(0);
      });
    };
    // First slide is already showing at load.
    at(1400, () => setVisible([]));
    at(DWELL, () => setIndex(1));
    at(DWELL + MOVE + 150, () => setVisible([1]));
    at(2 * DWELL + MOVE, () => setIndex(2));
    at(2 * (DWELL + MOVE) + 150, () => setVisible([2]));
    at(3 * DWELL + 2 * MOVE, () => setIndex(0));
    at(3 * (DWELL + MOVE), () => run(0));

    return () => {
      cancelled = true;
      timers.forEach((t) => window.clearTimeout(t));
    };
  }, []);

  return (
    <div className="oc-hero-carousel relative w-full overflow-hidden" aria-roledescription="carousel" aria-label="Highlights">
      <div
        className="flex h-full transition-transform duration-[1500ms] ease-[cubic-bezier(0.25,0.46,0.45,0.94)] motion-reduce:transition-none"
        style={{
          width: `${SLIDES.length * 100}%`,
          transform: `translateX(-${(index * 100) / SLIDES.length}%)`,
        }}
      >
        {SLIDES.map((text, i) => (
          <div
            key={text}
            className="relative flex h-full items-center justify-center"
            style={{ width: `${100 / SLIDES.length}%` }}
            role="group"
            aria-roledescription="slide"
            aria-label={`${i + 1} of ${SLIDES.length}`}
            aria-hidden={i !== index}
          >
            <p
              className="oc-hero-caption font-roboto font-medium text-white transition-opacity duration-300 ease-in-out motion-reduce:transition-none"
              style={{ opacity: visible.includes(i) ? 1 : 0 }}
            >
              {text}
            </p>
          </div>
        ))}
      </div>
    </div>
  );
}
