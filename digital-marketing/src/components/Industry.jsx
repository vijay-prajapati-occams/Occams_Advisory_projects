"use client";

import React from 'react'
import { AWARDS_DATA } from '@/utils/staticData';

const Industry = () => {
    const all_awards = [...AWARDS_DATA, ...AWARDS_DATA];

    return (
        <section className="sm:px-15 px-7.5">
            <div className="container mx-auto">
                <h2 className="text-center text-h2 font-bold text-[#F47B39]">
                    Recognized by leading industry publications
                </h2>

                <div className="relative mt-5 overflow-hidden marquee-mask">
                    <div className="marquee flex w-max items-center">
                        {all_awards?.map((item, index) => (
                            <div key={index} className="flex items-center justify-center px-6 sm:px-8">
                                <img src={item?.src} alt={item?.title}
                                    className="grayscale transition duration-300 hover:opacity-100"
                                />
                            </div>
                        ))}
                    </div>
                </div>
            </div>
        </section>
    )
}

export default Industry