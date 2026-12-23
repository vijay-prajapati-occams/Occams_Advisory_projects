"use client";

import React, { useEffect, useState } from 'react'
import Link from 'next/link'
import Image from 'next/image';
import { withBasePath } from '@/utils/basePath';

const Navbar = () => {
    const [isMenuOpen, setIsMenuOpen] = useState(false);
    const [scrolled, setScrolled] = useState(false);

    useEffect(() => {
        document.body.style.overflow = isMenuOpen ? "hidden" : "";
        return () => (document.body.style.overflow = "");
    }, [isMenuOpen]);

    const closeMenu = () => setIsMenuOpen(false);

    const toggleMenu = () => {
        setIsMenuOpen(!isMenuOpen);
    };

    useEffect(() => {
        const handleScroll = () => {
            setScrolled(window.scrollY > 50);
        };

        window.addEventListener("scroll", handleScroll);
        return () => window.removeEventListener("scroll", handleScroll);
    }, []);

    return (
        <header className="fixed top-0 left-0 right-0 z-999 w-full py-10 sm:px-15 px-7.5">
            <div className={`container mx-auto flex w-full items-center justify-between transition-all duration-300 
                ease-in-out ${scrolled ? `rounded-full bg-[#F47B39]/20 backdrop-blur-[23.4px] md:px-0 md:pl-8 md:pr-4 
                    px-5 md:py-3.5 py-2` : "bg-transparent sm:px-0 px-0 py-0"}`}
            >
                <Link id="logo-wrapper" href="/" prefetch={false} className="inline-block my-auto">
                    {scrolled ? (
                        <Image id="logo" className='transition-all duration-300 ease-in-out sm:w-57.5 w-40 mt-1'
                            width={0} height={0} src={withBasePath('/logo/occams-digital-footer.svg')} alt="Occams Digital"
                        />
                    ) : (
                        <Image id="logo" className='sm:w-max w-45 mt-2' width={0} height={0}
                            src={withBasePath('/logo/occams-digital.svg')} alt="Occams Digital"
                        />
                    )}
                </Link>

                <Link href="https://calendly.com/digital-occamsadvisory/30min?month=2025-06" className={`group md:inline-flex items-center text-white py-3.75 pl-7.5 
                    hidden pr-3.75 bg-[#F47B39] rounded-full hover:scale-105 text-lg transition-all 
                    duration-500 ease-in gap-3`}
                >
                    Contact us
                    <img className="transition-all duration-500 ease-in group-hover:rotate-44"
                        src={withBasePath("/logo/arrow.svg")} alt="Arrow Right"
                    />
                </Link>

                <button className="md:hidden flex items-center justify-center relative w-10 h-10 cursor-pointer"
                    onClick={toggleMenu} aria-label="Toggle menu" aria-expanded={isMenuOpen}
                >
                    <img className="absolute sm:w-7 sm:h-7 w-5.5 h-5.5 transition-all duration-300 ease-in-out"
                        src={withBasePath("/images/menu_icon.svg")} alt="Menu Icon"
                    />
                </button>
            </div>

            <div className={`lg:hidden fixed inset-0 z-50 transition-opacity duration-300 ${isMenuOpen ?
                "opacity-100 pointer-events-auto" : "opacity-0 pointer-events-none"}`}
            >
                <div className="absolute inset-0 bg-black" onClick={closeMenu} />

                <div className={`absolute top-0 right-0 h-full w-full bg-[#F47B39] sm:px-10 px-5 transition-transform 
                    pt-8 duration-300 ${isMenuOpen ? "translate-x-0" : "translate-x-full"}`}
                    onClick={(e) => e.stopPropagation()}
                >
                    <div className='container mx-auto'>
                        <div className="flex items-start justify-between">
                            <Link id="logo-wrapper" href="/" prefetch={false} className="inline-block my-auto">
                                <Image id="logo" className='sm:w-max w-45' width={0} height={0}
                                    src={withBasePath('/logo/occams-digital.svg')} alt="Occams Digital"
                                />
                            </Link>

                            <button onClick={closeMenu} aria-label="Close">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    strokeWidth={2} className={`w-8 h-8 text-white transition-all duration-300 ease-in-out`}
                                >
                                    <path strokeLinecap="round" strokeLinejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <div className="my-6 h-px w-full bg-[#DDD]" />

                        <Link href="https://calendly.com/digital-occamsadvisory/30min?month=2025-06" target='_blank' className={`group text-lg inline-flex items-center text-white py-3.75
                            border-transparent pl-7.5 pr-3.75 bg-black rounded-full hover:scale-105 hover:border-2 
                            transition-all duration-500 ease-in hover:border-[#F47B39] gap-3`}
                        >
                            Contact us
                            <img className="transition-all duration-500 ease-in group-hover:rotate-44"
                                src={withBasePath("/logo/arrow.svg")} alt="Arrow Right"
                            />
                        </Link>
                    </div>
                </div>
            </div>
        </header>
    )
}

export default Navbar
