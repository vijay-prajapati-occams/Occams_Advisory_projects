import type { Metadata } from 'next';
import { PageShell } from '@/components/layout/PageShell';
import { TeamGrid } from '@/components/sections/TeamGrid';
import { intro, introLine2 } from '@/content/site';
import { team } from '@/content/team';
import { pageMetadata } from '@/lib/metadata';

export const metadata: Metadata = pageMetadata('/our-team/');

export default function OurTeamPage() {
  return (
    <PageShell route="/our-team/" title="Our Team">
      <div className="h-px bg-white" aria-hidden="true" />
      <section className="bg-navy px-[10px] py-[50px] md:px-[15px] xl:px-[60px]">
        <div className="oc-boxed px-[10px] sm:px-[20px] md:px-[15px]">
          <p className="text-center text-[20px] leading-[32px] font-medium text-white">
            {intro}
            <br />
            {introLine2}
          </p>
        </div>
      </section>
      <section className="px-[10px] pt-[48px] pb-[57px] md:px-[15px] md:pb-[53px] lg:pb-[63px] xl:pb-[93px] lp:pb-[73px]">
        <TeamGrid members={team} />
      </section>
    </PageShell>
  );
}
