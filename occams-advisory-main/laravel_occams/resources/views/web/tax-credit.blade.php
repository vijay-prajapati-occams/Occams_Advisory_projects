@extends('layouts.new-layout')

@section('title', 'Tax Credit')

@section('meta_description', '')

@section('meta_keywords', '')

@push('top_css')
<style>
        .tc-page-banner {
            background: url("./assets/images/service-images/tax-credit-banner.webp");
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
            padding: 5px 0px;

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

        .bsgi-page-title {
            padding: 17.37rem 0rem 12.5rem 0rem;
        }
    </style>
@endpush

@section('content')
    <section class="tc-page-banner">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="bsgi-page-title">
                        <h1>TC</h1>
                        <p>Tax Credit</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="mobile-space d-none d-sm-block d-md-block d-lg-none"></div>

    <section class="service-lp-tab mobile_display_none">
        <div class="container ">
            <div class="row">
                <div class="col-lg-12">
                    <div class="service-tabs-box">
                        <a href="#overview" class="tab-btn">Overview</a>
                        <a href="#explore" class="tab-btn">Explore Capabilities</a>
                        <a href="#deep-blog" class="tab-btn">Blog - Deep Insights</a>
                        <a href="#awards" class="tab-btn">Awards</a>
                        <a href="#team-members" class="tab-btn">Team Members</a>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="spacing mobile_display_none"></div>


    <div class="container section" id="overview">
        <div class="row">
            <div class="col-md-6">
                <div class="service-overview-image">
                    <img src="./assets/images/service-images/Donat.gif" alt="overview">
                </div>
            </div>

            <div class="col-md-6">
                <div class="service-overview-content">
                    <h1>
                        <span style="font-size: 3.25rem" class="new-color">Overview</span>
                    </h1>
                    <h2>Tax Credit</h2>
                    <p>At Occams Advisory, we provide expert guidance on business tax credits, ensuring significant savings
                        on federal taxes for companies engaged in specific activities or investments. Our tailored approach
                        helps clients maximize their tax benefits while maintaining compliance with federal regulations.
                        <br><br>
                        Our specialized services include R&D Tax Credits to foster innovation, Employee Retention Credit
                        (ERC) to support employee retention, and Cost Segregation to optimize federal income tax credits.
                        Additionally, our Self-Employed Tax Credit (SETC) platform empowers self-employed individuals to
                        claim entitled credits with ease. Our dedicated team works diligently to ensure our clients receive
                        the full advantages of these incentives, promoting business growth and financial efficiency.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="mobile-space"></div>

    <section class="section" id="explore">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="more-under-bsgi">
                        <h1>
                            <span class="new-color">Explore Capabilities</span>
                            <p>Unlock significant savings and boost your business with Occams. We help you navigate and
                                optimize tax credits, allowing you to reinvest in growth and innovation. Partner with us for
                                lasting financial success.</p>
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
                        <h1>Employee Retention Credit (ERC)</h1>

                        <p>The Employee Retention Credit (ERC) is a tax credit designed to encourage businesses to keep
                            employees on their payroll during the pandemic. It provides financial relief to businesses by
                            covering the wages paid to employees. <br><br></p>

                        <a href="{{ url('employee-retention-tax-credits') }}" target="_blank" class="orange_button"><span
                                class="btn-text-orange">Read More<i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="service-explore-box">
                        <h1 class="">Research & Development Tax Credit for 2024</h1>

                        <p class="">The R&D Tax Credit incentivises innovation by allowing businesses to reduce
                            tax liability for research expenditures. It promotes technological advancements,
                            economic growth, & competitiveness, benefiting companies & enabling R&D.</p>

                        <a href="{{ url('research-and-development') }}" target="_blank" class="orange_button"><span
                                class="btn-text-orange">Read More<i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="service-explore-box">
                        <h1>Self-Employed Tax Credit (SETC) Platform!</h1>

                        <p>The Self-Employed Tax Credit (SETC) platform offers vital tax relief for self-employed
                            individuals impacted by the pandemic. It helps manage tax liabilities, encourages
                            entrepreneurship, & supports small businesses by making it easier to reinvest in growth &
                            operations.</p>

                        <a href="https://portal.occamsadvisory.com/eligibility/?ref=43457" target="_blank"
                            class="orange_button"><span class="btn-text-orange">Read More<i
                                    class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

            </div>
        </div>

    </section>

    <div class="mobile-space"></div>



    <section class="section" id="deep-blog">
        <x-web.deep-blog />
    </section>

    <!-- Awards Tab -->
    <section id="awards" class="section">
        <x-web.sticker />
    </section>

    <div class="mobile-space"></div>

    <section class="section" id="team-members">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="more-under-bsgi">
                        <h1>
                            <span class="new-color">Featured Team Members</span>
                            <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has
                                been
                                the industry's standard dummy text ever since the 1500s</p>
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
@endpush
