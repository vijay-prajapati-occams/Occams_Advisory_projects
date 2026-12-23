"use client";

import { DIGITAL_STEP } from '@/utils/staticData'
import React, { Fragment } from 'react'

const FreeDigital = () => {
    return (
        <section className="sm:px-15 px-7.5">
            <div className="container mx-auto">
                <h2 className="text-center text-h1 text-h1-bold text-[#F47B39]">
                    Get Your Free Digital Health Report
                </h2>

                <p className="text-center text-body-2 mt-5 text-[#6C6C6C]">
                    Discover how your website, SEO, ads, and online reputation are performing - instantly.
                </p>

                <div className="mt-10 grid grid-cols-1 lg:grid-cols-3 md:gap-10 gap-7">
                    {DIGITAL_STEP.map((item, index) => (
                        <div key={index} className="relative">
                            <div className={`relative md:min-h-40 min-h-35 overflow-hidden rounded-[20px] bg-[#f8efea] 
                                sm:py-9 py-7 shadow-primary sm:pl-8 pl-6 sm:pr-11 pr-9 flex
                                items-center xl:gap-10 gap-8`}
                            >
                                <div className='flex flex-col gap-0.5'>
                                    <p className="text-page-nav text-[#F47B39]">Step</p>
                                    <span className="text-h2 text-[#0D0D0D]">{item.step}</span>
                                </div>

                                <h3 className="text-subheadline text-subheadline-medium lg:max-w-45 max-w-38.5 text-[#0D0D0D]">
                                    {item.title}
                                </h3>

                                <span className={`text-[150px] tracking-[-0.09em] absolute -bottom-22 
                                    right-8 font-bold text-[#F47B3921]`}
                                >
                                    {item.bgNumber}
                                </span>
                            </div>

                            {index !== DIGITAL_STEP?.length - 1 && (
                                <Fragment>
                                    <div className="absolute -right-15 top-1/2 z-10 hidden lg:flex items-center">
                                        <span className="h-2.5 w-2.5 rounded-full bg-[#F47B39]" />
                                        <span className="h-0.5 w-15 bg-black" />
                                        <span className="h-2.5 w-2.5 rounded-full bg-[#F47B39]" />
                                    </div>

                                    <div className={`absolute md:left-1/2 left-[15%] md:-bottom-15 -bottom-13.5 z-10 flex flex-col 
                                        items-center lg:hidden`}
                                    >
                                        <span className="h-2.5 w-2.5 rounded-full bg-[#F47B39]" />
                                        <span className="h-15 w-0.5 bg-black" />
                                        <span className="h-2.5 w-2.5 rounded-full bg-[#F47B39]" />
                                    </div>
                                </Fragment>
                            )}
                        </div>
                    ))}
                </div>
            </div>
        </section>
    )
}

export default FreeDigital