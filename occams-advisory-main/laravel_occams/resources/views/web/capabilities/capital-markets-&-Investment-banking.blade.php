@extends('layouts.new-layout')

@section('title', 'Capital Markets & Investment Banking')

@section('meta_description', '')

@section('meta_keywords', '')

@section('content')
    @php
        $capitalRaisingImage = asset('assets/images/2026/capital-markets-and-investment-banking/capital-market-2.webp');
        $sellSideAdvisoryImage = asset('assets/images/2026/capital-markets-and-investment-banking/capital-market-1.webp');
        $buySideAdvisoryImage = asset('assets/images/2026/capital-markets-and-investment-banking/capital-market-5.webp');
        $exitReadinessImage = asset('assets/images/2026/capital-markets-and-investment-banking/capital-market-3.webp');
        $financialAdvisoryImage = asset('assets/images/2026/capital-markets-and-investment-banking/capital-market-4.webp');

        $capitalMarketsStackItems = [
            [
                'index' => '1.',
                'title' => 'Capital Raising : Debt, Equity & Hybrid Structures',
                'lead' => 'A financing plan built before we approach a single investor: structure, size, use of proceeds, timing, and investor archetype defined upfront.',
                'description' => 'Materials built. Investor list curated. Outreach run. Indications of interest managed. Term sheet structured. Documentation negotiated alongside counsel. Round closed. Coverage spans growth equity, family offices, private credit, mezzanine, senior debt, asset-based lending, royalty financing, and the full range of hybrid structures.',
                'designedFor' => 'Companies raising $10M–$500M across debt, equity, or hybrid structures. Retainer plus success fee structured to reward outcome over activity.',
                'image' => $capitalRaisingImage,
                'imageAlt' => 'Capital Raising : Debt, Equity & Hybrid Structures',
            ],
            [
                'index' => '2.',
                'title' => 'Sell-Side M&A Advisory',
                'lead' => 'The founder runs the business. We run the transaction.',
                'description' => 'Positioning and equity-story development. Confidential information memorandum and management presentation. Quality-of-earnings preparation. Buyer-universe construction across strategic, sponsor, and family-office buyers. Curated outreach. Indication-of-interest management. Management-meeting orchestration. LOI negotiation. Exclusivity and diligence management. Definitive-document negotiation alongside counsel. Post-signing through close.',
                'designedFor' => 'Founders of $5M–$200M revenue businesses considering a sale within the next six to thirty-six months. Monthly work fee plus success fee at close.',
                'image' => $sellSideAdvisoryImage,
                'imageAlt' => 'Sell-Side M&A Advisory',
            ],
            [
                'index' => '3.',
                'title' => 'Buy-Side M&A Advisory',
                'lead' => 'Acting as an extension of the corporate development function for platforms running multiple acquisitions, or transaction-by-transaction for individual deals.',
                'description' => 'Target-profile definition. Proprietary deal sourcing. Outreach. Diligence management across commercial, financial, legal, operational, and IT workstreams. Valuation and modeling. LOI structuring. Purchase-price-allocation analysis. Definitive-agreement negotiation. Financing coordination where applicable. 100-day post-close integration support.',
                'designedFor' => 'Sponsor-backed platforms, strategic acquirers, family offices with operating mandates, and management teams executing a defined acquisition. Retainer for ongoing mandates; project fee plus success fee for individual transactions.',
                'image' => $buySideAdvisoryImage,
                'imageAlt' => 'Buy-Side M&A Advisory',
            ],
            [
                'index' => '4.',
                'title' => 'Exit Readiness Assessment & Preparation',
                'lead' => 'A structured ninety-to-one-hundred-eighty-day engagement for founders twelve to thirty-six months from a contemplated sale.',
                'description' => 'Diagnostic output: market-based valuation range, value drivers, value detractors, quality-of-earnings preview, customer-concentration analysis with concrete mitigation strategies, contract review highlighting change-of-control risks, management-team assessment from a buyer’s perspective, working-capital analysis, and tax-structuring review. By the time the business goes to market, the work that buyers would have demanded in diligence and discounted in price has already been done.',
                'designedFor' => 'Founders of $5M–$200M revenue businesses planning a sale within twelve to thirty-six months, and sponsor-backed platforms preparing portfolio companies for exit. Fixed-fee diagnostic; phased preparation priced against scope.',
                'image' => $exitReadinessImage,
                'imageAlt' => 'Exit Readiness Assessment & Preparation',
            ],
            [
                'index' => '5.',
                'title' => 'Financial Advisory & Transaction Integration',
                'lead' => 'Transaction-adjacent support across positioning, deal-room construction, working-capital target setting, purchase-price adjustments, escrow and earn-out structuring, and post-close integration.',
                'description' => 'Pre-deal positioning. Deal-room construction. Working-capital target setting. Purchase-price-adjustment analysis. Escrow and earn-out structuring. Post-close integration across function consolidation, overlapping systems, employee and customer communications, and first-hundred-day KPI tracking.',
                'designedFor' => 'Buyers and sellers needing transaction-adjacent support, and management teams integrating completed acquisitions. Project-based or retainer.',
                'image' => $financialAdvisoryImage,
                'imageAlt' => 'Financial Advisory & Transaction Integration',
            ],
        ];

    @endphp

    <x-capabilities.banner-updated
        headline="Capital Markets & Investment Banking"
        subheadline="Where capital meets disciplined execution."
        description="Capital advisory and transaction execution for middle-market businesses across debt, equity, M&A, recapitalization, and exit preparation. Senior-led mandates built around preparation, positioning, diligence, and disciplined execution."
        backgroundImage="{{ asset('assets/images/2026/capabilities-banner.webp') }}"
    />

    <div class="spacing"></div>

    <x-capabilities.capabilities-card-stack :items="$capitalMarketsStackItems" />

    <div class="spacing"></div>
{{-- 
    <x-capabilities.price-tiers eyebrow="OCCAMS ONTAP"
        heading='Five tiers. <span class="is-highlight">Calibrated to scale.</span>'
        intro="Each tier is calibrated to the operational complexity, reporting requirements, and institutional maturity of the business. Clients engage through a single relationship lead while drawing from the broader firm across capabilities as needed."
 />

 <div class="spacing"></div> --}}

    <x-capabilities.related-capabilities />

    <div class="spacing"></div>

    {{-- awards card start --}}
    <x-home.awards-cards-slider />
    <div class="spacing"></div>
    {{-- awards card ends  --}}
@stop

@push('bottom_script')
@endpush
