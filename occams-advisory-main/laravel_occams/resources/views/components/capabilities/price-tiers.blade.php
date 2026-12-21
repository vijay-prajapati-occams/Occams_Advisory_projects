@props([
    'eyebrow' => null,
    'heading' => null,
    'intro' => null,
    'items' => [],
    'pricingNote' =>
        'Final pricing is scoped to the stage and complexity of the business and confirmed in conversation. Quarterly, semi-annual, and annual cadence options carry prepayment discounts of 5%, 12.5% and 20% respectively.',
    'ctaText' => 'Get in Touch',
    'ctaUrl' =>
        'https://calendly.com/occams-connect1/initial-30-minute-free-consultation',
])

@php
    $showEyebrow =
        filled($eyebrow) && strtoupper(trim($eyebrow)) !== 'OCCAMS ONTAP';

    $defaultTierBackgrounds = [
        '01' => asset('assets/images/2026/tier-bg-1.png'),
        '02' => asset('assets/images/2026/icons/tier-bg-6.png'),
        '03' => asset('assets/images/2026/tier-bg-3.png'),
        '04' => asset('assets/images/2026/tier-bg-2.png'),
        '05' => asset('assets/images/2026/tier-bg-4.png'),
        '06' => asset('assets/images/2026/tier-bg-5.png'),
    ];
    $defaultTierIcons = [
        '01' => asset('assets/images/2026/icons/tier-1.svg'),
        '02' => asset('assets/images/2026/icons/tier-6.svg'),
        '03' => asset('assets/images/2026/icons/tier-3.svg'),
        '04' => asset('assets/images/2026/icons/tier-2.svg'),
        '05' => asset('assets/images/2026/icons/tier-4.svg'),
        '06' => asset('assets/images/2026/icons/tier-5.svg'),
    ];

    $defaultPriceTierItems = [
        [
            'tierNumber' => '01',
            'tierLabel' => 'TIER',
            'name' => 'Start',
            'price' => '$3,500',
            'priceMeta' => '/per month',
            'headline' => 'Establishing',
            'stageTitle' => 'The Stage Of The Business',
            'stageText' =>
                'Owner-operator still the single decision-maker; the business runs on instinct and effort more than on system. Foundational financial discipline is not yet in place.',
            'scopeTitle' => 'The Scope Of Our Work',
            'scopeText' =>
                'We install the operating chassis and stand behind it, books, compliance, and the bench on call. Strategic counsel at a quarterly cadence, so the founder is never deciding the big things alone.',
        ],
        [
            'tierNumber' => '02',
            'tierLabel' => 'TIER',
            'name' => 'Build',
            'price' => '$7,500',
            'priceMeta' => '/per month',
            'headline' => 'Professionalizing',
            'stageTitle' => 'The Stage Of The Business',
            'stageText' =>
                'The business has outgrown the founder’s direct reach. Multi-function complexity is emerging; decisions need data the founder does not have.',
            'scopeTitle' => 'The Scope Of Our Work',
            'scopeText' =>
                'CFO-grade discipline installed and run on a monthly cadence. Senior touch on review work and access to CFOInsights.ai as numbers guide action in real time.',
        ],
        [
            'tierNumber' => '03',
            'tierLabel' => 'TIER',
            'name' => 'Operate',
            'price' => '$11,500',
            'priceMeta' => '/per month',
            'headline' => 'Systematizing',
            'stageTitle' => 'The Stage Of The Business',
            'stageText' =>
                'The business needs to run on a system rather than on the founder. The founder-to-board transition begins; process and controls must replace heroics.',
            'scopeTitle' => 'The Scope Of Our Work',
            'scopeText' =>
                'The board-grade operating chassis, disciplined close, controls, and reporting an outside director would trust. The firm embeds in the operating rhythm.',
        ],
        [
            'tierNumber' => '04',
            'tierLabel' => 'TIER',
            'name' => 'Grow',
            'price' => '$16,500',
            'priceMeta' => '/per month',
            'headline' => 'Institutionalizing',
            'stageTitle' => 'The Stage Of The Business',
            'stageText' =>
                'The business is institutionalizing for the next stage. Multi-entity structure, real organizational depth, and decisions that carry consequences.',
            'scopeTitle' => 'The Scope Of Our Work',
            'scopeText' =>
                'Weekly cadence and Managing Director judgment on the work that matters. The firm operates inside the business, anticipating rather than reacting.',
        ],
        [
            'tierNumber' => '05',
            'tierLabel' => 'TIER',
            'name' => 'Scale',
            'price' => '$22,500',
            'priceMeta' => '/per month',
            'headline' => 'Staging',
            'stageTitle' => 'The Stage Of The Business',
            'stageText' =>
                'The business is readying itself for a defining event, a raise, an audit, a transition, even if that event is years out. The bar is now institutional.',
            'scopeTitle' => 'The Scope Of Our Work',
            'scopeText' =>
                'Pre-mandate capital-readiness runs continuously; deal-readiness is assessed on a standing basis. Full Occams.ai access; a named Managing Director lead.',
            'highlight' => true,
        ],
        [
            'tierNumber' => '06',
            'tierLabel' => 'TIER',
            'name' => 'Enterprise',
            'price' => 'Custom Pricing',
            'headline' => 'Stewarding',
            'body' =>
                'The principal is now a steward of capital across entities, a family office, or a post-exit platform. The unit of concern is a portfolio, and the horizon is generational. Enterprise is scoped to the engagement, not a tier sheet: a dedicated senior team, direct CEO and Managing Director presence, and custom AI deployed within the work. The full firm, brought to bear on allocation, governance, succession, and legacy.',
        ],
    ];

    if (empty($items)) {
        $items = $defaultPriceTierItems;
    }
@endphp

@once
    @push('top_css')
        <style>
            .cap-price-tiers {
                background: #fff;
                overflow-x: clip;
            }

            .cap-price-tiers__header {
                margin: 0 auto 2.25rem;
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
            }

            .cap-price-tiers__heading .is-highlight,
            .cap-price-tiers__heading span {
                color: #f36b21;
            }

            .cap-price-tiers__intro {
                margin: 0.75rem auto 0;
                color: #4f576b;
            }

            .cap-price-tiers__grid {
                --bs-gutter-x: 3rem;
                row-gap: 3.5rem;
            }

            .cap-price-tiers__column {
                display: flex;
                min-width: 0;
            }

            .cap-price-tiers__card {
                width: 100%;
                height: 100%;
                display: flex;
                flex-direction: column;
                overflow: hidden;
                border-radius: 1.35rem;
                background: #fff;
                box-shadow: 0 6px 18px rgba(24, 29, 77, 0.07);
                transition: transform 260ms ease, box-shadow 260ms ease, filter 260ms ease;
            }

            .cap-price-tiers__card:hover {
                transform: translateY(-6px);
                box-shadow: 0 18px 38px rgba(24, 29, 77, 0.13);
                filter: saturate(1.02);
            }

            .cap-price-tiers__card-header {
                position: relative;
                min-height: 7rem;
                overflow: hidden;
                color: #fff;
                background: linear-gradient(105deg, #ff6b22 0%, #8b7188 100%);
            }

            .cap-price-tiers__card--highlight .cap-price-tiers__card-header {
                background: linear-gradient(105deg, #c85020 0%, #4a160a 100%);
            }

            .cap-price-tiers__card-art {
                position: absolute;
                inset: 0;
                pointer-events: none;
            }

            .cap-price-tiers__card-bg {
                position: absolute;
                top: -0.15rem;
                right: 5rem;
                width: 12rem;
                height: 6.5rem;
                object-fit: contain;
                opacity: 2.22;
            }

            .cap-price-tiers__tier-icon {
                position: absolute;
                top: 1.45rem;
                right: 2.2rem;
                z-index: 2;
                width: 3.9rem;
                height: 3.9rem;
                object-fit: contain;
                transition: transform 280ms ease;
            }

            .cap-price-tiers__card:hover .cap-price-tiers__tier-icon {
                transform: translateY(-2px) scale(1.04);
            }

            .cap-price-tiers__card-header-content {
                position: relative;
                z-index: 1;
                padding: 1.55rem 2.35rem 1.25rem;
                padding-right: 7.25rem;
                min-width: 0;
            }

            .cap-price-tiers__tier-meta {
                margin: 0 0 0.8rem;
                color: #fff;
                letter-spacing: 0.05em;
                text-transform: uppercase;
            }

            .cap-price-tiers__tier-title {
                margin: 0;
                color: #fff;
            }

            .cap-price-tiers__card-body {
                position: relative;
                z-index: 1;
                flex: 1 1 auto;
                margin-top: -1.25rem;
                padding: 2.7rem 2.35rem 2.35rem;
                border: 1px solid #e8e8ed;
                border-radius: 1.25rem;
                background: #fff;
                color: #111827;
            }

            .cap-price-tiers__card-body--warm {
                background: #ffe8dc;
            }

            .cap-price-tiers__card-body--highlight {
                border-color: transparent;
                background: radial-gradient(84.82% 78.26% at 100% 100%, #bc5725 0%, rgba(188, 87, 37, 0) 100%), #4a2f2a;
                color: #fff;
            }

            .cap-price-tiers__card:hover .cap-price-tiers__card-body--highlight {
                background: radial-gradient(84.82% 78.26% at 100% 100%, #bc5725 0%, rgba(188, 87, 37, 0) 100%), #4a2f2a;
            }

            .cap-price-tiers__headline {
                margin: 0 0 .7rem;
                color: #101936;
            }

            .cap-price-tiers__price {
                display: flex;
                align-items: baseline;
                flex-wrap: wrap;
                gap: 0.45rem;
                margin: 0 0 1rem;
                color: #11183f;
            }

            .cap-price-tiers__price-value {
                margin: 0;
                color: inherit;
                letter-spacing: 0;
            }

            .cap-price-tiers__price-meta {
                color: #9195a3;
                line-height: 1.2;
            }

            .cap-price-tiers__section-title {
                margin: 0 0 0.6rem;
                color: #111;
            }

            .cap-price-tiers__text {
                margin: 0;
                color: #5b6478;
            }

            .cap-price-tiers__content-block+.cap-price-tiers__content-block {
                margin-top: 1.45rem;
            }

            .cap-price-tiers__card-body--highlight .cap-price-tiers__headline,
            .cap-price-tiers__card-body--highlight .cap-price-tiers__price,
            .cap-price-tiers__card-body--highlight .cap-price-tiers__price-meta,
            .cap-price-tiers__card-body--highlight .cap-price-tiers__section-title,
            .cap-price-tiers__card-body--highlight .cap-price-tiers__text {
                color: #fff;
            }

            .cap-price-tiers__footer {
                margin-top: 3.25rem;
                text-align: center;
            }

            .cap-price-tiers__note {
                margin: 0;
                color: #071232;
                text-align: left;
            }

            .cap-price-tiers__cta {
                margin-top: 3rem;
            }

            .cap-price-tiers__cta .btn-professional {
                border: 2px solid transparent;
                box-sizing: border-box;
            }

            .cap-price-tiers__cta .btn-professional:hover {
                border-color: #FFA169 !important;
            }

            @media (max-width: 991.98px) {
                .cap-price-tiers__grid {
                    --bs-gutter-x: 1.5rem;
                    row-gap: 2rem;
                }

                .cap-price-tiers__card-header-content,
                .cap-price-tiers__card-body {
                    padding-left: 1.75rem;
                    padding-right: 1.75rem;
                }
            }

            @media (max-width: 767.98px) {
                .cap-price-tiers__grid {
                    row-gap: 2.75rem;
                }

                .cap-price-tiers__column:not(:last-child) {
                    margin-bottom: 1.5rem;
                }

                .cap-price-tiers__card-header {
                    min-height: 6.8rem;
                }

                .cap-price-tiers__card-bg {
                    right: 1.25rem;
                    width: 9rem;
                }

                .cap-price-tiers__tier-icon {
                    right: 1.5rem;
                    width: 3.1rem;
                    height: 3.1rem;
                }

                .cap-price-tiers__card-header-content {
                    padding-right: 5.6rem;
                }

                .cap-price-tiers__note {
                    text-align: center;
                }
            }
        </style>
    @endpush
@endonce

<section class="cap-price-tiers">
    <div class="container">
        @if ($eyebrow || $heading || $intro)
            <div class="cap-price-tiers__header">
                @if ($showEyebrow)
                    <div class="cap-price-tiers__eyebrow body-small">
                        {{ $eyebrow }}</div>
                @endif

                @if ($heading)
                    <h2 class="cap-price-tiers__heading heading-3">
                        {!! $heading !!}</h2>
                @endif

                @if ($intro)
                    <p class="cap-price-tiers__intro body-text mt-2">
                        {{ $intro }}</p>
                @endif
            </div>
        @endif

        @if (!empty($items))
            <div class="row justify-content-center cap-price-tiers__grid">
                @foreach ($items as $item)
                    @php
                        $tierNumber = str_pad(
                            (string) ($item['tierNumber'] ?? $loop->iteration),
                            2,
                            '0',
                            STR_PAD_LEFT,
                        );
                        $backgroundImage =
                            $item['backgroundImage'] ??
                            ($defaultTierBackgrounds[$tierNumber] ?? null);
                        $iconImage =
                            $item['iconImage'] ??
                            ($defaultTierIcons[$tierNumber] ?? null);
                        $isHighlight = !empty($item['highlight']);
                        $isWarm = $tierNumber === '02' || !empty($item['warm']);
                        $headline =
                            $item['headline'] ?? ($item['priceLabel'] ?? null);
                        $price = $item['price'] ?? null;
                        $priceMeta = $item['priceMeta'] ?? null;
                        $body = $item['body'] ?? null;
                    @endphp

                    <div class="col-lg-4 col-md-6 cap-price-tiers__column">
                        <article
                            class="cap-price-tiers__card{{ $isHighlight ? ' cap-price-tiers__card--highlight' : '' }}"
                        >
                            <div class="cap-price-tiers__card-header">
                                @if ($backgroundImage || $iconImage)
                                    <div class="cap-price-tiers__card-art">
                                        @if ($backgroundImage)
                                            <img
                                                src="{{ $backgroundImage }}"
                                                alt=""
                                                class="cap-price-tiers__card-bg"
                                            >
                                        @endif

                                        @if ($iconImage)
                                            <img
                                                src="{{ $iconImage }}"
                                                alt="{{ $item['name'] ?? 'Tier icon' }}"
                                                class="cap-price-tiers__tier-icon"
                                            >
                                        @endif
                                    </div>
                                @endif

                                <div
                                    class="cap-price-tiers__card-header-content">
                                    <h6
                                        class="cap-price-tiers__tier-meta caption">
                                        {{ trim(($item['tierLabel'] ?? 'TIER') . ' - ' . $tierNumber) }}
                                    </h6>
                                    <h4
                                        class="cap-price-tiers__tier-title headline-h5">
                                        {{ $item['name'] ?? '' }}
                                    </h4>
                                </div>
                            </div>

                            <div
                                class="cap-price-tiers__card-body{{ $isHighlight ? ' cap-price-tiers__card-body--highlight' : '' }}{{ $isWarm ? ' cap-price-tiers__card-body--warm' : '' }}">
                                @if ($price)
                                    <div class="cap-price-tiers__price">
                                        <h3
                                            class="cap-price-tiers__price-value heading-3">
                                            {{ $price }}</h3>
                                        @if ($priceMeta)
                                            <span
                                                class="cap-price-tiers__price-meta body-small"
                                            >{{ $priceMeta }}</span>
                                        @endif
                                    </div>
                                @endif

                                @if ($headline)
                                    <h3
                                        class="cap-price-tiers__headline heading-plus">
                                        {{ $headline }}</h3>
                                @endif

                                @if ($body)
                                    <p class="cap-price-tiers__text body-text">
                                        {{ $body }}</p>
                                @else
                                    @if (!empty($item['stageTitle']) || !empty($item['stageText']))
                                        <div
                                            class="cap-price-tiers__content-block">
                                            @if (!empty($item['stageTitle']))
                                                <h4
                                                    class="cap-price-tiers__section-title body-text">
                                                    {{ $item['stageTitle'] }}
                                                </h4>
                                            @endif
                                            @if (!empty($item['stageText']))
                                                <p
                                                    class="cap-price-tiers__text body-small">
                                                    {{ $item['stageText'] }}
                                                </p>
                                            @endif
                                        </div>
                                    @endif

                                    @if (!empty($item['scopeTitle']) || !empty($item['scopeText']))
                                        <div
                                            class="cap-price-tiers__content-block">
                                            @if (!empty($item['scopeTitle']))
                                                <h4
                                                    class="cap-price-tiers__section-title body-text">
                                                    {{ $item['scopeTitle'] }}
                                                </h4>
                                            @endif
                                            @if (!empty($item['scopeText']))
                                                <p
                                                    class="cap-price-tiers__text body-small">
                                                    {{ $item['scopeText'] }}
                                                </p>
                                            @endif
                                        </div>
                                    @endif

                                    @if (empty($item['stageText']) &&
                                            empty($item['scopeText']) &&
                                            !empty($item['description']))
                                        <p
                                            class="cap-price-tiers__text body-text">
                                            {{ $item['description'] }}</p>
                                    @endif
                                @endif
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        @endif

        @if ($pricingNote || ($ctaText && $ctaUrl))
            <div class="cap-price-tiers__footer">
                @if ($pricingNote)
                    <p class="cap-price-tiers__note heading-lite">
                        {{ $pricingNote }}</p>
                @endif

                @if ($ctaText && $ctaUrl)
                    <div class="cap-price-tiers__cta">
                        <a
                            href="{{ $ctaUrl }}"
                            target="_blank"
                            class="d-inline-flex align-items-center text-white rounded-pill regular-btn btn-professional cta-medium"
                        >
                            {{ $ctaText }}
                        </a>
                    </div>
                @endif
            </div>
        @endif
    </div>
</section>
