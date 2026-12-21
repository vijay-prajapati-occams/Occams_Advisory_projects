@php($points = collect($section->rows('points'))->filter(fn ($row) => $row->has('text')))
<section class="sec {{ $section->visibilityClass() }}" id="{{ $section->domId }}">
    <div class="container">
        <div class="split">
            <div class="split__media">
                <div class="media @unless ($section->media('image')) media--placeholder @endunless" data-mask>
                    <x-site.image :media="$section->media('image')" sizes="(min-width: 900px) 50vw, 100vw" data-parallax="0.08" />
                </div>
                @if ($section->media('image_secondary'))
                    <div class="media split__media-secondary" data-reveal="up">
                        <x-site.image :media="$section->media('image_secondary')" sizes="25vw" :width="480" />
                    </div>
                @endif
            </div>
            <div class="split__content" data-reveal-group>
                @if ($section->has('eyebrow'))
                    <p class="eyebrow" data-reveal-item>{{ $section->text('eyebrow') }}</p>
                @endif
                @if ($section->has('heading'))
                    <h2 class="sec-title" data-split>{{ $section->text('heading') }}</h2>
                @endif
                {{-- Rich text was sanitised against an allow-list on save (App\Support\HtmlSanitizer). --}}
                <div class="rich" data-reveal-item>{!! $section->get('body') !!}</div>
                @if ($points->isNotEmpty())
                    <ul class="check-list" data-reveal-item>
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
