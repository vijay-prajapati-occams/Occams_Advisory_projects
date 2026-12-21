{{-- Nova Travel: rounded destination cards in a bento grid; a single destination becomes a "spotlight" with the
     facts the catalogue really holds (best time, trip lengths, number of packages). --}}
@php
    $destinations = $section->destinations;
    if ($nvN = (int) request('nvtest')) { $destinations = collect(range(1, $nvN))->map(fn () => $section->destinations->first()); } /* NVTEST */
    $count = $destinations->count();
@endphp
@if (request('nvtest')) {{-- NVTEST --}}
    @php
        $nvT = new \App\Site\RenderableSection('testimonials', null, ['eyebrow' => 'Reviews', 'heading' => 'Layout test only', 'subheading' => 'Placeholder rows to check the testimonial styles.', 'items' => [
            ['quote' => 'Placeholder quote used only to check the card layout at different lengths of text.', 'name' => 'Test Name', 'detail' => 'Placeholder', 'rating' => 5],
            ['quote' => 'Short placeholder.', 'name' => 'Test Name', 'detail' => 'Placeholder', 'rating' => 4],
            ['quote' => 'A longer placeholder quote that runs over several lines so the alignment of the footer row can be checked across the cards in a row.', 'name' => 'Test Name', 'rating' => 5],
        ]], 'nvtest', 9, false, false, [], collect(), collect());
    @endphp
    @include('themes._shared.sections.testimonials', ['section' => $nvT])
@endif
<section class="sec nv-dest-sec {{ $section->visibilityClass() }}" id="{{ $section->domId }}">
    <div class="container">
        @include($site->view('partials.section-head'), ['section' => $section, 'modifier' => 'split'])

        @if ($count === 1)
            @php
                $destination = $destinations->first();
                $image = $destination->heroMedia ?? $destination->image();
                $trips = $site->catalog->forDestination($destination->id, 200);
                $minDays = $trips->min(fn ($p) => $p->days());
                $maxDays = $trips->max(fn ($p) => $p->days());
                $packagesUrl = $site->url->packages(['destination' => $destination->slug]);
            @endphp
            <article class="nv-spot" data-reveal-group>
                <div class="nv-spot__media media @unless ($image) media--placeholder @endunless" data-reveal-item>
                    @if ($image)
                        <x-site.image :media="$image" :alt="$image->alt_text ?: $destination->name" sizes="(min-width: 960px) 60vw, 100vw" :width="1600" />
                    @endif
                    @if ($destination->country && $destination->country->name !== $destination->name)
                        <p class="nv-glass-chip nv-spot__chip">{{ icon('map-pin') }} {{ $destination->country->name }}</p>
                    @endif
                </div>
                <div class="nv-spot__body">
                    <p class="nv-spot__count" data-reveal-item>
                        {{ $destination->site_package_count }} {{ Str::plural('package', $destination->site_package_count) }}
                    </p>
                    <h3 class="nv-spot__name" data-reveal-item>{{ $destination->name }}</h3>
                    @if ($destination->tagline)
                        <p class="nv-spot__tagline" data-reveal-item>{{ $destination->tagline }}</p>
                    @endif
                    @if ($destination->summary)
                        <p class="nv-spot__summary" data-reveal-item>{{ $destination->summary }}</p>
                    @endif
                    @if ($destination->best_time || $minDays)
                        <dl class="nv-spot__facts" data-reveal-item>
                            @if ($destination->best_time)
                                <div>
                                    <dt>{{ icon('sun') }} Best time to go</dt>
                                    <dd>{{ $destination->best_time }}</dd>
                                </div>
                            @endif
                            @if ($minDays)
                                <div>
                                    <dt>{{ icon('calendar-days') }} Trip length</dt>
                                    <dd>{{ $minDays === $maxDays ? $minDays.' '.Str::plural('day', $minDays) : $minDays.' – '.$maxDays.' days' }}</dd>
                                </div>
                            @endif
                        </dl>
                    @endif
                    <div class="nv-spot__actions" data-reveal-item>
                        <a class="btn" href="{{ $packagesUrl }}">
                            {{ $destination->site_package_count > 1 ? 'See all '.$destination->site_package_count.' packages' : 'See the package' }}
                            {{ icon('arrow-right', 'icon--arrow') }}
                        </a>
                    </div>
                </div>
            </article>
        @else
            <div class="nv-dest" data-count="{{ min($count, 5) }}" data-reveal-group>
                @foreach ($destinations as $destination)
                    <article class="dest-card nv-dest-card" data-reveal-item>
                        <div class="dest-card__media">
                            @if ($destination->image())
                                <x-site.image :media="$destination->image()" :alt="$destination->image()->alt_text ?: $destination->name" sizes="(min-width: 1000px) 50vw, (min-width: 640px) 50vw, 100vw" />
                            @endif
                        </div>
                        <p class="nv-glass-chip nv-dest-card__count">
                            {{ $destination->site_package_count }} {{ Str::plural('package', $destination->site_package_count) }}
                        </p>
                        <span class="nv-dest-card__go" aria-hidden="true">{{ icon('arrow-up-right') }}</span>
                        <div class="dest-card__body">
                            @if ($destination->country && $destination->country->name !== $destination->name)
                                <p class="dest-card__meta">{{ $destination->country->name }}</p>
                            @endif
                            <h3 class="dest-card__name">
                                <a class="dest-card__link" href="{{ $site->url->packages(['destination' => $destination->slug]) }}">{{ $destination->name }}</a>
                            </h3>
                            @if ($destination->tagline)
                                <p class="nv-dest-card__tagline">{{ $destination->tagline }}</p>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>
