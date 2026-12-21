@extends('layouts.new-layout')

@section('title', 'Occams Advisory: Award-Winning Innovations and Recognitions')

@section('meta_description',
    "Discover Occams Advisory's journey of excellence. Explore our gallery of prestigious
    awards and industry recognitions that showcase our commitment to scalable, swift, and regenerative methods in business
    leadership and innovation.")

@section('meta_keywords',
    'Occams Awards, Occams Recognitions, Occams Advisory Achievements, Industry Leadership,
    Innovative Business Solutions, Excellence in Business, Business Innovation Awards')

    @push('top_css')

        <style>
            .awards-banner {
                background: url("https://occamsadvisory.com/blog/wp-content/uploads/2024/11/awards-new-banner.webp");
                background-position: center;
                background-size: cover;
                padding: 170px 0px;
            }

            .awards-banner-mobile {
                background: url("https://occamsadvisory.com/blog/wp-content/uploads/2024/04/shutterstock_23328472590.webp");
            }

            .awards-title {
                padding: 74px 0px 80px 0px;
            }

            .awards-tab-section {
                display: flex;
                flex-direction: initial;
                justify-content: flex-end;
                gap: 10px;
            }

            .awards-tab-section-main {
                margin-bottom: 100px;
            }

            .awards-tab-section button {
                /* padding: 6px 0px 5px 0px; */
                padding: 6px 19px 5px 19px;
                background: white;
                color: black;
                border-radius: 35px;
                border: 1px solid #C9C9C9;
                transition: all .03s ease-in-out;
                white-space: nowrap
            }

            .tab-button-new.active {
                background: #FF6A00;
                border: 1px solid #FF6A00;
                color: #fff;
                position: relative;
                transition: all .05s ease-in-out;
            }

            .tab-button.active::before {
                content: "";
                display: inline-block;
                height: 3px;
                border-radius: 10px;
                width: 50%;
                position: absolute;
                bottom: 0;
                top: 33px;
                background-color: #FF6A00;
                transition: all .5s ease-in-out;
                /* Initial transition */
            }

            .tab-button::before {
                content: "";
                display: inline-block;
                height: 3px;
                border-radius: 10px;
                width: 0;
                position: absolute;
                top: 33px;
                background-color: #FF6A00;
                transition: all .5s ease-in-out;
            }

            .tab-button:hover::before {
                width: 50%;
                /* Change the width to 50% on hover */
            }

            .inner-tab-awards {
                position: relative;
            }

            .gold-stevie-2026 {
                padding-top: 25px;
                padding-bottom: 17px;
            }

            .award-card {
                background-color: #FFF;
                border-radius: 20px;
                border: 1px solid #C9C9C9;
                width: 100%;
                height: 100%;
                padding: 0 30px;
                box-sizing: border-box;
                transition: all .5s ease;
            }

            .award-card:hover {
                box-shadow: 0 10px 15px 0 #00000021;
                cursor: pointer;
                transform: scale(1.05);
                transition: all .2s ease-in-out;
            }




            @media only screen and (min-width:0px) and (max-width:600px) {

                .awards-tab-section {
                    flex-direction: column !important;
                    justify-content: center !important;
                    align-items: left !important;
                    gap: 5px !important;
                }

                .awards-title h1 {
                    padding: 38px 0px 0px 0px !important;
                    line-height: 37px !important;
                    font-size: 27px !important;
                }

                .awards-title {
                    padding: 202px 0px 45px 18px !important;
                }
            }
        </style>
    @endpush

@section('content')
    <section class="awards-banner mobile_display_none">
        <div class="container">
            <div class="row">
                <div class="col-md-12 awards-title">
                    <h1 class="heading-2">Awards & Recognitions</h1>
                </div>
            </div>
        </div>
    </section>
    <section class="awards-banner-mobile mobile_display_block">
        <div class="container">
            <div class="row">
                <div class="col-xs-12 awards-title">
                    <h1 class="heading-2">Awards & Recognitions</h1>
                </div>
            </div>
        </div>
    </section>



    <div class="spacing"></div>


    {{-- old category buttons --}}

    {{-- <div class="container awards-tab-section-main">
        <div class="row">
            <div class="col-md-12 awards-tab-section">
                <div class="inner-tab-awards">
                    <button type="button" class="tab-button active" data-category="All">All</button>
                </div>
                <div class="inner-tab-awards">
                    <button type="button" class="tab-button" data-category="BusinessAndInnovation">Business And
                        Innovation</button>
                </div>
                <div class="inner-tab-awards">
                    <button type="button" class="tab-button" data-category="DiversityEquityInclusion">Diversity, Equality
                        and
                        Inclusion</button>
                </div>
                <div class="inner-tab-awards">
                    <button type="button" class="tab-button" data-category="EmployerOfChoice">Employer of Choice</button>
                </div>
            </div>
        </div>
    </div> --}}

    {{-- new category buttons  --}}


    <div class="container awards-tab-section-main">
        <div class="row">
            <div class="col-md-12 awards-tab-section">
                <div class="inner-tab-awards">
                    <button type="button" class="tab-button-new active" data-category="All">All</button>
                </div>
                <div class="inner-tab-awards">
                    <button type="button" class="tab-button-new" data-category="BusinessAndInnovation">Business And
                        Innovation</button>
                </div>
                <div class="inner-tab-awards">
                    <button type="button" class="tab-button-new" data-category="DiversityEquityInclusion">Diversity,
                        Equality and Inclusion</button>
                </div>
                <div class="inner-tab-awards">
                    <button type="button" class="tab-button-new" data-category="EmployerOfChoice">Employer of
                        Choice</button>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row award-row ">

            <div class="col-lg-4 col-md-6 col-sm-12 mb-4  awards-box" data-category="BusinessAndInnovation"
                data-aos="zoom-in-up" data-aos-duration="1000">
                <div class="award-card ft-new-award">
                    <a href="https://www.ft.com/content/3d3b5406-b7e6-4ef0-8b50-cf02904589cb?syn-25a6b1a6=1"
                        target="_blank">
                        <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/09/FT_Logo.png" alt=""
                            width="" height="">
                        <hr>
                        <h1 class="subheadline_medium">Financial Times’ The Americas’ Fastest-Growing Companies - 2020 to
                            2023, 2025, 2026
                        </h1>
                        <h6 class="caption-1">Rank 60</h6>
                        <p class="body-text-2">Occams Advisory has been recognized in The Financial Times Americas Fastest
                            Growing Companies 2026, highlighting strong growth, a client-first approach, and the ability to
                            deliver meaningful business outcomes. </p>
                    </a>
                </div>
            </div>


            <div class="col-lg-4 col-md-6 col-sm-12 mb-4 awards-box" data-category="BusinessAndInnovation"
                data-aos="zoom-in-up" data-aos-duration="1500" data-aos-delay="150">
                <div class="award-card gold-stevie-2026">
                    <a href="https://aba.stevieawards.com/awards/aba-winners/Company-Organization-Category-Winners#:~:%20Professional%20Services%20%2D%20Small%20GOLD%20STEVIE%C2%AE%20WINNEROccams%20Advisory%20INC%2C%20Sarasota%2C%20Florida%2C%20United%20States:%20Occams%20Advisory:%20Leading%20the%20AI%2DFirst%2C%20Bitcoin%2DNative%20Revolution%20in%20Middle%2DMarket%20Advisory,-The&text=Professional%20Services%20%2D%20Small-,GOLD%20STEVIE%C2%AE%20WINNER,-Occams%20Advisory%20INC"
                        target="_blank">
                        <img class="img-fluid" src="./assets/images/gold-stevie.webp" alt="Gold Stevie Award"
                            height="130" width="130">
                        <hr>
                        <h1 class="subheadline_medium"> Gold Stevie Award April 2026 </h1>
                        <h6 class="caption-1">Occams Advisory wins GOLD STEVIE®award for Business & Professional Services.
                            -
                            April 2026</h6>
                        <p class="body-text-2">Occams Advisory: Proud Gold Stevie® Winner for Business & Professional
                            Services. </p>
                    </a>
                </div>
            </div>



            <div class="col-lg-4 col-md-6 col-sm-12 mb-4 awards-box" data-category="BusinessAndInnovation"
                data-aos="zoom-in-up" data-aos-duration="1500" data-aos-delay="150">
                <div class="award-card fortune-img">
                    <a href="https://fortune.com/ranking/americas-most-innovative-companies/" target="_blank">
                        <img class="img-fluid"
                            src="https://occamsadvisory.com/wp-content/uploads/2023/09/fortune-new.webp"
                            alt="FORTUNE AMERICA’S" height="46" width="200">
                        <hr>
                        <h1 class="subheadline_medium"> FORTUNE AMERICA’S</h1>
                        <h6 class="caption-1">Occams Advisory Earns Spot on Fortune’s, April 2026 - Most Innovative Company
                        </h6>
                        <p class="body-text-2">Occams Advisory was named one of America’s Most Innovative Companies (2023)
                            by Fortune and Statista, and ranked #115 on Fortune’s 2026 list, reinforcing its innovation
                            leadership. </p>
                    </a>
                </div>
            </div>



            <div class="col-lg-4 col-md-6 col-sm-12 mb-4 awards-box" data-category="BusinessAndInnovation"
                data-aos="zoom-in-up" data-aos-duration="1500" data-aos-delay="150">
                <div class="award-card">
                    <a href="https://sales.stevieawards.com/Awards/SASCS-Winners/customer-service-success-category-winners/#:~:text=for%20Health%20Equity-,Occams%20Advisory,-INC%2C%20Sarasota%2C%20Florida"
                        target="_blank">
                        <img class="img-fluid" style="padding: 56px 0px 22px 0px;"
                            src="./assets/images/bronze-stevie-feb.webp" alt="" height="" width="">
                        <hr>
                        <h1 class="subheadline_medium"> Bronze Stevie Award Feb 2026 </h1>
                        <h6 class="caption-1">Achievement in Customer Service Success - Business Service
                            Industries </h6>
                        <p class="body-text-2">Occams Advisory is a Bronze Stevie® Award winner, recognized for delivering
                            results through structured, responsive service and a commitment to clear, outcome-driven
                            advisory.
                        </p>
                    </a>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12 mb-4 awards-box" data-category="BusinessAndInnovation"
                data-aos="zoom-in-up" data-aos-duration="1500" data-aos-delay="150">
                <div class="award-card">
                    <a href="https://www.basawards.com/pages/2025-basa-awards%C2%AE-winners#:~:text=MARE%20EQUUM%20PRODUCTIONS-,OCCAMS,-FIZZ%20%26%20FOAM"
                        target="_blank">
                        <img style="padding: 16px 0px;" src="./assets/images/basa-2025.png" alt=""
                            height="" width="">
                        <hr>
                        <h1 class="subheadline_medium">BASA Awards</h1>
                        <h6 class="caption-1">Anupam Satyasheel – Best Entrepreneur of the Year - Dec 2025</h6>
                        <p class="body-text-2">Occams Advisory is a global advisory firm delivering financial, business,
                            and
                            technology solutions to growing businesses, led by CEO Anupam Satyasheel, 2025 BASA Awards® Best
                            Entrepreneur.
                        </p>
                    </a>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12 mb-4 awards-box" data-category="BusinessAndInnovation"
                data-aos="zoom-in-up" data-aos-duration="1500" data-aos-delay="150">
                <div class="award-card ">
                    <a href="https://thebestofsmallbusinessawards.awardsplatform.com/gallery/ADGBWZPr?category=&keywords=Occams"
                        target="_blank">
                        <img style="padding: 15px 0px;" src="./assets/images/SB 2025.svg" alt="" height=""
                            width="">
                        <hr>
                        <h1 class="subheadline_medium">SB100 Award - 2023, 2024 & 2025</h1>
                        <h6 class="caption-1">Three Consecutive Years of Excellence!</h6>
                        <p class="body-text-2">We are proud to be named among the Top 100 Small to Mid-Sized Businesses for
                            the third straight year. SB100 Awards in 2023, 2024, and 2025 reflect our commitment to
                            consistency, innovation, and lasting impact.
                        </p>
                    </a>
                </div>
            </div>

            {{-- BASA Awards --}}

            <div class="col-lg-4 col-md-6 col-sm-12 mb-4 awards-box" data-category="BusinessAndInnovation"
                data-aos="zoom-in-up" data-aos-duration="1500" data-aos-delay="150">
                <div class="award-card">
                    <a href="https://www.basawards.com/pages/toplist-2025" target="_blank">
                        <img style="padding: 16px 0px;" src="./assets/images/basa-2025.png" alt=""
                            height="" width="">
                        <hr>
                        <h1 class="subheadline_medium">BASA Awards</h1>
                        <h6 class="caption-1">TopList Recognition, Dec 2025</h6>
                        <p class="body-text-2">Occams Advisory earned a place on the 2025 BASA Awards® TopList, a
                            distinction powered by public support and industry validation..
                        </p>
                    </a>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12 mb-4 awards-box" data-category="BusinessAndInnovation"
                data-aos="zoom-in-up" data-aos-duration="1500" data-aos-delay="150">
                <div class="award-card inc-image">
                    <a href="https://www.inc.com/inc5000/2025#:~:text=798-,Occams%20Advisory,-528%25" target="_blank">
                        <img src="https://occamsadvisory.com/wp-content/uploads/2023/09/inc-new.webp" alt=""
                            height="89" width="130">
                        <hr>
                        <h1 class="subheadline_medium">INC 5000</h1>
                        <h6 class="caption-1">Fastest Growing US Companies – 2016 to 2021, 2023, 2024 and 2025</h6>
                        <p class="body-text-2">Occams Advisory, a 9-time Inc. 5000 honoree, helps businesses grow smarter
                            with strategic, financial, tech, and Bitcoin-native solutions that drive innovation and impact.
                        </p>
                    </a>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12 mb-4  awards-box" data-category="BusinessAndInnovation"
                data-aos="zoom-in-up" data-aos-duration="1000">
                <div class="award-card ft-new-award">
                    <a href="https://www.inc.com/best-workplaces/2025#:~:text=Occams%20Advisory,-Financial%20Services"
                        target="_blank">
                        <img class="img-fluid" src="./assets/images/Inc_Best_workplace.png" alt=""
                            width="" height="" style="margin: 38px 0px 30px 0px;">
                        <hr>
                        <h1 class="subheadline_medium">INC Best Workplaces 2025</h1>
                        <h6 class="caption-1">June 2025 </h6>
                        <p class="body-text-2">Occams Advisory is proud to be named one of INC. Best Workplaces 2025. This
                            recognition reflects our culture of clarity, trust, and purpose, driven by shared values and a
                            commitment to empowering people and delivering meaningful outcomes. It’s more than an honor;
                            it’s the Occams Way.
                        </p>
                    </a>
                </div>
            </div>



            {{-- INC Regionals Southeast List – Occams Advisory Ranked #39.   --}}

            <div class="col-lg-4 col-md-6 col-sm-12 mb-4  awards-box" data-category="BusinessAndInnovation"
                data-aos="zoom-in-up" data-aos-duration="1500" data-aos-delay="150">
                <div class="award-card inc-205">
                    <a href="https://www.inc.com/profile/occams-advisory" target="_blank">
                        <img src="./assets/images/inc-south.webp" alt="" width="" height="75px">
                        <hr>
                        <h1 class="subheadline_medium">INC Regionals Southeast - April 2025</h1>
                        <h6 class="caption-1"> Rank 39 </h6>
                        <p class="body-text-2"> The Inc. Southeast Regionals recognizes the region’s fastest-growing
                            private companies, spotlighting innovation, leadership, and transformative impact. This
                            prestigious list celebrates those driving economic progress and setting bold new standards for
                            success.
                        </p>
                    </a>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12 mb-4  awards-box" data-category="BusinessAndInnovation"
                data-aos="zoom-in-up" data-aos-duration="2000" data-aos-delay="200">
                <div class="award-card comp-award">
                    <a href="https://stevieawards.com/sales/2025-stevie-award-winners#CustomerServiceSuccess:~:text=Customer%20Service%20Success%20%2D%20Business%20Service%20Industries"
                        target="_blank">
                        <img src="./assets/images/steive-2025.webp" alt="" width="" height="130px">
                        <hr>
                        <h1 class="subheadline_medium"> Gold Stevie Award - March 2025</h1>
                        <h6 class="caption-1">Achievement in Customer Service Excellence - Business Service</h6>
                        <p class="body-text-2"> Occams Advisory is proud to receive the 2025 Stevie Award for Customer
                            Service Success in the Business Service Industries category. This prestigious recognition
                            reflects our commitment to exceptional service and client satisfaction.
                        </p>
                    </a>
                </div>
            </div>






            {{-- BASA award in Business Consulting   --}}

            <div class="col-lg-4 col-md-6 col-sm-12 mb-4  awards-box" data-category="BusinessAndInnovation"
                data-aos="zoom-in-up" data-aos-duration="2000" data-aos-delay="250">
                <div class="award-card comp-award">
                    <a href="https://www.basawards.com/pages/2024-basa-awards-winners#:~:text=INAMERICA-,OCCAMS,-TOPCURL%20BEAUTY%20ACADEMY"
                        target="_blank">
                        <img src="https://occamsadvisory.com/blog/wp-content/uploads/2024/12/BASA-award-in-Business-Consulting.webp"
                            alt="" width="" height="130px">
                        <hr>
                        <h1 class="subheadline_medium">BASA award in Business Consulting - Nov, 2024</h1>
                        <h6 class="caption-1">Best Small Business of the Year</h6>
                        <p class="body-text-2">Occams Advisory is proud to be named Best Small Business of the Year in
                            Business Consulting at the BASA Awards® 2024, recognizing our dedication to empowering small and
                            medium businesses with Fortune 500 expertise and innovative solutions.
                        </p>
                    </a>
                </div>
            </div>


            {{-- 2024 Global Recognition Award  --}}

            <div class="col-lg-4 col-md-6 col-sm-12 mb-4  awards-box" data-category="BusinessAndInnovation"
                data-aos="zoom-in-up" data-aos-duration="1000">
                <div class="award-card comp-award">
                    <a href="#">
                        <img src="https://occamsadvisory.com/blog/wp-content/uploads/2024/12/Global-Recognition-Award.webp"
                            alt="" width="" height="130px">
                        <hr>
                        <h1 class="subheadline_medium">Global Recognition Award - July, 2024</h1>
                        <h6 class="caption-1">Excellence in Business Innovation & Advisory</h6>
                        <p class="body-text-2">Occams Advisory is honored to receive the 2024 Global Recognition Award for
                            excellence in delivering innovative solutions and advisory services, showcasing our leadership,
                            client focus, and dedication to driving business growth worldwide.
                        </p>
                    </a>
                </div>
            </div>

            {{-- INC Power Partner --}}

            <div class="col-lg-4 col-md-6 col-sm-12 mb-4  awards-box" data-category="BusinessAndInnovation"
                data-aos="zoom-in-up" data-aos-duration="1500" data-aos-delay="150">
                <div class="award-card comp-award">
                    <a href="#">
                        <img src="https://occamsadvisory.com/blog/wp-content/uploads/2024/12/INC-Power-Partner.webp"
                            alt="" width="" height="130px">
                        <hr>
                        <h1 class="subheadline_medium">INC Power Partner - Oct, 2024</h1>
                        <h6 class="caption-1">Excellence in Business Partnerships & Innovation</h6>
                        <p class="body-text-2">Occams Advisory is proud to be a 2024 INC Power Partner Winner,
                            recognized for its dedication to fostering impactful partnerships and delivering innovative
                            solutions in the business products and services sector.
                        </p>
                    </a>
                </div>
            </div>


            <div class="col-lg-4 col-md-6 col-sm-12 mb-4  awards-box" data-category="BusinessAndInnovation"
                data-aos="zoom-in-up" data-aos-duration="2000" data-aos-delay="250">
                <div class="award-card comp-award">
                    <a href="https://bizfortune.com/magazine/profile/top-5-compliance-solution-providers-may-edition-2024-listing/"
                        target="_blank">
                        <img src="https://occamsadvisory.com/blog/wp-content/uploads/2024/05/Top-5-Compliance-Solution-Providers-2024_Award-Logo.jpg"
                            alt="" width="" height="130px">
                        <hr>
                        <h1 class="subheadline_medium">Top 5 Compliance Solution Providers - May, 2024</h1>
                        <h6 class="caption-1">Business Fortune 2024</h6>
                        <p class="body-text-2">Occams Advisory is considered as One of the top companies to consider for
                            streamlining and
                            assisting with Compliance Needs.</p>
                    </a>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12 mb-4  awards-box" data-category="BusinessAndInnovation"
                data-aos="zoom-in-up" data-aos-duration="1000">
                <div class="award-card bronze-award">
                    <a href="https://stevieawards.com/aba/management-awards-2#:~:text=BRONZE%20STEVIE%C2%AE%20WINNER%3A%0AOccams%20Advisory%2C%20Sarasota%2C%20Florida%2C%20United%20States%3A%20The%20Trailblazing%20Journey%20of%20Occams%20Advisory%27s%20Management"
                        target="_blank">
                        <img src="assets/images/Bronze_Winner.webp" alt="" width="" height="130px">
                        <hr>
                        <h1 class="subheadline_medium">Bronze Stevie Award Winner <br> April, 2024</h1>
                        <h6 class="caption-1">Achievement in Management - Business & Professional Services</h6>
                        <p class="body-text-2">We are a company that helps businesses grow and succeed. We are honored to
                            be recognized by the
                            Stevie Awards for our commitment to excellence in management.</p>
                    </a>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12 mb-4  awards-box" data-category="BusinessAndInnovation"
                data-aos="zoom-in-up" data-aos-duration="1500" data-aos-delay="150">
                <div class="award-card inc-south-image">
                    <a href="https://www.inc.com/profile/occams-advisory" target="_blank">
                        <img src="assets/images/inc-south.webp" alt="" height="75px" width="">
                        <hr>
                        <h1 class="subheadline_medium">INC Regionals Southeast, <br> Feb, 2024</h1>
                        <h6 class="caption-1">Rank 186</h6>
                        <p class="body-text-2">Occams Advisory wins INC Southeast award, hailing their excellence & client
                            focus. They drive
                            growth & solidify their place as a top advisory firm</p>
                    </a>
                </div>
            </div>



            <div class="col-lg-4 col-md-6 col-sm-12 mb-4 awards-box" data-category="DiversityEquityInclusion"
                data-aos="zoom-in-up" data-aos-duration="1000">
                <div class="award-card best-workplace-image">
                    <a href="https://thebestofsmallbusinessawards.awardsplatform.com/gallery/xbbJLgna/xqPZlyJB?search=b35e2dedc82b1768-1"
                        target="_blank">
                        <img src="assets/images/Best-Workplace.webp" alt="" height="150" width="150">
                        <hr>
                        <h1 class="subheadline_medium">BEST WORKPLACE AWARD - DEC, 2023</h1>
                        <h6 class="caption-1">Recognised as one of the Best Place To Work!</h6>
                        <p class="body-text-2">Occams Advisory are the proud recipients of the Best Workplace Award,
                            highlighting our commitment
                            to
                            fostering a "happy and productive" work environment.</p>
                    </a>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12 mb-4 awards-box" data-category="BusinessAndInnovation"
                data-aos="zoom-in-up" data-aos-duration="1500" data-aos-delay="150">
                <div class="award-card new-inc-image">
                    <a href="https://www.inc.com/profile/occams-advisory" target="_blanks">
                        <img src="https://occamsadvisory.com/wp-content/uploads/2023/09/new-incpower.webp" alt=""
                            height="118" width="157">
                        <hr>
                        <h1 class="subheadline_medium">INC POWER PARTNER - OCT, 2023</h1>
                        <h6 class="caption-1">Top choice for startups & small businesses: Occams.</h6>
                        <p class="body-text-2">This recognition by Inc. highlights companies that have made substantial
                            contributions to their
                            industry, demonstrating Occams' leadership and impact in their sector.</p>
                    </a>
                </div>
            </div>




            <div class="col-lg-4 col-md-6 col-sm-12 mb-4 awards-box" data-category="BusinessAndInnovation"
                data-aos="zoom-in-up" data-aos-duration="2000" data-aos-delay="250">
                <div class="award-card ai-image">
                    <a href="https://www.acquisition-international.com/redefining-business-advisory-services/"
                        target="_blank">
                        <img src="https://occamsadvisory.com/wp-content/uploads/2023/09/new-ai.webp" alt=""
                            height="61" width="243">
                        <hr>
                        <h1 class="subheadline_medium">ACQUISITION INTERNATIONAL'S</h1>
                        <h6 class="caption-1">Best Sme Business Advisory Firm - 2021 And 2022.</h6>
                        <p class="body-text-2">This award honors the best small and medium-sized enterprise (SME) advisory
                            firms. Occams'
                            receipt of
                            this award for two consecutive years indicates their excellence in providing advisory services
                            to
                            SMEs.</p>
                    </a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-12 mb-4 awards-box" data-category="BusinessAndInnovation"
                data-aos="zoom-in-up" data-aos-duration="1000">
                <div class="award-card startup-image">
                    <img src="https://occamsadvisory.com/wp-content/uploads/2023/09/new-startup.webp" alt=""
                        height="113" width="113">
                    <hr>
                    <h1 class="subheadline_medium">STARTUPS</h1>
                    <h6 class="caption-1">60 Best San Diego Fintech Startups The Future Of Fintech 2020 And 2021.</h6>
                    <p class="body-text-2">This recognition places Occams among the top fintech startups in San Diego,
                        illustrating their
                        innovative approaches in financial technology and their potential to shape the future of the fintech
                        industry.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-12 mb-4 awards-box" data-category="BusinessAndInnovation"
                data-aos="zoom-in-up" data-aos-duration="1500" data-aos-delay="150">
                <div class="award-card inc-image">
                    <img src="https://occamsadvisory.com/wp-content/uploads/2023/09/new-cfo.webp" alt=""
                        height="77" width="137">
                    <hr>
                    <h1 class="subheadline_medium">CFO Tech Outlook</h1>
                    <h6 class="caption-1">Top Risk & Compliance Consulting Services Companies – 2019.</h6>
                    <p class="body-text-2">This award recognizes Occams as a leading company in providing risk and
                        compliance consulting
                        services, underscoring their expertise and effectiveness in this critical business area.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="spacing"></div>
@stop

@push('bottom_script')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const tabButtons = document.querySelectorAll(".tab-button-new");
            const awardBoxes = document.querySelectorAll(".awards-box");

            tabButtons.forEach(button => {
                button.addEventListener("click", () => {
                    const selectedCategory = button.dataset.category.trim().toLowerCase();

                    // Update active state
                    tabButtons.forEach(btn => btn.classList.remove("active"));
                    button.classList.add("active");

                    // Filter awards
                    awardBoxes.forEach(box => {
                        const boxCategories = (box.dataset.category || "")
                            .split(",")
                            .map(cat => cat.trim().toLowerCase());

                        const match = selectedCategory === "all" || boxCategories.includes(
                            selectedCategory);

                        box.style.display = match ? "block" : "none";
                        box.style.opacity = match ? "1" : "0";
                    });

                    // If using AOS animations, refresh:
                    if (typeof AOS !== 'undefined') AOS.refresh();
                });
            });
        });
    </script>



    <script>
        // JavaScript to handle tab switching
        document.addEventListener('DOMContentLoaded', function() {
            const tabButtons = document.querySelectorAll('.tab-button');

            tabButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Remove 'active' class from all buttons
                    tabButtons.forEach(btn => btn.classList.remove('active'));
                    // Add 'active' class to the clicked button
                    button.classList.add('active');
                });
            });
        });
    </script>
@endpush
