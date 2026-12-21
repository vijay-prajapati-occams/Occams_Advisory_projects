{{-- Atlas Elite call to action: a ruled panel on the primary colour – statement left, actions right, image as a quiet inset. --}}
<section class="cta-band ae-cta {{ $section->visibilityClass() }}" id="{{ $section->domId }}" @if ($section->media('image')) data-has-image @endif>
    <div class="container">
        <div class="ae-cta__panel">
            <div class="cta-band__content" data-reveal-group>
                @if ($section->has('eyebrow'))
                    <p class="hero__eyebrow" data-reveal-item>{{ $section->text('eyebrow') }}</p>
                @endif
                @if ($section->has('heading'))
                    <h2 class="cta-band__title" data-reveal-item>{{ $section->text('heading') }}</h2>
                @endif
                @if ($section->has('subheading'))
                    <p class="cta-band__sub" data-reveal-item>{{ $section->text('subheading') }}</p>
                @endif
                <div class="cta-band__actions" data-reveal-item>
                    @if ($section->has('cta_label') && $section->has('cta_url'))
                        <a class="btn btn--lg" href="{{ site_url($section->text('cta_url')) }}">{{ $section->text('cta_label') }} {{ icon('arrow-right', 'icon--arrow') }}</a>
                    @endif
                    @if ($section->has('secondary_label') && $section->has('secondary_url'))
                        <a class="btn btn--lg btn--ghost" href="{{ site_url($section->text('secondary_url')) }}">{{ $section->text('secondary_label') }}</a>
                    @endif
                </div>
            </div>
            @if ($section->media('image'))
                <div class="cta-band__media media" data-reveal="fade">
                    <x-site.image :media="$section->media('image')" :alt="''" sizes="(min-width: 900px) 40vw, 100vw" :width="1280" />
                </div>
            @endif
        </div>
    </div>
</section>
