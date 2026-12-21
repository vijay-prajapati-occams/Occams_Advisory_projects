@extends('layouts.new-layout')

@section('title', 'Generative-AI, Research, Infrastructure & Digitization')

@section('meta_description', '')

@section('meta_keywords', '')

@push('top_css')
    <style>
        .horizontal-line-blue:after {
            background-color: #0087BD;
            content: "";
            display: inline-block;
            height: 2.5px;
            position: relative;
            vertical-align: middle;
            width: 5%;
            margin: 6px;
        }

        .horizontal-line-orange:after {
            background-color: #FF6A00;
            content: "";
            display: inline-block;
            height: 2.5px;
            position: relative;
            vertical-align: middle;
            width: 5%;
            margin: 6px 6px 9px 6px;
        }

        .teams-details-banner {
            /* background: linear-gradient(125deg, #1758A8, #0087BD); */
            background: white;
        }

        .teams-details-banner-img img {
            width: 352px;
            float: right;
            border-radius: 38px;

        }

        .teams-details-banner-img {
            width: auto;
            margin: 30px 0px;
            padding: 0px 14px 0px 0px;
        }

        .teams-dtal-head {
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .teams-dtal-head h1 {
            color: #000000;
            font-size: 40px;
            line-height: 58px;
            font-weight: 700;
            margin-bottom: 1px;
        }

        .teams-dtal-head h2 {
            color: #000000;
            font-size: 21px;
            line-height: 27px;
            font-weight: 100;
        }

        .biography-details p {
            font-size: 20px;
            line-height: 30px;
            font-weight: 500;

        }

        .peer-member h1 {
            font-size: 36px;
            line-height: 44px;
            color: #0087BD;
            font-weight: 600;
            text-align: center;
        }



        .new-teams-box {
            /* background: yellow; */
            margin-top: 30px !important;
            margin-top: 30px !important;
            /* width: 342px; */
            position: relative;

        }

        .new-teams-box img {
            width: 100%;
            border-radius: 20px !important;
            box-shadow: 0px 3px 6px #00000029;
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
            /* justify-content: center; */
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

        .banner-title-box p {
            color: #fff;
        }

        .toad-banner {
            background: url('https://occamsadvisory.com/blog/wp-content/uploads/2024/08/Technology-Operations-Automation-and-Digitization-TOAD.webp');
            background-position: center;
            background-size: cover;
        }

        .toad-banner-mobile {
            background: url('https://occamsadvisory.com/blog/wp-content/uploads/2024/07/Mask-Group-13-1.webp');
            background-position: center;
            background-size: cover;
        }

        @media only screen and (max-width:600px) {
            .slat-head {
                padding: 300px 40px 51px 40px !important;
            }
        }

        .teams-banner-size {
            padding: 12.37rem 0rem 7.5rem 0rem;
        }
    </style>
@endpush

@section('content')

    <x-capabilities.banner-updated
        class="who-we-serve-banner"
        eyebrow="OUR TEAM"
        subheadline="Generative-AI, Research, Infrastructure & Digitization"
        headline="GRID"
        description=""
        backgroundImage="{{ asset('assets/images/2026/capabilities-banner.webp') }}"
    />


    <div class="spacing"></div>

    <section
        class="section"
        id="profiles"
    >

        <div class="container">
            <div class="row teams-row">
                <x-web.author-list :authors="$authors" />
            </div>
        </div>

    </section>

    <div class="spacing"></div>

    {{-- explore teams section  --}}



    <section
        class="section"
        id="explore-teams"
    >
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="explore-teams-head text-center mb-5">
                        <h1>
                            <span class="new-color heading-3">Explore Team</span>
                        </h1>
                    </div>
                </div>
            </div>
        </div>

        <div class="container">
            <div
                class="row"
                style="row-gap:30px;"
            >
                <div class="col-md-6 col-lg-4 col-xs-12 col-sm-12">
                    <div class="leader-catg-card">
                        <a
                            href="{{ url('/our-team/slat') }}"
                            target="_blank"
                        >
                            <h1 class="subheadline_medium">Strategic Leadership &
                                Articulate Thinking (SLAT)</h1>
                            <p class="body-text-1">This is the top-level leadership
                                group responsible for setting the
                                strategic
                                direction of the
                                organization. They articulate the vision and mission
                                of the organization and ensure that all
                                groups
                                align with this strategic direction in belief and
                                execution.</p>

                        </a>
                        <div>
                            <a
                                href="{{ url('/our-team/slat') }}"
                                target="_blank"
                                class="orange_button"
                            ><span class="btn-text-orange cta-font">View Members<i
                                        class="fas fa-arrow-right"
                                    ></i></a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 col-xs-12 col-sm-12">
                    <div class="leader-catg-card">
                        <a
                            href="{{ url('/our-team/labs') }}"
                            target="_blank"
                        >
                            <h1 class="subheadline_medium">Leadership Advisory Board
                                for Scalability <br> (LABS)</h1>
                            <p class="body-text-1">LABS advises the SLAT on highest
                                organizational priorities and
                                continuously
                                changing regulatory,
                                technological, and economic landscape. They provide
                                insights and recommendations on how to
                                scale
                                the
                                organization effectively and efIiciently.</p>
                        </a>
                        <div>
                            <a
                                href="{{ url('/our-team/labs') }}"
                                target="_blank"
                                class="orange_button"
                            ><span class="btn-text-orange cta-font">View Members<i
                                        class="fas fa-arrow-right"
                                    ></i></a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 col-xs-12 col-sm-12">
                    <div class="leader-catg-card">
                        <a
                            href="{{ url('/our-team/mets') }}"
                            target="_blank"
                        >
                            <h1 class="subheadline_medium">Management, Execution,
                                and Tactical Scalability (METS)</h1>
                            <p class="body-text-1">This group is responsible for the
                                dayto-day management of the
                                organization.
                                They execute the
                                strategies
                                set by the SLAT and advised by the LABS. They also
                                handle tactical scalability, ensuring
                                that
                                the
                                organization can adapt and scale in response to
                                changes in the business environment.</p>
                        </a>
                        <div>
                            <a
                                href="{{ url('/our-team/mets') }}"
                                target="_blank"
                                class="orange_button"
                            ><span class="btn-text-orange cta-font">View Members<i
                                        class="fas fa-arrow-right"
                                    ></i></a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 col-xs-12 col-sm-12 ">
                    <div class="leader-catg-card">
                        <a
                            href="{{ url('/our-team/step') }}"
                            target="_blank"
                        >
                            <h1 class="subheadline_medium">Scalability, Technology,
                                Efficiency & Productivity (STEP)</h1>
                            <p class="body-text-1">This group focuses on the
                                technological aspects of scalability agenda.
                                They
                                work on improving ef
                                eficiency and productivity leveraging most effective
                                and advanced technological adoption
                                across
                                aspects of the organization.</p>
                        </a>
                        <div>
                            <a
                                href="{{ url('/our-team/step') }}"
                                target="_blank"
                                class="orange_button"
                            ><span class="btn-text-orange cta-font">View Members<i
                                        class="fas fa-arrow-right"
                                    ></i></a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 col-xs-12 col-sm-12">
                    <div class="leader-catg-card">
                        <a
                            href="{{ url('/our-team/core') }}"
                            target="_blank"
                        >
                            <h1 class="subheadline_medium">Client Origination &
                                Relationship Enhancement (CORE)</h1>
                            <p class="body-text-1">CORE is responsible for client
                                acquisition and relationship management.
                                They
                                work on originating
                                new
                                client relationships and enhancing existing ones.
                                This includes establishing and following
                                methodology
                                to capture, measure and enhance client experience
                                journey.</p>
                        </a>
                        <div>
                            <a
                                href="{{ url('/our-team/core') }}"
                                target="_blank"
                                class="orange_button"
                            ><span class="btn-text-orange cta-font">View Members<i
                                        class="fas fa-arrow-right"
                                    ></i></a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 col-xs-12 col-sm-12">
                    <div class="leader-catg-card">
                        <a
                            href="{{ url('/our-team/care') }}"
                            target="_blank"
                        >
                            <h1 class="subheadline_medium">Channel Affiliate
                                Recruiting & Engagement (CARE)</h1>
                            <p class="body-text-1">This group focuses on the
                                technological aspects of scalability agenda.
                                They
                                work on improving
                                efficiency
                                and productivity leveraging most effective and
                                advanced technological adoption across
                                aspects of
                                the
                                organization.</p>
                        </a>
                        <div>
                            <a
                                href="{{ url('/our-team/care') }}"
                                target="_blank"
                                class="orange_button"
                            ><span class="btn-text-orange cta-font">View Members<i
                                        class="fas fa-arrow-right"
                                    ></i></a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 col-xs-12 col-sm-12">
                    <div class="leader-catg-card">
                        <a
                            href="{{ url('/our-team/bmap') }}"
                            target="_blank"
                        >
                            <h1 class="subheadline_medium">Branding, Marketing
                                Acumen and Performance (BMAP)</h1>
                            <p class="body-text-1">BMAP at Occams is dedicated to
                                driving brand equity and marketing
                                excellence.
                                Our integrated approach combines immersive design,
                                strategic media utilization, and targeted
                                distribution networks with insightful market
                                analysis to enhance brand performance and
                                business
                                growth.</p>
                        </a>
                        <div>
                            <a
                                href="{{ url('/our-team/bmap') }}"
                                target="_blank"
                                class="orange_button"
                            ><span class="btn-text-orange cta-font">View Members<i
                                        class="fas fa-arrow-right"
                                    ></i></a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 col-xs-12 col-sm-12">
                    <div class="leader-catg-card">
                        <a
                            href="{{ url('/our-team/grid') }}"
                            target="_blank"
                        >
                            <h1 class="subheadline_medium">Technology, Operations,
                                Automation and Digitization (TOAD)</h1>
                            <p class="body-text-1">Occams Advisory's TOAD team
                                enhances efficiency through advanced tech
                                integration, optimizing operations, and driving
                                automation and digitization for business
                                growth.
                            </p>
                        </a>
                        <div>
                            <a
                                href="{{ url('/our-team/grid') }}"
                                target="_blank"
                                class="orange_button"
                            ><span class="btn-text-orange cta-font">View Members<i
                                        class="fas fa-arrow-right"
                                    ></i></a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 col-xs-12 col-sm-12">
                    <div class="leader-catg-card">
                        <a
                            href="{{ url('/our-team/farl') }}"
                            target="_blank"
                        >
                            <h1 class="subheadline_medium">Finance, Accounting,
                                Risk & Legal <br> (FARL)</h1>
                            <p class="body-text-1">The FARL division at Occam's
                                Advisory consists of dedicated
                                professionals in
                                finance, risk management, accounting, and legal,
                                ensuring operational excellence and propel
                                business success.</p>
                        </a>
                        <div>
                            <a
                                href="{{ url('/our-team/farl') }}"
                                target="_blank"
                                class="orange_button"
                            ><span class="btn-text-orange cta-font">View Members<i
                                        class="fas fa-arrow-right"
                                    ></i></a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <div class="spacing"></div>
    <x-home.cta-help-box />
    <div class="spacing"></div>
    <x-web.teams-popup />


@stop

@push('bottom_script')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const currentUrl = encodeURIComponent(window.location
                .href); // Get and encode the current URL
            const facebookShareUrl =
                `https://www.facebook.com/sharer/sharer.php?u=${currentUrl}`;
            const twitterShareUrl =
                `https://twitter.com/intent/tweet?url=${currentUrl}&text=Check+out+this+page!`;
            const linkedinShareUrl =
                `https://www.linkedin.com/shareArticle?mini=true&url=${currentUrl}&title=Check+this+out!&summary=Found+this+amazing+page!`;

            document.querySelector('.facebook').href = facebookShareUrl;
            document.querySelector('.twitter').href = twitterShareUrl;
            document.querySelector('.linkedin').href = linkedinShareUrl;
        });
    </script>
@endpush
