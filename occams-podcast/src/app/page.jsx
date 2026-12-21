"use client";

import Link from "next/link";
import Image from "next/image";
import { Fragment, useEffect } from "react";
import { BADGES_ITEMS, PODCAST_EXISTS } from "@/utils/staticData";
import Highlights from "@/components/Highlights";
import EpisodeWave from "@/components/EpisodeWave";
import Playlist from "@/components/Playlist";
import TeamWave from "./team/TeamWave";

const Home = () => {
    useEffect(() => {
        const MID = () => window.innerHeight / 2;
        const nodes = Array.from(document.querySelectorAll("[data-split]"));

        nodes.forEach((node) => {
            const text = node.textContent || "";
            node.textContent = "";

            const frag = document.createDocumentFragment();
            const charSpans = [];

            for (let i = 0; i < text.length; i++) {
                const ch = text[i];

                if (ch === " ") {
                    frag.appendChild(document.createTextNode(" "));
                    continue;
                }

                const span = document.createElement("span");
                span.className = "subhead-2 text-[#000000] char";
                span.textContent = ch;

                charSpans.push(span);
                frag.appendChild(span);
            }

            node.appendChild(frag);
            node._chars = charSpans;
            node._activeCount = 0;
        });

        const clamp = (v, a, b) => Math.min(b, Math.max(a, v));

        function update() {
            const mid = MID();

            nodes.forEach((node) => {
                const rect = node.getBoundingClientRect();
                const chars = node._chars || [];
                if (!chars.length) return;

                const progress = clamp((mid - rect.top) / Math.max(rect.height, 1), 0, 1);
                const target = Math.floor(progress * chars.length);

                if (target === node._activeCount) return;

                if (target > node._activeCount) {
                    for (let i = node._activeCount; i < target; i++) {
                        const s = chars[i];
                        if (!s) continue;
                        s.classList.remove("text-[#000000]");
                        s.classList.add("text-[#0087BD]");
                        s.style.fontStyle = "normal";
                    }
                } else {
                    for (let i = target; i < node._activeCount; i++) {
                        const s = chars[i];
                        if (!s) continue;
                        s.classList.add("text-[#000000]");
                        s.classList.remove("text-[#0087BD]");
                        s.style.fontStyle = "italic";
                    }
                }

                node._activeCount = target;
            });
        }

        const style = document.createElement("style");
        style.textContent = `.char { transition: color .18s ease-out; }`;
        document.head.appendChild(style);

        update();
        let ticking = false;

        const onScroll = () => {
            if (!ticking) {
                requestAnimationFrame(() => {
                    update();
                    ticking = false;
                });
                ticking = true;
            }
        };

        window.addEventListener("scroll", onScroll, { passive: true });
        window.addEventListener("resize", update);

        return () => {
            window.removeEventListener("scroll", onScroll);
            window.removeEventListener("resize", update);
            style.remove();
        };
    }, []);

    return (
        <Fragment>
            <section className="relative h-screen">
                <div className="absolute inset-0">
                    <div style={{ backgroundImage: "url(/images/home-banner-desktop.webp)" }}
                        className="hidden md:block h-full bg-cover lg:bg-center md:bg-position-[46%] bg-position-[80%]"
                    />

                    <div className="block md:hidden h-full w-full bg-cover bg-center"
                        style={{ backgroundImage: "url(/images/home-banner-mobile.webp)" }}
                    />
                </div>

                <div className='sm:px-10 px-5 h-full'>
                    <div className="container mx-auto h-full">
                        <div className="relative z-10 grid grid-cols-1 md:grid-cols-2 items-center gap-6 h-full">

                            <div />

                            <div className="lg:mt-15 sm:mt-25 h-full flex flex-col sm:justify-center justify-end pb-7.5 sm:pb-0">
                                <Image id="logo" className='w-max mt-2' width={0} height={0} priority
                                    src='/logo/occams-podcast-footer.svg' alt="Occams Podcast"
                                />

                                <h1 className={`heading-1 sm:py-3.5 py-2 text-white`}>
                                    Inception to Infinity Podcast
                                </h1>

                                <p className="font-light body-2 text-[#E8E8E8]">
                                    A dialogue for system builders on capital, technology, and governance. Deep dives into
                                    reasoning, structure, and trade-offs; not surface-level sound bites.
                                </p>

                                <div className={`group inline-flex flex-nowrap items-center rounded-full mt-6 py-3.5 pl-8 
                                    pr-3.5 justify-center whitespace-nowrap gap-4 bg-[#F36B21] text-[#ffffff] w-max
                                    shadow-[0_10px_24px_rgba(243,107,33,0.3)] body-1 font-semibold!`}
                                >
                                    <span className="whitespace-nowrap">Listen Now</span>

                                    <div className="flex gap-2">
                                        <Link href="https://open.spotify.com/show/1FCHwR8dWex7l8jHjFqKou?si=0dbe85ff6bdb471b"
                                            target="_blank"
                                        >
                                            <img src='/images/spotify-banner.svg' alt="Spotify Banner" className={`h-auto 
                                                w-max shrink-0 transition-all duration-300 hover:-translate-y-[1.75px]`}
                                            />
                                        </Link>

                                        <Link href="https://youtube.com/@occams_advisory?si=OZVBc-R1Ch04GIT1" target="_blank">
                                            <img src='/images/you-tube-banner.svg' alt="You Tube Banner" className={`h-auto 
                                                w-max shrink-0 transition-all duration-300 hover:-translate-y-[1.75px]`}
                                            />
                                        </Link>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section className="sm:px-10 px-5">
                <div className="container mx-auto spacing relative">
                    <p className={`inline-flex w-max items-center rounded-full bg-[#FFFFFF1A] py-2
                        caption-2 text-[#F36B21] font-normal`}
                    >
                        Latest Episodes
                    </p>

                    <h4 className="heading-4 text-black mt-2.5 font-normal">
                        Featured Conversations
                    </h4>

                    <Playlist mode="home" />
                </div>
            </section>

            <div className="spacing">
                <Highlights />
            </div>

            <section className="sm:px-10 px-5">
                <div className="container mx-auto spacing">
                    <div className="grid grid-cols-12 gap-6">
                        <div className="col-span-12 lg:col-span-4">
                            <span className={`inline-flex w-max items-center rounded-full bg-[#FFFFFF1A] py-1.5 
                                caption-2 text-[#F36B21] font-normal`}
                            >
                                About the Podcast
                            </span>

                            <h4 className="heading-4 text-[#000000] mt-2.5 font-normal">
                                Why This <br className="lg:flex hidden" /> Podcast Exists
                            </h4>
                        </div>

                        <div className="col-span-12 lg:col-span-8 lg:mt-0 mt-4 ">
                            <h6 className="subhead-2 text-[#0087BD]">
                                <span style={{ fontStyle: "normal" }}>Inception </span>

                                <span className="text-[#000000]" id="why-we-exist" data-split>
                                    to Infinity is a long-form podcast for those building and governing systems.
                                    We explore decision mechanics, capital, and organizational design, prioritizing reasoning
                                    and trade-offs over sound bites. While modern growth rewards speed, speed rarely rewards clarity. We exist to slow
                                    down, question assumptions and map consequences to understand how intention
                                    becomes structure and structure becomes legacy. We examine the foundations before
                                    organizations scale.
                                </span>
                            </h6>
                        </div>
                    </div>
                </div>
            </section>

            <section className="sm:px-10 px-5">
                <div className="container mx-auto">
                    <div className="py-7 overflow-visible sm:overflow-visible md:overflow-visible">
                        <div className={`relative flex md:flex-row flex-col justify-center items-center 
                            md:[&:hover>div:not(:hover)]:blur-[3px] md:[&:hover>div:not(:hover)]:opacity-60`}
                        >
                            {PODCAST_EXISTS?.map((data, index) => {
                                const rotation = index === 0 ? "rotate-3" : index === 1 ?
                                    "-rotate-4" : index === 2 ? "rotate-5" : "-rotate-7"

                                const overlap = index !== 0 ? "md:-ml-40 lg:-ml-30 -mt-20 md:mt-0" : "";

                                return (
                                    <div key={index} className={`relative cursor-pointer transition-all duration-300 
                                        ease-in-out will-change-transform hover:z-50 hover:-translate-y-3 active:z-50 
                                        active:-translate-y-2 ${overlap}`}
                                    >
                                        <img src={data?.image} alt={data?.title}
                                            className="w-75 sm:w-100 h-auto object-contain"
                                        />

                                        <div className={`absolute inset-0 lg:px-10 px-8 flex flex-col justify-center 
                                            ${rotation}`}
                                        >
                                            <h5 className="heading-5 text-white md:max-w-45 max-w-35">
                                                {data?.title}
                                            </h5>
                                            <p className="md:mt-3 mt-2 body-2 text-white">{data?.desc}</p>
                                        </div>
                                    </div>
                                )
                            })}
                        </div>
                    </div>
                </div>
            </section>

            <section className="sm:px-10 px-5">
                <div className="container mx-auto spacing">
                    <div className={`grid grid-cols-1 rounded-[30px] bg-[#FFE8DC] py-7 md:py-12 px-5 
                        lg:px-12 lg:grid-cols-12 gap-8`}
                    >
                        <div className="lg:col-span-6 flex flex-col justify-center">
                            <Image id="logo" className='w-50 h-13' width={0} height={0} alt="Occams"
                                src='/logo/occams-blue-svg.svg'
                            />

                            <h6 className="mt-6 heading-6 text-[#000000]">The Thinking Behind the Conversations</h6>
                            <h6 className="mt-5 italic heading-6 text-[#F36B21] font-extrabold">Our Genesis</h6>

                            <p className="heading-6 text-[#F36B21]">
                                Since 2012, we’ve helped businesses move from ambition to sustainable scale via capital
                                markets and fintech. Our expertise informs Inception to Infinity, our flagship podcast
                                for leaders building with conviction.
                            </p>

                        </div>

                        <div className="lg:col-span-6 flex lg:justify-end">
                            <img src="/images/conversations-home.webp" alt="Podcast Host" className="w-full h-auto" />
                        </div>
                    </div>
                </div>
            </section>

            <div className="spacing">
                <TeamWave />
            </div>

            <section className="sm:px-10 px-5">
                <div className="container mx-auto spacing">
                    <h6 className="text-[#000000] heading-4 text-center">
                        Join a conversation that outlives the news cycle & builds
                        <br className="hidden lg:block" /> lasting legacy.
                    </h6>

                    <p className="mt-4 text-center body-2 text-[#B7B7B7]">Subscribe and stay inspired</p>

                    <div className="mt-10 hidden lg:flex flex-wrap items-center justify-center gap-4">
                        {BADGES_ITEMS?.map((item, index) => (
                            <Link target="_blank" key={index} href={item?.href} className={`group inline-flex items-center gap-3
                                transition hover:-translate-y-px`}
                            >
                                <img src={item?.image} alt={item?.name} className="w-max h-auto" />
                            </Link>
                        ))}
                    </div>

                    <div className="mt-10 grid grid-cols-2 sm:flex lg:hidden flex-wrap items-center justify-center gap-4">
                        {BADGES_ITEMS?.map((item, index) => (
                            <Link key={index} href={item?.href} className={`group inline-flex items-center gap-3
                                transition hover:-translate-y-px justify-evenly`}
                            >
                                <img src={item?.mobile_image} alt={item?.name} className="w-max h-auto" />
                            </Link>
                        ))}
                    </div>
                </div>
            </section>

            {/* <div className="spacing">
                <EpisodeWave />
            </div> */}
        </Fragment>
    );
}

export default Home
