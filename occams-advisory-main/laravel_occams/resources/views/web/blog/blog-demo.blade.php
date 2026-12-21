@extends('layouts.new-layout')

@section('title', 'Blog Detail ')

@section('meta_description', '')

@section('meta_keywords', '')

@push('top_css')
    <style type="text/css">
        .recnt-pst-txt a {
            font-size: 26px;
            color: #000000;
            text-decoration: none;
        }

        .blog-text img {
            max-width: 100% !important;
            height: 100% !important;
        }

        .blog-filt-btn {
            text-align: center;
            color: #000000;
            font-size: 16px;
            padding: 10px 20px 10px 20px;
            border-radius: 35px;
            border: 1px solid #828383;
            cursor: pointer;
            margin-left: 6px;
            background-color: #ffff;
        }

        .blog-filt-btn:hover {
            color: #000000;
        }

        .blog-info-txt h1 {
            font-size: 40px;
            padding: 40px 0px;
        }

        .blog-info-txt h5 {
            font-size: 20px;
            line-height: 1.6;
        }

        .the-occams-way {
            padding-bottom: 50px;
            padding-top: 16px;
        }

        .the-occams-way h1 {
            line-height: 0.9 !important;
        }

        .the-occams-way p {
            padding: 0px 220px 0px 200px;
            color: #afafaf;
            text-align: center;
        }

        .home-globally h2 {
            font-family: "Lato", arial, sans-serif;
            font-weight: 700 !important;
            font-size: 42px !important;

        }

        .home-globally h1 {
            font-family: "Lato", arial, sans-serif;
            font-weight: 700 !important;
            font-size: 42px !important;

        }

        .as-seen-title span {
            background: linear-gradient(90deg, #F36B21 0%, #1758A8 100%);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-size: 36px;
            font-weight: 700;
        }

        .recnt-pst-txt {
            font-size: 30px;
            color: #000000;
        }

        .divider-recnt-pst {
            width: 91%;
            height: 12px;
            border-top: 1px solid #B8B8B8;

        }

        .blog-feature-img {
            border-radius: 20px;
            padding: 10px 10px;
        }

        .blog-text {
            font-size: 20px;
            padding: 60px 0px 20px 0px;
        }

        .sub-title p {
            font-size: 16px;
            color: #707070;
        }

        .card-block {
            padding: 20px;
        }

        .blog-card {
            border-radius: 16px 16px 16px 16px;
            overflow: hidden;
        }

        .blog-card img {
            margin-bottom: 15px;
            border-radius: 20px;
        }

        .blog-card {
            border-radius: 16px 16px 16px 16px;
            overflow: hidden;
        }

        .blog-card img {
            margin-bottom: 15px;
            border-radius: 20px;
        }

        .card-img-top {
            width: 100%;
        }

        .deepin_body {
            padding: 30px 30px;
            border: 1px solid #D5D5D5;
            border-radius: 20px;
        }

        .card-title {
            font-weight: 600;
            font-size: 16px;
            color: #000000 !important;
            line-height: 1.4em;
        }

        .blog-date {
            margin: unset;
        }

        .et_pb_divider_internal_deepblog {
            margin-left: -28px;
        }

        .et_pb_divider_internal_deepblog:before {
            border-top-color: #2a2a2a;
            border-top-width: 2px;
        }

        .et_pb_divider_internal_deepblog:before {
            content: "";
            width: 18%;
            height: 12px;
            display: block;
            border-top-color: #000 !important;
            border-top: 3px solid rgb(0 0 0);
            position: relative;
            left: 29px;
        }

        .card-text {
            font-size: 16px;
            padding-top: 14px;
        }

        .text-left_tax {
            padding: 100px;
        }

        .deep_btn_1 {
            padding-top: 23px;
        }

        .blog-orange_button {
            padding: 10px 10px 10px 20px;
            position: relative;
            background-color: #ff6a00;
            border-radius: 50px;
            cursor: pointer;
            outline: none;
            overflow: hidden;
            transition: 500ms;
            color: #FFFFFF !important;
            border-width: 2px !important;
            border-radius: 53px;
            font-size: 15px;
            font-weight: 100 !important;
        }

        .blog-orange_button .blog-btn-text-orange .fas {
            opacity: 0;
            transform: translateX(50%) !important;
            font-size: 13px;
        }

        .blog-btn-text-orange:hover .fas {
            opacity: 1;
            transition: all 0.3s ease-in-out;
            transform: translateX(70%) !important;
        }

        .blog-btn-text-orange:hover {
            transform: translateX(-7px);
            transition: all 0.3s ease-in-out;
            display: inline-block;
        }

        .aply_now.fa-arrow-right {
            position: absolute;
            font-size: 13px;
            top: 33%;
            color: white;
            transform: translateX(600%);
            opacity: 0;
        }

        .aply_now:hover .fa-arrow-right {
            opacity: 1;
            transform: translateX(90%) !important;
            font-size: 13px;
            transition: 0.5s all ease-in-out;
        }

        .year-btn {
            font-size: 12px;
            color: #828383;
            padding: 10px 20px;
            background-color: #ffffff;
            border-radius: 50px;
            border: 1px solid #828383;
        }

        .year-btn:hover {
            font-size: 12px;
            color: #ffffff;
            padding: 10px 20px;
            background-color: #F36B21;
            border-radius: 50px;
            border: none;
        }

        .month-list {
            padding: 40px 5px 0px 5px;

        }

        .month-list a {
            margin-top: 0px;
            margin-bottom: 0px;
            font-weight: 600;
            color: #000;
        }

        .month-list-left {
            width: 36%;
            border-right: 1px solid;
            line-height: 2;
        }

        .month-list-right {
            width: 40%;
            padding-left: 50px;
            line-height: 2;
        }

        .first-container {
            margin-top: 50px;
        }

        .year-btn {
            font-size: 12px;
            color: #828383;
            padding: 10px 20px;
            background-color: #ffffff;
            border-radius: 50px;
            border: 1px solid #828383;
        }

        .year-btn:hover {
            font-size: 12px;
            color: #ffffff;
            padding: 10px 20px;
            background-color: #F36B21;
            border-radius: 50px;
            border: none;
        }

        .month-list {
            padding: 40px 5px 0px 5px;

        }
    </style>
@endpush

@section('content')
    <div class="container first-container">
        <div class="row">
            {{-- <div class="col-md-4">
                <div class="container">
                    <div class="row">
                        <div>
                            <a href="{{ route('blogposts', $post->category->slug) }}" class="blog-filt-btn"><i
                                    class="fa-solid fa-chevron-left fa-xs"></i> Back to
                                Blogs</a>
                        </div>
                    </div>

                    <div class="row">
                        <div class="blog-info-txt">
                            <h1>{{ $post->name }}</h1>
                            <h5>{{ date('M d Y', strtotime($post->blogpost_date)) }} |
                                {{ isset($post->author->name) ? $post->author->name : '' }}</h5>
                        </div>
                    </div>

                    <div class="spacing"></div>

                    <div class="row">
                        <div class="col-md-12 the-occams-way text-left home-globally as-seen-title">
                            <h1 data-aos="fade-up" data-aos-duration="1000">
                                <span class="">Recent Posts</span>
                            </h1>
                        </div>



                        <div class="container">
                            <div id="blogPostsTitle">
                                @include('web.blog.post-title', ['latestBlogs' => $latestBlogs])
                            </div>
                        </div>

                        <div class="col-md-12 the-occams-way text-left home-globally as-seen-title">
                            <h1 data-aos="fade-up" data-aos-duration="1000">
                                <span class="">Archives</span>
                            </h1>
                        </div>

                        <div id="years_dom">
                            @if ($years && count($years) > 0)
                                @foreach ($years as $year)
                                    @if ($year != '')
                                        <!-- <a href="{{ route('blogs.archive', ['year' => $year]) }}" class="year-btn">{{ $year }}</a> -->
                                        <button onclick="fetchBlogPosts({{ $year }})" id="year_{{ $year }}"
                                            class="year-btn">{{ $year }}</button>
                                    @endif
                                @endforeach
                            @endif
                        </div>

                        <div class="container">
                            <div class="row month-list">
                                <div class="col-md-6 text-left month-list-left">
                                    <a href="javascript:void()" data-month="1"
                                        onclick="fetchMonthwise('1');">January</a><br>
                                    <a href="javascript:void()" data-month="2"
                                        onclick="fetchMonthwise('2');">February</a><br>
                                    <a href="javascript:void()" data-month="3" onclick="fetchMonthwise('3');">March</a><br>
                                    <a href="javascript:void()" data-month="4" onclick="fetchMonthwise('4');">April</a><br>
                                    <a href="javascript:void()" data-month="5" onclick="fetchMonthwise('5');">May</a><br>
                                    <a href="javascript:void()" data-month="6" onclick="fetchMonthwise('6');">June</a><br>
                                </div>
                                <div class="col-md-6 text-left month-list-right">
                                    <a href="javascript:void()" data-month="7" onclick="fetchMonthwise('7');">July</a><br>
                                    <a href="javascript:void()" data-month="8" onclick="fetchMonthwise('8');">August</a><br>
                                    <a href="javascript:void()" data-month="9"
                                        onclick="fetchMonthwise('9');">September</a><br>
                                    <a href="javascript:void()" data-month="10"
                                        onclick="fetchMonthwise('10');">October</a><br>
                                    <a href="javascript:void()" data-month="11"
                                        onclick="fetchMonthwise('11');">November</a><br>
                                    <a href="javascript:void()" data-month="12"
                                        onclick="fetchMonthwise('12');">December</a><br>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div> --}}
            <div class="col-lg-8 col-md-12">
                <div class="container" id="blog_detail_container">
                    <div class="row">
                        <img class="blog-feature-img"
                            src="{{ Str::contains($post->thumbnail, 'revamp.') ? str_replace('revamp.', '', asset($post->thumbnail)) : asset($post->thumbnail) }}">
                    </div>

                    <div class="row">
                        <div class="blog-text">


                            {!! $post->overview !!}
                        </div>
                    </div>
                </div>


                <div id="blogPosts">

                </div>
            </div>
             <div class="col-lg-4 col-md-12">
                <div class="container">
                    <div class="row">
                        <div>
                            <a href="{{ route('blogposts', $post->category->slug) }}" class="blog-filt-btn"><i
                                    class="fa-solid fa-chevron-left fa-xs"></i> Back to
                                Blogs</a>
                        </div>
                    </div>

                    <div class="row">
                        <div class="blog-info-txt">
                            <h1>{{ $post->name }}</h1>
                            <h5>{{ date('M d Y', strtotime($post->blogpost_date)) }} |
                                {{ isset($post->author->name) ? $post->author->name : '' }}</h5>
                        </div>
                    </div>

                    <div class="spacing"></div>

                    <div class="row">
                        <div class="col-md-12 the-occams-way text-left home-globally as-seen-title">
                            <h1 >
                                <span class="">Recent Posts</span>
                            </h1>
                        </div>



                        <div class="container">
                            <div id="blogPostsTitle">
                                @include('web.blog.post-title', ['latestBlogs' => $latestBlogs])
                            </div>
                        </div>

                        <div class="col-md-12 the-occams-way text-left home-globally as-seen-title">
                            <h1>
                                <span class="">Archives</span>
                            </h1>
                        </div>

                        <div id="years_dom">
                            @if ($years && count($years) > 0)
                                @foreach ($years as $year)
                                    @if ($year != '')
                                        <!-- <a href="{{ route('blogs.archive', ['year' => $year]) }}" class="year-btn">{{ $year }}</a> -->
                                        <button onclick="fetchBlogPosts({{ $year }})" id="year_{{ $year }}"
                                            class="year-btn">{{ $year }}</button>
                                    @endif
                                @endforeach
                            @endif
                        </div>

                        <div class="container">
                            <div class="row month-list">
                                <div class="col-md-6 text-left month-list-left">
                                    <a href="javascript:void()" data-month="1"
                                        onclick="fetchMonthwise('1');">January</a><br>
                                    <a href="javascript:void()" data-month="2"
                                        onclick="fetchMonthwise('2');">February</a><br>
                                    <a href="javascript:void()" data-month="3" onclick="fetchMonthwise('3');">March</a><br>
                                    <a href="javascript:void()" data-month="4" onclick="fetchMonthwise('4');">April</a><br>
                                    <a href="javascript:void()" data-month="5" onclick="fetchMonthwise('5');">May</a><br>
                                    <a href="javascript:void()" data-month="6" onclick="fetchMonthwise('6');">June</a><br>
                                </div>
                                <div class="col-md-6 text-left month-list-right">
                                    <a href="javascript:void()" data-month="7" onclick="fetchMonthwise('7');">July</a><br>
                                    <a href="javascript:void()" data-month="8" onclick="fetchMonthwise('8');">August</a><br>
                                    <a href="javascript:void()" data-month="9"
                                        onclick="fetchMonthwise('9');">September</a><br>
                                    <a href="javascript:void()" data-month="10"
                                        onclick="fetchMonthwise('10');">October</a><br>
                                    <a href="javascript:void()" data-month="11"
                                        onclick="fetchMonthwise('11');">November</a><br>
                                    <a href="javascript:void()" data-month="12"
                                        onclick="fetchMonthwise('12');">December</a><br>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-md-12 the-occams-way text-center home-globally as-seen-title">
                <h1 >
                    <span class="">Related Topic Blog</span>
                </h1>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row">
            @if ($similarBlogs && $similarBlogs->count() > 0)
                @foreach ($similarBlogs as $similarBlog)
                    <div class="col-md-4 card-block">
                        <div class="blog-card">
                            <img class="card-img-top"
                                src="{{ Str::contains($similarBlog->thumbnail, 'revamp.') ? str_replace('revamp.', '', asset($similarBlog->thumbnail)) : asset($similarBlog->thumbnail) }}"
                                alt="Card image cap">
                            <div class="deepin_body">
                                <h5 class="card-title">{{ $similarBlog->name }}</h5>
                                @if ($similarBlog->description != '')
                                    <p class="card-text">{{ Str::limit($similarBlog->description, 300) }}</p>
                                @else
                                     <p class="card-text mobile_display_none">{{ Str::limit($similarBlog->overview, 300) }}</p>
                                @endif
                                <div class="text-left deep_btn_1">
                                    <a href="{{ route('blogs.show', [$similarBlog->category->slug, $similarBlog->slug]) }}"
                                        target="_blank" class="blog-orange_button"><span class="blog-btn-text-orange">Read
                                            More<i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>

    </div>

    <div class="spacing"></div>
    <div class="spacing"></div>
@stop

@push('bottom_script')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
        integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script>
        function fetchBlogPosts(year) {
            // let category = $('#categoryFilter').val();

            let slug = @json($slug);
            // var url = "{{ route('fetch.blogposts.year', ':slug') }}".replace(':slug', slug);
            var url = "{{ route('fetch.blogposts.year2', ':slug') }}".replace(':slug', slug);
            $('#loader').show(); // Show loader

            $.ajax({
                url: url,
                method: "GET",
                data: {
                    year: year
                },
                success: function(response) {
                    $('#blogPosts').html(response.posts); // Update posts
                    $('#loader').hide(); // Hide loader
                    $('#blog_detail_container').hide();
                    $('#years_dom').find('.year-btn').removeClass("year_active");
                    $('#years_dom').find('#year_' + year).addClass("year_active");
                },
                error: function() {
                    alert("Failed to load posts!");
                    $('#loader').hide();
                }
            });
        }

        function fetchMonthwise(month) {
            $('#loader').show(); // Show loader
            let slug = @json($slug);
            let year = $('#years_dom').find('.year_active').text();
            var url = "{{ route('fetch.blogposts.year2', ':slug') }}".replace(':slug', slug);

            $.ajax({
                url: url,
                method: "GET",
                data: {
                    year: year,
                    month: month
                },
                success: function(response) {
                    $('#blogPosts').html(response.posts); // Update posts
                    $('#loader').hide(); // Hide loader
                    var i = 0;
                    $('.month-list a').each(function() {
                        i++;
                        if (i == month) {
                            $(this).attr("class", "month_active");
                        } else {
                            $(this).attr("class", "");
                        }
                    })
                },
                error: function() {
                    alert("Failed to load posts!");
                    $('#loader').hide();
                }
            });
        }

        function searchBlogs() {
            let search = $('#searchFilter').val();

            $('#loader').show(); // Show loader

            $.ajax({
                url: "/fetch-blogposts",
                method: "GET",
                data: {
                    search: search
                },
                success: function(response) {
                    $('#blogPostsTitle').html(response.posts); // Update posts
                    $('#loader').hide(); // Hide loader
                },
                error: function() {
                    alert("Failed to load posts!");
                    $('#loader').hide();
                }
            });
        }

        $('#filterBtn').on('click', function() {
            searchBlogs();
        });
    </script>
    <script>
        $(document).on('click', '#loadMoreBtn', function() {
            let btn = $(this);
            let offset = $('#loadMoreBtn').data('offset');
            let slug = @json($slug);
            let year = $('#years_dom').find('.year_active').text();
            let month = $('.month-list').find('.month_active').data('month');

            let url = `/blog/${slug}/posts/year`; // or use route() if preferred

            btn.text('Loading...').attr('disabled', true);
            btn.hide();

            $.ajax({
                url: url,
                method: 'GET',
                data: {
                    offset: offset,
                    year: year,
                    month: month
                },
                success: function(response) {
                    if (response.posts.trim() !== '') {
                        $('#blogPosts').append(response.posts);

                        if (response.hasMore) {
                            // Update offset
                            // btn.data('offset', response.offset);
                            $('#loadMoreBtn').data('offset', response.offset);
                            btn.text('Load More').attr('disabled', false);
                        } else {
                            $('#loadMoreWrapper').html('<p class="mt-3">No more posts to load.</p>');
                        }
                    } else {
                        $('#loadMoreWrapper').html('<p class="mt-3">No more posts to load.</p>');
                    }
                },
                error: function() {
                    alert('Error loading more posts.');
                    btn.text('Load More').attr('disabled', false);
                }
            });
        });
    </script>


@endpush
