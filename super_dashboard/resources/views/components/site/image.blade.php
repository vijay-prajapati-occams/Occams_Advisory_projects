{{--
    Responsive image from the media library.
    <x-site.image :media="$asset" sizes="(min-width: 960px) 33vw, 100vw" class="..." />
    Pass :priority="true" for above-the-fold images (eager + high fetch priority, used as the LCP element).
--}}
@props(['media' => null, 'alt' => null, 'sizes' => '100vw', 'priority' => false, 'width' => 960])
@if ($media)
    @php($srcset = $media->srcset())
    <img
        src="{{ $media->variantUrl($width) }}"
        @if ($srcset) srcset="{{ $srcset }}" sizes="{{ $sizes }}" @endif
        alt="{{ $alt ?? ($media->alt_text ?? '') }}"
        @if ($media->width && $media->height) width="{{ $media->width }}" height="{{ $media->height }}" @endif
        @if ($priority) fetchpriority="high" decoding="async" @else loading="lazy" decoding="async" @endif
        {{ $attributes }}
    >
@endif
