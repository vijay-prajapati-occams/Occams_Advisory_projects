"use client";

import { motion, useMotionValue, animate } from "framer-motion";
import React, { Fragment, useEffect } from "react";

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
        <motion.div className={`lg:w-15.25 md:w-14 w-5 rounded-full ${className}`} style={{
            height: height, backgroundColor: backgroundColor,
            scaleY: scale, transformOrigin: "center",
        }} />
    );
}

function VoiceBarHorizontal({ width, backgroundColor, speed = 500, className = "" }) {
    const scale = useMotionValue(1);

    useEffect(() => {
        const loop = setInterval(() => {
            animate(scale, 0.75 + Math.random() * 0.55, { duration: 0.6, ease: "easeInOut" });
        }, speed);
        return () => clearInterval(loop);
    }, [scale, speed]);

    return (
        <motion.div className={`h-10 rounded-full shrink-0 ${className}`} style={{
            width: width, backgroundColor,
            scaleX: scale, transformOrigin: "center",
        }} />
    );
}

function VoicePill({ height, backgroundColor, label, title, className = "" }) {
    const scale = useMotionValue(1);

    useEffect(() => {
        const loop = setInterval(() => {
            animate(
                scale, 0.92 + Math.random() * 0.15,
                { duration: 0.7, ease: "easeInOut" }
            );
        }, 1000 + Math.random() * 400);

        return () => clearInterval(loop);
    }, [scale]);

    return (
        <motion.div className={`rounded-full flex flex-col items-center py-16 px-4 justify-center ${className}`}
            style={{
                height: height, backgroundColor: backgroundColor,
                scaleY: scale, transformOrigin: "center",
            }}
        >
            <h2 className="heading-2 text-white">{label}</h2>
            <h6 className="heading-6 text-white">{title}</h6>
        </motion.div>
    );
}

function VoicePillHorizontal({ width, backgroundColor, label, title, className = "" }) {
    const scale = useMotionValue(1);

    useEffect(() => {
        const loop = setInterval(() => {
            animate(
                scale, 0.92 + Math.random() * 0.15,
                { duration: 0.7, ease: "easeInOut" }
            );
        }, 1000 + Math.random() * 400);

        return () => clearInterval(loop);
    }, [scale]);

    return (
        <motion.div className={`rounded-full flex flex-col items-center py-4 px-4 justify-center ${className}`}
            style={{
                backgroundColor: backgroundColor,
                scaleX: scale, transformOrigin: "center",
            }}
        >
            <h2 className="heading-2 text-white">{label}</h2>
            <h6 className="heading-6 text-white">{title}</h6>
        </motion.div>
    );
}

const Highlights = () => {
    return (
        <Fragment>
            <section style={{ backgroundImage: `url(/images/highligh.svg)` }} className={`bg-cover bg-center
                 justify-center items-center relative sm:px-10 px-5 hidden md:flex`}
            >
                <div className='container mx-auto flex items-center justify-center gap-5 md:gap-6 lg:gap-9'>
                    <VoiceBar height={111} backgroundColor="#DCF5FF" />
                    <VoicePill height={400} backgroundColor="#F36B21" label="50+"
                        title="Episodes" className="md:w-49 w-32"
                    />

                    <VoiceBar height={200} backgroundColor="#FFE8DC" />
                    <VoicePill height={300} backgroundColor="#F49B69" label="10K+"
                        title="Listeners" className="md:w-49.25 w-32.25"
                    />

                    <VoiceBar height={300} backgroundColor="#DCF5FF" />
                    <VoicePill height={370} backgroundColor="#F36B21" label="4.9"
                        title="Rating" className="md:w-48.5 w-31.5"
                    />

                    <VoiceBar height={285} backgroundColor="#FFE8DC" />
                    <VoiceBar height={200} backgroundColor="#DCF5FF" />
                    <VoiceBar height={200} backgroundColor="#F49B69" />
                    <VoiceBar height={111} backgroundColor="#FFA069" />
                </div>
            </section>

            <section className={`spacing md:hidden flex justify-center items-center 
                relative sm:px-10 px-5`}
            >
                <div className='container mx-auto flex flex-col items-center justify-center gap-5'>
                    <VoiceBarHorizontal width={100} backgroundColor="#DCF5FF" />
                    <VoicePillHorizontal backgroundColor="#FDBD98" label="50+"
                        title="Episodes" className="w-65"
                    />

                    <VoiceBarHorizontal width={170} backgroundColor="#FFE8DC" />
                    <VoicePillHorizontal backgroundColor="#F49B69" label="10K+"
                        title="Listeners" className="w-65.25"
                    />

                    <VoiceBarHorizontal width={230} backgroundColor="#DCF5FF" />
                    <VoicePillHorizontal backgroundColor="#F36B21" label="4.9"
                        title="Rating" className="w-64.5"
                    />

                    <VoiceBarHorizontal width={260} backgroundColor="#FFE8DC" />
                    <VoiceBarHorizontal width={170} backgroundColor="#DCF5FF" />
                    <VoiceBarHorizontal width={100} backgroundColor="#F49B69" />
                </div>
            </section>
        </Fragment>
    )
}

export default Highlights