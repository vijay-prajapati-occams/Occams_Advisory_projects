@extends('layouts.landingpage.layout')
{{-- @extends('layouts.web_layout') --}}

@section('title', "Qualify for Employee Retention Tax Credits upto $26000 | Book 15-min expert consultation")

@section('meta_description', "KEYWORD with Occam's Advisory! Discover our expert consulting services for innovative strategies & measurable results.")

@section('meta_keywords', "")

@push('top_css')

@endpush

@section('content')

@include('layouts.landingpage.header')

<div class="container-fluid webinar_banner mobile_display_none">
    <div class="container">
        <div class="row">
            <div class="col-md-6 webinar_bnr_content">
                <h1>WEBINAR</h1>
                <h5>(Pre-Recorded)</h5>
                <h6>Learn How You May Qualify for Covid Relief Credits.</h6>
                <!-- <a href="" data-toggle="modal" data-target="#webinar_popup"><button class="slider_btn_org">Watch Now<i
                            class="fas fa-arrow-right"></i></button></a> -->
                <a href="" data-toggle="modal" data-target="#webinar_popup" class="orange_button"><span
                        class="btn-text-orange">Watch Now<i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</div>
<div class="container-fluid webinar_banner_mobile mobile_display_block">
    <div class="container">
        <div class="row">
            <div class="col-md-6 webinar_bnr_content">
                <h1>WEBINAR</h1>
                <h5>(Pre-Recorded)</h5>
                <h6>Learn How You May Qualify for Covid Relief Credits.</h6>
                <!-- <a href="" data-toggle="modal" data-target="#webinar_popup"><button class="slider_btn_org">Watch Now<i
                            class="fas fa-arrow-right"></i></button></a> -->
                <a href="javascript:void(0)" data-toggle="modal" data-target="#webinar_popup" class="orange_button"><span
                        class="btn-text-orange">Watch Now<i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</div>




<div class="container mt-5">
    <div class="row">
        <div class="col-md-12 text-center">
            <h1> <span class="erc-blue-color">Small Business</span> <span class="erc-orange-color">Success
                    Stories</span></h1>
            <h2 class="erc-grey-color">Below are the tax
                credits that we helped our clients qualify for under the CARES Act.</h2>
        </div>
    </div>
</div>

<div class="container">
    <div class="row">
        <div class="slider_slick">
            <div class=" img_spacing">
                <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/07/Compassionate.webp" alt=""
                    class="img-fluid slider_img">
            </div>
            <div class=" img_spacing">
                <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/07/Fox.webp" alt=""
                    class="img-fluid slider_img" />
            </div>
            <div class=" img_spacing">
                <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/07/Ipm.webp" alt=""
                    class="img-fluid slider_img" />

            </div>
            <div class=" img_spacing">
                <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/07/Litigation.webp" alt=""
                    class="img-fluid slider_img" />

            </div>
            <div class=" img_spacing">
                <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/07/health-solution.webp" alt=""
                    class="img-fluid slider_img" />

            </div>
        </div>
    </div>
</div>

<div class="container small-business-lp pt-5 lp_spacing">
    <div class="row small_business">
        <div class="small_business_image col-md-6">
            <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/06/SBAM-1-copy.png" alt="small_business_"
                class="img-fluid text-center" width="472" height="auto">
        </div>
        <div class="small_business_text col-md-6">
            <p>Occams Group is excited to announce that we have partnered with The Small Business Association of
                Michigan (SBAM) to be their Employee Retention Credit (ERC) Preferred Partner for their 31,000 +
                members.</p>
            <p>We have a dedicated team of 55+ Employee Retention Credit (ERC) specialists. Our team of experts has
                helped over a thousand businesses across the country with their ERC claim.</p>
            <p>With our highly automated process we are able to finalize the computation of the ERC amounts with in
                48-72 hours of receiving the required documents.
            </p>
            <a href="https://www.sbam.org/employee-retention-credit/" target="_blank">Learn More</a>
        </div>
    </div>
</div>

<div class="spacing"></div>

<div class="container fortune_2 mobile_display_none">
    <div class="row">
        <div class="col-md-12 text-center">
            <p class="">Featured In :-</p>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12 col-sm-12 fortune-sticker">
            <a href="https://www.ft.com/content/6ee8f978-a2e0-4644-b7c7-0718a334adb7" target="_blank"><img src="https://www.occamsadvisory.com/wp-content/uploads/2023/07/fortune.webp" alt="" class="img-fluid" width="107" height="25"></a>
            <a href="https://www.ft.com/content/6ee8f978-a2e0-4644-b7c7-0718a334adb7"><img src="https://www.occamsadvisory.com/wp-content/uploads/2023/07/financial-times.webp" class="" width="140" height="46" alt=""></a>
            <a href="https://www.inc.com/inc5000/2021"><img src="https://www.occamsadvisory.com/wp-content/uploads/2023/07/inc5000-badge.webp" class="img-fluid" width="81" height="80" alt=""></a>
        </div>
    </div>
</div>

<div class="spacing"></div>

<x-web.webinar-video-testimonial />

<div class="container">
    <div class="row">
        <div class="col-md-12 text-center">
            <h1> <span class="erc-blue-color">Recent</span> <span class="erc-orange-color">News</span></h1>
        </div>
    </div>
</div>

<div class="container mb-5 mt-5">
    <div class="row">
        <div class="col-md-6 news_img text-center">
            <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/08/1080x675-Fortune-All-Size_v-Blob.png"
                height="303" width="484" alt="">
        </div>
        <div class="col-md-6 news_body">
            <h6>
                <spam>10:18pm</spam>
                <spam> | </spam>
                <spam>March 29th, 2023</spam>
            </h6>
            <h1>Occams Advisory Awarded on the Fortune’s America’s Most Innovative Companies 2023 List</h1>
            <p>March 29th, 2023: Occams Advisory has been awarded on the Fortune list of America’s Most Innovative
                Companies 2023. This prestigious award is presented by Fortune and Statista Inc., the world-leading
                statistics portal and industry ranking provider. The awards list was announced on March 29th, 2023,...
            </p>
            <div class="">
                <!-- <a
                    href="https://revamp.occamsadvisory.com/blog/occams-advisory-awarded-on-the-fortunes-americas-most-innovative-companies-2023-list/"><button
                        class="slider_btn_org">Read More <i class="fas fa-arrow-right"></i></button></a> -->
                <a href="https://www.occamsadvisory.com/blog/occams-advisory-awarded-on-the-fortunes-americas-most-innovative-companies-2023-list/"
                    class="orange_button" style="font-weight:100 !important;"><span class="btn-text-orange">Read More<i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <div class="row">
        <div class="col-md-4 more_news news_border">
            <h6>Apr 21, 2023</h6>
            <h1>Phishing attack targets accountants as Tax Day approaches</h1>
            <a href="https://www.occamsadvisory.com/blog/phishing-attack-targets-accountants-as-tax-day-approaches/">Read
                More</a>
        </div>
        <div class="col-md-4 more_news news_border">
            <h6>Mar 20, 2023</h6>
            <h1>THINK YOUR ESSENTIAL BUSINESS IS INELIGIBLE FOR THE ERC? THINK AGAIN.</h1>
            <a
                href="https://www.occamsadvisory.com/blog/think-your-essential-business-is-ineligible-for-the-erc-think-again/">Read
                More</a>
        </div>
        <div class="col-md-4 more_news">
            <h6>Mar 3, 2023</h6>
            <h1>Number of Active Users Required for CARES Act</h1>
            <a href="https://www.occamsadvisory.com/blog/number-of-active-users-required-for-cares-act/">Read
                More</a>
        </div>
    </div>
</div>

<div class="container">
    <div class="row">
        <div class="col-md-12" style="text-align: right;">
            <a href="https://revamp.occamsadvisory.com/blog/news/">View All</a>
        </div>
    </div>
</div>

<div class="spacing"></div>
<div class="spacing_mobile"></div>

<div class="modal fade" id="webinar_popup" tabindex="-1" role="dialog" aria-labelledby="basicModal" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content popup_container">
            <div class="container">
                <div class="row">
                    <div class="pop-up-form_second col-md-12">
                        <form id="form_popup_second" onsubmit="erc5(this);return false;">
                            @csrf
                            <input type="hidden" name="page_url" value="{{request()->path()}}">
                            <div class="row">
                                <div class="col-md-12">
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        data-dismiss="modal"></button>
                                </div>
                            </div>
                            <p id="second_popup_webinar">Fill in the form to start watching
                                the Webinar.</p>
                            <div class="pop-up-form-content">
                                <div class="row">
                                    <div class="col-md-12">
                                        <input type="text" class="form-control" placeholder="Full Name*"
                                            name="full_name" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <input type="text" class="form-control" placeholder="Company Name*"
                                            name="company_name" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <input type="number" class="form-control" placeholder="W2 Employee Count*"
                                            name="employee_on_w2" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <input type="email" class="form-control" placeholder="Email Address*"
                                            name="email" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <input type="text" class="form-control" placeholder="Phone*" name="phone_number"
                                            required>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <input type="submit" name="webinar_submit" class="pop-up-btn_second"
                                        id="contact-submit" value="Submit" style="float: unset;">
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('layouts.web.footer')

@stop

@push('bottom_script')

<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.5.8/slick-theme.min.css">
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.5.8/slick.css">
<script src="{{asset('assets/js/slick.js')}}"></script>

<style type="text/css">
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

    /* .slider-nav-thumbnails .slick-slide img {
        padding: 5px;
        background: transparent;
        ;
    } */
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

    /*.slick-slide {
    width: 214px !important;
}*/
    .slider-nav-thumbnails .slick-slide:first-child img {
        margin-left: 0;
    }

    .slider-nav-thumbnails .slick-slide:last-child img {
        margin-right: 0;
    }

    .videos-slider-2 video {
        border-radius: 20px;
    }
</style>

<script>
    window.onload = function () {
        $('.slider_slick').slick({
            autoplay: true,
            autoplaySpeed: 1500,
            arrows: false,
            prevArrow: '<button type="button" class="slick-prev"></button>',
            nextArrow: '<button type="button" class="slick-next"></button>',
            // centerMode: false,
            slidesToShow: 3,
            slidesToScroll: 1,
            responsive: [
                {
                    breakpoint: 1024,
                    settings: {
                        slidesToShow: 3,
                        slidesToScroll: 5
                    }
                },
                {
                    breakpoint: 800,
                    settings: {
                        slidesToShow: 1,
                        slidesToScroll: 1
                    }
                },
                {
                    breakpoint: 480,
                    settings: {
                        slidesToShow: 1,
                        slidesToScroll: 1
                    }
                }

            ]
        });
        $('.slider_slick-team').slick({
            autoplay: true,
            autoplaySpeed: 1500,
            // centerMode: true,
            slidesToShow: 1,
            slidesToScroll: 1,
        });
    };
</script>

<script type="text/javascript">
    function erc5(form){
        $.ajax({
            url: "{{url('/erc-5-6')}}",
            type: "POST",
            data: $(form).serialize(),
            success: function(res) {
                window.location.href = "{{url('erc-webinar-video')}}";
            },
            error: function(error) {
                alert('Something went wrong, please try again later')
            }
        })
    }
</script>
<script type="text/javascript">
    $('.slider-for').slick({
        slidesToShow: 1,
        slidesToScroll: 1,
        arrows: false,
        fade: true,
        asNavFor: '.slider-nav'
    });
    $('.slider-nav').slick({
        slidesToShow: 2,
        slidesToScroll: 2,
        vertical: true,
        asNavFor: '.slider-for',
        dots: true,
        centerMode: false,
        focusOnSelect: true,
        verticalSwiping: true,
        responsive: [{
                breakpoint: 992,
                settings: {
                    vertical: true,
                }
            },
            {
                breakpoint: 768,
                settings: {
                    vertical: false,
                }
            },
            {
                breakpoint: 580,
                settings: {
                    vertical: false,
                    slidesToShow: 2,
                }
            },
            {
                breakpoint: 380,
                settings: {
                    vertical: false,
                    slidesToShow: 2,
                }
            }
        ]
    });
</script>
@endpush
