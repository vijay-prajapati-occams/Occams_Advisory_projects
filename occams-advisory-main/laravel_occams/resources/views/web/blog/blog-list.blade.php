@extends('layouts.new-layout')

@section('title', 'Our Blogs | Occams Advisory')

@section('meta_description', '')

@section('meta_keywords', '')

@push('top_css')
@php
        $backgrounds = [
            'press-releases' => 'https://sandbox.occamsadvisory.com/uploads/press-releases.webp',
            'media-mentions' => 'https://sandbox.occamsadvisory.com/uploads/media-banner.webp',
            'blogs' => 'https://sandbox.occamsadvisory.com/uploads/Tax_Credit_Banner.png',
        ];

        $bgImage = $backgrounds[$slug] ?? $backgrounds['blogs'];
    @endphp
    <style type="text/css">
        .spacing {
            padding: 30px 0px;
        }

        a {
            text-decoration: none;
        }

        .blog-text imgh {
            max-width: 100% !important;
            height: 100% !important;
        }

        .blog-banner {
            /* background: url('https://sandbox.occamsadvisory.com/uploads/Tax_Credit_Banner.png'); */
            background-image: url('{{ $bgImage }}');
            background-size: cover;
            background-position: center;
        }

        .blog-testi-box {
            padding: 170px 0px 90px 0px;
            z-index: 9999;
        }

        .blog-testimonial-box p {
            font-size: 17px;
            font-weight: 500;
            color: #fff !important;
        }

        .blog_slick-carousel {
            bottom: 0px;
            left: 0px;
            color: #fff !important;
        }

        .blog_slick-carousel {
            position: relative !important;
        }

        .blog_slick-carousel blockquote {
            display: block;
        }

        .blog-orange_button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px 10px 20px;
            background-color: #ff6a00;
            cursor: pointer;
            outline: none;
            overflow: hidden;
            transition: all 0.3s ease-in-out;
            color: #FFFFFF !important;
            border: 2px solid #ff6a00 !important;
            border-radius: 53px;
            font-size: 15px;
            font-weight: 500 !important;
            line-height: 1;
            text-decoration: none;
        }

        .blog-orange_button i {
            opacity: 0;
            transform: translateX(-4px);
            font-size: 13px;
            transition: all 0.3s ease-in-out;
        }

        .blog-orange_button:hover {
            color: #FFFFFF !important;
        }

        .blog-orange_button:hover i {
            opacity: 1;
            transform: translateX(0);
        }

        .blog-orange_button:hover .blog-btn-text-orange {
            transform: translateX(-7px);
            display: inline-block;
        }



        blockquote {
            border-color: #2ea3f2;
        }

        blockquote h1 {
            color: #fff;
            font-weight: 700 !important;
            font-family: Mutka;
            font-size: 40px;
            letter-spacing: 2px;
            padding-bottom: 20px;
        }

        blockquote h5 {
            margin-top: 0;
            margin-bottom: .5rem;
            font-weight: 500;
            line-height: 1.2;
            font-size: 28px;
        }

        blockquote p {
            color: #fff;
            font-weight: 500 !important;

        }

        blockquote i {
            color: #fff;
            font-weight: 700;
            text-transform: capitalize !important;
        }

        .blockquote footer {
            color: white;
        }




        .blog-card {
            border-radius: 16px 16px 16px 16px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .blog-card img {
            margin-bottom: 15px;
            border-radius: 20px;
            aspect-ratio: 16 / 10;
            object-fit: cover;
        }

        .card-img-top {
            width: 100%;
        }

        .card-block {
            display: flex;
        }

        .deepin_body {
            padding: 30px 30px;
            border: 1px solid #D5D5D5;
            border-radius: 20px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .card-title {
            font-weight: 600;
            font-size: 16px;
            color: #000000 !important;
            line-height: 1.4em;
            min-height: 68px;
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
            flex: 1;
        }

        .text-left_tax {
            padding: 100px;
        }

        .deep_btn_1 {
            padding-top: 23px;
            margin-top: auto;
        }

        .srch-fltr {
            border: none;
            background-color: unset;
        }

        /*		filter css Start*/

        .insight_filter_btn {
            display: flex;
            justify-content: flex-end;
        }

        .filter_btn_spacing a:hover {
            color: unset;
        }


        .card_btn-filter {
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

        .card_btn {
            text-align: center;
            border: 2px solid #D5D5D5;
            padding: 5px 15px 7px 12px;
            border-radius: 30px;
            color: #343434;
            margin-left: unset !important;
        }

        .card_btn:hover {
            border: 2px solid white;
            background-color: #FF6A00;
            color: white !important;
            border: 1px solid white;
            transition: all 0.2s ease-out;
            border: 2px solid #FF6A00 !important;
        }

        .card_btn_share {
            text-align: center;
            border: 2px solid #D5D5D5;
            padding: 6px 12px 9px 10px;
            border-radius: 30px;
            color: #343434;
        }

        /* Loader */
        #loader {
            display: none;
            text-align: center;
            padding: 10px;
            font-weight: bold;
        }

        .search-wrapper {
            position: relative;
            width: 280px;
            margin-left: 10px;
        }

        .custom-search-input {
            border: 1px solid #ccc;
            border-radius: 999px;
            padding: 10px 45px 10px 20px;
            font-size: 14px;
            width: 100%;
            transition: all 0.3s ease;
        }

        .custom-search-input:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(255, 106, 0, 0.2);
            border-color: #ff6a00;
        }

        .search-icon {
            position: absolute;
            top: 50%;
            right: 18px;
            transform: translateY(-50%);
            color: #333;
            font-size: 16px;
            pointer-events: none;
        }



        /*		filter css End*/



        @media only screen and (max-width:500px) {

            .blog-testimonial-box {
                padding: 20px 20px 0px 20px !important;
                margin: 0px 0px 0px 0px !important;
            }

            .blog-testimonial-box p {
                font-size: 12px !important;
            }

            .resp_bnr_txt_blog h5 {
                font-size: 14px;
            }

            .resp_bnr_txt_blog h1 {
                font-size: 20px !important;
            }

            .card-title {
                min-height: auto;
            }

        }

        #loadMoreBtn {
            background: #ff6a01;
            border: 1px solid #ff6a01;
            border-radius: 24px;
        }

    </style>
@endpush

@section('content')
    <section class="blog-banner">
        <div class="container">
            <div class="row">
                <div class="col-md-6 blog-testi-box">
                    <div class="blog-testimonial-box">
                        <div class="blog_slick-carousel resp_bnr_txt_blog">
                            @if ($posts->count() > 0)
                                @foreach ($posts as $post)
                                    <blockquote>
                                        <h5>{{ $post->name }}</h5>
                                        <p>{{ Str::limit($post->description, 300) }}</p>
                                        <a href="{{ route('blog.show', $post->slug) }}" class="blog-orange_button">
                                            <span class="blog-btn-text-orange">Read More </span>
                                            <i class="fas fa-arrow-right"></i>
                                        </a>
                                    </blockquote>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <div class="container mt-5">
        <div class="row">
            <!-- <div class="col-md-4"></div> -->
            <div class="col-md-12 insight_filter_btn">
                <!--  <div class="filter_btn_spacing">
                                    <a href="" class="filter_btn card_btn-filter newest">Reset</a>
                                </div>
                                <div class="filter_btn_spacing">
                                    <a href="javascript:void()" class="filter_btn card_btn-filter popularity">Popularity
                                        <i class="fa-solid fa-chevron-down fa-xs"></i></a>
                                </div>
                                <div class="filter_btn_spacing">
                                    <button class="filter_btn card_btn-filter" onclick="catToggle();" style="margin: -10px 0px 0px 6px;">By
                                        Category<i class="fa-solid fa-chevron-down fa-xs"></i></button>
                                </div> -->
                <div class="filter_btn_spacing">
                    <div class="search-wrapper" style="margin: -10px 0px 0px 6px;">
                        <input type="text" id="searchFilter" class="form-control custom-search-input"
                            placeholder="Search posts...">
                        <span class="search-icon"><i class="fas fa-search"></i></span>
                    </div>
                </div>
            </div>
        </div>
        <div class="row" style="margin-top: 15px; display: none;" id="topicFilter">
            <div class="col-md-12 insight_filter_btn">
                <div class="filter_btn_spacing">
                    @foreach ($categories as $category)
                        <button id="categoryButton_{{ $category->id }}" data-id="{{ $category->id }}"
                            class="filter_btn card_btn" for="recommended">{{ $category->name }}</button>
                    @endforeach
                </div>

            </div>
        </div>
    </div>

    <div class="spacing"></div>

    <div class="container">

        <div class="row" id="blogPosts">
            @include('web.blog.post-list', ['posts' => $posts, 'slug' => $slug])
        </div>

        <div class="row">
            <!-- Loader -->
            <div id="loader">Loading posts...</div>
        </div>

        <!-- Load More Button -->
    </div>
    <div class="spacing"></div>

@stop

@push('bottom_script')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
        integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.js"
        integrity="sha512-HGOnQO9+SP1V92SrtZfjqxxtLmVzqZpjFFekvzZVWoiASSQgSr4cw9Kqd2+l8Llp4Gm0G8GIFJ4ddwZilcdb8A=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
        function fixGrid() {
            // Remove any existing incorrect `.row` divs
            $('#blogPosts .row').contents().unwrap();

            // Group every 3 elements and wrap them in a `.row`
            $('#blogPosts .col-md-4').each(function(index) {
                if (index % 3 === 0) {
                    // $('#blogPosts .row .col-md-4').nextAll().andSelf().slice(0, 3).wrapAll('<div class="row"></div>');
                    $(this).nextAll().addBack().slice(0, 3).wrapAll('<div class="row"></div>');
                }
            });
        }
        $(document).ready(function() {
            fixGrid();
        });

        $(document).on('click', '#loadMoreBtn', function() {
            let button = $(this);
            let offset = $('#loadMoreBtn').data('offset');
            let slug = @json($slug);
            let url = "{{ route('blogposts.loadMore', ':slug') }}".replace(':slug', slug);

            button.text('Loading...').attr('disabled', true);
            button.hide();

            $.ajax({
                url: url,
                method: 'GET',
                data: {
                    offset: offset
                },
                success: function(response) {
                    if (response.posts.trim() !== '') {
                        $('#blogPosts').append(response.posts);
                        fixGrid();
                        $('#loadMoreBtn').data('offset', response.offset);
                        button.text('Load More').attr('disabled', false);
                    } else {
                        button.text('No More Posts').attr('disabled', true);
                    }
                },
                error: function() {
                    alert('Failed to load posts.');
                    button.text('Load More').attr('disabled', false);
                }
            });
        });
    </script>


    <script type="text/javascript">
        $('.blog_slick-carousel').slick({
            infinite: true,
            slidesToShow: 1,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 2000,
            arrows: false, // Adds arrows to sides of slider
            dots: true // Adds the dots on the bottom

        });

        function catToggle() {
            $('#topicFilter').toggle();
        }

        function searchCategoryPosts() {
            let search = $('#searchFilter').val();

            $('#loader').show();
            $.ajax({
                url: "/fetch-blogpostswiththumb", // make sure this route exists
                method: "GET",
                data: {
                    search: search,
                    category_slug: categorySlug
                },
                success: function(response) {
                    $('#blogPosts').html(response.posts);
                    $('#loader').hide();
                },
                error: function() {
                    alert("Search failed.");
                    $('#loader').hide();
                }
            });
        }


        // Category filter change
        $('[id^="categoryButton"]').click(function() { //ID begins with "del"
            let cat_id = $(this).data('id');
            fetchBlogPosts(cat_id)
        });
        let typingTimer;
        const typingDelay = 50;
        let categorySlug = @json($slug); // From your Blade controller

        $('#searchFilter').on('keyup', function() {
            clearTimeout(typingTimer);
            typingTimer = setTimeout(() => {
                searchCategoryPosts();
            }, typingDelay);
        });

        $('#searchFilter').on('keydown', function() {
            clearTimeout(typingTimer);
        });
    </script>
@endpush
