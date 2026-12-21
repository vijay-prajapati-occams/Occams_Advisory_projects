{{-- Atlas Elite video hero: the same split composition; the (decorative, muted) video plays inside the frame. --}}
<section class="hero ae-hero {{ $section->visibilityClass() }}" id="{{ $section->domId }}" data-overlay="{{ $section->get('overlay', 'medium') }}">
    <div class="container ae-hero__wrap">
        <div class="hero__slides">
            <div class="hero__slide ae-hero__slide is-active">
                <div class="ae-hero__text" data-hero-content>
                    @if ($section->has('eyebrow'))
                        <p class="hero__eyebrow" data-hero-item>{{ $section->text('eyebrow') }}</p>
                    @endif
                    @if ($section->has('heading'))
                        @if ($section->index === 0)
                            <h1 class="hero__title" data-hero-title>{{ $section->text('heading') }}</h1>
                        @else
                            <h2 class="hero__title" data-hero-title>{{ $section->text('heading') }}</h2>
                        @endif
                    @endif
                    @if ($section->has('subheading'))
                        <p class="hero__sub" data-hero-item>{{ $section->text('subheading') }}</p>
                    @endif
                    <div class="hero__actions" data-hero-item>
                        @if ($section->has('cta_label') && $section->has('cta_url'))
                            <a class="btn btn--lg" href="{{ site_url($section->text('cta_url')) }}">{{ $section->text('cta_label') }} {{ icon('arrow-right', 'icon--arrow') }}</a>
                        @endif
                        <a class="btn btn--lg btn--ghost" href="{{ site_url('/contact') }}" data-modal-open="quote">Request a quotation</a>
                    </div>
                </div>

                <figure class="ae-hero__frame">
                    <div class="hero__media media @unless ($section->media('poster')) media--placeholder @endunless">
                        @if ($section->media('poster'))
                            <x-site.image :media="$section->media('poster')" :alt="''" sizes="(min-width: 960px) 52vw, 100vw" :priority="$section->index === 0" :width="1600" />
                        @endif
                        @if ($section->has('video_url'))
                            <video data-hero-video muted loop playsinline preload="none" aria-hidden="true" tabindex="-1"
                                   style="position:absolute;inset:0" data-src="{{ $section->text('video_url') }}"></video>
                        @endif
                    </div>
                    @if ($section->has('eyebrow'))
                        <figcaption class="ae-hero__caption">
                            <span class="ae-hero__caption-label">{{ $section->text('eyebrow') }}</span>
                        </figcaption>
                    @endif
                </figure>
            </div>
        </div>

        @if ($section->has('video_url'))
            <div class="hero__controls ae-hero__controls" data-hero-video-controls hidden>
                <button class="hero__arrow" type="button" data-hero-video-toggle aria-label="Pause background video" aria-pressed="false">{{ icon('minus') }}</button>
            </div>
        @endif
    </div>
</section>
