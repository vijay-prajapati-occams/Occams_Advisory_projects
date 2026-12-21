@php
    $cols = 1 + ($section->bool('show_duration') ? 1 : 0) + ($section->bool('show_budget') ? 1 : 0);
@endphp
<section class="sec sec--tight search-sec {{ $section->visibilityClass() }}" id="{{ $section->domId }}">
    <div class="container">
        @if ($section->has('heading') || $section->has('subheading'))
            <div class="sec-head sec-head--center" style="margin-bottom:2rem">
                @if ($section->has('heading'))
                    <h2 class="sec-title" data-split style="font-size:var(--fs-h3)">{{ $section->text('heading') }}</h2>
                @endif
                @if ($section->has('subheading'))
                    <p class="sec-sub" data-reveal>{{ $section->text('subheading') }}</p>
                @endif
            </div>
        @endif

        <form class="search-bar" method="GET" action="{{ $site->url->packages() }}" role="search" aria-label="Search packages" style="--search-cols: {{ $cols }}" data-reveal>
            <div class="field">
                <label class="field__label" for="{{ $section->domId }}-destination">Destination</label>
                <select class="select" id="{{ $section->domId }}-destination" name="destination">
                    <option value="">All destinations</option>
                    @foreach ($section->destinations as $destination)
                        <option value="{{ $destination->slug }}">{{ $destination->name }}</option>
                    @endforeach
                </select>
            </div>
            @if ($section->bool('show_duration'))
                <div class="field">
                    <label class="field__label" for="{{ $section->domId }}-duration">Duration</label>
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
                    <label class="field__label" for="{{ $section->domId }}-budget">Max budget ({{ $site->currency() }})</label>
                    <input class="input" type="number" id="{{ $section->domId }}-budget" name="price_max" min="0" step="50" inputmode="numeric" placeholder="No limit">
                </div>
            @endif
            <button class="btn btn--lg" type="submit">{{ icon('search') }} Search</button>
        </form>
    </div>
</section>
