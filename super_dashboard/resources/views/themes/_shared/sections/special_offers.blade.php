<section class="sec {{ $section->visibilityClass() }}" id="{{ $section->domId }}">
    <div class="container">
        @include($site->view('partials.section-head'), ['section' => $section, 'modifier' => 'center'])

        <div class="pkg-grid" data-reveal-group>
            @foreach ($section->packages as $package)
                @include($site->view('partials.package-card'), ['package' => $package])
            @endforeach
        </div>

        @if ($section->has('note'))
            <p class="form__note" style="text-align:center;margin-top:1.5rem">{{ $section->text('note') }}</p>
        @endif
    </div>
</section>
