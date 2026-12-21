{{-- Nova Travel: search-led hero. A rounded image stage carries the headline; when the page's next section is the
     destination search, the search bar docks onto the stage's bottom edge so both read as one composition
     (sections/destination_search then renders nothing for that slot). --}}
@php
    $slides = $section->rows('slides');
    if (request('nvtest')) { $slides = array_merge($slides, $slides, $slides); } /* NVTEST */
    $nextSection = ($sections ?? [])[$section->index + 1] ?? null;
    $search = $nextSection && $nextSection->type === 'destination_search' && $section->visibilityClass() === '' ? $nextSection : null;
    $pick = $section->index === 0 ? $site->catalog->featured(1)->first() : null;
@endphp
<section class="hero nv-hero @if ($search) nv-hero--search @endif {{ $section->visibilityClass() }}" id="{{ $section->domId }}" data-overlay="{{ $section->get('overlay', 'medium') }}"
         data-hero-slider data-autoplay="{{ $section->bool('autoplay') ? 'true' : 'false' }}" data-interval="{{ $section->int('interval', 6) }}"
         aria-roledescription="carousel" aria-label="Featured journeys">
    <div class="nv-hero__stage">
        <div class="hero__slides">
            @foreach ($slides as $i => $slide)
                <div class="hero__slide @if ($i === 0) is-active @endif" data-hero-slide role="group" aria-roledescription="slide"
                     aria-label="{{ $i + 1 }} of {{ count($slides) }}" @if ($i > 0) aria-hidden="true" @endif>
                    <div class="hero__media" data-parallax="0.1">
                        @if ($slide->media('image'))
                            <x-site.image :media="$slide->media('image')" :alt="''" sizes="100vw" :priority="$i === 0 && $section->index === 0" :width="1600" />
                        @else
                            <div class="media--placeholder" style="position:absolute;inset:0"></div>
                        @endif
                    </div>
                    <div class="hero__overlay"></div>
                    <div class="container">
                        <div class="hero__content" data-hero-content>
                            @if ($slide->has('eyebrow'))
                                <p class="hero__eyebrow" data-hero-item><span>{{ $slide->text('eyebrow') }}</span></p>
                            @endif
                            @if ($slide->has('heading'))
                                @if ($i === 0 && $section->index === 0)
                                    <h1 class="hero__title" data-hero-title>{{ $slide->text('heading') }}</h1>
                                @else
                                    <h2 class="hero__title" data-hero-title>{{ $slide->text('heading') }}</h2>
                                @endif
                            @endif
                            @if ($slide->has('subheading'))
                                <p class="hero__sub" data-hero-item>{{ $slide->text('subheading') }}</p>
                            @endif
                            @if ($slide->has('cta_label') && $slide->has('cta_url'))
                                <div class="hero__actions" data-hero-item>
                                    <a class="btn btn--lg btn--light" href="{{ site_url($slide->text('cta_url')) }}" @if ($i > 0) tabindex="-1" @endif>{{ $slide->text('cta_label') }} {{ icon('arrow-right', 'icon--arrow') }}</a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @include($site->view('partials.hero-dock'), ['pick' => $pick])

        @if (count($slides) > 1)
            <div class="hero__controls" data-hero-controls hidden>
                <button class="hero__arrow" type="button" data-hero-prev aria-label="Previous slide">{{ icon('arrow-left') }}</button>
                <div class="hero__dots">
                    @foreach ($slides as $i => $slide)
                        <button class="hero__dot" type="button" data-hero-dot="{{ $i }}" aria-label="Go to slide {{ $i + 1 }}" @if ($i === 0) aria-current="true" @endif></button>
                    @endforeach
                </div>
                <button class="hero__arrow" type="button" data-hero-next aria-label="Next slide">{{ icon('arrow-right') }}</button>
                <button class="hero__arrow" type="button" data-hero-pause aria-label="Pause slideshow" aria-pressed="false">{{ icon('minus') }}</button>
            </div>
        @endif
    </div>

    @if ($search)
        <div class="nv-hero__search {{ $search->visibilityClass() }}" id="{{ $search->domId }}">
            <div class="container" data-reveal="up" data-reveal-delay="0.35">
                @include($site->view('partials.search-form'), ['search' => $search, 'searchVariant' => 'hero'])
            </div>
        </div>
    @endif
</section>
