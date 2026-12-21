{{-- Nova Travel: questions beside a short "still unsure?" prompt that opens the quotation dialog. --}}
<section class="sec nv-faq-sec {{ $section->visibilityClass() }}" id="{{ $section->domId }}">
    <div class="container">
        <div class="nv-faq">
            <div class="nv-faq__aside">
                @include($site->view('partials.section-head'), ['section' => $section, 'modifier' => ''])

                <div class="nv-faq__help" data-reveal>
                    <span class="nv-faq__help-icon">{{ icon('message-circle') }}</span>
                    <div>
                        <p class="nv-faq__help-title">Still have a question?</p>
                        <p class="nv-faq__help-text">Send it over with your travel plans and we will come back to you.</p>
                    </div>
                    <a class="btn btn--sm" href="{{ site_url('/contact') }}" data-modal-open="quote">Ask us {{ icon('arrow-right', 'icon--arrow') }}</a>
                </div>
            </div>

            <div class="accordion" data-accordion data-reveal-group>
                @foreach ($section->rows('items') as $item)
                    @continue(! $item->has('question'))
                    <details class="accordion__item" data-reveal-item>
                        <summary class="accordion__summary"><span>{{ $item->text('question') }}</span> <span class="accordion__marker" aria-hidden="true"></span></summary>
                        <div class="accordion__panel" data-accordion-panel><p>{!! nl2br(e($item->text('answer')), false) !!}</p></div>
                    </details>
                @endforeach
            </div>
        </div>
    </div>
</section>
