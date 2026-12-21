{{--
    Explore Wild "why choose us": reasons laid out as waypoints on a trail. The heading (and image) stay
    in view on desktop while the steps scroll past; the theme script fills the trail line as you go.
--}}
@php($items = collect($section->rows('items'))->filter(fn ($item) => $item->has('title'))->values())
<section class="sec xw-route {{ $section->visibilityClass() }}" id="{{ $section->domId }}">
    <div class="container">
        <div class="xw-route__grid">
            <div class="xw-route__aside">
                @include($site->view('partials.section-head'), ['section' => $section, 'modifier' => ''])
                @if ($section->media('image'))
                    <div class="media xw-route__media" data-mask>
                        <x-site.image :media="$section->media('image')" sizes="(min-width: 960px) 40vw, 100vw" data-parallax="0.08" />
                    </div>
                @endif
            </div>

            @if ($items->isNotEmpty())
                <ol class="xw-route__steps" data-xw-trail>
                    @foreach ($items as $i => $item)
                        <li class="xw-step" data-xw-step>
                            <span class="xw-step__marker" aria-hidden="true">{{ icon($item->get('icon', 'compass')) }}</span>
                            <div class="xw-step__body">
                                <p class="xw-step__num" aria-hidden="true">{{ sprintf('%02d', $i + 1) }}</p>
                                <h3 class="xw-step__title">{{ $item->text('title') }}</h3>
                                @if ($item->has('text'))
                                    <p class="xw-step__text">{{ $item->text('text') }}</p>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ol>
            @endif
        </div>
    </div>
</section>
