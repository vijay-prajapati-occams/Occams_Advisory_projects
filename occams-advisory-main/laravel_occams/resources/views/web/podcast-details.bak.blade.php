@extends('layouts.new-layout')

@section('title', 'Podcast Detail')

@section('meta_description', '')

@section('meta_keywords', '')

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
        }

        .podcast-details-title h1 {
            color: #1758A8;
            font-size: 28px;
            line-height: 38px;
        }

        .pod-detail-share a {
            color: #343434;
            font-size: 16px;
            border: 2px solid #D5D5D5;
            border-radius: 7px;
            padding: 4px 10px 7px 10px;
            transition: all 0.3s ease-in-out;
        }
        .pod-detail-share{
            padding: unset;
        }
        .pod-detail-share img{
            width: 15px;
        }

        .podcast-detail-image img {
            width: 794px;
            border-radius: 20px;
        }

        .audio-player {
            position: relative;
            left: 25px;
        }

        .podcast-detail-image p {
            font-size: 19px;
            color: #343434;
            line-height: 25px;
        }

        .podcast-details-article p {
            color: #343434;
            font-size: 19px;
            line-height: 25px;

        }

        .podcast-similar h1 {
            color: #0087BD;
            font-size: 36px;
            line-height: 44px;
            text-align: center;
            font-weight: 600;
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

        .detial-head p {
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
            position: relative;
        }

        .similar-details-cta a {
            /* display: inline; */
            /* color: #343434;
                        font-size: 16px;
                        border: 2px solid #D5D5D5;
                        border-radius: 7px;
                        padding: 4px 10px 7px 10px;
                        transition: all 0.3s ease-in-out; */
        }

        .read-more-cta-podcast a {
            color: #343434;
            font-size: 16px;
            border: 2px solid #D5D5D5;
            border-radius: 7px;
            padding: 4px 10px 7px 10px;
            transition: all 0.3s ease-in-out;
        }

        .podcast-share-cta {
            /* margin-top: 10px; */
            display: inline-block;
        }

        .podcast-share-cta a {
            color: #343434;
            font-size: 16px;
            border: 2px solid #D5D5D5;
            border-radius: 7px;
            padding: 4px 10px 7px 10px;
            transition: all 0.3s ease-in-out;
            /* display: block; */
        }

        .similar-details-cta a:hover {
            color: white;
            background: #F1783C;
            border: 2px solid white;
        }

        /* .similar-details-cta img {
                    height: 16px;
                    padding: 0px 0px 1px 0px;
                } */
    </style>
@endpush

@section('content')
    <div class="spacing"></div>
    <div class="container">
        <div class="row">
            <div class="col-md-2"></div>
            <div class="col-md-8 podcast-date">
                <p>{{date('M d Y')}}</p>
                {{-- <p>Oct 13 2024</p> --}}
            </div>
            <div class="col-md-2"></div>
        </div>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-md-2"></div>
            <div class="col-md-7 podcast-details-title">
                <h1>{{$podcast['name']}}</h1>
            </div>
            <div class="col-md-1 pod-detail-share">
                <a href="">
                    <img src="https://occamsadvisory.com/wp-content/uploads/2023/09/share-icon.svg"alt="">
                </a>
            </div>
            <div class="col-md-2"></div>
        </div>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-md-2"></div>
            <div class="col-md-7 podcast-detail-image">
                <img
                    src="https://occamsadvisory.com/uploads/podcasts/podcast-9/images/Xqxddb6N01P0s2tnziEj70xLEdQG7rww01RJhGxR.webp"alt="">
                <div class="audio-player">
                    <audio controls src="">

                    </audio>
                </div>
                <p><b>Description:</b> {{$podcast['description']}}</p>
            </div>
            <div class="col-md-2"></div>
        </div>
    </div>

    <div class="spacing"></div>

    <div class="container">
        <div class="row">
            <div class="col-md-12 the-occams-way text-center home-globally">
                <h1 data-aos="zoom-in-up" data-aos-duration="1000"><span class="text_line client_text">EPISODE</span>
                    <br>
                    <span class="testimonials_txt">Overview</span>
                </h1>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-md-2"></div>
            <div class="col-md-8 podcast-details-article">
                {{ $podcast['overview'] }}
            </div>
            <div class="col-md-2"></div>
        </div>
    </div>

    <div class="spacing"></div>

    <div class="container" data-aos="fade-right" data-aos-duration="1000">
        <div class="row">
            <div class="col-md-12 podcast-similar">
                <h1>Similar Topic</h1>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row d-flex justify-content-center">
            <div class="col-md-7 podcast-slider">

                @foreach($similarPodcasts as $similarPodcast)
                <div class="podcast-slider-body">
                    <div class="row">
                        <div class="similar-image">
                            <img src="https://occamsadvisory.com/uploads/podcasts/podcast-9/images/Xqxddb6N01P0s2tnziEj70xLEdQG7rww01RJhGxR.webp"
                                alt="">
                            <p>{{date('M d Y', strtotime($similarPodcast['podcast_date']) )}}</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="similar-details">
                            <div class="detial-head">
                                <h1>First Common misconceptions around ERC qualifications</h1>
                                <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum
                                    has
                                    been
                                    the industry's...</p>
                            </div>
                            <div class="similar-details-cta">
                                <div class="read-more-cta-podcast">
                                    <a href="">Read more</a>
                                </div>
                                <div class="podcast-share-cta">
                                    <a href="">
                                        <i class="fa-solid fa-share-nodes"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    <div class="spacing"></div>

@stop

@push('bottom_script')
    <script>
        $(document).ready(function() {
            $('.podcast-slider').slick({
                slidesToShow: 1,
                slidesToScroll: 1,
                autoplay: false,
                arrows: true,
                fade: true,
                dots: true,
                cssEase: 'linear',
                autoplaySpeed: 2000
            });
        });
    </script>
@endpush
