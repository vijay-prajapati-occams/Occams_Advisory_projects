    @if ($posts->count() > 0)
        @foreach ($posts->chunk(3) as $chunk)
            {{-- <div class="row"> --}}
            @foreach ($chunk as $post)
                <div class="col-md-6 col-lg-4 mb-5 d-flex">
                    <div class="card-block w-100">
                        <div class="blog-card">
                            <img class="card-img-top"
                                src="{{ Str::contains($post->thumbnail, 'revamp.') ? str_replace('revamp.', '', $post->thumbnail) : $post->thumbnail }}"
                                alt="Card image cap">
                            <div class="deepin_body">
                                <h5 class="card-title">{{ $post->name }}</h5>
                                @if ($post->description != '')
                                    <p class="card-text">{{ Str::limit($post->description, 300) }}</p>
                                @else
                                    <p class="card-text">{{ Str::limit($post->overview, 300) }}</p>
                                @endif
                                <div class="text-left deep_btn_1">
                                    {{-- <a href="{{ route('blogs.show', [$post->category->slug, $post->slug]) }}"
                                        target="_blank" class="orange_button cta-font">
                                        <span class="btn-text-orange">Read More </span>
                                        <i class="fas fa-arrow-right"></i>
                                    </a> --}}

                                    <a href="{{ route('blogs.show', [$post->category->slug, $post->slug]) }}"
                                        target="_blank" class="blog-orange_button">
                                        <span class="blog-btn-text-orange">Read More </span>
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
            {{-- </div> --}}
        @endforeach
    @endif
    <div id="loadMoreWrapper" class="text-center mt-4">
        <!-- <button id="loadMoreBtn" class="btn btn-primary" data-offset="{{ $posts->count() }}">Load More</button> -->
        @if ($posts->count() >= 6)
            <div class="text-center mt-4">
                <button id="loadMoreBtn" data-offset="6" class="px-4 py-2 btn btn-primary">
                    Load More
                </button>
            </div>
        @endif
    </div>
