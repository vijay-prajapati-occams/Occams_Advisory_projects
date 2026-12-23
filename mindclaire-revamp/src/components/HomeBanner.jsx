"use client";

import { motion } from "framer-motion";
import FloatingLabel from "./FloatingLabel";
import Button from "./ui/Button";

const FLOATING_LABELS = [
    {
        title: "Therapy Session",
        className: "xl:top-0 lg:-top-2 xl:left-0 lg:-left-10",
        dotPosition: "right",
    },
    {
        title: "Medication Review",
        className: "xl:-right-28 xl:top-28 lg:top-18 lg:-right-30",
        dotPosition: "left",
    },
    {
        title: "Psychiatric Evaluation",
        className: "xl:-left-12 xl:top-50 xl:block hidden",
        dotPosition: "right",
    },
];

const PROFILE_TAGS = ["Clinician", "Researcher", "QME", "Speaker", "Advisor"];

const STATS = [
    { value: "500+", label: "Patient Cured" },
    { value: "500+", label: "Patient Cured" },
    { value: "500+", label: "Patient Cured" },
    { value: "500+", label: "Patient Cured" },
];

const HomeBanner = () => {
    return (
        <section style={{ backgroundImage: `url(/images/home_banner.webp)` }} className={`home-banner bg-cover
            bg-no-repeat bg-center sm:px-10 px-5 flex items-center h-auto lg:pt-0 pt-34`}
        >
            <div className="container relative mx-auto h-full">
                <div className="grid h-full grid-cols-1 items-end gap-5 lg:grid-cols-12">
                    <motion.div initial={{ opacity: 0, x: -50 }} animate={{ opacity: 1, x: 0 }}
                        transition={{ duration: 0.85, delay: 0.25, ease: [0.16, 1, 0.3, 1] }}
                        className="relative z-40 order-1 lg:col-span-3 xl:pb-22 lg:pb-16"
                    >
                        <p className="caption uppercase text-primary">Integrative Psychiatry & Clinical Leadership</p>
                        <h1 className="heading-2 mt-1 text-primary"> Dr. Ritu Goel, </h1>
                        <h5 className="mt-2 heading-5 uppercase text-accent">MD, DFAACAP</h5>

                        <div className="mt-5 flex flex-wrap justify-start gap-4 lg:gap-3">
                            <Button size="md" withArrow>Schedule Your free call</Button>
                            <Button size="md" variant="secondary" withArrow className="lg:min-w-65 min-w-56.25">
                                Clinical Services
                            </Button>
                        </div>
                    </motion.div>

                    <div className="relative z-40 order-3 flex h-full items-end justify-center lg:order-2 lg:col-span-5">
                        <div className="relative flex w-full items-end justify-center">
                            <div className="relative w-fit">
                                <img src="/images/ritu-goel.webp" alt="Dr. Ritu Goel" width="624" height="694"
                                    className="block lg:h-auto sm:h-100 h-auto w-full max-w-156 object-contain sm:mt-0 mt-12.5"
                                />

                                <div className="pointer-events-none absolute inset-0 z-30 hidden lg:block">
                                    {FLOATING_LABELS.map((item, index) => (
                                        <motion.div key={index} initial={{ opacity: 0, y: 20, scale: 0.9 }}
                                            animate={{ opacity: 1, y: [0, -6, 0], scale: 1 }} className={`absolute ${item.className}`}
                                            transition={{
                                                opacity: { delay: 0.65 + index * 0.12, duration: 0.5 },
                                                scale: { delay: 0.65 + index * 0.12, duration: 0.5 },
                                                y: {
                                                    delay: 1.2 + index * 0.15, duration: 3.5 + index * 0.4,
                                                    repeat: Infinity, ease: "easeInOut"
                                                },
                                            }}
                                        >
                                            <FloatingLabel title={item?.title} dotPosition={item?.dotPosition} />
                                        </motion.div>
                                    ))}
                                </div>
                            </div>

                            <motion.div initial={{ opacity: 0, x: -20 }} animate={{ opacity: 1, x: 0, y: [0, -4, 0] }}
                                className="pointer-events-none absolute sm:top-5 top-6 sm:left-[12%] left-0 z-40 lg:hidden"
                                transition={{
                                    opacity: { delay: 0.8, duration: 0.5 }, x: { delay: 0.8, duration: 0.5 },
                                    y: { delay: 1.3, duration: 3, repeat: Infinity, ease: "easeInOut" },
                                }}
                            >
                                <FloatingLabel title="Therapy Session" dotPosition="right" />
                            </motion.div>
                        </div>
                    </div>

                    <motion.div initial={{ opacity: 0, x: 50 }} animate={{ opacity: 1, x: 0 }}
                        transition={{ duration: 0.85, delay: 0.35, ease: [0.16, 1, 0.3, 1] }}
                        className="relative z-40 order-2 flex lg:order-3 lg:col-span-4 xl:pb-22 lg:pb-16"
                    >
                        <div className="max-w-120 flex flex-col">
                            <p className="body-m text-primary order-1 lg:order-2 lg:mt-4">
                                Integrating clinical expertise, research, and strategic decision frameworks to support individuals, families, and
                                organizations navigating complex mental health journeys. Accepting new patients in Long Beach, California.
                            </p>

                            <div className="flex flex-wrap gap-3 lg:gap-4 order-2 lg:order-1 mt-4 lg:mt-0 max-w-87.5">
                                {PROFILE_TAGS?.map((tag, index) => (
                                    <Button key={index} size="sm" variant="secondary" disableHover className='bg-transparent font-normal'>
                                        {tag}
                                    </Button>
                                ))}
                            </div>
                        </div>
                    </motion.div>
                </div>

                {/* <motion.div initial={{ opacity: 0, y: 50 }} animate={{ opacity: 1, y: 0 }}
                    transition={{ duration: 0.8, delay: 0.75, ease: [0.16, 1, 0.3, 1] }}
                    className="absolute bottom-5 left-1/2 z-50 -translate-x-1/2 rounded-3xl bg-[#E3E0E033] backdrop-blur-[20px] w-full max-w-270"
                >
                    <div className="grid grid-cols-2 gap-y-8 lg:grid-cols-4 lg:gap-y-0 py-5 px-10">
                        {STATS?.map((item, index) => (
                            <div key={index} className={`relative flex flex-col ${index % 2 === 0 ? "items-start" : "items-center"}
                                 ${index === 0 ? "lg:items-start" : index === STATS.length - 1 ? "lg:items-end" : "lg:items-center"}`}
                            >
                                {index % 2 !== 0 && (
                                    <span className="absolute left-0 top-0 w-px h-full bg-surface lg:hidden" />
                                )}

                                {index !== 0 && (
                                    <span className="absolute left-0 top-0 w-px h-full bg-surface lg:flex hidden" />
                                )}

                                <div>
                                    <h1 className="heading-1 text-primary">{item?.value}</h1>
                                    <h4 className="heading-4 text-accent">{item?.label}</h4>
                                </div>
                            </div>
                        ))}
                    </div>
                </motion.div> */}
            </div>
        </section>
    );
};

export default HomeBanner