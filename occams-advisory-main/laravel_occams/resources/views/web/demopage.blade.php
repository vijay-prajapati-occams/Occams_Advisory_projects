@extends('layouts.new-layout')

@section('title', 'Employer of Record (EOR) Services India - Fast & Easy Hiring Across India')

@section('meta_description',
    ' Hire employees in India without setting up a legal entity. Our Employer of Record (EOR)
    services handle payroll, taxes, and compliance so you can build your team quickly and stay fully compliant.')

@section('meta_keywords', '')

@push('top_css')
    <style>
        .eor-banner {
            background-image: url("./assets/images/eor/eor-banner.webp");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .how-it-works-outer {
            position: relative;
        }

        .how-it-works-outer img {
            border-radius: 1.25rem;
            filter: brightness(0.9);
        }

        .how-it-works-inner {
            position: absolute;
            top: 53%;
            padding: 0px 18px;
        }

        .eor-images {
            border-radius: 1.25rem;
            filter: brightness(0.9);
        }

        .stay-compliant-inner {
            display: flex;
            justify-content: center;
            flex-direction: column;
        }

        .stay-compliant-inner p {
            margin-bottom: 0px !important;
            padding-bottom: 0px !important;
        }


        .why-occams-inner-box {
            border-radius: 1.875rem;
            background: #F6F6F6;
            padding: 60px 40px;
            transition: all 0.5s ease-in-out;
            border: 1px solid #e1e1e1;
        }

        .why-occams-inner-box:hover {
            box-shadow: 0px 10px 15px 0px rgba(0, 0, 0, 0.03);
            transform: scale(1.04);
        }

        .why-occams-inner-box p {
            margin-bottom: 0px;
            padding: 20px 60px 0px 0px;
        }


        @media only screen and (max-width:600px) {
            .banner-title-box {
                padding: 12.37rem 0rem 2.5rem 0rem !important;
            }

            .panel_bg {
                border-radius: 15px !important;
            }

            .panel {
                border-radius: 20px !important;
            }

            .why-occams-inner-box {
                border-radius: 20px !important;
            }
        }

        @media only screen and (min-width: 601px) and (max-width:1000px) {
            .banner-title-box {
                padding: 10.37rem 0rem 0.5rem 0rem !important;
            }
        }

        @media only screen and (min-width: 1011px) and (max-width:1200px) {
            .how-it-works-inner {
                top: 32% !important;
            }

        }
    </style>
@endpush

@section('content')
    {{-- Hero section  --}}

    <section class="eor-banner">
        <div class="container">
            <div class="row">
                <div class="col-md-12 col-lg-8">
                    <div class="banner-title-box">
                        <h1 class="heading-2 ">Are you struggling to scale in India?   </h1>
                        <h1 class="heading-4 ">We’ve got you covered! </h1>
                        <p class="body-text-2 text-white">From payroll and contracts to taxes and benefits, we handle it all,
                            so you stay focused on growth while we manage the employment. </p>
                        <div class="mb-4">
                            <a href="https://calendly.com/d/cs4f-dq4-zz2/free-15-minute-consultation-eor-services"
                                target="_blank" class="orange_button  cta-font">
                                <span class="btn-text-orange">Book a free 15 min Consultation<i
                                        class="fas fa-arrow-right"></i></span>
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- Hero section  ends --}}


{{-- overview section    --}}
    <section class="section" id="overview">
        <div class="container">
            <div class="row">
                <div class="col-md-12 col-lg-6">
                    <div class="service-overview-image">
                        <img src="https://occamsadvisory.com/wp-content/uploads/2023/09/boi-gif.gif" alt="overview">
                    </div>
                </div>

                <div class="col-md-12 col-lg-6 center-div-box">
                    <div class="service-overview-content">
                        <h1>
                            <span class="new-color heading-1-bold">Overview</span>
                        </h1>

                        <p class="body-text-1">Hiring in another country can be complex; local labor laws, tax filings,
                            benefits, and compliance differ across every state.</p>
                        <br>
                        <p class="body-text-1">Occams Advisory simplifies it for you by managing everything from onboarding
                            and payroll to statutory filings, confidently and compliantly, without opening your legal
                            entity. </p>
                        <br>
                        <p class="body-text-1">You retain full control of daily operations while we ensure your business
                            stays compliant.</p>
                        <br>



                        <p class="body-text-1">What you can expect </p>
                        <ul>
                            <li class="body-text-1">Single monthly invoice in USD </li>
                            <li class="body-text-1">IP assignment and confidentiality in every contract  </li>
                            <li class="body-text-1">Clear onboarding plan with dates   </li>
                            <li class="body-text-1">Dedicated account manager for support  </li>
                        </ul>
                        <p id="act-now"></p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div class="spacing"></div>
    {{-- overview section ends  --}}

    {{-- how it works section  --}}
    <section class="section" id="how-it-works">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center my-4">
                    <h1 class="heading-3">
                        <span class="new-color">How It Works</span>
                    </h1>
                </div>
            </div>
        </div>

        <x-web.flip-card />

    </section>


    {{-- how it works section ends --}}

    {{-- EOR calculator  --}}
    <section class="section" id="eor-calculator-box">
        <x-web.eor-calculator />
    </section>

    <div class="spacing"></div>
    {{-- EOR calculator ends  --}}
    {{-- Why Occams? --}}

    <section class="section" id="why-occams">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="heading-3 text-center">
                        <span class="new-color">Why Occams?</span>
                    </h1>
                </div>
            </div>

            <div class="row g-4 justify-content-center">
                <div class="col-lg-4 col-md-6">
                    <div class="why-occams-inner-box">
                        <img src="./assets/images/eor/local-complicance.svg" alt="compliance">
                        <p class="subheadline_medium">Local compliance expertise across India</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="why-occams-inner-box">
                        <img src="./assets/images/eor/dedicated-hr.svg" alt="Dedicated HR">
                        <p class="subheadline_medium">Dedicated HR and payroll manager for your account</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="why-occams-inner-box">
                        <img src="./assets/images/eor/transp-pricing.svg" alt="Pricing">
                        <p class="subheadline_medium">Transparent pricing with no hidden fees</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="why-occams-inner-box">
                        <img src="./assets/images/eor/quick-onboard.svg" alt="Quick onboarding">
                        <p class="subheadline_medium">Quick onboarding, go live in under two weeks </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="why-occams-inner-box">
                        <img src="./assets/images/eor/scalable-support.svg" alt="compliance">
                        <p class="subheadline_medium">Scalable support as your team grows </p>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </section>

    <div class="spacing"></div>
    <div class="spacing"></div>
    {{-- Why Occams ends  --}}



    {{-- Global Coverage section  --}}
    <section class="section" id="start-hiring-in-india">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div>
                        <h1 class="heading-3">Start Hiring in India, the Simple Way.</h1>
                        <p class="caption-2" style="text:#2E2E2E; padding-bottom: 0px;">Skip the paperwork, the legal
                            maze, and the long setup
                            times.</p>

                    </div>
                    <div>
                        <img src="./assets/images/eor/global-coverage.webp" alt="global coverage"
                            class="img-fluid eor-images d-none d-lg-block">
                        <img src="./assets/images/eor/global-coverage.svg" alt="global coverage mob"
                            class="img-fluid eor-images d-block d-lg-none">
                    </div>
                    <div>
                        <p class="caption-2" style="text:#2E2E2E;">With Occams as your Employer of Record, you can onboard
                            top talent in India quickly, compliantly, and confidently.</p>
                        <div class="mb-4">
                            <a href="https://calendly.com/d/cs4f-dq4-zz2/free-15-minute-consultation-eor-services"
                                target="_blank" class="orange_button  cta-font">
                                <span class="btn-text-orange">Book a free 15 min Consultation Now!<i
                                        class="fas fa-arrow-right"></i></span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>
    <div class="spacing"></div>
    {{-- Global Coverage section ends --}}

    {{-- customer experiance section   --}}
    <section class="section" id="customer-experience">

        <div class="container">
            <div class="row align-items-center">
                <!-- Text column -->
                <div class="col-lg-6 col-md-12 stay-compliant-inner">
                    <h1 class="heading-3 text-center text-lg-start mb-4">
                        <span class="new-color">Dedicated Customer Experience</span>
                    </h1>

                    <img src="./assets/images/eor/dedicated-customer-experiance.webp" alt="Dedicated Customer Experience"
                        class="img-fluid eor-images mb-4 mb-lg-0 d-block d-lg-none" />

                    <h3 class="subheadline_medium  text-lg-start">
                        We’re With You Every Step
                    </h3>

                    <p class="body-text-1 mb-0">
                        You get a named account manager and a support team. We provide response targets, escalation paths,
                        and status updates. We cover EST and IST hours.
                    </p>
                </div>

                <!-- Image column (single img, reused across breakpoints) -->
                <div class="col-lg-6 col-md-12 ">
                    <img src="./assets/images/eor/dedicated-customer-experiance.webp" alt="Dedicated Customer Experience"
                        class="img-fluid eor-images mb-4 mb-lg-0 d-none d-lg-block" />
                </div>
            </div>
        </div>


    </section>
    <div class="spacing"></div>
    {{-- customer experiance section ends --}}

    {{-- client testimonial section  --}}
    <section class="section" id="client-testimonial">
        <x-web.client-testimonial />
    </section>
    <div class="spacing"></div>
    {{-- client testimonial section ends --}}

    <x-forms.download-eor-checklist />

    <div class="spacing"></div>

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
        $(document).ready(function() {
            $(".nav-main-box").addClass("nav-logo");
            $(".nav-logo .logo").attr("src",
                "https://occamsadvisory.com/wp-content/uploads/2023/09/white_logo.svg");
        });

        $(window).scroll(function() {
            // alert("3");
            if ($(document).scrollTop() > 50) {
                $(".nav-logo .logo").attr("src",
                    "https://occamsadvisory.com/wp-content/uploads/2023/09/Occams_Logo_SVG.svg");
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
            $(".logo_mobile").attr("src",
                "https://occamsadvisory.com/wp-content/uploads/2023/09/white_logo.svg");
            $('.ham-menu span').css('background-color', 'white');
        });

        $(window).scroll(function() {
            // Change logo and hamburger menu color based on scroll position
            if ($(document).scrollTop() > 50) {
                $(".logo_mobile").attr("src",
                    "https://occamsadvisory.com/wp-content/uploads/2023/09/Occams_Logo_SVG.svg");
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
            const currentUrl = encodeURIComponent(window.location.href); // Get and encode the current URL
            const facebookShareUrl = `https://www.facebook.com/sharer/sharer.php?u=${currentUrl}`;
            const twitterShareUrl = `https://twitter.com/intent/tweet?url=${currentUrl}&text=Check+out+this+page!`;
            const linkedinShareUrl =
                `https://www.linkedin.com/shareArticle?mini=true&url=${currentUrl}&title=Check+this+out!&summary=Found+this+amazing+page!`;

            document.querySelector('.facebook').href = facebookShareUrl;
            document.querySelector('.twitter').href = twitterShareUrl;
            document.querySelector('.linkedin').href = linkedinShareUrl;
        });
    </script>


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
@endpush
