"use client";

import { FOOTER_ITEMS } from "@/utils/staticData";
import Image from "next/image";
import Link from "next/link";
import Script from "next/script";
import { withBasePath } from "@/utils/basePath";

const Footer = () => {
    const year = new Date().getFullYear();

    return (
        <footer className="px-2.5 py-3 spacing">
            <div className="sm:px-12.5 px-5 bg-[#FFF5EF] sm:rounded-[30px] rounded-[20px] md:pt-14 md:pb-20 pt-7.5 pb-12">
                <Script src="https://cdn.iubenda.com/iubenda.js" strategy="afterInteractive" />

                <div className="container mx-auto">
                    <div className="grid grid-cols-1 gap-8 lg:grid-cols-2">
                        <div className="flex flex-col justify-between">
                            <div>
                                <Link id="logo-wrapper" href="/" prefetch={false} className="inline-block my-auto">
                                    <Image id="logo" className='sm:w-max w-45' width={0} height={0}
                                        src={withBasePath('/logo/occams-digital-footer.svg')} alt="Occams Digital"
                                    />
                                </Link>

                                <p className="mt-1.5 lg:text-xl md:text-lg text-base text-[#0D0D0D] max-w-125 leading-9">
                                    Unlimited designs & revisions as a startup-friendly subscription backed with a 14
                                    day-money-back & a 100% satisfaction guarantee.
                                </p>
                            </div>

                            <div className="lg:mt-0 mt-10">
                                <h3 className="md:text-[22px] text-xl text-[#0D0D0D] font-semibold">
                                    Address
                                </h3>

                                <p className="mt-4 md:text-xl text-lg leading-9">
                                    2170 Main St STE 203, Sarasota, <br className="sm:flex hidden" />
                                    FL 34237, United States
                                </p>
                            </div>
                        </div>

                        <div>
                            <h3 className="md:text-[22px] text-xl text-[#0D0D0D] font-semibold">
                                Services
                            </h3>

                            <div className="grid grid-cols-1 gap-10 sm:grid-cols-2 sm:gap-12">
                                <div className="mt-8 space-y-5">
                                    {FOOTER_ITEMS[0].map((item, index) => (
                                        <p key={index} href={item.href}
                                            className="flex md:text-xl text-lg transition hover:text-[#F47C34]"
                                        >
                                            {item.label}
                                        </p>
                                    ))}
                                </div>

                                <div className="flex sm:mt-8 space-y-5 flex-col">
                                    {FOOTER_ITEMS[1].map((item, index) => (
                                        <Link key={index} href={item.href}
                                            className="md:text-xl text-lg transition hover:text-[#F47C34]"
                                        >
                                            {item.label}
                                        </Link>
                                    ))}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div className="lg:mt-10 mt-8 grid grid-cols-1 gap-8 lg:grid-cols-2">
                        <div className="md:mt-0">
                            <h3 className="md:text-[22px] text-xl text-[#0D0D0D] font-semibold">
                                Email
                            </h3>

                            <p className="mt-5">
                                <img src={withBasePath('/images/digital-email.svg')} alt='Digital Marketing Email'
                                    className="hover:scale-105 transition-all duration-300 ease-in-out"
                                />
                            </p>
                        </div>

                        <div>
                            <h3 className="md:text-[22px] text-xl text-[#0D0D0D] font-semibold">
                                Follow us
                            </h3>

                            <div className="mt-4 flex items-center gap-3">
                                <Link href="https://www.instagram.com/occams_advisory?igshid=YTM0ZjI4ZDI%3D"
                                    target="_blank"
                                >
                                    <Image className='w-max hover:scale-110 transition-all duration-300 ease-in-out'
                                        width={0} height={0} alt="Occams Digital" src={withBasePath('/images/instagram.svg')}
                                    />
                                </Link>

                                <Link href="https://x.com/occamsadvisory" target="_blank">
                                    <Image className='w-max hover:scale-110 transition-all duration-300 ease-in-out'
                                        width={0} height={0} alt="Occams Digital" src={withBasePath('/images/twitter.svg')}
                                    />
                                </Link>

                                <Link href="https://www.facebook.com/occamsadvisory" target="_blank">
                                    <Image className='w-max hover:scale-110 transition-all duration-300 ease-in-out'
                                        width={0} height={0} alt="Occams Digital" src={withBasePath('/images/facebook.svg')}
                                    />
                                </Link>

                                <Link href="https://www.linkedin.com/company/occamsadvisory/posts/?feedView=all"
                                    target="_blank"
                                >
                                    <Image className='w-max hover:scale-110 transition-all duration-300 ease-in-out'
                                        width={0} height={0} alt="Occams Digital" src={withBasePath('/images/linkedin.svg')}
                                    />
                                </Link>

                                <Link href="https://www.youtube.com/@occams_advisory" target="_blank">
                                    <Image className='w-max hover:scale-110 transition-all duration-300 ease-in-out'
                                        width={0} height={0} alt="Occams Digital" src={withBasePath('/images/youtube.svg')}
                                    />
                                </Link>

                                <Link href="https://www.tiktok.com/@occamsadvisory" target="_blank">
                                    <Image className='w-max hover:scale-110 transition-all duration-300 ease-in-out'
                                        width={0} height={0} alt="Occams Digital" src={withBasePath('/images/tiktok.svg')}
                                    />
                                </Link>
                            </div>
                        </div>
                    </div>

                    <div className="h-px w-full bg-[#676767] my-9.75" />

                    <div className="flex flex-col gap-5 body-2 text-[#0D0D0D] lg:flex-row md:justify-between">
                        <p>© {year} Occams Advisory All rights reserve</p>

                        <div className="flex sm:flex-row flex-col sm:gap-5 gap-3">
                            <a href="https://www.iubenda.com/privacy-policy/89600218" title="Privacy Policy"
                                className="iubenda-white iubenda-noiframe iubenda-embed pt-1.5! bg-size-[21px_23px]! w-max!"
                            >
                                Privacy Policy
                            </a>

                            <span className="text-[#0D0D0D] sm:flex hidden">|</span>

                            <a href="https://www.iubenda.com/terms-and-conditions/89600218" title="Terms and Conditions"
                                className="iubenda-white iubenda-noiframe iubenda-embed pt-1.5! bg-size-[21px_23px]! w-max!"
                            >
                                Terms and Conditions
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    )
}

export default Footer
