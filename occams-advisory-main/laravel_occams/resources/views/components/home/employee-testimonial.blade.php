@php
    $employees = [
        [
            'quote' => 'What stood out to me at Occams was the trust placed in people early on. I found myself contributing beyond my immediate role, and that ownership continually expanded my perspective.',
            'name' => 'Steven Miltonberg',
            'role' => 'AVP - Client Relations',
            'photo' => 'https://occamsadvisory.com/blog/wp-content/uploads/2024/06/tmp_1718899070109.webp',
            'bg' => '#f3f3f3',
        ],
        [
            'quote' => 'One of the most rewarding aspects of my journey at Occams has been the people. Every challenge becomes a shared effort, and every project creates space for growth.',
            'name' => 'Maria Antonio',
            'role' => 'AVP - Client Relations',
            'photo' => 'https://occamsadvisory.com/blog/wp-content/uploads/2025/01/Maria-Antonio_IMG_11zon.webp',
            'bg' => '#ffe4d5',
        ],
        [
            'quote' => 'At Occams, client success extends beyond outcomes. It is built through trust, meaningful relationships, and a shared commitment to creating lasting impact.',
            'name' => 'Llajaira Soto',
            'role' => 'AVP - Client Success',
            'photo' => 'https://occamsadvisory.com/blog/wp-content/uploads/2025/01/Llajaira-Soto_IMG_1_11zon.webp',
            'bg' => '#d7f1ff',
        ],
        [
            'quote' => 'The flexibility at Occams has allowed me to create a stronger balance between work and family life. That support has made a meaningful difference in my everyday experience.',
            'name' => 'Jesse Westfall',
            'role' => 'Associate - Client Relations',
            'photo' => 'https://occamsadvisory.com/blog/wp-content/uploads/2024/06/Jesse-Westfall.webp',
            'bg' => '#f3f3f3',
        ],
        [
            'quote' => 'Occams has given me exposure to diverse perspectives and conversations. The variety of experiences continually challenges me and keeps learning dynamic.',
            'name' => 'Peter Braganza',
            'role' => 'Associate - Client Relations',
            'photo' => 'https://occamsadvisory.com/blog/wp-content/uploads/2024/06/Me-b-color.webp',
            'bg' => '#ffe4d5',
        ],
        [
            'quote' => 'The work at Occams consistently brings new challenges, and with them, new opportunities to grow. Each experience adds depth to both my skills and perspective.',
            'name' => 'Radhika Garg',
            'role' => 'Analyst - Finance & Accounting',
            'photo' => 'https://occamsadvisory.com/blog/wp-content/uploads/2024/06/Radhika-Garg.webp',
            'bg' => '#d7f1ff',
        ],
        [
            'quote' => 'I joined Occams seeking professional experience and discovered much more. The exposure and learning have shaped both my growth and the way I approach my work.',
            'name' => 'Soniya Ghosh',
            'role' => 'Associate - HCMI',
            'photo' => 'https://occamsadvisory.com/blog/wp-content/uploads/2024/06/Soniya-Ghosh-3.webp',
            'bg' => '#f3f3f3',
        ],
    ];
@endphp

@push('top_css')
    <style>


        .employee-testimonial-slider {
            margin: 0 -16px;
        }

        .employee-testimonial-slide-item {
            padding: 0 16px;
        }

        .employee-testimonial-inner-box {
            height: 100%;
            padding: 42px 38px 34px;
            border-radius: 32px;
            display: flex;
            flex-direction: column;
            color: #111425;
        }

        .employee-testimonial-card-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 12px;
        }

        .employee-testimonial-photo {
            flex: 0 0 auto;
            line-height: 1;
        }

        .employee-testimonial-photo img {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            object-fit: cover;
            object-position: top center;
            display: block;
        }

        .employee-testimonial-quote-mark {
            flex: 0 0 auto;
            line-height: 1;
        }

        .employee-testimonial-quote-mark img {
            width: 50px;
            max-width: 100%;
            display: block;
        }

        .employee-testimonial-content {
            flex: 1 1 auto;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .employee-testimonial-content h1 {
            margin-bottom: 0;
            color: #15192c;
        }

        .employee-testimonial-author {
            margin-top: 34px;
        }

        .employee-testimonial-author h6 {
            margin-bottom: 4px;
            color: #15192c;
        }

        .employee-testimonial-author p {
            margin-bottom: 0;
            font-size: 16px;
            line-height: 1.45;
            color: #2c3148;
        }

        .employee-testimonial-slider .slick-track {
            display: flex !important;
        }

        .employee-testimonial-slider .slick-slide {
            height: inherit !important;
        }

        .employee-testimonial-slider .slick-slide > div,
        .employee-testimonial-slide-item {
            height: 100%;
        }

        .employee-testimonial-section .body-text-3 {
            line-height: 1.6 !important;
        }

        .employee-testimonial-section .slider-controls {
            display: flex;
            justify-content: center;
            margin-top: 2rem;
        }

        .employee-testimonial-section .slider-arrows {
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

        .employee-testimonial-section .slider-btn {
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

        .employee-testimonial-section .js-emp-prev {
            border-radius: 999px;
        }

        .employee-testimonial-section .js-emp-next {
            border-radius: 999px;
        }

        .employee-testimonial-section .slider-btn:hover {
            background: rgba(255, 255, 255, 0.72);
            color: #000;
        }

        .employee-testimonial-section .slider-btn.slick-disabled {
            color: #d0d0d0;
            opacity: 1;
            cursor: default;
        }

        @media screen and (max-width: 1399px) {
            .employee-testimonial-inner-box {
                padding: 38px 32px 30px;
            }

            .employee-testimonial-quote-mark img {
                width: 40px;
            }


        }

        @media screen and (max-width: 991px) {
            .employee-testimonial-section {
                padding: 72px 0;
            }

            .employee-testimonial-slider {
                margin: 0 -10px;
            }

            .employee-testimonial-slide-item {
                padding: 0 10px;
            }
        }

        @media screen and (max-width: 767px) {
            .employee-testimonial-section {
                padding: 56px 0;
            }

            .employee-testimonial-inner-box {
                padding: 32px 24px 28px;
                border-radius: 24px;
            }

            .employee-testimonial-card-head {
                margin-bottom: 10px;
            }

            .employee-testimonial-photo img {
                width: 60px;
                height: 60px;
            }

            .employee-testimonial-quote-mark img {
                width: 30px;
            }

          

            .employee-testimonial-author {
                margin-top: 28px;
            }

            .employee-testimonial-author h6 {
                font-size: 22px;
            }

            .employee-testimonial-section .slider-arrows {
                padding: 0.35rem;
            }

            .employee-testimonial-section .slider-btn {
                width: 3.35rem;
                height: 3.35rem;
                font-size: 1.7rem;
            }
        }
    </style>
@endpush

<section class="employee-testimonial-section section">
    <div class="container">
        <div class="row">
            <div class="col-md-12 the-occams-way text-center home-globally">
                <h1 class="heading-3">
                    <span data-aos="zoom-in-up" data-aos-duration="1000">Employee Testimonials</span>
                </h1>
                <p class="para_cal caption-2" data-aos="zoom-in-up" data-aos-duration="1000" data-aos-delay="250">Genuine Insights into Our Workplace Culture</p>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="employee-testimonial-slider">
                    @foreach ($employees as $employee)
                        <div class="employee-testimonial-slide-item">
                            <div class="employee-testimonial-inner-box" style="background: {{ $employee['bg'] }};">
                                <div class="employee-testimonial-card-head">

                                    <div class="employee-testimonial-quote-mark" aria-hidden="true">
                                        <img src="./assets/images/2026/testimonial-vector.svg" alt="">
                                    </div>
                                    <div class="employee-testimonial-photo">
                                        <img src="{{ $employee['photo'] }}" alt="{{ $employee['name'] }}">
                                    </div>


                                </div>

                                <div class="employee-testimonial-content">
                                    <h1 class="body-large">{{ $employee['quote'] }}</h1>

                                    <div class="employee-testimonial-author">
                                        <h6 class="headline-h6">{{ $employee['name'] }}</h6>
                                        <p>{{ $employee['role'] }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="slider-controls">
                    <div class="slider-arrows">
                        <button type="button" class="slider-btn js-emp-prev" aria-label="Previous testimonial">
                            <i style="font-size:20px;" class="fa-solid fa-chevron-left"></i>
                        </button>
                        <button type="button" class="slider-btn js-emp-next" aria-label="Next testimonial">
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
            const $slider = $('.employee-testimonial-slider');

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
                    responsive: [
                        {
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

            $('.js-emp-prev').on('click', function() {
                $slider.slick('slickPrev');
            });

            $('.js-emp-next').on('click', function() {
                $slider.slick('slickNext');
            });
        });
    </script>
@endpush
