@push('top_css')
    <style>
        .client-testimonial-section {
            background: #DCF5FF;
            padding: 80px 0px;
        }


        .client-testimonial-inner-box {
            /* background: #fff; */
            height: 100%;
            padding: 80px 100px 70px 60px;
            border-radius: 1.25rem;
        }

        .testimonial-slider-revamp {
            background: #fff;
            border-radius: 1.25rem;
        }

        .trust-pilot-info {
            display: flex;
            flex-direction: row;
            align-items: center;
            gap: 20px;
        }

        .trust-pilot-info p {
            margin-bottom: 0px;
            padding-bottom: 0px;
        }

        .trust-pilot-link {
            color: #000 !important;
        }

        /* keep the bar on one line */
        .slider-controls {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-top: 22px;
            width: 100%;
            position: relative;
            z-index: 5;
            flex-wrap: nowrap;
        }

        .slider-btn {
            width: 36px;
            height: 36px;
            border: 0;
            border-radius: 10px;
            background: #fff;
            box-shadow: 0 2px 6px rgba(0, 0, 0, .06);
            display: grid;
            place-items: center;
            cursor: pointer
        }

        .slider-btn:active {
            transform: translateY(1px)
        }

        .slider-arrows {
            display: inline-flex;
            gap: 10px;
        }

        .slider-controls .slider-arrows,
        .slider-controls .slider-dots {
            flex: 1 1 auto;
            min-width: 0;
        }

        .slider-dots {
            background: #fff;
        }

        .slider-controls .slider-dots .slick-dots {
            position: static !important;
            width: 100% !important;
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0;
            list-style: none;
        }

        .slider-controls .slider-dots .slick-dots li {
            flex: 1 1 0;
            width: auto !important;
            margin: 0 !important;
            height: 1px;
            transition: all .5s ease;

        }



        .slider-controls .slick-dots li button {
            padding: 0;


        }

        .slider-controls .slick-dots li button:before {
            content: "";
            display: block;
            width: 100%;
            height: 3px;
            background: #fff;
            opacity: .25;
            border-radius: 2px;
             transition: all .5s ease;
        }

        .slider-controls .slick-dots li.slick-active button:before {
            opacity: 1;
            background: #FF7A00;
        }


        /* .testimonial-slider-revamp .slick-dots {
            position: relative;
            bottom: 0px !important;
        } */

        .client-testimonial-content h1 {
            margin-bottom: 40px;
        }

        @media screen and (min-width:0px) and (max-width:598px) {
            .testimonial-slider-revamp {
                width: 95%;
                margin: 0px auto;
            }

            .client-testimonial-inner-box {
                height: 100%;
                padding: 52px 0px 29px 4px;
                border-radius: 1.25rem;
            }

            .client-testimonial-section {
                background: #DCF5FF;
                padding: 50px 0px;
            }
            .trust-pilot-info{
                gap: 10px;
            }
        }
    </style>
@endpush



<section class="client-testimonial-section">
    <div class="container">

        <div class="row">
            <div class="col-md-12 the-occams-way text-center home-globally">
                <h1 class="heading-3">
                    <span class="new-color" data-aos="zoom-in-up" data-aos-duration="1000">Clients Testimonials</span>
                </h1>
                <p class="para_cal caption-2" data-aos="zoom-in-up" data-aos-duration="1000" data-aos-delay="250">Real
                    Feedback from Our Clients: Hear What They Have to Say</p>
            </div>
        </div>


        <div class="row">
            <div class="testimonial-slider-revamp">

                <div class="col-md-8">
                    <div class="client-testimonial-inner-box">
                        <div class="mb-4 client-testimonial-inner-box-image">
                            <img src="https://www.occamsadvisory.com/assets/images/quote-logo.png" alt="quotes">
                        </div>
                        <div class="client-testimonial-content">
                            <h1 class="heading-4">Working with Occams was a fantastic experience. They were excellent
                                communicators and came
                                through on all of their promises. I was a little skeptical of at first, as I am sure
                                most people
                                were, but they delivered!</h1>
                            <h6 class="subheadline_medium">Rye Nazarian</h6>
                        </div>
                        <a class="trust-pilot-link" href="https://www.trustpilot.com/review/occamsadvisory.com"
                            target="_blank">
                            <div class="trust-pilot-info">
                                <small class="subheadline_medium">Trustpilot </small>
                                <img src="./assets/images/star4.svg" alt="">
                                <p>4.6 | 30 review</p>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="client-testimonial-inner-box">
                        <div class="mb-4 client-testimonial-inner-box-image">
                            <img src="https://www.occamsadvisory.com/assets/images/quote-logo.png" alt="quotes">
                        </div>
                        <div class="client-testimonial-content">
                            <h1 class="heading-4">All representatives were very knowledgeable and customer service
                                oriented.
                                I felt they wanted to
                                assist me and insure my needs were met. All my questions and concerns were addressed in
                                a caring
                                and professional manner- Thank you Fidelity and OCCAMS for your support in this
                                effort!!!!!</h1>
                            <h6 class="subheadline_medium">Bennie O Brooks</h6>
                        </div>
                        <a class="trust-pilot-link" href="https://www.trustpilot.com/review/occamsadvisory.com"
                            target="_blank">
                            <div class="trust-pilot-info">
                                <small class="subheadline_medium">Trustpilot </small>
                                <img src="./assets/images/star4.svg" alt="">
                                <p class="body-text-3">4.6 | 30 review</p>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="client-testimonial-inner-box">
                        <div class="mb-4 client-testimonial-inner-box-image">
                            <img src="https://www.occamsadvisory.com/assets/images/quote-logo.png" alt="quotes">
                        </div>
                        <div class="client-testimonial-content">
                            <h1 class="heading-4">The company was clear in what they needed from us to get the
                                application
                                submitted, and they
                                handled the rest. They do not get paid until you do.</h1>
                            <h6 class="subheadline_medium">Susan Szymborski</h6>
                        </div>
                        <a class="trust-pilot-link" href="https://www.trustpilot.com/review/occamsadvisory.com"
                            target="_blank">
                            <div class="trust-pilot-info">
                                <small class="subheadline_medium">Trustpilot </small>
                                <img src="./assets/images/star4.svg" alt="">
                                <p class="body-text-3">4.6 | 30 review</p>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="client-testimonial-inner-box">
                        <div class="mb-4 client-testimonial-inner-box-image">
                            <img src="https://www.occamsadvisory.com/assets/images/quote-logo.png" alt="quotes">
                        </div>
                        <div class="client-testimonial-content">
                            <h1 class="heading-4">Did exactly what they said they would do and they got us all this
                                money
                                that we didn’t even know
                                about. Very easy and pleasant experience.</h1>
                            <h6 class="subheadline_medium">Jeremy Henri</h6>
                        </div>
                        <a class="trust-pilot-link" href="https://www.trustpilot.com/review/occamsadvisory.com"
                            target="_blank">
                            <div class="trust-pilot-info">
                                <small class="subheadline_medium">Trustpilot </small>
                                <img src="./assets/images/star4.svg" alt="">
                                <p class="body-text-3">4.6 | 30 review</p>
                            </div>
                        </a>
                    </div>
                </div>


                <div class="col-md-8">
                    <div class="client-testimonial-inner-box">
                        <div class="mb-4 client-testimonial-inner-box-image">
                            <img src="https://www.occamsadvisory.com/assets/images/quote-logo.png" alt="quotes">
                        </div>
                        <div class="client-testimonial-content">
                            <h1 class="heading-4">Great experience
                                All of the people I worked with were very professional and prompt in answering all the
                                questions
                                I had.
                                Great Job!! To all involved</h1>
                            <h6 class="subheadline_medium">Bill Wegleitner</h6>
                        </div>
                        <a class="trust-pilot-link" href="https://www.trustpilot.com/review/occamsadvisory.com"
                            target="_blank">
                            <div class="trust-pilot-info">
                                <small class="subheadline_medium">Trustpilot </small>
                                <img src="./assets/images/star4.svg" alt="">
                                <p class="body-text-3">4.6 | 30 review</p>
                            </div>
                        </a>
                    </div>
                </div>



            </div>


            <div class="slider-controls">
                <div class="slider-arrows">
                    <button type="button" class="slider-btn js-testi-prev" aria-label="Previous">
                        <i class="fa-solid fa-chevron-left"></i>
                    </button>
                    <button type="button" class="slider-btn js-testi-next" aria-label="Next">
                        <i class="fa-solid fa-chevron-right"></i>
                    </button>
                </div>
                <div class="slider-dots d-none d-md-block"></div>
            </div>
        </div>
    </div>

</section>

@push('bottom_script')
    <script>
        $(function() {
            const $slider = $('.testimonial-slider-revamp');

            if (!$slider.hasClass('slick-initialized')) { // avoid double init
                $slider.slick({
                    dots: true,
                    appendDots: $('.slider-controls .slider-dots'),
                    infinite: true,
                    autoplay: true,
                    // speed: 500,
                    arrows: false,
                    slidesToShow: 1,
                    slidesToScroll: 1,
                    responsive: [{
                        breakpoint: 500,
                        settings: {
                            slidesToShow: 1,
                            slidesToScroll: 1
                        }
                    }]
                });
            }

            // wire up custom buttons (use unique classes)
            $('.js-testi-prev').on('click', function() {
                $slider.slick('slickPrev');
            });
            $('.js-testi-next').on('click', function() {
                $slider.slick('slickNext');
            });
        });
    </script>
@endpush
