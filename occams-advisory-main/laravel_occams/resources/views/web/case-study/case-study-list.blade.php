@extends('layouts.new-layout')

@section('title', 'Case Studies | Occams Advisory')

@section('meta_description', '')

@section('meta_keywords', '')

@push('top_css')
    <style>
        .case-study-filter {
            display: flex;
            gap: 24px;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            padding-top: 6px;
        }

        .case-study-search {
            position: relative;
            width: 270px;
        }

        .case-study-search input {
            width: 100%;
            height: 54px;
            border: 1px solid #777;
            border-radius: 999px;
            padding: 0 54px 0 22px;
            color: #000;
            outline: none;
            background: #fff;
        }

        .case-study-search i {
            position: absolute;
            right: 24px;
            top: 50%;
            transform: translateY(-50%);
            color: #000;
            font-size: 22px;
        }

        .case-study-filter__tab,
        .case-study-category {
            min-width: 132px;
            height: 54px;
            border: 1px solid #777;
            border-radius: 999px;
            padding: 0 30px;
            color: #000;
            background: #fff;
            outline: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            cursor: pointer;
            appearance: none;
            -webkit-appearance: none;
        }

        .case-study-filter__tab.is-active {
            border-color: #ff6a00;
            color: #ff6a00;
        }

        .case-study-category-wrap {
            position: relative;
        }

        .case-study-category {
            min-width: 190px;
            padding-right: 48px;
            text-align: center;
        }

        .case-study-category-wrap i {
            position: absolute;
            right: 24px;
            top: 50%;
            transform: translateY(-50%);
            pointer-events: none;
            color: #000;
        }

        .case-study-card {
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .case-study-card__image {
            width: 100%;
            aspect-ratio: 16 / 10;
            object-fit: cover;
            border-radius: 20px;
            margin-bottom: 15px;
        }

        .case-study-card__body {
            padding: 30px;
            border: 1px solid #D5D5D5;
            border-radius: 20px;
            display: flex;
            flex: 1;
            flex-direction: column;
            background: #fff;
        }

        .case-study-card__meta {
            color: #464C57;
            font-size: 14px;
            margin-bottom: 12px;
        }

        .case-study-card__title {
            color: #000;
            font-size: 20px;
            font-weight: 700;
            line-height: 1.35;
            margin-bottom: 14px;
        }

        .case-study-card__text {
            color: #464C57;
            line-height: 1.7;
            margin-bottom: 24px;
        }

        .case-study-card__button {
            margin-top: auto;
            width: fit-content;
            text-decoration: none;
        }

        #caseStudyLoader {
            display: none;
            color: #464C57;
            text-align: center;
            padding: 24px;
        }

        @media (max-width: 991px) {
            .case-study-filter {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 12px;
            }

            .case-study-filter__tab,
            .case-study-category-wrap {
                width: 100%;
                min-width: 0;
            }

            .case-study-category {
                width: 100%;
                min-width: 0;
                padding: 0 32px 0 16px;
            }

            .case-study-filter__tab {
                width: 100%;
                min-width: 0;
                padding: 0 16px;
            }

            .case-study-search {
                grid-column: 1 / -1;
                width: 100%;
                min-width: 0;
            }

            .case-study-category-wrap i {
                right: 16px;
            }
        }

        @media (max-width: 575px) {
            .case-study-filter {
                gap: 10px;
            }

            .case-study-filter__tab,
            .case-study-category {
                height: 48px;
                padding-left: 10px;
                padding-right: 26px;
            }

            .case-study-search input {
                height: 50px;
            }
        }
    </style>
@endpush

@section('content')
    <x-capabilities.banner-updated eyebrow="" headline="Case Studies" subheadline=""
        description="Practical examples of how Occams works with founders, boards, and operators."
        backgroundImage="{{ asset('assets/images/2026/capabilities-banner.webp') }}" />

    <div class="spacing"></div>

    <section>
        <div class="container">
            <div class="case-study-filter">
                <button type="button" class="case-study-filter__tab body-text is-active" data-sort="newest">Newest</button>
                <button type="button" class="case-study-filter__tab body-text" data-sort="popularity">
                    Popularity
                    <i class="fa-solid fa-chevron-down fa-xs"></i>
                </button>
                {{-- <div class="case-study-category-wrap">
                    <select id="caseStudyCategory" class="case-study-category body-text">
                        <option value="">By Category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                    <i class="fa-solid fa-chevron-down fa-xs"></i>
                </div> --}}
                <div class="case-study-search">
                    <input type="text" id="caseStudySearch" class="body-text" placeholder="Search">
                    <i class="fas fa-search"></i>
                </div>
            </div>
        </div>
    </section>

    <div class="spacing"></div>

    <section>
        <div class="container">
            <div id="caseStudyPosts">
                @include('web.case-study.post-list', ['caseStudies' => $caseStudies])
            </div>

            <div id="caseStudyLoader">Loading case studies...</div>

            @if ($caseStudies->count() >= 6)
                <div class="text-center mt-4" id="caseStudyLoadMoreWrapper">
                    <a id="caseStudyLoadMore" data-offset="6" href="" class="d-inline-flex align-items-center text-white rounded-pill regular-btn btn-professional cta-medium">
                        Load More
                    </a>
                </div>
            @endif
        </div>
    </section>

    <div class="spacing"></div>
@stop

@push('bottom_script')
    <script>
        let caseStudyTypingTimer;
        const caseStudyTypingDelay = 150;
        let caseStudySort = 'newest';

        function currentCaseStudyFilters() {
            return {
                search: $('#caseStudySearch').val(),
                category: $('#caseStudyCategory').val(),
                sort: caseStudySort
            };
        }

        function fetchCaseStudies() {
            $('#caseStudyLoader').show();

            $.ajax({
                url: "{{ route('case-study.fetch') }}",
                method: 'GET',
                data: currentCaseStudyFilters(),
                success: function (response) {
                    $('#caseStudyPosts').html(response.posts);
                    $('#caseStudyLoadMore').data('offset', 6);
                    $('#caseStudyLoadMoreWrapper').toggle($('#caseStudyPosts .case-study-card').length >= 6);
                },
                complete: function () {
                    $('#caseStudyLoader').hide();
                }
            });
        }

        $('#caseStudySearch').on('keyup', function () {
            clearTimeout(caseStudyTypingTimer);
            caseStudyTypingTimer = setTimeout(fetchCaseStudies, caseStudyTypingDelay);
        });

        $('#caseStudySearch').on('keydown', function () {
            clearTimeout(caseStudyTypingTimer);
        });

        $('#caseStudyCategory').on('change', fetchCaseStudies);

        $('.case-study-filter__tab').on('click', function () {
            caseStudySort = $(this).data('sort');
            $('.case-study-filter__tab').removeClass('is-active');
            $(this).addClass('is-active');
            fetchCaseStudies();
        });

        $(document).on('click', '#caseStudyLoadMore', function (e) {
            e.preventDefault();
            const button = $(this);

            if (button.data('loading')) return;

            const filters = currentCaseStudyFilters();

            button.data('loading', true).text('Loading...');

            $.ajax({
                url: "{{ route('case-study.loadMore') }}",
                method: 'GET',
                data: {
                    ...filters,
                    offset: button.data('offset')
                },
                success: function (response) {
                    $('#caseStudyPosts').append(response.posts);
                    button.data('offset', response.offset);
                    button.data('loading', false).text('Load More');
                    if (!response.hasMore) {
                        $('#caseStudyLoadMoreWrapper').hide();
                    }
                },
                error: function () {
                    button.data('loading', false).text('Load More');
                }
            });
        });
    </script>
@endpush
