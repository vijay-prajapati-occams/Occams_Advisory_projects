"use client";

import React, { Fragment, useRef, useState } from 'react'
import { motion } from "framer-motion";
import Playlist from '@/components/Playlist';

const Episodes = () => {
    const [activeTab, setActiveTab] = useState("all-episodes");
    const [searchTerm, setSearchTerm] = useState("");
    const scrollerRef = useRef(null);
    const tabRefs = useRef({});

    const onTabClick = (id) => {
        setActiveTab(id);

        const element = tabRefs.current[id];
        if (element) {
            element.scrollIntoView({ behavior: "smooth", inline: "center", block: "nearest" });
        }
    };

    const TABS = [
        { id: "all-episodes", label: "All Episodes" },
        { id: "leadership", label: "Leadership" },
        { id: "entrepreneurship", label: "Entrepreneurship" },
        { id: "transformation", label: "Transformation", },
        { id: "human-potentials", label: "Human Potentials" },
        { id: "community", label: "Community" },
    ];

    return (
        <Fragment>
            <section className="relative h-[70svh]">
                <div className="absolute inset-0">
                    <div style={{ backgroundImage: "url(/images/episodes-banner-desktop.webp)" }}
                        className="hidden md:block h-full bg-cover lg:bg-center md:bg-position-[90%] bg-position-[80%]"
                    />

                    <div className="block md:hidden h-full w-full bg-cover bg-bottom"
                        style={{ backgroundImage: "url(/images/episodes-banner-mobile.webp)" }}
                    />
                </div>

                <div className='sm:px-10 px-5 h-full'>
                    <div className="container mx-auto h-full">
                        <div className="relative z-10 flex flex-col items-center justify-center h-full">
                            <h1 className="heading-1 text-[#000000] text-center">
                                Episodes
                            </h1>

                            <p className='body-2 text-[#000000] font-light mt-4 text-center lg:max-w-xl'>
                                Browse our complete collection of conversations with industry leaders.
                            </p>

                            <div className="mt-10 rounded-full bg-[#FFFF] backdrop-blur-[23.9px] pl-5 pr-5 py-3.5 md:w-1/3 w-full">
                                <div className="flex items-center gap-6.5 justify-end">
                                    <input type="text" value={searchTerm} placeholder="Search Episodes..."
                                        onChange={(e) => setSearchTerm(e.target.value)}
                                        className="w-full bg-transparent outline-none border border-none text-gray-900 placeholder:text-gray-400 body-2"
                                    />

                                    {searchTerm && (
                                        <button type="button" onClick={() => setSearchTerm("")}
                                            className="text-black hover:text-black text-sm cursor-pointer"
                                        >
                                            Clear
                                        </button>
                                    )}

                                    <img src="/logo/search-icon.svg" alt="Search Icon" className="w-4 h-4 sm:w-5 sm:h-5" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section className="sm:px-10 px-5 relative z-20 -mt-32 lg:-mt-40">
                <div className="container mx-auto spacing">
                    <div className='relative z-10'>
                        <Playlist mode="page" searchTerm={searchTerm} />
                    </div>
                </div>
            </section>
        </Fragment>
    )
}

export default Episodes