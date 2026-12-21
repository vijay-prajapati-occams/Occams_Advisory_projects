{{--
    Explore Wild package detail. $package is App\Site\ResolvedPackage (master data + this agency's overrides).
    Same data and behaviour hooks as the shared template; the layout is bespoke: framed hero, a trip
    brief strip, a photo mosaic with lightbox, the itinerary as a trail of waypoints and a ticket-style booking card.
--}}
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
    $mosaic = min($gallery->count(), 5);
@endphp

@section('content')
    <section class="pkg-hero xw-pkg-hero">
        <div class="hero__media" data-parallax="0.12">
            @if ($package->banner())
                <x-site.image :media="$package->banner()" :alt="$package->title()" sizes="100vw" :priority="true" :width="1600" />
            @else
                <div class="media--placeholder" style="position:absolute;inset:0"></div>
            @endif
        </div>
        <div class="hero__overlay"></div>
        <div class="container pkg-hero__content">
            <nav aria-label="Breadcrumb">
                <ol class="breadcrumbs">
                    <li><a href="{{ $site->url->home() }}">Home</a></li>
                    <li><a href="{{ $site->url->packages() }}">Packages</a></li>
                    @if ($package->destination())
                        <li><a href="{{ $site->url->packages(['destination' => $package->destination()->slug]) }}">{{ $package->destination()->name }}</a></li>
                    @endif
                </ol>
            </nav>
            @if ($package->promoLabel())
                <p><span class="badge badge--accent">{{ $package->promoLabel() }}</span></p>
            @endif
            <h1 class="pkg-hero__title" data-split>{{ $package->title() }}</h1>
        </div>
    </section>

    {{-- Trip brief: the key facts, riding over the bottom edge of the hero. --}}
    <div class="container xw-brief-wrap">
        <dl class="xw-brief" data-reveal>
            <div>
                <dt>{{ icon('clock') }} Duration</dt>
                <dd>{{ $package->durationLabel() }}</dd>
            </div>
            @if ($package->destination())
                <div>
                    <dt>{{ icon('globe') }} Destination</dt>
                    <dd>{{ $package->destination()->name }}</dd>
                </div>
            @endif
            @if ($master->city)
                <div>
                    <dt>{{ icon('map-pin') }} Location</dt>
                    <dd>{{ $master->city }}</dd>
                </div>
            @endif
            @if ($package->category())
                <div>
                    <dt>{{ icon('compass') }} Travel style</dt>
                    <dd>{{ $package->category()->name }}</dd>
                </div>
            @endif
        </dl>
    </div>

    <nav class="pkg-nav" aria-label="On this page" data-scrollspy>
        <div class="container">
            <ul class="pkg-nav__list">
                <li><a href="#overview">Overview</a></li>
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
                @if ($faqs->isNotEmpty())
                    <li><a href="#faqs">FAQs</a></li>
                @endif
                <li><a href="#enquire">Enquire</a></li>
            </ul>
        </div>
    </nav>

    <section class="sec sec--tight xw-pkg">
        <div class="container">
            <div class="pkg-layout">
                <div class="pkg-main">
                    <div class="pkg-block" id="overview">
                        <h2 class="pkg-block__title">Overview</h2>
                        @if ($package->shortDescription())
                            <p class="sec-sub xw-pkg__lead">{{ $package->shortDescription() }}</p>
                        @endif
                        @if ($package->description())
                            <div class="rich">
                                @foreach (preg_split('/\R{2,}/', trim($package->description())) as $paragraph)
                                    <p>{!! nl2br(e($paragraph), false) !!}</p>
                                @endforeach
                            </div>
                        @endif
                        @if ($package->highlights())
                            <h3 class="xw-pkg__subhead">Highlights</h3>
                            <ul class="highlights" data-reveal-group>
                                @foreach ($package->highlights() as $highlight)
                                    <li data-reveal-item>{{ icon('sparkles') }} <span>{{ $highlight }}</span></li>
                                @endforeach
                            </ul>
                        @endif
                    </div>

                    @if ($gallery->count() > 1)
                        <div class="pkg-block" id="gallery">
                            <h2 class="pkg-block__title">Gallery</h2>
                            <div class="xw-mosaic" data-count="{{ $mosaic }}" data-lightbox-group data-reveal-group>
                                @foreach ($gallery as $i => $item)
                                    <button class="gallery__item xw-mosaic__item" type="button" data-reveal-item data-xw-cursor="View"
                                            @if ($i === 4 && $gallery->count() > 5) data-more="+{{ $gallery->count() - 5 }}" @endif
                                            data-lightbox="{{ $item->asset->variantUrl(1600) }}" data-caption="{{ $item->caption ?: $item->altText() }}"
                                            aria-label="Enlarge image: {{ $item->altText() ?: $package->title() }}">
                                        <x-site.image :media="$item->asset" :alt="$item->altText()" sizes="{{ $i === 0 ? '(min-width: 1040px) 520px, 84vw' : '(min-width: 1040px) 260px, 84vw' }}" />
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
                            <h2 class="pkg-block__title">Day-by-day itinerary</h2>
                            <div class="itinerary xw-trail" data-accordion data-xw-trail>
                                @foreach ($master->itineraries as $day)
                                    <details class="day" data-xw-step @if ($loop->first) open @endif>
                                        <summary class="day__summary">
                                            <span class="day__num"><small>Day</small> {{ $day->day_number }}</span>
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
                                        <span class="stay__icon" aria-hidden="true">{{ icon('bed') }}</span>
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
                                    <div class="xw-incl xw-incl--yes">
                                        <h3>Included</h3>
                                        <ul class="check-list">
                                            @foreach ($master->inclusions as $item)
                                                <li>{{ icon('check') }} <span>{{ $item->text }}</span></li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                @if ($master->exclusions->isNotEmpty())
                                    <div class="xw-incl xw-incl--no">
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
                        <h2 class="pkg-block__title">Enquire about this package</h2>
                        <div class="panel">
                            @include($site->view('partials.inquiry-form'), ['formId' => 'package', 'package' => $package, 'type' => 'inquiry'])
                        </div>
                    </div>
                </div>

                <aside class="pkg-aside" aria-label="Price and booking">
                    <div class="booking-card xw-ticket">
                        <div class="booking-card__price">
                            @if ($package->priceFormatted())
                                <span class="price__label">Starting from</span>
                                <span class="booking-card__amount">{{ $package->priceFormatted() }}</span>
                                <span class="price__unit">{{ $package->pricingLabel() }}</span>
                                @if ($package->isSamplePrice() && ($site->settings?->show_sample_price_label ?? true))
                                    <span class="price__sample">Sample price for illustration — request a quotation for your dates.</span>
                                @endif
                            @else
                                <span class="price__label">Price</span>
                                <span class="booking-card__amount booking-card__amount--text">On request</span>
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
                        </ul>
                        <div class="booking-card__actions">
                            <a class="btn btn--block btn--lg" href="{{ site_url('/contact', ['package' => $package->slug()]) }}"
                               data-modal-open="quote" data-package="{{ $package->slug() }}" data-package-title="{{ $package->title() }}">Get quotation {{ icon('arrow-right', 'icon--arrow') }}</a>
                            <a class="btn btn--ghost btn--block" href="#enquire">Send an inquiry</a>
                            @if ($whatsapp)
                                <a class="btn btn--whatsapp btn--block" href="{{ $whatsapp }}" target="_blank" rel="noopener">{{ icon('whatsapp') }} Chat on WhatsApp</a>
                            @endif
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    @if ($related->isNotEmpty())
        <section class="sec sec--tint xw-related" aria-labelledby="related-title">
            <div class="container">
                <div class="sec-head">
                    <p class="eyebrow">Keep exploring</p>
                    <h2 class="sec-title" id="related-title" data-split>You may also like</h2>
                </div>
                <div class="pkg-grid xw-listing__grid" data-reveal-group>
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
