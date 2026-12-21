import type { Metadata } from 'next';
import { PageShell } from '@/components/layout/PageShell';
import { HeroCarousel } from '@/components/sections/home/HeroCarousel';
import { WordRotator } from '@/components/sections/home/WordRotator';
import { Button } from '@/components/ui/Button';
import { intro, introLine2 } from '@/content/site';
import { pageMetadata } from '@/lib/metadata';
import { Picture } from '@/components/ui/Picture';

export const metadata: Metadata = pageMetadata('/');

const services = ['DEBT CAPITAL ADVISORY', 'SMB M&A STRATEGIC ADVISORY', 'PRINCIPAL INVESTING'];

export default function HomePage() {
  return (
    <PageShell route="/" variant="dark" className="bg-white">
      {/* Hero: navy panel with carousel + intro, looping city video on the right */}
      <section className="relative overflow-hidden bg-navy md:min-h-screen">
        <div className="oc-hero-left px-[5px] pt-[127px] md:pr-0 md:pl-[5px]">
          <HeroCarousel />
          <p className="mx-auto px-[10px] pb-[10px] text-center text-[14px] leading-[26.352px] text-white md:w-full md:max-w-[731px] md:px-0 md:pb-0 md:leading-[27.999px]">
            {intro}
            <br />
            {introLine2}
          </p>
        </div>
        <div className="oc-hero-video ml-[-1px] w-[calc(100%+10px)] md:ml-0 md:absolute md:top-0 md:right-0">
          <video
            className="aspect-[1/1.48] h-auto w-full bg-black object-cover"
            src="/assets/video/home-hero.webm"
            autoPlay
            muted
            loop
            playsInline
            preload="auto"
            aria-label="New York City skyline with financial market data overlays"
          />
        </div>
      </section>

      {/* Spacer */}
      <div className="h-[54px] md:h-[80px] lg:h-[90px] xl:h-[120px] lp:h-[100px]" aria-hidden="true" />

      {/* Image with caption + service list */}
      <section className="px-[10px] sm:px-[20px] md:px-[15px] xl:px-[60px]">
        <div className="oc-boxed flex flex-col md:flex-row md:items-center md:justify-between">
          <div className="w-full px-[10px] md:w-[49.4%] md:px-[15px]">
            <div className="relative">
              <Picture
                src="/assets/img/home-strategic-success.jpg"
                alt="Business professionals reviewing documents together at a laptop"
                width={520}
                height={642}
                loading="lazy"
                data-reveal
                className="h-auto w-[calc(100%-30px)] max-w-[520px]"
              />
              <div
                data-reveal
                className="absolute right-0 bottom-0 w-[65%] bg-navy p-[30px] xl:w-[58.04%] xl:pt-[55px] xl:pr-[30px] xl:pb-[55px] xl:pl-[50px]"
              >
                <h4 className="text-[19px] leading-[1.1] font-bold text-white sm:text-[21px] md:text-[22px] md:tracking-[-0.5px] lg:text-[23px] xl:text-[27.999px]">
                  Maximizing Strategic Success and Shareholder Value
                </h4>
              </div>
            </div>
          </div>
          <div className="mt-[31px] w-full px-[10px] md:mt-0 md:w-[50.6%] md:px-[15px] xl:w-[41.5%]">
            <div className="h-[20px] md:h-[30px] xl:h-[40px] lp:h-[30px]" aria-hidden="true" />
            {services.map((s, i) => (
              <div key={s}>
                <h5 className="text-[18px] leading-[18px] font-bold text-ink sm:text-[19px] sm:leading-[19px] md:text-[20px] md:leading-[20px] md:tracking-[-0.5px] xl:text-[24.004px] xl:leading-[24.004px]">
                  <span className="mr-[15px] font-medium text-[#a5a6aa]" /> {s}{' '}
                </h5>
                {i < services.length - 1 ? (
                  <div className="py-[15px] md:py-[20px] xl:py-[23px]" aria-hidden="true">
                    <div className="border-t border-line" />
                  </div>
                ) : null}
              </div>
            ))}
            <div className="pt-[25px] md:pt-[35px] xl:pt-[45px]">
              <Button href="/our-services/">Learn More</Button>
            </div>
          </div>
        </div>
      </section>

      {/* Spacer */}
      <div className="h-[54px] md:h-[80px] lg:h-[90px] xl:h-[120px] lp:h-[100px]" aria-hidden="true" />

      {/* Statement */}
      <section className="px-[10px] sm:px-[20px] md:px-[15px] xl:px-[60px]">
        <div className="oc-boxed px-[10px] pt-[25px] pb-[64px] md:px-[15px] md:pt-[30px] md:pb-[166px] lg:pt-[52px] lg:pb-[168px] xl:pt-[64px] xl:pb-[173px]">
          <div className="px-[20px] md:px-[100px]">
            <h1 className="text-center text-[27px] leading-[31px] font-bold text-ink sm:text-[30px] sm:leading-[35px] md:text-[38px] md:leading-[42px] md:tracking-[-1.8px] lg:text-[46px] lg:leading-[46px] xl:text-[57.001px] xl:leading-[57.001px]">
              We leverage over five decades of senior leadership advisory experience, driven by <WordRotator />
            </h1>
          </div>
        </div>
      </section>
    </PageShell>
  );
}
