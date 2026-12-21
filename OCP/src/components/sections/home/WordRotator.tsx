'use client';

import { useEffect, useState } from 'react';

const WORDS = ['loyalty.', 'integrity.', 'excellence.'];

/** Cycles the closing word of the homepage statement every 1.5s, as on the original. */
export function WordRotator() {
  const [index, setIndex] = useState(0);
  useEffect(() => {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    const id = window.setInterval(() => setIndex((i) => (i + 1) % WORDS.length), 1500);
    return () => window.clearInterval(id);
  }, []);
  return (
    <u>
      <span className="oc-word" aria-live="off">{WORDS[index]}</span>
    </u>
  );
}
