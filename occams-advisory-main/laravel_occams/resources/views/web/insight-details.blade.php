@extends('layouts.new-layout')

@section('title', $insight['seo_title'])
@section('meta_description', $insight['seo_description'])
@section('meta_keywords', $insight['seo_keywords'])

@push('top_css')
    <style type="text/css">
        .insight_box {
            /* box-shadow: 0px 10px 40px 0px rgba(91, 147, 193, 0.3); */
            border-radius: 20px;
        }

        .insight_box img {
            width: 100%;
        }

        .insight_card_txt h1 {
            font-size: 34px;
            color: #1758A8;
            font-weight: 500;
            line-height: 38px;
        }

        .card_btn {
            text-align: center;
            border: 2px solid #D5D5D5;
            padding: 3px 20px 3px 20px;
            border-radius: 7px;
            color: #343434;
        }

        .card_btn_share {
            text-align: center;
            border: 2px solid #D5D5D5;
            padding: 3px 5px 3px 5px;
            border-radius: 7px;
            color: #343434;
        }

        .insight_bnr {
            background: url(https://www.occamsadvisory.com/wp-content/uploads/2023/05/Mask-Group-5646.png);
            background-position: center;
            background-size: cover !important;
        }

        .filter_btn_spacing {
            margin-right: 8px;
        }

        .insight_filter_btn {
            display: flex;
            justify-content: flex-end;
        }

        .insight_spacing {
            padding: 30px 0px;
        }

        .active_filter {
            font-weight: 700;
            /* background-color: #FF6A00;
                                                                      color: white !important; */
        }

        .active_filter a:hover {
            color: white !important;
        }

        .filter_btn_spacing a:hover {
            color: unset;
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
            width: 100%;
            position: relative;
            top: -200px;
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

        .btn-wrap {
            text-align: center;
            position: relative;
            width: 13%;
            left: 159px;
            top: -100px;
            border: 2px solid #B7B7B77D;
            border-radius: 20px;
        }

        @media screen and (min-width:0px) and (max-width:600px) {
            .btn-wrap {
                top: -90px !important;
                width: 24% !important;
                left: 145px !important;
            }

            .insight_slider::before {
                display: none !important
            }

            .progress {
                width: 95% !important;
            }

            .share-button-container {
                margin-bottom: 50px !important;
            }
        }

        @media screen and (min-width:601px) and (max-width:990px) {
            .btn-wrap {
                width: 15% !important;
                left: 119px !important;
            }

            .share-button-container {
                margin-bottom: 50px !important;
            }
        }

        @media screen and (min-width:991px) and (max-width:1199px) {
            .share-button-container {
                margin-bottom: 50px !important;
            }
        }

        @media screen and (min-width:1025px) and (max-width:1500px) {
            .btn-wrap {
                left: 144px !important;


            }

            button {
                margin: unset !important;
            }

        }





        .slick-slide {
            margin: 0 10px;
            /* Adjust the spacing here */
        }

        /* Override default Slick styles to ensure proper spacing */
        .slick-list {
            margin: 0 -10px;
            /* Negative margin to align slides correctly */
        }

        .insight_slider::before {
            content: "";
            position: absolute;
            top: 0;
            right: 0px;
            width: 47%;
            height: 100%;
            background: linear-gradient(to right, rgb(249 232 232 / 0%), rgb(255 255 255));
            pointer-events: none;
            z-index: 9999;
        }

        .insight-detail-video {
            display: flex;
            justify-content: right;
        }

        .pod-back-cta {
            padding: 15px 30px 15px 30px;
            border: 1px solid #828383;
            border-radius: 30px;
            color: #000000;
            transition: 0.3s ease-in-out;
        }

        .pod-back-cta:hover {
            background: #F36B21;
            color: #fff;
            border: 1px solid #F36B21;
        }

        .sticky-share-box {
            justify-content: flex-start
        }

        .progress {
            display: block;
            width: 48%;
            height: 5px !important;
            border-radius: 0px;
            overflow: hidden;
            background-color: #f5f5f5;
            background-image: linear-gradient(to right, #FF5B03, #FF5B03);
            background-repeat: no-repeat;
            background-size: 0 100%;
            transition: background-size .4s ease-in-out;
            position: relative;
            top: -23px;
            left: 11px;
        }

        .insight-detail-name-box h1 {
            padding-top: 50px;
        }
        .share-button-container{
            gap: 30px;
        }
        .boook-mark-btn{
            font-size: 18px;
        }
        .social-share-options {
            top: 130%;
        }
        .insight-detail-video h1{
            padding-bottom: 20px;
        }
    </style>
@endpush

@section('content')

    <div class="insight_spacing"></div>

    <div class="container">
        <div class="row ">

            <div class="col-xl-4 col-md-12 col-sm-12">

                {{-- <div class="mb-4">
                    <a class="pod-back-cta cta-font" href="{{ url('insights') }}"><i class="fa-solid fa-chevron-left"></i>Back
                        to Micro Insights</a>
                </div> --}}

                <div class="insight-detail-name-box">
                    <a class="pod-back-cta cta-font" href="{{ url('insights') }}"><i class="fa-solid fa-chevron-left"></i>&nbsp; Back
                        to Micro Insights</a>
                    <h1 class="heading-2">{{ $insight['name'] }}</h1>

                    {{-- <div class="sticky-share-box"> --}}
                    <div class="share-button-container">
                        <button class="share-button" onclick="toggleShareOptions()">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none">
                                <g clip-path="url(#clip0_1869_253)">
                                    <path
                                        d="M18 16.08C17.24 16.08 16.56 16.38 16.04 16.85L8.91 12.7C8.96 12.47 9 12.24 9 12C9 11.76 8.96 11.53 8.91 11.3L15.96 7.19C16.5 7.69 17.21 8 18 8C19.66 8 21 6.66 21 5C21 3.34 19.66 2 18 2C16.34 2 15 3.34 15 5C15 5.24 15.04 5.47 15.09 5.7L8.04 9.81C7.5 9.31 6.79 9 6 9C4.34 9 3 10.34 3 12C3 13.66 4.34 15 6 15C6.79 15 7.5 14.69 8.04 14.19L15.16 18.35C15.11 18.56 15.08 18.78 15.08 19C15.08 20.61 16.39 21.92 18 21.92C19.61 21.92 20.92 20.61 20.92 19C20.92 17.39 19.61 16.08 18 16.08Z"
                                        fill="#323232" />
                                </g>
                                <defs>
                                    <clipPath id="clip0_1869_253">
                                        <rect width="24" height="24" fill="white" />
                                    </clipPath>
                                </defs>
                            </svg>
                        </button>

                        <div class="social-share-options" id="shareOptions">
                            <a href="#" target="_blank" rel="noopener noreferrer" class="facebook"
                                aria-label="Share on Facebook">
                                <i class="fa-brands fa-facebook"></i>
                            </a>
                            <a href="#" target="_blank" rel="noopener noreferrer" class="twitter"
                                aria-label="Share on Twitter">
                                <i class="fa-brands fa-x-twitter"></i>
                            </a>
                            <a href="#" target="_blank" rel="noopener noreferrer" class="linkedin"
                                aria-label="Share on LinkedIn">
                                <i class="fa-brands fa-linkedin"></i>
                            </a>
                        </div>
                        <button class="bookmark-button" onclick="bookmarkPage()">
                            <i class="fa-regular boook-mark-btn fa-bookmark"></i>
                        </button>
                    </div>
                    {{-- </div> --}}
                </div>


                {{-- <div class="sticky-share-box">
                    <div class="share-button-container">
                        <button class="share-button" onclick="toggleShareOptions()">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none">
                                <g clip-path="url(#clip0_1869_253)">
                                    <path
                                        d="M18 16.08C17.24 16.08 16.56 16.38 16.04 16.85L8.91 12.7C8.96 12.47 9 12.24 9 12C9 11.76 8.96 11.53 8.91 11.3L15.96 7.19C16.5 7.69 17.21 8 18 8C19.66 8 21 6.66 21 5C21 3.34 19.66 2 18 2C16.34 2 15 3.34 15 5C15 5.24 15.04 5.47 15.09 5.7L8.04 9.81C7.5 9.31 6.79 9 6 9C4.34 9 3 10.34 3 12C3 13.66 4.34 15 6 15C6.79 15 7.5 14.69 8.04 14.19L15.16 18.35C15.11 18.56 15.08 18.78 15.08 19C15.08 20.61 16.39 21.92 18 21.92C19.61 21.92 20.92 20.61 20.92 19C20.92 17.39 19.61 16.08 18 16.08Z"
                                        fill="#323232" />
                                </g>
                                <defs>
                                    <clipPath id="clip0_1869_253">
                                        <rect width="24" height="24" fill="white" />
                                    </clipPath>
                                </defs>
                            </svg>
                        </button>

                        <div class="social-share-options" id="shareOptions">
                            <a href="#" target="_blank" rel="noopener noreferrer" class="facebook"
                                aria-label="Share on Facebook">
                                <i class="fa-brands fa-facebook"></i>
                            </a>
                            <a href="#" target="_blank" rel="noopener noreferrer" class="twitter"
                                aria-label="Share on Twitter">
                                <i class="fa-brands fa-twitter"></i>
                            </a>
                            <a href="#" target="_blank" rel="noopener noreferrer" class="linkedin"
                                aria-label="Share on LinkedIn">
                                <i class="fa-brands fa-linkedin"></i>
                            </a>
                        </div>
                        <button class="bookmark-button" onclick="bookmarkPage()">
                            <i class="fa-regular fa-bookmark"></i>
                        </button>
                    </div>
                </div> --}}

            </div>
            <div class="col-xl-8 col-md-12 col-sm-12 insightWrap">

                <div><span class="currentSlide">1</span> of {{ count($insight['insight_images']) }}</div>
                <div class="insight_box mb-4">
                    <div class="insight_slider" id="slider{{ $insight['id'] }}">
                        @foreach ($insight['insight_images'] as $image)
                            <div class="slide_sbam">
                                <img src="{{ asset($image['image_path']) }}" alt="" class="" />
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- insight progress bar --}}
                <div class="progress" role="progressbar" aria-valuemin="0" aria-valuemax="100">
                    <span class="slider__label sr-only">
                </div>

                <div class="btn-wrap">
                    <button class="prev-btn" data-slider="#slider{{ $insight['id'] }}">
                        <i class="fa-solid fa-chevron-left" style="font-size: 17px;"></i>
                    </button>
                    <button class="next-btn" data-slider="#slider{{ $insight['id'] }}">
                        <i class="fa-solid fa-chevron-right" style="font-size: 17px;"></i>
                    </button>
                </div>
            </div>

        </div>
    </div>

    <div class="container">
        <div class="row insight-detail-video">
            <div class="col-xl-8 col-md-12 col-sm-12 ">
                @if (!empty($insight['video_url']))
                    <div class="" id="watch">
                        <div class="">
                            <h1 class="heading-4">Watch Video</h1>
                            <video controls style="width: 100%; border-radius:20px;">
                                <source src="{{ $insight['video_url'] }}" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="spacing"></div>

    <x-help />

@stop

@push('bottom_script')
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.5.8/slick-theme.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.5.8/slick.css">
    <script src="{{ asset('assets/js/slick.js') }}"></script>

    <script type="text/javascript">
        window.onload = function() {
            $('.insight_slider').slick({
                autoplay: true,
                autoplaySpeed: 1500,
                arrows: true,

                centerMode: false,
                slidesToShow: 2,
                slidesToScroll: 1,
                responsive: [{
                        breakpoint: 990, // Adjust for smaller screens
                        settings: {
                            slidesToShow: 2 // Show 1 slide for screens smaller than 990px
                        }
                    },
                    {
                        breakpoint: 600, // Adjust for even smaller screens
                        settings: {
                            slidesToShow: 1 // Show 1 slide for screens smaller than 600px
                        }
                    }
                ]
            });
        };

        $('.prev-btn').on('click', function() {
            var sliderId = $(this).data('slider');
            $(sliderId).slick('slickPrev');
        });

        // Next button click event
        $('.next-btn').on('click', function() {
            var sliderId = $(this).data('slider');
            $(sliderId).slick('slickNext');
        });

        $('.insight_slider').each(function() {
            $(this).on('afterChange', (event, slick, currentSlideIndex) => {
                $(this).parent().parent().find('.currentSlide').html(currentSlideIndex + 1)
            })
        });
    </script>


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
@endpush
