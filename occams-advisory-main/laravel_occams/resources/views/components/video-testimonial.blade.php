@push('top_css')
    <style>
        /* OVERLAY */
        .bs-position-cover {
            position: absolute;
            top: 0;
            bottom: 0;
            left: 0;
            right: 0;
        }

        .bs-overlay {
            display: inline-block;
            position: relative;
            max-width: 100%;
            vertical-align: middle;
            overflow: hidden;
            -webkit-transform: translateZ(0);
            margin: 0;
        }

        .bs-overlay:hover .bs-overlay-panel.bs-overlay-top {
            bottom: 0;
            opacity: 1;
            -webkit-transform: translateX(0) translateY(0);
            transform: translateX(0) translateY(0);
        }

        .bs-overlay-panel.bs-overlay-top {
            top: auto;
        }

        .bs-overlay-background {
            background: rgba(0, 0, 0, .8);
            -webkit-transform: translateY(100%);
            transform: translateY(100%);
            opacity: 0;
            transition-duration: .3s;
            transition-timing-function: ease-out;
            transition-property: opacity, transform, filter;
        }

        .bs-overlay-panel {
            position: absolute;
            top: 0;
            bottom: auto;
            left: 0;
            right: 0;
            padding: 20px;
            color: #fff;
        }

        .bs-overlay>:first-child,
        .bs-overlay-panel>:last-child {
            margin-bottom: 0;
        }

        .bs-overlay:hover {
            cursor: pointer;
        }

        .bs-overlay:hover:after {
            background-image: url(http://shrani.si/f/2Q/ze/2CtEIRsH/youtubeplayred1.png);
        }

        .bs-overlay:after {
            background-image: url(http://shrani.si/f/3o/DK/1A24SBYG/youtubeplaydark1.png);
            display: block;
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            margin: auto;
            width: 54px;
            height: 38px;
            background-size: cover;
        }

        .slider-nav-thumbnails {
            margin-top: 10px;
        }

        .slider-nav-thumbnails .slick-slide {
            cursor: pointer;
            outline: none;
        }

        .slider-nav-thumbnails .slick-slide.slick-current.slick-active {
            opacity: 1;
        }

        .slider-nav-thumbnails .slick-slide img {
            padding: 5px;
            background: transparent;
            border-radius: 15px;
        }

        .slider-nav-thumbnails .slick-slide.slick-current.slick-active img {
            /*  background: #000;*/
        }

        .slider-nav-thumbnails img {
            width: 214px;
            margin: 0 5px;
        }


        .slider-nav-thumbnails .slick-slide:first-child img {
            margin-left: 0;
        }

        .slider-nav-thumbnails .slick-slide:last-child img {
            margin-right: 0;
        }

        .videos-slider-2 video {
            border-radius: 20px;
        }

        .video-testi-title h6 {
            padding: 0px 172px;
            color: #707070;
            margin-bottom: 70px;
        }

        .video-test-box video {
            border-radius: 30px;
            padding: 8px;
        }

        .video-test-box {
            row-gap: 20px;
        }

        /* Mobile big screen Responsive */
        @media only screen and (max-width:500px) {
            .video-test-box video {
                border-radius: 18px;
            }
        }


        /* .slick-slider .slick-dots li.slick-active {
            background-color: #FF6A00;
            min-width: 25px;
            border-radius: 5px;
            height: 9px;
        }

        .slick-slider .slick-dots li {
            margin: 0 2px !important;
            width: 10px;
            height: 10px;
            background-color: #ccc;
            border-radius: 50%;
            transition: background-color 0.3s ease;
        } */
    </style>
@endpush

<div class="container">
    <div class="row">
        <div class="row">
            <div class="col-md-12 video-testi-title">
                <h1 class="heading-3 text-center">
                    <span class="new-color" style="">Voices of Delight Real Stories of Success and
                        Satisfaction</span>
                </h1>
                <h6 class="caption-2 text-center">Discover our satisfied clients' firsthand experiences and glowing
                    endorsements
                    through captivating video
                    testimonials, providing genuine insights into their success stories and why they choose us.</h6>
            </div>
        </div>
    </div>
</div>



<div class="container">
    <div class="row video-test-box">


        <div class="col-lg-6 col-md-12 col-sm-12">
            <video controls="" style="width: 100%;">
                <source type="video/mp4"
                    src="https://occamsadvisory.com/wp-content/uploads/2023/09/Business_owner_Review_V3.mp4">
            </video>
        </div>


        <div class="col-lg-6 col-md-12 col-sm-12">
            <video controls="" style="width: 100%;">
                <source type="video/mp4"
                    src="https://www.occamsadvisory.com/wp-content/uploads/2022/11/ERC_Qualification_Review_Call_-_Academic_Financial_Advisors_LLC-20220811_143304-Meeting_Recording_Video_v1.mov">
            </video>
        </div>


        <div class="col-lg-6 col-md-12 col-sm-12">
            <video controls="" style="width: 100%;">
                <source type="video/mp4"
                    src="https://www.occamsadvisory.com/wp-content/uploads/Testimonials/Video/ERC_Qualification_Review_Call_-_Bill_The_Plumber_Inc-20220805_103158-Meeting_Recording_10-21_to_10-36.mp4">
            </video>
        </div>


        <div class="col-lg-6 col-md-12 col-sm-12">
            <video controls="" style="width: 100%;">
                <source type="video/mp4"
                    src="https://www.occamsadvisory.com/wp-content/uploads/Testimonials/Video/ERC_Qualification_Review_Call_-_Diagnostic_Support_Services_Inc-20220804_220603-Meeting_Recording_17-00_to_17-38.mp4">
            </video>
        </div>


        <div class="col-lg-6 col-md-12 col-sm-12">
            <video controls="" style="width: 100%;">
                <source type="video/mp4"
                    src="https://www.occamsadvisory.com/wp-content/uploads/Testimonials/Video/ERC_Qualification_Review_Call_-_Final_Liquidation_Outlet_Inc-20220809_151916-Meeting_Recording_Video.mp4">
            </video>
        </div>


        <div class="col-lg-6 col-md-12 col-sm-12">
            <video controls="" style="width: 100%;">
                <source type="video/mp4"
                    src="https://www.occamsadvisory.com/wp-content/uploads/Testimonials/Video/ERC_Qualification_Review_Call_-_Neat_NH_Cleaning_Service_I_Inc.-20220803_140104-Meeting_Recording_11-42_to_12-12.mp4">
            </video>
        </div>


        <div class="col-lg-6 col-md-12 col-sm-12">
            <video controls="" style="width: 100%;">
                <source type="video/mp4"
                    src="https://www.occamsadvisory.com/wp-content/uploads/Testimonials/Video/ERC_Qualification_Review_Call_-_Tyler_Gold_PA-20220810_102919-Meeting_Recording_Video.mov">
            </video>
        </div>


        <div class="col-lg-6 col-md-12 col-sm-12">
            <video controls="" style="width: 100%;">
                <source type="video/mp4"
                    src="https://www.occamsadvisory.com/wp-content/uploads/Testimonials/Video/Hong_Ying_Da_Inc_Video.mp4">
            </video>
        </div>


        <div class="col-lg-6 col-md-12 col-sm-12">
            <video controls="" style="width: 100%;">
                <source type="video/mp4"
                    src="https://www.occamsadvisory.com/wp-content/uploads/2022/12/ERC_Qualification_Review_Call-Dave_Sandel_Cranes_Inc-PEO-20221207_123814-Meeting_Recording_Video.mp4">
            </video>
        </div>


        <div class="col-lg-6 col-md-12 col-sm-12">
            <video controls="" style="width: 100%;">
                <source type="video/mp4"
                    src="https://www.occamsadvisory.com/wp-content/uploads/2022/12/ERC_Qualification_Review_Call-Oceanview_Diner_Norfolk-LLC-20221130_110033-Meeting_Recording_Video.mp4">
            </video>
        </div>


        <div class="col-lg-6 col-md-12 col-sm-12">
            <video controls="" style="width: 100%;">
                <source type="video/mp4"
                    src="https://www.occamsadvisory.com/wp-content/uploads/2022/12/ERC_Qualification_Review_Call-Razzles_Nightclub-20221208_110631-Meeting_Recording_Video.mp4">
            </video>
        </div>


        <div class="col-lg-6 col-md-12 col-sm-12">
            <video controls="" style="width: 100%;">
                <source type="video/mp4"
                    src="https://www.occamsadvisory.com/wp-content/uploads/2023/03/FM-Products-Inc.mp4">
            </video>
        </div>


        <div class="col-lg-6 col-md-12 col-sm-12">
            <video controls="" style="width: 100%;">
                <source type="video/mp4"
                    src="https://www.occamsadvisory.com/wp-content/uploads/2023/03/Interstate-Tire-Lube-Inc.mp4">
            </video>
        </div>


        <div class="col-lg-6 col-md-12 col-sm-12">
            <video controls="" style="width: 100%;">
                <source type="video/mp4"
                    src="https://www.occamsadvisory.com/wp-content/uploads/2023/03/Noble-Property-LLC.mp4">
            </video>
        </div>

    </div>
</div>





{{-- <div class="container">
    <div class="row">
        <div class="col-sm-8 mx-auto">
            <div class="videos-slider-2">
                <div class="bs-overlay">
                    <video controls="" style="width: 100%;">
                        <source type="video/mp4"
                            src="https://occamsadvisory.com/wp-content/uploads/2023/09/Business_owner_Review_V3.mp4">
                    </video>
                </div>
                <div class="bs-overlay">
                    <video controls="" style="width: 100%;">
                        <source type="video/mp4"
                            src="https://www.occamsadvisory.com/wp-content/uploads/2022/11/ERC_Qualification_Review_Call_-_Academic_Financial_Advisors_LLC-20220811_143304-Meeting_Recording_Video_v1.mov">
                    </video>
                </div>
                <div class="bs-overlay">
                    <video controls="" style="width: 100%;">
                        <source type="video/mp4"
                            src="https://www.occamsadvisory.com/wp-content/uploads/Testimonials/Video/ERC_Qualification_Review_Call_-_Bill_The_Plumber_Inc-20220805_103158-Meeting_Recording_10-21_to_10-36.mp4">
                    </video>
                </div>
                <div class="bs-overlay">
                    <video controls="" style="width: 100%;">
                        <source type="video/mp4"
                            src="https://www.occamsadvisory.com/wp-content/uploads/Testimonials/Video/ERC_Qualification_Review_Call_-_Diagnostic_Support_Services_Inc-20220804_220603-Meeting_Recording_17-00_to_17-38.mp4">
                    </video>
                </div>
                <div class="bs-overlay">
                    <video controls="" style="width: 100%;">
                        <source type="video/mp4"
                            src="https://www.occamsadvisory.com/wp-content/uploads/Testimonials/Video/ERC_Qualification_Review_Call_-_Final_Liquidation_Outlet_Inc-20220809_151916-Meeting_Recording_Video.mp4">
                    </video>
                </div>
                <div class="bs-overlay">
                    <video controls="" style="width: 100%;">
                        <source type="video/mp4"
                            src="https://www.occamsadvisory.com/wp-content/uploads/Testimonials/Video/ERC_Qualification_Review_Call_-_Neat_NH_Cleaning_Service_I_Inc.-20220803_140104-Meeting_Recording_11-42_to_12-12.mp4">
                    </video>
                </div>


                <div class="bs-overlay">
                    <video controls="" style="width: 100%;">
                        <source type="video/mp4"
                            src="https://www.occamsadvisory.com/wp-content/uploads/Testimonials/Video/ERC_Qualification_Review_Call_-_Yorba_Linda_Auto_Service-20220805_140937-Meeting_Recording_Video.mp4">
                    </video>
                </div>


                <div class="bs-overlay">
                    <video controls="" style="width: 100%;">
                        <source type="video/mp4"
                            src="https://www.occamsadvisory.com/wp-content/uploads/Testimonials/Video/ERC_Qualification_Review_Call_-_Tyler_Gold_PA-20220810_102919-Meeting_Recording_Video.mov">
                    </video>
                </div>


                <div class="bs-overlay">
                    <video controls="" style="width: 100%;">
                        <source type="video/mp4"
                            src="https://www.occamsadvisory.com/wp-content/uploads/Testimonials/Video/Hong_Ying_Da_Inc_Video.mp4">
                    </video>
                </div>


                <div class="bs-overlay">
                    <video controls="" style="width: 100%;">
                        <source type="video/mp4"
                            src="https://www.occamsadvisory.com/wp-content/uploads/2022/12/ERC_Qualification_Review_Call-Dave_Sandel_Cranes_Inc-PEO-20221207_123814-Meeting_Recording_Video.mp4">
                    </video>
                </div>


                <div class="bs-overlay">
                    <video controls="" style="width: 100%;">
                        <source type="video/mp4"
                            src="https://www.occamsadvisory.com/wp-content/uploads/2022/12/ERC_Qualification_Review_Call-Oceanview_Diner_Norfolk-LLC-20221130_110033-Meeting_Recording_Video.mp4">
                    </video>
                </div>


                <div class="bs-overlay">
                    <video controls="" style="width: 100%;">
                        <source type="video/mp4"
                            src="https://www.occamsadvisory.com/wp-content/uploads/2022/12/ERC_Qualification_Review_Call-Razzles_Nightclub-20221208_110631-Meeting_Recording_Video.mp4">
                    </video>
                </div>


                <div class="bs-overlay">
                    <video controls="" style="width: 100%;">
                        <source type="video/mp4"
                            src="https://www.occamsadvisory.com/wp-content/uploads/2023/03/FM-Products-Inc.mp4">
                    </video>
                </div>


                <div class="bs-overlay">
                    <video controls="" style="width: 100%;">
                        <source type="video/mp4"
                            src="https://www.occamsadvisory.com/wp-content/uploads/2023/03/Interstate-Tire-Lube-Inc.mp4">
                    </video>
                </div>


                <div class="bs-overlay">
                    <video controls="" style="width: 100%;">
                        <source type="video/mp4"
                            src="https://www.occamsadvisory.com/wp-content/uploads/2023/03/Noble-Property-LLC.mp4">
                    </video>
                </div>
            </div>
            <div class="slider-nav-thumbnails">
                <div>
                    <img src="assets/images/Business-Owners-Testimonials-–-2-1.webp" alt="One">
                </div>
                <div>
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/09/ERC-Qualification-Review-Call-Academic-Financial-Advisors-LLC-20220811_143304-Meeting-Recording_Video.jpg"
                        alt="Two">
                </div>
                <div>
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/09/ERC-Qualification-Review-Call-Bill-The-Plumber-Inc-20220805_103158-Meeting-Recording-10-21-to-10-36.jpg"
                        alt="Three">
                </div>
                <div>
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/09/dcd83991662660262458dc79.jpg"
                        alt="Four">
                </div>
                <div>
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/09/ERC-Qualification-Review-Call-Final-Liquidation-Outlet-Inc-20220809_151916-Meeting-Recording_Video.jpg"
                        alt="five">
                </div>
                <div>
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/09/ERC-Qualification-Review-Call-Neat-NH-Cleaning-Service-I-Inc.-20220803_140104-Meeting-Recording-11-42-to-12-12.jpg"
                        alt="six">
                </div>
                <div>
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/09/ERC-Qualification-Review-Call-Yorba-Linda-Auto-Service-20220805_140937-Meeting-Recording_Video.jpg"
                        alt="seven">
                </div>
                <div>
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/09/ERC-Qualification-Review-Call-Tyler-Gold-PA-20220810_102919-Meeting-Recording_Video.jpg"
                        alt="eight">
                </div>
                <div>
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/09/Hong-Ying-Da-Inc_Video.jpg"
                        alt="nine">
                </div>
                <div>
                    <img src="assets/images/Dave-Sandel-Cranes-Inc_Thumbnail.webp" alt="ten">
                </div>
                <div>
                    <img src="assests/images/Oceanview-Diner-Norfolk-LLC_Thumbnail.webp" alt="eleven">
                </div>
                <div>
                    <img src="assets/images/Razzles-Nightclub_Thumbnail.webp" alt="twelve">
                </div>
                <div>
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/03/FM-Products-Inc.jpg"
                        alt="">
                </div>
                <div>
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/03/Interstate-Tire-Lube-Inc.jpg"
                        alt="">
                </div>
                <div>
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/03/Noble-Property-LLC.jpg"
                        alt="">
                </div>
            </div>
        </div>
    </div>

</div> --}}



<div class="spacing"></div>



@push('bottom_script')
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.5.8/slick-theme.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.5.8/slick.css">
    <script src="{{ asset('assets/js/slick.js') }}"></script>


    <script type="text/javascript">
        $('.videos-slider-2').slick({
            autoplay: false,
            slidesToScroll: 1,
            slidesToShow: 1,
            arrows: false,
            dots: false,
            prevHtml: '<i class="fa fa-angle-left"></i>',
            nextHtml: '<i class="fa fa-angle-right"></i>',
            asNavFor: '.slider-nav-thumbnails',
        });



        $('.slider-nav-thumbnails').slick({
            autoplay: false,
            slidesToShow: 1,
            slidesToScroll: 1,
            asNavFor: '.videos-slider-2',
            dots: true,
            focusOnSelect: true,
            arrows: true,
            variableWidth: true
        });


        $('.video-test-box').slick({
            autoplay: true,
            slidesToScroll: 1,
            slidesToShow: 2,
            arrows: false,
            dots: true,
            // prevHtml: '<i class="fa fa-angle-left"></i>',
            // nextHtml: '<i class="fa fa-angle-right"></i>',
            // asNavFor: '.slider-nav-thumbnails',
        });

        // Remove active class from all thumbnail slides
        $('.slider-nav-thumbnails .slick-slide').removeClass('slick-active');

        // Set active class to first thumbnail slides
        $('.slider-nav-thumbnails .slick-slide').eq(0).addClass('slick-active');

        // On before slide change match active thumbnail to current slide
        $('.videos-slider-2').on('beforeChange', function(event, slick, currentSlide, nextSlide) {
            var mySlideNumber = nextSlide;
            $('.slider-nav-thumbnails .slick-slide').removeClass('slick-active');
            $('.slider-nav-thumbnails .slick-slide').eq(mySlideNumber).addClass('slick-active');
        });
    </script>
    <script type="text/javascript">
        jQuery(document).ready(function($) {
            if ($(window).width() <= 600) {
                // jQuery('.one_stop').innerText("hello world");
                jQuery('.sub_menu_footer').hide();
                jQuery('.title_click').click(function() {
                    jQuery('.sub_menu_footer').hide();
                    jQuery('#sub_menu' + $(this).attr('target')).show();
                    // alert('show')
                });
            }
        });
    </script>
@endpush
