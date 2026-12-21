{{-- Atlas Elite "why choose us": numbered commitments in a ruled grid, optionally beside a framed image. --}}
<section class="sec ae-why {{ $section->visibilityClass() }}" id="{{ $section->domId }}">
    <div class="container">
        @include($site->view('partials.section-head'), ['section' => $section, 'modifier' => 'split'])

        <div class="ae-why__layout @if ($section->media('image')) ae-why__layout--media @endif">
            @if ($section->media('image'))
                <div class="ae-why__media media" data-reveal="fade">
                    <x-site.image :media="$section->media('image')" sizes="(min-width: 900px) 38vw, 100vw" />
                </div>
            @endif
            <ol class="ae-why__list" data-reveal-group>
                @foreach ($section->rows('items') as $item)
                    <li class="ae-why__item" data-reveal-item>
                        <div class="ae-why__item-top">
                            <span class="ae-num" aria-hidden="true">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="feature__icon">{{ icon($item->get('icon', 'compass')) }}</span>
                        </div>
                        <h3 class="feature__title">{{ $item->text('title') }}</h3>
                        @if ($item->has('text'))
                            <p class="feature__text">{{ $item->text('text') }}</p>
                        @endif
                    </li>
                @endforeach
            </ol>
        </div>
    </div>
</section>
