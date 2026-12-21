import type { Metadata } from 'next';
import { PageShell } from '@/components/layout/PageShell';
import { ContactForm } from '@/components/sections/ContactForm';
import { contact, intro, introLine2 } from '@/content/site';
import { pageMetadata } from '@/lib/metadata';

export const metadata: Metadata = pageMetadata('/contacts/');

export default function ContactPage() {
  return (
    <PageShell route="/contacts/" title="Contact">
      <section className="bg-navy px-[10px] py-[50px] md:px-[15px] xl:px-[60px]">
        <div className="oc-boxed px-[10px] sm:px-[20px] md:px-[15px]">
          <p className="text-center text-[20px] leading-[32px] font-medium text-white">
            {intro}
            <br />
            {introLine2}
          </p>
        </div>
      </section>
      <section className="bg-white xl:flex xl:items-center">
        <div className="xl:w-1/2">
          <iframe
            src={contact.mapEmbed}
            title="Map: 1270 Ave of the Americas, New York, NY 10020"
            loading="lazy"
            referrerPolicy="no-referrer-when-downgrade"
            className="block h-[360px] w-full border-0 md:h-[450px] lg:h-[540px] xl:h-[800px]"
          />
        </div>
        <div className="px-[25px] pt-[54px] pb-[78px] md:pt-[80px] md:pr-[12%] md:pb-[104px] md:pl-[15%] lg:pt-[89px] lg:pb-[114px] xl:w-1/2 xl:pt-[120px] xl:pr-[6%] xl:pb-[144px] xl:pl-[7.5%] lp:pt-[100px] lp:pb-[123px] min-[1680px]:pt-[45px] min-[1680px]:pb-[69px]">
          <h3 className="mb-[49px] text-[21px] leading-[24px] font-bold text-ink sm:text-[23px] sm:leading-[26px] md:mb-[53px] md:text-[25px] md:leading-[29px] md:tracking-[-1px] lg:mb-[55px] lg:text-[28px] lg:leading-[30.408px] xl:text-[35.003px] xl:leading-[38.013px]">
            Request a complimentary consultation with an investment banking professional
          </h3>
          <ContactForm />
        </div>
      </section>
    </PageShell>
  );
}
