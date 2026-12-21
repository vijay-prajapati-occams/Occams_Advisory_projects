@extends('layouts.new-layout')

@section('title', 'Career | Occams Advisory')

@section('meta_description', '')

@section('meta_keywords', '')

@push('top_css')
    <style>
        .career-banner {
            background-image: url("./assets/images/career/career-banner.webp");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .north-star-main-box {
            background: #FFE8DC;
            border-radius: 2.5rem;
            padding: 40px;
            align-items: center;
        }

        .north-star-main-box p {
            margin-bottom: 0px;
            padding-bottom: 0px;
            letter-spacing: 0.06875rem;
        }

        .north-star-main-box .col-lg-6:first-child > div {
            overflow: hidden;
            border-radius: 1.25rem;
        }

        .north-star-main-box .col-lg-6:first-child img {
            transform: scale(1);
            transition: transform 0.5s ease;
        }

        .north-star-main-box .col-lg-6:first-child > div:hover img {
            transform: scale(1.06);
        }

        .carrer-gal h5 {
            color: #000;
        }

        .carrer-gal img {
            border-radius: 1.25rem;
        }

        .career-gallery-first-box {
            display: flex;
            flex-direction: column;
            gap: 20px;
            overflow: hidden;
            border-radius: 1.25rem;
        }

        .career-gallery-first-box>div:has(img) {
            overflow: hidden;
            border-radius: 1.25rem;
        }

        .career-gallery-first-box img {
            transform: scale(1);
            transition: transform 0.45s ease;
        }

        .career-gallery-first-box>div:has(img):hover img {
            transform: scale(1.06);
        }

        .inner-purpose-box {
            position: absolute;
            bottom: 0px;
            padding: 0px 14px 14px 14px;
        }

        .inner-purpose-box h5 {
            color: #fff;
        }

        .inner-purpose-box p {
            color: #fff;
            margin-bottom: 0px;
        }

        .card-slide {
            transition: all 1s ease-in-out;
        }

        .card-slide.active {
            background-color: #DCF5FF;
            /* border-bottom: 5px solid #ff6600; */
            border-radius: 1.25rem;
            transition: all .1s ease-in-out;
            position: relative;
            overflow: hidden;
            height: 150px;
        }

        .card-slide.active::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            height: 4px;
            width: 0%;
            background-color: #ff6600;
            animation: borderProgress 4s linear forwards;
        }

        @keyframes borderProgress {
            from {
                width: 0%;
            }

            to {
                width: 100%;
            }
        }


        .card-slide.inactive {
            background-color: #f8f9fa;
            border: none;
            border-radius: 1.25rem;
            height: 100% !important;
            transition: all 1s ease-in-out;
        }


        .arrow-btn:disabled {
            opacity: 0.3;
            cursor: not-allowed;
        }

        .slider-left-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-right: 60px;
        }

        .slider-button-box {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .career-awards {
            background-color: #FEF5F0;
            padding: 60px 0px;
        }


        #working-at-occams {
            background-color: #DCF5FF;
            padding: 40px 0px;
        }


        .career-awards-img-box {
            background: white;
            border-radius: 0.75rem;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px;
            margin-bottom: 20px;
            border: 1px solid #D3D3D3;
            transition: all 0.3s ease-in-out;
            height: 150px;
        }

        .career-awards-img-box:hover {
            transform: scale(1.03);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.08);
        }

        .award-img {
            max-height: 100%;
            object-fit: contain;
        }

        .tall-img {
            height: 88px;
        }

        .small-img {
            height: 45px;
        }

        .career-awards-img-box:hover img {
            transform: scale(1.04);
            transition: all 0.3s ease-in-out;
        }

        .working-card {
            border-radius: 0.75rem;
            background: #FFF;
            box-shadow: 0px 10px 15px 0px rgba(0, 0, 0, 0.03);
            padding: 40px 27px 30px 40px;
            height: 100%;
            transition: all 0.3s ease-in-out;
        }

        .working-card:hover {
            transform: scale(1.04);
        }

        .working-card:hover img {
            transform: rotateY(180deg);
            transition: all .5s ease-in-out;

        }

        .working-card img {
            transition: all 0.5s ease-in-out;
        }

        .working-card p {
            margin-bottom: 0px;
            padding-bottom: 0px;
        }

        .working-card h1 {
            padding: 16px 0px;
            margin-bottom: 0px;
        }

        .working-at-occams-head {
            margin-bottom: 40px;
        }

        .north-star-cta-box {
            display: flex;
            justify-content: flex-start;
            gap: 20px;
            margin-top: 20px;
        }


        .occams-edge-head h1 {
            margin-bottom: 10px;
        }

        .occams-edge-head p {
            padding: 0px 120px;
            color: #667085;
            margin-bottom: 32px;
        }

        .occams-edge-subtitle {
            max-width: 980px;
            margin: 0 auto;
        }

        .occams-edge-subtitle h2,
        .occams-edge-subtitle h3,
        .occams-edge-subtitle p {
            margin-bottom: 0;
        }

        .occams-edge-subtitle h2 {
            margin-bottom: 10px;
        }

        .occams-edge-subtitle p {
            color: #222;
        }

        .occams-edge-awards-title {
            margin-bottom: 1.875rem;
        }

        .occams-edge-awards-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px 18px;
        }

        .occams-edge-awards-row-span {
            grid-column: 1 / -1;
        }

        .occams-edge-awards-inner-box-content {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .occams-edge-awards-inner-box-content.is-centered {
            justify-content: center;
            width: 100%;
            text-align: center;
        }

        .occams-edge-awards-inner-box-content h6 {
            margin-bottom: 0px;
            line-height: 1.45;
        }

        .occams-edge-awards-inner-box {
            border-radius: 0.75rem;
            padding: 12px 8px;
            transition: all .2s ease;
            cursor: default;
            min-height: 94px;
            display: flex;
            align-items: center;
        }

        .occams-edge-awards-inner-box:hover {
            transform: translateY(-2px);
            /* box-shadow: 0px 10px 24px rgba(0, 0, 0, 0.06); */
            box-shadow: 1px 9px 20px 1px #f36b212e;
            cursor: default;
        }

        .occams-edge-awards-inner-box.is-peach {
            background: #FEE5D8;
        }

        .occams-edge-awards-inner-box.is-blue {
            background: #D8F1FF;
        }

        .occams-edge-awards-inner-box img {
            width: 34px;
            height: 34px;
            flex-shrink: 0;
        }

        #cardContainer p {
            line-height: normal !important;
        }


        .location-card {
            border: 1px solid #d8d8d8;
            border-radius: 16px;
            padding: 40px 36px;
            background: #fff;
            height: 100%;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .location-card-country {
            color: #111425;
            margin-bottom: 2px;
        }

        .location-card-city {

            margin-bottom: 12px;
        }

        .location-card-address {

            color: #444;

            flex: 1;
            margin-bottom: 24px;
        }

        .location-card .orange_button {
            display: inline-block;
            width: auto;
            align-self: flex-start;
        }
        .the-occams-way {
            padding-bottom: 3.125rem;
        }

        @media (max-width: 767px) {
            .location-card {
                padding: 28px 24px;
            }

            .occams-edge-head p {
                padding: 0;
            }

            .occams-edge-awards-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .occams-edge-awards-row-span {
                grid-column: auto;
            }

            .occams-edge-awards-title {
                margin: 32px 0 22px;
            }


        }

        @media (max-width: 991px) {

            .occams-edge-head p {
                padding: 0 40px;
            }
        }

        @media screen and (min-width:0px) and (max-width:598px) {
            .new-color {
                text-align: left !important;
            }
        }

         .occams-edge-awards-inner-box-content.is-centered{
            text-align: left;
         }

        #people-priorities {
            background-color: #F7F7F7;
            padding: 50px 0px;
        }

        @media screen and (min-width: 0px) and (max-width: 598px) {
            .north-star-main-box {
                padding: 40px 0px !important
            }
        }
    </style>
@endpush

@section('content')

    {{-- Hero section  --}}

    <section class="career-banner">
        <div class="container">
            <div class="row">
                <div class="col-md-12 col-lg-6">
                    <div class="banner-title-box">
                        <h1 class="heading-2 ">Recognizing Potential. Driving Results. Creating Impact. </h1>
                        <p class="body-text text-white my-3">At Occams, our people are at the heart of everything we do. We
                            believe in helping each person
                            grow in a way that supports both their career goals and our company’s vision. That’s how we
                            attract great talent, keep them engaged, and create lasting value for everyone. </p>
                        <div class="">
                            <a href="{{ url('career/find-a-job') }}" target="_blank"
                                class="d-inline-flex align-items-center text-white rounded-pill regular-btn btn-professional cta-medium">
                                Find a Job
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Hero section  ends --}}



    <div class="mobile-space d-none d-lg-block d-md-block   "></div>

    {{-- The HCMI North Star  --}}

    <section class="section" id="north-star">
        <div class="container">
            <div class="row north-star-main-box ">
                <div class="col-lg-6 col-md-5">
                    <div>
                        <img class="img-fluid" src="./assets/images/2026/north-star.webp" alt="north star">
                    </div>
                </div>
                <div class="col-lg-6 col-md-7">
                    <div>
                        <h3 class="heading-4">Our Guiding Belief:</h3>
                        <h1 class="heading-2 py-lg-3">The HCMI North Star </h1>
                        <p style="color: #2E2E2E" class="body-text-1">We work side by side with our people to help them reach their full
                            potential, making sure their
                            career paths are clearly connected to where Occams is heading. This belief is behind everything
                            we do, from how we lead and collaborate to how we innovate and move forward. </p>
                        <div class="north-star-cta-box">
                            <a href="{{ url('career/find-a-job') }}"
                                class="cta-medium d-inline-flex align-items-center text-white rounded-pill regular-btn btn-professional">
                                Find a Job</a>

                            <a href="{{ url('who-we-are#our-values') }}" target="_blank"
                                class="d-inline-flex align-items-center rounded-pill regular-btn btn-professional cta-medium"
                                style="background:#ffffff !important; color:#000000 !important; border:2px solid transparent; box-sizing:border-box;">
                                Our Values
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- The HCMI North Star ends --}}

    {{-- <div class="spacing"></div> --}}
    <div class="spacing"></div>

    {{-- slider section   --}}

    <x-home.career-how-we-work />

    {{-- slider section ends  --}}
    <div class="spacing"></div>

    {{-- Our People Priorities  section  --}}

    <section class="section" id="people-priorities">
        <div class="container">
            <div class="row">
                <div class="col-md-12 the-occams-way text-center home-globally">
                    <h1 class="heading-3">
                        <span class="new-col aos-init aos-animate" data-aos="zoom-in-up" data-aos-duration="1000">Our
                            People Priorities </span>
                    </h1>
                    <p style="margin-bottom: 0px;" class=" caption-2 aos-init aos-animate" data-aos="zoom-in-up" data-aos-duration="1000"
                        data-aos-delay="250">Here’s what we focus on to make Occams a place where people thrive</p>
                </div>
            </div>
        </div>

        {{-- for desktop  --}}
        <div class="container d-none d-lg-block">
            <div class="row carrer-gal ">
                <div class="col-lg-3 col-md-6 col-6">
                    <div class="career-gallery-first-box " data-aos="zoom-in-up" data-aos-duration="1500">
                        <div style="position:relative;">
                            <div class="career-gallery-inner-box-first">
                                <img class="img-fluid" src=".//assets/images/2026/career/purpose.webp" alt="">
                            </div>
                            <div class="inner-purpose-box">
                                <h5 class="heading-plus">Purpose</h5>
                                <p class="body-text-2">Everyone should know why their work matters — to themselves, their
                                    team, and our business. </p>
                            </div>
                        </div>
                        <div>
                            <img class="img-fluid" src="./assets/images/2026/career/clear-focus.webp" alt="">
                        </div>

                        <div>
                            <h5 class="heading-plus">Clear Focus</h5>
                            <p class="body-text-2">We make sure people understand what’s most important and how they can
                                contribute.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-6">
                    <div class="career-gallery-first-box career-gallery-inner-box-second" data-aos="zoom-in-up"
                        data-aos-duration="1500" data-aos-delay="150">
                        <div style="position: relative;">
                            <img class="img-fluid" src=".//assets/images/2026/career/lean-structure.webp" alt="">
                            <div class="inner-purpose-box">
                                <h5 class="heading-plus">Lean Structure</h5>
                                <p class="body-text-2">No layers for the sake of it. We keep things flat, efficient, &
                                    agile.  </p>
                            </div>
                        </div>
                        <div class="relative" style="position: relative;">
                            <img class="img-fluid" src="./assets/images/2026/career/quick-smart-decision.webp"
                                alt="">
                            <div class="inner-purpose-box">
                                <h5 class="heading-plus">Quick, Smart Decisions</h5>
                                <p class="body-text-2">We act with a bias for action. We base decisions on data and facts,
                                    not just opinions. </p>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="col-lg-3 col-md-6 col-6">
                    <div class="career-gallery-first-box career-gallery-inner-box-third" data-aos="zoom-in-up"
                        data-aos-duration="1500" data-aos-delay="200">
                        <div style="position: relative;">
                            <img class="img-fluid" src="./assets/images/2026/career/aways-learning.webp" alt="">
                            <div class="inner-purpose-box">
                                <h5 class="heading-plus">Always Learning</h5>
                                <p class="body-text-2">Continuous learning is our default mode. We learn by doing, sharing,
                                    and improving continuously.</p>
                            </div>
                        </div>
                        <div>
                            <img class="img-fluid" src="./assets/images/2026/career/talent-is-everything.webp"
                                alt="">
                        </div>
                        <div>
                            <h5 class="heading-plus">Talent Is Everything</h5>
                            <p class="body-text-2">We invest in people, especially in the roles that matter most to our
                                success. </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-6">
                    <div class="career-gallery-first-box career-gallery-inner-box-fouth" data-aos="zoom-in-up"
                        data-aos-duration="1500" data-aos-delay="250">
                        <div style="position: relative;">
                            <img class="img-fluid" src="./assets/images/2026/career/culture-that-matters.webp"
                                alt="">

                            <div class="inner-purpose-box">
                                <h5 class="heading-plus">Culture That Matters</h5>
                                <p class="body-text-2">We move quickly, focus on value creation, keep our people  at the
                                    center, and treat each other with respect and appreciation. </p>
                            </div>
                        </div>
                        <div>
                            <h5 class="heading-plus">Connected Thinking</h5>
                            <p class="body-text-2">We build partnerships across teams, functions, and ecosystems to help
                                everyone succeed. </p>
                        </div>
                        <div style="position: relative;">
                            <img class="img-fluid" src="./assets/images/2026/career/technology-with-purpose.webp"
                                alt="">
                            <div class="inner-purpose-box">
                                <h5 class="heading-plus">Technology with Purpose</h5>
                                <p class="body-text-2">We treat data as a core business asset — it guides our decisions,
                                    our growth, and our innovation. </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        {{-- for tablet and mobile  --}}
        <div class="container d-block d-md-block d-lg-none">
            <div class="row carrer-gal ">
                <div class="col-md-6 col-6">
                    <div class="career-gallery-first-box " data-aos="zoom-in-up" data-aos-duration="1500">
                        <div style="position:relative;">
                            <div class="career-gallery-inner-box-first">
                                <img class="img-fluid" src=".//assets/images/2026/career/purpose.webp" alt="">
                            </div>
                            <div class="inner-purpose-box">
                                <h5 class="heading-plus">Purpose</h5>
                                <p class="body-text-2">Everyone should know why their work matters — to themselves, their
                                    team, and our business. </p>
                            </div>
                        </div>
                        <div>
                            <img class="img-fluid" src="./assets/images/2026/career/clear-focus.webp" alt="">
                        </div>
                        <div>
                            <h5 class="heading-plus">Clear Focus</h5>
                            <p class="body-text-2">We make sure people understand what’s most important and how they can
                                contribute.</p>
                        </div>

                        <div style="position: relative;">
                            <img class="img-fluid" src="./assets/images/2026/career/aways-learning.webp" alt="">
                            <div class="inner-purpose-box">
                                <h5 class="heading-plus">Always Learning</h5>
                                <p class="body-text-2">Continuous learning is our default mode. We learn by doing, sharing,
                                    and improving continuously.</p>
                            </div>
                        </div>
                        <div>
                            <img class="img-fluid" src="./assets/images/2026/career/talent-is-everything.webp"
                                alt="">
                        </div>
                        <div>
                            <h5 class="heading-plus">Talent Is Everything</h5>
                            <p class="body-text-2">We invest in people, especially in the roles that matter most to our
                                success. </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-6">
                    <div class="career-gallery-first-box career-gallery-inner-box-second" data-aos="zoom-in-up"
                        data-aos-duration="1500" data-aos-delay="150">
                        <div style="position: relative;">
                            <img class="img-fluid" src=".//assets/images/2026/career/lean-structure.webp" alt="">
                            <div class="inner-purpose-box">
                                <h5 class="heading-plus">Lean Structure</h5>
                                <p class="body-text-2">No layers for the sake of it. We keep things flat, efficient, &
                                    agile.  </p>
                            </div>
                        </div>
                        <div class="relative" style="position: relative;">
                            <img class="img-fluid" src="./assets/images/2026/career/quick-smart-decision.webp"
                                alt="">
                            <div class="inner-purpose-box">
                                <h5 class="heading-plus">Quick, Smart Decisions</h5>
                                <p class="body-text-2">We act with a bias for action. We base decisions on data and facts,
                                    not just opinions. </p>
                            </div>
                        </div>
                        <div style="position: relative;">
                            <img class="img-fluid" src="./assets/images/2026/career/culture-that-matters.webp"
                                alt="">
                            <div class="inner-purpose-box">
                                <h5 class="heading-plus">Culture That Matters</h5>
                                <p class="body-text-2">We move quickly, focus on value creation, keep our people  at the
                                    center, and treat each other with respect and appreciation. </p>
                            </div>
                        </div>
                        <div>
                            <h5 class="heading-plus">Connected Thinking</h5>
                            <p class="body-text-2">We build partnerships across teams, functions, and ecosystems to help
                                everyone succeed. </p>
                        </div>
                        <div style="position: relative;">
                            <img class="img-fluid" src="./assets/images/2026/career/technology-with-purpose.webp"
                                alt="">
                            <div class="inner-purpose-box">
                                <h5 class="heading-plus">Technology with Purpose</h5>
                                <p class="body-text-2">We treat data as a core business asset — it guides our decisions,
                                    our growth, and our innovation. </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Our People Priorities  section ends --}}

    <div class="spacing"></div>

    {{-- occams edge  --}}

    <section class="section" id="occams-edge">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center home-globally occams-edge-head">
                    <h1 class="heading-3">
                        <span class="new-col aos-init aos-animate" data-aos="zoom-in-up" data-aos-duration="1000">The Occams Edge</span>
                    </h1>
                    <p class="para_cal caption-2 aos-init aos-animate" data-aos="zoom-in-up" data-aos-duration="1000"
                        data-aos-delay="250">At Occams we are creating a place where ideas are encouraged, growth is
                        supported, and people could do meaningful work that creates lasting impact.</p>
                    <div class="occams-edge-subtitle">
                        <h3 class="headline-h6">Celebrating the Journey, We Built Together</h3>
                        <p class="page-nav">Every Recognition Has a Story Behind It. And every story begins with the
                            people who built it.</p>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12 text-center">
                    <h3 class="headline-h6  occams-edge-awards-title">Some of our most recent accolades:</h3>
                </div>
                <div class="col-lg-12">
                    <div class="occams-edge-awards-grid">
                        <div class="occams-edge-awards-inner-box is-peach">
                            <div class="occams-edge-awards-inner-box-content">
                                <img src="./assets/images/career/trophy.svg" alt="trophy icon">
                                <h6 class="page-nav">Financial Times Americas Fastest-Growing Companies - Ranked #60,
                                    recognized across 2020-2023, 2025, and 2026</h6>
                            </div>
                        </div>
                        <div class="occams-edge-awards-inner-box is-peach">
                            <div class="occams-edge-awards-inner-box-content">
                                <img src="./assets/images/career/trophy.svg" alt="trophy icon">
                                <h6 class="page-nav">Inc. Best Workplaces 2025 - Recognized for culture, clarity,
                                    trust, and purpose</h6>
                            </div>
                        </div>
                        <div class="occams-edge-awards-inner-box is-blue">
                            <div class="occams-edge-awards-inner-box-content">
                                <img src="./assets/images/career/trophy.svg" alt="trophy icon">
                                <h6 class="page-nav">Fortune Most Innovative Companies - Ranked #115, April 2026</h6>
                            </div>
                        </div>
                        <div class="occams-edge-awards-inner-box is-blue">
                            <div class="occams-edge-awards-inner-box-content">
                                <img src="./assets/images/career/trophy.svg" alt="trophy icon">
                                <h6 class="page-nav">Inc. Regionals Southeast - Ranked #39, April 2025</h6>
                            </div>
                        </div>
                        <div class="occams-edge-awards-inner-box is-peach">
                            <div class="occams-edge-awards-inner-box-content">
                                <img src="./assets/images/career/trophy.svg" alt="trophy icon">
                                <h6 class="page-nav">Gold Stevie Award - Business &amp; Professional Services, April
                                    2026</h6>
                            </div>
                        </div>
                        <div class="occams-edge-awards-inner-box is-peach">
                            <div class="occams-edge-awards-inner-box-content">
                                <img src="./assets/images/career/trophy.svg" alt="trophy icon">
                                <h6 class="page-nav">Gold Stevie Award - Customer Service Excellence, March 2025</h6>
                            </div>
                        </div>
                        <div class="occams-edge-awards-inner-box is-blue">
                            <div class="occams-edge-awards-inner-box-content">
                                <img src="./assets/images/career/trophy.svg" alt="trophy icon">
                                <h6 class="page-nav">Bronze Stevie Award - Customer Service Success, Business Service
                                    Industries, February 2026</h6>
                            </div>
                        </div>
                        <div class="occams-edge-awards-inner-box is-blue">
                            <div class="occams-edge-awards-inner-box-content">
                                <img src="./assets/images/career/trophy.svg" alt="trophy icon">
                                <h6 class="page-nav">BASA Awards 2025 - Best Entrepreneur of the Year (Anupam
                                    Satyasheel) &amp; TopList Recognition</h6>
                            </div>
                        </div>
                        <div class="occams-edge-awards-inner-box is-peach occams-edge-awards-row-span">
                            <div class="occams-edge-awards-inner-box-content is-centered">
                                <img src="./assets/images/career/trophy.svg" alt="trophy icon">
                                <h6 class="page-nav">SB100 Award - Top 100 Small to Mid-Sized Businesses, three
                                    consecutive years: 2023, 2024 &amp; 2025</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </section>

    <div class="spacing"></div>

    {{-- occams-edge end  --}}

    {{-- working at occams section  --}}

    <section class="section" id="working-at-occams">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="text-center working-at-occams-head">
                        <h1 class="heading-2">
                            <span class=" new-col">Working at Occams</span>
                        </h1>
                    </div>
                </div>
            </div>
            <div class="row gy-4">
                <div class="col-lg-4 col-md-4">
                    <div class="working-card">
                        <img src="./assets/images/career/exceptional-benefits.svg" alt="img">
                        <h1 class="subheadline_medium">Exceptional Benefits and Total Flexibility</h1>
                        <p class="body-text">Get competitive compensation, bonuses, health benefits, wellness support and
                            more. Rewards that reflect your impact. </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-4">
                    <div class="working-card">
                        <img src="./assets/images/career/culture-of-Ownership.svg" alt="img">
                        <h1 class="subheadline_medium">A Culture of Ownership, Agility, and Openness </h1>
                        <p class="body-text">Own your ideas from day one, work autonomously in high-trust teams, move fast,
                            and collaborate in a radically flat, transparent environment. </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-4">
                    <div class="working-card">
                        <img src="./assets/images/career/do-work.svg" alt="logo">
                        <h1 class="subheadline_medium">Do Work That Moves the Needle </h1>
                        <p class="body-text">Work on high-value projects. Use modern tools and data to drive real growth.
                            Your work shapes client outcomes and global impact. </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-4">
                    <div class="working-card">
                        <img src="./assets/images/career/Brilliant-and-Driven.svg" alt="logo">
                        <h1 class="subheadline_medium">Join a Brilliant and Driven Peer Group</h1>
                        <p class="body-text">Work with curious, capable minds from top institutions. Share ideas freely.
                            Learn fast. Perform with purpose. We value character, potential, and a growth mindset. </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-4">
                    <div class="working-card">
                        <img src="./assets/images/career/Learn-from-Leaders.svg" alt="logo">
                        <h1 class="subheadline_medium">Learn from Leaders, Grow with Mentors</h1>
                        <p class="body-text">Get coaching, not just management. Our leaders help you navigate strategy,
                            career growth, and everyday challenges with practical insights.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-4">
                    <div class="working-card">
                        <img src="./assets/images/career/Accelerate-Your-Career.svg" alt="logo">
                        <h1 class="subheadline_medium">Accelerate Your Career with Purposeful Projects</h1>
                        <p class="body-text">Grow through structured, meaningful projects tied to company OKRs. Expand your
                            portfolio, build future-ready skills, and drive impact that matters. </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="spacing"></div>
    {{-- working-at-occams ends  --}}

    {{-- awards card start --}}
    <x-home.awards-cards-slider />
    <div class="spacing"></div>

    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="mb-5">
                    <h1 class="heading-3 text-center">Location Global Presence</h1>
                </div>
            </div>
        </div>
        <div class="row g-4">

            {{-- Card 1: USA Florida --}}
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="location-card">
                    <p class="location-card-country heading-4">USA</p>
                    <h3 class="location-card-city new-color heading-3">Florida</h3>
                    <p class="location-card-address body-text">2170 Main St, Ste 203, <br/> Sarasota, FL 34237</p>
                    <div>
                        <a href="https://maps.app.goo.gl/RyLJu2wFhcvFrc516" target="_blank"
                            class="d-inline-flex align-items-center text-white rounded-pill regular-btn btn-professional cta-medium">
                            See Location
                        </a>
                    </div>
                </div>
            </div>

            {{-- Card 2: India Mumbai --}}
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="location-card">
                    <p class="location-card-country heading-4">INDIA</p>
                    <h3 class="location-card-city new-color heading-3">Mumbai</h3>
                    <p class="location-card-address body-text">A 4040, Oberoi Garden Estates,<br>Chandivali Farm Road,
                        Andheri East,<br>Mumbai 400072</p>

                    <div>
                        <a href="https://maps.app.goo.gl/iWpxS9mwygktSTpw8" target="_blank"
                            class="d-inline-flex align-items-center text-white rounded-pill regular-btn btn-professional cta-medium">
                            See Location
                        </a>
                    </div>
                </div>
            </div>

            {{-- Card 3: India Delhi --}}
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="location-card">
                    <p class="location-card-country heading-4">INDIA</p>
                    <h3 class="location-card-city new-color heading-3">Delhi</h3>
                    <p class="location-card-address body-text">A-41, Mathura Rd, Block B, Mohan Cooperative Industrial Estate, Badarpur, New Delhi, Delhi 110044</p>

                    <div>
                        <a href="https://maps.app.goo.gl/f6o8o3vhdZpESizUA" target="_blank"
                            class="d-inline-flex align-items-center text-white rounded-pill regular-btn btn-professional cta-medium">
                            See Location
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>


    <div class="spacing"></div>
    {{-- awards card ends  --}}



@stop

@push('bottom_script')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tab = document.querySelector('.service-lp-tab');
            const tabOffSetTop = tab.offsetTop;

            window.addEventListener('scroll', function() {
                if (window.pageYOffset > tabOffSetTop) {
                    tab.classList.add('sticky')
                } else {
                    tab.classList.remove('sticky')
                }
            });
        });
    </script>

    {{-- transparent menu js  --}}




    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const buttons = document.querySelectorAll('.tab-btn');
            const sections = document.querySelectorAll('.section');

            // Add smooth scrolling on tab click
            buttons.forEach(button => {
                button.addEventListener('click', (event) => {
                    event.preventDefault();
                    const targetId = button.getAttribute('href');
                    const targetSection = document.querySelector(targetId);

                    if (targetSection) {
                        window.scrollTo({
                            top: targetSection.offsetTop - 250, // Adjust if necessary
                            behavior: 'smooth'
                        });

                        buttons.forEach(btn => btn.classList.remove('service-active'));
                        button.classList.add('service-active');
                    }
                });
            });

            // Add active class based on section visibility
            window.addEventListener('scroll', () => {
                let currentSection = '';

                sections.forEach(section => {
                    const sectionTop = section.getBoundingClientRect().top + window.pageYOffset;
                    const sectionBottom = sectionTop + section.offsetHeight;

                    // Calculate viewport center
                    const viewportCenter = window.innerHeight / 2 + window.pageYOffset;

                    // Check if the viewport center is within the section
                    if (viewportCenter >= sectionTop && viewportCenter <= sectionBottom) {
                        currentSection = section.getAttribute('id');
                    }
                });

                buttons.forEach(button => {
                    button.classList.remove('service-active');
                    if (button.getAttribute('href') === `#${currentSection}`) {
                        button.classList.add('service-active');
                    }
                });
            });
        });
    </script>

    <script type="text/javascript">
        $(document).ready(function($) {
            $('.disc_box').hide();
            $('.click_btn').click(function() {
                $('.disc_box').hide();
                $('#di' + $(this).attr('target')).show();
            });
        });
    </script>


    <script>
        const slides = [{
                title: "1. Meaningful Work",
                description: "We believe people do their best when their work matters to them personally and professionally.",
            },
            {
                title: "2. Empowered Teams",
                description: "Small, flexible teams take ownership and move quickly.",
            },
            {
                title: "3. Supportive Leadership",
                description: "Our leaders focus on helping others grow, not just evaluating performance.",
            },
            {
                title: "4. Smart Use of Technology",
                description: "We use data and technology to make better decisions faster. Our tech-first mindset drives competitive advantage.",
            },
            {
                title: "5. Clear and Fast Execution",
                description: "We prioritize speed and impact in how we operate.",
            },
            {
                title: "6. Benevolent Meritocracy",
                description: "Our meritocratic culture values outcomes, initiative, and ongoing feedback. Structured OKRs and regular check-ins power our performance edge.",
            }
        ];

        let activeIndex = 0;
        const visibleCount = 3;

        const container = document.getElementById('cardContainer');
        const counter = document.getElementById('slideCounter');
        const upBtn = document.getElementById('upBtn');
        const downBtn = document.getElementById('downBtn');

        function renderSlides() {
            container.innerHTML = '';

            // Compute 3 visible slides starting from activeIndex
            for (let i = 0; i < visibleCount; i++) {
                const index = (activeIndex + i) % slides.length;
                const slide = slides[index];
                const isActive = i === 0;

                const card = document.createElement('div');
                card.className = `card p-4 mb-3 card-slide ${isActive ? 'active' : 'inactive'}`;
                card.innerHTML = `
        <h5 class="subheadline_medium mb-2">${slide.title}</h5>
        ${isActive ? `
                                                                                                                                  <p class="body-text-1 mb-0">${slide.description}</p>
                                                                                                                                  <div class="progress-wrapper"><div class="progress-bar"></div></div>
                                                                                                                                ` : ''}
      `;
                container.appendChild(card);
            }

            counter.textContent = `${((activeIndex % slides.length) + 1)}/${slides.length}`;
        }

        function goToNextSlide() {
            activeIndex = (activeIndex + 1) % slides.length;
            renderSlides();
        }

        upBtn.addEventListener('click', () => {
            activeIndex = (activeIndex - 1 + slides.length) % slides.length;
            renderSlides();
        });

        downBtn.addEventListener('click', () => {
            goToNextSlide();
        });

        // Auto-play
        setInterval(goToNextSlide, 4000);

        renderSlides();
    </script>
@endpush
