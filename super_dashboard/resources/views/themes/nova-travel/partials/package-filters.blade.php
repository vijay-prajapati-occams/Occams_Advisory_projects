{{-- Nova Travel listing filters. A plain GET form: fully functional without JavaScript (the theme script only
     adds "apply on change" for the pill groups and selects). Field names match the shared filters. --}}
@php
    $activeCount = collect($filters)->except('sort')->filter()->count();
    $pillStyles = $filterOptions['categories']->count() > 1 && $filterOptions['categories']->count() <= 8;
@endphp
<div class="nv-filters">
    {{-- Phones / tablets: the panel is collapsed behind this switch (pure CSS, no script needed). --}}
    <input class="nv-filters__switch sr-only" type="checkbox" id="filters-switch">
    <label class="nv-filters__toggle" for="filters-switch">
        <span>{{ icon('sliders-horizontal') }} Filters @if ($activeCount)<span class="nv-filters__count">{{ $activeCount }}<span class="sr-only"> active</span></span>@endif</span>
        {{ icon('chevron-down', 'nv-filters__chevron') }}
    </label>

    <form class="filters" method="GET" action="{{ $site->url->packages() }}#results" aria-label="Filter packages" data-nv-filters>
        <div class="filters__title">
            <span>{{ icon('sliders-horizontal') }} Filters</span>
            @if ($hasFilters)
                <a class="filters__reset" href="{{ $site->url->packages() }}#results">Clear all</a>
            @endif
        </div>

        <input type="hidden" name="sort" value="{{ $filters['sort'] }}">

        <div class="filters__group">
            <label class="field__label" for="filter-q">Search</label>
            <div class="nv-input-icon">
                {{ icon('search') }}
                <input class="input" type="search" id="filter-q" name="q" value="{{ $filters['q'] }}" maxlength="80" placeholder="Beach, honeymoon, city…">
            </div>
        </div>

        @if ($filterOptions['destinations']->count() > 1)
            <div class="filters__group">
                <label class="field__label" for="filter-destination">Destination</label>
                <select class="select" id="filter-destination" name="destination">
                    <option value="">All destinations</option>
                    @foreach ($filterOptions['destinations'] as $destination)
                        <option value="{{ $destination->slug }}" @selected($filters['destination'] === $destination->slug)>{{ $destination->name }}</option>
                    @endforeach
                </select>
            </div>
        @endif

        @if ($pillStyles)
            <fieldset class="filters__group nv-pills">
                <legend class="field__label">Travel style</legend>
                <div class="nv-pills__list">
                    <label class="nv-pill">
                        <input class="sr-only" type="radio" name="category" value="" @checked(! $filters['category'])>
                        <span>Any style</span>
                    </label>
                    @foreach ($filterOptions['categories'] as $category)
                        <label class="nv-pill">
                            <input class="sr-only" type="radio" name="category" value="{{ $category->slug }}" @checked($filters['category'] === $category->slug)>
                            <span>{{ $category->name }}</span>
                        </label>
                    @endforeach
                </div>
            </fieldset>
        @elseif ($filterOptions['categories']->count() > 1)
            <div class="filters__group">
                <label class="field__label" for="filter-category">Travel style</label>
                <select class="select" id="filter-category" name="category">
                    <option value="">Any style</option>
                    @foreach ($filterOptions['categories'] as $category)
                        <option value="{{ $category->slug }}" @selected($filters['category'] === $category->slug)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
        @endif

        <fieldset class="filters__group nv-pills">
            <legend class="field__label">Duration</legend>
            <div class="nv-pills__list">
                <label class="nv-pill">
                    <input class="sr-only" type="radio" name="duration" value="" @checked(! $filters['duration'])>
                    <span>Any length</span>
                </label>
                @foreach ($filterOptions['durations'] as $value => $label)
                    <label class="nv-pill">
                        <input class="sr-only" type="radio" name="duration" value="{{ $value }}" @checked($filters['duration'] === $value)>
                        <span>{{ $label }}</span>
                    </label>
                @endforeach
            </div>
        </fieldset>

        <fieldset class="filters__group nv-price">
            <legend class="field__label">Price ({{ $site->currency() }})</legend>
            <div class="filters__price">
                <div>
                    <label class="nv-price__label" for="filter-price-min">Min</label>
                    <input class="input" type="number" id="filter-price-min" name="price_min" value="{{ $filters['price_min'] }}" min="0" step="50" inputmode="numeric" placeholder="{{ $filterOptions['price']['min'] ?: 'Any' }}">
                </div>
                <span class="nv-price__dash" aria-hidden="true"></span>
                <div>
                    <label class="nv-price__label" for="filter-price-max">Max</label>
                    <input class="input" type="number" id="filter-price-max" name="price_max" value="{{ $filters['price_max'] }}" min="0" step="50" inputmode="numeric" placeholder="{{ $filterOptions['price']['max'] ?: 'Any' }}">
                </div>
            </div>
        </fieldset>

        <button class="btn btn--block" type="submit">{{ icon('search') }} Show packages</button>
    </form>
</div>
