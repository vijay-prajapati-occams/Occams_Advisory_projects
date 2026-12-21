{{--
    Explore Wild destinations.

    With two or more geolocated destinations (and the agency's "globe" option on) this is the theme's
    storytelling stage: the server-rendered list is the content, the Three.js globe is a progressive
    enhancement mounted by resources/js/site/globe-loader.ts, and the theme script turns the list into a
    pinned scroll sequence on desktop. When the globe is skipped (.is-static / no JavaScript) the stage
    shows a collage of destination photographs instead. Otherwise: large editorial destination plates.
--}}
@php
    $destinations = $section->destinations->values();
    $hasPoint = fn ($d) => $d->latitude !== null && $d->longitude !== null;
    $located = $destinations->filter($hasPoint)->values();
    $useGlobe = (bool) $site->option('globe', true) && $located->count() >= 2;
    // globe.ts pairs list links with points by position, so geolocated destinations are listed first.
    $ordered = $useGlobe ? $located->concat($destinations->reject($hasPoint))->values() : $destinations;
    $points = $located->map(fn ($d) => [
        'name' => $d->name,
        'lat' => (float) $d->latitude,
        'lng' => (float) $d->longitude,
        'url' => $site->url->packages(['destination' => $d->slug]),
    ])->all();
    $coords = fn ($d) => sprintf('%.2f° %s, %.2f° %s', abs($d->latitude), $d->latitude >= 0 ? 'N' : 'S', abs($d->longitude), $d->longitude >= 0 ? 'E' : 'W');
    $total = $ordered->count();
@endphp

@if ($useGlobe)
    <section class="sec sec--dark xw-dest {{ $section->visibilityClass() }}" id="{{ $section->domId }}" data-xw-dest style="--xw-steps: {{ $total }}">
        <div class="xw-topo xw-topo--right" aria-hidden="true"></div>
        <div class="container">
            <div class="globe xw-globe" data-globe data-points='@json($points)' data-xw-story>
                <div class="xw-globe__intro">
                    @include($site->view('partials.section-head'), ['section' => $section, 'modifier' => ''])
                </div>

                <div class="xw-globe__stage">
                    <div class="globe__canvas" data-globe-canvas></div>
                    <div class="xw-globe__plates">
                        @foreach ($ordered as $i => $destination)
                            @if ($image = $destination->image())
                                <figure class="xw-plate @if ($i === 0) is-active @endif" data-xw-plate="{{ $i }}">
                                    <x-site.image :media="$image" :alt="$image->alt_text ?: $destination->name" sizes="(min-width: 960px) 22vw, 60vw" :width="960" />
                                    <figcaption>{{ $destination->name }}</figcaption>
                                </figure>
                            @endif
                        @endforeach
                    </div>
                </div>

                <ul class="globe__list xw-globe__list">
                    @foreach ($ordered as $i => $destination)
                        <li class="xw-stop" data-xw-stop="{{ $i }}">
                            <a class="xw-stop__link @if ($i === 0) is-active @endif" data-globe-link href="{{ $site->url->packages(['destination' => $destination->slug]) }}">
                                <span class="xw-stop__num" aria-hidden="true">{{ sprintf('%02d', $i + 1) }}</span>
                                <span class="xw-stop__name">{{ $destination->name }}</span>
                                <small>{{ $destination->site_package_count }} {{ Str::plural('package', $destination->site_package_count) }}</small>
                            </a>
                            @if ($destination->tagline || $destination->best_time || $hasPoint($destination))
                                <div class="xw-stop__detail">
                                    @if ($destination->tagline)
                                        <p class="xw-stop__tagline">{{ $destination->tagline }}</p>
                                    @endif
                                    <ul class="xw-stop__facts">
                                        @if ($destination->country && $destination->country->name !== $destination->name)
                                            <li>{{ icon('map-pin') }} {{ $destination->country->name }}</li>
                                        @endif
                                        @if ($hasPoint($destination))
                                            <li>{{ icon('navigation') }} {{ $coords($destination) }}</li>
                                        @endif
                                        @if ($destination->best_time)
                                            <li>{{ icon('sun') }} Best time: {{ $destination->best_time }}</li>
                                        @endif
                                    </ul>
                                </div>
                            @endif
                        </li>
                    @endforeach
                </ul>

                <div class="xw-globe__progress" aria-hidden="true">
                    <span class="xw-globe__count"><b data-xw-story-current>01</b> / {{ sprintf('%02d', $total) }}</span>
                    <span class="xw-globe__bar"><i data-xw-story-bar></i></span>
                    <span class="xw-globe__hint">Scroll to travel</span>
                </div>
            </div>
        </div>
    </section>
@else
    <section class="sec xw-dest-plain {{ $section->visibilityClass() }}" id="{{ $section->domId }}">
        <div class="container">
            @include($site->view('partials.section-head'), ['section' => $section, 'modifier' => 'split'])

            <div class="xw-dest-grid" data-count="{{ min($total, 4) }}" data-reveal-group>
                @foreach ($ordered as $i => $destination)
                    <article class="dest-card xw-dest-card" data-reveal-item>
                        <div class="dest-card__media">
                            @if ($image = ($total < 3 ? $destination->heroMedia : null) ?? $destination->image())
                                <x-site.image :media="$image" :alt="$image->alt_text ?: $destination->name"
                                              sizes="{{ $total === 1 ? '100vw' : '(min-width: 900px) 50vw, 100vw' }}" :width="1600" />
                            @endif
                        </div>
                        <span class="xw-dest-card__num" aria-hidden="true">{{ sprintf('%02d', $i + 1) }}</span>
                        <div class="dest-card__body">
                            <h3 class="dest-card__name">
                                <a class="dest-card__link" href="{{ $site->url->packages(['destination' => $destination->slug]) }}">{{ $destination->name }}</a>
                            </h3>
                            @if ($destination->tagline)
                                <p class="xw-dest-card__tagline">{{ $destination->tagline }}</p>
                            @endif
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
@endif
