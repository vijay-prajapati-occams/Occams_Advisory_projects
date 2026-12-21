<section class="banner {{ $section->visibilityClass() }}" id="{{ $section->domId }}" data-height="{{ $section->get('height', 'medium') }}" data-align="{{ $section->get('align', 'left') }}">
    <div class="hero__media" data-parallax="0.1">
        @if ($section->media('image'))
            <x-site.image :media="$section->media('image')" :alt="''" sizes="100vw" :priority="$section->index === 0" :width="1600" />
        @else
            <div class="media--placeholder" style="position:absolute;inset:0"></div>
        @endif
    </div>
    <div class="hero__overlay"></div>
    <div class="container">
        <div class="banner__content" data-hero-content>
            @if ($section->has('eyebrow'))
                <p class="hero__eyebrow" data-hero-item>{{ $section->text('eyebrow') }}</p>
            @endif
            @if ($section->has('heading'))
                @if ($section->index === 0)
                    <h1 class="banner__title" data-hero-title>{{ $section->text('heading') }}</h1>
                @else
                    <h2 class="banner__title" data-hero-title>{{ $section->text('heading') }}</h2>
                @endif
            @endif
            @if ($section->has('subheading'))
                <p class="banner__sub" data-hero-item>{{ $section->text('subheading') }}</p>
            @endif
            @if ($section->has('cta_label') && $section->has('cta_url'))
                <div class="hero__actions" data-hero-item>
                    <a class="btn" href="{{ site_url($section->text('cta_url')) }}">{{ $section->text('cta_label') }} {{ icon('arrow-right', 'icon--arrow') }}</a>
                </div>
            @endif
        </div>
    </div>
</section>
