{{-- Atlas Elite about block: framed image pair beside the story, with key points set as a ruled checklist. --}}
@php($points = collect($section->rows('points'))->filter(fn ($row) => $row->has('text')))
<section class="sec ae-about {{ $section->visibilityClass() }}" id="{{ $section->domId }}">
    <div class="container">
        <div class="split ae-about__split">
            <div class="split__media" data-reveal="fade">
                <div class="media @unless ($section->media('image')) media--placeholder @endunless">
                    <x-site.image :media="$section->media('image')" sizes="(min-width: 900px) 45vw, 100vw" />
                </div>
                @if ($section->media('image_secondary'))
                    <div class="media split__media-secondary">
                        <x-site.image :media="$section->media('image_secondary')" sizes="25vw" :width="480" />
                    </div>
                @endif
            </div>
            <div class="split__content" data-reveal-group>
                <div class="ae-head__meta" data-reveal-item>
                    <span class="ae-head__index" aria-hidden="true"></span>
                    @if ($section->has('eyebrow'))
                        <p class="eyebrow">{{ $section->text('eyebrow') }}</p>
                    @endif
                    <span class="ae-head__rule" aria-hidden="true"></span>
                </div>
                @if ($section->has('heading'))
                    <h2 class="sec-title" data-reveal-item>{{ $section->text('heading') }}</h2>
                @endif
                {{-- Rich text was sanitised against an allow-list on save (App\Support\HtmlSanitizer). --}}
                <div class="rich" data-reveal-item>{!! $section->get('body') !!}</div>
                @if ($points->isNotEmpty())
                    <ul class="check-list ae-about__points" data-reveal-item>
                        @foreach ($points as $point)
                            <li>{{ icon('check') }} <span>{{ $point->text('text') }}</span></li>
                        @endforeach
                    </ul>
                @endif
                @if ($section->has('cta_label') && $section->has('cta_url'))
                    <div data-reveal-item>
                        <a class="link-arrow" href="{{ site_url($section->text('cta_url')) }}">{{ $section->text('cta_label') }} {{ icon('arrow-right') }}</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
