@extends('layouts.new-layout')

@section('title', 'Service landing page')

@section('meta_description', '')

@section('meta_keywords', '')

@push('top_css')
<style>
        .service-lp-banner {
            background: url(./assets/images/service-images/our-services-banner.webp);
            background-position: center;
            background-size: cover;
            background-repeat: no-repeat;
        }

        .service-lp-banner-mobile {
            background: url("./assets/images/service-images/our-services-banner-mobile.webp");
            background-position: center;
            background-size: cover;
            background-repeat: no-repeat;
        }

        .service-lp-banner-title h1 {
            color: #FFF;
            font-family: Inter-medium;
            font-size: 2.5rem;
            font-style: normal;
            font-weight: 600;
            line-height: normal;
        }

        .service-lp-banner-title p {
            color: #FFF;
            font-family: Inter;
            font-size: 1.125rem;
            font-style: normal;
            font-weight: 300;
            line-height: normal;
            padding-right: 800px;
        }

        .service-lp-banner-title {
            padding: 255px 0px 250px 0px;

        }

        .service-lp-tab button {
            /* border-radius: 2.1875rem; */
            /* border: 1px solid #828383; */
            border: none;
            background: #FFF;
            display: inline-flex;
            padding: 0.9375rem 0rem 0.5rem 0rem;
            justify-content: center;
            align-items: center;
            gap: 0.625rem;
        }

        .service-lp-tab button:hover {
            color: #000;
            font-family: Inter;
            font-size: 1rem;
            font-style: normal;
            font-weight: 600;
            line-height: normal;
            /* border-radius: 2.1875rem; */
            border-bottom: 2px solid #F36B21;
        }

        .service-lp-tab button.active {
            color: #000;
            font-family: Inter;
            font-size: 1rem;
            font-style: normal;
            font-weight: 600;
            line-height: normal;
            /* border-radius: 2.1875rem; */
            border-bottom: 2px solid #F36B21;
        }

        .service-active {
            color: #000;
            font-family: Inter;
            font-size: 1rem;
            font-style: normal;
            font-weight: 600;
            line-height: normal;
            /* border-radius: 2.1875rem; */
            border-bottom: 2px solid #F36B21;
        }

        .service-lp-tab {
            display: flex;
            gap: 30px;
        }

        .bsgi-slide {
            border-radius: 2.5rem;
            background: #E7E7E7;
            display: flex !important;
            justify-content: space-evenly !important;
            align-items: center !important;
            transition: all 3s ease-in-out;
            padding-right: 60px;
        }

        .cmib-slide {
            border-radius: 2.5rem;
            background: #FFE8DC;
            display: flex !important;
            justify-content: space-evenly !important;
            align-items: center !important;
            transition: all 3s ease-in-out;
        }

        .ftps-slide {
            border-radius: 2.5rem;
            background: #DCF5FF;
            display: flex !important;
            justify-content: space-evenly !important;
            align-items: center !important;
            transition: all 3s ease-in-out;
        }

        .tax-slide {
            border-radius: 2.5rem;
            background: #EDEDED;
            display: flex !important;
            justify-content: space-evenly !important;
            align-items: center !important;
            transition: all 3s ease-in-out;
        }

        .bsggi-right img {
            height: 600px;
        }

        .bsgi-left ul li {
            list-style: none;
        }

        .sticky {
            position: fixed;
            position: fixed;
            top: 80px;
            width: 100%;
            z-index: 99999;
            background-color: white;
            box-shadow: 0 0px 2px rgb(0 0 0 / 45%);
            padding: 0px 0px;

        }

        .active {
            background-color: #f0f0f0;
            /* Example active class style */
        }

        .four-line {
            display: -webkit-box;
            -webkit-line-clamp: 4;
            -webkit-box-orient: vertical !important;
            overflow: hidden;
            position: relative;
        }
    </style>
@endpush

@section('content')

    <section class="service-lp-banner mobile_display_none">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="service-lp-banner-title">
                        <h1>Our Services</h1>
                        <p>Our world-class advisory services are here to help you conveniently set up and manage your
                            business.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="service-lp-banner-mobile mobile_display_block">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="service-lp-banner-title">
                        <h1>Our Services</h1>
                        <p>Our world-class advisory services are here to help you conveniently set up and manage your
                            business.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="spacing d-none d-sm-block d-md-block d-lg-none"></div>


    <!-- Service Landing Page Tabs -->
    {{-- <section class="service-lp-tab mobile_display_none">
        <div class="container ">
            <div class="row">
                <div class="col-lg-12">
                    <div class="service-tabs-box">
                        <button href="#bsgi" data-active="I'M ACTIVE" class="tab-btn" >Business Services & Growth
                            Incubation</button>
                        <button id="ftps" href="#ftps" data-active="I'M ACTIVE2" class="tab-btn" data-default-text="FTPS"
                        data-active-text="Financial Technology & Payment Solutions" >FTPS</button>
                        <button href="#cmib" data-active="I'M ACTIVE3" class="tab-btn">CMIB</button>
                        <button href="#tc" data-active="I'M ACTIVE4" class="tab-btn">Tax Credit</button>
                        <button href="#get-in-touch" data-active="I'M ACTIVE4" class="tab-btn">Get in Touch</button>
                        <button href="#awards" data-active="I'M ACTIVE5" class="tab-btn">Awards</button>
                    </div>
                </div>
            </div>
        </div>
    </section> --}}

    <section class="service-lp-tab d-none d-lg-block">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="service-tabs-box">
                        <button href="#bsgi-tab" id="bsgi" class="tab-btn" data-default-text="BSGI"
                            data-active-text=" Business Services & Growth Incubation">Business Services & Growth
                            Incubation</button>
                        <button href="#ftps-tab" id="ftps" class="tab-btn" data-default-text="FTPS"
                            data-active-text="Financial Technology & Payment Solutions">FTPS</button>
                        <button href="#cmib-tab" id="cmib" class="tab-btn" data-default-text="CMIB"
                            data-active-text="Capital Markets & Investment Banking">CMIB</button>
                        <button href="#tc-tab" id="tc" class="tab-btn" data-default-text="Tax Credit"
                            data-active-text="Tax Credit">Tax Credit</button>
                        <button href="#get-in-touch-tab" id="get-in-touch" class="tab-btn" data-default-text="Get in Touch"
                            data-active-text="Get in Touch">Get in Touch</button>
                        <button href="#awards-tab" id="awards" class="tab-btn" data-default-text="Awards"
                            data-active-text="Awards">Awards</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="spacing mobile_display_none"></div>

    <!-- Globally Integrated Service Section -->
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center home-globally service-globally">
                <h1 data-aos="fade-up" data-aos-duration="1000">
                    <span class="new-color">Globally Integrated Service</span>
                </h1>
                <p class="para_cal" data-aos="zoom-in-up" data-aos-duration="1000" data-aos-delay="250">
                    Seamlessly Connecting Markets and Innovations Worldwide
                </p>
            </div>
        </div>
    </div>

    <div class="container d-none d-sm-none d-md-none d-lg-block">
        <div id="bsgi-tab" class="row mb-5 section">
            <div class="col-md-12">
                <div class="bsgi-slide">
                    <div class="bsgi-left">
                        {{-- <h1>BSGI</h1> --}}
                        <h2>Business Services & <br> Growth Incubation (BSGI)</h2>
                        <p class="" style="position: relative">Our Business Services & Growth Incubation provides
                            start-ups and small businesses growth incubation and essential business services. We foster the
                            development of early-stage ventures by providing business services and resources. In addition to
                            the much-needed guidance to emerging entrepreneurs, Occams’ BSGI provides essential business
                            services such as &nbsp;
                            <span class="service-box-read-more">
                                <a href="{{ url('bsgi#bgsi-overview') }}" target="_blank">Read more</a>
                            </span>
                        </p>
                        <div class="text-left sl-explore-cta">
                            <a href="{{ url('bsgi#overview') }}" target="_blank" class="orange_button">
                                <span class="btn-text-orange">Explore Capabilities<i class="fas fa-arrow-right"></i> </span>
                            </a>
                        </div>
                    </div>
                    <div class="bsggi-right">
                        <img src="https://occamsadvisory.com/wp-content/uploads/2023/09/bsgi-image.webp"
                            alt="Business Services & Growth Incubation">
                    </div>
                </div>
            </div>
        </div>
        <div id="ftps-tab" class="row mb-5 section">
            <div class="col-md-12">
                <div class="ftps-slide">
                    <div class="bsggi-right" style="padding-left: 30px;">
                        <img src="https://occamsadvisory.com/wp-content/uploads/2023/09/ftps-image.webp"
                            alt="Financial Technology & Payment Solutions">
                    </div>
                    <div class="bsgi-left">
                        {{-- <h1>FTPS</h1> --}}
                        <h2>Financial Technology & <br> Payment Solutions (FTPS)</h2>
                        <p class="">Through Occams Group organizations, EquiPay and Occams Merchant Services (OMS), we
                            enable and empower the connections that make business & commerce possible. We add value to the
                            business of our merchants by providing them not only the payment solutions that best fit their
                            needs, but the ones that are most cost efficient. Each day our world-wide merchants rely on us
                            to deliver &nbsp;
                            <span class="service-box-read-more">
                                <a href="{{ url('ftps#ftps-overview') }}" target="_blank">Read more</a>
                            </span>
                        </p>
                        <div class="text-left sl-explore-cta">
                            <a href="{{ url('ftps#ftps-explore') }}" target="_blank" class="orange_button">
                                <span class="btn-text-orange">Explore Capabilities<i class="fas fa-arrow-right"></i> </span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div id="cmib-tab" class="row mb-5 section">
            <div class="col-md-12">
                <div class="cmib-slide">
                    <div class="bsgi-left">
                        {{-- <h1>CMIB</h1> --}}
                        <h2>Capital Markets & <br> Investment Banking (CMIB)</h2>
                        <p class="">
                            Through Occams Capital, we provide expert boutique investment advisory that represents small to
                            midsize businesses across various industries including technology and financial services. Our
                            unparalleled client service is the backbone of our firm and we strive to achieve our client’s
                            goals with integrity and excellence. Our client’s success is paramount to our success. We make
                            their priorities our own and tailor &nbsp;
                            <span class="service-box-read-more">
                                <a href="{{ url('cmib#cmib-overview') }}" target="_blank">Read more</a>
                            </span>
                        </p>
                        <div class="text-left sl-explore-cta">
                            <a href="{{ url('cmib#cmib-explore') }}" target="_blank" class="orange_button">
                                <span class="btn-text-orange">Explore Capabilities<i class="fas fa-arrow-right"></i>
                                </span>
                            </a>
                        </div>
                    </div>
                    <div class="bsggi-right">
                        <img style="transform: scaleX(-1); padding-left:35px;"
                            src="https://occamsadvisory.com/wp-content/uploads/2023/09/cmbi-image.webp"
                            alt="Capital Markets & Investment Banking">
                    </div>
                </div>
            </div>
        </div>
        <div id="tc-tab" class="row mb-5 section">
            <div class="col-md-12">
                <div class="tax-slide">
                    <div class="bsggi-right">
                        <img style="padding-left: 35px;"
                            src="https://occamsadvisory.com/wp-content/uploads/2023/09/tax-credit-imag.webp"
                            alt="Tax Credits">
                    </div>
                    <div class="bsgi-left">
                        {{-- <h1>TC</h1> --}}
                        <h2>Tax Credits</h2>
                        <p>At Occams Advisory, we provide expert guidance on business tax credits, ensuring significant
                            savings on federal taxes for companies engaged in specific activities or investments. Our
                            tailored approach helps clients maximize their tax benefits while maintaining compliance with
                            federal regulations.
                            Our specialized services include R&D Tax Credits&nbsp;
                            <span class="service-box-read-more">
                                <a href="{{ url('tax-credit#overview') }}" target="_blank">Read more</a>
                            </span>

                        </p>
                        <div class="text-left sl-explore-cta">
                            <a href="{{ url('tax-credit#explore') }}" target="_blank" class="orange_button">
                                <span class="btn-text-orange">Explore Capabilities<i class="fas fa-arrow-right"></i>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container d-block d-sm-block d-md-block d-lg-none">
        <div class="row">
            <div class="col-sm-12">
                <div class="mob-bsgi mb-3">
                    <div class="bsgi-slide">
                        <div class="bsgi-left">
                            <h1>Business Services &  Growth Incubation (BSGI)</h1>

                            <p class="four-line" style="position: relative;">Our Business Services & Growth Incubation
                                provides start-ups and small
                                businesses growth
                                incubation and essential business services. We foster the development of early-stage
                                ventures by
                                providing business services and resources. In addition to the much-needed guidance to
                                emerging
                                entrepreneurs, Occams’ BSGI provides essential business services such as financial
                                Accounting
                                Advisory, Structuring & Incorporation, Human Capital Advisory (HCA), Marketing & Branding
                                Services (MBS) under a subscription model. HCA is of specific importance as start-ups find
                                it
                                difficult to attract and retain talent. Occams HCA offers highly customized solutions for
                                our
                                clients’ diverse needs. Hiring and retaining quality talent is arguably the greatest
                                responsibility of management and Occams has helped several of its clients achieve
                                exceptional
                                results.
                                <br><br>
                                Depending upon the range and complexity of their needs, our clients may sign for a buffet
                                style
                                all-in-one service structure. Thus, Occams BSGI Services is almost like hiring a team of
                                experts. This is a great feature for small businesses, as many of them have neither the need
                                nor
                                the budget for a full-time person to take care of their essential business services.
                                {{-- <span class="service-box-read-more">
                                    <a href="{{ url('bsgi#bgsi-overview') }}" target="_blank">Read more</a>
                                </span> --}}
                            </p>

                            <div class="text-left sl-explore-cta">
                                <a href="{{ url('bsgi#overview') }}" target="_blank" class="orange_button">
                                    <span class="btn-text-orange">Explore Capabilities<i class="fas fa-arrow-right"></i>
                                    </span>
                                </a>
                            </div>
                        </div>

                        <div class="bsggi-right">
                            <img src="https://occamsadvisory.com/wp-content/uploads/2023/09/bsgi-image.webp"
                                alt="bsgi">
                        </div>
                    </div>
                </div>

                <div class="ftps-slide mb-3">
                    <div class="bsgi-left">
                        <h1>Financial Technology & Payment Solutions (FTPS) </h1>
                        <h2></h2>

                        <p class="four-line">Through Occams Group organizations, EquiPay and Occams Merchant Services
                            (OMS),
                            we enable and
                            empower the connections that make business & commerce possible. We add value to the business of
                            our merchants by providing them not only the payment solutions that best fit their needs, but
                            the ones that are most cost efficient. Each day our world-wide merchants rely on us to deliver
                            sophisticated solutions that help them, their customers & employees transact in the evolving
                            world of commerce, and thus make the most of every transaction.

                            Depending upon the range and complexity of their Our global footprint, our peerless partner
                            network and robust digital presence allows us to serve you regardless of where you are. We can
                            serve virtually any business in over 120 countries. Through our extensive network, we make and
                            sustain professional relationships with you, whether physically or virtually. More importantly,
                            we ensure you get a comprehensive and customized suite of payment solutions.</p>
                        <div class="text-left sl-explore-cta">
                            <a href="{{ url('ftps#ftps-explore') }}" target="_blank" class="orange_button">
                                <span class="btn-text-orange">Explore Capabilities<i class="fas fa-arrow-right"></i>
                                </span>
                            </a>
                        </div>
                    </div>
                    <div class="bsggi-right">
                        <img src="https://occamsadvisory.com/wp-content/uploads/2023/09/ftps-image.webp" alt="bsgi">
                    </div>
                </div>

                <div class="cmib-slide mb-3">

                    <div class="bsgi-left">
                        <h1>Capital Markets &  Investment Banking (CMIB)</h1>
                        <h2></h2>

                        <p class="four-line">
                            Through Occams Capital, we provide expert boutique investment advisory that represents small to
                            midsize businesses across various industries including technology and financial services. Our
                            unparalleled client service is the backbone of our firm and we strive to achieve our client’s
                            goals with integrity and excellence. Our client’s success is paramount to our success. We make
                            their priorities our own and tailor our advice to the needs of our client.

                            We offer differentiated, value added advisory services to our small and middle market clients
                            facing complex financial and strategic challenges. Our offerings include Capital Raising
                            Services to promote the growth of our clients’ business operations. We offer Financial Advisory
                            Services to keep our clients at the top of their financial consulting and investment banking
                            needs. Our Mergers & Acquisitions services on sell-side and buy-side includes due diligence,
                            deal structuring, negotiations, and post-merger integration. Our experienced team works with
                            immense professionalism, focus and diligence to meet objectives and exceed our clients’
                            expectations. With our clients’ best interest at heart, we work tirelessly to raise the bar.
                        </p>
                        <div class="text-left sl-explore-cta">
                            <a href="{{ url('cmib#cmib-explore') }}" target="_blank" class="orange_button">
                                <span class="btn-text-orange">Explore Capabilities<i class="fas fa-arrow-right"></i>
                                </span>
                            </a>
                        </div>
                    </div>
                    <div class="bsggi-right">
                        <img src="https://occamsadvisory.com/wp-content/uploads/2023/09/cmbi-image.webp" alt="bsgi">
                    </div>
                </div>

                <div class="tax-slide mb-3">
                    <div class="bsgi-left">
                        <h1>Tax Credits</h1>
                        <p class="four-line">At Occams Advisory, we provide expert guidance on business tax credits, ensuring significant
                            savings on federal taxes for companies engaged in specific activities or investments. Our
                            tailored approach helps clients maximize their tax benefits while maintaining compliance with
                            federal regulations.
                            Our specialized services include R&D Tax Credits&nbsp;</p>
                        <div class="text-left sl-explore-cta">
                            <a href="{{ url('tax-credit#explore') }}" target="_blank" class="orange_button">
                                <span class="btn-text-orange">Explore Capabilities<i class="fas fa-arrow-right"></i>
                                </span>
                            </a>
                        </div>
                    </div>
                    <div class="bsggi-right">
                        <img src="https://occamsadvisory.com/wp-content/uploads/2023/09/tax-credit-imag.webp"
                            alt="bsgi">
                    </div>
                </div>



            </div>
        </div>
    </div>

    <div class="spacing"></div>

    <!-- Calendly Section -->
    <div id="get-in-touch-tab" class="container section">
        <div class="row">
            <div class="col-md-12 text-center home-globally" id="get-in-touch">
                <h1 data-aos="zoom-in-up" data-aos-duration="1000">
                    <span class="new-color">Book A Free Consultation</span>
                </h1>
                <p style="margin-bottom:10px;" class="para_cal" data-aos="zoom-in-down" data-aos-duration="1000">
                    Book a no-obligation 15-minute consult and join thousands of other businesses that we are helping
                    qualify for the program.
                </p>
            </div>
            <iframe src="https://calendly.com/occams-connect1/initial-30-minute-free-consultation" width="320px"
                height="720px" frameborder="0" style="border-radius: 22px;"></iframe>
        </div>
    </div>

    <div class="spacing"></div>

    <!-- Awards Tab -->
    <section id="awards-tab" class="section">
        <x-web.sticker />
    </section>
    <div class="spacing"></div>


    {{-- blog section  --}}
    <x-web.deep-blog />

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




    {{-- <script>
        document.addEventListener("DOMContentLoaded", function() {
            const tab = document.querySelector(".service-lp-tab");
            const tabOffsetTop = tab.offsetTop;

            window.addEventListener("scroll", function() {
                if (window.pageYOffset > tabOffsetTop) {
                    tab.classList.add("sticky");
                } else {
                    tab.classList.remove("sticky");
                }
            });
        });
    </script> --}}


    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const tab = document.querySelector(".service-lp-tab");
            const cmibTab = document.querySelector(".cmib-tab");
            const tabOffsetTop = tab.offsetTop;

            // Function to handle the sticky tab
            window.addEventListener("scroll", function() {
                if (window.pageYOffset > tabOffsetTop - 60) { // 60 is the height of the navbar
                    tab.classList.add("sticky");
                } else {
                    tab.classList.remove("sticky");
                }
            });
        });
    </script>


    {{-- script to add active classes to tab while scrolling  --}}

    {{-- <script>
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

                        buttons.forEach(btn => btn.classList.remove('active'));
                        button.classList.add('active');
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
                    button.classList.remove('active');
                    if (button.getAttribute('href') === `#${currentSection}`) {
                        button.classList.add('active');
                        // alert(currentSection)
                        currentSection.button.innerHtml = 'text'
                    }
                });
            });
        });
    </script> --}}

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const buttons = document.querySelectorAll('.tab-btn');
            const sections = document.querySelectorAll('.section');

            // Smooth scrolling on tab click
            // buttons.forEach(button => {
            //     button.addEventListener('click', (event) => {
            //         event.preventDefault();
            //         const targetId = button.getAttribute('href');
            //         const targetSection = document.querySelector(targetId);

            //         if (targetSection) {
            //             window.scrollTo({
            //                 top: targetSection.offsetTop - 50, // Adjust if necessary
            //                 behavior: 'smooth'
            //             });

            //             buttons.forEach(btn => {
            //                 btn.classList.remove('active');
            //                 btn.textContent = btn.getAttribute('data-default-text');
            //             });
            //             button.classList.add('active');
            //             button.textContent = button.getAttribute('data-active-text');
            //         }
            //     });
            // });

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

                        buttons.forEach(btn => btn.classList.remove('active'));
                        button.classList.add('active');
                    }
                });
            });

            // Add active class and change text based on section visibility
            window.addEventListener('scroll', () => {
                let currentSection = '';
                sections.forEach(section => {
                    const sectionTop = section.offsetTop;
                    const sectionBottom = sectionTop + section.offsetHeight;
                    const viewportCenter = window.scrollY + window.innerHeight / 2;

                    if (viewportCenter >= sectionTop && viewportCenter <= sectionBottom) {
                        currentSection = section.getAttribute('id');
                    }
                });

                buttons.forEach(button => {
                    if (button.getAttribute('href') === `#${currentSection}`) {
                        button.classList.add('active');
                        button.textContent = button.getAttribute('data-active-text');
                    } else {
                        button.classList.remove('active');
                        button.textContent = button.getAttribute('data-default-text');
                    }
                });
            });
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const tabs = document.querySelectorAll(".tab-btn");

            tabs.forEach(tab => {
                tab.addEventListener("click", function() {
                    // Remove active class and revert text on all tabs
                    tabs.forEach(t => {
                        t.classList.remove("active");
                        t.textContent = t.getAttribute("data-default-text");
                    });

                    // Add active class and change text on the clicked tab
                    this.classList.add("active");
                    this.textContent = this.getAttribute("data-active-text");
                });
            });
        });
    </script>
@endpush
