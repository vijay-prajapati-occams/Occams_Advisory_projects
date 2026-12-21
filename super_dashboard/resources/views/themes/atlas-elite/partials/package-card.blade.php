{{--
    Atlas Elite package card: a spec sheet. Duration, destination and travel style sit in an aligned
    definition list and the price is labelled exactly as the catalogue provides it.
    The same markup becomes a table-like row inside `.ae-pkg-list` on the listing page.
    @include($site->view('partials.package-card'), ['package' => $package])  –  $package is App\Site\ResolvedPackage
--}}
<article class="pkg-card ae-pkg" data-reveal-item>
    <div class="pkg-card__media media @unless ($package->cover()) media--placeholder @endunless">
        <x-site.image :media="$package->cover()" :alt="$package->title()" sizes="(min-width: 1100px) 400px, (min-width: 700px) 50vw, 100vw" />
        @if ($package->promoLabel() || $package->isFeatured())
            <div class="pkg-card__badges">
                @if ($package->promoLabel())
                    <span class="badge badge--accent">{{ $package->promoLabel() }}</span>
                @elseif ($package->isFeatured())
                    <span class="badge">Featured</span>
                @endif
            </div>
        @endif
    </div>

    <div class="pkg-card__body">
        @if ($package->destination() || $package->category())
            <p class="ae-pkg__kicker">{{ collect([$package->destination()?->name, $package->category()?->name])->filter()->implode(' · ') }}</p>
        @endif
        <h3 class="pkg-card__title"><a href="{{ $package->url() }}">{{ $package->title() }}</a></h3>
        @if ($package->shortDescription())
            <p class="pkg-card__desc">{{ $package->shortDescription() }}</p>
        @endif
    </div>

    <dl class="ae-pkg__specs">
        <div>
            <dt>Duration</dt>
            <dd>{{ $package->durationLabel() }}</dd>
        </div>
        <div>
            <dt>Destination</dt>
            <dd>{{ $package->destination()?->name ?? '—' }}</dd>
        </div>
        <div>
            <dt>Travel style</dt>
            <dd>{{ $package->category()?->name ?? '—' }}</dd>
        </div>
    </dl>

    <div class="pkg-card__foot">
        @include($site->view('partials.price'), ['package' => $package])
        <span class="pkg-card__cta" aria-hidden="true"><span>View details</span> {{ icon('arrow-right') }}</span>
    </div>
</article>
