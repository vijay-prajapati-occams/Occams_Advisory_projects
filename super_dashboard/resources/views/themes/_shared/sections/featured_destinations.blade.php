<section class="sec {{ $section->visibilityClass() }}" id="{{ $section->domId }}">
    <div class="container">
        @include($site->view('partials.section-head'), ['section' => $section, 'modifier' => 'split'])

        <div class="dest-grid" data-reveal-group>
            @foreach ($section->destinations as $destination)
                <article class="dest-card" data-reveal-item>
                    <div class="dest-card__media">
                        @if ($destination->image())
                            <x-site.image :media="$destination->image()" :alt="$destination->image()->alt_text ?: $destination->name" sizes="(min-width: 1000px) 33vw, (min-width: 640px) 50vw, 100vw" />
                        @endif
                    </div>
                    <div class="dest-card__body">
                        <h3 class="dest-card__name">
                            <a class="dest-card__link" href="{{ $site->url->packages(['destination' => $destination->slug]) }}">{{ $destination->name }}</a>
                        </h3>
                        <p class="dest-card__meta">
                            @if ($destination->country && $destination->country->name !== $destination->name){{ $destination->country->name }} · @endif
                            {{ $destination->site_package_count }} {{ Str::plural('package', $destination->site_package_count) }}
                        </p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
