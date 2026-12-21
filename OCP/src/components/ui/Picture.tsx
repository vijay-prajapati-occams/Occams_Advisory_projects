import type { ImgHTMLAttributes } from 'react';

type PictureProps = ImgHTMLAttributes<HTMLImageElement> & { src: string; alt: string };

const toWebp = (s: string) => s.replace(/\.jpe?g(\s|$)/g, '.webp$1');

/**
 * Original JPEG with a same-dimension WebP alternative (generated from the
 * original, no re-cropping). The <picture> element is display: contents so
 * the <img> keeps its own layout classes.
 */
export function Picture({ src, srcSet, sizes, alt, ...img }: PictureProps) {
  return (
    <picture className="contents">
      <source type="image/webp" srcSet={srcSet ? toWebp(srcSet) : toWebp(src)} sizes={sizes} />
      <img src={src} srcSet={srcSet} sizes={sizes} alt={alt} decoding="async" {...img} />
    </picture>
  );
}
