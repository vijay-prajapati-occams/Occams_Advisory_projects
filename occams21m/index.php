<?php
include 'header.php';
?>


<!-- Hero section   -->
<section class="relative w-full h-screen overflow-hidden">
    <!-- Background Video -->
    <video autoplay muted loop playsinline class="absolute top-0 left-0 w-full h-full object-cover z-0">
        <source src="./assets/videos/occams-21m-hero.webm" type="video/webm">
    </video>

    <!-- Hero Content -->
    <div class="relative z-20 container mx-auto px-4 h-full flex items-center">

        <div class="relative text-white max-w-4xl
            rounded-[0.625rem]
            bg-black/60                
            backdrop-blur-[1px]         
            backdrop-saturate-120      
            backdrop-contrast-125       
            border border-white/10     
            shadow-xl
            lg:p-[4.375rem] p-6">

            <h1 class="heading-2 text-inter lg:pr-[100px]"> Occams 21M: Engineering Finance for the
                <span class="text-[var(--primary)]"> Bitcoin Age</span>
            </h1>
            <p class="caption-2 mt-4">
                A bitcoin-native platform for capital allocation and advisory, built to navigate and shape the new
                financial era.
            </p>
            <div class="mt-5">
                <a class="orange-cta cta-font inline-flex items-center gap-2" href="#thesis">
                    Learn More
                </a>
            </div>
        </div>

    </div>

    <!-- Scroll Down Icon -->
    <div id="scroll-down" class="absolute bottom-6 left-1/2 -translate-x-1/2 z-20">
        <img src="./assets/images/scroll-down.svg" alt="scroll down" class=" animate-bounce">
    </div>
</section>


<div class="spacing"></div>

<!-- Hero section ends   -->


<!-- who we are  section   -->

<section class="scroll-mt-28" id="about">

    <div class="container mx-auto px-4 ">
        <div class="grid">
            <div>
                <small class="body-text-1 text-[var(--primary)]">About</small>
            </div>
            <div class="flex items-center gap-6">
                <h2 class="heading-3">Who We Are</h2>
                <div class="flex-1 h-px bg-[var(--black)]"></div>
            </div>
        </div>

        <div class="grid md:grid-cols-2 grid-cols-1 pt-[30px]">
            <div class="flex items-center">
                <div class="">
                    <img class="w-[60%] md:w-[85%] lg:w-[100%]  h-auto" src="./assets/images/who-we-are.svg"
                        alt="who we are">
                </div>
            </div>


            <div class="mt-3 ">
                <p class="body-text-1">
                    Occams 21M Inc. is a Bitcoin-native capital allocation and advisory platform engineered for a
                    new financial era. Unlike traditional asset managers or speculative crypto hedge funds, we are
                    a purpose-built capital design firm dedicated to serving allocators, family offices, executives,
                    and institutional clients who seek to align with Bitcoin’s enduring first principles.
                </p>
                <br>
                <p class="body-text-1">
                    Our mission is to act as the strategic bridge between legacy finance and the Bitcoin future. We
                    provide the clarity, structure, and foresight required to navigate a rapidly transforming monetary
                    landscape, ensuring our clients are not merely participants in Bitcoin’s rise, but leaders in
                    shaping its adoption.
                </p>
            </div>

        </div>
    </div>

</section>

<div class="spacing"></div>

<!-- who we are section ends   -->

<!-- what we do section   -->

<section class="scroll-mt-28" id="service">
    <div class="container mx-auto px-4">
        <!-- <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-3 md:gap-6 lg:gap-10 gap-[30px]">

            <div class="md:col-span-3">
                <h6 class="body-text-1 text-[var(--primary)]">Services</h6>
                <div class="flex items-center gap-6">
                    <h1 class="heading-3">What We Do </h1>
                    <div class="flex-1 h-px bg-[var(--black)]"></div>
                </div>
                <div class="pt-[30px]">
                    <p class="body-text-3">At Occams 21M, we design capital-efficient strategies that enable individuals
                        and institutions to
                        transition confidently to a Bitcoin standard. Our offerings extend beyond advisory — they are
                        holistic frameworks that blend innovation, compliance, and disciplined execution. </p>
                </div>
            </div>

            <div
                class="md:col-span what-we-do-outer-box rounded-[0.625rem] border border-[#D5D5D5] p-[3.125rem] transition ease-out  hover:-translate-y-1 hover:scale-105 duration-300">
                <img class="pb-2" src="./assets/images/corporate treasury-solutions.svg" alt="">
                <h6 class="sub-headline-medium pt-2">Corporate Treasury Solutions</h6>
                <p class="caption-2 pt-2">Comprehensive onboarding, structured treasury frameworks, and custody
                    partnerships
                    designed for MSMEs
                    and corporates seeking resilient balance sheet strategies. </p>
            </div>

            <div
                class="md:col-span rounded-[0.625rem] border border-[#D5D5D5] p-[3.125rem] transition ease-out  hover:-translate-y-1 hover:scale-105 duration-300">
                <img class="pb-2" src="./assets/images/bitcoin-advisory-products.svg" alt="Bitcoin Advisory Products">
                <h6 class="sub-headline-medium pt-2">Bitcoin Advisory Products</h6>
                <p class="caption-2 pt-2">Bespoke solutions that empower individuals and employees to buy, custody,
                    insure,
                    borrow against, and retire in Bitcoin — all within an institutional-grade framework. </p>
            </div>

        </div> -->

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-[30px] md:gap-6 lg:gap-10">

            <!-- HEADER BLOCK -->
            <div class="md:col-span-2 lg:col-span-1">
                <h6 class="body-text-1 text-[var(--primary)]">Services</h6>
                <div class="flex items-center gap-6">
                    <h1 class="heading-3">What We Do</h1>
                    <div class="flex-1 h-px bg-[var(--black)]"></div>
                </div>
                <div class="pt-[30px]">
                    <p class="body-text-3">
                        At Occams 21M, we design capital-efficient strategies that enable individuals
                        and institutions to transition confidently to a Bitcoin standard. Our offerings extend beyond
                        advisory — they are
                        holistic frameworks that blend innovation, compliance, and disciplined execution.
                    </p>
                </div>
            </div>

            <!-- CARD 1 -->
            <div
                class="wwd-card md:col-span-1 lg:col-span-1 rounded-[0.625rem] border border-[#D5D5D5] p-[3.125rem] transition ease-out hover:-translate-y-1 hover:scale-105 duration-300">
                <img class="pb-2 wwd-icon" src="./assets/images/corporate treasury-solutions.svg" alt="">
                <h6 class="sub-headline-medium pt-2">Corporate Treasury Solutions</h6>
                <p class="caption-2 pt-2">
                    Comprehensive onboarding, structured treasury frameworks, and custody partnerships designed for
                    MSMEs
                    and corporates seeking resilient balance sheet strategies.
                </p>
            </div>

            <!-- CARD 2 -->
            <div
                class="wwd-card md:col-span-1 lg:col-span-1 rounded-[0.625rem] border border-[#D5D5D5] p-[3.125rem] transition ease-out hover:-translate-y-1 hover:scale-105 duration-300">
                <img class="pb-2 wwd-icon" src="./assets/images/bitcoin-advisory-products.svg"
                    alt="Bitcoin Advisory Products">
                <h6 class="sub-headline-medium pt-2">Bitcoin Advisory Products</h6>
                <p class="caption-2 pt-2">
                    Bespoke solutions that empower individuals and employees to buy, custody, insure, borrow against,
                    and retire in Bitcoin, all within an institutional-grade framework.
                </p>
            </div>

        </div>


        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 lg:gap-10 gap-[30px] lg:mt-10 mt-[30px]">

            <div class="lg:col-span-1 border-t">
                <p class="body-text-3 pt-10">In all aspects, we partner with best-in-class custodians and infrastructure
                    providers to ensure
                    transparency, security, and adherence to Bitcoin’s principle of self-custody. Occams 21M is not a
                    centralized holder of client assets, but rather a capital allocation engine built to scale
                    principled adoption. </p>
            </div>

            <div
                class="lg:col-span-2 rounded-[0.625rem] border border-[#D5D5D5] p-[3.125rem] transition ease-out  hover:-translate-y-1 hover:scale-105 duration-300">
                <img class="pb-2" src="./assets/images/mining-infrastructure.svg" alt="Mining Infrastructure">
                <h6 class="sub-headline-medium pt-2">Mining Infrastructure</h6>
                <p class="caption-2 pt-2">Proprietary mining operations designed to enhance fund performance and provide
                    direct participation
                    in Bitcoin’s foundational security layer. </p>
            </div>

        </div>
    </div>
</section>
<div class="spacing"></div>

<!-- what we do section ends  -->

<!-- Why We Exist section  -->
<section>
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1">
            <div class="flex items-center gap-6">
                <h1 class="heading-3">Why We Exist </h1>
                <div class="flex-1 h-px bg-[var(--black)]"></div>
            </div>

            <div class="innerspace py-[25px]"></div>

            <div class="grid grid-cols-1">
                <!-- <div>
                    <p class="heading-4">The accelerating instability of fiat-based systems demands a principled
                        alternative. Bitcoin,
                        with its fixed supply, verifiable transparency, and incorruptible design, represents that
                        alternative — a monetary foundation for long-term economic integrity, capital sovereignty, and
                        decentralized coordination on a global scale. </p>
                    <br>
                    <p class="heading-4">Occams 21M was founded to guide this transition. We exist to provide the
                        institutional
                        frameworks, capital strategies, and educational insight required for clients to operate
                        effectively on a Bitcoin standard.</p>
                    <br>
                    <p class="heading-4">By combining disciplined research, capital efficiency, and elite advisory, we
                        deliver not only
                        investment outcomes but also a path to enduring financial sovereignty. </p>
                </div> -->

                <div id="why-we-exist">
                    <p class="heading-4 copy text-gray-900" data-split>
                        The accelerating instability of fiat-based systems demands a principled alternative. Bitcoin,
                        with its fixed
                        supply, verifiable transparency, and incorruptible design, represents that alternative — a
                        monetary foundation for
                        long-term economic integrity, capital sovereignty, and decentralized coordination on a global
                        scale.
                    </p>

                    <p class="heading-4 copy text-gray-900 mt-8" data-split>
                        Occams 21M was founded to guide this transition. We exist to provide the institutional
                        frameworks, capital
                        strategies, and educational insight required for clients to operate effectively on a Bitcoin
                        standard.
                    </p>

                    <p class="heading-4 copy text-gray-900 mt-8" data-split>
                        By combining disciplined research, capital efficiency, and elite advisory, we deliver not only
                        investment outcomes
                        but also a path to enduring financial sovereignty.
                    </p>
                </div>




            </div>
        </div>
    </div>
</section>

<div class="spacing"></div>
<div class="spacing"></div>

<!-- Why We Exist section ends   -->

<!-- What is a Bitcoin Standard  section   -->

<section class="scroll-mt-28 " id="thesis">
    <div class="container mx-auto px-4">

        <div class="grid grid-cols-1">
            <div>
                <h6 class="body-text-1 text-[var(--primary)]">Thesis</h6>
                <div class="flex items-center gap-6">
                    <h1 class="heading-3">What is a Bitcoin Standard </h1>
                    <div class="flex-1 items-center h-px bg-[var(--black)]"></div>
                </div>

                <p class="caption-2">Operating on a Bitcoin standard entail reorienting financial decision-making and
                    capital allocation around Bitcoin’s immutable principles</p>
            </div>
        </div>

        <div class="innerspace py-[25px]"></div>

        <div class="grid grid-cols-1 md:grid-cols-3 lg:gap-[3.12rem] gap-[30px]">

            <div class="transition ease-out hover:-translate-y-1 hover:scale-105 duration-300 ">
                <h2 class="sub-headline-medium py-2 border-b border-[#000]">Sound Money</h2>
                <p class="page-navigation pt-2 text-[#7c7c7c]">Anchoring savings, investments, and financial performance
                    to Bitcoin’s
                    fixed supply and incorruptible
                    design. </p>
            </div>

            <div class="transition ease-out hover:-translate-y-1 hover:scale-105 duration-300 ">
                <h2 class="sub-headline-medium py-2 border-b border-[#000]">Scarcity & Integrity</h2>
                <p class="page-navigation pt-2 text-[#7c7c7c]">Preserving purchasing power through Bitcoin’s
                    21-million-coin limit,
                    immune to fiat debasement. </p>
            </div>

            <div class="transition ease-out hover:-translate-y-1 hover:scale-105 duration-300 ">
                <h2 class="sub-headline-medium py-2 border-b border-[#000]">Transparency & Auditability</h2>
                <p class="page-navigation pt-2 text-[#7c7c7c]">Leveraging Bitcoin’s open ledger for independently
                    verifiable ownership
                    and transactions. </p>
            </div>

            <div class="transition ease-out hover:-translate-y-1 hover:scale-105 duration-300 ">
                <h2 class="sub-headline-medium py-2 border-b border-[#000]">Energy-Backed Security</h2>
                <p class="page-navigation pt-2 text-[#7c7c7c]">Aligning with Bitcoin’s proof-of-work architecture, which
                    converts
                    energy into durable economic trust. </p>
            </div>

            <div class="transition ease-out hover:-translate-y-1 hover:scale-105 duration-300 ">
                <h2 class="sub-headline-medium py-2 border-b border-[#000]">Economic Sovereignty</h2>
                <p class="page-navigation pt-2 text-[#7c7c7c]">Prioritizing self-custody and direct ownership over
                    reliance on
                    intermediaries. </p>
            </div>

            <div class="transition ease-out hover:-translate-y-1 hover:scale-105 duration-300 ">
                <h2 class="sub-headline-medium py-2 border-b border-[#000]">Long-Term Vision</h2>
                <p class="page-navigation pt-2 text-[#7c7c7c]">Favoring sustainable, disciplined growth over short-term
                    speculation. 
                </p>
            </div>

            <div class="transition ease-out hover:-translate-y-1 hover:scale-105 duration-300 ">
                <h2 class="sub-headline-medium py-2 border-b border-[#000]">Low Correlation</h2>
                <p class="page-navigation pt-2 text-[#7c7c7c]">Bitcoin’s price behavior often diverges from equities,
                    bonds, and real
                    estate.  
                </p>
            </div>

            <div class="transition ease-out hover:-translate-y-1 hover:scale-105 duration-300 ">
                <h2 class="sub-headline-medium py-2 border-b border-[#000]">Asymmetric Returns</h2>
                <p class="page-navigation pt-2 text-[#7c7c7c]">Even modest allocations have historically improved
                    portfolio efficiency
                    and Sharpe ratios.  
                </p>
            </div>

            <div class="transition ease-out hover:-translate-y-1 hover:scale-105 duration-300 ">
                <h2 class="sub-headline-medium py-2 border-b border-[#000]">Macro Hedge</h2>
                <p class="page-navigation pt-2 text-[#7c7c7c]">Bitcoin serves as a safeguard against inflation,
                    sovereign debt crises,
                    and systemic risk.  
                </p>
            </div>

        </div>

        <div class="grid grid-cols-1 mt-6">
            <div>
                <p class="page-navigation pt-2">In essence, adopting a Bitcoin standard is not merely a portfolio choice
                    — it is a strategic
                    realignment with monetary truth, scarcity, and transparency.</p>
            </div>
        </div>
    </div>
</section>

<div class="spacing"></div>
<!-- What is a Bitcoin Standard  section ends   -->

<!-- What We Serve section -->
<section class="bg-black">
    <div class="container mx-auto px-4 lg:py-[6.25rem] md:py-[87px] py-[50px]">
        <div class="grid">
            <div>
                <small class="body-text-1 text-[var(--primary)]">Products & Services </small>
            </div>
            <div class="flex items-center gap-6">
                <h2 class="heading-3 text-white">What We Serve</h2>
                <div class="flex-1 h-px bg-[#FFF]"></div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 lg:gap-[3.12rem] gap-[30px] lg:mt-10 mt-[30px]">

            <div
                class="what-we-do-outer-box rounded-[0.625rem] p-[3.125rem] bg-[#1B1B1B] transition ease-out  hover:-translate-y-1 hover:scale-105 duration-300">
                <img class="pb-2" src="./assets/images/for-businesses.svg" alt="for-businesses">
                <h6 class="sub-headline-medium pt-2 text-white">Corporate Treasury Solutions</h6>
                <p class="caption-2 pt-2 text-white">Comprehensive onboarding, structured treasury frameworks, and
                    custody
                    partnerships
                    designed for MSMEs
                    and corporates seeking resilient balance sheet strategies. </p>
            </div>

            <div
                class="what-we-do-outer-box rounded-[0.625rem] p-[3.125rem] bg-[#1B1B1B] transition ease-out hover:-translate-y-1 hover:scale-105 duration-300">
                <img class="pb-2" src="./assets/images/for-private-clients.svg" alt="For Private Clients">
                <h6 class="sub-headline-medium pt-2 text-white">For Private Clients </h6>
                <p class="caption-2 pt-2 text-white">Tailored Advisory for Families & Executives – Personalized capital
                    strategies for family offices, high-net-worth individuals, and executives seeking generational
                    wealth preservation and strategic Bitcoin allocation. </p>
            </div>

            <div
                class="what-we-do-outer-box rounded-[0.625rem] p-[3.125rem] bg-[#1B1B1B] transition ease-out hover:-translate-y-1 hover:scale-105 duration-300">
                <img class="pb-2" src="./assets/images/for-retirement.svg" alt="For Retirement">
                <h6 class="sub-headline-medium pt-2 text-white">For Retirement </h6>
                <p class="caption-2 pt-2 text-white">Bitcoin IRAs & Retirement Plans – Secure retirement solutions
                    designed to safeguard purchasing power across generations by anchoring wealth in Bitcoin.  </p>
            </div>

            <div
                class="what-we-do-outer-box rounded-[0.625rem] p-[3.125rem] bg-[#1B1B1B] transition ease-out hover:-translate-y-1 hover:scale-105 duration-300">
                <img class="pb-2" src="./assets/images/custody-&-insurance.svg" alt="custody-&-insurance">
                <h6 class="sub-headline-medium pt-2 text-white">Custody & Insurance </h6>
                <p class="caption-2 pt-2 text-white">Institutional-Grade Custody: Multi-jurisdictional custody
                    structures with enterprise-grade security. 
                    Bitcoin Insurance: Protection against loss or theft, reinforcing confidence in long-term holdings. 
                </p>
            </div>

            <div
                class="what-we-do-outer-box rounded-[0.625rem] p-[3.125rem] bg-[#1B1B1B] transition ease-out  hover:-translate-y-1 hover:scale-105 duration-300">
                <img class="pb-2" src="./assets/images/lending-solutions.svg" alt="lending-solutions">
                <h6 class="sub-headline-medium pt-2 text-white">Lending Solutions </h6>
                <p class="caption-2 pt-2 text-white">Bitcoin-Backed Loans – Access liquidity without divesting Bitcoin
                    holdings, maintaining exposure to long-term appreciation.  </p>
            </div>

            <div
                class="what-we-do-outer-box rounded-[0.625rem] p-[3.125rem] bg-[#1B1B1B] transition ease-out  hover:-translate-y-1 hover:scale-105 duration-300">
                <img class="pb-2" src="./assets/images/mining-operations.svg" alt="mining-operations">
                <h6 class="sub-headline-medium pt-2 text-white">Mining Operations</h6>
                <p class="caption-2 pt-2 text-white">Proprietary Mining Infrastructure – Internal and investor-partnered
                    mining operations designed to enhance fund performance and provide direct participation in Bitcoin’s
                    proof-of-work network (not offered as a retail product). </p>
            </div>


        </div>
    </div>
</section>

<div class="spacing"></div>
<!-- What We Serve section ends -->

<!-- Why Choose Occams 21M Inc. section  -->
<section>
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-3 lg:gap-[3.12rem] gap-[30px]">
            <div class="md:col-span-1">
                <h1 class="heading-3 lg:pr-[54px]">Why Choose Occams 21M Inc. </h1>
                <img class="py-6" src="./assets/images/why-choose-occams-21m.svg" alt="why-choose-occams-21m">
                <p class="page-navigation pt-2">Proprietary Mining Infrastructure – Internal and investor-partnered
                    mining operations designed to
                    enhance fund performance and provide direct participation in Bitcoin’s proof-of-work network (not
                    offered as a retail product).</p>
            </div>

            <!-- Accordion -->
            <div class="md:col-span-2" id="values-accordion">

                <!-- first  -->
                <div class="border-b border-[#D5D5D5]">
                    <button
                        class="group w-full flex items-center justify-between py-5 text-left focus:outline-none focus-visible:ring-2 focus-visible:ring-black/30"
                        aria-expanded="false" aria-controls="panel-1" id="control-1">
                        <h3 class="heading-3">Exclusively Bitcoin-Native</h3>


                        <span class="relative ml-6 inline-flex h-6 w-6 items-center justify-center" aria-hidden="true">

                            <span
                                class="absolute h-[2px] w-4 bg-black transition-all duration-300 ease-smooth group-aria-expanded:w-4"></span>

                            <span
                                class="absolute h-4 w-[2px] bg-black transition-all duration-300 ease-smooth group-aria-expanded:h-0"></span>
                        </span>
                    </button>


                    <div id="panel-1" role="region" aria-labelledby="control-1"
                        class="overflow-hidden will-change-[height] h-0" data-panel>
                        <div class="pb-6 pt-1 opacity-0 transition-opacity duration-300 ease-smooth" data-panel-inner>
                            <p class="page-navigation">
                                Every solution we design is anchored in Bitcoin’s monetary principles. 
                            </p>
                        </div>
                    </div>
                </div>

                <!-- second   -->
                <div class="border-b border-[#D5D5D5]">
                    <button
                        class="group w-full flex items-center justify-between py-5 text-left focus:outline-none focus-visible:ring-2 focus-visible:ring-black/30"
                        aria-expanded="false" aria-controls="panel-2" id="control-2">
                        <h3 class="heading-3">Capital Efficiency & Risk Discipline</h3>
                        <span class="relative ml-6 inline-flex h-6 w-6 items-center justify-center" aria-hidden="true">
                            <span
                                class="absolute h-[2px] w-4 bg-black transition-all duration-300 ease-smooth group-aria-expanded:w-4"></span>
                            <span
                                class="absolute h-4 w-[2px] bg-black transition-all duration-300 ease-smooth group-aria-expanded:h-0"></span>
                        </span>
                    </button>
                    <div id="panel-2" role="region" aria-labelledby="control-2"
                        class="overflow-hidden will-change-[height] h-0" data-panel>
                        <div class="pb-6 pt-1 opacity-0 transition-opacity duration-300 ease-smooth" data-panel-inner>
                            <p class="page-navigation">
                                Tailored strategies that optimize risk-adjusted returns while preserving sovereignty.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- third   -->
                <div class="border-b border-[#D5D5D5]">
                    <button
                        class="group w-full flex items-center justify-between py-5 text-left focus:outline-none focus-visible:ring-2 focus-visible:ring-black/30"
                        aria-expanded="false" aria-controls="panel-3" id="control-3">
                        <h3 class="heading-3">Institutional Standards</h3>
                        <span class="relative ml-6 inline-flex h-6 w-6 items-center justify-center" aria-hidden="true">
                            <span
                                class="absolute h-[2px] w-4 bg-black transition-all duration-300 ease-smooth group-aria-expanded:w-4"></span>
                            <span
                                class="absolute h-4 w-[2px] bg-black transition-all duration-300 ease-smooth group-aria-expanded:h-0"></span>
                        </span>
                    </button>
                    <div id="panel-3" role="region" aria-labelledby="control-3"
                        class="overflow-hidden will-change-[height] h-0" data-panel>
                        <div class="pb-6 pt-1 opacity-0 transition-opacity duration-300 ease-smooth" data-panel-inner>
                            <p class="page-navigation">
                                Governance, compliance, and transparency are embedded into every offering.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- fourth -->

                <div class="border-b border-[#D5D5D5]">
                    <button
                        class="group w-full flex items-center justify-between py-5 text-left focus:outline-none focus-visible:ring-2 focus-visible:ring-black/30"
                        aria-expanded="false" aria-controls="panel-4" id="control-5">
                        <h3 class="heading-3">Global Vision with Local Precision</h3>
                        <span class="relative ml-6 inline-flex h-6 w-6 items-center justify-center" aria-hidden="true">
                            <span
                                class="absolute h-[2px] w-4 bg-black transition-all duration-300 ease-smooth group-aria-expanded:w-4"></span>
                            <span
                                class="absolute h-4 w-[2px] bg-black transition-all duration-300 ease-smooth group-aria-expanded:h-0"></span>
                        </span>
                    </button>
                    <div id="panel-4" role="region" aria-labelledby="control-4"
                        class="overflow-hidden will-change-[height] h-0" data-panel>
                        <div class="pb-6 pt-1 opacity-0 transition-opacity duration-300 ease-smooth" data-panel-inner>
                            <p class="page-navigation">
                                Advisory frameworks designed to respect diverse regulatory, cultural, and economic
                                contexts.
                            </p>
                        </div>
                    </div>

                </div>

                <!-- fifth -->
                <div class="border-b border-[#D5D5D5]">
                    <button
                        class="group w-full flex items-center justify-between py-5 text-left focus:outline-none focus-visible:ring-2 focus-visible:ring-black/30"
                        aria-expanded="false" aria-controls="panel-5" id="control-5">
                        <h3 class="heading-3">Principled Partnership</h3>
                        <span class="relative ml-6 inline-flex h-6 w-6 items-center justify-center" aria-hidden="true">
                            <span
                                class="absolute h-[2px] w-4 bg-black transition-all duration-300 ease-smooth group-aria-expanded:w-4"></span>
                            <span
                                class="absolute h-4 w-[2px] bg-black transition-all duration-300 ease-smooth group-aria-expanded:h-0"></span>
                        </span>
                    </button>
                    <div id="panel-5" role="region" aria-labelledby="control-5"
                        class="overflow-hidden will-change-[height] h-0" data-panel>
                        <div class="pb-6 pt-1 opacity-0 transition-opacity duration-300 ease-smooth" data-panel-inner>
                            <p class="page-navigation">
                                We are more than advisors — we are stewards of capital transition, enabling clients to
                                lead confidently on a Bitcoin standard.
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
</section>
<div class="spacing"></div>
<!-- Why Choose Occams 21M Inc. section ends   -->

<!-- contact section -->
<section class="scroll-mt-28" id="contact">
    <div class="container mx-auto px-4">

        <div class="grid grid-cols-1">
            <div class="flex items-center lg:gap-6">
                <h1 class="heading-3">Contact Us </h1>
                <div class="flex-1 h-[1px] w-full bg-[#000]"></div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2">

            <div class="mt-10">
                <!-- <img src="./assets/images/occams-21m-footer.svg" alt="Ocams 21M" class="w-auto"> -->
                <h1 class="heading-4 py-10">Let’s shape your Bitcoin-native capital future. </h1>

                <div class="flex lg:gap-6 md:flex-row flex-col gap-[30px]">
                    <a href="https://calendly.com/vardhmanshah/occam-s-21m-your-bitcoin-capital-future" target="_blank"
                        class="flex-1">
                        <div
                            class="h-full min-h-[250px] rounded-[0.625rem] border border-[#D5D5D5] p-[1.87rem] transition ease-out hover:-translate-y-1 hover:scale-105 duration-300 flex flex-col justify-center items-start">
                            <h6 class="sub-headline-medium pt-2">Schedule a Consultation</h6>
                            <p class="caption-2">Engage directly with our advisory team.</p>
                            <img class="mt-4" src="./assets/images/arrow-right.svg" alt="Arrow Right">
                        </div>
                    </a>

                    <a href="#" class="flex-1">
                        <div
                            class="h-full min-h-[250px] rounded-[0.625rem] border border-[#D5D5D5] p-[1.87rem] transition ease-out hover:-translate-y-1 hover:scale-105 duration-300 flex flex-col justify-center items-start">
                            <h6 class="sub-headline-medium pt-2">Global Access</h6>
                            <p class="caption-2">Services designed for families, institutions, and businesses</p>
                            <img class="mt-4" src="./assets/images/arrow-right.svg" alt="Arrow Right">
                        </div>
                    </a>
                </div>

            </div>

            <!-- <div class="mt-16">
                <div class="flex justify-end">
                    <img class="" src="./assets/images/footer-image-desktop.svg" alt="Footer image-desktop">

                </div>
            </div> -->

        </div>
    </div>
</section>

<div class="spacing"></div>
<!-- contact section ends -->





<?php
include 'footer.php';
?>