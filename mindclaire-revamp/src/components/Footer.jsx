"use client";

import "swiper/css";
import Link from "next/link";
import { usePathname } from "next/navigation";
import Button from "./ui/Button";
import React, { useRef, useState } from 'react'
import { Swiper, SwiperSlide } from "swiper/react";
import { Navigation, Autoplay } from "swiper/modules";
import { IoIosArrowBack } from "react-icons/io";
import { IoIosArrowForward } from "react-icons/io";
import { SOCIAL_LINKS } from "@/utils/staticData";

const Footer = () => {
    const year = new Date().getFullYear();
    const pathname = usePathname();
    const isHome = pathname === "/";
    const swiperRef = useRef(null)
    const [swiperReady, setSwiperReady] = useState(false);

    return (
        <footer className="sm:px-10 px-5 relative overflow-hidden py-12 lg:py-18">
            <div className="absolute inset-0 bg-cover bg-center bg-no-repeat"
                style={{ backgroundImage: "url('/images/footer-bg.webp')" }}
            />

            <div className="container relative z-10 mx-auto">
                {isHome && (
                    <div className="mb-14">
                        <div className="relative">
                            <h6 className="caption text-white">TESTIMONIALS</h6>
                            <h1 className="mt-2 heading-3 text-white">Experience</h1>

                            <div className="absolute right-0 top-7 hidden items-center rounded-full bg-surface sm:flex gap-3 px-2 py-1.5">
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

                            <div className="flex items-center rounded-full bg-surface sm:hidden gap-3 px-2 py-1.5 w-max mt-4 mx-auto">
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

                        <div className="container mx-auto spacing relative z-10 overflow-hidden">
                            <div className={`transition-opacity duration-300 ${swiperReady ? "opacity-100" : "opacity-0"}`}>
                                <Swiper modules={[Navigation, Autoplay]} loop={true} grabCursor speed={700} slidesPerView={1.08}
                                    autoplay={{ delay: 4500, disableOnInteraction: false, pauseOnMouseEnter: true, }}
                                    onSwiper={(swiper) => { swiperRef.current = swiper }} spaceBetween={12}
                                    onInit={(swiper) => { requestAnimationFrame(() => { swiper.update(); setSwiperReady(true) }) }}
                                    className="testimonial-swiper overflow-visible! h-full!" breakpoints={{
                                        640: { slidesPerView: 1, spaceBetween: 14 },
                                        768: { slidesPerView: 2, spaceBetween: 16 },
                                        1024: { slidesPerView: 3, spaceBetween: 16 },
                                        1280: { slidesPerView: 4, spaceBetween: 18 },
                                    }}
                                >
                                    <SwiperSlide className="h-auto!">
                                        <div className="rounded-3xl bg-white flex flex-col justify-between p-4.5 lg:p-6 h-full!">
                                            <div>
                                                <div className="flex items-end gap-1">
                                                    <h3 className="display-xl text-primary">4.9</h3>
                                                    <span className="mb-1 heading-4 text-ink">/5</span>
                                                </div>

                                                <p className="body-s text-primary mt-3">
                                                    We've delivered 56+ projects that help companies generate real results.
                                                </p>
                                            </div>

                                            <div className="lg:mt-8 mt-6">
                                                <p className="body-s text-primary">Trustpilot</p>
                                                <img src='/images/rating-stars.png' alt='Rating Stars' className="h-max w-max my-4" />
                                                <Button size="md">Leave a review</Button>
                                            </div>
                                        </div>
                                    </SwiperSlide>

                                    <SwiperSlide className="h-auto!">
                                        <div className="flex h-full flex-col gap-5">
                                            <div className="rounded-3xl bg-white p-4.5 lg:p-6">
                                                <div className="flex items-center gap-4">
                                                    <img src='/images/user-01.png' alt='Dr. Ronke Komolafe, MBA' className="h-max w-max" />

                                                    <div>
                                                        <h4 className="body-m text-primary">Dr. Ronke Komolafe, MBA</h4>
                                                        <p className="caption text-ink">CEO, Advancing Integrated Health</p>
                                                    </div>
                                                </div>
                                            </div>

                                            <div className="rounded-3xl flex-1 bg-white p-4.5 lg:p-6 flex flex-col justify-between">
                                                <img src='/images/rating-stars.png' alt='Rating Stars' className="h-max w-max" />

                                                <p className="lg:mt-8 mt-6 body-s text-primary">
                                                    "Dr. Ritu Goel has been a valued partner to Jeena, working closely with our organization in service
                                                    of families with neurodiverse individuals. She has graciously given her time to offer informational
                                                    sessions on complex mental health topics and direction for support around new mental health initiatives,
                                                    helping families gain clarity and confidence as they navigate important decisions. Her compassionate,
                                                    thoughtful approach and depth of expertise have had a meaningful impact on our community. We are deeply
                                                    grateful for her dedication and continued support." — Vasanthy Subramanian
                                                </p>
                                            </div>
                                        </div>
                                    </SwiperSlide>

                                    <SwiperSlide className="h-auto!">
                                        <div className="flex h-full flex-col gap-5">
                                            <div className="rounded-3xl flex-1 bg-white p-4.5 lg:p-6 flex flex-col justify-between">
                                                <img src='/images/rating-stars.png' alt='Rating Stars' className="h-max w-max" />

                                                <p className="lg:mt-8 mt-6 body-s text-primary">
                                                    "Dear Dr.Goel, On behalf of the organizing team, thank you for leading such a thoughtful and
                                                    impactful session. The discussion highlighted many important areas where we can continue to provide
                                                    support and make a difference moving forward. We truly appreciate your time, expertise, and the
                                                    meaningful contributions you bring to our community. Thank you so very much ! I can't wait to plan
                                                    another tea talk session with you." — Vasanthy Subramanian
                                                </p>
                                            </div>

                                            <div className="rounded-3xl bg-white p-4.5 lg:p-6">
                                                <div className="flex items-center gap-4">
                                                    <img src='/images/user-02.png' alt='Vasanthy Subramanian' className="h-max w-max" />

                                                    <div>
                                                        <h4 className="body-m text-primary">Vasanthy Subramanian</h4>
                                                        <p className="caption text-ink">Director, Jeena</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </SwiperSlide>

                                    <SwiperSlide className="h-auto!">
                                        <div className="flex h-full flex-col gap-5">
                                            <div className="rounded-3xl bg-white p-4.5 lg:p-6">
                                                <div className="flex items-center gap-4">
                                                    <img src='/images/user-03.png' alt='Giridhar Maddirevula, MD' className="h-max w-max" />

                                                    <div>
                                                        <h4 className="body-m text-primary">Giridhar Maddirevula, MD</h4>
                                                        <p className="caption text-ink">Medical Director</p>
                                                    </div>
                                                </div>
                                            </div>

                                            <div className="rounded-3xl flex-1 bg-white p-4.5 lg:p-6 flex flex-col justify-between">
                                                <img src='/images/rating-stars.png' alt='Rating Stars' className="h-max w-max" />

                                                <p className="lg:mt-8 mt-6 body-s text-primary">
                                                    "I have had the privilege of working with Dr. Ritu Goel on multiple pediatric psychiatric clinical
                                                    trials. She brings exceptional clinical expertise, scientific rigor, and an unwavering commitment to
                                                    patient safety. Her ability to integrate evidence with a thoughtful, patient-centered approach makes
                                                    her a highly respected voice in both research and clinical care." — Giridhar Maddirevula, MD, Medical
                                                    Director, Clinical Development, Intracellular Therapies
                                                </p>
                                            </div>
                                        </div>
                                    </SwiperSlide>

                                    <SwiperSlide className="h-auto!">
                                        <div className="flex h-full flex-col gap-5">
                                            <div className="rounded-3xl flex-1 bg-white p-4.5 lg:p-6 flex flex-col justify-between">
                                                <img src='/images/rating-stars.png' alt='Rating Stars' className="h-max w-max" />

                                                <p className="lg:mt-8 mt-6 body-s text-primary">
                                                    "Dr. Goel brings clarity, depth, and thoughtful leadership to every conversation. Her ability to
                                                    connect clinical insight with systems-level thinking consistently elevates dialogue and drives
                                                    meaningful impact. It has been a pleasure collaborating with her on mental health panels with Forbes
                                                    Business Council and Advancing Integrated Health." — Dr. Ronke Komolafe, MBA, CEO Advancing Integrated
                                                    Health, Mental Health Chair Forbes Business Council
                                                </p>
                                            </div>

                                            <div className="rounded-3xl bg-white p-4.5 lg:p-6">
                                                <div className="flex items-center gap-4">
                                                    <img src='/images/user-02.png' alt='Vasanthy Subramanian' className="h-max w-max" />

                                                    <div>
                                                        <h4 className="body-m text-primary">Vasanthy Subramanian</h4>
                                                        <p className="caption text-ink">Director, Jeena</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </SwiperSlide>

                                    <SwiperSlide className="h-auto!">
                                        <div className="flex h-full flex-col gap-5">
                                            <div className="rounded-3xl bg-white p-4.5 lg:p-6">
                                                <div className="flex items-center gap-4">
                                                    <img src='/images/user-01.png' alt='Dr. Ronke Komolafe, MBA' className="h-max w-max" />

                                                    <div>
                                                        <h4 className="body-m text-primary">Dr. Ronke Komolafe, MBA</h4>
                                                        <p className="caption text-ink">CEO, Advancing Integrated Health</p>
                                                    </div>
                                                </div>
                                            </div>

                                            <div className="rounded-3xl flex-1 bg-white p-4.5 lg:p-6 flex flex-col justify-between">
                                                <img src='/images/rating-stars.png' alt='Rating Stars' className="h-max w-max" />

                                                <p className="lg:mt-8 mt-6 body-s text-primary">
                                                    "Dr. Ritu Goel combines thoughtful leadership with deep expertise in mental health and well-being,
                                                    consistently turning insight into meaningful outcomes for students and communities. Her contributions
                                                    have strengthened our program in lasting ways, and her partnership has been truly invaluable." — Nina,
                                                    Director of Sky Campus Happiness
                                                </p>
                                            </div>
                                        </div>
                                    </SwiperSlide>
                                </Swiper>
                            </div>
                        </div>

                        {/* <div className="lg:mt-10 mt-8 grid grid-cols-1 gap-5 lg:grid-cols-2 xl:grid-cols-4 items-stretch">
                            <div className="rounded-3xl bg-white flex flex-col justify-between p-4.5 lg:p-6">
                                <div>
                                    <div className="flex items-end gap-1">
                                        <h3 className="display-xl text-primary">4.9</h3>
                                        <span className="mb-1 heading-4 text-ink">/5</span>
                                    </div>

                                    <p className="body-s text-primary mt-3">
                                        We've delivered 56+ projects that help companies generate real results.
                                    </p>
                                </div>

                                <div className="lg:mt-8 mt-6">
                                    <p className="body-s text-primary">Trustpilot</p>
                                    <img src='/images/rating-stars.png' alt='Rating Stars' className="h-max w-max my-4" />
                                    <Button size="md">Leave a review</Button>
                                </div>
                            </div>

                            <div className="flex h-full flex-col gap-5">
                                <div className="rounded-3xl bg-white p-4.5 lg:p-6">
                                    <div className="flex items-center gap-4">
                                        <img src='/images/user-01.png' alt='Dr. Ronke Komolafe, MBA' className="h-max w-max" />

                                        <div>
                                            <h4 className="body-m text-primary">Dr. Ronke Komolafe, MBA</h4>
                                            <p className="caption text-ink">CEO, Advancing Integrated Health</p>
                                        </div>
                                    </div>
                                </div>

                                <div className="rounded-3xl flex-1 bg-white p-4.5 lg:p-6 flex flex-col justify-between">
                                    <img src='/images/rating-stars.png' alt='Rating Stars' className="h-max w-max" />

                                    <p className="lg:mt-8 mt-6 body-s text-primary">
                                        “Dr. Goel brings clarity, depth, and thoughtful leadership to every conversation. Her ability to connect
                                        clinical insight with systems-level thinking consistently elevates dialogue and drives meaningful impact.
                                        It has been a pleasure collaborating with her on mental health panels with Forbes Business Council and
                                        Advancing Integrated Health.”
                                    </p>
                                </div>
                            </div>

                            <div className="flex h-full flex-col gap-5">
                                <div className="rounded-3xl flex-1 bg-white p-4.5 lg:p-6 flex flex-col justify-between">
                                    <img src='/images/rating-stars.png' alt='Rating Stars' className="h-max w-max" />

                                    <p className="lg:mt-8 mt-6 body-s text-primary">
                                        "Dr. Ritu Goel has been a valued partner to Jeena, working closely with our organization in service of families
                                        with neurodiverse individuals. She has graciously given her time to offer informational sessions on complex mental
                                        health topics and direction for support around new mental health initiatives, helping families gain clarity and
                                        confidence as they navigate important decisions. Her compassionate, thoughtful approach and depth of expertise
                                        have had a meaningful impact on our community. We are deeply grateful for her dedication and continued support."
                                    </p>
                                </div>

                                <div className="rounded-3xl bg-white p-4.5 lg:p-6">
                                    <div className="flex items-center gap-4">
                                        <img src='/images/user-02.png' alt='Vasanthy Subramanian' className="h-max w-max" />

                                        <div>
                                            <h4 className="body-m text-primary">Vasanthy Subramanian</h4>
                                            <p className="caption text-ink">Director, Jeena</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div className="flex h-full flex-col gap-5">
                                <div className="rounded-3xl bg-white p-4.5 lg:p-6">
                                    <div className="flex items-center gap-4">
                                        <img src='/images/user-03.png' alt='Giridhar Maddirevula, MD' className="h-max w-max" />

                                        <div>
                                            <h4 className="body-m text-primary">Giridhar Maddirevula, MD</h4>
                                            <p className="caption text-ink">Medical Director</p>
                                        </div>
                                    </div>
                                </div>

                                <div className="rounded-3xl flex-1 bg-white p-4.5 lg:p-6 flex flex-col justify-between">
                                    <img src='/images/rating-stars.png' alt='Rating Stars' className="h-max w-max" />

                                    <p className="lg:mt-8 mt-6 body-s text-primary">
                                        "I have had the privilege of working with Dr. Ritu Goel on multiple pediatric psychiatric clinical trials.
                                        She brings exceptional clinical expertise, scientific rigor, and an unwavering commitment to patient safety.
                                        Her ability to integrate evidence with a thoughtful, patient-centered approach makes her a highly respected voice
                                        in both research and clinical care."
                                    </p>
                                </div>
                            </div>
                        </div> */}
                    </div>
                )}

                <div className="rounded-3xl bg-[#FFFFFFD9] p-10 lg:p-20">
                    <div className="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5">
                        <div>
                            <img src='/logo/mindclaire-logo.svg' alt='Mindclaire Logo' className="h-auto w-max" />

                            <div className="lg:mt-12 mt-8">
                                <p className="subtitle text-primary">
                                    Connect With Us
                                </p>

                                <div className="flex flex-wrap items-center gap-3 mt-3">
                                    {SOCIAL_LINKS.map((item, index) => (
                                        <Link key={index} href={item?.href} target="_blank" rel="noopener noreferrer" className="flex shrink-0">
                                            <img className="h-max w-max transition-all duration-300 ease-in hover:-translate-y-1"
                                                src={item?.icon} alt={item?.name}
                                            />
                                        </Link>
                                    ))}
                                </div>
                            </div>
                        </div>

                        <div className="flex flex-col space-y-4 subtitle text-primary">
                            <Link href="/about">About</Link>
                            <Link href="/clinical-services">Clinical Services</Link>
                            <Link href="/research">Research</Link>
                        </div>

                        <div className="flex flex-col space-y-4 subtitle text-primary">
                            <Link href="/qme">QME</Link>
                            <Link href="/resources">Resources</Link>
                        </div>

                        <div className="flex flex-col space-y-4 body-s text-primary">
                            <Link href="/clinical-services" className="subtitle">Clinical Services</Link>
                            <Link href="/depression">Depression</Link>
                            <Link href="/anxiety">Anxiety</Link>
                            <Link href="/adhd">ADHD</Link>
                            <Link href="/autism-spectrum">Autism Spectrum</Link>
                            <Link href="/integrative-modalities">Integrative Modalities</Link>
                        </div>

                        <div className="flex flex-col space-y-4 text-primary">
                            <p className="subtitle">Corporate Head Office</p>
                            <p className="body-s"> 5150 East Pacific Coast Highway Long Beach, <br /> CA 90804 </p>
                        </div>
                    </div>

                    <div className="my-8 h-px bg-primary" />

                    <div className="flex flex-col justify-between gap-4 body-s text-primary sm:flex-row">
                        <div className="flex gap-8">
                            <Link href="/terms-conditions">Terms & Conditions</Link>
                            <Link href="/privacy-policy">Privacy Policy</Link>
                        </div>

                        <p>© {year} Mindclaire. All Right Reserved.</p>
                    </div>
                </div>
            </div>
        </footer>
    );
};

export default Footer