@extends('layouts.new-layout')

@section('title', 'Tax Strategy & Specialty Credits ')

@section('meta_description', '')

@section('meta_keywords', '')

@section('content')
    @php
        $researchDevelopmentTaxCreditImage = asset(
            'assets/images/2026/taxstrategy-and-specialty-credits/tax-stetargy-2.webp',
        );
        $ercResolutionDefenseImage = asset(
            'assets/images/2026/taxstrategy-and-specialty-credits/tax-stetargy-3.webp',
        );
        $federalStateTaxPlanningImage = asset(
            'assets/images/2026/taxstrategy-and-specialty-credits/tax-stetargy-4.webp',
        );
        $taxControversySupportImage = asset(
            'assets/images/2026/taxstrategy-and-specialty-credits/tax-stetargy-1.webp',
        );

        $taxStrategyStackItems = [
            [
                'index' => '1.',
                'title' => 'Research & Development (R&D) Tax Credit',
                'lead' =>
                    'Section 41 of the Internal Revenue Code rewards U.S. businesses for the cost of qualified research activity. Each engagement begins with a no-cost feasibility review.',
                'description' =>
                    'From there: technical narrative built, qualified expenditures identified (wages, supplies, contract research, computer leasing), time and cost allocated to qualifying activity, supporting documentation prepared, and a substantiation file built to withstand examination. Federal credits filed at the entity level. State credits pursued where they exist. Amended returns filed for years still open under the statute of limitations. Supported by TaxVantage.ai.',
                'designedFor' =>
                    'Software, hardware, biotech, manufacturing, engineering, agriculture, food sciences, and any industry where qualified research activity is performed and inadequately captured. Contingency fee plus retainer. No out-of-pocket cost to the client.',
                'image' => $researchDevelopmentTaxCreditImage,
                'tabletImage' => asset(
                    '/assets/images/2026/taxstrategy-and-specialty-credits/tax-stetargy-2-tab.webp',
                ),
                'imageAlt' => 'Research and Development Tax Credit',
            ],
            [
                'index' => '2.',
                'title' => 'ERC Resolution & Defense',
                'lead' =>
                    'Defense and resolution support for businesses with filed, pending, or paid ERC claims.',
                'description' =>
                    'Pending payments: payment release pursued where the file supports it. Audit: substantiation, information-request responses, and representation alongside counsel. Incorrectly filed claims: documentation review and a recommended path : defense or amendment : based on the facts and the regulatory environment.',
                'designedFor' =>
                    'Businesses with filed, pending, or paid ERC claims requiring resolution, defense, or remediation. Hourly or project-based depending on scope.',
                'image' => $ercResolutionDefenseImage,
                'imageAlt' => 'ERC Resolution and Defense',
            ],
            [
                'index' => '3.',
                'title' => 'Federal & State Tax Planning',
                'lead' =>
                    'Tax-affected modeling across every material business decision, integrated with Exit Readiness work where a sale is within thirty-six months.',
                'description' =>
                    'Entity choice and conversion (C-corp, S-corp, partnership, disregarded entity). Accounting-method elections. Multi-state nexus analysis. Sales-and-use-tax remediation. R&D capitalization treatment under Section 174. QSBS planning. Profits-interest plans. Where founders are within thirty-six months of a contemplated sale, this work integrates with our Exit Readiness Assessment to ensure the structure at the moment of transaction produces the best after-tax outcome.',
                'designedFor' =>
                    'Multi-state, multi-entity, or growth-stage businesses whose tax position has not been re-examined in the last twenty-four months.',
                'image' => $federalStateTaxPlanningImage,
                'imageAlt' => 'Federal and State Tax Planning',
            ],
            [
                'index' => '4.',
                'title' => 'Tax Controversy Support',
                'lead' =>
                    'Substantiation file construction, response drafting, and examiner communication across IRS notices, audits, and resolution work.',
                'description' =>
                    'We do not represent taxpayers in tax court. For ERC, R&D, IEEPA, and other specialty credits where we authored the original file, we represent the technical position through resolution at no additional cost.',
                'designedFor' =>
                    'Businesses under audit or in receipt of IRS notices on specialty credits or technical positions.',
                'image' => $taxControversySupportImage,
                'imageAlt' => 'Tax Controversy Support',
            ],
        ];

        $highRiskPaymentsDescription = [
            'Challenge: The IRS misallocated Vela’s ERC filing, crediting Q2 wages to Q3 and reducing the refund amount. ',
        ];

    @endphp

    <x-capabilities.banner-updated
        headline="Tax Strategy & Specialty Credits "
        subheadline="Specialty tax recovery, proactive planning, and audit-defensible documentation."
        description="Specialty tax advisory focused on statutory recovery, proactive planning, audit-defensible documentation, and multi-state complexity. Deep expertise across R&D credits, technical tax positions, and growth-stage tax structuring."
        backgroundImage="{{ asset('assets/images/2026/capabilities-banner.webp') }}"
    />

    <div class="spacing"></div>

    <x-capabilities.capabilities-card-stack :items="$taxStrategyStackItems" />

    <div class="spacing"></div>

    <section class="typical-engagement-runs">
        <x-global.content-image-block
            eyebrowText="CASE STUDY"
            sectionTitle="Vela Investment Corp"
            supportingTitle="Capabilities - Quarter Correction: Tax Strategy & Specialty Credits"
            :sectionDescs="$highRiskPaymentsDescription"
            :imgPath="asset(
                'assets/images/2026/payments-and-financial-technology/vela-investment-corp-quarter-correction.webp',
            )"
            imgAlt="Typical Engagement"
            imagePosition="left"
            readMoreUrl="https://occamsadvisory.com/case-studies/vela-investment-corp-quarter-correction"
            viewAllUrl="{{ url('case-studies') }}"
            contentBackgroundColor="#FFE8DC"
            dividerColor="#F3A889"
        />
    </section>
    <div class="spacing"></div>

    <x-capabilities.related-capabilities />

    <div class="spacing"></div>

    <x-home.awards-cards-slider />
    <div class="spacing"></div>
@stop

@push('bottom_script')
@endpush
