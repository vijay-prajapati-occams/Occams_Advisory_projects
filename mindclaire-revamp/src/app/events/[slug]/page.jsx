"use client";

import "swiper/css";
import "swiper/css/navigation";
import "swiper/css/pagination";
import Link from "next/link";
import { Fragment } from "react";
import { EVENTS_DATA } from "@/utils/eventData";
import { notFound, useParams } from "next/navigation";
import { FaArrowRight } from "react-icons/fa6";
import { Swiper, SwiperSlide } from "swiper/react";
import { Navigation, Pagination } from "swiper/modules";
import { FiChevronLeft, FiChevronRight } from "react-icons/fi";

const EventDetail = () => {
    const { slug } = useParams();
    const post = EVENTS_DATA.find((item) => item.slug === slug);
    if (!post) { notFound() }

    const currentIndex = EVENTS_DATA.findIndex((item) => item.slug === slug);
    const recentPosts = Array.from({ length: 3 }, (_, i) => {
        const nextIndex = (currentIndex + i + 1) % EVENTS_DATA?.length;
        return EVENTS_DATA[nextIndex];
    });

    return (
        <section className="sm:px-10 px-5 mt-26">
            <div className="container mx-auto spacing">
                <div className="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8">
                    <div className="lg:col-span-8">
                        <h1 className="heading-3 text-primary">{post?.title}</h1>

                        <div className="mt-4 flex flex-wrap items-center gap-2 caption text-ink">
                            <span>Dr. Ritu Goel</span>
                            <span>|</span>
                            <span>{post?.date}</span>
                            <span>|</span>
                            <span>Events</span>
                        </div>

                        <div className="mt-6 overflow-hidden rounded-3xl">
                            {post.image_details ? (
                                <img src={post?.image_details} alt={post?.title} className="max-w-full h-auto" />
                            ) : (
                                <img src={post?.image} alt={post?.title} className="max-w-full h-auto" />
                            )}
                        </div>

                        <div className="mt-8 space-y-5 body-m text-ink">
                            <p>{post?.long_description}</p>

                            {post?.long_description1 && (
                                <p>{post?.long_description1}</p>
                            )}

                            {post?.long_description2 && (
                                <p>{post?.long_description2}</p>
                            )}
                        </div>

                        {post?.read_more && (
                            <div className="mt-auto pt-6 title-m text-primary">
                                <Link href={post?.read_more} target='_blank' className={`group/readmore inline-flex 
                                    items-center gap-2 relative whitespace-nowrap transition-colors duration-300`}
                                >
                                    Read More
                                    <FaArrowRight className="mt-0.5" size={15} />

                                    <span className={`absolute -bottom-1 left-0 h-0.5 w-0 bg-primary transition-all
                                        duration-500 ease-in group-hover/readmore:w-full`}
                                    />
                                </Link>
                            </div>
                        )}

                        {post?.read_url && (
                            <div className="mt-auto pt-6 title-m text-primary">
                                <Link href={post?.read_url} target='_blank' className={`group/readmore inline-flex 
                                    items-center gap-2 relative whitespace-nowrap transition-colors duration-300`}
                                >
                                    {post?.link_title}
                                    <FaArrowRight className="mt-0.5" size={15} />

                                    <span className={`absolute -bottom-1 left-0 h-0.5 w-0 bg-primary transition-all
                                        duration-500 ease-in group-hover/readmore:w-full`}
                                    />
                                </Link>
                            </div>
                        )}

                        {post?.read_url1 && (
                            <div className="mt-auto pt-3 title-m text-primary">
                                <Link href={post?.read_url1} target='_blank' className={`group/readmore inline-flex 
                                    items-center gap-2 relative whitespace-nowrap transition-colors duration-300`}
                                >
                                    {post?.link_title1}
                                    <FaArrowRight className="mt-0.5" size={15} />

                                    <span className={`absolute -bottom-1 left-0 h-0.5 w-0 bg-primary transition-all
                                        duration-500 ease-in group-hover/readmore:w-full`}
                                    />
                                </Link>
                            </div>
                        )}
                    </div>

                    <div className="lg:col-span-4">
                        <h2 className="heading-5 text-primary-hover">Recent Posts</h2>

                        <div className="mt-6 space-y-4">
                            {recentPosts?.map((item, index) => (
                                <Link key={index} href={`/events/${item?.slug}`} className="block">
                                    <p className="body-s text-primary">{item?.title}</p>
                                </Link>
                            ))}
                        </div>
                    </div>
                </div>

                {post?.gallery && (
                    <Fragment>
                        <h2 className="heading-3 text-primary mt-10">Gallery</h2>

                        <div className="relative mt-5 lg:mt-6 max-w-4xl">
                            <Swiper modules={[Navigation, Pagination]} slidesPerView={1} spaceBetween={20}
                                loop={true} speed={700} navigation={{ prevEl: ".gallery-prev", nextEl: ".gallery-next" }}
                                pagination={{ el: ".gallery-pagination", clickable: true }} className="gallery-swiper"
                            >
                                {post?.gallery.map((image, index) => (
                                    <SwiperSlide key={index}>
                                        <div className="relative overflow-hidden md:rounded-3xl rounded-2xl">
                                            <img src={image} alt={`Gallery ${index + 1}`} className="block w-full h-auto" />

                                            <div className={`pointer-events-none absolute bottom-0 left-0 right-0
                                                sm:h-16 h-12 bg-black/30`}
                                            />
                                        </div>
                                    </SwiperSlide>
                                ))}
                            </Swiper>

                            <button type="button" aria-label="Previous slide" className={`gallery-prev absolute left-0 top-1/2 
                                z-20 hidden sm:flex h-11 w-11 -translate-x-1/2 -translate-y-1/2 items-center justify-center 
                                rounded-full border border-[#E2D8EA] bg-white text-primary shadow-sm
                                transition-all duration-300 hover:bg-lavender ease-in cursor-pointer`}
                            >
                                <FiChevronLeft size={26} />
                            </button>

                            <button type="button" aria-label="Next slide" className={`gallery-next absolute right-0 top-1/2 
                                z-20 hidden sm:flex h-11 w-11 translate-x-1/2 -translate-y-1/2 items-center justify-center 
                                rounded-full border border-[#E2D8EA] bg-white text-primary shadow-sm
                                transition-all duration-300 hover:bg-lavender cursor-pointer`}
                            >
                                <FiChevronRight size={26} />
                            </button>

                            <div className={`gallery-pagination absolute! sm:bottom-7! left-1/2! z-20! flex! -translate-x-1/2 
                                items-center justify-center gap-2 w-auto! bottom-5.75!`}
                            />
                        </div>
                    </Fragment>
                )}

                {post?.video && (
                    <Fragment>
                        <h2 className="heading-3 text-primary mt-10">Watch Video</h2>

                        <div className="relative mt-5 lg:mt-6">
                            <video width="600" height="auto" controls className="rounded-[18px]">
                                <source src={post?.video} type="video/mp4" />
                                Your browser does not support the video tag.
                            </video>
                        </div>
                    </Fragment>
                )}
            </div>
        </section>
    );
};

export default EventDetail