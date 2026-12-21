"use client";

import { motion, useMotionValue, animate } from "framer-motion";
import React, { Fragment, useEffect } from "react";
import Link from "next/link";

function VoiceBar({ height, backgroundColor, className = "", speed = 500 }) {
    const scale = useMotionValue(1);

    useEffect(() => {
        const loop = setInterval(() => {
            animate(scale, 0.75 + Math.random() * 0.55, {
                duration: 0.6, ease: "easeInOut",
            });
        }, speed);

        return () => clearInterval(loop);
    }, [scale, speed]);

    return (
        <motion.div className={`lg:w-12.75 md:w-11 rounded-full ${className}`} style={{
            height: height, backgroundColor: backgroundColor,
            scaleY: scale, transformOrigin: "center",
        }} />
    );
}

function VoiceBarHorizontal({ height, backgroundColor, speed = 500, className = "" }) {
    const scale = useMotionValue(1);

    useEffect(() => {
        const loop = setInterval(() => {
            animate(scale, 0.75 + Math.random() * 0.55, {
                duration: 0.6, ease: "easeInOut",
            });
        }, speed);

        return () => clearInterval(loop);
    }, [scale, speed]);

    return (
        <motion.div className={`lg:w-12.75 md:w-11 w-10 rounded-full ${className}`} style={{
            height: height, backgroundColor: backgroundColor,
            scaleY: scale, transformOrigin: "center",
        }} />
    );
}

const TeamWave = () => {
    return (
        <Fragment>
            <section className="sm:px-10 px-5">
                <div className="container mx-auto">
                    <h4 className="heading-4 text-white mb-6">Meet our hosts</h4>
                </div>
            </section>

            <section className="w-full flex justify-center items-center relative sm:px-10 px-5">
                <div className='container mx-auto hidden lg:flex items-center justify-center gap-9'>
                    <div className={`bg-[#0788BE] rounded-full xl:h-144 lg:h-96 sm:h-144 h-140 flex flex-col 
                        items-center justify-end`}
                    >
                        <div className="h-22.5 text-center">
                            <p className="xl:text-[22px] lg:text-sm text-[22px] text-white leading-7.5">Anupam Satyasheel</p>
                            <Link href="https://www.linkedin.com/in/anupamsatyasheel/" target="_blank"
                                className="flex gap-2.5 items-center justify-center xl:mt-2.5 lg:mt-0 mt-2.5"
                            >
                                <p className="xl:text-base lg:text-xs text-base text-white leading-6">Founder & Group CEO</p>
                                <img src="/images/linkedin.svg" className="xl:h-6 xl:w-6 lg:h-5 lg:w-5 h-6 w-6" alt="LinkedIn" />
                            </Link>
                        </div>

                        <img src="/images/anupam-satyasheel.png" className="lg:w-50 xl:w-max h-auto"
                            alt="Anupam Satyasheel"
                        />
                    </div>

                    <VoiceBar height={300} backgroundColor="#FFE2D3" />
                    <VoiceBar height={240} backgroundColor="#DCF5FF" />

                    <div className={`bg-[#0788BE] rounded-full xl:h-144 lg:h-96 sm:h-144 h-140 flex flex-col 
                        items-center justify-end`}
                    >
                        <div className="h-22.5 text-center">
                            <p className="xl:text-[22px] lg:text-sm text-[22px] text-white leading-7.5">David King</p>
                            <Link href="https://www.linkedin.com/in/thekingconsulting/" target="_blank"
                                className="flex gap-2.5 items-center justify-center xl:mt-2.5 lg:mt-0 mt-2.5"
                            >
                                <p className="xl:text-base lg:text-xs text-base text-white leading-6">Executive Advisor</p>
                                <img src="/images/linkedin.svg" className="xl:h-6 xl:w-6 lg:h-5 lg:w-5 h-6 w-6" alt="LinkedIn" />
                            </Link>
                        </div>

                        <img src="/images/david-king.png" className="lg:w-50 xl:w-max h-auto"
                            alt="David King"
                        />
                    </div>

                    <VoiceBar height={240} backgroundColor="#DCF5FF" />
                    <VoiceBar height={300} backgroundColor="#FFE2D3" />

                    <div className={`bg-[#0788BE] rounded-full xl:h-144 lg:h-96 sm:h-144 h-140 flex flex-col 
                        items-center justify-end`}
                    >
                        <div className="h-22.5 text-center">
                            <p className="xl:text-[22px] lg:text-sm text-[22px] text-white leading-7.5">Llajaira Soto</p>
                            <Link href="https://www.linkedin.com/in/llajaira-soto-3312b670/" target="_blank"
                                className="flex gap-2.5 items-center justify-center xl:mt-2.5 lg:mt-0 mt-2.5"
                            >
                                <p className="xl:text-base lg:text-xs text-base text-white leading-6">AVP Client Success</p>
                                <img src="/images/linkedin.svg" className="xl:h-6 xl:w-6 lg:h-5 lg:w-5 h-6 w-6" alt="LinkedIn" />
                            </Link>
                        </div>

                        <img src="/images/llajaira-soto.png" className="lg:w-50 xl:w-max h-auto"
                            alt="Llajaira Soto"
                        />
                    </div>
                </div>

                <div className="w-full container mx-auto lg:hidden flex flex-col items-center justify-center gap-10">
                    <div className={`bg-[#0788BE] rounded-full xl:h-144 lg:h-96 sm:h-144 h-140 flex flex-col 
                        items-center justify-end`}
                    >
                        <div className="h-22.5 text-center">
                            <p className="xl:text-[22px] lg:text-sm text-[22px] text-white leading-7.5">Anupam Satyasheel</p>
                            <Link href="https://www.linkedin.com/in/anupamsatyasheel/" target="_blank"
                                className="flex gap-2.5 items-center justify-center xl:mt-2.5 lg:mt-0 mt-2.5"
                            >
                                <p className="xl:text-base lg:text-xs text-base text-white leading-6">Founder & Group CEO</p>
                                <img src="/images/linkedin.svg" className="xl:h-6 xl:w-6 lg:h-5 lg:w-5 h-6 w-6" alt="LinkedIn" />
                            </Link>
                        </div>

                        <img src="/images/anupam-satyasheel.png" className="lg:w-50 xl:w-max h-auto"
                            alt="Anupam Satyasheel"
                        />
                    </div>

                    <div className="flex items-center justify-center gap-5">
                        <VoiceBarHorizontal height={150} backgroundColor="#DCF5FF" />
                        <VoiceBarHorizontal height={210} backgroundColor="#FFE2D3" />
                        <VoiceBarHorizontal height={210} backgroundColor="#D67541" />
                        <VoiceBarHorizontal height={150} backgroundColor="#E9A986" />
                    </div>

                    <div className={`bg-[#0788BE] rounded-full xl:h-144 lg:h-96 sm:h-144 h-140 flex flex-col 
                        items-center justify-end`}
                    >
                        <div className="h-22.5 text-center">
                            <p className="xl:text-[22px] lg:text-sm text-[22px] text-white leading-7.5">David King</p>
                            <Link href="https://www.linkedin.com/in/thekingconsulting/" target="_blank"
                                className="flex gap-2.5 items-center justify-center xl:mt-2.5 lg:mt-0 mt-2.5"
                            >
                                <p className="xl:text-base lg:text-xs text-base text-white leading-6">Executive Advisor</p>
                                <img src="/images/linkedin.svg" className="xl:h-6 xl:w-6 lg:h-5 lg:w-5 h-6 w-6" alt="LinkedIn" />
                            </Link>
                        </div>

                        <img src="/images/david-king.png" className="lg:w-50 xl:w-max h-auto"
                            alt="David King"
                        />
                    </div>

                    <div className="flex items-center justify-center gap-5">
                       <VoiceBarHorizontal height={150} backgroundColor="#DCF5FF" />
                        <VoiceBarHorizontal height={210} backgroundColor="#FFE2D3" />
                        <VoiceBarHorizontal height={210} backgroundColor="#D67541" />
                        <VoiceBarHorizontal height={150} backgroundColor="#E9A986" />
                    </div>

                    <div className={`bg-[#0788BE] rounded-full xl:h-144 lg:h-96 sm:h-144 h-140 flex flex-col 
                        items-center justify-end`}
                    >
                        <div className="h-22.5 text-center">
                            <p className="xl:text-[22px] lg:text-sm text-[22px] text-white leading-7.5">Llajaira Soto</p>
                            <Link href="https://www.linkedin.com/in/llajaira-soto-3312b670/" target="_blank"
                                className="flex gap-2.5 items-center justify-center xl:mt-2.5 lg:mt-0 mt-2.5"
                            >
                                <p className="xl:text-base lg:text-xs text-base text-white leading-6">AVP Client Success</p>
                                <img src="/images/linkedin.svg" className="xl:h-6 xl:w-6 lg:h-5 lg:w-5 h-6 w-6" alt="LinkedIn" />
                            </Link>
                        </div>

                        <img src="/images/llajaira-soto.png" className="lg:w-50 xl:w-max h-auto"
                            alt="Llajaira Soto"
                        />
                    </div>
                </div>
            </section>
        </Fragment>
    )
}

export default TeamWave