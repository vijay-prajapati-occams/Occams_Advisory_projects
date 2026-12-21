@extends('layouts.new-layout')

@section('title', 'Employer of Record (EOR) Services India - Fast & Easy Hiring Across India')

@section('meta_description', ' Hire employees in India without setting up a legal entity. Our Employer of Record (EOR)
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


        @media only screen and (max-width:600px) {
            .banner-title-box {
                padding: 12.37rem 0rem 2.5rem 0rem !important;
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
                <div class="col-md-12 col-lg-6">
                    <div class="banner-title-box">
                        <h1 class="heading-2 ">Onboard employees in India quickly & compliantly.   </h1>
                        <p class="body-text-2 text-white">We handle payroll, contracts, taxes, and benefits. You manage the
                            work and results. </p>
                    </div>
                </div>
                <div class="col-lg-6 col-md-12 d-flex justify-content-center align-items-center mb-4" id="hire-in-india">
                    <x-forms.eor-form />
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
                        <h2 class="heading-4">Expand in India with Confidence</h2>
                        <p class="body-text-1">You want skilled talent and clear costs. Setting up a local entity takes time
                            and money. Rules vary by state and change.  </p>
                        <br>
                        <p class="body-text-1">We act as your Employer of Record in India. You direct day to day work. We
                            employ your team on compliant terms. We run payroll, taxes, and statutory benefits. </p>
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


        <div class="container">
            <div class="row g-4 justify-content-center">
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="how-it-works-outer">
                        <img src="./assets/images/eor/get-everything.webp" alt="Get get-everything" class="img-fluid">
                        <div class="how-it-works-inner">
                            <h1 class="heading-4 text-white">Get Everything You Need</h1>
                            <p class="caption-2 text-white">Share the role and salary range. We prepare a compliant offer
                                and employment terms.</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="how-it-works-outer">
                        <img src="./assets/images/eor/no-company-worry.webp" alt="Get get-everything" class="img-fluid">
                        <div class="how-it-works-inner">
                            <h1 class="heading-4 text-white">No Compliance Worries</h1>
                            <p class="caption-2 text-white">We issue local contracts, collect KYC, and onboard your hire in
                                5 to 10 business days. We set up payroll, taxes, and benefits. </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="how-it-works-outer">
                        <img src="./assets/images/eor/set-up-team.webp" alt="Get get-everything" class="img-fluid">
                        <div class="how-it-works-inner">
                            <h1 class="heading-4 text-white">Set Up a Team with Ease.</h1>
                            <p class="caption-2 text-white">You manage goals and performance. We run monthly payroll,
                                handle changes, bonuses, and exits, and keep records audit ready.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="spacing"></div>
    <div class="spacing"></div>

    {{-- how it works section ends --}}

    {{-- Stay compliant section  --}}
    <section class="section" id="stay-compliant">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-12">
                    <div class="mb-4 d-block d-lg-none text-center">
                        <h1 class="heading-3 ">
                            <span class="new-color">Stay compliant wherever you hire</span>
                        </h1>
                    </div>
                    <img src="./assets/images/eor/stay-compl.webp" alt="stay-compl" class="img-fluid eor-images">
                </div>
                <div class="col-lg-6 col-md-12 stay-compliant-inner">
                    <div class="">
                        <h1 class="heading-3 d-none d-lg-block">
                            <span class="new-color">Stay compliant wherever you hire</span>
                        </h1>
                        <p class="body-text-1 mt-2">Compliance in India with clear process  </p>
                        <p class="body-text-1">Hiring in another country adds labor, payroll, and tax rules. Errors lead to
                            penalties and delays. We keep your team compliant across India.</p>
                        <br>
                        <p class="body-text-1" style="color:#2E2E2E;"><b>What we manage</b></p>
                        <ul>
                            <li>Statutory benefits and filings</li>
                            <li>Income tax withholding and returns on schedule</li>
                            <li>Policy updates before payroll cutoff when rules change</li>
                            <li>Secure handling of payroll data with access control and logs</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div class="spacing"></div>
    {{-- Stay compliant section ends --}}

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

    {{-- Global Coverage section  --}}
    <section class="section" id="global-coverage">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div>
                        <h1 class="heading-3">Hire The Best Talent From India </h1>
                        <p class="caption-2" style="text:#2E2E2E;">Hire talent anywhere in the India with confidence.
                            Build in major cities and growth hubs. We manage local compliance so you can run your business.
                        </p>
                        <div class="mb-4">
                            <a href="{{ url('#hire-in-india') }}" class="orange_button  cta-font">
                                <span class="btn-text-orange">Start Hiring in India<i
                                        class="fas fa-arrow-right"></i></span>
                            </a>
                        </div>
                    </div>
                    <div>
                        <img src="./assets/images/eor/global-coverage.webp" alt="global coverage"
                            class="img-fluid eor-images d-none d-lg-block">
                        <img src="./assets/images/eor/global-coverage.svg" alt="global coverage mob"
                            class="img-fluid eor-images d-block d-lg-none">
                    </div>
                </div>
            </div>
        </div>

    </section>
    <div class="spacing"></div>
    {{-- Global Coverage section ends --}}

    {{-- client testimonial section  --}}
    <section class="section" id="client-testimonial">
        <x-web.client-testimonial />
    </section>
    <div class="spacing"></div>
    {{-- client testimonial section ends --}}

    {{-- calendy section   --}}

    <section class="section" id="calendly">
        <div class="container" id="eor-talk-to-us">
            <div class="row">
                <div class="col-md-12 book-a-free text-center home-globally">
                    <h1 class="heading-3" data-aos="zoom-in-up" data-aos-duration="1000"><span class="new-color">Start
                            building your team in India</span>
                    </h1>
                    <p class="caption-2" style="margin-bottom:10px;" class="para_cal" data-aos="zoom-in-up"
                        data-aos-duration="1000" data-aos-delay="250">Schedule your free 15-minute consultation today.</p>
                </div>

                <div class="spacing-only-mobile"></div>

                <iframe src="https://calendly.com/d/cs4f-dq4-zz2/free-15-minute-consultation-eor-services" width="320px"
                    height="720px" frameborder="0" style=" border-radius: 22px;"></iframe>
            </div>
        </div>
    </section>
    {{-- calendy section ends  --}}

    <div class="spacing"></div>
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
