{{--
    Explore Wild listing filters: a horizontal toolbar on desktop, a collapsible panel on phones.
    Still a plain GET form (works without JavaScript: the panel is rendered open and the inline
    snippet only collapses it on small screens).
--}}
<details class="xw-filters" id="package-filters" open>
    <summary class="xw-filters__toggle">
        <span>{{ icon('sliders-horizontal') }} Filter packages</span>
        {{ icon('chevron-down', 'xw-filters__chevron') }}
    </summary>

    <form class="filters" method="GET" action="{{ $site->url->packages() }}#results" aria-label="Filter packages">
        <input type="hidden" name="sort" value="{{ $filters['sort'] }}">

        <div class="filters__group filters__group--wide">
            <label class="field__label" for="filter-q">Search</label>
            <input class="input" type="search" id="filter-q" name="q" value="{{ $filters['q'] }}" maxlength="80" placeholder="Trek, island, rainforest…">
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

        <fieldset class="filters__group filters__group--price">
            <legend class="field__label">Price ({{ $site->currency() }})</legend>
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

        <div class="filters__actions">
            <button class="btn" type="submit">{{ icon('search') }} Show packages</button>
            @if ($hasFilters)
                <a class="filters__reset" href="{{ $site->url->packages() }}#results">Clear all</a>
            @endif
        </div>
    </form>
</details>
<script>
    (function () {
        var panel = document.getElementById('package-filters');
        if (panel && window.matchMedia('(max-width: 1039px)').matches) panel.removeAttribute('open');
    })();
</script>
