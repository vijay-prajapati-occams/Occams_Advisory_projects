@extends('layouts.new-layout')

@section('title', 'Beneficial Ownership Information Report: A Guide to Filing Requirements and Penalties')

@section('meta_description',
    'Learn about the upcoming Beneficial Ownership Information Report (BOI) filing deadline on
    January 1st, 2025. Understand the requirements and potential penalties for non-compliance.')

@section('meta_keywords',
    ' "Beneficial Ownership Information Report", BOI Report, FinCEN, U.S. Treasury, Beneficial
    Ownership Reporting Requirements , "January 1st, 2025", Civil Penalties, Criminal Penalties')

    @push('top_css')
<style>
            .testi-card p {
                font-size: 14px;
                color: #979797;
                text-align: left;
                line-height: 22px;
                font-weight: 200;
                margin-bottom: 0px;
                padding-bottom: 5px;
            }

            .testi-card h1 {
                font-size: 18px;
                color: #000000;
                text-align: left;
                line-height: 28px;
                font-weight: 500;
                /* padding-bottom: 30px; */
            }

            .testi-card h2 {
                font-size: 18px;
                color: #000000;
                text-align: left;
                line-height: 28px;
                font-weight: 700;
                /* padding-bottom: 30px; */
            }

            .testi-card {
                background-color: #FFFFFF;
                border-radius: 30px;
                box-shadow: none;
                height: 378px !important;
                /* width: 342px !important; */
                padding: 0px 30px;
                box-sizing: border-box;
                border: 1px solid #D5D5D5;
                text-wrap: pretty;
            }

            .testi-card img {
                border-radius: 50%;
                height: 64px;
                width: 64px;
            }


            /* Custom styles for pseudo-dots */
            .slick-slider {
                position: relative;
            }

            .slick-slider .slick-dots::before {
                content: "";
                position: absolute;
                bottom: 10px;
                left: 50%;
                transform: translateX(-50%);
                display: flex;
            }

            .slick-slider .slick-dots li {
                margin: 0 2px !important;
                width: 10px;
                height: 10px;
                background-color: #ccc;
                border-radius: 50%;
                transition: background-color 0.3s ease;
            }

            .slick-slider .slick-dots li.slick-active {
                background-color: #FF6A00;
                min-width: 25px;
                border-radius: 5px;
                height: 9px;
            }

            .slick-slider .slick-dots li {
                width: 9px;
                height: 10px;

            }

            .test-row .slick-dots li {
                margin: 0 6px !important;
            }

            .slick-dots li button:before {
                font-family: 'slick';
                font-size: 6px;
                line-height: 20px;
                position: absolute;
                top: 0;
                left: 0;
                width: 20px;
                height: 20px;
                content: '•';
                text-align: center;
                opacity: .25;
                color: unset !important;
                -webkit-font-smoothing: antialiased;
            }

            .slick-slide {
                margin: 0px 15px 0px 15px !important;
            }

            .five-line {
                display: -webkit-box;
                -webkit-line-clamp: 7;
                -webkit-box-orient: vertical !important;
                overflow: hidden;
            }
        </style>

        <style>
            .tc-page-banner {
                background: url("https://occamsadvisory.com/wp-content/uploads/2023/09/boi-banner.webp");
                background-position: center;
                background-size: cover;
                background-repeat: no-repeat;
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

            .bsgi-page-title {
                padding: 6.37rem 0rem 1.5rem 0rem;
            }

            .bsgi-page-title h5 {
                color: #FFF;
            }

            .boi-title-first {
                color: #FFF;
                letter-spacing: 0.875rem;
            }

            .next-step-cta {
                margin-top: 50px;
                text-align: center;

            }

            .empower-business-box p {
                margin: 0px
            }

            .empower-business-box ul {
                padding-bottom: 20px;
            }

            .why-us-sub-box {
                border-radius: 1.25rem;
                border: 1px solid #C9C9C9;
                padding: 20px 30px 20px 30px;
                margin-bottom: 20px;
                height: 100%;
                overflow: hidden;
            }

            .why-us-sub-box h1 {
                color: #000;
                border-bottom: 1px solid #707070;
                padding-bottom: 10px;
            }

            .why-us-sub-box p {
                color: #000;
                padding-block: 0px;
                margin-bottom: 0px;
            }

            .why-us-box h4 {
                color: #2E2E2E;
            }

            .product-tour-body h6 {
                color: #2E2E2E;
                font-family: Inter;
                font-size: 1.25rem;
                font-style: normal;
                font-weight: 400;
                line-height: 2.125rem;
            }

            .product-tour-head p {
                padding: 0px 250px 10px 250px;
            }

            .why-us-sub-box img {
                transition: transform 0.3s ease-in-out;
            }


            .why-us-sub-box img:hover {
                transform: scale(1.1);
                border-radius: 30px;
            }
        </style>
    @endpush

@section('content')
    <section class="tc-page-banner">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="bsgi-page-title">
                        <h5 class="text-white">
                            <span class="boi-title-first larger-title">BOI</span>
                            <span class="larger-title">Reporting</span>
                        </h5>
                        <p class="heading-4">Beneficial Ownership Information Report</p>

                        <a href="#act-now" class="orange_button cta-font"><span
                                class="btn-text-orange">Ready To Take Next Step?<i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <div class="mobile-space d-none d-sm-block d-md-block d-lg-none"></div>



<div class="spacing mobile_display_none"></div>


    {{-- Overview  --}}
    <div class="container section" id="overview">
        <div class="row">
            <div class="col-md-12 col-lg-6">
                <div class="service-overview-image">
                    <img src="https://occamsadvisory.com/wp-content/uploads/2023/09/boi-gif.gif" alt="overview">
                </div>
            </div>

            <div class="col-md-12 col-lg-6 center-div-box">
                <div class="service-overview-content" data-aos="zoom-in-up" data-aos-duration="1000" data-aos-delay="250">
                    <h1 >
                        <span class="new-color heading-1-bold">Overview</span>
                    </h1>
                    <h2 class="heading-4">Beneficial Ownership Information Report</h2>
                    <p  class="body-text-1">Effective January 1st, 2024 most companies are required to report their beneficial
                        owner to the U.S.
                        Treasury's Financial Crimes Enforcement Network (FinCEN). This means you must identify and document
                        <b>
                            any person who holds a 25% or greater ownership interest or exercises substantial control over a
                            company.
                        </b>

                        <br> <br>

                        The BOI report filing, due on March 21, 2025 (passed as of March 25, 2025; no penalties enforced) and FinCEN has stated that the filing date is firm. Currently, no penalties are being enforced for missing the March 21, 2025, deadline, per FinCEN's announcement.

                        <br> <br>

                        Due to ongoing litigation, future deadlines may change; check FinCEN updates for the latest information.
                    </p>
                    <p id="act-now"></p>
                </div>
            </div>
        </div>
    </div>

    <div ></div>
    <div class="mobile-space" ></div>


    <div class="container" >
        <div class="row">
            <div class="col-lg-12 mb-2">
                <h1 class=" text-center"><span class="new-color heading-3">
                        Act now! File your BOIReport today.</span></h1>
                <div id="boi-pay"></div>
            </div>
        </div>
    </div>

    {{-- <div class="mobile-space"></div> --}}

    {{-- How Works  --}}

    <section class="section" id="how-works">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="more-under-bsgi" data-aos="zoom-in-up" data-aos-duration="1000">
                        <h1>
                            <span class="new-color heading-3">How BOI Reporting Works</span>
                            <p class="caption-2">We help you get complaint and stay compliant</p>
                        </h1>
                    </div>
                </div>
            </div>
        </div>

        <div class="container">
            <div class="row" style="row-gap: 20px;">

                <div class="col-lg-4 col-md-6 col-sm-12" data-aos="fade-up" data-aos-duration="1000">
                    <div class="service-explore-box">
                        <h1 class="subheadline_medium">Step 1 - Enter Your <br> Company's Information</h1>

                        <p class="body-text-1">BOI Reporting provides a user-friendly interface with tips, commentary, and
                            round the clock
                            customer support to help you input the required information about your Company, Company
                            Applicants and Beneficial Owners. <br><br></p>

                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12" data-aos="fade-up" data-aos-duration="1000"
                    data-aos-delay="150">
                    <div class="service-explore-box">
                        <h1 class="subheadline_medium">Step 2 - File Your Beneficial <br> Ownership Information Report</h1>

                        <p class="body-text-1">Reports are submitted directly to FinCEN electronically through an automated
                            process, using cutting-edge technology that makes your filing fast, safe, and efficient. BOI
                            Reporting does not store or sell your sensitive data.</p>

                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12" data-aos="fade-up" data-aos-duration="1100"
                    data-aos-delay="250">
                    <div class="service-explore-box">
                        <h1 class="subheadline_medium">Step 3 - Receive Confirmation <br> and Reminders</h1>

                        <p class="body-text-1">We will provide you with the FinCEN confirmation number for your records.
                            After your filing is
                            confirmed, BOI Reporting will periodically send you updates and reminders to help you stay
                            compliant.</p>
                    </div>
                </div>

            </div>
        </div>

        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="next-step-cta" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="450">
                        <a href="#act-now" class="orange_button"><span
                                class="btn-text-orange cta-font">File Now<i
                                    class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>

    </section>

    <div class="mobile-space"></div>


    {{-- Empower Your Business  --}}

    <section id="emplower-business" class="section">

        <div class="container mb-4">
            <div class="row">
                <div class="col-lg-12">
                    <div class="empower-your-business-box text-center" data-aos="fade-up" data-aos-duration="1000">
                        <h1>
                            <span class="new-color heading-3">
                                Empower Your Business. Initiate Compliance with Occams Advisory.
                            </span>
                        </h1>
                    </div>
                </div>
            </div>
        </div>

        <div class="container">
            <div class="row" style="row-gap: 20px;">
                <div class="col-lg-6 col-md-12 col-sm-12" data-aos="fade-up" data-aos-duration="1000"
                    data-aos-delay="150">
                    <div class="service-explore-box empower-business-box">
                        <h1 class="subheadline_medium">Beneficial Ownership Information Report (BOIR)</h1>

                        <p class="body-text-1">Initial, Corrected, Updated, or Newly Exempt BOIR $79</p>
                        <ul>
                            <li class="body-text-1">Instantly get your BOIR FinCEN Confirmation Number</li>
                            <li class="body-text-1">Includes One Free Updated or Corrected BOIR</li>
                            <li class="body-text-1">Report up to 10 Beneficial Owners</li>
                            <li class="body-text-1">Report by Compliance Experts</li>
                        </ul>

                        {{-- <div>
                            <a href="{{ url('#') }}" target="_blank" class="orange_button"><span
                                    class="btn-text-orange">Read More<i class="fas fa-arrow-right"></i></a>
                        </div> --}}
                    </div>
                </div>

                <div class="col-lg-6 col-md-12 col-sm-12 empower-business-box" data-aos="fade-up"
                    data-aos-duration="1000" data-aos-delay="250">
                    <div class="service-explore-box">
                        <h1 class="subheadline_medium">Why BOI Reporting?</h1>

                        <p class="body-text-1"> Initial, Corrected, Updated, or Newly Exempt BOIR</p>

                        <ul>
                            <li class="body-text-1">We use secure API technology to file your BOIR instantly and provide
                                you with the FinCEN
                                confirmation number within minutes.</li>
                            <li class="body-text-1">We are U.S. owned and operated.</li>
                            <li class="body-text-1">We do not sell your data to third parties.</li>
                            <li class="body-text-1">We send you reminders and updates to help you stay compliant.</li>
                        </ul>

                        {{-- <div>
                            <a href="{{ url('#') }}" target="_blank" class="orange_button"><span
                                    class="btn-text-orange">Read More<i class="fas fa-arrow-right"></i></a>
                        </div> --}}
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="mobile-space"></div>


    {{-- Why Us  --}}

    <section id="why-us" class="section">

        <div class="container mb-5">
            <div class="row">
                <div class="col-lg-4 col-sm-12 col-md-12">
                    <div class="why-us-box text-left" data-aos="fade-up" data-aos-duration="1000">
                        <h1>
                            <span class="new-color heading-3">
                                Why use Occams Advisory to file a Beneficial Ownership Information Report?
                            </span>
                        </h1>
                    </div>
                </div>

                <div class="col-lg-8 col-sm-12 col-md-12" data-aos="fade-up" data-aos-duration="1000"
                    data-aos-delay="150">
                    <div class="why-us-box">
                        <h4 class="body-text-1">With the support of our proprietary software and the assistance of our experts, we can file your BOI report accurately and quickly. With over 10+ years we have advised companies with tax and compliance needs, and our trusted experts are ready to assist you. BOI Reporting brings you peace of mind, ensures your ongoing compliance, and gives you time back to focus on your business.</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="container">
            <div class="row" style="row-gap:20px;">

                <div class="col-lg-4 col-md-6 col-sm-12" data-aos="fade-up" data-aos-duration="1000">
                    <div class="why-us-sub-box" style="padding: 0px; margin:0px; border:none;">
                        <img style="width:100%; height:100%; border-radius:1.25rem;" class="img-fluid"
                            src="https://occamsadvisory.com/wp-content/uploads/2023/09/why-us.webp" alt="why-us"
                            style="border-radius: 1.25rem;">
                    </div>
                </div>


                <div class="col-lg-4 col-md-6 col-sm-12" data-aos="fade-up" data-aos-duration="1000"
                    data-aos-delay="150">
                    <div class="why-us-sub-box">
                        <h1 class="subheadline_medium">Value that Competes</h1>

                        <p class="body-text-1">Competitive pricing without compromising on quality or service.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-12" data-aos="fade-up" data-aos-duration="1000"
                    data-aos-delay="250">
                    <div class="why-us-sub-box">
                        <h1 class="subheadline_medium">Unparalleled Usability</h1>

                        <p class="body-text-1">Our interface is designed with your workflow in mind, simplifying complex
                            filings into an
                            intuitive process.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-12" data-aos="fade-up" data-aos-duration="1000"
                    data-aos-delay="350">
                    <div class="why-us-sub-box">
                        <h1 class="subheadline_medium">Customized for Your Needs</h1>

                        <p class="body-text-1">Tailor-made solutions that adapt to the unique challenges faced by CPAs and
                            law firms.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12" data-aos="fade-up" data-aos-duration="1000"
                    data-aos-delay="400">
                    <div class="why-us-sub-box">
                        <h1 class="subheadline_medium">Dedicated Support</h1>

                        <p class="body-text-1">From in-depth training materials to personalized webinars, we're here to
                            support your success at
                            every step.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-12" data-aos="fade-up" data-aos-duration="1000"
                    data-aos-delay="450">
                    <div class="why-us-sub-box">
                        <h1 class="subheadline_medium">Ironclad Security</h1>

                        <p class="body-text-1">Protecting your sensitive data with the latest in encryption and security
                            protocols.</p>
                    </div>
                </div>
                {{-- <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="why-us-sub-box">
                        <h1>Value that Competes</h1>

                        <p>Competitive pricing without compromising on quality or service.</p>
                    </div>
                </div> --}}
            </div>
        </div>


        <div class="container">
            <div class="row">
                <div class="col-lg-12 mt-5">
                    <div class="text-center" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="500">
                        <a href = "#act-now" class="orange_button"><span
                                class="btn-text-orange cta-font">Know More<i
                                    class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>


    </section>

    <div class="mobile-space"></div>

    {{-- product-tour  --}}

    <section class="section" id="product-tour">

        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <div class="product-tour-head" data-aos="fade-up" data-aos-duration="1000">
                        <h1><span class="new-color heading-3">Interactive Product Tour</span></h1>
                        <p class="caption-2">Get a hands-on feel for our platform before you sign up. Our interactive tour
                            guides you through
                            the key features of boireporting.io, showing you how easy it is to manage your compliance needs
                            with our software.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="container">
            <div class="row" style="row-gap: 20px;">
                <div class="col-md-6 col-lg-4 deep_card_block" data-aos="fade-up" data-aos-duration="1000">
                    <div class="deep_card">
                        <img class="card-img-top" src="https://occamsadvisory.com/wp-content/uploads/2023/09/statue.webp"
                            alt="US-Based">
                        <div class="deepin_body">
                            <h5 class="card-title subheadline_medium">US-Based</h5>

                            <p class="card-text body-text-1">Occams Advisory is proudly headquartered and operated in the
                                United
                                States.
                                Unlike foreign- based competitors, we are regulated by stringent US laws, ensuring the
                                highest standards of security and compliance.
                                <br> <br>
                            </p>
                            <br>

                        </div>
                    </div>
                </div>



                <div class="col-md-6 col-lg-4 deep_card_block" data-aos="fade-up" data-aos-duration="1000"
                    data-aos-delay="150">
                    <div class="deep_card">
                        <img class="card-img-top" src="https://occamsadvisory.com/wp-content/uploads/2023/09/api.webp"
                            alt="Secure API">
                        <div class="deepin_body">
                            <h5 class="card-title subheadline_medium">Secure API</h5>

                            <p class="card-text body-text-1">We use API technology to transmit Beneficial Ownership
                                Information Reports
                                (BOIR) in real-time. While other services may manually file your information, posing
                                security risks and potential errors, our process ensures instant and secure filings.
                                <br><br> </ </p> <br>
                        </div>
                    </div>
                </div>

                <div class="col-md-6  col-lg-4 deep_card_block" data-aos="fade-up" data-aos-duration="1000"
                    data-aos-delay="250">
                    <div class="deep_card">
                        <img class="card-img-top" src="https://occamsadvisory.com/wp-content/uploads/2023/09/check.webp"
                            alt="Trusted">
                        <div class="deepin_body">
                            <h5 class="card-title subheadline_medium">Trusted</h5>

                            <p class="card-text body-text-1">Occams Advisory was founded by US-based professionals with
                                decades of
                                technology and industry experience. We collaborate with US organizations to educate, inform,
                                and facilitate compliance with the CTA. These firms have trust in our expertise and
                                commitment to protecting your data.</p>

                        </div>
                    </div>
                </div>
            </div>
        </div>


    </section>

    <div class="mobile-space"></div>

    {{-- client Testimonials  --}}

    <section class="section" id="client-testimonials">
        <div class="container">
            <div class="row">
                <div class="col-md-12 the-occams-way text-center home-globally">
                    <h1 data-aos="zoom-in-up" data-aos-duration="1000"><span class="new-color heading-3">Clients
                            Testimonials</span>
                    </h1>
                    <p class="para_cal caption-2" data-aos="zoom-in-up" data-aos-duration="1000" data-aos-delay="250">
                        Real
                        Feedback
                        from Our Clients: Hear What They Have to Say</p>
                </div>
            </div>
        </div>

        <div class="container mt-2 mb-5">
            <div class="row">
                <div class="col-md-6" style="text-align: right;padding-right: 50px;"><img
                        src="assets/images/handsome-businessman-suit-glasses-cross-arms-chest-look.png"></div>
                <div class="col-md-4" style="    padding-left: 30px;">
                    <!-- TrustBox widget - Mini Carousel -->
                    {{-- <div class="trustpilot-widget" data-locale="en-US" data-template-id="539ad0ffdec7e10e686debd7"
                    data-businessunit-id="6463bb841c5698bd36af7c3f" data-style-height="350px" data-style-width="100%"
                    data-theme="light" data-stars="1,2,3,4,5" data-review-languages="en">
                    <a href="https://www.trustpilot.com/review/occamsadvisory.com" target="_blank"
                        rel="noopener">Trustpilot</a>
                </div> --}}

                    <!-- TrustBox widget - Mini -->
                    <div class="trustpilot-widget" data-locale="en-US" data-template-id="53aa8807dec7e10d38f59f32"
                        data-businessunit-id="6463bb841c5698bd36af7c3f" data-style-height="150px" data-style-width="100%"
                        data-theme="light"> <a href="https://www.trustpilot.com/review/occamsadvisory.com"
                            target="_blank" rel="noopener">Trustpilot</a> </div> <!-- End TrustBox widget -->
                    <!-- End TrustBox widget -->

                    <div class="trust-pilot-crousal">
                        <div>
                            <h1 class="body-text-2">Working with Occams was a fantastic experience. They were excellent
                                communicators and came
                                through on all of their promises. I was a little skeptical of at first, as I am sure most
                                people
                                were, but they delivered!</h1>
                            <h6>Rye Nazarian</h6>
                        </div>

                        <div>
                            <h1 class="body-text-2">All representatives were very knowledgeable and customer service
                                oriented. I felt they
                                wanted to
                                assist me and insure my needs were met. All my questions and concerns were addressed in a
                                caring
                                and professional manner- Thank you Fidelity and OCCAMS for your support in this effort!!!!!
                            </h1>
                            <h6>Bennie O Brooks</h6>
                        </div>

                        <div>
                            <h1 class="body-text-2">The company was clear in what they needed from us to get the
                                application submitted, and they
                                handled the rest. They do not get paid until you do.</h1>
                            <h6>Susan Szymborski</h6>
                        </div>

                        <div>
                            <h1 class="body-text-2">Did exactly what they said they would do and they got us all this money
                                that we didn’t even
                                know
                                about. Very easy and pleasant experience.</h1>
                            <h6>Jeremy Henri</h6>
                        </div>

                        <div>
                            <h1 class="body-text-2">Great experience
                                All of the people I worked with were very professional and prompt in answering all the
                                questions I had.
                                Great Job!! To all involved</h1>
                            <h6>Bill Wegleitner</h6>
                        </div>
                    </div>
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
    {{-- <script>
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

    <script
        src="https://boireporting.io/boir-button-sdk/?display-mode=embed&client-token=2c051cdf90657b8c4a7a95def8f05d948ae2e57b">
    </script>

    <script>
        $(document).ready(function() {
            $(".nav-main-box").addClass("nav-logo");
            $(".nav-logo .logo").attr("src",
                "https://occamsadvisory.com/blog/wp-content/uploads/2024/12/Occam-Logo-White.webp");
        });

        $(window).scroll(function() {
            // alert("3");
            if ($(document).scrollTop() > 50) {
                $(".nav-logo .logo").attr("src",
                    "https://occamsadvisory.com/blog/wp-content/uploads/2024/12/Occam-Logo-Blue.webp");
            } else {
                $(".nav-logo .logo").attr("src",
                    "https://occamsadvisory.com/blog/wp-content/uploads/2024/12/Occam-Logo-White.webp");

            }
        });
    </script> --}}

    <script>
        $(document).ready(function() {
            // Initial setup
            $(".nav-main-box").addClass("nav-logo");
            $(".logo_mobile").attr("src",
                "https://occamsadvisory.com/blog/wp-content/uploads/2024/12/Occam-Logo-White.webp");
            $('.ham-menu span').css('background-color', 'white');
        });

        $(window).scroll(function() {
            // Change logo and hamburger menu color based on scroll position
            if ($(document).scrollTop() > 50) {
                $(".logo_mobile").attr("src",
                    "https://occamsadvisory.com/blog/wp-content/uploads/2024/12/Occam-Logo-Blue.webp");
                $('.ham-menu span').css('background-color', '#0087bd');
            } else {
                $(".logo_mobile").attr("src",
                    "https://occamsadvisory.com/blog/wp-content/uploads/2024/12/Occam-Logo-White.webp");
                $('.ham-menu span').css('background-color', 'white');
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
                            top: targetSection.offsetTop - 220, // Adjust if necessary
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

    <script type="text/javascript">
        $(document).ready(function() {
            $('.trust-pilot-crousal').slick({
                dots: true,
                infinite: true,
                autoplay: true,
                speed: 1000,
                slidesToShow: 1,
                adaptiveHeight: false,
                vertical: false,
                verticalSwiping: true,
                arrows: false
            });

        });
    </script>
@endpush
