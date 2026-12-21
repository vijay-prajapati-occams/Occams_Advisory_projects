{{-- Luxe Voyage: tall editorial plates; a single destination becomes one wide cinematic plate. --}}
<section class="sec {{ $section->visibilityClass() }}" id="{{ $section->domId }}">
    <div class="container">
        @include($site->view('partials.section-head'), ['section' => $section, 'modifier' => 'split'])

        <div class="lv-dest" data-count="{{ $section->destinations->count() }}" data-reveal-group>
            @foreach ($section->destinations as $destination)
                <article class="dest-card" data-reveal-item>
                    <div class="dest-card__media">
                        @if ($image = ($section->destinations->count() < 3 ? $destination->heroMedia : null) ?? $destination->image())
                            <x-site.image :media="$image" :alt="$image->alt_text ?: $destination->name"
                                          sizes="{{ $section->destinations->count() === 1 ? '100vw' : '(min-width: 900px) 50vw, 100vw' }}" :width="1600" />
                        @endif
                    </div>
                    <div class="dest-card__body">
                        <p class="dest-card__meta">
                            @if ($destination->country && $destination->country->name !== $destination->name){{ $destination->country->name }} — @endif
                            {{ $destination->site_package_count }} {{ Str::plural('journey', $destination->site_package_count) }}
                        </p>
                        <h3 class="dest-card__name">
                            <a class="dest-card__link" href="{{ $site->url->packages(['destination' => $destination->slug]) }}">{{ $destination->name }}</a>
                        </h3>
                        @if ($destination->tagline && $section->destinations->count() < 3)
                            <p class="lv-dest__tagline">{{ $destination->tagline }}</p>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
