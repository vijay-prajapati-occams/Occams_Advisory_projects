{{-- Opens without JavaScript through :target; the site script upgrades it with a timeline and focus trap.
     Nova Travel: the sheet takes the header colours, so it uses the same logo choice as the header. --}}
@php
    $navIsDark = \App\Themes\ThemeTokens::luminance($site->tokens->get('header')) < 0.45;
    $navLogo = $navIsDark ? $site->logoLight() : $site->logo();
    $navPhone = $site->agency->phone;
    $navEmail = $site->agency->email;
@endphp
<div class="mobile-nav nv-sheet" id="mobile-nav" data-nav-panel aria-label="Menu">
    <div class="mobile-nav__top">
        <a class="brand" href="{{ $site->url->home() }}">
            @if ($navLogo)
                <img src="{{ $navLogo->url() }}" alt="{{ $site->name() }}">
            @else
                <span class="brand__mark" aria-hidden="true">{{ mb_strtoupper(mb_substr($site->name(), 0, 1)) }}</span>
                <span>{{ $site->name() }}</span>
            @endif
        </a>
        <a class="nav-toggle" href="#" role="button" data-nav-close aria-label="Close menu">{{ icon('x') }}</a>
    </div>

    <ul class="mobile-nav__list">
        @foreach ($site->menu('header') as $link)
            <li data-nav-item>
                <a class="mobile-nav__link" href="{{ $link->url }}" @if ($link->active) aria-current="page" @endif
                   @if ($link->newTab) target="_blank" rel="noopener" @endif>
                    <span>{{ $link->label }}</span>
                    {{ icon('arrow-right') }}
                </a>
            </li>
        @endforeach
    </ul>

    <div class="mobile-nav__foot" data-nav-item>
        <a class="btn btn--lg btn--block" href="{{ site_url('/contact') }}">Plan my trip {{ icon('arrow-right', 'icon--arrow') }}</a>
        @if ($navPhone || $navEmail)
            <div class="nv-sheet__contact">
                @if ($navPhone)
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $navPhone) }}">{{ icon('phone') }} <span>{{ $navPhone }}</span></a>
                @endif
                @if ($navEmail)
                    <a href="mailto:{{ $navEmail }}">{{ icon('mail') }} <span>{{ $navEmail }}</span></a>
                @endif
            </div>
        @endif
    </div>
</div>
