import type { Metadata } from 'next';
import { PageShell } from '@/components/layout/PageShell';
import { Button } from '@/components/ui/Button';
import { pageMetadata } from '@/lib/metadata';
import { Picture } from '@/components/ui/Picture';

export const metadata: Metadata = pageMetadata('/our-services/');

type Service = {
  title: string;
  items: string[];
  href: string;
  image: { src: string; alt: string };
};

const debt: Service = {
  title: 'DEBT CAPITAL ADVISORY',
  items: ['Debt Arranging', 'Transaction Execution Advisory', 'Corporate Finance Advisory'],
  href: '/debt-capital-advisory/',
  image: { src: '/assets/img/services-debt-capital-advisory.jpg', alt: 'Portrait of a handsome mature man smiling' },
};
const smb: Service = {
  title: 'SMB M&A AND STRATEGIC ADVISORY',
  items: ['Sell-side Advisory', 'Buy-side Advisory', 'Life Cycle Advisory'],
  href: '/smb-ma-and-strategic-advisory/',
  image: { src: '/assets/img/services-smb-ma.jpg', alt: 'Making a deal in the office boardroom' },
};
const principal: Service = {
  title: 'PRINCIPAL INVESTING',
  items: [],
  href: '/principal-investing/',
  image: {
    src: '/assets/img/services-principal-investing.jpg',
    alt: 'Business people meeting to find marketing investment analytical ideas pointing to the graph at the office.',
  },
};

function ServiceImage({ service, className = '' }: { service: Service; className?: string }) {
  return (
    <Picture
      src={service.image.src}
      alt={service.image.alt}
      width={520}
      height={642}
      loading="lazy"
      data-reveal
      className={`h-auto max-w-[520px] ${className}`}
    />
  );
}

function ServiceText({ service, className = '' }: { service: Service; className?: string }) {
  return (
    <div className={`pt-[20px] md:w-1/2 md:pt-[80px] xl:pl-[116px] ${className}`}>
      <h2 className="text-[23px] leading-[26px] font-bold text-ink sm:text-[25px] sm:leading-[28px] md:text-[30px] md:leading-[32px] md:tracking-[-1.4px] lg:text-[36px] lg:leading-[36.756px] xl:text-[47.005px] xl:leading-[47.992px]">
        {service.title}{' '}
      </h2>
      {service.items.length ? (
        <div className="mt-[20px] md:mt-[30px] xl:mt-[40px]">
          {service.items.map((item, i) => (
            <div key={item}>
              <h5 className="text-[18px] leading-[18px] font-bold text-ink sm:text-[19px] sm:leading-[19px] md:text-[20px] md:leading-[20px] md:tracking-[-0.5px] xl:text-[24.004px] xl:leading-[24.004px]">
                <span className="mr-[15px] font-medium text-[#a5a6aa]" /> {item}{' '}
              </h5>
              {i < service.items.length - 1 ? (
                <div className="py-[15px] md:py-[20px] xl:py-[23px]" aria-hidden="true">
                  <div className="border-t border-line" />
                </div>
              ) : null}
            </div>
          ))}
        </div>
      ) : null}
      <div className="pt-[25px] md:pt-[35px] xl:pt-[45px]">
        <Button href={service.href}>Learn More</Button>
      </div>
    </div>
  );
}

export default function OurServicesPage() {
  return (
    <PageShell route="/our-services/" title="Our Services">
      <section className="px-[10px] pt-[50px] pb-[31px] md:px-[15px] md:pb-[30px] xl:px-[60px] xl:pb-[31px]">
        <div className="oc-boxed px-[10px] sm:px-[20px] md:px-[15px]">
          {/* Debt Capital Advisory */}
          <div className="flex flex-col md:flex-row md:items-start">
            <div className="md:w-1/2 md:px-[15px] max-md:px-[10px]">
              <ServiceImage service={debt} className="w-full md:w-[calc(100%-30px)]" />
            </div>
            <ServiceText service={debt} />
          </div>

          {/* SMB M&A — on mobile the image sits above the text (the original also showed this copy at tablet widths, duplicating the row image; see MIGRATION_AUDIT.md) */}
          <div className="mt-[50px] md:hidden">
            <ServiceImage service={smb} className="w-[calc(100%-30px)]" />
          </div>
          <div className="flex flex-col md:mt-[50px] md:flex-row md:items-start">
            <ServiceText service={smb} />
            <div className="hidden md:block md:w-1/2 md:px-[15px]">
              <ServiceImage service={smb} className="w-[calc(100%-30px)]" />
            </div>
          </div>

          {/* Principal Investing */}
          <div className="mt-[51px] flex flex-col md:mt-[50px] md:flex-row md:items-start">
            <div className="px-[10px] md:w-1/2 md:px-[15px]">
              <ServiceImage service={principal} className="w-[calc(100%-30px)]" />
            </div>
            <ServiceText service={principal} className="max-md:pb-[11px]" />
          </div>
        </div>
      </section>
    </PageShell>
  );
}
