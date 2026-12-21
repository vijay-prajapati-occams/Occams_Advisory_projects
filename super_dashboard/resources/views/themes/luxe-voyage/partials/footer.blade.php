{{-- Luxe Voyage footer: an oversized serif sign-off above quiet, widely spaced columns. --}}
@php
    $agency = $site->agency;
    $destinations = $site->catalog->destinations();
    $social = $site->socialLinks();
    $socialIcons = ['facebook' => 'facebook', 'instagram' => 'instagram', 'youtube' => 'youtube', 'linkedin' => 'linkedin', 'twitter' => 'x-twitter', 'x' => 'x-twitter', 'tiktok' => 'tiktok'];
@endphp
<footer class="site-footer">
    <div class="container">
        <div class="lv-footer__signoff" data-reveal>
            <p class="lv-footer__line">Your next journey, <em>beautifully</em> arranged.</p>
            <a class="btn btn--lg" href="{{ site_url('/contact') }}" data-modal-open="quote">Begin planning {{ icon('arrow-right', 'icon--arrow') }}</a>
        </div>

        <div class="site-footer__grid">
            <div class="site-footer__about">
                <a class="brand" href="{{ $site->url->home() }}">
                    @if ($logo = $site->branding?->logoLight)
                        <img src="{{ $logo->url() }}" alt="{{ $site->name() }}" loading="lazy">
                    @else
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
                            <li><a href="{{ $link->url }}">{{ $link->label }}</a></li>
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

            @if ($agency->hasContactDetails())
                <div>
                    <h2 class="site-footer__heading">Contact</h2>
                    <ul class="site-footer__list">
                        @if ($agency->phone)
                            <li><a href="tel:{{ preg_replace('/[^0-9+]/', '', $agency->phone) }}">{{ $agency->phone }}</a></li>
                        @endif
                        @if ($agency->email)
                            <li><a href="mailto:{{ $agency->email }}">{{ $agency->email }}</a></li>
                        @endif
                        @if ($site->whatsappLink())
                            <li><a href="{{ $site->whatsappLink() }}" target="_blank" rel="noopener">WhatsApp</a></li>
                        @endif
                        @if ($address = $agency->fullAddress())
                            <li>{{ $address }}</li>
                        @endif
                    </ul>
                </div>
            @endif
        </div>

        <div class="site-footer__bottom">
            <p>&copy; {{ date('Y') }} {{ $site->name() }}</p>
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
