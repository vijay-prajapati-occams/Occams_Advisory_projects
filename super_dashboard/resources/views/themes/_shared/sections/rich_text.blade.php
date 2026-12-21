<section class="sec {{ $section->visibilityClass() }} @if ($section->index === 0) sec--first @endif" id="{{ $section->domId }}">
    <div class="container {{ $section->get('width') === 'wide' ? '' : 'container--narrow' }}">
        @if ($section->has('heading'))
            @if ($section->index === 0)
                <h1 class="sec-title" data-split style="margin-bottom:1.5rem">{{ $section->text('heading') }}</h1>
            @else
                <h2 class="sec-title" data-split style="margin-bottom:1.5rem">{{ $section->text('heading') }}</h2>
            @endif
        @endif
        {{-- Sanitised against an allow-list on save (App\Support\HtmlSanitizer). --}}
        <div class="rich" data-reveal>{!! $section->get('body') !!}</div>
    </div>
</section>
