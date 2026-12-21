{{-- "Get quotation" dialog. Triggers are plain links to /contact, so the feature degrades gracefully without JavaScript. --}}
<dialog class="modal" data-modal="quote" aria-labelledby="quote-modal-title">
    <div class="modal__inner">
        <div class="modal__head">
            <div>
                <p class="eyebrow">Free, no obligation</p>
                <h2 class="modal__title" id="quote-modal-title" style="margin-top:.5rem">Get a tailored quotation</h2>
            </div>
            <button class="round-btn modal__close" type="button" data-modal-close aria-label="Close">{{ icon('x') }}</button>
        </div>
        @include($site->view('partials.inquiry-form'), ['formId' => 'quote', 'type' => 'quotation_request', 'compact' => true, 'package' => null])
    </div>
</dialog>
