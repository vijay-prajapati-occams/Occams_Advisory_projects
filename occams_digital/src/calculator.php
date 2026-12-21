<?php
$title = "Occams Digital";
include "header.php";
?>

<section class="hero-background bg-center h-[75vh] flex items-center">
    <div class="container mx-auto px-4 lg:px-8">
        <p class="md:text-base text-sm font-bold text-[var(--primary)] uppercase mb-3">
            Lorem Ipsum
        </p>

        <div class="h-px bg-[#CECECE] w-full mb-4"></div>

        <h1 class="heading_2 text-white">
            Calculator
        </h1>
    </div>
</section>

<div class="spacing"></div>

<!-- Calculator Settings -->
<section class="container mx-auto px-4 lg:px-8">
    <div class="text-center mx-auto">
        <h2 class="heading_2">Calculator Settings</h2>

        <p class="caption-2 text-[#B0B0B0] mt-2">
            Companies of all sizes trust Occams Digital to deliver strategy, execution, and results.
        </p>
    </div>

    <div class="calc-tabs-wrap flex justify-center gap-10 mt-10">
        <button type="button" data-tab="marketing"
            class="calc-tab is-active flex items-center gap-2 text-white transition-all">
            <img src="./assets/image/marketing-hub.svg" class="inline-block mr-2" alt="Marketing Hub">
            <span class="page-nav">Marketing Hub</span>
        </button>

        <button type="button" data-tab="content" class="calc-tab flex items-center gap-2 transition-all">
            <img src="./assets/image/content-hub.svg" class="inline-block mr-2" alt="Content Hub">
            <span class="page-nav"> Marketing and Content Hub </span>
        </button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mt-12 items-start">
        <div id="calc-settings">
            <h3 class="heading_4 mb-4"> Your Marketing Settings </h3>

            <p class="body-text-1 text-white/60 mb-8">
                Add your current marketing metrics to get a personalized ROI estimate. This Marketing Hub ROI Calculator
                uses your inputs to project results based on real customer benchmarks. The more values you provide, the
                more complete and tailored your results will be.
            </p>

            <form id="calc-form" class="grid grid-cols-1 sm:grid-cols-3 gap-5 items-end">
                <div class="calc-field flex flex-col gap-2">
                    <div>
                        <label class="caption-2 text-[#B0B0B0]">Your Company Size</label>
                        <img src="./assets/image/validation-icon.svg" class="inline-block ml-1" alt="">
                    </div>

                    <div class="relative">
                        <select name="companySize" class="calc-input w-full text-white focus:border-[var(--primary)]">
                            <option class="bg-black" value="25">1-50</option>
                            <option class="bg-black" value="100" selected>50-200</option>
                            <option class="bg-black" value="500">200-1000</option>
                            <option class="bg-black" value="2000">1000+</option>
                        </select>

                        <i class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2"></i>
                    </div>
                </div>

                <div class="calc-field flex flex-col gap-2">
                    <div>
                        <label class="caption-2 text-[#B0B0B0]">Your Industry</label>
                        <img src="./assets/image/validation-icon.svg" class="inline-block ml-1" alt="">
                    </div>

                    <div class="relative">
                        <select name="industry" class="calc-input w-full text-white focus:border-[var(--primary)]">
                            <option class="bg-black" value="1" selected>Construction</option>
                            <option class="bg-black" value="1.2">Technology</option>
                            <option class="bg-black" value="1.1">Healthcare</option>
                            <option class="bg-black" value="0.9">Retail</option>
                            <option class="bg-black" value="1.05">Finance</option>
                        </select>

                        <i class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2"></i>
                    </div>
                </div>

                <div class="calc-field flex flex-col gap-2">
                    <div>
                        <label class="caption-2 text-[#B0B0B0]">Your Currency</label>
                        <img src="./assets/image/validation-icon.svg" class="inline-block ml-1" alt="">
                    </div>

                    <div class="relative">
                        <select name="currency" class="calc-input w-full text-white focus:border-[var(--primary)]">
                            <option class="bg-black" value="$" selected>USD</option>
                            <option class="bg-black" value="€">EUR</option>
                            <option class="bg-black" value="£">GBP</option>
                            <option class="bg-black" value="₹">INR</option>
                        </select>

                        <i class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2"></i>
                    </div>
                </div>

                <div class="calc-field flex flex-col gap-2">
                    <div>
                        <label class="caption-2 text-[#B0B0B0]">Website visitors Monthly</label>
                        <img src="./assets/image/validation-icon.svg" class="inline-block ml-1" alt="">
                    </div>

                    <input type="number" name="visitors" min="0" placeholder="Add Value"
                        class="calc-input w-full bg-transparent text-white placeholder-white/40 
                        focus:border-[var(--primary)] outline-none">
                </div>

                <div class="calc-field flex flex-col gap-2">
                    <div>
                        <label class="caption-2 text-[#B0B0B0]">Deals created (monthly)</label>
                        <img src="./assets/image/validation-icon.svg" class="inline-block ml-1" alt="">
                    </div>

                    <input type="number" name="deals" min="0" placeholder="Add Value"
                        class="calc-input w-full bg-transparent text-white placeholder-white/40 
                        focus:border-[var(--primary)] outline-none">
                </div>

                <div class="calc-field flex flex-col gap-2">
                    <div>
                        <label class="caption-2 text-[#B0B0B0]">Marketing leads (Monthly)</label>
                        <img src="./assets/image/validation-icon.svg" class="inline-block ml-1" alt="">
                    </div>

                    <input type="number" name="leads" min="0" placeholder="Add Value"
                        class="calc-input w-full bg-transparent text-white placeholder-white/40 
                        focus:border-[var(--primary)] outline-none">
                </div>

                <div class="calc-field flex flex-col gap-2">
                    <div>
                        <label class="caption-2 text-[#B0B0B0]">Marketing lead to deal closed rate (%)</label>
                        <img src="./assets/image/validation-icon.svg" class="inline-block ml-1" alt="">
                    </div>

                    <div class="relative">
                        <input type="number" name="closeRate" min="0" max="100" placeholder="Add Value"
                            class="calc-input w-full bg-transparent text-white placeholder-white/40 
                            focus:border-[var(--primary)] outline-none">
                        <span class="calc-affix calc-affix-right">%</span>
                    </div>
                </div>

                <div class="calc-field flex flex-col gap-2">
                    <div>
                        <label class="caption-2 text-[#B0B0B0]">Deal size amount (average)</label>
                        <img src="./assets/image/validation-icon.svg" class="inline-block ml-1" alt="">
                    </div>

                    <div class="relative">
                        <span class="calc-affix calc-affix-left">$</span>

                        <input type="number" name="dealSize" min="0" placeholder="Add Value"
                            class="calc-input w-full bg-transparent text-white placeholder-white/40 
                            focus:border-[var(--primary)] outline-none">
                    </div>
                </div>
            </form>
        </div>

        <div>
            <h3 class="heading_4 mb-6">Results Summary</h3>

            <div class="calc-summary-card">
                <div class="results-summary" id="results-summary">
                    <p class="text-center body-text-1 text-[#B0B0B0]">Your Return on Investment</p>

                    <p class="text-center text-[var(--primary)] font-semibold mt-2 large_title_small">
                        <span id="roi-currency">$</span>
                        <span id="roi-value">00000000000</span><span id="roi-period">/years</span>
                    </p>

                    <p class="text-center underline text-white font-medium mt-1" id="roi-caption">
                        With Marketing hub and content hub
                    </p>

                    <div class="mt-10 space-y-6">
                        <div class="calc-stat-row flex justify-between items-start">
                            <span class="body-text-1 text-white">Blog Views</span>

                            <span class="text-right">
                                <span class="block text-sm" data-sum="blog-pct">+11%</span>
                                <span class="block text-white/50 text-sm" data-sum="blog-delta">+254 views/year</span>
                            </span>
                        </div>

                        <div class="calc-stat-row flex justify-between items-start">
                            <span class="body-text-1 text-white">Email Click Through rate</span>

                            <span class="text-right">
                                <span class="block text-sm" data-sum="email-pct">+8%</span>
                                <span class="block text-white/50 text-sm" data-sum="email-delta">+0.3/year</span>
                            </span>
                        </div>

                        <div class="calc-stat-row flex justify-between items-start">
                            <span class="body-text-1 text-white">Content Marketing Leads</span>

                            <span class="text-right">
                                <span class="block text-sm" data-sum="leads-pct">+6%</span>
                                <span class="block text-white/50 text-sm" data-sum="leads-delta">+254 leads/year</span>
                            </span>
                        </div>

                        <div class="calc-stat-row flex justify-between items-start">
                            <span class="body-text-1 text-white">Deal Close Rate</span>

                            <span class="text-right">
                                <span class="block text-sm" data-sum="close-pct">+6%</span>
                                <span class="block text-white/50 text-sm" data-sum="close-delta">+3.46/year</span>
                            </span>
                        </div>

                        <div class="calc-stat-row flex justify-between items-start">
                            <span class="body-text-1 text-white">Revenue</span>

                            <span class="text-right">
                                <span class="block text-sm" data-sum="revenue-pct">+12%</span>
                                <span class="block text-white/50 text-sm" data-sum="revenue-delta">+$254/year</span>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col items-center gap-4 mt-10">
                    <button class="cta-font inline-flex items-center gap-2 orange-cta cursor-pointer"
                        type="button" id="download-report" disabled>
                        Download your ROI Report
                    </button>

                    <a href="#detailed-results" class="underline text-white font-medium">
                        Explore your full ROI breakdown
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Detailed Marketing ROI Results -->
<section id="detailed-results" class="calc-detail-section relative bg-black overflow-hidden">
    <div class="absolute left-0 top-40">
        <img src="./assets/image/roi-results-bg.png" class="w-full h-full" alt="">
    </div>

    <div class="container mx-auto px-4 lg:px-8 relative z-10">
        <div class="text-center max-w-4xl mx-auto">
            <h2 class="heading_2">Your Detailed Marketing ROI Results</h2>

            <p class="body-copy-2 text-[#B0B0B0] mt-4">
                Here's how your business could improve with Marketing Hub and Content Hub
            </p>
        </div>

        <div class="flex flex-col lg:flex-row items-end justify-between gap-6 mt-12">
            <button type="button" id="refine-btn" class="flex items-center gap-3 border border-white/20 
                rounded-full px-6 py-3 text-white hover:border-[var(--primary)] transition-all">
                <img src="./assets/image/refine-results.svg" class="inline-block" alt="">
                <span class="page-nav">Refine Results</span>
            </button>

            <div class="flex flex-col sm:flex-row items-center gap-8">
                <div>
                    <p class="caption-2 text-white mb-3"> Use benchmarks for your </p>

                    <div class="calc-segment inline-flex rounded-full p-1">
                        <button type="button" data-dim="size"
                            class="dim-toggle px-5 py-2 rounded-full text-sm text-white/70 transition-all">
                            Company Size
                        </button>

                        <button type="button" data-dim="industry"
                            class="dim-toggle is-active px-5 py-2 rounded-full text-sm text-white transition-all">
                            Industry
                        </button>
                    </div>
                </div>

                <div>
                    <p class="caption-2 text-white mb-3"> Display results by </p>

                    <div class="calc-segment inline-flex rounded-full p-1">
                        <button type="button" data-period="1"
                            class="period-toggle px-5 py-2 rounded-full text-sm text-white/70 transition-all">
                            1 Month
                        </button>

                        <button type="button" data-period="3"
                            class="period-toggle is-active px-5 py-2 rounded-full text-sm text-white transition-all">
                            1 Quarter
                        </button>

                        <button type="button" data-period="12"
                            class="period-toggle px-5 py-2 rounded-full text-sm text-white/70 transition-all">
                            1 Year
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-12" id="detail-cards">

        </div>
    </div>
</section>

<!-- faq section  -->
<section>
    <div class="container mx-auto px-4 lg:px-8">
        <div class="grid">
            <h1 class="large_title_small mb-16 text-center">FAQs</h1>

            <div class="space-y-4">
                <div class="accordion border-b border-gray-700 pb-4 cursor-pointer flex justify-between items-center"
                    onclick="toggleAccordion(this)">
                    <div>
                        <h4 class="heading_4 ">How does the subscription model work?</h4>
                        <div class="accordion-content text-gray-300 mt-2">
                            <p class="subheadline_medium_light lg:pr-[250px] ">
                                We offer flat-rate monthly plans. Once subscribed, you can submit unlimited requests
                                through your client dashboard. We work on your tasks in a queue (1 to 3 at a time,
                                depending on your plan) and deliver fast, high-quality results.
                            </p>
                        </div>
                    </div>
                    <div class="icon ml-4">[ACTIVE_ICON]</div>
                </div>

                <div class="accordion border-b border-gray-700 pb-4 cursor-pointer flex justify-between items-center"
                    onclick="toggleAccordion(this)">
                    <div>
                        <h4 class="heading_4 ">What services are included?</h4>
                        <div class="accordion-content text-gray-300 mt-2">
                            <p class="subheadline_medium_light  lg:pr-[250px]">Depending on your plan, services may
                                include: digital marketing (SEO, paid ads, social media), unlimited graphic design,
                                motion graphics, video production, branding, website design and development, and more.
                            </p>
                        </div>
                    </div>
                    <div class="icon ml-4">[CLOSE_ICON]</div>
                </div>

                <div class="accordion border-b border-gray-700 pb-4 cursor-pointer flex justify-between items-center"
                    onclick="toggleAccordion(this)">
                    <div>
                        <h4 class="heading_4 ">How do I submit requests?</h4>
                        <div class="accordion-content text-gray-300 mt-2">
                            <p class="subheadline_medium_light  lg:pr-[250px]">After subscribing, you'll receive access
                                to your custom client portal. From there, you can submit requests anytime—along with any
                                assets, notes, or reference materials. We manage everything through a streamlined
                                ticketing system.</p>
                        </div>
                    </div>
                    <div class="icon ml-4">[CLOSE_ICON]</div>
                </div>

                <div class="accordion  pb-4 cursor-pointer flex justify-between items-center"
                    onclick="toggleAccordion(this)">
                    <div>
                        <h4 class="heading_4 ">How fast is turnaround time?</h4>
                        <div class="accordion-content text-gray-300 mt-2">
                            <p class="subheadline_medium_light  lg:pr-[250px]">Most tasks are completed within 1–3
                                business days. More complex projects like websites or animations may take longer, but
                                we’ll always keep you informed.</p>
                        </div>
                    </div>
                    <div class="icon ml-4">[CLOSE_ICON]</div>
                </div>


                <!-- hidden faq   -->
                <div id="more-faqs" class="hidden">
                    <div class="accordion border-t border-gray-700 border-b border-gray-700 pb-4 cursor-pointer flex justify-between items-center"
                        onclick="toggleAccordion(this)">
                        <div>
                            <h4 class="heading_4">Are revisions really unlimited?</h4>
                            <div class="accordion-content text-gray-300 mt-2">
                                <p class="subheadline_medium_light lg:pr-[250px]">Yes. As long as you're an active
                                    subscriber, you can request as many revisions as you need until you're 100% happy
                                    with the result.</p>
                            </div>
                        </div>
                        <div class="icon ml-4">[CLOSE_ICON]</div>
                    </div>

                    <div class="accordion border-b border-gray-700 pb-4 cursor-pointer flex justify-between items-center"
                        onclick="toggleAccordion(this)">
                        <div>
                            <h4 class="heading_4">Do you use AI-generated content?</h4>
                            <div class="accordion-content text-gray-300 mt-2">
                                <p class="subheadline_medium_light lg:pr-[250px]">No. All creative work—including
                                    designs, videos, and copy—is crafted by experienced professionals. No AI shortcuts,
                                    no templates. Just original, high-quality work.</p>
                            </div>
                        </div>
                        <div class="icon ml-4">[CLOSE_ICON]</div>
                    </div>

                    <div class="accordion border-b border-gray-700 pb-4 cursor-pointer flex justify-between items-center"
                        onclick="toggleAccordion(this)">
                        <div>
                            <h4 class="heading_4">Can I cancel anytime?</h4>
                            <div class="accordion-content text-gray-300 mt-2">
                                <p class="subheadline_medium_light lg:pr-[250px]">Absolutely. All of our monthly plans
                                    are commitment-free. You can pause or cancel your subscription at any time directly
                                    through your client dashboard.</p>
                            </div>
                        </div>
                        <div class="icon ml-4">[CLOSE_ICON]</div>
                    </div>

                    <div class="accordion border-b border-gray-700 pb-4 cursor-pointer flex justify-between items-center"
                        onclick="toggleAccordion(this)">
                        <div>
                            <h4 class="heading_4">Do I own everything you create?</h4>
                            <div class="accordion-content text-gray-300 mt-2">
                                <p class="subheadline_medium_light lg:pr-[250px]">Yes. All deliverables—designs,
                                    websites, ads, videos—are fully owned by you upon delivery. You get complete rights
                                    to use them however you like.</p>
                            </div>
                        </div>
                        <div class="icon ml-4">[CLOSE_ICON]</div>
                    </div>

                    <div class="accordion border-b border-gray-700 pb-4 cursor-pointer flex justify-between items-center"
                        onclick="toggleAccordion(this)">
                        <div>
                            <h4 class="heading_4">Do you offer one-time projects?</h4>
                            <div class="accordion-content text-gray-300 mt-2">
                                <p class="subheadline_medium_light lg:pr-[250px]">While we’re built for ongoing
                                    collaboration, we do take on select one-off projects such as brand launches, website
                                    redesigns, or campaign builds. Custom pricing applies.</p>
                            </div>
                        </div>
                        <div class="icon ml-4">[CLOSE_ICON]</div>
                    </div>

                    <div class="accordion border-b border-gray-700 pb-4 cursor-pointer flex justify-between items-center"
                        onclick="toggleAccordion(this)">
                        <div>
                            <h4 class="heading_4">Need more answers?</h4>
                            <div class="accordion-content text-gray-300 mt-2">
                                <p class="subheadline_medium_light lg:pr-[250px]">Reach out to us at <Email> or book a
                                        quick call. We’re happy to help.</p>
                            </div>
                        </div>
                        <div class="icon ml-4">[CLOSE_ICON]</div>
                    </div>

                </div>


                <div class="mt-8 text-center">
                    <a href="javascript:void(0);" onclick="toggleMoreFaqs(this)"
                        class="inline-flex items-center dark-cta" id="faq-toggle-btn">Load more FAQs</a>
                </div>
                <!-- <div class="mt-8 text-center ">
                    <a href="#" class="inline-flex items-center dark-cta">Load more FAQs</a>
                </div> -->
            </div>
        </div>
</section>

<!-- Template rendered/updated by JS -->
<template id="metric-card-tpl">
    <div class="calc-metric-card flex flex-col justify-between">
        <div>
            <p class="body-text-1 text-[#8E8686]" data-f="title"> Metric </p>
            <p class="text-[var(--primary)] heading_4 mt-2" data-f="big">+0</p>
            <p class="text-[var(--primary)] text-base mt-1" data-f="pct">+0%</p>
        </div>

        <div>
            <p class="caption-2 text-[#989797] mt-6" data-f="desc">% change with Occams Digital</p>

            <div class="mt-3">
                <div class="relative h-1 rounded-full bg-black">
                    <div class="h-1 rounded-full bg-[#FFC6A7]" data-f="marker" style="width:50%;"></div>
                </div>

                <div class="flex justify-between mt-2 text-[11px] text-white/50">
                    <span>Cautious</span><span>Typical</span><span>Ambitious</span>
                </div>
            </div>
        </div>

        <div class="mt-6 bg-black rounded-xl overflow-hidden">
            <div class="p-4.5">
                <p class="page-nav text-white mb-2" data-f="without-label">Without Occams Digital</p>
                <p class="text-sm text-white mb-2" data-f="without-val">0</p>

                <div class="h-1 rounded-full bg-[#212020]">
                    <div class="h-1 rounded-full bg-[#03CFCC]" data-f="without-bar" style="width:60%;"></div>
                </div>
            </div>

            <div class="p-4.5">
                <p class="page-nav text-white mb-2" data-f="with-label">With Occams Digital</p>
                <p class="text-sm text-white mb-2" data-f="with-val">0</p>

                <div class="h-1 rounded-full bg-[#212020]">
                    <div class="h-1 rounded-full bg-[var(--primary)]" data-f="with-bar" style="width:100%;"></div>
                </div>
            </div>
        </div>
    </div>
</template>

<!-- ROI card template (with cost inputs) -->
<template id="roi-card-tpl">
    <div class="calc-metric-card rounded-[20px] p-7 flex flex-col">
        <p class="body-text-1 text-white/70">Return on Investment (ROI)</p>
        <p class="text-[var(--primary)] font-semibold mt-2" id="detail-roi-big">
            +$0 /period
        </p>

        <label class="caption-2 text-white/50 mt-6 block">
            %Cost of Marketing Hub and Content Hub annual license
        </label>

        <div class="relative mt-2">
            <select id="roi-license" class="calc-input w-full text-white focus:border-[var(--primary)]">>
                <option class="bg-black" value="10800" selected>$ 10800</option>
                <option class="bg-black" value="21600">$ 21600</option>
                <option class="bg-black" value="43200">$ 43200</option>
            </select>

            <i class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2"></i>
        </div>

        <label class="caption-2 text-white/50 mt-4 block">%Other costs</label>

        <div class="relative mt-2">
            <select id="roi-other" class="calc-input w-full text-white focus:border-[var(--primary)]">>
                <option class="bg-black" value="3000" selected>$ 3000</option>
                <option class="bg-black" value="6000">$ 6000</option>
                <option class="bg-black" value="12000">$ 12000</option>
            </select>

            <i class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2"></i>
        </div>

        <div class="mt-6 bg-black rounded-xl overflow-hidden">
            <div class="p-4.5">
                <p class="page-nav text-white/70 mb-2"> Investment in Marketing Hub and Content Hub </p>
                <p class="text-sm text-white mb-2" id="roi-invest-val"> $0/period </p>

                <div class="h-1 rounded-full bg-white/10">
                    <div class="h-1 rounded-full bg-[#2fd0c6]" id="roi-invest-bar" style="width:20%;"></div>
                </div>
            </div>

            <div class="p-4.5">
                <p class="page-nav text-white/70 mb-2"> Return on investment (ROI) with Occams Digital </p>
                <p class="text-sm text-white mb-2" id="roi-return-val"> $0/period </p>

                <div class="h-1 rounded-full bg-white/10">
                    <div class="h-1 rounded-full bg-[var(--primary)]" id="roi-return-bar" style="width:100%;"></div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    (() => {
        const form = document.getElementById('calc-form');
        const cardsWrap = document.getElementById('detail-cards');
        const metricTpl = document.getElementById('metric-card-tpl');
        const roiTpl = document.getElementById('roi-card-tpl');
        const resultsSummary = document.getElementById('results-summary');
        const downloadBtn = document.getElementById('download-report');
        if (!form || !cardsWrap || !metricTpl || !roiTpl) return;

        const state = {
            hub: 1,
            dim: 'industry',
            period: 3,
            license: 10800,
            otherCost: 3000,
            lastMetrics: null
        };

        const UPLIFT = {
            blog: 0.11,
            email: 0.08,
            leads: 0.06,
            close: 0.06,
            revenue: 0.12
        };

        // Fields that must be filled in (and valid) before the results are revealed
        const REQUIRED_FIELDS = ['visitors', 'deals', 'leads', 'closeRate', 'dealSize'];

        const field = name => form.querySelector('[name="' + name + '"]');
        const num = name => {
            const value = parseFloat(field(name)?.value);
            return Number.isFinite(value) ? Math.max(0, value) : 0;
        };
        const currency = () => field('currency')?.value || '$';
        const fmt = n => Math.round(Number(n) || 0).toLocaleString('en-US');
        const fmt1 = n => ((Math.round((Number(n) || 0) * 10) / 10)).toLocaleString('en-US');
        const money = n => currency() + fmt(n);
        const periodLabel = () => state.period === 1 ? 'month' : (state.period === 3 ? 'quarter' : 'year');
        const periodSuffix = () => '/' + periodLabel();

        function isFormValid() {
            return REQUIRED_FIELDS.every(name => {
                const el = field(name);
                if (!el) return false;
                if (el.value === null || el.value.trim() === '') return false;
                return el.checkValidity();
            });
        }

        function updateDownloadState() {
            const valid = isFormValid();
            if (downloadBtn) {
                downloadBtn.disabled = !valid;
                downloadBtn.classList.toggle('is-disabled', !valid);
            }
            return valid;
        }

        function metric(base, uplift, scale = 1) {
            const withoutVal = base * scale;
            const withVal = withoutVal * (1 + uplift * state.hub);
            return {
                without: withoutVal,
                with: withVal,
                delta: withVal - withoutVal,
                pct: uplift * state.hub * 100
            };
        }

        function compute() {
            const visitors = num('visitors');
            const deals = num('deals');
            const enteredLeads = num('leads');
            const closeRate = Math.min(num('closeRate'), 100);
            const dealSize = num('dealSize');
            const industry = num('industry') || 1;
            const companySize = num('companySize') || 100;
            const scale = state.dim === 'industry' ? industry : Math.max(0.5, Math.min(companySize / 100, 4));
            const months = state.period;

            const leads = enteredLeads || Math.round(visitors * 0.025);
            const closedDeals = deals || leads * (closeRate / 100);
            const blogBase = visitors * 0.3 * months;
            const emailBase = Math.max(leads * 1.35, visitors * 0.01) * months;
            const leadsBase = leads * months;
            const closeBase = closeRate || (closedDeals && leads ? (closedDeals / leads) * 100 : 0);
            const revenueBase = closedDeals * dealSize * months;

            const blog = metric(blogBase, UPLIFT.blog, scale);
            const email = metric(emailBase, UPLIFT.email, scale);
            const contentLeads = metric(leadsBase, UPLIFT.leads, scale);
            const closeWith = Math.min(100, closeBase * (1 + UPLIFT.close * state.hub));
            const close = {
                without: closeBase,
                with: closeWith,
                delta: closeWith - closeBase,
                pct: UPLIFT.close * state.hub * 100
            };
            const revenue = metric(revenueBase, UPLIFT.revenue, scale);
            const investment = (state.license + state.otherCost) * (months / 12);
            const roi = revenue.delta - investment;

            return {
                blog,
                email,
                contentLeads,
                close,
                revenue,
                investment,
                roi
            };
        }

        function setText(selector, value) {
            const el = document.querySelector(selector);
            if (el) el.textContent = value;
        }

        function setSummary(m) {
            setText('#roi-currency', currency());
            setText('#roi-value', fmt(Math.max(0, m.roi)));
            setText('#roi-period', periodSuffix());
            setText('#roi-caption', state.hub > 1 ? 'With Marketing hub and content hub' : 'With Marketing Hub');

            setText('[data-sum="blog-pct"]', '+' + fmt1(m.blog.pct) + '%');
            setText('[data-sum="blog-delta"]', '+' + fmt(m.blog.delta) + ' views' + periodSuffix());
            setText('[data-sum="email-pct"]', '+' + fmt1(m.email.pct) + '%');
            setText('[data-sum="email-delta"]', '+' + fmt(m.email.delta) + ' clicks' + periodSuffix());
            setText('[data-sum="leads-pct"]', '+' + fmt1(m.contentLeads.pct) + '%');
            setText('[data-sum="leads-delta"]', '+' + fmt(m.contentLeads.delta) + ' leads' + periodSuffix());
            setText('[data-sum="close-pct"]', '+' + fmt1(m.close.pct) + '%');
            setText('[data-sum="close-delta"]', '+' + fmt1(m.close.delta) + ' pts');
            setText('[data-sum="revenue-pct"]', '+' + fmt1(m.revenue.pct) + '%');
            setText('[data-sum="revenue-delta"]', '+' + money(m.revenue.delta) + periodSuffix());
        }

        function barPair(withoutVal, withVal) {
            const max = Math.max(withoutVal, withVal, 1);
            return {
                without: Math.max(5, Math.min(100, (withoutVal / max) * 100)),
                with: Math.max(5, Math.min(100, (withVal / max) * 100))
            };
        }

        function fillMetricCard(node, cfg) {
            const q = key => node.querySelector('[data-f="' + key + '"]');
            q('title').textContent = cfg.title;
            q('big').textContent = cfg.big;
            q('pct').textContent = '+' + fmt1(cfg.metric.pct) + '%';
            q('desc').textContent = cfg.desc;
            q('without-label').textContent = 'Current ' + cfg.title.toLowerCase();
            q('with-label').textContent = 'Projected with Occams Digital';
            q('without-val').textContent = cfg.withoutText;
            q('with-val').textContent = cfg.withText;
            q('marker').style.left = Math.min(86, 34 + cfg.metric.pct * 3) + '%';

            const bars = barPair(cfg.metric.without, cfg.metric.with);
            q('without-bar').style.width = bars.without + '%';
            q('with-bar').style.width = bars.with + '%';
        }

        function renderCards(m) {
            cardsWrap.innerHTML = '';
            const suf = periodSuffix();
            const configs = [{
                    title: 'Blog views',
                    metric: m.blog,
                    big: '+' + fmt(m.blog.delta) + ' views' + suf,
                    withoutText: fmt(m.blog.without) + ' views' + suf,
                    withText: fmt(m.blog.with) + ' views' + suf,
                    desc: 'Projected lift in visits to content and blog pages.'
                },
                {
                    title: 'Email Click Through Rate',
                    metric: m.email,
                    big: '+' + fmt(m.email.delta) + ' clicks' + suf,
                    withoutText: fmt(m.email.without) + ' clicks' + suf,
                    withText: fmt(m.email.with) + ' clicks' + suf,
                    desc: 'Projected lift in campaign click engagement.'
                },
                {
                    title: 'Content Marketing Leads',
                    metric: m.contentLeads,
                    big: '+' + fmt(m.contentLeads.delta) + ' leads' + suf,
                    withoutText: fmt(m.contentLeads.without) + ' leads' + suf,
                    withText: fmt(m.contentLeads.with) + ' leads' + suf,
                    desc: 'Projected lift in content-sourced leads.'
                },
                {
                    title: 'Deal close rate',
                    metric: m.close,
                    big: '+' + fmt1(m.close.delta) + ' pts',
                    withoutText: fmt1(m.close.without) + '%',
                    withText: fmt1(m.close.with) + '%',
                    desc: 'Projected lift in lead-to-close conversion.'
                },
                {
                    title: 'Revenue',
                    metric: m.revenue,
                    big: '+' + money(m.revenue.delta) + suf,
                    withoutText: money(m.revenue.without) + suf,
                    withText: money(m.revenue.with) + suf,
                    desc: 'Projected revenue lift from improved funnel performance.'
                }
            ];

            configs.forEach(cfg => {
                const node = metricTpl.content.firstElementChild.cloneNode(true);
                fillMetricCard(node, cfg);
                cardsWrap.appendChild(node);
            });

            const roiNode = roiTpl.content.firstElementChild.cloneNode(true);
            cardsWrap.appendChild(roiNode);

            const license = roiNode.querySelector('#roi-license');
            const other = roiNode.querySelector('#roi-other');
            license.value = String(state.license);
            other.value = String(state.otherCost);
            license.addEventListener('change', () => {
                state.license = parseFloat(license.value) || 0;
                update();
            });
            other.addEventListener('change', () => {
                state.otherCost = parseFloat(other.value) || 0;
                update();
            });

            roiNode.querySelector('#detail-roi-big').textContent = money(Math.max(0, m.roi)) + suf;
            roiNode.querySelector('#roi-invest-val').textContent = money(m.investment) + suf;
            roiNode.querySelector('#roi-return-val').textContent = money(Math.max(0, m.roi)) + suf;

            const bars = barPair(m.investment, Math.max(0, m.roi));
            roiNode.querySelector('#roi-invest-bar').style.width = bars.without + '%';
            roiNode.querySelector('#roi-return-bar').style.width = bars.with + '%';
        }

        function setActive(buttons, active) {
            buttons.forEach(btn => {
                btn.classList.toggle('is-active', btn === active);
                btn.classList.toggle('text-white/70', btn !== active);
                btn.querySelector('i')?.classList.toggle('text-[var(--primary)]', btn === active);
            });
        }

        function update() {
            updateDownloadState();
            const metrics = compute();
            state.lastMetrics = metrics;
            setSummary(metrics);
            renderCards(metrics);
        }

        form.addEventListener('input', update);
        form.addEventListener('change', update);

        const tabButtons = Array.from(document.querySelectorAll('.calc-tab'));
        tabButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                state.hub = btn.dataset.tab === 'content' ? 1.3 : 1;
                setActive(tabButtons, btn);
                update();
            });
        });

        const dimButtons = Array.from(document.querySelectorAll('.dim-toggle'));
        dimButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                state.dim = btn.dataset.dim || 'industry';
                setActive(dimButtons, btn);
                update();
            });
        });

        const periodButtons = Array.from(document.querySelectorAll('.period-toggle'));
        periodButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                state.period = parseInt(btn.dataset.period, 10) || 3;
                setActive(periodButtons, btn);
                update();
            });
        });

        document.getElementById('refine-btn')?.addEventListener('click', () => {
            document.getElementById('calc-settings')?.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        });

        downloadBtn?.addEventListener('click', () => {
            if (downloadBtn.disabled) return;

            // Refresh the numbers and instantly reveal the blurred results
            update();
            resultsSummary?.classList.add('active');

            const m = state.lastMetrics || compute();
            const lines = [
                'Occams Digital ROI Estimate',
                'Generated: ' + new Date().toLocaleString(),
                '',
                'Scenario: ' + (state.hub > 1 ? 'Marketing + Content Hub' : 'Marketing Hub'),
                'Period: ' + periodLabel(),
                'Projected ROI: ' + money(Math.max(0, m.roi)) + periodSuffix(),
                'Projected revenue lift: ' + money(m.revenue.delta) + periodSuffix(),
                'Projected lead lift: ' + fmt(m.contentLeads.delta) + ' leads' + periodSuffix(),
                'Projected close-rate lift: ' + fmt1(m.close.delta) + ' pts',
                'Estimated investment: ' + money(m.investment) + periodSuffix()
            ];

            const blob = new Blob([lines.join('\n')], {
                type: 'text/plain'
            });
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = 'occams-digital-roi-estimate.txt';
            document.body.appendChild(link);
            link.click();
            link.remove();
            URL.revokeObjectURL(url);
        });

        update();
    })();
</script>

<?php
include "footer.php"
?>

<style>
    .hero-background {
        background-image: url('./assets/image/calculator-banner.webp');
        background-size: cover;
        background-repeat: no-repeat;
    }

    .calc-summary-card {
        background: linear-gradient(150.5deg, #000000 1.67%, #712A03 222.36%);
        border: 1px solid #1F1F1F;
        border-radius: 22px;
        padding: 30px 40px 40px;
    }

    .calc-input {
        appearance: none;
        -webkit-appearance: none;
        min-height: 40px;
        border-radius: 999px !important;
        border-color: #FFFFFF5E !important;
        border-width: 0.88px !important;
        color: #ffffff;
        font-size: 16px;
        font-weight: 500;
        padding: 6px 24px 6px 18px !important;
        background-color: transparent !important;
        transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
    }

    .calc-field select.calc-input {
        height: 40px;
        background-image: none !important;
        cursor: pointer;
    }

    .calc-field .fa-chevron-down {
        right: 18px !important;
        font-size: 14px;
        color: rgba(255, 255, 255, 0.72);
    }

    .calc-field input[name="dealSize"] {
        padding-left: 40px !important;
    }

    .calc-field .calc-affix {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        color: rgba(255, 255, 255, 0.5);
        font-size: 16px;
        font-weight: 500;
        line-height: 1;
        pointer-events: none;
    }

    .calc-field .calc-affix-left {
        left: 20px;
    }

    .calc-field .calc-affix-right {
        right: 20px;
    }

    .calc-input:focus {
        box-shadow: 0 0 0 3px rgba(243, 107, 33, 0.18);
        background-color: rgba(255, 255, 255, 0.055) !important;
    }

    .results-summary {
        position: relative;
        filter: blur(10px);
        opacity: .45;
        pointer-events: none;
        transition: .4s ease;
    }

    .results-summary.active {
        filter: blur(0);
        opacity: 1;
        pointer-events: auto;
    }

    #download-report:disabled,
    #download-report.is-disabled {
        opacity: 0.4;
        cursor: not-allowed;
        filter: grayscale(0.6);
        pointer-events: none;
    }

    .calc-tab,
    .dim-toggle,
    .period-toggle {
        white-space: normal;
    }

    .dim-toggle.is-active,
    .period-toggle.is-active {
        background: linear-gradient(180deg, #F16A21 0%, #FFA256 100%);
        color: #FFFFFF;
    }

    .calc-tab {
        border-radius: 0;
        border-bottom: 2px solid transparent;
        color: rgba(255, 255, 255, 0.62);
        padding: 0 0 8px;
    }

    .calc-tab.is-active {
        border-bottom-color: var(--primary);
        color: #fff;
    }

    .calc-metric-card {
        border: 0;
        background: #212020;
        border-radius: 30px;
        min-height: 100%;
    }

    .calc-stat-row {
        gap: 1rem;
        padding: 12px 0;
        border-bottom: 0.5px solid #7E7676;
        padding-bottom: 12px;
    }

    .calc-stat-row:last-child {
        border-bottom: 0;
        padding-bottom: 0px;
    }

    .calc-segment {
        border: 1px solid rgba(255, 255, 255, 0.08);
        background: #FFFFFF1C;
        display: inline-flex;
        gap: 12px;
        padding: 10px 16px;
        border-radius: 999px;
    }

    .calc-hero-rule {
        width: 100%;
        height: 1px;
        margin: 12px 0 16px;
        background: rgba(255, 255, 255, 0.28);
    }

    .calc-eyebrow {
        color: var(--primary);
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 0.22em;
    }

    .calc-field label {
        color: #B0B0B0;
        font-size: 16px;
        font-weight: 500;
    }

    #calc-settings {
        grid-column: auto;
    }

    .calculator-page #calc-settings .body-text-1 {
        max-width: 520px;
    }

    .calculator-page #calc-settings .body-text-1 {
        font-size: 14px;
        line-height: 1.75;
        color: rgba(255, 255, 255, 0.58);
    }

    .calculator-page #calc-settings .heading_4,
    .calculator-page .heading_4 {
        font-size: 26px;
        line-height: 1.15;
    }

    .calc-summary-card .body-text-1 {
        font-size: 14px;
        line-height: 1.35;
    }

    .calc-summary-card [data-sum] {
        color: #008280;
    }

    .calc-summary-card .text-white\/50 {
        color: rgba(255, 255, 255, 0.58);
    }

    #calc-settings+div {
        max-width: none;
        width: 100%;
        margin-left: auto;
    }

    .calc-control-box {
        background: #050505;
        border-radius: 13px;
        padding: 10px;
    }

    .calc-detail-section {
        padding-top: 84px;
        padding-bottom: 94px;
    }

    .dim-toggle,
    .period-toggle {
        background-color: #2B2B2B;
        min-width: 86px;
        padding: 8px 14px !important;
        font-size: 14px;
        line-height: 1;
    }

    #detail-cards {
        gap: 22px;
    }

    #detailed-results .calc-metric-card {
        padding: 30px !important;
    }

    #detailed-results .calc-metric-card [data-f="title"],
    #detailed-results .calc-metric-card>p:first-child {
        font-size: 15px;
        color: rgba(255, 255, 255, 0.58);
    }

    #detailed-results .calc-metric-card .text-\[11px\] {
        font-size: 10px;
    }

    #detailed-results .calc-control-box,
    #detailed-results .calc-metric-card .border {
        font-size: 12px;
    }
</style>