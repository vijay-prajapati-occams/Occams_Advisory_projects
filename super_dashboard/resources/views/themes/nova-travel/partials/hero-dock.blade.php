{{-- Nova Travel hero extras: a floating "trip idea" card (real catalogue data) inside the stage.
     Params: $pick (?ResolvedPackage) --}}
@if ($pick)
    <aside class="nv-hero__pick" aria-label="{{ $pick->isFeatured() ? 'Featured trip' : 'Trip idea' }}" data-reveal="left" data-reveal-delay="0.55">
        <a class="nv-pick" href="{{ $pick->url() }}">
            <span class="nv-pick__media media @unless ($pick->cover()) media--placeholder @endunless">
                <x-site.image :media="$pick->cover()" :alt="''" sizes="88px" :width="480" />
            </span>
            <span class="nv-pick__body">
                <span class="nv-pick__label">{{ $pick->isFeatured() ? 'Featured trip' : 'Trip idea' }}</span>
                <span class="nv-pick__title">{{ $pick->title() }}</span>
                <span class="nv-pick__meta">
                    {{ $pick->durationLabel() }}@if ($pick->destination()) <span aria-hidden="true">·</span> {{ $pick->destination()->name }}@endif
                </span>
            </span>
            <span class="nv-pick__go" aria-hidden="true">{{ icon('arrow-up-right') }}</span>
        </a>
    </aside>
@endif
