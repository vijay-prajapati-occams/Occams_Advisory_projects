{{-- @include($site->view('partials.package-card'), ['package' => $package])  –  $package is App\Site\ResolvedPackage --}}
<article class="pkg-card" data-reveal-item>
    <div class="pkg-card__media media @unless ($package->cover()) media--placeholder @endunless">
        <x-site.image :media="$package->cover()" :alt="$package->title()" sizes="(min-width: 1100px) 380px, (min-width: 700px) 50vw, 100vw" />
    </div>

    @if ($package->promoLabel() || $package->isFeatured())
        <div class="pkg-card__badges">
            @if ($package->promoLabel())
                <span class="badge badge--accent">{{ $package->promoLabel() }}</span>
            @elseif ($package->isFeatured())
                <span class="badge">Featured</span>
            @endif
        </div>
    @endif

    <div class="pkg-card__body">
        <div class="pkg-card__meta">
            @if ($package->destination())
                <span>{{ icon('map-pin') }} {{ $package->destination()->name }}</span>
            @endif
            <span>{{ icon('clock') }} {{ $package->durationLabel() }}</span>
        </div>

        <h3 class="pkg-card__title"><a href="{{ $package->url() }}">{{ $package->title() }}</a></h3>

        @if ($package->shortDescription())
            <p class="pkg-card__desc">{{ $package->shortDescription() }}</p>
        @endif

        <div class="pkg-card__foot">
            @include($site->view('partials.price'), ['package' => $package])
            <span class="pkg-card__cta" aria-hidden="true">View details {{ icon('arrow-right') }}</span>
        </div>
    </div>
</article>
