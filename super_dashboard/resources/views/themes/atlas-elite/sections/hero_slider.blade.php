{{--
    Atlas Elite hero: a split composition – a structured text column beside a framed, captioned image –
    instead of a full-bleed photograph. All slider hooks of the shared template are kept
    (data-hero-slider / -slide / -content / -title / -item / -controls / -dot / -prev / -next / -pause).
--}}
@php
    $slides = $section->rows('slides');
    $count = count($slides);
    $destinations = $site->catalog->destinations();
@endphp
<section class="hero ae-hero {{ $section->visibilityClass() }}" id="{{ $section->domId }}" data-overlay="{{ $section->get('overlay', 'medium') }}"
         data-hero-slider data-autoplay="{{ $section->bool('autoplay') ? 'true' : 'false' }}" data-interval="{{ $section->int('interval', 6) }}"
         @if ($count > 1) aria-roledescription="carousel" @endif aria-label="Featured journeys">
    <div class="container ae-hero__wrap">
        <div class="hero__slides">
            @foreach ($slides as $i => $slide)
                <div class="hero__slide ae-hero__slide @if ($i === 0) is-active @endif" data-hero-slide role="group"
                     @if ($count > 1) aria-roledescription="slide" aria-label="{{ $i + 1 }} of {{ $count }}" @endif @if ($i > 0) aria-hidden="true" @endif>
                    <div class="ae-hero__text" data-hero-content>
                        @if ($slide->has('eyebrow'))
                            <p class="hero__eyebrow" data-hero-item>{{ $slide->text('eyebrow') }}</p>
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
                        <div class="hero__actions" data-hero-item>
                            @if ($slide->has('cta_label') && $slide->has('cta_url'))
                                <a class="btn btn--lg" href="{{ site_url($slide->text('cta_url')) }}" @if ($i > 0) tabindex="-1" @endif>{{ $slide->text('cta_label') }} {{ icon('arrow-right', 'icon--arrow') }}</a>
                            @endif
                            <a class="btn btn--lg btn--ghost" href="{{ site_url('/contact') }}" data-modal-open="quote" @if ($i > 0) tabindex="-1" @endif>Request a quotation</a>
                        </div>
                    </div>

                    <figure class="ae-hero__frame">
                        <div class="hero__media media @unless ($slide->media('image')) media--placeholder @endunless">
                            @if ($slide->media('image'))
                                <x-site.image :media="$slide->media('image')" :alt="''" sizes="(min-width: 960px) 52vw, 100vw" :priority="$i === 0 && $section->index === 0" :width="1600" />
                            @endif
                        </div>
                        <figcaption class="ae-hero__caption">
                            <span class="ae-num">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}<span class="ae-num__of"> / {{ str_pad((string) $count, 2, '0', STR_PAD_LEFT) }}</span></span>
                            @if ($slide->has('eyebrow'))
                                <span class="ae-hero__caption-label">{{ $slide->text('eyebrow') }}</span>
                            @endif
                        </figcaption>
                    </figure>
                </div>
            @endforeach
        </div>

        @if ($count > 1)
            <div class="hero__controls ae-hero__controls" data-hero-controls hidden>
                <div class="hero__dots">
                    @foreach ($slides as $i => $slide)
                        <button class="hero__dot" type="button" data-hero-dot="{{ $i }}" aria-label="Go to slide {{ $i + 1 }}" @if ($i === 0) aria-current="true" @endif></button>
                    @endforeach
                </div>
                <button class="hero__arrow" type="button" data-hero-prev aria-label="Previous slide">{{ icon('arrow-left') }}</button>
                <button class="hero__arrow" type="button" data-hero-next aria-label="Next slide">{{ icon('arrow-right') }}</button>
                <button class="hero__arrow" type="button" data-hero-pause aria-label="Pause slideshow" aria-pressed="false">{{ icon('minus') }}</button>
            </div>
        @endif
    </div>

    {{-- Coverage strip: the destinations this agency really sells, with live package counts. --}}
    @if ($section->index === 0 && $destinations->isNotEmpty())
        <div class="ae-hero__coverage">
            <div class="container ae-hero__coverage-inner">
                <p class="ae-hero__coverage-label">Destinations covered</p>
                <ul class="ae-hero__coverage-list">
                    @foreach ($destinations->take(6) as $destination)
                        <li>
                            <a href="{{ $site->url->packages(['destination' => $destination->slug]) }}">
                                <span>{{ $destination->name }}</span>
                                <span class="ae-num" aria-hidden="true">{{ str_pad((string) $destination->site_package_count, 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="sr-only">— {{ $destination->site_package_count }} {{ Str::plural('package', $destination->site_package_count) }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif
</section>
