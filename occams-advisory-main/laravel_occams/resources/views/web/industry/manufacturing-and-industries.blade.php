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
            'sectionNumber' => '01',
            'sectionTotal' => '09',
            'sectionLabel' => 'Industries',
            'headline' => 'Manufacturing & Industrial Operators',
            'subtitle' => 'The most under-served operator in American business.',
            'introParagraphs' => [
                'Most middle-market manufacturers run on margins their distributors do not respect. Many qualify for tax credits their accountants do not pursue. Many are owned by founders within ten years of a sale who have not yet started preparing for it. We work with all of them, discrete and process manufacturers, contract manufacturers, OEMs, fabricators, food and beverage producers, industrial equipment, packaging, plastics, metals, and electronics assembly, across hundreds of specialty subsectors.',
                'The problems are remarkably consistent: customer concentration that suppresses valuation, working-capital cycles that swallow growth, capital structures designed for the business of five years ago, and an exit story that nobody has bothered to write. We address them in the order that moves enterprise value.',
            ],
            'valueHeading' => 'Where the value is created',
            'valueText' =>
                'For a manufacturer, enterprise value moves on three levers most owners underuse: capturing the R&D and specialty credits hiding inside process work, de-risking the customer concentration that caps the multiple, and tightening the working-capital cycle that quietly funds the competition’s growth instead of your own. We sequence the work to those levers, cash and credits first, then valuation drivers, then the exit narrative, so that every quarter of preparation compounds into a higher number when the business eventually trades.',
            'workMostLabel' => 'Where we work most',
            'workItems' => [
                [
                    'class' => 'industry-card__work-card--wide',
                    'text' =>
                        'R&D Tax Credit for the process improvement, materials science, and product development almost every manufacturer performs and almost none documents',
                ],
                [
                    'class' => 'industry-card__work-card--wide',
                    'text' =>
                        'Capital Raising for capacity expansion, equipment finance, acquisitions, and recapitalizations',
                ],
                [
                    'class' => 'industry-card__work-card--third',
                    'text' =>
                        'Exit Readiness Preparation for founders twelve to thirty-six months from a sale, where preparation moves the multiple',
                ],
                [
                    'class' => 'industry-card__work-card--third',
                    'text' =>
                        'R&D Tax Credit for the process improvement, materials science, & product development almost every manufacturer performs and almost none documents',
                ],
                [
                    'class' => 'industry-card__work-card--third',
                    'text' =>
                        'OccamsOS for the fractional-CFO, operations, and strategic-counsel cadence mid-market manufacturers need but cannot yet justify as full-time hires',
                ],
            ],
            'representativeTitle' => 'A representative engagement.',
            'representativeText' =>
                'A precision-components maker engages for an R&D credit study, discovers six figures of unclaimed credit, and stays for the operating discipline; 3 years later the same firm runs its sale to a strategic acquirer who pays up for the clean financials and book the firm spent those years building.',
            'designedForText' =>
                'Founder- and family-owned manufacturers in the $5M–$500M revenue range, sponsor-backed industrial platforms running roll-ups, and industrial businesses preparing for a capital event within thirty-six months.',
            'caseStudy' => [
                'eyebrow' => 'Featured outcome',
                'value' => '22%',
                'description' => 'Reduction in unplanned downtime for a mid-market industrial after MES integration.',
                'ctaText' => 'Read the case',
                'ctaLink' => '',
                'image' => asset('assets/images/2026/indus-manu.webp'),
                'imageAlt' => 'Manufacturing case study',
            ],
        ];

    @endphp

    <x-capabilities.banner-updated class="who-we-serve-banner" eyebrow="INDUSTRIES" headline="Manufacturing & Industrial"
        description="ERP modernization, tariff strategy and operations analytics for industrial operators."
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
