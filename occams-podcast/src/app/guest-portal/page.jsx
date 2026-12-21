"use client";

import { FAQ_ITEMS, GUEST_JOURNEY, TECHNICAL_SETUP } from '@/utils/staticData';
import React, { Fragment, useState } from 'react'
import BtnComponent from '@/components/BtnComponent';
import GuestWave from '@/components/GuestWave';

const GuestPortal = () => {
    const [openIndex, setOpenIndex] = useState(0);

    return (
        <Fragment>
            <section className="relative h-[70svh]">
                <div className="absolute inset-0">
                    <div style={{ backgroundImage: "url(/images/guest-portal-desktop.webp)" }}
                        className="hidden md:block h-full bg-cover lg:bg-center md:bg-position-[75%] bg-position-[80%]"
                    />

                    <div className="block md:hidden h-full w-full bg-cover bg-bottom"
                        style={{ backgroundImage: "url(/images/guest-portal-mobile.webp)" }}
                    />
                </div>

                <div className='sm:px-10 px-5 h-full'>
                    <div className="container mx-auto h-full">
                        <div className="relative z-10 grid grid-cols-1 md:grid-cols-12 items-center gap-6 h-full">
                            <div className="md:col-span-9 lg:col-span-7">
                                <h1 className="heading-1 text-black lg:mt-0 md:-mt-20 mt-11">
                                    Schedule your Recording
                                </h1>

                                <p className='body-2 text-[#000000] font-light mt-4 lg:max-w-160'>
                                    Choose a convenient time for your session. Once confirmed, you will automatically
                                    receive the meeting link, calendar invite, and preparation guide.
                                </p>

                                {/* <BtnComponent btn_title={'Request A Feature'} btn_url={'#'}
                                    className="mt-6 py-1.5 pl-5 pr-2.5"
                                /> */}
                            </div>

                            <div className="md:col-span-3 lg:col-span-5" />
                        </div>
                    </div>
                </div>
            </section>

           

      

            {/* What To Expect Section */}
            <section className="sm:px-10 px-5">
                <div className="container mx-auto spacing">
                    <h4 className="heading-4 md:pb-10 pb-6 text-black">
                        What you will need before scheduling
                    </h4>

                    <div className={`grid grid-cols-1 md:rounded-[30px] bg-[#FFE8DC] py-7 md:py-12 
                        px-5 sm:px-8 lg:px-15 lg:grid-cols-12 gap-8 rounded-2xl`}
                    >
                        <div className="lg:col-span-6">
                            <h4 className="heading-4 text-black">Pre-Podcast Preparation</h4>

                            <div className="mt-6 space-y-6">
                                {TECHNICAL_SETUP?.map((item, index) => (
                                    <div key={index} className="flex items-center gap-5 body-1 text-black">
                                        <img src={item?.image} alt={item?.title} className="shrink-0" />
                                        <span>{item?.title}</span>
                                    </div>
                                ))}
                            </div>
                        </div>

                        <div className="lg:col-span-6 flex justify-center lg:justify-end">
                            <img src="/images/what-to-expect.webp" alt="Podcast Host" className="w-full h-auto" />
                        </div>
                    </div>
                </div>
            </section>

             {/* Schedule A Preliminary Call Section */}
            <section id="schedule-call" className="sm:px-10 px-5 scroll-mt-36">
                <div className="container mx-auto spacing">
                    <h4 className="heading-4 md:pb-10 pb-6 text-black">Schedule A Preliminary Call</h4>


                    <div className="rounded-2xl bg-[#DCF5FF] overflow-hidden lg:p-15 p-8 ">
                        <iframe src="https://calendly.com/occamspodcast/2" width="100%"
                            height="720px" frameBorder="0" style={{ borderRadius: '22px' }}></iframe>
                    </div>
                </div>
            </section>

            <GuestWave />

            <div className="spacing"></div>

            {/* Frequently asked questions Section */}
            <section className="sm:px-10 px-5">
                <div className="container mx-auto spacing">
                    <div className="grid grid-cols-12 lg:gap-10 gap-6">
                        <div className="col-span-12 lg:col-span-4">
                            <h4 className="heading-4 md:pb-10 pb-6 text-black">
                                Frequently asked questions
                            </h4>

                            <div className="mt-8 rounded-2xl bg-[#DCF5FF] px-6 py-7">
                                <h5 className="heading-5 text-[#000000]">
                                    Still have questions?
                                </h5>

                                <p className="body-1 mt-2 text-[#000000]">
                                    Can’t find the answer to your question? Book a call with us, and we&apos;ll be happy to help.
                                </p>

                                <div className="mt-5">
                                    <a href="#schedule-call" onClick={(event) => {
                                        event.preventDefault();
                                        document.getElementById('schedule-call')?.scrollIntoView({
                                            behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth',
                                            block: 'start',
                                        });
                                    }} className={`inline-flex flex-nowrap items-center
                                        gap-3 rounded-full cursor-pointer cta-1 justify-center whitespace-nowrap bg-[#F36B21]
                                        py-2 pl-5 pr-2.5 text-[#ffffff] hover:-translate-y-0.5 transition-all duration-300 
                                        ease-in-out hover:scale-[1.03]`}
                                    >
                                        <span className="whitespace-nowrap">Get in touch</span>
                                        <img src='/logo/phone-call-white.svg' alt="Button" className="h-auto w-max shrink-0" />
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div className="col-span-12 lg:col-span-8 lg:mt-0 mt-4">
                            <div className="flex flex-col gap-4">
                                {FAQ_ITEMS?.map((item, index) => {
                                    const isOpen = openIndex === index;

                                    return (
                                        <div key={index} className="rounded-2xl bg-[#FFE8DC] overflow-hidden">
                                            <button type="button" onClick={() => setOpenIndex(isOpen ? -1 : index)}
                                                className="w-full flex items-center gap-4 px-6 py-4 cursor-pointer"
                                            >
                                                <h6 className="heading-6 text-black text-start">
                                                    {item?.title}
                                                </h6>

                                                <div className={`shrink-0 transition-transform duration-300 ease-in-out 
                                                    ${isOpen ? "rotate-180" : "rotate-0"}`}
                                                >
                                                    <img src='/logo/arrow-down.png' alt="Arrow Down"
                                                        className='h-2.5 w-auto'
                                                    />
                                                </div>
                                            </button>

                                            <div className={`px-6 transition-all duration-500 ease-in-out overflow-hidden 
                                                ${isOpen ? "max-h-40 pb-5 opacity-100" : "max-h-0 pb-0 opacity-0"}`}
                                            >
                                                <p className={`body-1 text-[#000000] opacity-80 transition-all 
                                                    duration-500 ease-in-out ${isOpen ? "translate-y-0" : "-translate-y-2"}`}
                                                >
                                                    {item?.des}
                                                </p>
                                            </div>
                                        </div>
                                    );
                                })}
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </Fragment>
    )
}

export default GuestPortal 
