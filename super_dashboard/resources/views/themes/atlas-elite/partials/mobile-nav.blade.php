{{--
    Atlas Elite mobile menu: numbered links on rules, then the same quotation action as the desktop header and
    only the contact details the agency provided. Opens without JavaScript through :target; the site script
    upgrades it with a focus trap and animation (hooks: #mobile-nav, data-nav-panel, data-nav-close, data-nav-item).
--}}
@php($hours = $site->businessHours())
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
                <a class="mobile-nav__link" href="{{ $link->url }}" @if ($link->active) aria-current="page" @endif
                   @if ($link->newTab) target="_blank" rel="noopener" @endif>{{ $link->label }}</a>
            </li>
        @endforeach
    </ul>

    <div class="mobile-nav__foot" data-nav-item>
        <a class="btn btn--lg btn--block" href="{{ site_url('/contact') }}">Request a quote {{ icon('arrow-right', 'icon--arrow') }}</a>
        @if ($site->agency->phone)
            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $site->agency->phone) }}">{{ icon('phone') }} {{ $site->agency->phone }}</a>
        @endif
        @if ($site->agency->email)
            <a href="mailto:{{ $site->agency->email }}">{{ icon('mail') }} {{ $site->agency->email }}</a>
        @endif
        @if ($hours)
            <p class="mobile-nav__hours">{{ icon('clock') }} {{ $hours[0]['label'] }} · {{ $hours[0]['value'] }}</p>
        @endif
    </div>
</div>
