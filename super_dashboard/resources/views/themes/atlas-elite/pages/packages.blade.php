{{-- Atlas Elite package listing: a horizontal filter console above table-like rows (cards on small screens). --}}
@extends('site.layout')

@section('body-class', 'page page--packages')

@section('content')
    @forelse ($sections as $section)
        @include($site->view('sections.'.$section->type), ['section' => $section])
    @empty
        <section class="banner ae-banner" data-height="short" data-noimage>
            <div class="container ae-banner__grid">
                <div class="banner__content">
                    <p class="hero__eyebrow">Travel packages</p>
                    <h1 class="banner__title">{{ $page?->title ?? 'Travel packages' }}</h1>
                </div>
            </div>
        </section>
    @endforelse

    <section class="sec sec--tight ae-listing" id="results" aria-label="Packages">
        <div class="container">
            @include($site->view('partials.package-filters'))

            <div class="results-bar">
                <p class="results-bar__count" role="status">
                    @if ($packages->total() > 0)
                        <strong>{{ $packages->total() }}</strong> {{ Str::plural('package', $packages->total()) }} found
                        @if ($packages->hasPages())
                            <span class="results-bar__range">· showing {{ $packages->firstItem() }}–{{ $packages->lastItem() }}</span>
                        @endif
                    @else
                        <strong>0</strong> packages found
                    @endif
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
                <div class="ae-active">
                    <p class="ae-active__label" id="active-filters-label">Active filters</p>
                    <ul class="chips" aria-labelledby="active-filters-label">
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
                    </ul>
                    <a class="filters__reset" href="{{ $site->url->packages() }}#results">Clear all</a>
                </div>
            @endif

            @if ($packages->isEmpty())
                <div class="empty">
                    <h2 class="empty__title">No packages match these filters</h2>
                    <p class="empty__text">Try widening your search — or tell us what you are looking for and we will put an itinerary together for you.</p>
                    <div class="hero__actions" style="justify-content:center">
                        <a class="btn btn--ghost" href="{{ $site->url->packages() }}">Clear filters</a>
                        <a class="btn" href="{{ site_url('/contact') }}" data-modal-open="quote">Ask for a custom trip</a>
                    </div>
                </div>
            @else
                {{-- Column labels for the desktop rows; each card still carries its own labelled <dl> for assistive technology. --}}
                <div class="ae-list-head" aria-hidden="true">
                    <span>Package</span>
                    <span>Duration</span>
                    <span>Destination</span>
                    <span>Travel style</span>
                    <span>Price</span>
                </div>
                <div class="pkg-grid ae-pkg-list" data-reveal-group>
                    @foreach ($packages as $package)
                        @include($site->view('partials.package-card'), ['package' => $package])
                    @endforeach
                </div>

                @include($site->view('partials.pagination'), ['paginator' => $packages])
            @endif
        </div>
    </section>
@endsection
