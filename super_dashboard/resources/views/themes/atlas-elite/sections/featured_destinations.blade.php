{{--
    Atlas Elite destination index: ruled cells, each a small data sheet – index number, map coordinates,
    best season and the live package count. Everything shown comes from the destination record.
--}}
@php
    $coord = function (?float $value, string $positive, string $negative): ?string {
        return $value === null ? null : number_format(abs($value), 2).'° '.($value >= 0 ? $positive : $negative);
    };
@endphp
<section class="sec {{ $section->visibilityClass() }}" id="{{ $section->domId }}">
    <div class="container">
        @include($site->view('partials.section-head'), ['section' => $section, 'modifier' => 'split'])

        <div class="ae-dest" data-count="{{ $section->destinations->count() }}" data-reveal-group>
            @foreach ($section->destinations as $destination)
                @php
                    $lat = $coord($destination->latitude, 'N', 'S');
                    $lng = $coord($destination->longitude, 'E', 'W');
                    $country = $destination->country && $destination->country->name !== $destination->name ? $destination->country->name : null;
                @endphp
                <article class="ae-dest__card" data-reveal-item>
                    <div class="ae-dest__top">
                        <span class="ae-num">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        @if ($lat && $lng)
                            <span class="ae-dest__coords">{{ $lat }}<span aria-hidden="true"> · </span><span class="sr-only">, </span>{{ $lng }}</span>
                        @endif
                    </div>
                    <div class="ae-dest__media media @unless ($destination->image()) media--placeholder @endunless">
                        @if ($destination->image())
                            <x-site.image :media="$destination->image()" :alt="$destination->image()->alt_text ?: $destination->name" sizes="(min-width: 1000px) 33vw, (min-width: 640px) 50vw, 100vw" />
                        @endif
                    </div>
                    <div class="ae-dest__body">
                        <h3 class="ae-dest__name">
                            <a class="dest-card__link" href="{{ $site->url->packages(['destination' => $destination->slug]) }}">{{ $destination->name }}</a>
                        </h3>
                        @if ($destination->tagline)
                            <p class="ae-dest__tagline">{{ $destination->tagline }}</p>
                        @endif
                        <dl class="ae-spec">
                            @if ($country)
                                <div><dt>Country</dt><dd>{{ $country }}</dd></div>
                            @endif
                            @if ($destination->best_time)
                                <div><dt>Best time</dt><dd>{{ $destination->best_time }}</dd></div>
                            @endif
                            <div><dt>Packages</dt><dd>{{ $destination->site_package_count }}</dd></div>
                        </dl>
                        <span class="ae-dest__cta" aria-hidden="true">View packages {{ icon('arrow-right') }}</span>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
