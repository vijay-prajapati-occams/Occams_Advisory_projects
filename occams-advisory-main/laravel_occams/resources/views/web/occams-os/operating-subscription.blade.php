@extends('layouts.new-layout')

@section('title', 'Occams OS')

@section('meta_description', '')

@section('meta_keywords', '')

@section('content')
    @php
        $howWeWorkItems = [
            [
                // 'index' => '01',
                'sectionId' => 'strategy-advisory',
                'title' => 'Strategy & Advisory',
                'description' =>
                    'The thinking partner before the work begins. We are retained for judgment, not for hours. Our advisory practice serves founders, boards, and management teams confronting decisions that do not have textbook answers: pricing architecture, capital structure, organizational design, succession planning, market entry, the decision to sell or hold. We bring the analytical rigor of strategy consulting and the practical viewpoint of operators who have built and exited businesses. Each engagement is led by a senior advisor with operating experience in the client’s stage and sector, supported by analysts who run the diligence, the modeling, and the market work behind every recommendation. We sit in board meetings when invited, prepare the materials as needed, and express our research backed viewpoint candidly.',
                'imagePath' => '/assets/images/2026/strategy-and-advisory.webp',
                'imageAlt' => 'Strategy & Advisory',
            ],
            [
                // 'index' => '02',
                'sectionId' => 'foundation-operations',
                'title' => 'Foundation & Operations',
                'description' =>
                    'Built right the first time. This is the meticulous but usually ignored foundational work that determines whether a business is fundable, sellable, and durable. We build the operational chassis, entity, books, payroll, compliance, systems, that lets founders stop firefighting and start compounding. The work spans entity formation and governance, outsourced accounting and financial reporting, employer-of-record and human capital advisory, process and compliance engineering, and the systems architecture that turns a stack of subscriptions into a defined operating system.',
                'imagePath' =>
                    '/assets/images/2026/foundation-and-operations/fondation-1.webp',
                'imageAlt' => 'Foundation & Operations',
            ],
            [
                // 'index' => '03',
                'sectionId' => 'capital-readiness',
                'title' => 'Capital Readiness',
                'description' =>
                    'The window before the term sheet. Most middle-market transactions are won or lost well before they formally begin. The firms with the highest exit multiples are not the firms with the best banker, they are the firms whose operating chassis, financial reporting, customer-concentration, working-capital posture, and management presentation were ready when the buyer walked in the door. Capital Readiness inside Occams OS makes that preparation real. When the capital event materializes, the subscriber transitions cleanly into a formal mandate, priced under a separate engagement letter.',
                'imagePath' =>
                    '/assets/images/2026/capital-markets-investment-banking.webp',
                'imageAlt' => 'Capital Readiness',
            ],
            [
                // 'index' => '04',
                'sectionId' => 'tax-cadence',
                'title' => 'Tax Cadence',
                'description' =>
                    'Planning that compounds. Compliance that holds. Tax is one of the largest line items in any operating business and one of the most undermanaged. Tax Cadence inside Occams OS is the tax work that compounds with the client over years. It covers federal and state planning, multi-state compliance, R&D credit identification, entity-structure review, founder-personal tax coordination, and the calendar of recurring obligations that quietly accumulates in a multi-state, multi-entity business. The cadence is proactive rather than reactive.',
                'imagePath' =>
                    '/assets/images/2026/taxstrategy-and-specialty-credits/tax-stetargy-1.webp',
                'imageAlt' => 'Tax Cadence',
            ],
            [
                // 'index' => '05',
                'sectionId' => 'applied-intelligence',
                'title' => 'Applied Intelligence, Entitled Access',
                'description' =>
                    'AI bundled into the subscription. Not sold separately. Occams.ai is the firm’s applied-intelligence practice, a product family built on the contrarian premise that most AI initiatives fail not because the technology fails, but because organizations cannot explain it, audit it, or operationalize it. Each Occams.ai product has standalone subscription pricing and is available to non-OS clients. Inside Occams OS, you have access to tier-based access to specific Occams.ai products as part of the monthly subscription.',
                'imagePath' => '/assets/images/2026/applied-intelligence.webp',
                'imageAlt' => 'Applied Intelligence',
            ],
            [
                // 'index' => '06',
                'sectionId' => 'commercial-terms',
                'title' => 'Commercial Terms',
                'description' =>
                    'Monthly subscription. No traps. One point of accountability. Occams OS is billed monthly, with quarterly, semi-annual, and annual cadence options offering progressive prepayment discounts. We need 60-day mutual notice for stage changes and 30-day notice for termination after the first 90 days. The first 90 days are designed to demonstrate fit; if the engagement is not delivering against the agreed scope by Day 90, the relationship is dissolved without penalty. Every Occams OS engagement is anchored by one named relationship lead, a senior person whose job is to make sure the work the firm is doing for the client is the work the client actually needs.',
                'imagePath' => '/assets/images/2026/occams-ontap.webp',
                'imageAlt' => 'Commercial Terms',
            ],
        ];

        $operatingSubscriptionDescription = [
            'Occams OS is our subscription-based expertise product, the recurring engagement structure under which our integrated practices are delivered to operating businesses month after month. Occams OS answers how you engage us when you need the firm in your operating cadence over time rather than for a single transaction. One monthly fee. One named relationship lead. The full firm behind them. The OS contains the practices whose value compounds through continuous engagement, strategic counsel, financial and operational discipline, capital readiness, tax cadence, and access to the firm’s applied-intelligence platform. The practices whose value is episodic - capital markets mandates, statutory tax recovery, payments infrastructure, treasury programs, are delivered alongside the OS through the Pure-Play Services in Layer 02, at preferred rates.',
        ];
        $typicalengagement = [
            'A manufacturer enters at Build and graduates to Scale over four years.',
            'A $14M founder-owned manufacturer engages at the Build stage, frustrated that the month-end close takes three weeks and the bank keeps asking for numbers nobody can produce on time. In the first ninety days, the firm rebuilds the close to a five-day calendar, installs CFO-grade reporting, and entitles CFOInsights.ai so the founder sees cash and customer concentration in real time. Within a year, the business has crossed into Grow: multi-entity structure, weekly cadence, a Managing Director in the room, and an R&D credit identified and substantiated that the prior accountant never pursued. By year three, the founder is thinking about a sale; the relationship moves to Scale, where Capital Readiness work runs continuously, hardening the financials, de-risking customer concentration, and building the equity story, so that when the founder is ready, the business transitions cleanly into a Pure-Play sell-side mandate already prepared to command a premium. The same firm, the same relationship lead, four stages, no handoffs',
        ];

        $engagementModels = [
            [
                'title' => 'Advisory Relationships',
                'subtitle' => 'Long-term strategic and operational continuity.',
                'description' =>
                    'Recurring senior-led relationships designed for businesses requiring consistent guidance, executive access, operating cadence, and institutional continuity across periods of growth, transition, or institutionalization, or leadership evolution.',
                'image' => asset(
                    'assets/images/2026/advisory-relationship.webp',
                ),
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
                'subtitle' =>
                    'Structured around execution and measurable outcomes.',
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
                'subtitle' =>
                    'Structured operating partnership calibrated to scale.',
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

    <x-capabilities.banner-updated
        class="who-we-serve-banner"
        eyebrow="OCCAMS OS"
        headline="The Operating Subscription"
        subheadline="One subscription. The whole firm. One named lead. "
        description=""
        backgroundImage="{{ asset('assets/images/2026/capabilities-banner.webp') }}"
    />

    <div class="spacing"></div>

    <section class="the-occams-os-subscription">
        <x-global.content-image-block
            {{-- eyebrowText="THE OPERATING SUBSCRIPTION" --}}
            sectionTitle="Occams OS"
            :sectionDescs="$operatingSubscriptionDescription"
            :imgPath="asset(
                'assets/images/2026/occams-os/occams-os-card.webp',
            )"
            imgAlt="Occams OS"
            imagePosition="right"
            contentBackgroundColor="#FFE8DC"
            dividerColor="#F3A889"
        />
    </section>

    <div class="spacing"></div>

    {{-- Engagement section  --}}
    <x-occams-os.enagegement-three-card :models="$engagementModels" />

    <div class="spacing"></div>

    <section id="occams-ontap">
        <x-capabilities.price-tiers
            eyebrow="OCCAMS ONTAP"
            heading='Six stages. <span class="is-highlight">One operating relationship. </span>'
            intro="Occams OS meets a business where it is in its lifecycle and grows with it. We do not anchor the relationship to headcount or a revenue band; we calibrate to the operator's stage, the enterprise's complexity, and the weight of the decisions in front of them. Five of the six stages ladder in proportionate steps, each a deliberate increase in depth, seniority, and cadence. The sixth, Enterprise, is not a tier in the same sense; it is a bespoke engagement, scoped to the principal, the portfolio, and the horizon. Movement through the first five is the natural cadence of a multi-year relationship; arrival at Enterprise is a different kind of mandate.  "
        />
    </section>

    <div class="spacing"></div>


    <section
        class="mb-4"
        id="inside-the-subscription"
    >
        <x-global.text-only
            title="What’s inside the subscription "
            :descriptions="[
                'Five practice components are bundled into Occams OS and deepen as the business moves through its lifecycle. The names never change: Strategy & Advisory, Foundation & Operations, Capital Readiness, Tax Cadence, and Applied Intelligence. What changes is their depth, the seniority of the judgment in the room, and the cadence of engagement. That architecture is what lets a client enter while establishing and arrive at Stewarding over a multi-year relationship without ever changing firms, advisors, or engagement letters. ',
            ]"
            titleFont="heading-3"
            descFont="body-text"
        />

    </section>

    <x-how-we-work.how-we-work-card :items="$howWeWorkItems" />

    <div class="spacing"></div>

    <section class="typical-engagement-runs">
        <x-global.content-image-block
            sectionTitle="How a typical engagement runs "
            :sectionDescs="$typicalengagement"
            :imgPath="asset('/assets/images/2026/occams-os/occams-os-2.webp')"
            imgAlt="Typical Engagement"
            imagePosition="left"
            contentBackgroundColor="#DCF5FF"
            dividerColor="#8FCFEA"
        />
    </section>
    <div class="spacing"></div>

    <x-capabilities.related-capabilities />

    <div class="spacing"></div>





@stop

@push('bottom_script')
@endpush
