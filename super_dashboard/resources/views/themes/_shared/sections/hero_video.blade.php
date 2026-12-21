{{-- The video is decorative: muted, no audio track needed, paused for reduced-motion visitors (poster shown instead). --}}
<section class="hero {{ $section->visibilityClass() }}" id="{{ $section->domId }}" data-overlay="{{ $section->get('overlay', 'medium') }}">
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
                        <p class="hero__eyebrow" data-hero-item>{{ $section->text('eyebrow') }}</p>
                    @endif
                    @if ($section->has('heading'))
                        <h1 class="hero__title" data-hero-title>{{ $section->text('heading') }}</h1>
                    @endif
                    @if ($section->has('subheading'))
                        <p class="hero__sub" data-hero-item>{{ $section->text('subheading') }}</p>
                    @endif
                    @if ($section->has('cta_label') && $section->has('cta_url'))
                        <div class="hero__actions" data-hero-item>
                            <a class="btn btn--lg" href="{{ site_url($section->text('cta_url')) }}">{{ $section->text('cta_label') }} {{ icon('arrow-right', 'icon--arrow') }}</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @if ($section->has('video_url'))
        <div class="hero__controls" data-hero-video-controls hidden>
            <button class="hero__arrow" type="button" data-hero-video-toggle aria-label="Pause background video" aria-pressed="false">{{ icon('minus') }}</button>
        </div>
    @endif
</section>
