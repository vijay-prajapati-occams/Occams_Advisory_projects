@extends('layouts.new-layout')

@section('title', "Bitcoin Corporate Treasury Advisory | Occam's Advisory")

@section('meta_description',
    "Enhance your business foundation with Occam's Advisory, providing expert advice on
    structuring, incorporation, and accounting for long-term success.")

@section('meta_keywords', '')

@push('top_css')
<style>
        .bcta-page-banner {
            background: url("../assets/images/service-images/bitcoin-corporate-treasury-advisory.webp");
            background-position: center;
            background-size: cover;
            background-repeat: no-repeat;
        }
    </style>

    <style>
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
            color: #ffffff;
            padding: 18px 0px 4px 0px !important;
        }

        .image-box-details p {
            color: #ffffff;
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

    <section class="bcta-page-banner">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="bsgi-page-title">
                        <h1 class="larger-title">BFSP</h1>
                        <p class="heading-4">Bitcoin Corporate Treasury Advisory</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="mobile-space  d-block d-sm-block d-md-block d-lg-none"></div>


<div class="mobile-space"></div>

    <div class="container section" id="overview">
        <dv class="row">
            <div class="col-lg-12">
                <div class="siaa service-overview-content">
                    <h1 class="heading-4" data-aos="fade-up" data-aos-duration="800">Bitcoin Corporate Treasury Advisory
                    </h1>
                    <br>
                    <p class="body-text-1" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="150">
                        In a world of declining fiat purchasing power, capital-heavy companies need alternatives that offer
                        monetary stability and long-term value preservation. Our Treasury Advisory service helps MSMEs and
                        mid-size firms re-architect their reserve strategy using Bitcoin. From policy structuring to
                        board-level education, regulatory-compliant implementation, and custody integration — we deliver a
                        full-stack solution that upgrades your balance sheet with thermodynamic integrity.
                    </p>
                    <br>
                    <h1 class="heading-4" data-aos="fade-up" data-aos-duration="1200" data-aos-delay="250">Convert cash drag
                        into resilient monetary energy.</h1>
                    <br>
                    <p class="body-text-1" data-aos="fade-up" data-aos-duration="1500" data-aos-delay="300">We help
                        businesses allocate part of their reserves into Bitcoin with structured
                        guidance. From
                        onboarding and policy design to implementation and governance, our advisory ensures:</p>
                    <br>
                    <ul data-aos="fade-up" data-aos-duration="1700" data-aos-delay="350">
                        <li class="body-text-1">Custom treasury risk frameworks</li>
                        <li class="body-text-1">Compliance with local GAAP and IFRS standards</li>
                        <li class="body-text-1">Audit-ready custody partnerships</li>
                        <li class="body-text-1">Long-term capital preservation strategy</li>
                    </ul>

                    <br>

                    <h1 class="heading-4" data-aos="fade-up" data-aos-duration="1900" data-aos-delay="400">Who is this
                        for: MSMEs, CFOs, Financial Controllers</h1>

                </div>
            </div>
        </dv>

    </div>

    <div class="mobile-space"></div>

    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="more-under-bsgi">
                    <h1 data-aos="zoom-in-up" data-aos-duration="1000" data-aos-delay="150">
                        <span class="new-color heading-3">Related Offerings</span>
                    </h1>
                    <p class="caption-2" data-aos="zoom-in-up" data-aos-duration="1200" data-aos-delay="250">Explore how Occams Advisory enhances efficiency, strengthens brand identity,
                        and amplifies
                        digital presence with our tailored business solutions.</p>
                </div>
            </div>
        </div>
    </div>

    <section id="explore" class="section">
        <div class="container">
            <div class="row div-row-gap">

                <div class="col-lg-4 col-md-6 col-sm-12" data-aos="fade-up" data-aos-duration="500">
                    <div class="service-explore-box">
                        <h1 class="subheadline_medium">Personal Bitcoin Wealth Management</h1>

                        <p class="body-text-1">Tailored strategies for executives and HNWIs to accumulate, custody, and
                            optimize Bitcoin holdings with security, privacy, and intergenerational intent.</p>

                        <a href="{{ url('bitcoin/personal-bitcoin-wealth-management') }}" target="_blank"
                            class="orange_button cta-font "><span class="btn-text-orange">Read More<i
                                    class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12" data-aos="fade-up" data-aos-duration="800"
                    data-aos-delay="150">
                    <div class="service-explore-box">
                        <h1 class="subheadline_medium">Bitcoin Retirement Solutions (IRA)</h1>

                        <p class="body-text-1">Empowering employees to save for the future in Bitcoin via tax-advantaged
                            IRA plans, with seamless onboarding, custody, and education built-in.</p>

                        <a href="{{ url('bitcoin/bitcoin-retirement-solutions') }}" target="_blank"
                            class="orange_button cta-font "><span class="btn-text-orange">Read More<i
                                    class="fas fa-arrow-right"></i></a>
                    </div>
                </div>


                <div class="col-lg-4 col-md-6 col-sm-12" data-aos="fade-up" data-aos-duration="1200"
                    data-aos-delay="200">
                    <div class="service-explore-box">
                        <h1 class="subheadline_medium">Institutional-Grade Bitcoin Custody</h1>

                        <p class="body-text-1">Secure your Bitcoin without compromising sovereignty. Choose between
                            regulated custodians, multisig vaults, or self-custody frameworks tailored to your risk profile.
                        </p>

                        <a href="{{ url('bitcoin/institutional-grade-bitcoin-custody') }}" target="_blank"
                            class="orange_button cta-font "><span class="btn-text-orange">Read More<i
                                    class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12" data-aos="fade-up" data-aos-duration="500">
                    <div class="service-explore-box">
                        <h1 class="subheadline_medium">Bitcoin Insurance Products</h1>

                        <p class="body-text-1">Coverage that protects against theft, operational loss, or custody
                            compromise — built for both institutional allocators and private holders.</p>

                        <a href="{{ url('bitcoin/bitcoin-insurance-products') }}" target="_blank"
                            class="orange_button cta-font "><span class="btn-text-orange">Read
                                More<i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12" data-aos="fade-up" data-aos-duration="800"
                    data-aos-delay="150">
                    <div class="service-explore-box">
                        <h1 class="subheadline_medium">Bitcoin-Collateralized Lending</h1>

                        <p class="body-text-1">Access fiat liquidity without selling your Bitcoin. Lending solutions that
                            respect the asset while unlocking capital flexibility.</p>

                        <a href="{{ url('bitcoin/bitcoin-collateralized-lending') }}" target="_blank"
                            class="orange_button cta-font "><span class="btn-text-orange">Read
                                More<i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12" data-aos="fade-up" data-aos-duration="1200"
                    data-aos-delay="200">
                    <div class="service-explore-box">
                        <h1 class="subheadline_medium">Bitcoin Fund Access & Onboarding</h1>

                        <p class="body-text-1">Access professionally managed Bitcoin fund products via Alpha, Alpha+, and
                            Benchmark+, with integrated onboarding, compliance, and LP support.</p>

                        <a href="{{ url('bitcoin/bitcoin-fund-access-&-onboarding') }}" target="_blank"
                            class="orange_button cta-font "><span class="btn-text-orange">Read
                                More<i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>


            </div>
        </div>
    </section>

    <div class="mobile-space"></div>


    <section class="section" id="deep-blog">
        <x-web.deep-blog />
    </section>

    <section class="section" id="team-members">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="more-under-bsgi">
                        <h1 data-aos="zoom-in-up" data-aos-duration="1000" data-aos-delay="150">
                            <span class="new-color heading-3">Featured Team Members</span>
                        </h1>
                        <p class="caption-2" data-aos="zoom-in-up" data-aos-duration="1200" data-aos-delay="250">Meet
                            the experts who drive success at Occams Advisory. Their dedication
                            and expertise empower our clients every day.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="container">
            <div class="row teams-row">

                <div class="col-md-4 new-teams-box image-box-details" data-aos="fade-up" data-aos-duration="500">
                    <img src="https://occamsadvisory.com/uploads/authors/author-1/tvrG1PBzotTAHmQcIcMfbwMMIHmRAlStNcjeIov8.webp"
                        alt="Anupam Satyasheel" class="img-fluid">
                    <div class="detail-box">
                        <h4 class="heading-4">Anupam Satyasheel</h4>
                        <p class="subheadline_medium">Founder and Group CEO</p>
                    </div>
                    <a href="https://www.occamsadvisory.com/teams/anupam-satyasheel" class="read-more-cta"
                        target="_blank"> Read More </a>
                </div>

                <div class="col-md-4 new-teams-box image-box-details" data-aos="fade-up" data-aos-duration="800"
                    data-aos-delay="150">
                    <img src="https://occamsadvisory.com/uploads/authors/author-3/DfSI3Oc8tbc983V47pEAIoPgfev9595Uz0iGUMSf.webp"
                        alt="Mukarram" class="">
                    <div class="detail-box">
                        <h4 class="heading-4">Mukarram Dhorajiwala</h4>
                        <p class="subheadline_medium">CXO (Chief Experience Officer)</p>
                    </div>
                    <a href="https://www.occamsadvisory.com/teams/mukarram-dhorajiwala" target="_blank"
                        class="read-more-cta"> Read More </a>
                </div>

                <div class="col-md-4 new-teams-box image-box-details" data-aos="fade-up" data-aos-duration="1200"
                    data-aos-delay="200">
                    <img src="https://www.occamsadvisory.com/assets/images/Vardhman-Shah.webp" alt="Vardhaman Shah"
                        class="img-fluid">
                    <div class="detail-box">
                        <h4 class="heading-4">Vardhman Shah</h4>
                        <p class="subheadline_medium">COO (Chief Operating Officer)</p>
                    </div>
                    <a href="" data-toggle="modal" data-target="#vardhman" class="read-more-cta"> Read More </a>
                </div>


            </div>
        </div>
    </section>

    <section>
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center mt-5 blog-cta-browser">
                    <a href="https://www.occamsadvisory.com/our-team" target="_blank"
                        class="orange_button cta-font"><span class="btn-text-orange">Browse More Members<i
                                class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </section>

    <div class="mobile-space"></div>
    {{-- help box section  --}}
    <x-help />
    <x-web.teams-popup />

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
