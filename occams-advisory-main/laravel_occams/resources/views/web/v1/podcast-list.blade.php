@extends('layouts.new-layout')

@section('title', 'Podcasts')

@push('top_css')
<style>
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
            height: unset !important;
            text-align: left !important;
            padding: 0px 16px 0px 0px;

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

        .podcast-name-cta button {
            color: #343434;
            font-size: 16px;
            border: 2px solid #D5D5D5;
            background: white;
            border-radius: 7px;
            padding: 3px 10px 5px 10px;
            transition: all 0.3s ease-in-out;
        }

        .podcast-name-cta button:hover {
            color: white;
            background: #F1783C;
            border: 2px solid white;
        }

        .podcast-name a {
            color: #343434;
            border: 2px solid #D5D5D5;
            border-radius: 7px;
            padding: 4px 10px 7px 10px;
            transition: all 0.3s ease-in-out;
        }

        .read_more_podcast {
            padding: 15px 30px 15px 30px !important;
            background: #F36B21 !important;
            border-radius: 35px !important;
            border: 1px solid #F36B21 !important;
            color: #fff !important;
            transition: all 0.3s ease-in-out;
        }

        .podcast-name a:hover {
            color: white;
            background: #F1783C;
            border: 2px solid white;
        }

        .podcast-name img {
            height: 24px;
            padding: 0px 0px 1px 10px;
            border: none !important;
        }

        .pod-image img {
            border-radius: 20px;
            width: 100%;
        }

        .pod-box-new {
            position: relative;
        }

        .pod-box-new video {
            border-radius: 20px;
        }

        .pod-box-new iframe {
            border: 0;
            border-radius: 20px;
            width: 100%;
            aspect-ratio: 16 / 9;
        }

        .podcast-name {
            padding-right: 20px;
        }

        .pod-audio audio {
            position: absolute;
            bottom: 225px;
            left: 30px;

        }

        .pod-audio audio {
            width: 600px !important;
        }

        .podcast-name h6 {
            color: #343434;
            padding-top: 10px;
            margin: unset;
        }

        .podcast-cta-box {
            margin-bottom: 50px;
        }

        .podcast-list-btn {
            display: flex;
            gap: 10px;
        }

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

        .card_btn_share:hover {
            background: #fff !important;

        }

        .social-share .fa-brands {
            font-size: 16px;
        }

        .share-wrap img {
            transform: rotate(360deg)
        }

        .social-share {
            padding-left: 20px;
        }

        .title-link {
            border: none !important;
            padding-left: 0px !important;

        }

        .title-link:hover {
            background: white !important;
            color: #0077b5 !important;
        }

        .sticky-share-box {
            padding-bottom: 13px;
        }

        .scrollable-buttons {
            display: flex;
            overflow-x: auto;
            overflow-y: hidden;
            width: 100%;
            max-width: 100%;
            white-space: nowrap;
            -webkit-overflow-scrolling: touch;
            -ms-overflow-style: none;
            /* For Internet Explorer and Edge */
            scrollbar-width: none;
            /* For Firefox */
            gap: 20px;
            padding-bottom: 8px;
        }

        .scrollable-buttons .card_btn-filter {
            flex: 0 0 auto;
        }

        @media screen and (min-width: 768px) {
            .scrollable-buttons {
                justify-content: flex-end;
            }
        }

        .scrollable-buttons::-webkit-scrollbar {
            display: none;
            /* For Chrome, Safari, and Opera */
        }
        .insight_filter_btn {
            justify-content: flex-start;
        }

        .podcast-filter-wrap {
            width: 100%;
            min-width: 0;
        }



        @media screen and (min-width:0px) and (max-width:600px) {
            .share-btn-position {
                position: relative !important;
            }

            .social-share {
                padding-left: 18px !important;
            }

            .insight_filter_btn {
                gap: 12px;
            }

            .podcast_banner {
                background-position: 93%;
            }

            .banner-title-box {
                padding: 15.37rem 0rem 15.5rem 0rem !important;
            }

            .banner-title-box h1 {
                padding-right: 200px !important;
            }

        }

        @media screen and (min-width: 600px) and (max-width: 1020px) {
            .podcast_banner {
                background-position: right !important;
            }
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid podcast_banner">
        <div class="container">
            <div class="row">
                <div class="col-md-6 banner-title-box">
                    <h1 class="heading-2">Podcast & Webinar</h1>
                </div>
            </div>
        </div>
    </div>


<div class="insight_spacing"></div>

    <div class="container">
        <div class="row">
            <div class="col-md-12  insight_filter_btn">

                <div class="filter_btn_spacing podcast-filter-wrap">
                    <div class="scrollable-buttons">
                        <a href="{{ url('podcasts?sort=newest') }}" class="filter_btn card_btn-filter newest">Newest</a>
                        <a href="{{ url('podcasts?sort=popularity') }}"
                            class="filter_btn card_btn-filter popularity">Popularity</a>
                        <a href="javascript:void()" class="filter_btn card_btn-filter" onclick="$('#topicFilter').toggle()">
                            By Category <i class="fa-solid fa-chevron-down fa-xs"></i>
                        </a>
                    </div>
                </div>


            </div>
        </div>
        <div class="row" style="margin-top: 30px; display: none;" id="topicFilter">
            <!-- <div class="col-md-4"></div> -->
            <div class="col-md-12 insight_filter_btn">

                @foreach ($podcastCategories as $category)
                    <div class="filter_btn_spacing">
                        <a href="{{ url('podcasts?topic=' . $category['slug']) }}" class="filter_btn card_btn"
                            for="recommended">{{ $category['name'] }}</a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="insight_spacing"></div>

    <div class="container">
        <div class="row podcast-center">
            @foreach ($podcasts as $podcast)
                <div class="col-lg-6 col-md-6 col-sm-12 pod-box-new">
                    <div class="pod-image">
                        @if ($podcast->youtube_embed_url)
                            <iframe
                                src="{{ $podcast->youtube_embed_url }}"
                                title="{{ $podcast['name'] }}"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                referrerpolicy="strict-origin-when-cross-origin"
                                allowfullscreen></iframe>
                        @elseif (!empty($podcast['video_path']))
                            <video style="width: 100%;" class="videoTag" controls>
                                <source src="{{ asset($podcast['video_path']) }}" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        @endif
                    </div>

                    <div class="podcast-name podcast-cta-box">
                        <div class="row">
                            <div class="podcast-info">
                                <h6 class="caption-2">{{ date('M d Y', strtotime($podcast['podcast_date'])) }}</h6>
                                <a class="title-link " href="{{ url('podcasts/' . $podcast['slug']) }}">
                                    <h1 class="two-line subheadline_medium">{{ $podcast['name'] }}</h1>
                                </a>
                            </div>

                            <div class="podcast-name-cta">
                                <div class="podcast-list-btn mt-3">
                                    <div class="">
                                        <a class="cta-font read_more_podcast"
                                            href="{{ url('podcasts/' . $podcast['slug']) }}">Read more</a>
                                    </div>

                                    <div class=" share-btn-position">
                                        <div class="share-wrap">
                                            <div class="social-share"
                                                style="display:none; position: absolute;transform: translateY(-105px);">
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
                                            <a style="border:none !important;" href="javascript:void(0)"
                                                class="card_btn_share" onclick="share(this)">

                                                <img src="https://occamsadvisory.com/wp-content/uploads/2023/09/share-icon.svg"
                                                    alt="" height="16">
                                            </a>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

            @endforeach
        </div>

        <div class="row">
            <div class="col-12">
                {{ $podcasts->appends($_GET)->links() }}
            </div>
        </div>
    </div>
    <div class="spacing"></div>
    <x-home.cta-help-box />
    <div class="spacing"></div>


@stop

@push('bottom_script')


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


    <script type="text/javascript">
        @if (!empty($request['filter']))
            $('.{{ $request['filter'] }}').addClass('active_filter');
        @endif

        @if (!empty($request['sort']))
            $('.{{ $request['sort'] }}').addClass('active_filter');
        @endif

        function playPodcast(el, id) {
            $(el).removeAttr('onplay');
            $.ajax({
                url: "{{ url('podcasts') }}/" + id + "/play",
                type: "POST",
                data: {
                    "_token": "{{ csrf_token() }}"
                },
                success: function(res) {

                }
            })
        }

        $('audio').on('play', function() {
            $('audio').not(this).trigger('pause');
        })

        $('video').on('play', function() {
            $('video').not(this).trigger('pause');
        })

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
