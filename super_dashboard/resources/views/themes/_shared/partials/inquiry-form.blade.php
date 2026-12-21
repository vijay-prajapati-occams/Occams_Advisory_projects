{{--
    The inquiry / quotation-request form.
    Params: $formId (unique per page), $package (?ResolvedPackage), $type ('inquiry'|'quotation_request'),
            $submitLabel, $compact (bool: fewer fields)
    Works as a plain POST without JavaScript; the site script upgrades it to an inline AJAX submit.
--}}
@php
    $formId = $formId ?? 'inquiry';
    $package = $package ?? null;
    $type = $type ?? 'inquiry';
    $compact = $compact ?? false;
    $destinations = $site->catalog->destinations();
    $isThisForm = old('_form') === $formId;
    $val = fn (string $key, $default = '') => $isThisForm ? old($key, $default) : $default;
    $err = fn (string $key) => $isThisForm ? $errors->first($key) : null;
@endphp
<form class="form" method="POST" action="{{ $site->url->inquiry() }}" data-inquiry-form novalidate>
    @csrf
    <input type="hidden" name="_form" value="{{ $formId }}">
    <input type="hidden" name="type" value="{{ $type }}">
    <input type="hidden" name="source_url" value="{{ url()->current() }}">
    <input type="hidden" name="package" value="{{ $val('package', $package?->slug() ?? request('package')) }}" data-field-package>

    {{-- Honeypot --}}
    <div class="hp-field" aria-hidden="true">
        <label for="{{ $formId }}-company-website">Company website</label>
        <input type="text" id="{{ $formId }}-company-website" name="company_website" tabindex="-1" autocomplete="off">
    </div>

    @if (session('inquiry_notice') && ! $errors->any())
        <p class="form__status" role="status">{{ session('inquiry_notice') }}</p>
    @endif

    @if ($isThisForm && $errors->any())
        <p class="form__status form__status--error" role="alert">Please check the highlighted fields and try again.</p>
    @endif

    <p class="form__status" data-form-status role="status" aria-live="polite" hidden></p>

    <p class="form__note" data-package-note @if (! $package) hidden @endif>
        Enquiring about: <strong data-package-title>{{ $package?->title() }}</strong>
    </p>

    <div class="form__row">
        <div class="field">
            <label class="field__label" for="{{ $formId }}-name">Full name <span class="field__req" aria-hidden="true">*</span></label>
            <input class="input" type="text" id="{{ $formId }}-name" name="name" value="{{ $val('name') }}" required maxlength="120" autocomplete="name"
                   @if ($err('name')) aria-invalid="true" aria-describedby="{{ $formId }}-name-error" @endif>
            <span class="field__error" id="{{ $formId }}-name-error" data-error-for="name">{{ $err('name') }}</span>
        </div>
        <div class="field">
            <label class="field__label" for="{{ $formId }}-email">Email <span class="field__req" aria-hidden="true">*</span></label>
            <input class="input" type="email" id="{{ $formId }}-email" name="email" value="{{ $val('email') }}" maxlength="190" autocomplete="email"
                   @if ($err('email')) aria-invalid="true" aria-describedby="{{ $formId }}-email-error" @endif>
            <span class="field__error" id="{{ $formId }}-email-error" data-error-for="email">{{ $err('email') }}</span>
        </div>
    </div>

    <div class="form__row">
        <div class="field">
            <label class="field__label" for="{{ $formId }}-phone">Phone</label>
            <input class="input" type="tel" id="{{ $formId }}-phone" name="phone" value="{{ $val('phone') }}" maxlength="40" autocomplete="tel"
                   @if ($err('phone')) aria-invalid="true" aria-describedby="{{ $formId }}-phone-error" @endif>
            <span class="field__error" id="{{ $formId }}-phone-error" data-error-for="phone">{{ $err('phone') }}</span>
        </div>
        <div class="field">
            <label class="field__label" for="{{ $formId }}-whatsapp">WhatsApp</label>
            <input class="input" type="tel" id="{{ $formId }}-whatsapp" name="whatsapp" value="{{ $val('whatsapp') }}" maxlength="40"
                   @if ($err('whatsapp')) aria-invalid="true" @endif>
            <span class="field__error" data-error-for="whatsapp">{{ $err('whatsapp') }}</span>
        </div>
    </div>

    <div class="form__row">
        <div class="field">
            <label class="field__label" for="{{ $formId }}-destination">Destination</label>
            @if ($destinations->count() > 1)
                <select class="select" id="{{ $formId }}-destination" name="destination">
                    <option value="">Not sure yet</option>
                    @foreach ($destinations as $destination)
                        <option value="{{ $destination->name }}" @selected($val('destination', $package?->destination()?->name) === $destination->name)>{{ $destination->name }}</option>
                    @endforeach
                </select>
            @else
                <input class="input" type="text" id="{{ $formId }}-destination" name="destination" maxlength="120"
                       value="{{ $val('destination', $package?->destination()?->name ?? $destinations->first()?->name) }}">
            @endif
            <span class="field__error" data-error-for="destination">{{ $err('destination') }}</span>
        </div>
        <div class="field">
            <label class="field__label" for="{{ $formId }}-date">Travel date</label>
            <input class="input" type="date" id="{{ $formId }}-date" name="travel_date" value="{{ $val('travel_date') }}" min="{{ now()->toDateString() }}"
                   @if ($err('travel_date')) aria-invalid="true" @endif>
            <span class="field__error" data-error-for="travel_date">{{ $err('travel_date') }}</span>
        </div>
    </div>

    <div class="form__row form__row--3">
        <div class="field">
            <label class="field__label" for="{{ $formId }}-adults">Adults</label>
            <input class="input" type="number" id="{{ $formId }}-adults" name="adults" value="{{ $val('adults', 2) }}" min="1" max="99" inputmode="numeric">
            <span class="field__error" data-error-for="adults">{{ $err('adults') }}</span>
        </div>
        <div class="field">
            <label class="field__label" for="{{ $formId }}-children">Children</label>
            <input class="input" type="number" id="{{ $formId }}-children" name="children" value="{{ $val('children', 0) }}" min="0" max="99" inputmode="numeric">
            <span class="field__error" data-error-for="children">{{ $err('children') }}</span>
        </div>
        <div class="field">
            <label class="field__label" for="{{ $formId }}-budget">Budget</label>
            <input class="input" type="text" id="{{ $formId }}-budget" name="budget" value="{{ $val('budget') }}" maxlength="120" placeholder="e.g. {{ $site->currency() }} 2,000 per person">
            <span class="field__error" data-error-for="budget">{{ $err('budget') }}</span>
        </div>
    </div>

    <div class="field">
        <label class="field__label" for="{{ $formId }}-message">Message</label>
        <textarea class="textarea" id="{{ $formId }}-message" name="message" maxlength="3000" rows="{{ $compact ? 3 : 5 }}"
                  placeholder="Tell us what you have in mind — interests, hotel preferences, special occasions…"
                  @if ($err('message')) aria-invalid="true" @endif>{{ $val('message') }}</textarea>
        <span class="field__error" data-error-for="message">{{ $err('message') }}</span>
    </div>

    <button class="btn btn--block btn--lg" type="submit">
        <span data-submit-label>{{ $submitLabel ?? ($type === 'quotation_request' ? 'Request my quotation' : 'Send inquiry') }}</span>
        {{ icon('arrow-right', 'icon--arrow') }}
    </button>

    <p class="form__note">We use your details only to reply to this request.</p>
</form>
