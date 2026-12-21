<section class="sec {{ $section->visibilityClass() }}" id="{{ $section->domId }}">
    <div class="container">
        <div class="@if ($section->media('image')) split split--reverse @endif">
            <div class="split__content">
                @include($site->view('partials.section-head'), ['section' => $section, 'modifier' => ''])
                <div class="feature-grid" data-reveal-group style="grid-template-columns:repeat(auto-fit,minmax(min(100%,220px),1fr))">
                    @foreach ($section->rows('items') as $item)
                        <div class="feature" data-reveal-item>
                            <span class="feature__icon">{{ icon($item->get('icon', 'compass')) }}</span>
                            <h3 class="feature__title">{{ $item->text('title') }}</h3>
                            @if ($item->has('text'))
                                <p class="feature__text">{{ $item->text('text') }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
            @if ($section->media('image'))
                <div class="split__media">
                    <div class="media" data-mask>
                        <x-site.image :media="$section->media('image')" sizes="(min-width: 900px) 50vw, 100vw" data-parallax="0.08" />
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>
