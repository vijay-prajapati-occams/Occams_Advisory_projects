<section class="cta-band {{ $section->visibilityClass() }}" id="{{ $section->domId }}">
    @if ($section->media('image'))
        <div class="cta-band__media" data-parallax="0.1">
            <x-site.image :media="$section->media('image')" :alt="''" sizes="100vw" :width="1600" />
        </div>
    @endif
    <div class="cta-band__content" data-reveal-group>
        @if ($section->has('eyebrow'))
            <p class="hero__eyebrow" data-reveal-item>{{ $section->text('eyebrow') }}</p>
        @endif
        @if ($section->has('heading'))
            <h2 class="cta-band__title" data-split>{{ $section->text('heading') }}</h2>
        @endif
        @if ($section->has('subheading'))
            <p class="cta-band__sub" data-reveal-item>{{ $section->text('subheading') }}</p>
        @endif
        <div class="cta-band__actions" data-reveal-item>
            @if ($section->has('cta_label') && $section->has('cta_url'))
                <a class="btn btn--lg" href="{{ site_url($section->text('cta_url')) }}">{{ $section->text('cta_label') }} {{ icon('arrow-right', 'icon--arrow') }}</a>
            @endif
            @if ($section->has('secondary_label') && $section->has('secondary_url'))
                <a class="btn btn--lg btn--outline-light" href="{{ site_url($section->text('secondary_url')) }}">{{ $section->text('secondary_label') }}</a>
            @endif
        </div>
    </div>
</section>
