@extends('layouts.new-layout')

@section('title', 'Research and Development Tax Credit (R&D) Service - Occams Advisory')

@section('meta_description',
    'Research and Development (R&D) tax credit supports businesses that work on innovative
    projects in science and technology. You may be able to claim Corporation Tax relief if your project meets the standard
    definition of R&D.')

@section('meta_keywords',
    'R&D Tax Credits, Research and Development Tax Credit, R&D credit, Claim R&D Tax Credits,
    Claim R&D Credit, Claim, Research and Development Tax Credit')

    @push('top_css')
<style>
            /* Montserrat */
            /* @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@100&display=swap'); */

            .rnd-history-margin {
                margin: 80px auto;
            }

            .rnd-histy-content {
                display: flex;
                align-items: center;
            }

            .rnd-history-cntner p {
                /* padding: 0px 20px; */
                margin: unset;
                font-size: 16px;
                color: #343434;
                font-family: "Lato", arial, sans-serif;
            }

            .rnd-history-cntner button {
                color: #FF6A00;
                background-color: white;
                padding: 21px 18px 24px 20px;
                border-radius: 50%;
                font-size: 28px;
                line-height: 56px;
                font-weight: 700;
                border: 1px solid #D8D8D8;
                cursor: auto;
                font-family: "Lato", arial, sans-serif;
            }

            .progress {
                background-image: linear-gradient(90deg, #1758A8, #FF6A00);
            }

            .year-ballon {
                display: flex;
                justify-content: center;
                position: relative;
            }

            .year-ballon-down {
                display: flex;
                justify-content: center;
                position: relative;
            }

            .year-ballon::after {
                content: "";
                position: absolute;
                top: 0px;
                left: 50%;
                width: 1px;
                height: 265px;
                background-color: #D8D8D8;
                transform: translateX(-50%);
                z-index: -1;
            }

            .white-ball-up {
                position: relative;
            }

            .white-ball-up-two {
                position: relative;
            }

            .white-ball-down {
                position: relative;
            }

            .white-ball-down-second {
                position: relative;
            }

            .white-ball-down-second::before {
                content: "";
                position: absolute;
                left: 399px;
                bottom: 199px;
                width: 9px;
                height: 9px;
                background-color: white;
                border-radius: 50%;
                z-index: 1;
            }

            .white-ball-down::before {
                content: "";
                position: absolute;
                left: 399px;
                bottom: 226px;
                width: 9px;
                height: 9px;
                background-color: white;
                border-radius: 50%;
                z-index: 1;
            }

            .white-ball-up-two::after {
                content: "";
                position: absolute;
                left: -139px;
                bottom: -130px;
                width: 9px;
                height: 9px;
                background-color: white;
                border-radius: 50%;
                z-index: 1;
            }

            .white-ball-up::before {
                content: "";
                position: absolute;
                left: -139.5px;
                bottom: -90px;
                width: 9px;
                height: 9px;
                background-color: white;
                border-radius: 50%;
                z-index: 1;
            }

            .year-ballon::before {
                content: "";
                position: absolute;
                left: 126.5px;
                bottom: -178px;
                width: 16px;
                height: 16px;
                background-color: #1758A8;
                border-radius: 50%;
                z-index: -1;
            }

            .year-ballon-down::after {
                content: "";
                position: absolute;
                top: -141px;
                left: 50%;
                width: 1px;
                height: 140px;
                background-color: #D8D8D8;
                z-index: -1;
            }

            .year-ballon-down::before {
                content: "";
                position: absolute;
                left: 127px;
                top: -157px;
                width: 16px;
                height: 16px;
                background-color: #1758A8;
                border-radius: 50%;
                z-index: -1;
            }

            .slick-prev {
                color: white !important;
                font-size: 29px;
                z-index: 22;
                left: 1013px;
                top: 330px;
            }

            .slick-next {
                right: 22px;
                color: white !important;
                font-size: 29px;
                top: 330px
            }

            .slick-next:hover {
                color: white !important;
            }

            .rnd-blue-clr {
                color: #1758A8;
                font-size: 38px;
                font-weight: bold;
                font-family: Lato, arial, sans-serif;
            }

            .rnd-orange-clr {
                color: #FF6A00;
                font-size: 30px;
                font-weight: bold;
                font-family: Lato, arial, sans-serif;
            }

            .left-box-space {
                padding: 30px 0px 30px 30px;
            }

            .right-box {
                padding: 20px 0px 0px 0px;
            }

            .right-box img {
                border-radius: 50%;
            }

            .fa-arrow-left:hover {
                color: white;
            }

            .fa-arrow-left:active {
                color: white;
            }

            .custom-active {
                background-color: #FF6A00 !important;
                color: #fff !important;
                font-weight: 500;
                border: none !important;
            }

            .step_main p {
                font-size: 18px !important;
            }

            .rnd-tax-calendly {
                display: flex;
                flex-direction: column;
                align-items: flex-end;
            }

            .rnd-history-title h1 {
                text-align: center !important;
            }


            /* mobile device css  */

            @media screen and (min-width:0px) and (max-width:600px) {
                .new-rnd-banner-slider p {
                    padding: 0px 0px 0px 0px !important;
                }

                .federal-tax-section p {
                    padding: 0px 0px 0px 0px !important;
                }

                .rnd-qualify h1 {
                    line-height: 36px !important;
                    padding: 0px 0px 10px 0px !important;
                }

                .rnd-slider-inner-div h1 {
                    padding-top: 30px !important;
                    line-height: unset !important;
                    padding-bottom: 20px !important;
                }

                .part-box-position {
                    position: relative !important;
                    left: 12px !important;
                }

                .talk_expert_mob_img img {
                    border-radius: 50%;
                }

                .talk_expert_text {
                    padding: 0px 10px 20px 10px !important;
                }

                .step_main h1 {
                    font-size: 36px !important;
                    /* line-height: 26px !important; */
                }

                .step_main_btn-mobile {
                    margin-bottom: 40px !important;
                }

                .step_main p {
                    line-height: 26px !important;
                    padding-block: 30px !important;
                }
            }

            .talk_expert_img img {
                border-radius: 50%;
            }

            .spacing-rnd {
                padding: 30px 0px;
            }

            .talk_expert_text {
                padding: 0px 0px 30px 0px;
            }

            .rnd-tax-banner-box a {
                padding: 16px 140px 16px 133px;
            }

            .rnd-tax-banner-box p {
                line-height: 30px;
            }

            .occams-group-section {
                text-align: center;
            }

            .occams-group-section h1 {
                color: #1758A8;
                font-size: 28px;
                line-height: 50px;
                font-weight: 700;
            }

            .occams-group-section p {
                padding: 0px 200px;
                font-size: 16px;
                line-height: 30px;
                letter-spacing: 1px;

            }

            .occams-group-section-card {
                background-color: white;
                border-radius: 25px;
                border: 1px solid #7070706b;
                display: flex;
                justify-content: center;
                align-items: center;
                flex-direction: column;
                padding: 50px 50px 20px 50px;
                margin: 5px 0px 20px 0px;
            }

            .occams-group-section-card p {
                color: #1758A8;
                font-size: 22px;
                text-align: center;
                line-height: 28px;
                margin-top: 20px;
                font-weight: 600;
            }

            .occams-group-section-card img {
                width: 70px;
            }

            .setc-new-lp {
                background-image: url('./assets/images/setc-lp-new-banner.webp');
                background-position: center;
                background-size: cover;
                background-repeat: no-repeat;
            }

            .rnd-tax-banner-box {
                padding: 100px 0px 20px 0px;
            }

            .claim-rnd-tax h1 {
                color: #1758A8;
                font-size: 40px;
                line-height: 44px;
                font-weight: 700;
            }

            .claim-rnd-tax h2 {
                color: #FF6A00;
                font-size: 30px;
                line-height: 44px;
            }

            .claim-rnd-tax ul li {
                color: #707070;
                font-size: 18px;
                line-height: 36px;
            }

            .claim-rnd-tax p {
                color: #707070;
                font-size: 18px;
                line-height: 36px;
            }

            .stc-whitepaper h1 {
                color: #1758A8;
                font-size: 38px;
                font-weight: 600;
                text-align: center;
                margin-bottom: 30px;
            }

            .wp-list p {
                font-size: 18px;
                color: #1A1A1A;
                line-height: 30px;
                padding: 0px 0px 10px 0px;
                margin: 0px;
            }

            .wp-list ul li {
                font-size: 16px;
                color: #1A1A1A;
                line-height: 24px;
                padding: 10px 0px;

            }

            .wp-img img {
                width: 100%;
            }

            .claim-rnd-tax-step img {
                width: 85%;
            }

            @media screen and (min-width: 0px) and (max-width: 598px) {
                .rnd-tax-banner-box {
                    padding: 100px 0px 50px 0px !important;
                }
            }

            .wp-cta {
                margin-top: 30px;
            }
        </style>
    @endpush

@section('content')
    <div class="container-fluid setc-new-lp  pt-5 pb-5" id="check_your_business_eligibility">
        <div class="container">
            <div class="row">
                <div class=" col-md-12 col-lg-12">
                    <div class="rnd-tax-banner-box step_main">
                        <h1>What Qualifies for the R&D Tax Credit?</h1>
                        <p>
                            Forget fancy labs and scientists in white coats! The R&D Credit isn't about rewarding everyday
                            activities, but about giving companies a boost to grow and compete. From manufacturers to
                            software developers, businesses across industries can use this credit to invest in their people
                            and operations.
                            <br> <br>
                            With over 12 years of experience helping U.S. businesses, Occams Advisory has unlocked R&D tax
                            credits for several companies. Many of these businesses were surprised to learn they qualified
                            for this valuable incentive.

                        </p>
                        <div class="step_main_btn-mobile mt-3  mb-1">
                            <a href="#check-eligibility" class="apponmt-btn-white text-center"
                                style="color: #0087bd !important; font-family:unset !important;">
                                <span class="btn-text-apponmt">Book A Free Consultation<i
                                        class="fas fa-arrow-right"></i></span>
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>



<div class="spacing-rnd"></div>


    <div id="history" class="container section mobile_display_none" data-aos="fade-up" data-aos-duration="500"
        data-aos-delay="10">
        <div class="row">
            <div class="col-sm-12 rnd-history-title">
                <h1>THE HISTORY</h1>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <img src="./assets/images/stc-timeline.png" alt="" class="img-fluid">
            </div>
        </div>
    </div>

    <div class="container mobile_display_block" data-aos="fade-up" data-aos-duration="500" data-aos-delay="10">
        <div class="row">
            <div class="col-sm-12 rnd-history-title">
                <h1>THE HISTORY</h1>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <img src="./assets/images/stc-timeline-mobile.png" alt="" class="img-fluid">
            </div>
        </div>
    </div>

    <div class="spacing"></div>

    <section id="industry-qualify" class="rnd-sect-slider section d-none d-lg-block d-md-none d-sm-none"
        data-aos="fade-up" data-aos-duration="500">
        <div class="container">
            <div class="row">
                <div class="col-md-10 mx-auto rnd-slider-heading" data-aos="fade-up" data-aos-duration="500"
                    data-aos-delay="200">
                    <h1>HOW VARIOUS INDUSTRIES QUALIFY?</h1>
                </div>
            </div>
            <div class="row">
                <div class="col-md-10 mx-auto slider-upper-tab" data-aos="fade-up" data-aos-duration="1000"
                    data-aos-delay="600">
                    <button class="slide-btn" data-slide-index="0">Agriculture</button>
                    <button class="slide-btn" data-slide-index="1">Manufacturing</button>
                    <button class="slide-btn" data-slide-index="2">Engineering</button>
                    <button class="slide-btn" data-slide-index="3">Architecture</button>
                    <button class="slide-btn" data-slide-index="4">Software Development</button>
                    <button class="slide-btn" data-slide-index="5">BioTech</button>
                </div>
            </div>
            <div class="row">
                <div class="col-md-10 mx-auto rnd-qulify-slider" data-aos="fade-up" data-aos-duration="1000"
                    data-aos-delay="1200">
                    <div class="rnd-slider-inner-div" id="agriculture">
                        <p>Many agribusiness businesses perform activities that qualify for the R&D tax credit <br> without
                            realizing
                            it. Examples include:</p>
                        <ul>
                            <li>Experimenting with or developing new fertilizers</li>
                            <li>Hybridizing or developing new strains of crops, plants, or livestock, including developing
                                new
                                gene transfer techniques</li>
                            <li>Developing new feeds or feeding techniques for livestock</li>
                            <li>Implementing new ways to protect crops or livestock from disease</li>
                            <li>Improving harvesting practices, such as automating processes</li>
                            <li>Implementing precision farming techniques in attempt to increase yield and/or production
                                efficiency</li>
                            <li>Developing and implementing new irrigation systems</li>
                            <li>Implementing new equipment to improve harvest cycle times</li>
                            <li>Working to optimize the treatment and management of farm wastes in an energy efficient
                                manner
                            </li>
                        </ul>


                        <p>IRS tax regulations outline a straightforward 4-part test that creates a fairly low bar for
                            qualification.</p>
                    </div>

                    <div class="rnd-slider-inner-div" id="manufacturing">

                        <p>Many manufacturers perform activities that qualify for the R&D tax credit
                            without realizing it. Some examples of activities that often qualify include:</p>
                        <ul>
                            <li>Improving product quality</li>
                            <li>Development of second generation products</li>
                            <li>Product development using computer-aided design tools</li>
                            <li>Tooling and equipment fixture design and development</li>
                            <li>Optimizing manufacturing processes</li>
                            <li>Designing manufacturing equipment</li>
                            <li>Designing, constructing, and testing prototypes</li>
                            <li>Designing and developing cost-effective operational processes</li>
                            <li>Alternative material testing</li>
                            <li>Evaluating and determining the most efficient flow of material</li>
                            <li>Increasing manufacturing capabilities and production capacities</li>
                            <li>Increasing manufacturing capabilities and production capacities</li>
                        </ul>
                        <p>IRS tax regulations outline a straightforward 4-part test that creates a fairly low
                            bar for qualification.
                        </p>
                    </div>

                    <div class="rnd-slider-inner-div" id="engineering">

                        <p>Many engineers perform activities that qualify for the R&D tax credit without
                            realizing it. Examples include:</p>
                        <ul>
                            <li>Building information modeling</li>
                            <li>Improving or determining alternative structural designs or systems</li>
                            <li>Developing sustainable designs</li>
                            <li>Testing designs</li>
                            <li>Developing and testing new materials</li>
                            <li>Environmental design and impact studies</li>
                            <li>Developing and testing waste disposal processes</li>
                            <li>Developing or improving alternative heating, cooling, ventilzation, lighting, water, or
                                electricity systems</li>
                            <li>And more...</li>
                        </ul>
                        <p>IRS tax regulations outline a straightforward 4-part test that creates a fairly low
                            bar for qualification.
                        </p>
                    </div>


                    <div class="rnd-slider-inner-div archi-bg" id="architecture">

                        <p>Many architecture firms perform activities that qualify for the R&D tax credit
                            without realizing it. Examples include:
                        </p>
                        <ul>
                            <li>Developing new or improved designs</li>
                            <li>Evaluating alternative designs to meet or overcome complex client
                                requirements, site conditions, or building codes</li>
                            <li>Evaluating alternative designs and materials for structural or
                                energy optimization, and/or to achieve LEED certification</li>
                            <li>Determining or testing optimal designs for lighting, acoustical, or
                                visual qualities within a structure</li>
                            <li>Using building information modeling and computational analysis
                                tools to assess designs for various functional requirements</li>
                            <li>Developing schematic designs, site plans, and elevation drawings</li>
                            <li>Designing areas for building systems</li>
                            <li>Developing environmentally friendly buildings</li>
                        </ul>


                        <p>IRS tax regulations outline a straightforward 4-part test that creates a fairly low bar for
                            qualification.</p>
                    </div>

                    <div class="rnd-slider-inner-div" id="software">

                        <p>Many software developers perform activities that qualify for the R&D tax credit
                            without realizing it. Examples include:</p>
                        <ul>
                            <li>Designing and developing new or improved technologies, algorithms,
                                applications, or database</li>
                            <li>Programming code</li>
                            <li>Designing and developing software architecture</li>
                            <li>Developing operating systems and compilers</li>
                            <li>Creating mockups, UX design, or technical design work</li>
                            <li>Testing automation to ensure quality during development</li>
                            <li>Establishing functional relationships between software modules for
                                internal use or to better serve clients</li>
                            <li>Compiling, programming, and testing software source code</li>
                            <li>Developing feature enhancements</li>
                            <li>Improving internal processes and conducting QA testing during
                                development
                            </li>
                        </ul>
                        <p></p>
                    </div>

                    <div class="rnd-slider-inner-div" id="biotech">

                        <p>Many biotech firms perform activities that qualify for the R&D tax credit without
                            realizing it. Examples include:</p>
                        <ul>
                            <li>Developing computational techniques to advance bioinformatics</li>
                            <li>Creating new or enhanced production processes utilizing enzymes</li>
                            <li>Developing or enhancing genetic modification tools or techniques for
                                agriculture or livestock</li>
                            <li>Developing new or improved cultivation of plants through micropropagation or genetic
                                modification</li>
                            <li>Developing new or improved processes to degrade contaminants in a
                                polluted environment</li>
                            <li>Developing biosynthetic processes to convert substrates into more
                                complex products</li>
                            <li>Designing new biomaterials to support tissue formation for medical
                                application
                            </li>
                            <li>Developing new or improved gene therapy procedures</li>
                            <li>Testing to satisfy regulatory requirements
                            </li>
                        </ul>


                        <p>IRS tax regulations outline a straightforward 4-part test that creates a fairly low bar for
                            qualification.</p>
                    </div>

                </div>
            </div>
        </div>

    </section>

    <div class="spacing d-none d-sm-none d-md-none d-lg-block"></div>

    <div class="container section" id="how-to-claim">
        <div class="row">
            <div class="col-md-12 col-lg-6">
                <div class="claim-rnd-tax-step">
                    <img src="./assets/images/step-image.png" alt="step">
                </div>

            </div>
            <div class="col-md-12 col-lg-6">
                <div class="claim-rnd-tax">
                    <h1>How to claim R&D tax credits?</h1>
                    <h2>To prepare your claim, you'll need:</h2>

                    <ul>
                        <li>To assess which projects qualify</li>
                        <li>Gather your R&D costs</li>
                        <li>Apportion these costs to each R&D project, and write a technical report which cover all projects
                            if you have 3 or fewer. If you have more than 3 projects your report should include at least 3
                            projects which cover 50% of the cost.</li>
                    </ul>
                    <p>Before you claim, you must submit an Additional Information Form (AIF), which requires information
                        from the technical and costing reports. You'll also need to check whether you need to notify HMRC in
                        advance. You'll submit your R&D tax claim using your Company Tax Return.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="spacing"></div>

       {{-- calendly  --}}
       <section id="check-eligibility" class="section">
        <div class="container ">
            <div class="row">
                <div class="col-md-12 book-a-free text-center home-globally">
                    <h1 data-aos="zoom-in-up" data-aos-duration="1000">
                        <span class="new-color">Book A Free Consultation</span>
                    </h1>
                    <p style="margin-bottom:10px;" class="para_cal" data-aos="zoom-in-down" data-aos-duration="1000">
                        Book a
                        no-obligation 15-minute
                        consult and join thousands of other<br> business that we are helping qualify for the program.</p>
                </div>
            </div>
        </div>


        <div class="container">
            <div class="row">
                <div class="col-lg-12" id="talk_to_us">
                    <div class="rnd-tax-calendly">
                        <iframe src="https://calendly.com/occams-connect1/taxcredits-lp" width="100%" height="680px"
                            frameborder="0" style=" border-radius: 22px;"></iframe>
                        <script type="text/javascript" src="https://assets.calendly.com/assets/external/widget.js" async></script>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="spacing"></div>


    <section class="section" id="why-occams">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="occams-group-section">
                        <h1>Why Occams</h1>
                        <p>We are the leading experts in tax credits and incentives. Since 2002, we have helped U.S.
                            businesses
                            grow their operations and stay ahead of the competition. To date, we have delivered billions in
                            refunds to over 27,000 businesses.</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="occams-group-section-card">
                        <img src="./assets/images/lp-inst-expert.svg" alt="insdutry">
                        <p>800+ Industry Experts <br><br></p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="occams-group-section-card">
                        <img src="./assets/images/lp-divison.svg" alt="division">
                        <p>Five Former IRS and <br> Division Commissioners</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="occams-group-section-card">
                        <img src="./assets/images/lp-legist.svg" alt="legist">
                        <p>Former Legislators <br><br></p>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <div class="spacing"></div>



    {{-- How to claim R&D tax credits?  --}}





    {{-- R&D Tax Credit Calculator --}}


    <section class="section" id="expert-talk">
        <div class="container">
            <div class="row">
                <div class="col-md-12  text-center">
                    <div class="talk_expert_text ">
                        <h1>
                            <span class="new-color" style="font-size: 38px !important">Talk with our Tax Experts today!
                            </span>
                        </h1>
                    </div>
                </div>
            </div>
        </div>

        <div class="container talk_expert" data-aos="fade-up" data-aos-duration="1000">
            <div class="row">
                <div class="col-md-12 mobile_display_none left-space-expert talk_expert_img">
                    <div class="row">

                    </div>
                    <div class="row">

                        <div class="col-md-3 text-center">
                            <img src="https://occamsadvisory.com/assets/images/Anupam-Satyashel-1.webp"
                                alt=" Anupam Satyasheel" width="150" height="150" class="img-fluid">
                            <a href="https://www.linkedin.com/in/anupamsatyasheel/" target="_blank">
                                <p><i class="fa-brands fa-linkedin"></i> Anupam Satyasheel <br>22+ Years Experience</p>
                            </a>
                        </div>
                        <div class="col-md-3 text-center">
                            <img src="https://occamsadvisory.com/assets/images/david-king-slider.webp" alt="David King"
                                width="150" height="150" class="img-fluid">
                            <a href="https://www.linkedin.com/in/thekingconsulting/" target="_blank">
                                <p><i class="fa-brands fa-linkedin"></i> David King <br>20+ Years Experience</p>
                            </a>
                        </div>
                        <div class="col-md-3 text-center">
                            <img src="https://occamsadvisory.com/blog/wp-content/uploads/2024/04/Occams-Day-1-Westin-12-copy_1.webp"
                                alt="Maria Antonia" width="150" height="150" class="img-fluid">
                            <a href="https://www.linkedin.com/in/joshwestfall/" target="_blank">
                                <p><i class="fa-brands fa-linkedin"></i> Josh Westfall <br>5+ Years Experience</p>
                            </a>
                        </div>
                        <div class="col-md-3 text-center">
                            <img src="https://occamsadvisory.com/blog/wp-content/uploads/2024/03/Priyanka-B-1.webp"
                                alt="Rajat Garg" width="150" height="150" class="img-fluid">
                            <a href="https://www.linkedin.com/in/priyanka-bathwal-54708365/?original_referer=https%3A%2F%2Foccamsadvisory.com%2F"
                                target="_blank">
                                <p><i class="fa-brands fa-linkedin"></i> Priyanka Bathwal <br> 12+ Years Experience</p>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-xs-12 mobile_display_block pt-4">
                    <div class="row">
                        <div class="slider_slick-team talk_expert_mob_img col-md-12">
                            <div class="slide text-center">
                                <img src="https://occamsadvisory.com/assets/images/Anupam-Satyashel-1.webp"
                                    alt=" Anupam Satyasheel" height="150" class="mx-auto">
                                <a href="https://www.linkedin.com/in/anupamsatyasheel/" target="_blank">
                                    <p><i class="fa-brands fa-linkedin"></i> Anupam Satyasheel <br>22+ Years Experience</p>
                                </a>
                            </div>
                            <div class="slide text-center">
                                <img src="https://occamsadvisory.com/assets/images/david-king-slider.webp"
                                    alt="David King" height="150" class="mx-auto">
                                <a href="https://www.linkedin.com/in/thekingconsulting/" target="_blank">
                                    <p><i class="fa-brands fa-linkedin"></i> David King <br>20+ Years Experience</p>
                                </a>
                            </div>
                            <div class="slide text-center">
                                <img src="https://occamsadvisory.com/blog/wp-content/uploads/2024/04/Occams-Day-1-Westin-12-copy_1.webp"
                                    alt="Josh" height="150" class="mx-auto">
                                <a href="https://www.linkedin.com/in/joshwestfall/" target="_blank">
                                    <p><i class="fa-brands fa-linkedin"></i> Josh Westfall <br>5+ Years Experience</p>
                                </a>
                            </div>
                            <div class="slide text-center">
                                <img src="https://occamsadvisory.com/blog/wp-content/uploads/2024/03/Priyanka-B-1.webp"
                                    alt="Priyanka" height="150" class="mx-auto">
                                <a href="https://www.linkedin.com/in/priyanka-bathwal-54708365/?original_referer=https%3A%2F%2Foccamsadvisory.com%2F"
                                    target="_blank">
                                    <p><i class="fa-brands fa-linkedin"></i>Priyanka Bathwal <br>12+ Years Experience</p>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="spacing"></div>

    {{-- Whitepaper  --}}
    <section id="white-paper" class="section">
        <div class="container ">
            <div class="row">
                <div class="col-lg-12">
                    <div class="stc-whitepaper">
                        <h1>
                            <span class="new-color">Whitepaper</span>
                        </h1>
                    </div>
                </div>
            </div>
        </div>

        <div class="container">
            <div class="row">
                <div class="col-lg-12 d-flex align-items-center">
                    <div class="wp-list">
                        <p>The R&D Tax Credit: Driving American Innovation & Job Creation In this whitepaper, you will
                            learn:
                        </p>
                        <ul>
                            <li>Which industries and companies are benefiting the most from the R&D credit
                                credit in their tax planning and why they need to include it</li>
                            <li>Why changes relating
                                to laws, regulations, guidance, and court decisions have greatly expanded the number of
                                companies that are eligible for the credit</li>
                            <li>Why business owners and CPAs tend to overlook the R&D</li>
                        </ul>
                        <div class="wp-cta">
                            <a href="./assets/documents/r&d-white-paper.pdf" target="_blank" class="orange_button"
                                download tabindex="-1"><span class="btn-text-orange">Download Now<i
                                        class="fas fa-arrow-right"></i></span></a>
                        </div>
                    </div>
                </div>
                {{-- <div class="col-lg-6">
                    <div class="wp-img">
                        <img src="./assets/images/lp-wp.jpg" alt="wp-image">
                    </div>
                </div> --}}
            </div>
        </div>
    </section>
    <div class="spacing"></div>
@stop

@push('bottom_script')
    <script src="https://cdn.jsdelivr.net/npm/animejs"></script> <!-- Include Anime.js -->
    <script src="./assets/js/website-animation.js"></script>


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
        $(document).ready(function() {
            // Initial setup
            $(".nav-main-box").addClass("nav-logo");
            $(".logo_mobile").attr("src", "https://occamsadvisory.com/wp-content/uploads/2023/09/white_logo.svg");
            $('.ham-menu span').css('background-color', 'white');
        });

        $(window).scroll(function() {
            // Change logo and hamburger menu color based on scroll position
            if ($(document).scrollTop() > 50) {
                $(".logo_mobile").attr("src", "assets/Occams_Logo_SVG.svg");
                $('.ham-menu span').css('background-color', '#0087bd');
            } else {
                $(".logo_mobile").attr("src",
                    "https://occamsadvisory.com/wp-content/uploads/2023/09/white_logo.svg");
                $('.ham-menu span').css('background-color', 'white');
            }
        });
    </script>

    <script>
        $(document).ready(function() {
            $('.rnd-qulify-slider-mobile').slick({
                slidesToShow: 1,
                slidesToScroll: 1,
                autoplay: true,
                arrows: true,
                dots: true,
                prevArrow: '<button type="button" class="slick-prev"><i class="fa-solid fa-arrow-left"></i></button>',
                nextArrow: '<button type="button" class="slick-next"><i class="fa-solid fa-arrow-right"></i></button>',
                fade: true,
                cssEase: 'linear',
                autoplaySpeed: 2000
            });
        });
        $(document).ready(function() {
            $('.slider_slick-team').slick({
                slidesToShow: 1,
                slidesToScroll: 1,
                autoplay: false,
                dots: true,
                arrows: false,
                prevArrow: '<button type="button" class="slick-prev"><i class="fa-solid fa-arrow-left"></i></button>',
                nextArrow: '<button type="button" class="slick-next custom-active"><i class="fa-solid fa-arrow-right"></i></button>',
                fade: true,
                cssEase: 'linear',
                // centerMode: true,
                // centerPadding: '25%',
                autoplaySpeed: 2000,

            });
        });
    </script>

    <script>
        $(document).ready(function() {
            var slider = $('.rnd-qulify-slider');

            slider.slick({
                slidesToShow: 1,
                slidesToScroll: 1,
                autoplay: true,
                arrows: true,
                prevArrow: '<button type="button" class="slick-prev"><i class="fa-solid fa-arrow-left"></i></button>',
                nextArrow: '<button type="button" class="slick-next"><i class="fa-solid fa-arrow-right"></i></button>',
                // fade: true,
                // cssEase: 'linear',
                autoplaySpeed: 2000
            });

            // Apply custom-active class to the first button initially
            $('.slide-btn[data-slide-index="0"]').addClass('custom-active');

            // Event handler for afterChange event
            slider.on('afterChange', function(event, slick, currentSlide) {
                // Remove custom-active class from all buttons
                $('.slide-btn').removeClass('custom-active');
                // Add custom-active class to the button corresponding to the current slide
                $('.slide-btn[data-slide-index="' + currentSlide + '"]').addClass('custom-active');
            });

            // Button click handlers
            $('.slide-btn').click(function() {
                var slideIndex = $(this).data('slide-index');
                slider.slick('slickGoTo', slideIndex);
            });
        });
    </script>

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
@endpush
