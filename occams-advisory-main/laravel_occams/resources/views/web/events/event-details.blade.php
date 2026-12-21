@extends('layouts.new-layout')

@section('title', $event['seo_title'])

@section('meta_description', $event['seo_description'])

@section('meta_keywords', $event['seo_keywords'])

@push('top_css')
    {{-- transparent menu  css --}}

    {{----}}
    <style>
        .insight_slider .slick-prev {
            left: -126px !important;
            font-size: 25px !important;
            color: #0087bd !important;
            background: transparent !important;
        }

        .insight_slider .slick-next {
            right: -110px !important;
            font-size: 25px !important;
            color: #0087bd !important;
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

        .description p {
            font-family: inter;
            font-weight: 400;
            line-height: 26px;
            font-size: 1.25rem;
        }

        .sticky-share-box {
            justify-content: flex-start
        }

        .share-button-container {
            top: 0px;
            gap: 20px;
        }

        .share-button-container i {
            font-size: 22px;
        }

        .social-share-options {
            top: 125%;
        }

        .event-detail-page {
            padding-top: 130px;
        }


        /* slider dot css  */
        /* .insight_slider .slick-dots {
                top: -9px !important;
            } */

        .insight_slider .slick-dots::before {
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

        .insight_slider .slick-dots li {
            margin: 0 2px !important;
            width: 10px;
            height: 10px;
            background-color: #ccc;
            border-radius: 50%;
            transition: background-color 0.3s ease;
        }

        .insight_slider .slick-dots li.slick-active {
            background-color: #FF6A00;
            min-width: 25px;
            border-radius: 5px;
            height: 9px;
        }

        .insight_slider .slick-dots li {
            width: 9px;
            height: 10px;

        }



        @media screen and (min-width:0px) and (max-width:600px) {
            .event-detail-page {
                padding-top: 104px;
            }

            .description p {
                font-family: inter;
                font-weight: 400;
                font-size: 0.87rem;
                line-height: 22px;
            }

            .ecent-share-and-bookmark {
                margin-bottom: 20px !important;
            }
        }

        @media screen and (min-width:426px) and (max-width:1024px) {
            .event-detail-page {
                padding-top: 112px;
            }

            .description p {
                font-family: inter;
                font-weight: 400;
                line-height: 20px;
                font-size: 1rem;
            }

            .ecent-share-and-bookmark {
                margin-bottom: 20px !important;
            }

            .event-detail-banner {
                padding: 122px 0px !important;
            }

        }
    </style>
@endpush

@section('content')
    {{-- <section class="container-fluid  event-detail-banner col-xs-12"
        style="background: url({{ asset($event['banner_img']) }})">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h2 class=" drop-in"></h2>
                    <h1 class="drop-in-2"></h1>
                </div>
            </div>
        </div>
    </section> --}}


    {{-- <section>
        <div>
            <img class="img-fluid" src="{{ asset($event['banner_img']) }}" alt="">
        </div>
    </section> --}}



    <div class="spacing_mobile"></div>
    <div class="spacing-30-tb"></div>


    <div class="container event-detail-page">
        <div class="row">

            <div class="col-lg-4 col-md-12 col-sm-12">

                <div class="mb-4" style="margin-bottom:2.5rem !important">
                    <a class="pod-back-cta cta-font" href="{{ url('events') }}"><i
                            class="fa-solid fa-chevron-left"></i>Back to Our Events</a>
                </div>

                <div class="event-name-date">
                    <h1 class="heading-2" style="margin-bottom:1.5rem !important">{{ $event['event_name'] }}</h1>
                    <h6 class="caption-1" style="margin-bottom:2.5rem !important" >{{ date('d F Y', strtotime($event['event_date'])) }} | {{ $event['location'] }}
                    </h6>
                </div>


                <div class="ecent-share-and-bookmark">

                    <div class="sticky-share-box">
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
                                <i class="fa-regular fa-bookmark"></i>
                            </button>
                        </div>
                        {{-- <button class="bookmark-button" onclick="bookmarkPage()">
                            <i class="fa-regular fa-bookmark"></i>
                        </button> --}}
                    </div>

                    {{-- <button class="bookmark-button" onclick="bookmarkPage()">
                        <i class="fa-regular fa-bookmark"></i>
                    </button> --}}
                </div>
            </div>

            <div class="col-lg-8 col-md-12 col-sm-12">

                <div class="erc-meeting-text">
                            <img class="img-fluid" src="{{ asset($event['banner_img']) }}" alt="" style="border-radius: 26px;margin-top: -12px;margin-bottom:1.5rem !important">
                    {{-- <h1>{{ $event['event_name'] }}</h1>
                    <h6>{{ date('d F Y', strtotime($event['event_date'])) }} | {{ $event['location'] }}</h6> --}}
                    <div class="description">
                        {!! $event['long_desc'] !!}
                    </div>

                    @if (!empty($event['registration_link']) && date('Y-m-d', strtotime($event['registration_expires_at'])) >= date('Y-m-d'))
                        <div class="spacing-30-tb"></div>
                        <a href="{{ $event['registration_link'] }}" target="_blank" class="orange_button"><span
                                class="btn-text-orange">
                                Register Now <i class="fas fa-arrow-right"></i></span>
                        </a>
                    @endif

                </div>
            </div>

        </div>
    </div>

    <div class="spacing-30-tb"></div>
    <div class="spacing_mobile"></div>

    @if (count($images) > 0)
        <div class="container">
            <div class="row">
                <div class="col-md-1"></div>
                <div class="col-md-10 event-gallery">
                    <h1 class="text-center  heading-3">
                        <span class="new-color">Gallery</span>
                    </h1>
                </div>
                <div class="col-md-1"></div>
            </div>
        </div>
        <div class="spacing-30-tb"></div>
        <div class="spacing_mobile"></div>
        <div class="container">
            <div class="row">
                <div class="col-md-8 mx-auto">
                    <div class="insight_box">
                        <div class="insight_slider" id="slider">
                            @foreach ($images as $image)
                                <div class="slide_sbam">
                                    {{-- <img src="{{ asset($image['image_path']) }}" alt="" class=""
                                        height="500" width="900" /> --}}
                                    <img class="img-fluid" src="{{ asset($image['image_path']) }}" alt="" class=""
                                        height="" width="" />
                                </div>
                            @endforeach

                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="spacing"></div>

 <x-home.cta-help-box />
    <div class="spacing-30-tb"></div>
    <div class="spacing_mobile"></div>

@stop

@push('bottom_script')
    @if (count($images) > 0)
        <script type="text/javascript">
            window.onload = function() {
                $('.insight_slider').slick({
                    autoplay: true,
                    autoplaySpeed: 1500,
                    arrows: true,
                    prevArrow: '<button type="button" class="slick-prev"><i class="fa-solid fa-arrow-left"></i></button>',
                    nextArrow: '<button type="button" class="slick-next"><i class="fa-solid fa-arrow-right"></i></button>',
                    centerMode: false,
                    dots: true,
                    slidesToShow: 1,
                    slidesToScroll: 1,
                    responsive: [{
                            breakpoint: 1024,
                            settings: {
                                slidesToShow: 1,
                                slidesToScroll: 1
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
            };
        </script>
    @endif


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
