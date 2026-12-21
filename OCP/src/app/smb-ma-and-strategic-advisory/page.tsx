import type { Metadata } from 'next';
import { PageShell } from '@/components/layout/PageShell';
import { AdvisoryRows, type AdvisoryRow } from '@/components/sections/AdvisoryRows';
import { pageMetadata } from '@/lib/metadata';

export const metadata: Metadata = pageMetadata('/smb-ma-and-strategic-advisory/');

const rows: AdvisoryRow[] = [
  {
    title: 'Sell-Side Advisory',
    subtitle: 'Advise business owners on finding the ideal partner and buyer for full or partial liquidity',
    items: [
      'Strategic Alternatives Analysis',
      'Valuation Assessment & Positioning',
      'Develop Map of Potential Buyers and Partners',
      'Negotiate Commercial Terms',
    ],
    cards: ['Full or Partial Sale', 'Recapitalization', 'Divestitures', 'Joint Ventures & Alliances'],
    order: 'text-cards',
    grid: 'md:grid-cols-2',
    textCol: 'px-[20px] md:pr-[15px] md:pl-[30px]',
    cardsCol: 'px-[20px] max-md:mt-[20px] md:pr-[30px] md:pl-[15px]',
    cardRowGap: 'gap-y-[20px] max-md:[&>*:nth-child(3)]:mt-[16px] md:gap-y-[35px] xl:gap-y-[25px]',
    textTop: 'pt-[38px]',
    subtitleSpacing: 'pt-[35px] pb-[20px]',
    spacing: '',
  },
  {
    title: 'Buy-Side Advisory',
    subtitle: 'Advise clients to strategize and execute on corporate development opportunities',
    items: [
      'Develop Acquisition Roadmap\u00a0',
      'Target Identification & Introduction',
      'Strategic Due Diligence Support',
      'Tactical Deal Negotiations',
    ],
    cards: ['Sector Assessment', 'Approach & Negotiations', 'Target Identification', 'Acquisition Deal Close'],
    order: 'cards-text',
    grid: 'md:grid-cols-2',
    textCol: 'px-[20px] md:pr-[30px] md:pl-[15px]',
    cardsCol: 'px-[20px] max-md:mt-[21px] md:pr-[15px] md:pl-[30px]',
    cardRowGap: 'gap-y-[20px] max-md:[&>*:nth-child(3)]:mt-[16px] md:gap-y-[35px] xl:gap-y-[24px]',
    textTop: 'pt-[30px] md:pt-[59px] xl:pt-[67px]',
    subtitleSpacing: 'pt-[33px] pb-[26px] !text-[17px] !leading-[18px]',
    headingLeading: 'leading-[27px] sm:leading-[29px] md:leading-[35px] lg:leading-[36.756px] xl:leading-[47.992px]',
    listLead: true,
    dividerTop: 'pt-[30px] md:pt-[32px] xl:pt-[37px]',
    spacing: 'mt-[75px] md:mt-[70px] lp:mt-[55px]',
  },
  {
    title: 'Life Cycle Advisory',
    subtitle: 'Provide client-life-cycle based advisory services to plan and accomplish strategic goals',
    items: [
      'Strategic Assessment & Execution Roadmap',
      'Exit/Succession Planning',
      'Turnaround Strategy & Interim C-Level Support',
      'Strategic CFO Advisory & Support',
    ],
    cards: ['Situation Assessment', 'Exit Planning', 'Turnaround Advisory', 'Growth Planning'],
    order: 'text-cards',
    grid: 'md:grid-cols-2',
    textCol: 'px-[20px] md:pr-[15px] md:pl-[30px]',
    cardsCol: 'px-[20px] max-md:mt-[20px] md:pr-[30px] md:pl-[15px]',
    cardRowGap: 'gap-y-[20px] max-md:[&>*:nth-child(3)]:mt-[15px] md:gap-y-[34px] xl:gap-y-[24px]',
    textTop: 'pt-[30px]',
    subtitleSpacing: 'pt-[15px] pb-[48px]',
    spacing: 'mt-[41px] md:mt-[51px] lp:mt-[41px]',
  },
];

export default function SmbMaPage() {
  return (
    <PageShell route="/smb-ma-and-strategic-advisory/" title="SMB M&A and Strategic Advisory">
      <AdvisoryRows rows={rows} bottom="pb-[50px] md:pb-[70px] lp:pb-[60px]" />
    </PageShell>
  );
}
