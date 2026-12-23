"use client";

import Link from "next/link";
import { Fragment, useEffect } from "react";
import { useLayoutEffect, useState } from "react";
import { RiMenuLine } from "react-icons/ri";
import { RxCross2 } from "react-icons/rx";
import { FiChevronDown } from "react-icons/fi";
import { AnimatePresence, motion } from "framer-motion";
import { usePathname } from "next/navigation";
import { NAV_MENU } from "@/utils/staticData";
import Button from "./ui/Button";

const overlayVariants = {
    hidden: { opacity: 0 },
    visible: { opacity: 1, transition: { duration: 0.3 } },
    exit: { opacity: 0, transition: { duration: 0.25, delay: 0.1 } },
};

const drawerVariants = {
    hidden: { x: "100%" },
    visible: { x: 0, transition: { duration: 0.65, ease: [0.76, 0, 0.24, 1], when: "beforeChildren", staggerChildren: 0.07, delayChildren: 0.15 } },
    exit: { x: "100%", transition: { duration: 0.5, ease: [0.76, 0, 0.24, 1], when: "afterChildren" } },
};

const mobileHeaderVariants = {
    hidden: { opacity: 0, y: -20 },
    visible: { opacity: 1, y: 0, transition: { duration: 0.45, ease: [0.16, 1, 0.3, 1] } },
    exit: { opacity: 0, y: -15, transition: { duration: 0.2 } },
};

const menuContainerVariants = {
    hidden: {},
    visible: { transition: { staggerChildren: 0.08, delayChildren: 0.18 } },
    exit: { transition: { staggerChildren: 0.04, staggerDirection: -1 } },
};

const menuItemVariants = {
    hidden: { opacity: 0, x: 35, y: 12 },
    visible: { opacity: 1, x: 0, y: 0, transition: { duration: 0.5, ease: [0.16, 1, 0.3, 1] } },
    exit: { opacity: 0, x: 25, transition: { duration: 0.2 } },
};

const dropdownVariants = {
    hidden: { height: 0, opacity: 0, marginTop: 0 },
    visible: {
        height: "auto", opacity: 1, marginTop: 8,
        transition: {
            height: { duration: 0.35, ease: [0.16, 1, 0.3, 1] },
            opacity: { duration: 0.25, delay: 0.08 },
        },
    },
    exit: {
        height: 0, opacity: 0, marginTop: 0,
        transition: {
            height: { duration: 0.3, ease: [0.76, 0, 0.24, 1] },
            opacity: { duration: 0.15 },
        },
    },
};

const Navbar = () => {
    const pathname = usePathname();
    const [isMenuOpen, setIsMenuOpen] = useState(false);
    const [openDropdown, setOpenDropdown] = useState(null);

    const normalizePath = (path = "") => {
        if (!path) return "/";

        const cleanPath = path.split("#")[0].split("?")[0];

        if (cleanPath === "/") { return "/" }
        return cleanPath.replace(/\/+$/, "");
    };

    const isActive = (href) => {
        if (!href) return false;

        const currentPath = normalizePath(pathname);
        const targetPath = normalizePath(href);

        if (targetPath === "/") {
            return currentPath === "/";
        }

        return (
            currentPath === targetPath ||
            currentPath.startsWith(`${targetPath}/`)
        );
    };

    const isParentActive = (item) => {
        if (item?.path) {
            return isActive(item.path);
        }

        return item?.children?.some((child) =>
            isActive(child?.path)
        );
    };

    const toggleMenu = () => {
        setIsMenuOpen((previous) => !previous);
    };

    const closeMenu = () => {
        setIsMenuOpen(false);
        setOpenDropdown(null);
    };

    const toggleDropdown = (index) => {
        setOpenDropdown((previous) =>
            previous === index ? null : index
        );
    };

    useEffect(() => {
        setIsMenuOpen(false);
        setOpenDropdown(null);
    }, [pathname]);

    useLayoutEffect(() => {
        if (!isMenuOpen) return;

        const html = document.documentElement;
        const body = document.body;
        const previousHtmlOverflow = html.style.overflow;
        const previousBodyOverflow = body.style.overflow;

        const previousHtmlOverscroll = html.style.overscrollBehavior;
        const previousBodyOverscroll = body.style.overscrollBehavior;

        html.style.overflow = "hidden";
        body.style.overflow = "hidden";

        html.style.overscrollBehavior = "none";
        body.style.overscrollBehavior = "none";

        const handleEscape = (event) => {
            if (event.key === "Escape") {
                closeMenu();
            }
        };

        window.addEventListener("keydown", handleEscape);

        return () => {
            html.style.overflow = previousHtmlOverflow;
            body.style.overflow = previousBodyOverflow;

            html.style.overscrollBehavior = previousHtmlOverscroll;
            body.style.overscrollBehavior = previousBodyOverscroll;
            window.removeEventListener("keydown", handleEscape);
        };
    }, [isMenuOpen]);

    return (
        <Fragment>
            <nav className='fixed left-0 right-0 top-0 py-7 z-1100 w-full px-5 sm:px-10 transition-all duration-300 ease-in'>
                <div className='container mx-auto'>
                    <div className='flex items-center justify-between h-20 rounded-full py-4 bg-surface'>
                        <Link href='/' aria-label="Home" className="flex shrink-0 items-center">
                            <img src='/logo/mindclaire-logo.svg' alt='Mindclaire Logo' className='sm:pl-12 pl-8 mt-1 sm:h-max h-9' />
                        </Link>

                        <div className='lg:flex items-center xl:gap-10 lg:gap-6 hidden text-primary pr-5'>
                            {NAV_MENU?.map((item, index) => {
                                const active = isParentActive(item);

                                return (
                                    <div key={index} className="group relative">
                                        {item?.children ? (
                                            <Fragment>
                                                <button type="button" className={`flex cursor-pointer items-center gap-1.5 whitespace-nowrap 
                                                    transition-colors duration-300 ${active ? "text-accent" : "text-primary"}`}
                                                >
                                                    <span className='block'>{item?.label}</span>

                                                    <span className="transition-transform duration-300">
                                                        <FiChevronDown className={`transition-transform duration-300 
                                                            ease-in group-hover:rotate-180`}
                                                        />
                                                    </span>
                                                </button>

                                                <div className={`absolute left-0 px-4 bg-white text-ink rounded-xl shadow-lg 
                                                    opacity-0 group-hover:opacity-100 w-max invisible pt-4 pb-2 min-w-50
                                                    group-hover:visible transition-all duration-200 z-50 top-14`}
                                                >
                                                    {item?.children?.map((child, idx) => {
                                                        const childActive = isActive(child?.path)

                                                        return (
                                                            <Link key={idx} href={child?.path} className={`flex items-center gap-3 rounded-lg
                                                                px-4 py-2 body-m transition-all duration-300 text-[#353039] hover:bg-lavender
                                                                ease-in mb-2 ${childActive ? "bg-lavender text-primary" : "text-ink"}`}
                                                            >
                                                                <span className={`h-2 w-2 shrink-0 rounded-full
                                                                    ${childActive ? "bg-primary" : "bg-accent"}`}
                                                                />

                                                                {child?.label}
                                                            </Link>
                                                        )
                                                    }
                                                    )}
                                                </div>
                                            </Fragment>
                                        ) : (
                                            <Link href={item?.path} className='relative whitespace-nowrap transition-colors duration-300'>
                                                {item?.label}

                                                <span className={`absolute -bottom-2 left-0 h-0.5 bg-primary transition-all
                                                    duration-300 ease-in ${active ? "w-full" : "w-0 group-hover:w-full"}`}
                                                />
                                            </Link>
                                        )}
                                    </div>
                                );
                            })}

                            <Button href='' size='sm'>
                                Book a Consultation
                            </Button>
                        </div>

                        <motion.button type="button" onClick={toggleMenu} aria-expanded={isMenuOpen} whileTap={{ scale: 0.9 }}
                            aria-label={isMenuOpen ? "Close navigation menu" : "Open navigation menu"} className={`relative flex lg:hidden 
                            h-10 w-10 shrink-0 items-center justify-center text-accent mr-5 cursor-pointer`}
                        >
                            <AnimatePresence mode="wait">
                                {isMenuOpen ? (
                                    <motion.span key="close" initial={{ opacity: 0, rotate: -90, scale: 0.7 }}
                                        animate={{ opacity: 1, rotate: 0, scale: 1 }} transition={{ duration: 0.2 }}
                                        exit={{ opacity: 0, rotate: 90, scale: 0.7 }} className="absolute"
                                    >
                                        <RxCross2 size={35} />
                                    </motion.span>
                                ) : (
                                    <motion.span key="menu" initial={{ opacity: 0, rotate: 90, scale: 0.7 }}
                                        animate={{ opacity: 1, rotate: 0, scale: 1 }} transition={{ duration: 0.2 }}
                                        exit={{ opacity: 0, rotate: -90, scale: 0.7 }} className="absolute"
                                    >
                                        <RiMenuLine size={35} />
                                    </motion.span>
                                )}
                            </AnimatePresence>
                        </motion.button>
                    </div>
                </div>
            </nav>

            <AnimatePresence>
                {isMenuOpen && (
                    <Fragment>
                        <motion.button type="button" aria-label="Close mobile menu" onClick={closeMenu} variants={overlayVariants}
                            initial="hidden" animate="visible" exit="exit" className="fixed inset-0 z-1150 bg-black/50 backdrop-blur-[2px]"
                        />

                        <motion.aside variants={drawerVariants} initial="hidden" animate="visible" exit="exit"
                            className="fixed right-0 top-0 z-1200 flex h-full w-[88%] max-w-98 flex-col overflow-hidden bg-surface lg:hidden"
                        >
                            <div className="pointer-events-none absolute -right-20 -top-20 h-80 w-64 rounded-full bg-accent/30 blur-[90px]" />
                            <div className="pointer-events-none absolute -left-20 -bottom-20 h-80 w-64 rounded-full bg-accent/30 blur-[90px]" />

                            <motion.div variants={mobileHeaderVariants}
                                className="relative z-10 flex h-24 shrink-0 items-center justify-between border-b border-border/40 px-5"
                            >
                                <Link href="/" onClick={closeMenu} aria-label="Home">
                                    <img src="/logo/mindclaire-logo.svg" alt="Mindclaire Logo" className="h-auto w-max" />
                                </Link>

                                <motion.button type="button" onClick={closeMenu} aria-label="Close navigation menu" whileTap={{ scale: 0.9 }}
                                    className="relative flex lg:hidden h-10 w-10 shrink-0 items-center justify-center text-accent cursor-pointer"
                                >
                                    <RxCross2 size={35} />
                                </motion.button>
                            </motion.div>

                            <div className="relative z-10 min-h-0 flex-1 overflow-y-auto overflow-x-hidden overscroll-contain px-5">
                                <motion.ul variants={menuContainerVariants} initial="hidden" animate="visible" exit="exit">
                                    {NAV_MENU?.map((item, index) => {
                                        const active = isParentActive(item);
                                        const dropdownOpen = openDropdown === index;

                                        return (
                                            <motion.li key={index} variants={menuItemVariants}
                                                className="overflow-hidden border-b border-border/40"
                                            >
                                                {item.children ? (
                                                    <Fragment>
                                                        <button type="button" onClick={() => toggleDropdown(index)}
                                                            className={`flex w-full items-center justify-between transition-colors duration-300
                                                            ease-in body-m py-5 ${active ? "text-primary" : "text-ink"}`}
                                                        >
                                                            <span>{item?.label}</span>

                                                            <motion.span animate={{ rotate: dropdownOpen ? 180 : 0 }} transition={{ duration: 0.3 }}>
                                                                <FiChevronDown className="h-5 w-5" />
                                                            </motion.span>
                                                        </button>

                                                        <AnimatePresence initial={false}>
                                                            {dropdownOpen && (
                                                                <motion.div key="dropdown" exit="exit" className="overflow-hidden"
                                                                    variants={dropdownVariants} initial="hidden" animate="visible"
                                                                >
                                                                    <div className="mb-4 rounded-2xl bg-lavender p-4">
                                                                        {item.children.map((child, idx) => {
                                                                            const childActive = isActive(child?.path);

                                                                            return (
                                                                                <motion.div key={idx} animate={{ opacity: 1, x: 0 }}
                                                                                    initial={{ opacity: 0, x: 20 }}
                                                                                    transition={{ delay: idx * 0.05, duration: 0.3 }}
                                                                                >
                                                                                    <Link href={child?.path} onClick={closeMenu}
                                                                                        className={`flex items-center gap-3 rounded-xl px-4 py-3
                                                                                        body-m transition-colors duration-300 ease-in
                                                                                        ${childActive ? "bg-surface text-primary" :
                                                                                                "text-ink hover:bg-surface hover:text-primary"}`}
                                                                                    >
                                                                                        <span className={`h-2 w-2 shrink-0 rounded-full
                                                                                            ${childActive ? "bg-primary" : "bg-accent/30"}`}
                                                                                        />
                                                                                        {child?.label}
                                                                                    </Link>
                                                                                </motion.div>
                                                                            );
                                                                        })}
                                                                    </div>
                                                                </motion.div>
                                                            )}
                                                        </AnimatePresence>
                                                    </Fragment>
                                                ) : (
                                                    <Link href={item?.path} onClick={closeMenu} className={`group flex items-center 
                                                        justify-between py-5 body-m ${active ? "text-primary" : "text-ink"}`}
                                                    >
                                                        <span className="transition-transform duration-300 group-hover:translate-x-2 ease-in">
                                                            {item?.label}
                                                        </span>

                                                        <motion.span initial={{ scale: 0 }} animate={{ scale: active ? 1 : 0 }}
                                                            className="h-2 w-2 rounded-full bg-primary"
                                                        />
                                                    </Link>
                                                )}
                                            </motion.li>
                                        )
                                    })}
                                </motion.ul>

                                <motion.div variants={menuContainerVariants} initial="hidden" animate="visible" className="mb-7 mt-7 space-y-3">
                                    <motion.div variants={menuItemVariants} whileTap={{ scale: 0.97 }}>
                                        <Button href='/' size='sm'>
                                            Book a Consultation
                                        </Button>
                                    </motion.div>
                                </motion.div>
                            </div>
                        </motion.aside>
                    </Fragment>
                )}
            </AnimatePresence>
        </Fragment>
    );
};

export default Navbar