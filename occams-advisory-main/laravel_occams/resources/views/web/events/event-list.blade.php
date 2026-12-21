@extends('layouts.new-layout')

@section('title', 'Occams Advisory: Upcoming and Past Corporate Events |
    Sponsorships and Exhibitions')

@section('meta_description',
    "Discover the full spectrum of corporate events sponsored, exhibited, or
    attended by
    Occam's Advisory. Stay updated on our latest and past corporate engagements,
    including trade shows, conferences, and
    seminars. Join us as we connect, learn, and grow in various industry events.")

@section('meta_keywords',
    "Occam's Advisory, Occams Corporate Events, Occams Event Sponsorships, Occams
    Business
    Exhibitions, Occams Industry Conferences, Occams Trade Shows, Occams
    Professional Seminars, Occams Networking Events,
    Occams Corporate Participation, Occams Event Calendar.")

    @push('top_css')
        {{-- transparent menu css  --}}
        <style>
            .line-limit {
                display: -webkit-box;
                -webkit-line-clamp: 3;
                /* Adjust the number of lines as needed */
                -webkit-box-orient: vertical;
                overflow: hidden;
                text-overflow: ellipsis;
            }
        </style>

        <style>
            .our_event {
                background: url("./assets/images/2026/event-banner-3.webp");
                background-position: center;
                background-size: cover;
            }

            .erc-events {
                position: relative;
                display: inline-block;
                float: right;
            }

            .dropdown-content {
                display: none;
                position: absolute;
                background-color: #ffffff;
                box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
                z-index: 1;
                width: 142px;
                top: 26px;
                right: 0px;
                border-radius: 12px;
                height: auto;
                padding: 10px 0px 10px 17px;
            }

            .erc-events:hover .dropdown-content {
                display: block;
            }

            .dropdown-content a {
                float: left;
                color: black;
                padding: 5px 0px 0px 13px;
                text-decoration: none;
                display: block;
                font-weight: 500;
            }

            .dropdown-content a:hover {
                /* background-color: #f1f1f1; */
            }

            .horizontal-line:after {
                background-color: #FFF;
                content: "";
                display: inline-block;
                height: 2.8px;
                position: relative;
                top: -2px;
                vertical-align: middle;
                width: 5%;
                margin: 7px;
            }

            .event-head {
                padding: 19.37rem 0rem 13rem 0rem;
            }

            .sticky-share-box {
                padding-bottom: 13px;
            }

            .nav_dot::before {
                margin: 11px 20px 0px -16px !important;
            }

            @media only screen and (min-width: 601px) and (max-width: 991px) {
                .event-main {
                    display: flex;
                    flex-direction: column;
                }

                .event-main-image img {
                    height: 93% !important;
                    width: 100% !important;
                }

                .event-text {
                    margin-left: 0px !important;
                }
            }
        </style>
    @endpush

@section('content')
    <div class="container-fluid our_event">
        <div class="container">
            <div class="row">
                <div class="col-md-12 event-head">
                    <h1 class="heading-2 text-white">Our Events</h1>
                </div>
            </div>
        </div>
    </div>

    <div class="spacing-30-tb"></div>

    <div class="container mb-5">
        <form id="form">
            <div class="row">
                {{-- <div class="col-md-1"></div> --}}
                <div class="col-md-6 event-radio">
                    <label class="radio-upcoming">

                        <input
                            type="radio"
                            name="sort"
                            value="latest"
                            @if (!empty($_GET['sort']) && $_GET['sort'] == 'latest') checked @endif
                        > Latest Events
                    </label>
                    <label class="radio-past">
                        <input
                            type="radio"
                            name="sort"
                            value="oldest"
                            @if (!empty($_GET['sort']) && $_GET['sort'] == 'oldest') checked @endif
                        > Oldest Events
                    </label>
                </div>
                <div class="col-md-6 erc-event-list">
                    <div class="erc-events">
                        <input
                            id="category"
                            type="hidden"
                            name="category"
                        >
                        <a href="#">Events <i
                                class="fa-solid fa-chevron-down fa-xs"
                            ></i></a>
                        <div class="dropdown-content">
                            @foreach ($eventCategories as $eventCategory)
                                <a
                                    class="nav_dot"
                                    style="padding-bottom: 0px !important;"
                                    href="javascript:void(0)"
                                    onclick="filter('{{ $eventCategory['slug'] }}')"
                                >
                                    {{ $eventCategory['name'] }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>


            </div>
        </form>
    </div>

    @foreach ($events as $event)
        <div class="container mobile_display_none mb-4">
            <div class="row">
                {{-- <div class="col-md-1"></div> --}}
                <div class="event-main">
                    <div class="col-md-12 col-lg-4 event-main-image">
                        <img
                            src="{{ $event['thumbnail'] }}"
                            alt="event image"
                            class="img-fluid"
                        >
                    </div>

                    <div class="col-md-12 col-lg-8 ">
                        <div class="event-text">
                            <p class="caption-2">
                                {{ date('d F Y', strtotime($event['event_date'])) }}
                                |
                                {{ $event['location'] }}
                            </p>
                            <h1 class="subheadline_medium">
                                {{ $event['event_name'] }}</h1>
                            <h6 class="line-limit caption-1">
                                {{ $event['short_desc'] }}</h6>
                            <a
                                href="{{ url('events/' . $event['slug']) }}"
                                target="_blank"
                                class="orange_button cta-font"
                            >
                                <span class="btn-text-orange">Read More <i
                                        class="fas fa-arrow-right"
                                    ></i></span>
                            </a>
                        </div>
                    </div>
                </div>
                {{-- <div class="col-md-1"></div> --}}
            </div>
        </div>

        {{-- for mobile views  --}}
        <div class="container mobile_display_block">
            <div class="row">
                <div class="col-sm-12">
                    <div class="event-img-mobile">
                        <img
                            class="img-fluid"
                            src="{{ $event['thumbnail'] }}"
                            alt=""
                            height=""
                            width=""
                        >
                    </div>
                    <div class="event-text-mobile event-text">
                        <p class="caption-2">
                            {{ date('d F Y', strtotime($event['event_date'])) }} |
                            {{ $event['location'] }}</p>
                        <h1 class="subheadline_medium">{{ $event['event_name'] }}
                        </h1>
                        <h6 class=" caption-1">{{ $event['short_desc'] }}</h6>
                        <a
                            href="{{ url('events/' . $event['slug']) }}"
                            target="_blank"
                            class="orange_button cta-font"
                        >
                            <span class="btn-text-orange">Read More <i
                                    class="fas fa-arrow-right"
                                ></i></span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endforeach


    <div class="spacing"></div>

    <div class="container">
        <div class="row">
            <div class="col-md-12">
                {{ $events->appends($_GET)->links() }}
            </div>
        </div>
    </div>

    <div class="spacing"></div>

    <x-help />
@stop

@push('bottom_script')
    <script>
        $('[name="sort"]').on('change', function() {
            $('#form').submit()
        })

        function filter(category) {
            $('#category').val(category)
            $('#form').submit();
        }
    </script>




    {{-- transparent menu js  --}}


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const currentUrl = encodeURIComponent(window.location
            .href); // Get and encode the current URL
            const facebookShareUrl =
                `https://www.facebook.com/sharer/sharer.php?u=${currentUrl}`;
            const twitterShareUrl =
                `https://twitter.com/intent/tweet?url=${currentUrl}&text=Check+out+this+page!`;
            const linkedinShareUrl =
                `https://www.linkedin.com/shareArticle?mini=true&url=${currentUrl}&title=Check+this+out!&summary=Found+this+amazing+page!`;

            document.querySelector('.facebook').href = facebookShareUrl;
            document.querySelector('.twitter').href = twitterShareUrl;
            document.querySelector('.linkedin').href = linkedinShareUrl;
        });
    </script>
@endpush
