"use client";

import React, { Fragment, useRef, useState } from 'react'
import { Swiper, SwiperSlide } from "swiper/react";
import { Navigation, Autoplay } from "swiper/modules";
import { IoIosArrowBack } from "react-icons/io";
import { IoIosArrowForward } from "react-icons/io";
import { CONDITIONS_TREATED } from '@/utils/staticData';
import "swiper/css";

const ConditionsTreated = () => {
    const swiperRef = useRef(null)
    const [swiperReady, setSwiperReady] = useState(false);
    const loopSlides = [...CONDITIONS_TREATED, ...CONDITIONS_TREATED];

    return (
        <Fragment>
            <div className="relative mb-8 text-center">
                <h6 className="caption text-primary">CLINICAL SERVICES</h6>
                <h2 className="mt-2 heading-3 text-primary">Conditions Treated</h2>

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

            <div className={`transition-opacity duration-300 ${swiperReady ? "opacity-100" : "opacity-0"}`}>
                <Swiper modules={[Navigation, Autoplay]} loop={true} grabCursor speed={700} slidesPerView={1.08}
                    autoplay={{ delay: 4500, disableOnInteraction: false, pauseOnMouseEnter: true, }}
                    onSwiper={(swiper) => { swiperRef.current = swiper }} spaceBetween={12}
                    onInit={(swiper) => { requestAnimationFrame(() => { swiper.update(); setSwiperReady(true) }) }}
                    className="testimonial-swiper overflow-visible! h-full" breakpoints={{
                        640: { slidesPerView: 1.6, spaceBetween: 14 },
                        768: { slidesPerView: 2.15, spaceBetween: 16 },
                        1024: { slidesPerView: 3.15, spaceBetween: 16 },
                        1280: { slidesPerView: 4.15, spaceBetween: 18 },
                    }}
                >
                    {loopSlides?.map((item, index) => (
                        <SwiperSlide key={`${item.title}-${index}`} className="h-auto!">
                            <div className="flex h-full items-start">
                                <div className='group relative w-full overflow-hidden rounded-3xl'>
                                    <img src={item.image} alt={item.title}
                                        className="h-full w-full transform transition duration-300 ease-in group-hover:scale-110"
                                    />

                                    <div className="absolute bottom-0 left-0 right-0 z-10 p-5">
                                        <h4 className="heading-4 text-surface">{item?.title}</h4>
                                        <p className="mt-2 body-s text-surface">{item.description}</p>
                                    </div>
                                </div>
                            </div>
                        </SwiperSlide>
                    ))}
                </Swiper>
            </div>
        </Fragment>
    )
}

export default ConditionsTreated