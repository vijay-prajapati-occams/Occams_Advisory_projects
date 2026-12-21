@php
    // Dynamically assign column size and chunk size based on archive state
    $isArchive = $isArchive ?? false;
    $colClass = $isArchive ? 'col-lg-6' : 'col-lg-4';
    $chunkSize = $isArchive ? 2 : 3;
@endphp

@if ($posts->count() > 0)
    @foreach ($posts->chunk($chunkSize) as $chunk)
        <div class="row">
            @foreach ($chunk as $post)
                <div class="col-md-6 {{ $colClass }} mb-5 d-flex">
                    <div class="card-block w-100">
                        <div class="blog-card">
                            @php
                                $thumbnail = Str::replaceFirst('/blog/', '/blog-assets/', str_replace('revamp.', '', $post->thumbnail));
                                $thumbnailUrl = Str::startsWith($thumbnail, ['http://', 'https://']) ? $thumbnail : url($thumbnail);
                            @endphp
                            <img class="card-img-top" src="{{ $thumbnailUrl }}" alt="Blog Image">
                            <div class="deepin_body">
                                <h5 class="card-title">{{ $post->name }}</h5>
                                @if (!empty($post->description))
                                    <p class="card-text">{{ Str::limit($post->description, 200) }}</p>
                                @else
                                    <p class="card-text">{{ Str::limit($post->overview, 200) }}</p>
                                @endif
                                <div class="text-left deep_btn_1">
                                    <a href="{{ route('blog.show', $post->slug) }}" class="blog-orange_button">
                                        <span class="blog-btn-text-orange">Read More </span>
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endforeach
@endif

<div id="loadMoreWrapper" class="text-center mt-4">
    @if ($posts->count() >= 6)
        <div class="text-center mt-4">
            <button id="loadMoreBtn" data-offset="6" class="px-4 py-2 btn btn-primary">
                Load More
            </button>
        </div>
    @endif
</div>
