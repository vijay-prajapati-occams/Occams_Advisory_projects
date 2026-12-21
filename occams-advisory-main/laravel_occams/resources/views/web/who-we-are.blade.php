@extends('layouts.new-layout')

@section('title',
    'Your Trusted Partner for Financial Advisory - Occams
    Advisory')

@section('meta_description',
    'Discover Occams Advisory, your trusted partner for comprehensive financial
    advisory,
    restructuring, tax planning, and due diligence services. Headquartered in
    Sarasota, Florida, we assist businesses
    of all sizes in achieving their financial and operational goals through our
    simplified problem-solving approach.')

@section('meta_keywords',
    'Occams Advisory, financial advisory, business restructuring, tax planning
    services, due
    diligence consultants, Sarasota-based firm, financial solutions, professional
    advisors, financial strategy,
    operational improvement')

@push('top_css')
    <style>
        .who-we-are-toggle-wrap {
            margin-top: 28px;
        }

        .who-we-are-toggle-btn {
            border: 0;
            cursor: pointer;
        }

        .who-we-are-extra-copy {
            max-height: 0;
            margin-top: 0;
            overflow: hidden;
            opacity: 0;
            transition:
                max-height 0.55s ease,
                margin-top 0.35s ease,
                opacity 0.35s ease;
        }

        .who-we-are-extra-copy.is-open {
            margin-top: 34px;
            opacity: 1;
        }

        .who-we-are-extra-copy[hidden] {
            display: none;
        }

        @media (prefers-reduced-motion: reduce) {
            .who-we-are-extra-copy {
                transition: none;
            }
        }
    </style>
@endpush

@section('content')


    @php
        $missionDescription = [
            "We help entrepreneurs and businesses grow and scale, drawing clarity out of complexity through customized, integrated solutions built for long-term, sustainable growth. Most operators are forced to assemble their own counsel from a patchwork of disconnected specialists, each fluent in a single discipline and accountable for a single slice of the outcome. We were built to be the opposite of that: a single, integrated relationship that holds the whole of a client's ambition in view and answers for the result, not merely the task. We steer our clients toward consistently superior outcomes with solutions that are scalable, swift, and regenerative, and we measure ourselves by their progress rather than by our hours. To the families behind these businesses, we offer a distinctive blend of financial and professional services that enable better decisions and the outcomes that follow from them, because the enterprise and the people who own it are never truly separate, and the counsel that serves one must account for the other.",
        ];
    @endphp

    <x-capabilities.banner-updated
        class="who-we-serve-banner"
        eyebrow="ABOUT US"
        headline="WHO WE ARE"
        description="We are a globally integrated professional services and applied-intelligence firm built for the founders and operators of the middle market. "
        backgroundImage="{{ asset('assets/images/2026/capabilities-banner.webp') }}"
    />

    <div class="spacing"></div>

    {{-- Aabout occams  --}}
    <section>
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-12 col-12">
                    <div>
                        <img
                            class="img-fluid"
                            src="./assets/images/2026/about/One-Stop-image.gif"
                            alt="one-stop"
                        >
                    </div>
                </div>
                <div class="col-lg-6 col-md-12 col-12">
                    <div>
                        <p class="body-text">
                            Occams Advisory is a trusted advisor and growth partner
                            to entrepreneurs and corporations throughout the
                            lifecycle of a business, from how it is structured and
                            scaled to how it raises capital to how it ultimately
                            transitions ownership. Across industries and
                            geographies, we work alongside our clients as one team
                            with a single aspiration: to draw clarity out of
                            complexity and turn it into durable, compounding
                            growth.
                        </p>

                        <p class="body-text">
                            Our name is inspired by Occam's Razor, the principle
                            that the simplest answer is most often the right one,
                            and it is how we work, turning complexity into clarity
                            and clarity into conviction. We pair
                            world-class expertise with our own entrepreneurial
                            experience and a globally diverse perspective. Beneath
                            every engagement runs an institutional intelligence
                            layer: an applied-intelligence platform, proprietary
                            frameworks, and codified playbooks that provide
                            institutional-grade analytics to a middle-market
                            operator. </p>

                        <p class="body-text">

                            We invest deliberately in our people and our community.
                            More than 90% of our people use applied intelligence in
                            their daily work. Our LEARN program funds every employee
                            an extra 3% of their salary to spend on continued
                            learning, because a firm's judgment is only ever as deep
                            as the people who carry it. We hold ourselves to the
                            same standard beyond the firm, committing 1% of our top
                            line to charitable causes that empower youth and
                            children across dozens of countries.
                        </p>

                          <div
                class="row who-we-are-extra-copy"
                id="who-we-are-extra-copy"
                hidden
            >
                <div class="col-lg-12">
                    <div>
                        <p class="body-text">
                            Founded in 2012 to serve the founders and operators of
                            the middle market, Occams delivers expertise and value
                            through a single, integrated model. Our commitment to
                            excellence has made Occams the most decorated
                            middle-market advisory firm in the US, measured by the
                            institutions that independently assess the three things
                            that define excellence: growth, innovation, and culture.
                            Inc. has named Occams to its 5000 fastest-growing
                            companies in America 10 times, the Financial Times has
                            ranked us among the 500 fastest-growing in the Americas
                            6 times, and Fortune has twice recognized us as one of
                            the Most Innovative US Companies. Inc. named Occams as
                            one of the Best Workplaces.  </p>

                        <p class="body-text">What converts that record into results
                            is a way of working we have refined and codified as
                            the Occams Way: a logical and sequential framework of
                            values and principles organized across the three
                            dimensions in which we all operate, the Emotional, the
                            Intellectual, and the Physical. To us, our clients'
                            business is our business. We train ourselves to think as
                            our clients' partners, and we make their goals our own.
                            We work to turn information into insight and insight
                            into intelligence, measured against the only things that
                            matter - tangible results, measurable impact, and
                            durable growth. </p>

                        <div data-who-we-are-expanded-slot></div>
                    </div>
                </div>
            </div>

                        <div class="who-we-are-toggle-wrap">
                            <button
                                class="who-we-are-toggle-btn d-inline-flex align-items-center text-white rounded-pill regular-btn btn-professional cta-medium"
                                type="button"
                                aria-expanded="false"
                                aria-controls="who-we-are-extra-copy"
                                data-who-we-are-toggle
                            >
                                Read More
                            </button>
                        </div>
                        <div
                            data-who-we-are-collapsed-slot
                            hidden
                        ></div>
                    </div>
                </div>
            </div>

            {{-- <div
                class="row who-we-are-extra-copy"
                id="who-we-are-extra-copy"
                hidden
            >
                <div class="col-lg-12">
                    <div>
                        <p class="body-text">
                            Founded in 2012 to serve the founders and operators of
                            the middle market, Occams delivers expertise and value
                            through a single, integrated model. Our commitment to
                            excellence has made Occams the most decorated
                            middle-market advisory firm in the US, measured by the
                            institutions that independently assess the three things
                            that define excellence: growth, innovation, and culture.
                            Inc. has named Occams to its 5000 fastest-growing
                            companies in America 10 times, the Financial Times has
                            ranked us among the 500 fastest-growing in the Americas
                            6 times, and Fortune has twice recognized us as one of
                            the Most Innovative US Companies. Inc. named Occams as
                            one of the Best Workplaces.  </p>

                        <p class="body-text">What converts that record into results
                            is a way of working we have refined and codified as
                            the Occams Way: a logical and sequential framework of
                            values and principles organized across the three
                            dimensions in which we all operate, the Emotional, the
                            Intellectual, and the Physical. To us, our clients'
                            business is our business. We train ourselves to think as
                            our clients' partners, and we make their goals our own.
                            We work to turn information into insight and insight
                            into intelligence, measured against the only things that
                            matter - tangible results, measurable impact, and
                            durable growth. </p>

                        <div data-who-we-are-expanded-slot></div>
                    </div>
                </div>
            </div> --}}
        </div>
    </section>

    <div class="spacing"></div>

    {{-- mission section --}}
    <section class="who-we-are-mission-section">
        <x-global.content-image-block
            sectionTitle="Mission"
            :sectionDescs="$missionDescription"
            :imgPath="asset(
                'assets/images/2026/about/who-we-are-mission.webp',
            )"
            imgAlt="Typical Engagement"
            imagePosition="left"
            contentBackgroundColor="#FFE8DC"
            dividerColor="#F3A889"
        />
    </section>

    <div class="spacing"></div>

  <section>

    <div class="container mb-4">
        <div class="row">
            <div class="col-lg-12">
                <div>
                    <h3 class="heading-3" style="#000">Our Beliefs </h3>
                </div>
            </div>
        </div>
    </div>

        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-4 col-6">
                    <x-global.icon-text-card
                        themecolor='radial-gradient(179.99% 144.7% at 95.53% 100%, #FDC 0%, #FFF 100%);'
                        shadowcolor='rgba(255, 187, 136, 0.5)'
                        iconpath='assets/images/2026/icons/relationship-capital.svg'
                        cardhead='Relationship Capital'
                        cardsubhead='Is the asset that Appreciates'
                    />
                </div>

                 <div class="col-lg-4 col-md-4 col-6">
                    <x-global.icon-text-card
                        themecolor='radial-gradient(226.36% 188.75% at 97.87% 151%, #CDEFFF 0%, #FBFBFB 100%);'
                        shadowcolor='rgba(100, 200, 255, 0.5)'
                        iconpath='assets/images/2026/icons/human-potential.svg'
                        cardhead='Human Potential'
                        cardsubhead='Is the resource worth regenerating'
                    />
                </div>

                 <div class="col-lg-4 col-md-4 col-6">
                    <x-global.icon-text-card
                        themecolor='radial-gradient(179.99% 144.7% at 95.53% 100%, #FDC 0%, #FFF 100%);'
                        shadowcolor='rgba(255, 187, 136, 0.5)'
                        iconpath='assets/images/2026/icons/capital.svg'
                        cardhead='Capital'
                        cardsubhead='Should be held in a form that endures'
                    />
                </div>
            </div>
        </div>
    </section>

    <div
        class="spacing"
        id="mission&value"
    ></div>

    <x-home.about-philosophy-new />

    <div class="spacing"></div>

    {{-- <x-home.about-philosophies /> --}}

    <x-home.about-value />

    <div class="spacing"></div>

    <x-home.about-empowered-team />

    <div class="spacing"></div>

    <x-home.leader-slider />

    <div class="spacing d-none d-md-block"></div>

    <x-home.explore-teams />

    <div class="spacing"></div>

    <x-home.employee-testimonial />

    <div class="spacing"></div>

    <x-home.about-impact />

    <div class="spacing"></div>

@stop

@push('bottom_script')
    <script>
        document.querySelectorAll('img').forEach(function(img) {
            if (img.src.includes('/blog/')) {
                img.src = img.src.replace('/blog/', '/blog-assets/');
            }
        });

        document.querySelectorAll('a[href$=".pdf"]').forEach(function(link) {
            if (link.href.includes('/blog/')) {
                link.href = link.href.replace('/blog/', '/blog-assets/');
            }
        });

        document.querySelectorAll('[data-who-we-are-toggle]').forEach(function(
            button) {
            var target = document.getElementById(button.getAttribute(
                'aria-controls'));
            var buttonWrap = button.closest('.who-we-are-toggle-wrap');
            var collapsedSlot = document.querySelector(
                '[data-who-we-are-collapsed-slot]');
            var expandedSlot = target ? target.querySelector(
                '[data-who-we-are-expanded-slot]') : null;

            if (!target || !buttonWrap || !collapsedSlot || !expandedSlot) {
                return;
            }

            var transitionDuration = 550;
            var transitionTimer;

            button.addEventListener('click', function() {
                var isExpanded = button.getAttribute(
                    'aria-expanded') === 'true';

                window.clearTimeout(transitionTimer);

                if (isExpanded) {
                    target.style.maxHeight = target.scrollHeight + 'px';
                    button.setAttribute('aria-expanded', 'false');
                    button.textContent = 'Read More';

                    requestAnimationFrame(function() {
                        target.classList.remove('is-open');
                        target.style.maxHeight = '0px';
                    });

                    transitionTimer = window.setTimeout(function() {
                        collapsedSlot.parentNode.insertBefore(
                            buttonWrap, collapsedSlot);
                        target.hidden = true;
                        target.style.maxHeight = '';
                    }, transitionDuration);

                    return;
                }

                target.hidden = false;
                expandedSlot.appendChild(buttonWrap);
                button.setAttribute('aria-expanded', 'true');
                button.textContent = 'Read Less';

                requestAnimationFrame(function() {
                    target.classList.add('is-open');
                    target.style.maxHeight = target.scrollHeight + 'px';
                });

                transitionTimer = window.setTimeout(function() {
                    if (button.getAttribute('aria-expanded') === 'true') {
                        target.style.maxHeight = 'none';
                    }
                }, transitionDuration);
            });
        });
    </script>
@endpush
