@push('top_css')
    <style>
        .testi-card p {
            font-size: 14px;
            color: #979797;
            text-align: left;
            line-height: 22px;
            font-weight: 200;
            margin-bottom: 0px;
            padding-bottom: 5px;
        }

        .testi-card h1 {
            font-size: 18px;
            color: #000000;
            text-align: left;
            line-height: 28px;
            font-weight: 500;
            /* padding-bottom: 30px; */
        }

        .testi-card h2 {
            font-size: 18px;
            color: #000000;
            text-align: left;
            line-height: 28px;
            font-weight: 700;
            /* padding-bottom: 30px; */
        }

        .testi-card {
            background-color: #FFFFFF;
            border-radius: 30px;
            box-shadow: none;
            /* height: 378px !important; */
            /* width: 342px !important; */
            padding: 0px 30px;
            box-sizing: border-box;
            border: 1px solid #D5D5D5;
            text-wrap: pretty;
        }

        .testi-card img {
            border-radius: 50%;
            height: 64px;
            width: 64px;
        }


        /* Custom styles for pseudo-dots */
        .slick-slider {
            position: relative;
        }

        .slick-slider .slick-dots::before {
            content: "";
            position: absolute;
            bottom: 10px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
        }

        .slick-slider .slick-dots li {
            margin: 0 2px !important;
            width: 10px;
            height: 10px;
            background-color: #ccc;
            border-radius: 50%;
            transition: background-color 0.3s ease;
        }

        .slick-slider .slick-dots li.slick-active {
            background-color: #FF6A00;
            min-width: 25px;
            border-radius: 5px;
            height: 9px;
        }

        .slick-slider .slick-dots li {
            width: 9px;
            height: 10px;

        }

        .test-row .slick-dots li {
            margin: 0 4px !important;
        }

        .slick-dots li button:before {
            font-family: 'slick';
            font-size: 6px;
            line-height: 20px;
            position: absolute;
            top: 0;
            left: 0;
            width: 20px;
            height: 20px;
            content: '•';
            text-align: center;
            opacity: .25;
            color: unset !important;
            -webkit-font-smoothing: antialiased;
        }

        .slick-slide {
            margin: 0px 15px 0px 15px !important;
        }

        /* .five-line {
            display: -webkit-box;
            -webkit-line-clamp: 7;
            -webkit-box-orient: vertical !important;
            overflow: hidden;
        } */
    </style>

    <style>
        .swiper {
            width: 100%;
            padding-top: 50px;
            padding-bottom: 50px;
            position: relative;
        }

        .swiper-slide {
            background-position: center;
            background-size: cover;
            width: 400px;
            border-radius: 10px;
            height: 100%;
            background: #0087bd;
            opacity: 70%;
            box-shadow: 0 15px 50px #0087bd(0, 0, 0, 0.2);
            filter: blur(4px);
        }

        .swiper-slide-active {
            filter: blur(0px);
            opacity: 100%;
        }

        .swiper-slide img {
            display: block;
            width: 100%;
        }

        .testi-section {
            background-color: #F1F1F1;
        }

        .swiper-3d .swiper-slide-shadow-left,
        .swiper-3d .swiper-slide-shadow-right {
            background-image: none;
        }


        .testm-quote-img {
            display: flex;
            justify-content: right;
        }

        .testm-quote-img img {
            width: 50px;
        }

        .testm-detail-img img {
            width: 64px;
            height: 64px;
            border-radius: 50%;
        }

        .test-detail-info h1 {
            color: #0087bd;
            text-align: left;
        }

        .test-detail-info h2 {
            color: #000000;
            text-align: left;
        }

        .testm-details {
            display: flex;
            /* justify-content: space-between; */
        }

        .new-testim-box {
            padding: 20px 20px 20px 30px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 400px;
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            /* box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1); */
        }

        .test-detail-info {
            padding-left: 20px;
        }
    </style>
@endpush



{{-- new slider  --}}

<div class="container">
    <div class="row">
        <div class="col-md-12  text-center home-globally">
            <h1>
                <span class="new-color heading-3" data-aos="zoom-in-up" data-aos-duration="1000">Employee Testimonials</span>
            </h1>
            <p class="para_cal d" data-aos="zoom-in-up" data-aos-duration="1000" data-aos-delay="250">Genuine Insights
                into
                Our Workplace Culture</p>
        </div>
    </div>
</div>

<section class="testi-section mt-4">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="swiper mySwiper">
                    <div class="swiper-wrapper">

                        {{-- Llajaira Soto  --}}

                        <div class="swiper-slide">
                            <div class="new-testim-box">
                                <div class="testm-quote-img">
                                    <img src="https://occamsadvisory.com/wp-content/uploads/2023/09/right-quote.png"
                                        alt="quotes">
                                </div>
                                <div class="tesmt-content">
                                    <p class="five-line caption-2">The company's values of trustworthiness, reliability, and continuous improvement shape my work daily. I take ownership of commitments, deliver high-quality results, and collaborate with colleagues to drive success, while fostering client achievement and growth.
                                    </p>
                                </div>
                                <div class="testm-details">
                                    <div class="testm-detail-img">
                                        <img src="https://occamsadvisory.com/blog/wp-content/uploads/2024/06/Llajaira-Soto_IMG_1.webp"
                                            alt="soto">
                                    </div>
                                    <div class="test-detail-info">
                                        <h1 class="subheadline_medium ">- Llajaira Soto</h1>
                                        <h2 class="caption-2">AVP - Client Success</h2>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Soniya Ghosh  --}}

                        <div class="swiper-slide">
                            <div class="new-testim-box">
                                <div class="testm-quote-img">
                                    <img src="https://occamsadvisory.com/wp-content/uploads/2023/09/right-quote.png"
                                        alt="quotes">
                                </div>
                                <div class="tesmt-content">
                                    <p class="five-line caption-2">"Occams Advisory has offered me valuable
                                        opportunities to grow in my field, shaping my personality and outlook. The
                                        exceptional leadership here has played a key role in my professional
                                        development, helping me advance in various aspects of my career."
                                    </p>
                                </div>
                                <div class="testm-details">
                                    <div class="testm-detail-img">
                                        <img src="https://occamsadvisory.com/blog/wp-content/uploads/2024/06/Soniya-Ghosh-3.webp"
                                            alt="" height="118" width="157">
                                    </div>
                                    <div class="test-detail-info">
                                        <h1 class="subheadline_medium ">- Soniya Ghosh</h1>
                                        <h2 class="caption-2">Associate - HCMI</h2>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Radhika Garg  --}}

                        <div class="swiper-slide">
                            <div class="new-testim-box">
                                <div class="testm-quote-img">
                                    <img src="https://occamsadvisory.com/wp-content/uploads/2023/09/right-quote.png"
                                        alt="quotes">
                                </div>
                                <div class="tesmt-content">
                                    <p class="five-line caption-2">The company meets my expectations with its positive
                                        work culture, strong dedication, challenging environment, and continuous
                                        learning opportunities, which keep us motivated and engaged.
                                    </p>
                                </div>
                                <div class="testm-details">
                                    <div class="testm-detail-img">
                                        <img src="https://occamsadvisory.com/blog/wp-content/uploads/2024/06/Radhika-Garg.webp"
                                            alt="" height="118" width="157">
                                    </div>
                                    <div class="test-detail-info">
                                        <h1 class="subheadline_medium ">- Radhika Garg</h1>
                                        <h2 class="caption-2">Analyst - Finance & Accounting</h2>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Peter Braganza  --}}

                        <div class="swiper-slide">
                            <div class="new-testim-box">
                                <div class="testm-quote-img">
                                    <img src="https://occamsadvisory.com/wp-content/uploads/2023/09/right-quote.png"
                                        alt="quotes">
                                </div>
                                <div class="tesmt-content">
                                    <p class="five-line caption-2">The company's focus on maximizing human potential
                                        motivates me daily. Through learning opportunities, mentorship, and challenging
                                        projects, I'm inspired to push my limits and continuously grow, both personally
                                        and professionally.
                                    </p>
                                </div>
                                <div class="testm-details">
                                    <div class="testm-detail-img">
                                        <img src="https://occamsadvisory.com/blog/wp-content/uploads/2024/06/Me-b-color.webp"
                                            alt="" height="118" width="157">
                                    </div>
                                    <div class="test-detail-info">
                                        <h1 class="subheadline_medium ">- Peter Braganza</h1>
                                        <h2 class="caption-2">Associate - Client Relations</h2>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Jesse Westfall  --}}

                        <div class="swiper-slide">
                            <div class="new-testim-box">
                                <div class="testm-quote-img">
                                    <img src="https://occamsadvisory.com/wp-content/uploads/2023/09/right-quote.png"
                                        alt="quotes">
                                </div>
                                <div class="tesmt-content caption-2">
                                    <p class="five-line">Work from home support that allows me to maximize time with
                                        family outside of
                                        working hours. </p>
                                </div>
                                <div class="testm-details">
                                    <div class="testm-detail-img">
                                        <img src="https://occamsadvisory.com/blog/wp-content/uploads/2024/06/Jesse-Westfall.webp"
                                            alt="" height="118" width="157">
                                    </div>
                                    <div class="test-detail-info">
                                        <h1 class="subheadline_medium ">- Jesse Westfall</h1>
                                        <h2 class="caption-2">Associate - Client Relations</h2>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Maria Antonio  --}}

                        <div class="swiper-slide">
                            <div class="new-testim-box">
                                <div class="testm-quote-img">
                                    <img src="https://occamsadvisory.com/wp-content/uploads/2023/09/right-quote.png"
                                        alt="quotes">
                                </div>
                                <div class="tesmt-content">
                                    <p class="five-line caption-2">"One of my most memorable moments at Occams Advisory
                                        was realizing the incredible opportunities for growth and development. Since
                                        then, I've been grateful for the support and mentorship provided, and I look
                                        forward to continuing to contribute and thrive here."

                                    </p>
                                </div>
                                <div class="testm-details">
                                    <div class="testm-detail-img">
                                        <img src="./assets/images/Maria-Antonio_IMG.webp" alt=""
                                            height="118" width="157">
                                    </div>
                                    <div class="test-detail-info">
                                        <h1 class="subheadline_medium ">- Maria Antonio</h1>
                                        <h2 class="caption-2">AVP - Client Relations</h2>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Steven Miltonberg  --}}

                        <div class="swiper-slide">
                            <div class="new-testim-box">
                                <div class="testm-quote-img">
                                    <img src="https://occamsadvisory.com/wp-content/uploads/2023/09/right-quote.png"
                                        alt="quotes">
                                </div>
                                <div class="tesmt-content caption-2">
                                    <p class="five-line">Occams has consistently prioritized employee learning, growth,
                                        and support. The company's commitment to its employees has exceeded my
                                        expectations, demonstrating a strong focus on personal development and evolution
                                        within the organization.
                                    </p>
                                </div>
                                <div class="testm-details">
                                    <div class="testm-detail-img">
                                        <img src="https://occamsadvisory.com/blog/wp-content/uploads/2024/06/tmp_1718899070109.webp"
                                            alt="" height="118" width="157">
                                    </div>
                                    <div class="test-detail-info">
                                        <h1 class="subheadline_medium ">- Steven Miltonberg</h1>
                                        <h2 class="caption-2">AVP - Client Relations</h2>
                                    </div>
                                </div>
                            </div>
                        </div>


                    </div>
                    <div class="swiper-pagination"></div>
                </div>
                <!-- Glass Effect -->
                <div class="glass-effect"></div>
            </div>
        </div>
    </div>
</section>


<div class="spacing"></div>

@push('bottom_script')
    <script>
        $(document).ready(function() {
            $('.test-row').slick({
                dots: true,
                infinite: true,
                autoplay: true,
                speed: 5000,
                arrows: false,
                slidesToShow: 3,
                slidesToScroll: 1,
                responsive: [{
                    breakpoint: 500,
                    settings: {
                        slidesToShow: 1,
                        slidesToScroll: 1
                    }
                }]
            });
        });
    </script>

    {{-- <script>
        var swiper = new Swiper(".mySwiper", {
            effect: "coverflow",
            grabCursor: true,
            slidesPerView: 4,
            centeredSlides: true,
            // slidesPerView: "auto",
            autoplay: {
                delay: 2500,
                disableOnInteraction: false,
                pauseOnMouseEnter: true,
            },
            speed: 1000, // Transition delay between slides (in milliseconds)
            coverflowEffect: {
                rotate: 0,
                stretch: 0,
                depth: 200,
                modifier: 2,
                slideShadows: false,
            },
            loop: true,

            // lazy: {
            //     loadPrevNext: true,
            // },
            // pagination: {
            //     el: ".swiper-pagination",
            //     clickable: true,
            // },
        });
    </script> --}}

    <script>
        var swiper = new Swiper(".mySwiper", {
            effect: "coverflow",
            grabCursor: true,
            centeredSlides: true,
            autoplay: {
                delay: 2500,
                disableOnInteraction: false,
                pauseOnMouseEnter: true,
            },
            speed: 1000, // Transition delay between slides (in milliseconds)
            coverflowEffect: {
                rotate: 0,
                stretch: 0,
                depth: 200,
                modifier: 2,
                slideShadows: false,
            },
            loop: true,

            breakpoints: {
                // when window width is >= 320px (mobile)
                320: {
                    slidesPerView: 1,
                },
                // when window width is >= 480px (small tablets)
                480: {
                    slidesPerView: 2,
                },
                // when window width is >= 768px (tablets)
                768: {
                    slidesPerView: 3,
                },
                // when window width is >= 1024px (desktop)
                1024: {
                    slidesPerView: 4,
                },
            },
        });
    </script>
@endpush
