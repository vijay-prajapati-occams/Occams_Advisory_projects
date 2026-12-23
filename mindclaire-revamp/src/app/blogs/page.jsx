"use client";

import Link from 'next/link';
import BannerSection from '@/components/BannerSection'
import Button from '@/components/ui/Button';
import React, { Fragment, useEffect } from 'react'
import { useRef, useState, useMemo } from 'react'
import { FiChevronDown, FiSearch } from "react-icons/fi";
import { FaArrowRight } from 'react-icons/fa6';
import { BLOGS } from '@/utils/blogsData';

const CATEGORIES = ["Autism", "ADHD", "Nutrition"];

const Blogs = () => {
    const [selectedCategory, setSelectedCategory] = useState("");
    const [isCategoryOpen, setIsCategoryOpen] = useState(false);
    const [search, setSearch] = useState("");
    const [showNewest, setShowNewest] = useState(false);
    const categoryRef = useRef(null);

    useEffect(() => {
        const handleOutsideClick = (event) => {
            if (
                categoryRef.current && !categoryRef.current.contains(event.target)
            ) {
                setIsCategoryOpen(false)
            }
        };

        document.addEventListener("mousedown", handleOutsideClick);

        return () => {
            document.removeEventListener("mousedown", handleOutsideClick);
        };
    }, []);

    const filteredBlogs = useMemo(() => {
        let blogs = BLOGS ?? [];

        if (selectedCategory) {
            blogs = blogs.filter((blog) =>
                blog?.category?.toLowerCase() === selectedCategory.toLowerCase()
            );
        }

        if (search) {
            const searchValue = search.toLowerCase();

            blogs = blogs.filter((blog) =>
                blog?.title?.toLowerCase().includes(searchValue) ||
                blog?.description?.toLowerCase().includes(searchValue) ||
                blog?.category?.toLowerCase().includes(searchValue)
            );
        }

        if (showNewest) { blogs = blogs.slice(0, 3) }
        return blogs;
    }, [selectedCategory, search, showNewest]);

    const handleAllBlogs = () => {
        setSelectedCategory("");
        setSearch("");
        setShowNewest(false);
    };

    const handleNewest = () => {
        setSelectedCategory("");
        setSearch("");
        setShowNewest(true);
        setIsCategoryOpen(false);
    };

    const handleCategory = (category) => {
        setSelectedCategory(category);
        setShowNewest(false);
        setIsCategoryOpen(false);
    };

    return (
        <Fragment>
            <BannerSection label='Blog' title="Writing From the Clinic" image="/images/blog-banner.webp"
                description="Answers to the questions Dr. Ritu hears most often in session."
            />

            <section className="sm:px-10 px-5">
                <div className="container mx-auto spacing">
                    <div className="hidden md:flex items-center justify-end gap-3">
                        <Button size="md" onClick={handleAllBlogs}>All Blogs</Button>

                        <div className="relative" ref={categoryRef}>
                            <button type="button" onClick={() => setIsCategoryOpen((prev) => !prev)} className={`flex h-12 min-w-42 
                                lg:min-w-40 px-5 gap-2 items-center justify-between rounded-full border border-primary bg-white 
                                button cursor-pointer text-ink`}
                            >
                                <span>{selectedCategory || "By Category"}</span>

                                <FiChevronDown size={20} className={`text-primary transition-all duration-300 ease-in
                                    ${isCategoryOpen ? "rotate-180" : ""}`}
                                />
                            </button>

                            {isCategoryOpen && (
                                <div className={`absolute left-0 top-[calc(100%+10px)] z-30 w-full min-w-40 button py-2
                                    overflow-hidden rounded-2xl border border-lavender bg-white px-3 shadow-lg`}
                                >
                                    {CATEGORIES?.map((category, index) => (
                                        <button key={index} type="button" onClick={() => handleCategory(category)}
                                            className={`w-full rounded-xl px-4 py-3 text-left transition-colors cursor-pointer
                                            ${selectedCategory === category ? "bg-lavender text-primary" : "text-ink"}`}
                                        >
                                            {category}
                                        </button>
                                    ))}
                                </div>
                            )}
                        </div>

                        <Button size='md' variant='secondary' className='text-ink' onClick={handleNewest}>
                            Newest
                        </Button>

                        <div className="relative w-90">
                            <input type="text" value={search} onChange={(e) => setSearch(e.target.value)} placeholder="Search"
                                className={`h-12 w-full rounded-full border border-lavender py-2 pl-5 pr-10 body-s text-ink outline-none 
                                transition focus:border-primary bg-white`}
                            />

                            <FiSearch size={20} className="absolute right-5 top-1/2 -translate-y-1/2 text-primary" />
                        </div>
                    </div>

                    <div className="lg:mt-8 mt-6 md:hidden">
                        <div className="relative max-w-103">
                            <input type="text" value={search} onChange={(e) => setSearch(e.target.value)} placeholder="Search blogs..."
                                className={`h-12 w-full rounded-full border border-lavender py-2 pl-5 pr-10 body-s
                                transition text-ink outline-none bg-white focus:border-primary`}
                            />

                            <FiSearch size={20} className="absolute right-5 top-1/2 -translate-y-1/2 text-primary" />
                        </div>

                        <div className="mt-4 flex flex-wrap gap-3">
                            <Button size="md" onClick={handleAllBlogs}>All Blogs</Button>

                            <div className="relative min-w-40" ref={categoryRef}>
                                <button type="button" onClick={() => setIsCategoryOpen((prev) => !prev)} className={`flex h-11.25 w-full 
                                    items-center justify-between gap-3 rounded-full border border-primary bg-white px-5 
                                    button cursor-pointer text-ink`}
                                >
                                    <span>{selectedCategory || "By Category"}</span>

                                    <FiChevronDown size={20} className={`text-primary transition-all duration-300 ease-in
                                        ${isCategoryOpen ? "rotate-180" : ""}`}
                                    />
                                </button>

                                {isCategoryOpen && (
                                    <div className={`absolute left-0 top-[calc(100%+10px)] z-30 w-full min-w-40 button py-2
                                        overflow-hidden rounded-2xl border border-lavender bg-white px-3 shadow-lg`}
                                    >
                                        {CATEGORIES.map((category, index) => (
                                            <button key={index} type="button" onClick={() => handleCategory(category)}
                                                className={`w-full rounded-xl px-4 py-3 text-left transition-colors cursor-pointer 
                                                ${selectedCategory === category ? "bg-lavender text-primary" : "text-ink"}`}
                                            >
                                                {category}
                                            </button>
                                        ))}
                                    </div>
                                )}
                            </div>

                            <Button size='md' variant='secondary' className='text-ink' onClick={handleNewest}>
                                Newest
                            </Button>
                        </div>
                    </div>
                </div>
            </section>

            <section className="sm:px-10 px-5 pb-12.5">
                <div className="container mx-auto">
                    <div className="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                        {filteredBlogs?.map((blog, index) => (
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
                                    <Link href={`/blogs/${blog?.slug}`} target='_blank' className={`group/readmore ease-in gap-2
                                        items-center relative whitespace-nowrap transition-colors duration-300 inline-flex`}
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
        </Fragment>
    )
}

export default Blogs