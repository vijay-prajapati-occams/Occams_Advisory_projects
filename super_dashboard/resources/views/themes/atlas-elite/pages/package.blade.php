{{--
    Atlas Elite package detail – a programme dossier.
    $package is App\Site\ResolvedPackage (master data + this agency's overrides). Every figure on the page
    (duration, counts, price, sample-price label) is read from the package; nothing is invented.
--}}
@extends('site.layout')

@section('body-class', 'page page--package')

@php
    $master = $package->master;
    $gallery = $master->gallery->filter(fn ($item) => $item->asset);
    $faqs = collect($master->faqs ?? [])->filter(fn ($f) => filled($f['question'] ?? null) && filled($f['answer'] ?? null));
    $stays = collect($master->accommodation ?? [])->filter(fn ($s) => filled($s['name'] ?? null));
    $policies = array_filter([
        'Transfers' => $master->transfers,
        'Visa information' => $master->visa_info,
        'Travel notes' => $master->travel_notes,
        'Cancellation policy' => $master->cancellation_policy,
        'Terms' => $master->terms,
    ]);
    $whatsapp = $site->whatsappLink('Hello! I am interested in "'.$package->title().'".');
    $mealLabels = ['breakfast' => 'Breakfast', 'lunch' => 'Lunch', 'dinner' => 'Dinner'];
    $hasOverview = filled($package->description()) || $package->highlights();
    $showSample = $package->isSamplePrice() && ($site->settings?->show_sample_price_label ?? true);
    $pad = fn ($n) => str_pad((string) $n, 2, '0', STR_PAD_LEFT);
@endphp

@section('content')
    <section class="pkg-hero ae-pkg-hero">
        <div class="container ae-pkg-hero__grid">
            <div class="pkg-hero__content" data-reveal-group>
                <nav aria-label="Breadcrumb" data-reveal-item>
                    <ol class="breadcrumbs">
                        <li><a href="{{ $site->url->home() }}">Home</a></li>
                        <li><a href="{{ $site->url->packages() }}">Packages</a></li>
                        @if ($package->destination())
                            <li><a href="{{ $site->url->packages(['destination' => $package->destination()->slug]) }}">{{ $package->destination()->name }}</a></li>
                        @endif
                    </ol>
                </nav>

                @if ($package->promoLabel() || $package->category())
                    <p class="ae-pkg-hero__kicker" data-reveal-item>
                        @if ($package->promoLabel())
                            <span class="badge badge--accent">{{ $package->promoLabel() }}</span>
                        @endif
                        @if ($package->category())
                            <span class="eyebrow">{{ $package->category()->name }}</span>
                        @endif
                    </p>
                @endif

                <h1 class="pkg-hero__title" data-reveal-item>{{ $package->title() }}</h1>

                @if ($package->shortDescription())
                    <p class="ae-pkg-hero__lead" data-reveal-item>{{ $package->shortDescription() }}</p>
                @endif

                <dl class="ae-facts" data-reveal-item>
                    <div>
                        <dt>Duration</dt>
                        <dd>{{ $package->durationLabel() }}</dd>
                    </div>
                    @if ($package->destination())
                        <div>
                            <dt>Destination</dt>
                            <dd>{{ $package->destination()->name }}</dd>
                        </div>
                    @endif
                    @if ($master->city && $master->city !== $package->destination()?->name)
                        <div>
                            <dt>Based in</dt>
                            <dd>{{ $master->city }}</dd>
                        </div>
                    @endif
                    <div>
                        <dt>{{ $package->priceFormatted() ? 'Starting from' : 'Price' }}</dt>
                        <dd>
                            @if ($package->priceFormatted())
                                {{ $package->priceFormatted() }} <small>{{ $package->pricingLabel() }}</small>
                            @else
                                On request
                            @endif
                        </dd>
                    </div>
                </dl>

                <div class="hero__actions" data-reveal-item>
                    <a class="btn btn--lg" href="{{ site_url('/contact', ['package' => $package->slug()]) }}"
                       data-modal-open="quote" data-package="{{ $package->slug() }}" data-package-title="{{ $package->title() }}">Get quotation {{ icon('arrow-right', 'icon--arrow') }}</a>
                    @if ($master->itineraries->isNotEmpty())
                        <a class="btn btn--lg btn--ghost" href="#itinerary">View itinerary</a>
                    @endif
                </div>
            </div>

            <figure class="ae-pkg-hero__frame" data-reveal="fade">
                <div class="hero__media media @unless ($package->banner()) media--placeholder @endunless">
                    @if ($package->banner())
                        <x-site.image :media="$package->banner()" :alt="$package->title()" sizes="(min-width: 960px) 48vw, 100vw" :priority="true" :width="1600" />
                    @endif
                </div>
                <figcaption class="ae-hero__caption">
                    <span class="ae-hero__caption-label">{{ collect([$package->destination()?->name, $master->city !== $package->destination()?->name ? $master->city : null])->filter()->implode(' · ') ?: $package->title() }}</span>
                    @if ($gallery->count() > 1)
                        <a class="ae-pkg-hero__photos" href="#gallery">{{ icon('image') }} {{ $gallery->count() }} photos</a>
                    @endif
                </figcaption>
            </figure>
        </div>
    </section>

    <nav class="pkg-nav" aria-label="On this page" data-scrollspy>
        <div class="container">
            <ul class="pkg-nav__list">
                @if ($hasOverview)
                    <li><a href="#overview">Overview</a></li>
                @endif
                @if ($gallery->count() > 1)
                    <li><a href="#gallery">Gallery</a></li>
                @endif
                @if ($master->itineraries->isNotEmpty())
                    <li><a href="#itinerary">Itinerary</a></li>
                @endif
                @if ($stays->isNotEmpty())
                    <li><a href="#stays">Hotels</a></li>
                @endif
                @if ($master->inclusions->isNotEmpty() || $master->exclusions->isNotEmpty())
                    <li><a href="#inclusions">What's included</a></li>
                @endif
                @if ($policies)
                    <li><a href="#policies">Information</a></li>
                @endif
                @if ($faqs->isNotEmpty())
                    <li><a href="#faqs">FAQs</a></li>
                @endif
                <li><a href="#enquire">Enquire</a></li>
            </ul>
        </div>
    </nav>

    <section class="sec sec--tight ae-pkg-body">
        <div class="container">
            <div class="pkg-layout">
                <div class="pkg-main">
                    @if ($hasOverview)
                        <div class="pkg-block" id="overview">
                            <h2 class="pkg-block__title">Overview</h2>
                            @if ($package->description())
                                <div class="rich">
                                    @foreach (preg_split('/\R{2,}/', trim($package->description())) as $paragraph)
                                        <p>{!! nl2br(e($paragraph), false) !!}</p>
                                    @endforeach
                                </div>
                            @endif
                            @if ($package->highlights())
                                <div class="ae-highlights">
                                    <h3 class="ae-subhead">Highlights</h3>
                                    <ul class="highlights" data-reveal-group>
                                        @foreach ($package->highlights() as $highlight)
                                            <li data-reveal-item><span class="ae-num" aria-hidden="true">{{ $pad($loop->iteration) }}</span> <span>{{ $highlight }}</span></li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>
                    @endif

                    @if ($gallery->count() > 1)
                        <div class="pkg-block" id="gallery">
                            <div class="ae-block-head">
                                <h2 class="pkg-block__title">Gallery</h2>
                                <div class="scroller-nav" data-carousel-nav="pkg-gallery" hidden>
                                    <button class="round-btn" type="button" data-carousel-prev aria-label="Previous images">{{ icon('arrow-left') }}</button>
                                    <button class="round-btn" type="button" data-carousel-next aria-label="Next images">{{ icon('arrow-right') }}</button>
                                </div>
                            </div>
                            <div class="scroller" data-carousel="pkg-gallery" data-lightbox-group>
                                @foreach ($gallery as $item)
                                    <button class="gallery__item" type="button" style="aspect-ratio:4/3"
                                            data-lightbox="{{ $item->asset->variantUrl(1600) }}" data-caption="{{ $item->caption ?: $item->altText() }}"
                                            aria-label="Enlarge image: {{ $item->altText() ?: $package->title() }}">
                                        <x-site.image :media="$item->asset" :alt="$item->altText()" sizes="(min-width: 800px) 380px, 84vw" />
                                        @if ($item->caption)
                                            <span class="gallery__caption">{{ $item->caption }}</span>
                                        @endif
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if ($master->video_url)
                        @include($site->view('partials.video-embed'), ['url' => $master->video_url, 'title' => $package->title().' video', 'poster' => $package->cover()])
                    @endif

                    @if ($master->itineraries->isNotEmpty())
                        <div class="pkg-block" id="itinerary">
                            <div class="ae-block-head">
                                <h2 class="pkg-block__title">Day-by-day itinerary</h2>
                                <p class="ae-block-head__meta">{{ $master->itineraries->count() }} {{ Str::plural('day', $master->itineraries->count()) }}</p>
                            </div>
                            <div class="itinerary" data-accordion>
                                @foreach ($master->itineraries as $day)
                                    <details class="day" @if ($loop->first) open @endif>
                                        <summary class="day__summary">
                                            <span class="day__num">Day {{ $pad($day->day_number) }}</span>
                                            <span class="day__title">{{ $day->title }}</span>
                                            <span class="accordion__marker" aria-hidden="true"></span>
                                        </summary>
                                        <div class="day__panel" data-accordion-panel>
                                            @if ($day->description)
                                                <p>{!! nl2br(e($day->description), false) !!}</p>
                                            @endif
                                            @if ($day->activities)
                                                <ul class="tag-list" aria-label="Activities">
                                                    @foreach ($day->activities as $activity)
                                                        <li>{{ $activity }}</li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                            @if ($day->hotel || $day->meals || $day->transfers)
                                                <dl class="day__facts">
                                                    @if ($day->hotel)
                                                        <div>{{ icon('bed') }}<span><dt>Stay</dt><dd>{{ $day->hotel }}</dd></span></div>
                                                    @endif
                                                    @if ($day->meals)
                                                        <div>{{ icon('utensils') }}<span><dt>Meals</dt><dd>{{ collect($day->meals)->map(fn ($m) => $mealLabels[$m] ?? ucfirst($m))->implode(', ') }}</dd></span></div>
                                                    @endif
                                                    @if ($day->transfers)
                                                        <div>{{ icon('car') }}<span><dt>Transfers</dt><dd>{{ $day->transfers }}</dd></span></div>
                                                    @endif
                                                </dl>
                                            @endif
                                            @if ($day->media->isNotEmpty())
                                                <div class="day__images">
                                                    @foreach ($day->media as $image)
                                                        <x-site.image :media="$image->asset" :alt="$image->altText()" sizes="220px" :width="480" />
                                                    @endforeach
                                                </div>
                                            @endif
                                            @if ($day->notes)
                                                <p class="note"><strong>Good to know:</strong> {{ $day->notes }}</p>
                                            @endif
                                        </div>
                                    </details>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if ($stays->isNotEmpty())
                        <div class="pkg-block" id="stays">
                            <h2 class="pkg-block__title">Where you will stay</h2>
                            <ul class="stay-list">
                                @foreach ($stays as $stay)
                                    <li class="stay">
                                        <div>
                                            <p class="stay__name">{{ $stay['name'] }}</p>
                                            <p class="stay__meta">{{ collect([$stay['location'] ?? null, $stay['room_type'] ?? null])->filter()->implode(' · ') }}</p>
                                        </div>
                                        <p class="stay__meta stay__meta--end">
                                            {{ collect([$stay['category'] ?? null, isset($stay['nights']) ? $stay['nights'].' '.Str::plural('night', (int) $stay['nights']) : null])->filter()->implode(' · ') }}
                                        </p>
                                    </li>
                                @endforeach
                            </ul>
                            <p class="form__note">Hotels are indicative. Your quotation confirms the exact properties available for your dates.</p>
                        </div>
                    @endif

                    @if ($master->inclusions->isNotEmpty() || $master->exclusions->isNotEmpty())
                        <div class="pkg-block" id="inclusions">
                            <h2 class="pkg-block__title">What's included</h2>
                            <div class="incl-grid">
                                @if ($master->inclusions->isNotEmpty())
                                    <div class="ae-incl">
                                        <h3><span>Included</span> <span class="ae-num" aria-hidden="true">{{ $pad($master->inclusions->count()) }}</span></h3>
                                        <ul class="check-list">
                                            @foreach ($master->inclusions as $item)
                                                <li>{{ icon('check') }} <span>{{ $item->text }}</span></li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                @if ($master->exclusions->isNotEmpty())
                                    <div class="ae-incl ae-incl--x">
                                        <h3><span>Not included</span> <span class="ae-num" aria-hidden="true">{{ $pad($master->exclusions->count()) }}</span></h3>
                                        <ul class="check-list check-list--x">
                                            @foreach ($master->exclusions as $item)
                                                <li>{{ icon('x') }} <span>{{ $item->text }}</span></li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if ($policies)
                        <div class="pkg-block" id="policies">
                            <h2 class="pkg-block__title">Important information</h2>
                            <div class="accordion" data-accordion>
                                @foreach ($policies as $label => $text)
                                    <details class="accordion__item">
                                        <summary class="accordion__summary">{{ $label }} <span class="accordion__marker" aria-hidden="true"></span></summary>
                                        <div class="accordion__panel" data-accordion-panel><p>{!! nl2br(e($text), false) !!}</p></div>
                                    </details>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if ($faqs->isNotEmpty())
                        <div class="pkg-block" id="faqs">
                            <h2 class="pkg-block__title">Frequently asked questions</h2>
                            <div class="accordion" data-accordion>
                                @foreach ($faqs as $faq)
                                    <details class="accordion__item">
                                        <summary class="accordion__summary">{{ $faq['question'] }} <span class="accordion__marker" aria-hidden="true"></span></summary>
                                        <div class="accordion__panel" data-accordion-panel><p>{!! nl2br(e($faq['answer']), false) !!}</p></div>
                                    </details>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="pkg-block" id="enquire">
                        <h2 class="pkg-block__title">Enquire about this package</h2>
                        <div class="panel">
                            <p class="ae-panel__label">Inquiry form</p>
                            @include($site->view('partials.inquiry-form'), ['formId' => 'package', 'package' => $package, 'type' => 'inquiry'])
                        </div>
                    </div>
                </div>

                <aside class="pkg-aside" aria-label="Price and booking">
                    <div class="booking-card">
                        <div class="booking-card__price">
                            @if ($package->priceFormatted())
                                <span class="price__label">Starting from</span>
                                <span class="booking-card__amount">{{ $package->priceFormatted() }}</span>
                                <span class="price__unit">{{ $package->pricingLabel() }}</span>
                                @if ($showSample)
                                    <span class="price__sample">Sample price for illustration — request a quotation for your dates.</span>
                                @endif
                            @else
                                <span class="price__label">Price</span>
                                <span class="booking-card__amount">On request</span>
                            @endif
                        </div>
                        <ul class="booking-card__list">
                            <li><span>Duration</span><span>{{ $package->durationLabel() }}</span></li>
                            @if ($package->destination())
                                <li><span>Destination</span><span>{{ $package->destination()->name }}</span></li>
                            @endif
                            @if ($package->category())
                                <li><span>Travel style</span><span>{{ $package->category()->name }}</span></li>
                            @endif
                            @if ($master->inclusions->isNotEmpty())
                                <li><span>Inclusions</span><span><a href="#inclusions">{{ $master->inclusions->count() }} listed</a></span></li>
                            @endif
                        </ul>
                        <div class="booking-card__actions">
                            <a class="btn btn--block btn--lg" href="{{ site_url('/contact', ['package' => $package->slug()]) }}"
                               data-modal-open="quote" data-package="{{ $package->slug() }}" data-package-title="{{ $package->title() }}">Get quotation {{ icon('arrow-right', 'icon--arrow') }}</a>
                            <a class="btn btn--ghost btn--block" href="#enquire">Send an inquiry</a>
                            @if ($whatsapp)
                                <a class="btn btn--whatsapp btn--block" href="{{ $whatsapp }}" target="_blank" rel="noopener">{{ icon('whatsapp') }} Chat on WhatsApp</a>
                            @endif
                        </div>
                        @if ($site->agency->phone || $site->agency->email)
                            <div class="booking-card__contact">
                                <p class="price__label">Speak to us</p>
                                @if ($site->agency->phone)
                                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $site->agency->phone) }}">{{ icon('phone') }} {{ $site->agency->phone }}</a>
                                @endif
                                @if ($site->agency->email)
                                    <a href="mailto:{{ $site->agency->email }}">{{ icon('mail') }} {{ $site->agency->email }}</a>
                                @endif
                            </div>
                        @endif
                    </div>
                </aside>
            </div>
        </div>
    </section>

    @if ($related->isNotEmpty())
        <section class="sec sec--tint" aria-labelledby="related-title">
            <div class="container">
                <div class="sec-head ae-head" data-reveal-group>
                    <div class="ae-head__meta" data-reveal-item>
                        <p class="eyebrow">Keep exploring</p>
                        <span class="ae-head__rule" aria-hidden="true"></span>
                    </div>
                    <div class="ae-head__main">
                        <h2 class="sec-title" id="related-title" data-reveal-item>You may also like</h2>
                    </div>
                </div>
                <div class="pkg-grid" data-reveal-group>
                    @foreach ($related as $relatedPackage)
                        @include($site->view('partials.package-card'), ['package' => $relatedPackage])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <div class="book-bar">
        @include($site->view('partials.price'), ['package' => $package])
        <a class="btn" href="{{ site_url('/contact', ['package' => $package->slug()]) }}"
           data-modal-open="quote" data-package="{{ $package->slug() }}" data-package-title="{{ $package->title() }}">Get quotation</a>
    </div>
@endsection
