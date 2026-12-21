{{-- Atlas Elite FAQ: the heading stays in a fixed left column while numbered questions run down the right. --}}
<section class="sec ae-faq {{ $section->visibilityClass() }}" id="{{ $section->domId }}">
    <div class="container">
        <div class="ae-faq__grid">
            <div class="ae-faq__head">
                @include($site->view('partials.section-head'), ['section' => $section, 'modifier' => 'stack'])
            </div>

            <div class="accordion" data-accordion data-reveal="fade">
                @foreach ($section->rows('items') as $item)
                    @continue(! $item->has('question'))
                    <details class="accordion__item">
                        <summary class="accordion__summary"><span class="ae-faq__q">{{ $item->text('question') }}</span> <span class="accordion__marker" aria-hidden="true"></span></summary>
                        <div class="accordion__panel" data-accordion-panel><p>{!! nl2br(e($item->text('answer')), false) !!}</p></div>
                    </details>
                @endforeach
            </div>
        </div>
    </div>
</section>
