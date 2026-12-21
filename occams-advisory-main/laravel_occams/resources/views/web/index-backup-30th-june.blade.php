@extends('layouts.new-layout')

@section('title', 'Occams Advisory | Global Financing Advisory & Professional Services')

@section('meta_description',
    'Occams Advisory is a global financing advisory and professional services firm that helps
    businesses of all sizes achieve their financial and operational goals. We offer a range of services, including financial
    advisory, restructuring, tax planning, tax credits, and due diligence.')

@section('meta_keywords',
    'Occams Advisory, financial advisory, restructuring, tax planning, tax credits, due diligence,
    business advisory, Sarasota, Florida')

    @push('top_css')
<style>
            .as-seen-title span {
                background: linear-gradient(90deg, #F36B21 0%, #1758A8 100%);
                background-clip: text;
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                font-size: 2.25rem;
                font-weight: 700;
            }

            .service-slider-box ul li {
                list-style: none;
            }



            .bsgi-slide {
                border-radius: 2.5rem;
                background: #E7E7E7;
                display: flex !important;
                justify-content: space-evenly !important;
                align-items: center !important;
                transition: all 3s ease-in-out;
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

            .service-slider .slick-dots {
                transform: rotate(90deg);
                position: relative;
                left: -591px;
                bottom: 290px;
            }


            .service-slider {
                width: 100%;
                height: 100%;
                transition: all .03s ease-in-out;
            }

            .panels {
                position: absolute;
                overflow: hidden;
                height: 100%;
                width: 100%;
                top: 0;
                left: 0;
                opacity: 0;
                visibility: hidden;
                /* background-color: green; */
            }

            .panel {
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                /* background-color: red; */
                transform: translateX(-120%);
            }

            .slider-container {
                padding-top: 300px;
                padding-bottom: 350px;
            }

            .home_slick-carousel .slick-dots {
                bottom: -72px;
                left: 50%;
                transform: translateX(-50%);
                color: #fff !important;
                width: max-content;
            }

            .home_slick-carousel {
                position: relative !important;
                max-width: 1100px;
                margin: 0 auto;
                text-align: center;
            }

            .service-box-space {
                display: flex;
                justify-content: center;
                /* gap: 15px; */

            }

            .spacing-custom {
                padding: 50px 0px;
            }

            #background-video {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                object-fit: cover;
                z-index: -1;
            }

            .home-banner {
                position: relative;
                overflow: hidden;
                height: 100vh;
            }

            .home-banner .container {
                width: 100%;
                z-index: 1;
            }

            .home-banner .row,
            .home-banner .home-testi-box,
            .home-banner .testimonial_box,
            .home-banner .slick-list,
            .home-banner .slick-track,
            .home-banner .slick-slide>div {
                width: 100%;
            }

            .home-banner .testimonial_box blockquote {
                max-width: 1080px;
                margin: 0 auto;
                text-align: center;
            }

            .home-banner .testimonial_box h5,
            .home-banner .testimonial_box h1,
            .home-banner .testimonial_box p {
                margin-left: auto;
                margin-right: auto;
            }

            .home-banner .testimonial_box .body-text-2 {
                max-width: 900px;
            }

            .home-banner .testimonial_box .orange_button {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                margin: 18px auto 0;
            }

            .slick-slider .slick-dots li {
                position: relative;
                top: 20px;
            }

            @media (max-width: 991.98px) {
                .home-banner.home-banner-mobile-view {
                    justify-content: center;
                    text-align: center;
                }

                .home-banner.home-banner-mobile-view .container {
                    padding-left: 24px;
                    padding-right: 24px;
                }

                .home-banner.home-banner-mobile-view .home_slick-carousel {
                    max-width: 100%;
                }

                .home-banner.home-banner-mobile-view .testimonial_box blockquote {
                    max-width: 100%;
                }

                .home-banner.home-banner-mobile-view .body-text-2 {
                    max-width: 100%;
                }

                .home-banner.home-banner-mobile-view .orange_button {
                    margin-left: auto;
                    margin-right: auto;
                }

                .home-banner.home-banner-mobile-view .slick-dots {
                    bottom: -56px;
                }
            }
        </style>

        <style>
            .champ-box-container {
                position: relative;
                height: 350px;
                width: 100%;
                overflow: hidden;
            }

            .champ-box-container button {
                border: none;
                transition: all .3s ease-in-out;
                border: 1px solid #ff6a00;
            }

            .champ-box-main,
            .champ-box-first,
            .champ-box-second,
            .champ-box-third,
            .first-result,
            .second-result,
            .third-result,
            .fourth-result {
                position: absolute;
                top: 0px;
                width: 100%;
                padding: 50px 20px 40px 20px;
                border-radius: 2.5rem;
                opacity: 0;
                transform: translateX(100%);
                transition: transform 0.5s ease, opacity 0.5s ease;
            }

            .champ-box-main {
                background: url("https://occamsadvisory.com/assets/images/thee-box-second.webp");
                background-position: center;
                background-size: cover;
                padding: 70px 0px;
            }

            .champ-box-first {
                border: 1px solid #c9c9c9;
            }

            .champ-box-second {
                border: 1px solid #c9c9c9;
            }

            .champ-box-third {
                border: 1px solid #c9c9c9;
            }

            .first-result {
                border: 1px solid #c9c9c9;
                padding: 30px 50px 20px 50px;
            }

            .second-result {
                border: 1px solid #c9c9c9;
                padding: 30px 50px 20px 50px;
            }

            .third-result {
                border: 1px solid #c9c9c9;
                padding: 30px 50px 20px 50px;
            }

            .fourth-result {
                border: 1px solid #c9c9c9;
                padding: 30px 50px 20px 50px;
            }

            .champ-box-main.active,
            .champ-box-first.active,
            .champ-box-second.active,
            .champ-box-third.active,
            .first-result.active,
            .second-result.active,
            .third-result.active,
            .fourth-result.active {
                transform: translateX(0);
                opacity: 1;
            }

            .champ-box-main.previous,
            .champ-box-first.previous,
            .champ-box-second.previous,
            .champ-box-third.previous,
            .first-result.previous,
            .second-result.previous,
            .third-result.previous,
            .fourth-result.previous {
                transform: translateX(-100%);
                opacity: 0;
            }

            .resetBtn {
                background-color: #ff4c4c;
            }

            .resetBtn:hover {
                background-color: #ff1c1c;
            }

            .champ-box-main h1 {
                color: #FFF;
                text-align: center;
                text-shadow: 0px 0px 8px rgba(0, 0, 0, 0.25);
            }

            .champ-box-first h1 {
                color: #000;
                text-align: center;

            }

            .champ-box-second h1 {
                color: #000;
                text-align: center;

            }

            .champ-box-third h1 {
                color: #000;
                text-align: center;

            }

            .first-result h1 {
                color: #000;
                text-align: center;

            }

            .second-result h1 {
                color: #000;
                text-align: center;

            }

            .third-result h1 {
                color: #000;
                text-align: center;

            }

            .fourth-result h1 {
                color: #000;
                text-align: center;

            }

            .champ-box-fourth h1 {
                color: #000;
                text-align: center;

            }

            .champ-box-first h3 {
                color: #000;
                text-align: center;
                font-family: Inter;
                font-size: 1.375rem;
                font-style: normal;
                font-weight: 300;
                line-height: normal;
                padding: 15px 0px;
            }

            .champ-box-second h3 {
                color: #000;
                text-align: center;
                font-family: Inter;
                font-size: 1.375rem;
                font-style: normal;
                font-weight: 300;
                line-height: normal;
                padding: 15px 0px;
            }

            .champ-box-third h3 {
                color: #000;
                text-align: center;
                font-family: Inter;
                font-size: 1.375rem;
                font-style: normal;
                font-weight: 300;
                line-height: normal;
                padding: 15px 0px;
            }

            .champ-box-fourth h3 {
                color: #000;
                text-align: center;
                font-family: Inter;
                font-size: 1.375rem;
                font-style: normal;
                font-weight: 300;
                line-height: normal;
                padding: 15px 0px;
            }

            .champ-result-box {
                display: flex;
                justify-content: space-between;
                margin-top: 40px;
            }

            .champ-result-box>div {
                border-right: 1px solid grey;
                padding: 0px 20px 0px;
            }

            .champ-result-box>div:last-child {
                border: none !important;
            }

            .champ-result-box h3 {
                font-size: 16px;
                font-weight: 600;
            }

            .champ-result-box a {
                color: #000;
                transition: all .3s ease-in-out;
            }

            .champ-result-box a:hover {
                color: #ff6a00;
            }

            .champ-box-third h3 {
                color: #000;
                text-align: center;
                font-family: Inter;
                font-size: 1.375rem;
                font-style: normal;
                font-weight: 300;
                line-height: normal;
            }

            .champ-box-fourth h3 {
                color: #000;
                text-align: center;
                font-family: Inter;
                font-size: 1.375rem;
                font-style: normal;
                font-weight: 300;
                line-height: normal;
            }

            .champ-box-main h2 {
                color: #FFF;
                text-align: center;

            }

            .champ-cta-box {
                margin-top: 5px;
            }

            .champ-box-container p {
                margin: 20px 20px 0px 0px;
                padding: 0px;
                text-align: right;
            }

            .champ-cta-box button:hover {
                color: #000 !important;
                background: #fff !important;
                border: 1px solid #ff6a00;
            }

            .reset-box button {
                background: #fff;
                border: none;
                text-decoration: underline;
                text-align: right;
                float: right;
            }

            .reset-box button:hover {
                background: #fff;
                border: none;
            }

            /* nav bar css  */
            .navi li a {
                font-weight: 600 !important;
            }



            .awards-text-span span {
                font-family: inter-bold !important;
            }

            .award-card-sticker {
                border-radius: 20px !important;
            }

            .award-card-sticker h1 {
                padding-bottom: 10px !important;
            }

            .award-card-sticker h6 {
                /* font-size: 18px !important; */
                padding-bottom: 10px !important;
            }

            .award-card-sticker p {
                /* font-size: 16px !important; */
                color: #707070 !important;
            }


            .tip p {
                color: #2E2E2E !important;
            }

            .testi-card {
                border-radius: 20px !important;
            }

            .testi-card img {
                border-radius: 50%;
                height: 75px !important;
                width: 75px !important;
            }

            .testi-card p {

                color: #2E2E2E !important;

            }

            .card-text {
                color: #2E2E2E !important;

            }

            .testi-card {
                height: 410px !important;
            }

            .testi-card h1 {

                padding-top: 15px !important;
            }

            .test-row .slick-dots li {
                margin: 0px 3px !important;
            }

            .blog-cta-browser a {
                background: white !important;
                color: #000 !important;
                border: 2px solid #ff6a00 !important;
            }

            .champ-cta-box {
                display: flex;
                justify-content: center;
                gap: 30px;
            }

            .tp-widget-wrapper {
                height: 100%;
                margin: 0px !important;
                max-width: 750px;
                position: relative;
            }


            #snowfall {
                position: fixed;
                inset: 0;
                pointer-events: none;
                overflow: hidden;
                z-index: 9999;
            }

            .snowflake {
                position: absolute;
                top: -5vh;
                color: white;
                animation-name: snowfall;
                animation-timing-function: linear;
                user-select: none;
            }

            .dot {
                background: white;
                border-radius: 50%;
            }

            @keyframes snowfall {
                to {
                    transform: translateY(110vh);
                }
            }
        </style>
        </style>
    @endpush

@section('content')


    <div id="snowfall"></div>

    {{-- Home banner section  --}}

    {{-- home banner for desktop  --}}

    <section class="home-banner d-none d-md-flex d-lg-flex flex-column justify-content-center relative">
        <video autoplay muted loop playsinline id="background-video">
            <source src="https://mindclaire.com/assets/video/ray-banner.webm" type="video/webm">
            Your browser does not support the video tag.
        </video>
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-12 home-testi-box">
                    <div class="testimonial_box">
                        <div class="home_slick-carousel resp_bnr_txt">
                            <div>
                                <blockquote>
                                    <h5 class="subheadline_light" style="color: white;"><i
                                            class="fa-sharp fa-solid fa-signal"></i> Business
                                        Incubation</h5>
                                    <h1 class="heading-2">Join thousands of SMB's that have put their trust in Occams </h1>
                                    <p class="body-text-2">Our world class advisory services are here to help you
                                        conveniently set up and
                                        manage your business.</p>
                                    <a href="structuring-incorporation-accounting-advisory" target="_blank"
                                        class="orange_button  cta-font"><span class="btn-text-orange">Grow your Company with
                                            us<i class="fas fa-arrow-right"></i>
                                    </a>
                                </blockquote>
                            </div>

                            <div>
                                <blockquote>
                                    <h5 class="subheadline_light" style="color: white;">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="25.432" height="23.943"
                                            viewBox="0 0 25.432 23.943">
                                            <g id="Group_58206" data-name="Group 58206" transform="translate(0.5 -2.4)">
                                                <path id="Path_147895" data-name="Path 147895"
                                                    d="M53.844,9.224,52.283,9c-.2-.478-.252-.6-.453-1.058l.932-1.259a.845.845,0,0,0-.076-1.108L51.427,4.288a.843.843,0,0,0-1.108-.076l-1.259.932c-.478-.2-.6-.252-1.058-.453L47.775,3.13a.822.822,0,0,0-.831-.73H45.132a.822.822,0,0,0-.831.73l-.227,1.561c-.478.2-.6.252-1.058.453l-1.259-.932a.845.845,0,0,0-1.108.076L39.365,5.573a.843.843,0,0,0-.076,1.108l.529.705A8.688,8.688,0,0,1,42.84,9.652a3.438,3.438,0,0,1,6.622,1.309,3.455,3.455,0,0,1-3.45,3.45,3.2,3.2,0,0,1-1.108-.2,8.946,8.946,0,0,1,.076,1.158,8.717,8.717,0,0,1-.68,3.4.84.84,0,0,0,.831.705h1.813a.822.822,0,0,0,.831-.73L48,17.181c.478-.2.6-.252,1.058-.453l1.259.932a.845.845,0,0,0,1.108-.076L52.711,16.3a.843.843,0,0,0,.076-1.108l-.932-1.259c.2-.478.252-.6.428-1.058l1.561-.227a.842.842,0,0,0,.73-.831V10A.832.832,0,0,0,53.844,9.224Z"
                                                    transform="translate(-29.642 0)" fill="#fff" />
                                                <path id="Path_147896" data-name="Path 147896"
                                                    d="M12.392,36.9a6.955,6.955,0,0,0,1.259-4.029,7.039,7.039,0,1,0-3.022,5.817l4.18,4.633a1.591,1.591,0,0,0,2.317.05,1.612,1.612,0,0,0-.05-2.317ZM6.6,38.138a5.263,5.263,0,1,1,5.263-5.263A5.276,5.276,0,0,1,6.6,38.138Z"
                                                    transform="translate(0 -17.508)" fill="#fff" />
                                                <path id="Path_147897" data-name="Path 147897"
                                                    d="M25.006,38.9a.906.906,0,1,0,0,1.813,1.967,1.967,0,0,1,1.964,1.964.906.906,0,1,0,1.813,0A3.8,3.8,0,0,0,25.006,38.9Z"
                                                    transform="translate(-18.406 -27.309)" fill="#fff" />
                                            </g>
                                        </svg>
                                        Maximize Your Innovation with R&D Tax Credits
                                    </h5>
                                    <h1 class="heading-2">Unlock Tax Savings Across All Industries - From Software to
                                        Retail</h1>
                                    <p class="body-text-2">Benefit from claiming R&D tax credits to offset future income
                                        tax, with
                                        carryforwards up to 20 years.</p>

                                    <a href="{{ url('research-and-development') }}" target="_blank"
                                        class="orange_button cta-font"><span class="btn-text-orange">Claim Your R&D
                                            Credits
                                            Today<i class="fas fa-arrow-right"></i></a>
                                </blockquote>
                            </div>
                            <div>
                                <blockquote>
                                    <h5 class="subheadline_light" style="color: white;"><i class="fa-solid fa-infinity"></i>
                                        Ai Powered</h5>
                                    <h1 class="heading-2">Future - Predicted. Perfected. Presented</h1>
                                    <p class="body-text-2">Welcome to the future of your business. At Occams, we combine
                                        our insatiable
                                        curiosity with our unwavering inspiration to predict and produce your dream
                                        outcome
                                    </p>

                                    <a href="#talk_to_us" target="_blank" class="orange_button cta-font"><span
                                            class="btn-text-orange">Talk to Us!<i class="fas fa-arrow-right"></i></a>

                                </blockquote>
                            </div>
                            <div>
                                <blockquote>
                                    <h5 class="subheadline_light" style="color: white;"><img
                                            style="height: 23px; display: inline-block; margin-bottom:0px; margin-right: 0px;"
                                            src="https://occamsadvisory.com/blog/wp-content/uploads/2025/06/Group-1000002106.png"
                                            alt=""> Occams Digital</h5>
                                    <h1 class="heading-2">One Subscription. On-Demand. Unlimited Leverage</h1>
                                    <p class="body-text-2">From strategy to execution, Occams Digital delivers agile,
                                        end-to-end digital marketing solutions for businesses ready to scale.
                                    </p>

                                    <a href="https://digital.occamsadvisory.com/" target="_blank"
                                        class="orange_button cta-font"><span class="btn-text-orange">Know More<i
                                                class="fas fa-arrow-right"></i></a>

                                </blockquote>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="col-md-6"></div>
            </div>


        </div>

        <x-web.bitcoin-banner />
        <x-web.btc-banner-mobile />

    </section>


    {{-- home banner for mobile  --}}

    <section class="home-banner d-flex d-md-none d-lg-none align-items-center home-banner-mobile-view relative">
        <div class="container">
            <div class="row">
                <div class="col-md-6 home-testi-box">
                    <div class="testimonial_box">
                        <div class="home_slick-carousel resp_bnr_txt">

                            <div>
                                <blockquote>
                                    <h5 class="subheadline" style="color: white;"><i
                                            class="fa-sharp fa-solid fa-signal"></i> Business
                                        Incubation</h5>
                                    <h1 class="heading-2">Join thousands of SMB's that have put their trust in Occams </h1>
                                    <p class="body-text-2">Our world class advisory services are here to help you
                                        conveniently set up and
                                        manage your business.</p>
                                    <a href="structuring-incorporation-accounting-advisory" target="_blank"
                                        class="orange_button cta-font">
                                        <span class="btn-text-orange">Grow your Company
                                            with us<i class="fas fa-arrow-right"></i>
                                        </span>
                                    </a>
                                </blockquote>
                            </div>


                            <div>
                                <blockquote>
                                    <h5 class="subheadline" style="color: white;">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="25.432" height="23.943"
                                            viewBox="0 0 25.432 23.943">
                                            <g id="Group_58206" data-name="Group 58206" transform="translate(0.5 -2.4)">
                                                <path id="Path_147895" data-name="Path 147895"
                                                    d="M53.844,9.224,52.283,9c-.2-.478-.252-.6-.453-1.058l.932-1.259a.845.845,0,0,0-.076-1.108L51.427,4.288a.843.843,0,0,0-1.108-.076l-1.259.932c-.478-.2-.6-.252-1.058-.453L47.775,3.13a.822.822,0,0,0-.831-.73H45.132a.822.822,0,0,0-.831.73l-.227,1.561c-.478.2-.6.252-1.058.453l-1.259-.932a.845.845,0,0,0-1.108.076L39.365,5.573a.843.843,0,0,0-.076,1.108l.529.705A8.688,8.688,0,0,1,42.84,9.652a3.438,3.438,0,0,1,6.622,1.309,3.455,3.455,0,0,1-3.45,3.45,3.2,3.2,0,0,1-1.108-.2,8.946,8.946,0,0,1,.076,1.158,8.717,8.717,0,0,1-.68,3.4.84.84,0,0,0,.831.705h1.813a.822.822,0,0,0,.831-.73L48,17.181c.478-.2.6-.252,1.058-.453l1.259.932a.845.845,0,0,0,1.108-.076L52.711,16.3a.843.843,0,0,0,.076-1.108l-.932-1.259c.2-.478.252-.6.428-1.058l1.561-.227a.842.842,0,0,0,.73-.831V10A.832.832,0,0,0,53.844,9.224Z"
                                                    transform="translate(-29.642 0)" fill="#fff" />
                                                <path id="Path_147896" data-name="Path 147896"
                                                    d="M12.392,36.9a6.955,6.955,0,0,0,1.259-4.029,7.039,7.039,0,1,0-3.022,5.817l4.18,4.633a1.591,1.591,0,0,0,2.317.05,1.612,1.612,0,0,0-.05-2.317ZM6.6,38.138a5.263,5.263,0,1,1,5.263-5.263A5.276,5.276,0,0,1,6.6,38.138Z"
                                                    transform="translate(0 -17.508)" fill="#fff" />
                                                <path id="Path_147897" data-name="Path 147897"
                                                    d="M25.006,38.9a.906.906,0,1,0,0,1.813,1.967,1.967,0,0,1,1.964,1.964.906.906,0,1,0,1.813,0A3.8,3.8,0,0,0,25.006,38.9Z"
                                                    transform="translate(-18.406 -27.309)" fill="#fff" />
                                            </g>
                                        </svg>
                                        Maximize Your Innovation with R&D Tax Credits
                                    </h5>
                                    <h1 class="heading-2">Unlock Tax Savings Across All Industries - From Software to
                                        Retail</h1>
                                    <p class="body-text-2">Benefit from claiming R&D tax credits to offset future income
                                        tax, with
                                        carryforwards up to 20 years.</p>

                                    <a href="{{ url('research-and-development') }}" target="_blank"
                                        class="orange_button cta-font">
                                        <span class="btn-text-orange">Claim Your R&D
                                            Credits
                                            Today<i class="fas fa-arrow-right"></i>
                                        </span>
                                    </a>
                                </blockquote>
                            </div>
                            <div>
                                <blockquote>
                                    <h5 class="subheadline" style="color: white;"><i class="fa-solid fa-infinity"></i> Ai
                                        Powered</h5>
                                    <h1 class="heading-2">Future - Predicted. Perfected. Presented</h1>
                                    <p class="body-text-2">Welcome to the future of your business. At Occams, we combine
                                        our insatiable
                                        curiosity with our unwavering inspiration to predict and produce your dream
                                        outcome
                                    </p>

                                    <a href="#talk_to_us" target="_blank" class="orange_button cta-font">
                                        <span class="btn-text-orange">Talk to Us!<i class="fas fa-arrow-right"></i>
                                        </span>
                                    </a>

                                </blockquote>
                            </div>
                            <div>
                                <blockquote>
                                    <h5 class="subheadline" style="color: white;">
                                        <img style="height: 23px; display: inline-block; margin-bottom:0px; margin-right: 5px;"
                                            src="https://occamsadvisory.com/blog/wp-content/uploads/2025/06/Group-1000002106.png"
                                            alt=""> Occams Digital
                                    </h5>
                                    <h1 class="heading-2">One Subscription. On-Demand. Unlimited Leverage</h1>
                                    <p class="body-text-2">From strategy to execution, Occams Digital delivers agile,
                                        end-to-end digital marketing solutions for businesses ready to scale.</p>
                                    <a href="https://digital.occamsadvisory.com/" target="_blank"
                                        class="orange_button  cta-font">
                                        <span class="btn-text-orange">Know More<i class="fas fa-arrow-right"></i>
                                        </span></a>
                                </blockquote>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="col-md-6"></div>
            </div>
        </div>
        <x-web.btc-banner-mobile />
    </section>

    {{-- home banner section ends  --}}

    <div class="spacing"></div>

    <div class="container">
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="text-center the-occams-way">
                    <h1 data-aos="zoom-in-up" data-aos-duration="1000" class="aos-init">
                        <span class="new-color heading-3 " style="">As seen on </span>
                    </h1>
                    <p class="para_cal caption-2" data-aos="zoom-in-up" data-aos-duration="1000" data-aos-delay="250">
                        Recognized
                        by Leading Industry Publications</p>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="as-seen-box">
                    <div class="seen-slider">
                        <div class="seen-slide-track">


                            <div class="seen-slide">
                                <img class=""
                                    src="https://occamsadvisory.com/blog/wp-content/uploads/2024/12/hackernoon-logo-1.webp"
                                    alt="hackhernoon" />
                            </div>

                            <div class="seen-slide">
                                <img class=""
                                    src="https://occamsadvisory.com/blog/wp-content/uploads/2024/12/brand-acq-1.webp"
                                    alt="brand acq" />
                            </div>

                            <div class="seen-slide">
                                <img class=""
                                    src="https://occamsadvisory.com/blog/wp-content/uploads/2024/12/Inc._magazine_logo-1.webp"
                                    alt="magazine" />
                            </div>

                            <div class="seen-slide">
                                <img class=""
                                    src="https://occamsadvisory.com/blog/wp-content/uploads/2024/12/INC-Aus-1.webp"
                                    alt="inc aus" />
                            </div>

                            <div class="seen-slide">
                                <img class=""
                                    src="https://occamsadvisory.com/blog/wp-content/uploads/2024/12/Herald-Tribune-1.webp"
                                    alt="herald" />
                            </div>

                            <div class="seen-slide">
                                <img class=""
                                    src="https://occamsadvisory.com/blog/wp-content/uploads/2024/06/Mask-Group-25.webp"
                                    alt="1" />
                            </div>
                            <div class="seen-slide">
                                <img class=""
                                    src="https://occamsadvisory.com/blog/wp-content/uploads/2024/06/Mask-Group-24.webp"
                                    alt="2" />
                            </div>
                            <div class="seen-slide">
                                <img class=""
                                    src="https://occamsadvisory.com/blog/wp-content/uploads/2024/06/Mask-Group-23.webp"
                                    alt="3" />
                            </div>
                            <div class="seen-slide">
                                <img class=""
                                    src="https://occamsadvisory.com/blog/wp-content/uploads/2024/06/Mask-Group-22.webp"
                                    alt="4" />
                            </div>
                            <div class="seen-slide">
                                <img class=""
                                    src="https://occamsadvisory.com/blog/wp-content/uploads/2024/06/Mask-Group-21.webp"
                                    alt="5" />
                            </div>
                            <div class="seen-slide">
                                <img class=""
                                    src="https://occamsadvisory.com/blog/wp-content/uploads/2024/06/Mask-Group-20.webp"
                                    alt="6" />
                            </div>
                            <div class="seen-slide">
                                <img class=""
                                    src="https://occamsadvisory.com/blog/wp-content/uploads/2024/06/Mask-Group-19.webp"
                                    alt="7" />
                            </div>
                            <div class="seen-slide">
                                <img class=""
                                    src="https://occamsadvisory.com/blog/wp-content/uploads/2024/06/Mask-Group-18.webp"
                                    alt="8" />
                            </div>
                            <div class="seen-slide">
                                <img class=""
                                    src="https://occamsadvisory.com/blog/wp-content/uploads/2024/06/Mask-Group-17.webp"
                                    alt="9" />
                            </div>
                            <div class="seen-slide">
                                <img class=""
                                    src="https://occamsadvisory.com/blog/wp-content/uploads/2024/06/Mask-Group-16.webp"
                                    alt="10" />
                            </div>
                            <div class="seen-slide">
                                <img class=""
                                    src="https://occamsadvisory.com/blog/wp-content/uploads/2024/06/Mask-Group-15.webp"
                                    alt="11" />
                            </div>
                            <div class="seen-slide">
                                <img class=""
                                    src="https://occamsadvisory.com/blog/wp-content/uploads/2024/06/Mask-Group-14.webp"
                                    alt="12" />
                            </div>
                            <div class="seen-slide">
                                <img class=""
                                    src="https://occamsadvisory.com/blog/wp-content/uploads/2024/06/Mask-Group-13.webp"
                                    alt="13" />
                            </div>
                            <div class="seen-slide">
                                <img class=""
                                    src="https://occamsadvisory.com/blog/wp-content/uploads/2024/06/Mask-Group-12.webp"
                                    alt="14" />
                            </div>
                            <div class="seen-slide">
                                <img class=""
                                    src="https://occamsadvisory.com/blog/wp-content/uploads/2024/06/Mask-Group-11.webp"
                                    alt="15" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="spacing"></div>
    {{-- Awards section  --}}
    <x-web.sticker />
    <div class="spacing"></div>


    <div class="container mobile_display_none">
        <div class="row">
            <div class="digital-swip">
                <div class="col-md-12">
                    <div class="digital-image">
                        <a href="https://digital.occamsadvisory.com/" target="_blank">
                            <img src="https://occamsadvisory.com/blog/wp-content/uploads/2025/06/Occams-Digital-Creative_OA-3.webp"
                                alt="" style="width:100%; height:100%; border-radius: 20px;">
                        </a>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="digital-image">
                        <a href="https://digital.occamsadvisory.com/" target="_blank">
                            <img src="https://occamsadvisory.com/blog/wp-content/uploads/2025/06/Occams-Digital-Creative_OA-2.webp"
                                alt="" style="width:100%; height:100%; border-radius: 20px;">
                        </a>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="digital-image">
                        <a href="https://digital.occamsadvisory.com/" target="_blank">
                            <img src="https://occamsadvisory.com/blog/wp-content/uploads/2025/06/Occams-Digital-Creative_OA-1.webp"
                                alt="" style="width:100%; height:100%; border-radius: 20px;">
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container mobile_display_block">
        <div class="row">
            <div class="digital-swip">
                <div class="col-md-12">
                    <div class="digital-image">
                        <a href="https://digital.occamsadvisory.com/" target="_blank">
                            <img src="https://occamsadvisory.com/blog/wp-content/uploads/2025/06/1.webp" alt=""
                                style="width:100%; height:100%; border-radius: 20px;">
                        </a>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="digital-image">
                        <a href="https://digital.occamsadvisory.com/" target="_blank">
                            <img src="https://occamsadvisory.com/blog/wp-content/uploads/2025/06/2.webp" alt=""
                                style="width:100%; height:100%; border-radius: 20px;">
                        </a>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="digital-image">
                        <a href="https://digital.occamsadvisory.com/" target="_blank">
                            <img src="https://occamsadvisory.com/blog/wp-content/uploads/2025/06/3.webp" alt=""
                                style="width:100%; height:100%; border-radius: 20px;">
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="spacing-slider"></div>
    </div>



    <div class="spacing"></div>


    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="home-globally the-occams-way text-center the-occams-way-text">
                    <h1 data-aos="zoom-in-up" data-aos-duration="1000"><span class="new-color heading-3">The Occams
                            Way</span></h1>
                    <p class="caption-2" data-aos="zoom-in-up" data-aos-duration="1000" data-aos-delay="250">Through our
                        observations and learnings, we have
                        created a logical and sequential O.C.C.A.M.S set of
                        Values and Principles, across Emotional, Intellectual and Physical dimensions that human beings
                        operate
                        in.</p>
                </div>
                <div class="about_center_image col-md-12 text-center mb-5 mobile_display_none">
                    <img src="./assets/images/the-occams-way.webp" class="mx-auto image_responsive_custom"
                        alt="group 5768">
                </div>
                <div class="about_center_image col-md-12 text-center mb-5 mobile_display_block">
                    <img src="./assets/images/the-occams-way-mob.webp" class="mx-auto img-fluid" alt="group 5768">
                </div>
            </div>

        </div>
        <div class="row">
            <div class="col-md-12 text-center">
                <a href="about#our_philo" target="_blank" class="orange_button cta-font"><span
                        class="btn-text-orange">Learn our Philosophy<i class="fas fa-arrow-right"></i></a>

            </div>
        </div>
    </div>

    <div class="spacing"></div>


    {{-- bitcoin section starts here  --}}

    <x-web.bitcoin-update />

    <div class="spacing"></div>

    {{-- bitcoin section ends here  --}}


    <div class="container">
        <div class="row">
            <div class="col-md-12 the-occams-way text-center home-globally ">
                <h1 class="heading-3" data-aos="zoom-in-up" data-aos-duration="1000">
                    <span class="new-color heading-3">Globally Integrated Services</span>
                </h1>
                <p class="para_cal caption-2" data-aos="zoom-in-up" data-aos-duration="1000" data-aos-delay="250">
                    Seamlessly
                    Connecting Markets and Innovations Worldwide</p>
            </div>
        </div>
    </div>


    <x-web.service-slider-test />

    {{-- service slider mobile  --}}

    <div class="container d-block d-sm-block d-md-block d-lg-none">
        <div class="row">
            <div class="col-sm-12">
                <div class="mob-bsgi">
                    <div class="bsgi-slide">
                        <div class="bsgi-left">
                            <h1 class="larger-title">BSGI</h1>
                            <h2 class="heading-4">
                                <a href="{{ url('business-services-growth-incubation') }}" target="_blank">Business
                                    Services & Growth Incubation</a>
                            </h2>

                            <ul>
                                <li class="list-line body-text-3"><a
                                        href="{{ url('structuring-incorporation-accounting-advisory') }}"
                                        target="_blank">Structuring, Incorporation & Accounting Advisory</a>
                                </li>
                                <li class="list-line body-text-3">
                                    <a href="{{ url('process-efficiency-compliance-tax-planning-filing') }}"
                                        target="_blank">Process Efficiency, Compliance Tax Planning &amp; Filing</a>
                                </li>
                                <li class="list-line body-text-3"><a href="https://digital.occamsadvisory.com/"
                                        target="_blank">Digital</a>
                                </li>
                                <li class="list-line body-text-3 ">
                                    <a href="{{ url('employer-of-record') }}" target="_blank">Employer of Record ( EOR
                                        )</a>
                                </li>
                                <li class="list-line body-text-3"><a href="{{ url('information-technology-services') }}"
                                        target="_blank">Information Technology Services</a>
                                </li>
                            </ul>
                        </div>
                        <div class="bsggi-right d-none d-md-block">
                            <img src="https://occamsadvisory.com/wp-content/uploads/2023/09/bsgi-image.webp"
                                alt="bsgi">
                        </div>
                    </div>
                </div>

                <div class="ftps-slide">
                    <div class="bsgi-left">
                        <h1 class="larger-title">FTPS</h1>
                        <h2 class="heading-4"><a href="{{ url('financial-technology-payment-solutions') }}"
                                target="_blank">Financial
                                Technology & Payment Solutions</a></h2>

                        <ul>
                            <li class="list-line body-text-3"><a href="{{ url('merchant-accounts-across-the-globe') }}"
                                    target="_blank">Merchant Accounts Across the Globe</a>
                            </li>
                            <li class="list-line body-text-3"><a
                                    href="{{ url('tailored-payment-solutions-verification-services') }}"
                                    target="_blank">Tailored Payment Solutions & Verification Services</a>
                            </li>
                            <li class="list-line body-text-3"><a
                                    href="{{ url('customized-payment-risk-management-analytics') }}"
                                    target="_blank ">Customized Payment Risk Management & Analytics</a>
                            </li>
                            <li class="list-line body-text-3"><a href="{{ url('proprietary-fintech-platform') }}"
                                    target="_blank">Proprietary Fintech Platform</a>
                            </li>
                        </ul>
                    </div>
                    <div class="bsggi-right d-none d-md-block">
                        <img src="https://occamsadvisory.com/wp-content/uploads/2023/09/ftps-image.webp" alt="bsgi">
                    </div>
                </div>

                <div class="cmib-slide">

                    <div class="bsgi-left">
                        <h1 class="larger-title">CMIB</h1>
                        <h2 class="heading-4"><a href="{{ url('capital-markets-investment-banking') }}"
                                target="_blank">Capital Markets &
                                Investment Banking</a></h2>

                        <ul>
                            <li class="list-line body-text-3"><a href="{{ url('capital-raising-to-promote-growth') }}"
                                    target="_blank">Capital Raising to Promote Growth</a>
                            </li>
                            <li class="list-line body-text-3"><a
                                    href="{{ url('financial-advisory-and-transaction-integration') }}"
                                    target="_blank">Financial Advisory &amp; Transaction <br> Integration</a>
                            </li>
                            <li class="list-line body-text-3"><a href="{{ url('sell-side-ma') }}"
                                    target="_blank">Sell-side Mergers
                                    &amp; Acquisitions</a>
                            </li>
                            <li class="list-line body-text-3"><a href="{{ url('buy-side-ma') }}"
                                    target="_blank">Buy-side Mergers
                                    &amp; Acquisitions</a>
                            </li>
                            <li class="list-line body-text-3" style="border-bottom: none;"><a
                                    href="{{ url('decision-science-risk-assurance') }}" target="_blank">Decision Science
                                    &amp; Risk
                                    Assurance</a>
                            </li>
                        </ul>
                    </div>
                    <div class="bsggi-right d-none d-md-block">
                        <img src="https://occamsadvisory.com/wp-content/uploads/2023/09/cmbi-image.webp" alt="bsgi">
                    </div>
                </div>

                <div class="tax-slide">
                    <div class="bsgi-left">
                        <h1 class="larger-title">TC</h1>
                        <h2 class="heading-4">Tax Credits</h2>

                        <ul>
                            <li class="list-line body-text-3"><a href="{{ url('employee-retention-tax-credits') }}"
                                    target="_blank">Employee Retention Credit (ERC)</a>
                            </li>

                            {{-- <li class="nav_dot body-text-3"><a href="{{ url('audit-advisory') }}" target="_blank">Audit
                                    Advisory</a>
                            </li> --}}
                            {{-- <li class="nav_dot body-text-3"><a href="https://occamsadvisory.com/blog/news/"
                                    target="_blank">News</a>
                            </li> --}}
                            {{-- <li class="nav_dot body-text-3"><a href="{{ url('faq') }}" target="_blank">FAQs </a>
                            </li> --}}

                            <li class="list-line body-text-3"><a href="{{ url('research-and-development') }}"
                                    target="_blank">Research & Development (R&D)</a>
                            </li>

                                <li class="list-line body-text-3"><a href="{{ url('tariff-refunds-program') }}"
                                        target="_blank">Tariff Refunds Program (TRP) </a></li>
                        </ul>
                    </div>
                    <div class="bsggi-right d-none d-md-block">
                        <img src="https://occamsadvisory.com/wp-content/uploads/2023/09/tax-credit-imag.webp"
                            alt="bsgi">
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="spacing-medium"></div>

    <div class="container" id="talk_to_us">
        <div class="row">
            <div class="col-md-12 book-a-free text-center home-globally">
                <h1 class="heading-3" data-aos="zoom-in-up" data-aos-duration="1000"><span class="new-color">Book A Free
                        Consultation</span>
                </h1>
                <p class="caption-2" style="margin-bottom:10px;" class="para_cal" data-aos="zoom-in-up"
                    data-aos-duration="1000" data-aos-delay="250">Book a
                    no-obligation 15-minute
                    consult and join thousands of other business that we are helping qualify for the program.</p>
            </div>

            <div class="spacing-only-mobile"></div>

            <iframe src="https://calendly.com/occams-connect1/initial-30-minute-free-consultation" width="320px"
                height="720px" frameborder="0" style=" border-radius: 22px;"></iframe>
        </div>
    </div>

    <div class="spacing"></div>


    <div class="container">
        <div class="row impact_slider">
            <div class="col-md-4">
                <div class="tip_block team_three_mob team_three_mob_first">
                    <div class="tip">
                        <h3 class="heading-3">Team</h3>
                        <p class="body-text-1"><span>We believe in engaging people who are instinctively inclined
                                to support our clients and yet challenge them to superior levels. Our people measure our
                                success by a singular yardstick - the measurable impact of our services to our clients. We
                                strive to build a work-culture where client's success is synonymous with ours.</span></p>
                        <div class="team-step-cta text-left">
                            <a href="{{ url('our-team') }}" target="_blank" class="orange_button cta-font"><span
                                    class="btn-text-orange">Meet Us<i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="tip_block team_three_mob impact-space">
                    <div class="tip">
                        <h3 class="heading-3">Impact</h3>
                        <p class="body-text-1"><span>In a world where over a billion are malnourished and even more lack
                                clean water, one in
                                five children receives no education and faces significant risks. It's crucial to implement
                                both preventive and remedial measures to address these issues. We must act swiftly to ensure
                                global well-being and sustainability.</span>
                        </p>
                        <div class="team-step-cta text-left">
                            <a href="{{ url('about#impact') }}" target="_blank" class="orange_button cta-font">
                                <span class="btn-text-orange">
                                    Read More <i class="fas fa-arrow-right"></i>
                                </span>
                            </a>


                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="tip_block team_three_mob philos-space">
                    <div class="tip">
                        <h3 class="heading-3">Philosophy</h3>
                        <p class="body-text-1" style="padding-bottom: 0px;"><span>To us, our clients' business is our
                                business. We train to
                                think like our clients' partners, making their goals our primary focus. We strive to
                                understand and align with their aspirations. At Occams, our values are straightforward and
                                easy to follow, reflecting our deep dedication to client success.</span></p>
                        <div class="team-step-cta text-left">
                            <a href="{{ url('about#our-philosophies') }}" target="_blank"
                                class="orange_button cta-font"><span class="btn-text-orange">Know Us<i
                                        class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="spacing-slider"></div>


    <div class="spacing-small"></div>
    <div class="spacing-small"></div>

    <x-web.client-testimonial />

    <div class="spacing-slider"></div>

    <x-web.employee-testimonial />

    <div class="spacing-slider"></div>

    {{-- <x-web.new-emp-test /> --}}

    <x-web.deep-blog />


    {{-- <div class="spacing"></div> --}}

    <x-help />

    <div class="spacing"></div>



@stop

@push('bottom_script')
    // <script>
    //     const snowfall = document.getElementById("snowfall");
    //     const snowSymbols = ["❄", "❅", "✦"];

    //     function createSnowflake() {
    //         const el = document.createElement("div");
    //         el.classList.add("snowflake");

    //         const isSymbol = Math.random() > 0.5;

    //         if (isSymbol) {
    //             el.textContent = snowSymbols[Math.floor(Math.random() * snowSymbols.length)];
    //             el.style.fontSize = (Math.random() * 10 + 10) + "px";
    //         } else {
    //             el.classList.add("dot");
    //             const size = Math.random() * 5 + 3;
    //             el.style.width = size + "px";
    //             el.style.height = size + "px";
    //         }

    //         el.style.left = Math.random() * 100 + "vw";
    //         el.style.animationDuration = (Math.random() * 8 + 5) + "s";
    //         el.style.opacity = Math.random();

    //         snowfall.appendChild(el);

    //         // animation end hone pe remove
    //         setTimeout(() => el.remove(), 13000);
    //     }

    //     // ❄ every 200ms new snowflake
    //     const snowInterval = setInterval(createSnowflake, 200);

    //     // ⏱ stop creating snow after 15 seconds
    //     setTimeout(() => {
    //         clearInterval(snowInterval);
    //     }, 15000);
    // </script>



    <script type="text/javascript">
        // chat bot
        document.addEventListener('DOMContentLoaded', function() {
            var chatButtons = document.getElementsByClassName('chatButton');
            // alert();
            for (var i = 0; i < chatButtons.length; i++) {
                chatButtons[i].addEventListener('click', function() {
                    // alert();
                    tidioChatApi.display(true); // Displays the chat widget
                    tidioChatApi.open(); // Opens the chat window
                });
            }
        });
    </script>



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

    {{-- <script>
        $(document).ready(function() {
            // Initial setup
            $(".nav-main-box").addClass("nav-logo");
            $(".logo_mobile").attr("src",
                "https://www.occamsadvisory.com/assets/images/occams-xmas-white.svg");
            $('.ham-menu span').css('background-color', 'white');
        });

        $(window).scroll(function() {
            // Change logo and hamburger menu color based on scroll position
            if ($(document).scrollTop() > 50) {
                $(".logo_mobile").attr("src",
                    "https://www.occamsadvisory.com/assets/images/occams-xmas-blue.svg");
                $('.ham-menu span').css('background-color', '#0087bd');
            } else {
                $(".logo_mobile").attr("src",
                    "https://www.occamsadvisory.com/assets/images/occams-xmas-white.svg");
                $('.ham-menu span').css('background-color', 'white');
            }
        });
    </script> --}}


    <script type="text/javascript">
        $(document).ready(function() {
            $('.service-slider').slick({
                dots: true,
                infinite: true,
                autoplay: true,
                speed: 1000,
                slidesToShow: 1,
                adaptiveHeight: false,
                vertical: true,
                verticalSwiping: true,
                arrows: false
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

    <script type="text/javascript">
        $('.home_slick-carousel').slick({
            infinite: true,
            slidesToShow: 1,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 8000,
            arrows: false, // Adds arrows to sides of slider
            dots: true // Adds the dots on the bottom

        });
        $('.sticker_slick').slick({
            infinite: true,
            slidesToShow: 1,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 1500,

            arrows: false, // Adds arrows to sides of slider
            dots: true // Adds the dots on the bottom
        });
        $('.home_slick-carousel_2').slick({
            infinite: true,
            slidesToShow: 1,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 3000,

            arrows: false, // Adds arrows to sides of slider
            dots: false // Adds the dots on the bottom
        });
        $('.home_bnr_three-colm_auto').slick({
            infinite: true,
            slidesToShow: 1,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 2000,

            arrows: false, // Adds arrows to sides of slider
            dots: false // Adds the dots on the bottom
        });

        mobileOnlySlider(".impact_slider", true, false, 767);

        function mobileOnlySlider($slidername, $dots, $arrows, $breakpoint) {
            var slider = $($slidername);
            var settings = {
                mobileFirst: true,
                // centerMode: false,
                dots: $dots,
                arrows: $arrows,
                responsive: [{
                    breakpoint: $breakpoint,
                    settings: "unslick"
                }]
            };

            slider.slick(settings);

            $(window).on("resize", function() {
                if ($(window).width() > $breakpoint) {
                    return;
                }
                if (!slider.hasClass("slick-initialized")) {
                    return slider.slick(settings);
                }
            });
        }; // Mobile Only Slider
    </script>


    <script>
        const startBtn = document.getElementById('startBtn');
        const resetBtns = document.querySelectorAll('.resetBtn');
        const champBoxMain = document.querySelector('.champ-box-main');
        const champBoxFirst = document.querySelector('.champ-box-first');
        const champBoxSecond = document.querySelector('.champ-box-second');
        const champBoxThird = document.querySelector('.champ-box-third');
        const resultBoxes = {
            'first-result': document.querySelector('.first-result'),
            'second-result': document.querySelector('.second-result'),
            'third-result': document.querySelector('.third-result'),
            'fourth-result': document.querySelector('.fourth-result')
        };

        function showStep(currentBox, nextBox) {
            currentBox.classList.add('previous');
            currentBox.classList.remove('active');
            nextBox.classList.add('active');
            nextBox.classList.remove('previous');
        }

        function resetForm() {
            champBoxMain.classList.add('active');
            champBoxMain.classList.remove('previous');
            champBoxFirst.classList.remove('active', 'previous');
            champBoxSecond.classList.remove('active', 'previous');
            champBoxThird.classList.remove('active', 'previous');
            Object.values(resultBoxes).forEach(box => {
                box.classList.remove('active', 'previous');
            });
        }

        startBtn.addEventListener('click', () => {
            showStep(champBoxMain, champBoxFirst);
        });

        document.querySelectorAll('.champ-box-first .nextBtn').forEach(button => {
            button.addEventListener('click', () => {
                showStep(champBoxFirst, champBoxSecond);
            });
        });

        document.querySelectorAll('.champ-box-second .nextBtn').forEach(button => {
            button.addEventListener('click', () => {
                showStep(champBoxSecond, champBoxThird);
            });
        });

        document.querySelectorAll('.champ-box-third .nextBtn').forEach(button => {
            button.addEventListener('click', () => {
                const resultId = button.getAttribute('data-result');
                if (resultBoxes[resultId]) {
                    showStep(champBoxThird, resultBoxes[resultId]);
                }
            });
        });

        resetBtns.forEach(button => {
            button.addEventListener('click', () => {
                resetForm();
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            $('.digital-swip').slick({
                dots: true,
                infinite: true,
                autoplay: true,
                speed: 500,
                arrows: false,
                slidesToShow: 1,
                slidesToScroll: 1,
                responsive: [{
                    breakpoint: 500,
                    settings: {
                        slidesToShow: 1,
                        slidesToScroll: 1
                    }
                }]
            });
        });
    </script>

    <script>
        $(function() {
            const $slider = $('.bitcoin-banner-slider');

            $slider.slick({
                slidesToShow: 1,
                vertical: true,
                slidesToScroll: 1,
                autoplay: true,
                autoplaySpeed: 3000,
                arrows: false,
                dots: false,
                infinite: true,
                centerMode: false,
            });

            // Pause when off-screen
            const io = new IntersectionObserver((entries) => {
                entries.forEach(e => {
                    if (e.isIntersecting) $slider.slick('slickPlay');
                    else $slider.slick('slickPause');
                });
            }, {
                threshold: 0.15
            });
            io.observe($slider[0]);

            // Respect reduced motion
            const mql = window.matchMedia('(prefers-reduced-motion: reduce)');
            if (mql.matches) $slider.slick('slickPause');
            mql.addEventListener?.('change', (e) => {
                if (e.matches) $slider.slick('slickPause');
                else $slider.slick('slickPlay');
            });
        });
    </script>
@endpush
