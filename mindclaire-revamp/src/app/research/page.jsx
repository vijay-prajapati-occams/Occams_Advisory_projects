"use client";

import BannerSection from '@/components/BannerSection'
import { ACADEMIC_APPOINTMENTS } from '@/utils/staticData'
import { PUBLICATIONS_DATA } from '@/utils/staticData'
import React, { Fragment } from 'react'

const Research = () => {
    return (
        <Fragment>
            <BannerSection label='Research' title="Publications, clinical trials, faculty appointments."
                description="For collaborators and institutions exploring work in pediatric psychiatric research."
                image="/images/research-banner.webp"
            />

            <section className="sm:px-10 px-5">
                <div className="container mx-auto spacing">
                    <h1 className="heading-3 text-primary">Publications</h1>

                    <div className="grid grid-cols-1 lg:grid-cols-12 gap-5 lg:gap-6 lg:mt-8 mt-6">
                        <div className="lg:col-span-6">
                            <img src="/images/publications.webp" alt="Publications" className="w-full h-max" />
                        </div>

                        <div className="lg:col-span-6 h-full flex flex-col justify-center">
                            <div className="grid grid-cols-1 gap-4">
                                {PUBLICATIONS_DATA.map((item, index) => (
                                    <div key={index} className={`group border-2 border-[#9974BF40] linear-background-secondary
                                        p-4 lg:p-6 transition-all duration-300 hover:-translate-y-1.5 hover:border-primary
                                        hover:shadow-[0_20px_45px_#4b107a1f] rounded-[20px]`}
                                    >
                                        <div className='flex sm:flex-row flex-col items-start gap-4'>
                                            <div className={`flex h-10 w-10 shrink-0 items-center justify-center caption
                                                rounded-full bg-primary text-white`}
                                            >
                                                0{index + 1}
                                            </div>

                                            <div>
                                                <h4 className="title-l text-primary max-w-140">{item?.title}</h4>
                                                <h4 className="mt-3 subtitle text-ink">{item?.subtitle}</h4>
                                                <p className="mt-1 body-m text-ink">{item?.description}</p>
                                            </div>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section className="sm:px-10 px-5">
                <div className="container mx-auto spacing">
                    <div className="sm:rounded-3xl sm:bg-white sm:p-6 lg:p-7.5">
                        <div className="grid grid-cols-1 items-stretch gap-5 lg:grid-cols-12 lg:gap-6">
                            <div className="lg:col-span-6">
                                <h6 className="caption uppercase text-primary">CLINICAL LEADERSHIP & TENURE</h6>
                                <h1 className="heading-3 text-primary mt-2">Academic Appointments</h1>

                                <div className="lg:mt-8 mt-6 flex flex-col gap-5">
                                    {ACADEMIC_APPOINTMENTS.map((item, index) => (
                                        <div key={index} className={`flex sm:items-center gap-4 rounded-2xl sm:bg-[#F9F3FB]
                                            p-6 transition-all duration-300 ease-in hover:shadow-lg sm:flex-row flex-col bg-white`}
                                        >
                                            <div className='flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-primary'>
                                                <img src={item.icon} alt={item?.title} className="h-6 w-6" />
                                            </div>

                                            <div>
                                                <h3 className="title-l text-primary">{item?.title}</h3>
                                                <p className="mt-2 subtitle text-ink">{item?.description}</p>
                                            </div>
                                        </div>
                                    ))}
                                </div>
                            </div>

                            <div className="flex flex-col gap-4 lg:col-span-6">
                                <div className="group relative overflow-hidden">
                                    <img src="/images/academic-main.webp" alt="Academic Institution"
                                        className="h-max w-full rounded-3xl"
                                    />
                                </div>

                                <div className="grid grid-cols-1 gap-4 xl:grid-cols-2">
                                    <div className="group overflow-hidden">
                                        <img src="/images/academic-research.webp" alt="Academic Research"
                                            className="h-max w-full rounded-3xl"
                                        />
                                    </div>

                                    <div className="group overflow-hidden">
                                        <img src="/images/academic-neuroscience.webp" alt="Neuroscience Research"
                                            className="h-max w-full rounded-3xl"
                                        />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section className="sm:px-10 px-5">
                <div className="container mx-auto spacing">
                    <div className="rounded-[20px] bg-[#F3EEF9] p-7 lg:p-10">
                        <div className="rounded-[20px] border border-dashed border-[#5C2D8D] p-6 lg:p-7.5">
                            <h3 className="heading-4 text-primary">Collaborations</h3>

                            <p className="mt-2 body-l text-ink">
                                [Section optional - include only if a collaborator/partner list is confirmed]
                            </p>
                        </div>
                    </div>
                </div>
            </section>
        </Fragment>
    )
}

export default Research