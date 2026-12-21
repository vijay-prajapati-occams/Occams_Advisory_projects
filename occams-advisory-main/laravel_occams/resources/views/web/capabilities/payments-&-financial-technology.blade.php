@extends('layouts.new-layout')

@section('title', '')

@section('meta_description', '')

@section('meta_keywords', '')

@section('content')
    @php
        $globalMerchantAccountsImage = asset(
            'assets/images/2026/payments-and-financial-technology/payment-1.webp',
        );
        $tailoredPaymentSolutionsImage = asset(
            'assets/images/2026/payments-and-financial-technology/payment-2.webp',
        );
        $paymentRiskManagementImage = asset(
            'assets/images/2026/payments-and-financial-technology/payment-4.webp',
        );
        $equiPayInfrastructureImage = asset(
            'assets/images/2026/payments-and-financial-technology/payment-3.webp',
        );
        $isoAgentPartnershipImage = asset(
            'assets/images/2026/payments-and-financial-technology/payment-5.webp',
        );

        $paymentsStackItems = [
            [
                'index' => '1.',
                'title' => 'Global Merchant Accounts & Acquiring',
                'lead' =>
                    'Merchant account placement across standard, high-risk, and specialty verticals  including categories domestic banks routinely decline.',
                'description' =>
                    'Acquiring network spanning North America, the United Kingdom, the European Union, Asia-Pacific, and select offshore jurisdictions. Placement diagnostic covers business model, chargeback history, product mix, geography, volume, and average ticket. Multi-bank and load-balanced setups where a single bank cannot handle the full volume.',
                'designedFor' =>
                    'Merchants whose business model, vertical, or volume profile sits outside what a single domestic acquirer can underwrite.',
                'image' => $globalMerchantAccountsImage,
                'imageAlt' => 'Global Merchant Accounts and Acquiring',
            ],
            [
                'index' => '2.',
                'title' => 'Tailored Payment Solutions & Identity Verification',
                'lead' =>
                    'Customized payment processing combined with the identity, anti-fraud, and compliance layer modern commerce requires.',
                'description' =>
                    'KYC and KYB verification. Age verification. Sanctions and PEP screening. Biometric authentication. Integrated through a single technical interface. The merchant does not stitch together a payments stack from six vendors.',
                'designedFor' =>
                    'Merchants in regulated, age-restricted, or high-trust categories where identity, screening, and payments need to operate as a single integrated layer.',
                'image' => $tailoredPaymentSolutionsImage,
                'imageAlt' =>
                    'Tailored Payment Solutions and Identity Verification',
            ],
            [
                'index' => '3.',
                'title' => 'Payment Risk Management & Analytics',
                'lead' =>
                    'Chargeback mitigation, fraud scoring, and dispute resolution existential work for merchants approaching processor thresholds, optimization work for those well within tolerance.',
                'description' =>
                    'Rule-based and machine-learning fraud models tuned to the merchant’s product, geography, and customer base. Monthly risk reports identifying patterns that warrant operational attention before they become regulatory ones.',
                'designedFor' =>
                    'Merchants whose chargeback ratios are creeping toward processor thresholds, and those who want fraud and dispute economics actively managed rather than passively absorbed.',
                'image' => $paymentRiskManagementImage,
                'imageAlt' => 'Payment Risk Management and Analytics',
            ],
            [
                'index' => '4.',
                'title' => 'EquiPay Payment Infrastructure',
                'lead' =>
                    'EquiPay is our in-house payment orchestration and merchant management platform : a single technical layer connecting multiple banks, gateways, and fraud vendors under one merchant interface.',
                'description' =>
                    'Multiple acquiring banks, multiple gateway providers, multiple fraud and identity vendors, and multiple settlement currencies under one merchant interface. Intelligent transaction routing. Volume balancing. Unified reporting across the full stack.',
                'designedFor' =>
                    'Merchants and partners operating across multiple acquirers, currencies, or fraud vendors who need a single orchestration layer rather than a stitched-together stack.',
                'image' => $equiPayInfrastructureImage,
                'imageAlt' => 'EquiPay Payment Infrastructure',
            ],
            [
                'index' => '5.',
                'title' => 'ISO & Agent Partnership Programs',
                'lead' =>
                    'White-labeled merchant placement with transparent revenue sharing : partner economics that scale with volume, back-office infrastructure that scales without overhead.',
                'description' =>
                    'White-labeled merchant placement. Transparent revenue sharing. Technical integration support. Back-office infrastructure that allows partners to grow their books without growing their operations. Senior partners earn priority underwriting access, dedicated relationship management, and co-marketing support.',
                'designedFor' =>
                    'ISOs, payment agents, vertical SaaS providers, and consultancies whose clients require payment processing.',
                'image' => $isoAgentPartnershipImage,
                'imageAlt' => 'ISO and Agent Partnership Programs',
            ],
        ];

         $highRiskPaymentsDescription = [
            'Challenge: A leading U.S. private credit firm had just closed its second fund and needed to quickly scale research, client data management, and finance teams in India.',
        ]

    @endphp

    <x-capabilities.banner-updated
        headline="Payments & Financial Technology"
        subheadline="Payments that work the way commerce actually moves."
        description="Global payments infrastructure for modern and cross-border commerce. Merchant acquiring, fraud mitigation, identity verification, payment orchestration, and risk management designed for scale, resilience, and operational control."
        backgroundImage="{{ asset('assets/images/2026/capabilities-banner.webp') }}"
    />

    <div class="spacing"></div>

    <x-capabilities.capabilities-card-stack :items="$paymentsStackItems" />

    <div class="spacing"></div>

    <section class="typical-engagement-runs">
        <x-global.content-image-block
            eyebrowText="CASE STUDY"
            sectionTitle="High-Risk Payments Enablement"
            supportingTitle="Capabilities - Payments & Financial Technology "
            :sectionDescs="$highRiskPaymentsDescription"
            :imgPath="asset(
                'assets/images/2026/payments-and-financial-technology/payment-case-study.webp',
            )"
            imgAlt="Typical Engagement"
            imagePosition="left"
            readMoreUrl="https://occamsadvisory.com/case-studies/high-risk-payments-enablement"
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
