{{-- Nova Travel: when this section directly follows a hero, the hero template has already docked the search bar
     onto its stage (see sections/hero_slider) — nothing is rendered here. Anywhere else it is a standalone band. --}}
@php
    $previousSection = $section->index > 0 ? (($sections ?? [])[$section->index - 1] ?? null) : null;
    $dockedInHero = $previousSection
        && in_array($previousSection->type, ['hero_slider', 'hero_video'], true)
        && $previousSection->visibilityClass() === '';
@endphp
@php if (request('nvtest')) { $dockedInHero = false; } /* NVTEST */ @endphp
@unless ($dockedInHero)
    <section class="sec sec--tight search-sec {{ $section->visibilityClass() }}" id="{{ $section->domId }}">
        <div class="container">
            <div class="nv-search-band" data-reveal>
                @if ($section->has('heading') || $section->has('subheading'))
                    <div class="nv-search-band__head">
                        @if ($section->has('heading'))
                            <h2 class="sec-title">{{ $section->text('heading') }}</h2>
                        @endif
                        @if ($section->has('subheading'))
                            <p class="sec-sub">{{ $section->text('subheading') }}</p>
                        @endif
                    </div>
                @endif
                @include($site->view('partials.search-form'), ['search' => $section, 'searchVariant' => 'band'])
            </div>
        </div>
    </section>
@endunless
