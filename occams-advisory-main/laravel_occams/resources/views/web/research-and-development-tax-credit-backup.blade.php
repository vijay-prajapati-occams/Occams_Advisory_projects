@extends('layouts.new-layout')

@section('title', 'Research and Development Tax Credit (R&D) Service - Occams Advisory')

@section('meta_description', 'Research and Development (R&D) tax credit supports companies that work on innovative
    projects in science and technology. You may be able to claim Corporation Tax relief if your project meets the standard
    definition of R&D.')

@section('meta_keywords', 'R&D Tax Credits, Research and Development Tax Credit, R&D credit, Claim R&D Tax Credits,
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
            }

            .talk_expert_img img {
                border-radius: 50%;
            }

            .spacing-rnd {
                padding: 30px 0px;
            }
        </style>
    @endpush

@section('content')

    <section class="new-rnd-banner mobile_display_none" >
        <div class="container">
            <div class="row">
                <div class="col-md-10 mx-auto ">
                    <div class="new-rnd-banner-slider">
                        <h1 class="rnd-text">R&D CREDITS</h1>
                        <p class="rnd-para">What if you could save thousands of dollars annually in taxes—all thanks to work
                            you’re already
                            doing? Through R&D tax credits, you can</p>
                        <a href="#sch_free_c" class="apponmt-btn-white"
                            style="color: #0087bd !important; font-family:unset !important;">
                            <span class="btn-text-apponmt">Book an apointment
                                <i class="fas fa-arrow-right"></i></span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="new-rnd-banner-mobile mobile_display_block" >
        <div class="container">
            <div class="row">
                <div class="col-md-10 mx-auto ">
                    <div class="new-rnd-banner-slider">
                        <h1 class="rnd-text">R&D CREDITS</h1>
                        <p class="rnd-para">What if you could save thousands of dollars annually in taxes—all thanks to work
                            you’re already
                            doing? Through R&D tax credits, you can</p>
                        <a href="#sch_free_c" class="apponmt-btn-white"
                            style="color: #0087bd !important; font-family:unset !important;">
                            <span class="btn-text-apponmt">Book an apointment
                                <i class="fas fa-arrow-right"></i></span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

   

    <div class="spacing-rnd"></div>

    <div class="container" data-aos="fade-up" data-aos-duration="500">
        <div class="row">
            <div class="col-md-10 federal-tax-section mx-auto">
                <h1>WHAT IS THE FEDERAL R&D TAX CREDIT?</h1>
                <p>Each year the U.S. government provides billions of dollars to innovative businesses for developing and
                    improving technologies, products, and processes.</p>
            </div>
        </div>
    </div>
    <div class="spacing"></div>

    <section class="rnd-history-section mobile_display_none">
        <div class="container" data-aos="fade-up" data-aos-duration="500" data-aos-delay="10">
            <div class="row">
                <div class="col-md-10 mx-auto rnd-history-title">
                    <h1>THE HISTORY</h1>
                </div>
            </div>
        </div>
        <div class="container rnd-history-cntner">
            <div class="row">
                <div class="col-md-10 mx-auto rnd-histy-content">
                    <div class="col-md year-ballon " data-aos="zoom-out" data-aos-duration="1000" data-aos-delay="100">
                        <button>1981</button>
                    </div>
                    <div class="col-md white-ball-up" data-aos="slide-down" data-aos-duration="2000" data-aos-delay="50">
                        <p>After repeated expirations and renewals, the <b>Protecting Americans from Tax Hikes Act</b>
                            permanently
                            extended the R&D tax credit while expanding its benefits to startups and small businesses.
                            Protecting Americans from Tax Hikes Act</p>
                    </div>
                    <div class="col-md year-ballon" data-aos="zoom-out" data-aos-duration="1000" data-aos-delay="100">
                        <button>2016</button>
                    </div>
                    <div class="col-md white-ball-up-two" data-aos="slide-down" data-aos-duration="1300"
                        data-aos-delay="50">
                        <p>Many growing businesses continue to miss the R&D credit. Some perceive it to be too complex
                            or
                            costly. Others mistakenly believe they don’t qualify.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="container rnd-history-margin">
            <div class="row">
                <div class="col-md-10 mx-auto progress"></div>
            </div>
        </div>
        <div class="container rnd-history-cntner">
            <div class="row">
                <div class="col-md-10 mx-auto rnd-histy-content">
                    <div class="col-md white-ball-down" data-aos="fade-up" data-aos-duration="1200" data-aos-delay="150">
                        <p>The <b>R&D Tax Credit</b> was introduced in the <b>Economic recovery tax Act</b> as a temporary
                            incentive
                            to
                            encourage additional research spending.</p>
                    </div>
                    <div class="col-md  year-ballon-down" data-aos="zoom-in" data-aos-duration="1000" data-aos-delay="100">
                        <button>2015</button>
                    </div>
                    <div class="col-md white-ball-down-second" data-aos="fade-up" data-aos-duration="1200"
                        data-aos-delay="150">
                        <p><b>$15 Billion</b> in R&D credits were claimed. But <b>87%</b> still went to large corporations.
                        </p>
                    </div>
                    <div class="col-md year-ballon-down" data-aos="zoom-out" data-aos-duration="1000" data-aos-delay="100">
                        <button style="padding: 21px 16px 24px 16px;">Today</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="container mobile_display_block" data-aos="fade-up" data-aos-duration="500" data-aos-delay="10">
        <div class="row">
            <div class="col-sm-12 rnd-history-title">
                <h1>THE HISTORY</h1>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <img src="https://occamsadvisory.com/blog/wp-content/uploads/2024/03/Group-58163.png" alt=""
                    class="img-fluid">
            </div>
        </div>
    </div>

    <div class="spacing"></div>

    <div class="container" data-aos="fade-up" data-aos-duration="1000">
        <div class="row">
            <div class="col-md-10 rnd-worth mx-auto">
                <h1>WHAT IS IT WORTH?</h1>
                <p>For most companies, the credit is worth 7-10% of qualified research expenditures. This is a
                    dollar-for-dollar credit against taxes owed which can dramatically lower your effective tax rate. Plus,
                    it can carry forward 20 years. For young businesses that are not yet profitable, applying the credit
                    against payroll taxes is a valuable, non-dilutive funding opportunity.</p>

                <h6>R&D tax credits can be used to offset:</h6>
                <ul>
                    <li>Income taxes if you're in a taxable position.</li>
                    <li>Alternative Minimum Tax(AMT) if you less then $50 million in average revenue for the three <br>
                        preceding years and you owe AMT in the current year.</li>
                    <li>Employer portion of payroll taxes up to $250,000 each year if you're a qualified small business.
                    </li>
                </ul>

            </div>
        </div>
    </div>

    <div class="spacing"></div>

    <section class="rnd-sect-slider mobile_display_none" data-aos="fade-up" data-aos-duration="500">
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
                    <button class="slide-btn" data-slide-index="1">Architecture</button>
                    <button class="slide-btn" data-slide-index="2">BioTech</button>
                    <button class="slide-btn" data-slide-index="3">Construction</button>
                    <button class="slide-btn" data-slide-index="4">Dentistry</button>
                    <button class="slide-btn" data-slide-index="5">Engineering</button>
                    <button class="slide-btn" data-slide-index="6">Food & Beverage</button>
                </div>
            </div>
            <div class="row">
                <div class="col-md-10 mx-auto  slider-lower-tab" data-aos="fade-up" data-aos-duration="1000"
                    data-aos-delay="800">
                    <button class="slide-btn" data-slide-index="7">Investment Management / FinTech</button>
                    <button class="slide-btn" data-slide-index="8">Manufacturing</button>
                    <button class="slide-btn" data-slide-index="9">Medical Devices</button>
                    <button class="slide-btn" data-slide-index="10">Pharmaceutical</button>
                    <button class="slide-btn" data-slide-index="11">Software Development</button>
                </div>
            </div>

            <div class="row">
                <div class="col-md-10 mx-auto rnd-qulify-slider" data-aos="fade-up" data-aos-duration="1000"
                    data-aos-delay="1200">
                    <div class="rnd-slider-inner-div" id="agriculture">
                        <p>Many agribusiness companies perform activities that qualify for the R&D tax credit <br> without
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
                    <div class="rnd-slider-inner-div" id="construction">

                        <p>Many construction companies perform activities that qualify for the R&D tax
                            credit without realizing it. Examples include:</p>
                        <ul>
                            <li>Design and development of electrical, plumbing, HVAC, and energyefficient systems </li>
                            <li>Design and development of buildings, structures, and related components</li>
                            <li>Design and development of temporary systems such as shoring,
                                falsework, and dewatering systems</li>
                            <li>Development of new or improved processes, methods, and
                                techniques used in the construction process</li>
                            <li>Pre-construction planning, including structure, facility, or plant production design</li>
                            <li>Development or improvement of equipment</li>
                            <li>BIM modeling for design or sub-system coordination</li>
                            <li>Improvements to a building’s ability to withstand seismic events or
                                extreme weather</li>
                        </ul>
                        <p>IRS tax regulations outline a straightforward 4-part test that creates a fairly low
                            bar for qualification.
                        </p>
                    </div>

                    <div class="rnd-slider-inner-div" id="dentistry">

                        <p>Dentists perform many activities that qualify for the R&D tax credit. Examples
                            include:</p>
                        <ul>
                            <li>3D printing</li>
                            <li>Platelet Rich Plasma/Platelet Rich Fibrin (PRP/PRF) treatment development</li>
                            <li>Utilizing an on-site milling machine or in-house lab</li>
                            <li>Utilizing and making improvements to technologies</li>
                            <li>Creating new or improved processes, techniques, or methods</li>
                            <li>Creating and testing prototypes</li>
                            <li>Experimenting with alternative materials or attachment systems</li>
                            <li>Intra-oral scanning technology</li>
                            <li>Use of technology to accelerate time of treatment and fit of custom orthotics/prosthetics
                            </li>
                            <li>Nylon appliance development</li>
                        </ul>
                        <p>IRS tax regulations outline a straightforward 4-part test that creates a fairly low
                            bar for qualification</p>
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

                    <div class="rnd-slider-inner-div" id="foodbeverage">

                        <p>Many food & beverage manufacturers perform activities that qualify for the R&D tax credit without
                            realizing it. Examples include:</p>
                        <ul>
                            <li>Designing and developing new or improved processes to maintain quality and safety, meet
                                regulations, reduce costs, or improve consistency </li>
                            <li>Testing of product ingredient mixtures for desired flavor or aroma</li>
                            <li>Designing and developing new products to make traditional products healthier</li>
                            <li>Developing or redesigning packaging to improve shelf life,
                                sustainability, or durability</li>
                            <li>Developing new processes and techniques for the production of new
                                food products, including mixing times, batching sequences, and
                                cooking temperatures and durations</li>
                            <li>Development of new or improved preservative chemicals</li>
                            <li>Improving existing production processes to improve efficiency and
                                reduce waste, or to convert waste into energy</li>
                        </ul>
                        <p>IRS tax regulations outline a straightforward 4-part test that creates a fairly low
                            bar for qualification.</p>
                    </div>

                    <div class="rnd-slider-inner-div" id="fintech">

                        <p>Some fintech companies perform activities that qualify for the R&D tax credit
                            without realizing it. Some examples of qualifying activities include:</p>
                        <ul>
                            <li>Designing and developing algorithms, collateral tracking systems, and
                                research and simulation platforms
                            </li>
                            <li>Developing exchange gateways or connectivity</li>
                            <li>Researching and developing expense analysis and monitoring systems,
                                feed handlers, and quoting systems</li>
                            <li>Creating new or improved financing, cash, and trading platforms</li>
                            <li>Developing new tools and systems for portfolio management, predictive analytics, and risk
                                management</li>
                            <li>Developing pricing, relative value, and volatility tools and systems</li>
                            <li>Building quantitative research models and tools</li>
                        </ul>
                        <p>IRS tax regulations outline a straightforward 4-part test that creates a fairly low
                            bar for qualification.</p>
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

                    <div class="rnd-slider-inner-div" id="medical">

                        <p>Medical device companies perform many activities that qualify for the R&D tax
                            credit. Examples include:
                        </p>
                        <ul>
                            <li>Developing engineering drawings and specifications</li>
                            <li>Performing CAD modeling</li>
                            <li>Developing second-generation or improved products</li>
                            <li>Tooling and equipment fixture design and development</li>
                            <li>Conducting new product development and design</li>
                            <li>Developing unique computer numerical control programs</li>
                            <li>Developing a high-volume packaging process for use with a sterilized
                                medical product</li>
                            <li>Developing equipment that satisfies increasing regulatory
                                requirements</li>
                            <li>Programming software, compiling, and testing source code for
                                firmware</li>
                            <li>Conducting unit, integration, functional, and performance testing</li>
                            <li>Conducting clinical tests to satisfy government regulatory
                                requirements prior to commercialization</li>
                            <li>Generating prototypes and first articles of new products for testing
                                and validationImplementing automation processes or robotics
                            </li>
                            <li>And so on...</li>
                        </ul>
                        <p>IRS tax regulations outline a straightforward 4-part test that creates a fairly low
                            bar for qualification.
                        </p>
                    </div>

                    <div class="rnd-slider-inner-div" id="pharmaceutical">

                        <p>Many pharmaceutical companies perform activities that qualify for the R&D tax
                            credit without realizing it. Examples include:
                        </p>
                        <ul>
                            <li>Conducting drug research</li>
                            <li>Testing for quality assurance during development</li>
                            <li>Developing new compounds through pre-clinical and discovery
                                research</li>
                            <li>Improving automation processes</li>
                            <li>Designing and building prototypes</li>
                            <li>Improving existing products, in areas such as extending shelf
                                life, packaging, and reducing side effects
                            </li>
                            <li>Designing and developing drug delivery systems</li>
                            <li>Working on developments and research to comply with federal
                                regulations</li>
                            <li>Manufacturing and packaging trials for new products</li>
                        </ul>
                        <p>IRS tax regulations outline a straightforward 4-part test that creates a fairly low
                            bar for qualification</p>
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
                </div>
            </div>
        </div>

    </section>

    {{-- <div class="spacing"></div> --}}

    <div class="container mobile_display_block" data-aos="fade-up" data-aos-duration="1000">
        <div class="row">
            <div class="col-md-10 mx-auto rnd-qualify">
                <h1>HOW VARIOUS INDUSTRIES QUALIFY?</h1>
            </div>
        </div>
        <div class="row rnd-mobile-bg">
            <div class="rnd-qulify-slider-mobile col-md-10 mx-auto">
                <div class="rnd-slider-inner-div">
                    <h1>AGRICULTURAL</h1>
                    <p>Many agribusiness companies perform activities that qualify for the R&D tax credit <br> without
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
                <div class="rnd-slider-inner-div archi-bg">
                    <h1>ARCHITECTUE</h1>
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
                <div class="rnd-slider-inner-div">
                    <h1>BIOTECHNOLOGY</h1>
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
                <div class="rnd-slider-inner-div">
                    <h1>CONSTRUCTION</h1>
                    <p>Many construction companies perform activities that qualify for the R&D tax
                        credit without realizing it. Examples include:</p>
                    <ul>
                        <li>Design and development of electrical, plumbing, HVAC, and energyefficient systems </li>
                        <li>Design and development of buildings, structures, and related components</li>
                        <li>Design and development of temporary systems such as shoring,
                            falsework, and dewatering systems</li>
                        <li>Development of new or improved processes, methods, and
                            techniques used in the construction process</li>
                        <li>Pre-construction planning, including structure, facility, or plant production design</li>
                        <li>Development or improvement of equipment</li>
                        <li>BIM modeling for design or sub-system coordination</li>
                        <li>Improvements to a building’s ability to withstand seismic events or
                            extreme weather</li>
                    </ul>
                    <p>IRS tax regulations outline a straightforward 4-part test that creates a fairly low
                        bar for qualification.
                    </p>
                </div>

                <div class="rnd-slider-inner-div">
                    <h1>DENTISTRY</h1>
                    <p>Dentists perform many activities that qualify for the R&D tax credit. Examples
                        include:</p>
                    <ul>
                        <li>3D printing</li>
                        <li>Platelet Rich Plasma/Platelet Rich Fibrin (PRP/PRF) treatment development</li>
                        <li>Utilizing an on-site milling machine or in-house lab</li>
                        <li>Utilizing and making improvements to technologies</li>
                        <li>Creating new or improved processes, techniques, or methods</li>
                        <li>Creating and testing prototypes</li>
                        <li>Experimenting with alternative materials or attachment systems</li>
                        <li>Intra-oral scanning technology</li>
                        <li>Use of technology to accelerate time of treatment and fit of custom orthotics/prosthetics
                        </li>
                        <li>Nylon appliance development</li>
                    </ul>
                    <p>IRS tax regulations outline a straightforward 4-part test that creates a fairly low
                        bar for qualification</p>
                </div>

                <div class="rnd-slider-inner-div">
                    <h1>ENGINEERING</h1>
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

                <div class="rnd-slider-inner-div">
                    <h1>FOOD & BEVERAGE</h1>
                    <p>Many food & beverage manufacturers perform activities that qualify for the R&D tax credit without
                        realizing it. Examples include:</p>
                    <ul>
                        <li>Designing and developing new or improved processes to maintain quality and safety, meet
                            regulations, reduce costs, or improve consistency </li>
                        <li>Testing of product ingredient mixtures for desired flavor or aroma</li>
                        <li>Designing and developing new products to make traditional products healthier</li>
                        <li>Developing or redesigning packaging to improve shelf life,
                            sustainability, or durability</li>
                        <li>Developing new processes and techniques for the production of new
                            food products, including mixing times, batching sequences, and
                            cooking temperatures and durations</li>
                        <li>Development of new or improved preservative chemicals</li>
                        <li>Improving existing production processes to improve efficiency and
                            reduce waste, or to convert waste into energy</li>
                    </ul>
                    <p>IRS tax regulations outline a straightforward 4-part test that creates a fairly low
                        bar for qualification.</p>
                </div>

                <div class="rnd-slider-inner-div">
                    <h1> INVESTMENT MANAGEMENT</h1>
                    <p>Some fintech companies perform activities that qualify for the R&D tax credit
                        without realizing it. Some examples of qualifying activities include:</p>
                    <ul>
                        <li>Designing and developing algorithms, collateral tracking systems, and
                            research and simulation platforms
                        </li>
                        <li>Developing exchange gateways or connectivity</li>
                        <li>Researching and developing expense analysis and monitoring systems,
                            feed handlers, and quoting systems</li>
                        <li>Creating new or improved financing, cash, and trading platforms</li>
                        <li>Developing new tools and systems for portfolio management, predictive analytics, and risk
                            management</li>
                        <li>Developing pricing, relative value, and volatility tools and systems</li>
                        <li>Building quantitative research models and tools</li>
                    </ul>
                    <p>IRS tax regulations outline a straightforward 4-part test that creates a fairly low
                        bar for qualification.</p>
                </div>

                <div class="rnd-slider-inner-div">
                    <h1>MANUFACTURING</h1>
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

                <div class="rnd-slider-inner-div">
                    <h1>MEDICAL DEVICES</h1>
                    <p>Medical device companies perform many activities that qualify for the R&D tax
                        credit. Examples include:
                    </p>
                    <ul>
                        <li>Developing engineering drawings and specifications</li>
                        <li>Performing CAD modeling</li>
                        <li>Developing second-generation or improved products</li>
                        <li>Tooling and equipment fixture design and development</li>
                        <li>Conducting new product development and design</li>
                        <li>Developing unique computer numerical control programs</li>
                        <li>Developing a high-volume packaging process for use with a sterilized
                            medical product</li>
                        <li>Developing equipment that satisfies increasing regulatory
                            requirements</li>
                        <li>Programming software, compiling, and testing source code for
                            firmware</li>
                        <li>Conducting unit, integration, functional, and performance testing</li>
                        <li>Conducting clinical tests to satisfy government regulatory
                            requirements prior to commercialization</li>
                        <li>Generating prototypes and first articles of new products for testing
                            and validationImplementing automation processes or robotics
                        </li>
                        <li>And so on...</li>
                    </ul>
                    <p>IRS tax regulations outline a straightforward 4-part test that creates a fairly low
                        bar for qualification.
                    </p>
                </div>

                <div class="rnd-slider-inner-div">
                    <h1>PHARMACEUTICAL </h1>
                    <p>Many pharmaceutical companies perform activities that qualify for the R&D tax
                        credit without realizing it. Examples include:
                    </p>
                    <ul>
                        <li>Conducting drug research</li>
                        <li>Testing for quality assurance during development</li>
                        <li>Developing new compounds through pre-clinical and discovery
                            research</li>
                        <li>Improving automation processes</li>
                        <li>Designing and building prototypes</li>
                        <li>Improving existing products, in areas such as extending shelf
                            life, packaging, and reducing side effects
                        </li>
                        <li>Designing and developing drug delivery systems</li>
                        <li>Working on developments and research to comply with federal
                            regulations</li>
                        <li>Manufacturing and packaging trials for new products</li>
                    </ul>
                    <p>IRS tax regulations outline a straightforward 4-part test that creates a fairly low
                        bar for qualification</p>
                </div>

                <div class="rnd-slider-inner-div">
                    <h1>SOFTWARE DEVELOPMENT</h1>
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


            </div>
        </div>

    </div>

    <div class="spacing"></div>

    <div class="container">
        <div class="row">
            <div class="col-md-10 rnd-four-part mx-auto">
                <h1>THE 4 PART TEST</h1>
            </div>
            <div class="row mobile_display_none">
                <div class="col-md-10 mx-auto part-box-position">
                    <div class="part-box" data-aos="fade-up" data-aos-duration="500">
                        <div class="rnd-first">
                            <h1>1</h1>
                        </div>
                        <div class="card-box-down">
                            <h6>PERMITTED <br> PURPOSE</h6>
                            <p>Are you developing or improving a product, process, formula or software?</p>
                        </div>
                    </div>
                    <div class="part-box" data-aos="fade-up" data-aos-duration="800" data-aos-delay="150">
                        <div class="rnd-first">
                            <h1>2</h1>
                        </div>
                        <div class="card-box-down">
                            <h6>TECHNOLOGICAL <br> IN NATURE</h6>
                            <p>Is your work within physical or biological sciences, engineering, or computer sciences?</p>
                        </div>
                    </div>
                    <div class="part-box" data-aos="fade-up" data-aos-duration="1100" data-aos-delay="250">
                        <div class="rnd-first">
                            <h1>3</h1>
                        </div>
                        <div class="card-box-down">
                            <h6>ELIMINATION OF <br> UNCERTAINTY</h6>
                            <p>Are you asking questions like, "Can we develop it?" or "How do we develop it?"</p>
                        </div>
                    </div>
                    <div class="part-box" data-aos="fade-up" data-aos-duration="1100" data-aos-delay="350">
                        <div class="rnd-first">
                            <h1>4</h1>
                        </div>
                        <div class="card-box-down">
                            <h6>PROCESS OF <br> EXPERIMENTATION</h6>
                            <p>Are you systematically evaluating one or more alternatives?</p>
                        </div>
                    </div>
                </div>

            </div>

            <div class="row mobile_display_block">
                <div class="col-sm-12 part-box-position slider_slick-team">
                    <div class="part-box">
                        <div class="rnd-first">
                            <h1>1</h1>
                        </div>
                        <div class="card-box-down">
                            <h6>PERMITTED <br> PURPOSE</h6>
                            <p>Are you developing or improving a product, process, formula or software?</p>
                        </div>
                    </div>
                    <div class="part-box">
                        <div class="rnd-first">
                            <h1>2</h1>
                        </div>
                        <div class="card-box-down">
                            <h6>TECHNOLOGICAL <br> IN NATURE</h6>
                            <p>Is your work within physical or biological sciences, engineering, or computer sciences?</p>
                        </div>
                    </div>
                    <div class="part-box">
                        <div class="rnd-first">
                            <h1>3</h1>
                        </div>
                        <div class="card-box-down">
                            <h6>ELIMINATION OF <br> UNCERTAINTY</h6>
                            <p>Are you asking questions like, "Can we develop it?" or "How do we develop it?"</p>
                        </div>
                    </div>
                    <div class="part-box">
                        <div class="rnd-first">
                            <h1>4</h1>
                        </div>
                        <div class="card-box-down">
                            <h6>PROCESS OF <br> EXPERIMENTATION</h6>
                            <p>Are you systematically evaluating one or more alternatives?</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="spacing"></div>

    <div class="container mobile_display_none" data-aos="fade-up" data-aos-duration="500">
        <div class="row">
            <div class="wages-sect col-md-10 mx-auto">
                <div class="col-md-6 left-wages">
                    <h1>WHAT EXPENSES CAN BE CLAIMED?</h1>
                    <p>There are three types of expenses you can include in the calculation of the credit.</p>
                    {{-- <h6>WAGES</h6> --}}
                </div>
                <div class="col-md-4 right-wages">
                    <h1>R&D SAVINGS SCENARIO</h1>
                    <p>A company invests $4MM to develop new irrigation techniques. Of this capital, $1.16MM is spent on
                        qualified innovation activities as follows:</p>
                    {{-- <h6>$1,102,000</h6> --}}
                </div>
            </div>
        </div>
        <div class="row" data-aos="fade-up" data-aos-duration="500">
            <div class="col-md-10 mx-auto wages-border">
                <h5>WAGES</h5>
                <h6>$1,102,000</h6>
            </div>
        </div>

        <div class="row" data-aos="fade-up" data-aos-duration="500">
            <div class="col-md-10 mx-auto wages-para-sect">
                <div class="col-md-5 wages-para-left">
                    <p>Often the largest component; W-2 Box 1 wages paid to U.S.- based employees or wages earned by company
                        owners.</p>
                </div>
                <div class="col-md-4 wages-para-right">
                    <p>Engineers, designers, and direct supervisors. etc.</p>
                </div>
            </div>
        </div>

        <div class="row" data-aos="fade-up" data-aos-duration="500">
            <div class="col-md-10 mx-auto wages-border">
                <h5>CONTRACT EXPENSES</h5>
                <h6>$41,145</h6>
            </div>
        </div>

        <div class="row" data-aos="fade-up" data-aos-duration="500">
            <div class="col-md-10 mx-auto wages-para-sect">
                <div class="col-md-5 wages-para-left">
                    <p>65% of payments made to U.S.-based <br> contractors or third- parties.</p>
                </div>
                <div class="col-md-4 wages-para-right">
                    <p>Third party developers, etc..</p>
                </div>
            </div>
        </div>

        <div class="row" data-aos="fade-up" data-aos-duration="500">
            <div class="col-md-10 mx-auto wages-border">
                <h5>SUPPLIES</h5>
                <h6>$24,000</h6>
            </div>
        </div>

        <div class="row" data-aos="fade-up" data-aos-duration="500">
            <div class="col-md-10 mx-auto wages-para-sect">
                <div class="col-md-5 wages-para-left">
                    <p>Non-capital/non-depreciable materials and tools <br> used or consumed in the development process.</p>
                </div>
                <div class="col-md-4 wages-para-right">
                    <p>Cattle, plants, planting tools, etc..</p>
                </div>
            </div>
        </div>

        <div class="row" data-aos="fade-up" data-aos-duration="500">
            <div class="col-md-10 mx-auto wages-border">
                <h5>TOTAL R&D SPEND</h5>
                <h6>$1,167,145</h6>
            </div>
        </div>
        <div class="row" data-aos="fade-up" data-aos-duration="500">
            <div class="col-md-10 wages-total mx-auto">
                <h1>CREDIT AMOUNT = $116,715</h1>
            </div>
        </div>

    </div>

    <div class="container mobile_display_block">
        <div class="row">
            <div class="col-sm-12">
                <img src="https://occamsadvisory.com/blog/wp-content/uploads/2024/03/Group-58168.png" alt=""
                    class="img-fluid">
            </div>
        </div>
    </div>

    <div class="spacing"></div>



    <div class="container talk_expert" data-aos="fade-up" data-aos-duration="1000">
        <div class="row">
            <div class="col-md-6  text-left">
                <div class="talk_expert_text">
                    <h1 class="erc-blue-clr">Talk with our</h1>
                    <h2 class="erc-orange-clr">Tax Experts today!</h2>
                    <p>Payroll providers and other professionals do not have the time to dive into the legislation and
                        other
                        moving parts of the ERC program. That is why we put together a team of dedicated tax
                        professionals
                        who can work with business owners and financial officers to ensure you receive the maximum
                        benefit
                        from this important, but often misunderstood relief program.</p>
                    <p>So, even if you already got an opinion from another tax professional, we encourage you to spend
                        15
                        minutes with our team for trusted due diligence on your eligibility for ERC and why you may be
                        entitled even if you did not experience a drop in revenue.</p>
                    <div class="pt-3 mobile-align-address">

                        <a href="#talk_to_us" class="apponmt-btn-white book-free-transp"><span
                                class="btn-text-apponmt">Book
                                Free
                                Consultation<i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mobile_display_none left-space-expert talk_expert_img">
                <div class="row">
                    <div class="col-md-6 text-center">
                        <img src="https://occamsadvisory.com/assets/images/Anupam-Satyashel-1.webp"
                            alt=" Anupam Satyasheel" width="150" height="150" class="img-fluid">
                        <a href="https://www.linkedin.com/in/anupamsatyasheel/" target="_blank">
                            <p><i class="fa-brands fa-linkedin"></i> Anupam Satyasheel <br>Founder</p>
                        </a>
                    </div>
                    <div class="col-md-6 text-center">
                        <img src="https://occamsadvisory.com/assets/images/david-king-slider.webp" alt="David King"
                            width="150" height="150" class="img-fluid">
                        <a href="https://www.linkedin.com/in/thekingconsulting/" target="_blank">
                            <p><i class="fa-brands fa-linkedin"></i> David King <br>Deputy CEO</p>
                        </a>
                    </div>
                    <div class="col-md-6 text-center">
                        <img src="https://occamsadvisory.com/assets/images/josh-slider.webp" alt="Maria Antonia"
                            width="150" height="150" class="img-fluid">
                        <a href="https://www.linkedin.com/in/joshwestfall/" target="_blank">
                            <p><i class="fa-brands fa-linkedin"></i> Josh Westfall<br>Chief Revenue Officer – Tax Advisory
                            </p>
                        </a>
                    </div>
                    <div class="col-md-6 text-center">
                        <img src="https://occamsadvisory.com/assets/images/john-slider.webp" alt="Rajat Garg"
                            width="150" height="150" class="img-fluid">
                        <a href="https://www.linkedin.com/in/john-bruner/" target="_blank">
                            <p><i class="fa-brands fa-linkedin"></i> John Bruner<br>VP - Tax Advisory</p>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-xs-12 mobile_display_block pt-4">
                <div class="row">
                    <div class="slider_slick-team talk_expert_mob_img col-md-12">
                        <div class="slide text-left">
                            <img src="https://occamsadvisory.com/assets/images/Anupam-Satyashel-1.webp"
                                alt=" Anupam Satyasheel" height="150" class="mx-auto">
                            <a href="https://www.linkedin.com/in/anupamsatyasheel/" target="_blank">
                                <p><i class="fa-brands fa-linkedin"></i> Anupam Satyasheel <br>Founder</p>
                            </a>
                        </div>
                        <div class="slide text-left">
                            <img src="https://occamsadvisory.com/assets/images/david-king-slider.webp" alt="David King"
                                height="150" class="mx-auto">
                            <a href="https://www.linkedin.com/in/thekingconsulting/" target="_blank">
                                <p><i class="fa-brands fa-linkedin"></i> David King <br>Deputy CEO</p>
                            </a>
                        </div>
                        <div class="slide text-left">
                            <img src="https://occamsadvisory.com/assets/images/josh-slider.webp" alt="Maria Antonia"
                                height="150" class="mx-auto">
                            <a href="https://www.linkedin.com/in/joshwestfall/" target="_blank">
                                <p><i class="fa-brands fa-linkedin"></i> Josh Westfall <br>Chief Revenue Officer – Tax
                                    Advisory</p>
                            </a>
                        </div>
                        <div class="slide text-left">
                            <img src="https://occamsadvisory.com/assets/images/john-slider.webp" alt="John"
                                height="150" class="mx-auto">
                            <a href="https://www.linkedin.com/in/john-bruner/" target="_blank">
                                <p><i class="fa-brands fa-linkedin"></i>John Bruner<br>VP - Tax Advisory</p>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="spacing"></div>

    <section>
        <div class="container mt-5 pt-5" id="sch_free_c">
            <div class="row">
                <div class="col-md-12 book-a-free text-center home-globally">
                    <h1><span class="text_line" style="font-size:24px; color:#ff6a00; font-weight:550;">BOOK</span> <br>
                        <span style="font-size:36px; color:#0087bd; line-height:0.9 !important;">A Free Consultation</span>
                    </h1>
                    <p class="para_cal" style="text-align:center;color: #afafaf; font-size: 14px;">Book a no-obligation
                        15-minute consult and
                        join <b>thousands of<br> other business</b> that we are helping qualify for the program</p>
                </div>
                <iframe src="https://calendly.com/occamsconnect/taxcredits-lp" width="320px" height="720px"
                    frameborder="0" style=" border-radius: 22px;"></iframe>
                <script type="text/javascript" src="https://assets.calendly.com/assets/external/widget.js" async></script>
            </div>
        </div>
    </section>

    <div class="spacing"></div>

    <x-web.sticker />

    <div class="spacing"></div>

    <div class="container">
        <div class="row">
            <div class="col-md-10 mx-auto the-occams-way text-center home-globally">
                <h1 data-aos="zoom-in-up" data-aos-duration="1000"><span class="text_line client_text"
                        style="">Clients</span> <br>
                    <span class="testimonials_txt" style="">Testimonials</span>
                </h1>
            </div>
        </div>
    </div>

    <div class="container mt-2 mb-5">
        <div class="row">
            <div class="col-md-6" style="text-align: right;padding-right: 50px;"><img
                    src="assets/images/handsome-businessman-suit-glasses-cross-arms-chest-look.png"></div>
            <div class="col-md-4" style="    padding-left: 30px;">
                <!-- TrustBox widget - Mini Carousel -->
                <div class="trustpilot-widget" data-locale="en-US" data-template-id="539ad0ffdec7e10e686debd7"
                    data-businessunit-id="6463bb841c5698bd36af7c3f" data-style-height="350px" data-style-width="100%"
                    data-theme="light" data-stars="1,2,3,4,5" data-review-languages="en">
                    <a href="https://www.trustpilot.com/review/occamsadvisory.com" target="_blank"
                        rel="noopener">Trustpilot</a>
                </div>
                <!-- End TrustBox widget -->
            </div>
        </div>
    </div>

    <div class="spacing"></div>
    <x-web.deep-blog />
    <div class="spacing"></div>
@stop

@push('bottom_script')
    <script src="https://cdn.jsdelivr.net/npm/animejs"></script> <!-- Include Anime.js -->
    <script src="./assets/js/website-animation.js"></script>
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
                autoplay: true,
                dots: true,
                arrows: true,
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
@endpush
