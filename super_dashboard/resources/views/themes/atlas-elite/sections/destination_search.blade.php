{{-- Atlas Elite search console: a labelled strip whose cells line up like a booking tool. Plain GET form. --}}
@php
    $cols = 1 + ($section->bool('show_duration') ? 1 : 0) + ($section->bool('show_budget') ? 1 : 0);
    $hasIntro = $section->has('heading') || $section->has('subheading');
@endphp
<section class="sec search-sec ae-search {{ $section->visibilityClass() }}" id="{{ $section->domId }}">
    <div class="container">
        <div class="ae-search__grid @unless ($hasIntro) ae-search__grid--bare @endunless">
            @if ($hasIntro)
                <div class="ae-search__intro" data-reveal="fade">
                    @if ($section->has('heading'))
                        <h2 class="ae-search__title">{{ $section->text('heading') }}</h2>
                    @endif
                    @if ($section->has('subheading'))
                        <p class="ae-search__sub">{{ $section->text('subheading') }}</p>
                    @endif
                </div>
            @endif

            <form class="search-bar" method="GET" action="{{ $site->url->packages() }}" role="search" aria-label="Search packages" style="--search-cols: {{ $cols }}" data-reveal="fade">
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
    </div>
</section>
