@extends('layouts.new-layout')

@section('title', 'IEEPA Tariff Refund Services & Program – Recover Your Payments Fast')

@section('meta_description',
    'Claim your IEEPA tariff refunds and get your money back fast, simple, and hassle-free, so
    you don’t have to wait for what’s yours. Book your free consultation today.')

@section('meta_keywords', '')

@push('top_css')
<style>
        .eor-banner {
            background-image: url("./assets/images/ieepa-banner.webp");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .eor-banner .container {
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .ieepa-hero-row {
            align-items: center;
        }

        .eor-banner .banner-timeline-title-box {
            padding: 0 !important;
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
            padding: 40px 40px;
            transition: all 0.5s ease-in-out;
            border: 1px solid #e1e1e1;
            height: 100%;
        }

        .why-occams-inner-box:hover {
            box-shadow: 0px 10px 15px 0px rgba(0, 0, 0, 0.03);
            transform: scale(1.04);
        }

        .why-occams-inner-box p {
            margin-bottom: 0px;
            padding: 12px 18px 0px 0px;
        }

        .why-occams-inner-box img {
            padding-bottom: 15px;
        }

        @media only screen and (max-width: 991px) {
            #why-occams .why-occams-inner-box {
                padding: 26px 24px;
            }

            #why-occams .why-occams-inner-box h6 {
                font-size: 26px;
            }
        }


        @media only screen and (max-width:600px) {
            .banner-timeline-title-box {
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

            .why-occams-inner-box {
                display: flex;
                align-items: center;
                flex-wrap: wrap;
                gap: 12px;
            }

            .why-occams-inner-box img {
                padding-bottom: 0;
                flex: 0 0 auto;
            }

            .why-occams-inner-box h6 {
                margin: 0 !important;
                flex: 1 1 auto;
            }

            .why-occams-inner-box p {
                width: 100%;
                padding: 8px 0 0 0;
            }
        }

        @media only screen and (min-width: 601px) and (max-width:1000px) {
            .banner-timeline-title-box {
                padding: 10.37rem 0rem 0.5rem 0rem !important;
            }
        }

        @media only screen and (min-width: 768px) and (max-width: 1024px) {
            .eor-banner .container {
                min-height: auto;
                padding-top: 120px;
                padding-bottom: 56px;
            }

            .eor-banner .banner-timeline-title-box {
                padding: 2rem 0 1rem !important;
            }

            .eor-banner .ieepa-form {
                margin-top: 24px;
            }

            .ieepa-form-wrap {
                margin: 24px 0 24px;
            }

            .ieepa-cal {
                padding: 36px 42px;
            }
        }

        @media only screen and (min-width: 1011px) and (max-width:1200px) {
            .how-it-works-inner {
                top: 32% !important;
            }

        }

        .ieepa-cal {
            background: url("./assets/images/iifa-bg-cal.svg");
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
            border-radius: 20px;
            padding: 40px 72px;
        }

        .ieepa-form-wrap {
            background: #f4f4f4;
            border-radius: 16px;
            overflow: hidden;
            margin: 90px 0 40px;
        }

        .ieepa-form-head {
            background: #1758A8;
            color: #ffffff;
            padding: 22px 40px;
        }

        .ieepa-form-body {
            padding: 26px 40px 34px;
        }

        .ieepa-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
        }

        .ieepa-grid .ieepa-field-full {
            grid-column: 1 / -1;
        }

        .ieepa-field label {
            display: block;
            color: #1d1d1d;
            font-size: 18px;
            margin-bottom: 10px;
            font-weight: 500;
        }

        .ieepa-required {
            color: #ee2a24;
        }

        .ieepa-field input,
        .ieepa-select {
            width: 100%;
            height: 47px;
            border-radius: 18px;
            border: 1px solid #d0d0d0;
            background: #f4f4f4;
            color: #202020;
            font-size: 16px;
            padding: 0 20px;
            outline: none;
        }

        .ieepa-select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            padding-right: 48px;
        }

        .ieepa-question-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 28px 0;
            border-bottom: 1px solid #dadada;
        }

        .ieepa-question-row:last-of-type {
            margin-bottom: 22px;
        }

        .ieepa-question {
            color: #1d1d1d;
            font-size: 0.9rem;
            line-height: 1.35;
            margin-bottom: 0;
            flex: 1;

        }

        .ieepa-select-wrap {
            width: 190px;
            flex-shrink: 0;
            position: relative;
        }

        .ieepa-select-wrap::after {
            content: "";
            position: absolute;
            top: 50%;
            right: 18px;
            width: 8px;
            height: 8px;
            border-right: 2px solid #202020;
            border-bottom: 2px solid #202020;
            transform: translateY(-60%) rotate(45deg);
            pointer-events: none;
        }

        .ieepa-question .ieepa-required {
            white-space: nowrap;
            line-height: 1;
        }

        .ieepa-question-text {
            flex: 1;
        }



        .ieepa-submit {
            border-radius: 1.875rem;
            background: #F36B21;
            color: #FFFFFF;
            padding: 8px 25px;
            border: none;
        }



        @media only screen and (max-width: 991px) {
            .ieepa-form-wrap {
                margin-top: 10px;
            }
        }

        @media only screen and (max-width: 767px) {
            .eor-banner .ieepa-form {
                margin-top: 45px;
            }

            .hero-cta-spacer {
                margin-top: 1.5rem !important;
            }

            .ieepa-question,
            .ieepa-question-text {
                text-align: left !important;
                width: 100%;
            }

            .ieepa-form-head {

                padding: 18px 20px;
            }

            .ieepa-form-body {
                padding: 20px;
            }

            .ieepa-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .ieepa-field input,
            .ieepa-select {
                height: 52px;
                border-radius: 14px;

            }

            .ieepa-question-row {
                flex-direction: column; 
                align-items: flex-start;
                gap: 12px;
                padding: 18px 0;
            }

            .spacing-only-mobile{
                padding: 10px 0px !important;
            }



            .ieepa-select-wrap {
                width: 100%;
            }

            .ieepa-submit-btn {
                padding: 14px 30px;
                min-width: 170px;
            }

            .eor-banner .container {
                min-height: auto;
                padding-top: 130px;
                padding-bottom: 40px;
            }
            .spacing {
                padding: 20px 0px !important;
            }

            .overview-cta-spacer {
                margin-top: 1.5rem !important;
            }
        }
    </style>

    <style>
        .timeline-title {
            text-align: center;
            background: linear-gradient(90deg, #F36B21 0%, #1758A8 100%);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .spacing{
            padding: 40px 0px !important;
        }
        @media (max-width: 767px) {
            .spacing {
                padding: 20px 0px !important;
            }
        }

        .timeline {
            position: relative;
            margin: 40px 0;
        }

        .timeline::before {
            content: "";
            position: absolute;
            top: 0;
            bottom: 0;
            left: 50%;
            width: 3px;
            background: #D8D8D8;
            transform: translateX(-50%);
        }

        .timeline-item {
            position: relative;
            width: 50%;
            padding: 20px 40px;
            margin-bottom: 60px;
        }

        .timeline-item.left {
            left: 0;
            text-align: left;
        }

        .timeline-item.right {
            left: 50%;
            text-align: left;
        }

        .timeline-item::after {
            content: "";
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 14px;
            height: 14px;
            background: #F36B21;
            border-radius: 50%;
            box-shadow: 0 0 0 6px #FFCBAF;
            z-index: 2;
        }

        /* Dot position */
        .timeline-item.left::after {
            right: -7px;
        }

        .timeline-item.right::after {
            left: -7px;
        }

        .timeline-content {
            padding: 30px;
            border-radius: 14px;
            max-width: 400px;
        }

        .timeline-content.peach {
            background: #FFE8DC;
            border: 2px solid #FFC7A9;
        }

        .timeline-content.sky {
            background: #DCF5FF;
            border: 2px solid #6DD4FF;
        }

        @media (max-width: 767px) {
            .timeline::before {
                left: 20px;
            }

            .timeline-item {
                width: 100%;
                padding-left: 60px;
                padding-right: 20px;
            }

            .timeline-item.left,
            .timeline-item.right {
                left: 0;
                text-align: left;
            }

            .timeline-item.right::after {
                left: 13px;
            }

            .timeline-item::after {
                left: 13px;
            }
        }
        .card-header{
            background: none !important;
        }
        .disclaimer-section {
            position: relative;
            border-radius: 30px;
            overflow: hidden;
            background-image: url('./assets/images/tarrif-refund/tarrifc-desclaimer.webp');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            display: flex;
            align-items: center;
            padding: 56px 64px;
        }

        .disclaimer-section::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, rgba(0, 0, 0, 0.62) 0%, rgba(0, 0, 0, 0.28) 55%, rgba(0, 0, 0, 0.12) 100%);
        }

        .disclaimer-content {
            position: relative;
            z-index: 1;
            max-width: 980px;
        }

        .disclaimer-content .heading-3 {
            color: #F26D21;
            margin-bottom: 16px;
        }

        .disclaimer-content .body-text-2 {
            color: #ffffff;
            margin: 0;
            max-width: 980px;
        }

        #talk_to_us .book-a-free .consult-copy {
            max-width: 860px;
            margin: 0 auto 10px;
            width: 100%;
            white-space: normal;
            word-break: normal;
            overflow-wrap: normal;
        }

        @media only screen and (max-width: 991px) {
            .disclaimer-section {
                min-height: 250px;
                border-radius: 24px;
                padding: 40px 34px;
            }

            .disclaimer-content .heading-3 {
                margin-bottom: 12px;
            }
        }

        @media only screen and (max-width: 600px) {
            .disclaimer-section {
                min-height: 180px;
                border-radius: 20px;
                padding: 28px 22px;
            }

            .disclaimer-content .heading-3 {
                margin-bottom: 10px;
            }

            #talk_to_us .book-a-free .consult-copy {
                max-width: 100%;
                padding: 0 8px;
            }
            .ieepa-cal{
                      padding: 30px 34px 20px 34px !important;
            }
        }
    </style>
@endpush

@section('content')
    {{-- Hero section  --}}

    <section class="eor-banner">
        <div class="container">
            <div class="row ieepa-hero-row">
                <div class="col-md-12 col-lg-6">
                    <div class="banner-timeline-title-box">
                        <h1 class="heading-2 text-white" style="margin-bottom: 0px;">U.S. Supreme Court Invalidates IEEPA Tariffs in Learning Resources, Inc. v. Trump</h1>
                        <h1 class="heading-4 text-white" style="padding: 20px 0px; margin-bottom:0px;">The Feb 20, 2026, 6-3 ruling confirms the President lacks authority under IEEPA to impose these duties </h1>
                        <p class="body-text-2 text-white" style="margin-bottom: 0px; padding-bottom:0px;"> If your company paid IEEPA-related duties, now is the time to evaluate potential recovery options</p>
                        <div class="mt-5 hero-cta-spacer">
                            <a href="https://calendly.com/d/cx94-tzw-gn2/ieepa-refund-eligibility-consultation"
                                target="_blank" class="orange_button  cta-font">
                                <span class="btn-text-orange">Book Your Free Call<i class="fas fa-arrow-right"></i></span>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-md-12 col-lg-6">
                    <div class="ieepa-form">
                        <div class="ieepa-form-wrap">
                            <div class="ieepa-form-head subheadline_medium">TARIFF REBATE</div>
                            <div class="ieepa-form-body">
                                <form onsubmit="ieepaForm(this); return false;">
                                    @csrf
                                    <div class="ieepa-grid">
                                        <div class="ieepa-field">
                                            <input type="text" id="ieepa-business-legal-name" name="business_legal_name"
                                                placeholder="Business Legal Name" required>
                                        </div>
                                        <div class="ieepa-field">
                                            <input type="text" id="ieepa-full-name" name="full_name"
                                                placeholder="Full Name" required>
                                        </div>
                                        <div class="ieepa-field">
                                            <input type="email" id="ieepa-email" name="email"
                                                placeholder="Email" required>
                                        </div>
                                        <div class="ieepa-field">
                                            <input type="tel" id="ieepa-phone-number" name="phone_number"
                                                placeholder="Phone No." required>
                                        </div>
                                        <div class="ieepa-field">
                                            <input type="text" id="ieepa-company-website" name="company_website"
                                                placeholder="Company Website" required>
                                        </div>
                                        <div class="ieepa-field">
                                            <input type="text" id="ieepa-best-time-to-reach" name="best_time_to_reach"
                                                placeholder="Best Time to Reach You" required>
                                        </div>
                                    </div>

                                    <div class="ieepa-question-row">
                                        <p class="ieepa-question">
                                            <span class="ieepa-question-text">Are you the "Importer of Record" (IOR) for
                                                your goods?</span>
                                            <span class="ieepa-required">*</span>
                                        </p>
                                        <div class="ieepa-select-wrap">
                                            <select class="ieepa-select" name="importer_of_record" required>
                                                <option value="" selected disabled>Select Here</option>
                                                <option value="yes">Yes</option>
                                                <option value="no">No</option>
                                                <option value="unsure">Unsure</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="ieepa-question-row">
                                        <p class="ieepa-question">
                                            <span class="ieepa-question-text">What is your primary industry?</span>
                                            <span class="ieepa-required">*</span>
                                        </p>
                                        <div class="ieepa-select-wrap">
                                            <select class="ieepa-select" name="primary_industry" required>
                                                <option value="" selected disabled>Select Here</option>
                                                <option value="consumer-electronics">Consumer Electronics</option>
                                                <option value="automotive">Automotive</option>
                                                <option value="apparel-retail">Apparel/Retail</option>
                                                <option value="industrial-manufacturing">Industrial/Manufacturing</option>
                                                <option value="other">Other</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div style="border-bottom: none;" class="ieepa-question-row">
                                        <p class="ieepa-question">
                                            <span class="ieepa-question-text">What is your estimated total tariff spend for
                                                2025?</span>
                                            <span class="ieepa-required">*</span>
                                        </p>
                                        <div class="ieepa-select-wrap">
                                            <select class="ieepa-select" name="estimated_tariff_spend" required>
                                                <option value="" selected disabled>Select Here</option>
                                                <option value="50k-250k">$50k - $250k</option>
                                                <option value="250k-1m">$250k - $1M</option>
                                                <option value="1m-10m">$1M - $10M</option>
                                                <option value="other">Other/Unsure</option>
                                            </select>
                                        </div>
                                    </div>

                                    <button type="submit" class="cta-font ieepa-submit">Start your claim process</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- Hero section  ends --}}

    <div class="spacing"></div>

    {{-- Check Your Refund Estimate   --}}
    <section class="section" id="overview">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="ieepa-cal">
                        <h1 class="heading-4 text-white">Recover Your IEEPA Tariff Payments Today with Our Comprehensive
                            IEEPA Tariff
                            Refund Services and
                            Expert Claim Support</h1>

                        <div class="mb-4 mt-5 overview-cta-spacer">
                            <a href="https://occams.ai/ieepa-tariff-refund-calculator/?utm_source=GOOGLE&utm_medium=CPC&utm_campaign=SEARCH&utm_term=IEEPA-REFUND&group-id=13&source-id=247" target="_blank"
                                class="orange_button  cta-font">
                                <span class="btn-text-orange">Calculate Your Potential  Refunds<i
                                        class="fas fa-arrow-right"></i></span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Check Your Refund Estimate --}}

    <div style="padding: 20px 0px !important" class="spacing"></div>
    <div class="spacing"></div>
    {{-- how it works section  --}}

    <section class="">
       <x-web.tarrif-refund-card />
    </section>


    {{-- how it works section ends --}}

    <div class="spacing"></div>


    {{-- EOR calculator ends  --}}
    {{-- Why Occams? --}}

    <section class="section" id="why-occams">
        <div class="container">
            <div class="row mb-4" >
                <div class="col-lg-12">
                    <h1 class="heading-3 text-center">
                        <span class="new-color">Why It Matters</span>
                    </h1>
                </div>
            </div>
            {{-- <div class="spacing"></div> --}}

            <div class="row g-4 justify-content-center">
                <div class="col-lg-4 col-md-6">
                    <div class="why-occams-inner-box">
                        <img src="./assets/images/rapid.svg" alt="rapid">
                        <h6 class="subheadline_medium mt-2">The Deadline</h6>
                        <p class="body-text-2">Once an entry liquidates and applicable deadlines expire, recovery options may become limited</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="why-occams-inner-box">
                        <img src="./assets/images/preserving.svg" alt="preserving">
                        <h6 class="subheadline_medium mt-2">The Timing</h6>
                        <p class="body-text-2">Protest deadlines are often tied to liquidation timing and may be as short as 180 days</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="why-occams-inner-box">
                        <img src="./assets/images/covering-past.svg" alt="covering-past">
                        <h6 class="subheadline_medium mt-2">Procedural Uncertainty</h6>
                        <p class="body-text-2">The path to any recovery may differ from the usual customs refund process because the legal and procedural landscape is still evolving</p>
                    </div>
                </div>
                <div class="col-lg-12    col-md-6">
                    <div class="why-occams-inner-box">
                        <img src="./assets/images/zero-risk.svg" alt="zero-risk">
                        <h6 class="subheadline_medium mt-2">Who is it for</h6>
                        <p class="body-text-2">Import related Teams CFO & Controllers, Trade Compliance Teams Finance and Operation Leaders</p>
                    </div>
                </div>
            </div>
        </div>

    </section>

    <div class="spacing"></div>

    <section class="section" id="important-considerations">
        <div class="container">
            <div class="row mb-4">
                <div class="col-lg-12">
                    <h1 class="heading-3 text-center">
                        <span class="new-color">Important Considerations</span>
                    </h1>
                </div>
            </div>


            <div class="row g-4 justify-content-center">
                <div class="col-lg-4 col-md-6">
                    <div class="why-occams-inner-box">
                        <img src="./assets/images/tarrif-refund/important-cons-log-2.svg" alt="rapid">

                        <p class="body-text-2">There is currently no established pathway for recovery</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="why-occams-inner-box">
                        <img src="./assets/images/tarrif-refund/important-cons-log-1.svg" alt="preserving">

                        <p class="body-text-2">Not every importer or every entry will qualify</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="why-occams-inner-box">
                        <img src="./assets/images/tarrif-refund/important-cons-log-3.svg" alt="covering-past">
                        <p class="body-text-2">The appropriate procedural path may vary depending on the facts and the status of each entry</p>
                    </div>
                </div>
            </div>

        </div>

    </section>

    <div class="spacing"></div>

    {{-- Disclaimer section --}}

    <section class="section" id="disclaimer">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="disclaimer-section">
                        <div class="disclaimer-content">
                            <h2 class="heading-3">Disclaimer</h2>
                            <p class="body-text-2">Occams Advisory is not a law firm or licensed customs broker</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="spacing"></div>

    <section>
        <div class="container" id="talk_to_us">
            <div class="row">
                <div class="col-md-12 book-a-free text-center home-globally mb-4">
                    <h1 class="heading-3" data-aos="zoom-in-up" data-aos-duration="1000"><span class="new-color">Book A
                            Free
                            Consultation</span>
                    </h1>
                    <p class="caption-2 para_cal consult-copy" style="margin-bottom:10px; padding: 0px;" data-aos="zoom-in-up"
                        data-aos-duration="1000" data-aos-delay="250">Book a
                        no-obligation 15-minute
                        consult and join thousands of other business that we are helping qualify for the program.</p>
                </div>

                <div class="spacing-only-mobile"></div>

                <iframe src="https://calendly.com/d/cx94-tzw-gn2/ieepa-refund-eligibility-consultation" width="320px"
                    height="720px" frameborder="0" style=" border-radius: 22px;"></iframe>
            </div>
        </div>
    </section>

    <div class="spacing"></div>

    <section>
        <div class="container">
            <div class="row">
                <div class="col-md-12 faq_align">
                    <h1 class="heading-3 text-center">
                        <span class="new-color">
                            FAQ’s
                        </span>
                    </h1>

                    <div class="accordian pt-3">

                        <div class="card_1">
                            <div class="card-header">
                                <h3 class="subheadline_medium">
                                    What did the Supreme Court actually rule regarding my tariffs?
                                </h3>
                                <span class="fa fa-minus"></span>
                            </div>
                            <div class="card-body">
                                <p class="body-text-2">
                                    On February 20, 2026, in Learning Resources, Inc. v. Trump, the Supreme Court ruled 6–3
                                    that the President does not have the authority under the International Emergency
                                    Economic Powers Act (IEEPA) to impose tariffs. This effectively invalidated the
                                    "Reciprocal" and "Fentanyl/Trafficking" tariffs collected since February 2025.
                                </p>
                            </div>
                        </div>

                        <div class="card_1">
                            <div class="card-header">
                                <h3 class="subheadline_medium">
                                    Is my business eligible for a refund?
                                </h3>
                                <span class="fa fa-plus"></span>
                            </div>
                            <div class="card-body">
                                <p class="body-text-2">
                                    If you are the Importer of Record (the party that directly paid the duties to U.S.
                                    Customs) for goods subject to IEEPA-based tariffs, you are generally eligible. This
                                    typically includes imports from Canada, Mexico, and China that were hit with the 10–25%
                                    "fentanyl" duties, or global imports under the "reciprocal" regime.
                                </p>
                            </div>
                        </div>

                        <div class="card_1">
                            <div class="card-header">
                                <h3 class="subheadline_medium">
                                    How much money can I realistically recover?
                                </h3>
                                <span class="fa fa-plus"></span>
                            </div>
                            <div class="card-body">
                                <p class="body-text-2">
                                    The total pool for recovery is estimated at over $175 billion. Your specific recovery
                                    depends on your total IEEPA duty payments since February 2025. Occams Advisory provides
                                    a rapid audit of your ACE data to identify every eligible dollar to help cover your past
                                    operational losses.
                                </p>
                            </div>
                        </div>

                        <div class="card_1">
                            <div class="card-header">
                                <h3 class="subheadline_medium">
                                    What is the deadline to take action?
                                </h3>
                                <span class="fa fa-plus"></span>
                            </div>
                            <div class="card-body">
                                <p class="body-text-2">
                                    The deadline is critical and non-negotiable. For entries that have already "liquidated"
                                    (finalized by Customs), you must file a formal protest within 180 days of that
                                    liquidation date. Missing this window by even one day can permanently bar your claim,
                                    even with a favorable court ruling.
                                </p>
                            </div>
                        </div>

                        <div class="card_1">
                            <div class="card-header">
                                <h3 class="subheadline_medium">
                                    Customs hasn't reached out to me—is the refund automatic?
                                </h3>
                                <span class="fa fa-plus"></span>
                            </div>
                            <div class="card-body">
                                <p class="body-text-2">
                                    No. The Supreme Court did not create an automatic mechanism for repayment. The
                                    administration has indicated it may resist widespread refunds, meaning importers must
                                    affirmatively assert their rights through Post-Summary Corrections (PSCs) for pending
                                    entries or formal protests for closed ones.
                                </p>
                            </div>
                        </div>

                        <div class="card_1">
                            <div class="card-header">
                                <h3 class="subheadline_medium">
                                    Will this trigger a broader audit of my business?
                                </h3>
                                <span class="fa fa-plus"></span>
                            </div>
                            <div class="card-body">
                                <p class="body-text-2">
                                    While any interaction with U.S. Customs requires precision, our "Occams Way" focuses on
                                    creating "Audit-Ready" workpapers. We reconcile your filings to ensure your refund
                                    request is technically perfect, minimizing the risk of secondary scrutiny while we fight
                                    for your capital restoration.
                                </p>
                            </div>
                        </div>

                        <div class="card_1">
                            <div class="card-header">
                                <h3 class="subheadline_medium">
                                    Does this affect Section 301 or Section 232 tariffs?
                                </h3>
                                <span class="fa fa-plus"></span>
                            </div>
                            <div class="card-body">
                                <p class="body-text-2">
                                    No. The ruling applies only to tariffs imposed under IEEPA authority. Tariffs on Chinese
                                    goods under Section 301 and steel/aluminum duties under Section 232 remain in effect for
                                    now.
                                </p>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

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
                `https://www.linkedin.com/shareArticle?mini=true&url=${currentUrl}&timeline-title=Check+this+out!&summary=Found+this+amazing+page!`;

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

    <script type="text/javascript">
        function ieepaForm(form) {
            const businessLegalName = form.querySelector('[name="business_legal_name"]');
            const fullName = form.querySelector('[name="full_name"]');
            const email = form.querySelector('[name="email"]');
            const phoneNumber = form.querySelector('[name="phone_number"]');
            const companyWebsite = form.querySelector('[name="company_website"]');
            const bestTimeToReach = form.querySelector('[name="best_time_to_reach"]');

            if (!businessLegalName || !fullName || !email || !phoneNumber || !companyWebsite || !bestTimeToReach ||
                !businessLegalName.value.trim() ||
                !fullName.value.trim() ||
                !email.value.trim() ||
                !phoneNumber.value.trim() ||
                !companyWebsite.value.trim() ||
                !bestTimeToReach.value.trim()) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Required Fields Missing',
                    text: 'Please complete all required fields before submitting.',
                    confirmButtonText: 'Close'
                });
                return;
            }

            const requiredSelects = form.querySelectorAll('select[required]');
            requiredSelects.forEach((select) => {
                const isInvalid = !select.value || select.value === 'default';
                select.setCustomValidity(isInvalid ? 'Please select an option.' : '');
            });

            if (!form.checkValidity()) {
                form.reportValidity();
                Swal.fire({
                    icon: 'warning',
                    title: 'Required Fields Missing',
                    text: 'Please fill all required fields before submitting.',
                    confirmButtonText: 'Close'
                });
                return;
            }

            $.ajax({
                url: '{{ url('tarrif-refund') }}',
                type: 'post',
                data: $(form).serialize(),
                success: function(data) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: data.message || 'Email sent successfully!',
                        confirmButtonText: 'Close'
                    }).then(() => {
                        form.reset();
                        if (data.redirect_url) {
                            window.location.href = data.redirect_url;
                        }
                    });
                },
                error: function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: xhr.responseJSON?.message ||
                            'Something went wrong, please try again later.',
                        confirmButtonText: 'Close'
                    });
                }
            });
        }
    </script>

    <script src="{{ asset('assets/js/tarrif-refund-card-index.js') }}"></script>
<script src="{{ asset('assets/js/tarrif-refund-card.js') }}"></script>
@endpush
