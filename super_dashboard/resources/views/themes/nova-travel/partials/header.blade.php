{{-- Nova Travel: always-visible sticky bar — brand, pill navigation, direct phone line and the main CTA. --}}
@php
    $headerIsDark = \App\Themes\ThemeTokens::luminance($site->tokens->get('header')) < 0.45;
    $logo = $headerIsDark ? $site->logoLight() : $site->logo();
    $phone = $site->agency->phone;
@endphp
<header class="site-header nv-header" data-header>
    <div class="container site-header__inner">
        <a class="brand" href="{{ $site->url->home() }}" aria-label="{{ $site->name() }} — home">
            @if ($logo)
                <img src="{{ $logo->url() }}" alt="{{ $site->name() }}" @if ($logo->width) width="{{ $logo->width }}" height="{{ $logo->height }}" @endif>
            @else
                <span class="brand__mark" aria-hidden="true">{{ mb_strtoupper(mb_substr($site->name(), 0, 1)) }}</span>
                <span>{{ $site->name() }}</span>
            @endif
        </a>

        <nav class="nav" aria-label="Main navigation">
            <ul class="nav__list">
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
            @if ($phone)
                <a class="nv-header__phone" href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}">
                    <span class="nv-header__phone-icon">{{ icon('phone') }}</span>
                    <span class="nv-header__phone-text">
                        <span class="nv-header__phone-label">Call us</span>
                        <span class="nv-header__phone-number">{{ $phone }}</span>
                    </span>
                </a>
            @endif
            <a class="btn btn--sm header-cta" href="{{ site_url('/contact') }}" data-modal-open="quote">Plan my trip</a>
            <a class="nav-toggle" href="#mobile-nav" role="button" data-nav-toggle aria-controls="mobile-nav" aria-expanded="false" aria-label="Open menu">
                <span class="nav-toggle__bars" aria-hidden="true"><span></span><span></span></span>
            </a>
        </div>
    </div>
</header>

@include($site->view('partials.mobile-nav'))
