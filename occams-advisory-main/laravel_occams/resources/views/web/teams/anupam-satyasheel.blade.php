@extends('layouts.new-layout')

@section('title', 'Anupam Satyasheel')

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
            width: 342px;
            position: relative;

        }

        .new-teams-box a {
            /* padding: 2px 7px 4px 5px !important;
                        margin: unset !important;
                        color: white;
                        font-size: 13px;
                        border: 1px solid #ffffff;
                        border-radius: 12px; */
            /* background-color: white; */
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
    <section class="teams-details-banner">
        <div class="container">
            <div class="row mob-space-team-dtl d-flex justify-content-around">
                <div class="col-md-6 teams-details-banner-img">
                    <img src="https://occamsadvisory.com/assets/images/Anupam-Satyashel-1.webp" alt="AS">

                </div>
                <div class="col-md-6 teams-dtal-head">
                    <h1>Anupam Satyasheel</h1>
                    <h2>Founder</h2>
                    <div class="cta-box">
                        <div class="meet-as">
                            <a href="https://calendly.com/occams-connect1/get-to-know-meet-anupam-satyasheel" target="_blank"
                                class="orange_button">
                                <span class="btn-text-orange">Meet Anupam<i class="fas fa-arrow-right"></i></span>
                            </a>
                        </div>
                        <div class="lkin-icon">
                            <a href="https://www.linkedin.com/in/anupamsatyasheel/" target="_blank"><i
                                    class="fa-brands fa-linkedin"></i> Follow on Linked In</a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <div class="spacing"></div>


    <div class="container">
        <div class="row  d-flex justify-content-around">
            {{-- <div class="col-md-1"></div> --}}
            <div class="col-md-4 left-side-deatils">
                <div class="indst-expt">
                    <div class="">
                        <h1 class="horizontal-line-orange">INDUSTRY</h1>
                        <h2>Expertise</h2>
                    </div>
                    <div class="span-box" style="margin:30px 0px;">
                        <ul>
                            <li class="orange-div" data-aos="fade-up" data-aos-duration="1000">Vice President – Client
                                Delivery Vitruvia Consulting Corporation</li>
                            <li class="orange-div" data-aos="fade-up" data-aos-duration="1000">Vice President - Liquidity &
                                Capital Management Barclays Capital </li>
                            <li class="orange-div" data-aos="fade-up" data-aos-duration="1000">Founder & CEO Satyasheel
                                Insurance Agency, Inc.</li>
                            <li class="orange-div" data-aos="fade-up" data-aos-duration="1000">Co-Founder & Board Member
                                EquiPay</li>
                            <li class="orange-div" data-aos="fade-up" data-aos-duration="1000"> Head - Corporate Finance &
                                Accounting Iris Software Inc.</li>
                        </ul>
                    </div>
                </div>
                <div class="p-focus">
                    <div>
                        <h1 class="" data-aos="fade-up" data-aos-duration="1000">PRACTICE</h1>
                        <h2 class="horizontal-line-blue" data-aos="fade-down" data-aos-duration="1000">Focus</h2>
                    </div>

                    <div class="f-box">
                        <div class="span-box mt-5 mb-3">
                            <button data-aos="fade-up" data-aos-duration="1000">Business Tax Services</button>
                            <button data-aos="fade-up" data-aos-duration="1000">Credits & Incentives</button>
                        </div>
                        <div class="span-box mb-3">
                            <button data-aos="fade-up" data-aos-duration="1000">Individual Income Tax</button>
                            <button data-aos="fade-up" data-aos-duration="1000">R&D Tax Services</button>
                        </div>
                        <div class="span-box mb-3">
                            <button data-aos="fade-up" data-aos-duration="1000">Tax Controversy & Dispute
                                Resolution</button>
                        </div>
                        {{-- <div class="span-box mb-3">
                            <button data-aos="fade-up" data-aos-duration="1000">Tax Structuring</button>
                        </div> --}}
                    </div>
                    <div class="edu">
                        <h1 data-aos="fade-up" data-aos-duration="1000">EDUCATION</h1>
                        <ul>
                            <li class="orange-div" data-aos="fade-up" data-aos-duration="1000">NYU Stern School of Business
                                MBA, Finance, Economics, Valuation –
                            </li>
                            <li class="orange-div" data-aos="fade-up" data-aos-duration="1000">London Business School MBA,
                                Pricing, Leadership, Strategy, Emerging
                                Markets </li>
                            <li class="orange-div" data-aos="fade-up" data-aos-duration="1000">Bard College Bachelor of Arts
                                (B.A.) (Credit Classes), Philosophy </li>
                            <li class="orange-div" data-aos="fade-up" data-aos-duration="1000">History of African Americans,
                                Modern Art History, English Literature,
                                Bachelor of Arts </li>
                            <li class="orange-div" data-aos="fade-up" data-aos-duration="1000">Shri Ram College of Commerce
                                B Com (H), Economics, Accounting,
                                Mathematics, Management Loyola School Jamshedpur</li>
                            <li class="orange-div" data-aos="fade-up" data-aos-duration="1000">Indian School Certificate,
                                Accounting, Economics, English, Commerce,
                                Mathematics </li>
                            <li class="orange-div" data-aos="fade-up" data-aos-duration="1000">Kerala Samajam Model School,
                                Indian Certificate for Secondary Education
                            </li>
                        </ul>
                    </div>
                    <div class="edu">
                        <h1 data-aos="fade-up" data-aos-duration="1000">EXTERNAL PUBLICATIONS</h1>
                        <div class="mt-3 ext-publi">
                            <div>
                                <a href="https://medium.com/authority-magazine/driving-disruption-anupam-satyasheel-of-occams-advisory-on-the-innovative-approaches-they-are-742adcabdb68"
                                    target="_blank"><img
                                        src="https://miro.medium.com/v2/resize:fit:8978/1*s986xIGqhfsN8U--09_AdA.png"
                                        alt="" height="50" data-aos="fade-up" data-aos-duration="1000"></a>
                            </div>
                            <div><a
                                    href="https://www.forbes.com/sites/forbesbusinesscouncil/2023/10/26/how-management-has-changed-since-covid-19/?sh=6735dabfdb1e"><img
                                        src="https://iconape.com/wp-content/files/lt/184054/svg/forbes-seeklogo.com.svg"
                                        alt="" height="50" data-aos="fade-up" data-aos-duration="1000"></a>
                            </div>
                            <div>
                                <a href="https://thesiliconreview.com/magazine/profile/occams-advisory-ambition-to-be-technology-enabled-professional-services-provider"
                                    target="_blank">
                                    <img style="background: #000000; height:45px; width:280px;" class="img-fluid"
                                        src="https://thesiliconreview.com/images/WebsitethesiliconreviewLogowhite.png"
                                        alt="" height="70" data-aos="fade-up" data-aos-duration="1000">
                                </a>

                            </div>
                        </div>
                    </div>
                </div>


            </div>
            <div class="col-md-6 right-side-details">
                <div class="bio-detls">
                    <h1 class="horizontal-line-orange">LIFE</h1>
                    <h2>Biography</h2>

                    <p data-aos="fade-up" data-aos-duration="1000">Anupam Satyasheel is a forward-thinking entrepreneur
                        and
                        the Founder and CEO of Occams Advisory, a global financial advisory firm that champions the growth
                        of small and medium enterprises (SMEs) across various sectors. With his leadership, Occams has
                        garnered prestigious recognitions, including listings on the Inc Fastest 5000, FT America’s Fastest
                        500, and Fortune magazine’s 300 Most Innovative Companies. </p>
                    <p data-aos="fade-up" data-aos-duration="1000">Holding an MBA from New York University, with a
                        semester
                        at London Business School, Anupam’s academic pursuits in Finance & Economics have laid a solid
                        foundation for his professional journey.His Wall Street tenure at renowned institutions like
                        Barclays, Bank of America Merrill Lynch, and The Bank of Nova Scotia equipped him with the insights
                        and experience to identify the unique challenges faced by SMEs, inspiring the creation of Occams
                        Advisory. Beyond his corporate achievements, Anupam is deeply committed to social and educational
                        initiatives. He serves as a co-founder and executive director of Child Literacy, actively
                        contributing to projects that support educational opportunities for underprivileged children. His
                        engagement with non-profit organizations emphasizes his dedication to leveraging business success
                        for broader societal impact. </p>
                    <p data-aos="fade-up" data-aos-duration="1000">Residing in Long Beach, CA, with his family, Anupam
                        leads
                        a balanced life, dedicating his time to
                        both his professional endeavors and personal interests. He actively participates in sports with his
                        sons, experiments with cooking, and indulges in reading on topics ranging from personal growth to
                        astrophysics. This harmonious blend of activities reflects his belief in the importance of
                        continuous learning and self-improvement. Anupam’s multifaceted career, marked by significant
                        achievements in the financial sector and impactful contributions to social causes, showcases his
                        commitment to empowering SMEs and fostering educational opportunities. His leadership at Occams
                        Advisory and his philanthropic efforts demonstrate a steadfast dedication to creating a legacy of
                        innovation, empowerment, and sustainable success.</p>

                </div>
                <div class="mt-5">
                    <h1 class="horizontal-line-orange" data-aos="fade-up" data-aos-duration="1000">PROFESSIONAL</h1>
                    <h2 data-aos="fade-up" data-aos-duration="1000">Affiliations</h2>
                </div>
                <div class="verticl-line">
                    <div class="orange-div">
                        <h5 class="line-vertical-details" data-aos="fade-up" data-aos-duration="1000">BOARD MEMBER</h5>
                        <p data-aos="fade-up" data-aos-duration="1000">Aerospace Futures Alliance</p>
                    </div>
                    <div class="orange-div">
                        <h5 class="line-vertical-details" data-aos="fade-up" data-aos-duration="1000">BOARD MEMBER</h5>
                        <p data-aos="fade-up" data-aos-duration="1000">Everett Community College Foundation</p>
                    </div>
                    <div class="orange-div">
                        <h5 class="line-vertical-details" data-aos="fade-up" data-aos-duration="1000">MEMBER</h5>
                        <p data-aos="fade-up" data-aos-duration="1000">American Institute of Certified Public Accountants
                        </p>
                    </div>
                    <div class="orange-div">
                        <h5 class="line-vertical-details" data-aos="fade-up" data-aos-duration="1000">MEMBER</h5>
                        <p data-aos="fade-up" data-aos-duration="1000">IRS Advisory Council</p>
                    </div>
                    <div class="orange-div">
                        <h5 class="" data-aos="fade-up" data-aos-duration="1000">MEMBER</h5>
                        <p data-aos="fade-up" data-aos-duration="1000">Washington Society of Certified Public Accountants
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="spacing"></div>

    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center similar-profile">
                <h1 class="text_line" data-aos="fade-up" data-aos-duration="1000">SIMILAR</h1>
                <h2 data-aos="fade-down" data-aos-duration="1000">Profiles</h2>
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

    <div class="spacing"></div>

    {{-- Help card  --}}
    <x-help />
    <x-web.teams-popup />
@stop

@push('bottom_script')
    <script>
        anime({
            targets: '.teams-details-banner-img, .teams-dtal-head',
            translateX: [-0, 1],
            easing: 'linear',
            opacity: [0, 1],
            scale: [0, 1],
        })
    </script>
@endpush
