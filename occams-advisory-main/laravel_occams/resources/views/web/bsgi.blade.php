@extends('layouts.new-layout')

@section('title', "Business Growth Incubation | Propel Your Venture with Occam's Advisory")

@section('meta_description', "Tap into Occam's Advisory's business growth incubation services to accelerate your venture's success through expert guidance, strategy, and support.")

@section('meta_keywords', "")

@push('top_css')
<style>
        .bsgi-page-banner {
            background: url("./assets/images/service-images/business-services-growth-incubation-banner.webp");
            background-position: center;
            background-size: cover;
            background-repeat: no-repeat;
        }

        .bsgi-page-banner-mobile {
            background: url("./assets/images/service-images/business-services-growth-incubation-banner-mobile.webp");
            background-position: center;
            background-size: cover;
            background-repeat: no-repeat;
        }

        .sticky {
            position: fixed;
            position: fixed;
            top: 80px;
            width: 100%;
            z-index: 99999;
            background-color: white;
            box-shadow: 0 0px 2px rgb(0 0 0 / 45%);
            padding: 5px 0px;

        }

        .service-lp-tab button.active {
            color: #000;
            font-family: Inter;
            font-size: 1rem;
            font-style: normal;
            font-weight: 600;
            line-height: normal;
            border-radius: 2.1875rem;
            border: 2px solid #F36B21;
        }

        .bsgi-page-title h1 {
            color: #FFF;
            font-family: Inter;
            font-size: 4.375rem;
            font-style: normal;
            font-weight: 700;
            line-height: normal;
            letter-spacing: 0.875rem;
        }

        .bsgi-page-title p {
            color: #FFF;
            font-family: Inter;
            font-size: 2rem;
            font-style: normal;
            font-weight: 600;
            line-height: normal;
        }

        /* .bsgi-page-title {
            padding: 9.37rem 0rem 12.5rem 0rem;
        } */

        .service-overview-content h2 {
            color: #000;
            font-family: Inter;
            font-size: 1.6875rem;
            font-style: normal;
            font-weight: 600;
            line-height: normal;
        }

        .service-overview-image {
            position: relative;
        }

        .service-overview-content p {
            color: #2E2E2E;
            font-family: Inter;
            font-size: 1.125rem;
            font-style: normal;
            font-weight: 400;
            line-height: 1.875rem;
            /* 166.667% */
        }

        .service-overview-image img {
            height: 630px;
            border-radius: 2.5rem;
        }

        .more-under-bsgi {
            text-align: center;
        }

        .image-content {
            position: absolute;
            top: 50px;
            padding: 0px 50px;
        }

        .image-content h6 {
            color: #FFF;
            font-family: Inter;
            font-size: 2rem;
            font-style: normal;
            font-weight: 600;
            line-height: 2.8125rem;
        }

        .image-content p {
            color: #FFF;
            font-family: Inter;
            font-size: 1.125rem;
            font-style: normal;
            font-weight: 300;
            line-height: normal;
        }
    </style>
    <style>
        .new-teams-box img {
            width: 100%;
            /* height: 290px; */
            /* background: red; */
            border-radius: 38px;
            /* box-shadow: inset 0px 0px 1.5px 0px black; */
            box-shadow: 0px 3px 6px #00000029;
        }

        .new-teams-box {
            /* background: yellow; */
            margin-top: 30px !important;
            margin-top: 30px !important;
            /* width: 342px; */
            position: relative;

        }


        .read-more-cta {
            text-decoration: none;
            padding: 3px 10px 4px 11px !important;
            margin: unset !important;
            color: white;
            font-size: 12px;
            border: 1px solid white;
            border-radius: 12px;
            font-weight: 500;
            cursor: pointer;
            position: absolute;
            bottom: 0px;
            left: 58px;
            opacity: 0;
            transition: all .5s ease-in-out;
        }

        .new-teams-box p {
            padding: 0px !important;
            margin: unset !important;
        }

        .new-teams-box h4 {
            padding: 18px 0px 0px 0px !important;
            margin: unset !important;
        }

        .teams-row {
            display: flex;
            justify-content: center;
            /* gap: 40px; */
            text-align: left !important;
        }

        .image-box-details h4 {
            font-size: 22px;
            color: #ffffff;
            line-height: 34px;
            font-family: "Lato", arial, sans-serif;
            padding: 18px 0px 4px 0px !important;
        }

        .image-box-details p {
            font-size: 16px;
            color: #ffffff;
            line-height: 24px;
            font-family: "Lato", arial, sans-serif;
            padding: 0px 0px 10px 0px !important;

        }

        .lkin-icon a {
            border: 2px solid black;
            padding: width;
            text-align: center;
            padding: 8px 15px 7px 18px;
            border-radius: 38px;
            color: black;
            font-size: 15px;
            font-weight: 500;
        }

        .lkin-icon a:hover {
            background: #0087BD;
            color: white;
            transition: all .3s ease-in-out;
            border: 1px solid #0087BD;
        }

        .fa-linkedin {
            padding-right: 4px;
            position: relative;
            top: 2px;

        }

        .left-side-deatils h1 {
            color: #FF6A00;
            font-size: 24px;
            font-weight: 100;
            line-height: 29px;
            text-align: left;
            font-family: "Lato", arial, sans-serif;

        }

        .right-side-details h1 {
            color: #FF6A00;
            font-size: 24px;
            font-weight: 100;
            line-height: 29px;
            text-align: left;
            font-family: "Lato", arial, sans-serif;

        }

        .left-side-deatils h2 {
            color: #0087BD;
            font-size: 36px;
            font-weight: 500;
            line-height: 44px;
            text-align: left;
            font-family: "Lato", arial, sans-serif;

        }

        .right-side-details h2 {
            color: #0087BD;
            font-size: 36px;
            font-weight: 500;
            line-height: 44px;
            text-align: left;
        }

        .right-side-details p {
            font-size: 16px;
            line-height: 28px;
            color: #000000;
            font-family: "Lato", arial, sans-serif;
            padding: 0px 90px 0px 0px;

        }

        .span-box button {
            border: 1px solid #CFCFCF;
            border-radius: 24px;
            padding: 8px 15px 10px 15px;
            color: #000000;
            cursor: pointer;
            background: white;
        }

        .span-box button:hover {
            background: #FF6A00;
            color: #ffffff;
            transition: all .3s ease-in-out;
            border: 1px solid white;
        }

        .line-vertical-details::before {
            content: "";
            width: 1px;
            height: 64px;
            display: block;
            background-color: #C5C5C5;
            position: absolute;
            left: -17px;
            top: 30px;
        }


        .orange-div {
            position: relative;
        }

        .orange-div::before {
            content: '';
            width: 13px;
            height: 13px;
            border-radius: 50px;
            background: #FF6A00;
            /* color: #FF6A00; */
            display: block;
            position: relative;
            top: 18px;
            margin-left: -23px;
            border: 3px solid #FFDDC5;
        }

        .verticl-line {
            padding-left: 20px;
        }

        .verticl-line h5 {
            color: #000000;
            font-size: 16px;
            line-height: 19px;
            font-weight: 700;
            margin: unset;
            font-family: "Lato", arial, sans-serif;

        }

        .verticl-line p {
            font-size: 14px;
            color: #000000;
            font-family: "Lato", arial, sans-serif;

        }

        .p-focus {
            margin-top: 60px;
        }

        .edu {
            margin-top: 60px;
        }

        .edu p {
            color: #000000;
            font-size: 16px;
            line-height: 28px;
        }

        .similar-profile h1 {
            font-size: 24px;
            color: #FF6A00;
            line-height: 29px;
            font-family: "Lato", arial, sans-serif;
            margin: unset;
        }

        .similar-profile h2 {
            color: #0087BD;
            font-size: 36px;
            line-height: 44px;
            font-family: "Lato", arial, sans-serif;
            font-weight: 700;
        }

        .span-box ul li {
            list-style: none;
        }

        .edu ul li {
            list-style: none;
        }

        .cta-box {
            display: flex;
            justify-content: start;
            align-items: center;
            gap: 20px;
            margin-top: 11px;

        }

        .ext-publi {
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            gap: 20px;
        }
    </style>
@endpush

@section('content')
    <section class="bsgi-page-banner mobile_display_none">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="bsgi-page-title">
                        <h1>BSGI</h1>
                        <p>Business Services & Growth Incubation</p>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section class="bsgi-page-banner-mobile mobile_display_block">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="bsgi-page-title">
                        <h1>BSGI</h1>
                        <p>Business Services & Growth Incubation</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div class="spacing d-none d-sm-block d-md-block d-lg-none"></div>

    <section class="service-lp-tab mobile_display_none">
        <div class="container ">
            <div class="row">
                <div class="col-lg-8">
                    <div class="service-tabs-box">
                        <a href="#overview" class="tab-btn">Overview</a>
                        <a href="#explore" class="tab-btn">Explore Capabilities</a>
                        <a href="#awards" class="tab-btn">Awards</a>
                        <a href="#deep-blog" class="tab-btn">Blog - Deep Insights</a>
                        <a href="#team-members" class="tab-btn">Team Members</a>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="sticky-share-box">
                        <div class="share-button-container">
                            <button class="share-button" onclick="toggleShareOptions()">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none">
                                    <g clip-path="url(#clip0_1869_253)">
                                        <path
                                            d="M18 16.08C17.24 16.08 16.56 16.38 16.04 16.85L8.91 12.7C8.96 12.47 9 12.24 9 12C9 11.76 8.96 11.53 8.91 11.3L15.96 7.19C16.5 7.69 17.21 8 18 8C19.66 8 21 6.66 21 5C21 3.34 19.66 2 18 2C16.34 2 15 3.34 15 5C15 5.24 15.04 5.47 15.09 5.7L8.04 9.81C7.5 9.31 6.79 9 6 9C4.34 9 3 10.34 3 12C3 13.66 4.34 15 6 15C6.79 15 7.5 14.69 8.04 14.19L15.16 18.35C15.11 18.56 15.08 18.78 15.08 19C15.08 20.61 16.39 21.92 18 21.92C19.61 21.92 20.92 20.61 20.92 19C20.92 17.39 19.61 16.08 18 16.08Z"
                                            fill="#323232" />
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_1869_253">
                                            <rect width="24" height="24" fill="white" />
                                        </clipPath>
                                    </defs>
                                </svg>
                            </button>
                            <div class="social-share-options" id="shareOptions">
                                <a href="https://www.facebook.com/occamsadvisory" target="_blank" class="facebook">
                                    <i class="fa-brands fa-facebook"></i>
                                </a>
                                <a href="https://twitter.com/occamsadvisory" target="_blank" class="twitter">
                                    <i class="fa-brands fa-x-twitter"></i>
                                </a>
                                <a href="https://www.linkedin.com/company/occamsadvisory/" target="_blank" class="linkedin">
                                    <i class="fa-brands fa-linkedin"></i>
                                </a>
                            </div>
                        </div>
                        <button class="bookmark-button" onclick="bookmarkPage()">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none">
                                <g clip-path="url(#clip0_1881_636)">
                                    <path
                                        d="M17 3H7C5.9 3 5.01 3.9 5.01 5L5 21L12 18L19 21V5C19 3.9 18.1 3 17 3ZM17 18L12 15.82L7 18V5H17V18Z"
                                        fill="#323232" />
                                </g>
                                <defs>
                                    <clipPath id="clip0_1881_636">
                                        <rect width="24" height="24" fill="white" />
                                    </clipPath>
                                </defs>
                            </svg>
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <div class="spacing mobile_display_none" id="bgsi-overview"></div>

    {{-- overview section  --}}

    <div class="container section" id="overview">
        <div class="row">
            <div class="col-md-12 col-lg-6">
                <div class="service-overview-image">
                    <img src="https://occamsadvisory.com/assets/images/Business-Services-&-Growth-Incubation.gif"
                        alt="overview">
                </div>
            </div>

            <div class="col-md-12 col-lg-6">
                <div class="service-overview-content">
                    <h1>
                        <span style="font-size: 3.25rem" class="new-color">Overview</span>
                    </h1>
                    <h2>Business Services & Growth Incubation</h2>
                    <p>Our Business Services & Growth Incubation provides start-ups and small businesses growth incubation
                        and essential business services. We foster the development of early-stage ventures by providing
                        business services and resources. In addition to the much-needed guidance to emerging entrepreneurs,
                        Occams’ BSGI provides essential business services such as financial Accounting Advisory, Structuring
                        & Incorporation, Human Capital Advisory (HCA), Marketing & Branding Services (MBS) under a
                        subscription model. HCA is of specific importance as start-ups find it difficult to attract and
                        retain talent. Occams HCA offers highly customized solutions for our clients’ diverse needs. Hiring
                        and retaining quality talent is arguably the greatest responsibility of management and Occams has
                        helped several of its clients achieve exceptional results.
                        <br> <br>
                        Depending upon the range and complexity of their needs, our clients may sign for a buffet style
                        all-in-one service structure. Thus, Occams BSGI Services is almost like hiring a team of experts.
                        This is a great feature for small businesses, as many of them have neither the need nor the budget
                        for a full-time person to take care of their essential business services.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="mobile-space" id="explore-bsgi"></div>


    <section class="section" id="explore">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="more-under-bsgi">
                        <h1>
                            <span class="new-color">Explore Capabilities</span>
                            <p>Our BSGI division offers tailored solutions in strategic planning, tax advisory, and
                                operational efficiency to drive sustainable growth for your business.</p>
                        </h1>
                    </div>
                </div>
            </div>
        </div>

        {{-- <div class="mobile-space"></div> --}}


        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="service-explore-box">
                        <h1>Structuring, Incorporation & <br> Accounting Advisory</h1>

                        <p>One of the key questions, when starting a business, is choosing a structure that affords the
                            ability to meet the ascertained goals. Structural differences can affect the foundation in a
                            significant way. A solid structure</p>

                        <a href="{{ url('structuring-incorporation-accounting-advisory-new') }}" target="_blank"
                            class="orange_button"><span class="btn-text-orange">Read More<i
                                    class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="service-explore-box">
                        <h1 class="">Process Efficiency, Compliance, Tax Planning & Filing</h1>

                        <p class="">A business competency is in many ways driven by an analytical review of how it is
                            managed. Occams
                            helps our clients by a thorough review of their process efficiency, fraud prevention,
                            operational effectiveness</p>

                        <a href="{{ url('process-efficiency-compliance-tax-planning-filing-new') }}" target="_blank"
                            class="orange_button"><span class="btn-text-orange">Read More<i
                                    class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="service-explore-box">
                        <h1>Brand Building, Mobile <br> Marketing & Data Analytics</h1>

                        <p>While digital and mobile marketing has everyone’s attention today, we at Occams consistently
                            advise our clients to focus on defining, communicating and strengthening their brand identity.
                            The aura of a strong brand</p>

                        <a href="{{ url('brand-building-mobile-marketing-data-analytics-new') }}" target="_blank"
                            class="orange_button"><span class="btn-text-orange">Read More<i
                                    class="fas fa-arrow-right"></i></a>
                    </div>
                </div>


                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="service-explore-box">
                        <h1>Digital Presence & <br>Social Media</h1>

                        <p>The digital landscape has changed dramatically over the past few years. Search Engine
                            Optimization (SEO) – essentially a series of tactics to increase a website’s visibility in
                            search engine results,</p>

                        <a href="{{ url('digital-presence-social-media-new') }}" target="_blank"
                            class="orange_button"><span class="btn-text-orange">Read More<i
                                    class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="service-explore-box">
                        <h1>Information Technology <br> Services</h1>

                        <p>Information Technology (IT) has increasingly emerged as a key enabler to businesses. We at Occams
                            believe that IT should improve the ability of businesses to succeed. We help our clients
                            increase</p>

                        <a href="{{ url('information-technology-services-new') }}" target="_blank"
                            class="orange_button"><span class="btn-text-orange">Read
                                More<i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>



            </div>
        </div>
    </section>

    <div class="mobile-space"></div>

    <!-- Awards Tab -->
    <section id="awards" class="section">
        <x-web.sticker />
    </section>

    <div class="mobile-space"></div>
    {{-- blog section  --}}

    <section class="section" id="deep-blog">
        <x-web.deep-blog />
    </section>


    <section class="section" id="team-members">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="more-under-bsgi">
                        <h1>
                            <span class="new-color">Leadership Team</span>
                            <p>Leading BSGI with strategic vision, tax expertise, and efficiency to empower client growth.</p>
                        </h1>
                    </div>
                </div>
            </div>
        </div>

        <div class="container">
            <div class="row teams-row">
                <div class="col-md-4 new-teams-box image-box-details" data-aos="fade-up" data-aos-duration="1000">
                    <img src="https://www.occamsadvisory.com/assets/images/David-King.webp" alt="David-King"
                        class="img-fluid">
                    <div class="detail-box">
                        <h4>David King</h4>
                        <p>Deputy CEO</p>
                    </div>
                    <a href="" class="read-more-cta" data-toggle="modal" data-target="#david"> Read More </a>
                </div>

                <div class="col-md-4 new-teams-box image-box-details" data-aos="fade-up" data-aos-duration="1000">
                    <img src="https://www.occamsadvisory.com/assets/images/Vardhman-Shah.webp" alt="Vardhaman Shah"
                        class="img-fluid">
                    <div class="detail-box">
                        <h4>Vardhman Shah</h4>
                        <p>Vice-President Client Origination</p>
                    </div>
                    <a href="" data-toggle="modal" data-target="#vardhman" class="read-more-cta"> Read More </a>
                </div>

                <div class="col-md-4 new-teams-box image-box-details" data-aos="fade-up" data-aos-duration="1000">
                    <img src="https://www.occamsadvisory.com/assets/images/Amber-e.webp" alt="Amber E Kellogg"
                        class="">
                    <div class="detail-box">
                        <h4>Amber E Kellogg</h4>
                        <p>VP - Affiliate Origination & Management</p>
                    </div>
                    <a href="" data-toggle="modal" data-target="#amber" class="read-more-cta"> Read More </a>
                </div>
            </div>
        </div>
    </section>

    <div class="mobile-space"></div>

    {{-- help box section  --}}
    <x-help />

@stop

@push('bottom_script')
    <script>
        $(document).ready(function() {
            $(".nav-main-box").addClass("nav-logo");
            $(".nav-logo .logo").attr("src",
                "https://occamsadvisory.com/wp-content/uploads/2023/09/white_logo.svg");
        });

        $(window).scroll(function() {
            // alert("3");
            if ($(document).scrollTop() > 50) {
                $(".nav-logo .logo").attr("src", "assets/Occams_Logo_SVG.svg");
            } else {
                $(".nav-logo .logo").attr("src",
                    "https://occamsadvisory.com/wp-content/uploads/2023/09/white_logo.svg");

            }
        });
    </script>

    <script>
        $(document).ready(function() {
            // Initial setup
            $(".nav-main-box").addClass("nav-logo");
            $(".logo_mobile").attr("src", "https://occamsadvisory.com/wp-content/uploads/2023/09/white_logo.svg");
            $('.ham-menu span').css('background-color', 'white');
        });

        $(window).scroll(function() {
            // Change logo and hamburger menu color based on scroll position
            if ($(document).scrollTop() > 50) {
                $(".logo_mobile").attr("src", "assets/Occams_Logo_SVG.svg");
                $('.ham-menu span').css('background-color', '#0087bd');
            } else {
                $(".logo_mobile").attr("src",
                    "https://occamsadvisory.com/wp-content/uploads/2023/09/white_logo.svg");
                $('.ham-menu span').css('background-color', 'white');
            }
        });
    </script>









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

    {{-- script to add active classes to tab while scrolling  --}}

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
                            top: targetSection.offsetTop - 50, // Adjust if necessary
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
@endpush
