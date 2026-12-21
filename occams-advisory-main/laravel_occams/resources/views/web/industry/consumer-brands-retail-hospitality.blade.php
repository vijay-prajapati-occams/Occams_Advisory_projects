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
            'sectionNumber' => '07',
            'sectionTotal' => '09',
            'sectionLabel' => 'Industries',
            'headline' => 'Consumer Brands, Retail & Hospitality',
            'subtitle' => 'The economics have shifted permanently.',
            'introParagraphs' => [
                'Independent restaurant operators, multi-unit hospitality, specialty retail, fitness and wellness platforms, beauty and personal care, food and beverage brands, and the hybrid digital-physical operators emerging from the rubble of legacy retail. Labor is structurally tighter, real estate is a different conversation, and consumer attention is more expensive than ever. The brands that have made it through built operational and brand discipline the pre-2020 cohort never needed.',
            ],
            'valueHeading' => 'Where the value is created',
            'valueText' =>
                'In consumer and hospitality, value is built four walls at a time, in unit economics, location-level margin, and a brand strong enough to command attention without buying all of it. We install the four-wall discipline operators consistently underbuild, run the brand and performance marketing that drives traffic measurably, and prepare multi-unit operators for the strategic, sponsor, or franchise-platform buyers who pay for proven unit models.',
            'workMostLabel' => 'Where we work most',
            'workItems' => [
                [
                    'class' => 'industry-card__work-card--wide',
                    'text' =>
                        'Brand, Digital & Growth through Occams Digital, full-stack creative, performance marketing, social, and reputation management',
                ],
                [
                    'class' => 'industry-card__work-card--wide',
                    'text' =>
                        'Sell-Side M&A for founder-owned consumer brands and multi-unit operators preparing for transaction',
                ],
                [
                    'class' => 'industry-card__work-card--third',
                    'text' =>
                        'Capital Raising for growth, working capital, and unit expansion',
                ],
                [
                    'class' => 'industry-card__work-card--third',
                    'text' =>
                        'Financial Technology & Payments for multi-location and high-volume retail and hospitality',
                ],
                [
                    'class' => 'industry-card__work-card--third',
                    'text' =>
                        'OccamsOS for the unit-economics and four-wall-margin discipline consumer operators consistently underbuild',
                ],
            ],
            'representativeTitle' => 'A representative engagement.',
            'representativeText' =>
                'A multi-unit operator engages Occams Digital for brand and demand generation and OccamsOS for four-wall margin discipline, then runs a sell-side process to a franchise platform that pays a premium for the documented, repeatable unit economics the firm helped prove out.',
            'designedForText' =>
                'Multi-unit restaurant and hospitality operators, founder-owned consumer brands in the $3M–$100M range, specialty retail platforms, and franchise systems and franchisee groups.',
            'caseStudy' => [
                'eyebrow' => 'Featured outcome',
                'value' => '4-wall',
                'description' =>
                    'Four-wall margin discipline and brand demand generation built into repeatable unit economics.',
                'ctaText' => 'Read the case',
                'ctaLink' => '#',
                'image' => asset('assets/images/2026/consumer-brand.webp'),
                'imageAlt' =>
                    'Consumer brands retail and hospitality case study',
            ],
        ];

    @endphp

    <x-capabilities.banner-updated
        class="who-we-serve-banner"
        eyebrow="INDUSTRIES"
        headline="Consumer Brands, Retail & Hospitality"
        description="Brand, unit economics, capital, payments, and transaction readiness for consumer operators."
        backgroundImage="{{ asset('assets/images/2026/capabilities-banner.webp') }}"
    />

    <x-industry.industries-card
        :section-number="$industryCard['sectionNumber']"
        :section-total="$industryCard['sectionTotal']"
        :section-label="$industryCard['sectionLabel']"
        :headline="$industryCard['headline']"
        :subtitle="$industryCard['subtitle']"
        :intro-paragraphs="$industryCard['introParagraphs']"
        :value-heading="$industryCard['valueHeading']"
        :value-text="$industryCard['valueText']"
        :work-most-label="$industryCard['workMostLabel']"
        :work-items="$industryCard['workItems']"
        :representative-title="$industryCard['representativeTitle']"
        :representative-text="$industryCard['representativeText']"
        :designed-for-text="$industryCard['designedForText']"
        :case-study="$industryCard['caseStudy']"
    />


    <div class="spacing"></div>
    <section id="related-capabilities">
        <x-capabilities.related-capabilities />
    </section>


    <div class="spacing"></div>
@stop

@push('bottom_script')
@endpush
