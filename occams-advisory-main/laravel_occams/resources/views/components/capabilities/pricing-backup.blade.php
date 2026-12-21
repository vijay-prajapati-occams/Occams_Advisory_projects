@props([
    'eyebrow' => null,
    'heading' => null,
    'intro' => null,
    'items' => [],
])

@php
    $showEyebrow = filled($eyebrow) && strtoupper(trim($eyebrow)) !== 'OCCAMS ONTAP';

    $defaultTierBackgrounds = [
        '01' => asset('assets/images/2026/tier-bg-1.png'),
        '02' => asset('assets/images/2026/tier-bg-2.png'),
        '03' => asset('assets/images/2026/tier-bg-3.png'),
        '04' => asset('assets/images/2026/tier-bg-4.png'),
        '05' => asset('assets/images/2026/tier-bg-5.png'),
    ];

    $defaultTierIcons = [
        '01' => asset('assets/images/2026/icons/tier-1.svg'),
        '02' => asset('assets/images/2026/icons/tier-2.svg'),
        '03' => asset('assets/images/2026/icons/tier-3.svg'),
        '04' => asset('assets/images/2026/icons/tier-4.svg'),
        '05' => asset('assets/images/2026/icons/tier-5.svg'),
    ];

    $defaultPriceTierItems = [
        [
            'tierNumber' => '01',
            'tierLabel' => 'TIER',
            'name' => 'Foundations',
            'price' => '$3,500',
            'priceSuffix' => 'per month',
            'description' =>
                'For new ventures and operators within the first $2M of revenue. Light bookkeeping, AR/AP discipline, and payroll for up to five W-2 employees. Single-entity tax compliance and two-state filing. Entity formation and governance basics. Occams AI applied-intelligence suite. Named account associate as day-to-day relationship lead.',
            'ctaText' => 'Get Started',
            'ctaUrl' => '#',
        ],
        [
            'tierNumber' => '02',
            'tierLabel' => 'TIER',
            'name' => 'Builder',
            'price' => '$6,000',
            'priceSuffix' => 'per month',
            'description' =>
                'For businesses scaling past their first inflection, typically $2M to $10M in revenue. Full bookkeeping, monthly close, and AR/AP at production scale. Multi-state payroll, 1099 management, and corporate and founder personal tax. HR and compliance foundations. Strategy and advisory hours plus brand and digital growth services. Full Occams AI suite. Named relationship lead with senior US touch.',
            'ctaText' => 'Get Started',
            'ctaUrl' => '#',
        ],
        [
            'tierNumber' => '03',
            'tierLabel' => 'TIER',
            'name' => 'Operator',
            'price' => '$12,500',
            'priceSuffix' => 'per month',
            'description' =>
                'For $10M to $25M businesses professionalizing for the next stage. Multi-entity bookkeeping and thirteen-week cash forecasting. Equity-compensation payroll handling and all-states compliance. Multi-entity governance. Expanded strategy and advisory hours. Occams AI suite at scale, brand and digital institutionalized, and human capital advisory. Senior relationship lead with Managing Director touch.',
            'ctaText' => 'Get Started',
            'ctaUrl' => '#',
            'featured' => true,
        ],
        [
            'tierNumber' => '04',
            'tierLabel' => 'TIER',
            'name' => 'Scale',
            'price' => '$22,500',
            'priceSuffix' => 'per month',
            'description' =>
                'For $25M to $75M businesses institutionalizing for capital, audit, or transition. Institutional accounting with audit-prep coordination and covenant tracking. All-states multi-entity payroll and compliance. Capital markets advisory at the operating layer. Full Occams AI suite plus annual Custom AI Solutions discovery. Brand and digital at institutional grade, human capital at executive level. Audit and board-package preparation. Senior team led by a named Managing Director.',
            'ctaText' => 'Get Started',
            'ctaUrl' => '#',
        ],
        [
            'tierNumber' => '05',
            'tierLabel' => 'TIER',
            'name' => 'Enterprise',
            'price' => '$39,500',
            'priceLabel' => 'From',
            'priceSuffix' => 'per month',
            'description' =>
                'For $75M+ operating businesses, multi-entity holding companies, family offices, and post-exit principals. Family-office and portfolio operations, wealth and estate architecture, and succession and family governance. Capital allocation advisory and capital markets access. Bitcoin-native capital through Occams 21M. Custom AI deployment scoped within the engagement. Direct CEO and Managing Director presence. Near-dedicated senior team as your institutional finance and operations function. Pricing built tier-up from delivery footprint and agreed in the engagement letter.',
            'ctaText' => 'Contact Us',
            'ctaUrl' => '#',
        ],
    ];

    if (empty($items)) {
        $items = $defaultPriceTierItems;
    }

    $parseTierDescription = function (?string $description): array {
        $description = trim((string) $description);

        if ($description === '') {
            return [
                'lead' => null,
                'items' => [],
                'note' => null,
            ];
        }

        $sentences = preg_split('/(?<=[.!?])\s+/', $description, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $lead = array_shift($sentences) ?? null;

        $items = array_values(
            array_filter(
                array_map(function ($s) {
                    return rtrim(trim($s), '.!?');
                }, $sentences),
            ),
        );

        return [
            'lead' => $lead,
            'items' => $items,
            'note' => null,
        ];
    };
@endphp

@once
    @push('top_css')
        <style>
            .cap-price-tiers {
                background: #fff;
                overflow-x: clip;
            }

            .cap-price-tiers__header {
                max-width: 50rem;
                margin: 0 auto;
                text-align: center;
            }

            .cap-price-tiers__eyebrow {
                display: inline-block;
                margin: 0;
                font-weight: 700;
                color: #f36b32;
                letter-spacing: 0.08em;
                text-transform: uppercase;
            }

            .cap-price-tiers__heading {
                margin: 0.25rem 0 0;
                color: #0b1332;
                font-weight: 700;
            }

            .cap-price-tiers__heading .is-highlight,
            .cap-price-tiers__heading span {
                color: #f36b21;
            }

            .cap-price-tiers__intro {
                max-width: 45rem;
                margin: 0.75rem auto 0;
                color: #4f576b;
            }

            .cap-price-tiers__grid {
                --bs-gutter-x: 2rem;
                row-gap: 2rem;
                margin-top: 1rem;
                overflow-x: clip;
            }

            .cap-price-tiers__stack {
                display: none;
                margin-top: 2rem;
            }

            .cap-price-tiers__stack-list {
                position: relative;
            }

            .cap-price-tiers__stack-item {
                position: relative;
                z-index: var(--price-stack-z, 1);
            }

            .cap-price-tiers__column {
                display: flex;
                min-width: 0;
            }

            .cap-price-tiers__card {
                position: relative;
                width: 100%;
                max-width: 100%;
                height: 100%;
                display: flex;
                flex-direction: column;
                border-radius: 1.25rem;
                overflow: hidden;
                background: #fff;
                box-shadow: 0 4px 16px 0 rgba(24, 29, 77, 0.04);
                transition: transform 260ms ease, box-shadow 260ms ease, filter 260ms ease;

            }

            .cap-price-tiers__card:hover {
                transform: translateY(-6px);
                box-shadow: 0 18px 38px rgba(24, 29, 77, 0.12);
                filter: saturate(1.02);
            }

            .cap-price-tiers__card-header {
                position: relative;
                height: 6.0625rem;
                overflow: hidden;
                color: #fff;
                background: linear-gradient(96deg, #ff6b22 0%, #8f7389 100%);
                transition: filter 260ms ease;
            }

            .cap-price-tiers__card-art {
                position: absolute;
                top: 0rem;
                right: 1.5rem;
                width: 11rem;
                height: 5.5rem;
                pointer-events: none;
            }

            .cap-price-tiers__card-bg {
                position: absolute;
                right: 2.85rem;
                /* top: -0.65rem;
                        width: 8.5rem;
                        height: 5.6rem; */
                object-fit: contain;
                pointer-events: none;
                /* opacity: 0.2; */
                transition: transform 320ms ease, opacity 320ms ease;
            }

            .cap-price-tiers__card-header-content {
                position: relative;
                z-index: 1;
                padding: 1.25rem 2.375rem 1.125rem;
                display: flex;
                align-items: center;
                justify-content: flex-start;
                gap: 1rem;
                padding-right: 8.25rem;
                min-width: 0;
            }

            .cap-price-tiers__tier-group {
                width: auto;
                max-width: 100%;
                min-width: 0;
            }

            .cap-price-tiers__tier-meta {
                margin: 0 0 0.25rem;
                color: #fff;
                font-size: 0.875rem;
                font-style: normal;
                font-weight: 500;
                line-height: 1;
                letter-spacing: 0.08em;
                text-transform: uppercase;
            }

            .cap-price-tiers__tier-title {
                margin: 0;
                color: #fff;
            }

            .cap-price-tiers__tier-icon {
                position: absolute;
                top: 1.05rem;
                right: 0;
                z-index: 2;
                width: 3.5rem;
                height: 3.5rem;
                object-fit: contain;
                flex-shrink: 0;
                transition: transform 280ms ease;
            }

            .cap-price-tiers__card-body {
                position: relative;
                z-index: 1;
                min-height: 0;
                flex: 1 1 auto;
                margin-top: -0.875rem;
                padding: 2.25rem 2.375rem 2.125rem;
                border: 1px solid #e8e8ed;
                border-radius: 1.25rem;
                background: #fff;
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                transition: border-color 260ms ease, background-color 260ms ease, box-shadow 260ms ease;
            }

            .cap-price-tiers__card-body--soft {
                background: #ffe8dc;
            }

            .cap-price-tiers__card-body--highlight {
                border-radius: 1.25rem;
                background: radial-gradient(75.1% 57.75% at 84.03% 125.24%, #F36B21 0%, rgba(243, 107, 33, 0.00) 100%), #492F2A;
                border-color: transparent;
                color: #fff;
            }

            .cap-price-tiers__card-body--highlight .cap-price-tiers__price,
            .cap-price-tiers__card-body--highlight .cap-price-tiers__description,
            .cap-price-tiers__card-body--highlight .cap-price-tiers__description-lead,
            .cap-price-tiers__card-body--highlight .cap-price-tiers__description-item,
            .cap-price-tiers__card-body--highlight .cap-price-tiers__description-note {
                color: #fff;
            }

            .cap-price-tiers__card-body--highlight .cap-price-tiers__price-suffix {
                color: #f3cab6;
            }

            .cap-price-tiers__card-body--highlight .cap-price-tiers__price-label {
                color: #fff3ec;
            }

            .cap-price-tiers__card-body--enterprise {
                padding-top: 2.125rem;
            }

            .cap-price-tiers__card:hover .cap-price-tiers__card-header {
                filter: brightness(1.04);
            }

            .cap-price-tiers__card:hover .cap-price-tiers__card-bg {
                opacity: 0.3;
                transform: translate(-0.2rem, 0.1rem) scale(1.03);
            }

            .cap-price-tiers__card:hover .cap-price-tiers__tier-icon {
                transform: translateY(-2px) scale(1.04);
            }

            .cap-price-tiers__card:hover .cap-price-tiers__card-body {
                border-color: transparent;
                background: #FFE8DC;
                color: #181d4d;
            }

            .cap-price-tiers__card:hover .cap-price-tiers__price,
            .cap-price-tiers__card:hover .cap-price-tiers__description {
                color: #181d4d;
            }

            .cap-price-tiers__card:hover .cap-price-tiers__price-label {
                color: #f36b32;
            }

            .cap-price-tiers__card:hover .cap-price-tiers__price-suffix {
                color: #8c8c99;
            }

            .cap-price-tiers__card:hover .cap-price-tiers__card-body--highlight {
                background: #FFE8DC;
                color: #181d4d;
                box-shadow: inset 0 0 0 1px rgba(24, 29, 77, 0.04);
                filter: none;
            }

            .cap-price-tiers__card:hover .cap-price-tiers__card-body--highlight .cap-price-tiers__price,
            .cap-price-tiers__card:hover .cap-price-tiers__card-body--highlight .cap-price-tiers__description,
            .cap-price-tiers__card:hover .cap-price-tiers__card-body--highlight .cap-price-tiers__description-lead,
            .cap-price-tiers__card:hover .cap-price-tiers__card-body--highlight .cap-price-tiers__description-item,
            .cap-price-tiers__card:hover .cap-price-tiers__card-body--highlight .cap-price-tiers__description-note {
                color: #181d4d;
            }

            .cap-price-tiers__card:hover .cap-price-tiers__card-body--highlight .cap-price-tiers__price-label {
                color: #f36b32;
            }

            .cap-price-tiers__card:hover .cap-price-tiers__card-body--highlight .cap-price-tiers__price-suffix {
                color: #8c8c99;
            }

            .cap-price-tiers__price-label {
                margin: 0;
                color: #f36b32;

                text-transform: none;
            }

            .cap-price-tiers__price {
                margin: 0.125rem 0 0;
                color: #181d4d;
                display: flex;
                align-items: baseline;
                gap: 0.625rem;
                flex-wrap: wrap;
                letter-spacing: -0.03em;
            }

            .cap-price-tiers__price-suffix {
                color: #8c8c99;
            }

            .cap-price-tiers__description {
                margin: 1.5rem 0 1.75rem;
                color: #4f576b;

            }

            .cap-price-tiers__description-lead {
                margin: 1.5rem 0 0;
                color: #2f3a4f;
            }

            .cap-price-tiers__description-list {
                margin: 1rem 0 0;
                padding: 0px 0px 20px 0px;
                list-style: none;
                display: grid;
                gap: 0.75rem;
            }

            .cap-price-tiers__description-item {
                position: relative;
                padding-left: 1rem;
                color: #4f576b;
                line-height: 1.55;
            }

            .cap-price-tiers__description-item::before {
                content: "";
                position: absolute;
                left: 0;
                top: 0.58rem;
                width: 0.375rem;
                height: 0.375rem;
                border-radius: 999px;
                background: #f36b32;
            }

            .cap-price-tiers__description-note {
                margin: 1rem 0 1.75rem;
                color: #6e7689;
            }

            .cap-price-tiers__cta {
                margin-top: auto;
                padding-top: 0.25rem;
            }

            .cap-price-tiers__cta .btn-professional {
                border: 2px solid transparent;
                box-sizing: border-box;
            }

            .cap-price-tiers__cta .btn-professional:hover {
                border-color: #FFA169 !important;
            }

            @media (max-width: 991.98px) {
                .cap-price-tiers__card {
                    min-height: 29rem;
                }

                .cap-price-tiers__card-art {
                    right: 1rem;
                    width: 8.75rem;
                    height: 5rem;
                }

                .cap-price-tiers__card-bg {
                    right: 1.8rem;
                    max-width: 5.75rem;
                    height: auto;
                }

                .cap-price-tiers__card-header-content {
                    padding-right: 6.5rem;
                }

                .cap-price-tiers__card-body {
                    padding: 2rem 1.75rem 1.875rem;
                }
            }

            @media (max-width: 767.98px) {
                .cap-price-tiers__grid {
                    display: none;
                }

                .cap-price-tiers__stack {
                    display: block;
                }

                .cap-price-tiers__stack-item {
                    position: sticky;
                    top: 110px;
                }

                .cap-price-tiers__stack .cap-price-tiers__card {
                    height: auto;
                }

                .cap-price-tiers__stack .cap-price-tiers__card-body {
                    flex: 0 0 auto;
                }

                .cap-price-tiers__stack-item+.cap-price-tiers__stack-item {
                    margin-top: 30px;
                }

                .cap-price-tiers__card-header-content,
                .cap-price-tiers__card-body {
                    padding-left: 1.25rem;
                    padding-right: 1.25rem;
                }

                .cap-price-tiers__card {
                    min-height: 0;
                }

                .cap-price-tiers__card-art {
                    right: 1rem;
                    width: 7.5rem;
                    height: 4.75rem;
                }

                .cap-price-tiers__card-bg {
                    right: 2.4rem;
                    top: -0.15rem;
                    width: 5.4rem;
                    height: 4.3rem;
                }

                .cap-price-tiers__card-header-content {
                    padding-right: 6rem;
                }

                .cap-price-tiers__tier-icon {
                    top: 1.15rem;
                    width: 2.7rem;
                    height: 2.7rem;
                }

                .cap-price-tiers__description {
                    margin-top: 1.25rem;
                    margin-bottom: 1.5rem;
                }

                .cap-price-tiers__cta .large-btn {
                    justify-content: center;
                }
            }

            .cap-price-tiers__card--no-hover-bg:hover .cap-price-tiers__card-body--highlight {
                background: #FFE8DC;
                border-color: transparent;
                color: #181d4d;
            }

            .cap-price-tiers__card--no-hover-bg:hover .cap-price-tiers__card-body--highlight .cap-price-tiers__price,
            .cap-price-tiers__card--no-hover-bg:hover .cap-price-tiers__card-body--highlight .cap-price-tiers__description {
                color: #181d4d;
            }

            .cap-price-tiers__card--no-hover-bg:hover .cap-price-tiers__card-body--highlight .cap-price-tiers__price-label {
                color: #f36b32;
            }

            .cap-price-tiers__card--no-hover-bg:hover .cap-price-tiers__card-body--highlight .cap-price-tiers__price-suffix {
                color: #8c8c99;
            }
        </style>
    @endpush
@endonce

<section class="cap-price-tiers">
    <div class="container">
        @if ($eyebrow || $heading || $intro)
            <div class="cap-price-tiers__header">
                @if ($showEyebrow)
                    <div class="cap-price-tiers__eyebrow body-small">{{ $eyebrow }}</div>
                @endif

                @if ($heading)
                    <h2 class="cap-price-tiers__heading heading-3">{!! $heading !!}</h2>
                @endif

                @if ($intro)
                    <p class="cap-price-tiers__intro body-text mt-2">{{ $intro }}</p>
                @endif
            </div>
        @endif

        @if (!empty($items))
            <div class="row justify-content-center cap-price-tiers__grid">
                @foreach ($items as $item)
                    @php
                        $tierNumber = str_pad((string) ($item['tierNumber'] ?? $loop->iteration), 2, '0', STR_PAD_LEFT);
                        $isEnterprise = empty($item['price']);
                        $isSoft = !empty($item['soft']);
                        $isHighlight = $tierNumber === '04' || strtolower($item['name'] ?? '') === 'scale';
                        $isScale = $tierNumber === '04' || strtolower($item['name'] ?? '') === 'scale';
                        $backgroundImage = $item['backgroundImage'] ?? ($defaultTierBackgrounds[$tierNumber] ?? null);
                        $iconImage = $item['iconImage'] ?? ($defaultTierIcons[$tierNumber] ?? null);
                        $ctaText = $item['ctaText'] ?? null;
                        $ctaUrl = $item['ctaUrl'] ?? '#';
                        $parsedDescription = $parseTierDescription($item['description'] ?? null);
                    @endphp

                    <div class="col-lg-4 col-md-6 cap-price-tiers__column">
                        <article
                            class="cap-price-tiers__card {{ $isEnterprise ? 'enterprise-card' : '' }} {{ $isScale ? 'cap-price-tiers__card--no-hover-bg' : '' }}">
                            <div class="cap-price-tiers__card-header">
                                @if ($backgroundImage || $iconImage)
                                    <div class="cap-price-tiers__card-art">
                                        @if ($backgroundImage)
                                            <img src="{{ $backgroundImage }}"
                                                alt="{{ $item['name'] ?? 'Tier background' }}"
                                                class="cap-price-tiers__card-bg">
                                        @endif

                                        @if ($iconImage)
                                            <img src="{{ $iconImage }}" alt="{{ $item['name'] ?? 'Tier icon' }}"
                                                class="cap-price-tiers__tier-icon">
                                        @endif
                                    </div>
                                @endif

                                <div class="cap-price-tiers__card-header-content">
                                    <div class="cap-price-tiers__tier-group d-flex flex-column w-max-content">
                                        <h6 class="cap-price-tiers__tier-meta caption mb-1">
                                            {{ trim(($item['tierLabel'] ?? 'TIER') . ' - ' . $tierNumber) }}
                                        </h6>
                                        <h4 class="cap-price-tiers__tier-title headline-h5 mb-0">
                                            {{ $item['name'] ?? '' }}
                                        </h4>
                                    </div>
                                </div>
                            </div>

                            <div
                                class="cap-price-tiers__card-body{{ $isSoft ? ' cap-price-tiers__card-body--soft' : '' }}{{ $isHighlight ? ' cap-price-tiers__card-body--highlight' : '' }}{{ $isEnterprise ? ' cap-price-tiers__card-body--enterprise' : '' }}">
                                @if (!empty($item['price']))
                                    @if (!empty($item['priceLabel']))
                                        <div class="cap-price-tiers__price-label subheadline mb-0">
                                            {{ $item['priceLabel'] }}</div>
                                    @endif

                                    <div class="cap-price-tiers__price heading-3">
                                        {{ $item['price'] }}
                                        @if (!empty($item['priceSuffix']))
                                            <span class="cap-price-tiers__price-suffix caption">
                                                /{{ ltrim($item['priceSuffix'], '/') }}
                                            </span>
                                        @endif
                                    </div>
                                @else
                                    <h3 class="cap-price-tiers__price heading-3">{{ $item['name'] ?? 'Enterprise' }}
                                    </h3>
                                @endif

                                @if (!empty($parsedDescription['lead']))
                                    <p class="cap-price-tiers__description-lead caption">
                                        {{ $parsedDescription['lead'] }}
                                    </p>
                                @endif

                                @if (!empty($parsedDescription['items']))
                                    <ul class="cap-price-tiers__description-list">
                                        @foreach ($parsedDescription['items'] as $descriptionItem)
                                            <li class="cap-price-tiers__description-item caption">
                                                {{ $descriptionItem }}
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif

                                @if (!empty($parsedDescription['note']))
                                    <p class="cap-price-tiers__description-note caption">
                                        {{ $parsedDescription['note'] }}
                                    </p>
                                @endif

                                @if ($ctaText)
                                    <div class="cap-price-tiers__cta">
                                        <a href="{{ $ctaUrl }}"
                                            class="d-inline-flex align-items-center text-white rounded-pill large-btn btn-professional cta-large">
                                            {{ $ctaText }}
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>

            <div class="cap-price-tiers__stack">
                <div class="cap-price-tiers__stack-list">
                    @foreach ($items as $item)
                        @php
                            $tierNumber = str_pad(
                                (string) ($item['tierNumber'] ?? $loop->iteration),
                                2,
                                '0',
                                STR_PAD_LEFT,
                            );
                            $isEnterprise = empty($item['price']);
                            $isSoft = !empty($item['soft']);
                            $isHighlight = $tierNumber === '04' || strtolower($item['name'] ?? '') === 'scale';
                            $isScale = $tierNumber === '04' || strtolower($item['name'] ?? '') === 'scale';
                            $backgroundImage =
                                $item['backgroundImage'] ?? ($defaultTierBackgrounds[$tierNumber] ?? null);
                            $iconImage = $item['iconImage'] ?? ($defaultTierIcons[$tierNumber] ?? null);
                            $ctaText = $item['ctaText'] ?? null;
                            $ctaUrl = $item['ctaUrl'] ?? '#';
                            $parsedDescription = $parseTierDescription($item['description'] ?? null);
                        @endphp

                        <article class="cap-price-tiers__stack-item" style="--price-stack-z: {{ $loop->iteration }};">
                            <div
                                class="cap-price-tiers__card {{ $isEnterprise ? 'enterprise-card' : '' }} {{ $isScale ? 'cap-price-tiers__card--no-hover-bg' : '' }}">
                                <div class="cap-price-tiers__card-header">
                                    @if ($backgroundImage || $iconImage)
                                        <div class="cap-price-tiers__card-art">
                                            @if ($backgroundImage)
                                                <img src="{{ $backgroundImage }}"
                                                    alt="{{ $item['name'] ?? 'Tier background' }}"
                                                    class="cap-price-tiers__card-bg">
                                            @endif

                                            @if ($iconImage)
                                                <img src="{{ $iconImage }}"
                                                    alt="{{ $item['name'] ?? 'Tier icon' }}"
                                                    class="cap-price-tiers__tier-icon">
                                            @endif
                                        </div>
                                    @endif

                                    <div class="cap-price-tiers__card-header-content">
                                        <div class="cap-price-tiers__tier-group d-flex flex-column w-max-content">
                                            <h6 class="cap-price-tiers__tier-meta caption mb-1">
                                                {{ trim(($item['tierLabel'] ?? 'TIER') . ' - ' . $tierNumber) }}
                                            </h6>
                                            <h4 class="cap-price-tiers__tier-title headline-h5 mb-0">
                                                {{ $item['name'] ?? '' }}
                                            </h4>
                                        </div>
                                    </div>
                                </div>

                                <div
                                    class="cap-price-tiers__card-body{{ $isSoft ? ' cap-price-tiers__card-body--soft' : '' }}{{ $isHighlight ? ' cap-price-tiers__card-body--highlight' : '' }}{{ $isEnterprise ? ' cap-price-tiers__card-body--enterprise' : '' }}">
                                    @if (!empty($item['price']))
                                        @if (!empty($item['priceLabel']))
                                            <div class="cap-price-tiers__price-label subheadline mb-0">
                                                {{ $item['priceLabel'] }}</div>
                                        @endif

                                        <div class="cap-price-tiers__price heading-3">
                                            {{ $item['price'] }}
                                            @if (!empty($item['priceSuffix']))
                                                <span class="cap-price-tiers__price-suffix caption">
                                                    /{{ ltrim($item['priceSuffix'], '/') }}
                                                </span>
                                            @endif
                                        </div>
                                    @else
                                        <h3 class="cap-price-tiers__price heading-3">
                                            {{ $item['name'] ?? 'Enterprise' }}</h3>
                                    @endif

                                    @if (!empty($parsedDescription['lead']))
                                        <p class="cap-price-tiers__description-lead body-small">
                                            {{ $parsedDescription['lead'] }}
                                        </p>
                                    @endif

                                    @if (!empty($parsedDescription['items']))
                                        <ul class="cap-price-tiers__description-list">
                                            @foreach ($parsedDescription['items'] as $descriptionItem)
                                                <li class="cap-price-tiers__description-item body-small">
                                                    {{ $descriptionItem }}
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif

                                    @if (!empty($parsedDescription['note']))
                                        <p class="cap-price-tiers__description-note caption">
                                            {{ $parsedDescription['note'] }}
                                        </p>
                                    @endif

                                    @if ($ctaText)
                                        <div class="cap-price-tiers__cta">
                                            <a href="{{ $ctaUrl }}"
                                                class="d-inline-flex align-items-center text-white rounded-pill large-btn btn-professional cta-large">
                                                {{ $ctaText }}
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
