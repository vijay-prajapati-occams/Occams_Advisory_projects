@extends('layouts.new-layout')

@section('title', '')

@section('meta_description', '')

@section('meta_keywords', '')

@section('content')
    @php
        $bitcoinTreasuryStrategyImage = asset(
            'assets/images/2026/bitcoin-native-capital/bitcoin-treasury.webp',
        );
        $corporateCapitalAllocationImage = asset(
            'assets/images/2026/bitcoin-native-capital/corporate-cultur.webp',
        );
        $custodyMultiSigImage = asset(
            'assets/images/2026/bitcoin-native-capital/vendor-natural.webp',
        );
        $boardExecutiveLiteracyImage = asset(
            'assets/images/2026/bitcoin-native-capital/board-executive.webp',
        );
        $capitalStackEngineeringImage = asset(
            'assets/images/2026/bitcoin-native-capital/capital-stock-engineering.webp',
        );
        $selectiveCoinvestmentImage = asset(
            'assets/images/2026/bitcoin-native-capital/selective.webp',
        );

        $bitcoinCapitalStackItems = [
            [
                'index' => '1.',
                'title' => 'Bitcoin Treasury Strategy & Policy Design',
                'lead' =>
                    'The output is not a recommendation to allocate. It is the documented framework that makes a sound allocation decision possible : and the framework that protects the directors who make it.',
                'description' =>
                    'Thesis articulation and board education. Allocation framework and threshold design: initial position, maximum position, rebalancing triggers. Treasury policy drafting. Accounting treatment review under FASB’s updated fair-value standard. Custody architecture selection. Reporting and disclosure framework. Auditor and regulator coordination.',
                'designedFor' =>
                    'Public-company boards, private-company management teams, family offices, and qualified institutional treasuries.',
                'image' => $bitcoinTreasuryStrategyImage,
                'imageAlt' => 'Bitcoin Treasury Strategy and Policy Design',
            ],
            [
                'index' => '2.',
                'title' => 'Corporate Capital Allocation Frameworks',
                'lead' =>
                    'Bitcoin per share (BPS) maximization with rigorous attention to dilution, cost basis, and the reflexive dynamics of capital markets.',
                'description' =>
                    'BPS modeling and tracking infrastructure. Dilution discipline frameworks. Convertible structure analysis. Equity sequencing relative to Bitcoin price action. Treasury rebalancing policies. Shareholder communication architecture.',
                'designedFor' =>
                    'Public and private operating companies pursuing a Bitcoin treasury strategy.',
                'image' => $corporateCapitalAllocationImage,
                'imageAlt' => 'Corporate Capital Allocation Frameworks',
            ],
            [
                'index' => '3.',
                'title' => 'Custody, Multi-Sig & Operational Security Advisory',
                'lead' =>
                    'Vendor-neutral custody architecture and key-management design. The recommendation fits the client, not the referral.',
                'description' =>
                    'Custody architecture. Key-management policies. Multi-signature design. Cold-storage protocols. Geographic distribution. Succession protocol for signing authority. Periodic-review cadence. Working relationships with BitGo, Anchorage, Fidelity Digital Assets, Coinbase Custody, Casa, and others.',
                'designedFor' =>
                    'Corporate treasuries, family offices, and high-net-worth allocators holding $1M or more in Bitcoin.',
                'image' => $custodyMultiSigImage,
                'imageAlt' =>
                    'Custody, Multi-Sig and Operational Security Advisory',
            ],
            [
                'index' => '4.',
                'title' => 'Board & Executive Bitcoin Literacy Programs',
                'lead' =>
                    'Closed-door education delivered over three to six sessions : in person, virtually, or hybrid. Confidentiality is total.',
                'description' =>
                    'Monetary theory. Bitcoin’s technical foundations. The regulatory and accounting environment. Public-company Bitcoin treasury precedents. Operational and custody considerations. The board-fiduciary framework for evaluating an allocation.',
                'designedFor' =>
                    'Boards of directors, executive teams, family-office investment committees, and institutional fiduciaries.',
                'image' => $boardExecutiveLiteracyImage,
                'imageAlt' => 'Board and Executive Bitcoin Literacy Programs',
            ],
            [
                'index' => '5.',
                'title' => 'Capital Stack Engineering',
                'lead' =>
                    'The goal of the financing is not the minimum cost of capital. It is the maximum Bitcoin per share.',
                'description' =>
                    'Convertible note structures: callable, mandatory-convert, perpetual. At-the-market equity programs and the discipline of when to use them. PIPE structures and lock-up architecture. Senior debt with Bitcoin collateral considerations. Preferred equity preserving common-shareholder BPS accretion. Tokenized convertibles where jurisdiction allows.',
                'designedFor' =>
                    'Public, private, and SPAC-structured operating companies pursuing Bitcoin treasury strategies.',
                'image' => $capitalStackEngineeringImage,
                'imageAlt' => 'Capital Stack Engineering',
            ],
            [
                'index' => '6.',
                'title' => 'Selective Co-Investment & Allocation Partnerships',
                'lead' =>
                    'Not a fund. Not an open offer. A curated channel for the relationships we have built and the conviction we hold.',
                'description' =>
                    'Selective co-investments alongside clients and on the firm’s account across Bitcoin-native operating companies, treasury vehicles, and specialized credit structures. Allocation governed by qualification, suitability, and the regulatory framework appropriate to each opportunity.',
                'designedFor' =>
                    'Accredited and qualified investors, family offices, and institutional allocators. Subject to appropriate qualification and documentation. Not generally solicited.',
                'image' => $selectiveCoinvestmentImage,
                'imageAlt' =>
                    'Selective Co-Investment and Allocation Partnerships',
            ],
        ];

    @endphp

    <x-capabilities.banner-updated
        headline="Bitcoin-Native Capital"
        subheadline="Treasury architecture for Bitcoin-native balance sheets."
        description="Strategic advisory for businesses, family offices, and allocators building Bitcoin-native treasury and capital allocation frameworks. Focused on governance, custody architecture, capital structure, operational security, and long-term reserve strategy. This capability is intentionally separate from the"
        backgroundImage="{{ asset('assets/images/2026/capabilities-banner.webp') }}"
    />

    <div class="spacing"></div>

    <x-capabilities.capabilities-card-stack :items="$bitcoinCapitalStackItems" />

    <div class="spacing"></div>

    {{-- <x-capabilities.price-tiers
        eyebrow="OCCAMS ONTAP"
        heading='Five tiers. <span class="is-highlight">Calibrated to scale.</span>'
        intro="Each tier is calibrated to the operational complexity, reporting requirements, and institutional maturity of the business. Clients engage through a single relationship lead while drawing from the broader firm across capabilities as needed."
    />

    <div class="spacing"></div> --}}

    <x-capabilities.related-capabilities />

    <div class="spacing"></div>

    <x-home.awards-cards-slider />
    <div class="spacing"></div>
@stop

@push('bottom_script')
@endpush
