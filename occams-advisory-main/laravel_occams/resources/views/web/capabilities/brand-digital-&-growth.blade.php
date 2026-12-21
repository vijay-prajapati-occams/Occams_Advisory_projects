@extends('layouts.new-layout')

@section('title', '')

@section('meta_description', '')

@section('meta_keywords', '')

@section('content')
    @php
        $brandIdentityImage = asset('assets/images/2026/brand-digital-and-growth/brand-6.webp');
        $webDesignImage = asset('assets/images/2026/brand-digital-and-growth/brand-5.webp');
        $seoLocalSeoImage = asset('assets/images/2026/brand-digital-and-growth/brand-4.webp');
        $paidMediaImage = asset('assets/images/2026/brand-digital-and-growth/brand-3.webp');
        $socialMediaImage = asset('assets/images/2026/brand-digital-and-growth/brand-2.webp');
        $websiteMaintenanceImage = asset('assets/images/2026/brand-digital-and-growth/brand-7.webp');
        $aiChatReceptionistImage = asset('assets/images/2026/brand-digital-and-growth/brand-1.webp');

        $brandGrowthStackItems = [
            [
                'index' => '1.',
                'title' => 'Brand Identity & Creative Systems',
                'lead' => 'Logo, typography, color system, imagery direction, voice and tone, and the brand guidelines that make every customer touchpoint feel like the same company.',
                'description' => 'Full identity systems for new ventures. Rebuilds for established businesses whose original brand has aged out of the strategy. For existing brands: structured audits identifying inconsistencies and the highest-leverage updates. Most established brands need refinement, not reinvention.',
                'designedFor' => 'New ventures building from a clean slate, and established businesses whose original brand has drifted out of alignment with the strategy.',
                'image' => $brandIdentityImage,
                'imageAlt' => 'Brand Identity and Creative Systems',
            ],
            [
                'index' => '2.',
                'title' => 'Web Design, Development & E-commerce',
                'lead' => 'Full website design and development across modern platforms : mobile-first, performance-optimized, and configured with analytics and conversion tracking from launch.',
                'description' => 'Built on WordPress, Webflow, Framer, Shopify, or headless architectures. Mobile-first, performance-optimized, and configured with analytics and conversion tracking from launch. Ongoing maintenance available under a defined monthly subscription.',
                'designedFor' => 'Businesses launching, rebuilding, or migrating digital storefronts and content properties, with ongoing maintenance available under subscription.',
                'image' => $webDesignImage,
                'imageAlt' => 'Web Design, Development and E-commerce',
            ],
            [
                'index' => '3.',
                'title' => 'SEO & Local SEO',
                'lead' => 'We do not promise rankings. We promise effort, transparency, and the disciplined execution that, over six to eighteen months, tends to produce them.',
                'description' => 'Technical audits. Site architecture. Schema implementation. Content strategy. On-page optimization. Internal-link engineering. Link acquisition. Google Business Profile management for multi-location businesses. Monthly reporting tied to keywords and conversions that move the business.',
                'designedFor' => 'Businesses where organic discovery materially affects revenue, and multi-location operators competing on local search.',
                'image' => $seoLocalSeoImage,
                'imageAlt' => 'SEO and Local SEO',
            ],
            [
                'index' => '4.',
                'title' => 'Paid Media & PPC Management',
                'lead' => 'Google Ads, Microsoft Ads, Meta, LinkedIn, TikTok, and programmatic display : executed by Google-certified specialists working off a defined media plan and budget.',
                'description' => 'Campaign architecture. Ad creative. Landing-page coordination. Conversion tracking. Daily optimization. Weekly reporting against cost per acquisition, return on ad spend, conversion rate, and lifetime value.',
                'designedFor' => 'Businesses with defined media budgets requiring disciplined campaign management against CAC, ROAS, conversion rate, and LTV.',
                'image' => $paidMediaImage,
                'imageAlt' => 'Paid Media and PPC Management',
            ],
            [
                'index' => '5.',
                'title' => 'Social Media & Reputation Management',
                'lead' => 'We do not buy followers, automate engagement, or run growth-hack tactics that produce vanity metrics.',
                'description' => 'Strategy. Content calendars. Post creation. Community engagement. Reporting. Active reputation management across Google, Yelp, Trustpilot, Better Business Bureau, and category-specific platforms: review solicitation, response management, and escalation protocols for negative reviews.',
                'designedFor' => 'Businesses where customer-facing reputation directly affects acquisition, and multi-location operators managing review volume at scale.',
                'image' => $socialMediaImage,
                'imageAlt' => 'Social Media and Reputation Management',
            ],
            [
                'index' => '6.',
                'title' => 'Website Maintenance & Analytics',
                'lead' => 'Security patches, plugin updates, backup management, performance optimization, and uptime monitoring : coupled with web analytics setup and reporting.',
                'description' => 'Google Analytics 4. Tag Manager. Search Console. Platform-specific analytics. Configured once, maintained continuously, and reported against the metrics that actually inform decisions. The website stops being a project that ended at launch and becomes a system that compounds.',
                'designedFor' => 'Businesses whose web infrastructure needs continuous maintenance and analytics rigor without an in-house web team.',
                'image' => $websiteMaintenanceImage,
                'imageAlt' => 'Website Maintenance and Analytics',
            ],
            [
                'index' => '7.',
                'title' => 'AI Chat Receptionist & Knowledgebase Builder',
                'lead' => 'An AI-powered chat receptionist that handles inbound inquiries around the clock, with escalation to human team members when warranted.',
                'description' => 'Paired with the AI Knowledge base Builder: documentation, FAQs, and policies structured into an LLM-accessible format, allowing even small teams to provide enterprise-grade responsiveness. Built and maintained by Occams Digital. Powered by Occams AI.',
                'designedFor' => 'Businesses receiving sustained inbound inquiry volume, and small teams wanting enterprise-grade responsiveness without enterprise-grade staffing.',
                'image' => $aiChatReceptionistImage,
                'imageAlt' => 'AI Chat Receptionist and Knowledgebase Builder',
            ],
        ];

    @endphp

    <x-capabilities.banner-updated
        headline="Brand, Digital & Growth "
        subheadline="Digital infrastructure beyond performance marketing."
        description="Subscription-based digital execution for businesses requiring consistent creative, web, marketing, SEO, paid media, and brand infrastructure without the overhead of an in-house team. Performance-focused, operator-led, and built for execution speed."
        backgroundImage="{{ asset('assets/images/2026/capabilities-banner.webp') }}"
    />

    <div class="spacing"></div>

    <x-capabilities.capabilities-card-stack :items="$brandGrowthStackItems" />

    <div class="spacing"></div>

    {{-- <x-capabilities.price-tiers
        eyebrow="OCCAMS ONTAP"
        heading='Five tiers. <span class="is-highlight">Calibrated to scale.</span>'
        intro="Each tier is calibrated to the operational complexity, reporting requirements, and institutional maturity of the business. Clients engage through a single relationship lead while drawing from the broader firm across capabilities as needed."
    />

    <div class="spacing"></div> --}}

    <x-capabilities.related-capabilities />

    <div class="spacing"></div>

    <x-home.awards-cards-slider />
    <div class="spacing"></div>
@stop

@push('bottom_script')
@endpush
