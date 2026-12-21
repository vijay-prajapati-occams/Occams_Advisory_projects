@extends('layouts.new-layout')

@section('title', 'Strategy & Advisory')

@section('meta_description', '')

@section('meta_keywords', '')

@section('content')
    @php

        $strategyAdvisoryStackItems = [
            [
                'index' => '1.',
                'sectionId' => 'strategic-advisory',
                'title' => 'Strategic Advisory & Board Counsel',
                'lead' =>
                    'We are retained for judgment, not hours. Our advisory practice serves founders, boards, and management teams facing decisions without textbook answers: pricing architecture, capital structure, organizational design, succession planning, market entry, and whether to sell or hold. We bring the analytical rigor of strategy consulting and the practical honesty of operators who have built and exited businesses, measuring our work by outcomes rather than time spent.',
                'description' =>
                    'Each engagement is led by a senior advisor with operating experience in the client\'s stage and sector, supported by analysts who handle the diligence, modeling, and market work behind every recommendation. We sit in board meetings when invited, prepare materials when needed, and speak plainly when the situation requires it. Standard cadence includes monthly working sessions, weekly checkpoints, and on-demand availability for calls that cannot wait. Within OccamsOS, Strategy & Advisory scales across advisor seniority, engagement cadence, and scope: from single-question diagnostics at Start to multi-year strategic architecture at Enterprise.',
                'designedFor' =>
                    'Founders and CEOs of $50M–$200M revenue businesses. Monthly retainer. Typical commitment 12 months.',
                'image' => asset(
                    '/assets/images/2026/strategy-and-advisory/stategy-4.webp',
                ),
                'tabletImage' => asset(
                    '/assets/images/2026/strategy-and-advisory/stategy-4-tab.webp',
                ),
                'imageAlt' => 'Strategic Advisory & Board Counsel',
            ],
            [
                'index' => '2.',
                'sectionId' => 'fractional-cfo',
                'title' => 'Fractional CFO Services',
                'lead' =>
                    'Executive-grade finance leadership on a part-time mandate. Cash management and thirteen-week forecasting.',
                'description' =>
                    'Monthly close discipline. KPI architecture. Board-package preparation. Lender and investor communications. Audit readiness. Financial model maintenance. Sized to the business: Two to four days per month early-stage, near full-time for those preparing to raise or transact.',
                'designedFor' =>
                    'Businesses between $10M and $50M approaching their first institutional round, audit, acquisition, or sale. Monthly retainer scaled to mandate. Three-month minimum.',
                'image' => asset(
                    '/assets/images/2026/strategy-and-advisory/stategy-1.webp',
                ),
                'tabletImage' => asset(
                    '/assets/images/2026/strategy-and-advisory/stategy-1-tab.webp',
                ),
                'imageAlt' => 'Fractional CFO Services',
            ],
            [
                'index' => '3.',
                'sectionId' => 'decision-science',
                'title' => 'Decision Science & Scenario Planning',
                'lead' =>
                    'Quantitative support for capital allocation, pricing, and strategic decisions : models, simulations, stress-tested assumptions, and trade-offs in language a board can act on.',
                'description' =>
                    '<ul class="cap-card-stack__bullets"><li>Pricing analysis</li><li>Customer segmentation</li><li>Channel economics</li></ul>Capital structure scenarios. Monte Carlo simulation where uncertainty is the central feature. Models that nobody owns become models that nobody trusts. Ours are built to be used.',
                'designedFor' =>
                    'Management teams where the cost of being wrong is material. Project-based with optional ongoing support.',
                'image' => asset(
                    '/assets/images/2026/strategy-and-advisory/stategy-2.webp',
                ),
                'tabletImage' => asset(
                    '/assets/images/2026/strategy-and-advisory/stategy-2-tab.webp',
                ),
                'imageAlt' => 'Decision Science & Scenario Planning',
            ],
            [
                'index' => '4.',
                'sectionId' => 'revenue-augmentation',
                'title' => 'Revenue Augmentation',
                'lead' =>
                    'A revenue diagnostic across pricing, segmentation, channel design, sales-team structure, and compensation alignment.',
                'description' =>
                    'We identify where pricing has drifted, where discounting has become habit, and where the cost-to-serve is misaligned with the price being charged. The output is a forecasting cadence that turns revenue from a number reported after the fact into a number engineered before it.',
                'designedFor' =>
                    '$25M–$500M revenue businesses where the top line has plateaued, the pricing model has not been revisited in years, or the path from current revenue to next-stage scale is not yet engineered. Initial diagnostic plus optional implementation retainer.',
                'image' => asset(
                    '/assets/images/2026/strategy-and-advisory/stategy-5.webp',
                ),
                'tabletImage' => asset(
                    '/assets/images/2026/strategy-and-advisory/stategy-5-tab.webp',
                ),
                'imageAlt' => 'Revenue Augmentation',
            ],
            [
                'index' => '5.',
                'sectionId' => 'founder-coaching',
                'title' =>
                    'Founder Coaching, Family Office Counsel & Succession Planning',
                'lead' =>
                    'Succession architecture : equity structures, voting trusts, governance frameworks, and the conversations about role and authority that determine whether a family business survives the founder.',
                'description' =>
                    'For later-stage families: family office formation, governance, next-generation education, and coordination across legal, tax, and investment professionals already in place. We do not manage money. We do not draft trusts.',
                'designedFor' =>
                    'Founders preparing for transition, families managing inherited operating businesses, and family offices in formation. Retainer-based, typically multi-year.',
                'image' => asset(
                    '/assets/images/2026/strategy-and-advisory/stategy-3.webp',
                ),
                'tabletImage' => asset(
                    '/assets/images/2026/strategy-and-advisory/stategy-3-tab.webp',
                ),
                'imageAlt' =>
                    'Founder Coaching, Family Office Counsel & Succession Planning',
            ],
        ];

        $subnavItems = [
            [
                'label' => 'Strategic Advisory',
                'targetId' => 'strategic-advisory',
            ],
            ['label' => 'Fractional CFO', 'targetId' => 'fractional-cfo'],
            ['label' => 'Decision Science', 'targetId' => 'decision-science'],
            [
                'label' => 'Revenue Augmentation',
                'targetId' => 'revenue-augmentation',
            ],
            ['label' => 'Founder Coaching', 'targetId' => 'founder-coaching'],
            ['label' => 'Operating Partnership', 'targetId' => 'occams-ontap'],
            [
                'label' => 'Related Capabilities',
                'targetId' => 'related-capabilities',
            ],
            ['label' => 'Awards', 'targetId' => 'awards-cards'],
        ];

        $highRiskPaymentsDescription = [
            'Opportunity: An integrated behavioral health and urgent care platform sought capital and operational expertise to scale during a key transition period and prepare for long-term growth.',
        ]

    @endphp

    <x-capabilities.banner-updated
        headline="Strategy & Advisory"
        subheadline="The thinking partner before the work begins."
        description="Strategic counsel for founders, boards, and management teams maneuvering growth, capital allocation, operational complexity, succession, and transition. Senior-led advisory grounded in operator experience, financial rigor, and execution discipline."
        backgroundImage="{{ asset('assets/images/2026/capabilities-banner.webp') }}"
    />

    <div class="spacing"></div>

    {{-- <x-capabilities.subnav :items="$subnavItems" /> --}}

    <x-capabilities.capabilities-card-stack :items="$strategyAdvisoryStackItems" />

    <div class="spacing"></div>


    <section class="typical-engagement-runs">
        <x-global.content-image-block
        eyebrowText="CASE STUDY"
            sectionTitle="Behavioral Health Platform Growth Investment"
            supportingTitle="Capabilities - Strategy & Advisory"
            :sectionDescs="$highRiskPaymentsDescription"
            :imgPath="asset('assets/images/2026/payments-and-financial-technology/behavioral-health-platform-growth-investment.webp')"
            imgAlt="Typical Engagement"
            imagePosition="left"
            readMoreUrl="https://occamsadvisory.com/case-studies/behavioral-health-platform-growth-investment"
            viewAllUrl="{{ url('case-studies') }}"
            contentBackgroundColor="#FFE8DC"
            dividerColor="#F3A889"
        />
    </section>
    <div class="spacing"></div>

    <section id="related-capabilities">
        <x-capabilities.related-capabilities />
    </section>

    <div class="spacing"></div>

    <section id="awards-cards">
        <x-home.awards-cards-slider />
    </section>
    <div class="spacing"></div>

@stop

@push('bottom_script')
@endpush
