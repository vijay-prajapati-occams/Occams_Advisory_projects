"use client";

import Link from "next/link";
import { Fragment, useState } from "react";
import Profile from "@/components/Profile";
import { METHODOLOGY_STEPS } from "@/utils/staticData";
import Button from "@/components/ui/Button";
import { FaArrowRight } from "react-icons/fa6";
import { FaArrowRightLong } from "react-icons/fa6";
import { FAQS, PUBLICATIONS } from "@/utils/staticData";
import { BLOGS } from "@/utils/blogsData";
import { WORK_AREAS, SERVICE_LINKS, TAGS } from "@/utils/staticData";
import ConditionsTreated from "@/components/ConditionsTreated";
import HomeBanner2 from "@/components/HomeBanner2";

const Home = () => {
    const [activeFaq, setActiveFaq] = useState(0);

    return (
        <Fragment>
            <HomeBanner2 />

            <section className="sm:px-10 px-5 lg:pt-12.5">
                <div className="container mx-auto spacing">
                    <Profile />
                </div>
            </section>

            <section className="sm:px-10 px-5">
                <div className="container mx-auto spacing relative z-10 overflow-hidden">
                    <ConditionsTreated />
                </div>
            </section>

            <section className="sm:px-10 px-5">
                <div className="container mx-auto spacing relative z-10 overflow-hidden">
                    <h6 className="caption text-primary">HOW IT WORKS</h6>
                    <h2 className="mt-2 heading-3 text-primary">Mindclaire Methodology</h2>

                    <div className="sm:mt-8 mt-4 grid grid-cols-1 lg:grid-cols-12 gap-5 lg:gap-6">
                        <div className="relative lg:col-span-5 md:order-0 order-1">
                            <div className='group relative w-full overflow-hidden rounded-3xl'>
                                <img src="/images/mindclaire-methodology.webp" alt="Mindclaire Methodology" className="w-max h-max" />

                                <div className="absolute top-0 left-0 right-0 z-10 px-7 lg:px-10 pt-7 lg:pt-10">
                                    <Button size="sm" disableHover># Clinical Services</Button>
                                </div>

                                <div className="absolute bottom-0 left-0 right-0 z-10 px-7 lg:px-10 pb-7 lg:pb-10">
                                    <h3 className="heading-2 text-primary">
                                        Your Path <br />  to Wellness
                                    </h3>
                                </div>
                            </div>
                        </div>

                        <div className="flex flex-col lg:col-span-7 justify-center lg:gap-8 gap-5">
                            {METHODOLOGY_STEPS.map((item, index) => (
                                <Fragment key={index}>
                                    <div className='flex items-center gap-4 sm:gap-7 sm:mt-0 mt-3'>
                                        <div className={`flex h-12 w-12 items-center justify-center rounded-full bg-primary
                                            heading-3 text-white sm:h-14 sm:w-14 shrink-0`}
                                        >
                                            {index + 1}
                                        </div>

                                        <div className="text-ink">
                                            <h3 className="heading-5">{item?.title}</h3>
                                            <p className="body-m mt-1.5 max-w-175 sm:flex hidden">{item?.description}</p>
                                        </div>
                                    </div>

                                    <p className="body-m flex sm:hidden">{item?.description}</p>
                                </Fragment>
                            ))}
                        </div>
                    </div>
                </div>
            </section>

            {/* Clinical Leadership */}
            <section className="sm:px-10 px-5 sm:bg-transparent bg-[#2C044B]">
                <div className="container mx-auto sm:pt-0 pt-12.5">
                    <div className={`relative overflow-hidden sm:rounded-3xl bg-cover lg:bg-center bg-no-repeat
                        sm:bg-[url('/images/clinical-leadership-bg.webp')] sm:bg-position-[85%_center]`}
                    >
                        <div className="grid grid-cols-1 gap-5 lg:gap-6 lg:grid-cols-12">
                            <div className="flex flex-col relative lg:col-span-4 xl:col-span-5 items-center justify-end lg:order-0 order-1">
                                <img src="/images/clinical-leadership.webp" alt="Clinical Leadership"
                                    className="w-max lg:h-auto object-cover xl:relative lg:absolute xl:left-0 lg:left-5 sm:h-100 h-auto"
                                />
                            </div>

                            <div className={`relative overflow-hidden lg:col-span-8 xl:col-span-7 sm:px-6 lg:px-7.5 
                                sm:py-8 lg:py-12 flex flex-col h-full`}
                            >
                                <h6 className="caption uppercase text-white">The Foundation</h6>
                                <h1 className="mt-2 heading-3 text-white">Clinical Leadership</h1>

                                <p className="mt-6 max-w-160 body-m text-lavender">
                                    Dr. Ritu Goel is a double board-certified psychiatrist with 20+ years of practice across three continents.
                                    Her work spans clinical care, research, medico-legal evaluation, and advisory roles with a focus on bringing
                                    clarity to complex mental health decisions.
                                </p>

                                <p className="mt-3 max-w-160 body-m text-lavender">
                                    She integrates evidence-based psychiatry with a broader understanding of biological, psychological, and lifestyle
                                    factors and brings a clinician's lens to the responsible integration of AI in mental health care.
                                </p>

                                <div className="my-5 flex max-w-175 flex-wrap gap-4">
                                    {TAGS.map((tag, index) => (
                                        <Button size="sm" key={index} variant="secondary" disableHover
                                            className="border border-[#F5F4F8] bg-transparent text-[#F5F4F8] font-normal"
                                        >
                                            {tag}
                                        </Button>
                                    ))}
                                </div>

                                <Button size="md" withArrow variant="secondary" className="w-max">
                                    Read The Challenge
                                </Button>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {/* Areas of Works */}
            <section className="sm:px-10 px-5">
                <div className="container mx-auto spacing">
                    <h6 className="caption text-center">CONSULTING</h6>
                    <h1 className="mt-2 heading-3 text-center">Areas of Works</h1>

                    <div className="grid grid-cols-1 gap-5 lg:gap-6 md:grid-cols-2 lg:grid-cols-3 mt-6 lg:mt-8">
                        {WORK_AREAS.map((item, index) => (
                            <div key={index} className={`group rounded-3xl border-2 border-[#9974BF40] linear-background-secondary
                                p-6 lg:p-7.5 transition-all duration-300 hover:-translate-y-1.5 hover:border-primary
                                hover:shadow-[0_20px_45px_#4b107a1f] ease-in`}
                            >
                                <div className={`mb-6 flex h-18 w-18 items-center justify-center rounded-full bg-primary
                                    transition-all duration-300 ease-in group-hover:scale-110`}
                                >
                                    <img src={item?.icon} alt={item?.title} className="h-max w-max" />
                                </div>

                                <h4 className="heading-4 text-ink">{item?.title}</h4>
                                <p className="mt-3 body-m text-ink">{item?.description}</p>
                            </div>
                        ))}
                    </div>
                </div>
            </section>

            {/* Gallery */}
            <section className="sm:px-10 px-5 relative overflow-hidden">
                <div className="container relative z-10 mx-auto spacing">
                    <h1 className="heading-3">Gallery</h1>

                    <div className="mt-4 flex flex-wrap gap-4">
                        <Button size="md">Advisory and leadership</Button>
                        <Button size="md" variant="secondary">Speaking & Conference</Button>
                    </div>

                    <div className="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-12 lg:grid-rows-[420px_420px]">
                        <div className="group relative overflow-hidden rounded-3xl lg:col-span-3 lg:row-span-1">
                            <img src='/images/gallery-01.webp' alt='Institute of Absolute Intelligence'
                                className="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                            />

                            <div className="absolute bottom-0 left-0 p-6">
                                <p className="subtitle text-white">Institute of Absolute Intelligence</p>
                            </div>
                        </div>

                        <div className="group relative overflow-hidden rounded-3xl lg:col-span-5 lg:row-span-1">
                            <img src='/images/gallery-02.webp' alt='Institute of Absolute Intelligence'
                                className="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                            />

                            <div className="absolute bottom-0 left-0 p-6">
                                <p className="subtitle text-white">Institute of Absolute Intelligence</p>
                            </div>
                        </div>

                        <div className="group relative overflow-hidden rounded-3xl lg:col-span-4 lg:row-span-1">
                            <img src='/images/gallery-03.webp' alt="TiE Global · Women's Roundtable"
                                className="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                            />

                            <div className="absolute bottom-0 left-0 p-6">
                                <p className="subtitle text-white">TiE Global · Women's Roundtable</p>
                            </div>
                        </div>

                        <div className="group relative overflow-hidden rounded-3xl lg:col-span-3">
                            <img src='/images/gallery-04.webp' alt='TIE Global · Advisory Round Table'
                                className="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                            />

                            <div className="absolute bottom-0 left-0 p-6">
                                <p className="subtitle text-white">TIE Global · Advisory Round Table</p>
                            </div>
                        </div>

                        <div className="group relative overflow-hidden rounded-3xl lg:col-span-3">
                            <img src='/images/gallery-05.webp' alt='TIE Global · Advisory Round Table'
                                className="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                            />

                            <div className="absolute bottom-0 left-0 p-6">
                                <p className="subtitle text-white">TIE Global · Advisory Round Table</p>
                            </div>
                        </div>

                        <div className="group relative overflow-hidden rounded-3xl lg:col-span-3">
                            <img src='/images/gallery-06.webp' alt='International Leadership Reception'
                                className="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                            />

                            <div className="absolute bottom-0 left-0 p-6">
                                <p className="subtitle text-white">International Leadership Reception</p>
                            </div>
                        </div>

                        <div className="grid gap-4 lg:col-span-3 lg:grid-rows-2">
                            <div className="group relative overflow-hidden rounded-[22px]">
                                <img src='/images/gallery-07.webp' alt='Institute of Absolute Intelligence'
                                    className="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                                />

                                <div className="absolute bottom-0 left-0 p-6">
                                    <p className="subtitle text-white">Institute of Absolute Intelligence</p>
                                </div>
                            </div>

                            <div className="group relative overflow-hidden rounded-[22px]">
                                <img src='/images/gallery-08.webp' alt="CHOC Children's Hospital"
                                    className="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                                />

                                <div className="absolute bottom-0 left-0 p-6">
                                    <p className="subtitle text-white">CHOC Children's Hospital</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {/* Get in Touch */}
            <section className="sm:px-10 px-5">
                <div className="container mx-auto spacing">
                    <h6 className="caption uppercase text-primary">Get in Touch</h6>
                    <h1 className="mt-2 heading-3 text-primary">
                        Whether you're a family, an organization, <br /> or a collaborator
                    </h1>

                    <div className={`grid grid-cols-1 lg:grid-cols-12 gap-5 lg:gap-6 items-center md:bg-white 
                        md:p-6 lg:p-7.5 rounded-3xl mt-6 lg:mt-8`}
                    >
                        <div className="lg:col-span-6 flex flex-col gap-4">
                            {SERVICE_LINKS.map((item, index) => (
                                <Link href="#" key={index} className={`group flex items-center rounded-3xl bg-white
                                    px-6 py-4.5 shadow-[0px_10.95px_43.78px_0px_#0000000D] w-full hover:shadow-lg
                                    transition-all duration-300 hover:-translate-y-1 ease-in `}
                                >
                                    <div className="flex sm:flex-row flex-col sm:items-center gap-4 w-full">
                                        <div className="flex h-16 w-16 items-center justify-center rounded-full bg-primary shrink-0">
                                            <img src={item?.icon} alt={item?.title} className="h-max w-max" />
                                        </div>

                                        <div className="w-full">
                                            <h3 className="heading-6 text-ink">{item?.title}</h3>
                                            <div className="body-m flex items-center justify-between gap-5">
                                                <p className="mt-1 text-ink sm:max-w-full max-w-50">{item?.subtitle}</p>
                                                <FaArrowRightLong className="text-primary mt-1 shrink-0" />
                                            </div>
                                        </div>
                                    </div>
                                </Link>
                            ))}
                        </div>

                        <div className="lg:col-span-6 h-full flex flex-col justify-center">
                            <div className="rounded-3xl border-2 border-[#9974BF40] linear-background-secondary p-6 lg:p-7.5">
                                <Link href='/' aria-label="Home">
                                    <img src='/logo/mindclaire-logo.svg' alt='Mindclaire Logo' className='h-max w-max mb-8 shrink-0' />
                                </Link>

                                <div className="space-y-5">
                                    <div className="flex items-center gap-3">
                                        <div className="flex h-14 w-14 items-center justify-center rounded-full bg-primary shrink-0">
                                            <img src="/icons/location.png" alt='Location' className="h-max w-max" />
                                        </div>

                                        <p className="subtitle text-ink">
                                            5150 E, Paciefic Coast Hwy,2nd Floor Long Beach, CA 90804
                                        </p>
                                    </div>

                                    <div className="flex items-center gap-3">
                                        <div className="flex h-14 w-14 items-center justify-center rounded-full bg-primary shrink-0">
                                            <img src="/icons/telephone.png" alt='Telephone' className="h-max w-max" />
                                        </div>

                                        <p className="subtitle text-ink">
                                            562-448-2222
                                        </p>
                                    </div>

                                    <div className="flex items-center gap-3">
                                        <div className="flex h-14 w-14 items-center justify-center rounded-full bg-primary shrink-0">
                                            <img src="/icons/fax.png" alt='Fax' className="h-max w-max" />
                                        </div>

                                        <p className="subtitle text-ink">
                                            Fax 562-661-9707
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {/* Our Insights */}
            <section className="sm:px-10 px-5">
                <div className="container mx-auto spacing">
                    <h6 className="caption uppercase text-primary">Our Insights</h6>
                    <h1 className="mt-2 heading-3 text-primary">
                        Recent Blogs, Event, and Media Press
                    </h1>

                    <div className="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3 mt-6 lg:mt-8">
                        {BLOGS.slice(0, 3).map((blog, index) => (
                            <div key={index} className={`group flex h-full flex-col rounded-3xl border border-[#9974BF40] bg-white 
                                p-5 lg:p-6 transition-all duration-500 hover:-translate-y-2 hover:shadow-md ease-in`}
                            >
                                <div className="relative overflow-hidden rounded-[18px]">
                                    <img className="h-max w-max object-cover" src={blog?.image} alt={blog?.title} />
                                </div>

                                <div className="mt-5 flex items-center justify-between gap-4">
                                    <p className="caption text-primary">{blog?.category}</p>
                                    <span className="shrink-0 caption text-ink">{blog?.readTime}</span>
                                </div>

                                <h3 className="mt-5 heading-5 text-primary-hover line-clamp-3">{blog?.title}</h3>
                                <p className="mt-5 body-m text-ink line-clamp-5">{blog?.short_description}</p>

                                <div className="mt-auto pt-6 title-m text-primary">
                                    <Link className={`group/readmore inline-flex items-center gap-2 relative whitespace-nowrap 
                                        transition-colors duration-300`} href={blog?.slug}
                                    >
                                        Read Article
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

            {/* Featured in */}
            <section className="sm:px-10 px-5 sm:bg-transparent bg-[#EAE2F9]">
                <div className="container mx-auto spacing">
                    <div className={`relative overflow-hidden sm:rounded-3xl bg-cover bg-center bg-no-repeat sm:p-7.5
                        sm:bg-[url('/images/featured-bg.webp')]`}
                    >
                        <div className="grid grid-cols-1 gap-3 items-center lg:gap-12 lg:grid-cols-12">
                            <div className="flex flex-col lg:col-span-5">
                                <Button size="sm" disableHover className="w-max lg:mb-8 mb-6">Press & Media</Button>
                                <h2 className="heading-3 text-primary">Featured in <br /> leading publications</h2>

                                <p className="mt-4 subtitle text-ink">
                                    Sharing insights on mental health, innovation, and leadership across 34+ press mentions for
                                    physicians, families, and organizations.
                                </p>

                                <div className="mt-8 flex flex-wrap gap-3">
                                    {PUBLICATIONS.map((item, index) => (
                                        <Button size="sm" variant="secondary" key={index}
                                            className="w-max border-[#BDBDBD] text-ink"
                                        >
                                            {item}
                                        </Button>
                                    ))}
                                </div>

                                <Button size="sm" className="w-max mt-6">
                                    View all 34+ Press pieces
                                </Button>
                            </div>

                            <div className={`relative overflow-hidden rounded-[20px] linear-background-primary text-white
                                p-6 lg:p-7.5 flex flex-col h-full lg:col-span-7`}
                            >
                                <img src="/icons/quote.png" alt="Quote" className="w-max h-max" />

                                <h4 className="mt-4 title-l xl:max-w-100 lg:max-w-max md:max-w-100">
                                    We juggle multiple roles: career, home, family, and community with 100% effort in each area, often at
                                    the expense of our well-being. Many of us overextend ourselves and feel compelled to 'do it all' due to external
                                    expectations & cultural conditioning.
                                </h4>

                                <div className="relative z-10">
                                    <p className="mt-10 sm:max-w-75 max-w-45 subtitle">
                                        Dr. Ritu Goel, Child, Adolescent, and Adult Psychiatrist, Founder and
                                        <br /> CEO, MindClaire
                                    </p>

                                    <p className="mt-9 heading-4">
                                        WOMEN OF <br /> INFLUENCE+
                                    </p>
                                </div>

                                <div className="pointer-events-none absolute -bottom-1 xl:right-8 sm:right-5 right-2.5 z-10">
                                    <img src="/images/ritu-featured.webp" alt="Dr. Ritu Goel"
                                        className="xl:h-max lg:h-75 md:w-max w-40 object-contain"
                                    />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {/* Got a Questions?  */}
            <section className="sm:px-10 px-5">
                <div className="container mx-auto spacing">
                    <div className='grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 mt-6 lg:mt-8'>
                        <div className="lg:col-span-4">
                            <h6 className="heading-3 text-primary">Got a Questions?</h6>
                            <h4 className="subtitle text-ink mt-2">
                                Quick answers to your most common questions
                            </h4>
                        </div>

                        <div className="lg:col-span-8 space-y-4">
                            {FAQS?.map((item, index) => {
                                const isOpen = activeFaq === index;

                                return (
                                    <div key={index} className="overflow-hidden rounded-xl bg-white">
                                        <button type="button" onClick={() => setActiveFaq(isOpen ? -1 : index)}
                                            className="flex w-full items-center justify-between sm:p-6 p-4 text-left cursor-pointer">
                                            <p className="title-m text-primary">{item?.question}</p>

                                            <span className={`text-primary transition-all duration-300 ease-in text-2xl
                                                    ${isOpen ? "rotate-45" : ""}`}
                                            >
                                                +
                                            </span>
                                        </button>

                                        <div className={`grid transition-all duration-300 ease-in
                                            ${isOpen ? "grid-rows-[1fr] opacity-100" : "grid-rows-[0fr] opacity-0"}`}
                                        >
                                            <div className="overflow-hidden">
                                                <div className="sm:px-6 px-4 sm:pb-6 pb-4">
                                                    <p className="body-m text-[#A5A5A5]">{item?.answer}</p>

                                                    {item?.ul && (
                                                        <ul className="mt-3 list-disc space-y-2 pl-5">
                                                            {item?.ul?.map((data, idx) => (
                                                                <li key={idx} className="body-m text-[#A5A5A5]">
                                                                    {data}
                                                                </li>
                                                            ))}
                                                        </ul>
                                                    )}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                )
                            })}
                        </div>
                    </div>
                </div>
            </section>
        </Fragment>
    )
}

export default Home