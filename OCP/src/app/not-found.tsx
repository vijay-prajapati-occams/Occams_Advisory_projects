import type { Metadata } from 'next';
import { PageShell } from '@/components/layout/PageShell';
import { Button } from '@/components/ui/Button';
import { decor404 } from '@/content/decor404';
import { SITE_NAME } from '@/content/site';

export const metadata: Metadata = {
  title: { absolute: `Page not found – ${SITE_NAME}` },
  robots: { index: false, follow: true },
};

const decor = 'pointer-events-none absolute z-[1] hidden md:block [&>svg]:h-full [&>svg]:w-full';

export default function NotFound() {
  return (
    <PageShell route="/404/" title="URL not found">
      <section className="px-[10px] sm:px-[20px] md:px-[15px] xl:px-[60px]">
        <div className="oc-boxed">
          <div className="relative px-[10px] pt-[55px] pb-[4rem] text-center md:px-[15px] md:pt-[4rem] md:pb-[4.5rem] lg:pt-[4.5rem] lg:pb-[5.5rem] xl:pt-[10.5rem] xl:pb-[11.5rem] lp:pt-[119px] lp:pb-[136px]">
            <h1 className="text-[120px] leading-[96px] font-bold tracking-[-10.8px] text-ink md:text-[200px] md:leading-[170px] lg:text-[270px] lg:leading-[270px]">
              404
            </h1>
            <div className="relative z-[2]">
              <h2 className="mt-[18px] text-[37px] leading-[40.7px] font-bold text-ink md:mt-[20px] md:text-[47px] md:leading-[51.7px] md:tracking-[-1.4px]">
                Oops...
              </h2>
              <p className="mt-[13px] text-[17px] leading-[25.5px] text-body md:mt-[15px] md:leading-[27.999px] lg:mt-[16px] xl:mt-[17px]">
                We&apos;re sorry, but <br />
                something went wrong.
              </p>
              <div className="mt-[21px] md:mt-[27px] lg:mt-[43px]">
                <Button href="/">Homepage</Button>
              </div>
            </div>
            <span className={`${decor} top-[15%] left-[40%] h-[95px] w-[95px] fill-[#e1d0c6]`} dangerouslySetInnerHTML={{ __html: decor404.svg1 }} />
            <span
              className={`${decor} bottom-[14%] left-[38%] h-[140px] w-[140px] fill-transparent stroke-[#f4f0ed] [stroke-width:12px] [&_circle:first-child]:stroke-none`}
              dangerouslySetInnerHTML={{ __html: decor404.svg2 }}
            />
            <span className={`${decor} top-[24%] right-[23%] h-[60px] w-[60px] fill-navy`} dangerouslySetInnerHTML={{ __html: decor404.svg3 }} />
            <span className={`${decor} top-[47%] left-[23%] h-[36px] w-[36px] fill-navy`} dangerouslySetInnerHTML={{ __html: decor404.svg4 }} />
          </div>
        </div>
      </section>
    </PageShell>
  );
}
