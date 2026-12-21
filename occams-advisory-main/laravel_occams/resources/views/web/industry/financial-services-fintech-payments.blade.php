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
            'sectionNumber' => '06',
            'sectionTotal' => '09',
            'sectionLabel' => 'Industries',
            'headline' => 'Financial Services, Fintech & Payments',
            'subtitle' => 'We work inside this industry, not adjacent to it.',
            'introParagraphs' => [
                'Through our Capital Markets practice, EquiPay, Occams Merchant Services, and Occams 21M, we are an active operator in financial services rather than an academic observer of it. That dual position shapes how we work with clients in the sector, we understand the regulatory architecture, the payment economics, the capital structures, and the operational realities because we live inside them.',
                'Our financial-services clients span fintech operators, payment processors and acquirers, ISOs and agents, specialty lenders, registered investment advisors, and family offices managing in-house investment functions. We bring transaction discipline, payments-native operating fluency, and a Bitcoin-native capital thesis few traditional advisors in the sector can credibly offer.',
            ],
            'valueHeading' => 'Where the value is created',
            'valueText' =>
                'Financial-services value turns on regulatory posture, unit economics, and the credibility of the growth story to a sophisticated buyer or investor who lives in the same world. Because we operate inside the sector, running payments, allocating capital, advising on transactions, we bring operating fluency most advisors fake. We harden the regulatory and operational story, then take it to capital markets that underwrite financial businesses for a living.',
            'workMostLabel' => 'Where we work most',
            'workItems' => [
                [
                    'class' => 'industry-card__work-card--wide',
                    'text' =>
                        'Capital Markets Mandates across capital raising, M&A, and strategic transactions',
                ],
                [
                    'class' => 'industry-card__work-card--wide',
                    'text' =>
                        'Financial Technology & Payments across merchant acquiring, gateway orchestration, KYC/KYB, and ISO channel partnerships',
                ],
                [
                    'class' => 'industry-card__work-card--third',
                    'text' =>
                        'Bitcoin-Native Capital through Occams 21M, for treasury and capital-stack work in the sector most fluent in the thesis',
                ],
                [
                    'class' => 'industry-card__work-card--third',
                    'text' =>
                        'Strategic Advisory on regulatory architecture, product expansion, and competitive positioning',
                ],
                [
                    'class' => 'industry-card__work-card--third',
                    'text' =>
                        'Custom AI Solutions for risk, compliance, and operational-intelligence workflows where governance is non-negotiable',
                ],
            ],
            'representativeTitle' => 'A representative engagement.',
            'representativeText' =>
                'A payments company engages EquiPay-adjacent operating expertise to clean up its risk and compliance posture, adds Bitcoin-Native Capital for a treasury thesis its peers cannot credibly run, and then engages Capital Markets for a growth raise pitched to investors who recognize the firm understands their world.',
            'designedForText' =>
                'Fintech operators, payments companies and ISOs, specialty lenders, RIAs, family offices, and other financial-services businesses in the middle market.',
            'caseStudy' => [
                'eyebrow' => 'Featured outcome',
                'value' => '21M',
                'description' => 'Payments-native risk posture, Bitcoin treasury thesis, and a capital-markets story investors understand.',
                'ctaText' => 'Read the case',
                'ctaLink' => '#',
                'image' => asset('assets/images/2026/financial-service.webp'),
                'imageAlt' => 'Financial services fintech and payments case study',
            ],
        ];

    @endphp

    <x-capabilities.banner-updated class="who-we-serve-banner"
        eyebrow="INDUSTRIES"
        headline="Financial Services, Fintech & Payments"
        description="Capital markets, payments, compliance, and Bitcoin-native strategy for financial operators."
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
