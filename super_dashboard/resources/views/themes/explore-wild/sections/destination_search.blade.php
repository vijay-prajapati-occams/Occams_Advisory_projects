{{-- Explore Wild trip planner: one chunky card that rides over the bottom edge of the hero. Plain GET form. --}}
@php
    $cols = 1 + ($section->bool('show_duration') ? 1 : 0) + ($section->bool('show_budget') ? 1 : 0);
@endphp
<section class="sec sec--tight search-sec {{ $section->visibilityClass() }}" id="{{ $section->domId }}">
    <div class="container">
        <div class="xw-search" data-reveal>
            @if ($section->has('heading') || $section->has('subheading'))
                <div class="xw-search__head">
                    @if ($section->has('heading'))
                        @if ($section->index === 0)
                            <h1 class="xw-search__title">{{ $section->text('heading') }}</h1>
                        @else
                            <h2 class="xw-search__title">{{ $section->text('heading') }}</h2>
                        @endif
                    @endif
                    @if ($section->has('subheading'))
                        <p class="xw-search__sub">{{ $section->text('subheading') }}</p>
                    @endif
                </div>
            @endif

            <form class="search-bar" method="GET" action="{{ $site->url->packages() }}" role="search" aria-label="Search packages" style="--search-cols: {{ $cols }}">
                <div class="field">
                    <label class="field__label" for="{{ $section->domId }}-destination">{{ icon('map-pin') }} Destination</label>
                    <select class="select" id="{{ $section->domId }}-destination" name="destination">
                        <option value="">All destinations</option>
                        @foreach ($section->destinations as $destination)
                            <option value="{{ $destination->slug }}">{{ $destination->name }}</option>
                        @endforeach
                    </select>
                </div>
                @if ($section->bool('show_duration'))
                    <div class="field">
                        <label class="field__label" for="{{ $section->domId }}-duration">{{ icon('clock') }} Duration</label>
                        <select class="select" id="{{ $section->domId }}-duration" name="duration">
                            <option value="">Any length</option>
                            @foreach (\App\Site\TenantCatalog::DURATIONS as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
                @if ($section->bool('show_budget'))
                    <div class="field">
                        <label class="field__label" for="{{ $section->domId }}-budget">{{ icon('wallet') }} Max budget ({{ $site->currency() }})</label>
                        <input class="input" type="number" id="{{ $section->domId }}-budget" name="price_max" min="0" step="50" inputmode="numeric" placeholder="No limit">
                    </div>
                @endif
                <button class="btn btn--lg" type="submit">{{ icon('search') }} Search</button>
            </form>
        </div>
    </div>
</section>
