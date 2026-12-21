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
            'sectionNumber' => '05',
            'sectionTotal' => '09',
            'sectionLabel' => 'Industries',
            'headline' => 'Professional & Business Services',
            'subtitle' => 'Where the firm meets its own kind of client.',
            'introParagraphs' => [
                'Law firms, accounting firms, consulting practices, marketing and creative agencies, recruiting and staffing firms, engineering and architecture practices, and the dozens of B2B services categories where the asset is the people. We work with these firms because we understand them, Occams Advisory is one. The questions our professional-services clients face are the questions we have faced ourselves: partner-equity architecture, succession planning, practice-area expansion, lateral integration, geographic growth, the build-or-buy question, and ultimately whether to sell to a consolidator or continue as an independent.',
            ],
            'valueHeading' => 'Where the value is created',
            'valueText' =>
                'A professional-services firm’s value is its people and its recurring relationships, both notoriously hard to transfer in a sale. The work is to institutionalize what currently lives in a few partners’ heads: the compensation and equity architecture that retains talent, the operating discipline that makes the firm less dependent on any one rainmaker, and the succession plan that lets value transfer at all. We do this work as a firm that has solved it for itself.',
            'workMostLabel' => 'Where we work most',
            'workItems' => [
                [
                    'class' => 'industry-card__work-card--wide',
                    'text' => 'Strategic Advisory on partner architecture, succession, and practice expansion',
                ],
                [
                    'class' => 'industry-card__work-card--wide',
                    'text' =>
                        'Sell-Side M&A for founder-owned firms transitioning to consolidators or strategic buyers',
                ],
                [
                    'class' => 'industry-card__work-card--third',
                    'text' =>
                        'OccamsOS for the operating cadence, board discipline, and capital-readiness preparation that grows a firm toward institutional standard',
                ],
                [
                    'class' => 'industry-card__work-card--third',
                    'text' => 'Tax Advisory including partner-personal coordination and pre-transaction restructuring',
                ],
                [
                    'class' => 'industry-card__work-card--third',
                    'text' =>
                        'Human Capital Advisory for compensation architecture, equity-plan design, and the retention work that defines a services firm',
                ],
            ],
            'representativeTitle' => 'A representative engagement.',
            'representativeText' =>
                'A partner-led agency engages for succession and partner-equity design, installs OccamsOS operating discipline to reduce founder dependence, and three years later transitions to a strategic consolidator at a valuation that reflects a transferable business rather than a personality.',
            'designedForText' =>
                'Founder-owned and partner-led professional services firms in the $5M–$100M revenue range across legal, accounting, consulting, creative, recruiting, engineering, and architecture.',
            'caseStudy' => [
                'eyebrow' => 'Featured outcome',
                'value' => '3 yrs',
                'description' =>
                    'Partner equity, succession, and operating discipline built into a transferable services business.',
                'ctaText' => 'Read the case',
                'ctaLink' => '#',
                'image' => asset('assets/images/2026/professional-business.webp'),
                'imageAlt' => 'Professional and business services case study',
            ],
        ];

    @endphp

    <x-capabilities.banner-updated class="who-we-serve-banner" eyebrow="INDUSTRIES" headline="Professional & Business Services"
        description="Succession, partner architecture, M&A, and operating discipline for people-led firms."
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
