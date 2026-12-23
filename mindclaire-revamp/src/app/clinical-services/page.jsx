"use client";

import React, { Fragment } from 'react'
import BannerSection from '@/components/BannerSection'
import { APPOINTMENTS_DATA } from '@/utils/staticData'
import { CLINICAL_SERVICES } from '@/utils/staticData'
import ConditionsTreated from '@/components/ConditionsTreated';

const ClinicalServices = () => {
    return (
        <Fragment>
            <BannerSection label='Clinical Services' title="Evaluation, medication, & psychotherapy, personalized."
                description="For children, teens, young adults, and the parents supporting them."
                image="/images/clinical-banner.webp"
            />

            <section className="sm:px-10 px-5">
                <div className="container mx-auto spacing">
                    <h1 className="heading-3 text-primary">Clinical Services</h1>

                    <div className="grid grid-cols-1 gap-5 lg:gap-6 md:grid-cols-2 xl:grid-cols-3 mt-6 lg:mt-8">
                        {CLINICAL_SERVICES.map((item, index) => (
                            <div key={index} className={`group rounded-3xl border-2 border-[#9974BF40] linear-background-secondary
                                p-6 lg:p-7.5 transition-all duration-300 hover:-translate-y-1.5 hover:border-primary
                                hover:shadow-[0_20px_45px_#4b107a1f]`}
                            >
                                <div className='mb-8 flex h-18 w-18 items-center justify-center rounded-full bg-primary'>
                                    <img src={item?.icon} alt={item?.title} className="h-max w-max" />
                                </div>

                                <h4 className="heading-4 text-ink">{item?.title}</h4>
                                <p className="mt-4 body-m text-ink">{item?.description}</p>
                            </div>
                        ))}
                    </div>
                </div>
            </section>

            <section className="sm:px-10 px-5">
                <div className="container mx-auto spacing relative z-10 overflow-hidden">
                    <ConditionsTreated />
                </div>
            </section>

            <section className="sm:px-10 px-5">
                <div className="container mx-auto spacing relative z-10">
                    <h1 className="heading-3 text-primary text-center">New Patient Intake</h1>

                    <p className='body-m text-ink max-w-280 mt-5 mx-auto text-center'>
                        New patients begin with a free 15-minute consultation to discuss goals and confirm fit before scheduling. Patients are asked
                        to review the fee structure below beforehand, since Dr. Ritu is out-of-network and does not bill insurance directly. From there,
                        patients move into the 90-minute (or 120-minute, where applicable) initial evaluation, followed by a personalized treatment plan.
                    </p>

                    <div className="mt-10 hidden overflow-hidden rounded-3xl bg-white md:block">
                        <div className="grid grid-cols-[1.8fr_0.7fr_0.7fr] bg-[#eee6f7] px-6 py-4 gap-5 lg:gap-6">
                            <h6 className="overline text-primary">Appointment Type</h6>
                            <h6 className="overline text-primary">Duration</h6>
                            <h6 className="overline text-primary text-right">Professional Fee</h6>
                        </div>

                        {APPOINTMENTS_DATA?.map((item, index) => (
                            <div key={index} className={`grid grid-cols-[1.8fr_0.7fr_0.7fr] items-center border-b border-lavender 
                                px-6 py-5 last:border-b-0 gap-5 lg:gap-6`}
                            >
                                <div className="">
                                    <h3 className="title-m text-primary">{item?.title}</h3>
                                    <p className="mt-1 body-s text-primary/80 max-w-130">{item.description}</p>
                                </div>

                                <div className="flex items-center gap-2.5 subtitle text-ink">
                                    <img src='/icons/clock.png' alt='Clock' className='h-max w-max' />
                                    <span>{item?.duration}</span>
                                </div>

                                <p className="text-right body-l text-primary">{item?.cost}</p>
                            </div>
                        ))}
                    </div>

                    <div className="mt-8 grid gap-4 md:hidden">
                        {APPOINTMENTS_DATA.map((item, index) => (
                            <div key={index} className="rounded-3xl border border-lavender bg-white px-6 py-5">
                                <h3 className="title-m text-primary">{item?.title}</h3>
                                <p className="mt-1 body-s text-primary/80">{item.description}</p>

                                <div className="mt-5 flex items-center justify-between gap-4 border-t border-lavender pt-4">
                                    <div className="flex items-center gap-2.5 subtitle text-ink">
                                        <img src='/icons/clock.png' alt='Clock' className='h-max w-max' />
                                        <span>{item?.duration}</span>
                                    </div>

                                    <p className="text-right body-m text-primary">{item?.cost}</p>
                                </div>
                            </div>
                        ))}
                    </div>

                    <div className={`group rounded-3xl border-2 border-[#9974BF40] linear-background-secondary gap-5 sm:flex-row flex-col
                        p-6 lg:p-7.5 transition-all duration-300 ease-in hover:border-primary flex sm:items-center lg:mt-8 mt-6`}
                    >
                        <div className={`flex h-18 w-18 items-center justify-center rounded-full bg-primary
                            transition-all duration-300 ease-in group-hover:scale-110 shrink-0`}
                        >
                            <img src='/icons/forbes.png' alt='Superbills' className="h-max w-max" />
                        </div>

                        <div>
                            <h4 className="title-m text-primary">Superbill & Insurance Reimbursement Information</h4>
                            <p className="mt-1 title-s text-primary/80">
                                Dr. Ritu is an out-of-network provider. Superbills are provided for patients seeking out-of-network reimbursement.
                            </p>
                        </div>
                    </div>
                </div>
            </section>
        </Fragment>
    )
}

export default ClinicalServices