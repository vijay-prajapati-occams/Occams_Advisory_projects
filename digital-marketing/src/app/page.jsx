"use client";

import Image from "next/image";
import { Fragment, useState } from "react";
import Certificates from "@/components/Certificates";
import GetFromDay from "@/components/GetFromDay";
import FreeDigital from "@/components/FreeDigital";
import Industry from "@/components/Industry";
import GetStarted from "@/components/GetStarted";
import GetStartedPopup from "@/components/GetStartedPopup";
import OurWork from "@/components/OurWork";
import { withBasePath } from "@/utils/basePath";

const Home = () => {
    const [isPopupOpen, setIsPopupOpen] = useState(false);

    return (
        <Fragment>
            <div className="px-2.5 py-3">
                <section className="relative w-full lg:h-screen lg:pt-0 lg:pb-0 pt-30 pb-7">
                    <video className="absolute top-0 left-0 w-full h-full object-cover sm:rounded-[30px] rounded-[20px]"
                        autoPlay muted loop playsInline
                    >
                        <source src={withBasePath("/videos/digital-hero.webm")} type="video/mp4" />
                    </video>

                    <div className="relative w-full h-full sm:px-12.5 px-5 flex items-center">
                        <div className="container mx-auto">
                            <div className="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                                <div className="lg:col-span-6">
                                    <h4 className={`text-large-title text-white text-shadow-[0px_0px_19.5px_0px_#00000040]`}>
                                        Try Our Digital Marketing Service Free for 30 Days
                                    </h4>

                                    <button
                                        type="button"
                                        onClick={() => setIsPopupOpen(true)}
                                        className={`sm:text-lg text-base inline-flex items-center text-white
                                        py-3.75 pl-7.5 pr-3.75 gap-3 bg-black rounded-full hover:scale-105 mt-6
                                        transition-all duration-500 ease-in group`}
                                    >
                                        Book A FREE Digital Audit
                                        <Image
                                            className="transition-all duration-500 ease-in group-hover:rotate-44"
                                            src={withBasePath("/logo/arrow.svg")}
                                            alt="Arrow Right"
                                            width={24}
                                            height={24}
                                        />
                                    </button>
                                </div>

                                <div className="lg:col-span-6">
                                    <GetStarted />
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <div className="spacing">
                <Industry />
            </div>

            <div className="spacing">
                <GetFromDay />
            </div>

            <div className="spacing">
                <OurWork />
            </div>

            <div className="spacing">
                <FreeDigital />
            </div>

            <div className="spacing">
                <Certificates />
            </div>

            <GetStartedPopup isOpen={isPopupOpen} onClose={() => setIsPopupOpen(false)} />
        </Fragment>
    );
}

export default Home
