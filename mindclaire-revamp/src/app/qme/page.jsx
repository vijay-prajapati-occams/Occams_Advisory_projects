"use client";

import React, { Fragment } from 'react'
import BannerSection from '@/components/BannerSection'
import { QME_STEPS } from '@/utils/staticData';

const QME = () => {
    return (
        <Fragment>
            <BannerSection label='QME' title="Independent evaluations for California workers' comp."
                description="From initial referral through report delivery, for attorneys, adjusters, and applicants."
                image="/images/research-banner.webp"
            />

            <section className="sm:px-10 px-5">
                <div className="container mx-auto spacing">
                    <h6 className="caption uppercase text-primary">QME OVWERVIEW</h6>
                    <h1 className="heading-3 text-primary mt-2">Dr. Ritu's work as a Qualified Medical Evaluator.</h1>

                    <p className='mt-5 body-l tetx-ink'>
                        Dr. Ritu is a Qualified Medical Evaluator certified through the California Division of Workers' Compensation.
                        <br />
                        She provides independent, evidence-based psychiatric evaluations for workers' compensation cases.
                    </p>

                    <div className="mt-8 grid grid-cols-1 gap-5 lg:gap-6 md:grid-cols-2">
                        {QME_STEPS.map((item, index) => (
                            <div key={index} className={`group rounded-3xl border-2 border-[#9974BF40] linear-background-secondary
                                p-6 lg:p-7.5 transition-all duration-300 hover:-translate-y-1.5 hover:border-primary
                                hover:shadow-[0_20px_45px_#4b107a1f]`}
                            >
                                <div className='flex items-center gap-4'>
                                    <div className={`flex h-16 w-16 items-center justify-center rounded-full bg-primary transition-all 
                                        duration-300 ease-in group-hover:scale-110 shrink-0`}
                                    >
                                        <img src={item?.icon} alt={item?.title} className="h-max w-max" />
                                    </div>

                                    <h3 className="heading-4 text-primary">{item?.title}</h3>
                                </div>

                                <p className="mt-5 body-m text-ink">{item?.description}</p>
                            </div>
                        ))}
                    </div>
                </div>
            </section>
        </Fragment>
    )
}

export default QME