@php
    use App\Models\BlogpostCategory;
    use App\Models\Blogposts;
    use Illuminate\Support\Str;

    $blogCategoryId = BlogpostCategory::where('slug', 'blogs')->value('id');

    $posts = Blogposts::query()
        ->where('active', 1)
        ->when($blogCategoryId, function ($query, $blogCategoryId) {
            $query->where('blogpost_category_id', $blogCategoryId);
        })
        ->whereNotNull('blogpost_date')
        ->orderByDesc('blogpost_date')
        ->orderByDesc('id')
        ->take(3)
        ->get();

    $browseAllUrl = route('blogs.index');

    $resolveImage = function ($thumbnail) {
        if (blank($thumbnail)) {
            return 'https://www.occamsadvisory.com/blog/wp-content/uploads/2024/12/Occams_Logo_SVG.svg';
        }

        $thumbnail = Str::replaceFirst('/blog/', '/blog-assets/', str_replace('revamp.', '', $thumbnail));

        if (Str::startsWith($thumbnail, ['http://', 'https://'])) {
            return $thumbnail;
        }

        return url($thumbnail);
    };

    $resolveExcerpt = function ($post) {
        if (filled($post->description)) {
            return Str::limit(trim(strip_tags($post->description)), 150);
        }

        $overview = $post->overview ?? '';
        $decodedOverview = json_decode($overview, true);

        if (json_last_error() === JSON_ERROR_NONE && is_array($decodedOverview)) {
            if (!empty($decodedOverview['html_content'])) {
                $overview = $decodedOverview['html_content'];
            } elseif (!empty($decodedOverview['sections']) && is_array($decodedOverview['sections'])) {
                $overview = collect($decodedOverview['sections'])
                    ->map(function ($section) {
                        return is_array($section) ? ($section['content'] ?? '') : '';
                    })
                    ->filter()
                    ->implode(' ');
            }
        }

        return Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($overview))), 150);
    };
@endphp

<style>
    .deep-blog-grid .deep_card_block {
        display: flex;
        margin-bottom: 30px;
    }

    .deep-blog-grid .deep_card {
        display: flex;
        flex-direction: column;
        width: 100%;
        height: 100%;
    }

    .deep-blog-grid .card-img-top {
        width: 100%;
        aspect-ratio: 16 / 10;
        object-fit: cover;
        border-radius: 20px;
    }

    .deep-blog-grid .deepin_body {
        display: flex;
        flex-direction: column;
        flex: 1;
        height: 100%;
    }

    .deep-blog-grid .card-title {
        min-height: 90px;
    }

    .deep-blog-grid .card-text {
        flex: 1;
    }

    .deep-blog-grid .orange_button {
        margin-top: auto;
        align-self: flex-start;
    }

    @media only screen and (max-width: 767px) {
        .deep-blog-grid .card-title {
            min-height: auto;
        }
    }
</style>

<div class="container">
    <div class="row">
        <div class="col-md-12 the-occams-way text-center home-globally ">
            <h1 class="deep-blog-head-title"><span class=" heading-3" data-aos="fade-up"
                    data-aos-duration="1000">Insights</span></h1>
            <p class="para_cal caption-2 snippet-text" data-aos="zoom-in-up" data-aos-duration="1000">Operator-led thinking on the moments that reshape a business.</p>
        </div>
    </div>
</div>


<div class="container">

    <div class="d-none d-sm-none d-md-block d-lg-block ">
        <div class="row deep-blog-grid">
            @forelse ($posts as $post)
                <div class="col-md-6 col-lg-4 deep_card_block" data-aos="fade-up" data-aos-duration="500">
                    <div class="deep_card">
                        <img class="card-img-top" src="{{ $resolveImage($post->thumbnail) }}"
                            alt="{{ $post->name }}">
                        <div class="deepin_body">
                            <h5 class="card-title subheadline_medium">{{ $post->name }}</h5>

                            <p class="blog-date">{{ date('M d, Y', strtotime($post->blogpost_date)) }}</p>

                            <p class="card-text body-text-1">{{ $resolveExcerpt($post) }}</p>

                            <br>

                            <a href="{{ route('blog.show', $post->slug) }}" target="_blank"
                                class="orange_button cta-medium"><span class="btn-text-orange">Read More<i
                                        class="fas fa-arrow-right"></i></span></a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p class="body-text-1">No blogs available right now.</p>
                </div>
            @endforelse
        </div>
    </div>

    <div class="d-block d-sm-block d-md-none d-lg-none ">
        <div class="row deep-blog-grid">
            @if ($posts->isNotEmpty())
                <div class="sticker_slick">
                    @foreach ($posts as $post)
                        <div class="col-md-4 d-sm-block d-lg-block d-md-none deep_card_block" data-aos="fade-up"
                            data-aos-duration="1100" data-aos-delay="250">
                            <div class="deep_card">
                                <img class="card-img-top" src="{{ $resolveImage($post->thumbnail) }}"
                                    alt="{{ $post->name }}">
                                <div class="deepin_body">
                                    <h5 class="card-title subheadline_medium">{{ $post->name }}</h5>
                                    <p class="blog-date">{{ date('M d, Y', strtotime($post->blogpost_date)) }}</p>

                                    <p class="card-text body-text-1">{{ $resolveExcerpt($post) }}</p>
                                    <br>

                                    <a href="{{ route('blog.show', $post->slug) }}" target="_blank"
                                        class="orange_button cta-medium"><span class="btn-text-orange">Read
                                            More<i class="fas fa-arrow-right"></i></span></a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="col-12 text-center">
                    <p class="body-text-1">No blogs available right now.</p>
                </div>
            @endif
        </div>
    </div>


    <div class="row">
        <div class="col-md-12 text-center mt-5 blog-cta-browser">
            <a href="{{ $browseAllUrl }}" target="_blank" class="orange_button cta-medium"><span
                    class="btn-text-orange">Browse All<i class="fas fa-arrow-right"></i></span></a>
        </div>
    </div>

</div>

<div class="spacing-slider"></div>


<script>
    if ($('.sticker_slick').length) {
        $('.sticker_slick').slick({
            infinite: true,
            slidesToShow: 1,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 1500,
            arrows: false,
            dots: true,
            responsive: [{
                breakpoint: 1100,
                settings: {
                    slidesToShow: 2,
                    slidesToScroll: 1
                }
            }, {
                breakpoint: 600,
                settings: {
                    initialSlide: 1,
                    slidesToShow: 1
                }
            }]
        });
    }
</script>
