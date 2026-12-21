{{--
    Atlas Elite footer: a quotation prompt, then ruled columns (navigation, destinations, contact,
    hours). Every contact detail is shown only when the agency actually provided it.
--}}
@php
    $agency = $site->agency;
    $destinations = $site->catalog->destinations();
    $social = $site->socialLinks();
    $hours = $site->businessHours();
    $socialIcons = ['facebook' => 'facebook', 'instagram' => 'instagram', 'youtube' => 'youtube', 'linkedin' => 'linkedin', 'twitter' => 'x-twitter', 'x' => 'x-twitter', 'tiktok' => 'tiktok'];
    $links = $site->menu('footer');
    $legal = $site->menu('legal');
@endphp
<footer class="site-footer ae-footer">
    <div class="container">
        <div class="ae-footer__lead" data-reveal>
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
            </div>
            <div class="ae-footer__prompt">
                <p class="ae-footer__prompt-title">Have a journey in mind?</p>
                <a class="btn" href="{{ site_url('/contact') }}" data-modal-open="quote">Request a quotation {{ icon('arrow-right', 'icon--arrow') }}</a>
            </div>
        </div>

        <div class="site-footer__grid ae-footer__grid">
            @if ($links)
                <nav class="ae-footer__col" aria-label="Footer navigation">
                    <h2 class="site-footer__heading">Explore</h2>
                    <ul class="site-footer__list">
                        @foreach ($links as $link)
                            <li><a href="{{ $link->url }}" @if ($link->newTab) target="_blank" rel="noopener" @endif>{{ $link->label }}</a></li>
                        @endforeach
                    </ul>
                </nav>
            @endif

            @if ($destinations->isNotEmpty())
                <nav class="ae-footer__col" aria-label="Destinations">
                    <h2 class="site-footer__heading">Destinations</h2>
                    <ul class="site-footer__list">
                        @foreach ($destinations->take(6) as $destination)
                            <li>
                                <a href="{{ $site->url->packages(['destination' => $destination->slug]) }}">{{ $destination->name }}</a>
                            </li>
                        @endforeach
                    </ul>
                </nav>
            @endif

            @if ($agency->hasContactDetails())
                <div class="ae-footer__col ae-footer__col--wide">
                    <h2 class="site-footer__heading">Contact</h2>
                    <dl class="ae-footer__contact">
                        @if ($agency->phone)
                            <div><dt>Phone</dt><dd><a href="tel:{{ preg_replace('/[^0-9+]/', '', $agency->phone) }}">{{ $agency->phone }}</a></dd></div>
                        @endif
                        @if ($agency->email)
                            <div><dt>Email</dt><dd><a href="mailto:{{ $agency->email }}">{{ $agency->email }}</a></dd></div>
                        @endif
                        @if ($site->whatsappLink())
                            <div><dt>WhatsApp</dt><dd><a href="{{ $site->whatsappLink() }}" target="_blank" rel="noopener">Start a chat</a></dd></div>
                        @endif
                        @if ($address = $agency->fullAddress())
                            <div><dt>Office</dt><dd>{{ $address }}</dd></div>
                        @endif
                    </dl>
                </div>
            @endif

            @if ($hours || $social)
                <div class="ae-footer__col">
                    @if ($hours)
                        <h2 class="site-footer__heading">Business hours</h2>
                        <dl class="hours">
                            @foreach ($hours as $row)
                                <div><dt>{{ $row['label'] }}</dt><dd>{{ $row['value'] }}</dd></div>
                            @endforeach
                        </dl>
                    @endif
                    @if ($social)
                        <h2 class="site-footer__heading @if ($hours) ae-footer__heading--spaced @endif">Follow</h2>
                        <ul class="social" aria-label="Social media">
                            @foreach ($social as $network => $url)
                                <li><a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($network) }}">{{ icon($socialIcons[$network] ?? 'link') }}</a></li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            @endif
        </div>

        <div class="site-footer__bottom">
            <p>&copy; {{ date('Y') }} {{ $site->name() }}. All rights reserved.</p>
            @if ($legal)
                <ul class="site-footer__legal">
                    @foreach ($legal as $link)
                        <li><a href="{{ $link->url }}">{{ $link->label }}</a></li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</footer>
