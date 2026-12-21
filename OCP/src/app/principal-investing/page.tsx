import type { Metadata } from 'next';
import { PageShell } from '@/components/layout/PageShell';
import { CheckList } from '@/components/ui/CheckList';
import { pageMetadata } from '@/lib/metadata';

export const metadata: Metadata = pageMetadata('/principal-investing/');

export default function PrincipalInvestingPage() {
  return (
    <PageShell route="/principal-investing/" title={'PRINCIPAL INVESTING '}>
      <section className="px-[10px] sm:px-[20px] md:px-[15px] xl:px-[60px]">
        <div className="oc-boxed px-[10px] pt-[30px] pb-[60px] md:px-[15px] md:pb-[75px] lg:pb-[80px] xl:pb-[90px] lp:pb-[80px]">
          <div className="py-[15px]" aria-hidden="true">
            <div className="border-t border-black" />
          </div>
          <p className="pt-[18px] pb-[26px] text-[16px] leading-[16px] text-[#7a7a7a] md:text-[17px] md:leading-[17px]">
            We invest our own capital in selected opportunities by:
          </p>
          <CheckList
            items={[
              'Partnering with management teams and owners',
              'Leveraging our relationships to identify proprietary opportunities which fit our investment goals',
              'Providing flexible and bespoke capital solutions across the capital stack',
            ]}
          />
        </div>
      </section>
    </PageShell>
  );
}
