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
            'sectionNumber' => '04',
            'sectionTotal' => '09',
            'sectionLabel' => 'Industries',
            'headline' => 'Healthcare & Life Sciences',
            'subtitle' => 'Where compliance, capital, and clinical reality intersect daily.',
            'introParagraphs' => [
                'We work where the business of healthcare, not the practice of medicine, is where margin is found and lost: outpatient and ambulatory practices, behavioral and mental-health platforms, specialty pharmacy, DSO and MSO platforms, health-tech and telehealth software, medical-device manufacturers, CROs and clinical-research adjacencies, and the consolidators rolling up specialty practices.',
                'Our healthcare work is shaped by direct experience with regulated and clinical environments, including ongoing strategic and operational work in psychiatry, behavioral health, and clinical research. We understand the reimbursement environment, the HIPAA architecture, the credentialing economics, and the way practice-management workflows actually operate in the field. We are not a healthcare-only firm; we are a middle-market firm that has built genuine pattern recognition in the sector.',
            ],
            'valueHeading' => 'Where the value is created',
            'valueText' =>
                'In healthcare the value is in the structure as much as the EBITDA, the right entity and compliance architecture, a clean payor and credentialing posture, and a management layer that survives diligence. We build that structure for founders who intend to sell into the consolidation wave, and we run the buy-side machine for the platforms doing the consolidating, so both sides of the same trend are served by a firm that understands the regulated reality.',
            'workMostLabel' => 'Where we work most',
            'workItems' => [
                [
                    'class' => 'industry-card__work-card--wide',
                    'text' =>
                        'Capital Raising for healthcare platforms, MSO/DSO consolidators, and specialty practices',
                ],
                [
                    'class' => 'industry-card__work-card--wide',
                    'text' => 'Sell-Side M&A for founder-owned practices preparing for sale to consolidators',
                ],
                [
                    'class' => 'industry-card__work-card--third',
                    'text' =>
                        'Buy-Side M&A for sponsor-backed and physician-led platforms running acquisition strategies',
                ],
                [
                    'class' => 'industry-card__work-card--third',
                    'text' =>
                        'Custom AI Solutions for clinical-operations workflows where compliance and reasoning must be visible',
                ],
                [
                    'class' => 'industry-card__work-card--third',
                    'text' =>
                        'OccamsOS for the strategic cadence and operating discipline that scale practices and platforms',
                ],
            ],
            'representativeTitle' => 'A representative engagement.',
            'representativeText' =>
                'A founder-owned specialty practice engages OccamsOS to professionalize operations and compliance, then runs its sale to an MSO platform, while elsewhere the firm advises a physician-led platform buying practices just like it, each engagement informed by knowing exactly what the other side values.',
            'designedForText' =>
                'Founder-owned medical practices, MSO/DSO and behavioral-health platforms, specialty pharmacy, medical-device manufacturers, health-tech developers, and sponsor-backed healthcare consolidators.',
            'caseStudy' => [
                'eyebrow' => 'Featured outcome',
                'value' => 'MSO',
                'description' =>
                    'Operations, compliance, and transaction structure built for a specialty practice entering consolidation.',
                'ctaText' => 'Read the case',
                'ctaLink' => '#',
                'image' => asset('assets/images/2026/health-care.webp'),
                'imageAlt' => 'Healthcare and life sciences case study',
            ],
        ];

    @endphp

    <x-capabilities.banner-updated class="who-we-serve-banner" eyebrow="INDUSTRIES" headline="Healthcare & Life Sciences"
        description="Compliance, capital, operations, and transaction strategy for healthcare platforms."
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
