import type { Metadata } from 'next';
import { PageShell } from '@/components/layout/PageShell';
import { AdvisoryRows, type AdvisoryRow } from '@/components/sections/AdvisoryRows';
import { pageMetadata } from '@/lib/metadata';

export const metadata: Metadata = pageMetadata('/debt-capital-advisory/');

const rows: AdvisoryRow[] = [
  {
    title: 'Debt Arranging',
    subtitle: 'Raise debt from traditional and alternative capital sources',
    items: ['Credit Positioning\u00a0\u00a0', 'Introduce Capital Sources\u00a0\u00a0', 'Negotiate Commercial Issues\u00a0\u00a0', 'Tactical Deal Decisions\u00a0\u00a0'],
    cards: ['Bank & Asset-Backed Facilities', 'Subordinated/ Mezzanine Debt', 'Private Credit', 'ARR Loans'],
    order: 'text-cards',
    grid: 'md:grid-cols-[51%_49%]',
    textCol: 'px-[10px] md:px-[30px]',
    cardsCol: 'px-[20px] max-md:mt-[37px] md:px-[30px]',
    cardRowGap: 'gap-y-[19px] max-md:[&>*:nth-child(3)]:mt-[21px] md:gap-y-[40px] xl:gap-y-[29px]',
    textTop: 'pt-[38px]',
    narrowList: true,
    spacing: '',
    after: (
      <>
        <p className="mt-[13px] ml-[36px] font-roboto text-[18px] leading-[20px] font-medium text-navy sm:text-[19px] md:mt-[10px] md:tracking-[-0.5px] md:ml-[31px] md:text-[20px] md:leading-[25px] lg:leading-[28.34px] xl:text-[24.004px] xl:leading-[34.014px]">
          $20B+ capital raised <sup className="relative top-[-6px] text-[0.75em]">†</sup>
        </p>
        <p className="mt-[9px] ml-[5px] text-[14px] leading-[26.352px] text-body md:mt-[10px] md:ml-0 md:leading-[27.999px]">
          <em>† Includes transactions completed by the firm’s professionals at prior firms</em>
        </p>
      </>
    ),
  },
  {
    title: 'Transaction Execution Advisory',
    subtitle:
      'Advise on syndicate formation, organization, and implement best practices to create competitive tension driving optimal client outcome',
    items: ['Syndicate Organization\u00a0\u00a0', 'Prioritize & Negotiate Transaction Issues\u00a0\u00a0', 'Lender Approach Strategy \u00a0\u00a0', 'Process Management\u00a0\u00a0'],
    cards: ['Bonds', 'Equity', 'Convertibles', 'Liability Management'],
    order: 'cards-text',
    grid: 'md:grid-cols-2',
    textCol: 'px-[20px] md:px-[30px]',
    cardsCol: 'px-[10px] max-md:mt-[1px] md:px-[15px]',
    cardRowGap: 'gap-y-[20px] max-md:[&>*:nth-child(3)]:mt-[-9px] md:gap-y-[10px] xl:gap-y-[30px]',
    textTop: 'pt-[30px]',
    subtitleSpacing: 'pt-[33px] pb-[26px] !leading-[18px]',
    spacing: 'mt-[52px] md:mt-[75px] xl:mt-[80px] lp:mt-[67px]',
  },
  {
    title: 'Corporate Finance Advisory',
    subtitle: 'Advise on financial policy decisions to optimize access to capital and investor engagement',
    items: ['Capital Instrument Selection\u00a0\u00a0', 'Liquidity Planning\u00a0\u00a0', 'Financial Policy Decisions\u00a0\u00a0', 'Investor Communication Strategies\u00a0\u00a0'],
    cards: ['Capital Structure Review', 'Financial Roadmap', 'Capital Allocation', 'Investor Positioning'],
    order: 'text-cards',
    grid: 'md:grid-cols-[51%_49%]',
    textCol: 'px-[20px] md:px-[30px]',
    cardsCol: 'px-[20px] max-md:mt-[1px] md:px-[30px]',
    cardRowGap: 'gap-y-[21px] max-md:[&>*:nth-child(3)]:mt-[17px] md:gap-y-[38px] xl:gap-y-[27px]',
    textTop: 'pt-[30px]',
    spacing: 'mt-[80px] md:mt-[90px] xl:mt-[110px]',
  },
];

export default function DebtCapitalAdvisoryPage() {
  return (
    <PageShell route="/debt-capital-advisory/" title={'DEBT CAPITAL ADVISORY '}>
      <AdvisoryRows rows={rows} bottom="pb-[60px] xl:pb-[50px]" />
    </PageShell>
  );
}
