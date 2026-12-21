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

        .bada-awards-sticker img {
            height: 130px;
            margin-top: 22px;
        }

        .inc-south-image img {
            height: 112px;
            margin: 20px 0px 28px 0px;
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
            <h1 data-aos="zoom-in-up" data-aos-duration="1000"><span class="new-color heading-3" style="">Top 3 Awards
                    in
                    2026</span></h1>
            <p style="margin-bottom:10px;" class="para_cal caption-2" data-aos="zoom-in-up" data-aos-duration="1000"
                data-aos-delay="250">
                Celebrating Excellence: Top Accolades in Business and Workplace Environment </p>
        </div>
    </div>


    <div class="mobile_display_none">
        <div class="row award-row">


            <div class="col-lg-4 col-md-6 col-sm-12 mb-4  awards-box" data-category="BusinessAndInnovation"
                data-aos="zoom-in-up" data-aos-duration="1000">
                <div class="award-card ft-new-award">
                    <a href="https://www.ft.com/content/3d3b5406-b7e6-4ef0-8b50-cf02904589cb?syn-25a6b1a6=1"
                        target="_blank">
                        <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/09/FT_Logo.png" alt=""
                            width="" height="">
                        <hr>
                        <h1 class="subheadline_medium">Financial Times’ The Americas’ Fastest-Growing Companies - 2020
                            to
                            2023, 2025, 2026
                        </h1>
                        <h6 class="caption-1">Rank 60</h6>
                        <p class="body-text-2">Occams Advisory has been recognized in The Financial Times Americas
                            Fastest
                            Growing Companies 2026, highlighting strong growth, a client-first approach, and the ability
                            to
                            deliver meaningful business outcomes. </p>
                    </a>
                </div>
            </div>


            <div class="col-lg-4 col-md-6 col-sm-12 mb-4 awards-box" data-category="BusinessAndInnovation"
                data-aos="zoom-in-up" data-aos-duration="1500" data-aos-delay="150">
                <div class="award-card fortune-img">
                    <a href="https://fortune.com/ranking/americas-most-innovative-companies/" target="_blank">
                        <img class="img-fluid"
                            src="https://occamsadvisory.com/wp-content/uploads/2023/09/fortune-new.webp"
                            alt="FORTUNE AMERICA’S" height="46" width="200">
                        <hr>
                        <h1 class="subheadline_medium"> FORTUNE AMERICA’S</h1>
                        <h6 class="caption-1">Occams Advisory Earns Spot on Fortune’s, April 2026 - Most Innovative
                            Company
                        </h6>
                        <p class="body-text-2">Occams Advisory was named one of America’s Most Innovative Companies
                            (2023)
                            by Fortune and Statista, and ranked #115 on Fortune’s 2026 list, reinforcing its innovation
                            leadership. </p>
                    </a>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12 mb-4 awards-box" data-category="BusinessAndInnovation"
                data-aos="zoom-in-up" data-aos-duration="1500" data-aos-delay="150">
                <div class="award-card">
                    <a href="https://sales.stevieawards.com/Awards/SASCS-Winners/customer-service-success-category-winners/#:~:text=for%20Health%20Equity-,Occams%20Advisory,-INC%2C%20Sarasota%2C%20Florida"
                        target="_blank">
                        <img class="img-fluid" style="padding: 56px 0px 22px 0px;"
                            src="./assets/images/bronze-stevie-feb.webp" alt="" height="" width="">
                        <hr>
                        <h1 class="subheadline_medium"> Bronze Stevie Award Feb 2026 </h1>
                        <h6 class="caption-1">Achievement in Customer Service Success - Business Service
                            Industries </h6>
                        <p class="body-text-2">Occams Advisory is a Bronze Stevie® Award winner, recognized for
                            delivering
                            results through structured, responsive service and a commitment to clear, outcome-driven
                            advisory.
                        </p>
                    </a>
                </div>
            </div>


        </div>
    </div>

    {{-- for desktop view ends here --}}

    {{-- for mobile slick slider starts here --}}
    <div class="row mobile_display_block">

        <div class="sticker_slick ">
            <div class="col-lg-4 col-md-6 col-sm-12 mb-4  awards-box" data-category="BusinessAndInnovation"
                data-aos="zoom-in-up" data-aos-duration="1000">
                <div class="award-card ft-new-award">
                    <a href="https://www.ft.com/content/3d3b5406-b7e6-4ef0-8b50-cf02904589cb?syn-25a6b1a6=1"
                        target="_blank">
                        <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/09/FT_Logo.png" alt=""
                            width="" height="">
                        <hr>
                        <h1 class="subheadline_medium">Financial Times’ The Americas’ Fastest-Growing Companies - 2020
                            to
                            2023, 2025, 2026
                        </h1>
                        <h6 class="caption-1">Rank 60</h6>
                        <p class="body-text-2">Occams Advisory has been recognized in The Financial Times Americas
                            Fastest
                            Growing Companies 2026, highlighting strong growth, a client-first approach, and the ability
                            to
                            deliver meaningful business outcomes. </p>
                    </a>
                </div>
            </div>


            <div class="col-lg-4 col-md-6 col-sm-12 mb-4 awards-box" data-category="BusinessAndInnovation"
                data-aos="zoom-in-up" data-aos-duration="1500" data-aos-delay="150">
                <div class="award-card fortune-img">
                    <a href="https://fortune.com/ranking/americas-most-innovative-companies/" target="_blank">
                        <img class="img-fluid"
                            src="https://occamsadvisory.com/wp-content/uploads/2023/09/fortune-new.webp"
                            alt="FORTUNE AMERICA’S" height="46" width="200">
                        <hr>
                        <h1 class="subheadline_medium"> FORTUNE AMERICA’S</h1>
                        <h6 class="caption-1">Occams Advisory Earns Spot on Fortune’s, April 2026 - Most Innovative
                            Company
                        </h6>
                        <p class="body-text-2">Occams Advisory was named one of America’s Most Innovative Companies
                            (2023)
                            by Fortune and Statista, and ranked #115 on Fortune’s 2026 list, reinforcing its innovation
                            leadership. </p>
                    </a>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12 mb-4 awards-box" data-category="BusinessAndInnovation"
                data-aos="zoom-in-up" data-aos-duration="1500" data-aos-delay="150">
                <div class="award-card">
                    <a href="https://sales.stevieawards.com/Awards/SASCS-Winners/customer-service-success-category-winners/#:~:text=for%20Health%20Equity-,Occams%20Advisory,-INC%2C%20Sarasota%2C%20Florida"
                        target="_blank">
                        <img class="img-fluid" style="padding: 56px 0px 22px 0px;"
                            src="./assets/images/bronze-stevie-feb.webp" alt="" height=""
                            width="">
                        <hr>
                        <h1 class="subheadline_medium"> Bronze Stevie Award Feb 2026 </h1>
                        <h6 class="caption-1">Achievement in Customer Service Success - Business Service
                            Industries </h6>
                        <p class="body-text-2">Occams Advisory is a Bronze Stevie® Award winner, recognized for
                            delivering
                            results through structured, responsive service and a commitment to clear, outcome-driven
                            advisory.
                        </p>
                    </a>
                </div>
            </div>
        </div>

    </div>


    {{-- for mobile sick slider ends here --}}
    <div class="row">
        <div class="col-md-12 text-center mt-5">
            <a href="awards" target="_blank" class="orange_button cta-font"><span class="btn-text-orange">View All
                    Awards<i class="fas fa-arrow-right"></i></a>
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
