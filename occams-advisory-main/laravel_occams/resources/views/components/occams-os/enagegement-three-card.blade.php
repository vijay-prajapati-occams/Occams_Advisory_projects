@props([
    'models' => [],
    'id' => 'engagement-models-section',
    'eyebrow' => 'ENGAGEMENT MODELS',
    'heading' => 'Three Ways To Engage',
    'description' => 'No single engagement model fits every client. Some relationships begin with a transaction. Others evolve into long-term operating partnerships. The structure follows the work.',
])

@once
    @push('top_css')
        <style>
            #engagement-models-section {
                scroll-margin-top: 11rem;
            }

            #engagement-models-section .section-kicker {
                display: block;
                font-weight: 700;
                color: #F36B32;
                margin: 0;
                letter-spacing: 0.14rem;
            }

            #engagement-models-section .section-title {
                font-weight: 700;
                color: #0B1332;
                margin: 0;
            }

            #engagement-models-section .section-desc {
                color: #4F576B;
                font-weight: 400;
                margin: 0;
                margin-left: auto;
            }

            #engagement-models-section .service-card {
                border-radius: 22px;
                position: relative;
                display: flex;
                flex-direction: column;
                height: auto;
            }

            #engagement-models-section .service-card-column {
                align-self: flex-start;
                height: stretch;
            }

            #engagement-models-section .service-img-wrap {
                overflow: hidden;
                border-radius: 22px 22px 0 0;
                flex-shrink: 0;
            }

            #engagement-models-section .service-img {
                width: 100%;
                object-fit: cover;
                display: block;
                transition: transform 0.45s ease;
            }

            #engagement-models-section .service-card:hover .service-img {
                transform: scale(1.06);
            }

            #engagement-models-section .service-img.is-hidden {
                display: none;
            }

            #engagement-models-section .service-card-content {
                padding: 25px;
                border-radius: 16px;
                margin-top: -22px;
                position: relative;
                z-index: 2;
                flex: 1 0 auto;
                box-shadow: 0px 150px 42px 0px #00000000;
            }

            #engagement-models-section .bg-light-blue {
                background: #DCF5FF;
            }

            #engagement-models-section .bg-light-peach {
                background: #FFE8DC;
            }

            #engagement-models-section .service-card h3 {
                color: #0B1332;
            }

            #engagement-models-section .service-card h6 {
                color: #F36B32;
            }

            #engagement-models-section .service-divider {
                width: 100%;
                height: 1px;
                background: #DB632180;
                margin: 10px 0 16px 0;
            }

            #engagement-models-section .service-card p {
                color: #2F3A4F;
            }

            #engagement-models-section .engagement-box {
                background: #0788BE;
                padding: 40px 40px 0px 40px;
                color: #FFF;
                position: relative;
                overflow: hidden;
                max-height: 85px;
                transition: max-height 0.45s ease-in;
                margin-top: -25px;
                border-bottom-left-radius: 20px;
                border-bottom-right-radius: 20px;
                flex-shrink: 0;
            }

            #engagement-models-section .engagement-box.active {
                max-height: 600px;
                transition: max-height 0.45s ease-in;
            }

            #engagement-models-section .engagement-content {
                opacity: 0;
                transform: translateY(-10px);
                transition: all 0.35s ease;
                padding: 10px 0px 0px 0px;
            }

            #engagement-models-section .engagement-box.active .engagement-content {
                opacity: 1;
                transform: translateY(0);
            }

            #engagement-models-section .engagement-content ul {
                padding-left: 0;
                margin: 0;
                list-style: none;
                margin-bottom: 40px;
            }

            #engagement-models-section .engagement-content li {
                position: relative;
                color: #CDEFFF;
                margin-bottom: 5px;
                padding-left: 15px;
            }

            #engagement-models-section .engagement-content li::before {
                content: "";
                position: absolute;
                left: 0;
                top: 9px;
                width: 5px;
                height: 5px;
                background: #ffffff;
                border-radius: 50%;
            }

            #engagement-models-section .toggle-btn {
                position: absolute;
                right: 30px;
                bottom: -15px;
                width: 36px;
                height: 36px;
                border-radius: 50%;
                background: #C2EDFF;
                border: none;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            #engagement-models-section .toggle-icon {
                width: 15px;
                transition: transform 0.4s ease;
            }

            #engagement-models-section .engagement-box:not(.active)+.toggle-btn .toggle-icon {
                transform: rotate(180deg);
            }

            #engagement-models-section .engagement-box.active+.toggle-btn .toggle-icon {
                transform: rotate(0deg);
            }

            @media (max-width: 767.98px) {
                #engagement-models-section {
                    scroll-margin-top: 7rem;
                }

                #engagement-models-section .service-card-column {
                    margin-bottom: 30px;
                }

                #engagement-models-section .service-card-column:last-child {
                    margin-bottom: 0;
                }

                #engagement-models-section .service-img {
                    height: 280px;
                }

                #engagement-models-section .service-card-content {
                    padding: 28px 24px;
                }

                #engagement-models-section .engagement-box {
                    padding: 28px 24px 23px 24px;
                }

                #engagement-models-section .toggle-btn {
                    width: 46px;
                    height: 46px;
                    bottom: -23px;
                }
            }
        </style>
    @endpush
@endonce

<section id="{{ $id }}" class="container" data-engagement-models>
    <div class="row align-items-end gx-4 mb-5">
        <div class="col-lg-6">
            <span class="section-kicker body-text-5">{{ $eyebrow }}</span>
            <h2 class="section-title heading-3">{{ $heading }}</h2>
        </div>

        <div class="col-lg-6">
            <p class="section-desc body-text">
                {{ $description }}
            </p>
        </div>
    </div>

    <div class="row align-items-start">
        @foreach ($models as $model)
            <div class="col-lg-4 col-md-6 service-card-column">
                <div class="service-card">
                    <div class="service-img-wrap">
                        <img src="{{ $model['image'] }}" alt="{{ $model['imageAlt'] }}" class="service-img"
                            onerror="this.style.display='none'">
                    </div>

                    <div
                        class="service-card-content {{ $model['bodyClass'] === 'engagement-card__body--peach' ? 'bg-light-peach' : 'bg-light-blue' }}">
                        <h3 class="heading-lite mb-0">{{ $model['title'] }}</h3>
                        <h6 class="headline-h6 mb-0 mt-1">
                            {{ $model['subtitle'] }}
                        </h6>

                        <div class="service-divider"></div>

                        <p class="body-text mb-0">
                            {{ $model['description'] }}
                        </p>
                    </div>

                    <div class="engagement-box {{ !empty($model['isOpen']) ? 'active' : '' }}">
                        <h6 class="headline-h6 mb-0 text-white">Engagement</h6>

                        <div class="engagement-content">
                            <ul class="mt-3 body-small">
                                @foreach ($model['items'] as $engagementItem)
                                    <li>{{ $engagementItem }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <button class="toggle-btn" type="button" aria-label="Toggle engagement details">
                        <img src="{{ asset('assets/images/2026/arrow-up.png') }}" alt="Toggle" class="toggle-icon">
                    </button>
                </div>
            </div>
        @endforeach
    </div>
</section>

@once
    @push('bottom_script')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const cards = document.querySelectorAll('[data-engagement-models] .service-card');
                const desktopMediaQuery = window.matchMedia('(min-width: 992px)');

                function closeAllCards() {
                    cards.forEach((card) => {
                        card.querySelector('.engagement-box')?.classList.remove('active');
                    });
                }

                cards.forEach((card) => {
                    const button = card.querySelector('.toggle-btn');
                    const box = card.querySelector('.engagement-box');
                    if (!button || !box) return;

                    button.addEventListener('mouseenter', function() {
                        if (!desktopMediaQuery.matches) return;

                        closeAllCards();
                        box.classList.add('active');
                    });

                    card.addEventListener('mouseleave', function() {
                        if (!desktopMediaQuery.matches) return;
                        box.classList.remove('active');
                    });

                    button.addEventListener('click', function(event) {
                        if (desktopMediaQuery.matches) {
                            event.preventDefault();
                            return;
                        }

                        const isOpen = box.classList.contains('active');

                        closeAllCards();

                        if (!isOpen) {
                            box.classList.add('active');
                        }
                    });
                });
            });
        </script>
    @endpush
@endonce
