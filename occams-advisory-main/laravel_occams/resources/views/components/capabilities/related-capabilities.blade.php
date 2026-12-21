@props([
    'items' => [],
])

@php
    $sliderId = 'cap-related-' . \Illuminate\Support\Str::uuid();
    $defaultItems = [
        [
            'title' => 'Strategy & Advisory',
            'description' => 'The Thinking Partner Before the work begins',
            'image' => asset('assets/images/2026/strategy-and-advisory.webp'),
            'url' => url('capabilities/strategy-&-advisory'),
        ],
        [
            'title' => 'Foundation & Operations',
            'description' => 'Optimized build the first time.',
            'image' => asset('assets/images/2026/operation.webp'),
            'url' => url('capabilities/foundation-&-operations'),
        ],
        [
            'title' => 'Capital Markets & Investment Banking',
            'description' => 'Where capital meets science of execution.',
            'image' => asset('assets/images/2026/capital-markets-investment-banking.webp'),
            'url' => url('capabilities/capital-markets-&-investment-banking'),
        ],
        [
            'title' => 'Tax Strategy & Specialty Credits',
            'description' => 'Recovery, planning, and defensible filings.',
            'image' => asset('assets/images/2026/tax-startagy-and-speciality.webp'),
            'url' => url('capabilities/taxstrategy-&-specialty-credits'),
        ],
        [
            'title' => 'Brand, Digital & Growth',
            'description' => 'Digital infrastructure beyond performance marketing.',
            'image' => asset('assets/images/2026/relates-capabilities-digotal.webp'),
            'url' => url('capabilities/brand-digital-&-growth'),
        ],
        [
            'title' => 'Applied Intelligence',
            'description' => 'Applied AI grounded in operational reality.',
            'image' => asset('assets/images/2026/applied-intelligence.webp'),
            'url' => url('capabilities/applied-intelligence'),
        ],
        [
            'title' => 'Bitcoin-Native Capital',
            'description' => 'Treasury architecture for Bitcoin-native balance sheets.',
            'image' => asset('assets/images/2026/bitcoin-native-capital.webp'),
            'url' => url('capabilities/bitcoin-native-capital'),
        ],
        [
            'title' => 'Payments & Financial Technology',
            'description' => 'Payments that work the way commerce actually moves.',
            'image' => asset('assets/images/2026/payments-and-financial-technology.webp'),
            'url' => url('capabilities/payments-&-financial-technology'),
        ],
    ];

    if (empty($items)) {
        $items = $defaultItems;
    }

    $normalizeUrlPath = function ($url) {
        $path = parse_url($url, PHP_URL_PATH) ?: '';

        return trim(strtolower(rawurldecode($path)), '/');
    };

    $currentPath = $normalizeUrlPath(request()->url());
    $items = collect($items)
        ->reject(function ($item) use ($currentPath, $normalizeUrlPath) {
            return $normalizeUrlPath($item['url'] ?? '') === $currentPath;
        })
        ->values()
        ->all();
@endphp

@once
    @push('top_css')
        <style>
            .cap-related {

                background: #ffffff;
            }

            .cap-related__heading {
                margin: 0 0 2.5rem;
                color: #0b1928;
                text-align: center;
                text-transform: capitalize;
            }

            .cap-related__slider {
                margin: 0 -0.75rem;
            }

            .cap-related__slide {
                padding: 0 0.75rem;
            }

            .cap-related__card {
                position: relative;
                display: block;
                border-radius: 2rem;
                overflow: hidden;
                text-decoration: none;
                background: #0b1928;
                aspect-ratio: 1 / 1;
                isolation: isolate;
            }

            .cap-related__cta:focus,
            .cap-related__cta:active {
                outline: none;
            }

            .cap-related__cta:focus-visible {
                outline: 2px solid #c9d6e2;
                outline-offset: 0;
            }

            .cap-related__image {
                width: 100%;
                height: 100%;
                display: block;
                object-fit: cover;
                object-position: center center;
                transition: transform 0.35s ease;
            }

            .cap-related__copy {
                position: absolute;
                inset: 0;
                z-index: 1;
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                align-items: flex-start;
                padding: 2.1rem 2rem 2rem;
            }

            .cap-related__title {
                margin: 0 0 0.9rem;
                color: #ffffff;
                text-shadow: 0 8px 18px rgba(11, 25, 40, 0.28);
            }

            .cap-related__description {
                margin: 0 0 1.8rem;
                max-width: 15rem;
                color: rgba(255, 255, 255, 0.92);
                line-height: 1.35;
            }

            .cap-related__cta {
                text-decoration: none;
            }

            .cap-related__cta img {
                display: block;
            }

            .cap-related__card:hover:not(:has(.cap-related__cta:hover)) .cap-related__image {
                transform: scale(1.04);
            }

            .cap-related__controls {
                margin-top: 2rem;
                display: flex;
                justify-content: center;
                gap: 0.35rem;
                padding: 0.5rem;
                width: fit-content;
                margin-left: auto;
                margin-right: auto;
                border-radius: 999px;
                background: #f2f2f2;
            }

            .cap-related__arrow {
                width: 2rem;
                height: 2rem;
                border: 0;
                border-radius: 999px;
                background: transparent;
                color: #111111;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 2rem;
                transition: background-color 0.2s ease, color 0.2s ease, opacity 0.2s ease;
            }

            .cap-related__arrow:hover {
                background: rgba(255, 255, 255, 0.72);
                color: #000;
            }

            .cap-related__arrow.slick-disabled {
                color: #d0d0d0;
                opacity: 1;
                cursor: default;
            }



            @media (max-width: 767.98px) {
               

                .cap-related__heading {
                    margin-bottom: 2rem;
                }

                .cap-related__card {
                    border-radius: 1.5rem;
                }

                .cap-related__copy {
                    padding: 1.5rem;
                }

                .cap-related__title {
                    margin-bottom: 0.7rem;
                }

                .cap-related__description {
                    margin-bottom: 1.35rem;
                    max-width: 13rem;
                }

                .cap-related__controls {
                    margin-top: 1.75rem;
                    padding: 0.35rem;
                }

                .cap-related__arrow {
                    width: 3.35rem;
                    height: 3.35rem;
                    font-size: 1.7rem;
                }
            }
        </style>
    @endpush
@endonce

@push('bottom_script')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var $slider = $('#{{ $sliderId }}');
            if (!$slider.length || $slider.hasClass('slick-initialized')) {
                return;
            }

            $slider.slick({
                slidesToShow: 3,
                slidesToScroll: 1,
                infinite: true,
                arrows: true,
                autoplay: true,
                autoplaySpeed: 3000,
                dots: false,
                prevArrow: $('#{{ $sliderId }}-prev'),
                nextArrow: $('#{{ $sliderId }}-next'),
                responsive: [{
                        breakpoint: 992,
                        settings: {
                            slidesToShow: 2
                        }
                    },
                    {
                        breakpoint: 768,
                        settings: {
                            slidesToShow: 1
                        }
                    }
                ]
            });
        });
    </script>
@endpush

<section class="cap-related">
    <div class="container">
        <h2 class="cap-related__heading heading-3">Related Capabilities</h2>

        @if (!empty($items))
            <div id="{{ $sliderId }}" class="cap-related__slider">
                @foreach ($items as $item)
                    @php
                        $title = $item['title'] ?? '';
                        $resolvedImage = $item['image'] ?? '';
                        $resolvedDescription = $item['description'] ?? '';
                    @endphp
                    <div class="cap-related__slide">
                        <article class="cap-related__card">
                            <img src="{{ $resolvedImage }}" alt="{{ $title }}" class="img-fluid cap-related__image">

                            <div class="cap-related__copy">
                                <div>
                                    <h3 class="cap-related__title headline-h4">{{ $title }}</h3>
                                    @if ($resolvedDescription)
                                        <p class="cap-related__description body-text">{{ $resolvedDescription }}</p>
                                    @endif
                                </div>

                                <a href="{{ $item['url'] ?? '#' }}"
                                    class="cap-related__cta d-flex align-items-center justify-content-center bg-none large-icon"
                                    aria-label="{{ $title }}">
                                    <img src="{{ asset('assets/images/2026/icons/btn-arrow-2.svg') }}"
                                        alt="Arrow Right" />
                                </a>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>

            <div class="cap-related__controls">
                <button type="button" id="{{ $sliderId }}-prev" class="cap-related__arrow"
                    aria-label="Previous slide">
                    <i style="font-size: 20px;" class="fa-solid fa-angle-left"></i>
                </button>
                <button type="button" id="{{ $sliderId }}-next" class="cap-related__arrow"
                    aria-label="Next slide">
                    <i style="font-size: 20px;" class="fa-solid fa-angle-right"></i>
                </button>
            </div>
        @endif
    </div>
</section>
