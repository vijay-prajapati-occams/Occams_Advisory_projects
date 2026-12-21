@extends('layouts.new-layout')

@section('title', 'Podcasts')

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
    </style>
@endpush

@section('content')
    <div class="container-fluid podcast_banner services mobile_display_none">
        <div class="container">
            <div class="row">
                <div class="col-md-6 service_content">
                    <h1 class="horizontal-line" data-aos="zoom-in-up" data-aos-duration="1000"> <b>Podcast</b>  & Webinar</h1>
                    {{-- <h2 data-aos="zoom-in-down" data-aos-duration="1000" ></h2> --}}
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid podcast_banner services mobile_display_block">
        <div class="container">
            <div class="row">
                <div class="col-md-6 service_content_team">
                    <h1 data-aos="zoom-in-up" data-aos-duration="1000"> <b>Podcast</b>  & Webinar</h1>
                    {{-- <h2 data-aos="zoom-in-down" data-aos-duration="1000" class="horizontal-line">Release</h2> --}}
                </div>
            </div>
        </div>
    </div>

    <div class="insight_spacing"></div>

    <div class="container">
        <div div="row" style="
        display: flex;
        justify-content: end;
    ">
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
        </div>
        <div div="row" style="margin-top: 15px; display: none;" id="topicFilter">
            <!-- <div class="col-md-4"></div> -->
            <div class="col-md-12 insight_filter_btn">
                {{-- <div class="filter_btn_spacing">
                <a href="javascript:void()" class="filter_btn card_btn" for="recommended">By Topic</a>
            </div> --}}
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
        <div class="row mt-4 podcast-center">
            @foreach ($podcasts as $podcast)
                <div class="col-md-6 mt-2 mb-4">
                    <div class="pod-card">
                        <div class="pod-card-body">
                            <img src="{{ asset($podcast['thumbnail']) }}" class="img-fluid cust_podcst_thumb">

                            {{-- <p>
                                <span class="abc_d"><b>'</b></span>
                                <span class="abc_o"><b>'</b></span>
                                <span>{{ $podcast['name'] }}</span>
                                <span class="abc_d">,</span>
                                <span class="abc_o">,</span>
                            </p> --}}
                        </div>
                        <div class="audio-player">

                            <audio controls onplay="playPodcast(this, {{ $podcast['id'] }});">
                                <source src="{{ asset($podcast['audio_path']) }}" type="audio/mpeg">
                            </audio>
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
    <div class="insight_spacing"></div>
    {{-- load more CTA  --}}
    {{-- <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                <a href="#" target="_blank" class="orange_button"><span class="btn-text-orange">Load More<i
                            class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div> --}}
    <div class="spacing"></div>
    <x-help />

@stop

@push('bottom_script')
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
    </script>
@endpush
