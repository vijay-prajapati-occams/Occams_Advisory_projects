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
            'sectionNumber' => '09',
            'sectionTotal' => '09',
            'sectionLabel' => 'Industries',
            'headline' => 'Family Offices, Holding Companies & Multi-Entity Operators',
            'subtitle' => 'The cross-cutting category, defined by structure rather than by sector.',
            'introParagraphs' => [
                'Family offices, single- and multi-family. Privately held holding companies operating multiple businesses across uncorrelated sectors. Multi-entity operating platforms whose corporate structure has accumulated over decades and now requires deliberate management. Post-exit founders who are now stewards of capital rather than operators of a single business. We work with all of them.',
                'This category is distinct because the questions are different. The unit of analysis is not a single P&L; it is a portfolio. The strategic question is not how to grow this business but how to allocate capital across these businesses. The exit question is not when to sell but when to sell which one. The succession question is generational rather than executive. We bring the full firm: Strategy & Advisory for allocation and governance, Capital Markets for the transactions, Tax for the structuring, Applied Intelligence for portfolio-level visibility, and Bitcoin Capital for the allocators who have moved past gold into the next monetary century.',
            ],
            'valueHeading' => 'Where the value is created',
            'valueText' =>
                'For the multi-entity operator, value is created at the portfolio level, in how capital is allocated across businesses, how the structure is organized for tax and succession, and how reserve capital is held to endure across generations. We bring the full firm to that altitude: strategy for allocation and governance, capital markets for the transactions, tax for the structuring, applied intelligence for portfolio visibility, and Bitcoin-native capital for the allocator thinking in decades rather than quarters.',
            'workMostLabel' => 'Where we work most',
            'workItems' => [
                [
                    'class' => 'industry-card__work-card--wide',
                    'text' =>
                        'OccamsOS at Enterprise as the foundation, family-office and portfolio operations, wealth and estate architecture, succession and governance',
                ],
                [
                    'class' => 'industry-card__work-card--wide',
                    'text' => 'Strategic Advisory on portfolio architecture and capital allocation',
                ],
                [
                    'class' => 'industry-card__work-card--third',
                    'text' => 'Sell-Side and Buy-Side M&A across portfolio companies',
                ],
                [
                    'class' => 'industry-card__work-card--third',
                    'text' => 'Tax Advisory including holding-company structures, F-reorganizations, and QSBS planning',
                ],
                [
                    'class' => 'industry-card__work-card--third',
                    'text' =>
                        'Bitcoin-Native Capital through Occams 21M, treasury policy, custody architecture, and board literacy',
                ],
            ],
            'representativeTitle' => 'A representative engagement.',
            'representativeText' =>
                'A post-exit founder turned family-office principal engages OccamsOS at Enterprise for portfolio operations and governance, runs sell-side and buy-side transactions across holdings through Capital Markets, structures the holding company for succession through Tax Advisory, and adopts a disciplined Bitcoin reserve policy through Occams 21M, one firm, one portfolio view, one generational horizon.',
            'designedForText' =>
                'Single- and multi-family offices, privately held holding companies and multi-entity operators, post-exit founders managing significant capital, and institutional fiduciaries with operating-business components.',
            'caseStudy' => [
                'eyebrow' => 'Featured outcome',
                'value' => '1 view',
                'description' =>
                    'Portfolio operations, transactions, succession structure, and reserve policy aligned to one generational horizon.',
                'ctaText' => 'Read the case',
                'ctaLink' => '#',
                'image' => asset('assets/images/2026/family-offices.webp'),
                'imageAlt' => 'Family offices holding companies and multi-entity operators case study',
            ],
        ];

    @endphp

    <x-capabilities.banner-updated class="who-we-serve-banner" eyebrow="INDUSTRIES"
        headline="Family Offices, Holding Companies & Multi-Entity Operators"
        description="Portfolio governance, allocation, structuring, transactions, and reserve policy for multi-entity operators."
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
