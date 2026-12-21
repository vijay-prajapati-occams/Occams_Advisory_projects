{{-- @extends('layouts.web_layout') --}}
@extends('layouts.new-layout')

@section('title', "Meet the Occams Advisory Team | Skilled Professionals Driving Success")

@section('meta_description',
    "Get to know the dedicated team behind Occam's Advisory, a diverse group of skilled
    professionals committed to helping businesses thrive and achieve their goals.")

@section('meta_keywords', '')

@push('top_css')
    <link rel="stylesheet" href="css/animate.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    {{-- transparent menu css  --}}
<style>
        .left-slider img {
            /* width: 352px; */
            width: 100%;
            border-radius: 38px 38px 38px 38px;
        }

        .left-slider p {
            font-size: 24px;
            color: white;
            line-height: 32px;
            padding-top: 33px;
            padding-bottom: 8px;
            margin: unset;
        }

        .left-slider h2 {
            color: white;
            font-size: 17px;
            line-height: 21px;
            padding-top: 0px;
        }

        .left-slider {
            margin-top: 80px;
            position: relative;
            right: -100px;
        }

        .fa-linkedin {
            border-right: 1px solid white;
            /* padding-right: 12px; */
            font-size: 20px;

        }

        .right-slider {
            border-radius: 38px;
            color: white !important;
            margin-top: 50px;
        }

        .right-slider p {
            color: #000 !important;
            font-size: 16px;
            line-height: 19px;
            font-weight: 100;
        }

        .right-slider h1 {
            font-size: 36px;
            line-height: 44px;
            color: #ffffff;
            font-weight: 600;
        }

        .right-slider h2 {
            font-size: 21px;
            color: #ffffff;
            line-height: 25px;
            padding-bottom: 15px;
        }

        .div-space {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 20px;
        }

        .slider-heading {
            border-radius: 0px 0px 38px 38px;
            text-align: left;
            padding: 0px 0px 10px 30px;
            height: 170px;
            position: relative;
            top: 50px;
            left: 10px;
            height: 110px;
        }

        .slider-heading a {
            border: 2px solid white;
            border-radius: 20px;
            padding: 8px 20px 8px 20px;
            font-size: 20px;
            color: white;
            text-decoration: none;
            padding-bottom: 10px;
            cursor: pointer;
        }

        .slick-prev {
            width: 29px;
            position: relative;
            top: 66px;
            left: 590px;
            color: #000 !important;
            font-size: 20px !important;
            padding: 7px 2px 5px 1px;
            border-radius: 30px;
            height: 28px !important;
            font-size: 26px !important;
            font-weight: 100 !important;
            z-index: 9999;

        }

        .slick-next {
            position: relative;
            top: -646px;
            left: 631px;
            font-size: 20px !important;
            right: 2px !important;
            color: #000 !important;
            border-left: 1px solid black;
            padding: 6px 1px 30px 13px;
            border-radius: 0px;
            height: 28px !important;
            width: 29px;
            font-size: 26px !important;
            font-weight: 100 !important;
        }

        .slick-next:hover {
            color: white;
        }

        .slick-prev:hover {
            color: white;
        }



        .new-teams-box {
            /* background: yellow; */
            margin-top: 30px !important;
            margin-top: 30px !important;
            width: 370px;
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
            gap: 10px;
            text-align: left !important;
        }

        .animate__flipInX {
            --animate-duration: 800ms;
            --animate-delay: 0.9s;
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
            padding: 0px 0px 0px 0px !important;
        }

        .new-slider-background {
            background: linear-gradient(125deg, #1758A8, #0087BD);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .service_content-teams h1 {
            color: #ffffff;
            position: relative;
            font-size: 50px;
            /* -webkit-box-reflect: below -5px linear-gradient(transparent, #0004); */
        }

        .service_content-teams span {
            position: relative;
            display: inline-block;
        }

        .orange_button .btn-text-orange .fas {
            transform: translateX(40%) !important;
            font-size: 11px;
            transition: all 0.3s ease-in;
        }

        .our_team {
            background: url("https://occamsadvisory.com/blog/wp-content/uploads/2024/08/teams-leadership-1.webp");
            background-position: center;
            background-size: cover !important;
        }

        .our_team-mobile {
            background: url("https://occamsadvisory.com/blog/wp-content/uploads/2024/07/Mask-Group-6.webp");
            background-position: center;
            background-size: cover !important;
        }

        @media only screen and (max-width:600px) {
            .service_content_team h1 {
                font-size: 50px !important;
            }

            .banner-text {
                padding: 253px 0px 0px 0px !important;
            }
        }

        .leader-slider {
            background-color: #F1F1F1;
        }

        .leader-slider-box {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 80px 0px 40px 0px;
        }

        .leader-slider-image img {
            width: 100%;
            border-radius: 12px;

        }

        .teams-linkedin-cta {
            background: #fff;
            padding: 12px 25px 11px 25px;
            border-radius: 12px;
            color: #000;
            transition: all .3s ease-in-out;
        }

        .teams-linkedin-cta:hover {
            background: #000;
            color: #fff;
        }

        .leader-slider-content-cta {
            display: flex;
            gap: 30px;
            padding-bottom: 30px;
        }

        .linkedin-span svg {
            margin-bottom: 7px;
        }

        .linkedin-span {
            padding-right: 10px;
            border-right: 1px solid #B2B2B2;
        }

        .linkedin-span-text {
            padding-left: 10px;

        }

        .leader-slider-content h1 {
            color: #000;

        }

        .leader-slider-content h6 {
            color: #F36B21;
        }

        .leader-slick-slider {
            position: relative !important;
        }
    </style>
@endpush

@section('content')

    <div class="container-fluid our_team services">
        <div class="container">
            <div class="row">
                <div class="col-md-6 banner-title-box">
                    <h1 class=" banner-text heading-2">Leadership Teams</h1>
                    {{-- <h4 class=" drop-in"></h4> --}}
                </div>
            </div>
        </div>
    </div>




<div class="spacing"></div>

    {{-- our empowered teams section  --}}

    <section class="section" id="our-empowered-team">
        <div class="container pb-5">
            <div class="row">
                <div style="padding-top: 34px"
                    class="col-md-5 d-flex align-items-center embed-responsive embed-responsive-16by9 teams-video-seci"
                    data-aos="zoom-in-up" data-aos-duration="1000">
                    <iframe style="border-radius: 20px" class="embed-responsive-item" width="76%" height="400px"
                        src="https://www.youtube.com/embed/gig7yYwo9ug?si=1oKu25t8Ilnid6S6" title="YouTube video player"
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                </div>
                <div class="col-md-7 mobile-view-padding one_stop">
                    <h1 data-aos="zoom-in-up" data-aos-duration="1000">

                        <span class="new-color heading-1-bold" style="">Our Empowered Team</span>
                    </h1>
                    <p class="body-text-1"> We believe in engaging people who are instinctively inclined to support our
                        clients and yet challenge
                        them to superior levels. Our people measure our success by a singular yardstick – the measurable
                        impact
                        of our services to our clients. We strive to build a work-culture where client’s success is
                        synonymous
                        with ours.</p>
                    <p class="body-text-1">We believe that success is to do the right things for our clients, our people
                        and our communities.
                        Our
                        team consists of smart, driven individuals prioritizing output and getting work done. We
                        value the relationships that we build. Unless we can become an extension of our clients’ agenda and
                        expectations, we consider ourselves sub-optimal in our efforts. Our single-minded dedication to our
                        clients’ ends is the reason why our clients recommend us to others. People at Occams work hard but
                        try
                        not to take ourselves too seriously.</p>
                    <a href="about#our_philo" target="_blank" class="blue-button"><span class="btn-text cta-font">Read
                            More<i class="fas fa-arrow-right"></i></span></a>
                </div>
            </div>
        </div>
    </section>

    <div class="spacing"></div>

    {{-- new slider revised  --}}

    <section class="leader-slider section d-none d-sm-none d-md-block d-lg-block" id="leadership-teams">
        <div class="container">
            <div class="row">
                <div class="leader-slider-box">


                    <div class="col-md-12 col-lg-4 left-slide">

                        {{-- Anupam Staysheel  --}}
                        <div class="leader-slider-image">
                            <img src="https://occamsadvisory.com/uploads/authors/author-1/tvrG1PBzotTAHmQcIcMfbwMMIHmRAlStNcjeIov8.webp"
                                alt="AS" class="" data-animation-in="fadeInLeft">
                        </div>

                        {{-- David King  --}}
                        <div class="leader-slider-image">
                            <img src="https://occamsadvisory.com/uploads/authors/author-2/rwRhKt2mld7vSxEpyzpLkhrFz34ALYQpUqd2ezfm.webp"
                                alt="dk" class="" data-animation-in="fadeInLeft">
                        </div>

                        {{-- Mukarram Dhorjiwala  --}}
                        <div class="leader-slider-image">
                            <img src="https://occamsadvisory.com/uploads/authors/author-3/MIgZKbNTtmXComrLKmD1I3b0YdxhQzf96G9OBsRK.webp"
                                alt="md" class="" data-animation-in="fadeInLeft">
                        </div>


                        {{-- maria  --}}
                        <div class="leader-slider-image">
                            <img src="https://www.occamsadvisory.com/uploads/authors/author-11/V8MlZhkrW2q6O4OTNSeJy2BGRL4mGA56F2kJ86up.webp"
                                alt="maria" class="" data-animation-in="fadeInLeft">
                        </div>
                        {{-- Nadden  --}}
                        <div class="leader-slider-image">
                            <img src="https://www.occamsadvisory.com/uploads/authors/author-9/BPPbvf5ShSL0N7vvgVV54UbyV9gL1Od8LCAEdiBR.webp"
                                alt="Nadeen" class="" data-animation-in="fadeInLeft">
                        </div>

                        {{-- Vardhman  --}}
                        <div class="leader-slider-image">
                            <img src="https://www.occamsadvisory.com/uploads/authors/author-7/ZQQYUCIVIXtOgl8mu2kUBhKAXNY2Ow9TNcMoGoNE.webp"
                                alt="Vardhaman Shah" class="" data-animation-in="fadeInLeft">
                        </div>

                        {{-- Llajaira Soto  --}}
                        <div class="leader-slider-image">
                            <img src="https://www.occamsadvisory.com/uploads/authors/author-10/CQfTGyogDeDqGzn2KhxZsKBRv62FMZ3svVwrkqfv.webp"
                                alt="Llajaira Soto" class="" data-animation-in="fadeInLeft">
                        </div>

                        {{-- rajat  --}}

                        <div class="leader-slider-image">
                            <img src="https://www.occamsadvisory.com/uploads/authors/author-12/OgcTeXlOVLoVajapeKws2kkOmdYoaVu04Cf99Flq.webp"
                                alt="Rajat" class="" data-animation-in="fadeInLeft">
                        </div>


                        {{-- Nitin Aggarwal  --}}

                        <div class="leader-slider-image">
                            <img src="https://www.occamsadvisory.com/uploads/authors/author-8/sjGO2U28dAnceBfVUgWPHPuBlM7nunNr1vaVCyqC.webp"
                                alt="Nitin Aggarwal" class="" data-animation-in="fadeInLeft">
                        </div>

                        {{-- priyanka-bathwal  --}}

                        <div class="leader-slider-image">
                            <img src="https://www.occamsadvisory.com/uploads/authors/author-14/vmPEtoQaIL7vDWTF9qC3gFplJ1tKYlzluRF4uUoB.webp"
                                alt="priyanka-bathwal" class="" data-animation-in="fadeInLeft">
                        </div>


                    </div>


                    <div class="col-md-12 col-lg-7 right-slide">

                        {{-- Anupam Satyasheel  --}}

                        <div class="leader-slider-content">
                            <h1 class="heading-3">Anupam Satyasheel</h1>
                            <h6 class="subheadline_medium">Founder & Group CEO</h6>
                            <hr>
                            <p class="body-text-1">Anupam founded Occams Advisory in 2011 and has served as the CEO since
                                2012. Anupam has
                                advised
                                many
                                CEOs and boards. Under his leadership, Occams has achieved exceptional results for its
                                clients
                                across industries and geographies. Prior to founding Occams, Anupam spent over half a
                                decade
                                on
                                Wall
                                Street with names like Barclays, Merrill Lynch, ScotiaBank et al.</p>

                            <p class="body-text-1">Anupam lives and works from Long Beach, CA with his physician wife and
                                two boys. He
                                spends
                                his
                                evenings balancing professional after-hours with baseball and golf with his boys,
                                culinary
                                experiments with his family and deep dive into books on growth, success, and
                                astrophysics.
                                Anupam
                                also serves on the boards of Child Literacy and The Blossom Project, charities dedicated
                                to
                                providing educational opportunities to children in need.</p>
                            <div class="leader-slider-content-cta">
                                <div>
                                    <a class="teams-linkedin-cta" href="https://www.linkedin.com/in/anupamsatyasheel/"
                                        target="_blank">
                                        <span class="linkedin-span"> <svg xmlns="http://www.w3.org/2000/svg"
                                                width="16" height="17" viewBox="0 0 16 17" fill="none">
                                                <mask id="mask0_2404_874" style="mask-type:luminance"
                                                    maskUnits="userSpaceOnUse" x="0" y="0" width="16" height="17">
                                                    <path d="M15.794 0.312988H0V16.078H15.794V0.312988Z" fill="white" />
                                                </mask>
                                                <g mask="url(#mask0_2404_874)">
                                                    <path
                                                        d="M8.772 6.95797C8.79606 6.93139 8.81844 6.90334 8.839 6.87397C9.10497 6.44153 9.46746 6.07656 9.89807 5.80764C10.3287 5.53873 10.8157 5.37318 11.321 5.32397C12.1128 5.20836 12.921 5.29683 13.669 5.58097C14.1139 5.75461 14.5104 6.03267 14.8252 6.39172C15.1401 6.75076 15.364 7.18025 15.478 7.64397C15.6832 8.35533 15.7842 9.09265 15.778 9.83297C15.79 11.854 15.784 13.875 15.79 15.896C15.79 16.04 15.75 16.077 15.609 16.076C14.6357 16.07 13.6627 16.07 12.69 16.076C12.546 16.076 12.511 16.033 12.511 15.893C12.5163 14.115 12.5163 12.3373 12.511 10.56C12.5352 10.0202 12.4425 9.48153 12.239 8.98097C12.1494 8.77341 12.0074 8.59265 11.8271 8.45629C11.6467 8.31994 11.4341 8.23266 11.21 8.20297C10.8681 8.14087 10.5168 8.15315 10.18 8.23897C9.89038 8.31469 9.62738 8.46913 9.42016 8.68518C9.21294 8.90123 9.06959 9.17044 9.006 9.46297C8.88627 9.9403 8.83476 10.4322 8.853 10.924C8.853 12.58 8.853 14.236 8.853 15.892C8.853 16.075 8.85301 16.075 8.66801 16.075C7.69501 16.075 6.722 16.075 5.749 16.075C5.61 16.075 5.578 16.031 5.578 15.899C5.582 13.1203 5.582 10.3413 5.578 7.56197C5.578 6.94397 5.578 6.32697 5.578 5.70897C5.578 5.57297 5.61801 5.53497 5.75201 5.53497C6.69201 5.5403 7.63234 5.5403 8.57301 5.53497C8.68701 5.53497 8.73001 5.56597 8.72701 5.68497C8.72001 6.05397 8.72701 6.42397 8.72701 6.79397C8.72701 6.84297 8.727 6.89397 8.733 6.94097L8.769 6.95197"
                                                        fill="#0087BD" />
                                                    <path
                                                        d="M3.53601 10.818V15.885C3.53601 16.076 3.53601 16.074 3.34101 16.074H0.492008C0.215008 16.074 0.261008 16.074 0.261008 15.851C0.261008 12.9784 0.261008 10.1054 0.261008 7.23204C0.261008 6.71704 0.261008 6.20304 0.261008 5.68804C0.261008 5.59604 0.272008 5.54004 0.387008 5.54004C1.39767 5.54004 2.40834 5.54004 3.41901 5.54004C3.52701 5.54004 3.53901 5.59504 3.53901 5.68104C3.53901 6.71504 3.53901 7.74837 3.53901 8.78104C3.53901 9.4597 3.53901 10.138 3.53901 10.816L3.53601 10.818Z"
                                                        fill="#0087BD" />
                                                    <path
                                                        d="M1.33786e-05 2.209C0.00101838 1.83523 0.112533 1.47011 0.32053 1.15956C0.528526 0.849007 0.823714 0.606902 1.16896 0.463697C1.51421 0.320492 1.8941 0.282583 2.26083 0.354739C2.62757 0.426895 2.96478 0.605893 3.23005 0.869216C3.49531 1.13254 3.67678 1.46843 3.75162 1.83462C3.82647 2.20082 3.79135 2.58098 3.65068 2.92727C3.51002 3.27356 3.27009 3.57051 2.96107 3.78079C2.65206 3.99106 2.28776 4.10525 1.91401 4.109C1.66307 4.11178 1.41408 4.06464 1.18152 3.97032C0.948957 3.876 0.737475 3.73637 0.559369 3.55957C0.381264 3.38277 0.240092 3.17232 0.144064 2.94046C0.0480362 2.7086 -0.00093009 2.45995 1.33786e-05 2.209Z"
                                                        fill="#0087BD" />
                                                </g>
                                            </svg>
                                        </span>
                                        <span class="linkedin-span-text cta-font">Follow on Linkedin</span>
                                    </a>
                                </div>

                                <div>
                                    <a href="https://occamsadvisory.com/teams/anupam-satyasheel" target="_blank"
                                        class="orange_button">
                                        <span class="btn-text-orange">Go to Bio Page
                                            <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>

                        </div>

                        {{-- David King  --}}

                        <div class="leader-slider-content">
                            <h1 class="heading-3">David King</h1>
                            <h6 class="subheadline_medium">Deputy CEO</h6>
                            <hr>
                            <p class="body-text-1">David is a result and growth-oriented leader with executable strategic
                                thinking. He spent
                                many
                                years
                                with global banks in Europe before starting his entrepreneurial career in United States.
                                David
                                also
                                is a lateral thinker whose critical inputs for our strategic vision have powered client’s
                                growth.
                            </p>

                            <p class="body-text-1">David lives and works from Sarasota, FL. As a father of two boys, a
                                dedicated husband, a
                                caring
                                son,
                                and a widely liked community leader, David balances many roles in personal life too. And
                                when he
                                gets a few minutes to himself, he catches up with soccer, rugby and cricket or sets out to
                                the
                                beach
                                for some much-needed fun on water.</p>
                            <div class="leader-slider-content-cta">
                                <div>
                                    <a class="teams-linkedin-cta" href="https://www.linkedin.com/in/thekingconsulting/"
                                        target="_blank">
                                        <span class="linkedin-span"> <svg xmlns="http://www.w3.org/2000/svg"
                                                width="16" height="17" viewBox="0 0 16 17" fill="none">
                                                <mask id="mask0_2404_874" style="mask-type:luminance"
                                                    maskUnits="userSpaceOnUse" x="0" y="0" width="16" height="17">
                                                    <path d="M15.794 0.312988H0V16.078H15.794V0.312988Z" fill="white" />
                                                </mask>
                                                <g mask="url(#mask0_2404_874)">
                                                    <path
                                                        d="M8.772 6.95797C8.79606 6.93139 8.81844 6.90334 8.839 6.87397C9.10497 6.44153 9.46746 6.07656 9.89807 5.80764C10.3287 5.53873 10.8157 5.37318 11.321 5.32397C12.1128 5.20836 12.921 5.29683 13.669 5.58097C14.1139 5.75461 14.5104 6.03267 14.8252 6.39172C15.1401 6.75076 15.364 7.18025 15.478 7.64397C15.6832 8.35533 15.7842 9.09265 15.778 9.83297C15.79 11.854 15.784 13.875 15.79 15.896C15.79 16.04 15.75 16.077 15.609 16.076C14.6357 16.07 13.6627 16.07 12.69 16.076C12.546 16.076 12.511 16.033 12.511 15.893C12.5163 14.115 12.5163 12.3373 12.511 10.56C12.5352 10.0202 12.4425 9.48153 12.239 8.98097C12.1494 8.77341 12.0074 8.59265 11.8271 8.45629C11.6467 8.31994 11.4341 8.23266 11.21 8.20297C10.8681 8.14087 10.5168 8.15315 10.18 8.23897C9.89038 8.31469 9.62738 8.46913 9.42016 8.68518C9.21294 8.90123 9.06959 9.17044 9.006 9.46297C8.88627 9.9403 8.83476 10.4322 8.853 10.924C8.853 12.58 8.853 14.236 8.853 15.892C8.853 16.075 8.85301 16.075 8.66801 16.075C7.69501 16.075 6.722 16.075 5.749 16.075C5.61 16.075 5.578 16.031 5.578 15.899C5.582 13.1203 5.582 10.3413 5.578 7.56197C5.578 6.94397 5.578 6.32697 5.578 5.70897C5.578 5.57297 5.61801 5.53497 5.75201 5.53497C6.69201 5.5403 7.63234 5.5403 8.57301 5.53497C8.68701 5.53497 8.73001 5.56597 8.72701 5.68497C8.72001 6.05397 8.72701 6.42397 8.72701 6.79397C8.72701 6.84297 8.727 6.89397 8.733 6.94097L8.769 6.95197"
                                                        fill="#0087BD" />
                                                    <path
                                                        d="M3.53601 10.818V15.885C3.53601 16.076 3.53601 16.074 3.34101 16.074H0.492008C0.215008 16.074 0.261008 16.074 0.261008 15.851C0.261008 12.9784 0.261008 10.1054 0.261008 7.23204C0.261008 6.71704 0.261008 6.20304 0.261008 5.68804C0.261008 5.59604 0.272008 5.54004 0.387008 5.54004C1.39767 5.54004 2.40834 5.54004 3.41901 5.54004C3.52701 5.54004 3.53901 5.59504 3.53901 5.68104C3.53901 6.71504 3.53901 7.74837 3.53901 8.78104C3.53901 9.4597 3.53901 10.138 3.53901 10.816L3.53601 10.818Z"
                                                        fill="#0087BD" />
                                                    <path
                                                        d="M1.33786e-05 2.209C0.00101838 1.83523 0.112533 1.47011 0.32053 1.15956C0.528526 0.849007 0.823714 0.606902 1.16896 0.463697C1.51421 0.320492 1.8941 0.282583 2.26083 0.354739C2.62757 0.426895 2.96478 0.605893 3.23005 0.869216C3.49531 1.13254 3.67678 1.46843 3.75162 1.83462C3.82647 2.20082 3.79135 2.58098 3.65068 2.92727C3.51002 3.27356 3.27009 3.57051 2.96107 3.78079C2.65206 3.99106 2.28776 4.10525 1.91401 4.109C1.66307 4.11178 1.41408 4.06464 1.18152 3.97032C0.948957 3.876 0.737475 3.73637 0.559369 3.55957C0.381264 3.38277 0.240092 3.17232 0.144064 2.94046C0.0480362 2.7086 -0.00093009 2.45995 1.33786e-05 2.209Z"
                                                        fill="#0087BD" />
                                                </g>
                                            </svg>
                                        </span>
                                        <span class="linkedin-span-text cta-font">Follow on Linkedin</span>
                                    </a>
                                </div>

                                <div>
                                    <a href="https://occamsadvisory.com/teams/david-king" target="_blank"
                                        class="orange_button">
                                        <span class="btn-text-orange cta-font">Go to Bio Page
                                            <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                        {{-- Mukarram Dhorajiwala  --}}

                        <div class="leader-slider-content">
                            <h1 class="heading-3">Mukarram Dhorajiwala</h1>
                            <h6 class="subheadline_medium">CIO (Chief Innovation Officer)</h6>
                            <hr>
                            <p class="body-text-1">Mukarram is a seasoned Business Development & Systems professional with
                                extensive expertise
                                in
                                branding and innovation. His diversified exposure spans across functions such as Marketing,
                                Software Development & Design, Financial Modelling, & Digital Marketing Strategy.</p>
                            <p class="body-text-1">Mukarram holds a management degree from University of Mumbai. In his
                                spare time, Mukarram is
                                a
                                dedicated husband, doting father to a 1-year-old and a branding fanatic. His passions
                                include
                                astrophysics and politics. Mukarram lives and works from Toronto, Canada</p>

                            <div class="leader-slider-content-cta">
                                <div>
                                    <a class="teams-linkedin-cta" href="https://www.linkedin.com/in/mukarram-dhorajiwala/"
                                        target="_blank">
                                        <span class="linkedin-span"> <svg xmlns="http://www.w3.org/2000/svg"
                                                width="16" height="17" viewBox="0 0 16 17" fill="none">
                                                <mask id="mask0_2404_874" style="mask-type:luminance"
                                                    maskUnits="userSpaceOnUse" x="0" y="0" width="16" height="17">
                                                    <path d="M15.794 0.312988H0V16.078H15.794V0.312988Z" fill="white" />
                                                </mask>
                                                <g mask="url(#mask0_2404_874)">
                                                    <path
                                                        d="M8.772 6.95797C8.79606 6.93139 8.81844 6.90334 8.839 6.87397C9.10497 6.44153 9.46746 6.07656 9.89807 5.80764C10.3287 5.53873 10.8157 5.37318 11.321 5.32397C12.1128 5.20836 12.921 5.29683 13.669 5.58097C14.1139 5.75461 14.5104 6.03267 14.8252 6.39172C15.1401 6.75076 15.364 7.18025 15.478 7.64397C15.6832 8.35533 15.7842 9.09265 15.778 9.83297C15.79 11.854 15.784 13.875 15.79 15.896C15.79 16.04 15.75 16.077 15.609 16.076C14.6357 16.07 13.6627 16.07 12.69 16.076C12.546 16.076 12.511 16.033 12.511 15.893C12.5163 14.115 12.5163 12.3373 12.511 10.56C12.5352 10.0202 12.4425 9.48153 12.239 8.98097C12.1494 8.77341 12.0074 8.59265 11.8271 8.45629C11.6467 8.31994 11.4341 8.23266 11.21 8.20297C10.8681 8.14087 10.5168 8.15315 10.18 8.23897C9.89038 8.31469 9.62738 8.46913 9.42016 8.68518C9.21294 8.90123 9.06959 9.17044 9.006 9.46297C8.88627 9.9403 8.83476 10.4322 8.853 10.924C8.853 12.58 8.853 14.236 8.853 15.892C8.853 16.075 8.85301 16.075 8.66801 16.075C7.69501 16.075 6.722 16.075 5.749 16.075C5.61 16.075 5.578 16.031 5.578 15.899C5.582 13.1203 5.582 10.3413 5.578 7.56197C5.578 6.94397 5.578 6.32697 5.578 5.70897C5.578 5.57297 5.61801 5.53497 5.75201 5.53497C6.69201 5.5403 7.63234 5.5403 8.57301 5.53497C8.68701 5.53497 8.73001 5.56597 8.72701 5.68497C8.72001 6.05397 8.72701 6.42397 8.72701 6.79397C8.72701 6.84297 8.727 6.89397 8.733 6.94097L8.769 6.95197"
                                                        fill="#0087BD" />
                                                    <path
                                                        d="M3.53601 10.818V15.885C3.53601 16.076 3.53601 16.074 3.34101 16.074H0.492008C0.215008 16.074 0.261008 16.074 0.261008 15.851C0.261008 12.9784 0.261008 10.1054 0.261008 7.23204C0.261008 6.71704 0.261008 6.20304 0.261008 5.68804C0.261008 5.59604 0.272008 5.54004 0.387008 5.54004C1.39767 5.54004 2.40834 5.54004 3.41901 5.54004C3.52701 5.54004 3.53901 5.59504 3.53901 5.68104C3.53901 6.71504 3.53901 7.74837 3.53901 8.78104C3.53901 9.4597 3.53901 10.138 3.53901 10.816L3.53601 10.818Z"
                                                        fill="#0087BD" />
                                                    <path
                                                        d="M1.33786e-05 2.209C0.00101838 1.83523 0.112533 1.47011 0.32053 1.15956C0.528526 0.849007 0.823714 0.606902 1.16896 0.463697C1.51421 0.320492 1.8941 0.282583 2.26083 0.354739C2.62757 0.426895 2.96478 0.605893 3.23005 0.869216C3.49531 1.13254 3.67678 1.46843 3.75162 1.83462C3.82647 2.20082 3.79135 2.58098 3.65068 2.92727C3.51002 3.27356 3.27009 3.57051 2.96107 3.78079C2.65206 3.99106 2.28776 4.10525 1.91401 4.109C1.66307 4.11178 1.41408 4.06464 1.18152 3.97032C0.948957 3.876 0.737475 3.73637 0.559369 3.55957C0.381264 3.38277 0.240092 3.17232 0.144064 2.94046C0.0480362 2.7086 -0.00093009 2.45995 1.33786e-05 2.209Z"
                                                        fill="#0087BD" />
                                                </g>
                                            </svg>
                                        </span>
                                        <span class="linkedin-span-text cta-font">Follow on Linkedin</span>
                                    </a>
                                </div>

                                <div>
                                    <a href="https://occamsadvisory.com/teams/mukarram-dhorajiwala" target="_blank"
                                        class="orange_button">
                                        <span class="btn-text-orange cta-font">Go to Bio Page
                                            <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>



                        {{-- maria  --}}

                        <div class="leader-slider-content">
                            <h1 class="heading-3">Maria Antonio</h1>
                            <h6 class="subheadline_medium">VP - Client Relations</h6>
                            <hr>
                            <p class="body-text-1">Maria Antonio brings precision, efficiency, and transparency to her role
                                as VP of Client Relations at Occams Advisory. She is known for her structured and
                                results-driven approach, consistently delivering exceptional service and fostering long-term
                                client relationships. Her reputation is built on a structured, results-driven approach,
                                consistently delivering exceptional service and cultivating long-lasting client
                                relationships. Maria plays a key role in managing collections and leads initiatives that
                                enhance client satisfaction and retention. Her integrity and dedication have established a
                                high-performance standard within her team.
                            </p>

                            <p class="body-text-1">In addition to overseeing client relations, Maria is instrumental in
                                driving tactical scalability—ensuring the organization can adapt and thrive in a dynamic
                                business environment.
                            </p>
                            {{-- <p class="body-text-1"> Committed to lifelong learning, she plans to pursue both a Bachelor's
                                and a Master's degree
                                in Finance to further strengthen her leadership and technical expertise.
                            </p>

                            <p class="body-text-1">Outside of her professional responsibilities, Maria has a creative
                                spirit with aspirations to patent her own product designs. She values time with her family
                                and enjoys baking, traveling, UTV rides, and taking road trips.
                            </p> --}}

                            <div class="leader-slider-content-cta">
                                <div>
                                    <a class="teams-linkedin-cta"
                                        href="https://www.linkedin.com/in/maria-antonio-3a3344203/" target="_blank">
                                        <span class="linkedin-span"> <svg xmlns="http://www.w3.org/2000/svg"
                                                width="16" height="17" viewBox="0 0 16 17" fill="none">
                                                <mask id="mask0_2404_874" style="mask-type:luminance"
                                                    maskUnits="userSpaceOnUse" x="0" y="0" width="16" height="17">
                                                    <path d="M15.794 0.312988H0V16.078H15.794V0.312988Z" fill="white" />
                                                </mask>
                                                <g mask="url(#mask0_2404_874)">
                                                    <path
                                                        d="M8.772 6.95797C8.79606 6.93139 8.81844 6.90334 8.839 6.87397C9.10497 6.44153 9.46746 6.07656 9.89807 5.80764C10.3287 5.53873 10.8157 5.37318 11.321 5.32397C12.1128 5.20836 12.921 5.29683 13.669 5.58097C14.1139 5.75461 14.5104 6.03267 14.8252 6.39172C15.1401 6.75076 15.364 7.18025 15.478 7.64397C15.6832 8.35533 15.7842 9.09265 15.778 9.83297C15.79 11.854 15.784 13.875 15.79 15.896C15.79 16.04 15.75 16.077 15.609 16.076C14.6357 16.07 13.6627 16.07 12.69 16.076C12.546 16.076 12.511 16.033 12.511 15.893C12.5163 14.115 12.5163 12.3373 12.511 10.56C12.5352 10.0202 12.4425 9.48153 12.239 8.98097C12.1494 8.77341 12.0074 8.59265 11.8271 8.45629C11.6467 8.31994 11.4341 8.23266 11.21 8.20297C10.8681 8.14087 10.5168 8.15315 10.18 8.23897C9.89038 8.31469 9.62738 8.46913 9.42016 8.68518C9.21294 8.90123 9.06959 9.17044 9.006 9.46297C8.88627 9.9403 8.83476 10.4322 8.853 10.924C8.853 12.58 8.853 14.236 8.853 15.892C8.853 16.075 8.85301 16.075 8.66801 16.075C7.69501 16.075 6.722 16.075 5.749 16.075C5.61 16.075 5.578 16.031 5.578 15.899C5.582 13.1203 5.582 10.3413 5.578 7.56197C5.578 6.94397 5.578 6.32697 5.578 5.70897C5.578 5.57297 5.61801 5.53497 5.75201 5.53497C6.69201 5.5403 7.63234 5.5403 8.57301 5.53497C8.68701 5.53497 8.73001 5.56597 8.72701 5.68497C8.72001 6.05397 8.72701 6.42397 8.72701 6.79397C8.72701 6.84297 8.727 6.89397 8.733 6.94097L8.769 6.95197"
                                                        fill="#0087BD" />
                                                    <path
                                                        d="M3.53601 10.818V15.885C3.53601 16.076 3.53601 16.074 3.34101 16.074H0.492008C0.215008 16.074 0.261008 16.074 0.261008 15.851C0.261008 12.9784 0.261008 10.1054 0.261008 7.23204C0.261008 6.71704 0.261008 6.20304 0.261008 5.68804C0.261008 5.59604 0.272008 5.54004 0.387008 5.54004C1.39767 5.54004 2.40834 5.54004 3.41901 5.54004C3.52701 5.54004 3.53901 5.59504 3.53901 5.68104C3.53901 6.71504 3.53901 7.74837 3.53901 8.78104C3.53901 9.4597 3.53901 10.138 3.53901 10.816L3.53601 10.818Z"
                                                        fill="#0087BD" />
                                                    <path
                                                        d="M1.33786e-05 2.209C0.00101838 1.83523 0.112533 1.47011 0.32053 1.15956C0.528526 0.849007 0.823714 0.606902 1.16896 0.463697C1.51421 0.320492 1.8941 0.282583 2.26083 0.354739C2.62757 0.426895 2.96478 0.605893 3.23005 0.869216C3.49531 1.13254 3.67678 1.46843 3.75162 1.83462C3.82647 2.20082 3.79135 2.58098 3.65068 2.92727C3.51002 3.27356 3.27009 3.57051 2.96107 3.78079C2.65206 3.99106 2.28776 4.10525 1.91401 4.109C1.66307 4.11178 1.41408 4.06464 1.18152 3.97032C0.948957 3.876 0.737475 3.73637 0.559369 3.55957C0.381264 3.38277 0.240092 3.17232 0.144064 2.94046C0.0480362 2.7086 -0.00093009 2.45995 1.33786e-05 2.209Z"
                                                        fill="#0087BD" />
                                                </g>
                                            </svg>
                                        </span>
                                        <span class="linkedin-span-text cta-font">Follow on Linkedin</span>
                                    </a>
                                </div>
                                <div>
                                    <a href="https://www.occamsadvisory.com/teams/maria-antonio" target="_blank"
                                        class="orange_button">
                                        <span class="btn-text-orange cta-font">Go to Bio Page
                                            <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                        {{-- nadeen  --}}

                        <div class="leader-slider-content">
                            <h1 class="heading-3">Nedeen Nasser</h1>
                            <h6 class="subheadline_medium">Corporate Counsel</h6>
                            <hr>
                            <p class="body-text-1">Nedeen brings a rare and refreshing wholistic approach to legal matters
                                for small businesses.
                                Through a synergistic emphasis on the union of tax intelligence, intellectual property, and
                                transactional legal practice, she seeks to create a proactive approach for her clients’
                                businesses. With expertise and insights across a wide array of agreements and corporate
                                documents for businesses including but not limited to agreements for advertising, writing
                                services, non-disclosure, licensing, and purchase & sales, Nedeen is the Swiss knife of
                                corporate law.</p>

                            <p class="body-text-1">Nedeen holds a Doctor of Law (JD) degree from Sandra Day O’Connor
                                College of Law at Arizona
                                State
                                University and a Bachelor’s Degree in Philosophy from University of California, Los Angeles
                                (UCLA). From her offices in Los Angeles Metropolitan, she serves her clients. Beyond her
                                work
                                hours, she loves to spend time with her parents and siblings’ families.</p>

                            <div class="leader-slider-content-cta">
                                <div>
                                    <a class="teams-linkedin-cta" href="https://www.linkedin.com/in/nedeen/"
                                        target="_blank">
                                        <span class="linkedin-span"> <svg xmlns="http://www.w3.org/2000/svg"
                                                width="16" height="17" viewBox="0 0 16 17" fill="none">
                                                <mask id="mask0_2404_874" style="mask-type:luminance"
                                                    maskUnits="userSpaceOnUse" x="0" y="0" width="16" height="17">
                                                    <path d="M15.794 0.312988H0V16.078H15.794V0.312988Z" fill="white" />
                                                </mask>
                                                <g mask="url(#mask0_2404_874)">
                                                    <path
                                                        d="M8.772 6.95797C8.79606 6.93139 8.81844 6.90334 8.839 6.87397C9.10497 6.44153 9.46746 6.07656 9.89807 5.80764C10.3287 5.53873 10.8157 5.37318 11.321 5.32397C12.1128 5.20836 12.921 5.29683 13.669 5.58097C14.1139 5.75461 14.5104 6.03267 14.8252 6.39172C15.1401 6.75076 15.364 7.18025 15.478 7.64397C15.6832 8.35533 15.7842 9.09265 15.778 9.83297C15.79 11.854 15.784 13.875 15.79 15.896C15.79 16.04 15.75 16.077 15.609 16.076C14.6357 16.07 13.6627 16.07 12.69 16.076C12.546 16.076 12.511 16.033 12.511 15.893C12.5163 14.115 12.5163 12.3373 12.511 10.56C12.5352 10.0202 12.4425 9.48153 12.239 8.98097C12.1494 8.77341 12.0074 8.59265 11.8271 8.45629C11.6467 8.31994 11.4341 8.23266 11.21 8.20297C10.8681 8.14087 10.5168 8.15315 10.18 8.23897C9.89038 8.31469 9.62738 8.46913 9.42016 8.68518C9.21294 8.90123 9.06959 9.17044 9.006 9.46297C8.88627 9.9403 8.83476 10.4322 8.853 10.924C8.853 12.58 8.853 14.236 8.853 15.892C8.853 16.075 8.85301 16.075 8.66801 16.075C7.69501 16.075 6.722 16.075 5.749 16.075C5.61 16.075 5.578 16.031 5.578 15.899C5.582 13.1203 5.582 10.3413 5.578 7.56197C5.578 6.94397 5.578 6.32697 5.578 5.70897C5.578 5.57297 5.61801 5.53497 5.75201 5.53497C6.69201 5.5403 7.63234 5.5403 8.57301 5.53497C8.68701 5.53497 8.73001 5.56597 8.72701 5.68497C8.72001 6.05397 8.72701 6.42397 8.72701 6.79397C8.72701 6.84297 8.727 6.89397 8.733 6.94097L8.769 6.95197"
                                                        fill="#0087BD" />
                                                    <path
                                                        d="M3.53601 10.818V15.885C3.53601 16.076 3.53601 16.074 3.34101 16.074H0.492008C0.215008 16.074 0.261008 16.074 0.261008 15.851C0.261008 12.9784 0.261008 10.1054 0.261008 7.23204C0.261008 6.71704 0.261008 6.20304 0.261008 5.68804C0.261008 5.59604 0.272008 5.54004 0.387008 5.54004C1.39767 5.54004 2.40834 5.54004 3.41901 5.54004C3.52701 5.54004 3.53901 5.59504 3.53901 5.68104C3.53901 6.71504 3.53901 7.74837 3.53901 8.78104C3.53901 9.4597 3.53901 10.138 3.53901 10.816L3.53601 10.818Z"
                                                        fill="#0087BD" />
                                                    <path
                                                        d="M1.33786e-05 2.209C0.00101838 1.83523 0.112533 1.47011 0.32053 1.15956C0.528526 0.849007 0.823714 0.606902 1.16896 0.463697C1.51421 0.320492 1.8941 0.282583 2.26083 0.354739C2.62757 0.426895 2.96478 0.605893 3.23005 0.869216C3.49531 1.13254 3.67678 1.46843 3.75162 1.83462C3.82647 2.20082 3.79135 2.58098 3.65068 2.92727C3.51002 3.27356 3.27009 3.57051 2.96107 3.78079C2.65206 3.99106 2.28776 4.10525 1.91401 4.109C1.66307 4.11178 1.41408 4.06464 1.18152 3.97032C0.948957 3.876 0.737475 3.73637 0.559369 3.55957C0.381264 3.38277 0.240092 3.17232 0.144064 2.94046C0.0480362 2.7086 -0.00093009 2.45995 1.33786e-05 2.209Z"
                                                        fill="#0087BD" />
                                                </g>
                                            </svg>
                                        </span>
                                        <span class="linkedin-span-text cta-font">Follow on Linkedin</span>
                                    </a>
                                </div>

                            </div>
                        </div>

                        {{-- Vardhaman  --}}

                        <div class="leader-slider-content">
                            <h1 class="heading-3">Vardhman Shah</h1>
                            <h6 class="subheadline_medium">COO (Chief Operating Officer)</h6>
                            <hr>
                            <p class="body-text-1">Vardhman has a successful record in converting concepts into results.
                                Across his stints in
                                heading business operations and a demonstrated history of working in the information
                                technology
                                and financial services industry, he has excelled in creating results while balancing
                                abstract
                                ideas from leadership and ground level challenges from rank and file.</p>

                            <p class="body-text-1">With exceptional skills in negotiation, customer acquisition, sales &
                                sales operations, and
                                customer satisfaction, Vardhman brings organized coherence to Occams’ execution support
                                team.
                                Vardhman holds a Post Graduate Diploma in Financial Market & Wealth Management from LN
                                College
                                of Management Studies in Mumbai. He spends time across Mumbai, India and Toronto, Canada.
                            </p>

                            <div class="leader-slider-content-cta">
                                <div>
                                    <a class="teams-linkedin-cta" href="https://www.linkedin.com/in/vardhmanshah/"
                                        target="_blank">
                                        <span class="linkedin-span"> <svg xmlns="http://www.w3.org/2000/svg"
                                                width="16" height="17" viewBox="0 0 16 17" fill="none">
                                                <mask id="mask0_2404_874" style="mask-type:luminance"
                                                    maskUnits="userSpaceOnUse" x="0" y="0" width="16" height="17">
                                                    <path d="M15.794 0.312988H0V16.078H15.794V0.312988Z" fill="white" />
                                                </mask>
                                                <g mask="url(#mask0_2404_874)">
                                                    <path
                                                        d="M8.772 6.95797C8.79606 6.93139 8.81844 6.90334 8.839 6.87397C9.10497 6.44153 9.46746 6.07656 9.89807 5.80764C10.3287 5.53873 10.8157 5.37318 11.321 5.32397C12.1128 5.20836 12.921 5.29683 13.669 5.58097C14.1139 5.75461 14.5104 6.03267 14.8252 6.39172C15.1401 6.75076 15.364 7.18025 15.478 7.64397C15.6832 8.35533 15.7842 9.09265 15.778 9.83297C15.79 11.854 15.784 13.875 15.79 15.896C15.79 16.04 15.75 16.077 15.609 16.076C14.6357 16.07 13.6627 16.07 12.69 16.076C12.546 16.076 12.511 16.033 12.511 15.893C12.5163 14.115 12.5163 12.3373 12.511 10.56C12.5352 10.0202 12.4425 9.48153 12.239 8.98097C12.1494 8.77341 12.0074 8.59265 11.8271 8.45629C11.6467 8.31994 11.4341 8.23266 11.21 8.20297C10.8681 8.14087 10.5168 8.15315 10.18 8.23897C9.89038 8.31469 9.62738 8.46913 9.42016 8.68518C9.21294 8.90123 9.06959 9.17044 9.006 9.46297C8.88627 9.9403 8.83476 10.4322 8.853 10.924C8.853 12.58 8.853 14.236 8.853 15.892C8.853 16.075 8.85301 16.075 8.66801 16.075C7.69501 16.075 6.722 16.075 5.749 16.075C5.61 16.075 5.578 16.031 5.578 15.899C5.582 13.1203 5.582 10.3413 5.578 7.56197C5.578 6.94397 5.578 6.32697 5.578 5.70897C5.578 5.57297 5.61801 5.53497 5.75201 5.53497C6.69201 5.5403 7.63234 5.5403 8.57301 5.53497C8.68701 5.53497 8.73001 5.56597 8.72701 5.68497C8.72001 6.05397 8.72701 6.42397 8.72701 6.79397C8.72701 6.84297 8.727 6.89397 8.733 6.94097L8.769 6.95197"
                                                        fill="#0087BD" />
                                                    <path
                                                        d="M3.53601 10.818V15.885C3.53601 16.076 3.53601 16.074 3.34101 16.074H0.492008C0.215008 16.074 0.261008 16.074 0.261008 15.851C0.261008 12.9784 0.261008 10.1054 0.261008 7.23204C0.261008 6.71704 0.261008 6.20304 0.261008 5.68804C0.261008 5.59604 0.272008 5.54004 0.387008 5.54004C1.39767 5.54004 2.40834 5.54004 3.41901 5.54004C3.52701 5.54004 3.53901 5.59504 3.53901 5.68104C3.53901 6.71504 3.53901 7.74837 3.53901 8.78104C3.53901 9.4597 3.53901 10.138 3.53901 10.816L3.53601 10.818Z"
                                                        fill="#0087BD" />
                                                    <path
                                                        d="M1.33786e-05 2.209C0.00101838 1.83523 0.112533 1.47011 0.32053 1.15956C0.528526 0.849007 0.823714 0.606902 1.16896 0.463697C1.51421 0.320492 1.8941 0.282583 2.26083 0.354739C2.62757 0.426895 2.96478 0.605893 3.23005 0.869216C3.49531 1.13254 3.67678 1.46843 3.75162 1.83462C3.82647 2.20082 3.79135 2.58098 3.65068 2.92727C3.51002 3.27356 3.27009 3.57051 2.96107 3.78079C2.65206 3.99106 2.28776 4.10525 1.91401 4.109C1.66307 4.11178 1.41408 4.06464 1.18152 3.97032C0.948957 3.876 0.737475 3.73637 0.559369 3.55957C0.381264 3.38277 0.240092 3.17232 0.144064 2.94046C0.0480362 2.7086 -0.00093009 2.45995 1.33786e-05 2.209Z"
                                                        fill="#0087BD" />
                                                </g>
                                            </svg>
                                        </span>
                                        <span class="linkedin-span-text cta-font">Follow on Linkedin</span>
                                    </a>
                                </div>
                                {{-- <div>
                                    <a href="https://www.occamsadvisory.com/teams/maria-antonio" target="_blank"
                                        class="orange_button">
                                        <span class="btn-text-orange">Go to Bio Page
                                            <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div> --}}
                            </div>
                        </div>

                        {{-- Llajaira Soto  --}}

                        <div class="leader-slider-content">
                            <h1 class="heading-3">Llajaira Soto</h1>
                            <h6 class="subheadline_medium">AVP - Client Success</h6>
                            <hr>
                            <p class="body-text-1">Llajaira is a seasoned professional with pedigree in financial services
                                and fin-tech
                                startups.
                                With decades in senior roles in Fraud Prevention, Risk Management and Operations, Llajaira
                                has
                                strong supervisory, investigative, and problem-solving skills. She has created and
                                documented
                                procedures and trained teams with impressive results</p>

                            <p class="body-text-1">Llajaira has an energetic personality that easily emanates across the
                                team. How effortlessly
                                she
                                executes projects while juggling a busy personal life. Her free time is typically spent with
                                her
                                family, church community and honing her merengue skills.</p>

                            <div class="leader-slider-content-cta">
                                <div>
                                    <a class="teams-linkedin-cta" href="https://www.linkedin.com/in/vardhmanshah/"
                                        target="_blank">
                                        <span class="linkedin-span"> <svg xmlns="http://www.w3.org/2000/svg"
                                                width="16" height="17" viewBox="0 0 16 17" fill="none">
                                                <mask id="mask0_2404_874" style="mask-type:luminance"
                                                    maskUnits="userSpaceOnUse" x="0" y="0" width="16" height="17">
                                                    <path d="M15.794 0.312988H0V16.078H15.794V0.312988Z" fill="white" />
                                                </mask>
                                                <g mask="url(#mask0_2404_874)">
                                                    <path
                                                        d="M8.772 6.95797C8.79606 6.93139 8.81844 6.90334 8.839 6.87397C9.10497 6.44153 9.46746 6.07656 9.89807 5.80764C10.3287 5.53873 10.8157 5.37318 11.321 5.32397C12.1128 5.20836 12.921 5.29683 13.669 5.58097C14.1139 5.75461 14.5104 6.03267 14.8252 6.39172C15.1401 6.75076 15.364 7.18025 15.478 7.64397C15.6832 8.35533 15.7842 9.09265 15.778 9.83297C15.79 11.854 15.784 13.875 15.79 15.896C15.79 16.04 15.75 16.077 15.609 16.076C14.6357 16.07 13.6627 16.07 12.69 16.076C12.546 16.076 12.511 16.033 12.511 15.893C12.5163 14.115 12.5163 12.3373 12.511 10.56C12.5352 10.0202 12.4425 9.48153 12.239 8.98097C12.1494 8.77341 12.0074 8.59265 11.8271 8.45629C11.6467 8.31994 11.4341 8.23266 11.21 8.20297C10.8681 8.14087 10.5168 8.15315 10.18 8.23897C9.89038 8.31469 9.62738 8.46913 9.42016 8.68518C9.21294 8.90123 9.06959 9.17044 9.006 9.46297C8.88627 9.9403 8.83476 10.4322 8.853 10.924C8.853 12.58 8.853 14.236 8.853 15.892C8.853 16.075 8.85301 16.075 8.66801 16.075C7.69501 16.075 6.722 16.075 5.749 16.075C5.61 16.075 5.578 16.031 5.578 15.899C5.582 13.1203 5.582 10.3413 5.578 7.56197C5.578 6.94397 5.578 6.32697 5.578 5.70897C5.578 5.57297 5.61801 5.53497 5.75201 5.53497C6.69201 5.5403 7.63234 5.5403 8.57301 5.53497C8.68701 5.53497 8.73001 5.56597 8.72701 5.68497C8.72001 6.05397 8.72701 6.42397 8.72701 6.79397C8.72701 6.84297 8.727 6.89397 8.733 6.94097L8.769 6.95197"
                                                        fill="#0087BD" />
                                                    <path
                                                        d="M3.53601 10.818V15.885C3.53601 16.076 3.53601 16.074 3.34101 16.074H0.492008C0.215008 16.074 0.261008 16.074 0.261008 15.851C0.261008 12.9784 0.261008 10.1054 0.261008 7.23204C0.261008 6.71704 0.261008 6.20304 0.261008 5.68804C0.261008 5.59604 0.272008 5.54004 0.387008 5.54004C1.39767 5.54004 2.40834 5.54004 3.41901 5.54004C3.52701 5.54004 3.53901 5.59504 3.53901 5.68104C3.53901 6.71504 3.53901 7.74837 3.53901 8.78104C3.53901 9.4597 3.53901 10.138 3.53901 10.816L3.53601 10.818Z"
                                                        fill="#0087BD" />
                                                    <path
                                                        d="M1.33786e-05 2.209C0.00101838 1.83523 0.112533 1.47011 0.32053 1.15956C0.528526 0.849007 0.823714 0.606902 1.16896 0.463697C1.51421 0.320492 1.8941 0.282583 2.26083 0.354739C2.62757 0.426895 2.96478 0.605893 3.23005 0.869216C3.49531 1.13254 3.67678 1.46843 3.75162 1.83462C3.82647 2.20082 3.79135 2.58098 3.65068 2.92727C3.51002 3.27356 3.27009 3.57051 2.96107 3.78079C2.65206 3.99106 2.28776 4.10525 1.91401 4.109C1.66307 4.11178 1.41408 4.06464 1.18152 3.97032C0.948957 3.876 0.737475 3.73637 0.559369 3.55957C0.381264 3.38277 0.240092 3.17232 0.144064 2.94046C0.0480362 2.7086 -0.00093009 2.45995 1.33786e-05 2.209Z"
                                                        fill="#0087BD" />
                                                </g>
                                            </svg>
                                        </span>
                                        <span class="linkedin-span-text cta-font">Follow on Linkedin</span>
                                    </a>
                                </div>
                                {{-- <div>
                                    <a href="https://www.occamsadvisory.com/teams/maria-antonio" target="_blank"
                                        class="orange_button">
                                        <span class="btn-text-orange">Go to Bio Page
                                            <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div> --}}
                            </div>
                        </div>

                        {{-- Rajat  --}}

                        <div class="leader-slider-content">
                            <h1 class="heading-3">Rajat Garg</h1>
                            <h6 class="subheadline_medium">CAO (Chief Administrative Officer)</h6>
                            <hr>
                            <p class="body-text-1">Rajat is an associate member of Institute of Chartered Accountant of
                                India with invaluable
                                experience in financial reporting and accounting across a range of industries. He has worked
                                with several start-ups and steered them to superior compliance and financial management.
                                Rajat
                                has invaluable experience of providing professional advice in strategic sectors such as
                                financial reporting, taxation and auditing, accounting, and corporate finance.</p>

                            <p class="body-text-1">At Occams, Rajat oversees tax advisory and accounting. He has led the
                                evolution of Tax
                                Advisory
                                practice at Occams and empowered its growth. Rajat allocates his time between National
                                Capital
                                Region in India and Occams offices in United States. In addition to his interest in sports,
                                Rajat also is an aspiring food entrepreneur with ideas that could revolutionize culinary
                                experience for foodies.</p>
                            <div class="leader-slider-content-cta">
                                <div>
                                    <a class="teams-linkedin-cta"
                                        href="https://www.linkedin.com/in/ca-rajat-garg-273a5a101/" target="_blank">
                                        <span class="linkedin-span"> <svg xmlns="http://www.w3.org/2000/svg"
                                                width="16" height="17" viewBox="0 0 16 17" fill="none">
                                                <mask id="mask0_2404_874" style="mask-type:luminance"
                                                    maskUnits="userSpaceOnUse" x="0" y="0" width="16" height="17">
                                                    <path d="M15.794 0.312988H0V16.078H15.794V0.312988Z" fill="white" />
                                                </mask>
                                                <g mask="url(#mask0_2404_874)">
                                                    <path
                                                        d="M8.772 6.95797C8.79606 6.93139 8.81844 6.90334 8.839 6.87397C9.10497 6.44153 9.46746 6.07656 9.89807 5.80764C10.3287 5.53873 10.8157 5.37318 11.321 5.32397C12.1128 5.20836 12.921 5.29683 13.669 5.58097C14.1139 5.75461 14.5104 6.03267 14.8252 6.39172C15.1401 6.75076 15.364 7.18025 15.478 7.64397C15.6832 8.35533 15.7842 9.09265 15.778 9.83297C15.79 11.854 15.784 13.875 15.79 15.896C15.79 16.04 15.75 16.077 15.609 16.076C14.6357 16.07 13.6627 16.07 12.69 16.076C12.546 16.076 12.511 16.033 12.511 15.893C12.5163 14.115 12.5163 12.3373 12.511 10.56C12.5352 10.0202 12.4425 9.48153 12.239 8.98097C12.1494 8.77341 12.0074 8.59265 11.8271 8.45629C11.6467 8.31994 11.4341 8.23266 11.21 8.20297C10.8681 8.14087 10.5168 8.15315 10.18 8.23897C9.89038 8.31469 9.62738 8.46913 9.42016 8.68518C9.21294 8.90123 9.06959 9.17044 9.006 9.46297C8.88627 9.9403 8.83476 10.4322 8.853 10.924C8.853 12.58 8.853 14.236 8.853 15.892C8.853 16.075 8.85301 16.075 8.66801 16.075C7.69501 16.075 6.722 16.075 5.749 16.075C5.61 16.075 5.578 16.031 5.578 15.899C5.582 13.1203 5.582 10.3413 5.578 7.56197C5.578 6.94397 5.578 6.32697 5.578 5.70897C5.578 5.57297 5.61801 5.53497 5.75201 5.53497C6.69201 5.5403 7.63234 5.5403 8.57301 5.53497C8.68701 5.53497 8.73001 5.56597 8.72701 5.68497C8.72001 6.05397 8.72701 6.42397 8.72701 6.79397C8.72701 6.84297 8.727 6.89397 8.733 6.94097L8.769 6.95197"
                                                        fill="#0087BD" />
                                                    <path
                                                        d="M3.53601 10.818V15.885C3.53601 16.076 3.53601 16.074 3.34101 16.074H0.492008C0.215008 16.074 0.261008 16.074 0.261008 15.851C0.261008 12.9784 0.261008 10.1054 0.261008 7.23204C0.261008 6.71704 0.261008 6.20304 0.261008 5.68804C0.261008 5.59604 0.272008 5.54004 0.387008 5.54004C1.39767 5.54004 2.40834 5.54004 3.41901 5.54004C3.52701 5.54004 3.53901 5.59504 3.53901 5.68104C3.53901 6.71504 3.53901 7.74837 3.53901 8.78104C3.53901 9.4597 3.53901 10.138 3.53901 10.816L3.53601 10.818Z"
                                                        fill="#0087BD" />
                                                    <path
                                                        d="M1.33786e-05 2.209C0.00101838 1.83523 0.112533 1.47011 0.32053 1.15956C0.528526 0.849007 0.823714 0.606902 1.16896 0.463697C1.51421 0.320492 1.8941 0.282583 2.26083 0.354739C2.62757 0.426895 2.96478 0.605893 3.23005 0.869216C3.49531 1.13254 3.67678 1.46843 3.75162 1.83462C3.82647 2.20082 3.79135 2.58098 3.65068 2.92727C3.51002 3.27356 3.27009 3.57051 2.96107 3.78079C2.65206 3.99106 2.28776 4.10525 1.91401 4.109C1.66307 4.11178 1.41408 4.06464 1.18152 3.97032C0.948957 3.876 0.737475 3.73637 0.559369 3.55957C0.381264 3.38277 0.240092 3.17232 0.144064 2.94046C0.0480362 2.7086 -0.00093009 2.45995 1.33786e-05 2.209Z"
                                                        fill="#0087BD" />
                                                </g>
                                            </svg>
                                        </span>
                                        <span class="linkedin-span-text cta-font">Follow on Linkedin</span>
                                    </a>
                                </div>

                                <div>
                                    <a href="https://www.occamsadvisory.com/teams/rajat-garg" target="_blank"
                                        class="orange_button">
                                        <span class="btn-text-orange cta-font">Go to Bio Page
                                            <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>

                        </div>



                        {{-- Nitin Aggarwal  --}}

                        <div class="leader-slider-content">

                            <h1 class="heading-3">Nitin Aggarwal</h1>
                            <h6 class="subheadline_medium">CEO – India</h6>
                            <hr>
                            <p class="body-text-1">Nitin Aggarwal is the Chief Operating Officer of Occams Advisory in
                                India and he runs the
                                large
                                team of professionals who deliver exceptional services to Occams US based clients. In this
                                role,
                                Nitin has created immense value for the clients.</p>

                            <p class="body-text-1">Previously, Nitin co-founded 247 Experts in 2012 and served as the
                                company’s CEO between 2012
                                and
                                2015. During his tenure, the company grew to become a major player in digital marketing,
                                support
                                services, mobile application clients across all continents. Nitin was responsible for
                                setting
                                247’s strategic direction and spearheading its international operations and in digital
                                marketing, mobile applications and IT support. Prior to founding 247 Experts, Nitin worked
                                as a
                                digital marketing consultant, based out of New Delhi & Dehradun, India. He has been a
                                recognized
                                leader in affiliate marketing.</p>

                            <p class="body-text-1">Nitin holds a Bachelor of Technology degree from IIT, Allahabad.</p>
                            <div class="leader-slider-content-cta">
                                <div>
                                    <a class="teams-linkedin-cta" href="https://www.linkedin.com/in/sonitin-aggarwal/"
                                        target="_blank">
                                        <span class="linkedin-span"> <svg xmlns="http://www.w3.org/2000/svg"
                                                width="16" height="17" viewBox="0 0 16 17" fill="none">
                                                <mask id="mask0_2404_874" style="mask-type:luminance"
                                                    maskUnits="userSpaceOnUse" x="0" y="0" width="16" height="17">
                                                    <path d="M15.794 0.312988H0V16.078H15.794V0.312988Z" fill="white" />
                                                </mask>
                                                <g mask="url(#mask0_2404_874)">
                                                    <path
                                                        d="M8.772 6.95797C8.79606 6.93139 8.81844 6.90334 8.839 6.87397C9.10497 6.44153 9.46746 6.07656 9.89807 5.80764C10.3287 5.53873 10.8157 5.37318 11.321 5.32397C12.1128 5.20836 12.921 5.29683 13.669 5.58097C14.1139 5.75461 14.5104 6.03267 14.8252 6.39172C15.1401 6.75076 15.364 7.18025 15.478 7.64397C15.6832 8.35533 15.7842 9.09265 15.778 9.83297C15.79 11.854 15.784 13.875 15.79 15.896C15.79 16.04 15.75 16.077 15.609 16.076C14.6357 16.07 13.6627 16.07 12.69 16.076C12.546 16.076 12.511 16.033 12.511 15.893C12.5163 14.115 12.5163 12.3373 12.511 10.56C12.5352 10.0202 12.4425 9.48153 12.239 8.98097C12.1494 8.77341 12.0074 8.59265 11.8271 8.45629C11.6467 8.31994 11.4341 8.23266 11.21 8.20297C10.8681 8.14087 10.5168 8.15315 10.18 8.23897C9.89038 8.31469 9.62738 8.46913 9.42016 8.68518C9.21294 8.90123 9.06959 9.17044 9.006 9.46297C8.88627 9.9403 8.83476 10.4322 8.853 10.924C8.853 12.58 8.853 14.236 8.853 15.892C8.853 16.075 8.85301 16.075 8.66801 16.075C7.69501 16.075 6.722 16.075 5.749 16.075C5.61 16.075 5.578 16.031 5.578 15.899C5.582 13.1203 5.582 10.3413 5.578 7.56197C5.578 6.94397 5.578 6.32697 5.578 5.70897C5.578 5.57297 5.61801 5.53497 5.75201 5.53497C6.69201 5.5403 7.63234 5.5403 8.57301 5.53497C8.68701 5.53497 8.73001 5.56597 8.72701 5.68497C8.72001 6.05397 8.72701 6.42397 8.72701 6.79397C8.72701 6.84297 8.727 6.89397 8.733 6.94097L8.769 6.95197"
                                                        fill="#0087BD" />
                                                    <path
                                                        d="M3.53601 10.818V15.885C3.53601 16.076 3.53601 16.074 3.34101 16.074H0.492008C0.215008 16.074 0.261008 16.074 0.261008 15.851C0.261008 12.9784 0.261008 10.1054 0.261008 7.23204C0.261008 6.71704 0.261008 6.20304 0.261008 5.68804C0.261008 5.59604 0.272008 5.54004 0.387008 5.54004C1.39767 5.54004 2.40834 5.54004 3.41901 5.54004C3.52701 5.54004 3.53901 5.59504 3.53901 5.68104C3.53901 6.71504 3.53901 7.74837 3.53901 8.78104C3.53901 9.4597 3.53901 10.138 3.53901 10.816L3.53601 10.818Z"
                                                        fill="#0087BD" />
                                                    <path
                                                        d="M1.33786e-05 2.209C0.00101838 1.83523 0.112533 1.47011 0.32053 1.15956C0.528526 0.849007 0.823714 0.606902 1.16896 0.463697C1.51421 0.320492 1.8941 0.282583 2.26083 0.354739C2.62757 0.426895 2.96478 0.605893 3.23005 0.869216C3.49531 1.13254 3.67678 1.46843 3.75162 1.83462C3.82647 2.20082 3.79135 2.58098 3.65068 2.92727C3.51002 3.27356 3.27009 3.57051 2.96107 3.78079C2.65206 3.99106 2.28776 4.10525 1.91401 4.109C1.66307 4.11178 1.41408 4.06464 1.18152 3.97032C0.948957 3.876 0.737475 3.73637 0.559369 3.55957C0.381264 3.38277 0.240092 3.17232 0.144064 2.94046C0.0480362 2.7086 -0.00093009 2.45995 1.33786e-05 2.209Z"
                                                        fill="#0087BD" />
                                                </g>
                                            </svg>
                                        </span>
                                        <span class="linkedin-span-text">Follow on Linkedin</span>
                                    </a>
                                </div>

                                <div>
                                    <a href="https://www.occamsadvisory.com/teams/nitin-aggarwal" target="_blank"
                                        class="orange_button">
                                        <span class="btn-text-orange cta-font">Go to Bio Page
                                            <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>

                        </div>

                        {{-- priyanka-bathwal  --}}

                        <div class="leader-slider-content">
                            <h1 class="heading-3">Priyanka Bathwal</h1>
                            <h6 class="subheadline_medium">VP – Tax Advisory</h6>
                            <hr>
                            <p class="body-text-1">Priyanka is a Certified Public Accountant and a Chartered Accountant.
                                She also holds a
                                postgraduate degree in Commerce. She works as a Tax Advisor at Occams and helps businesses
                                with
                                ever-growing filing requirements and proper tax planning to help save taxes and claim
                                refunds.
                                She believes the right advice can help businesses save a lot of money and effort. Priyanka
                                has
                                worked as a partner in a professional firm where she gained experience in taxation,
                                auditing,
                                accounting, and regulation. One day she wants to be The Secretary of The US Department of
                                Treasury.</p>

                            <p class="body-text-1">Priyanka is a caring wife and a mom to an adorable daughter, with whom
                                she loves to draw and
                                paint. Her creative mind encouraged her to get a diploma in Fashion Technology. She is a
                                spiritual person who values culture and practices meditation.</p>
                            <div class="leader-slider-content-cta">
                                <div>
                                    <a class="teams-linkedin-cta"
                                        href="https://www.linkedin.com/in/priyanka-bathwal-54708365/" target="_blank">
                                        <span class="linkedin-span"> <svg xmlns="http://www.w3.org/2000/svg"
                                                width="16" height="17" viewBox="0 0 16 17" fill="none">
                                                <mask id="mask0_2404_874" style="mask-type:luminance"
                                                    maskUnits="userSpaceOnUse" x="0" y="0" width="16" height="17">
                                                    <path d="M15.794 0.312988H0V16.078H15.794V0.312988Z" fill="white" />
                                                </mask>
                                                <g mask="url(#mask0_2404_874)">
                                                    <path
                                                        d="M8.772 6.95797C8.79606 6.93139 8.81844 6.90334 8.839 6.87397C9.10497 6.44153 9.46746 6.07656 9.89807 5.80764C10.3287 5.53873 10.8157 5.37318 11.321 5.32397C12.1128 5.20836 12.921 5.29683 13.669 5.58097C14.1139 5.75461 14.5104 6.03267 14.8252 6.39172C15.1401 6.75076 15.364 7.18025 15.478 7.64397C15.6832 8.35533 15.7842 9.09265 15.778 9.83297C15.79 11.854 15.784 13.875 15.79 15.896C15.79 16.04 15.75 16.077 15.609 16.076C14.6357 16.07 13.6627 16.07 12.69 16.076C12.546 16.076 12.511 16.033 12.511 15.893C12.5163 14.115 12.5163 12.3373 12.511 10.56C12.5352 10.0202 12.4425 9.48153 12.239 8.98097C12.1494 8.77341 12.0074 8.59265 11.8271 8.45629C11.6467 8.31994 11.4341 8.23266 11.21 8.20297C10.8681 8.14087 10.5168 8.15315 10.18 8.23897C9.89038 8.31469 9.62738 8.46913 9.42016 8.68518C9.21294 8.90123 9.06959 9.17044 9.006 9.46297C8.88627 9.9403 8.83476 10.4322 8.853 10.924C8.853 12.58 8.853 14.236 8.853 15.892C8.853 16.075 8.85301 16.075 8.66801 16.075C7.69501 16.075 6.722 16.075 5.749 16.075C5.61 16.075 5.578 16.031 5.578 15.899C5.582 13.1203 5.582 10.3413 5.578 7.56197C5.578 6.94397 5.578 6.32697 5.578 5.70897C5.578 5.57297 5.61801 5.53497 5.75201 5.53497C6.69201 5.5403 7.63234 5.5403 8.57301 5.53497C8.68701 5.53497 8.73001 5.56597 8.72701 5.68497C8.72001 6.05397 8.72701 6.42397 8.72701 6.79397C8.72701 6.84297 8.727 6.89397 8.733 6.94097L8.769 6.95197"
                                                        fill="#0087BD" />
                                                    <path
                                                        d="M3.53601 10.818V15.885C3.53601 16.076 3.53601 16.074 3.34101 16.074H0.492008C0.215008 16.074 0.261008 16.074 0.261008 15.851C0.261008 12.9784 0.261008 10.1054 0.261008 7.23204C0.261008 6.71704 0.261008 6.20304 0.261008 5.68804C0.261008 5.59604 0.272008 5.54004 0.387008 5.54004C1.39767 5.54004 2.40834 5.54004 3.41901 5.54004C3.52701 5.54004 3.53901 5.59504 3.53901 5.68104C3.53901 6.71504 3.53901 7.74837 3.53901 8.78104C3.53901 9.4597 3.53901 10.138 3.53901 10.816L3.53601 10.818Z"
                                                        fill="#0087BD" />
                                                    <path
                                                        d="M1.33786e-05 2.209C0.00101838 1.83523 0.112533 1.47011 0.32053 1.15956C0.528526 0.849007 0.823714 0.606902 1.16896 0.463697C1.51421 0.320492 1.8941 0.282583 2.26083 0.354739C2.62757 0.426895 2.96478 0.605893 3.23005 0.869216C3.49531 1.13254 3.67678 1.46843 3.75162 1.83462C3.82647 2.20082 3.79135 2.58098 3.65068 2.92727C3.51002 3.27356 3.27009 3.57051 2.96107 3.78079C2.65206 3.99106 2.28776 4.10525 1.91401 4.109C1.66307 4.11178 1.41408 4.06464 1.18152 3.97032C0.948957 3.876 0.737475 3.73637 0.559369 3.55957C0.381264 3.38277 0.240092 3.17232 0.144064 2.94046C0.0480362 2.7086 -0.00093009 2.45995 1.33786e-05 2.209Z"
                                                        fill="#0087BD" />
                                                </g>
                                            </svg>
                                        </span>
                                        <span class="linkedin-span-text cta-font">Follow on Linkedin</span>
                                    </a>
                                </div>

                                <div>
                                    <a href="https://www.occamsadvisory.com/teams/priyanka-bathwal" target="_blank"
                                        class="orange_button">
                                        <span class="btn-text-orange cta-font">Go to Bio Page
                                            <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>

                        </div>


                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="spacing"></div>
    {{-- explore teams section  --}}

    <section class="section" id="explore-teams">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="explore-teams-head text-center mb-5">
                        <h1 class="heading-3">
                            <span class="new-color">Explore Team</span>
                        </h1>
                    </div>
                </div>
            </div>
        </div>

        <div class="container">
            <div class="row" style="row-gap:30px;">
                <div class="col-md-6 col-lg-4 col-xs-12 col-sm-12">
                    <div class="leader-catg-card">
                        <a href="{{ url('/our-team/slat') }}" target="_blank">
                            <h1 class="subheadline_medium">Strategic Leadership & Articulate Thinking (SLAT)</h1>
                            <p class="body-text-1">This is the top-level leadership group responsible for setting the
                                strategic
                                direction of the
                                organization. They articulate the vision and mission of the organization and ensure that all
                                groups
                                align with this strategic direction in belief and execution.</p>

                        </a>
                        <div>
                            <a href="{{ url('/our-team/slat') }}" target="_blank" class="orange_button"><span
                                    class="btn-text-orange cta-font">View Members<i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 col-xs-12 col-sm-12">
                    <div class="leader-catg-card">
                        <a href="{{ url('/our-team/labs') }}" target="_blank">
                            <h1 class="subheadline_medium">Leadership Advisory Board for Scalability <br> (LABS)</h1>
                            <p class="body-text-1">LABS advises the SLAT on highest organizational priorities and
                                continuously
                                changing regulatory,
                                technological, and economic landscape. They provide insights and recommendations on how to
                                scale
                                the
                                organization effectively and efIiciently.</p>
                        </a>
                        <div>
                            <a href="{{ url('/our-team/labs') }}" target="_blank" class="orange_button"><span
                                    class="btn-text-orange cta-font">View Members<i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 col-xs-12 col-sm-12">
                    <div class="leader-catg-card">
                        <a href="{{ url('/our-team/mets') }}" target="_blank">
                            <h1 class="subheadline_medium">Management, Execution, and Tactical Scalability (METS)</h1>
                            <p class="body-text-1">This group is responsible for the dayto-day management of the
                                organization.
                                They execute the
                                strategies
                                set by the SLAT and advised by the LABS. They also handle tactical scalability, ensuring
                                that
                                the
                                organization can adapt and scale in response to changes in the business environment.</p>
                        </a>
                        <div>
                            <a href="{{ url('/our-team/mets') }}" target="_blank" class="orange_button"><span
                                    class="btn-text-orange cta-font">View Members<i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 col-xs-12 col-sm-12 ">
                    <div class="leader-catg-card">
                        <a href="{{ url('/our-team/step') }}" target="_blank">
                            <h1 class="subheadline_medium">Scalability, Technology, Efficiency & Productivity (STEP)</h1>
                            <p class="body-text-1">This group focuses on the technological aspects of scalability agenda.
                                They
                                work on improving ef
                                eficiency and productivity leveraging most effective and advanced technological adoption
                                across
                                aspects of the organization.</p>
                        </a>
                        <div>
                            <a href="{{ url('/our-team/step') }}" target="_blank" class="orange_button"><span
                                    class="btn-text-orange cta-font">View Members<i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 col-xs-12 col-sm-12">
                    <div class="leader-catg-card">
                        <a href="{{ url('/our-team/core') }}" target="_blank">
                            <h1 class="subheadline_medium">Client Origination & Relationship Enhancement (CORE)</h1>
                            <p class="body-text-1">CORE is responsible for client acquisition and relationship management.
                                They
                                work on originating
                                new
                                client relationships and enhancing existing ones. This includes establishing and following
                                methodology
                                to capture, measure and enhance client experience journey.</p>
                        </a>
                        <div>
                            <a href="{{ url('/our-team/core') }}" target="_blank" class="orange_button"><span
                                    class="btn-text-orange cta-font">View Members<i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 col-xs-12 col-sm-12">
                    <div class="leader-catg-card">
                        <a href="{{ url('/our-team/care') }}" target="_blank">
                            <h1 class="subheadline_medium">Channel Affiliate Recruiting & Engagement (CARE)</h1>
                            <p class="body-text-1">This group focuses on the technological aspects of scalability agenda.
                                They
                                work on improving
                                efficiency
                                and productivity leveraging most effective and advanced technological adoption across
                                aspects of
                                the
                                organization.</p>
                        </a>
                        <div>
                            <a href="{{ url('/our-team/care') }}" target="_blank" class="orange_button"><span
                                    class="btn-text-orange cta-font">View Members<i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 col-xs-12 col-sm-12">
                    <div class="leader-catg-card">
                        <a href="{{ url('/our-team/bmap') }}" target="_blank">
                            <h1 class="subheadline_medium">Branding, Marketing Acumen and Performance (BMAP)</h1>
                            <p class="body-text-1">BMAP at Occams is dedicated to driving brand equity and marketing
                                excellence.
                                Our integrated approach combines immersive design, strategic media utilization, and targeted
                                distribution networks with insightful market analysis to enhance brand performance and
                                business
                                growth.</p>
                        </a>
                        <div>
                            <a href="{{ url('/our-team/bmap') }}" target="_blank" class="orange_button"><span
                                    class="btn-text-orange cta-font">View Members<i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 col-xs-12 col-sm-12">
                    <div class="leader-catg-card">
                        <a href="{{ url('/our-team/grid') }}" target="_blank">
                            <h1 class="subheadline_medium">Technology, Operations, Automation and Digitization (TOAD)</h1>
                            <p class="body-text-1">Occams Advisory's TOAD team enhances efficiency through advanced tech
                                integration, optimizing operations, and driving automation and digitization for business
                                growth.
                            </p>
                        </a>
                        <div>
                            <a href="{{ url('/our-team/grid') }}" target="_blank" class="orange_button"><span
                                    class="btn-text-orange cta-font">View Members<i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 col-xs-12 col-sm-12">
                    <div class="leader-catg-card">
                        <a href="{{ url('/our-team/farl') }}" target="_blank">
                            <h1 class="subheadline_medium">Finance, Accounting, Risk & Legal <br> (FARL)</h1>
                            <p class="body-text-1">The FARL division at Occam's Advisory consists of dedicated
                                professionals in
                                finance, risk management, accounting, and legal, ensuring operational excellence and propel
                                business success.</p>
                        </a>
                        <div>
                            <a href="{{ url('/our-team/farl') }}" target="_blank" class="orange_button"><span
                                    class="btn-text-orange cta-font">View Members<i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <div class="spacing"></div>
    {{-- awards started  --}}
    <section class="section" id="awards">
        <x-web.sticker />
    </section>
    {{-- awards ended  --}}
    <div class="spacing"></div>

    {{-- client testimonial section  --}}
    <section class="section" id="emp-testimonial">
        <x-web.employee-testimonial />
    </section>

    {{-- client testimoial section ended  --}}
    <div class="spacing"></div>

    {{-- blog section  --}}

    <section class="section" id="deep-blog">
        <x-web.deep-blog />
    </section>

    {{-- <div class="spacing"></div> --}}

    {{-- event section  --}}

    <section class="section" id="events-box">
        <x-web.event />
    </section>


    {{-- blog section ended  --}}
    <div class="spacing"></div>
    <x-help />
    <x-web.v1-teams-popup :authors="$authors" />

@stop

@push('bottom_script')
    {{-- animation script  --}}
    <script src="https://cdn.jsdelivr.net/npm/animejs"></script> <!-- Include Anime.js -->
    <script src="../assets/js/website-animation.js"></script>
    <script>
        const container = document.querySelector('.main-container')
        for (var i = 0; i <= 100; i++) {
            const block = document.createElement('div');
            var containerWidth = container.clientWidth;
            var containerHeight = container.clientHeight;
            block.classList.add('block');
            container.appendChild(block)
        }

        function animateblock() {
            anime({
                targets: '.block',
                translateX: function() {
                    return anime.random(-containerWidth, containerWidth)
                },
                translateY: function() {
                    return anime.random(-containerHeight, containerHeight)
                },
                scale: function() {
                    return anime.random(1, 2)
                },

                // easing: 'easeOutElastic(amplitude, period)',
                // easing: 'easeInOutQuad',
                easing: 'linear',
                duration: 5000,
                delay: anime.stagger(10),
                complete: animateblock,
            })
        }
        animateblock()
    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/wow/1.1.2/wow.min.js"
        integrity="sha512-Eak/29OTpb36LLo2r47IpVzPBLXnAMPAVypbSZiZ4Qkf8p/7S/XRG5xp7OKWPPYfJT6metI+IORkR5G8F900+g=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
        new WOW().init();
    </script>

    <script>
        $(document).ready(function() {
            $('.left-slide').slick({
                slidesToShow: 1,
                slidesToScroll: 1,
                autoplay: true,
                arrows: false,
                fade: true,
                cssEase: 'linear',
                autoplaySpeed: 5000,
                asNavFor: '.right-slide' // Synchronize with the right-slider
            });

            $('.right-slide').slick({
                slidesToShow: 1,
                slidesToScroll: 1,
                asNavFor: '.left-slide',
                arrows: true,
                dots: false,
                prevArrow: '<button type="button" class="slick-prev"><i class="fa-solid fa-arrow-left"></i></button>',
                nextArrow: '<button type="button" class="slick-next"><i class="fa-solid fa-arrow-right"></i></button>',
                fade: true,
                asNavFor: '.left-slide'
            });
        });
    </script>

    <script type="text/javascript">
        $('.team_slick-carousel').slick({
            infinite: true,
            slidesToShow: 1,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 2000,
            cssEase: 'ease-in',
            arrows: false, // Adds arrows to sides of slider
            dots: true // Adds the dots on the bottom
        });
        $(".team_slider").slick({
            slidesToShow: 1,
            infinite: true,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 5000,
            // dots: true,
            arrows: true,
            fade: true,
            cssEase: 'linear',
        }).slickAnimation();
    </script>
    <script>
        $(document).ready(function() {
            $('.slick-prev, .slick-next').on('click', function() {
                // Add a class to the button when clicked
                $(this).addClass('clicked');
            });
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var elements = document.getElementsByClassName('four-line');
            for (var i = 0; i < elements.length; i++) {
                var element = elements[i];
                // Check if the content has less than 4 lines
                if (element.offsetHeight / parseFloat(getComputedStyle(element).lineHeight) <= 4) {
                    // Add empty lines to maintain the height
                    for (var j = 0; j < 4 - (element.offsetHeight / parseFloat(getComputedStyle(element)
                            .lineHeight)); j++) {
                        var line = document.createElement('div');
                        line.innerHTML = '&nbsp;'; // Add a non-breaking space
                        element.appendChild(line);
                    }
                }
            }
        });
    </script>

    {{-- transparent menu js  --}}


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

    {{-- sticky sub navbar  --}}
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
@endpush
