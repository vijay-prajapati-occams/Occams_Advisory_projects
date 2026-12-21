import { Glyph } from './Glyph';

/** Theme "list_success" bullet list with the navy check glyph. */
export function CheckList({ items, className = '' }: { items: string[]; className?: string }) {
  return (
    <ul className={`pl-[30px] ${className}`}>
      {items.map((item) => (
        <li
          key={item}
          className="relative mb-[5px] text-[16px] leading-[26.352px] text-ink last:mb-0 md:leading-[27.999px] xl:mb-[10px]"
        >
          <Glyph name="check" size={11} className="absolute top-[7.6px] left-[-30px] text-navy md:top-[8.4px]" />
          {item}
        </li>
      ))}
    </ul>
  );
}
