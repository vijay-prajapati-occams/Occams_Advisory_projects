@php
    $logo = \App\Themes\ThemeTokens::luminance($site->tokens->get('header')) < 0.45 ? $site->logoLight() : $site->logo();
@endphp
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
            <a class="btn btn--sm header-cta" href="{{ site_url('/contact') }}" data-modal-open="quote">Plan my trip</a>
            <a class="nav-toggle" href="#mobile-nav" role="button" data-nav-toggle aria-controls="mobile-nav" aria-expanded="false" aria-label="Open menu">
                <span class="nav-toggle__bars" aria-hidden="true"><span></span><span></span></span>
            </a>
        </div>
    </div>
</header>

@include($site->view('partials.mobile-nav'))
