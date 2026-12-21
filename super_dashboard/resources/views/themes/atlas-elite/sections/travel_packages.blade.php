{{-- Atlas Elite packages section: spec-sheet cards and a ruled footer that states how many of the catalogue are shown. --}}
@php
    $carousel = $section->get('layout') === 'carousel';
    $shown = $section->packages->count();
    $total = $site->catalog->packages()->count();
@endphp
<section class="sec sec--tint {{ $section->visibilityClass() }}" id="{{ $section->domId }}">
    <div class="container">
        @include($site->view('partials.section-head'), ['section' => $section, 'modifier' => 'split'])

        @if ($carousel)
            <div class="scroller" data-carousel="{{ $section->domId }}" data-reveal-group>
                @foreach ($section->packages as $package)
                    @include($site->view('partials.package-card'), ['package' => $package])
                @endforeach
            </div>
        @else
            <div class="pkg-grid" data-reveal-group>
                @foreach ($section->packages as $package)
                    @include($site->view('partials.package-card'), ['package' => $package])
                @endforeach
            </div>
        @endif

        <div class="ae-sec-foot" data-reveal="fade">
            <p class="ae-sec-foot__note">
                @if ($shown < $total)
                    Showing <strong>{{ $shown }}</strong> of <strong>{{ $total }}</strong> packages
                @else
                    <strong>{{ $shown }}</strong> {{ Str::plural('package', $shown) }}
                @endif
            </p>
            @if ($carousel)
                <div class="scroller-nav" data-carousel-nav="{{ $section->domId }}" hidden>
                    <button class="round-btn" type="button" data-carousel-prev aria-label="Previous packages">{{ icon('arrow-left') }}</button>
                    <button class="round-btn" type="button" data-carousel-next aria-label="Next packages">{{ icon('arrow-right') }}</button>
                </div>
            @endif
            @if ($section->has('cta_label') && $section->has('cta_url'))
                <a class="btn btn--ghost" href="{{ site_url($section->text('cta_url')) }}">{{ $section->text('cta_label') }} {{ icon('arrow-right', 'icon--arrow') }}</a>
            @endif
        </div>
    </div>
</section>
