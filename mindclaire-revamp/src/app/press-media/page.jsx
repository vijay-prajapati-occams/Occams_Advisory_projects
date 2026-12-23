"use client";

import Link from 'next/link';
import BannerSection from '@/components/BannerSection'
import React, { Fragment } from 'react'
import { FaArrowRight } from 'react-icons/fa6';
import { PRESS_MEDIA } from '@/utils/pressMediaData';

const PressMedia = () => {
    return (
        <Fragment>
            <BannerSection label='Press and media' title="Dr. Ritu in the Press" image="/images/press-meddia-banner.webp"
                description={`Feature interviews, contributor essays, and press coverage of Dr. Ritu's clinical work, spanning 
                national outlets, medical publications, and select public conversations.`}
            />

            <section className="sm:px-10 px-5">
                <div className="container mx-auto spacing">
                    <div className="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                        {PRESS_MEDIA.map((press_media, index) => (
                            <div key={index} className={`group flex h-full flex-col rounded-3xl border border-[#9974BF40] p-5 
                                lg:p-6 ease-in bg-white transition-all duration-500 hover:-translate-y-2 hover:shadow-md`}
                            >
                                <div className="relative overflow-hidden rounded-[18px]">
                                    <img className="h-max w-max" src={press_media?.image} alt={press_media?.title} />
                                </div>

                                <h3 className="mt-5 heading-5 text-primary-hover line-clamp-3">{press_media?.title}</h3>
                                <p className="mt-5 body-m text-ink line-clamp-5">{press_media?.short_description}</p>

                                <div className="mt-auto pt-6 title-m text-primary">
                                    <Link href={`/press-media/${press_media?.slug}`} target='_blank' className={`group/readmore inline-flex 
                                        items-center gap-2 relative whitespace-nowrap transition-colors duration-300`}
                                    >
                                        Read More
                                        <FaArrowRight className="mt-0.5" size={15} />

                                        <span className={`absolute -bottom-1 left-0 h-0.5 w-0 bg-primary transition-all
                                            duration-500 ease-in group-hover/readmore:w-full`}
                                        />
                                    </Link>
                                </div>
                            </div>
                        ))}
                    </div>
                </div>
            </section>
        </Fragment>
    )
}

export default PressMedia