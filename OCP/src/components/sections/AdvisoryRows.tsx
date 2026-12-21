import type { ReactNode } from 'react';
import { CheckList } from '@/components/ui/CheckList';
import { ServiceIcon } from '@/components/ui/ServiceIcon';

/**
 * Two-column "text + icon cards" rows used on the Debt Capital Advisory and
 * SMB M&A pages. Column proportions and inner paddings reproduce the original
 * Elementor sections, so widths track the container at every breakpoint.
 */

export type AdvisoryRow = {
  title: string;
  subtitle: string;
  items: string[];
  cards: [string, string, string, string];
  /** Order of the columns from 768px up (mobile always stacks text first). */
  order: 'text-cards' | 'cards-text';
  /** Tailwind classes for the grid template / column paddings of this row. */
  grid: string;
  textCol: string;
  cardsCol: string;
  /** Vertical gap between the two card rows. */
  cardRowGap: string;
  /** Top offset of the heading inside the text column. */
  textTop: string;
  /** Padding around the subtitle (varies per row on the original). */
  subtitleSpacing?: string;
  /** Override for the heading line-heights (one block on the original uses a different widget). */
  headingLeading?: string;
  /** Gap between heading and divider line when it differs from the default 25px. */
  dividerTop?: string;
  /** The original has an empty paragraph line before this list. */
  listLead?: boolean;
  /** List rendered in a half-width column (Debt Arranging only). */
  narrowList?: boolean;
  /** Extra content after the list (e.g. the "$20B+ capital raised" stat). */
  after?: ReactNode;
  /** Spacing classes applied above the row. */
  spacing: string;
};

function IconCard({ name }: { name: string }) {
  return (
    <div className="oc-icon-card flex flex-col items-center bg-white px-[33px] pt-[3.2rem] pb-[1.2rem] text-center">
      <div className="h-[59.2px] w-[60.8px] md:h-[62.9px] md:w-[64.6px]">
        <ServiceIcon name={name} className="oc-icon-card-svg h-[60.8px] w-[60.8px] md:h-[64.6px] md:w-[64.6px]" />
      </div>
      <h4 className="oc-icon-card-title mt-[15.8px] w-full text-[21.328px] leading-[25.594px] font-bold text-ink [overflow-wrap:break-word] md:mt-[26.1px] md:text-[22.661px] md:leading-[27.193px]">
        <span>{name} </span>
      </h4>
    </div>
  );
}

function CardsGrid({ row }: { row: AdvisoryRow }) {
  const [a, b, c, d] = row.cards;
  return (
    <div className={`grid grid-cols-1 gap-x-[30px] md:grid-cols-2 ${row.cardRowGap}`} data-reveal style={{ ['--reveal-delay' as string]: '100ms' }}>
      <IconCard name={a} />
      <IconCard name={b} />
      <IconCard name={c} />
      <IconCard name={d} />
    </div>
  );
}

function TextBlock({ row }: { row: AdvisoryRow }) {
  return (
    <div className={row.textTop}>
      <h2
        className={`text-[23px] font-bold text-ink sm:text-[25px] md:text-[30px] md:tracking-[-1.4px] lg:text-[36px] xl:text-[47.005px] ${row.headingLeading ?? 'leading-[23px] sm:leading-[25px] md:leading-[30px] lg:leading-[36px] xl:leading-[47.005px]'}`}
      >
        {row.title}
      </h2>
      <div className={row.dividerTop ?? 'pt-[25px]'} aria-hidden="true">
        <div className="border-t border-black" />
      </div>
      <p className={`${row.subtitleSpacing ?? 'pt-[33px] pb-[26px]'} text-[16px] leading-[16px] text-[#7a7a7a] md:text-[17px] md:leading-[17px]`}>
        {row.subtitle}
      </p>
      {row.listLead ? <div className="h-[26.352px] md:h-[27.999px]" aria-hidden="true" /> : null}
      <div className={row.narrowList ? 'md:w-1/2 md:pr-[5px] lg:pr-[1.5px] xl:w-[calc(50%+3px)] xl:pr-0' : ''}>
        <CheckList items={row.items} />
      </div>
      {row.after}
    </div>
  );
}

export function AdvisoryRows({ rows, bottom }: { rows: AdvisoryRow[]; bottom: string }) {
  return (
    <section className={`px-[10px] pt-[50px] md:px-[15px] xl:px-[60px] ${bottom}`}>
      <div className="oc-boxed">
        {rows.map((row) => (
          <div key={row.title} className={`grid grid-cols-1 md:items-start ${row.grid} ${row.spacing}`}>
            <div className={`${row.textCol} ${row.order === 'cards-text' ? 'md:order-2' : ''}`}>
              <TextBlock row={row} />
            </div>
            <div className={`${row.cardsCol} ${row.order === 'cards-text' ? 'md:order-1' : ''}`}>
              <CardsGrid row={row} />
            </div>
          </div>
        ))}
      </div>
    </section>
  );
}
