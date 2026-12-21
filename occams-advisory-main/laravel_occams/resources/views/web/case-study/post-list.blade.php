@if ($caseStudies->count() > 0)
    @foreach ($caseStudies->chunk(3) as $chunk)
        <div class="row">
            @foreach ($chunk as $caseStudy)
                @php
                    $thumbnail = $caseStudy->thumbnail;
                    $thumbnailUrl = Str::startsWith($thumbnail ?? '', ['http://', 'https://']) ? $thumbnail : asset($thumbnail);
                @endphp
                <div class="col-md-6 col-lg-4 mb-5 d-flex">
                    <div class="case-study-card w-100">
                        @if ($thumbnail)
                            <img class="case-study-card__image" src="{{ $thumbnailUrl }}" alt="{{ $caseStudy->name }}">
                        @endif
                        <div class="case-study-card__body">
                            <h3 class="case-study-card__title">{{ $caseStudy->name }}</h3>
                            <div class="case-study-card__meta">
                                {{ $caseStudy->category->name ?? 'Case Study' }}
                            </div>
                            <p class="case-study-card__text">{{ Str::limit($caseStudy->description ?: strip_tags($caseStudy->overview), 180) }}</p>
                            <a href="{{ route('case-study.show', $caseStudy->slug) }}" class="case-study-card__button d-inline-flex align-items-center text-white rounded-pill small-btn btn-professional cta-small">
                                Read More
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endforeach
@else
    <div class="col-12">
        <p class="body-text">No case studies found.</p>
    </div>
@endif
