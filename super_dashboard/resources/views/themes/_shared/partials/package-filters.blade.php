{{-- Listing filters. A plain GET form: fully functional without JavaScript. --}}
<form class="filters" method="GET" action="{{ $site->url->packages() }}#results" aria-label="Filter packages">
    <div class="filters__title">
        <span>Filter</span>
        @if ($hasFilters)
            <a class="filters__reset" href="{{ $site->url->packages() }}#results">Clear all</a>
        @endif
    </div>

    <input type="hidden" name="sort" value="{{ $filters['sort'] }}">

    <div class="filters__group">
        <label class="field__label" for="filter-q">Search</label>
        <input class="input" type="search" id="filter-q" name="q" value="{{ $filters['q'] }}" maxlength="80" placeholder="Beach, honeymoon, city…">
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

    @if ($filterOptions['categories']->count() > 1)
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

    <div class="filters__group">
        <label class="field__label" for="filter-duration">Duration</label>
        <select class="select" id="filter-duration" name="duration">
            <option value="">Any length</option>
            @foreach ($filterOptions['durations'] as $value => $label)
                <option value="{{ $value }}" @selected($filters['duration'] === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <fieldset class="filters__group" style="border:0;margin:0;padding:0">
        <legend class="field__label" style="padding:0;margin-bottom:.6rem">Price ({{ $site->currency() }})</legend>
        <div class="filters__price">
            <div>
                <label class="sr-only" for="filter-price-min">Minimum price</label>
                <input class="input" type="number" id="filter-price-min" name="price_min" value="{{ $filters['price_min'] }}" min="0" step="50" inputmode="numeric" placeholder="Min {{ $filterOptions['price']['min'] ?: '' }}">
            </div>
            <div>
                <label class="sr-only" for="filter-price-max">Maximum price</label>
                <input class="input" type="number" id="filter-price-max" name="price_max" value="{{ $filters['price_max'] }}" min="0" step="50" inputmode="numeric" placeholder="Max {{ $filterOptions['price']['max'] ?: '' }}">
            </div>
        </div>
    </fieldset>

    <button class="btn btn--block" type="submit">{{ icon('search') }} Show packages</button>
</form>
