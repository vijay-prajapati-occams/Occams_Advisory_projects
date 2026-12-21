@extends('layouts.new-layout')

@section('title', 'Podcast New')

@section('meta_description', '')

@section('meta_keywords', '')

@push('top_css')
    <style>
        .card_btn-filter {
            text-align: center;
            padding: 3px 6px 3px 10px;
            border-radius: 7px;
            color: #343434;
        }

        .audio-player {
            width: 94%;
            height: 30px !important;
            position: relative;
            left: 12px;
            bottom: 5px;

        }

        .cust_podcst_thumb {
            width: 100% !important;
        }

        .podcast-name h1 {
            color: #1758A8;
            font-size: 28px;
            line-height: 38px;
            font-weight: 500;
            height: unset !important;
            text-align: left !important;
            padding: 0px 16px 0px 9px;

        }

        .podcast-name p {
            color: #343434 !important;
            font-size: 19px;
            line-height: 28px;
            height: unset !important;
            text-align: left !important;
            padding: 0px 0px 0px 9px;
        }

        .podcast-name-cta {
            display: flex;
            gap: 10px;
            padding: 0px 0px 0px 9px;
        }

        .podcast-name a {
            color: #343434;
            font-size: 16px;
            border: 2px solid #D5D5D5;
            border-radius: 7px;
            padding: 4px 10px 7px 10px;
            transition: all 0.3s ease-in-out;
        }

        .podcast-name a:hover {
            color: white;
            background: #F1783C;
            border: 2px solid white;
        }

        .podcast-name img {
            height: 16px;
            padding: 0px 0px 1px 0px;
        }

        .pod-image img {
            border-radius: 20px;
            width: 100%;
        }

        .pod-box-new{
            position: relative;
        }

        .pod-audio audio {
            /* position: absolute;
            bottom: 228px;
            left: 30px; */
            position: absolute;
    bottom: 225px;
    left: 30px;

        }

        .pod-audio audio {
            width: 600px !important;
        }

        .podcast-name h6 {
            font-size: 18px;
            color: #343434;
            line-height: 25px;
            padding-top: 10px;
            margin: unset;
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid podcast_banner services mobile_display_none">
        <div class="container">
            <div class="row">
                <div class="col-md-6 service_content">
                    <h1 class="horizontal-line" data-aos="zoom-in-up" data-aos-duration="1000"> <b>Podcast</b> & Webinar</h1>
                    {{-- <h2 data-aos="zoom-in-down" data-aos-duration="1000" ></h2> --}}
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid podcast_banner services mobile_display_block">
        <div class="container">
            <div class="row">
                <div class="col-md-6 service_content_team">
                    <h1 data-aos="zoom-in-up" data-aos-duration="1000"> <b>Podcast</b> & Webinar</h1>
                    {{-- <h2 data-aos="zoom-in-down" data-aos-duration="1000" class="horizontal-line">Release</h2> --}}
                </div>
            </div>
        </div>
    </div>

    <div class="insight_spacing"></div>

    <div class="container">
        <div div="row" style=" display: flex; justify-content: end;">
            <div class="col-md-10 text-center insight_filter_btn">
                {{-- <div class="filter_btn_spacing">
                <a href="{{ url('podcasts?filter=recommended') }}" class="filter_btn card_btn-filter recommended"
                    for="recommended">Recommended <i class="fa-solid fa-chevron-down fa-xs"></i></a>
            </div> --}}
                <div class="filter_btn_spacing">
                    <a href="{{ url('podcasts?sort=newest') }}" class="filter_btn card_btn-filter newest">Newest</a>
                </div>
                <div class="filter_btn_spacing">
                    <a href="{{ url('podcasts?sort=popularity') }}"
                        class="filter_btn card_btn-filter popularity">Popularity</a>
                </div>
                <div class="filter_btn_spacing">
                    <a href="javascript:void()" class="filter_btn card_btn-filter" onclick="$('#topicFilter').toggle()">By
                        Topic <i class="fa-solid fa-chevron-down fa-xs"></i></a>
                </div>
            </div>
            <div class="col-md-1"></div>
        </div>
        <div div="row" style="margin-top: 15px; display: none;" id="topicFilter">
            <!-- <div class="col-md-4"></div> -->
            <div class="col-md-12 insight_filter_btn">
                {{-- <div class="filter_btn_spacing">
            <a href="javascript:void()" class="filter_btn card_btn" for="recommended">By Topic</a>
        </div> --}}
                {{-- @foreach ($podcastCategories as $category)
                <div class="filter_btn_spacing">
                    <a href="{{ url('podcasts?topic=' . $category['slug']) }}" class="filter_btn card_btn"
                        for="recommended">{{ $category['name'] }}</a>
                </div>
            @endforeach --}}
            </div>
        </div>
    </div>

    <div class="spacing"></div>

    <div class="container">
        <div class="row">
            <div class="col-md-6 pod-box-new">
                <div class="pod-image">
                    <img src="https://occamsadvisory.com/uploads/podcasts/podcast-9/images/Xqxddb6N01P0s2tnziEj70xLEdQG7rww01RJhGxR.webp"
                        alt="">
                </div>
                <div class="pod-audio">
                    <audio controls src="">

                    </audio>
                </div>
                <div class="podcast-name">
                    <div class="row">
                        <h6>Oct 13 2024</h6>
                        <h1>Common misconceptions around ERC qualifications</h1>
                        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum
                            has been the industry's.</p>
                        <div class="podcast-name-cta">
                            <div>
                                <a href="{{url('podcast-details')}}">Read more</a>
                            </div>
                            <div>
                                <a href="">
                                    <img src="https://occamsadvisory.com/wp-content/uploads/2023/09/share-icon.svg"alt="">
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 pod-box-new">
                <div class="pod-image">
                    <img src="https://occamsadvisory.com/uploads/podcasts/podcast-9/images/Xqxddb6N01P0s2tnziEj70xLEdQG7rww01RJhGxR.webp"
                        alt="">
                </div>
                <div class="pod-audio">
                    <audio controls src="">

                    </audio>
                </div>
                <div class="podcast-name">
                    <div class="row">
                        <h6>Oct 13 2024</h6>
                        <h1>Common misconceptions around ERC qualifications</h1>
                        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum
                            has been the industry's.</p>
                        <div class="podcast-name-cta">
                            <div>
                                <a href="{{url('podcast-details')}}">Read more</a>
                            </div>
                            <div>
                                <a href="">
                                    <img src="https://occamsadvisory.com/wp-content/uploads/2023/09/share-icon.svg"alt="">
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 pod-box-new mt-5">
                <div class="pod-image">
                    <img src="https://occamsadvisory.com/uploads/podcasts/podcast-9/images/Xqxddb6N01P0s2tnziEj70xLEdQG7rww01RJhGxR.webp"
                        alt="">
                </div>
                <div class="pod-audio">
                    <audio controls src="">

                    </audio>
                </div>
                <div class="podcast-name">
                    <div class="row">
                        <h6>Oct 13 2024</h6>
                        <h1>Common misconceptions around ERC qualifications</h1>
                        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum
                            has been the industry's.</p>
                        <div class="podcast-name-cta">
                            <div>
                                <a href="{{url('podcast-details')}}">Read more</a>
                            </div>
                            <div>
                                <a href="">
                                    <img src="https://occamsadvisory.com/wp-content/uploads/2023/09/share-icon.svg"alt="">
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 pod-box-new mt-5">
                <div class="pod-image">
                    <img src="https://occamsadvisory.com/uploads/podcasts/podcast-9/images/Xqxddb6N01P0s2tnziEj70xLEdQG7rww01RJhGxR.webp"
                        alt="">
                </div>
                <div class="pod-audio">
                    <audio controls src="">

                    </audio>
                </div>
                <div class="podcast-name">
                    <div class="row">
                        <h6>Oct 13 2024</h6>
                        <h1>Common misconceptions around ERC qualifications</h1>
                        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum
                            has been the industry's.</p>
                        <div class="podcast-name-cta">
                            <div>
                                <a href="{{url('podcast-details')}}">Read more</a>
                            </div>
                            <div>
                                <a href="">
                                    <img src="https://occamsadvisory.com/wp-content/uploads/2023/09/share-icon.svg"alt="">
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div class="spacing"></div>

@stop

@push('bottom_script')
@endpush
