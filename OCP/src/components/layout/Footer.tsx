import Link from 'next/link';
import { Glyph } from '@/components/ui/Glyph';
import { contact, disclosureLinks } from '@/content/site';

const disclosureLink = 'text-white underline';

export function Footer() {
  const year = new Date().getFullYear();
  return (
    <footer id="footer" className="bg-navy text-footer-text">
      {/* Top spacer */}
      <div className="h-[20px] xl:h-[50px] lp:h-[30px]" aria-hidden="true" />

      {/* Logo / Address / Contact */}
      <div className="oc-boxed px-[10px] sm:px-[20px] md:px-[15px] xl:px-0">
        <div className="grid grid-cols-1 md:grid-cols-[30%_1fr_auto] lg:grid-cols-[35%_20%_25%] xl:h-[220px] xl:grid-cols-[26.52%_44.17%_29.02%] lp:grid-cols-[25.04%_41.68%_23.63%]">
          <div className="px-[10px] pt-[5px] md:px-[15px] md:pt-[9px] xl:pt-[12px] min-[1280px]:max-[1400px]:pt-[15px]">
            <Link href="/" className="block w-fit" aria-label="Occams Capital Partners — home">
              <img
                src="/assets/logo/logo-white.png"
                alt="Independent Investment Bank"
                width={2219}
                height={327}
                loading="lazy"
                className="h-[30px] w-auto md:h-[40px] xl:h-[24px] min-[1280px]:max-[1400px]:h-[18px]"
              />
            </Link>
            <div className="pt-[9px] md:pt-[17px] min-[1280px]:max-[1400px]:pt-[21px]">
              <a
                href={contact.linkedin}
                target="_blank"
                rel="noopener noreferrer"
                aria-label="Occams Capital on LinkedIn (opens in a new tab)"
                className="group inline-flex h-[40px] w-[40px] items-center justify-center rounded-full border border-white/15 text-white transition-colors duration-300 hover:text-orange xl:h-[45px] xl:w-[45px]"
              >
                <Glyph name="linkedin" size={16} className="h-[16px] w-auto" />
              </a>
            </div>
          </div>

          <div className="px-[10px] pt-[29px] md:px-[15px] md:pt-[9px] md:pb-[26px] xl:pt-[8px] xl:pb-0">
            <div className="md:w-[255px] md:px-[10px] xl:w-auto xl:px-[50px] min-[1280px]:max-[1400px]:mr-[-64px] min-[1280px]:max-[1400px]:px-[10px]">
              <h6 className="text-[18px] leading-[19px] font-bold text-white md:tracking-[-0.6px] md:leading-[22px] lg:leading-[26.532px] xl:text-[19.006px] xl:leading-[28.015px]">
                Address
              </h6>
              <p className="mt-[9px] text-[16px] leading-[26.56px] text-footer-text md:mt-[13px] md:text-[17px] md:leading-[28.22px] xl:mt-[17px] max-md:pr-[29px]">
                {contact.addressLines.map((line, i) => (
                  <span key={line}>
                    {line}
                    {i < contact.addressLines.length - 1 ? <br /> : null}
                  </span>
                ))}
              </p>
            </div>
          </div>

          <div className="px-[10px] pt-[36px] pb-[10px] md:px-[15px] md:pt-[9px] md:pb-0 min-[1024px]:max-[1400px]:ml-[110px] xl:pt-[8px]">
            <h6 className="text-[18px] leading-[19px] font-bold text-white md:tracking-[-0.6px] md:leading-[22px] lg:leading-[26.532px] xl:text-[19.006px] xl:leading-[28.015px]">
              Contact
            </h6>
            <p className="mt-[13px] text-[16px] leading-[26.56px] md:mt-[13px] md:text-[17px] md:leading-[28.22px] xl:mt-[17px]">
              <a
                href={`mailto:${contact.email}`}
                className="text-footer-text transition-colors hover:text-white"
              >
                {contact.email}
              </a>
            </p>
          </div>
        </div>
      </div>

      {/* Divider */}
      <div className="py-[10px]" aria-hidden="true">
        <div className="border-t border-footer-rule" />
      </div>

      {/* Regulatory disclosure (verbatim) */}
      <div className="px-[10px] sm:px-[20px] md:px-[15px]">
        <p className="text-center text-[14px] leading-[18px] text-[#b9b4b4]">
          Securities Products and Investment Banking Services are offered through{' '}
          <a className={disclosureLink} href={disclosureLinks.baSecurities} target="_blank" rel="noopener noreferrer">
            BA Securities, LLC
          </a>
          , member{' '}
          <a className={disclosureLink} href={disclosureLinks.finra} target="_blank" rel="noopener noreferrer">
            FINRA
          </a>
          <u>,</u>{' '}
          <a className={disclosureLink} href={disclosureLinks.sipc} target="_blank" rel="noopener noreferrer">
            SIPC
          </a>
          . Occams Capital Partners LLC{'\u00a0'}and{' '}
          <span className="underline">
            <a className={disclosureLink} href={disclosureLinks.baSecurities} target="_blank" rel="noopener noreferrer">
              BA Securities, LLC
            </a>{' '}
          </span>
          are separate, unaffiliated entities. To learn more about the professional background of Occams Capital Partners
          LLC{'\u00a0'}and our Registered Representatives, please visit{' '}
          <a className={disclosureLink} href={disclosureLinks.brokerCheck} target="_blank" rel="noopener noreferrer">
            FINRA BrokerCheck
          </a>
          . Past performance, awards, or testimonials are not indicative of future results. No guarantee of future
          performance or success is implied.
        </p>
      </div>

      {/* Copyright / legal links */}
      <div className="oc-boxed px-[10px] sm:px-[20px] md:px-[15px] xl:px-0">
        <div className="grid grid-cols-1 md:grid-cols-[59.77%_40.23%]">
          <div className="px-[10px] pt-[10px] pb-[15px] md:px-[15px]">
            <p className="text-center text-[15px] leading-[21px] text-footer-copy md:text-left md:text-[16px] md:leading-[27.999px]">
              Occams Capital © {year}. All Rights Reserved.
            </p>
          </div>
          <div className="px-[10px] pt-[10px] pb-[15px] md:px-[15px]">
            <p className="text-center text-[16px] leading-[26.352px] text-white md:text-left md:leading-[27.999px]">
              <Link href="/terms-conditions/" className="text-footer-text transition-colors hover:text-white">
                Terms &amp; Conditions
              </Link>{' '}
              |{' '}
              <Link href="/privacy-policy/" className="text-footer-text transition-colors hover:text-white">
                Privacy Policy
              </Link>
            </p>
          </div>
        </div>
      </div>
    </footer>
  );
}
