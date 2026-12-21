@extends('layouts.new-layout')

@section('title', ($caseStudy->seo_title ?: $caseStudy->name) . ' | Occams Advisory')

@section('meta_description', $caseStudy->seo_description ?? '')

@section('meta_keywords', $caseStudy->seo_keywords ?? '')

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
            color: #ff6a00;
        }

        .blog-text img {
            max-width: 100% !important;
            height: 100% !important;
        }

        .case-study-back-btn {
            gap: 8px;
            margin-left: 6px;
            text-decoration: none;
        }

        .blog-info-txt h1 {
            font-size: 40px;
            padding: 40px 0;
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
            padding: 60px 0 20px;
        }

        .card-block {
            padding: 20px;
        }

        .blog-card {
            border-radius: 16px;
            overflow: hidden;
        }

        .blog-card img {
            margin-bottom: 15px;
            border-radius: 20px;
            width: 100%;
            aspect-ratio: 16 / 10;
            object-fit: cover;
        }

        .deepin_body {
            padding: 30px;
            border: 1px solid #D5D5D5;
            border-radius: 20px;
        }

        .card-title {
            font-weight: 600;
            font-size: 16px;
            color: #000000 !important;
            line-height: 1.4em;
        }

        .card-text {
            font-size: 16px;
            padding-top: 14px;
        }

        .deep_btn_1 {
            padding-top: 23px;
        }

        .blog-orange_button {
            padding: 10px 10px 10px 20px;
            position: relative;
            background-color: #ff6a00;
            border-radius: 53px;
            cursor: pointer;
            outline: none;
            overflow: hidden;
            transition: 500ms;
            color: #FFFFFF !important;
            border-width: 2px !important;
            font-size: 15px;
            font-weight: 100 !important;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .blog-btn-text-orange:hover {
            transform: translateX(-7px);
            transition: all 0.3s ease-in-out;
            display: inline-block;
        }

        .case-study-detail-page {
            padding-top: 150px;
        }

        .first-container {
            margin-top: 0;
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

        .toc-link:hover,
        .toc-link.active {
            color: #2c5aa0;
        }

        .toc-link:hover {
            transform: translateX(5px);
        }

        .toc-link.active {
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

        .section-content {
            font-size: 16px;
            line-height: 1.7;
            color: #555;
        }

        .section-content p {
            margin-bottom: 0 !important;
            padding-bottom: 0 !important;
        }

        .section-content h1,
        .section-content h2,
        .section-content h3 {
            color: #333;
            margin: 25px 0 15px;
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

        .like-btn {
            border: none;
            background: #f26b21;
            color: #fff;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            padding: 1px 10px;
            border-radius: 15px;
            transition: all 0.2s ease-in-out;
        }

        .like-btn i {
            font-size: 20px;
            transition: transform 0.2s;
        }

        .like-btn:hover i {
            transform: scale(1.2);
        }

        .count_span {
            background: #f26b21;
            color: #fff;
            padding: 5px 10px;
            border-radius: 15px;
        }

        .count_span i {
            padding: 0 2px 0 0;
        }

        .animate-like {
            transform: scale(1.2);
            transition: 0.2s ease;
        }

        .animate-unlike {
            transform: scale(0.9);
            transition: 0.2s ease;
        }

        @media (max-width: 991px) {
            .case-study-detail-page {
                padding-top: 112px;
            }

            .blog-info-txt h1 {
                padding-top: 24px;
            }
        }
    </style>
@endpush

@section('content')
    @php
        $thumbnail = $caseStudy->thumbnail;
        $thumbnailUrl = Str::startsWith($thumbnail ?? '', ['http://', 'https://']) ? $thumbnail : asset($thumbnail);
    @endphp

    <div class="container first-container case-study-detail-page">
        <div class="row align-items-start">
            <div class="col-lg-4 col-md-12 order-2 order-lg-1">
                <div class="container">
                    <div class="row">
                        <div>
                            <a href="{{ route('case-study.index') }}" class="d-inline-flex align-items-center text-white rounded-pill large-btn btn-professional cta-large case-study-back-btn">
                                Back to Case Studies
                            </a>
                        </div>
                    </div>

                    <div class="row">
                        <div class="blog-info-txt d-none d-md-block">
                            <h1>{{ $caseStudy->name }}</h1>
                            <h5>
                                {{ isset($caseStudy->author->name) ? $caseStudy->author->name : '' }}
                            </h5>
                            <span class="count_span"><i class="fa fa-eye"></i>{{ $caseStudy->play_count }}</span>
                            <button class="like-btn" data-id="{{ $caseStudy->id }}">
                                <i id="heart-icon-{{ $caseStudy->id }}"
                                    class="{{ $caseStudy->is_liked ? 'fa-solid text-red-600' : 'fa-regular text-gray-500' }} fa-heart transition-all duration-300">
                                </i>
                                <span id="like-count-{{ $caseStudy->id }}">{{ $caseStudy->likes->count() }}</span>
                            </button>
                        </div>
                    </div>

                    <div class="spacing"></div>

                    <div class="row">
                        <div class="col-md-12 the-occams-way text-left home-globally as-seen-title">
                            <h1>
                                <span>Recent Posts</span>
                            </h1>
                        </div>
                        <div class="search-container">
                            <input type="text" id="searchFilter" class="search-input" placeholder="Search">
                            <button id="filterBtn" class="search-button">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>

                        <div class="container">
                            <div id="caseStudyRecentPosts">
                                @foreach ($latestCaseStudies as $latestCaseStudy)
                                    <div class="recnt-pst-txt case-study-recent-item" data-title="{{ strtolower($latestCaseStudy->name . ' ' . optional($latestCaseStudy->category)->name) }}">
                                        <a href="{{ route('case-study.show', $latestCaseStudy->slug) }}">{{ $latestCaseStudy->name }}</a>
                                        <p>Industry - {{ $latestCaseStudy->category->name ?? 'Case Study' }}</p>
                                        <div class="divider-recnt-pst"></div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-8 col-md-12 order-1 order-lg-2">
                <div class="container" id="blog_detail_container">
                    <div class="row">
                        @if ($thumbnail)
                            <img class="blog-feature-img" src="{{ $thumbnailUrl }}" alt="{{ $caseStudy->name }}">
                        @endif

                        <div class="blog-info-txt d-block d-md-none d-xs-block">
                            <h1>{{ $caseStudy->name }}</h1>
                            <h5>
                                {{ isset($caseStudy->author->name) ? $caseStudy->author->name : '' }}
                            </h5>
                            <span class="count_span"><i class="fa fa-eye"></i>{{ $caseStudy->play_count }}</span>
                            <button class="like-btn" data-id="{{ $caseStudy->id }}">
                                <i id="heart-icon-mobile-{{ $caseStudy->id }}"
                                    class="{{ $caseStudy->is_liked ? 'fa-solid text-red-600' : 'fa-regular text-gray-500' }} fa-heart transition-all duration-300">
                                </i>
                                <span id="like-count-mobile-{{ $caseStudy->id }}">{{ $caseStudy->likes->count() }}</span>
                            </button>
                        </div>
                    </div>

                    <div class="row">
                        <div class="blog-text">
                            @if (isset(json_decode($caseStudy->overview)->sections))
                                <div class="toc-section">
                                    <ul class="toc">
                                        @foreach (json_decode($caseStudy->overview)->sections as $index => $section)
                                            @if (!empty($section->title))
                                                <li>
                                                    <a href="#section-{{ $index + 1 }}" class="toc-link">
                                                        <i class="arrow">▷</i>{{ $section->title }}
                                                    </a>
                                                </li>
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>

                                <div class="content-sections">
                                    @foreach (json_decode($caseStudy->overview)->sections as $index => $section)
                                        <div id="section-{{ $index + 1 }}" class="content-section">
                                            <div class="section-content">
                                                @if (!empty($section->title))
                                                    <h2>{{ $section->title }}</h2>
                                                @endif
                                                {!! $section->content !!}
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            @if (isset(json_decode($caseStudy->overview)->html_content))
                                {!! json_decode($caseStudy->overview, true)['html_content'] !!}
                            @else
                                {!! !isset(json_decode($caseStudy->overview)->sections) ? $caseStudy->overview : '' !!}
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-md-12 the-occams-way text-center home-globally as-seen-title">
                <h1>
                    <span>Related Topic Case Studies</span>
                </h1>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row">
            @if ($relatedCaseStudies && $relatedCaseStudies->count() > 0)
                @foreach ($relatedCaseStudies as $relatedCaseStudy)
                    @php
                        $relatedThumbnail = $relatedCaseStudy->thumbnail;
                        $relatedThumbnailUrl = Str::startsWith($relatedThumbnail ?? '', ['http://', 'https://']) ? $relatedThumbnail : asset($relatedThumbnail);
                    @endphp
                    <div class="col-md-4 card-block">
                        <div class="blog-card">
                            @if ($relatedThumbnail)
                                <img class="card-img-top" src="{{ $relatedThumbnailUrl }}" alt="{{ $relatedCaseStudy->name }}">
                            @endif

                            <div class="deepin_body">
                                <h5 class="card-title">{{ Str::limit($relatedCaseStudy->name, 60) }}</h5>

                                @if ($relatedCaseStudy->description != '')
                                    <p class="card-text">{{ Str::limit($relatedCaseStudy->description, 180) }}</p>
                                @else
                                    <p class="card-text mobile_display_none">
                                        {{ Str::limit(strip_tags($relatedCaseStudy->overview), 180) }}
                                    </p>
                                @endif

                                <div class="text-left deep_btn_1">
                                    <a href="{{ route('case-study.show', $relatedCaseStudy->slug) }}" class="blog-orange_button">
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
    <script>
        $('#filterBtn').on('click', function() {
            let search = $('#searchFilter').val().toLowerCase();

            $('.case-study-recent-item').each(function() {
                $(this).toggle($(this).data('title').includes(search));
            });
        });

        $('#searchFilter').on('keyup', function() {
            $('#filterBtn').trigger('click');
        });
    </script>

    <script>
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

                    document.querySelectorAll('.toc-link').forEach(l => l.classList.remove('active'));
                    this.classList.add('active');
                }
            });
        });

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
            const iconMobile = $(`#heart-icon-mobile-${postId}`);
            const countSpan = $(`#like-count-${postId}`);
            const countSpanMobile = $(`#like-count-mobile-${postId}`);

            $.ajax({
                type: 'POST',
                url: "{{ route('case-study.like', ':postId') }}".replace(':postId', postId),
                data: {
                    _token: '{{ csrf_token() }}',
                },
                success: function(response) {
                    [icon, iconMobile].forEach(function(targetIcon) {
                        if (!targetIcon.length) {
                            return;
                        }

                        if (targetIcon.hasClass('fa-regular')) {
                            targetIcon.removeClass('fa-regular text-gray-500').addClass('fa-solid text-red-600 animate-like');
                        } else {
                            targetIcon.removeClass('fa-solid text-red-600').addClass('fa-regular text-gray-500 animate-unlike');
                        }

                        setTimeout(() => {
                            targetIcon.removeClass('animate-like animate-unlike');
                        }, 500);
                    });

                    countSpan.text(response.likes);
                    countSpanMobile.text(response.likes);
                },
                error: function() {
                    alert('Something went wrong.');
                }
            });
        });
    </script>
@endpush
