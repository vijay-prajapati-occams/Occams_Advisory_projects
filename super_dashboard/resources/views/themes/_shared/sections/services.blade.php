<section class="sec sec--tint {{ $section->visibilityClass() }}" id="{{ $section->domId }}">
    <div class="container">
        @include($site->view('partials.section-head'), ['section' => $section, 'modifier' => 'center'])

        <div class="feature-grid" data-reveal-group>
            @foreach ($section->rows('items') as $item)
                <article class="feature feature--card" data-reveal-item>
                    <span class="feature__icon">{{ icon($item->get('icon', 'compass')) }}</span>
                    <h3 class="feature__title">{{ $item->text('title') }}</h3>
                    @if ($item->has('text'))
                        <p class="feature__text">{{ $item->text('text') }}</p>
                    @endif
                </article>
            @endforeach
        </div>
    </div>
</section>
