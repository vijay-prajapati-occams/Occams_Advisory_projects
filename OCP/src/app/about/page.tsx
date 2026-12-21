import type { Metadata } from 'next';
import { PageShell } from '@/components/layout/PageShell';
import { Glyph } from '@/components/ui/Glyph';
import type { GlyphName } from '@/content/icons';
import { pageMetadata } from '@/lib/metadata';
import { Picture } from '@/components/ui/Picture';

export const metadata: Metadata = pageMetadata('/about/');

const values: { title: string; text: string; icon: GlyphName; rotate: number }[] = [
  { title: 'Loyalty', text: 'Always place our clients’ interests first', icon: 'idea', rotate: 0 },
  {
    title: 'Excellence',
    text: 'Passionately navigating client success leveraging our institutional expertise and relationships',
    icon: 'trophy',
    rotate: -60,
  },
  { title: 'Integrity', text: 'Objective advice, transparent process', icon: 'diamond', rotate: -120 },
];

const stats = [
  { title: '$25B+ in cumulative deal value', dagger: true, image: '/assets/img/about-25b.jpg' },
  { title: '50+ deals closed', dagger: true, image: '/assets/img/about-50-deals.jpg' },
  {
    title: '5+ decades of cumulative senior leadership advisory experience',
    dagger: false,
    image: '/assets/img/about-5-decades.jpg',
  },
];

/** Cream "blob" drawn behind each value icon (inline SVG from the original theme). */
function Blob({ rotate }: { rotate: number }) {
  return (
    <svg
      viewBox="0 0 112.77 111.59"
      className="absolute inset-0 h-full w-full"
      style={{ transform: rotate ? `rotate(${rotate}deg)` : undefined, fill: '#f5f4ef' }}
      aria-hidden="true"
      focusable="false"
    >
      <path
        d="M-15315.315-17576.43c31.781-22.219,100.99,5.348,96.1,41.223s-33.781,69.844-71.955,60.957S-15347.095-17554.211-15315.315-17576.43Z"
        transform="translate(15331.737 17584.408)"
      />
    </svg>
  );
}

const sectionTitle =
  'text-center text-[27px] leading-[30px] font-bold text-ink sm:text-[30px] sm:leading-[34px] md:text-[38px] md:leading-[42px] md:tracking-[-1.8px] lg:text-[46px] lg:leading-[46px] xl:text-[57.001px] xl:leading-[57.001px]';

export default function AboutPage() {
  return (
    <PageShell route="/about/" title="About">
      {/* Mission */}
      <section className="flex flex-col md:flex-row">
        <div className="bg-navy px-[20px] py-[20px] md:flex md:w-1/2 md:flex-col md:justify-center md:py-[60px] md:pr-[60px] md:pl-[60px] lg:py-[80px] lg:pr-[180px] lg:pl-[165px]">
          <h2 className="pb-[20px] text-[23px] leading-[27px] font-bold text-white sm:text-[25px] sm:leading-[29px] md:text-[30px] md:leading-[35px] md:tracking-[-1.4px] lg:text-[36px] lg:leading-[36.756px] xl:text-[47.005px] xl:leading-[47.992px]">
            Mission
          </h2>
          <p className="mt-[14px] text-[18px] leading-[26.352px] text-white md:mt-[16px] md:leading-[27.999px] xl:mt-[21px]">
            To make finance work in accomplishing clients’ strategic vision and goals
          </p>
        </div>
        <div className="md:w-1/2">
          <Picture
            src="/assets/img/about-mission-1536.jpg"
            srcSet="/assets/img/about-mission-410.jpg 410w, /assets/img/about-mission-768.jpg 768w, /assets/img/about-mission-1536.jpg 1536w, /assets/img/about-mission.jpg 1920w"
            sizes="(min-width: 768px) 50vw, 100vw"
            alt="Business professional drawing a downward trend line on a digital data interface"
            fetchPriority="high"
            width={1536}
            height={1024}
            className="h-auto w-full md:h-full md:object-cover"
          />
        </div>
      </section>

      {/* Values */}
      <section className="bg-white px-[10px] sm:px-[20px] md:px-[15px] xl:px-[60px]">
        <div className="oc-boxed px-[10px] sm:px-[20px] md:px-[15px]">
          <div className="md:px-[25%] xl:px-[27%]">
            <h1 className={sectionTitle}>Values</h1>
          </div>
          <div className="grid grid-cols-1 gap-y-[20px] md:mr-[-30px] md:grid-cols-3 md:gap-y-0">
            {values.map((v) => (
              <div key={v.title} className="px-[16px] text-center md:pr-[47px] md:pl-[17px] lg:pr-[64px] lg:pl-[34px]">
                <div className="relative mx-auto flex h-[108px] w-[108px] items-center justify-center md:h-[112px] md:w-[112px]">
                  <Blob rotate={v.rotate} />
                  <Glyph name={v.icon} size={57.8} className="relative h-[54.4px] w-auto text-navy md:h-[57.8px]" />
                </div>
                <h4 className="mt-[20px] text-[20px] leading-[24px] font-bold tracking-[-0.6px] text-ink md:mt-[34px] md:text-[21.25px] md:leading-[25.5px] lg:text-[23.8px] lg:leading-[28.56px] xl:text-[27.999px] xl:leading-[33.599px]">
                  <span>{v.title} </span>
                </h4>
                <div className="mt-[9px] text-[16px] leading-[22.4px] text-body md:mt-[13px] md:text-[17px] md:leading-[23.8px] lg:mt-[18px] lg:leading-[25.5px] xl:leading-[27.2px]">
                  <span>{v.text}</span>
                </div>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* Experience by numbers */}
      <section className="px-[10px] sm:px-[20px] md:px-[15px] xl:px-[60px]">
        <div className="oc-boxed px-[10px] sm:px-[20px] md:px-[15px]">
          <div className="p-[17.5px] md:px-[25%] md:py-0 xl:px-[2%] xl:pt-[6%] xl:pb-[4%]">
            <h1 className={sectionTitle}>Our Experience By Numbers</h1>
          </div>
          <div className="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3">
            {stats.map((s) => (
              <div
                key={s.title}
                className="group relative isolate flex aspect-[350/341] flex-col justify-end overflow-hidden bg-[#05080d] bg-cover bg-center px-[29px] pb-[10px] md:aspect-[354/468] md:px-[31px] lg:aspect-[482/635] lg:pb-[17px] xl:aspect-[430/503] xl:px-[37.4px] xl:pb-[28px]"
                style={{ backgroundImage: `image-set(url("${s.image.replace('.jpg', '.webp')}") type("image/webp"), url("${s.image}") type("image/jpeg"))` }}
              >
                <span
                  className="absolute inset-0 -z-10 bg-[linear-gradient(rgba(0,0,0,0)_0%,rgb(0,0,0)_100%)] opacity-60 transition-opacity duration-300 group-hover:opacity-0"
                  aria-hidden="true"
                />
                <span className="absolute inset-0 -z-10 bg-black opacity-0 transition-opacity duration-300 group-hover:opacity-60" aria-hidden="true" />
                <h6 className="text-[20px] leading-[26px] font-bold text-white md:text-[22.1px] md:leading-[28.73px] md:tracking-[-0.6px] lg:text-[23.8px] lg:leading-[30.94px] xl:text-[26.452px] xl:leading-[34.388px]">
                  {s.title}
                  {s.dagger ? <sup className="relative top-[-10px] text-[12px]">†</sup> : null}
                </h6>
              </div>
            ))}
          </div>
          <div className="h-[19px]" aria-hidden="true" />
          <p className="text-[14px] leading-[26.352px] text-body md:leading-[27.999px]">
            <em>
              <span className="relative top-[-4px] text-[12px] font-bold">†</span> Includes transactions completed by the
              firm’s professionals at prior firms
            </em>
          </p>
          <div className="h-[19px]" aria-hidden="true" />
        </div>
      </section>
    </PageShell>
  );
}
