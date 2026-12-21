@extends('layouts.new-layout')

@section('title', 'Capabilities Landing Page')

@section('meta_description', '')

@section('meta_keywords', '')

@section('content')
    @php
        $howWeWorkItems = [
            [
                'index' => '01',
                'sectionId' => 'first-conversation',
                'title' => 'The first conversation',
                'description' =>
                    'A half hour, no pitch deck, no sales pressure. The purpose is diagnosis: to understand the business, the stage, the situation, and the decision in front of the founder, and to determine honestly whether the firm is a fit. If it is not, we say so, and where appropriate point the founder to a firm whose specialization fits the work better than ours. The discipline of saying no is the only honest way to defend the standard of saying yes. This conversation costs nothing and obligates no one.',
                'imagePath' => '/assets/images/2026/how-we-wrok/the-first-conversation.webp',
                'imageAlt' => 'The first conversation',
            ],
            [
                'index' => '02',
                'sectionId' => 'diagnostic',
                'title' => 'The diagnostic',
                'description' =>
                    'We begin with a structured diagnostic before we scope a single deliverable. The diagnostic looks at the financial reality, the operating chassis, the capital structure, the tax posture, the readiness for a transaction, the payments stack, the marketing engine, or the AI opportunity, and frequently several at once, because the problems a founder presents are rarely as isolated as they first appear. The output is a written, honest assessment: where the business is strong, where it is exposed, where the leverage is, and what the work should be. It is the single most important step, and the one most firms skip in their hurry to begin billing.',
                'imagePath' => '/assets/images/2026/how-we-wrok/the-diagnostic.webp',
                'imageAlt' => 'The diagnostic',
            ],
            [
                'index' => '03',
                'sectionId' => 'scoping-engagement',
                'title' => 'Scoping the right engagement',
                'description' =>
                    'From the diagnostic comes a recommendation on structure, not just substance. Some problems are recurring and belong inside an OccamsOS subscription. Some are episodic and belong in a Pure-Play engagement priced to its outcome. Many founders need both. We scope the engagement to the work, never the reverse, and we put one named senior person in charge of making sure the work the firm does is the work the client actually needs.',
                'imagePath' => '/assets/images/2026/how-we-wrok/engagement.webp',
                'imageAlt' => 'Scoping the right engagement',
            ],
            [
                'index' => '04',
                'sectionId' => 'delivery',
                'title' => 'Delivery',
                'description' =>
                    'Work is delivered by senior people with operating experience in the client\'s stage and sector, supported by analysts who run the diligence, modeling, and execution behind every recommendation. Cadence is set to the engagement: quarterly working sessions for an early-stage subscriber, weekly for a scaling business, daily during the live phase of a transaction. The client always has one point of accountability, no matter how many practices touch the account.',
                'imagePath' => '/assets/images/2026/how-we-wrok/delivery.webp',
                'imageAlt' => 'Delivery',
            ],
            [
                'index' => '05',
                'sectionId' => 'compounding-relationship',
                'title' => 'The compounding relationship',
                'description' =>
                    'The work that matters in the businesses we serve is rarely transactional. It is preparation, judgment, and presence over years. A relationship that begins with a single R&D credit study, or a payments placement, or a Start-stage subscription, routinely matures into something far larger, the same firm preparing the business for sale six years later, running the transaction, and then stewarding the founder\'s capital afterward. That is the design. We staff and price for the long relationship, because the long relationship is the one that delivers the most value to both sides.',
                'imagePath' => '/assets/images/2026/how-we-wrok/relationship.webp',
                'imageAlt' => 'The compounding relationship',
            ],
        ];

    @endphp

    <x-capabilities.banner-updated class="who-we-serve-banner" eyebrow="EXPLORE OUR CAPABILITIES" headline="Capabilities"
        subheadline="Where every <br> discipline connects."
        description="From strategy and capital to tax, operations, payments, and intelligence. Every practice on this page works as part of one integrated firm, coordinated by one relationship lead, and measured by one standard."
        backgroundImage="{{ asset('assets/images/2026/capabilities-banner.webp') }}" />

    <div class="spacing"></div>


    {{-- Explore our capabilities --}}
    <x-global.we-support-card title="Explore Our capabilities" subtitle="Explore the Capabilities most relevant to you" :items="[
        [
            'url' => url('capabilities/strategy-&-advisory'),
            'iconImage' => asset('assets/images/2026/icons/strategy-capabilities.svg'),
            'title' => 'Strategy & Advisory',
            'description' => 'The thinking partner before the work begins.',
        ],
        [
            'url' => url('capabilities/foundation-&-operations'),
            'iconImage' => asset('assets/images/2026/icons/foundation-capabilities.svg'),
            'title' => 'Foundation & Operations',
            'description' => 'Institutional structure before complexity compounds.',
        ],
        [
            'url' => url('capabilities/capital-markets-&-investment-banking'),
            'iconImage' => asset('assets/images/2026/icons/capital-market-capabilities.svg'),
            'title' => 'Capital market and investment banking',
            'description' => 'Where capital meets disciplined execution.',
        ],
        [
            'url' => url('capabilities/taxstrategy-&-specialty-credits'),
            'iconImage' => asset('assets/images/2026/icons/tax-statragy-capabilities.svg'),
            'title' => 'Tax stratagy and specialty Credits',
            'description' => 'Specialty tax recovery, proactive planning, and audit-defensible documentation.',
        ],
        [
            'url' => url('capabilities/payments-&-financial-technology'),
            'iconImage' => asset('assets/images/2026/icons/payments-capabilities.svg'),
            'title' => 'Payments & Financial Technology',
            'description' => 'Payments that work the way commerce actually moves.',
        ],
        [
            'url' => url('capabilities/brand-digital-&-growth'),
            'iconImage' => asset('assets/images/2026/icons/brand-digital-capabilities.svg'),
            'title' => 'Brand digital and Growth',
            'description' => 'Digital infrastructure beyond performance marketing.',
        ],
        [
            'url' => url('capabilities/applied-intelligence'),
            'iconImage' => asset('assets/images/2026/icons/applied-intelligence-capabilities.svg'),
            'title' => 'Applied intelligence',
            'description' => 'Applied AI grounded in operational reality.',
        ],
        [
            'url' => url('capabilities/bitcoin-native-capital'),
            'iconImage' => asset('assets/images/2026/icons/bitcoin-native-capabilities.svg'),
            'title' => 'Bitcoin- native capital',
            'description' => 'Treasury architecture for Bitcoin-native balance sheets',
        ],
    ]" />

    <div class="spacing"></div>

    <x-home.cta-help-box />
    <div class="spacing"></div>




@stop

@push('bottom_script')
@endpush
