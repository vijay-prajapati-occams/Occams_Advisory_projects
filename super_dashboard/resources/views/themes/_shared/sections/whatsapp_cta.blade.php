{{-- Skipped entirely by the composer when the agency has no WhatsApp number. --}}
<section class="sec sec--tight {{ $section->visibilityClass() }}" id="{{ $section->domId }}">
    <div class="container">
        <div class="wa-band" data-reveal>
            <div>
                @if ($section->has('heading'))
                    <h2 class="sec-title" style="font-size:clamp(1.5rem,2.6vw,2.25rem)">{{ $section->text('heading') }}</h2>
                @endif
                @if ($section->has('subheading'))
                    <p class="sec-sub" style="margin-top:.6rem">{{ $section->text('subheading') }}</p>
                @endif
            </div>
            <a class="btn btn--whatsapp btn--lg" href="{{ $site->whatsappLink($section->text('message')) }}" target="_blank" rel="noopener">
                {{ icon('whatsapp') }} {{ $section->text('button_label', 'Chat on WhatsApp') }}
            </a>
        </div>
    </div>
</section>
