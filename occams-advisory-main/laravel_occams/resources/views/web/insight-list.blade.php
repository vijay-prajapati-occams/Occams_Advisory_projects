@extends('layouts.new-layout')

@section('title', 'Occams Advisory | Global Financing Advisory & Professional Services')

@section('meta_description',
    'Occams Advisory is a global financing advisory and professional services firm that helps
    businesses of all sizes achieve their financial and operational goals. We offer a range of services, including financial
    advisory, restructuring, tax planning, tax credits, and due diligence.')

@section('meta_keywords',
    'Occams Advisory, financial advisory, restructuring, tax planning, tax credits, due diligence,
    business advisory.')

    @push('top_css')
        {{-- trasparent menu  --}}

<style type="text/css">
            .insight_box {
                box-shadow: 0px 10px 40px 0px rgba(91, 147, 193, 0.3);
                border-radius: 20px;
                position: relative;
            }

            .insight_box img {
                width: 100%;
            }

            .insight_card_txt h1 {
                font-size: 26px;
                color: #1758A8 !important;
                font-weight: 500;
                line-height: 30px;
                padding: 0px 10px 2px 15px;
            }

            .insight_card_txt a {
                color: black !important;
            }

            .card_btn-filter {
                text-align: center;
                padding: 15px 30px 15px 30px;
                border-radius: 35px;
                color: #343434;
                border: 1px solid #828383;
                transition: 0.3s ease-in-out;
            }

            .card_btn-filter:hover {
                background: #F1783C;
                color: #fff !important;
                border: 1px solid #fff;
            }

            .card_btn {
                text-align: center;
                border: 2px solid #D5D5D5;
                padding: 5px 15px 7px 12px;
                border-radius: 30px;
                color: #343434;
                margin-left: unset !important;
                /* box-shadow: 0px 2px 10px 0px rgba(0, 0, 0, 0.23); */
            }

            .card_btn:hover {
                border: 2px solid white;
                background-color: #FF6A00;
                color: white !important;
                border: 1px solid white;
                transition: all 0.2s ease-out;
                border: 2px solid #FF6A00 !important;
            }

            .card_btn_share {
                text-align: center;
                /* border: 2px solid #D5D5D5; */
                padding: 6px 12px 9px 10px;
                border-radius: 30px;
                color: #343434;
            }

            .insight_bnr {
                background: url("https://occamsadvisory.com/blog/wp-content/uploads/2025/01/insight_banner.jpg");
                background-position: center;
                background-size: cover !important;
                padding: 20px 0px;
            }

            .filter_btn_spacing {
                margin-right: 8px;
            }

            .insight_filter_btn {
                display: flex;
                justify-content: flex-end;
                white-space: nowrap;
                overflow-x: auto;
                scrollbar-width: none;
                gap: 20px;
            }

            .insight_spacing {
                padding: 30px 0px;
            }

            .active_filter {
                font-weight: 700;
            }

            .active_filter a:hover {
                color: white !important;
            }

            .filter_btn_spacing a:hover {
                color: unset;
            }

            .premimum-icon {
                position: absolute;
                left: 0;
                top: 0;
                z-index: 9999;
                margin-left: 21px;
                margin-top: 20px;

            }

            .main-div-insight {
                position: relative;
            }

            .insight_box {
                border-radius: 12px;
            }

            .insight_slider img {
                border-radius: 12px 12px 0px 0px;
            }

            .insight_slider img {
                display: block;
            }

            .insight_slider.slick-initialized img {
                display: block;
            }


            .share-btn-position {
                text-align: right;
            }

            .slick-arrow {
                z-index: 1;
                width: 40px;
                height: 40px;
            }

            .slick-arrow:before {
                font-size: 30px;

            }

            .slick-next {
                right: 0;
            }

            .slick-prev {
                left: 0;
            }

            .btn-wrap {
                text-align: center;
                width: 23%;
                position: relative;
                left: 162px;
                top: -200px;
                border: 2px solid #B7B7B77D;
                border-radius: 20px;
            }

            .btn-wrap button {
                border-radius: 56px !important;
                background-color: black;
                border: none;
                padding: 0px 10px 2px 11px;
                border-radius: 5px;
                margin: 5px;
                font-size: 20px;
                font-weight: 600;
                transition: all 0.5s;
                color: white;
                opacity: 0.8;
            }

            button.slick-disabled {
                opacity: 0.6;
            }

            .slick-slider {
                margin-bottom: 15px !important;
            }

            @media only screen and (min-width: 0px) and (max-width:600px) {
                .insight-top-head h1 {
                    padding: 0px !important;
                }

                .insight_filter_btn {
                    justify-content: flex-start !important;
                }

                .insight_bnr {
                    background-position: 72% !important;
                }
            }

            @media only screen and (min-width: 601px) and (max-width:990px) {
                .insight-top-head h1 {
                    padding: 0px !important;
                }

                .insight-top-head p {
                    padding: 0px 52px !important;
                }

                .insight_bnr {
                    background-position: 62% !important;
                }

                .btn-wrap {
                    width: 29% !important;
                    left: 118px !important;
                }

                .btn-wrap {
                    text-align: center;
                    width: 25% !important;
                    position: relative;
                    left: 186px !important;
                    top: -200px !important;
                    border: 2px solid #B7B7B77D;
                    border-radius: 20px;
                }
            }

            @media screen and (min-width:1025px) and (max-width:1500px) {
                button {
                    margin: unset !important;
                }

                .btn-wrap {
                    left: 136px !important;
                }

                .card_btn {
                    padding: 6px 10px 8px 6px !important;
                }
            }
        </style>

        <style type="text/css">
            .social-share .fbtn {
                width: 30px;
                /*    display: inline-block;*/
                display: block;
                color: #fff;
                text-align: center;
                line-height: 18px;
                /*    float: left;*/
                padding: 6px 0px;
            }

            .read_more_podcast {
                padding: 15px 30px 15px 30px !important;
                background: #F36B21 !important;
                border-radius: 35px !important;
                border: 1px solid #F36B21 !important;
                color: #fff !important;
                transition: all 0.3s ease-in-out;
            }

            .social-share .fa-brands {
                font-size: 16px;
            }

            .insight_slider img {
                display: none;
            }

            .insight_slider.slick-initialized img {
                display: block;
            }

            .insight-top-head h2 {
                text-align: center;
            }

            .insight-top-head h1 {
                text-align: center;
                padding: 0px 221px;
            }

            .insight-top-head p {
                color: #afafaf;
                text-align: center;
                padding: 0px 230px;
            }

            .mob-align {
                padding: 0px 10px;
            }

            .two-line {
                display: block;
                display: -webkit-box;
                max-height: 3em;
                line-height: 1.5em;
                overflow: hidden;
                -webkit-box-orient: vertical;
            }

            .social-share {
                text-align: right;
                padding-left: 8px;
                padding-top: 8px;
            }

            /* insight prohress bar css  */
            .progress {
                display: block;
                width: 100%;
                height: 5px !important;
                border-radius: 0px;
                overflow: hidden;
                background-color: #f5f5f5;
                background-image: linear-gradient(to right, #FF5B03, #FF5B03);
                background-repeat: no-repeat;
                background-size: 0 100%;
                transition: background-size .4s ease-in-out;
                position: relative;
                top: -15px;
            }

            /* insight list name share background css */
            .div-background {
                background-color: white;
                border-radius: 10px 10px 10px 10px
            }
        </style>

        <style>
            .insight-title {
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
                text-overflow: clip;
                line-height: 1.2em;
                max-height: 2.4em;

            }

            /* Optional: For non-webkit browsers */
            .insight-title {
                display: block;
                overflow: hidden;
                height: 2.4em;
            }

            .sticky-share-box {
                padding-bottom: 13px;
            }

            .read-more-btn {
                display: flex;
                align-items: flex-end;
                gap: 26px;
            }
        </style>
    @endpush

@section('content')
    <div class="container-fluid insight_bnr services">
        <div class="container">
            <div class="row">
                <div class="col-md-6 banner-title-box">
                    <h1 class="heading-2" data-aos="zoom-in-up" data-aos-duration="1000">Micro Insights</h1>
                </div>
            </div>
        </div>
    </div>


<div class="insight_spacing"></div>

    <div class="container">
        <div class="row">
            <div class="col-md-12 insight-top-head">
                <h1>
                    <span class="new-color heading-3">Transform Your Business with Occams Empowering Clarity and Sustainable
                        Growth</span>
                </h1>
                <p class="caption-2">Our resources are designed to empower you, providing clarity out of complexity and
                    driving long-term,
                    sustainable growth and regenerative solutions.</p>
            </div>
            <div class="col-md-6"></div>
        </div>
    </div>


    <div class="insight_spacing"></div>


    <div class="container">
        <div div="row">
            <!-- <div class="col-md-4"></div> -->
            <div class="col-md-12 insight_filter_btn">
                <a href="{{ url('insights?sort=newest') }}" class="filter_btn card_btn-filter newest">Newest</a>
                <a href="{{ url('insights?sort=popularity') }}" class="filter_btn card_btn-filter popularity">Popularity</a>
                <a href="javascript:void()" class="filter_btn card_btn-filter" onclick="$('#topicFilter').toggle()">By
                    Topic<i class="fa-solid fa-chevron-down fa-xs"></i></a>


            </div>
        </div>
        <div div="row" style="margin-top: 30px; display: none;" id="topicFilter">

            <div class="col-md-12 insight_filter_btn">

                @foreach ($insightCategories as $category)

                    <a href="{{ url('insights?topic=' . $category['slug']) }}" class="filter_btn card_btn"
                        for="recommended">{{ $category['name'] }}</a>

                @endforeach
            </div>
        </div>
    </div>

    <div class="insight_spacing"></div>

    <div class="container main-div-insight">
        <div class="row">
            @foreach ($insights as $key => $insight)
                <div class="col-xl-4 col-md-6 col-sm-12 mb-5 insightWrap">
                    {{-- slide counter  --}}
                    <div class="row slide-counter-div">
                        <div class=""><span class="currentSlide">1</span> of
                            {{ count($insight['insight_images']) }}
                        </div>
                    </div>
                    <div class="div-background">
                        <div class="insight_box col-md-12">
                            <div class="premimum-icon">
                                @if ($insight['is_free'] == 0)
                                    <img src="https://occamsadvisory.com/wp-content/uploads/2023/09/primium-logo.webp"
                                        alt="" height="36">
                                @endif
                            </div>
                            {{-- <div class="insight_slider " id="slider{{ $insight['id'] }}"> --}}
                            <div class="insight_slider" id="slider{{ $insight['id'] }}">
                                @if ($insight['is_free'] == 1 || Auth::check())
                                    @foreach ($insight['insight_images'] as $key => $image)
                                        <div class="slide_sbam">
                                            <a href="{{ url('insights/' . $insight['slug']) }}">
                                                <img src="{{ asset($image['image_path']) }}" class="img-fluid"
                                                    loading="lazy" />
                                            </a>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="slide_sbam">
                                        <a href="{{ url('insights/' . $insight['slug']) }}">
                                            <img src="{{ asset($insight['insight_images'][0]['image_path']) }}"
                                                class="img-fluid" loading="lazy" />
                                        </a>
                                    </div>
                                @endif

                            </div>
                            {{--
                        </div> --}}
                        </div>

                        <div class="progress" role="progressbar" aria-valuemin="0" aria-valuemax="100">
                            <span class="slider__label sr-only">
                        </div>

                        <div class="row">
                            <div class="insight_card_txt col-md-12">
                                <h1 class="insight-title">

                                    <a class="subheadline_medium" href="{{ url('insights/' . $insight['slug']) }}">
                                        {{ $insight['name'] }}
                                        <br>&nbsp;
                                    </a>
                                </h1>
                            </div>
                        </div>
                        <div class="row">
                            <div class="insight-btn-section">
                                <div class="row mob-align">
                                    <div class="col-xl-12 mt-2 read-more-btn">
                                        <div>
                                            <a href="{{ url('insights/' . $insight['slug']) }}"
                                                class="read_more_podcast cta-font">Read
                                                more</a>
                                        </div>
                                        <div class=" mt-2 share-btn-position">
                                            <div class="share-wrap ">
                                                <div class="social-share"
                                                    style="display:none; position: absolute;transform: translateY(-105px);">
                                                    <a class="fbtn facebook"
                                                        href="https://www.facebook.com/sharer/sharer.php?u={{ url('insights/' . $insight['slug']) }}"
                                                        style="background: #3b5998;" target="_blank">
                                                        <i class="fa-brands fa-facebook-f"></i>
                                                    </a>
                                                    <a class="fbtn linkedin"
                                                        href="https://www.linkedin.com/shareArticle?mini=true&amp;url={{ url('insights/' . $insight['slug']) }}&title={{ $insight['name'] }}&source="
                                                        style="background: #0077b5;" target="_blank">
                                                        <i class="fa-brands fa-linkedin-in"></i>
                                                    </a>
                                                    <a class="fbtn twitter"
                                                        href="https://twitter.com/intent/tweet?text={{ $insight['name'] }}&url={{ url('insights/' . $insight['slug']) }}&via=creativedevs"
                                                        style="background: #55acee;" target="_blank">
                                                        <i class="fa-brands fa-x-twitter"></i>
                                                    </a>
                                                </div>
                                                <a href="javascript:void(0)" class="card_btn_share"
                                                    onclick="share(this)">
                                                    <img src="https://occamsadvisory.com/wp-content/uploads/2023/09/share-icon.svg"
                                                        alt="" height="24">
                                                </a>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                @if ($insight['is_free'] == 1 || Auth::check())
                                    <div class="btn-wrap">
                                        <button class="prev-btn" data-slider="#slider{{ $insight['id'] }}">
                                            <i class="fa-solid fa-chevron-left" style="font-size: 17px;"></i>
                                        </button>
                                        <button class="next-btn" data-slider="#slider{{ $insight['id'] }}">
                                            <i class="fa-solid fa-chevron-right" style="font-size: 17px;"></i>
                                        </button>
                                    </div>
                                @else
                                    <div class="btn-wrap" style="visibility: hidden">
                                        <button class="prev-btn" data-slider="#slider{{ $insight['id'] }}">
                                            <i class="fa-solid fa-chevron-left" style="font-size: 17px;"></i>
                                        </button>
                                        <button class="next-btn" data-slider="#slider{{ $insight['id'] }}">
                                            <i class="fa-solid fa-chevron-right" style="font-size: 17px;"></i>
                                        </button>
                                    </div>
                                @endif
                            </div>
                        </div>

                    </div>
                </div>
            @endforeach
        </div>

        <div class="row">
            <div class="col-12">
                {{ $insights->appends($_GET)->links() }}
            </div>
        </div>
    </div>

    <div class="spacing"></div>

     <x-home.cta-help-box />

     <div class="spacing"></div>

     <x-login-modal />

@stop

@push('bottom_script')
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.5.8/slick-theme.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.5.8/slick.css">
    <script src="{{ asset('assets/js/slick.js') }}"></script>

    <script type="text/javascript">
        @if (!empty($request['filter']))
            $('.{{ $request['filter'] }}').addClass('active_filter');
        @endif

        @if (!empty($request['sort']))
            $('.{{ $request['sort'] }}').addClass('active_filter');
        @endif

        $(document).not('.card_btn_share').on('click', function() {
            $('.social-share').not().hide();
        })

        window.onload = function() {
            $('.insight_slider').slick({
                autoplay: true,
                autoplaySpeed: 1500,
                arrows: false,
                centerMode: false,
                slidesToShow: 1,
                slidesToScroll: 1
            });

            $('.insight_slider').each(function() {
                $(this).on('afterChange', (event, slick, currentSlideIndex) => {
                    $(this).closest('.insightWrap').find('.currentSlide').html(currentSlideIndex + 1)
                })
            });

            $('.prev-btn').on('click', function() {
                var sliderId = $(this).data('slider');
                $(sliderId).slick('slickPrev');
            });

            $('.next-btn').on('click', function() {
                var sliderId = $(this).data('slider');
                $(sliderId).slick('slickNext');
            });
        };

        $(document).click(function(event) {
            let shareWrapLength = $(event.target).closest('.share-wrap').length;
            if (shareWrapLength == 0) {
                $('.social-share').hide();
            }
        });

        function share(el) {
            let socialWrap = $(el).prev()
            $('.social-share').not(socialWrap).hide();
            $(socialWrap).toggle();
        }
    </script>



    {{-- insight progress bar script  --}}
    {{-- <script>
        $(document).ready(function() {
            var $slider = $(".insight_slider");
            var $progressBar = $(".progress");
            var $progressBarLabel = $(".slider__label");

            $slider.on("beforeChange", function(event, slick, currentSlide, nextSlide) {
                var calc = (nextSlide / (slick.slideCount - 1)) * 100;

                $progressBar
                    .css("background-size", calc + "% 100%")
                    .attr("aria-valuenow", calc);

                $progressBarLabel.text(calc + "% completed");
            });


        });
    </script> --}}

    {{-- insight progress bar script --}}
    <script>
        $(document).ready(function() {
            $(".insight_slider").each(function(index, element) {
                var $slider = $(element);
                var $progressBar = $slider.closest('.insightWrap').find(".progress");
                var $progressBarLabel = $slider.closest('.insightWrap').find(".slider__label");

                $slider.on("beforeChange", function(event, slick, currentSlide, nextSlide) {
                    var calc = (nextSlide / (slick.slideCount - 1)) * 100;

                    $progressBar
                        .css("background-size", calc + "% 100%")
                        .attr("aria-valuenow", calc);

                    $progressBarLabel.text(calc + "% completed");
                });
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const currentUrl = encodeURIComponent(window.location.href); // Get and encode the current URL
            const facebookShareUrl = `https://www.facebook.com/sharer/sharer.php?u=${currentUrl}`;
            const twitterShareUrl = `https://twitter.com/intent/tweet?url=${currentUrl}&text=Check+out+this+page!`;
            const linkedinShareUrl =
                `https://www.linkedin.com/shareArticle?mini=true&url=${currentUrl}&title=Check+this+out!&summary=Found+this+amazing+page!`;

            document.querySelector('.facebook').href = facebookShareUrl;
            document.querySelector('.twitter').href = twitterShareUrl;
            document.querySelector('.linkedin').href = linkedinShareUrl;
        });
    </script>
@endpush
