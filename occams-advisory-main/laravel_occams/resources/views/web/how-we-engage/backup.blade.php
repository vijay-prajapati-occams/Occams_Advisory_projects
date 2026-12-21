@extends('layouts.new-layout')

@section('title', '')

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

    .who-we-serve-banner.cap-banner {
        padding: 11rem 0 7rem;
    }

    .who-we-serve-sections {
        padding: 3rem 0 5rem;
    }

    #engagement-models-section,
    #onetapsection,
    #custom-structure-section,
    #philosophy-section {
        scroll-margin-top: 11rem;
    }

    @media (max-width: 767.98px) {
        .who-we-serve-banner.cap-banner {
            padding: 6rem 0 4.5rem;
        }

        .who-we-serve-sections {
            padding: 2rem 0 3.5rem;
        }

        #engagement-models-section,
        #onetapsection,
        #custom-structure-section,
        #philosophy-section {
            scroll-margin-top: 7rem;
        }
    }

    .section-kicker {
        display: block;
        font-weight: 700;
        color: #F36B32;
        margin: 0;
        letter-spacing: 0.14rem;
    }

    .section-title {
        font-weight: 700;
        color: #0B1332;
        margin: 0;
    }

    .section-desc {
        color: #4F576B;
        font-weight: 400;
        margin: 0;
        max-width: 530px;
        margin-left: auto;
    }

    .engage-card {
        padding: 50px;
        border-radius: 16px;
        transition: all 0.35s ease-in;
    }

    .engage-card:hover {
        transform: translateY(-8px);
    }

    .blue-card {
        background: #DCF5FF;
    }

    .peach-card {
        background: #FFE8DC;
    }

    .white-card {
        background: #FFF;
        border: 1px solid #D9DCE8;
    }

    .engage-card .heading-4 {
        color: #0B1332;
        font-weight: 700;
        margin: 0;
    }

    .engage-card .card-subtitle {
        color: #F36B32;
        margin: 0;
    }

    .engage-card p {
        color: #4F576B;
    }

    .card-line-blue {
        height: 1px;
        background: #97CEE4;
        margin: 0 0 15px;
    }

    .card-line-peach {
        height: 1px;
        background: #F5D9C7;
        margin: 0 0 15px;
    }

    .card-line-white {
        height: 1px;
        background: #E8E8ED;
        margin: 0 0 15px;
    }

    .card-caption-blue {
        color: #283A64;
    }

    .card-caption-peach {
        color: #8C5238;
    }

    .card-caption-white {
        color: #6E7689;
    }

    .engage-card ul {
        padding-left: 0;
        margin: 0;
        list-style: none;
    }

    .engage-card li {
        position: relative;
        color: #2F3A4F;
        margin-bottom: 5px;
        padding-left: 15px;
    }

    .engage-card li::before {
        content: "";
        position: absolute;
        left: 0;
        top: 9px;
        width: 5px;
        height: 5px;
        background: #F36B32;
        border-radius: 50%;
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
    .philosophy-section {
        background: linear-gradient(90deg, #FFF1E8 0%, #FAFAFA 100%);
        padding: 50px 0px;
    }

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
    }

    /* Built around continuity, accountability, and senior access. */
</style>
@push('top_css')
@endpush

@section('content')

    @php

        $priceTierItems = [
            [
                'tierNumber' => '01',
                'tierLabel' => 'TIER',
                'name' => 'Foundations',
                'priceLabel' => 'STARTING AT',
                'price' => '$3,500',
                'priceSuffix' => 'per month',
                'description' =>
                    'For early-stage operators and founder-led businesses establishing operational infrastructure, financial discipline, compliance foundations, and reporting cadence.',
                'ctaText' => 'Get Started',
                'ctaUrl' => '#',
            ],
            [
                'tierNumber' => '02',
                'tierLabel' => 'TIER',
                'name' => 'Builder',
                'priceLabel' => 'STARTING AT',
                'price' => '$6,000',
                'priceSuffix' => 'per month',
                'description' =>
                    'For scaling businesses professionalizing finance, operations, payroll, compliance, reporting, and growth infrastructure across expanding teams and jurisdictions.',
                'ctaText' => 'Get Started',
                'ctaUrl' => '#',
            ],
            [
                'tierNumber' => '03',
                'tierLabel' => 'TIER',
                'name' => 'Operator',
                'priceLabel' => 'STARTING AT',
                'price' => '$12,500',
                'priceSuffix' => 'per month',
                'description' =>
                    'For multi-entity and growth-stage businesses requiring institutional-grade finance operations, treasury oversight, governance coordination, and executive operating support.',
                'ctaText' => 'Get Started',
                'ctaUrl' => '#',
                'featured' => true,
            ],
            [
                'tierNumber' => '04',
                'tierLabel' => 'TIER',
                'name' => 'Scale',
                'priceLabel' => 'STARTING AT',
                'price' => '$22,500',
                'priceSuffix' => 'per month',
                'description' =>
                    'For businesses preparing for capital events, audits, recapitalizations, acquisitions, or operational transitions that require senior operating coordination and institutional reporting infrastructure.',
                'ctaText' => 'Get Started',
                'ctaUrl' => '#',
            ],
            [
                'tierNumber' => '05',
                'tierLabel' => 'TIER',
                'name' => 'Enterprise',
                'priceLabel' => 'CUSTOM ENGAGEMENT',
                'description' =>
                    'For holding companies, family offices, portfolio structures, and large multi-entity operators requiring integrated operational oversight, governance architecture, treasury coordination, and executive-level strategic support.',
                'ctaText' => 'Contact Us',
                'ctaUrl' => '#',
            ],
        ];
    @endphp

    <x-capabilities.banner class="who-we-serve-banner" eyebrow="" headline="How we engage." subheadline=""
        backgroundImage="{{ asset('assets/images/2026/capabilities-banner.webp') }}">
        <p class="cap-banner__description body-large">
            Occams works through recurring advisory relationships, event-driven mandates, and structured operating
            partnerships calibrated to the complexity, timing, and operating reality of the business.
        </p>
    </x-capabilities.banner>

    <div class="spacing"></div>

    <section id="engagement-models-section" class="container">
        <div class="row align-items-end gx-4 mb-5">
            <div class="col-lg-6">
                <span class="section-kicker body-text-5">ENGAGEMENT MODELS</span>
                <h2 class="section-title heading-3">THREE WAYS TO ENGAGE</h2>
            </div>

            <div class="col-lg-6">
                <p class="section-desc caption-2">
                    No single engagement model fits every client. Some relationships begin with a transaction. Others
                    evolve into long-term operating partnerships. The structure follows the work.
                </p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="engage-card blue-card h-100 d-flex flex-column justify-content-between">
                    <div>
                        <h4 class="heading-4">Advisory Relationships</h4>
                        <h5 class="body-text card-subtitle">Long-term strategic and operational continuity.</h5>
                        <p class="body-text mt-2">
                            Recurring senior-led relationships designed for businesses requiring consistent guidance,
                            executive
                            access, operating cadence, and institutional continuity across periods of growth, transition, or
                            institutionalization, or leadership evolution.
                        </p>
                    </div>

                    <div>
                        <div class="card-line-blue"></div>
                        <span class="card-caption-blue caption">ENGAGEMENT STRUCTURE</span>

                        <ul class="mt-3 body-small">
                            <li>Monthly retainer</li>
                            <li>Dedicated relationship lead</li>
                            <li>Executive operating cadence</li>
                            <li>Long-term advisory continuity</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="engage-card peach-card h-100 d-flex flex-column justify-content-between">
                    <div>
                        <h4 class="heading-4">Transaction & Outcome-Based Mandates</h4>
                        <h5 class="body-text card-subtitle">Structured around execution and measurable outcomes.</h5>
                        <p class="body-text mt-2">
                            Mandates structured around capital events, transactions, institutional initiatives, strategic
                            deployments, and specialized recovery or advisory work where scope, timing, and economics are
                            directly connected to execution.
                        </p>
                    </div>

                    <div>
                        <div class="card-line-peach"></div>
                        <span class="card-caption-peach caption">ENGAGEMENT STRUCTURE</span>

                        <ul class="mt-3 body-small">
                            <li>Project-based pricing</li>
                            <li>Fixed-fee diagnostics</li>
                            <li>Success-fee structures where applicable</li>
                            <li>Dedicated execution teams</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="engage-card white-card h-100 d-flex flex-column justify-content-between">
                    <div>
                        <h4 class="heading-4">Occams OnTap</h4>
                        <h5 class="body-text card-subtitle">Structured operating partnership calibrated to scale.</h5>
                        <p class="body-text mt-2">
                            Occams OnTap is our recurring operating partnership model for businesses requiring integrated
                            access
                            across strategy, finance, operations, compliance, digital infrastructure, and applied
                            intelligence
                            under a unified relationship structure.
                        </p>
                    </div>

                    <div>
                        <div class="card-line-white"></div>
                        <span class="card-caption-white caption">ENGAGEMENT STRUCTURE</span>

                        <ul class="mt-3 body-small">
                            <li>Tiered monthly retainer</li>
                            <li>Single relationship lead</li>
                            <li>Cross-capability coordination</li>
                            <li>Institutional reporting</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="spacing"></div>

    <section id="onetapsection">
        <x-capabilities.price-tiers eyebrow="OCCAMS ONTAP"
            heading='Five tiers. <span class="is-highlight">Calibrated to scale.</span>'
            intro="Each tier is calibrated to the operational complexity, reporting requirements, and institutional maturity of the business. Clients engage through a single relationship lead while drawing from the broader firm across capabilities as needed."
            :items="$priceTierItems" />
    </section>


    <section id="custom-structure-section" class="custom-engagement-section my-5">
        <div class="container">
            <h2 class="section-title heading-3 text-center mb-5">Custom Structured Engagement</h2>

            <div class="row g-4 justify-content-center align-items-stretch">
                <div class="col-lg-6 d-flex">
                    <div class="custom-card linear-bg-primary h-100 w-100">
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
                    <div class="custom-card linear-bg-secondary h-100 w-100">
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

            <h6 class="custom-bottom-text text-center mt-4 mb-0 headline-h6">
                All event-driven engagements carry their own engagement structure.
            </h6>
        </div>
    </section>

    <section id="philosophy-section" class="philosophy-section mt-5">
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

                    <p class="philosophy-muted body-large mb-4">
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

@push('bottom_script')
@endpush
