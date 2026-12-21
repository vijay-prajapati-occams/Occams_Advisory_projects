{{--
    Atlas Elite section head: an index number + label on a hairline rule, then the title and
    supporting text on a two-column grid. The number comes from a CSS counter, so it always
    matches the sections actually visible on the page.
    @include($site->view('partials.section-head'), ['section' => $section, 'modifier' => 'center|split|stack|""'])
--}}
@if ($section->has('eyebrow') || $section->has('heading') || $section->has('subheading'))
    <div class="sec-head ae-head {{ ($modifier ?? '') === 'stack' || ($modifier ?? '') === '' ? 'ae-head--stack' : '' }}" data-reveal-group>
        <div class="ae-head__meta" data-reveal-item>
            <span class="ae-head__index" aria-hidden="true"></span>
            @if ($section->has('eyebrow'))
                <p class="eyebrow">{{ $section->text('eyebrow') }}</p>
            @endif
            <span class="ae-head__rule" aria-hidden="true"></span>
        </div>
        @if ($section->has('heading') || $section->has('subheading'))
            <div class="ae-head__main">
                @if ($section->has('heading'))
                    @if (($level ?? 2) === 1)
                        <h1 class="sec-title" data-reveal-item>{{ $section->text('heading') }}</h1>
                    @else
                        <h2 class="sec-title" data-reveal-item>{{ $section->text('heading') }}</h2>
                    @endif
                @endif
                @if ($section->has('subheading'))
                    <p class="sec-sub" data-reveal-item>{{ $section->text('subheading') }}</p>
                @endif
            </div>
        @endif
    </div>
@endif
