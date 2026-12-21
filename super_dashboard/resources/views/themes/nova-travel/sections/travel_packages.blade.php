{{-- Nova Travel: the section action sits beside the heading on wide screens (and under the grid on phones);
     the grid always ends with a "tailor-made" tile that fills the last row and opens the quotation dialog. --}}
@php
    $carousel = $section->get('layout') === 'carousel';
    $hasCta = $section->has('cta_label') && $section->has('cta_url');
@endphp
<section class="sec sec--tint nv-packages {{ $section->visibilityClass() }}" id="{{ $section->domId }}">
    <div class="container">
        @include($site->view('partials.section-head'), [
            'section' => $section,
            'modifier' => 'split',
            'headActionLabel' => $hasCta ? $section->text('cta_label') : null,
            'headActionUrl' => $hasCta ? site_url($section->text('cta_url')) : null,
        ])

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
            <div class="pkg-grid nv-pkg-grid" data-reveal-group>
                @foreach ($section->packages as $package)
                    @include($site->view('partials.package-card'), ['package' => $package])
                @endforeach

                <aside class="nv-tailor" data-reveal-item aria-label="Tailor-made trips">
                    <span class="nv-tailor__icon">{{ icon('sparkles') }}</span>
                    <div class="nv-tailor__copy">
                        <p class="nv-tailor__title">Can't see the right fit?</p>
                        <p class="nv-tailor__text">Tell us your dates, budget and wish list and we will shape a trip around you.</p>
                    </div>
                    <a class="btn btn--light nv-tailor__btn" href="{{ site_url('/contact') }}" data-modal-open="quote">Plan my trip {{ icon('arrow-right', 'icon--arrow') }}</a>
                </aside>
            </div>
        @endif

        @if ($hasCta)
            <div class="sec-foot nv-packages__foot" data-reveal>
                <a class="btn btn--ghost" href="{{ site_url($section->text('cta_url')) }}">{{ $section->text('cta_label') }} {{ icon('arrow-right', 'icon--arrow') }}</a>
            </div>
        @endif
    </div>
</section>
