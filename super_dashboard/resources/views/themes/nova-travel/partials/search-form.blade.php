{{--
    Nova Travel package search — the centrepiece of the hero (or a standalone band).
    Params: $search (RenderableSection of type destination_search), $searchVariant ('hero' | 'band').
    A plain GET form to the packages listing: works without JavaScript.
--}}
@php
    $searchVariant = $searchVariant ?? 'band';
    $searchId = $search->domId;
    $showDuration = $search->bool('show_duration');
    $showBudget = $search->bool('show_budget');
    $searchCols = 1 + ($showDuration ? 1 : 0) + ($showBudget ? 1 : 0);
    $searchStyles = $site->catalog->categories()->take(5);
@endphp
<div class="nv-search nv-search--{{ $searchVariant }}">
    @if ($searchVariant === 'hero' && $search->has('heading'))
        <h2 class="nv-search__tab" id="{{ $searchId }}-title">{{ icon('search') }} <span>{{ $search->text('heading') }}</span></h2>
    @endif

    <form class="nv-search__bar" method="GET" action="{{ $site->url->packages() }}" role="search"
          @if ($searchVariant === 'hero' && $search->has('heading')) aria-labelledby="{{ $searchId }}-title" @else aria-label="Search packages" @endif
          style="--search-cols: {{ $searchCols }}" data-nv-search>
        <div class="nv-search__field">
            <span class="nv-search__icon">{{ icon('map-pin') }}</span>
            <label class="nv-search__label" for="{{ $searchId }}-destination">Destination</label>
            <select class="select nv-search__control" id="{{ $searchId }}-destination" name="destination">
                <option value="">All destinations</option>
                @foreach ($search->destinations as $destination)
                    <option value="{{ $destination->slug }}">{{ $destination->name }}</option>
                @endforeach
            </select>
        </div>
        @if ($showDuration)
            <div class="nv-search__field">
                <span class="nv-search__icon">{{ icon('calendar-days') }}</span>
                <label class="nv-search__label" for="{{ $searchId }}-duration">Duration</label>
                <select class="select nv-search__control" id="{{ $searchId }}-duration" name="duration">
                    <option value="">Any length</option>
                    @foreach (\App\Site\TenantCatalog::DURATIONS as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        @endif
        @if ($showBudget)
            <div class="nv-search__field">
                <span class="nv-search__icon">{{ icon('wallet') }}</span>
                <label class="nv-search__label" for="{{ $searchId }}-budget">Max budget ({{ $site->currency() }})</label>
                <input class="input nv-search__control" type="number" id="{{ $searchId }}-budget" name="price_max" min="0" step="50" inputmode="numeric" placeholder="No limit">
            </div>
        @endif
        <button class="btn btn--lg nv-search__submit" type="submit">{{ icon('search') }} <span>Search</span></button>
    </form>

    @if (($searchVariant === 'hero' && $search->has('subheading')) || $searchStyles->count() > 1)
        <div class="nv-search__aux">
            @if ($searchVariant === 'hero' && $search->has('subheading'))
                <p class="nv-search__hint">{{ $search->text('subheading') }}</p>
            @endif
            @if ($searchStyles->count() > 1)
                <div class="nv-search__quick">
                    <span class="nv-search__quick-label" id="{{ $searchId }}-styles">Browse by style</span>
                    <ul class="nv-chips" aria-labelledby="{{ $searchId }}-styles">
                        @foreach ($searchStyles as $style)
                            <li><a class="nv-chip" href="{{ $site->url->packages(['category' => $style->slug]) }}">{{ $style->name }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    @endif
</div>
