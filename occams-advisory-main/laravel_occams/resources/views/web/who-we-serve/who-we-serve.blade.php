@extends('layouts.new-layout')

@section('title', 'Who we serve')

@section('meta_description', '')

@section('meta_keywords', '')

@push('top_css')
    <style>
        .who-we-serve-banner.cap-banner {
            padding: 11rem 0 7rem;
        }

        .who-we-serve-sections {
            padding: 3rem 0 5rem;
        }

        @media (max-width: 767.98px) {
            .who-we-serve-banner.cap-banner {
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
        $industrySections = [
            [
                'id' => 'manufacturing-industrial',
                'title' => 'Manufacturing & Industrial',
                'subtitle' => 'Operational discipline determines margin.',
                'description' =>
                    'Manufacturers today operate under pressure from working-capital cycles, customer concentration, tariff exposure, and succession complexity. By the time operational scale begins to demand institutional structure, many businesses are already reacting to pressure rather than building ahead of it, which is typically where Occams enters the picture.',
                'image' => asset('assets/images/2026/manufacturing.webp'),
                'imageAlt' => 'Manufacturing & Industrial',
                'reverse' => false,
            ],
            [
                'id' => 'technology-software-saas',
                'title' => 'Technology, Software & SaaS',
                'subtitle' => 'Growth is only valuable when it compounds efficiently.',
                'description' =>
                    'Software businesses require disciplined capital deployment, reporting maturity, and scalable infrastructure long before institutional capital arrives. The gap between product-market fit and operational maturity is where many growth-stage technology companies begin to fracture, and where Occams tends to become operationally relevant.',
                'image' => asset('assets/images/2026/technology.webp'),
                'imageAlt' => 'Technology, Software & SaaS',
                'reverse' => true,
            ],
            [
                'id' => 'ecommerce-dtc-digital-brands',
                'title' => 'E-commerce, Direct-to-Consumer & Digital Brands',
                'subtitle' => 'Modern commerce rewards operational resilience.',
                'description' =>
                    'Customer acquisition costs, retention pressure, payment complexity, and inventory economics have fundamentally reshaped digital commerce. The brands still compounding today are usually the ones that built operational durability behind customer growth, often the stage where Occams becomes part of the operating layer.',
                'image' => asset('assets/images/2026/e-commerce.webp'),
                'imageAlt' => 'E-commerce, Direct-to-Consumer & Digital Brands',
                'reverse' => false,
            ],
            [
                'id' => 'healthcare-life-sciences',
                'title' => 'Healthcare & Life Sciences',
                'subtitle' => 'Regulated industries leave little room for operational error.',
                'description' =>
                    'Healthcare businesses operate where compliance, reimbursement, operational efficiency, and clinical reality intersect daily. As healthcare operators scale, consolidate, or institutionalize, operational precision becomes less optional and significantly more consequential, which is where Occams is most frequently engaged.',
                'image' => asset('assets/images/2026/health-care.webp'),
                'imageAlt' => 'Healthcare & Life Sciences',
                'reverse' => true,
            ],
            [
                'id' => 'professional-business-services',
                'title' => 'Professional & Business Services',
                'subtitle' => 'Founder dependence eventually becomes operational risk.',
                'description' =>
                    'Many professional-services firms remain deeply tied to founder relationships, undocumented processes, and informal operating structures. The transition from founder-led practice to enduring institution is usually where operational complexity surfaces most aggressively, and where Occams enters the conversation.',
                'image' => asset('assets/images/2026/professional-business.webp'),
                'imageAlt' => 'Professional & Business Services',
                'reverse' => false,
            ],
            [
                'id' => 'financial-services-fintech-payments',
                'title' => 'Financial Services, Fintech & Payments',
                'subtitle' => 'Infrastructure and trust move together.',
                'description' =>
                    'Financial-services operators face growing pressure across compliance, payments infrastructure, operational resilience, capital structure, and regulatory scrutiny. The businesses that navigate complexity successfully are usually the ones that operationalize trust before regulation forces them to, an environment where Occams becomes strategically valuable.',
                'image' => asset('assets/images/2026/financial-service.webp'),
                'imageAlt' => 'Financial Services, Fintech & Payments',
                'reverse' => true,
            ],
            [
                'id' => 'consumer-brands-retail-hospitality',
                'title' => 'Consumer Brands, Retail & Hospitality',
                'subtitle' => 'Brand strength without operational rigor rarely scales.',
                'description' =>
                    'Consumer-facing businesses now operate inside structurally different labor, margin, real-estate, and customer-attention environments than a decade ago. The operators still compounding in this environment are typically the ones that built scalable infrastructure behind the customer experience, which is often where Occams becomes embedded operationally.',
                'image' => asset('assets/images/2026/consumer-brand.webp'),
                'imageAlt' => 'Consumer Brands, Retail & Hospitality',
                'reverse' => false,
            ],
            [
                'id' => 'real-estate-construction-building-products',
                'title' => 'Real Estate, Construction & Building Products',
                'subtitle' => 'Capital structure now shapes operational flexibility.',
                'description' =>
                    'Construction, development, and real-estate operators increasingly require institutional-grade financial discipline alongside operational expertise. As projects scale and capital environments tighten, operational flexibility often becomes a direct function of structural discipline, where Occams tends to become most relevant.',
                'image' => asset('assets/images/2026/real-estate.webp'),
                'imageAlt' => 'Real Estate, Construction & Building Products',
                'reverse' => true,
            ],
            [
                'id' => 'family-offices-holding-companies-multi-entity-operators',
                'title' => 'Family Offices, Holding Companies & Multi-Entity Operators',
                'subtitle' => 'Complexity compounds across structures.',
                'description' =>
                    'Multi-entity operators and family offices require coordinated oversight across governance, capital allocation, succession, operational visibility, and long-term stewardship. The challenge rarely sits inside a single business; it sits in coordinating complexity across the entire structure, which is where Occams is most often engaged.',
                'image' => asset('assets/images/2026/family-offices.webp'),
                'imageAlt' => 'Family Offices, Holding Companies & Multi-Entity Operators',
                'reverse' => false,
            ],
        ];
    @endphp

    <x-capabilities.banner class="who-we-serve-banner" eyebrow="Industries" headline="Who We Serve" subheadline=""
        backgroundImage="{{ asset('assets/images/2026/capabilities-banner.webp') }}">
        <p class="cap-banner__description body-large">
            Nine sectors. One integrated operating ecosystem.
        </p>
    </x-capabilities.banner>

    <div class="who-we-serve-sections">
        @foreach ($industrySections as $section)
            <x-who-we-serve.feature-section :id="$section['id']" :title="$section['title']" :subtitle="$section['subtitle']" :description="$section['description']"
                :image="$section['image']" :image-alt="$section['imageAlt']" :reverse="$section['reverse']" />
        @endforeach
    </div>

    {{-- Blog section --}}
    <x-web.deep-blog />

    <div class="spacing"></div>
@stop

@push('bottom_script')
@endpush
