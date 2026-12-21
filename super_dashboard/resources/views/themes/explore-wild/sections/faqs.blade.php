{{-- Explore Wild FAQ: heading pinned to the left on desktop, numbered question cards on the right. --}}
<section class="sec xw-faq {{ $section->visibilityClass() }}" id="{{ $section->domId }}">
    <div class="container">
        <div class="xw-faq__grid">
            <div class="xw-faq__aside">
                @include($site->view('partials.section-head'), ['section' => $section, 'modifier' => ''])
            </div>

            <div class="accordion" data-accordion data-reveal>
                @foreach ($section->rows('items') as $item)
                    @continue(! $item->has('question'))
                    <details class="accordion__item">
                        <summary class="accordion__summary"><span>{{ $item->text('question') }}</span> <span class="accordion__marker" aria-hidden="true"></span></summary>
                        <div class="accordion__panel" data-accordion-panel><p>{!! nl2br(e($item->text('answer')), false) !!}</p></div>
                    </details>
                @endforeach
            </div>
        </div>
    </div>
</section>
