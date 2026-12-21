@extends('layouts.new-layout')

@section('title', $podcast['seo_title'])
@section('meta_description', $podcast['seo_description'])
@section('meta_keywords', $podcast['seo_keywords'])

@push('top_css')
    <style>
        .podcast-div-center {
            display: flex;
            justify-content: space-evenly;
        }

        .podcast-date p {
            color: #343434;
            font-size: 18px;
            line-height: 25px;
            margin: unset;
            padding: unset;
        }

        .podcast-details-title {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .podcast-details-title h1 {
            color: #1758A8;
            font-size: 28px;
            line-height: 38px;
            margin: unset;
        }

        .pod-detail-share a {
            color: #343434;
            font-size: 16px;
            border: 2px solid #D5D5D5;
            border-radius: 7px;
            padding: 4px 10px 7px 10px;
            transition: all 0.3s ease-in-out;
        }

        .pod-detail-share {
            padding: unset;
        }

        .pod-detail-share img {
            width: 15px;
        }

        .podcast-detail-image img {
            width: 794px;
            border-radius: 20px;
        }

        .podcast-detail-image video {
            border-radius: 20px;
        }

        .podcast-detail-image iframe {
            border: 0;
            border-radius: 20px;
            width: 100%;
            aspect-ratio: 16 / 9;
        }


        .audio-player {
            position: relative;
            left: 25px;
        }

        .podcast-detail-image p {
            font-size: 19px;
            color: #343434;
            line-height: 25px;
            padding: 5px 0px;
            margin: unset;
        }

        .podcast-details-article p {
            color: #343434;
            /* font-size: 19px;
                                line-height: 25px; */
            text-align: left;
            margin: unset;
            padding: unset;

        }

        .podcast-similar h1 {
            color: #0087BD;
            font-size: 36px;
            line-height: 44px;
            text-align: center;
            font-weight: 600;
            margin-bottom: 30px;
        }

        .similar-image img {
            border-radius: 20px;
            /* width: 700px; */
            width: 100%;
        }

        .similar-image p {
            margin: unset;
            padding-top: 15px;
        }

        .detial-head h1 {
            color: #1758A8;
            font-size: 28px;
            line-height: 38px;
        }

        .detial-head h2 {
            color: #343434;
            font-size: 19px;
            line-height: 25px;
        }

        .similar-details-cta {
            display: flex;
            justify-content: flex-start;
            align-items: center;
            gap: 20px;
            margin: 0px 0px 10px 0px;
            /* position: absolute; */
        }

        .read-more-cta-podcast a {
            padding: 15px 30px 15px 30px !important;
            background: #F36B21 !important;
            border-radius: 35px !important;
            border: 1px solid #F36B21 !important;
            color: #fff !important;
            transition: all 0.3s ease-in-out;
        }

        .read-more-cta-podcast a:hover {
            background: #F1783C;
            color: white;
            border: 2px solid white;
        }

        .podcast-share-cta img {
            height: 15px;
        }

        .podcast-details-title img {
            height: 15px;
        }

        .podcast-details-title button {
            color: #343434;
            font-size: 16px;
            border: 2px solid #D5D5D5;
            background: white;
            border-radius: 7px;
            padding: 4px 10px 9px 10px;
            transition: all 0.3s ease-in-out;
        }

        .podcast-details-title button:hover {
            background: #F1783C;
            color: white;
            border: 2px solid white;
        }

        .podcast-share-cta button {
            color: #343434;
            font-size: 16px;
            border: 2px solid #D5D5D5;
            background: white;
            border-radius: 7px;
            padding: 9px 10px 9px 10px;
            transition: all 0.3s ease-in-out;
            /* display: block; */
        }

        .similar-details-cta button:hover {
            color: white;
            background: #F1783C;
            border: 2px solid white;
        }

        .podcast-list-btn {
            display: flex;
            gap: 10px;
        }

        .social-share .fbtn {
            width: 30px;
            display: block;
            color: #fff;
            text-align: center;
            line-height: 18px;
            border-radius: 10px;
            margin: 2px 0px;
            padding: 6px 0px;
        }

        .social-share .fa-brands {
            font-size: 16px;
        }

        .share-wrap button {
            border: none !important;
            padding: 9px 10px 8px 10px;
            border-radius: 7px;
            background: white;
        }

        .share-wrap button:hover {
            background: none !important;
            color: white;
            /* border: 1px solid white; */
            /* box-shadow: 0px 0px 1px black; */
        }

        @media screen and (min-width:0px) and (max-width:600px) {
            .share-btn-position {
                position: relative !important;
            }

            .social-share {
                padding-left: 3px !important;
            }

            .pod-content p {
                font-family: inter;
                font-weight: 400 !important;
                line-height: 30px !important;
                font-size: 1rem !important;
            }
            .share-btn-position{
                position:  relative !important;
            }
            .slick-dots li button:before {
                left: 0px !important;
            }
        }

        @media screen and (min-width:426px) and (max-width:1024px) {
            .pod-content p {
                font-family: inter;
                font-weight: 400 !important;
                line-height: 28px !important;
                font-size: 1rem !important;
            }
            .share-btn-position{
                margin-bottom: 20px;
            }

        }


        .social-share {
            padding-left: 4px;
        }

        .slick-next {
            right: -60px;
            top: 214px;
            font-size: 25px;
            color: #0087bd !important;
        }

        .slick-prev {
            left: -60px;
            top: 222px;
            color: #0087bd !important;
            font-size: 25px;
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

        .share-btn-position {
            display: flex;
        }

        .share-btn-position button {
            font-size: 16px;
        }

        .pod-content p {
            font-family: inter;
            font-weight: 400;
            line-height: 36px;
            font-size: 1.25rem;
        }
    </style>
@endpush

@section('content')

    <div class="spacing"></div>


    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-12 col-sm-12 podcast-date">
                <div class="mb-4">
                    <a class="pod-back-cta cta-font" href="{{ url('podcasts') }}"><i class="fa-solid fa-chevron-left"></i> Back
                        to Podcast & Webinar</a>
                </div>
                <div>
                    <h1 class="heading-2">{{ $podcast['name'] }}</h1>
                </div>
                <div>
                    <p class="caption-1">{{ date('M d Y', strtotime($podcast['podcast_date'])) }} | Podcast</p>
                </div>
                <div class="share-btn-position">
                    <div class="share-wrap">
                        <div class="social-share" style="display:none; position: absolute;transform: translateY(-105px);">
                            <a class="fbtn facebook"
                                href="https://www.facebook.com/sharer/sharer.php?u={{ url('podcasts/' . $podcast['slug']) }}"
                                style="background: #3b5998;" target="_blank">
                                <i class="fa-brands fa-facebook-f"></i>
                            </a>
                            <a class="fbtn linkedin"
                                href="https://www.linkedin.com/shareArticle?mini=true&amp;url={{ url('podcasts/' . $podcast['slug']) }}&source="
                                style="background: #0077b5;" target="_blank">
                                <i class="fa-brands fa-linkedin-in"></i>
                            </a>
                            <a class="fbtn twitter"
                                href="https://twitter.com/intent/tweet?text={{ $podcast['name'] }}&url={{ url('podcasts/' . $podcast['slug']) }}"
                                style="background: #55acee;" target="_blank">
                                <i class="fa-brands fa-x-twitter"></i>
                            </a>
                        </div>

                        <button style="padding-top: 4px;" href="javascript:void(0)" class="card_btn_share"
                            onclick="share(this)">
                            <img src="https://occamsadvisory.com/wp-content/uploads/2023/09/share-icon.svg" alt=""
                                height="16">
                        </button>
                    </div>
                    <button class="bookmark-button" onclick="bookmarkPage()">
                        <i class="fa-regular fa-bookmark"></i>
                    </button>
                </div>
            </div>
            <div class="col-lg-8 col-md-12 col-sm-12">
                <div class="podcast-detail-image">
                    @if ($podcast->youtube_embed_url)
                        <iframe
                            src="{{ $podcast->youtube_embed_url }}"
                            title="{{ $podcast['name'] }}"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            referrerpolicy="strict-origin-when-cross-origin"
                            allowfullscreen></iframe>
                    @elseif (!empty($podcast['video_path']))
                        <video style="width: 100%;" controls>
                            <source src="{{ asset($podcast['video_path']) }}" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    @endif

                </div>
                <div class="mt-5 pod-content">
                    <h1><span class="heading-4">Episode Overview</span>
                        <br>
                    </h1>
                    <p class="body-text-1">{!! $podcast['overview'] !!}</p>
                </div>
            </div>
        </div>
    </div>


    <div class="spacing"></div>

    @if (count($similarPodcasts) > 0)
        <div class="container">
            <div class="row">
                <div class="col-md-12 podcast-similar">
                    <h1><span class="new-color heading-3">Similar Topics</span></h1>
                </div>
            </div>
        </div>

        <div class="container">
            <div class="row d-flex justify-content-center">
                <div class="col-lg-7 podcast-slider">

                    @foreach ($similarPodcasts as $similarPodcast)
                        <div class="podcast-slider-body">
                            <div class="row">
                                <div class="similar-image">
                                    <img src="{{ asset($similarPodcast['thumbnail']) }}" alt="">
                                    <p>{{ date('M d Y', strtotime($similarPodcast['podcast_date'])) }}</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="similar-details">
                                    <div class="detial-head">
                                        <h1 class="two-line">{{ $similarPodcast['name'] }}</h1>
                                        {{-- <h2 class="three-line">{{ $similarPodcast['description'] }}</h2> --}}
                                    </div>
                                    <div class="similar-details-cta mt-4">
                                        <div class="read-more-cta-podcast">
                                            <a href="{{ url('podcasts/' . $similarPodcast['slug']) }}">Read more</a>
                                        </div>
                                        <div class=" share-btn-position">
                                            <div class="share-wrap">
                                                <div class="social-share"
                                                    style="display:none; position: absolute;transform: translateY(-105px);">
                                                    <a class="fbtn facebook"
                                                        href="https://www.facebook.com/sharer/sharer.php?u={{ url('podcasts/' . $similarPodcast['slug']) }}"
                                                        style="background: #3b5998;" target="_blank">
                                                        <i class="fa-brands fa-facebook-f"></i>
                                                    </a>
                                                    <a class="fbtn linkedin"
                                                        href="https://www.linkedin.com/shareArticle?mini=true&amp;url={{ url('podcasts/' . $similarPodcast['slug']) }}&source="
                                                        style="background: #0077b5;" target="_blank">
                                                        <i class="fa-brands fa-linkedin-in"></i>
                                                    </a>
                                                    <a class="fbtn twitter"
                                                        href="https://twitter.com/intent/tweet?text={{ $podcast['name'] }}&url={{ url('podcasts/' . $similarPodcast['slug']) }}"
                                                        style="background: #55acee;" target="_blank">
                                                        <i class="fa-brands fa-x-twitter"></i>
                                                    </a>
                                                </div>

                                                <button href="javascript:void(0)" class="card_btn_share"
                                                    onclick="share(this)">
                                                    <img src="https://occamsadvisory.com/wp-content/uploads/2023/09/share-icon.svg"
                                                        alt="" height="24">
                                                </button>

                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>



    @endif
    <div class="spacing"></div>
    <div class="spacing"></div>

@stop

@push('bottom_script')
    <script>
        $(document).ready(function() {
            $('.podcast-slider').slick({
                slidesToShow: 1,
                slidesToScroll: 1,
                autoplay: true,
                arrows: true,
                prevArrow: '<button type="button" class="slick-prev"><i class="fa-solid fa-arrow-left"></i></button>',
                nextArrow: '<button type="button" class="slick-next"><i class="fa-solid fa-arrow-right"></i></button>',
                fade: true,
                dots: true,
                cssEase: 'linear',
                autoplaySpeed: 2000
            });
        });
    </script>
    <script type="text/javascript">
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
@endpush
