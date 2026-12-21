{{-- Opens without JavaScript through the :target selector; the site script upgrades it with a GSAP timeline and focus trap. --}}
<div class="mobile-nav" id="mobile-nav" data-nav-panel aria-label="Menu">
    <div class="mobile-nav__top">
        <a class="brand" href="{{ $site->url->home() }}">
            @if ($logo = $site->logoLight())
                <img src="{{ $logo->url() }}" alt="{{ $site->name() }}">
            @else
                <span>{{ $site->name() }}</span>
            @endif
        </a>
        <a class="nav-toggle" href="#" role="button" data-nav-close aria-label="Close menu">{{ icon('x') }}</a>
    </div>

    <ul class="mobile-nav__list">
        @foreach ($site->menu('header') as $link)
            <li data-nav-item>
                <a class="mobile-nav__link" href="{{ $link->url }}" @if ($link->active) aria-current="page" @endif>{{ $link->label }}</a>
            </li>
        @endforeach
    </ul>

    <div class="mobile-nav__foot" data-nav-item>
        <a class="btn btn--light btn--block" href="{{ site_url('/contact') }}">Plan my trip</a>
        @if ($site->agency->phone)
            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $site->agency->phone) }}">{{ $site->agency->phone }}</a>
        @endif
        @if ($site->agency->email)
            <a href="mailto:{{ $site->agency->email }}">{{ $site->agency->email }}</a>
        @endif
    </div>
</div>
