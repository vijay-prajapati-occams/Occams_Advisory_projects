"use client";

import Link from 'next/link';
import BannerSection from '@/components/BannerSection'
import React, { Fragment } from 'react'
import { FaArrowRight } from 'react-icons/fa6';
import { EVENTS_DATA } from '@/utils/eventData';

const Events = () => {
    return (
        <Fragment>
            <BannerSection label='Event' title='Populated per event, e.g. "Medication & Supplement Safety"'
                image="/images/event-banner.webp" description="who it's with, and the date/location"
            />

            <section className="sm:px-10 px-5">
                <div className="container mx-auto spacing">
                    <div className="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                        {EVENTS_DATA.map((event, index) => (
                            <div key={index} className={`group flex h-full flex-col rounded-3xl border border-[#9974BF40] p-5 
                                lg:p-6 bg-white transition-all duration-500 hover:-translate-y-2 ease-in hover:shadow-md`}
                            >
                                <div className="relative overflow-hidden">
                                    <img className="h-max w-max rounded-[18px]" src={event?.image} alt={event?.title} />
                                </div>

                                <h3 className="mt-5 heading-5 text-primary line-clamp-3">{event?.title}</h3>
                                <p className="mt-5 body-m text-ink line-clamp-5">{event?.short_description}</p>

                                <div className="mt-auto pt-6 title-m text-primary">
                                    <Link href={`/events/${event?.slug}`} target='_blank' className={`group/readmore inline-flex 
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

export default Events