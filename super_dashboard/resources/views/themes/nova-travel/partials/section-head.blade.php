{{-- @include($site->view('partials.section-head'), ['section' => $section, 'modifier' => 'center|split|""'])
     Nova Travel: chip eyebrow, stacked copy and (optionally) one action aligned to the heading on wide screens.
     Optional: 'headActionLabel' + 'headActionUrl'. --}}
@php
    $headHasAction = filled($headActionLabel ?? null) && filled($headActionUrl ?? null);
@endphp
@if ($section->has('eyebrow') || $section->has('heading') || $section->has('subheading'))
    <div class="sec-head {{ ($modifier ?? '') ? 'sec-head--'.$modifier : '' }} @if ($headHasAction) sec-head--action @endif" data-reveal-group>
        <div class="sec-head__text">
            @if ($section->has('eyebrow'))
                <p class="eyebrow" data-reveal-item>{{ $section->text('eyebrow') }}</p>
            @endif
            @if ($section->has('heading'))
                {{-- A page that opens with a plain section (no hero / banner) still gets its one <h1>. --}}
                @if ($section->index === 0)
                    <h1 class="sec-title" data-reveal-item>{{ $section->text('heading') }}</h1>
                @else
                    <h2 class="sec-title" data-reveal-item>{{ $section->text('heading') }}</h2>
                @endif
            @endif
            @if ($section->has('subheading'))
                <p class="sec-sub" data-reveal-item>{{ $section->text('subheading') }}</p>
            @endif
        </div>
        @if ($headHasAction)
            <a class="btn btn--ghost sec-head__action" href="{{ $headActionUrl }}" data-reveal-item>{{ $headActionLabel }} {{ icon('arrow-right', 'icon--arrow') }}</a>
        @endif
    </div>
@endif
