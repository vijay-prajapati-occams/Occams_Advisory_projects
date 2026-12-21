@extends('layouts.new-layout')

@section('title', 'How We Work')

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

    <x-capabilities.banner-updated class="who-we-serve-banner" eyebrow="" headline="How We Work"
        subheadline="The engagement arc. "
        description="At Occams, we do not start with a proposal. We start with a problem. What follows is the arc nearly every engagement travels, regardless of which practice leads it, deliberately the same shape across the firm, so a client can move between practices and from one stage to the next without ever feeling handed off. "
        backgroundImage="{{ asset('assets/images/2026/capabilities-banner.webp') }}" />

    <div class="spacing"></div>

    <x-how-we-work.how-we-work-card :items="$howWeWorkItems" />

    <div class="spacing"></div>

    <x-how-we-work.why-one-firm />

    <div class="spacing"></div>


    <x-how-we-work.what-integration-produces />

    <div class="spacing"></div>

    {{-- Industries we support --}}
    <x-global.we-support-card
        title="Industries we support"
        :items="[
            [
                'url' => url('industries/manufacturing-and-industries'),
                'iconImage' => asset('assets/images/2026/icons/manufacturing.svg'),
                'title' => 'Manufacturing & Industrial Operators',
                'description' => 'Capital, R&D credits, exit readiness',
            ],
            [
                'url' => url('industries/technology-software-&-saas'),
                'iconImage' => asset('assets/images/2026/icons/technology.svg'),
                'title' => 'Technology, Software & SaaS',
                'description' => 'R&D credits, capital raising, AI deployment',
            ],
            [
                'url' => url('industries/ecommerce-dtc-digital-brands'),
                'iconImage' => asset('assets/images/2026/icons/e-commerce.svg'),
                'title' => 'E-commerce, DTC & Digital Brands',
                'description' => 'Payments, digital growth, fractional CFO',
            ],
            [
                'url' => url('industries/healthcare-life-sciences'),
                'iconImage' => asset('assets/images/2026/icons/healthcare.svg'),
                'title' => 'Healthcare & Life Sciences',
                'description' => 'Capital, compliance, custom AI',
            ],
            [
                'url' => url('industries/professional-business-services'),
                'iconImage' => asset('assets/images/2026/icons/professional.svg'),
                'title' => 'Professional & Business Services',
                'description' => 'Strategy, M&A, succession',
            ],
            [
                'url' => url('industries/financial-services-fintech-payments'),
                'iconImage' => asset('assets/images/2026/icons/financial.svg'),
                'title' => 'Financial Services, Fintech & Payments',
                'description' => 'Capital markets, payments infrastructure',
            ],
            [
                'url' => url('industries/consumer-brands-retail-hospitality'),
                'iconImage' => asset('assets/images/2026/icons/consumer.svg'),
                'title' => 'Consumer Brands, Retail & Hospitality',
                'description' => 'Brand, digital, exit readiness',
            ],
            [
                'url' => url('industries/real-estate-construction-building-products'),
                'iconImage' => asset('assets/images/2026/icons/real-estate.svg'),
                'title' => 'Real Estate, Construction & Building Products',
                'description' => 'Strategy, M&A, succession',
            ],
            [
                'url' => url('industries/family-offices-holding-companies-multi-entity-operators'),
                'iconImage' => asset('assets/images/2026/icons/family-offices.svg'),
                'title' => 'Family Offices & Multi-Entity Operators',
                'description' => 'Strategy, succession, Bitcoin-native capital',
            ],
        ]"
    />


    <div class="spacing"></div>
    <x-how-we-work.faq-section />

    <div class="spacing"></div>

    {{-- <x-capabilities.subnav :items="$subnavItems" /> --}}




@stop

@push('bottom_script')
@endpush
