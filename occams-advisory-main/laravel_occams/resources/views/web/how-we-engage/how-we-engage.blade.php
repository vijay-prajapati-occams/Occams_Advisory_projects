@extends('layouts.new-layout')

@section('title', 'How We Engage')

@section('meta_description', '')

@section('meta_keywords', '')
<style>
    .linear-bg-primary {
        border-radius: 1.5rem;
        border: 1px solid #E8E8ED;
        background: radial-gradient(102.18% 96.64% at 100% 69.17%, #CDEFFF 0%, #FBFBFB 100%);
    }

    .linear-bg-secondary {
        border-radius: 1.5rem;
        border: 1px solid #E8E8ED;
        background: radial-gradient(107.28% 98.64% at 100% 26.02%, #FDC 0%, #FBFBFB 100%);
    }

    .who-we-serve-banner.cap-banner-updated {
        padding: 11rem 0 7rem;
    }

    .who-we-serve-sections {
        padding: 3rem 0 5rem;
    }

    #onetapsection,
    #custom-structure-section,
    #philosophy-section {
        scroll-margin-top: 11rem;
    }

    @media (max-width: 767.98px) {
        .who-we-serve-banner.cap-banner-updated {
            padding: 6rem 0 4.5rem;
        }

        .who-we-serve-sections {
            padding: 2rem 0 3.5rem;
        }

        #onetapsection,
        #custom-structure-section,
        #philosophy-section {
            scroll-margin-top: 7rem;
        }
    }

    .section-title {
        font-weight: 700;
        color: #0B1332;
        margin: 0;
    }

    /* THREE WAYS TO ENGAGE */

    /* Custom Structured Engagement */
    .custom-engagement-section {
        background: #FAFAFA;
        padding: 50px 0px;
    }

    .custom-card {
        padding: 40px;
        border-radius: 24px;
        border: 1px solid #E8E8ED;
    }

    .custom-card-desc {
        color: #6E7689;
        margin: 6px 0 18px 0;
    }

    .custom-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .custom-list li {
        position: relative;
        padding: 14px 0 14px 26px;
        color: #2F3A4F;
    }

    .custom-list-blue li {
        border-bottom: 1px solid #BAE8FC;
    }

    .custom-list-peach li {
        border-bottom: 1px solid #EDD6C0;
    }

    .custom-list li:last-child {
        border-bottom: 0;
    }

    .custom-list li::before {
        content: "✓";
        position: absolute;
        left: 0;
        top: 13px;
        color: #F36B32;
        font-weight: 700;
        transition: padding-left 0.32s ease;
    }

    .custom-arrow-list li::before {
        content: "→";
    }

    .custom-bottom-text {
        color: #0B1332;
        font-weight: 600;
    }

    /* Custom Structured Engagement */

    /* Built around continuity, accountability, and senior access. */


    .philosophy-label {
        color: #F36B32;
        margin-bottom: 12px;
    }

    .philosophy-text {
        color: #1B2332;
    }

    .philosophy-muted {
        color: #4F576B;
    }

    .philosophy-line {
        height: 2px;
        background: #F36B32;
        width: 100%;
        margin-bottom: 24px;
    }

    .philosophy-goal {
        color: #0B1332;
        font-weight: 500 !important;
    }

    .custom-structure-card-scopped:hover {
        box-shadow: -1px 9px 20px 2px rgba(243, 107, 33, 0.16);
        transform: scale(1.02);
    }

    .custom-structure-card-scopped ul li:hover {
        transform: scale(1.02);
        box-shadow: -5px 5px 15px 3px rgba(243, 107, 33, 0.16);
        border-radius: 10px;
    }

    .custom-structure-card-scopped ul li:hover::before {
        padding-left: 5px;
    }


    .custom-structure-card-scopped {
        transition: transform 0.32s ease, box-shadow 0.32s ease;
    }

    .custom-structure-card-scopped ul li {
        transition: transform 0.32s ease, box-shadow 0.32s ease;

    }

    .custom-structure-card-every-tier {
        transition: transform 0.32s ease, box-shadow 0.32s ease;
    }

    .custom-structure-card-every-tier:hover {
        box-shadow: -1px 9px 20px 2px rgba(45, 146, 204, 0.16);
        transform: scale(1.02);
    }

    .custom-structure-card-every-tier ul li:hover {
        transform: scale(1.02);
        box-shadow: 2px 4px 20px 10px rgba(45, 146, 204, 0.16);
        border-radius: 10px;
    }

    .custom-structure-card-every-tier ul li:hover::before {
        padding-left: 5px;
    }

    .custom-structure-card-every-tier ul li {
        transition: transform 0.32s ease, box-shadow 0.32s ease;
    }

    @media (max-width: 991px) {
        .philosophy-box {
            padding: 50px 32px;
        }

        .philosophy-title {
            font-size: 30px;
        }
    }

    @media (max-width: 575px) {
        .philosophy-box {
            padding: 38px 22px;
        }

        .philosophy-title {
            font-size: 26px;
        }

        .philosophy-text,
        .philosophy-muted,
        .philosophy-goal {
            font-size: 15px;
        }

        .cap-price-tiers__grid {

            row-gap: 0px !important;
        }

    }

    /* Built around continuity, accountability, and senior access. */
</style>
@push('top_css')
@endpush

@section('content')

    @php
        $engagementModels = [
            [
                'title' => 'Advisory Relationships',
                'subtitle' => 'Long-term strategic and operational continuity.',
                'description' =>
                    'Recurring senior-led relationships designed for businesses requiring consistent guidance, executive access, operating cadence, and institutional continuity across periods of growth, transition, or institutionalization, or leadership evolution.',
                'image' => asset('assets/images/2026/advisory-relationship.webp'),
                'imageAlt' => 'Advisory Relationships',
                'bodyClass' => 'engagement-card__body--blue',
                'isOpen' => false,
                'items' => [
                    'Monthly retainer',
                    'Dedicated relationship lead',
                    'Executive operating cadence',
                    'Long-term advisory continuity',
                ],
            ],
            [
                'title' => 'Transaction & Outcome Mandates',
                'subtitle' => 'Structured around execution and measurable outcomes.',
                'description' =>
                    'Mandates structured around capital events, transactions, institutional initiatives, strategic deployments, and specialized recovery or advisory work where scope, timing, and economics are directly connected to execution.',
                'image' => asset('assets/images/2026/transaction.webp'),
                'imageAlt' => 'Transaction and Outcome-Based Mandates',
                'bodyClass' => 'engagement-card__body--peach',
                'isOpen' => false,
                'items' => [
                    'Project-based pricing',
                    'Fixed-fee diagnostics',
                    'Success-fee structures where applicable',
                    'Dedicated execution teams',
                ],
            ],
            [
                'title' => 'Operating Partnership',
                'subtitle' => 'Structured operating partnership calibrated to scale.',
                'description' =>
                    'Our recurring operating partnership model is built for businesses requiring integrated access across strategy, finance, operations, compliance, digital infrastructure, and applied intelligence under a unified relationship structure.',
                'image' => asset('assets/images/2026/occams-ontap.webp'),
                'imageAlt' => 'Operating Partnership',
                'bodyClass' => 'engagement-card__body--blue',
                'isOpen' => false,
                'items' => [
                    'Tiered monthly retainer',
                    'Single relationship lead',
                    'Cross-capability coordination',
                    'Institutional reporting',
                ],
            ],
        ];

    @endphp

    <x-capabilities.banner-updated class="who-we-serve-banner" eyebrow="HOW WE ENGAGE" headline="How we engage."
        description="Occams works through recurring advisory relationships, event-driven mandates, and structured operating partnerships calibrated to the complexity, timing, and operating reality of the business."
        backgroundImage="{{ asset('assets/images/2026/capabilities-banner.webp') }}" />

    <div class="spacing"></div>

    <x-occams-os.enagegement-three-card :models="$engagementModels" />

    <div class="spacing"></div>

    <section id="occams-ontap">
        <x-capabilities.price-tiers eyebrow="OCCAMS ONTAP"
            heading='Six stages. <span class="is-highlight">One operating relationship. </span>'
            intro="OccamsOS meets a business where it is in its lifecycle and grows with it. We do not anchor the relationship to headcount or a revenue band; we calibrate to the operator's stage, the enterprise's complexity, and the weight of the decisions in front of them. Five of the six stages ladder in proportionate steps, each a deliberate increase in depth, seniority, and cadence. The sixth, Enterprise, is not a tier in the same sense; it is a bespoke engagement, scoped to the principal, the portfolio, and the horizon. Movement through the first five is the natural cadence of a multi-year relationship; arrival at Enterprise is a different kind of mandate.  " />
    </section>

    <div class="spacing"></div>

    <section id="custom-structure-section" class="custom-engagement-section">
        <div class="container">
            <h2 class="section-title heading-3 text-center mb-4">Custom Structured Engagement</h2>

            <div class="row g-4 justify-content-center align-items-stretch">
                <div class="col-lg-6 d-flex">
                    <div class="custom-card linear-bg-primary h-100 w-100 custom-structure-card-every-tier">
                        <h5 class="section-title heading-5">Every tier includes</h5>
                        <p class="custom-card-desc body-text">
                            Foundational across Foundations through Enterprise.
                        </p>

                        <ul class="custom-list custom-list-blue body-text">
                            <li>Dedicated relationship lead</li>
                            <li>Cross-capability coordination</li>
                            <li>Executive operating cadence and institutional reporting</li>
                            <li>Scaled operational infrastructure</li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-6 d-flex">
                    <div class="custom-card linear-bg-secondary h-100 w-100 custom-structure-card-scopped">
                        <h5 class="section-title heading-5">Scoped and priced separately</h5>
                        <p class="custom-card-desc body-text">
                            Event-driven mandates outside the OnTap subscription.
                        </p>

                        <ul class="custom-list custom-list-peach custom-arrow-list body-text">
                            <li class="">M & A advisory</li>
                            <li class="">Capital markets transactions</li>
                            <li class="">Specialty tax recovery and Bitcoin-native capital mandates</li>
                            <li class="">Custom AI deployments</li>
                        </ul>
                    </div>
                </div>

            </div>

            <h6 class="custom-bottom-text text-center mt-4 mb-0 headline-h5">
                All event-driven engagements carry their own engagement structure.
            </h6>
        </div>
    </section>

    <div class="spacing"></div>

    <section id="philosophy-section" class="philosophy-section">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-5">
                    <span class="philosophy-label eyebrow">ENGAGEMENT PHILOSOPHY</span>
                    <h2 class="section-title heading-3 mt-1">
                        Built around continuity, <br> accountability, and senior <br> access.
                    </h2>
                </div>

                <div class="col-lg-7">
                    <p class="philosophy-text body-large mb-3">
                        Every client engagement is structured around one principle: the relationship should simplify
                        complexity rather than add another layer to manage.
                    </p>

                    <p class="philosophy-muted body-text mb-4">
                        Clients work through a single relationship lead coordinating the capabilities, specialists, and
                        operating cadence required for the situation at hand.
                    </p>

                    <div class="philosophy-line"></div>

                    <p class="philosophy-goal body-large mb-0">
                        The goal is long-term operational leverage, not fragmented advisory work.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <div class="spacing"></div>
@stop
