{{-- Explore Wild packages: an asymmetric editorial grid (or the shared carousel when the agency picks that layout). --}}
@php($carousel = $section->get('layout') === 'carousel')
<section class="sec xw-pkgs {{ $section->visibilityClass() }}" id="{{ $section->domId }}">
    <div class="container">
        @include($site->view('partials.section-head'), ['section' => $section, 'modifier' => 'split'])

        @if ($carousel)
            <div class="scroller" data-carousel="{{ $section->domId }}" data-reveal-group>
                @foreach ($section->packages as $package)
                    @include($site->view('partials.package-card'), ['package' => $package])
                @endforeach
            </div>
            <div class="scroller-nav" data-carousel-nav="{{ $section->domId }}" style="margin-top:1.5rem" hidden>
                <button class="round-btn" type="button" data-carousel-prev aria-label="Previous packages">{{ icon('arrow-left') }}</button>
                <button class="round-btn" type="button" data-carousel-next aria-label="Next packages">{{ icon('arrow-right') }}</button>
            </div>
        @else
            <div class="pkg-grid xw-pkg-grid" data-reveal-group>
                @foreach ($section->packages as $package)
                    @include($site->view('partials.package-card'), ['package' => $package])
                @endforeach
            </div>
        @endif

        @if ($section->has('cta_label') && $section->has('cta_url'))
            <div class="sec-foot" data-reveal>
                <a class="btn btn--ghost btn--lg" href="{{ site_url($section->text('cta_url')) }}">{{ $section->text('cta_label') }} {{ icon('arrow-right', 'icon--arrow') }}</a>
            </div>
        @endif
    </div>
</section>
