{{--
    Explore Wild section head. Same contract as the shared partial:
    @include($site->view('partials.section-head'), ['section' => $section, 'modifier' => 'center|split|""'])
    The first section of a page that has no hero/banner carries the page's <h1>.
--}}
@if ($section->has('eyebrow') || $section->has('heading') || $section->has('subheading'))
    @php($headTag = $section->index === 0 ? 'h1' : 'h2')
    <div class="sec-head {{ ($modifier ?? '') ? 'sec-head--'.$modifier : '' }}" data-reveal-group>
        <div class="sec-head__main">
            @if ($section->has('eyebrow'))
                <p class="eyebrow" data-reveal-item>{{ $section->text('eyebrow') }}</p>
            @endif
            @if ($section->has('heading'))
                <{{ $headTag }} class="sec-title" data-split>{{ $section->text('heading') }}</{{ $headTag }}>
            @endif
        </div>
        @if ($section->has('subheading'))
            <p class="sec-sub" data-reveal-item>{{ $section->text('subheading') }}</p>
        @endif
    </div>
@endif
