@extends('layouts.new-layout')

@section('title', 'Applied Intelligence')

@section('meta_description', '')

@section('meta_keywords', '')

@section('content')
    @php
        $cfoInsightsImage = asset(
            'assets/images/2026/applied-intelligence/applied-intelligence-5.webp',
        );
        $taxVantageImage = asset(
            'assets/images/2026/applied-intelligence/applied-intelligence-1.webp',
        );
        $incubationImage = asset(
            'assets/images/2026/applied-intelligence/applied-intelligence-2.webp',
        );
        $customAiSolutionsImage = asset(
            'assets/images/2026/applied-intelligence/applied-intelligence-3.webp',
        );
        $occamsAiAcademyImage = asset(
            'assets/images/2026/applied-intelligence/applied-intelligence-4.webp',
        );

        $appliedIntelligenceStackItems = [
            [
                'index' => '1.',
                'title' => 'CFOInsights Ai',
                'lead' =>
                    'Finance copilot for founders, controllers, and fractional CFOs : connecting directly to QuickBooks and surfacing reasoning, not just dashboards.',
                'description' =>
                    'Runway, burn, cash conversion, AR aging with action prompts, AP aging with payment optimization, gross-margin trends, customer concentration, and revenue-by-cohort visibility. The system explains what it sees and what it would do next, so decisions land with context attached.',
                'designedFor' =>
                    'Founders, controllers, and fractional CFOs running QuickBooks-based finance functions and wanting reasoning attached to the numbers.',
                'image' => $cfoInsightsImage,
                'imageAlt' => 'CFOInsights.ai',
            ],
            [
                'index' => '2.',
                'title' => 'TaxVantage Ai',
                'lead' =>
                    'R&D tax-credit intelligence : guides teams through the four-part test, qualified-expenditure categories, and time-allocation methodology.',
                'description' =>
                    'Captures evidence as work happens, not at year-end. Output: a complete credit file ready for CPA filing and audit defense. The substantiation work that used to consume weeks of reconstruction at year-end now accumulates continuously as a by-product of the work itself.',
                'designedFor' =>
                    'Companies performing qualified research activity whose substantiation has historically been reconstructed retrospectively rather than captured in real time.',
                'image' => $taxVantageImage,
                'imageAlt' => 'TaxVantage.ai',
            ],
            [
                'index' => '3.',
                'title' => 'Incubation Ai',
                'lead' =>
                    'Entity setup from idea to incorporation : guided choice-of-entity decision, state filing, EIN registration, BOI compliance, operating agreement, and licensing research.',
                'description' =>
                    'Post-formation: a living compliance calendar tracking annual reports, franchise tax, state-specific filings, and BOI updates automatically. The recurring filings that catch most founders by surprise become a system that surfaces them on time.',
                'designedFor' =>
                    'New founders moving from idea to incorporation, and operators wanting post-formation compliance handled as a system rather than a memory exercise.',
                'image' => $incubationImage,
                'imageAlt' => 'Incubation.ai',
            ],
            [
                'index' => '4.',
                'title' => 'Custom AI Solutions',
                'lead' =>
                    'Custom AI systems built for finance, operations, compliance, customer support, and strategy : reasoning visible, decisions accountable, governance built in from day one.',
                'description' =>
                    'Discovery phase: process mapping, data inventory, and written diagnostic. From there: system architecture, data pipelines, model selection, human-in-the-loop checkpoints, governance framework, and measurement plan. Phased: diagnostic, design, build, deploy, sustain. Ninety days to eighteen months.',
                'designedFor' =>
                    'Operators ready to deploy AI inside accountable workflows rather than experimental sandboxes, and management teams that want governance designed in rather than retrofitted.',
                'image' => $customAiSolutionsImage,
                'imageAlt' => 'Custom AI Solutions',
            ],
            [
                'index' => '5.',
                'title' => 'Occams AI Academy',
                'lead' =>
                    'Practical AI education for leaders and operating teams : what AI is and is not, where it fits, and how to question what it tells you.',
                'description' =>
                    'Where AI fits across finance, operations, compliance, service, and strategy. How to question deployed systems, interpret model output, and make decisions about adoption, governance, and risk. Three formats: executive cohort, in-house corporate program, and self-directed digital modules.',
                'designedFor' =>
                    'Leaders and operating teams responsible for AI adoption, governance, and risk decisions : across executive cohorts, in-house programs, and self-directed learning.',
                'image' => $occamsAiAcademyImage,
                'imageAlt' => 'Occams AI Academy',
            ],
        ];

    @endphp

    <x-capabilities.banner-updated
        headline="Applied Intelligence"
        subheadline="Applied AI grounded in operational reality."
        description="Applied AI systems designed for finance, operations, compliance, and decision support. Built with transparent reasoning, operational accountability, measurable outcomes, and human-in-the-loop governance."
        backgroundImage="{{ asset('assets/images/2026/capabilities-banner.webp') }}"
    />

    <div class="spacing"></div>

    <x-capabilities.capabilities-card-stack :items="$appliedIntelligenceStackItems" />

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
