@extends('layouts.new-layout')

@section('title', 'Foundation & Operations')

@section('meta_description', '')

@section('meta_keywords', '')

@section('content')
    @php
        $entityFormationImage = asset(
            'assets/images/2026/foundation-and-operations/fondation-1.webp',
        );
        $outsourcedAccountingImage = asset(
            'assets/images/2026/foundation-and-operations/fondation-2.webp',
        );
        $employerOfRecordImage = asset(
            'assets/images/2026/foundation-and-operations/fondation-3.webp',
        );
        $processEfficiencyImage = asset(
            'assets/images/2026/foundation-and-operations/fondation-4.webp',
        );
        $informationTechnologyImage = asset(
            'assets/images/2026/foundation-and-operations/fondation-5.webp',
        );

        $foundationOperationsStackItems = [
            [
                'index' => '1.',
                'title' => 'Entity Formation, Structuring & Incorporation',
                'lead' =>
                    'Designing entity architecture that supports durable growth, institutional readiness, and after-tax outcomes at exit.',
                'description' =>
                    'For new companies: state filing, EIN registration, BOI compliance, operating agreement or bylaws, equity issuance, banking introductions, and the calendar of recurring filings. For restructuring: holding company structures, subsidiary architecture for multi-state or multi-country operations, F-reorganizations, QSBS qualification, profits-interest plans, and pre-transaction structuring that materially affects after-tax outcomes at exit.',
                'designedFor' =>
                    'New entrepreneurs, founders restructuring multi-entity portfolios, and management teams preparing for capital events where structure will be re-examined.',
                'image' => $entityFormationImage,
                'imageAlt' => 'Entity Formation, Structuring & Incorporation',
            ],
            [
                'index' => '2.',
                'title' => 'Outsourced Accounting & Financial Reporting',
                'lead' =>
                    'Complete back-office accounting as a managed service: books, reconciliations, month-end close, monthly financial statements, management reporting, audit support.',
                'description' =>
                    'Performed on QuickBooks, NetSuite, or the client’s platform of choice, by trained accountants supervised by CPAs, on a defined cadence with defined deliverables. Multi-entity consolidations, ASC 606, inventory accounting, foreign currency translation: we bring the senior accountants who specialize in those areas.',
                'designedFor' =>
                    'Businesses past spreadsheet bookkeeping, not yet at controller. Multi-entity operators needing consolidated reporting without an in-house finance team. Monthly subscription, scaled to volume and complexity.',
                'image' => $outsourcedAccountingImage,
                'imageAlt' => 'Outsourced Accounting & Financial Reporting',
            ],
            [
                'index' => '3.',
                'title' => 'Employer of Record (EOR) & Human Capital Advisory',
                'lead' =>
                    'We become the legal employer of your team: payroll, contracts, taxes, benefits, workers’ compensation, unemployment, and regulatory compliance by state and country, while you direct their day-to-day work.',
                'description' =>
                    '<strong>EOR Basic:</strong> legal employment, payroll, statutory benefits, employment-tax compliance, and onboarding workflow.<br><strong>EOR Plus:</strong> adds managed HR, performance workflows, manager training, policy authoring, and leave and PTO administration.<br><strong>EOR Premium:</strong> adds physical presence: Occams office locations or sourced, leased, and operated space on your behalf. Human Capital Advisory covers compensation philosophy, equity plan design, role architecture, performance frameworks, and the cultural infrastructure that turns a fast-growing company into a place senior people choose to stay.',
                'designedFor' =>
                    'Companies hiring across multiple states or countries, founders who do not want to build an HR team, and management teams whose retention numbers tell them something needs to change. Per-employee monthly fee scaled to tier.',
                'image' => $employerOfRecordImage,
                'imageAlt' => 'Employer of Record and Human Capital Advisory',
            ],
            [
                'index' => '4.',
                'title' => 'Process Efficiency, Compliance & Tax Filing',
                'lead' =>
                    'Federal and state tax filings, sales-and-use tax, payroll tax, 1099 issuance, BOI updates, annual reports, franchise tax: handled by licensed CPAs and EAs on a fixed-fee basis.',
                'description' =>
                    'Tax planning performed proactively, not reactively. Estimated payments accurate. Year-end surprises eliminated. The compliance calendar becomes a system rather than a series of last-minute filings, and complex multi-state exposures get the senior attention they require.',
                'designedFor' =>
                    'Multi-state businesses, businesses with sales-tax exposure across jurisdictions, and founders whose time is too valuable to decode complex compliance requirements.',
                'image' => $processEfficiencyImage,
                'imageAlt' => 'Process Efficiency, Compliance and Tax Filing',
            ],
            [
                'index' => '5.',
                'title' => 'Information Technology & Systems Advisory',
                'lead' =>
                    'A defined operating system rather than a collection of subscriptions: current-state inventory, process mapping, target architecture, and phased implementation.',
                'description' =>
                    'Phased implementation across accounting software, CRM, payroll, billing, document management, communications, and the integrations between them. Where automation, dashboard reporting, or operational efficiency are the objective, this practice connects directly into our Applied Intelligence work. We treat technology and intelligence as the same problem.',
                'designedFor' =>
                    'Businesses whose tooling has outgrown its origin story, and management teams who want a defined operating system rather than a collection of subscriptions.',
                'image' => $informationTechnologyImage,
                'imageAlt' => 'Information Technology and Systems Advisory',
            ],
        ];

        $highRiskPaymentsDescription = [
            'Challenge:A leading U.S. private credit firm had just closed its second fund and needed to quickly scale research, client data management, and finance teams in India.',
        ];

    @endphp

    <x-capabilities.banner-updated
        headline="Foundation & Operations"
        subheadline="Institutional structure before complexity compounds."
        description="Operational infrastructure for businesses scaling beyond founder-led systems. Entity structuring, accounting, payroll, compliance, HR, and systems architecture designed to support durable growth, institutional readiness, and multi-entity operations."
        backgroundImage="{{ asset('assets/images/2026/capabilities-banner.webp') }}"
    />

    <div class="spacing"></div>

    <x-capabilities.capabilities-card-stack :items="$foundationOperationsStackItems" />

    <div class="spacing"></div>

    <section class="typical-engagement-runs">
        <x-global.content-image-block
            eyebrowText="CASE STUDY"
            sectionTitle="Global Expansion Solutions"
            supportingTitle="Capabilities - Foundation & Operations"
            :sectionDescs="$highRiskPaymentsDescription"
            :imgPath="asset(
                'assets/images/2026/payments-and-financial-technology/global-expansion-solutions.webp',
            )"
            imgAlt="Typical Engagement"
            imagePosition="left"
            readMoreUrl="https://occamsadvisory.com/case-studies/global-expansion-solutions"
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
