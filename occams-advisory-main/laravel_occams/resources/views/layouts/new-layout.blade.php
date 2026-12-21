<!DOCTYPE html>
<html lang="en">

<head>

    <script type="text/javascript" src="//widget.trustpilot.com/bootstrap/v5/tp.widget.bootstrap.min.js" async></script>

    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <meta name="description" content="@yield('meta_description')" />
    <meta name="keywords" content="@yield('meta_keywords')" />
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/style/event-style.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/style/test_style-old.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/style/font-style-test.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/style/cta-guideline.css') }}">
    <link rel="icon" href="https://www.occamsadvisory.com/wp-content/uploads/2021/10/cropped-icon-new-32x32.png"
        type="image/jpeg" />
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.5.2/animate.min.css">
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.5.8/slick-theme.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.5.8/slick.css">
    <link rel="stylesheet" type="text/css" href="assets/style/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="{{ asset('assets/style/service-slider-css.css') }}">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css" />

    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />

    @include('layouts.web.google_analytacs')

    <script src="https://cdnjs.cloudflare.com/ajax/libs/animejs/3.2.2/anime.min.js"
        integrity="sha512-aNMyYYxdIxIaot0Y1/PLuEu3eipGCmsEUBrUq+7aVyPGMFH8z0eTP0tkqAvv34fzN6z+201d3T8HPb1svWSKHQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="{{ asset('assets/js/website-animation.js') }}"></script>
    <script src="{{ asset('assets/js/tracker.js') }}"></script>


    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://unpkg.com/lenis@1.3.23/dist/lenis.css">
    <script src="https://unpkg.com/lenis@1.3.23/dist/lenis.min.js"></script>
    <script type="text/javascript" src="//widget.trustpilot.com/bootstrap/v5/tp.widget.bootstrap.min.js" async></script>

    <style>
        html.lenis,
        html.lenis body {
            height: auto;
        }

        .lenis.lenis-smooth {
            scroll-behavior: auto !important;
        }

        .lenis.lenis-smooth [data-lenis-prevent] {
            overscroll-behavior: contain;
        }

        .lenis.lenis-stopped {
            overflow: hidden;
        }

        .lenis.lenis-smooth iframe {
            pointer-events: none;
        }

        .nav-header {
            position: fixed;
            right: 0;
            left: 0;
            top: 0;
            z-index: 99999;
            margin-top: 28px;
            transition: background 0.3s ease, backdrop-filter 0.3s ease, margin-top 0.3s ease, box-shadow 0.3s ease;
        }

        nav ul {
            list-style: none !important;
            margin-bottom: 0px;
        }

        nav ul li a {
            color: #ffffff;
        }

        .nav-main-box {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .nav-header-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
            flex-shrink: 0;
        }

        .nav-logp-box ul {
            padding-left: 0;
            margin: 0;
        }

        .nav-logp-box li {
            display: flex;
            align-items: center;
            line-height: 0;
        }

        .nav-logp-box a {
            display: flex;
            align-items: center;
            line-height: 0;
        }

        .nav-logo-img {
            display: block;
            width: auto;
            height: 42px;
            max-width: 100%;
            object-fit: contain;
        }

        .nav-center-blend {
            position: fixed;
            left: 50%;
            transform: translateX(-48%);
            z-index: 99999;
            border-radius: 3.125rem;
            background: #70707075;
            backdrop-filter: blur(100px) saturate(100%);
            padding: 15px 26px;
        }

        .nav-center-blend ul {
            display: flex;
            align-items: center;
            gap: 1.875rem;
            list-style: none !important;
            margin-bottom: 0;
            padding-left: 0;
        }

        .nav-center-blend ul li a {
            color: #ffffff;
            white-space: nowrap;
        }

        .nav-center-blend ul li a:hover {
            color: #F36B21 !important;
        }

        /* ── Active nav link ── */
        .nav-center-blend ul li.is-active>a,
        .nav-center-blend ul li>a.nav-link-active {
            color: #F36B21 !important;
        }

        /* ── Login button (orange pill, shared for both auth states) ── */
        a.login-btn,
        button.login-btn {
            background: none;
            border: none;
            cursor: pointer;
            padding: 0;
            text-decoration: none;
        }

        a.login-btn.btn-professional {
            border: 2px solid transparent;
            box-sizing: border-box;
        }

        a.login-btn.large-btn {
            background-color: #F47B39;
            padding: 14px 30px;
        }

        a.login-btn.btn-professional:hover {
            border-color: #FFA169;
        }

        .login-btn-cta {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 30px;
            border-radius: 3.125rem;
            background: #F36B21;
            color: #ffffff !important;
            font-size: 16px;
            font-weight: 600;
            white-space: nowrap;
        }

        .login-btn-cta img {
            transition: transform 0.3s ease;
        }

        .login-btn-cta:hover img {
            transform: rotate(90deg);
        }

        /* ── Dropdown wrapper (used for both states) ── */
        .dropdown-login {
            position: relative;
        }

        /* ── Logged-out dropdown menu ── */
        .dropdown-menu-login {
            position: absolute;
            top: 100%;
            right: 0;
            display: none;
            flex-direction: column;
            align-items: flex-end;
            gap: 8px;
            list-style: none !important;
            padding: 10px 0 0 0;
            margin: 0;
            z-index: 100001;
        }

        .dropdown-login:hover .dropdown-menu-login {
            display: flex;
        }

        .dropdown-menu-login .dropdown-item {
            display: block;
            padding: 0;
            background: transparent !important;
        }

        .dropdown-menu-login .dropdown-item:hover,
        .dropdown-menu-login .dropdown-item:focus {
            background: transparent !important;
        }

        .dropdown-menu-login .dropdown-item img {
            display: block;
            height: auto;
            transition: transform 0.2s ease;
        }

        .dropdown-menu-login .dropdown-item:hover img {
            transform: scale(1.05);
        }


        .nav-after-login {
            position: absolute;
            top: 100%;
            right: 0;
            display: none;
            flex-direction: column;
            list-style: none !important;
            padding: 10px 0 8px;
            margin: 0;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
            min-width: 180px;
            z-index: 100001;
        }

        .nav-logp-box ul {
            padding-left: 0px;
        }

        .dropdown-login:hover .nav-after-login {
            display: flex;
            transform: scale(105)
        }

        .nav-after-login li a,
        .nav-after-login li button {
            display: block;
            padding: 10px 20px;
            color: #1a1a1a !important;
            white-space: nowrap;
            background: none;
            border: none;
            width: 100%;
            text-align: left;
            cursor: pointer;
            font-size: 15px;
            text-decoration: none;
        }

        .nav-after-login li a:hover,
        .nav-after-login li button:hover {
            color: #F36B21 !important;
        }

        /* ── Capabilities Mega Dropdown ── */
        .cap-nav-item {
            position: relative;
        }

        .cap-nav-item>a .cap-arrow {
            display: inline-block;
            font-size: 12px;
            transition: transform 0.25s ease;
        }

        .cap-nav-item:hover>a .cap-arrow,
        .cap-nav-item.is-active>a .cap-arrow {
            transform: rotate(180deg);
        }

        .cap-nav-item.is-active>a {
            color: #F36B21 !important;
        }

        .cap-mega-dropdown {
            position: fixed;
            top: 88px;
            left: 50%;
            transform: translateX(-50%) translateY(-10px);
            background: #f0f0f0;
            border-radius: 24px;
            box-shadow: 0 24px 64px rgba(0, 0, 0, 0.13), 0 0 0 1px rgba(0, 0, 0, 0.05);
            width: calc(100% - 200px);
            max-width: 1100px;
            z-index: 100002;
            opacity: 0;
            visibility: hidden;
            padding: 28px 28px 22px;
            transition: opacity 0.22s ease, visibility 0.22s ease, transform 0.22s ease;
        }

        .cap-mega-dropdown.is-open {
            opacity: 1;
            visibility: visible;
            transform: translateX(-50%) translateY(0);
        }

        /* Header row */
        .cap-hdr {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 20px;
        }

        .cap-hdr-label {
            letter-spacing: 0.12em;
            color: #F36B21;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .cap-hdr-line {
            flex-shrink: 0;
            width: 44px;
            height: 1px;
            background: #b8b8b8;
        }

        .cap-hdr-tagline {
            color: #888;
        }

        /* 12-column base grid */
        .cap-grid {
            display: grid;
            grid-template-columns: repeat(12, 1fr);
            gap: 10px;
        }

        /* Capabilities: 4 cards per row → each spans 3 of 12 */
        .cap-grid .cap-card {
            grid-column: span 3;
        }

        .cap-card {
            display: block;
            background: #e8e8e8;
            border-radius: 16px;
            padding: 18px 18px 16px;
            text-decoration: none !important;
            border: 1.5px solid transparent;
            transition: background 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease;
        }

        .cap-card:hover,
        .cap-card.cap-active {
            background: #F8F8F8;
            border-color: #F36B21;
            border-radius: 0.875rem;
            /* box-shadow: 0 182px 51px 0 rgba(0, 0, 0, 0.00), 0 116px 47px 0 rgba(0, 0, 0, 0.01), 0 65px 39px 0 rgba(0, 0, 0, 0.05), 0 29px 29px 0 rgba(0, 0, 0, 0.09), 0 7px 16px 0 rgba(0, 0, 0, 0.10); */
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.06), 0 10px 25px rgba(0, 0, 0, 0.08), 0 20px 40px rgba(0, 0, 0, 0.06);
            text-decoration: none !important;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
            transform: translateY(-3px);
        }


        .cap-card-num-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 10px;
        }

        .cap-card-num {
            color: #F36B21;
        }

        .cap-badge {
            display: inline-flex;
            align-items: center;
            padding: 2px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
            background: rgba(243, 107, 33, 0.14);
            color: #F36B21;
        }

        .cap-card-title {
            color: #1a1a1a;
            margin: 0 0 8px;
            line-height: 1.3;
        }

        .cap-card-desc {
            color: #888;
            margin: 0;
        }

        /* Footer row */
        .cap-footer {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px solid #ddd;
        }

        .cap-footer-text {
            color: #888;
        }

        .cap-footer-cta {
            color: #F36B21;
            text-decoration: none !important;
            transition: color 0.15s ease;
        }

        .cap-footer-cta:hover {
            color: #d45e18;
        }

        /* ── Industries Mega Dropdown ── */
        .ind-nav-item {
            position: relative;
        }

        .ind-nav-item>a .ind-arrow {
            display: inline-block;
            font-size: 12px;
            transition: transform 0.25s ease;
        }

        .ind-nav-item:hover>a .ind-arrow,
        .ind-nav-item.is-active>a .ind-arrow {
            transform: rotate(180deg);
        }

        .ind-nav-item.is-active>a {
            color: #F36B21 !important;
        }

        /* Industries: 3 cards per row → each spans 4 of 12 */
        .ind-mega-dropdown .cap-grid .cap-card {
            grid-column: span 4;
        }

        /* ── Resources Mega Dropdown ── */
        .res-nav-item {
            position: relative;
        }

        .res-nav-item>a .res-arrow {
            display: inline-block;
            font-size: 12px;
            transition: transform 0.25s ease;
        }

        .res-nav-item:hover>a .res-arrow,
        .res-nav-item.is-active>a .res-arrow {
            transform: rotate(180deg);
        }

        .res-nav-item.is-active>a {
            color: #F36B21 !important;
        }

        /* ── About Mega Dropdown ── */
        .about-nav-item {
            position: relative;
        }

        .about-nav-item>a .about-arrow {
            display: inline-block;
            font-size: 12px;
            transition: transform 0.25s ease;
        }

        .about-nav-item:hover>a .about-arrow,
        .about-nav-item.is-active>a .about-arrow {
            transform: rotate(180deg);
        }

        .about-nav-item.is-active>a {
            color: #F36B21 !important;
        }

        .about-mega-dropdown .cap-grid .cap-card {
            grid-column: span 4;
        }

        /* ── Hamburger Button ── */
        .ham-menu {
            display: none;
            flex-direction: column;
            justify-content: center;
            gap: 6px;
            background: none;
            border: none;
            cursor: pointer;
            padding: 8px;
            z-index: 100000;
        }

        .ham-menu span {
            display: block;
            width: 26px;
            height: 2px;
            background: #ffffff;
            border-radius: 2px;
            transition: transform 0.3s ease, opacity 0.3s ease;
            transform-origin: center;
        }

        .ham-menu.mob-active span:nth-child(1) {
            transform: translateY(8px) rotate(45deg);
        }

        .ham-menu.mob-active span:nth-child(2) {
            opacity: 0;
            transform: scaleX(0);
        }

        .ham-menu.mob-active span:nth-child(3) {
            transform: translateY(-8px) rotate(-45deg);
        }

        /* ── Mobile Menu — full-screen glass panel ── */
        .mobile-menu {
            position: fixed;
            inset: 0;
            background: rgba(6, 6, 20, 0.72);
            backdrop-filter: blur(32px) saturate(160%);
            -webkit-backdrop-filter: blur(32px) saturate(160%);
            z-index: 99990;
            overflow-y: auto;
            transform: translateX(100%);
            transition: transform 0.38s cubic-bezier(0.4, 0, 0.2, 1);
            padding-top: 88px;
            padding-bottom: 48px;
        }

        .mobile-menu.mob-active {
            transform: translateX(0);
        }

        /* Top bar — no extra blur, just spacing */
        .mob-topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px 24px 16px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            margin-bottom: 4px;
        }

        .mob-close-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 1.5px solid rgba(255, 255, 255, 0.22);
            background: rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 16px;
            color: #ffffff;
            transition: background 0.2s ease, border-color 0.2s ease;
            flex-shrink: 0;
        }

        .mob-close-btn:hover {
            background: rgba(255, 255, 255, 0.18);
            border-color: rgba(255, 255, 255, 0.4);
        }

        /* Section rows */
        .mob-section {
            border-bottom: 1px solid rgba(255, 255, 255, 0.07);
        }

        /* Section header */
        .mob-section-hdr {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            padding: 24px 24px;
            background: none;
            border: none;
            cursor: pointer;
            text-decoration: none !important;
            text-align: left;
            gap: 12px;
        }

        .mob-section-hdr-text {
            font-size: 22px;
            font-weight: 700;
            color: #ffffff;
            letter-spacing: -0.02em;
            transition: color 0.2s ease;
            font-family: "Lato", arial, sans-serif;
        }

        .mob-section-chevron {
            font-size: 13px;
            color: rgba(255, 255, 255, 0.5);
            flex-shrink: 0;
            transition: transform 0.25s ease, color 0.2s ease;
        }

        .mob-has-sub.mob-sub-open>.mob-section-hdr .mob-section-hdr-text {
            color: #F36B21;
        }

        .mob-has-sub.mob-sub-open>.mob-section-hdr .mob-section-chevron {
            transform: rotate(180deg);
            color: #F36B21;
        }

        /* Expanded content card */
        .mob-section-content {
            display: none;
            background: #efefef;
            border-radius: 20px;
            margin: 0 16px 20px;
            padding: 20px 18px 16px;
        }

        .mob-has-sub.mob-sub-open>.mob-section-content {
            display: block;
        }

        /* Item cards inside panel */
        .mob-cards {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin: 14px 0 6px;
        }

        .mob-item-card {
            display: flex;
            flex-direction: column;
            gap: 5px;
            background: #e3e3e3;
            border-radius: 14px;
            padding: 14px 16px;
            text-decoration: none !important;
            border: 1.5px solid transparent;
            transition: background 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease;
        }

        .mob-item-card:hover {
            background: #ffffff;
            border-color: #F36B21;
            box-shadow: 0 7px 20px rgba(0, 0, 0, 0.10);
        }

        .mob-item-card .cap-badge {
            align-self: flex-start;
        }

        .mob-item-card-title {
            color: #1a1a1a;
        }

        /* Login footer */
        .mob-login-footer {
            padding: 20px 20px 40px;
            display: flex;
            justify-content: flex-start;
        }

        .mob-cta-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 16px 28px;
            border-radius: 3rem;
            background: #F36B21;
            color: #ffffff !important;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none !important;
            width: auto;
            max-width: max-content;
            flex: 0 0 auto;
            transition: background 0.18s ease;
        }

        .mob-cta-btn:hover {
            background: #d45e18;
        }

        /* ── Intermediate breakpoint: tighten pill nav ── */
        @media (min-width: 992px) and (max-width: 1350px) {
            .nav-center-blend {
                padding: 1.1rem 1.5rem 1.3rem 1.5rem;
            }

            .nav-center-blend ul {
                gap: 1.1rem;
            }
        }

        @media (min-width: 992px) and (max-width: 1199px) {
            .nav-logo-img {
                height: 40px;
            }

            .nav-center-blend {
                padding: 1.1rem .8rem 1.3rem .8rem;
            }

            .nav-center-blend ul {
                gap: .8rem;
            }
        }

        /* ── Responsive breakpoint ── */
        @media (max-width: 991px) {
            .nav-header {
                margin-top: 0;
                padding-top: 16px;
                padding-bottom: 12px;
            }

            .nav-main-box {
                align-items: center;
            }

            .nav-header-actions {
                gap: 0;
            }

            .ham-menu {
                margin-top: -8px;
            }

            .nav-header-actions>.large-btn-icon {
                display: none !important;
            }

            .nav-header.mob-menu-active {
                margin-top: 0;
                padding-top: 15px;
                padding-bottom: 12px;
                /* background: rgba(6, 6, 20, 0.72); */
                /* backdrop-filter: blur(32px) saturate(160%);
                -webkit-backdrop-filter: blur(32px) saturate(160%); */
                z-index: 100001;
                box-shadow: none;
            }

            .nav-header.mob-menu-active .nav-main-box {
                position: relative;
                z-index: 200000;
            }

            .mobile-menu {
                padding-top: 92px;
            }

            .nav-header.mob-menu-active .ham-menu span {
                background: #ffffff !important;
            }

            .nav-center-blend {
                display: none !important;
            }

            .ham-menu {
                display: flex !important;
            }

            .nav-main-box>div:last-of-type>ul {
                display: none !important;
            }
        }

        .footer {
            padding-top: 70px;
            border-radius: 5rem 5rem 0 0;
            /* background: var(--orange-radial, radial-gradient(107.28% 98.64% at 100% 26.02%, #FDC 0%, #FBFBFB 100%)); */
            border-radius: 1.88944rem 1.88944rem 0 0;
background: radial-gradient(107.28% 98.64% at 100% 26.02%, #FDC 0%, #FBFBFB 100%);
        }
    </style>

    @stack('top_css')

</head>

<body>

    <header class="container nav-header">
        <nav class="nav-main-box">
            <div class="nav-logp-box">
                <ul>
                    <li>
                        <a href="/">
                            <img id="logo" class="logo nav-logo-img"
                                src="{{ asset('./assets/images/2026/icons/Occams-Blue-Logo-V13.gif') }}"
                                alt="Occams Advisory">

                        </a>
                    </li>
                </ul>
            </div>

            <div class="nav-center-blend">
                <ul>
                    @php
                        $capActive = request()->is(
                            'capabilities*',
                            'capital-markets-investment-banking*',
                            'tax-credits*',
                            'merchant-accounts-across-the-globe*',
                            'business-services-growth-incubation*',
                        );
                        $indActive = request()->is('industries*');
                        $occamsOneActive = request()->is('operating-subscription*');
                        $resActive =
                            request()->is('insights*', 'case-studies*', 'events*', 'awards*', 'testimonials*') ||
                            request()->getHost() === 'podcast.occamsadvisory.com';
                        $aboutActive = request()->is('who-we-are*', 'how-we-work*', 'career*');
                        $partnerActive = request()->is('partner-with-occams*');
                        $industryLinks = [
                            [
                                'href' => url('industries/manufacturing-and-industries'),
                                'label' => 'Manufacturing & Industrial Operators',
                            ],
                            [
                                'href' => url('industries/technology-software-&-saas'),
                                'label' => 'Technology, Software & SaaS',
                            ],
                            [
                                'href' => url('industries/ecommerce-dtc-digital-brands'),
                                'label' => 'E-commerce, Direct-to-Consumer & Digital Brands',
                            ],
                            [
                                'href' => url('industries/healthcare-life-sciences'),
                                'label' => 'Healthcare & Life Sciences',
                            ],
                            [
                                'href' => url('industries/professional-business-services'),
                                'label' => 'Professional & Business Services',
                            ],
                            [
                                'href' => url('industries/financial-services-fintech-payments'),
                                'label' => 'Financial Services, Fintech & Payments',
                            ],
                            [
                                'href' => url('industries/consumer-brands-retail-hospitality'),
                                'label' => 'Consumer Brands, Retail & Hospitality',
                            ],
                            [
                                'href' => url('industries/real-estate-construction-building-products'),
                                'label' => 'Real Estate, Construction & Building Products',
                            ],
                            [
                                'href' => url('industries/family-offices-holding-companies-multi-entity-operators'),
                                'label' => 'Family Offices, Holding Companies & Multi-Entity Operators',
                            ],
                        ];
                        $aboutLinks = [
                            [
                                'href' => url('who-we-are'),
                                'label' => 'Who We Are',
                                'description' =>
                                    'A globally integrated professional services and applied-intelligence firm built for the middle market.',
                            ],
                            [
                                'href' => url('how-we-work'),
                                'label' => 'How We Work',
                                'description' =>
                                    'Every engagement follows the same disciplined arc. We start with a problem, not a proposal.',
                            ],
                            [
                                'href' => url('career'),
                                'label' => 'Career',
                                'description' =>
                                    'Join the team building disciplined advisory, operating, and applied-intelligence work for the middle market.',
                            ],
                        ];
                    @endphp
                    <li class="cap-nav-item d-flex {{ $capActive ? 'is-active' : '' }}"
                        @if ($capActive) data-page-active="true" @endif>
                        <a class="page-nav center-nav-menu" href="{{ url('capabilities') }}">Capabilities
                            <i class="fa-solid fa-angle-down cap-arrow"></i>
                        </a>
                    </li>
                    <li class="ind-nav-item d-flex {{ $indActive ? 'is-active' : '' }}"
                        @if ($indActive) data-page-active="true" @endif>
                        <a class="page-nav center-nav-menu" href="{{ url('industries') }}">Industries
                            <i class="fa-solid fa-angle-down ind-arrow"></i>
                        </a>
                    </li>
                    <li class="{{ $occamsOneActive ? 'is-active' : '' }}"
                        @if ($occamsOneActive) data-page-active="true" @endif>
                        <a class="page-nav center-nav-menu {{ $occamsOneActive ? 'nav-link-active' : '' }}"
                            href="{{ url('operating-subscription') }}">Occams OS</a>
                    </li>
                    <li class="res-nav-item d-flex {{ $resActive ? 'is-active' : '' }}"
                        @if ($resActive) data-page-active="true" @endif>
                        <a class="page-nav center-nav-menu" href="#">Insights
                            <i class="fa-solid fa-angle-down res-arrow"></i>
                        </a>
                    </li>
                    <li class="about-nav-item d-flex {{ $aboutActive ? 'is-active' : '' }}"
                        @if ($aboutActive) data-page-active="true" @endif>
                        <a class="page-nav center-nav-menu" href="#">About
                            <i class="fa-solid fa-angle-down about-arrow"></i>
                        </a>
                    </li>
                    <li class="{{ $partnerActive ? 'is-active' : '' }}">
                        <a class="page-nav center-nav-menu {{ $partnerActive ? 'nav-link-active' : '' }}"
                            href="{{ url('partner-with-occams') }}">Partner with Us</a>
                    </li>
                </ul>
            </div>

            <div class="nav-header-actions">
                {{-- <a class="link login-btn d-none d-lg-flex align-items-center text-white cta-font rounded-pill large-btn btn-professional"
                    href="https://occamsadvisory.com/login" role="button" aria-expanded="false">
                    Book a demo
                </a> --}}

                <a href="https://calendly.com/occams-connect1/initial-30-minute-free-consultation" target="_blank"
                    class="d-inline-flex align-items-center text-white rounded-pill gap-2 large-btn-icon cta-large">
                    Get in touch
                    <img src="{{ asset('assets/images/2026/icons/arrow.svg') }}" alt="Arrow Right" class="icon" />
                </a>


                {{-- <ul>
                    <li>
                        @if (Auth::check())
                            <div class="dropdown-login">
                                <button class="link login-btn">
                                    <span class="login-btn-cta">
                                        {{ Auth::user()->name }}
                                        <i class="fa-solid fa-user fa-xs"></i>
                                    </span>
                                </button>

                                <ul class="nav-after-login">
                                    <li><a href="{{ url('profile') }}">Profile</a></li>

                                    <li><a href="{{ url('change-password') }}">Change Password</a></li>
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit"
                                                onclick="event.preventDefault(); this.closest('form').submit();">
                                                Log out
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        @else
                            <div class="dropdown-login">
                                <a class="link login-btn" href="{{ url('login') }}" role="button" id="loginDropdown"
                                    aria-expanded="false">
                                    <span class="login-btn-cta">
                                        Login
                                        <img src="{{ asset('assets/images/2026/login-cta-arrow.svg') }}" alt="right arrow">
                                    </span>
                                </a>

                                <ul class="dropdown-menu-login" aria-labelledby="loginDropdown">
                                    <li>
                                        <a class="dropdown-item" href="{{ url('login') }}" target="_blank">
                                            <img src="https://www.occamsadvisory.com/assets/images/user-login.svg"
                                                alt="login icon">
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="https://businessappdigital.occamsadvisory.com/"
                                            target="_blank">
                                            <img src="https://www.occamsadvisory.com/assets/images/digital-login.svg"
                                                alt="digital login">
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item"
                                            href="https://portal.occamsadvisory.com/reporting"
                                            target="_blank">
                                            <img src="https://www.occamsadvisory.com/assets/images/2026/icons/occams-crm.svg"
                                                alt="affiliate login" width="153" height="44">
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        @endif
                    </li>
                </ul> --}}
                <button class="ham-menu" aria-label="Toggle menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </nav>

        <!-- ── Capabilities Mega Dropdown ── -->
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="cap-mega-dropdown" id="capMegaMenu" role="navigation" aria-label="Capabilities">

                        <!-- Header -->
                        <div class="cap-hdr">
                            <span class="cap-hdr-label caption">Capabilities</span>
                            <span class="cap-hdr-line"></span>
                            <span class="cap-hdr-tagline caption">Eight service lines, one operating system for
                                capital.</span>
                        </div>

                        <!-- 4 × 2 card grid -->
                        <div class="cap-grid">

                            <a href="{{ url('capabilities/strategy-&-advisory') }}" class="cap-card">
                                <div class="cap-card-num-row"><span class="cap-card-num caption">01</span></div>
                                <h4 class="cap-card-title page-nav">Strategy & Advisory</h4>
                                <p class="cap-card-desc caption">The thinking partner before the work begins.</p>
                            </a>

                            <a href="{{ url('capabilities/foundation-&-operations') }}" class="cap-card">
                                <div class="cap-card-num-row"><span class="cap-card-num caption">02</span></div>
                                <h4 class="cap-card-title page-nav">Foundation & Operations</h4>
                                <p class="cap-card-desc caption">Executive-grade finance leadership.</p>
                            </a>

                            <a href="{{ url('capabilities/capital-markets-&-investment-banking') }}"
                                class="cap-card">
                                <div class="cap-card-num-row"><span class="cap-card-num caption">03</span></div>
                                <h4 class="cap-card-title page-nav">Capital Markets & Investment Banking</h4>
                                <p class="cap-card-desc caption">Where capital meets the science of execution.</p>
                            </a>

                            <a href="{{ url('capabilities/taxstrategy-&-specialty-credits') }}" class="cap-card">
                                <div class="cap-card-num-row"><span class="cap-card-num caption">04</span></div>
                                <h4 class="cap-card-title page-nav">Tax Strategy & Specialty Credits</h4>
                                <p class="cap-card-desc caption">Money hiding in plain sight.</p>
                            </a>

                            <a href="{{ url('capabilities/payments-&-financial-technology') }}" class="cap-card">
                                <div class="cap-card-num-row"><span class="cap-card-num caption">05</span></div>
                                <h4 class="cap-card-title page-nav">Payments & Financial Technology</h4>
                                <p class="cap-card-desc caption">Payments that work the way commerce actually moves.
                                </p>
                            </a>

                            <a href="{{ url('capabilities/brand-digital-&-growth') }}" class="cap-card">
                                <div class="cap-card-num-row">
                                    <span class="cap-card-num caption">06</span>
                                    <span class="cap-badge">Occams Digital</span>
                                </div>
                                <h4 class="cap-card-title page-nav">Brand, Digital & Growth</h4>
                                <p class="cap-card-desc caption">Your creative, marketing, and web team.</p>
                            </a>

                            <a href="{{ url('capabilities/applied-intelligence') }}" class="cap-card">
                                <div class="cap-card-num-row">
                                    <span class="cap-card-num caption">07</span>
                                    <span class="cap-badge">Occams AI</span>
                                </div>
                                <h4 class="cap-card-title page-nav">Applied Intelligence</h4>
                                <p class="cap-card-desc caption">AI that founders and finance can use and trust.</p>
                            </a>

                            <a href="{{ url('capabilities/bitcoin-native-capital') }}" class="cap-card">
                                <div class="cap-card-num-row">
                                    <span class="cap-card-num caption">08</span>
                                    <span class="cap-badge">Occams 21M</span>
                                </div>
                                <h4 class="cap-card-title page-nav">Bitcoin-Native Capital</h4>
                                <p class="cap-card-desc caption">A treasury thesis built for the next monetary century.
                                </p>
                            </a>

                        </div>

                        <!-- Footer CTA -->
                        <div class="cap-footer">
                            <span class="cap-footer-text caption">Not sure where to start?</span>
                            <a style="letter-spacing: normal;" href="https://calendly.com/occams-connect1/initial-30-minute-free-consultation?month=2026-06" target="_blank" class="cap-footer-cta eyebrow">Talk to
                                an
                                advisor &rarr;</a>
                        </div>

                    </div>

                    <!-- ── Industries Mega Dropdown ── -->
                    <div class="cap-mega-dropdown ind-mega-dropdown" id="indMegaMenu" role="navigation"
                        aria-label="Industries">

                        <!-- Header -->
                        <div class="cap-hdr">
                            <span class="cap-hdr-label caption">Industries</span>
                            <span class="cap-hdr-line"></span>
                            <span class="cap-hdr-tagline caption">Nine sectors. One playbook of capital, intelligence,
                                and
                                execution.</span>
                        </div>

                        <!-- 3 × 3 card grid -->
                        <div class="cap-grid">
                            <a href="{{ $industryLinks[0]['href'] }}" class="cap-card">
                                <div class="cap-card-num-row"><span class="cap-card-num caption">01</span></div>
                                <h4 class="cap-card-title page-nav">Manufacturing & Industrial Operators</h4>
                                <p class="cap-card-desc caption">Capital, tax credits, IEEPA recovery, exit readiness
                                </p>
                            </a>

                            <a href="{{ $industryLinks[1]['href'] }}" class="cap-card">
                                <div class="cap-card-num-row"><span class="cap-card-num caption">02</span></div>
                                <h4 class="cap-card-title page-nav">Technology, Software & SaaS</h4>
                                <p class="cap-card-desc caption">R&amp;D credits, capital raising, AI deployment</p>
                            </a>

                            <a href="{{ $industryLinks[2]['href'] }}" class="cap-card">
                                <div class="cap-card-num-row"><span class="cap-card-num caption">03</span></div>
                                <h4 class="cap-card-title page-nav">E-commerce, Direct-to-Consumer & Digital Brands
                                </h4>
                                <p class="cap-card-desc caption">Payments, digital growth, fractional CFO</p>
                            </a>

                            <a href="{{ $industryLinks[3]['href'] }}" class="cap-card">
                                <div class="cap-card-num-row"><span class="cap-card-num caption">04</span></div>
                                <h4 class="cap-card-title page-nav">Healthcare & Life Sciences</h4>
                                <p class="cap-card-desc caption">Capital, compliance, custom AI</p>
                            </a>

                            <a href="{{ $industryLinks[4]['href'] }}" class="cap-card">
                                <div class="cap-card-num-row"><span class="cap-card-num caption">05</span></div>
                                <h4 class="cap-card-title page-nav">Professional & Business Services</h4>
                                <p class="cap-card-desc caption">Strategy, M&amp;A, succession</p>
                            </a>

                            <a href="{{ $industryLinks[5]['href'] }}" class="cap-card">
                                <div class="cap-card-num-row"><span class="cap-card-num caption">06</span></div>
                                <h4 class="cap-card-title page-nav">Financial Services, Fintech & Payments</h4>
                                <p class="cap-card-desc caption">Capital markets, payments infrastructure</p>
                            </a>

                            <a href="{{ $industryLinks[6]['href'] }}" class="cap-card">
                                <div class="cap-card-num-row"><span class="cap-card-num caption">07</span></div>
                                <h4 class="cap-card-title page-nav">Consumer Brands, Retail & Hospitality</h4>
                                <p class="cap-card-desc caption">Brand, digital, exit readiness</p>
                            </a>

                            <a href="{{ $industryLinks[7]['href'] }}" class="cap-card">
                                <div class="cap-card-num-row"><span class="cap-card-num caption">08</span></div>
                                <h4 class="cap-card-title page-nav">Real Estate, Construction & Building Products</h4>
                                <p class="cap-card-desc caption">Capital, M&amp;A, tax strategy</p>
                            </a>

                            <a href="{{ $industryLinks[8]['href'] }}" class="cap-card">
                                <div class="cap-card-num-row"><span class="cap-card-num caption">09</span></div>
                                <h4 class="cap-card-title page-nav">Family Offices, Holding Companies & Multi-Entity
                                    Operators
                                </h4>
                                <p class="cap-card-desc caption">Strategy, succession, Bitcoin-native capital</p>
                            </a>

                        </div>

                        <!-- Footer CTA -->
                        <div class="cap-footer">
                            <span class="cap-footer-text caption">Not sure which fits your business?</span>
                            <a style="letter-spacing: normal;" href="https://calendly.com/occams-connect1/initial-30-minute-free-consultation?month=2026-06" target="_blank"
                                class="cap-footer-cta eyebrow">Talk to an advisor &rarr;</a>
                        </div>

                    </div>

                    <!-- ── About Mega Dropdown ── -->
                    <div class="cap-mega-dropdown about-mega-dropdown" id="aboutMegaMenu" role="navigation"
                        aria-label="About">

                        <div class="cap-hdr">
                            <span class="cap-hdr-label caption">About</span>
                            <span class="cap-hdr-line"></span>
                            <span class="cap-hdr-tagline caption">The thinking, the discipline, and the people behind the work</span>
                        </div>

                        <div class="cap-grid">
                            @foreach ($aboutLinks as $index => $aboutLink)
                                <a href="{{ $aboutLink['href'] }}" class="cap-card">
                                    <div class="cap-card-num-row">
                                        <span
                                            class="cap-card-num caption">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                    </div>
                                    <h4 class="cap-card-title page-nav">{{ $aboutLink['label'] }}</h4>
                                    <p class="cap-card-desc caption">{{ $aboutLink['description'] }}</p>
                                </a>
                            @endforeach
                        </div>

                    </div>

                </div>
            </div>
        </div>

        <!-- ── Resources Mega Dropdown ── -->
        <div class="cap-mega-dropdown" id="resMegaMenu" role="navigation" aria-label="Resources">

            <!-- Header -->
            <div class="cap-hdr">
                <span class="cap-hdr-label caption">Resources</span>
                <span class="cap-hdr-line"></span>
                <span class="cap-hdr-tagline caption">Insights, stories, and tools to help you move faster.</span>
            </div>

            <!-- 4 × 2 card grid (span 3 each = 12-col) -->
            <div class="cap-grid">

                <a href="https://occamsadvisory.com/blog/" class="cap-card">
                    <div class="cap-card-num-row"><span class="cap-card-num caption">01</span></div>
                    <h4 class="cap-card-title page-nav">Blog / Article</h4>
                    <p class="cap-card-desc caption">In-depth thinking on capital, strategy, and the markets that
                        matter.
                    </p>
                </a>

                <a href="https://podcast.occamsadvisory.com/" class="cap-card">
                    <div class="cap-card-num-row"><span class="cap-card-num caption">02</span></div>
                    <h4 class="cap-card-title page-nav">Podcast</h4>
                    <p class="cap-card-desc caption">Conversations with founders, operators, and capital allocators.
                    </p>
                </a>

                <a href="{{ url('events') }}" class="cap-card">
                    <div class="cap-card-num-row"><span class="cap-card-num caption">03</span></div>
                    <h4 class="cap-card-title page-nav">Events</h4>
                    <p class="cap-card-desc caption">Live and virtual sessions on the ideas shaping business today.</p>
                </a>

                <a href="{{ url('case-studies') }}" class="cap-card">
                    <div class="cap-card-num-row"><span class="cap-card-num caption">04</span></div>
                    <h4 class="cap-card-title page-nav">Case Studies</h4>
                    <p class="cap-card-desc caption">Where outcomes speak louder than promises.</p>
                </a>

                <a href="{{ url('awards') }}" class="cap-card">
                    <div class="cap-card-num-row"><span class="cap-card-num caption">05</span></div>
                    <h4 class="cap-card-title page-nav">Awards & Recognitions</h4>
                    <p class="cap-card-desc caption">Recognition from the clients, peers, and institutions that count.
                    </p>
                </a>

                <a href="https://occamsadvisory.com/blog/media-mentions/" class="cap-card">
                    <div class="cap-card-num-row"><span class="cap-card-num caption">06</span></div>
                    <h4 class="cap-card-title page-nav">Media Mentions</h4>
                    <p class="cap-card-desc caption">Where Occams Advisory has been featured and quoted.</p>
                </a>

                <a href="{{ url('testimonials') }}" class="cap-card">
                    <div class="cap-card-num-row"><span class="cap-card-num caption">07</span></div>
                    <h4 class="cap-card-title page-nav">Testimonials</h4>
                    <p class="cap-card-desc caption">What clients say about working with our team.</p>
                </a>

                <a href="https://occamsadvisory.com/blog/press-release/" class="cap-card">
                    <div class="cap-card-num-row"><span class="cap-card-num caption">08</span></div>
                    <h4 class="cap-card-title page-nav">Press Release</h4>
                    <p class="cap-card-desc caption">Official announcements, milestones, and company news.</p>
                </a>

            </div>

        </div>

    </header>

    <!-- ── Mobile Full-Screen Menu ── -->
    <div class="mobile-menu" id="mobileMenu">

        <!-- Capabilities -->
        <div class="mob-section mob-has-sub">
            <button class="mob-section-hdr">
                <span class="mob-section-hdr-text">Capabilities</span>
                <i class="fa-solid fa-angle-down mob-section-chevron"></i>
            </button>
            <div class="mob-section-content">
                <div class="cap-hdr">
                    <span class="cap-hdr-label caption">Capabilities</span>
                    <span class="cap-hdr-line"></span>
                    <span class="cap-hdr-tagline caption">Eight service lines, one operating system for capital.</span>
                </div>
                <div class="mob-cards">
                    <a href="{{ url('capabilities/strategy-&-advisory') }}" class="mob-item-card"><span
                            class="mob-item-card-title page-nav">Strategy &amp;
                            Advisory</span></a>
                    <a href="{{ url('capabilities/foundation-&-operations') }}" class="mob-item-card"><span
                            class="mob-item-card-title page-nav">Foundation &amp;
                            Operations</span></a>
                    <a href="{{ url('capabilities/capital-markets-&-investment-banking') }}"
                        class="mob-item-card"><span class="mob-item-card-title page-nav">Capital Markets &amp;
                            Investment Banking</span></a>
                    <a href="{{ url('capabilities/taxstrategy-&-specialty-credits') }}" class="mob-item-card"><span
                            class="mob-item-card-title page-nav">Tax Strategy &amp;
                            Specialty Credits</span></a>
                    <a href="{{ url('capabilities/payments-&-financial-technology') }}" class="mob-item-card"><span
                            class="mob-item-card-title page-nav">Payments &amp;
                            Financial Technology</span></a>

                    <a href="{{ url('capabilities/brand-digital-&-growth') }}" class="mob-item-card">
                        <span class="cap-badge">Occams Digital</span>
                        <span class="mob-item-card-title page-nav">A Brand, Digital & Growth</span>
                    </a>
                    <a href="{{ url('capabilities/applied-intelligence') }}" class="mob-item-card">
                        <span class="cap-badge">Occams AI</span>
                        <span class="mob-item-card-title page-nav">Applied Intelligence</span>
                    </a>
                    <a href="{{ url('capabilities/bitcoin-native-capital') }}" class="mob-item-card">
                        <span class="cap-badge">Occams 21M</span>
                        <span class="mob-item-card-title page-nav">Bitcoin-Native Capital</span>
                    </a>
                </div>
                <div class="cap-footer">
                    <span class="cap-footer-text caption">Not sure where to start?</span>
                    <a style="letter-spacing: normal;" href="https://calendly.com/occams-connect1/initial-30-minute-free-consultation?month=2026-06" target="_blank" class="cap-footer-cta eyebrow">Talk to an
                        advisor &rarr;</a>
                </div>
            </div>
        </div>

        <!-- Industries -->
        <div class="mob-section mob-has-sub">
            <button class="mob-section-hdr">
                <span class="mob-section-hdr-text">Industries</span>
                <i class="fa-solid fa-angle-down mob-section-chevron"></i>
            </button>
            <div class="mob-section-content">
                <div class="cap-hdr">
                    <span class="cap-hdr-label caption">Industries</span>
                    <span class="cap-hdr-line"></span>
                    <span class="cap-hdr-tagline caption">Nine sectors. One playbook of capital, intelligence, and
                        execution.</span>
                </div>
                <div class="mob-cards">
                    @foreach ($industryLinks as $industryLink)
                        <a href="{{ $industryLink['href'] }}" class="mob-item-card"><span
                                class="mob-item-card-title page-nav">{{ $industryLink['label'] }}</span></a>
                    @endforeach
                </div>
                <div class="cap-footer">
                    <span class="cap-footer-text caption">Not sure which fits your business?</span>
                    <a style="letter-spacing: normal;" href="https://calendly.com/occams-connect1/initial-30-minute-free-consultation?month=2026-06" target="_blank" class="cap-footer-cta eyebrow">Talk to an advisor &rarr;</a>
                </div>
            </div>
        </div>

        <!-- Occams OS -->
        <div class="mob-section">
            <a href="{{ url('operating-subscription') }}" class="mob-section-hdr">
                <span class="mob-section-hdr-text">Occams OS</span>
            </a>
        </div>

        <!-- Insights -->
        <div class="mob-section mob-has-sub">
            <button class="mob-section-hdr">
                <span class="mob-section-hdr-text">Insights</span>
                <i class="fa-solid fa-angle-down mob-section-chevron"></i>
            </button>
            <div class="mob-section-content">
                <div class="cap-hdr">
                    <span class="cap-hdr-label caption">Insights</span>
                    <span class="cap-hdr-line"></span>
                    <span class="cap-hdr-tagline caption">Insights, stories, and tools to help you move faster.</span>
                </div>
                <div class="mob-cards">
                    <a href="https://occamsadvisory.com/blog/" class="mob-item-card"><span
                            class="mob-item-card-title page-nav">Blog /
                            Article</span></a>
                    <a href="https://podcast.occamsadvisory.com/" class="mob-item-card"><span
                            class="mob-item-card-title page-nav">Podcast</span></a>
                    <a href="{{ url('events') }}" class="mob-item-card"><span
                            class="mob-item-card-title page-nav">Events</span></a>
                    <a href="{{ url('case-studies') }}" class="mob-item-card"><span
                            class="mob-item-card-title page-nav">Case Studies</span></a>
                    <a href="{{ url('awards') }}" class="mob-item-card"><span
                            class="mob-item-card-title page-nav">Awards
                            &amp;
                            Recognitions</span></a>
                    <a href="https://occamsadvisory.com/blog/media-mentions/"
                        class="mob-item-card"><span class="mob-item-card-title page-nav">Media
                            Mentions</span></a>
                    <a href="{{ url('testimonials') }}" class="mob-item-card"><span
                            class="mob-item-card-title page-nav">Testimonials</span></a>
                    <a href="https://occamsadvisory.com/blog/press-release/" class="mob-item-card"><span
                            class="mob-item-card-title page-nav">Press
                            Release</span></a>
                </div>
                <div class="cap-footer">
                    <span class="cap-footer-text caption">Looking for something specific?</span>
                    <a style="letter-spacing: normal;" href="{{ url('insights') }}" class="cap-footer-cta eyebrow">Browse all insights &rarr;</a>
                </div>
            </div>
        </div>

        <!-- About -->
        <div class="mob-section mob-has-sub">
            <button class="mob-section-hdr">
                <span class="mob-section-hdr-text">About</span>
                <i class="fa-solid fa-angle-down mob-section-chevron"></i>
            </button>
            <div class="mob-section-content">
                <div class="cap-hdr">
                    <span class="cap-hdr-label caption">About</span>
                    <span class="cap-hdr-line"></span>
                    <span class="cap-hdr-tagline caption">The thinking, the discipline, and the people behind the work</span>
                </div>
                <div class="mob-cards">
                    @foreach ($aboutLinks as $aboutLink)
                        <a href="{{ $aboutLink['href'] }}" class="mob-item-card"><span
                                class="mob-item-card-title page-nav">{{ $aboutLink['label'] }}</span></a>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Partner -->
        <div class="mob-section">
            <a href="{{ url('partner-with-occams') }}" class="mob-section-hdr">
                <span class="mob-section-hdr-text">Partner with Us</span>
            </a>
        </div>

        <!-- Book a demo CTA -->
        <div class="mob-login-footer">
            <a href="https://calendly.com/occams-connect1/initial-30-minute-free-consultation" target="_blank" class="mob-cta-btn cta-medium">
                Get in touch
            </a>
        </div>

    </div><!-- /#mobileMenu -->

    @yield('content')

    @include('layouts.web.footer-test')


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
        </script>


        <script>
            $(document).ready(function() {
                var navLogo = "{{ asset('assets/images/new-logo.png') }}";
                $(".nav-main-box").addClass("nav-logo");
                $(".logo_mobile").attr("src", navLogo);

                function updateHamburgerColor() {
                    if ($('.ham-menu').hasClass('mob-active')) {
                        $('.ham-menu span').css('background-color', 'white');
                        return;
                    }

                    $('.ham-menu span').css('background-color', window.scrollY < 50 ? 'white' : 'black');
                }

                updateHamburgerColor();
                $(window).on('scroll', updateHamburgerColor);
            });
        </script>


        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const menuBoxes = document.querySelectorAll('.service-menu-main-box');
                const rightPanels = document.querySelectorAll(
                    '.bsgi-service-inner-right, .ftps-service-inner-right, .cmib-service-inner-right, .tax-service-inner-right'
                );

                menuBoxes.forEach((box) => {
                    box.addEventListener('mouseenter', () => {

                        menuBoxes.forEach(b => b.classList.remove('active-hover'));

                        box.classList.add('active-hover');

                        rightPanels.forEach(panel => panel.style.display = 'none');

                        const matchedClass = Array.from(box.classList).find(cls =>
                            cls.endsWith('-service-inner-left')
                        );

                        if (matchedClass) {
                            const targetClass = matchedClass.replace('-left', '-right');
                            const targetPanel = document.querySelector(`.${targetClass}`);
                            if (targetPanel) {
                                targetPanel.style.display = 'flex';
                            }
                        }
                    });
                });
            });
        </script>
    @endpush





    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script>


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"
        integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="assets/js/popper.min.js"></script>

    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/11.0.4/js/utils.js"></script>
    <script src="https://kenwheeler.github.io/slick/slick/slick.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"
        integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous">
    </script>
    <script src="//code.tidio.co/f0hx9brbisijbxm6slajla7gkzmrbqbf.js" async></script>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>




    <script>
        document.addEventListener('DOMContentLoaded', function() {
            function openTidioChat() {
                if (typeof tidioChatApi === 'undefined') {
                    return;
                }

                tidioChatApi.display(true);
                tidioChatApi.open();
            }

            document.addEventListener('click', function(event) {
                var chatButton = event.target.closest('.chatButton');

                if (!chatButton) {
                    return;
                }

                event.preventDefault();
                openTidioChat();
            });
        });
    </script>



    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const dropdowns = document.querySelectorAll('.has-children');

            dropdowns.forEach(dropdown => {
                dropdown.addEventListener('click', function() {
                    this.classList.toggle('open');
                    const childrenMenu = this.querySelector('.children');
                    childrenMenu.classList.toggle('show');
                });
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            $('.slick-prev').attr('id', 'slick_prev');
            $('.slick-next').attr('id', 'slick-next');
        });
    </script>
    <script>
        $(document).ready(function() {
            $(".card-header").click(function() {
                if ($(this).next(".card-body").hasClass("active")) {
                    $(this).next(".card-body").removeClass("active").slideUp()
                    $(this).children("span").removeClass("fa-minus").addClass("fa-plus")
                } else {
                    $(".card_1 .card-body").removeClass("active").slideUp()
                    $(".card_1 .card-header span").removeClass("fa-minus").addClass("fa-plus");
                    $(this).next(".card-body").addClass("active").slideDown()
                    $(this).children("span").removeClass("fa-plus").addClass("fa-minus")
                }
            })
        })


        $(document).ready(function() {
            $('.slider__main').slick({
                infinite: false,
                slidesToShow: 1,
                slidesToScroll: 1,
                arrows: false,
                dots: false,
            });
            $('.slider__thumbs').slick({
                infinite: true,
                variableWidth: true,
                arrows: true,
                dots: true,
                centerPadding: '40px',
                slidesToShow: 1,
                slidesToScroll: 1,
                autoplay: true,
                autoplaySpeed: 2000,

            });

            $('.slider__thumbs .item').click(function(e) {
                e.preventDefault();
                var currentIndex = $(this).index();
                $('.slider__thumbs .item').removeClass('active');
                $(this).addClass('active');
                $('.slider__main').slick('slickGoTo', currentIndex);
            });
            $('.slider__main').on('swipe', function(event, slick, direction) {
                var currentIndex = $('.slider__main').slick('slickCurrentSlide');
                $('.slider__thumbs .item').removeClass('active');
                $('.slider__thumbs .item').eq(currentIndex).addClass('active');
                $('.slider__thumbs').slick('slickGoTo', currentIndex);
            });

            $('.slider--vdo .slider__main').on('beforeChange', function(event, slick, direction) {
                $('#v1')[0].contentWindow.postMessage('{"event":"command","func":"' + 'pauseVideo' +
                    '","args":""}', '*');
                $('#v2')[0].contentWindow.postMessage('{"event":"command","func":"' + 'pauseVideo' +
                    '","args":""}', '*');
                $('#v3')[0].contentWindow.postMessage('{"event":"command","func":"' + 'pauseVideo' +
                    '","args":""}', '*');
                $('#v4')[0].contentWindow.postMessage('{"event":"command","func":"' + 'pauseVideo' +
                    '","args":""}', '*');
                $('#v5')[0].contentWindow.postMessage('{"event":"command","func":"' + 'pauseVideo' +
                    '","args":""}', '*');
            });

            $('.slider__thumbs .item').width($('.slider__main').width() / 3 - 20);
        })

        $(window).on('resize', function() {
            $('.slider__thumbs .item').width($('.slider__main').width() / 3 - 20);
        })
    </script>



    <script type="text/javascript">
        function show1() {
            document.getElementById('individual_box').style.display = 'none';
            document.getElementById('business_box').style.display = 'block';
        }

        function show2() {
            document.getElementById('individual_box').style.display = 'block';
            document.getElementById('business_box').style.display = 'none';
        }
    </script>

    <script type="text/javascript">
        $('.videos-slider-2').slick({
            autoplay: false,
            slidesToScroll: 1,
            slidesToShow: 1,
            arrows: false,
            dots: false,
            prevHtml: '<i class="fa fa-angle-left"></i>',
            nextHtml: '<i class="fa fa-angle-right"></i>',
            asNavFor: '.slider-nav-thumbnails',
        });

        $('.slider-nav-thumbnails').slick({
            autoplay: false,
            slidesToShow: 1,
            slidesToScroll: 1,
            asNavFor: '.videos-slider-2',
            dots: true,
            focusOnSelect: true,
            arrows: true,
            variableWidth: true
        });

        $('.slider-nav-thumbnails .slick-slide').removeClass('slick-active');

        $('.slider-nav-thumbnails .slick-slide').eq(0).addClass('slick-active');

        $('.videos-slider-2').on('beforeChange', function(event, slick, currentSlide, nextSlide) {
            var mySlideNumber = nextSlide;
            $('.slider-nav-thumbnails .slick-slide').removeClass('slick-active');
            $('.slider-nav-thumbnails .slick-slide').eq(mySlideNumber).addClass('slick-active');
        });
    </script>


    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>

    <script>
        AOS.init();
    </script>






    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const shareButton = document.querySelector(".share-button");
            const shareOptions = document.getElementById("shareOptions");

            function toggleShareOptions() {
                shareOptions.classList.toggle("show");
            }

            function closeShareOptions(event) {
                if (!shareButton.contains(event.target) && !shareOptions.contains(event.target)) {
                    shareOptions.classList.remove("show");
                }
            }

            shareButton.addEventListener("click", function(event) {
                event.stopPropagation();
                toggleShareOptions();
            });

            document.addEventListener("click", closeShareOptions);
        });
    </script>
    <script>
        function bookmarkPage() {
            const title = document.title;
            const url = window.location.href;

            if (window.sidebar && window.sidebar.addPanel) {
                window.sidebar.addPanel(title, url, '');
            } else if (window.external && ('AddFavorite' in window.external)) {
                window.external.AddFavorite(url, title);
            } else if (window.opera && window.print) {
                this.title = title;
                return true;
            } else {
                alert('Press ' + (navigator.userAgent.toLowerCase().indexOf('mac') != -1 ? 'Command/Cmd' : 'Ctrl') +
                    ' + D to bookmark this page.');
            }
        }
    </script>

    <script>
        (function() {
            var mobMenu = document.getElementById('mobileMenu');
            var hamMenu = document.querySelector('.ham-menu');
            var navHeader = document.querySelector('.nav-header');

            function openMenu() {
                mobMenu.classList.add('mob-active');
                hamMenu.classList.add('mob-active');
                if (navHeader) navHeader.classList.add('mob-menu-active');
                hamMenu.querySelectorAll('span').forEach(function(span) {
                    span.style.backgroundColor = '#ffffff';
                });
                document.body.style.overflow = 'hidden';
            }

            function closeMenu() {
                mobMenu.classList.remove('mob-active');
                hamMenu.classList.remove('mob-active');
                if (navHeader) navHeader.classList.remove('mob-menu-active');
                hamMenu.querySelectorAll('span').forEach(function(span) {
                    span.style.backgroundColor = window.scrollY < 50 ? '#ffffff' : '#000000';
                });
                document.body.style.overflow = '';
            }

            if (hamMenu) hamMenu.addEventListener('click', function() {
                mobMenu.classList.contains('mob-active') ? closeMenu() : openMenu();
            });

            // Close when tapping the dark area outside a content card
            mobMenu.addEventListener('click', function(e) {
                if (e.target === mobMenu) closeMenu();
            });

            // Accordion: one section open at a time
            document.querySelectorAll('.mob-has-sub > .mob-section-hdr').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    var parent = this.closest('.mob-has-sub');
                    var isOpen = parent.classList.contains('mob-sub-open');
                    document.querySelectorAll('.mob-has-sub').forEach(function(el) {
                        el.classList.remove('mob-sub-open');
                    });
                    if (!isOpen) parent.classList.add('mob-sub-open');
                });
            });
        })();
    </script>

    <script>
        function toggleServicesMenu() {
            const servicesMenu = document.getElementById('servicesMenu');
            const isHidden = servicesMenu.style.display === 'none';

            servicesMenu.style.display = isHidden ? 'block' : 'none';
        }

        document.getElementById('serviceMenuToggle').addEventListener('click', function() {
            toggleServicesMenu();
        });
    </script>

    <script>
        function toggleResourceMenu() {
            const resourceMenu = document.getElementById('resourceMenu');
            const isHiddenres = resourceMenu.style.display === 'none'


            resourceMenu.style.display = isHiddenres ? 'block' : 'none';

        }
        document.getElementById('resourceMenuToggle').addEventListener('click', function() {
            toggleResourceMenu();
        });
    </script>


    <script>
        document.querySelectorAll("img").forEach(img => {
            if (img.src.includes("/blog/")) {
                img.src = img.src.replace("/blog/", "/blog-assets/");
            }
        });


        document.querySelectorAll("*").forEach(el => {
            const bg = window.getComputedStyle(el).getPropertyValue('background-image');
            if (bg.includes('/blog/')) {
                const newBg = bg.replace('/blog/', '/blog-assets/');
                el.style.backgroundImage = newBg;
            }
        });


        document.querySelectorAll("a[href$='.pdf']").forEach(link => {
            if (link.href.includes("/blog/")) {
                link.href = link.href.replace("/blog/", "/blog-assets/");
            }
        });
    </script>


    @stack('bottom_script')

    <script>
        (function() {
            if (window.matchMedia('(max-width: 991px)').matches) return;

            function setupMegaDropdown(options) {
                var trigger = document.querySelector(options.triggerSelector);
                var menu = document.getElementById(options.menuId);
                var toggle = trigger ? trigger.querySelector(options.toggleSelector) : null;
                if (!trigger || !menu || !toggle) return null;

                var hideTimer;
                var pinned = false;

                function markActive() {
                    trigger.classList.add('is-active');
                }

                function clearActive() {
                    if (!trigger.dataset.pageActive) {
                        trigger.classList.remove('is-active');
                    }
                }

                function open() {
                    clearTimeout(hideTimer);
                    menu.classList.add('is-open');
                    markActive();
                }

                function close(force) {
                    if (pinned && !force) return;

                    clearTimeout(hideTimer);
                    hideTimer = setTimeout(function() {
                        menu.classList.remove('is-open');
                        clearActive();
                    }, force ? 0 : 150);
                }

                function pin() {
                    pinned = true;
                    open();
                }

                function unpin() {
                    pinned = false;
                    close(true);
                }

                trigger.addEventListener('mouseenter', open);
                trigger.addEventListener('mouseleave', function() {
                    close(false);
                });
                menu.addEventListener('mouseenter', open);
                menu.addEventListener('mouseleave', function() {
                    close(false);
                });

                var api = {
                    trigger: trigger,
                    menu: menu,
                    unpin: unpin,
                    isPinned: function() {
                        return pinned;
                    }
                };

                toggle.addEventListener('click', function(event) {
                    event.preventDefault();
                    event.stopPropagation();

                    if (pinned) {
                        unpin();
                        return;
                    }

                    dropdowns.forEach(function(dropdown) {
                        if (dropdown !== api) dropdown.unpin();
                    });

                    pin();
                });

                return api;
            }

            var dropdowns = [
                setupMegaDropdown({
                    triggerSelector: '.cap-nav-item',
                    menuId: 'capMegaMenu',
                    toggleSelector: '.cap-arrow'
                }),
                setupMegaDropdown({
                    triggerSelector: '.ind-nav-item',
                    menuId: 'indMegaMenu',
                    toggleSelector: '.ind-arrow'
                }),
                setupMegaDropdown({
                    triggerSelector: '.res-nav-item',
                    menuId: 'resMegaMenu',
                    toggleSelector: '.res-arrow'
                }),
                setupMegaDropdown({
                    triggerSelector: '.about-nav-item',
                    menuId: 'aboutMegaMenu',
                    toggleSelector: '.about-arrow'
                })
            ].filter(Boolean);

            document.addEventListener('click', function(event) {
                dropdowns.forEach(function(dropdown) {
                    if (!dropdown.isPinned()) return;

                    var clickedInsideTrigger = dropdown.trigger.contains(event.target);
                    var clickedInsideMenu = dropdown.menu.contains(event.target);

                    if (!clickedInsideTrigger && !clickedInsideMenu) {
                        dropdown.unpin();
                    }
                });
            });

            document.addEventListener('keydown', function(event) {
                if (event.key !== 'Escape') return;
                dropdowns.forEach(function(dropdown) {
                    dropdown.unpin();
                });
            });
        })();
    </script>

    <script>
        /* ── Dropdown card active state (works when real hrefs are added to cap-cards) ── */
        (function() {
            var path = window.location.pathname.replace(/\/$/, '');
            var hash = window.location.hash || '';
            var host = window.location.host;

            function parseHref(href) {
                if (!href || href === '#') return null;
                try {
                    var url = new URL(href, window.location.origin);
                    return {
                        host: url.host,
                        path: url.pathname.replace(/\/$/, ''),
                        hash: url.hash || ''
                    };
                } catch (e) {
                    return null;
                }
            }

            /* Highlight matching dropdown cards and activate their parent nav trigger */
            var cardParentMap = [{
                    cards: '#capMegaMenu .cap-card',
                    trigger: '.cap-nav-item'
                },
                {
                    cards: '#indMegaMenu .cap-card',
                    trigger: '.ind-nav-item'
                },
                {
                    cards: '#resMegaMenu .cap-card',
                    trigger: '.res-nav-item'
                },
                {
                    cards: '#aboutMegaMenu .cap-card',
                    trigger: '.about-nav-item'
                },
            ];

            cardParentMap.forEach(function(group) {
                var activeMatch = null;

                document.querySelectorAll(group.cards).forEach(function(card) {
                    var target = parseHref(card.getAttribute('href'));
                    if (!target) return;
                    if (target.host !== host) return;

                    var isSamePageAnchor = target.hash && target.path === path;
                    var isMatch = isSamePageAnchor ?
                        hash === target.hash :
                        (path === target.path || path.startsWith(target.path + '/'));

                    if (isMatch) {
                        var score = target.path.length + (target.hash ? target.hash.length : 0);
                        if (!activeMatch || score > activeMatch.score) {
                            activeMatch = {
                                card: card,
                                score: score
                            };
                        }
                    }
                });

                if (activeMatch) {
                    activeMatch.card.classList.add('cap-active');
                    var trigger = document.querySelector(group.trigger);
                    if (trigger) {
                        trigger.classList.add('is-active');
                        trigger.dataset.pageActive = 'true';
                    }
                }
            });
        })();
    </script>

    <script>
        (function() {
            if (typeof window === 'undefined' || typeof Lenis === 'undefined') return;

            const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (prefersReducedMotion) return;

            const lenis = new Lenis({
                duration: 1.05,
                autoRaf: true,
                anchors: true,
                stopInertiaOnNavigate: true,
                smoothWheel: true,
                wheelMultiplier: 0.9,
                touchMultiplier: 1.1,
                syncTouch: true,
                syncTouchLerp: 0.08,
                gestureOrientation: 'vertical',
                allowNestedScroll: true,
            });

            function syncHashScroll() {
                if (!window.location.hash) return;

                const target = document.querySelector(window.location.hash);
                if (!target) return;

                requestAnimationFrame(function() {
                    lenis.resize();
                    lenis.scrollTo(target, {
                        immediate: true,
                        force: true,
                    });
                });
            }

            syncHashScroll();
            window.addEventListener('load', syncHashScroll, {
                once: true
            });
            window.__occamsLenis = lenis;
        })();
    </script>
</body>

</html>
