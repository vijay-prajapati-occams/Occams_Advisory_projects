{{-- Nova Travel video hero: same search-led stage as the slider. The video is decorative: muted, no audio track
     needed, paused for reduced-motion visitors (poster shown instead). --}}
@php
    $nextSection = ($sections ?? [])[$section->index + 1] ?? null;
    $search = $nextSection && $nextSection->type === 'destination_search' && $section->visibilityClass() === '' ? $nextSection : null;
    $pick = $section->index === 0 ? $site->catalog->featured(1)->first() : null;
@endphp
<section class="hero nv-hero @if ($search) nv-hero--search @endif {{ $section->visibilityClass() }}" id="{{ $section->domId }}" data-overlay="{{ $section->get('overlay', 'medium') }}">
    <div class="nv-hero__stage">
        <div class="hero__slides">
            <div class="hero__slide is-active">
                <div class="hero__media">
                    @if ($section->media('poster'))
                        <x-site.image :media="$section->media('poster')" :alt="''" sizes="100vw" :priority="$section->index === 0" :width="1600" />
                    @else
                        <div class="media--placeholder" style="position:absolute;inset:0"></div>
                    @endif
                    @if ($section->has('video_url'))
                        <video data-hero-video muted loop playsinline preload="none" aria-hidden="true" tabindex="-1"
                               style="position:absolute;inset:0" data-src="{{ $section->text('video_url') }}"></video>
                    @endif
                </div>
                <div class="hero__overlay"></div>
                <div class="container">
                    <div class="hero__content" data-hero-content>
                        @if ($section->has('eyebrow'))
                            <p class="hero__eyebrow" data-hero-item><span>{{ $section->text('eyebrow') }}</span></p>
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
                        @if ($section->has('cta_label') && $section->has('cta_url'))
                            <div class="hero__actions" data-hero-item>
                                <a class="btn btn--lg btn--light" href="{{ site_url($section->text('cta_url')) }}">{{ $section->text('cta_label') }} {{ icon('arrow-right', 'icon--arrow') }}</a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        @include($site->view('partials.hero-dock'), ['pick' => $pick])

        @if ($section->has('video_url'))
            <div class="hero__controls" data-hero-video-controls hidden>
                <button class="hero__arrow" type="button" data-hero-video-toggle aria-label="Pause background video" aria-pressed="false">{{ icon('minus') }}</button>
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
