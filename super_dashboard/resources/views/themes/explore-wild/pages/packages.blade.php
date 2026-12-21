{{-- Explore Wild package listing: destination tabs, a horizontal filter toolbar and a wide editorial grid. --}}
@extends('site.layout')

@section('body-class', 'page page--packages')

@section('content')
    @forelse ($sections as $section)
        @include($site->view('sections.'.$section->type), ['section' => $section])
    @empty
        <section class="banner" data-height="short">
            <div class="banner__media hero__media media--placeholder"></div>
            <div class="container banner__content">
                <p class="hero__eyebrow">Travel packages</p>
                <h1 class="banner__title">{{ $page?->title ?? 'Travel packages' }}</h1>
            </div>
        </section>
    @endforelse

    <section class="sec sec--tight xw-listing" id="results" aria-label="Packages">
        <div class="container">
            @if ($filterOptions['destinations']->count() > 1)
                @php($baseQuery = collect($filters)->except('destination')->filter(fn ($v) => filled($v))->all())
                <nav class="xw-tabs" aria-label="Browse by destination">
                    <ul>
                        <li>
                            <a class="xw-tab @if (! $filters['destination']) is-active @endif" href="{{ $site->url->packages($baseQuery) }}#results"
                               @if (! $filters['destination']) aria-current="true" @endif>Everywhere</a>
                        </li>
                        @foreach ($filterOptions['destinations'] as $destination)
                            <li>
                                <a class="xw-tab @if ($filters['destination'] === $destination->slug) is-active @endif"
                                   href="{{ $site->url->packages([...$baseQuery, 'destination' => $destination->slug]) }}#results"
                                   @if ($filters['destination'] === $destination->slug) aria-current="true" @endif>
                                    {{ $destination->name }}
                                    @if ($destination->site_package_count !== null)
                                        <small>{{ $destination->site_package_count }}<span class="sr-only"> {{ Str::plural('package', $destination->site_package_count) }}</span></small>
                                    @endif
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </nav>
            @endif

            @include($site->view('partials.package-filters'))

            <div class="results-bar">
                <p class="results-bar__count" role="status">
                    <strong>{{ $packages->total() }}</strong> {{ Str::plural('package', $packages->total()) }} found
                </p>
                <form class="results-bar__sort" method="GET" action="{{ $site->url->packages() }}" data-auto-submit>
                    @foreach (collect($filters)->except('sort')->filter() as $key => $value)
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endforeach
                    <label for="sort">Sort by</label>
                    <select class="select" id="sort" name="sort">
                        @foreach ($filterOptions['sorts'] as $value => $label)
                            <option value="{{ $value }}" @selected($filters['sort'] === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <noscript><button class="btn btn--sm" type="submit">Apply</button></noscript>
                </form>
            </div>

            @if ($hasFilters)
                <ul class="chips" aria-label="Active filters">
                    @foreach (collect($filters)->except('sort')->filter() as $key => $value)
                        <li>
                            <a class="chip" href="{{ $site->url->packages(collect($filters)->except($key)->all()) }}#results">
                                {{ match ($key) {
                                    'q' => '“'.$value.'”',
                                    'destination' => $filterOptions['destinations']->firstWhere('slug', $value)?->name ?? $value,
                                    'category' => $filterOptions['categories']->firstWhere('slug', $value)?->name ?? $value,
                                    'duration' => $filterOptions['durations'][$value] ?? $value,
                                    'price_min' => 'From '.\App\Support\Money::format($value, $site->currency()),
                                    'price_max' => 'Up to '.\App\Support\Money::format($value, $site->currency()),
                                    default => $value,
                                } }}
                                {{ icon('x') }}<span class="sr-only">Remove filter</span>
                            </a>
                        </li>
                    @endforeach
                    <li><a class="chip chip--reset" href="{{ $site->url->packages() }}#results">Clear all</a></li>
                </ul>
            @endif

            @if ($packages->isEmpty())
                <div class="empty">
                    <span class="xw-empty__icon" aria-hidden="true">{{ icon('compass') }}</span>
                    <h2 class="empty__title">No packages match these filters</h2>
                    <p class="empty__text">Try widening your search — or tell us what you are looking for and we will put an itinerary together for you.</p>
                    <div class="hero__actions" style="justify-content:center">
                        <a class="btn btn--ghost" href="{{ $site->url->packages() }}">Clear filters</a>
                        <a class="btn" href="{{ site_url('/contact') }}" data-modal-open="quote">Ask for a custom trip</a>
                    </div>
                </div>
            @else
                <div class="pkg-grid xw-listing__grid" data-reveal-group>
                    @foreach ($packages as $package)
                        @include($site->view('partials.package-card'), ['package' => $package])
                    @endforeach
                </div>

                @include($site->view('partials.pagination'), ['paginator' => $packages])
            @endif
        </div>
    </section>
@endsection
