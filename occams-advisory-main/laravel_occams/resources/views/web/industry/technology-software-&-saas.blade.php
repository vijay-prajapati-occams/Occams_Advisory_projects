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
            'sectionNumber' => '02',
            'sectionTotal' => '09',
            'sectionLabel' => 'Industries',
            'headline' => 'Technology, Software & SaaS',
            'subtitle' => 'Highest leverage in our practice. Most under-claimed credits in the country.',
            'introParagraphs' => [
                'Most software businesses we meet are leaving R&D tax credits on the table, sometimes meaningfully, because their accountants are not built to evaluate Section 41 against an engineering organization. We are. The four-part test maps cleanly to most software development work; the documentation discipline does not, and that is the gap we close.',
                'Beyond credits, technology businesses are where our Capital Markets, Applied Intelligence, and Strategic Advisory practices intersect most tightly. SaaS companies need different metrics than service companies, different financing structures than asset-heavy businesses, and different exit narratives than legacy software. We bring playbooks calibrated to ARR, NRR, gross margin, burn multiple, magic number, and the diagnostics modern software investors actually underwrite against.',
            ],
            'valueHeading' => 'Where the value is created',
            'valueText' =>
                'Software value is a function of the metrics a buyer or investor will underwrite, net revenue retention, gross margin, the efficiency of growth, and the credits and structure that protect the cash funding it. We make the R&D credit a recurring source of non-dilutive capital, build the board-grade metrics layer investors expect, and prepare the equity story long before a round or a sale, so the company is always raising or selling from a position of evidence rather than narrative.',
            'workMostLabel' => 'Where we work most',
            'workItems' => [
                [
                    'class' => 'industry-card__work-card--wide',
                    'text' =>
                        'R&D Tax Credit the highest-impact federal credit available to software businesses, supported by TaxVantage.ai',
                ],
                [
                    'class' => 'industry-card__work-card--wide',
                    'text' => 'Capital Raising across seed, growth, and growth-stage equity and venture debt',
                ],
                [
                    'class' => 'industry-card__work-card--third',
                    'text' =>
                        'Sell-Side M&A for founder-owned software businesses preparing for strategic or sponsor exits',
                ],
                [
                    'class' => 'industry-card__work-card--third',
                    'text' =>
                        'Custom AI Solutions for software businesses whose own workflows deserve embedded, governed intelligence',
                ],
                [
                    'class' => 'industry-card__work-card--third',
                    'text' =>
                        'OccamsOS for the metrics, board reporting, and audit readiness that software investors expect',
                ],
            ],
            'representativeTitle' => 'A representative engagement.',
            'representativeText' =>
                'A vertical-SaaS founder starts with an R&D credit engagement and TaxVantage.ai, adds OccamsOS for board reporting as a raise approaches, and engages Capital Markets for the growth round itself, one firm carrying the metrics story from the engineering organization all the way to the term sheet.',
            'designedForText' =>
                'Founder-led B2B and B2C software businesses, SaaS platforms in the $1M–$50M ARR range, vertical software operators, and sponsor-backed platforms running acquisition strategies.',
            'caseStudy' => [
                'eyebrow' => 'Featured outcome',
                'value' => 'Section 41',
                'description' =>
                    'R&D credits mapped against the engineering organization and documented as recurring non-dilutive capital.',
                'ctaText' => 'Read the case',
                'ctaLink' => '#',
                'image' => asset('assets/images/2026/technology.webp'),
                'imageAlt' => 'Technology software and SaaS case study',
            ],
        ];

    @endphp

    <x-capabilities.banner-updated class="who-we-serve-banner" eyebrow="INDUSTRIES" headline="Technology, Software & SaaS"
        description="R&D credits, capital strategy, AI solutions, and investor-grade metrics for software operators."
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
