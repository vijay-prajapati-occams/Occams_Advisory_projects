"use client";

import Link from 'next/link';
import React, { Fragment } from 'react'
import Button from '@/components/ui/Button';
import BannerSection from '@/components/BannerSection'
import { FaLinkedinIn, FaFacebookF } from "react-icons/fa";
import { PARENTS_CAREGIVERS } from '@/utils/resourcesData';
import { RESOURCE_GROUPS } from '@/utils/resourcesData';
import { PATIENTS } from '@/utils/resourcesData';

const Resources = () => {
    return (
        <Fragment>
            <BannerSection label='Resources' title='Practical guidance for parents, caregivers.' image="/images/resources-banner.webp"
                description="Wellness Wednesday posts on early signs of anxiety or ADHD, screen time limits, and everyday parenting questions."
            />

            <section className="sm:px-10 px-5">
                <div className="container mx-auto spacing">
                    <div className='pb-12.5 body-m text-ink max-w-6xl mx-auto text-center'>
                        Welcome to MindClaire  a space dedicated to restoring mind, body, and spirit balance. As a board-certified psychiatrist
                        specializing in child, adolescent, and adult care, I offer compassionate, expert support to help you and your family navigate
                        life’s mental health challenges. Whether you're facing depression, anxiety, ADHD, insomnia, or autism or simply seeking to enhance
                        emotional well-being, these resources are designed to empower, educate, and support you at every step of your journey.
                    </div>

                    <h1 className="heading-3 text-primary text-center">Wellness Wednesday & Social Media Resources</h1>

                    <div className="grid grid-cols-1 lg:grid-cols-12 gap-5 lg:gap-6 items-center lg:mt-8 mt-6">
                        <div className="lg:col-span-5">
                            <img src="/images/resources.webp" alt="Dr. Ritu Goel" className="w-full h-max" />
                        </div>

                        <div className="lg:col-span-7 h-full flex flex-col justify-center body-m text-ink">
                            <p>
                                At MindClaire, we regularly share integrative strategies and wellness insights across our social
                                media platforms. Join our community for:
                            </p>

                            <ul className="mt-3 list-disc space-y-2 pl-5">
                                <li>Guidance on recognizing early signs of anxiety, depression, ADHD, and autism in children and teens</li>
                                <li>Practical tips for promoting emotional regulation and well-being at home</li>
                                <li>Mindfulness practices, self-care routines, and tools for everyday balance</li>
                                <li>Parenting support and communication strategies tailored to developmental needs</li>
                                <li>Resources to help you know when to seek professional help.</li>
                            </ul>

                            <div className="flex sm:flex-row flex-col gap-5 mt-5">
                                <Link href="https://www.linkedin.com/company/mindclaire/" target="_blank" rel="noopener noreferrer"
                                    className={`flex min-h-14 items-center justify-center gap-3 rounded-full border border-primary pr-2
                                    transition-all text-primary duration-300 ease-in hover:bg-primary hover:text-white w-max pl-6`}
                                >
                                    <span className="button">Follow now</span>

                                    <span className="flex h-11 w-11 items-center justify-center rounded-full bg-[#0A66C2] text-white">
                                        <FaLinkedinIn size={25} />
                                    </span>
                                </Link>

                                <Link href="https://www.facebook.com/people/MindClaire/61560276094752/" target="_blank" rel="noopener noreferrer"
                                    className={`flex min-h-14 items-center justify-center gap-3 rounded-full border border-primary pr-2
                                    transition-all text-primary duration-300 ease-in hover:bg-primary hover:text-white w-max pl-6`}
                                >
                                    <span className="button">Follow now</span>

                                    <span className="flex h-11 w-11 items-center justify-center rounded-full bg-[#1877F2] text-white">
                                        <FaFacebookF size={25} />
                                    </span>
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section className="sm:px-10 px-5">
                <div className="container mx-auto spacing">
                    <h1 className="heading-3 text-primary">For Parents & Caregivers</h1>

                    <div className="grid grid-cols-1 gap-5 lg:gap-6 md:grid-cols-2 lg:mt-8 mt-6">
                        {PARENTS_CAREGIVERS?.map((resource, index) => (
                            <div key={index} className={`group flex h-full flex-col rounded-3xl border border-[#9974BF40] p-5 ease-in
                               lg:p-6 bg-white transition-all duration-500 hover:-translate-y-2 justify-between hover:shadow-md`}
                            >
                                <div className="relative overflow-hidden">
                                    <img className="h-max w-max rounded-[18px]" src={resource?.image} alt={resource?.title} />

                                    <h3 className="heading-5 text-accent mt-5">{resource?.title}</h3>

                                    <ul className="mt-3 list-disc space-y-2 pl-5">
                                        {resource?.ul?.map((data, idx) => (
                                            <li key={idx} className="body-m text-ink">
                                                {data}
                                            </li>
                                        ))}
                                    </ul>
                                </div>

                                <Button href={resource?.href} target='_blank' size='sm' className='w-max mt-5'>
                                    Visit now
                                </Button>
                            </div>
                        ))}
                    </div>
                </div>
            </section>

            <section className="sm:px-10 px-5">
                <div className="container mx-auto spacing">
                    <h1 className="heading-3 text-primary">For Patients</h1>

                    <div className="grid grid-cols-1 gap-5 lg:gap-6 md:grid-cols-2 lg:mt-8 mt-6">
                        {PATIENTS?.map((resource, index) => (
                            <div key={index} className={`group flex h-full flex-col rounded-3xl border border-[#9974BF40] p-5 lg:p-6
                                transition-all bg-white duration-500 hover:-translate-y-2 ease-in hover:shadow-md justify-between`}
                            >
                                <div className="relative overflow-hidden">
                                    <img className="h-max w-max rounded-[18px]" src={resource?.image} alt={resource?.title} />

                                    <h3 className="heading-5 text-accent mt-5">{resource?.title}</h3>

                                    <ul className="mt-3 list-disc space-y-2 pl-5">
                                        {resource?.ul?.map((data, idx) => (
                                            <li key={idx} className="body-m text-ink">
                                                {data}
                                            </li>
                                        ))}
                                    </ul>
                                </div>

                                <Button href={resource?.href} target='_blank' size='sm' className='w-max mt-5'>
                                    Visit now
                                </Button>
                            </div>
                        ))}
                    </div>
                </div>
            </section>

            <section className="sm:px-10 px-5">
                <div className="container mx-auto spacing">
                    <h1 className="heading-3 text-primary">Trusted External Resources</h1>

                    {RESOURCE_GROUPS?.map((data, index) => (
                        <div key={index} className={index === 0 ? "lg:mt-8 mt-6" : "pt-12.5"}>
                            <h2 className="heading-4 text-accent">{data?.title}</h2>

                            <div className="mt-5 grid grid-cols-1 gap-5 lg:gap-6 md:grid-cols-2">
                                {data?.items?.map((item, idx) => (
                                    <div key={idx} className={`group rounded-2xl border-2 border-[#9974BF40] bg-white p-5 lg:p-8 
                                        transition-all duration-300 ease-in hover:-translate-y-1.5 hover:border-primary
                                        hover:shadow-md flex sm:flex-row flex-col gap-5 lg:gap-6 sm:items-center`}
                                    >
                                        <img src={item?.image} alt={item?.title} className="h-36 w-max shrink-0" />

                                        <div>
                                            <h4 className="title-l text-ink">{item?.title}</h4>
                                            <Button size='sm' className='w-max mt-5' href={item?.href} target='_blank'>
                                                Visit now
                                            </Button>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </div>
                    ))}
                </div>
            </section>

            <section className="sm:px-10 px-5">
                <div className="container mx-auto pb-12.5">
                    <p className='heading-3 font-normal'>
                        Explore these resources and take the next step in your mental wellness journey. If you need personalized guidance,
                        our team at MindClaire is here to help.
                    </p>
                </div>
            </section>
        </Fragment>
    )
}

export default Resources