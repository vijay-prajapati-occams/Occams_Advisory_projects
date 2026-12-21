@extends('layouts.new-layout')

@section('title', '')

@section('meta_description', '')

@section('meta_keywords', '')

@push('top_css')
    <style>
        body {

            background: #f8f6f3;
        }

        .container {
            margin-bottom: 30px;
        }

        /* GRID FIX */
        .row {
            display: flex;
            flex-wrap: wrap;
        }



        /* CARD DESIGN */
        .card {
            background: #ffffff;
            box-shadow: 0 8px 20px rgba(0, 0, 0, .05);
            padding: 22px;
            border-radius: 14px;
            transition: .3s ease;
            width: 100%;
            display: flex;
            flex-direction: column;
            margin-bottom: 20px;
        }

        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, .1);
        }

        /* TITLE */
        .card h3 {
            font-size: 17px;
            margin-bottom: 12px;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
            color: #111;
        }

        /* LINKS */
        .card a {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 6px;
            border-radius: 8px;
            color: #333 !important;
            font-size: 16px !important;
            text-decoration: none;
            transition: .2s;
        }


        /* ARROW ICON EFFECT */
        .card a:before {
            content: "→";
            color: #f36c21;
            font-weight: bold;
            transition: .2s;
        }

        .card a:hover {
            background: #fff3ec;
            color: #f36c21;
        }

        .card a:hover:before {
            transform: translateX(3px);
        }

        /* TAG */
        .tag {
            background: #ffe7d9;
            color: #f36c21;
            padding: 2px 8px;
            border-radius: 6px;
            font-size: 12px;
            margin-left: 6px;
        }


        h1 {
            margin-bottom: 20px;
        }

        /* MOBILE */
        @media(max-width:768px) {
            .card {
                margin-bottom: 15px;
            }
        }
    </style>
@endpush

@section('content')
    <div class="spacing"></div>
    <div class="container">

        <div class="row">
            <div class="col-lg-12">
                <div>
                    <h1>Occams Advisory – Sitemap</h1>
                </div>
            </div>
            <div class="col-lf-12">
                <div class="card" id="card">
                    <h3>Primary Pages</h3>
                    <a href="/">Home</a>
                    <a href="{{ url('about') }}">About</a>
                    <a href="{{ url('our-team') }}">Team</a>
                    <a href="https://digital.occamsadvisory.com/">Digital</a>
                    <a href="{{ url('contact') }}">Contact</a>
                    <a href="{{ url('our-services') }}">Services </a>
                </div>
            </div>

        </div>

        <div class="row">
            <div class="col-lg-6" style="display: flex; flex-wrap: wrap;">
                <!-- BSGI -->
                <div class="card">
                    <h3>BSGI – Business Services & Growth Incubation</h3>

                    <a href="{{ url('business-services-growth-incubation') }}">Business Services & Growth Incubation </a>

                    <a href="{{ url('employer-of-record') }}">Employer of Record (EOR)</a>
                    <a href="https://digital.occamsadvisory.com/">Digital</a>
                    <a href="{{ url('structuring-incorporation-accounting-advisory') }}">
                        Structuring Incorporation Accounting Advisory </a>


                    <a href="{{ url('process-efficiency-compliance-tax-planning-filing') }}">
                        Process Efficiency Compliance Tax Planning Filing </a>


                    <a href="{{ url('information-technology-services') }}">Information Technology Services</a>

                </div>
            </div>
            <div class="col-lg-6" style="display: flex; flex-wrap: wrap;">

                <!-- FTPS -->
                <div class="card">
                    <h3>FTPS – Financial Technology & Payment</h3>

                    <a href="{{ url('financial-technology-payment-solutions') }}">Financial Technology & Payment Solutions </a>

                    <a href="/merchant-accounts-across-the-globe">
                        Merchant Accounts Across The Globe</a>

                    <a href="/tailored-payment-solutions-verification-services">
                        Tailored Payment Solutions Verification</a>

                    <a href="/customized-payment-risk-management-analytics">
                        Customized Payment Risk Management</a>

                    <a href="/proprietary-fintech-platform">
                        Proprietary Fintech Platform</a>
                </div>
            </div>
            <div class="col-lg-6" style="display: flex; flex-wrap: wrap;">
                <!-- CMIB -->
                <div class="card">
                    <h3>CMIB – Capital Market & Investment Banking</h3>

                    <a href="{{ url('capital-markets-investment-banking') }}">Capital Market & Investment Banking </a>

                    <a href="{{ url('capital-raising-to-promote-growth') }}">
                        Capital Raising to Promote Growth</a>

                    <a href="{{ url('financial-advisory-and-transaction-integration') }}">
                        Financial Advisory & Integration</a>

                    <a href="{{ url('sell-side-ma') }}">Sell Side M&A</a>

                    <a href="{{ url('buy-side-ma') }}">Buy Side M&A</a>

                    <a href="{{ url('decision-science-risk-assurance') }}">
                        Decision Science & Risk Assurance</a>
                </div>
            </div>
            <div class="col-lg-6" style="display: flex; flex-wrap: wrap;">
                <!-- TAX CREDITS -->
                <div class="card">
                    <h3>TC – Tax Advisory & Credits</h3>
                    <a href="{{ url('tax-credits') }}">Tax Advisory & Credits </a>
                    <a href="{{ url('employee-retention-tax-credits') }}">
                        Employee Retention Credit</a>
                    <a href="{{ url('research-and-development') }}">Research & Development Tax Credit</a>
                    <a href="{{ url('tariff-refunds-program') }}">Tariff Refunds Program </a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-6" style="display: flex; flex-wrap: wrap;">
                <div class="card">
                    <h3>Resources</h3>
                    <a href="https://occamsadvisory.com/blog/">Blogs</a>
                    <a href="{{ url('awards') }}">Recognitions</a>
                    <a href="{{ url('podcasts') }}">Podcast & Webinar</a>
                    <a href="https://www.occamsadvisory.com/blog/media-mentions">Media Mentions</a>
                    <a href="{{ url('events') }}">Events</a>
                    <a href="{{ url('insights') }}">Micro Insights</a>
                    <a href="{{ url('testimonials') }}">Video Testimonials</a>
                    <a href="https://www.occamsadvisory.com/blog/press-release">Press Releases</a>
                    <a href="{{ url('career') }}">Career</a>
                </div>
            </div>
            <div class="col-lg-6" style="display: flex; flex-wrap: wrap;">
                <div class="card">
                    <h3>Login</h3>
                    <a href="{{ url('login') }}">User Login</a>
                    <a
                        href="https://businessappdigital.occamsadvisory.com/login/?nextUrl=https%3A%2F%2Fbusinessappdigital.occamsadvisory.com%2Fsession-transfer%2F%3FserviceContext%3DeyJfdHlwZSI6InBhcnRuZXIiLCJwYXJ0bmVyX2lkIjoiRkJLTCJ9%26serviceProviderId%3DVBC&hide_google_login=False&serviceContext=eyJfdHlwZSI6InBhcnRuZXIiLCJwYXJ0bmVyX2lkIjoiRkJLTCJ9&serviceProviderId=VBC">
                        Occams Digital Login</a>
                    <a href="https://portal.occamsadvisory.com/portal/wp-login.php">Affliate Login</a>
                </div>
            </div>

            <div class="col-lg-6" style="display: flex; flex-wrap: wrap;">
                <div class="card">
                    <h3>Other CTAs</h3>
                    <a href="{{ url('schedule-a-free-consultation') }}">
                        Schedule a Free Consultation</a>
                    <a href="{{ url('faq') }}">
                        FAQ's </a>
                </div>
            </div>
        </div>

    </div>



    <div class="spacing"></div>
@stop

@push('bottom_script')
@endpush
