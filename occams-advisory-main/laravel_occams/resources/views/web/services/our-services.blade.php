@extends('layouts.new-layout')

@section('title', 'Financial Advisory, Restructuring, Tax Credits & More | Occams Advisory')

@section('meta_description',
    'Occams Advisory offers comprehensive financial solutions including advisory,
    restructuring, tax planning, tax credit optimization, and due diligence. We help businesses achieve financial stability,
    maximize tax savings, and overcome challenges.')

@section('meta_keywords',
    'financial advisory, restructuring, tax planning, tax credits, due diligence, financial
    solutions, business advisory, financial consulting, corporate restructuring, tax optimization, due diligence services,
    tax savings, tax refund, business tax credits, financial recovery, corporate restructuring')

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
            }

            .service-lp-banner-title p {
                color: #FFF;
                padding-right: 800px;
            }

            .service-lp-banner-title {
                padding: 255px 0px 250px 0px;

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

            .blog-cta-browser a {
                background: white !important;
                color: #000 !important;
                border: 2px solid #ff6a00 !important;
            }

            @media screen and (max-width: 600px) {
                .bsgi-left .orange_button {
                    padding: 10px 28px 14px 38px !important;
                }
            }
        </style>
    @endpush

@section('content')

    <section class="service-lp-banner mobile_display_none">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="service-lp-banner-title">
                        <h1 class="heading-2">Our Services</h1>
                        <p class="body-text-2">Our world-class advisory services are here to help you conveniently set up and
                            manage your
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
                        <h1 class="heading-2">Our Services</h1>
                        <p class="body-text-2">Our world-class advisory services are here to help you conveniently set up
                            and manage your
                            business.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="spacing d-none d-sm-block d-md-block d-lg-none"></div>


    <!-- Service Landing Page Tabs -->



<div class="spacing"></div>

    <!-- Globally Integrated Service Section -->
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center home-globally service-globally">
                <h1 data-aos="fade-up" data-aos-duration="1000">
                    <span class="new-color heading-3">Globally Integrated Service</span>
                </h1>
                <p class="caption-2" data-aos="zoom-in-up" data-aos-duration="1000" data-aos-delay="250">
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
                        <h2 class="heading-4">Business Services & <br> Growth Incubation (BSGI)</h2>
                        <p class="body-text-3" style="position: relative">Our Business Services & Growth Incubation (BSGI)
                            program supports Micro, Small and medium businesses by offering essential resources and
                            guidance. We help early-stage ventures grow and succeed with tailored services designed to meet
                            their unique needs. &nbsp;
                            <span class="service-box-read-more">
                                <a href="{{ url('business-services-growth-incubation#bgsi-overview') }}"
                                    target="_blank">Learn more</a>
                            </span>
                        </p>
                        <div class="text-left sl-explore-cta">
                            <a href="{{ url('business-services-growth-incubation#explore-bsgi') }}" target="_blank"
                                class="orange_button cta-font">
                                <span class="btn-text-orange">Explore Capabilities<i class="fas fa-arrow-right"></i>
                                </span>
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
                        <h2 class="heading-4">Financial Technology & <br> Payment Solutions (FTPS)</h2>
                        <p class="body-text-3" style="position: relative">Through EquiPay and Occams Merchant Services
                            (OMS), we
                            provide cost-efficient payment solutions that empower your business. Each day, we help
                            businesses connect and thrive with tailored, effective fintech services. &nbsp;
                            <span class="service-box-read-more">
                                <a href="{{ url('financial-technology-payment-solutions#ftps-overview') }}"
                                    target="_blank">Learn more</a>
                            </span>
                        </p>
                        <div class="text-left sl-explore-cta">
                            <a href="{{ url('financial-technology-payment-solutions#ftps-explore') }}" target="_blank"
                                class="orange_button">
                                <span class="btn-text-orange cta-font">Explore Capabilities<i
                                        class="fas fa-arrow-right"></i> </span>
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
                        <h2 class="heading-4">Capital Markets & <br> Investment Banking (CMIB)</h2>
                        <p class="body-text-3">
                            Through Occams Capital, we offer boutique investment advisory services tailored for micro, small
                            and medium businesses in various industries, including technology and financial services. Our
                            client-focused approach ensures that your goals are met with integrity and excellence, making
                            your success our top priority.</br> &nbsp;
                            <span class="service-box-read-more">
                                <a href="{{ url('capital-markets-investment-banking#cmib-overview') }}"
                                    target="_blank">Learn more</a>
                            </span>
                        </p>
                        <div class="text-left sl-explore-cta">
                            <a href="{{ url('capital-markets-investment-banking#cmib-explore') }}" target="_blank"
                                class="orange_button">
                                <span class="btn-text-orange cta-font">Explore Capabilities<i
                                        class="fas fa-arrow-right"></i>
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
                        <h2 class="heading-4">Tax Credits</h2>
                        <p class="body-text-3">At Occams Advisory, we help businesses save on federal taxes through expert
                            guidance on tax
                            credits. Our services are designed to maximize your benefits while ensuring compliance with
                            regulations. &nbsp;
                            <span class="service-box-read-more">
                                <a href="{{ url('tax-credits#overview') }}" target="_blank">Learn more</a>
                            </span>

                        </p>
                        <div class="text-left sl-explore-cta">
                            <a href="{{ url('tax-credits#explore') }}" target="_blank" class="orange_button">
                                <span class="btn-text-orange cta-font">Explore Capabilities<i
                                        class="fas fa-arrow-right"></i>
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
                            <h1 class="heading-4">Business Services & Growth Incubation (BSGI)</h1>

                            <p class="four-line body-text-3" style="position: relative;">Our Business Services & Growth
                                Incubation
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
                                <a href="{{ url('business-services-growth-incubation#explore-bsgi') }}" target="_blank"
                                    class="orange_button">
                                    <span class="btn-text-orange cta-font">Explore Capabilities<i
                                            class="fas fa-arrow-right"></i>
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
                        <h1 class="heading-4">Financial Technology & Payment Solutions (FTPS) </h1>

                        <p class="four-line body-text-3">Through Occams Group organizations, EquiPay and Occams Merchant
                            Services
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
                            <a href="{{ url('financial-technology-payment-solutions#ftps-overview') }}" target="_blank"
                                class="orange_button">
                                <span class="btn-text-orange cta-font">Explore Capabilities<i
                                        class="fas fa-arrow-right"></i>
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
                        <h1 class="heading-4">Capital Markets & Investment Banking (CMIB)</h1>


                        <p class="four-line body-text-3">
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
                            <a href="{{ url('capital-markets-investment-banking#cmib-overview') }}" target="_blank"
                                class="orange_button">
                                <span class="btn-text-orange cta-font">Explore Capabilities<i
                                        class="fas fa-arrow-right"></i>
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
                        <h1 class="heading-4">Tax Credits</h1>
                        <p class="four-line body-text-3">At Occams Advisory, we provide expert guidance on business tax
                            credits,
                            ensuring significant
                            savings on federal taxes for companies engaged in specific activities or investments. Our
                            tailored approach helps clients maximize their tax benefits while maintaining compliance with
                            federal regulations.
                            Our specialized services include R&D Tax Credits&nbsp;</p>
                        <div class="text-left sl-explore-cta">
                            <a href="{{ url('tax-credits#explore') }}" target="_blank" class="orange_button">
                                <span class="btn-text-orange cta-font">Explore Capabilities<i
                                        class="fas fa-arrow-right"></i>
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
                    <span class="new-color heading-3">Book A Free Consultation</span>
                </h1>
                <p style="margin-bottom:10px;" class="caption-2" data-aos="zoom-in-down" data-aos-duration="1000">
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
        <x-web.sticker/>
    </section>
    <div class="spacing"></div>


    {{-- blog section  --}}
    <x-web.deep-blog />

    {{-- help box section  --}}
    <x-help />

@stop

@push('bottom_script')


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



    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const buttons = document.querySelectorAll('.tab-btn');
            const sections = document.querySelectorAll('.section');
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
