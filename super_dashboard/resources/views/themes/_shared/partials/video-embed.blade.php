{{--
    Privacy-friendly video embed: nothing is loaded from YouTube/Vimeo until the visitor presses play.
    Only whitelisted hosts are embedded; any other URL is rendered as a plain link.
    Params: $url, $title, $poster (?MediaAsset)
--}}
@php
    $embed = null;
    if (preg_match('#^https://(?:www\.)?youtube\.com/watch\?v=([\w-]{6,20})#', $url, $m) || preg_match('#^https://youtu\.be/([\w-]{6,20})#', $url, $m)) {
        $embed = 'https://www.youtube-nocookie.com/embed/'.$m[1].'?autoplay=1&rel=0';
    } elseif (preg_match('#^https://(?:www\.)?vimeo\.com/(\d{5,12})#', $url, $m)) {
        $embed = 'https://player.vimeo.com/video/'.$m[1].'?autoplay=1';
    }
@endphp
@if ($embed)
    <div class="video-card__frame" data-video-embed="{{ $embed }}" data-video-title="{{ $title }}">
        @if ($poster ?? null)
            <x-site.image :media="$poster" :alt="''" sizes="(min-width: 900px) 600px, 100vw" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover" />
        @endif
        <a class="video-card__play" href="{{ $url }}" target="_blank" rel="noopener" data-video-play aria-label="Play video: {{ $title }}">
            <span>{{ icon('play') }}</span>
        </a>
    </div>
@elseif (preg_match('#^https://#', $url))
    <p><a class="link-arrow" href="{{ $url }}" target="_blank" rel="noopener">{{ $title }} {{ icon('arrow-up-right') }}</a></p>
@endif
