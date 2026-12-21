{{--
    Explore Wild package card: a photo-mounted editorial card with a die-cut "days" sticker.
    @include($site->view('partials.package-card'), ['package' => $package])  –  $package is App\Site\ResolvedPackage
    The card is a size container: wide slots (see .xw-pkg-grid) flip it to a horizontal feature layout.
--}}
<article class="pkg-card xw-card" data-reveal-item data-xw-cursor="View trip">
    <div class="xw-card__in">
        <div class="pkg-card__media media @unless ($package->cover()) media--placeholder @endunless">
            <x-site.image :media="$package->cover()" :alt="$package->title()" sizes="(min-width: 1100px) 640px, (min-width: 700px) 50vw, 100vw" />

            <div class="pkg-card__badges">
                @if ($package->destination())
                    <span class="badge xw-badge--place">{{ icon('map-pin') }} {{ $package->destination()->name }}</span>
                @endif
                @if ($package->promoLabel())
                    <span class="badge badge--accent">{{ $package->promoLabel() }}</span>
                @elseif ($package->isFeatured())
                    <span class="badge xw-badge--featured">{{ icon('star') }} Featured</span>
                @endif
            </div>

            @if ($package->days() > 0)
                <span class="xw-sticker" aria-hidden="true"><b>{{ $package->days() }}</b>{{ Str::plural('day', $package->days()) }}</span>
            @endif
        </div>

        <div class="pkg-card__body">
            <div class="pkg-card__meta">
                @if ($package->category())
                    <span>{{ $package->category()->name }}</span>
                @endif
                <span>{{ $package->durationLabel() }}</span>
            </div>

            <h3 class="pkg-card__title"><a href="{{ $package->url() }}">{{ $package->title() }}</a></h3>

            @if ($package->shortDescription())
                <p class="pkg-card__desc">{{ $package->shortDescription() }}</p>
            @endif

            <div class="pkg-card__foot">
                @include($site->view('partials.price'), ['package' => $package])
                <span class="pkg-card__cta" aria-hidden="true"><span>View trip</span> {{ icon('arrow-up-right') }}</span>
            </div>
        </div>
    </div>
</article>
