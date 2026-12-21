@props([
    'title' => 'How it works',
    'subtitle' => 'The path into the program is intentionally simple, because the relationship matters more than the paperwork, and trust is not built through forms',
    'items' => [
        [
            'step' => 'Step 1',
            'title' => 'A first conversation.',
            'body' => 'We begin with a discussion, not a contract. We want to understand your practice, the clients you serve, and the moments where an introduction would genuinely help them, and we want you to understand precisely how we work, what we protect, and where we draw our lines. If the fit is not right, we will tell you so directly, and we will mean it. We would rather have fewer partners we serve well than many we serve carelessly.',
            'tone' => 'peach',
            'side' => 'left',
        ],
        [
            'step' => 'Step 2',
            'title' => 'A clear and honest agreement.',
            'body' => 'If there is a fit, we put the relationship on explicit terms: how introductions are made and tracked, how the work is handled, how your client relationship is protected, and how and when you are paid. Nothing is left to assumption, because the entire program depends on trust, and trust depends on clarity.',
            'tone' => 'blue',
            'side' => 'right',
        ],
        [
            'step' => 'Step 3',
            'title' => 'Onboarding and enablement.',
            'body' => 'We make sure you, and where relevant your team, can recognize the precise moments when an Occams introduction would serve a client well. We give you the language and the support to make that introduction with confidence, so it feels like an extension of your own counsel rather than a handoff.',
            'tone' => 'blue',
            'side' => 'left',
        ],
        [
            'step' => 'Step 4',
            'title' => 'The introduction, and the work.',
            'body' => 'When the moment arrives, you make a warm introduction, and we take it from there: keeping you informed at whatever level you prefer, doing the work to the standard our name depends on, and returning your client to you stronger than we found them. You are never in the dark, and you are never displaced.',
            'tone' => 'peach',
            'side' => 'right',
        ],
        [
            'step' => 'Step 6',
            'title' => 'A relationship that compounds.',
            'body' => 'As the introductions accumulate and the trust deepens, the relationship advances through the tiers, the economics strengthen, and what began as a single referral becomes a durable and meaningful channel of value, for your practice and for ours. The best partner relationships we have are years old and still growing.',
            'tone' => 'peach',
            'side' => 'left',
        ],
    ],
])

@php
    $timelineId = 'timeline-' . uniqid();
@endphp

<section class="vertical-timeline" id="{{ $timelineId }}">
    <div class="container">
        <div class="vertical-timeline__header text-center">
            <h1 class="heading-3">{{ $title }}</h1>
            @if ($subtitle)
                <p class="body-text">{{ $subtitle }}</p>
            @endif
        </div>

        <div class="vertical-timeline__wrap">
            <div class="vertical-timeline__line" aria-hidden="true"></div>

            @foreach ($items as $index => $item)
                @php
                    $side = ($item['side'] ?? ($index % 2 === 0 ? 'left' : 'right')) === 'right' ? 'right' : 'left';
                    $tone = ($item['tone'] ?? 'peach') === 'blue' ? 'blue' : 'peach';
                    $rowStart = $item['row_start'] ?? [1, 3, 5, 7, 9][$index] ?? ($index * 2 + 1);
                @endphp

                <article class="vertical-timeline__item vertical-timeline__item--{{ $side }}"
                    style="--timeline-row: {{ $rowStart }};" data-timeline-item>
                    <div class="vertical-timeline__card vertical-timeline__card--{{ $tone }}">
                        <p class="vertical-timeline__step body-text">{{ $item['step'] ?? 'Step ' . ($index + 1) }}</p>
                        <h2 class="heading-lite">{{ $item['title'] ?? '' }}</h2>
                        <div class="vertical-timeline__divider"></div>
                        <p class="body-text">{{ $item['body'] ?? '' }}</p>
                    </div>
                    <span class="vertical-timeline__dot" data-timeline-dot aria-hidden="true"></span>
                </article>
            @endforeach
        </div>
    </div>
</section>

@once
    @push('top_css')
        <style>


            .vertical-timeline__header {
                margin-bottom: 58px;
            }

            .vertical-timeline__header h1 {
                color: #1B2332;
                margin-bottom: 14px;
            }

            .vertical-timeline__header p {
                color: #6B7280;
                max-width: 980px;
                margin: 0 auto;
            }

            .vertical-timeline__wrap {
                position: relative;
                display: grid;
                grid-template-columns: minmax(0, 1fr) 110px minmax(0, 1fr);
                grid-auto-rows: 118px;
                row-gap: 0;
            }

            .vertical-timeline__line {
                position: relative;
                grid-column: 2;
                grid-row: 1 / 12;
                justify-self: center;
                width: 4px;
                height: 100%;
                border-radius: 999px;
                background: #D7D7D7;
            }

            .vertical-timeline__item {
                position: relative;
                display: flex;
                align-items: flex-start;
                grid-row: var(--timeline-row) / span 4;
            }

            .vertical-timeline__item--left {
                grid-column: 1;
                justify-content: flex-end;
                padding-right: 58px;
            }

            .vertical-timeline__item--right {
                grid-column: 3;
                justify-content: flex-start;
                padding-left: 58px;
            }

            .vertical-timeline__card {
                width: min(100%, 500px);
                border-radius: 18px;
                padding: 42px 48px;
            }

            .vertical-timeline__card--peach {
                background: #FDE5D8;
            }

            .vertical-timeline__card--blue {
                background: #D9F3FE;
            }

            .vertical-timeline__step {
                color: #FF6A21;
                margin-bottom: 12px;
            }

            .vertical-timeline__card h2 {
                color: #1B2332;
                margin-bottom: 12px;
            }

            .vertical-timeline__divider {
                height: 1px;
                width: 100%;
                background: #F7B99A;
                margin-bottom: 18px;
            }

            .vertical-timeline__card p:last-child {
                color: #464C57;
                margin-bottom: 0;
            }

            .vertical-timeline__dot {
                position: absolute;
                top: 118px;
                width: 54px;
                height: 54px;
                border-radius: 50%;
                background: #FFC7A8;
                transform: translateY(-50%);
                transition: background 0.25s ease, box-shadow 0.25s ease;
                z-index: 1;
            }

            .vertical-timeline__item--left .vertical-timeline__dot {
                right: -55px;
                transform: translate(50%, -50%);
            }

            .vertical-timeline__item--right .vertical-timeline__dot {
                left: -55px;
                transform: translate(-50%, -50%);
            }

            .vertical-timeline__dot::after {
                content: "";
                position: absolute;
                inset: 14px;
                border-radius: 50%;
                background: transparent;
                transition: background 0.25s ease;
            }

            .vertical-timeline__item.is-active .vertical-timeline__dot {
                box-shadow: 0 0 0 14px rgba(255, 106, 33, 0.22);
            }

            .vertical-timeline__item.is-active .vertical-timeline__dot::after {
                background: #FF6A21;
            }

            @media (max-width: 1199px) {
                .vertical-timeline__wrap {
                    grid-template-columns: minmax(0, 1fr) 90px minmax(0, 1fr);
                }

                .vertical-timeline__item--left {
                    padding-right: 42px;
                }

                .vertical-timeline__item--right {
                    padding-left: 42px;
                }

                .vertical-timeline__item--left .vertical-timeline__dot {
                    right: -45px;
                }

                .vertical-timeline__item--right .vertical-timeline__dot {
                    left: -45px;
                }
            }

            @media (max-width: 991px) {
               

                .vertical-timeline__header {
                    margin-bottom: 38px;
                }

                .vertical-timeline__wrap {
                    grid-template-columns: 1fr;
                    grid-auto-rows: auto;
                    gap: 32px;
                }

                .vertical-timeline__line {
                    position: absolute;
                    top: 0;
                    bottom: 0;
                    left: 28px;
                    grid-column: auto;
                    grid-row: auto;
                    height: auto;
                    transform: translateX(-50%);
                }

                .vertical-timeline__item {
                    grid-column: 1;
                    grid-row: auto !important;
                    display: block;
                    padding-left: 72px;
                }

                .vertical-timeline__item--left,
                .vertical-timeline__item--right {
                    padding-right: 0;
                    padding-left: 72px;
                }

                .vertical-timeline__dot {
                    left: 28px;
                    right: auto;
                    top: 50%;
                    width: 42px;
                    height: 42px;
                    transform: translate(-50%, -50%);
                }

                .vertical-timeline__dot::after {
                    inset: 11px;
                }

                .vertical-timeline__card {
                    width: 100%;
                    padding: 30px 24px;
                }
            }
        </style>
    @endpush

    @push('bottom_script')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                document.querySelectorAll('.vertical-timeline').forEach(function (timeline) {
                    const items = Array.from(timeline.querySelectorAll('[data-timeline-item]'));

                    if (!items.length) {
                        return;
                    }

                    const setActiveItem = function () {
                        const viewportMiddle = window.innerHeight / 2;
                        let closestItem = items[0];
                        let closestDistance = Number.POSITIVE_INFINITY;

                        items.forEach(function (item) {
                            const rect = item.getBoundingClientRect();
                            const itemMiddle = rect.top + rect.height / 2;
                            const distance = Math.abs(itemMiddle - viewportMiddle);

                            if (rect.bottom > 0 && rect.top < window.innerHeight && distance < closestDistance) {
                                closestDistance = distance;
                                closestItem = item;
                            }
                        });

                        items.forEach(function (item) {
                            item.classList.toggle('is-active', item === closestItem);
                        });
                    };

                    setActiveItem();
                    window.addEventListener('scroll', setActiveItem, { passive: true });
                    window.addEventListener('resize', setActiveItem);
                });
            });
        </script>
    @endpush
@endonce
