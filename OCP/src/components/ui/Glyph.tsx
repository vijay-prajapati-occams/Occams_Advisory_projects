import { glyphs, type GlyphName } from '@/content/icons';

type GlyphProps = {
  name: GlyphName;
  /** Equivalent of the icon font's font-size in px (the glyph em box height). */
  size: number;
  className?: string;
  title?: string;
};

/**
 * Renders a glyph from the original site's icon font as an inline SVG.
 * The em box (ascent 850 / descent 150) is preserved so the glyph sits
 * exactly where the font glyph sat.
 */
export function Glyph({ name, size, className, title }: GlyphProps) {
  const g = glyphs[name];
  const width = (g.advance / 1000) * size;
  return (
    <svg
      viewBox={`0 -850 ${g.advance} 1000`}
      width={width}
      height={size}
      className={className}
      fill="currentColor"
      aria-hidden={title ? undefined : true}
      role={title ? 'img' : undefined}
      focusable="false"
    >
      {title ? <title>{title}</title> : null}
      <path d={g.d} transform="scale(1,-1)" />
    </svg>
  );
}
