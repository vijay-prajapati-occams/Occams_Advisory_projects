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
            'sectionNumber' => '08',
            'sectionTotal' => '09',
            'sectionLabel' => 'Industries',
            'headline' => 'Real Estate, Construction & Building Products',
            'subtitle' => 'A different capital environment than three years ago.',
            'introParagraphs' => [
                'Rate volatility has reshaped underwriting. Materials costs remain elevated relative to historical norms. Labor is tighter, longer-cycle, and more expensive. The operators succeeding are the ones who have institutionalized financial discipline alongside their operating expertise, and the ones preparing for capital events while the cycle still favors quality assets.',
                'Our work spans general contractors, specialty trades, design-build firms, building-products manufacturers and distributors, multifamily and commercial real-estate operators, real-estate investment platforms, and the development operators who sit at the intersection of operating and real-estate businesses. The financial structuring, tax planning, and capital architecture differ across these subcategories, and we calibrate the work accordingly.',
            ],
            'valueHeading' => 'Where the value is created',
            'valueText' =>
                'In this sector value is made in the capital structure and the tax architecture as much as in operations. We engineer financing that survives a volatile rate environment, capture the cost-segregation and opportunity-zone benefits that materially change after-tax returns, and bring the R&D credit to the design-build and building-products firms that rarely realize they qualify, then prepare the platform for the capital event while the cycle still rewards quality assets.',
            'workMostLabel' => 'Where we work most',
            'workItems' => [
                [
                    'class' => 'industry-card__work-card--wide',
                    'text' =>
                        'Capital Raising for project finance, recapitalization, and growth across operating and real-estate platforms',
                ],
                [
                    'class' => 'industry-card__work-card--wide',
                    'text' =>
                        'Sell-Side and Buy-Side M&A for construction, building-products, and real-estate-services platforms',
                ],
                [
                    'class' => 'industry-card__work-card--third',
                    'text' =>
                        'Tax Advisory including cost-segregation coordination, qualified opportunity zone strategy, and entity structuring',
                ],
                [
                    'class' => 'industry-card__work-card--third',
                    'text' =>
                        'R&D Tax Credit for engineering, design-build, and building-products manufacturers performing qualified research',
                ],
                [
                    'class' => 'industry-card__work-card--third',
                    'text' => 'Strategic Advisory on portfolio architecture, capital structure, and succession',
                ],
            ],
            'representativeTitle' => 'A representative engagement.',
            'representativeText' =>
                'A design-build contractor engages for an R&D credit study and cost-segregation coordination, adds OccamsOS for project-level financial discipline institutional capital expects, and later raises recapitalization financing structured to weather the rate cycle rather than bet against it.',
            'designedForText' =>
                'Founder-owned construction and building-products businesses, real-estate investment and development platforms, specialty-trade operators, and multi-generational real-estate families.',
            'caseStudy' => [
                'eyebrow' => 'Featured outcome',
                'value' => 'QOZ',
                'description' =>
                    'Tax architecture, project-level discipline, and recapitalization financing built for the current rate cycle.',
                'ctaText' => 'Read the case',
                'ctaLink' => '#',
                'image' => asset('assets/images/2026/real-estate.webp'),
                'imageAlt' => 'Real estate construction and building products case study',
            ],
        ];

    @endphp

    <x-capabilities.banner-updated class="who-we-serve-banner" eyebrow="INDUSTRIES"
        headline="Real Estate, Construction & Building Products"
        description="Capital structure, tax architecture, and transaction preparation for real-estate and construction operators."
        backgroundImage="{{ asset('assets/images/2026/capabilities-banner.webp') }}" />

    <x-industry.industries-card :section-number="$industryCard['sectionNumber']" :section-total="$industryCard['sectionTotal']" :section-label="$industryCard['sectionLabel']" :headline="$industryCard['headline']" :subtitle="$industryCard['subtitle']"
        :intro-paragraphs="$industryCard['introParagraphs']" :value-heading="$industryCard['valueHeading']" :value-text="$industryCard['valueText']" :work-most-label="$industryCard['workMostLabel']" :work-items="$industryCard['workItems']" :representative-title="$industryCard['representativeTitle']"
        :representative-text="$industryCard['representativeText']" :designed-for-text="$industryCard['designedForText']" :case-study="$industryCard['caseStudy']" />


    <div class="spacing"></div>
    <section id="related-capabilities">
        <x-capabilities.related-capabilities />
    </section>


    <div class="spacing"></div>
@stop

@push('bottom_script')
@endpush
