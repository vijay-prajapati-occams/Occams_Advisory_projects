@extends('layouts.new-layout')

@section('title', 'Partner with Occams')

@section('meta_description', '')

@section('meta_keywords', '')


@push('top_css')
    <style>
        .clients-we-serve p {
            color: #1B2332;
        }

        .partner-info-card {
            border-radius: 18px;
            padding: 42px 46px;
            height: 100%;
        }

        .partner-info-card--plain {
            background: #FDE5D8;
        }

        .partner-info-card--fear {
            background: #D9F3FE;
        }

        .partner-info-card h1 {
            color: #1B2332;
            margin-bottom: 14px;
        }

        .partner-info-card__line {
            width: 64%;
            height: 1px;
            background: #F7B99A;
            margin-bottom: 18px;
        }

        .partner-info-card p {
            color: #464C57;
            margin-bottom: 0;
        }

        .partner-info-row {
            margin-top: 40px;
        }

        @media (min-width: 992px) {
            .snippet-text {
                padding: 0px 100px;
            }
        }

        @media (max-width: 991px) {
            .partner-info-card {
                padding: 30px 24px;
            }

        }
    </style>
@endpush

@section('content')

    @php
        $howWeWorkItems = [
            [
                // 'index' => '01',
                'sectionId' => 'accounting-tax-firms',
                'title' => 'Accounting and tax firms',
                'description' =>
                    'Your clients outgrow the annual return. They need advisory, capital, a transaction handled, or specialty credits your firm is not positioned to pursue, and the moment they need it is the moment a larger firm starts circling. We take the subordinate role on the work you send us, protect the compliance relationship that is rightfully yours, and frequently surface value, an unclaimed R&D credit, a recovery your client never knew existed, that makes you look prescient for having made the introduction. The client stays yours. The credit becomes a reason they are grateful to you.',
                'imagePath' => '/assets/images/2026/partner/accounting.webp',
                'imageAlt' => 'Accounting and tax firms',
            ],
            [
                // 'index' => '02',
                'sectionId' => 'ma-corporate-attorneys',
                'title' => 'M&A and corporate attorneys',
                'description' =>
                    'Your client decides to sell, and you can see what they cannot: the business is not ready, and a rushed process will cost them millions in a discounted multiple. Preparation is not what counsel is retained to build, but it is exactly what determines the outcome of the deal you will paper. We do the readiness work and the financial architecture in the twelve to thirty-six months before a transaction; you keep the legal mandate and deliver your client to the table in a position of strength rather than exposure. The deal is cleaner, the client is better served, and your role is enhanced, not diminished.',
                'imagePath' => '/assets/images/2026/partner/manda.webp',
                'imageAlt' => 'M&A and corporate attorneys',
            ],
            [
                // 'index' => '03',
                'sectionId' => 'wealth-advisors-rias',
                'title' => 'Wealth advisors and registered investment advisors',
                'description' =>
                    'You manage the wealth. But the operating company that produced it, the one your client still runs, sits outside what a wealth practice can touch, and your client’s hardest questions are increasingly about that business, not the portfolio. We provide the fractional CFO leadership, the operating discipline, and the family-office coordination your client needs, delivered alongside you and never in competition with the investment relationship at the center. You become the advisor who can help with everything, because you brought in the firm that handles what you do not.',
                'imagePath' => '/assets/images/2026/partner/wealth-advisor.webp',
                'imageAlt' => 'Wealth advisors and registered investment advisors',
            ],
            [
                // 'index' => '04',
                'sectionId' => 'commercial-bankers-lenders',
                'title' => 'Commercial bankers and lenders',
                'description' =>
                    'Your borrower cannot qualify, or cannot stay in covenant, or is not ready for the next facility, and the gap is financial discipline the business has never had. We do the readiness work, build the lender-friendly reporting, and hand the relationship back to the bank, stronger and more bankable than before. You keep the client, you reduce your risk, and you are the banker who helped them get to yes.',
                'imagePath' => '/assets/images/2026/partner/commercial.webp',
                'imageAlt' => 'Commercial bankers and lenders',
            ],
            [
                // 'index' => '05',
                'sectionId' => 'business-brokers-lower-middle-market-bankers',
                'title' => 'Business brokers and lower-middle-market bankers',
                'description' =>
                    'Your client wants to go to market, but the business will not survive a quality-of-earnings review, and you know a premature process invites discounting. We handle the pre-transaction cleanup and support the sell-side work without ever competing for your mandate. The business commands a better number, the process runs cleaner, and the relationship and the fee remain yours.',
                'imagePath' => '/assets/images/2026/partner/business-brokers.webp',
                'imageAlt' => 'Business brokers and lower-middle-market bankers',
            ],
            [
                // 'index' => '06',
                'sectionId' => 'sponsors-private-equity-platforms',
                'title' => 'Sponsors and private equity platforms',
                'description' =>
                    'Your portfolio company needs operating discipline, a fractional CFO bench, or corporate-development support across the board, and building that capability in-house is slow and expensive. We become an extension of the platform, deployed where the value is, sized to the portfolio rather than to a single engagement, so the operating improvement shows up in the eventual exit multiple.',
                'imagePath' => '/assets/images/2026/partner/sponsors.webp',
                'imageAlt' => 'Sponsors and private equity platforms',
            ],
            [
                // 'index' => '07',
                'sectionId' => 'trade-affinity-organizations-connectors',
                'title' => 'Trade and affinity organizations, and individual connectors',
                'description' =>
                    'Associations and networks whose members are the businesses we serve, and individuals, consultants, former executives, and operators, whose relationships and audiences align with our work, and who want a credible, rewarding, and reputationally safe way to make an introduction that reflects well on them. The introduction enhances your standing with your own community, because the firm you sent them to was worthy of it.',
                'imagePath' => '/assets/images/2026/partner/trade-and-affinity.webp',
                'imageAlt' => 'Trade and affinity organizations, and individual connectors',
            ],
        ];

        $whatYouReceiveItems = [
            [
                'title' => 'Economics that honor the value of an introduction.',
                'body' =>
                    'A good introduction is not a one-time event. It is the beginning of a relationship that can last a decade, and your reward should reflect that. Partners earn a recurring share of fees across the entire life of the client relationship, not a single finder’s payment that ends the moment the first engagement does. As the client grows, returns for new work, and expands into engagements neither of you imagined at the outset, your share continues. The program is tiered, from Bronze through Platinum, and the economics improve as the relationship deepens and your introductions compound, so a partner who sends us their second, third, and tenth client is rewarded as the genuine channel they have become. We discuss the specifics openly with every prospective partner, because the economics of a real partnership belong in a direct conversation between people who intend to work together, not in fine print designed to be skimmed.',
                'tone' => 'orange',
            ],
            [
                'title' => 'The relationship stays yours, by design.',
                'body' =>
                    'This is worth stating twice, because it is the heart of the matter. We protect the relationship you refer to with the same seriousness we bring to work itself. No cross-selling around you. No quiet migration of the client toward us. No erosion of the trust you spent years building. When the engagement ends, your client is still your client, and they think more of you for the introduction. We have built our entire reputation in the channel on this single promise, and we guard it accordingly, because a partner program that breaks it once has broken it forever.',
                'tone' => 'blue',
            ],
            [
                'title' => 'Your client is served by a firm worthy of your name.',
                'body' =>
                    'When you introduce a client, you are lending us the credibility you have spent a career accumulating. We treat that as the most serious thing a partner can entrust to us. Your client is served by senior people with genuine operating experience, people who have built and run and sold businesses, not a junior bench learning on your client’s account, and they are supported by the same applied-intelligence platform and codified discipline that stand behind every Occams engagement. The introduction reflects well on you because the work is excellent. That is the only durable way a referral relationship survives: the firm has to be good enough that sending a client to it makes the referrer look wise.',
                'tone' => 'orange',
            ],
            [
                'title' => 'One firm behind you, not a fragmented handoff.',
                'body' =>
                    'When you refer a client to a single specialist, you solve one problem and create a new risk: that the next need sends your client searching again, somewhere you cannot see. When you refer to Occams, you are introducing your client to a firm that can serve the entire arc of a business life. The same firm that resolves a tax recovery can later prepare the business for sale, raise its growth capital, place its payments infrastructure, deploy its intelligence systems, and steward the founder’s wealth after the exit. For you, that means a single introduction can keep generating value for years, across needs you never had to anticipate, all of it traceable to the relationship you started.',
                'tone' => 'blue',
            ],
            [
                'title' => 'A real relationship, not a portal and a silence.',
                'body' =>
                    'Most partner programs fail the same way: they recruit a professional with enthusiasm, sign the agreement, and then disappear, leaving the partner to navigate a login screen and a help desk. Ours is built to do the opposite. Active partners work with a named person whose explicit responsibility is your success in the program, your onboarding, your enablement, the joint development of specific opportunities, and the steady contact that turns a single introduction into a lasting and productive channel. We measure ourselves not on how many partners we sign, but on how many of them we help succeed, because a partner who refers once and never again is a partner we failed.',
                'tone' => 'orange',
            ],
        ];

    @endphp


    <x-capabilities.banner-updated eyebrow="PARTNER PROGRAM" headline="Partner with <br> Occams" subheadline=""
        description="Extend what you offer the people who trust you, without giving up the relationship."
        backgroundImage="{{ asset('assets/images/2026/capabilities-banner.webp') }}" />

    <div class="spacing"></div>
    <section>
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="clients-we-serve">
                        <h1 class="heading-3">Our Best Clients were Introduced by You – Our Referral Partners</h1>

                        <p class="body-text">You are a particular kind of professional we have come to know well over
                            fourteen years. You are good at what you do, may be the best in your lane. Precisely because you
                            are good, your clients keep walking you to the limits of what you are built to provide. You are
                            the accountant who has filed a client’s returns for nine years and watch that client get an
                            unsolicited offer for the business and realizes the conversation has just moved somewhere the
                            engagement letter never was designed to go. You are the attorney who has protected a founder
                            through every contract and now see the founder decide to sell. You know that the company is not
                            ready, but readiness is not what you are retained to build. You are the wealth advisor managing
                            a family’s liquid net worth fielding a question about the operating company that created the
                            wealth in the first place. You may not have the complete answer because no wealth practice is
                            structured to give one.</p>

                        <p class="body-text">These are not setbacks. They are the natural limits of specialization, and
                            every serious professional lives with them. The question is only what you do when a client
                            arrives at your limit, because that moment is more consequential than it first appears. Handled
                            well, it deepens the client’s trust in you and gives you a new way to be valuable. Handled
                            poorly, or not at all, it is the moment a relationship you spent years building quietly begins
                            to belong to someone else.</p>
                        <p class="body-text"><i>This page is about <b>that moment,</b> and about a different way to meet
                                it.</i>
                        </p>
                    </div>

                </div>
            </div>
            <div class="row g-4 partner-info-row">

                <div class="col-lg-6 col-md-6 col-sm-12">
                    <div class="partner-info-card partner-info-card--fear partnership-program">
                        <h1 class="heading-lite">Your Concern about Referring over Your Client </h1>
                        <div class="partner-info-card__line"></div>
                        <p class="body-text">When you introduce a client to another firm, you are taking a risk that has
                            almost nothing to do with fees. You are betting your own credibility on someone else’s work, and
                            you are exposing the relationship you depend on to a firm that, in most arrangements, has every
                            incentive to keep the client for itself. The slow erosion of a relationship you built over a
                            decade, set in motion by a single well-meaning introduction. That fear is rational, and it is
                            the single largest reason good professionals keep quiet at exactly the moment their client most
                            needs them to speak.</p>
                        <br>
                        <p class="body-text">We built the entire program around removing that fear, structurally, not
                            rhetorically. We take the work you refer. We serve it to the standard our name depends on. And
                            we return the client to you, with the relationship that matters left exactly where it was: with
                            you. We do not compete for the relationship that makes you valuable. When the work is finished,
                            your client thinks more of you for having sent them somewhere excellent, and you are the one
                            they thank. That is not a courtesy we extend. It is the load-bearing principle the program is
                            built on.</p>
                    </div>
                </div>

                 <div class="col-lg-6 col-md-6 col-sm-12">
                    <div class="partner-info-card partner-info-card--plain why-this-is-plainly">
                        <h1 class="heading-lite">The Partnership Premise</h1>
                        <div class="partner-info-card__line"></div>
                        <p class="body-text">Most of the businesses we are privileged to advise come to us by introduction,
                            from a professional who reached the limit of their own service and chose to bring their client
                            to us rather than lose them to another firm. That is not a happy accident of how Occams grew. It
                            is the architecture we built Occams on. It reflects a conviction we hold, that in a market
                            crowded with advisors who acquire clients by spending money, the most valuable client is still
                            the one who arrives because someone they trust introduced you.</p>
                        <br>
                        <p class="body-text">We built a partner program to make that introduction deliberate, protected, and
                            genuinely rewarding, for the professional who makes it, for the client who receives it, and for
                            us. If you are a CPA, an attorney, a wealth advisor, a commercial banker, a broker, a sponsor,
                            or an operator with relationships you have spent a career earning, what follows is an invitation
                            to extend what you can offer the people who rely on you, and to be rewarded for it, without
                            surrendering the thing that made you valuable to them in the first place.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="spacing"></div>


    {{-- Who we partner with   --}}

    <div class="container mb-4">
        <div class="row">
            <div class="col-lg-12">
                <div class="text-center">
                    <h1 class="heading-3">Who we partner with</h1>
                    <p class="snippet-text body-text">We are deliberately selective because the program’s strength is the
                        quality of the people inside it, and
                        because an introduction is only as good as the judgment behind it. We build lasting relationships
                        with a
                        focused set of professionals whose clients sit squarely in the middle market we were built to serve.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <x-how-we-work.how-we-work-card :items="$howWeWorkItems" />

    {{-- Who we partner with ends --}}


    <div class="spacing"></div>

    {{-- what you receive section --}}

    <div class="container mb-4">
        <div class="row">
            <div class="col-lg-12">
                <div class="text-center">
                    <h1 class="heading-3">What you receive</h1>
                    <p class="snippet-text body-text">A partnership with Occams is built to reward you on every dimension
                        that matters: the economic, the professional, and the reputational standing you hold with the people
                        who trust you.</p>
                </div>
            </div>
        </div>
    </div>

    <x-global.card-stack-text-only
        sectionId="what-you-receive"
        :items="$whatYouReceiveItems"
    />

    <div class="spacing"></div>


    {{-- how it work --}}
    <x-global.time-line-vertical title="How it works"
        subtitle="The path into the program is intentionally simple, because the relationship matters more than the paperwork, and trust is not built through forms"
        :items="[
            [
                'step' => 'Step 1',
                'title' => 'A first conversation.',
                'body' =>
                    'We begin with a discussion, not a contract. We want to understand your practice, the clients you serve, and the moments where an introduction would genuinely help them, and we want you to understand precisely how we work, what we protect, and where we draw our lines. If the fit is not right, we will tell you so directly, and we will mean it. We would rather have fewer partners we serve well than many we serve carelessly.',
                'tone' => 'peach',
                'side' => 'left',
            ],
            [
                'step' => 'Step 2',
                'title' => 'A clear and honest agreement.',
                'body' =>
                    'If there is a fit, we put the relationship on explicit terms: how introductions are made and tracked, how the work is handled, how your client relationship is protected, and how and when you are paid. Nothing is left to assumption, because the entire program depends on trust, and trust depends on clarity.',
                'tone' => 'blue',
                'side' => 'right',
            ],
            [
                'step' => 'Step 3',
                'title' => 'Onboarding and enablement.',
                'body' =>
                    'We make sure you, and where relevant your team, can recognize the precise moments when an Occams introduction would serve a client well, an unclaimed credit hiding in plain sight, a business approaching a transaction it is not ready for, a borrower who needs discipline to qualify. We give you the language and the support to make that introduction with confidence, so it feels like an extension of your own counsel rather than a handoff.',
                'tone' => 'blue',
                'side' => 'left',
            ],
            [
                'step' => 'Step 4',
                'title' => 'The introduction, and the work.',
                'body' =>
                    'When the moment arrives, you make a warm introduction, and we take it from there: keeping you informed at whatever level you prefer, doing the work to the standard our name depends on, and returning your client to you stronger than we found them. You are never in the dark, and you are never displaced.',
                'tone' => 'peach',
                'side' => 'right',
            ],
            [
                'step' => 'Step 5',
                'title' => 'A relationship that compounds.',
                'body' =>
                    'As the introductions accumulate and the trust deepens, the relationship advances through the tiers, the economics strengthen, and what began as a single referral becomes a durable and meaningful channel of value, for your practice and for ours. The best partner relationships we have are years old and still growing, and they began exactly this way: with one professional, one client, and one introduction that proved we were worthy of the next.',
                'tone' => 'peach',
                'side' => 'left',
            ],
        ]" />

    {{-- <div class="spacing"></div> --}}

    <section>
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div>
                        <h1 class="heading-3">The standard behind the invitation</h1>
                        <p class="body-text">In the end, a partnership is only as good as the firm behind it, and this is
                            where we ask to be
                            judged most rigorously. Occams Advisory is the most decorated middle-market advisory firm in the
                            United States, recognized for its growth, its innovation, and the strength of its culture by the
                            institutions that assess such things independently and have no reason to flatter us. When you
                            stand behind us, you are standing behind a firm engineered, deliberately and over fourteen
                            years, to make you look as good as the trust your clients have placed in you.</p>
                        <br>
                        <p class="body-text">
                            We do not partner with everyone, and we make no pretense that the program suits every
                            professional. But for those whose clients live in the middle market, whose introductions deserve
                            to be honored rather than exploited, and who have been looking for a partner that will protect
                            the relationships they have spent a career building, the invitation is genuine, and it is
                            open.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="spacing"></div>

@stop

@push('bottom_script')
@endpush
