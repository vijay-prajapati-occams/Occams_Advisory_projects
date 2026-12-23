<?php $title = "Occams | Ai";
$meta = "Occams | Ai";
$metakeyword = "";
include "header.php";
?>

<style>
    /* Hide extra slides until Slick initializes (prevents both showing on load) */
    .hero-slider:not(.slick-initialized)>* {
        display: none !important;
    }

    .hero-slider:not(.slick-initialized)>*:first-child {
        display: flex !important;
    }

    /* Hero tags – frosted blue pill, white text */
    .hero-tags {
        position: relative;
        z-index: 20;
    }

    .hero-tag {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 8px 18px;
        border-radius: 25px;
        background: rgb(255 255 255 / 17%);
        backdrop-filter: blur(5px);
        -webkit-backdrop-filter: blur(5px);
        color: #fff;
        font-size: 14px;
        font-weight: 500;
        white-space: nowrap;
    }

    /* Hero slider arrows – circular, left orange / right white */
    .hero-slider .slick-prev,
    .hero-slider .slick-next {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        z-index: 30;
        transition: opacity 0.2s;
        display: flex !important;
        align-items: center;
        justify-content: center;
        background: linear-gradient(124.07deg, #EF6A24 19.79%, #F99D3C 88.53%);
    }

    .hero-slider .slick-prev:hover,
    .hero-slider .slick-next:hover {
        opacity: 0.9;
    }

    .hero-slider .slick-prev {
        left: 15px;
        border: none;
    }

    .hero-slider .slick-prev:before,
    .hero-slider .slick-next:before {
        content: none;
    }

    .hero-slider .slick-prev i,
    .hero-slider .slick-next i {
        color: #fff;
        font-size: 1.1rem;
    }

    .hero-slider .slick-next {
        right: 15px;
        border: none;
    }

    /* Hero slider dots – pill-shaped, orange active */
    .hero-slider .slick-dots {
        bottom: -45%;
        z-index: 30;
    }

    .hero-slider .slick-dots li {
        width: auto;
        height: 6px;
        margin: 0 4px;
    }

    .hero-slider .slick-dots li button {
        width: 20px;
        height: 6px;
        padding: 0;
        border-radius: 4px;
        background: rgba(255, 255, 255, 0.8);
        transition: width 0.2s, background 0.2s;
    }

    .hero-slider .slick-dots li button:before {
        content: none;
    }

    .hero-slider .slick-dots li.slick-active button {
        width: 24px;
        background: #F06B25;
    }

    /* Hide arrows and dots below 1200px */
    @media (max-width: 1199px) {

        .hero-slider .slick-prev,
        .hero-slider .slick-next,
        .hero-slider .slick-dots {
            display: none !important;
        }
    }

    /* Mobile: slider text and buttons responsive */
    @media (max-width: 639px) {
        .hero-slider .hero-slide-inner {
            align-items: center;
            text-align: center;
        }

        .hero-slider .hero-slide-title {
            font-size: 1.35rem;
            line-height: 1.3;
            max-width: 100%;
        }

        .hero-slider .hero-slide-desc {
            font-size: 0.875rem;
            line-height: 1.5;
            max-width: 100%;
            text-align: center;
        }

        .hero-slider .hero-slide-btns {
            width: 100%;
            max-width: 320px;
            margin-left: auto;
            margin-right: auto;
        }

        .hero-slider .hero-slide-btns a {
            width: 100%;
        }

        .hero-slider .hero-tag {
            font-size: 0.75rem;
            padding: 6px 12px;
        }
    }
</style>

<!-- Banner Section -->
<section class="relative w-full h-[75vh] overflow-hidden lg:mt-25 mt-20">
    <video autoplay muted loop playsinline class="absolute top-0 left-0 w-full h-full object-cover z-0">
        <source src="./assets/videos/occams-ai-hero.webm" type="video/mp4">
    </video>

    <div class="relative w-full h-full sm:px-10 px-5 flex items-center">
        <div class="hero-slider container mx-auto">
            <!-- <div class="relative z-20 container mx-auto h-full flex items-center px-2 sm:px-0">
                <div class="hero-slide-inner relative flex sm:items-center items-start flex-col w-full">
                    <h1 class="hero-slide-title lg:text-[56px] sm:text-4xl text-2xl font-bold text-white">
                        Estimate your IEEPA Tariff Refund
                    </h1>

                    <p class="hero-slide-desc sm:text-2xl md:text-lg text-sm font-normal mx-auto mt-3 sm:text-center
                        text-left text-white">
                        Use our calculator and refund handbook to check eligibility, estimate a range, and
                        <br class="md:flex hidden">
                        understand filing steps.
                    </p>

                    <div class="hero-slide-btns flex sm:flex-row flex-col items-stretch sm:items-center gap-3 sm:gap-4 
                        mt-5 w-full sm:w-auto">
                        <a href='./ieepa-tariff-refund-calculator/' target="_blank" class="rounded-[5px] md:h-15 h-12 px-6
                            min-h-11 flex items-center font-medium md:px-7.5 cursor-pointer text-white bg-[#F06B25]
                            justify-center shadow-primary w-full sm:w-auto text-sm sm:text-base hover:shadow-primary 
                            transition-transform duration-300 hover:scale-[1.02] sm:hover:scale-[1.05] linear-bg">
                            Get Estimated Refund
                        </a>

                        <a href='./ieepa-refund-recovery-guide/' target="_blank" class="md:h-15 h-12 min-h-11 flex 
                            items-center font-medium cursor-pointer md:px-7.5 px-6 text-[#F06B25] bg-white 
                            justify-center shadow-primary w-full sm:w-auto text-sm sm:text-base hover:shadow-primary 
                            transition-transform duration-300 hover:scale-[1.02] sm:hover:scale-[1.05] rounded-[5px]
                            border border-[#F06B25]">
                            Read the Refund Guide
                            <i class="fa-solid fa-angle-right mt-0.5 ml-1"></i>
                        </a>
                    </div>

                    <div class="hero-tags flex flex-wrap justify-center gap-2 sm:gap-3 mt-6 sm:mt-10"
                        style="flex-wrap: wrap;">
                        <span class="hero-tag">Fast eligibility check</span>
                        <span class="hero-tag">Audit-Friendly Inputs</span>
                        <span class="hero-tag">Deadlines & Filing steps</span>
                    </div>
                </div>
            </div> -->

            <div class="relative z-20 container mx-auto h-full flex items-center px-2 sm:px-0">
                <div class="hero-slide-inner relative flex sm:items-center items-start flex-col w-full">
                    <h1 class="hero-slide-title lg:text-[56px] sm:text-4xl text-2xl font-bold text-white">
                        Applied AI for America’s SMBs
                    </h1>

                    <p class="hero-slide-desc sm:text-2xl md:text-lg text-sm font-normal mx-auto mt-3 sm:text-center
                        text-left text-white">
                        We build AI that founders and finance teams can understand, use, & trust
                        <br class="md:flex hidden">
                        Clear value, transparent guardrails
                    </p>

                    <div
                        class="hero-slide-btns flex sm:flex-row flex-col items-stretch sm:items-center gap-3 sm:gap-4 mt-5 w-full sm:w-auto">
                        <a href='contact' class="rounded-[5px] md:h-15 h-12 min-h-11 flex items-center font-medium md:px-7.5 px-6
                            cursor-pointer text-white bg-[#F06B25] justify-center shadow-primary w-full sm:w-auto
                            text-sm sm:text-base hover:shadow-primary transition-transform duration-300 
                            hover:scale-[1.02] sm:hover:scale-[1.05] linear-bg">
                            Speak with our team
                        </a>

                        <a href='product' class="md:h-15 h-12 min-h-11 flex items-center font-medium cursor-pointer
                            md:px-7.5 px-6 text-[#F06B25] bg-white justify-center shadow-primary 
                            w-full sm:w-auto text-sm sm:text-base hover:shadow-primary transition-transform duration-300 hover:scale-[1.02] sm:hover:scale-[1.05]
                            border border-[#F06B25] rounded-[5px] ">
                            See our Products
                            <i class="fa-solid fa-angle-right mt-0.5 ml-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="relative z-20 container mx-auto h-full flex items-center px-2 sm:px-0">
                <div class="hero-slide-inner relative flex sm:items-center items-start flex-col w-full">
                    <h1 class="hero-slide-title lg:text-[56px] sm:text-4xl text-2xl font-bold text-white">
                        Most businesses don’t need more AI.
                    </h1>

                    <p class="hero-slide-desc sm:text-2xl md:text-lg text-sm font-normal mx-auto mt-3 sm:text-center
                        text-left text-white">
                        They need to know where to apply it. Where not to. What to expect.
                        <br class="md:flex hidden">
                        <i>The Signal in the Noise</i> lays it out, clearly, and without noise
                    </p>

                    <div
                        class="hero-slide-btns flex sm:flex-row flex-col items-stretch sm:items-center gap-3 sm:gap-4 mt-5 w-full sm:w-auto">
                        <a href='signal-in-the-noise' class="rounded-[5px] md:h-15 h-12 min-h-11 flex items-center font-medium md:px-7.5 px-6
                            cursor-pointer text-white bg-[#F06B25] justify-center shadow-primary w-full sm:w-auto
                            text-sm sm:text-base hover:shadow-primary transition-transform duration-300 
                            hover:scale-[1.02] sm:hover:scale-[1.05] linear-bg">
                            Know more
                        </a>


                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Why AI Fails Inside Organizations Section -->
<section class="sm:px-10 px-5">
    <div class="container mx-auto">
        <div class="py-14">
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5 justify-center">
                <div class="flex justify-between gap-4 light-blue-linear-secondary lg:h-30 sm:h-25 h-22 lg:px-8 
                    px-5 rounded-[10px]">
                    <div class="flex items-center gap-4">
                        <div class="md:h-14 md:w-14 h-13 w-13 md:rounded-xl rounded-lg linear-background-secondary
                            flex items-center justify-center shrink-0">
                            <img src="./assets/icons/clear.png" alt="Clear">
                        </div>

                        <h1 class="lg:text-[30px] sm:text-2xl text-xl font-bold linear-text-gradient">
                            Clear.
                        </h1>
                    </div>

                    <img src='./assets/icons/diamond-blue.svg' class="w-max h-max lg:-mr-4 mt-3 sm:flex hidden"
                        alt='Diamond Icon'>
                </div>

                <div class="flex justify-between gap-4 orange-radial-secondary lg:h-30 sm:h-25 h-22 lg:px-8 
                    px-5 rounded-[10px]">
                    <div class="flex items-center gap-4">
                        <div class="md:h-14 md:w-14 h-13 w-13 md:rounded-xl rounded-lg linear-background
                            flex items-center justify-center">
                            <img src="./assets/icons/understandable.png" alt="Understandable">
                        </div>

                        <h1 class="lg:text-[30px] sm:text-2xl text-xl font-bold linear-text-orange">
                            Understandable.
                        </h1>
                    </div>

                    <img src='./assets/icons/diamond-orange.svg' class="w-max h-max lg:-mr-4 mt-3 sm:flex hidden"
                        alt='Diamond Icon'>
                </div>

                <div class="flex justify-between gap-4 light-blue-linear-secondary lg:h-30 sm:h-25 h-22 lg:px-8 
                    px-5 rounded-[10px]">
                    <div class="flex items-center gap-4">
                        <div class="md:h-14 md:w-14 h-13 w-13 md:rounded-xl rounded-lg linear-background-secondary
                            flex items-center justify-center">
                            <img src="./assets/icons/actionable.png" alt="Actionable">
                        </div>

                        <h1 class="lg:text-[30px] sm:text-2xl text-xl font-bold linear-text-gradient">
                            Actionable.
                        </h1>
                    </div>

                    <img src='./assets/icons/diamond-blue.svg' class="w-max h-max lg:-mr-4 mt-3 sm:flex hidden"
                        alt='Diamond Icon'>
                </div>
            </div>
        </div>

        <img src='./assets/icons/diamond_gradient.svg' class='lg:h-9 h-8' alt='Diamond Gradient'>

        <div class="flex items-center gap-2.5 mt-2">
            <p class="text-lg font-normal text-[#EF6A24] whitespace-nowrap">The Problem</p>
            <hr class="flex-1 border-[0.5px] border-[#bbbbbb45]" />
        </div>

        <div class="grid grid-cols-12 lg:gap-10 pb-12.5 lg:mt-8">
            <div class="col-span-12 lg:col-span-4">
                <h1 class="lg:text-4xl sm:text-3xl text-xl font-bold text-black mt-2">
                    Why AI <br class="lg:flex hidden"> Fails Inside Organizations
                </h1>
            </div>

            <div class="col-span-12 lg:col-span-8 lg:mt-0 mt-4">
                <h6 class="lg:text-4xl sm:text-3xl text-xl font-light leading-inherit">
                    Organizations know <span class="text-[#0C84BC]">intelligence</span> will define their
                    <span class="text-[#EF6A24]">future</span>.
                    <span class="text-[#CDCDCD]" id="why-we-exist" data-split>
                        They also know most AI initiatives fail long before they create any value. The issue is
                        not a lack of capability. It is the lack of understanding, clarity, and trust.
                    </span>
                </h6>

                <p class='lg:text-[22px] md:text-xl text-lg text-[#52525B] font-light mt-5'>
                    Leaders face tools they cannot fully explain. Teams face workflows they cannot adopt.
                    Decision-makers face systems that act without clear reasoning. As a result, intelligence becomes
                    impressive on paper but unusable in practice.
                </p>

                <p class='lg:text-[22px] md:text-xl text-lg text-[#52525B] font-light mt-5'>
                    This gap holds businesses back. It slows adoption. It creates risk. It turns AI into a promise
                    instead of a functioning part of daily work.
                </p>
            </div>
        </div>
    </div>
</section>

<div class="spacing"></div>

<!-- What Occams AI Does Section -->
<section class="sm:px-10 px-5">
    <div class="container mx-auto">
        <img src='./assets/images/our-approach.png' class="xl:-mb-11 lg:-mb-7 md:-mb-5" alt='Our Approach'>
    </div>
</section>

<section style="background-image: url('./assets/images/bg-primary.svg')"
    class="mb-12.5 bg-cover bg-center sm:px-10 px-5">
    <div class='container mx-auto'>
        <div class="grid grid-cols-12 lg:gap-10 gap-5 py-12.5">
            <div class="col-span-12 lg:col-span-8 xl:max-w-4xl">
                <img src='./assets/icons/diamond_gradient.svg' class='w-max lg:h-9 h-8' alt='Diamond Gradient'>

                <div class="flex items-center gap-2.5 mt-2">
                    <p class="text-lg font-normal text-[#EF6A24] whitespace-nowrap">
                        Our Approach
                    </p>

                    <hr class="flex-1 border-[0.5px] border-[#bbbbbb45]" />
                </div>

                <h1 class="lg:text-4xl sm:text-3xl text-2xl font-bold text-black pt-5">
                    What Occams AI Does
                </h1>

                <p class='xl:text-[26px] md:text-xl text-base mt-4 text-black font-normal'>
                    Occams AI makes intelligence practical. Our purpose is to ensure organizations understand the
                    intelligence they deploy and gain value from it.
                </p>

                <p class="lg:text-xl sm:text-lg text-base font-light text-black mt-4">
                    We design systems that explain their reasoning, follow clear logic, and align with real operational
                    needs. Every insight is transparent. Every recommendation can be traced, and every workflow supports
                    human judgment instead of weakening it.
                </p>

                <p class="lg:text-xl sm:text-lg text-base font-light text-black mt-4">
                    This way, Intelligence becomes reliable enough to support decisions, improve performance, and
                    advance strategy.
                </p>
            </div>

            <div class="col-span-12 lg:col-span-4 lg:pt-0 pt-8">
                <img src="./assets/images/what-occams-ai-does-bg.webp" class="xl:-mt-40 lg:-mt-35 w-full"
                    alt="Who We Are">
            </div>
        </div>
    </div>
</section>

<div class="spacing"></div>

<!-- What we’re learning (and building) Section -->
<section class='pb-12.5 sm:px-10 px-5'>
    <div class='container mx-auto'>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div class="grid gap-5">
                <div class="h-auto">
                    <img src='./assets/icons/diamond_gradient.svg' class='lg:h-9 h-8' alt='Diamond Gradient'>

                    <div class="flex items-center gap-2.5 mt-2">
                        <p class="text-lg font-normal text-[#EF6A24]">Insights</p>
                        <hr class="border-[0.5px] border-[#bbbbbb45] w-1/2" />
                    </div>

                    <h1 class="lg:text-4xl sm:text-3xl text-2xl font-bold text-black pt-5">
                        What We’re Learning <br class="md:flex hidden">
                        (and building)
                    </h1>
                </div>

                <div class="relative linear-background-secondary md:rounded-[30px] rounded-3xl 
                    p-6 lg:p-10 md:min-h-70 min-h-52">
                    <div class="relative z-20">
                        <h1 class="lg:text-4xl sm:text-3xl text-2xl font-bold text-white">Field Guide</h1>
                        <p class='xl:text-[22px] md:text-[17px] text-base mt-1.5 text-white font-medium max-w-70'>
                            BOI filing automation: the 20-minute checklist
                        </p>
                    </div>

                    <img src="./assets/images/field-guide.svg" alt="Field Guide"
                        class="absolute right-0 lg:bottom-0 md:bottom-0.5 bottom-0 lg:w-auto md:w-60 w-56">
                </div>

                <div class="relative linear-background md:rounded-[30px] rounded-3xl 
                    p-6 lg:p-10 md:min-h-70 min-h-52">
                    <div class="relative z-20">
                        <h1 class="lg:text-4xl sm:text-3xl text-2xl font-bold text-white">Build Note</h1>
                        <p class='xl:text-[22px] md:text-[17px] text-base mt-1.5 text-white font-medium max-w-70'>
                            AR aging that drives action, not reports
                        </p>
                    </div>

                    <img src="./assets/images/build-note.png" alt="Build Note"
                        class="absolute right-0 bottom-0 lg:w-auto md:w-52 w-48">
                </div>
            </div>

            <div class="grid gap-5">
                <div style="background-image: url('./assets/images/economics.webp')" class='bg-cover
                    bg-no-repeat bg-center md:rounded-[30px] rounded-3xl'>
                    <div class="bg-[#0000004D] p-6 lg:p-10 md:min-h-86 min-h-60 md:rounded-[30px] rounded-3xl">
                        <h1 class="lg:text-4xl sm:text-3xl text-2xl font-bold text-white">Economics</h1>
                        <p class='xl:text-[22px] md:text-[17px] text-base mt-1.5 text-white font-medium max-w-70'>
                            Cash-runway accuracy that operators trust
                        </p>
                    </div>
                </div>

                <div class="relative linear-background-secondary md:rounded-[30px] rounded-3xl 
                    p-6 lg:p-10 md:min-h-108 min-h-87.5">
                    <div class="relative z-20">
                        <h1 class="lg:text-4xl sm:text-3xl text-2xl font-bold text-white">Playbook</h1>
                        <p class='xl:text-[22px] md:text-[17px] text-base mt-1.5 text-white font-medium max-w-80'>
                            State-by-state incorporation pitfalls
                        </p>
                    </div>

                    <img src="./assets/images/playbook-home.png" alt="Playbook"
                        class="absolute right-0 bottom-0 lg:w-auto md:w-55 w-56">
                </div>
            </div>

            <div class="grid gap-5 md:mt-10 mt-0">
                <div class="relative linear-background md:rounded-[30px] rounded-3xl 
                    p-6 lg:p-10 md:min-h-85 min-h-60 flex flex-col justify-end">
                    <div class="relative z-20">
                        <h1 class="lg:text-4xl sm:text-3xl text-2xl font-bold text-white">Transparency</h1>
                        <p class='xl:text-[22px] md:text-[17px] text-base mt-1.5 text-white font-medium max-w-80'>
                            How we evaluate small-data models
                        </p>
                    </div>

                    <img src="./assets/images/transparency-home.png" alt="Transparency"
                        class="absolute right-0 top-0 lg:w-65 md:w-56 w-45">
                </div>

                <div style="background-image: url('./assets/images/process-map.webp')" class='bg-cover
                    bg-no-repeat bg-center md:rounded-[30px] rounded-3xl md:min-h-85 min-h-60'>
                    <div class="bg-[#0000004D] p-6 lg:p-10 md:rounded-[30px] rounded-3xl h-full">
                        <h1 class="lg:text-4xl sm:text-3xl text-2xl font-bold text-white">Process Map</h1>
                        <p class='xl:text-[22px] md:text-[17px] text-base mt-1.5 text-white font-medium max-w-70'>
                            Cash-runway accuracy that operators trust
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="spacing"></div>

<!-- Responsible By Design Section -->
<section class="sm:px-10 px-5">
    <div class='container mx-auto'>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 pb-12.5">
            <div class="h-auto">
                <img src='./assets/icons/diamond_gradient.svg' class='lg:h-9 h-8' alt='Diamond Gradient'>

                <div class="flex items-center gap-2.5 mt-2">
                    <p class="text-lg font-normal text-[#EF6A24]">How We Govern</p>
                    <hr class="border-[0.5px] border-[#bbbbbb45] w-1/2" />
                </div>

                <h1 class="lg:text-4xl sm:text-3xl text-2xl font-bold text-black pt-5">
                    Responsible by <br class="md:flex hidden"> design
                </h1>
            </div>

            <div class="h-auto md:rounded-[30px] rounded-3xl md:p-1 p-[2.3px]
                bg-[linear-gradient(137.04deg,#FFD7C1_1.85%,#A9E4FF_98.54%)]">
                <div class="h-full md:rounded-[28px] rounded-[22px] bg-white md:p-12.5 sm:p-6.5 p-7.5">
                    <img src='./assets/images/data-and-privacy.png' alt='Data & Privacy' class='mb-1.5'>

                    <h4 class="lg:text-[26px] sm:text-xl text-lg font-medium text-black">
                        Data & Privacy
                    </h4>

                    <p class='xl:text-xl sm:text-lg text-[15px] mt-1.5 text-[#ADADAD] font-normal sm:max-w-75'>
                        We collect only what’s <br class="lg:flex hidden"> needed and nothing more.
                    </p>
                </div>
            </div>

            <div class="h-auto md:rounded-[30px] rounded-3xl md:p-1 p-[2.3px]
                bg-[linear-gradient(137.04deg,#FFD7C1_1.85%,#A9E4FF_98.54%)]">
                <div class="h-full md:rounded-[28px] rounded-[22px] bg-white md:p-12.5 sm:p-6.5 p-7.5">
                    <img src='./assets/images/security.png' alt='Security' class='mb-1.5'>

                    <h4 class="lg:text-[26px] sm:text-xl text-lg font-medium text-black">
                        Security (SOC2 roadmap)
                    </h4>

                    <p class='xl:text-xl sm:text-lg text-[15px] mt-1.5 text-[#ADADAD] font-normal sm:max-w-75'>
                        Our SOC2-aligned roadmap governs every system we ship.
                    </p>
                </div>
            </div>

            <div class="sm:h-auto h-54 md:rounded-[30px] rounded-3xl light-blue-linear">
                <div class="h-full relative flex items-end md:p-12.5 sm:p-6.5 p-7.5">
                    <img src="./assets/images/brand-essence.png" class="absolute right-0 top-0 md:w-auto w-52"
                        alt="Brand Essence">

                    <a href="brand">
                        <h4 class="lg:text-[26px] sm:text-xl text-lg font-medium text-black">
                            Read our Brand <br> Essence →
                        </h4>
                    </a>
                </div>
            </div>

            <div class="h-auto md:rounded-[30px] rounded-3xl md:p-1 p-[2.3px]
                bg-[linear-gradient(137.04deg,#FFD7C1_1.85%,#A9E4FF_98.54%)]">
                <div class="h-full md:rounded-[28px] rounded-[22px] bg-white md:p-12.5 sm:p-6.5 p-7.5">
                    <img src='./assets/images/accountability.png' alt='Human In The Loop' class='mb-1.5'>

                    <h4 class="lg:text-[26px] sm:text-xl text-lg font-medium text-black">
                        Human-in-the-loop
                    </h4>

                    <p class='xl:text-xl sm:text-lg text-[15px] mt-1.5 text-[#ADADAD] font-normal sm:max-w-75'>
                        Humans remain accountable for decisions. Always.
                    </p>
                </div>
            </div>

            <div class="h-auto md:rounded-[30px] rounded-3xl md:p-1 p-[2.3px]
                bg-[linear-gradient(137.04deg,#FFD7C1_1.85%,#A9E4FF_98.54%)]">
                <div class="h-full md:rounded-[28px] rounded-[22px] bg-white md:p-12.5 sm:p-6.5 p-7.5">
                    <img src='./assets/images/transparency-log.png' alt='Transparency Log' class='mb-1.5'>

                    <h4 class="lg:text-[26px] sm:text-xl text-lg font-medium text-black">
                        Transparency Log
                    </h4>

                    <p class='xl:text-xl sm:text-lg text-[15px] mt-1.5 text-[#ADADAD] font-normal sm:max-w-75'>
                        We document how insights <br class="lg:flex hidden"> are produced, and why.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="spacing"></div>

<!-- Our Ecosystem Section -->
<section class="sm:px-10 px-5">
    <div class="container mx-auto">
        <img src='./assets/images/natural-world.png' class="-mb-1" alt='Natural World'>
    </div>
</section>

<section style="background-image: url('./assets/images/bg-primary.svg')"
    class="mb-12.5 bg-cover bg-center sm:px-10 px-5 lg:pb-35 md:pb-30 pb-25">
    <div class='container mx-auto py-12.5'>
        <img src='./assets/icons/diamond_gradient.svg' class='w-max lg:h-9 h-8' alt='Diamond Gradient'>

        <div class="flex items-center gap-2.5 mt-2">
            <p class="text-lg font-normal text-[#EF6A24] whitespace-nowrap"> Our Work</p>
            <hr class="flex-1 border-[0.5px] border-[#bbbbbb45]" />
        </div>

        <h1 class="lg:text-4xl sm:text-3xl text-2xl font-bold text-black pt-5">Our Ecosystem</h1>

        <div class="grid grid-cols-12 lg:gap-0 gap-6 lg:mt-8 mt-4 items-stretch">
            <div class="col-span-12 lg:col-span-5 lg:mt-0 mt-4">
                <div class="relative h-full flex items-center orange-radial-secondary lg:rounded-l-[30px] 
                    md:rounded-[30px] lg:rounded-none rounded-3xl lg:p-14 sm:p-10 p-8">
                    <img class="absolute right-0 top-0 xl:w-75 lg:w-65 w-48 pointer-events-none"
                        src="./assets/images/academy.svg" alt="Academy">

                    <div class="relative z-10">
                        <div class="md:h-18.75 md:w-18.75 h-15 w-15 md:rounded-2xl rounded-xl flex items-center 
                            linear-background justify-center">
                            <img src="./assets/icons/academy_icon.png" alt="Academy" class="md:mt-0 mt-1">
                        </div>

                        <h1 class="lg:text-4xl sm:text-3xl text-2xl font-bold text-black sm:mt-4 mt-2.5">
                            Academy
                        </h1>

                        <p class="lg:text-[26px] md:text-xl text-lg sm:mt-4 mt-1.5 text-black font-normal
                            lg:max-w-145 max-w-auto">
                            A practical learning program that helps leaders and teams understand how intelligence works,
                            where it fits, and how to apply it responsibly.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-span-12 lg:col-span-7 lg:mt-0 mt-4">
                <div class="h-full">
                    <video src="./assets/videos/ecosystem-home.mp4" class="w-full h-full object-cover lg:rounded-r-[30px] 
                        md:rounded-[30px] lg:rounded-none rounded-3xl" autoplay muted loop playsinline
                        preload="metadata">
                    </video>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Products Section -->
<section class="sm:px-10 px-5 pb-12.5 -mt-35">
    <div class='container mx-auto'>
        <div class="relative md:rounded-[30px] light-blue-linear-secondary h-auto lg:p-16 sm:p-10 p-8 rounded-3xl">
            <img src="./assets/images/products.png" alt="Products" class="absolute right-3 top-0 md:w-auto w-48">

            <div class="relative z-10">
                <div class="flex md:flex-row flex-col lg:gap-7 gap-5">
                    <div class="md:h-18.75 md:w-18.75 md:rounded-2xl rounded-xl bg-[#0C84BC] h-15 w-15 
                        flex items-center justify-center shrink-0">
                        <img src="./assets/icons/products_icon.png" alt="Products" class="md:mt-0 mt-1">
                    </div>

                    <div>
                        <h1 class="lg:text-4xl sm:text-3xl text-2xl font-bold text-black">
                            Products
                        </h1>

                        <p class='lg:text-[26px] md:text-xl text-lg sm:mt-4 mt-1.5 text-[#474747] font-normal'>
                            Software built on clear logic, transparent reasoning, and measurable outcomes. Each product
                            addresses patterns that repeat across industries.
                        </p>
                    </div>
                </div>

                <div class="mt-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-6">
                    <div class="bg-white md:rounded-[30px] rounded-3xl px-6 xl:px-10 lg:py-10 py-6 border-b-[3px]
                        shadow-secondary border-b-[#0788BE] flex justify-between flex-col">
                        <img src="./assets/images/incubation-logo.svg" alt="Incubation Ai" class="w-max h-13" />

                        <p class='lg:text-xl md:text-lg text-base xl:pb-20 pb-10 pt-7.5 text-[#474747] font-normal'>
                            Turn a business idea into a legally set-up, compliant entity without delays, guesswork,
                            or rework.
                        </p>

                        <a href='https://incubation.ai/' target="_blank" class="h-12.5 w-12.5 rounded-[5px] bg-[#F06B21] 
                            flex items-center justify-center shrink-0 shadow-primary sm:mt-5 hover:scale-[1.05]
                            hover:shadow-primary transition-transform duration-300 linear-bg">
                            <img src="./assets/icons/arrow-home.svg" alt="Arrow" class="md:mt-0 mt-1">
                        </a>
                    </div>

                    <div class="bg-white md:rounded-[30px] rounded-3xl px-6 xl:px-10 lg:py-10 py-6 border-b-[3px]
                        shadow-secondary border-b-[#0788BE] flex justify-between flex-col">
                        <img src="./assets/images/cfoinsights-logo.svg" alt="Cfoinsights Ai" class="w-max h-13" />

                        <p class='lg:text-xl md:text-lg text-base xl:pb-20 pb-10 pt-5 text-[#474747] font-normal'>
                            Your finance copilot for runway, profitability, AR/AP health, and revenue concentration.
                        </p>

                        <a href='https://cfoinsights.ai/' target="_blank" class="h-12.5 w-12.5 rounded-[5px] bg-[#F06B21]
                            flex items-center justify-center shrink-0 shadow-primary sm:mt-5 hover:scale-[1.05]
                            hover:shadow-primary transition-transform duration-300 linear-bg">
                            <img src="./assets/icons/arrow-home.svg" alt="Arrow" class="md:mt-0 mt-1">
                        </a>
                    </div>

                    <div class="bg-white md:rounded-[30px] rounded-3xl px-6 xl:px-10 lg:py-10 py-6 border-b-[3px]
                        shadow-secondary border-b-[#0788BE] flex justify-between flex-col">
                        <div>
                            <img src="./assets/images/taxvantage-logo.svg" alt="Taxvantage Ai" class="w-max h-13" />

                            <p class='lg:text-xl md:text-lg text-base xl:pb-20 pb-10 pt-7.5 text-[#474747] font-normal'>
                                Helps you identify, calculate, and claim eligible tax credits with clarity.
                            </p>
                        </div>

                        <a href='https://taxvantage.ai/' target="_blank" class="h-12.5 w-12.5 rounded-[5px] bg-[#F06B21] 
                            flex items-center justify-center shrink-0 shadow-primary sm:mt-5 hover:scale-[1.05]
                            hover:shadow-primary transition-transform duration-300 linear-bg">
                            <img src="./assets/icons/arrow-home.svg" alt="Arrow" class="md:mt-0 mt-1">
                        </a>
                    </div>

                    <div class="bg-white md:rounded-[30px] rounded-3xl px-6 xl:px-10 lg:py-10 py-6 border-b-[3px]
                        shadow-secondary border-b-[#0788BE] flex justify-between flex-col">
                        <div>
                            <img src="./assets/images/occams-ai-logo.svg" alt="Occams Ai" class="w-max" />

                            <p class='md:text-base text-sm pt-7.5 text-[#474747] font-medium'>
                                IEEPA Reciprocal Tariff Recovery
                            </p>

                            <p class='lg:text-xl md:text-lg text-base text-[#474747] font-bold mt-2'>
                                Calculate Your Estimated Refund with Clarity
                            </p>

                            <!-- <div class="grid grid-cols-1 xl:grid-cols-3 xl:gap-6 gap-4 md:py-8 py-6">
                                <div class="flex sm:flex-row flex-col md:items-start sm:items-center gap-4">
                                    <img src="./assets/icons/product-home-icon-1.png" alt="Product Icon 1"
                                        class="w-max h-max shrink-0">

                                    <p class='lg:text-sm text-xs text-[#474747]'>
                                        Upload your Entry Summary (ES-003) CSV from CBP's ACE portal
                                    </p>
                                </div>

                                <div class="flex sm:flex-row flex-col md:items-start sm:items-center gap-4">
                                    <img src="./assets/icons/product-home-icon-2.png" alt="Product Icon 2"
                                        class="w-max h-max shrink-0">

                                    <p class='lg:text-sm text-xs text-[#474747]'>
                                        Instantly estimate your IEEPA tariff refund potential
                                    </p>
                                </div>

                                <div class="flex sm:flex-row flex-col md:items-start sm:items-center gap-4">
                                    <img src="./assets/icons/product-home-icon-3.png" alt="Product Icon 3"
                                        class="w-max h-max shrink-0">

                                    <p class='lg:text-sm text-xs text-[#474747]'>
                                        Filtered by HTS code and protest deadline status
                                    </p>
                                </div>
                            </div> -->
                        </div>

                        <a href='ieepa-tariff-refund-calculator' target="_blank" class="flex gap-3 sm:mt-3 items-center">
                            <div class="h-12.5 w-12.5 rounded-[5px] flex bg-[#F06B21] items-center justify-center shrink-0
                                shadow-primary hover:scale-[1.05] hover:shadow-primary transition-transform duration-300 
                                linear-bg">
                                <img src="./assets/icons/arrow-home.svg" alt="Arrow">
                            </div>
                            Get Your Refund Estimate
                        </a>
                    </div>
                </div>
            </div>

            <!-- <div class="flex flex-col lg:gap-7 gap-6 md:items-center items-start lg:mt-10 mt-8">
                <div class="bg-white md:rounded-[30px] rounded-3xl border-b-[3px] shadow-secondary border-b-[#0788BE] 
                    h-full flex flex-col">

                    <div class="px-6 lg:px-10 lg:pt-12 pt-10">
                        <p class='xl:text-[22px] md:text-lg text-base text-[#474747] font-bold'>
                            IEEPA Reciprocal Tariff Recovery
                        </p>

                        <h1 class="lg:text-4xl sm:text-3xl text-2xl font-bold text-[#474747] mt-2">
                            Calculate Your Tariff Refund with Clarity
                        </h1>

                        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 lg:gap-8 gap-6 md:py-8 py-6">
                            <div class="flex sm:flex-row flex-col gap-6">
                                <img src="./assets/icons/product-icon-1.png" alt="Product Icon 1"
                                    class="w-max h-max shrink-0">

                                <p class='xl:text-[22px] md:text-lg text-[17px] text-[#474747] font-bold'>
                                    Upload your Entry Summary (ES-003) CSV from CBP's ACE portal
                                </p>
                            </div>

                            <div class="flex sm:flex-row flex-col gap-6">
                                <img src="./assets/icons/product-icon-2.png" alt="Product Icon 2"
                                    class="w-max h-max shrink-0">

                                <p class='xl:text-[22px] md:text-lg text-[17px] text-[#474747] font-bold'>
                                    Instantly estimate your IEEPA tariff refund potential
                                </p>
                            </div>

                            <div class="flex sm:flex-row flex-col gap-6">
                                <img src="./assets/icons/product-icon-3.png" alt="Product Icon 3"
                                    class="w-max h-max shrink-0">

                                <p class='xl:text-[22px] md:text-lg text-[17px] text-[#474747] font-bold'>
                                    Filtered by HTS code and protest deadline status
                                </p>
                            </div>
                        </div>

                        <a href="ieepa-tariff-refund-calculator" target="_blank" class="py-3 sm:px-7 text-white 
                            text-base font-medium rounded-[5px] transition-transform bg-[#0788BE] shadow-secondary 
                            duration-300 hover:scale-[1.05] inline-flex w-max h-max px-5 mb-10 mt-4">
                            Get Your Refund Estimate
                        </a>
                    </div>

                </div>
            </div> -->
        </div>
    </div>
</section>

<div class="spacing"></div>

<!-- Why Organizations Choose Occams AI Section -->
<section class='pb-12.5 sm:px-10 px-5'>
    <div class='container mx-auto'>
        <img src='./assets/icons/diamond_gradient.svg' class='lg:h-9 h-8' alt='Diamond Gradient'>

        <div class="flex items-center gap-2.5 mt-2">
            <p class="text-lg font-normal text-[#EF6A24] whitespace-nowrap">
                Impact For SMBs
            </p>

            <hr class="flex-1 border-[0.5px] border-[#bbbbbb45]" />
        </div>

        <h1 class="lg:text-4xl sm:text-3xl text-2xl font-bold text-black pt-5 pb-6">
            Why Organizations Choose Occams AI
        </h1>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5 md:mt-8 mt-6">
            <div class="h-auto md:rounded-[30px] rounded-3xl p-[1.5px] 
                bg-[linear-gradient(137.04deg,#FFD7C1_1.85%,#A9E4FF_98.54%)]">
                <div class="h-full md:rounded-[28px] rounded-[22px] orange-radial-secondary 
                    flex flex-col justify-between">
                    <div class="lg:p-10 p-6">
                        <img src='./assets/images/clarity.png' alt='Clarity' class='mb-1.5'>

                        <h4 class="lg:text-4xl sm:text-3xl text-2xl font-semibold text-black">
                            Clarity
                        </h4>

                        <p class='lg:text-[22px] md:text-xl text-lg mt-1.5 text-[#474747] font-normal 
                            sm:max-w-75'>
                            Intelligence must be understood before it can be used
                        </p>
                    </div>

                    <div class="flex justify-end">
                        <img src='./assets/images/clarity-image.svg' alt='Clarity'>
                    </div>
                </div>
            </div>

            <div class="flex flex-col gap-5">
                <div class="relative h-75 md:rounded-[30px] rounded-3xl p-[1.5px]
                    bg-[linear-gradient(137.04deg,#FFD7C1_1.85%,#A9E4FF_98.54%)]">
                    <div class="h-full md:rounded-[28px] rounded-[22px] light-blue-linear-secondary">
                        <div class="relative z-20 lg:p-10 p-6">
                            <img src='./assets/images/accountability.png' alt='Accountability' class='mb-1.5'>

                            <h4 class="lg:text-4xl sm:text-3xl text-2xl font-semibold text-black">
                                Accountability
                            </h4>

                            <p class='lg:text-[22px] md:text-xl text-lg mt-1.5 text-[#474747] font-normal 
                                sm:max-w-75'>
                                Human judgment remains central
                            </p>
                        </div>

                        <img src="./assets/images/accountability-image.svg" alt="Accountability"
                            class="absolute right-0 bottom-0">
                    </div>
                </div>

                <div class="relative h-93 md:rounded-[30px] rounded-3xl p-[1.5px]
                    bg-[linear-gradient(137.04deg,#FFD7C1_1.85%,#A9E4FF_98.54%)]">
                    <div class="h-full md:rounded-[28px] rounded-[22px] orange-radial-secondary">
                        <div class="relative z-20 lg:p-10 p-6">
                            <img src='./assets/images/reliability.png' alt='Reliability' class='mb-1.5'>

                            <h4 class="lg:text-4xl sm:text-3xl text-2xl font-semibold text-black">
                                Reliability
                            </h4>

                            <p class='lg:text-[22px] md:text-xl text-lg mt-1.5 text-[#474747] font-normal 
                                sm:max-w-75'>
                                Intelligence supports long-term decisions and operations
                            </p>
                        </div>

                        <img src="./assets/images/reliability-image.svg" alt="Reliability"
                            class="absolute right-0 bottom-0">
                    </div>
                </div>
            </div>

            <div class="grid gap-5 md:col-span-2 xl:col-span-1">
                <div class="relative h-93 md:rounded-[30px] rounded-3xl p-[1.5px]
                    bg-[linear-gradient(137.04deg,#FFD7C1_1.85%,#A9E4FF_98.54%)]">
                    <div class="h-full md:rounded-[28px] rounded-[22px] orange-radial-secondary">
                        <div class="relative z-20 lg:p-10 p-6">
                            <img src='./assets/images/evidence.png' alt='Evidence' class='mb-1.5'>

                            <h4 class="lg:text-4xl sm:text-3xl text-2xl font-semibold text-black">
                                Evidence
                            </h4>

                            <p class='lg:text-[22px] md:text-xl text-lg mt-1.5 text-[#474747] font-normal 
                                sm:max-w-75'>
                                Every system is measured against real results
                            </p>
                        </div>

                        <img src="./assets/images/evidence-image.svg" alt="Evidence" class="absolute right-0 bottom-0">
                    </div>
                </div>

                <div class="relative h-75 md:rounded-[30px] rounded-3xl p-[1.5px]
                    bg-[linear-gradient(137.04deg,#FFD7C1_1.85%,#A9E4FF_98.54%)]">
                    <div class="h-full md:rounded-[28px] rounded-[22px] light-blue-linear-secondary">
                        <div class="relative z-20 lg:p-10 p-6">
                            <img src='./assets/images/explainability.png' alt='Explainability' class='mb-1.5'>

                            <h4 class="lg:text-4xl sm:text-3xl text-2xl font-semibold text-black">
                                Explainability
                            </h4>

                            <p class='lg:text-[22px] md:text-xl text-lg mt-1.5 text-[#474747] font-normal 
                                sm:max-w-75'>
                                Reasoning is visible and accessible 
                            </p>
                        </div>

                        <img src="./assets/images/explainability-image.svg" alt="Explainability"
                            class="absolute right-0 bottom-0">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="spacing"></div>

<!-- Who We Are Section -->
<section class="sm:px-10 px-5">
    <div class='container mx-auto'>
        <div class="grid grid-cols-12 gap-6">
            <div class="col-span-12 lg:col-span-6">
                <img src='./assets/icons/diamond_gradient.svg' class='w-max lg:h-9 h-8' alt='Diamond Gradient'>

                <h1 class="lg:text-4xl sm:text-3xl text-xl font-bold text-black mt-2">
                    Who We Are
                </h1>
            </div>

            <div class="col-span-12 lg:col-span-6"></div>
        </div>

        <div class="grid grid-cols-12 lg:gap-10 gap-5 pb-12.5 items-center">
            <div class="col-span-12 lg:col-span-8 xl:max-w-3xl flex flex-col justify-between">
                <p class='xl:text-[26px] md:text-xl text-base mt-4 text-[#474747] font-normal'>
                    We are a group of engineers, entrepreneurs, researchers, designers, and operators who understand
                    how work takes shape inside real organizations. Our backgrounds span finance, operations,
                    compliance, service systems, enterprise technology, and frontier AI research. This allows us to
                    build intelligence that fits the world as it is, not the world imagined in theory.
                </p>

                <p class="lg:text-xl sm:text-lg text-base font-normal text-[#474747] mt-4">
                    Operators and builders focused on U.S. SMBs - measurable value, clear service standards.
                </p>

                <a href='our-team' class="rounded-[5px] h-12 flex items-center font-medium cursor-pointer px-5 text-white
                    w-max bg-[#F06B25] justify-center shadow-primary text-base hover:shadow-primary 
                    transition-transform duration-300 hover:scale-[1.05] linear-bg mt-5">
                    Meet the team
                </a>
            </div>

            <div class="col-span-12 lg:col-span-4 lg:pt-0 pt-8">
                <img src="./assets/images/who-we-are-home.png" class="" alt="Who We Are">
            </div>
        </div>
    </div>
</section>

<div class="spacing"></div>

<!-- Build Real Outcomes For Real Businesses Section -->
<section class="sm:px-10 px-5">
    <div class='container mx-auto'>
        <div class="relative linear-background-secondary md:py-18 sm:py-10 py-10 rounded-t-4xl md:px-15 px-8">
            <div class='flex md:flex-row flex-col md:gap-4 gap-2 md:items-center items-start'>
                <img src='./assets/icons/diamond_white.svg' class='lg:h-9 h-8' alt='Diamond Icon'>

                <h1 class="lg:text-4xl sm:text-3xl text-xl font-bold text-white">
                    Build Real Outcomes For Real Businesses
                </h1>
            </div>

            <div class='md:ml-12.5 flex sm:flex-row flex-col md:gap-4 gap-2.5 mt-5'>
                <a href='https://calendly.com/d/cyjn-9q3-y8t/occams-ai-qualification-strategy-call' target="_blank" class="rounded-[5px] h-12 flex items-center font-medium cursor-pointer px-5 text-white 
                    sm:w-auto w-48 bg-[#F06B25] justify-center shadow-primary text-base hover:shadow-primary 
                    transition-transform duration-300 hover:scale-[1.05] linear-bg relative z-20">
                    Speak With Us
                </a>

                <a href='brand' class="h-12 flex items-center font-medium cursor-pointer px-5 text-[#F06B25]
                    sm:w-auto bg-white justify-center shadow-primary text-base hover:shadow-primary transition-transform
                    duration-300 hover:scale-[1.05] border border-[#F06B25] rounded-[5px] relative z-20 w-48">
                    Our Values
                </a>
            </div>

            <img src='./assets/images/build-real-outcomes.svg' alt='Build Real Outcomes'
                class="lg:w-90 md:w-98 w-90 absolute right-0 top-0">
        </div>
    </div>
</section>

<?php
include 'footer.php';
?>