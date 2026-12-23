"use client";

import React, { Fragment, useRef, useState } from 'react'
import BannerSection from '@/components/BannerSection'
import Button from '@/components/ui/Button'
import { CREDENTIALS_TRAINING, ENGAGEMENTS_DATA } from '@/utils/staticData'
import Link from 'next/link'
import { Swiper, SwiperSlide } from "swiper/react";
import { Navigation, Autoplay } from "swiper/modules";
import { IoIosArrowBack } from "react-icons/io";
import { IoIosArrowForward } from "react-icons/io";
import "swiper/css";

const About = () => {
    const swiperRef = useRef(null)
    const [swiperReady, setSwiperReady] = useState(false);
    const loopSlides = [...CREDENTIALS_TRAINING, ...CREDENTIALS_TRAINING];

    return (
        <Fragment>
            <BannerSection label='About' title="Two decades, three countries of training."
                description="How that training shaped both a treatment philosophy and a life outside the clinic."
                image="/images/about-banner.webp"
            />

            <section className="sm:px-10 px-5">
                <div className="container mx-auto spacing">
                    <h1 className="heading-3 text-primary">Dr. Ritu Goel</h1>
                    <h6 className="heading-5 text-primary mt-2">MD, DFAACAP</h6>

                    <p className="body-m text-ink mt-5">
                        Dr. Ritu Goel is the founder and CEO of MindClaire, an integrative psychiatry practice serving children, adolescents,
                        and adults. She has practiced clinical psychiatry for over twenty years, trained across three continents, and holds board
                        certification in both general psychiatry and child and adolescent psychiatry. She is a Distinguished Fellow of the American
                        Academy of Child and Adolescent Psychiatry.
                    </p>

                    <p className="body-m text-ink mt-5">
                        Dr. Ritu built MindClaire around a simple observation from her own training: treating symptoms and building lasting wellness
                        require different work, and a plan that only does the first leaves patients circling back. Her approach pairs traditional
                        psychiatric care, including medication management and evidence-based therapy, with nutrition, lifestyle medicine, and complementary
                        practices like Ayurveda and meditation. Families work with Dr. Ritu directly, from evaluation through ongoing care.
                    </p>

                    <p className="body-m text-ink mt-3">
                        Beyond the clinic, Dr. Ritu serves as Executive Advisor for Wellness Initiatives at MindClaire, Executive Director at Child Literacy,
                        a nonprofit supporting the social, educational, and psychological needs of children ages 6 to 18, and a contributing member of the
                        Forbes Business Council, where she writes on mental health, leadership, and the responsible use of AI in care.
                    </p>

                    <Button size='md' variant='secondary' withArrow className='mt-6'>
                        Clinical Services
                    </Button>
                </div>
            </section>

            <section className="sm:px-10 px-5">
                <div className="container mx-auto spacing relative z-10 overflow-hidden">
                    <div className="relative mb-8">
                        <h6 className="label text-primary">Credentials & Training</h6>
                        <h2 className="mt-2 heading-3 text-primary">Recognized at the highest levels of the field</h2>

                        <div className="absolute right-0 top-7 hidden items-center rounded-full bg-surface md:flex gap-3 px-2 py-1.5">
                            <button type="button" aria-label="Previous condition" onClick={() => swiperRef.current?.slidePrev()}
                                className="flex cursor-pointer text-primary"
                            >
                                <IoIosArrowBack size={22} />
                            </button>

                            <button type="button" aria-label="Next condition" onClick={() => swiperRef.current?.slideNext()}
                                className="flex cursor-pointer text-primary"
                            >
                                <IoIosArrowForward size={22} />
                            </button>
                        </div>

                        <div className="flex items-center rounded-full bg-surface md:hidden gap-3 px-2 py-1.5 w-max mt-4 mx-auto">
                            <button type="button" aria-label="Previous condition" onClick={() => swiperRef.current?.slidePrev()}
                                className="flex cursor-pointer text-primary"
                            >
                                <IoIosArrowBack size={22} />
                            </button>

                            <button type="button" aria-label="Next condition" onClick={() => swiperRef.current?.slideNext()}
                                className="flex cursor-pointer text-primary"
                            >
                                <IoIosArrowForward size={22} />
                            </button>
                        </div>
                    </div>

                    <div className={`transition-opacity duration-300 ${swiperReady ? "opacity-100" : "opacity-0"}`}>
                        <Swiper modules={[Navigation, Autoplay]} loop={true} grabCursor speed={700} slidesPerView={1.08}
                            autoplay={{ delay: 4500, disableOnInteraction: false, pauseOnMouseEnter: true, }}
                            onSwiper={(swiper) => { swiperRef.current = swiper }} spaceBetween={12}
                            onInit={(swiper) => { requestAnimationFrame(() => { swiper.update(); setSwiperReady(true) }) }}
                            className="testimonial-swiper overflow-visible! h-full" breakpoints={{
                                640: { slidesPerView: 1, spaceBetween: 14 },
                                768: { slidesPerView: 2, spaceBetween: 16 },
                                1024: { slidesPerView: 3, spaceBetween: 16 },
                                1280: { slidesPerView: 4, spaceBetween: 18 },
                            }}
                        >
                            {loopSlides?.map((item, index) => (
                                <SwiperSlide key={`${item.title}-${index}`} className="h-auto!">
                                    <div className={`p-7 lg:p-10 text-center flex h-full flex-col items-center justify-between ease-in
                                        rounded-3xl bg-[#E9DEFF] transition-all duration-300 hover:-translate-y-1`}
                                    >
                                        <img src={item?.image} alt={item?.title} className="w-max h-max" />

                                        <p className="mt-5 heading-6 text-primary">
                                            {item?.title}
                                        </p>
                                    </div>
                                </SwiperSlide>
                            ))}
                        </Swiper>
                    </div>
                </div>
            </section>

            <section className="sm:px-10 px-5">
                <div className="container mx-auto spacing">
                    <h1 className="heading-3 text-primary">Treatment and Philosophy</h1>

                    <div className="grid grid-cols-1 lg:grid-cols-12 gap-5 lg:gap-6 items-center lg:mt-8 mt-6">
                        <div className="lg:col-span-5">
                            <img src="/images/treatment-philosophy.webp" alt="Treatment and Philosophy " className="w-full h-max rounded-3xl" />
                        </div>

                        <div className="lg:col-span-7 body-m">
                            Dr. Ritu builds every treatment plan around the person in front of her: their history, their family, their daily life,
                            alongside the clinical picture. A ten-year-old who has stopped playing with friends and a forty-year-old managing
                            treatment-resistant depression need different plans, built individually: medication where it helps, therapy where it fits,
                            lifestyle and nutritional support running underneath both. For children and teens, she works with parents directly, because
                            a treatment plan that ends at the office door rarely holds at home. Her goal in every case: patients who feel clear, capable,
                            understood, and equipped for daily life.
                        </div>
                    </div>
                </div>
            </section>

            <section className="sm:px-10 px-5 relative overflow-hidden">
                <div className="container relative z-10 mx-auto spacing">
                    <h6 className="label text-primary">Life Beyond the Clinic</h6>
                    <h1 className="heading-3 mt-2 text-primary">More than a psychiatrist.</h1>
                    <h1 className="heading-3 text-primary">A mother, explorer, learner.</h1>

                    <p className='body-m text-ink lg:mt-8 mt-6'>More than a psychiatrist. A mother, explorer, learner.</p>
                    <p className='body-m text-ink mt-3 max-w-6xl'>
                        Beyond the clinic, Dr. Goel is a mother, partner, explorer, and lifelong learner. She and her family bring the same curiosity
                        and intentionality to life that she brings to her practice, from wildlife safaris in India to the red carpet steps at Cannes,
                        from Diwali puja at home to dancing garba in a California gymnasium. These experiences inform her understanding of family dynamics,
                        cultural identity, and the healing power of joy, connection, and ritual.
                    </p>

                    <div className="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-12 lg:grid-rows-[420px_420px]">
                        <div className="group relative overflow-hidden rounded-3xl lg:col-span-3 lg:row-span-1">
                            <img src='/images/about-gallery-01.webp' alt='Nice · French Riviera'
                                className="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                            />

                            <div className="absolute bottom-0 left-0 p-6">
                                <p className="subtitle text-white">Nice · French Riviera</p>
                            </div>
                        </div>

                        <div className="group relative overflow-hidden rounded-3xl lg:col-span-5 lg:row-span-1">
                            <img src='/images/about-gallery-02.webp' alt='Diwali · Sparklers'
                                className="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                            />

                            <div className="absolute bottom-0 left-0 p-6">
                                <p className="subtitle text-white">Diwali · Sparklers</p>
                            </div>
                        </div>

                        <div className="group relative overflow-hidden rounded-3xl lg:col-span-4 lg:row-span-1">
                            <img src='/images/about-gallery-03.webp' alt="Côte d'Azur · Marina"
                                className="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                            />

                            <div className="absolute bottom-0 left-0 p-6">
                                <p className="subtitle text-white">Côte d'Azur · Marina</p>
                            </div>
                        </div>

                        <div className="group relative overflow-hidden rounded-3xl lg:col-span-3">
                            <img src='/images/about-gallery-04.webp' alt='Paris · Eiffel Tower'
                                className="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                            />

                            <div className="absolute bottom-0 left-0 p-6">
                                <p className="subtitle text-white">Paris · Eiffel Tower</p>
                            </div>
                        </div>

                        <div className="group relative overflow-hidden rounded-3xl lg:col-span-3">
                            <img src='/images/about-gallery-05.webp' alt='India · Wildlife Safari'
                                className="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                            />

                            <div className="absolute bottom-0 left-0 p-6">
                                <p className="subtitle text-white">India · Wildlife Safari</p>
                            </div>
                        </div>

                        <div className="group relative overflow-hidden rounded-3xl lg:col-span-3">
                            <img src='/images/about-gallery-06.webp' alt='Tropical Garden · Hawaii'
                                className="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                            />

                            <div className="absolute bottom-0 left-0 p-6">
                                <p className="subtitle text-white">Tropical Garden · Hawaii</p>
                            </div>
                        </div>

                        <div className="grid gap-4 lg:col-span-3 lg:grid-rows-2">
                            <div className="group relative overflow-hidden rounded-[22px]">
                                <img src='/images/about-gallery-07.webp' alt='Holi · Festival of Color'
                                    className="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                                />

                                <div className="absolute bottom-0 left-0 p-6">
                                    <p className="subtitle text-white">Holi · Festival of Color</p>
                                </div>
                            </div>

                            <div className="group relative overflow-hidden rounded-[22px]">
                                <img src='/images/about-gallery-08.webp' alt="CHOC Children's Hospital"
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

            <section className="sm:px-10 px-5">
                <div className="container mx-auto spacing">
                    <div className="rounded-3xl linear-background-about p-7 lg:p-10 shadow-md">
                        <div className="grid grid-cols-1 items-stretch gap-8 lg:grid-cols-12 lg:gap-12">
                            <div className="lg:col-span-5">
                                <h1 className="heading-3 text-primary">Past Engagements</h1>

                                <h5 className="body-l text-ink mt-5">
                                    Dr. Goel regularly leads discussions on high-achieving mindset cultivation, sensory integration advocacy,
                                    and clinical leadership transformation at major roundtables and non-profit coalitions.
                                </h5>
                            </div>

                            <div className="flex flex-col gap-4 lg:col-span-7">
                                {ENGAGEMENTS_DATA.map((item, index) => (
                                    <div key={index} className={`group bg-white p-4 lg:p-6 transition-all shadow-md
                                        duration-300 hover:-translate-y-1 ease-in hover:shadow-lg rounded-2xl`}
                                    >
                                        <div className='flex sm:flex-row flex-col items-start gap-4'>
                                            <div className={`flex h-10 w-10 shrink-0 items-center justify-center caption
                                               rounded-full bg-primary text-white`}
                                            >
                                                0{index + 1}
                                            </div>

                                            <div>
                                                <p>
                                                    <span className='title-m text-primary'>{item?.title}</span>
                                                    <span className='body-m text-ink'> at </span>
                                                    <span className='body-m text-ink'>{item?.subtitle}</span>
                                                </p>

                                                <p className="mt-2 body-m text-ink">{item?.description}</p>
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
                    <h6 className="label text-primary">Get in Touch</h6>
                    <h1 className="mt-2 heading-3 text-primary">Contact and Office Information</h1>

                    <div className={`grid grid-cols-1 lg:grid-cols-12 gap-5 lg:gap-6 items-center sm:bg-white 
                        sm:p-6 lg:p-7.5 rounded-3xl mt-6 lg:mt-8`}
                    >
                        <div className="lg:col-span-6 h-full flex flex-col justify-center">
                            <div className="rounded-3xl border-2 border-[#9974BF40] h-full linear-background-secondary p-6 lg:p-7.5">
                                <Link href='/' aria-label="Home" className="flex shrink-0 items-center">
                                    <img src='/logo/mindclaire-logo.svg' alt='Mindclaire Logo' className='h-max w-max mb-8' />
                                </Link>

                                <div className="flex items-center gap-3">
                                    <div className="flex h-12 w-12 items-center justify-center rounded-full bg-primary shrink-0">
                                        <img src="/icons/location.png" alt='Location' className="h-max w-max" />
                                    </div>

                                    <p className="subtitle text-ink">
                                        5150 E, Paciefic Coast Hwy,2nd Floor Long Beach, CA 90804
                                    </p>
                                </div>

                                <div className="mt-5 flex items-center gap-3">
                                    <div className="flex h-12 w-12 items-center justify-center rounded-full bg-primary shrink-0">
                                        <img src="/icons/telephone.png" alt='Telephone' className="h-max w-max" />
                                    </div>

                                    <p className="subtitle text-ink">
                                        562-448-2222
                                    </p>
                                </div>

                                <div className="mt-5 flex items-center gap-3">
                                    <div className="flex h-12 w-12 items-center justify-center rounded-full bg-primary shrink-0">
                                        <img src="/icons/fax.png" alt='Fax' className="h-max w-max" />
                                    </div>

                                    <p className="subtitle text-ink">
                                        Fax 562-661-9707
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div className={`lg:col-span-6 flex flex-col gap-5 h-full p-6 lg:p-7.5 rounded-3xl 
                            bg-[linear-gradient(272.96deg,#5C2D8D_7.56%,#9D4EDD_93.42%)]`}
                        >
                            <div>
                                <div className="flex sm:flex-row flex-col sm:items-center gap-4">
                                    <div className="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#F5D9FF]">
                                        <img src="/logo/headphones.png" alt="Headphones" className="w-max h-max" />
                                    </div>

                                    <h2 className="heading-4 text-surface">In Person Appoinments</h2>
                                </div>

                                <p className="body-m max-w-180 text-surface mt-4">
                                    In-person appointments available in Southern California. Telehealth available throughout California.
                                </p>
                            </div>

                            <div>
                                <p className="body-m max-w-180 text-surface">
                                    Dr. Ritu is an out-of-network provider and provides superbills for patients seeking reimbursement.
                                </p>

                                <Button size="md" variant="secondary" withArrow className='mt-5 w-max'>
                                    Book a consultation
                                </Button>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </Fragment>
    )
}

export default About