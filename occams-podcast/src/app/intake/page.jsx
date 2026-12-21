"use client";

import { FAQ_ITEMS, GUEST_JOURNEY, TECHNICAL_SETUP } from '@/utils/staticData';
import Link from 'next/link';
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
                                <h1 className="heading-1 text-black lg:mt-0 md:-mt-20 mt-15">
                                    Share your details
                                </h1>

                                <p className='body-2 text-[#000000] font-light mt-4 lg:max-w-160'>
                                    Your details will help our team tag you and write a curated description to help us amplify this conversation.
                                </p>

                            </div>

                            <div className="md:col-span-3 lg:col-span-5" />
                        </div>
                    </div>
                </div>
            </section>

            <GuestWave />

            <div className="spacing"></div>

        </Fragment>
    )
}


export default GuestPortal