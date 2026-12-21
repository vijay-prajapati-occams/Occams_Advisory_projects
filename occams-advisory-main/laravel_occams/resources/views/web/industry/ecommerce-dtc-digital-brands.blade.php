@extends('layouts.new-layout')

@section('title', 'Who we serve')

@section('meta_description', '')

@section('meta_keywords', '')

@push('top_css')
    <style>
        .who-we-serve-banner.cap-banner-updated {
            padding: 11rem 0 7rem;
        }

        .who-we-serve-sections {
            padding: 3rem 0 5rem;
        }

        @media (max-width: 767.98px) {
            .who-we-serve-banner.cap-banner-updated {
                padding: 6rem 0 4.5rem;
            }

            .who-we-serve-sections {
                padding: 2rem 0 3.5rem;
            }
        }
    </style>
@endpush

@section('content')
    @php
        $industryCard = [
            'sectionNumber' => '03',
            'sectionTotal' => '09',
            'sectionLabel' => 'Industries',
            'headline' => 'E-commerce, Direct-to-Consumer & Digital Brands',
            'subtitle' => 'The DTC playbook of 2018 does not work in 2026.',
            'introParagraphs' => [
                'Customer acquisition cost has tripled. Returns are eating margin. Aggregator capital has retreated. The surviving brands are operating-led rather than performance-marketing-led, with the finance discipline, payment infrastructure, and brand equity the previous cohort never built. We work with the brands doing this seriously, DTC consumer products, hybrid retail-and-DTC operators, marketplace-native brands, subscription businesses, and the category-defining digital brands scaling from 7-figure toward 8 and 9 figures.',
            ],
            'valueHeading' => 'Where the value is created',
            'valueText' =>
                'DTC value now lives in contribution margin and repeat behavior, not top-line growth bought with ad spend. We attack the two places margin leaks hardest, the marketing engine and the payments stack, while installing the unit-economics discipline that tells a founder which products and channels actually make money. A brand that can prove durable contribution margin and clean payment operations is a brand a strategic, sponsor, or aggregator buyer will compete for.',
            'workMostLabel' => 'Where we work most',
            'workItems' => [
                [
                    'class' => 'industry-card__work-card--wide',
                    'text' =>
                        'Brand, Digital & Growth through Occams Digital, paid media, SEO, email, creative, and conversion-rate optimization on subscription',
                ],
                [
                    'class' => 'industry-card__work-card--wide',
                    'text' =>
                        'Financial Technology & Payments through EquiPay, including high-risk and subscription-vertical processing',
                ],
                [
                    'class' => 'industry-card__work-card--third',
                    'text' =>
                        'OccamsOS for the unit-economics, contribution-margin, and inventory discipline DTC brands consistently neglect',
                ],
                [
                    'class' => 'industry-card__work-card--third',
                    'text' => 'Capital Raising for working capital, inventory, and growth equity',
                ],
                [
                    'class' => 'industry-card__work-card--third',
                    'text' =>
                        'Sell-Side M&A for founder-owned brands ready to transact with strategic, sponsor, or aggregator buyers',
                ],
            ],
            'representativeTitle' => 'A representative engagement.',
            'representativeText' =>
                'A subscription brand consolidates its marketing onto Occams Digital and its global processing onto EquiPay, adds OccamsOS for contribution-margin discipline, and two years later sells to an aggregator on the strength of the clean unit economics and retention data the firm helped it build.',
            'designedForText' =>
                'Founder-owned consumer brands in the $2M–$100M revenue range, subscription DTC operators, hybrid retail-DTC businesses, and digital brands preparing for capital events.',
            'caseStudy' => [
                'eyebrow' => 'Featured outcome',
                'value' => 'DTC',
                'description' => 'Contribution-margin discipline, cleaner payments, and retention data built for a stronger aggregator exit.',
                'ctaText' => 'Read the case',
                'ctaLink' => '#',
                'image' => asset('assets/images/2026/e-commerce.webp'),
                'imageAlt' => 'E-commerce direct-to-consumer and digital brands case study',
            ],
        ];

    @endphp

    <x-capabilities.banner-updated class="who-we-serve-banner"
        eyebrow="INDUSTRIES"
        headline="E-commerce, Direct-to-Consumer & Digital Brands"
        description="Growth, payments, unit economics, and transaction readiness for modern digital brands."
        backgroundImage="{{ asset('assets/images/2026/capabilities-banner.webp') }}" />

    <x-industry.industries-card :section-number="$industryCard['sectionNumber']" :section-total="$industryCard['sectionTotal']" :section-label="$industryCard['sectionLabel']" :headline="$industryCard['headline']"
        :subtitle="$industryCard['subtitle']" :intro-paragraphs="$industryCard['introParagraphs']" :value-heading="$industryCard['valueHeading']" :value-text="$industryCard['valueText']" :work-most-label="$industryCard['workMostLabel']" :work-items="$industryCard['workItems']"
        :representative-title="$industryCard['representativeTitle']" :representative-text="$industryCard['representativeText']" :designed-for-text="$industryCard['designedForText']" :case-study="$industryCard['caseStudy']" />

    <div class="spacing"></div>
    
     <section id="related-capabilities">
        <x-capabilities.related-capabilities  />
    </section>


    <div class="spacing"></div>
@stop

@push('bottom_script')
@endpush
