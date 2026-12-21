@extends('layouts.new-layout')

@section('title', '')

@section('meta_description', '')

@section('meta_keywords', '')

@push('top_css')
    {{-- transparent menu css  --}}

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
            background: radial-gradient(102.18% 96.64% at 100% 69.17%, #CDEFFF 0%, #FBFBFB 100%) !important;
            padding-top: 8rem;
            padding-bottom: 3rem;
        }

        .teams-details-banner-img img {
            width: 100%;
            max-width: 352px;
            border-radius: 38px;
        }


        .teams-dtal-head {
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .teams-dtal-head h1 {
            color: #000000;
            margin-bottom: 1px;
        }

        .teams-dtal-head h2 {
            color: #F36B21 !important;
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

        .fa-linkedin {
            position: relative;
            top: 1px;

        }

        .left-side-deatils h1 {
            color: #FF6A00;
            text-align: left;
        }

        .right-side-details h1 {
            color: #FF6A00;
            text-align: left;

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
            color: #000000;
            padding: 0;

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
            height: 84px;
            display: block;
            background-color: #C5C5C5;
            position: absolute;
            left: -17px;
            top: 35px;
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
            top: 24px;
            margin-left: -23px;
            border: 3px solid #FFDDC5;
        }

        .verticl-line {
            padding-left: 20px;
        }

        .verticl-line h5 {
            color: #000000;
            margin: unset;

        }

        .verticl-line p {
            color: #000000;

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
            flex-wrap: wrap;
        }

        .ext-publi {
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            gap: 20px;
        }



        @media screen and (max-width: 767.98px) {
            .teams-dtal-head {
               align-items: flex-start;
            }

            .cta-box {
                justify-content: center;
            }

            .mob-space-team-dtl {
                min-height: auto;
            }

            .teams-details-banner {
                padding-top: 7.5rem;
                padding-bottom: 3rem;
            }

            .right-side-details p {
                font-size: 1rem;
                line-height: 1.75;
            }

            .p-focus,
            .edu {
                margin-top: 40px;
            }

        }
    </style>
@endpush

@section('content')
    <section class="teams-details-banner">
        <div class="container">
            <div class="row align-items-center g-5 mob-space-team-dtl">
                <div class="col-lg-5 col-md-6 col-12 text-center text-md-start teams-details-banner-img">
                    <img
                        class="img-fluid"
                        src="{{ asset($author['author_image']) }}"
                        alt="{{ $author['name'] }}"
                    >

                </div>
                <div class="col-lg-7 col-md-6 col-12 teams-dtal-head text-center text-md-start">
                    <h1 class="heading-1-bold mb-2">{{ $author['name'] }}</h1>
                    <h2 class="heading-4 mb-4">{{ $author['designation'] }}</h2>
                    <div class="cta-box justify-content-center justify-content-md-start">
                        @if (!empty($author['meet_url']))
                            <div class="meet-as">
                                <a
                                    href="{{ $author['meet_url'] }}"
                                    target="_blank"
                                    class="d-inline-flex align-items-center text-white rounded-pill regular-btn btn-professional cta-medium"
                                >
                                    Meet {{ explode(' ', $author['name'])[0] }}
                                </a>
                            </div>
                        @endif
                        <div class="lkin-icon">
                            <a
                                class="d-inline-flex align-items-center rounded-pill gap-2 regular-btn btn-professional secondary-btn cta-medium"
                                href="{{ $author['linkedin_url'] }}"
                                target="_blank"
                            ><i class="fa-brands fa-linkedin"></i>
                                Follow on LinkedIn</a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <div class="spacing"></div>


    <div class="container">
        <div class="row g-5 align-items-start">
            {{-- <div class="col-md-1"></div> --}}
            <aside class="col-lg-4 col-md-5 col-12 left-side-deatils">
                @if ($expertiseArr)
                    <div class="indst-expt">
                        <div class="">
                            <h1 class="heading-3">
                                <span class="new-color">
                                    Industry Expertise
                                </span>
                            </h1>
                            <h2></h2>
                        </div>
                        <div
                            class="span-box my-4"
                        >
                            <ul class="list-unstyled mb-0 ps-4">
                                @foreach ($expertiseArr as $expertise)
                                    <li
                                        class="orange-div body-text-1"
                                        data-aos="fade-up"
                                        data-aos-duration="1000"
                                    >
                                        {{ $expertise['expertise'] }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif


                <div class="p-focus">
                    @if ($focusArr)
                        <div>
                            <h1
                                class="heading-3"
                                data-aos="fade-up"
                                data-aos-duration="1000"
                            ><span class="new-color">Practice
                                    Focus</span></h1>
                            {{-- <h2 class="horizontal-line-blue" data-aos="fade-down" data-aos-duration="1000"></h2> --}}
                        </div>

                        <div class="f-box">
                            <div class="span-box d-flex flex-wrap gap-2 mt-4 mb-3">
                                @foreach ($focusArr as $focus)
                                    <button
                                        data-aos="fade-up"
                                        data-aos-duration="1000"
                                        class="mb-0"
                                    >{{ $focus['focus'] }}</button>
                                @endforeach
                            </div>

                        </div>
                    @endif
                    @if ($educationArr)
                        <div class="edu">
                            <h1
                                data-aos="fade-up"
                                data-aos-duration="1000"
                            ><span class="new-color heading-3">Education</span></h1>
                            <ul class="list-unstyled mb-0 ps-4">
                                @foreach ($educationArr as $education)
                                    <li
                                        class="orange-div body-text-1"
                                        data-aos="fade-up"
                                        data-aos-duration="1000"
                                    >
                                        {{ $education['education'] }}
                                    </li>
                                @endforeach

                            </ul>
                        </div>
                    @endif

                    @if (count($publicationImages))
                        <div class="edu">
                            <h1
                                data-aos="fade-up"
                                data-aos-duration="1000"
                            ><span class="new-color heading-3">External
                                    Publications</span></h1>
                            <div class="mt-3 ext-publi">
                                @foreach ($publicationImages as $publicationImage)
                                    <div>
                                        <a
                                            href="{{ $publicationImage['image_link'] }}"
                                            target="_blank"
                                        >
                                            <img
                                                src="{{ asset($publicationImage['image_path']) }}"
                                                alt=""
                                                height="50"
                                                data-aos="fade-up"
                                                data-aos-duration="1000"
                                            >
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>


            </aside>
            <main class="col-lg-8 col-md-7 col-12 right-side-details">
                @if ($author['life_biography'])
                    <div class="bio-detls">
                        <h1 class=""> <span class="new-color heading-3">Life
                                Biography</span></h1>
                        <h2></h2>

                        <div
                            class="body-text-1"
                            data-aos="fade-up"
                            data-aos-duration="1000"
                        >
                            <p class="body-text-1">
                                {!! $author['life_biography'] !!}
                            </p>
                        </div>

                    </div>
                @endif
                @if ($affiliationArr)
                    <div class="mt-5">
                        <h1
                            class=""
                            data-aos="fade-up"
                            data-aos-duration="1000"
                        ><span class="new-color heading-3">Professional
                                Affiliations</span></h1>
                        <h2
                            data-aos="fade-up"
                            data-aos-duration="1000"
                        ></h2>
                    </div>
                    <div class="verticl-line">
                        @foreach ($affiliationArr as $affilliation)
                            <div class="orange-div">
                                <h5
                                    class="@if (!$loop->last) line-vertical-details subheadline_medium @endif"
                                    data-aos="fade-up"
                                    data-aos-duration="1000"
                                >{{ $affilliation['title'] }}</h5>
                                <p
                                    class="caption-1"
                                    data-aos="fade-up"
                                    data-aos-duration="1000"
                                >
                                    {{ $affilliation['subtitle'] }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </main>
        </div>
    </div>


    <div class="spacing"></div>

    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center similar-profile">
                <h1
                    class=""
                    data-aos="fade-up"
                    data-aos-duration="1000"
                ><span class="new-color heading-3">Other
                        Profiles</span>
                </h1>
                {{-- <h2 data-aos="fade-down" data-aos-duration="1000">Profiles</h2> --}}
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row justify-content-center g-4 teams-row">
            <x-web.author-list :authors="$similarProfiles" />


        </div>
    </div>

    <div class="spacing"></div>


    <x-home.cta-help-box />

    <div class="spacing"></div>

    <x-web.v1-teams-popup :authors="$similarProfiles" />
@stop

@push('bottom_script')
@endpush
