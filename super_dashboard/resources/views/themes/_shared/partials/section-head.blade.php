{{-- @include($site->view('partials.section-head'), ['section' => $section, 'modifier' => 'center|split|""']) --}}
@if ($section->has('eyebrow') || $section->has('heading') || $section->has('subheading'))
    <div class="sec-head {{ ($modifier ?? '') ? 'sec-head--'.$modifier : '' }}" data-reveal-group>
        <div>
            @if ($section->has('eyebrow'))
                <p class="eyebrow" data-reveal-item>{{ $section->text('eyebrow') }}</p>
            @endif
            @if ($section->has('heading'))
                <h2 class="sec-title" data-split style="margin-top:.75rem">{{ $section->text('heading') }}</h2>
            @endif
        </div>
        @if ($section->has('subheading'))
            <p class="sec-sub" data-reveal-item>{{ $section->text('subheading') }}</p>
        @endif
    </div>
@endif
