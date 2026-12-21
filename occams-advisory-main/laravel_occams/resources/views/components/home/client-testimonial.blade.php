@php
    $testimonials = [
        [
            'quote' =>
                'Using Clever has revolutionized how we manage tasks and collaborate as a team. Its intuitive design and powerful features have significantly boosted our productivity and efficiency.',
            'name' => 'Anderson Trode',
            'role' => 'Founder & CEO',
            'bg' => '#f3f3f3',
        ],
        [
            'quote' =>
                'Working with Occams was a fantastic experience. They were excellent communicators and came through on all of their promises. I was a little skeptical at first, as I am sure most people were, but they delivered!',
            'name' => 'Rye Nazarian',
            'role' => 'Chief Marketing',
            'bg' => '#ffe4d5',
        ],
        [
            'quote' =>
                "Did exactly what they said they would do and they got us all this money that we didn't even know about. Very easy and pleasant experience.",
            'name' => 'Jeremy Henri',
            'role' => 'Co-founder & CTO',
            'bg' => '#d7f1ff',
        ],
        [
            'quote' =>
                'All representatives were very knowledgeable and customer service oriented. I felt they wanted to assist me and ensure my needs were met. All my questions and concerns were addressed in a caring and professional manner.',
            'name' => 'Bennie O Brooks',
            'role' => 'Business Owner',
            'bg' => '#f3f3f3',
        ],
        [
            'quote' =>
                'The company was clear in what they needed from us to get the application submitted, and they handled the rest. They do not get paid until you do.',
            'name' => 'Susan Szymborski',
            'role' => 'Operations Lead',
            'bg' => '#ffe4d5',
        ],
        [
            'quote' =>
                'Great experience. All of the people I worked with were very professional and prompt in answering all the questions I had. Great job to everyone involved.',
            'name' => 'Bill Wegleitner',
            'role' => 'Managing Partner',
            'bg' => '#d7f1ff',
        ],
    ];
@endphp

@push('top_css')
    <style>


        .testimonial-slider-revamp {
            margin: 0 -16px;
        }

        .testimonial-slide-item {
            padding: 0 16px;
        }

        .client-testimonial-inner-box {
            height: 100%;
            padding: 42px 38px 34px;
            border-radius: 32px;
            display: flex;
            flex-direction: column;
            color: #111425;
        }

        .client-testimonial-inner-box-image {
            margin-bottom: 28px;
            line-height: 1;
        }

        .client-testimonial-inner-box-image span {
            display: inline-block;
            font-size: 104px;
            line-height: .68;
            font-weight: 800;
            letter-spacing: -8px;
            color: #111425;
        }

        .client-testimonial-content {
            flex: 1 1 auto;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .client-testimonial-content h1 {
            margin-bottom: 0;
            color: #15192c;
        }

        .client-testimonial-author {
            margin-top: 34px;
        }

        .client-testimonial-author h6 {
            margin-bottom: 4px;
            color: #15192c;
        }

        .client-testimonial-author p {
            margin-bottom: 0;
            font-size: 16px;
            line-height: 1.45;
            color: #2c3148;
        }

        .trust-pilot-link {
            margin-top: 28px;
            color: #15192c !important;
            text-decoration: none;
        }

        .trust-pilot-info {
            display: flex;
            align-items: center;
            gap: 18px;
            flex-wrap: wrap;
        }

        .trust-pilot-label,
        .trust-pilot-rating {
            margin-bottom: 0;
            font-size: 18px;
            line-height: 1.2;
            color: #15192c;
        }

        .trust-pilot-label {
            font-weight: 500;
        }

        .trust-pilot-stars {
            width: 130px;
            max-width: 100%;
        }

        .client-testimonial-section .slider-controls {
            display: flex;
            justify-content: center;
            margin-top: 2rem;
        }

        .client-testimonial-section .slider-arrows {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.5rem;
            width: fit-content;
            margin-left: auto;
            margin-right: auto;
            border-radius: 999px;
            background: #f2f2f2;
        }

        .client-testimonial-section .slider-btn {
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

        .client-testimonial-section .js-testi-prev {
            border-radius: 999px;
        }

        .client-testimonial-section .js-testi-next {
            border-radius: 999px;
        }

        .client-testimonial-section .slider-btn:hover {
            background: rgba(255, 255, 255, 0.72);
            color: #000;
        }

        .client-testimonial-section .slider-btn.slick-disabled {
            color: #d0d0d0;
            opacity: 1;
            cursor: default;
        }

        .testimonial-slider-revamp .slick-track {
            display: flex !important;
        }

        .testimonial-slider-revamp .slick-slide {
            height: inherit !important;
        }

        .testimonial-slider-revamp .slick-slide>div,
        .testimonial-slide-item {
            height: 100%;
        }

        .body-text-3 {
            line-height: normal !important;
        }

        @media screen and (max-width: 1399px) {
            .client-testimonial-inner-box {
                height: 100%;
                padding: 38px 32px 30px;
            }

            .client-testimonial-content h1 {
                font-size: 22px;
            }
        }

        @media screen and (max-width: 991px) {

            .testimonial-slider-revamp {
                margin: 0 -10px;
            }

            .testimonial-slide-item {
                padding: 0 10px;
            }

            .client-testimonial-inner-box {
                height: 100%;
            }
        }

        @media screen and (max-width: 767px) {

            .client-testimonial-inner-box {
                height: 100%;
                padding: 32px 24px 28px;
                border-radius: 24px;
            }

            .client-testimonial-inner-box-image {
                margin-bottom: 20px;
            }

            .client-testimonial-inner-box-image span {
                font-size: 82px;
            }

            .client-testimonial-content h1 {
                font-size: 20px;
                line-height: 1.5;
            }

            .client-testimonial-author {
                margin-top: 28px;
            }

            .client-testimonial-author h6 {
                font-size: 22px;
            }

            .trust-pilot-info {
                gap: 12px;
            }

            .trust-pilot-label,
            .trust-pilot-rating {
                font-size: 16px;
            }

            .trust-pilot-stars {
                width: 116px;
            }

            .client-testimonial-section .slider-controls {
                margin-top: 30px;
            }

            .client-testimonial-section .slider-arrows {
                padding: 0.35rem;
            }

            .client-testimonial-section .slider-btn {
                width: 3.35rem;
                height: 3.35rem;
                font-size: 1.7rem;
            }
        }
    </style>
@endpush

<section class="client-testimonial-section">
    <div class="container">
        <div class="row">
            <div class="col-md-12 the-occams-way text-center home-globally">
                <h1 class="heading-3">
                    <span class="" data-aos="zoom-in-up" data-aos-duration="1000">What Our Clients Say</span>
                </h1>

            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="testimonial-slider-revamp">
                    @foreach ($testimonials as $testimonial)
                        <div class="testimonial-slide-item">
                            <div class="client-testimonial-inner-box" style="background: {{ $testimonial['bg'] }};">
                                <div class="client-testimonial-inner-box-image" aria-hidden="true">
                                    {{-- <span>&ldquo;</span> --}}
                                    <img src="./assets/images/2026/testimonial-vector.svg" alt="Testimonial Vector">
                                </div>

                                <div class="client-testimonial-content">
                                    <h1 class="body-large">{{ $testimonial['quote'] }}</h1>

                                    <div class="client-testimonial-author">
                                        <h6 class="headline-h6">{{ $testimonial['name'] }}</h6>
                                        <p>{{ $testimonial['role'] }}</p>
                                    </div>
                                </div>

                                <a class="trust-pilot-link" href="https://www.trustpilot.com/review/occamsadvisory.com"
                                    target="_blank" rel="noopener">
                                    <div class="trust-pilot-info">
                                        <p class="trust-pilot-label">Trustpilot</p>
                                        <img class="trust-pilot-stars" src="./assets/images/star4.svg"
                                            alt="Five star rating on Trustpilot">
                                        <p class="trust-pilot-rating">4.4 | 43 review</p>
                                    </div>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="slider-controls">
                    <div class="slider-arrows">
                        <button type="button" class="slider-btn js-testi-prev" aria-label="Previous testimonial">
                            <i style="font-size:20px;" class="fa-solid fa-chevron-left"></i>
                        </button>
                        <button type="button" class="slider-btn js-testi-next" aria-label="Next testimonial">
                            <i style="font-size:20px;" class="fa-solid fa-chevron-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@push('bottom_script')
    <script>
        $(function() {
            const $slider = $('.testimonial-slider-revamp');

            if (!$slider.hasClass('slick-initialized')) {
                $slider.slick({
                    infinite: true,
                    autoplay: true,
                    autoplaySpeed: 4000,
                    speed: 700,
                    arrows: false,
                    dots: false,
                    slidesToShow: 3,
                    slidesToScroll: 1,
                    responsive: [{
                            breakpoint: 1200,
                            settings: {
                                slidesToShow: 2,
                                slidesToScroll: 1
                            }
                        },
                        {
                            breakpoint: 768,
                            settings: {
                                slidesToShow: 1,
                                slidesToScroll: 1
                            }
                        }
                    ]
                });
            }

            $('.js-testi-prev').on('click', function() {
                $slider.slick('slickPrev');
            });

            $('.js-testi-next').on('click', function() {
                $slider.slick('slickNext');
            });
        });
    </script>
@endpush
