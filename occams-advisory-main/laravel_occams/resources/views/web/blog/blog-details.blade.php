@extends('layouts.new-layout')

@section('title', 'Blog Detail ')

@section('meta_description', '')

@section('meta_keywords', '')

@push('top_css')
    <style type="text/css">
        .recnt-pst-txt a {
            font-size: 18px;
            color: #000000;
            line-height: 30px;
            font-weight: 300;
            font-family: 'Inter';
        }

        .recnt-pst-txt a:hover {
            font-size: 18px;
            color: #ff6a00;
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
            line-height: 50px;
            font-weight: 500;
        }

        .blog-info-txt h5 {
            font-size: 18px;
            line-height: 40px;
            font-weight: 400;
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
            font-size: 20px;
            color: #000000;
        }

        .divider-recnt-pst {
            width: 91%;
            height: 12px;
            border-top: 1px solid #B8B8B8;

        }

        .blog-feature-img {
            border-radius: 20px;
            padding: 10px;
            width: 100%;
            object-fit: cover;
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

        .blog-detail-page {
            padding-top: 150px;
        }

        .first-container {
            margin-top: 0;
        }

        .year-btn {
            font-size: 12px;
            color: #828383;
            padding: 10px 20px;
            background-color: #ffffff;
            border-radius: 50px;
            border: 1px solid #828383;
            margin-bottom: 5px;

        }

        .year-btn:hover {
            font-size: 12px;
            color: #ffffff;
            padding: 10px 20px;
            background-color: #F36B21;
            border-radius: 50px;
            border: none;
            margin-bottom: 5px;
        }

        .month-list {
            padding: 40px 5px 0px 5px;

        }

        .toc-section {
            margin-bottom: 40px;
        }

        .toc {
            list-style: none;
            padding: 0;
        }

        .toc li {
            margin-bottom: 12px;
        }

        .toc-link {
            color: #4a90e2;
            text-decoration: none;
            display: flex;
            align-items: center;
            font-size: 16px;
            line-height: 1.4;
            transition: all 0.3s ease;
            padding: 8px 0;
        }

        .toc-link:hover {
            color: #2c5aa0;
            transform: translateX(5px);
        }

        .toc-link.active {
            color: #2c5aa0;
            font-weight: 600;
        }

        .toc-link .arrow {
            color: #4a90e2;
            margin-right: 8px;
            font-size: 14px;
            transition: transform 0.3s ease;
        }

        .toc-link:hover .arrow {
            transform: rotate(90deg);
        }

        .content-section {
            margin-bottom: 50px;
            scroll-margin-top: 20px;
        }

        .section-title {
            color: #333;
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 25px;
            line-height: 1.3;
        }

        .section-content {
            font-size: 16px;
            line-height: 1.7;
            color: #555;
        }

        .section-content p {
            margin-bottom: 0px !important;
            padding-bottom: 0px !important;
        }

        .section-content h1,
        .section-content h2,
        .section-content h3 {
            color: #333;
            margin: 25px 0 15px 0;
            font-weight: 600;
        }

        .section-content ul,
        .section-content ol {
            margin: 18px 0;
            padding-left: 25px;
        }

        .section-content li {
            margin-bottom: 8px;
        }

        .section-content strong {
            color: #333;
            font-weight: 600;
        }

        /* Smooth scrolling behavior */
        html {
            scroll-behavior: smooth;
        }

        .search-container {
            position: relative;
            width: 100%;
            max-width: 80%;
            margin-bottom: 28px;
        }

        .search-input {
            width: 100%;
            padding: 10px 40px 10px 20px;
            border: 1px solid #ccc;
            border-radius: 50px;
            font-size: 14px;
            outline: none;
            transition: border 0.3s ease;
        }

        .search-input:focus {
            border-color: #333;
        }

        .search-button {
            position: absolute;
            top: 50%;
            right: 20px;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            outline: none;
            cursor: pointer;
            font-size: 16px;
            color: #333;
        }

        .year_active {
            background-color: #FF6A00;
            color: white;
            border: 1px solid #FF6A00;
        }

        .like-btn {
            border: none;
            background: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #777;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease-in-out;
        }

        .like-btn:hover {
            color: #e3342f;
        }

        .like-btn i {
            font-size: 20px;
            transition: transform 0.2s;
        }

        .like-btn:hover i {
            transform: scale(1.2);
        }

        @keyframes pop {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.4);
            }

            100% {
                transform: scale(1);
            }
        }


        .animate-like {
            transform: scale(1.2);
            transition: 0.2s ease;
        }

        .animate-unlike {
            transform: scale(0.9);
            transition: 0.2s ease;
        }

        .count_span {
            background: #f26b21;
            color: #fff;
            padding: 5px 10px;
            border-radius: 15px;
        }

        .count_span i {
            padding: 0px 2px 0px 0px;
        }

        .like-btn {
            background: #f26b21;
            color: #fff;
            padding: 1px 10px;
            border-radius: 15px;
        }

        @media (max-width: 991px) {
            .blog-detail-page {
                padding-top: 112px;
            }

            .blog-info-txt h1 {
                padding-top: 24px;
            }
        }
    </style>
@endpush

@section('content')
    <div class="container first-container blog-detail-page">
        <div class="row align-items-start">
            <div class="col-lg-4 col-md-12 order-2 order-lg-1">
                <div class="container">
                    <div class="row">
                        <div>
                            @php
                                $categorySlug = $post->category->slug ?? ($slug ?? '');
                                $categoryName = $post->category->name ?? ucfirst(str_replace('-', ' ', $slug));

                                $backUrl = match ($categorySlug) {
                                    'press-releases' => route('blogs.press'),
                                    'media-mentions' => route('blogs.media'),
                                    default => route('blogs.index'),
                                };
                            @endphp

                            <a href="{{ $backUrl }}" class="blog-filt-btn">
                                Back to {{ $categoryName }}
                            </a>



                        </div>
                    </div>

                    <div class="row">
                        <div class="blog-info-txt d-none d-md-block">
                            <h1>{{ $post->name }}</h1>
                            <h5>{{ date('M d Y', strtotime($post->blogpost_date)) }} |
                                {{ isset($post->author->name) ? $post->author->name : '' }}</h5>
                            <span class="count_span"><i class="fa fa-eye"></i>{{ $post->play_count }}</span>
                            <button class="like-btn" data-id="{{ $post->id }}">
                                <i id="heart-icon-{{ $post->id }}"
                                    class="{{ $post->is_liked ? 'fa-solid text-red-600' : 'fa-regular text-gray-500' }} fa-heart transition-all duration-300">
                                </i>
                                <span id="like-count-{{ $post->id }}">{{ $post->likes->count() }}</span>

                            </button>
                        </div>
                    </div>

                    <div class="spacing"></div>

                    <div class="row">
                        <div class="col-md-12 the-occams-way text-left home-globally as-seen-title">
                            <h1>
                                <span class="">Recent Posts</span>
                            </h1>
                        </div>
                        <div class="search-container">
                            <input type="text" id="searchFilter" class="search-input" placeholder="Search">
                            <button id="filterBtn" class="search-button">
                                <i class="fas fa-search"></i>
                            </button>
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
                                        <button onclick="fetchBlogPosts({{ $year }})"
                                            id="year_{{ $year }}" class="year-btn">{{ $year }}</button>
                                    @endif
                                @endforeach
                            @endif
                        </div>

                        <div class="container d-none">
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
            <div class="col-lg-8 col-md-12 order-1 order-lg-2">
                <div class="container" id="blog_detail_container">
                    <div class="row">
                        <img class="blog-feature-img"
                            src="{{ asset(Str::replaceFirst('/blog/', '/blog-assets/', str_replace('revamp.', '', $post->thumbnail))) }}"
                            alt="Blog Image">
                        <div class="blog-info-txt d-block d-md-none d-xs-block">
                            <h1>{{ $post->name }}</h1>
                            <h5>{{ date('M d Y', strtotime($post->blogpost_date)) }} |
                                {{ isset($post->author->name) ? $post->author->name : '' }}</h5>
                            <span class="count_span"><i class="fa fa-eye"></i>{{ $post->play_count }}</span>
                            <button class="like-btn" data-id="{{ $post->id }}">
                                <i id="heart-icon-{{ $post->id }}"
                                    class="{{ $post->is_liked ? 'fa-solid text-red-600' : 'fa-regular text-gray-500' }} fa-heart transition-all duration-300">
                                </i>
                                <span id="like-count-{{ $post->id }}">{{ $post->likes->count() }}</span>

                            </button>

                        </div>
                    </div>

                    <div class="row">
                        <div class="blog-text">
                            @if (isset(json_decode($post->overview)->sections))
                                <div class="toc-section">
                                    <ul class="toc">
                                        @foreach (json_decode($post->overview)->sections as $index => $section)
                                            <li><a href="#section-{{ $index + 1 }}" class="toc-link"><i
                                                        class="arrow">▷</i>{{ $section->title }}</a></li>
                                        @endforeach
                                    </ul>
                                </div>

                                <div class="content-sections">
                                    @foreach (json_decode($post->overview)->sections as $index => $section)
                                        <div id="section-{{ $index + 1 }}" class="content-section">
                                            <!-- <h2 class="section-title">{{ $index + 1 }}. {{ $section->title }}</h2> -->
                                            <div class="section-content">
                                                {!! $section->content !!}
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            @if (isset(json_decode($post->overview)->html_content))
                                {!! json_decode($post->overview, true)['html_content'] !!}
                            @else
                                {!! !isset(json_decode($post->overview)->sections) ? $post->overview : '' !!}
                            @endif
                        </div>
                    </div>
                </div>

                <div class="container">
                    <div id="blogPosts" class="row">

                    </div>
                </div>
            </div>

        </div>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-md-12 the-occams-way text-center home-globally as-seen-title">
                <h1>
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
                                src="{{ Str::contains($similarBlog->thumbnail, 'revamp.')
                                    ? str_replace('revamp.', '', asset($similarBlog->thumbnail))
                                    : asset($similarBlog->thumbnail) }}"
                                alt="Card image cap">

                            <div class="deepin_body">
                                <h5 class="card-title">{{ Str::limit($similarBlog->name, 60) }}</h5>

                                @if ($similarBlog->description != '')
                                    <p class="card-text">{{ Str::limit($similarBlog->description, 180) }}</p>
                                @else
                                    <p class="card-text mobile_display_none">
                                        {{ Str::limit($similarBlog->overview, 180) }}
                                    </p>
                                @endif

                                <div class="text-left deep_btn_1">
                                    <a href="{{ route('blog.show', $similarBlog->slug) }}" target="_blank"
                                        class="blog-orange_button">
                                        <span class="blog-btn-text-orange">
                                            Read More <i class="fas fa-arrow-right"></i>
                                        </span>
                                    </a>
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
            let slug = @json($slug);
            let url = "{{ route('fetch.blogposts.year2', ':slug') }}".replace(':slug', slug);

            $('#loader').show(); // Show loader

            $.ajax({
                url: url,
                method: "GET",
                data: {
                    year: year,
                    isArchive: true // 🆕 tell backend to render archive layout
                },
                success: function(response) {
                    $('#blogPosts').html(response.posts); // Update posts
                    $('#loader').hide(); // Hide loader
                    $('#blog_detail_container').hide();
                    $('.blog-info-txt h1').hide();
                    $('.blog-info-txt h5').hide();
                    $('.blog-info-txt span').hide();
                    $('.blog-info-txt button').hide();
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
    <script>
        // Enhanced smooth scrolling with offset
        document.querySelectorAll('.toc-link').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const targetId = this.getAttribute('href').substring(1);
                const targetElement = document.getElementById(targetId);

                if (targetElement) {
                    const offsetTop = targetElement.offsetTop - 20;
                    window.scrollTo({
                        top: offsetTop,
                        behavior: 'smooth'
                    });

                    // Add active state
                    document.querySelectorAll('.toc-link').forEach(l => l.classList.remove('active'));
                    this.classList.add('active');
                }
            });
        });

        // Highlight current section while scrolling
        window.addEventListener('scroll', function() {
            const sections = document.querySelectorAll('.content-section');
            const tocLinks = document.querySelectorAll('.toc-link');

            let current = '';
            sections.forEach(section => {
                const sectionTop = section.offsetTop - 100;
                if (window.pageYOffset >= sectionTop) {
                    current = section.getAttribute('id');
                }
            });

            tocLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === '#' + current) {
                    link.classList.add('active');
                }
            });
        });
    </script>

    <script>
        $(document).on('click', '.like-btn', function() {
            const postId = $(this).data('id');
            const icon = $(`#heart-icon-${postId}`);
            const countSpan = $(`#like-count-${postId}`);

            $.ajax({
                type: 'POST',
                url: `/blog/${postId}/like`,
                data: {
                    _token: '{{ csrf_token() }}',
                },
                success: function(response) {
                    // Toggle icon classes
                    if (icon.hasClass('fa-regular')) {
                        icon.removeClass('fa-regular text-gray-500').addClass(
                            'fa-solid text-red-600 animate-like');
                    } else {
                        icon.removeClass('fa-solid text-red-600').addClass(
                            'fa-regular text-gray-500 animate-unlike');
                    }

                    // Update like count
                    countSpan.text(response.likes);

                    // Remove animation class after animation completes
                    setTimeout(() => {
                        icon.removeClass('animate-like animate-unlike');
                    }, 500);
                },
                error: function() {
                    alert('Something went wrong.');
                }
            });
        });
    </script>
@endpush
