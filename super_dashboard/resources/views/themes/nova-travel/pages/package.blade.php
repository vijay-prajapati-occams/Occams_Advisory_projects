{{-- Nova Travel package detail. $package is App\Site\ResolvedPackage (master data + this agency's overrides).
     Booking-platform layout: title + facts, photo mosaic (opens the lightbox), sticky section tabs,
     content beside a sticky price / quotation card, and a timeline itinerary. --}}
@extends('site.layout')

@section('body-class', 'page page--package')

@php
    $master = $package->master;
    $gallery = $master->gallery->filter(fn ($item) => $item->asset)->values();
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
    $mosaic = $gallery->count() >= 3;
    $tiles = $mosaic ? min($gallery->count(), 5) : 0;
    $phone = $site->agency->phone;
@endphp

@section('content')
    <section class="nv-pkg-head">
        <div class="container">
            <nav aria-label="Breadcrumb">
                <ol class="breadcrumbs">
                    <li><a href="{{ $site->url->home() }}">Home</a></li>
                    <li><a href="{{ $site->url->packages() }}">Packages</a></li>
                    @if ($package->destination())
                        <li><a href="{{ $site->url->packages(['destination' => $package->destination()->slug]) }}">{{ $package->destination()->name }}</a></li>
                    @endif
                </ol>
            </nav>

            <div class="nv-pkg-head__row" data-reveal-group>
                <div class="nv-pkg-head__titles">
                    @if ($package->promoLabel())
                        <p data-reveal-item><span class="badge badge--accent">{{ icon('tag') }} {{ $package->promoLabel() }}</span></p>
                    @endif
                    <h1 class="pkg-hero__title" data-reveal-item>{{ $package->title() }}</h1>
                    <ul class="pkg-facts" data-reveal-item>
                        <li>{{ icon('clock') }} {{ $package->durationLabel() }}</li>
                        @if ($master->city)
                            <li>{{ icon('map-pin') }} {{ $master->city }}</li>
                        @endif
                        @if ($package->category())
                            <li>{{ icon('compass') }} {{ $package->category()->name }}</li>
                        @endif
                    </ul>
                </div>
            </div>

            @if ($mosaic)
                <div class="nv-mosaic" id="gallery" data-tiles="{{ $tiles }}" data-lightbox-group data-reveal>
                    @foreach ($gallery as $i => $item)
                        <button class="gallery__item nv-mosaic__item" type="button"
                                data-lightbox="{{ $item->asset->variantUrl(1600) }}" data-caption="{{ $item->caption ?: $item->altText() }}"
                                aria-label="Enlarge image {{ $i + 1 }} of {{ $gallery->count() }}{{ $item->altText() ? ': '.$item->altText() : '' }}">
                            <x-site.image :media="$item->asset" :alt="$item->altText()" :priority="$i === 0"
                                          :width="$i === 0 ? 1600 : 960"
                                          sizes="{{ $i === 0 ? '(min-width: 900px) 50vw, 86vw' : '(min-width: 900px) 25vw, 86vw' }}" />
                            @if ($i === $tiles - 1 && $gallery->count() > $tiles)
                                <span class="nv-mosaic__more" aria-hidden="true">{{ icon('image') }} +{{ $gallery->count() - $tiles }} more</span>
                            @endif
                        </button>
                    @endforeach
                    <span class="nv-glass-chip nv-mosaic__count" aria-hidden="true">{{ icon('camera') }} {{ $gallery->count() }} photos</span>
                </div>
            @else
                <div class="nv-pkg-head__banner media @unless ($package->banner()) media--placeholder @endunless" data-reveal>
                    <x-site.image :media="$package->banner()" :alt="$package->title()" sizes="100vw" :priority="true" :width="1600" />
                </div>
            @endif
        </div>
    </section>

    <nav class="pkg-nav" aria-label="On this page" data-scrollspy>
        <div class="container">
            <ul class="pkg-nav__list">
                <li><a href="#overview">Overview</a></li>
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
                    <li><a href="#policies">Good to know</a></li>
                @endif
                @if ($faqs->isNotEmpty())
                    <li><a href="#faqs">FAQs</a></li>
                @endif
                <li><a href="#enquire">Enquire</a></li>
            </ul>
        </div>
    </nav>

    <section class="sec sec--tight nv-pkg-body">
        <div class="container">
            <div class="pkg-layout">
                <div class="pkg-main">
                    <div class="pkg-block" id="overview">
                        <h2 class="pkg-block__title">Overview</h2>
                        @if ($package->shortDescription())
                            <p class="sec-sub" style="max-width:none">{{ $package->shortDescription() }}</p>
                        @endif
                        @if ($package->description())
                            <div class="rich">
                                @foreach (preg_split('/\R{2,}/', trim($package->description())) as $paragraph)
                                    <p>{!! nl2br(e($paragraph), false) !!}</p>
                                @endforeach
                            </div>
                        @endif
                        @if ($package->highlights())
                            <div class="nv-highlights">
                                <h3 class="nv-highlights__title">{{ icon('sparkles') }} Trip highlights</h3>
                                <ul class="highlights" data-reveal-group>
                                    @foreach ($package->highlights() as $highlight)
                                        <li data-reveal-item>{{ icon('check') }} <span>{{ $highlight }}</span></li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>

                    @if ($master->video_url)
                        @include($site->view('partials.video-embed'), ['url' => $master->video_url, 'title' => $package->title().' video', 'poster' => $package->cover()])
                    @endif

                    @if ($master->itineraries->isNotEmpty())
                        <div class="pkg-block" id="itinerary">
                            <div class="pkg-block__head">
                                <h2 class="pkg-block__title">Day-by-day itinerary</h2>
                                <p class="pkg-block__meta">{{ $master->itineraries->count() }} {{ Str::plural('day', $master->itineraries->count()) }}</p>
                            </div>
                            <div class="itinerary" data-accordion>
                                @foreach ($master->itineraries as $day)
                                    <details class="day" @if ($loop->first) open @endif>
                                        <summary class="day__summary">
                                            <span class="day__num"><span class="day__num-label">Day</span> {{ $day->day_number }}</span>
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
                                        <span class="stay__icon">{{ icon('hotel') }}</span>
                                        <div>
                                            <p class="stay__name">{{ $stay['name'] }}</p>
                                            <p class="stay__meta">{{ collect([$stay['location'] ?? null, $stay['room_type'] ?? null])->filter()->implode(' · ') }}</p>
                                        </div>
                                        <p class="stay__meta stay__tags">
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
                                    <div class="incl incl--yes">
                                        <h3>Included</h3>
                                        <ul class="check-list">
                                            @foreach ($master->inclusions as $item)
                                                <li>{{ icon('check') }} <span>{{ $item->text }}</span></li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                @if ($master->exclusions->isNotEmpty())
                                    <div class="incl incl--no">
                                        <h3>Not included</h3>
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
                                        <summary class="accordion__summary"><span>{{ $label }}</span> <span class="accordion__marker" aria-hidden="true"></span></summary>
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
                                        <summary class="accordion__summary"><span>{{ $faq['question'] }}</span> <span class="accordion__marker" aria-hidden="true"></span></summary>
                                        <div class="accordion__panel" data-accordion-panel><p>{!! nl2br(e($faq['answer']), false) !!}</p></div>
                                    </details>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="pkg-block" id="enquire">
                        <div>
                            <h2 class="pkg-block__title">Enquire about this package</h2>
                            <p class="pkg-block__lead">Share your dates and group size — we reply with availability and a quotation.</p>
                        </div>
                        <div class="panel">
                            @include($site->view('partials.inquiry-form'), ['formId' => 'package', 'package' => $package, 'type' => 'inquiry'])
                        </div>
                    </div>
                </div>

                <aside class="pkg-aside" aria-label="Price and booking">
                    <div class="booking-card">
                        <div class="booking-card__price">
                            @if ($package->priceFormatted())
                                <span class="price__label">Starting from</span>
                                <span class="booking-card__figure">
                                    <span class="booking-card__amount">{{ $package->priceFormatted() }}</span>
                                    <span class="price__unit">{{ $package->pricingLabel() }}</span>
                                </span>
                                @if ($package->isSamplePrice() && ($site->settings?->show_sample_price_label ?? true))
                                    <span class="price__sample">Sample price for illustration — request a quotation for your dates.</span>
                                @endif
                            @else
                                <span class="price__label">Price</span>
                                <span class="booking-card__amount" style="font-size:1.6rem">On request</span>
                            @endif
                        </div>
                        <ul class="booking-card__list">
                            <li><span>{{ icon('clock') }} Duration</span><span>{{ $package->durationLabel() }}</span></li>
                            @if ($package->destination())
                                <li><span>{{ icon('map-pin') }} Destination</span><span>{{ $package->destination()->name }}</span></li>
                            @endif
                            @if ($package->category())
                                <li><span>{{ icon('compass') }} Travel style</span><span>{{ $package->category()->name }}</span></li>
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
                        <p class="booking-card__note">{{ icon('shield-check') }} <span>Free quotation, no obligation to book.</span></p>
                    </div>

                    @if ($phone)
                        <a class="nv-callcard" href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}">
                            <span class="nv-callcard__icon">{{ icon('headset') }}</span>
                            <span>
                                <span class="nv-callcard__label">Prefer to talk it through?</span>
                                <span class="nv-callcard__value">{{ $phone }}</span>
                            </span>
                        </a>
                    @endif
                </aside>
            </div>
        </div>
    </section>

    @if ($related->isNotEmpty())
        <section class="sec sec--tint" aria-labelledby="related-title">
            <div class="container">
                <div class="sec-head" data-reveal-group>
                    <div class="sec-head__text">
                        <p class="eyebrow" data-reveal-item>Keep exploring</p>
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
