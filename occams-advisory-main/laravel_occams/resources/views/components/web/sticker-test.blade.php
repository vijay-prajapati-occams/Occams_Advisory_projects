@push('top_css')
    <style>
        .sticker_slick .slick-dots {
            top: -9px !important;
        }

        .sticker_slick .slick-dots::before {
            content: "";
            position: absolute;
            bottom: 10px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
        }

        .slick-dots li button:before {
            color: transparent !important
        }

        .sticker_slick .slick-dots li {
            margin: 0 2px !important;
            width: 10px;
            height: 10px;
            background-color: #ccc;
            border-radius: 50%;
            transition: background-color 0.3s ease;
        }

        .sticker_slick .slick-dots li.slick-active {
            background-color: #FF6A00;
            min-width: 25px;
            border-radius: 5px;
            height: 9px;
        }

        .sticker_slick .slick-dots li {
            width: 9px;
            height: 10px;

        }


        @media screen and (min-width:0px) and (max-width:600px) {
            .sticker_slick .slick-dots {
              position: static !important;
            }

            .the-occams-way {
                padding-bottom: 0px !important;
            }
        }

        .awards-text-span span {
            background: linear-gradient(90deg, #F36B21 0%, #1758A8 100%);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-size: 2.25rem;
            font-weight: 700;
        }
    </style>
@endpush

{{-- sticker new  --}}

<div class="container">
    <div class="row">
        <div class="home-globally the-occams-way col-md-12 text-center">
            <h1 data-aos="zoom-in-up" data-aos-duration="1000"><span class="new-color heading-3" style="">Top 3 Awards in
                    2024</span></h1>
            <p style="margin-bottom:10px;" class="para_cal caption-2" data-aos="zoom-in-up" data-aos-duration="1000"
                data-aos-delay="250">
                Celebrating Excellence: Top Accolades in Business and Workplace Environment </p>
        </div>
    </div>


    <div class="mobile_display_none">
        <div class="row award-row">

            <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-duration="800">
                <div class="award-card-sticker bronze-award">
                    <a href="https://stevieawards.com/aba/management-awards-2#:~:text=BRONZE%20STEVIE%C2%AE%20WINNER%3A%0AOccams%20Advisory%2C%20Sarasota%2C%20Florida%2C%20United%20States%3A%20The%20Trailblazing%20Journey%20of%20Occams%20Advisory%27s%20Management"
                        target="_blank">
                        <img src="assets/images/Bronze_Winner.webp" alt="" width="" height="130px">
                        <hr>
                        <h1 class="subheadline_medium">Bronze Stevie Award Winner <br> April, 2024</h1>
                        <h6 class="caption-1">Achievement in Management - Business & Professional Services</h6>
                        <p class="body-text-2">We are a company that helps businesses grow and succeed. We are honored to be recognized by
                            the
                            Stevie Awards for our commitment to excellence in management.</p>
                    </a>
                </div>
            </div>


            <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="150">
                <div class="award-card-sticker inc-south-image">
                    <a href="https://www.inc.com/profile/occams-advisory" target="_blank">
                        <img src="{{ asset('assets/images/inc-south.webp') }}" alt="" height="75px"
                            width="">
                        <hr>
                        <h1 class="subheadline_medium">INC Regionals Southeast, <br> Feb, 2024</h1>
                        <h6 class="caption-1">Rank 186</h6>
                        <p class="body-text-2">Occams Advisory wins INC Southeast award, hailing their excellence & client focus. They drive
                            growth & solidify their place as a top advisory firm</p>
                    </a>
                </div>
            </div>

            <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-duration="1100" data-aos-delay="250">
                <div class="award-card-sticker ">
                    <div class="best-workplace-image">
                        <a href="https://thebestofsmallbusinessawards.awardsplatform.com/gallery/xbbJLgna/LEKDPBjw?search=b35e2dedc82b1768-5"
                            target="_blank">
                            <img src="{{ asset('assets/images/SB100.webp') }}" alt="" height="150"
                                width="150">
                    </div>
                    <hr>
                    <h1 class="subheadline_medium">SB 100 - DEC, 2023</h1>
                    <h6 class="caption-1">Top 100 Small to Mid-sized Businesses</h6>
                    <p class="body-text-2">Occams Advisory has been recognized among the Top 100 Small to Mid-sized Businesses in the U.S.,
                        a
                        testament to our dedication and success in contributing to the nation's business landscape.</p>
                    </a>
                </div>
            </div>





        </div>
    </div>

    {{-- for desktop view ends here --}}

    {{-- for mobile slick slider starts here --}}
    <div class="row mobile_display_block">

        <div class="sticker_slick ">
            <div class="col-xs-12 col-sm-12 mb-4 sticker-slider-position">
                <div class="award-card-sticker best-workplace-image">
                    <a href="https://stevieawards.com/aba/management-awards-2#:~:text=BRONZE%20STEVIE%C2%AE%20WINNER%3A%0AOccams%20Advisory%2C%20Sarasota%2C%20Florida%2C%20United%20States%3A%20The%20Trailblazing%20Journey%20of%20Occams%20Advisory%27s%20Management"
                        target="_blank">
                        <img src="assets/images/Bronze_Winner.webp" alt="" width="" height="130px">
                        <hr>
                        <h1 class="subheadline_medium">Bronze Stevie Award Winner <br> April, 2024</h1>
                        <h6 class="caption-1">Achievement in Management - Business & Professional Services</h6>
                        <p class="body-text-2">We are a company that helps businesses grow and succeed. We are honored to be recognized by
                            the
                            Stevie Awards for our commitment to excellence in management.</p>
                    </a>
                </div>
            </div>

            <div class="col-xs-12 col-sm-12 mb-4">
                <div class="sticker-slider-position">
                    <div class="award-card-sticker inc-south-image">
                        <a href="https://www.inc.com/profile/occams-advisory" target="_blank">
                            <img src="{{ asset('assets/images/inc-south.webp') }}" alt="" height="75px"
                                width="">
                            <hr>
                            <h1 class="subheadline_medium">INC Regionals Southeast, <br> Feb, 2024</h1>
                            <h6 class="caption-1">Rank 186</h6>
                            <p class="body-text-2">Occams Advisory wins INC Southeast award, hailing their excellence & client focus. They
                                drive
                                growth & solidify their place as a top advisory firm</p>
                        </a>
                    </div>
                </div>
            </div>


            <div class="col-xs-12 col-sm-12 mb-4 sticker-slider-position">
                <div class="award-card-sticker best-workplace-image">
                    <a href="https://thebestofsmallbusinessawards.awardsplatform.com/gallery/xbbJLgna/LEKDPBjw?search=b35e2dedc82b1768-5"
                        target="_blank">
                        <img src="{{ asset('assets/images/SB100.webp') }}" alt="" height="150" width="150">
                        <hr>
                        <h1 class="subheadline_medium">SB 100 - DEC, 2023</h1>
                        <h6 class="caption-1">Top 100 Small to Mid-sized Businesses</h6>
                        <p class="body-text-2">Occams Advisory has been recognized among the Top 100 Small to Mid-sized Businesses in the
                            U.S.,
                            a
                            testament to our dedication and success in contributing to the nation's business landscape.
                        </p>
                    </a>
                </div>
            </div>
        </div>



    </div>
    {{-- for mobile sick slider ends here --}}
    <div class="row">
        <div class="col-md-12 text-center mt-5">
            <a href="awards" target="_blank" class="orange_button cta-font"><span class="btn-text-orange">View All Awards<i
                        class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</div>


@push('bottom_script')
    <script>
        $('.sticker_slick').slick({
            infinite: true,
            slidesToShow: 1,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 1500,
            arrows: false, // Adds arrows to sides of slider
            dots: true,
            responsive: [{
                breakpoint: 1100,
                settings: {
                    slidesToShow: 2,
                    slidesToScroll: 1
                }
            }, {
                breakpoint: 600,
                settings: {
                    initialSlide: 1,
                    slidesToShow: 1
                }
            }] // Adds the dots on the bottom
        });
    </script>
@endpush
