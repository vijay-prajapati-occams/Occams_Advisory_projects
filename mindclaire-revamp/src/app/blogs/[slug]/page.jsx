"use client";

import "swiper/css";
import "swiper/css/navigation";
import "swiper/css/pagination";
import Link from "next/link";
import { Fragment } from "react";
import { BLOGS } from "@/utils/blogsData";
import { notFound, useParams } from "next/navigation";
import { Swiper, SwiperSlide } from "swiper/react";
import { Navigation, Pagination } from "swiper/modules";
import { FiChevronLeft, FiChevronRight } from "react-icons/fi";

const BlogDetail = () => {
    const { slug } = useParams();
    const blog = BLOGS.find((item) => item?.slug === slug);
    if (!blog) { notFound() }

    const currentIndex = BLOGS?.findIndex((item) => item?.slug === slug);
    const recentPosts = Array.from({ length: 3 }, (_, i) => {
        const nextIndex = (currentIndex + i + 1) % BLOGS?.length;
        return BLOGS[nextIndex];
    });

    return (
        <section className="sm:px-10 px-5 mt-26">
            <div className="container mx-auto spacing">
                <div className="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8">
                    <div className="lg:col-span-8">
                        <h1 className="heading-3 text-primary">{blog?.title}</h1>

                        <div className="mt-4 flex flex-wrap items-center gap-2 caption text-ink">
                            <span>By Dr. Ritu Goel, MD, DFAACAP</span>
                            <span>|</span>
                            <span>{blog?.date}</span>
                            <span>|</span>
                            <span>Blogs</span>
                            <span>|</span>
                            <span>0 comments</span>
                        </div>

                        <div className="mt-6 overflow-hidden rounded-3xl">
                            <img src={blog?.image} alt={blog?.title} className="w-full h-auto" />
                        </div>

                        <div className="mt-8">
                            {blog?.content?.map((block, index) => {
                                if (block?.type === "heading") {
                                    return (
                                        <h2 key={index} className="heading-5 text-primary mt-4">
                                            {block?.text}
                                        </h2>
                                    );
                                }

                                if (block?.type === "heading6") {
                                    return (
                                        <h2 key={index} className="heading-6 text-primary mt-4">
                                            {block?.text}
                                        </h2>
                                    );
                                }

                                if (block?.type === "subheading") {
                                    return (
                                        <h3 key={index} className="title-m text-primary mt-4 italic">
                                            {block?.text}
                                        </h3>
                                    );
                                }

                                if (block?.type === "paragraph") {
                                    return (
                                        <p key={index} className="body-m text-ink mt-4">
                                            {block?.text}
                                        </p>
                                    );
                                }

                                if (block.type === "highlight-text") {
                                    return (
                                        <div key={index} className="mt-4 ml-6 border-l-3 border-[#A855F7] pl-4">
                                            <p className="body-m text-ink">{block?.text}</p>
                                        </div>
                                    );
                                }

                                if (block?.type === "italic") {
                                    return (
                                        <div key={index} className={`${block?.sub_text ? "pl-6" : ""}`}>
                                            <p className="body-m mt-4 text-ink uppercase">{block?.title}</p>
                                            <p className={`${block?.title ? "" : "mt-4"} body-m text-ink italic`}>
                                                {block?.text}
                                            </p>
                                            {block?.sub_text && (
                                                <span className="font-semibold body-s">{block?.sub_text}</span>
                                            )}
                                        </div>
                                    );
                                }

                                if (block?.type === "image-section") {
                                    return (
                                        <div key={index} className="mt-4">
                                            {block?.image && (
                                                <div className="overflow-hidden rounded-[18px]">
                                                    <img src={block?.image} alt={block?.imageAlt} className="w-full h-auto" />
                                                </div>
                                            )}
                                        </div>
                                    );
                                }

                                if (block?.type === "ordered-list") {
                                    return (
                                        <ol key={index} className="mt-4 list-decimal pl-6 space-y-3 body-m text-ink">
                                            {block?.items?.map((item, idx) => (
                                                <li key={idx}>{item}</li>
                                            ))}
                                        </ol>
                                    );
                                }

                                if (block?.type === "bullet-list") {
                                    return (
                                        <ul key={index} className="mt-4 list-disc pl-6 space-y-3 body-m text-ink">
                                            {block?.items?.map((item, idx) => (
                                                <li key={idx}>
                                                    <span className="font-semibold">{item?.title}</span>{" "}
                                                    {item.text}
                                                </li>
                                            ))}
                                        </ul>
                                    );
                                }

                                if (block?.type === "circle-list") {
                                    return (
                                        <ul key={index} className="mt-4 list-[circle] pl-12 space-y-2 body-m text-ink">
                                            {block?.items?.map((item, idx) => (
                                                <li key={idx}>{item}</li>
                                            ))}
                                        </ul>
                                    );
                                }

                                if (block?.type === "section-groups") {
                                    return (
                                        <div key={index} className="mt-4">
                                            <h2 className="heading-5 text-primary">{block?.heading}</h2>

                                            <div className="mt-4 space-y-4">
                                                {block?.items?.map((item, idx) => (
                                                    <div key={idx}>
                                                        <h3 className="heading-6 text-primary">{item?.title}</h3>

                                                        {item?.text && (
                                                            <p className="body-m text-ink mt-3">{item?.text}</p>
                                                        )}

                                                        {item?.bullets?.length > 0 && (
                                                            <ul className="mt-2 list-disc pl-6 space-y-2 body-m text-ink">
                                                                {item.bullets.map((bullet, bulletIndex) => (
                                                                    <li key={bulletIndex}>
                                                                        {bullet}
                                                                    </li>
                                                                ))}
                                                            </ul>
                                                        )}
                                                    </div>
                                                ))}
                                            </div>
                                        </div>
                                    );
                                }

                                if (block?.type === "numbered-list") {
                                    return (
                                        <ul key={index} className="mt-4 space-y-3 body-m text-ink">
                                            {block?.items?.map((item, idx) => (
                                                <div key={idx} className="body-m text-ink">
                                                    <p>
                                                        <span className="font-medium"> {idx + 1}.{" "}</span>
                                                        <span className="font-semibold">{item?.title}</span>{" "}
                                                        {item?.text}
                                                    </p>
                                                </div>
                                            ))}
                                        </ul>
                                    );
                                }

                                if (block?.type === "numbered-sections") {
                                    return (
                                        <div key={index} className="mt-4 space-y-4">
                                            {block?.items?.map((item, idx) => (
                                                <div key={idx} className="body-m text-ink">
                                                    <p className="font-medium">
                                                        {idx + 1}.{" "}
                                                        <span className="italic">{item?.title}</span>
                                                    </p>

                                                    {item?.text && (
                                                        <p className="mt-2">{item?.text}</p>
                                                    )}

                                                    {item?.bullets?.length > 0 && (
                                                        <ul className="mt-2 list-disc pl-6 space-y-2">
                                                            {item?.bullets?.map((bullet, bulletIndex) => (
                                                                <li key={bulletIndex}>{bullet}</li>
                                                            ))}
                                                        </ul>
                                                    )}

                                                    {item?.subItems?.length > 0 && (
                                                        <ul className="mt-2 list-disc pl-6 space-y-4">
                                                            {item.subItems.map((subItem, subIndex) => (
                                                                <li key={subIndex}>
                                                                    <p className="italic">{subItem.title}</p>

                                                                    {subItem.text && (
                                                                        <p className="mt-2 not-italic">{subItem.text}</p>
                                                                    )}
                                                                </li>
                                                            ))}
                                                        </ul>
                                                    )}
                                                </div>
                                            ))}
                                        </div>
                                    )
                                }

                                if (block?.type === "faq") {
                                    return (
                                        <div key={index} className="mt-4 space-y-4">
                                            {block?.items?.map((item, idx) => (
                                                <div key={idx}>
                                                    <h3 className="title-s text-primary">Q: {item?.question}</h3>
                                                    <p className="body-m text-ink mt-2">A: {item?.answer}</p>
                                                </div>
                                            ))}
                                        </div>
                                    );
                                }

                                if (block?.type === "link-paragraph") {
                                    return (
                                        <p key={index} className="body-m text-ink mt-4">
                                            {block?.beforeText}

                                            <Link href={block?.href} target="_blank" rel="noopener noreferrer"
                                                className="text-primary underline underline-offset-2"
                                            >
                                                {block?.linkText}
                                            </Link>

                                            {block?.afterText}
                                        </p>
                                    );
                                }

                                if (block?.type === "references") {
                                    return (
                                        <ol key={index} className="mt-4 list-decimal pl-6 space-y-2 body-m text-ink">
                                            {block?.items?.map((item, idx) => (
                                                <li key={idx}>
                                                    <span>{item?.text}</span>{" "}

                                                    {item?.link && (
                                                        <Link href={item?.link} target="_blank" rel="noopener noreferrer"
                                                            className="text-primary underline underline-offset-2 break-all"
                                                        >
                                                            {item?.link}
                                                        </Link>
                                                    )}
                                                </li>
                                            ))}
                                        </ol>
                                    );
                                }

                                return null
                            })}
                        </div>
                    </div>

                    <div className="lg:col-span-4">
                        <h2 className="heading-5 text-primary-hover">Recent Posts</h2>

                        <div className="mt-6 space-y-4">
                            {recentPosts?.map((item, index) => (
                                <Link key={index} href={`/press-media/${item?.slug}`} className="block">
                                    <p className="body-s text-primary">{item?.title}</p>
                                </Link>
                            ))}
                        </div>
                    </div>
                </div>

                {blog?.gallery && (
                    <Fragment>
                        <h2 className="heading-3 text-primary mt-10">Gallery</h2>

                        <div className="relative mt-5 lg:mt-6 max-w-4xl">
                            <Swiper modules={[Navigation, Pagination]} slidesPerView={1} spaceBetween={20}
                                loop={true} speed={700} navigation={{ prevEl: ".gallery-prev", nextEl: ".gallery-next" }}
                                pagination={{ el: ".gallery-pagination", clickable: true }} className="gallery-swiper"
                            >
                                {blog?.gallery?.map((image, index) => (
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
            </div>
        </section>
    );
};

export default BlogDetail