{{--
    Atlas Elite gallery: a tight mosaic that always closes its last row (no orphan gaps), with image
    sizes that match the larger tiles. Lightbox + carousel hooks are the shared ones.
--}}
@php
    $images = collect($section->rows('images'))->filter(fn ($row) => $row->media('image'))->values();
    $layout = $section->get('layout', 'mosaic');
    $count = $images->count();
    $mosaic = $layout === 'mosaic' && $count >= 5;
    // One 2×2 lead tile + single tiles on a 4-column grid: widen the last tiles so the final row is full.
    $widen = $mosaic ? (4 - (($count + 3) % 4)) % 4 : 0;
@endphp
<section class="sec {{ $section->visibilityClass() }}" id="{{ $section->domId }}">
    <div class="container">
        @include($site->view('partials.section-head'), ['section' => $section, 'modifier' => 'split'])

        <div class="{{ $layout === 'carousel' ? 'scroller' : 'gallery '.($mosaic ? 'ae-mosaic' : 'gallery--grid') }}" data-lightbox-group data-reveal-group
             @if ($layout === 'carousel') data-carousel="{{ $section->domId }}" @endif>
            @foreach ($images as $i => $row)
                @php($wide = $mosaic && $i >= $count - $widen)
                <button class="gallery__item @if ($mosaic && $i === 0) ae-mosaic__lead @elseif ($wide) ae-mosaic__wide @endif" type="button" data-reveal-item
                        data-lightbox="{{ $row->media('image')->variantUrl(1600) }}" data-caption="{{ $row->text('caption') }}"
                        aria-label="Enlarge image{{ $row->has('caption') ? ': '.$row->text('caption') : '' }}">
                    <x-site.image :media="$row->media('image')" :alt="$row->text('caption') ?: ($row->media('image')->alt_text ?? '')"
                                  sizes="{{ ($mosaic && $i === 0) || $wide ? '(min-width: 800px) 50vw, 100vw' : '(min-width: 800px) 25vw, 50vw' }}"
                                  :width="($mosaic && $i === 0) || $wide ? 1600 : 960" />
                    @if ($row->has('caption'))
                        <span class="gallery__caption">{{ $row->text('caption') }}</span>
                    @endif
                </button>
            @endforeach
        </div>
        @if ($layout === 'carousel')
            <div class="scroller-nav" data-carousel-nav="{{ $section->domId }}" style="margin-top:1.5rem" hidden>
                <button class="round-btn" type="button" data-carousel-prev aria-label="Previous images">{{ icon('arrow-left') }}</button>
                <button class="round-btn" type="button" data-carousel-next aria-label="Next images">{{ icon('arrow-right') }}</button>
            </div>
        @endif
    </div>
</section>
