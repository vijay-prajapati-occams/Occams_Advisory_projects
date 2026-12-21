@php
    $serviceCards = [
        [
            'title' => 'Strategy & Advisory',
            'description' => 'The Thinking Partner before the work begins',
            'image' => './assets/images/2026/strategy-and-advisory.webp',
            'mobile_image' => null,
            'alt' => 'Strategy and Advisory',
            'theme' => 'light',
            'url' => url('capabilities/strategy-&-advisory'),
        ],
        [
            'title' => 'Foundation & Operations',
            'description' => 'Executive-grade finance leadership on a part-time mandate.',
            'image' => './assets/images/2026/operation.webp',
            'mobile_image' => null,
            'alt' => 'Foundation and operations',
            'theme' => 'light',
            'url' => url('capabilities/foundation-&-operations'),
        ],
        [
            'title' => 'Capital Markets & Investment Banking',
            'description' => 'Where capital meets science of execution.',
            'image' => './assets/images/2026/capital-markets-investment-banking.webp',
            'mobile_image' => null,
            'alt' => 'Capital Markets and Investment Banking',
            'theme' => 'light',
            'url' => url('capabilities/capital-markets-&-investment-banking'),
        ],
        [
            'title' => 'Tax Strategy & Speciality',
            'description' => 'Specialty tax recovery, proactive planning, and audit-defensible documentation.',
            'image' => './assets/images/2026/tax-startagy-and-speciality.webp',
            'mobile_image' => null,
            'alt' => 'Tax Strategy and speciality',
            'theme' => 'dark',
            'url' => url('capabilities/taxstrategy-&-specialty-credits'),
        ],
        [
            'title' => 'Payments & Financial Technology',
            'description' => 'Payments that work the way commerce actually moves.',
            'image' => './assets/images/2026/payments-and-financial-technology.webp',
            'mobile_image' => null,
            'alt' => 'Payments and financial Technology',
            'theme' => 'light',
            'url' => url('capabilities/payments-&-financial-technology'),
        ],
        [
            'title' => 'Brand Digital & Growth',
            'description' => 'Digital infrastructure beyond performance marketing.',
            'image' => './assets/images/2026/brand-digital-and-growth.webp',
            'mobile_image' => './assets/images/2026/relates-capabilities-digotal.webp',
            'alt' => 'Brand digital and growth',
            'theme' => 'light',
            'modifier' => 'service-card--tall',
            'url' => url('capabilities/brand-digital-&-growth'),
        ],
        [
            'title' => 'Bitcoin- Native Capital',
            'description' => 'Treasury architecture for Bitcoin-native balance sheets.',
            'image' => './assets/images/2026/bitcoin-native-capital.webp',
            'mobile_image' => null,
            'alt' => 'Bitcoin Native Capital',
            'theme' => 'light',
            'url' => url('capabilities/bitcoin-native-capital'),
        ],
        [
            'title' => 'Applied Intelligence',
            'description' => 'Applied AI grounded in operational reality. ',
            'image' => './assets/images/2026/applied-intelligence.webp',
            'mobile_image' => null,
            'alt' => 'Applied Intelligence',
            'theme' => 'dark',
            'url' => url('capabilities/applied-intelligence'),
        ],
    ];
@endphp

<style>
    .services-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 28px;
    }

    .service-card {
        position: relative;
        overflow: hidden;
        border-radius: 28px;
        background: #0f1720;
        isolation: isolate;
        aspect-ratio: 1 / 1;
    }

    .service-card--tall {
        grid-row: span 2;
        aspect-ratio: unset;
    }

    .service-card__media {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center center;
        transition: transform 0.4s ease;

    }

    .service-card:hover .service-card__media {
        transform: scale(1.05);
    }

    .service-card__overlay {
        position: absolute;
        inset: 0;
        z-index: 1;
    }

    .service-card--dark .service-card__overlay {
        background: linear-gradient(175deg,
                rgba(255, 255, 255, 0.30) 0%,
                rgba(255, 255, 255, 0.10) 45%,
                rgba(255, 255, 255, 0.05) 100%);
    }

    .service-card__content {
        position: relative;
        z-index: 2;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        justify-content: space-between;
        gap: 20px;
        min-height: 100%;
        padding: 40px 36px 36px;
    }

    /* .service-card__text {
        max-width: 82%;
    } */

    .service-card__title {
        margin: 0 0 12px;
        line-height: 1.1;
    }

    .service-card__description {
        margin: 0;
        line-height: 1.4;
        opacity: 0.92;
    }

    .service-card--dark .service-card__title,
    .service-card--dark .service-card__description {
        color: #ffffff !important;
    }





    @media (max-width: 1199px) {
        .services-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .service-card--tall {
            grid-row: auto;
            aspect-ratio: 1 / 1;
        }

        .service-card__content {
            padding: 32px 28px 28px;
        }
    }

    @media (max-width: 767px) {

        .services-grid {
            grid-template-columns: minmax(0, 1fr);
            gap: 16px;
        }

        .service-card {
            border-radius: 22px;
        }

        .service-card__content {
            padding: 28px 24px 24px;
            gap: 16px;
        }

        .service-card__text {
            max-width: 100%;
        }

    }
</style>

<div class="container services-section">
    <div class="row">
        <div class="col-md-12 the-occams-way text-center home-globally">
            <h1 class="heading-3" data-aos="zoom-in-up" data-aos-duration="1000">
                <span class="heading-3">What We Do</span>
            </h1>
            <p class="para_cal body-text snippet-text" data-aos="zoom-in-up" data-aos-duration="1000" data-aos-delay="250">
                Seamlessly Connecting Markets and Innovations Worldwide
            </p>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="services-grid">
                @foreach ($serviceCards as $index => $card)
                    @php
                        $isDark = $card['theme'] === 'dark';
                        $modClass = $card['modifier'] ?? '';
                        $textColor = $isDark ? '' : 'text-white';
                        $aosDelay = ($index % 3) * 100;
                    @endphp

                    <div class="service-card {{ $isDark ? 'service-card--dark' : '' }} {{ $modClass }}"
                        data-aos="fade-up" data-aos-duration="800" data-aos-delay="{{ $aosDelay }}">
                        <picture>
                            @if (!empty($card['mobile_image']))
                                <source media="(max-width: 991px)" srcset="{{ $card['mobile_image'] }}">
                            @endif
                            <img class="service-card__media" src="{{ $card['image'] }}" alt="{{ $card['alt'] }}"
                                loading="{{ $index < 3 ? 'eager' : 'lazy' }}">
                        </picture>

                        <div class="service-card__overlay" aria-hidden="true"></div>

                        <div class="service-card__content">
                            <div class="service-card__text">
                                <h3 class="heading-4 service-card__title {{ $textColor }}">
                                    {{ $card['title'] }}
                                </h3>
                                <p class="page-nav service-card__description {{ $textColor }}">
                                    {{ $card['description'] }}
                                </p>
                            </div>

                            <a class="d-flex align-items-center justify-content-center bg-none large-icon"
                                href="{{ $card['url'] }}" aria-label="{{ $card['title'] }}">
                                <img src="./assets/images/2026/icons/btn-arrow-2.svg" alt="Arrow Right" />
                            </a>


                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
