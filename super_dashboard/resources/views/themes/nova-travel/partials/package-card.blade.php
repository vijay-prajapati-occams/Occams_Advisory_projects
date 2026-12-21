{{-- @include($site->view('partials.package-card'), ['package' => $package])  –  $package is App\Site\ResolvedPackage
     Nova Travel: inset rounded photo, duration chip on the image, price + arrow in the footer. Inside a
     .pkg-grid--list container the same card lays out as a horizontal result row (container query) and shows highlights. --}}
<article class="pkg-card" data-reveal-item>
    <div class="pkg-card__media media @unless ($package->cover()) media--placeholder @endunless">
        <x-site.image :media="$package->cover()" :alt="$package->title()" sizes="(min-width: 1100px) 380px, (min-width: 700px) 50vw, 100vw" />
        <span class="nv-glass-chip pkg-card__dur">{{ icon('clock') }} {{ $package->durationLabel() }}</span>
    </div>

    @if ($package->promoLabel() || $package->isFeatured())
        <div class="pkg-card__badges">
            @if ($package->promoLabel())
                <span class="badge badge--accent">{{ icon('tag') }} {{ $package->promoLabel() }}</span>
            @elseif ($package->isFeatured())
                <span class="badge">{{ icon('star') }} Featured</span>
            @endif
        </div>
    @endif

    <div class="pkg-card__body">
        @if ($package->destination() || $package->category())
            <p class="pkg-card__meta">
                @if ($package->destination())
                    <span>{{ icon('map-pin') }} {{ $package->destination()->name }}</span>
                @endif
                @if ($package->category())
                    <span class="pkg-card__style">{{ $package->category()->name }}</span>
                @endif
            </p>
        @endif

        <h3 class="pkg-card__title"><a href="{{ $package->url() }}">{{ $package->title() }}</a></h3>

        @if ($package->shortDescription())
            <p class="pkg-card__desc">{{ $package->shortDescription() }}</p>
        @endif

        @if ($package->highlights())
            <ul class="pkg-card__points">
                @foreach (array_slice($package->highlights(), 0, 3) as $highlight)
                    <li>{{ icon('check') }} <span>{{ $highlight }}</span></li>
                @endforeach
            </ul>
        @endif

        <div class="pkg-card__foot">
            @include($site->view('partials.price'), ['package' => $package])
            <span class="pkg-card__cta" aria-hidden="true"><span>View details</span> {{ icon('arrow-right') }}</span>
        </div>
    </div>
</article>
