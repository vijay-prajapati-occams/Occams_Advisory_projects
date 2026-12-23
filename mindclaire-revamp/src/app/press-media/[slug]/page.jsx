"use client";

import Link from "next/link";
import { PRESS_MEDIA } from "@/utils/pressMediaData";
import { notFound, useParams } from "next/navigation";
import { FaArrowRight } from "react-icons/fa6";
import { Fragment } from "react";

const PressMediaDetail = () => {
    const { slug } = useParams();
    const post = PRESS_MEDIA?.find((item) => item?.slug === slug);
    if (!post) { notFound() }

    const currentIndex = PRESS_MEDIA?.findIndex((item) => item?.slug === slug);
    const recentPosts = Array.from({ length: 3 }, (_, i) => {
        const nextIndex = (currentIndex + i + 1) % PRESS_MEDIA?.length;
        return PRESS_MEDIA[nextIndex];
    });

    return (
        <section className="sm:px-10 px-5 mt-26">
            <div className="container mx-auto spacing">
                <div className="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8">
                    <div className="lg:col-span-8">
                        <h1 className="heading-3 text-primary">{post?.title}</h1>

                        <div className="mt-4 flex flex-wrap items-center gap-2 caption text-ink">
                            <span>By Dr. Ritu Goel</span>
                            <span>|</span>
                            <span>{post?.date}</span>
                            <span>|</span>
                            <span>Press Releases</span>
                            <span>|</span>
                            <span>0 comments</span>
                        </div>

                        <div className="mt-6 overflow-hidden rounded-3xl">
                            <img src={post?.image} alt={post?.title} className="max-w-full h-auto" />
                        </div>

                        <div className="mt-8 space-y-5 body-m text-ink">
                            <p>{post?.long_description}</p>

                            {post?.long_description1 && (
                                <p>{post?.long_description1}</p>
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

                        {post?.linkedin && (
                            <div className="mt-3 title-m text-primary">
                                <Link href={post?.linkedin} target='_blank' className={`group/readmore inline-flex 
                                    items-center gap-2 relative whitespace-nowrap transition-colors duration-300`}
                                >
                                    {post?.linkedin}
                                    <FaArrowRight className="mt-0.5" size={15} />

                                    <span className={`absolute -bottom-1 left-0 h-0.5 w-0 bg-primary transition-all
                                        duration-500 ease-in group-hover/readmore:w-full`}
                                    />
                                </Link>
                            </div>
                        )}

                        {post?.pdfs?.length > 0 && (
                            <div className="mt-6 title-m text-primary space-y-3 flex flex-col w-max">
                                {post?.pdfs?.map((pdf, index) => (
                                    <Link key={index} href={pdf?.url} target='_blank' className={`group/readmore inline-flex 
                                        items-center gap-2 relative whitespace-nowrap transition-colors duration-300`}
                                    >
                                        {pdf?.title}
                                        <FaArrowRight className="mt-0.5" size={15} />

                                        <span className={`absolute -bottom-1 left-0 h-0.5 w-0 bg-primary transition-all
                                            duration-500 ease-in group-hover/readmore:w-full`}
                                        />
                                    </Link>
                                ))}
                            </div>
                        )}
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

                {post?.video && (
                    <Fragment>
                        <h2 className="heading-3 text-primary mt-10">Watch Video</h2>

                        <div className="relative w-full max-w-3xl mt-6 aspect-video bg-black overflow-hidden rounded-xl">
                            <iframe src={post.video} title={post?.title || "YouTube video player"} allowFullScreen
                                loading="lazy" referrerPolicy="strict-origin-when-cross-origin" className="absolute inset-0 h-full w-full"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            />
                        </div>
                    </Fragment>
                )}
            </div>
        </section>
    );
};

export default PressMediaDetail