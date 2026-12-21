{{-- Starting price for a ResolvedPackage. Seeded demo prices are always labelled as samples. --}}
<div class="price">
    @if ($package->priceFormatted())
        <span class="price__label">From</span>
        <span class="price__amount">{{ $package->priceFormatted() }}</span>
        <span class="price__unit">{{ $package->pricingLabel() }}</span>
        @if ($package->isSamplePrice() && ($site->settings?->show_sample_price_label ?? true))
            <span class="price__sample">Sample price</span>
        @endif
    @else
        <span class="price__label">Price</span>
        <span class="price__amount" style="font-size:1.15rem">On request</span>
    @endif
</div>
