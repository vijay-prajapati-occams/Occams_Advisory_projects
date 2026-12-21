{{--
    Atlas Elite header: a slim utility bar that only carries the contact details the agency really
    provided (it scrolls away), above a solid, sticky navigation bar. Colours follow the header token.
--}}
@php
    $agency = $site->agency;
    $logo = \App\Themes\ThemeTokens::luminance($site->tokens->get('header')) < 0.45 ? $site->logoLight() : $site->logo();
    $hours = $site->businessHours();
@endphp
@if ($agency->phone || $agency->email || $hours)
    <div class="ae-utility">
        <div class="container ae-utility__inner">
            @if ($agency->phone || $agency->email)
                <ul class="ae-utility__list" aria-label="Contact details">
                    @if ($agency->phone)
                        <li><a href="tel:{{ preg_replace('/[^0-9+]/', '', $agency->phone) }}">{{ icon('phone') }}<span>{{ $agency->phone }}</span></a></li>
                    @endif
                    @if ($agency->email)
                        <li><a href="mailto:{{ $agency->email }}">{{ icon('mail') }}<span>{{ $agency->email }}</span></a></li>
                    @endif
                </ul>
            @endif
            @if ($hours)
                <p class="ae-utility__hours">{{ icon('clock') }}<span>{{ $hours[0]['label'] }}</span><span class="ae-utility__sep" aria-hidden="true"></span><span>{{ $hours[0]['value'] }}</span></p>
            @endif
        </div>
    </div>
@endif

<header class="site-header" data-header>
    <div class="container site-header__inner">
        <a class="brand" href="{{ $site->url->home() }}" aria-label="{{ $site->name() }} — home">
            @if ($logo)
                <img src="{{ $logo->url() }}" alt="{{ $site->name() }}" @if ($logo->width) width="{{ $logo->width }}" height="{{ $logo->height }}" @endif>
            @else
                <span>{{ $site->name() }}</span>
            @endif
        </a>

        <nav class="nav" aria-label="Main navigation">
            <ul class="nav__list" data-ae-nav>
                @foreach ($site->menu('header') as $link)
                    <li>
                        <a class="nav__link @if ($link->active) is-active @endif" href="{{ $link->url }}"
                           @if ($link->active) aria-current="page" @endif
                           @if ($link->newTab) target="_blank" rel="noopener" @endif>{{ $link->label }}</a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <div class="header-actions">
            <a class="btn btn--sm header-cta" href="{{ site_url('/contact') }}" data-modal-open="quote">Request a quote {{ icon('arrow-up-right', 'icon--arrow') }}</a>
            <a class="nav-toggle" href="#mobile-nav" role="button" data-nav-toggle aria-controls="mobile-nav" aria-expanded="false" aria-label="Open menu">
                <span class="nav-toggle__bars" aria-hidden="true"><span></span><span></span></span>
            </a>
        </div>
    </div>
</header>

@include($site->view('partials.mobile-nav'))
