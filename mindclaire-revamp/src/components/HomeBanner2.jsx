"use client";

import { motion } from "framer-motion";
import Button from "./ui/Button";
import FloatingLabel from "./FloatingLabel";

const FLOATING_LABELS = [
    {
        title: "Therapy Session",
        className: "top-[20%] left-[30%]",
        dotPosition: "left",
    },
    {
        title: "Therapy Session",
        className: "top-[74%] left-0",
        dotPosition: "right",
    },
];

const HomeBanner2 = () => {
    return (
        <section style={{ backgroundImage: "url('/images/home_banner-02.webp')", }} className={`h-screen bg-cover 
            bg-no-repeat bg-center sm:px-10 px-5 flex items-center relative lg:pt-0 pt-24`}
        >
            <div className="container relative mx-auto h-full">
                <div className="grid h-full grid-cols-1 items-end gap-5 lg:grid-cols-12">
                    <motion.div initial={{ opacity: 0, x: -50 }} animate={{ opacity: 1, x: 0 }}
                        transition={{ duration: 0.85, delay: 0.25, ease: [0.16, 1, 0.3, 1] }}
                        className="relative z-40 order-1 lg:col-span-5 lg:pb-22"
                    >
                        <p className="caption uppercase text-white">Integrative Psychiatry & Clinical Leadership</p>
                        <h1 className="heading-2 mt-1 text-white"> Dr. Ritu Goel, </h1>
                        <h5 className="mt-2 heading-5 uppercase text-white">MD, DFAACAP</h5>

                        <p className="body-l text-white mt-5">
                            Integrating clinical expertise, research, and strategic decision frameworks to support individuals, families,
                            and organizations navigating complex mental health journeys. Accepting new patients in Long Beach, California.
                        </p>

                        <div className="mt-5 flex sm:flex-row flex-col flex-wrap justify-start gap-4 lg:gap-5 w-max">
                            <Button size="md" withArrow>Schedule Your free call</Button>
                            <Button size="md" variant="secondary" withArrow>Clinical Services</Button>
                        </div>
                    </motion.div>

                    <div className="relative z-40 order-2 min-h-40 lg:col-span-7 lg:h-full lg:min-h-0">
                        <div className="pointer-events-none absolute inset-0 z-30 hidden lg:block">
                            {FLOATING_LABELS?.map((item, index) => (
                                <motion.div key={index} initial={{ opacity: 0, y: 20, scale: 0.9 }}
                                    animate={{ opacity: 1, y: [0, -6, 0], scale: 1 }} className={`absolute ${item.className}`}
                                    transition={{
                                        opacity: { delay: 0.65 + index * 0.12, duration: 0.5 },
                                        scale: { delay: 0.65 + index * 0.12, duration: 0.5 },
                                        y: {
                                            delay: 1.2 + index * 0.15, repeat: Infinity,
                                            duration: 3.5 + index * 0.4, ease: "easeInOut"
                                        },
                                    }}
                                >
                                    <FloatingLabel title={item?.title} dotPosition={item?.dotPosition} />
                                </motion.div>
                            ))}
                        </div>

                        <motion.div initial={{ opacity: 0, x: -20 }} animate={{ opacity: 1, x: 0, y: [0, -4, 0] }}
                            className="pointer-events-none absolute -top-8 sm:left-[32%] left-15 z-40 lg:hidden"
                            transition={{
                                opacity: { delay: 0.8, duration: 0.5 }, x: { delay: 0.8, duration: 0.5 },
                                y: { delay: 1.3, duration: 3, repeat: Infinity, ease: "easeInOut" },
                            }}
                        >
                            <FloatingLabel title="Therapy Session" dotPosition="right" />
                        </motion.div>
                    </div>
                </div>
            </div>
        </section>
    );
};

export default HomeBanner2