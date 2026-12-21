{{-- Nova Travel footer: a contact rail (only details the agency supplied), then deep links into the catalogue. --}}
@php
    $agency = $site->agency;
    $destinations = $site->catalog->destinations();
    $styles = $site->catalog->categories();
    $social = $site->socialLinks();
    $socialIcons = ['facebook' => 'facebook', 'instagram' => 'instagram', 'youtube' => 'youtube', 'linkedin' => 'linkedin', 'twitter' => 'x-twitter', 'x' => 'x-twitter', 'tiktok' => 'tiktok'];
    $footerIsDark = \App\Themes\ThemeTokens::luminance($site->tokens->get('footer')) < 0.45;
    $footerLogo = $footerIsDark ? $site->logoLight() : $site->logo();
    $address = $agency->fullAddress();
    $whatsapp = $site->whatsappLink();
@endphp
<footer class="site-footer nv-footer">
    <div class="container">
        {{-- Contact details are shown only when the agency actually provided them. --}}
        @if ($agency->hasContactDetails())
            <div class="nv-footer__lead">
                <ul class="nv-rail" aria-label="Contact details">
                    @if ($agency->phone)
                        <li>
                            <a class="nv-rail__item" href="tel:{{ preg_replace('/[^0-9+]/', '', $agency->phone) }}">
                                <span class="nv-rail__icon">{{ icon('phone') }}</span>
                                <span><span class="nv-rail__label">Call us</span><span class="nv-rail__value">{{ $agency->phone }}</span></span>
                            </a>
                        </li>
                    @endif
                    @if ($agency->email)
                        <li>
                            <a class="nv-rail__item" href="mailto:{{ $agency->email }}">
                                <span class="nv-rail__icon">{{ icon('mail') }}</span>
                                <span><span class="nv-rail__label">Email</span><span class="nv-rail__value">{{ $agency->email }}</span></span>
                            </a>
                        </li>
                    @endif
                    @if ($whatsapp)
                        <li>
                            <a class="nv-rail__item" href="{{ $whatsapp }}" target="_blank" rel="noopener">
                                <span class="nv-rail__icon">{{ icon('whatsapp') }}</span>
                                <span><span class="nv-rail__label">WhatsApp</span><span class="nv-rail__value">Chat with us</span></span>
                            </a>
                        </li>
                    @endif
                    @if ($address)
                        <li>
                            <div class="nv-rail__item">
                                <span class="nv-rail__icon">{{ icon('map-pin') }}</span>
                                <span><span class="nv-rail__label">Office</span><span class="nv-rail__value">{{ $address }}</span></span>
                            </div>
                        </li>
                    @endif
                </ul>
            </div>
        @endif

        <div class="site-footer__grid">
            <div class="site-footer__about">
                <a class="brand" href="{{ $site->url->home() }}">
                    @if ($footerLogo)
                        <img src="{{ $footerLogo->url() }}" alt="{{ $site->name() }}" loading="lazy">
                    @else
                        <span class="brand__mark" aria-hidden="true">{{ mb_strtoupper(mb_substr($site->name(), 0, 1)) }}</span>
                        <span>{{ $site->name() }}</span>
                    @endif
                </a>
                @if ($agency->short_description)
                    <p class="site-footer__text">{{ $agency->short_description }}</p>
                @endif
                @if ($social)
                    <ul class="social" aria-label="Social media">
                        @foreach ($social as $network => $url)
                            <li><a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($network) }}">{{ icon($socialIcons[$network] ?? 'link') }}</a></li>
                        @endforeach
                    </ul>
                @endif
            </div>

            @if ($links = $site->menu('footer'))
                <nav aria-label="Footer navigation">
                    <h2 class="site-footer__heading">Explore</h2>
                    <ul class="site-footer__list">
                        @foreach ($links as $link)
                            <li><a href="{{ $link->url }}" @if ($link->newTab) target="_blank" rel="noopener" @endif>{{ $link->label }}</a></li>
                        @endforeach
                    </ul>
                </nav>
            @endif

            @if ($destinations->isNotEmpty())
                <nav aria-label="Destinations">
                    <h2 class="site-footer__heading">Destinations</h2>
                    <ul class="site-footer__list">
                        @foreach ($destinations->take(6) as $destination)
                            <li><a href="{{ $site->url->packages(['destination' => $destination->slug]) }}">{{ $destination->name }}</a></li>
                        @endforeach
                    </ul>
                </nav>
            @endif

            @if ($styles->isNotEmpty())
                <nav aria-label="Travel styles">
                    <h2 class="site-footer__heading">Travel styles</h2>
                    <ul class="site-footer__list">
                        @foreach ($styles->take(6) as $style)
                            <li><a href="{{ $site->url->packages(['category' => $style->slug]) }}">{{ $style->name }}</a></li>
                        @endforeach
                    </ul>
                </nav>
            @endif
        </div>

        <div class="site-footer__bottom">
            <p>&copy; {{ date('Y') }} {{ $site->name() }}. All rights reserved.</p>
            @if ($legal = $site->menu('legal'))
                <ul class="site-footer__legal">
                    @foreach ($legal as $link)
                        <li><a href="{{ $link->url }}">{{ $link->label }}</a></li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</footer>
