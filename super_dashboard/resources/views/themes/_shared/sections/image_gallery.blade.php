@php
    $images = collect($section->rows('images'))->filter(fn ($row) => $row->media('image'));
    $layout = $section->get('layout', 'mosaic');
@endphp
<section class="sec {{ $section->visibilityClass() }}" id="{{ $section->domId }}">
    <div class="container">
        @include($site->view('partials.section-head'), ['section' => $section, 'modifier' => 'split'])

        <div class="{{ $layout === 'carousel' ? 'scroller' : 'gallery gallery--'.$layout }}" data-lightbox-group data-reveal-group
             @if ($layout === 'carousel') data-carousel="{{ $section->domId }}" @endif>
            @foreach ($images as $row)
                <button class="gallery__item" type="button" data-reveal-item
                        data-lightbox="{{ $row->media('image')->variantUrl(1600) }}" data-caption="{{ $row->text('caption') }}"
                        aria-label="Enlarge image{{ $row->has('caption') ? ': '.$row->text('caption') : '' }}">
                    <x-site.image :media="$row->media('image')" :alt="$row->text('caption') ?: ($row->media('image')->alt_text ?? '')" sizes="(min-width: 800px) 33vw, 50vw" />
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
