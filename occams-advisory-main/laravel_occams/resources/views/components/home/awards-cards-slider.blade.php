@php
    $awardCards = [
        [
            'theme' => 'primary',
            'logo' => asset('assets/images/2026/awards/inc-500.webp'),
            'logo_alt' => 'Inc 5000',
            'title' => 'INC 5000',
            'description' => 'Fastest Growing US Companies - 2016 to 2021, 2023, 2024,2025 and 2026',
            'url' => 'https://www.inc.com/inc5000/2025',
        ],
        [
            'theme' => 'secondary',
            'logo' => asset('assets/images/2026/awards/inc-partner.webp'),
            'logo_alt' => 'Inc Power Partners',
            'title' => 'INC POWER PARTNER - OCT, 2024',
            'description' => 'Excellence in Business Partnerships & Innovation',
            'url' => 'https://www.inc.com/profile/occams-advisory',
        ],
        [
            'theme' => 'primary',
            'logo' => asset('assets/images/2026/awards/best-workplace.webp'),
            'logo_alt' => 'Inc Best Workplaces',
            'title' => 'INC BEST WORKPLACES 2025',
            'description' => 'June 2025',
            'url' => 'https://www.inc.com/best-workplaces',
        ],
        [
            'theme' => 'secondary',
            'logo' => asset('assets/images/2026/awards/inc-reginals.webp'),
            'logo_alt' => 'Inc Regionals',
            'title' => 'INC REGIONALS SOUTHEAST - APRIL 2025',
            'description' => 'Rank 39',
            'url' => 'https://www.inc.com/profile/occams-advisory',
        ],
        [
            'theme' => 'primary',
            'logo' => 'https://occamsadvisory.com/wp-content/uploads/2023/09/fortune-new.webp',
            'logo_alt' => "Fortune America's Most Innovative Companies",
            'title' => "FORTUNE AMERICA'S",
            'description' => "Occams Advisory Earns Spot on Fortune's, April 2026 - Most Innovative Company",
            'url' => 'https://fortune.com/ranking/americas-most-innovative-companies/',
        ],
        [
            'theme' => 'secondary',
            'logo' => asset('assets/images/2026/awards/gold-award.webp'),
            'logo_alt' => 'Gold Stevie Award',
            'title' => 'GOLD STEIVE AWARD APRIL 2026',
            'description' => 'Occams Advisory wins GOLD STEVIE®award for Business & Professional Services. - April 2026',
            'url' =>
                'https://sales.stevieawards.com/Awards/SASCS-Winners/customer-service-success-category-winners/#:~:text=for%20Health%20Equity-,Occams%20Advisory,-INC%2C%20Sarasota%2C%20Florida',
        ],
        [
            'theme' => 'primary',
            'logo' => asset('assets/images/2026/awards/steive-awrad.webp'),
            'logo_alt' => 'The Stevie Awards for Sales and Customer Service',
            'title' => 'BRONZE STEIVE AWARD FEB 2026',
            'description' => 'Achievement in Customer Service Success - Business Service Industries',
            'url' =>
                'https://sales.stevieawards.com/Awards/SASCS-Winners/customer-service-success-category-winners/#:~:text=for%20Health%20Equity-,Occams%20Advisory,-INC%2C%20Sarasota%2C%20Florida',
        ],
    ];

@endphp

<style>
    .linear-background {
        background: linear-gradient(124.07deg, #EF6A24 19.79%, #F99D3C 88.53%);
    }

    .linear-background-secondary {
        background: linear-gradient(137.3deg, #FFA169 12.56%, #F16A1A 104.12%);
    }

    .linear-bg-primary {
        background: radial-gradient(91.5% 69.17% at 100% 69.17%, #CDEFFF 0%, #FBFBFB 100%);
    }

    .linear-bg-secondary {
        background: radial-gradient(97.86% 73.98% at 100% 26.02%, #FFDDCC 0%, #FBFBFB 100%);
    }

    .view-all-link {
        color: #F36B21;
        text-decoration: underline;
    }

    /* ── Marquee ──────────────────────────────────────────────── */
    .marquee-mask {
        overflow: hidden;
        -webkit-mask-image: linear-gradient(to right, transparent 0%, #000 15%);
        mask-image: linear-gradient(to right, transparent 0%, #000 15%);
        -webkit-mask-repeat: no-repeat;
        mask-repeat: no-repeat;
        -webkit-mask-size: 100% 100%;
        mask-size: 100% 100%;
    }

    .marquee {
        display: flex;
        width: max-content;
        animation: marquee 15s linear infinite;
        will-change: transform;
    }

    .marquee:hover {
        animation-play-state: paused;
    }

    .marquee-group {
        display: flex;
        gap: 24px;
        flex-shrink: 0;
        padding-right: 24px;

    }

    @keyframes marquee {
        from {
            transform: translate3d(0, 0, 0);
        }

        to {
            transform: translate3d(-50%, 0, 0);
        }
    }

    /* ── Award cards ──────────────────────────────────────────── */
    .awards-slider-card {
        width: 328px;
        height: 328px;
        flex-shrink: 0;
        border-radius: 32px;
        padding: 48px 40px 40px;
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
    }

    .awards-slider-card__logo {
        height: 72px;
        width: auto;
        max-width: 100%;
        display: block;
        object-fit: contain;
        object-position: left center;
        margin-bottom: 24px;
    }

    .awards-slider-card__eyebrow {
        color: #242424;
        text-transform: uppercase;
        margin-top: 0;
        margin-bottom: 0;
    }

    .awards-slider-card__line {
        height: 1px;
        background: #00000040;
        margin: 20px 0;
    }

    .awards-slider-card__description {
        color: #555555;
        margin: 0;
    }

    @media (max-width: 767.98px) {
        .awards-slider-card {
            width: 290px;
            height: 290px;
            border-radius: 28px;
            padding: 40px 32px 34px;
        }

        .awards-slider-card__logo {
            height: 56px;
            margin-bottom: 20px;
        }

        .awards-slider-card__line {
            margin: 16px 0;
        }
    }
</style>

<section class="container overflow-hidden">
    <div class="d-none d-lg-flex justify-content-end">
        <a href="{{ url('awards') }}" class="view-all-link page-nav">View All</a>
    </div>

    <div class="row align-items-center mt-3 gx-5">
        <div class="col-lg-3 col-12 text-center">
            <img src="{{ asset('assets/images/2026/awards-honours.svg') }}" alt="Awards & Honours"
                class="d-none d-lg-flex justify-content-start img-fluid">

            <img src="{{ asset('assets/images/2026/awards-honours.svg') }}" alt="Awards & Honours"
                class="d-inline-block d-lg-none img-fluid">
        </div>

        <div class="col-lg-9 col-12">
            <div class="position-relative overflow-hidden mt-lg-0 mt-5">
                <div class="marquee-mask position-relative overflow-hidden">
                    <div class="marquee">
                        <div class="marquee-group">
                            @foreach ($awardCards as $card)
                                <a href="{{ $card['url'] }}" target="_blank" rel="noopener noreferrer"
                                    class="awards-slider-card linear-bg-{{ $card['theme'] }} text-decoration-none">
                                    <img class="awards-slider-card__logo" src="{{ $card['logo'] }}"
                                        alt="{{ $card['logo_alt'] }}">
                                    <h3 class="awards-slider-card__eyebrow eyebrow">{{ $card['title'] }}</h3>
                                    <div class="awards-slider-card__line"></div>
                                    <p class="awards-slider-card__description caption">{{ $card['description'] }}</p>
                                </a>
                            @endforeach
                        </div>

                        <div class="marquee-group" aria-hidden="true">
                            @foreach ($awardCards as $card)
                                <a href="{{ $card['url'] }}" target="_blank" rel="noopener noreferrer"
                                    class="awards-slider-card linear-bg-{{ $card['theme'] }} text-decoration-none">
                                    <img class="awards-slider-card__logo" src="{{ $card['logo'] }}"
                                        alt="{{ $card['logo_alt'] }}">
                                    <h3 class="awards-slider-card__eyebrow eyebrow">{{ $card['title'] }}</h3>
                                    <div class="awards-slider-card__line"></div>
                                    <p class="awards-slider-card__description caption">{{ $card['description'] }}</p>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="d-flex d-lg-none justify-content-center mt-4 pt-3">
        <a href="{{ url('awards') }}" class="view-all-link page-nav">View All</a>
    </div>
</section>
