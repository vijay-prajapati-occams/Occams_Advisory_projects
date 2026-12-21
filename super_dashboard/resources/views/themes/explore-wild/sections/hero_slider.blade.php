{{--
    Explore Wild hero: a framed, full-height "viewfinder" with poster type and a numbered slide index.
    Behaviour hooks are identical to the shared hero (data-hero-slider / -slide / -dot / -prev / -next / -pause).
--}}
@php
    $slides = $section->rows('slides');
    $count = count($slides);
@endphp
<section class="hero xw-hero {{ $section->visibilityClass() }}" id="{{ $section->domId }}" data-overlay="{{ $section->get('overlay', 'medium') }}"
         data-hero-slider data-autoplay="{{ $section->bool('autoplay') ? 'true' : 'false' }}" data-interval="{{ $section->int('interval', 6) }}"
         aria-roledescription="carousel" aria-label="Featured journeys">
    <div class="hero__slides">
        @foreach ($slides as $i => $slide)
            @php
                $length = mb_strlen($slide->text('heading'));
                $scale = $length > 44 ? 'long' : ($length > 24 ? 'mid' : 'short');
            @endphp
            <div class="hero__slide @if ($i === 0) is-active @endif" data-hero-slide role="group" aria-roledescription="slide"
                 aria-label="{{ $i + 1 }} of {{ $count }}" @if ($i > 0) aria-hidden="true" @endif>
                <div class="hero__media" data-parallax="0.14">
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
                            <p class="hero__eyebrow" data-hero-item>{{ $slide->text('eyebrow') }}</p>
                        @endif
                        @if ($slide->has('heading'))
                            @if ($i === 0 && $section->index === 0)
                                <h1 class="hero__title hero__title--{{ $scale }}" data-hero-title>{{ $slide->text('heading') }}</h1>
                            @else
                                <h2 class="hero__title hero__title--{{ $scale }}" data-hero-title>{{ $slide->text('heading') }}</h2>
                            @endif
                        @endif
                        @if ($slide->has('subheading') || ($slide->has('cta_label') && $slide->has('cta_url')))
                            <div class="xw-hero__foot">
                                @if ($slide->has('subheading'))
                                    <p class="hero__sub" data-hero-item>{{ $slide->text('subheading') }}</p>
                                @endif
                                @if ($slide->has('cta_label') && $slide->has('cta_url'))
                                    <div class="hero__actions" data-hero-item>
                                        <a class="btn btn--lg" href="{{ site_url($slide->text('cta_url')) }}" @if ($i > 0) tabindex="-1" @endif>{{ $slide->text('cta_label') }} {{ icon('arrow-right', 'icon--arrow') }}</a>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @if ($count > 1)
        <div class="hero__controls xw-hero__controls" data-hero-controls hidden>
            <ol class="xw-hero__index">
                @foreach ($slides as $i => $slide)
                    @php($label = $slide->text('eyebrow') ?: Str::limit($slide->text('heading'), 26))
                    <li>
                        <button class="xw-hero__tab" type="button" data-hero-dot="{{ $i }}"
                                aria-label="Go to slide {{ $i + 1 }}@if ($label): {{ $label }}@endif" @if ($i === 0) aria-current="true" @endif>
                            <span class="xw-hero__tab-num" aria-hidden="true">{{ sprintf('%02d', $i + 1) }}</span>
                            <span class="xw-hero__tab-label" aria-hidden="true">{{ $label }}</span>
                        </button>
                    </li>
                @endforeach
            </ol>
            <div class="xw-hero__arrows">
                <button class="hero__arrow" type="button" data-hero-prev aria-label="Previous slide">{{ icon('arrow-left') }}</button>
                <button class="hero__arrow" type="button" data-hero-next aria-label="Next slide">{{ icon('arrow-right') }}</button>
                <button class="hero__arrow" type="button" data-hero-pause aria-label="Pause slideshow" aria-pressed="false">{{ icon('minus') }}</button>
            </div>
        </div>
    @endif
</section>
