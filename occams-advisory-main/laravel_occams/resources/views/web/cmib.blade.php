@extends('layouts.new-layout')

@section('title', "Capital Markets & Investment Banking Solutions | Occam's Advisory")

@section('meta_description',
    "Partner with Occam's Advisory for expert guidance in capital markets & investment banking,
    empowering your business with financial strategies for growth.")

@section('meta_keywords', '')

@push('top_css')
<style>
        .cmib-page-banner {
            background: url("./assets/images/service-images/capital-markets-investment-banking-banner.webp");
            background-position: center;
            background-size: cover;
            background-repeat: no-repeat;
        }

        .cmib-page-banner-mobile {
            background: url("./assets/images/service-images/capital-markets-investment-banking-banner-mobile.webp");
            background-position: center;
            background-size: cover;
            background-repeat: no-repeat;
            height: 100vh;
        }

        .sticky {
            position: fixed;
            position: fixed;
            top: 80px;
            width: 100%;
            z-index: 99999;
            background-color: white;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            /* padding: 5px 0px; */

        }

        .ftps-page-title h1 {
            color: #FFF;
            font-family: Inter;
            font-size: 4.375rem;
            font-style: normal;
            font-weight: 700;
            line-height: normal;
            letter-spacing: 0.875rem;
        }

        .ftps-page-title p {
            color: #FFF;
            font-family: Inter;
            font-size: 2rem;
            font-style: normal;
            font-weight: 600;
            line-height: normal;
        }

        /* .ftps-page-title {
            padding: 9.37rem 0rem 12.5rem 0rem;
        } */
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

    <section class="cmib-page-banner mobile_display_none">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="ftps-page-title service-lp-banner-title">
                        <h1>CMIB</h1>
                        <p>Capital Markets & Investment Banking</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="cmib-page-banner-mobile mobile_display_block">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="ftps-page-title">
                        <h1>CMIB</h1>
                        <p>Capital Markets & Investment Banking</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="mobile-space mobile_display_block"></div>



<div class="spacing mobile_display_none" id="cmib-overview"></div>


    <div class="container section" id="overview">
        <div class="row">
            <div class="col-md-12 col-lg-6">
                <div class="service-overview-image">
                    <img src="https://occamsadvisory.com/assets/images/Capital-Markets-&-Investment-Banking.gif"
                        alt="overview">
                </div>
            </div>

            <div class="col-md-12 col-lg-6">
                <div class="service-overview-content">
                    <h1>
                        <span style="font-size: 3.25rem" class="new-color">Overview</span>
                    </h1>
                    <h2>Capital Markets & Investment Banking</h2>
                    <p>Through Occams Capital, we provide expert boutique investment advisory that represents small to
                        midsize businesses across various industries including technology and financial services. Our
                        unparalleled client service is the backbone of our firm and we strive to achieve our client’s goals
                        with integrity and excellence. Our client’s success is paramount to our success. We make their
                        priorities our own and tailor our advice to the needs of our client.
                        <br><br>
                        We offer differentiated, value added advisory services to our small and middle market clients facing
                        complex financial and strategic challenges. Our offerings include Capital Raising Services to
                        promote the growth of our clients’ business operations. We offer Financial Advisory Services to keep
                        our clients at the top of their financial consulting and investment banking needs. Our Mergers &
                        Acquisitions services on sell-side and buy-side includes due diligence, deal structuring,
                        negotiations, and post-merger integration. Our experienced team works with immense professionalism,
                        focus and diligence to meet objectives and exceed our clients’ expectations. With our clients’ best
                        interest at heart, we work tirelessly to raise the bar.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="mobile-space" id="cmib-explore"></div>

    <section class="section" id="explore">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="more-under-bsgi">
                        <h1>
                            <span class="new-color">Explore Capabilities</span>
                            <p>Discover Integrated Solutions: Driving Business Success Across Every Function</p>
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
                        <h1>Capital Raising to Promote Growth</h1>

                        <p>Our professionals serve as agents to our small and middle market clients. Our strategy enables us
                            to guide clients to meet their financial objectives by providing support from beginning to end
                            of a deal.</p>

                        <a href="{{ url('capital-raising-to-promote-growth-new') }}" target="_blank"
                            class="orange_button"><span class="btn-text-orange">Read More<i
                                    class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="service-explore-box">
                        <h1 class="">Financial Advisory and Transaction Integration</h1>

                        <p class="">A business competency is in many ways driven by an analytical review of how it is
                            managed. Occams helps our clients by a thorough review of their process efficiency, fraud
                            prevention, operational effectiveness,</p>

                        <a href="{{ url('financial-advisory-and-transaction-integration-new') }}" target="_blank"
                            class="orange_button"><span class="btn-text-orange">Read More<i
                                    class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="service-explore-box">
                        <h1>Sell-side M&A <br> <br></h1>

                        <p>Every M&A transaction is unique, and we work to create a comprehensive strategy that is shaped to
                            the unique needs of each client. We consider an exit as an extension of our client’s growth
                            strategy and help them </p>

                        <a href="{{ url('sell-side-ma-new') }}" target="_blank"
                            class="orange_button"><span class="btn-text-orange">Read More<i
                                    class="fas fa-arrow-right"></i></a>
                    </div>
                </div>


                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="service-explore-box">
                        <h1>Buy-side M&A <br><br></h1>

                        <p>The M&A process is inevitably an arduous one. Here at Occams, we provide professional M&A
                            advisory services to enable effective due diligence and successfully to propel a company to the
                            next level </p>

                        <a href="{{ url('buy-side-ma-new') }}" target="_blank" class="orange_button"><span
                                class="btn-text-orange">Read More<i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="service-explore-box">
                        <h1>Decision Science and Risk Assurance</h1>

                        <p>Businesses are consistently exposed to liabilities and lawsuits. Occams provides distinguished
                            services Risk Assurance & Business Insurance Services, thus enabling our clients better manage
                            their </p>

                        <a href="{{ url('decision-science-risk-assurance-new') }}" target="_blank"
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
                            <p>Meet the leaders driving our success with expertise and dedication, shaping our vision and guiding our innovative approach.</p>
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
        document.addEventListener("DOMContentLoaded", function() {
            const tab = document.querySelector('.service-lp-tab');
            const tabOffsetTop = tab.offsetTop;

            window.addEventListener('scroll', function() {
                if (window.pageYOffset > tabOffsetTop) {
                    tab.classList.add('sticky');
                } else {
                    tab.classList.remove('sticky');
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

    <script>
        $(document).ready(function() {

            // Capital Raising to Promote Growth
            $('#service-read').hide();
            $('#less').hide();
            $('#more').click(function() {
                $('#service-read').toggle();
                $('#more').hide();
                $('#less').show();
            });
            $('#less').click(function() {
                $('#service-read').toggle();
                $('#more').show();
                $('#less').hide();
            });

            // Financial Advisory and Transaction Integration
            $('#service-read2').hide();
            $('#less2').hide();
            $('#more2').click(function() {
                $('#service-read2').toggle();
                $('#more2').hide();
                $('#less2').show();
            });
            $('#less2').click(function() {
                $('#service-read2').toggle();
                $('#more2').show();
                $('#less2').hide();
            });

            // sell side ma

            $('#service-read3').hide();
            $('#less3').hide();
            $('#more3').click(function() {
                $('#service-read3').toggle();
                $('#more3').hide();
                $('#less3').show();
            });
            $('#less3').click(function() {
                $('#service-read3').toggle();
                $('#more3').show();
                $('#less3').hide();
            });


            // Buy-side M&A

            $('#service-read4').hide();
            $('#less4').hide();
            $('#more4').click(function() {
                $('#service-read4').toggle();
                $('#more4').hide();
                $('#less4').show();
            });
            $('#less4').click(function() {
                $('#service-read4').toggle();
                $('#more4').show();
                $('#less4').hide();
            });

            // Decision Science and Risk Assurance

            $('#service-read5').hide();
            $('#less5').hide();
            $('#more5').click(function() {
                $('#service-read5').toggle();
                $('#more5').hide();
                $('#less5').show();
            });
            $('#less5').click(function() {
                $('#service-read5').toggle();
                $('#more5').show();
                $('#less5').hide();
            });
        });
    </script>
@endpush
