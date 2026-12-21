@extends('layouts.new-layout')

@section('title', 'Strategy & Advisory')

@section('meta_description', '')

@section('meta_keywords', '')

@section('content')
    @php
        $relevanceItems = [
            [
                'badge' => 'F',
                'title' => 'Founder-Led Operators',
                'meta' => '$25M - $100M revenue',
                'description' => 'Founder still in the seat, considering the next leg of growth or a strategic transition.',
            ],
            [
                'badge' => 'B',
                'title' => 'Board-Backed Mid-Market',
                'meta' => '$50M - $200M revenue',
                'description' => 'Sponsor-led or family-controlled businesses navigating leadership transitions or capital events.',
            ],
            [
                'badge' => 'C',
                'title' => 'Capital-Stage Scale-Ups',
                'meta' => '$10M - $50M revenue',
                'description' => 'Earlier stage with institutional capital, professionalizing finance and operating discipline.',
            ],
            [
                'badge' => 'L',
                'title' => 'Legacy & Family Offices',
                'meta' => 'Multi-generational holdings',
                'description' => 'Family-controlled enterprises, inherited operating businesses, and family offices in formation.',
            ],
        ];

        $priceTierItems = [
            [
                'tierNumber' => '01',
                'tierLabel' => 'TIER',
                'name' => 'Foundations',
                'priceLabel' => 'STARTING AT',
                'price' => '$3,500',
                'priceSuffix' => 'per month',
                'description' => 'For early-stage operators and founder-led businesses establishing operational infrastructure, financial discipline, compliance foundations, and reporting cadence.',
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
                'description' => 'For scaling businesses professionalizing finance, operations, payroll, compliance, reporting, and growth infrastructure across expanding teams and jurisdictions.',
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
                'description' => 'For multi-entity and growth-stage businesses requiring institutional-grade finance operations, treasury oversight, governance coordination, and executive operating support.',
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
                'description' => 'For businesses preparing for capital events, audits, recapitalizations, acquisitions, or operational transitions that require senior operating coordination and institutional reporting infrastructure.',
                'ctaText' => 'Get Started',
                'ctaUrl' => '#',
            ],
            [
                'tierNumber' => '05',
                'tierLabel' => 'TIER',
                'name' => 'Enterprise',
                'priceLabel' => 'CUSTOM ENGAGEMENT',
                'description' => 'For holding companies, family offices, portfolio structures, and large multi-entity operators requiring integrated operational oversight, governance architecture, treasury coordination, and executive-level strategic support.',
                'ctaText' => 'Contact Us',
                'ctaUrl' => '#',
            ],
        ];

    @endphp

    <x-capabilities.banner-updated headline="Strategy & Advisory" subheadline="The thinking partner before the work begins."
        description="Strategic counsel for founders, boards, and management teams maneuvering growth, capital allocation, operational complexity, succession, and transition. Senior-led advisory grounded in operator experience, financial rigor, and execution discipline."
        backgroundImage="{{ asset('assets/images/2026/capabilities-banner.webp') }}" />

    <x-capabilities.service-card title="Strategic Advisory & Board Counsel"
        lead="Senior advisory for founders and CEOs navigating capital events, leadership transitions, category expansion, and strategic crossroads."
        description="Monthly working sessions, weekly checkpoints, and on-demand availability. One senior advisor with operating experience in your stage and sector. The work covers the decisions that do not appear on any quarterly dashboard."
        designedFor="Founders and CEOs of $50M–$200M revenue businesses. Monthly retainer. Typical commitment 12 months."
        image="{{ asset('/assets/images/2026/stategy-4.webp') }}" theme="white" imagePosition="left" />

    <x-capabilities.service-card title=""
        lead="Executive-grade finance leadership on a part-time mandate. Cash management and thirteen-week forecasting."
        description="Monthly close discipline. KPI architecture. Board-package preparation. Lender and investor communications. Audit readiness. Financial model maintenance. Sized to the business: two to four days per month early-stage, near full-time for those preparing to raise or transact."
        designedFor="Businesses between $10M and $50M approaching their first institutional round, audit, acquisition, or sale. Monthly retainer scaled to mandate. Three-month minimum."
        image="{{ asset('/assets/images/2026/stategy-1.webp') }}" theme="orange" imagePosition="right" />

    <x-capabilities.service-card title="Decision Science & Scenario Planning"
        lead="Quantitative support for capital allocation, pricing, and strategic decisions — models, simulations, stress-tested assumptions, and trade-offs in language a board can act on."
        description="Pricing analysis. Customer segmentation. Channel economics. Capital structure scenarios. Monte Carlo simulation where uncertainty is the central feature. Models that nobody owns become models that nobody trusts. Ours are built to be used."
        designedFor="Management teams where the cost of being wrong is material. Project-based with optional ongoing support."
        image="{{ asset('/assets/images/2026/stategy-2.webp') }}" theme="white" imagePosition="left" />

    <x-capabilities.service-card title="Revenue Augmentation"
        lead="A revenue diagnostic across pricing, segmentation, channel design, sales-team structure, and compensation alignment."
        description="We identify where pricing has drifted, where discounting has become habit, and where the cost-to-serve is misaligned with the price being charged. The output is a forecasting cadence that turns revenue from a number reported after the fact into a number engineered before it."
        designedFor="$25M–$500M revenue businesses where the top line has plateaued, the pricing model has not been revisited in years, or the path from current revenue to next-stage scale is not yet engineered. Initial diagnostic plus optional implementation retainer."
        image="{{ asset('/assets/images/2026/stategy-5.webp') }}" theme="blue" imagePosition="right" />

    <x-capabilities.service-card title="Founder Coaching, Family Office Counsel & Succession Planning"
        lead="Succession architecture — equity structures, voting trusts, governance frameworks, and the conversations about role and authority that determine whether a family business survives the founder."
        description="For later-stage families: family office formation, governance, next-generation education, and coordination across legal, tax, and investment professionals already in place. We do not manage money. We do not draft trusts."
        designedFor="Founders preparing for transition, families managing inherited operating businesses, and family offices in formation. Retainer-based, typically multi-year."
        image="{{ asset('/assets/images/2026/stategy-3.webp') }}" theme="white" imagePosition="left" />

    {{-- <x-capabilities.designed-for-relevance
        heading="DESIGNED FOR RELEVANCE"
        intro="Lorem ipsum dolor sit amet, consectetur adipiscing elit. Our advisory practice is calibrated to specific business profiles. The right engagement starts with knowing whether the fit is real — these are the operators, founders, and leadership teams who benefit most from how we work."
        :items="$relevanceItems"
    /> --}}

    <x-capabilities.price-tiers
        eyebrow="OCCAMS ONTAP"
        heading='Five tiers. <span class="is-highlight">Calibrated to scale.</span>'
        intro="Each tier is calibrated to the operational complexity, reporting requirements, and institutional maturity of the business. Clients engage through a single relationship lead while drawing from the broader firm across capabilities as needed."
    />

    <x-capabilities.related-capabilities />

    {{-- awards card start --}}
    <x-home.awards-cards-slider />
    <div class="spacing"></div>
    {{-- awards card ends  --}}
@stop

@push('bottom_script')
@endpush
