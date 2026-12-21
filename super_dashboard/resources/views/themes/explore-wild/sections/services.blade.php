{{-- Explore Wild services: numbered gear tiles on a staggered baseline. --}}
<section class="sec sec--tint xw-services {{ $section->visibilityClass() }}" id="{{ $section->domId }}">
    <div class="container">
        @include($site->view('partials.section-head'), ['section' => $section, 'modifier' => 'split'])

        <div class="feature-grid xw-tiles" data-reveal-group>
            @foreach ($section->rows('items') as $i => $item)
                <article class="feature feature--card xw-tile" data-reveal-item>
                    <div class="xw-tile__top">
                        <span class="feature__icon">{{ icon($item->get('icon', 'compass')) }}</span>
                        <span class="xw-tile__num" aria-hidden="true">{{ sprintf('%02d', $i + 1) }}</span>
                    </div>
                    <h3 class="feature__title">{{ $item->text('title') }}</h3>
                    @if ($item->has('text'))
                        <p class="feature__text">{{ $item->text('text') }}</p>
                    @endif
                </article>
            @endforeach
        </div>
    </div>
</section>
