@extends('layouts.new-layout')

@section('title', "")

@section('meta_description', "")

@section('meta_keywords', "")

@push('top_css')

@endpush

@section('content')
<section class="erc_2023">
    <div class="container">
        <div class="row">
            <div class="col-md-5">
                <div class="find_out">
                    <h1><span>Find out if you qualify!</span></h1>
                </div>
                <div class="container-fluid step_form_main form_align" id="check_your_business_eligibility">
                    <div class="col-md-3 col-lg pb-3 ertc_form">
                        <!-- <div class="sf-title text-center">
                <h4 class="mx-auto" style="color:white;"><b>Find out if you qualify!</b></h4>
            </div> -->
                        <x-forms.erc-tax />
                    </div>
                </div>
            </div>
            <div class="col-md-5 mobile_display_none">
                <div class="succ_stories">
                    <h1><span>ERC Success Stories.</span></h1>
                </div>
                <div class="slider layer_slider_position mobile_display_none">
                    <div class="slide">
                        <div class="slide__img">
                            <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/02/Waste-Management.png"
                                alt="" data-lazy="" class="img-fluid animated" />
                        </div>
                        <div class="slide__content ">
                            <img class="top-title" data-animation-in="fadeInLeft" data-delay-in="0.2"
                                style="opacity: 0; animation-delay: 0.2s;"
                                src="https://www.occamsadvisory.com/wp-content/uploads/2023/02/Waste-Management_1.png"
                                alt="" class="animated" height="200" width="200">
                        </div>
                    </div>
                    <div class="slide">
                        <div class="slide__img">
                            <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/02/Homecare.png" alt=""
                                data-lazy="" class="full-image animated" />
                        </div>
                        <div class="slide__content">
                            <div class="slide__content">
                                <img class="top-title" data-animation-in="fadeInLeft" data-delay-in="0.2"
                                    style="opacity: 0; animation-delay: 0.2s;"
                                    src="https://www.occamsadvisory.com/wp-content/uploads/2023/02/Homecare_1.png"
                                    alt="" class="animated" height="200" width="200">
                            </div>
                        </div>
                    </div>
                    <div class="slide">
                        <div class="slide__img">
                            <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/02/Automobile.png" alt=""
                                data-lazy="" class="img-fluid animated" />
                        </div>
                        <div class="slide__content">
                            <img class="top-title" data-animation-in="fadeInLeft" data-delay-in="0.2"
                                style="opacity: 0; animation-delay: 0.2s;"
                                src="https://www.occamsadvisory.com/wp-content/uploads/2023/02/Automobile_1.png" alt=""
                                class="animated" height="200" width="200">
                        </div>
                    </div>
                    <div class="slide">
                        <div class="slide__img">
                            <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/02/Property-Management.png"
                                alt="" data-lazy="" class="img-fluid animated" />
                        </div>
                        <div class="slide__content">
                            <img class="top-title" data-animation-in="fadeInLeft" data-delay-in="0.2"
                                style="opacity: 0; animation-delay: 0.2s;"
                                src="https://www.occamsadvisory.com/wp-content/uploads/2023/02/Property-Management_1.png"
                                alt="" class="animated" height="200" width="200">
                        </div>
                    </div>
                    <div class="slide">
                        <div class="slide__img">
                            <img class="top-title"
                                src="https://www.occamsadvisory.com/wp-content/uploads/2023/02/Healthcare.png" alt=""
                                data-lazy="" class="img-fluid animated" />
                        </div>
                        <div class="slide__content">
                            <img data-animation-in="fadeInLeft" data-delay-in="0.2"
                                style="opacity: 0; animation-delay: 0.2s;"
                                src="https://www.occamsadvisory.com/wp-content/uploads/2023/02/Healthcare-1.png" alt=""
                                class="animated" height="200" width="200">
                        </div>
                    </div>
                    <div class="slide">
                        <div class="slide__img">
                            <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/02/Legal.png" alt=""
                                data-lazy="" class="img-fluid animated" />
                        </div>
                        <div class="slide__content">
                            <img class="top-title" data-animation-in="fadeInLeft" data-delay-in="0.2"
                                style="opacity: 0; animation-delay: 0.2s;"
                                src="https://www.occamsadvisory.com/wp-content/uploads/2023/02/Legal_1.png" alt=""
                                class="animated" height="200" width="200">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container pt-3" id="read_sbam">
    <div class="row">
        <div class="col-md-12 text-center">
            <h1> <span class="erc-blue-color">Small Business</span> <span class="erc-orange-color">Success
                    Stories</span></h1>
            <h2 class="erc-grey-color">Below are the tax
                credits that we helped our clients qualify for under the CARES Act.</h2>
        </div>
    </div>
</div>

<div class="spacing"></div>

<div class="container mt-5 mb-5">
    <div class="row">
        <div class="col-md-6 erc_second_qualify vertical-line-before">
            <h1 class="my-center">
                <span class="erc_second_org">How to</span> <br>
                <span class="erc_second_blue">QUALIFY?</span> <br>
                <span class="erc_second_grey">Full or Partial Suspension Order</span>
            </h1>
        </div>
        <div class="col-md-6">
            <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/08/Group-6898.webp" alt=""
                class="img-fluid">
        </div>
    </div>
</div>

<div class="container mobile_display_none">
    <div class="row">
        <div class="col-md-12 example_title">
            <h3>Examples of</h3>
            <h4>Full & Partial Suspensions.</h4>
        </div>
    </div>
</div>

<div class="container mobile_display_none">
    <div class="row">
        <div class="col-md-12 exam_box">
            <div class="col-md-3">
                <div class="examp_sec">
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/04/Cleaning-.png" height="50"
                        width="50">
                    <p><span>Cleaning &</span><br><span>Sanitizing</span></p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="examp_sec">
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/04/Group-7415.png" height="50"
                        width="50">
                    <p><span>Capacity</span><br><span>Restrictions</span></p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="examp_sec">
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/04/Supply-Chain.png" height="50"
                        width="50">
                    <p><span>Supply Chain</span><br><span>Disruptions</span></p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="examp_sec">
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/04/Travel-Restrictions.png"
                        height="50" width="50">
                    <p><span>Travel</span><br><span>Restrictions</span></p>
                </div>
            </div>
        </div>
        <div class="col-md-12 exam_box">
            <div class="col-md-3">
                <div class="examp_sec">
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/04/Commerce-Disruptions.png"
                        height="50" width="50">
                    <p><span>Commerce</span><br><span>Disruptions</span></p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="examp_sec">
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/04/Gathering-Limitations.png"
                        height="50" width="50">
                    <p><span>Gathering</span><br><span>Limitations</span></p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="examp_sec">
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/04/Vendor-Restrictions.png"
                        height="50" width="50">
                    <p><span>Vendor</span><br><span>Restrictions</span></p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="examp_sec">
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/04/Full-Partial-Shutdowns.png"
                        height="50" width="50">
                    <p><span>Full/Partial</span><br><span>Shutdowns</span></p>
                </div>
            </div>
        </div>
        <div class="col-md-12 exam_box">
            <div class="col-md-3">
                <!-- <div class="examp_sec">
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/04/Cleaning-.png" height="50" width="50">
                    <p><span>Cleaning &</span><br><span>Sanitizing</span></p>
                </div> -->
            </div>
            <div class="col-md-3">
                <div class="examp_sec">
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/04/Jobsite-Shutdowns.png"
                        height="50" width="50">
                    <p><span>Jobsite</span><br><span>Shutdowns</span></p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="examp_sec">
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/04/Work-From-Home-Order.png"
                        height="50" width="50">
                    <p><span>Work From</span><br><span>Home Order</span></p>
                </div>
            </div>
            <div class="col-md-3">
                <!-- <div class="examp_sec">
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/04/Cleaning-.png" height="50" width="50">
                    <p><span>Cleaning &</span><br><span>Sanitizing</span></p>
                </div> -->
            </div>
        </div>
    </div>
</div>

<div class="spacing"></div>

<div class="container erc-lp-support pt-5 pb-3">
    <div class="row">
        <div class="tax_video col-md-7">
            <video class="video_scroll" controls="">
                <source src="https://www.occamsadvisory.com/wp-content/uploads/2022/04/ERC_Web_V4.mp4" type="video/mp4">
            </video>
        </div>

        <div class="col-md-5">
            <h1><span class="erc-blue-color">ERC Facts</span> <span> |
                </span><span class="erc-orange-color"> No need to
                    Repay</span></h1>
            <ul class="erc_fact">
                <li>Applied for <b style="color: #666; font-family: Lato,arial, sans-serif;">PPP?</b> Don’t worry you
                    can still qualify</li>
                <li>You can qualify even if the revenue did not decline</li>
                <li>Over <b style="color: #666; font-family: Lato,arial, sans-serif;">16 Million</b> businesses qualify
                </li>
                <li>A firm of 20 Employees can possibly claim <b
                        style="color: #666; font-family: Lato,arial, sans-serif;">$500,000</b></li>
                <li>In 2021, 56% of firms showed a decrease in demand</li>
                <li><b style="color: #666; font-family: Lato,arial, sans-serif;">1200MM+ </b> ERC’s claimed for
                    small-businesses</li>
                <li>The credit can be <b style="color: #666; font-family: Lato,arial, sans-serif;">claimed
                        retroactively</b> starting 2020</li>
                <li>The ERC filing window closes in <b style="color: #666; font-family: Lato,arial, sans-serif;">April
                        15, 2025</b></li>
            </ul>
            <div class="pt-2">
                <!-- <a href="#check_your_business_eligibility"><button class="erc-fact-btn"> Check Your Business
                        Eligibility<i class="fas fa-arrow-right"></i></button></a> -->
                <a href="#talk_to_us" class="apponmt-btn-white check-your_business-btn"><span
                        class="btn-text-apponmt">Check Your
                        Business
                        Eligibility<i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</div>

<div class="spacing"></div>

<div class="container talk_expert">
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
                    <!-- <a href="#book_free"><button class="book_free_btn"> <i class="fas fa-arrow-right"></i>Book Free
                            Consultation</button></a> -->
                    <a href="#talk_to_us" class="apponmt-btn-white book-free-transp"><span class="btn-text-apponmt">Book
                            Free
                            Consultation<i class="fas fa-arrow-right"></i></a>
                </div>
            </div>

        </div>
        <div class="col-md-6 mobile_display_none left-space-expert talk_expert_img">
            <div class="row">
                <div class="col-md-6 text-center">
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/07/Anupam-Satyasheel.webp"
                        alt=" Anupam Satyasheel" width="150" height="150" class="img-fluid">
                    <a href="https://www.linkedin.com/in/anupamsatyasheel/" target="_blank">
                        <p><i class="fa-brands fa-linkedin"></i> Anupam Satyasheel <br>22+ Years Experience</p>
                    </a>

                </div>
                <div class="col-md-6 text-center">
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/07/david-King.webp"
                        alt="David King" width="150" height="150" class="img-fluid">
                    <a href="https://www.linkedin.com/in/thekingconsulting/" target="_blank">
                        <p><i class="fa-brands fa-linkedin"></i> David King <br>20+ Years Experience</p>
                    </a>

                </div>
                <div class="col-md-6 text-center">
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/07/maria-antonia.webp"
                        alt="Maria Antonia" width="150" height="150" class="img-fluid">
                    <a href="https://www.linkedin.com/in/maria-antonio-3a3344203/" target="_blank">
                        <p><i class="fa-brands fa-linkedin"></i> Maria Antonia <br>7+ Years Experience</p>
                    </a>

                </div>
                <div class="col-md-6 text-center">
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/07/rajat-garg.webp"
                        alt="Rajat Garg" width="150" height="150" class="img-fluid">
                    <a href="https://www.linkedin.com/in/ca-rajat-garg-273a5a101/" target="_blank">
                        <p><i class="fa-brands fa-linkedin"></i> Rajat Garg <br>12+ Years Experience</p>
                    </a>

                </div>
            </div>

        </div>
        <div class="col-xs-12 mobile_display_block pt-4">
            <div class="row">
                <div class="slider_slick-team col-md-12">
                    <div class="slide text-left">
                        <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/07/Anupam-Satyasheel.webp"
                            alt=" Anupam Satyasheel" height="150" class="mx-auto">
                        <a href="https://www.linkedin.com/in/anupamsatyasheel/" target="_blank">
                            <p><i class="fa-brands fa-linkedin"></i> Anupam Satyasheel <br>22+ Years Experience</p>
                        </a>
                    </div>
                    <div class="slide text-left">
                        <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/07/david-King.webp"
                            alt="David King" height="150" class="mx-auto">
                        <a href="https://www.linkedin.com/in/thekingconsulting/" target="_blank">
                            <p><i class="fa-brands fa-linkedin"></i> David King <br>20+ Years Experience</p>
                        </a>
                    </div>
                    <div class="slide text-left">
                        <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/07/maria-antonia.webp"
                            alt="Maria Antonia" height="150" class="mx-auto">
                        <a href="https://www.linkedin.com/in/maria-antonio-3a3344203/" target="_blank">
                            <p><i class="fa-brands fa-linkedin"></i> Maria Antonia <br>7+ Years Experience</p>
                        </a>

                    </div>
                    <div class="slide text-left">
                        <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/07/rajat-garg.webp"
                            alt="Rajat Garg" height="150" class="mx-auto">
                        <a href="https://www.linkedin.com/in/ca-rajat-garg-273a5a101/" target="_blank">
                            <p><i class="fa-brands fa-linkedin"></i> Rajat Garg <br>12+ Years Experience</p>
                        </a>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="spacing"></div>

<x-web.sticker />

<div class="spacing"></div>

<x-covid-impacted-industry />

<div class="spacing"></div>

<div class="container">
    <div class="industry_title">
        <h1>ERC Calculator</h1>
    </div>
</div>

<section>
    <div class="container mt-5 mb-5 px-4">
        <div class="row gx-5">
            <div class="col-md-1"></div>
            <div class="col-md-5 range_slider_blue">
                <div class="range_slider_text">
                    <h3>Estimate</h3>
                    <h3>ERC Payout</h3>
                    <div class="et_pb_text_inner">Number of Employees : &nbsp;<span id="sliderVal">2</span><br>
                        <input type="range" class="sl" id="slider2" min="2" max="500" value="2" step="2">
                    </div>
                    <p style="text-align: left; font-size: 12px;">Drag to calculate payout</p>
                </div>
            </div>
            <div class="col-md-5 range_result_white">
                <div class="range_result_white_text">
                    <p style="text-align: center;"><strong>You maybe eligible up to</strong></p>
                    <p style="text-align: center;"><strong id="EstimatedMonthlyBill2">$52,000</strong></p>
                    <div class="white_board_content">
                        <!-- <a href="https://www.occamsadvisory.com/artoflivingwcf/" class="lets_talk"
                            target="_blank"><button class="one-stop-btn-talk text-center">Let's Talk!<i
                                    class="fas fa-arrow-right"></i></button></a>
                        <a class="calu_box_btn_book mt-3" href="employee-retention-tax-credits #book_free"
                            id="white_btn_art">Check Your Eligibility</a> -->
                        <a href="https://www.occamsadvisory.com/artoflivingwcf/" class="lets_talk"
                            target="_blank"><button class="one-stop-btn-talk text-center"><span class="btn-text">Let's
                                    Talk!<i class="fas fa-arrow-right"></i></span></button></a>
                        <a class="calu_box_btn_book mt-3" href="employee-retention-tax-credits #book_free"
                            id="white_btn_art"><span class="btn-text">Check Your Eligibility<i
                                    class="fas fa-arrow-right"></i></span></a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>


<div class="container mt-5 pt-5" id="talk_to_us">
    <div class="row">

        <div class="col-md-12 book-a-free text-center home-globally">
            <h1><span class="text_line book_txt">BOOK</span> <br> <span class="free_const_txt">A Free
                    Consultation</span></h1>
            <p class="para_cal" id="book_consult">Book a no-obligation 15-minute consult and join thousands of other<br>
                business that we
                are helping qualify for the program</p>
        </div>
        <iframe src="https://calendly.com/occamsconnect/art-of-living-landingpage"
            style="min-width:320px;height:720px;"></iframe>
    </div>

    <div class="row">
        <!-- <div class="calendly-inline-widget" data-url="https://calendly.com/occamsconnect/erc-initial-15-minute-meeting-hp" style="min-width:320px;height:720px;"></div> -->

    </div>
</div>

<div class="spacing"></div>

<x-video-testimonial />

<div class="spacing"></div>

<div class="container erc_book mobile_display_none">
    <div class="row">
        <div class="col-md-6">
            <div class="erc_contant_book">
                <h1>Free Leading Insights on Employee Retention Credit</h1>
                <p>Download our leading insights on the employee retention credit to help you qualify before it
                    ends.
                </p>
                <!-- <a class="text-center" href="" data-toggle="modal" data-target="#download_now">Download for FREE</a> -->
                <a href="" data-toggle="modal" data-target="#download_now" class="orange_button"><span
                        class="btn-text-orange">Download
                        for FREE<i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</div>
<div class="container erc_book-mobile mobile_display_block">
    <div class="row">
        <div class="col-md-6">
            <div class="erc_contant_book">
                <h1>Free Leading Insights on Employee Retention Credit</h1>
                <p>Download our leading insights on the employee retention credit to help you qualify before it
                    ends.
                </p>
                <!-- <a class="text-center" href="" data-toggle="modal" data-target="#download_now">Download for FREE</a> -->
                <a href="" data-toggle="modal" data-target="#download_now" class="orange_button"><span
                        class="btn-text-orange">Download
                        for FREE<i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</div>

<div class="spacing"></div>

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h1>– FAQ’s</h1>
            <div class="accordian pt-5">
                <div class="card_1">
                    <div class="card-header">
                        <h3>What is the Employee Retention Tax Credit (ERTC) and how is it different from the
                            Payroll Protection Program (PPP)?</h3>
                        <span class="fa fa-minus"></span>
                    </div>
                    <div class="card-body">
                        <p>The <b>Coronavirus Aid, Relief, and Economic Security Act</b> (also known as the <b>CARES
                                Act</b> ) was
                            signed into law on March 27, 2020. It included two programs to assist businesses with
                            keeping workers employed: the <b>Payroll Protection Program (PPP)</b> administered by
                            the <i>Small
                                Business Adminstration</i> and <b>Employee Retention Tax Credit (ERTC)</b>
                            administered by the
                            Internal Revenue Service. </p><br>

                        <p>PPP funds are distributed based on 2.5 months of payroll and a minimum of 80% of the
                            funds must be used on payroll to be eligible for forgiveness. Additionally, PPP funds
                            are not taxable as revenue and you may still take deductions for the payroll covered by
                            PPP.</p><br>

                        <p>ERTC tax credits, however, are credits (or refunds) for a percentage of payroll in each
                            quarter that you qualify. There are specific rules for determining eligibility by
                            quarter, and limiting the dollars that can be claimed for each employee.</p>

                    </div>
                </div>

                <div class="card_1">
                    <div class="card-header">
                        <h3>ERC eligibility requirements</h3>
                        <span class="fa fa-plus"></span>
                    </div>
                    <div class="card-body">
                        <p>Employer eligibility is largely determined by one of two key factors, at least one of
                            which must apply in the calendar quarter the employer wishes to utilize the credit: Full
                            or partial closure due to a government order. A business is eligible for the ERC if they
                            were forced to fully or partially suspend operations (FPSO) or reduce business because
                            of a government COVID-19 order. Credit applies only for the part of the quarter the
                            business is suspended, not the entire quarter. There are certain businesses that
                            generally do not meet this description and would not qualify:</p>
                        <p>Those considered essential, unless they have supply of critical material or goods
                            disrupted in a manner that affects their ability to continue to operate. Businesses
                            shuttered but continuing their operations largely as normal (telework). A significant
                            decline in gross receipts</p>
                        <p>For tax year 2020, the business must have seen a 50 percent drop in gross receipts when
                            comparing a quarter in 2020 with the corresponding quarter in 2019.Beginning in 2021,
                            businesses must have seen more than a 20 percent drop in gross receipts in Q1 and Q2
                            compared to the same quarter in 2019. A new business is allowed to use gross receipts
                            for the quarter in which it started business as a reference for any quarter in which it
                            did not have 2019 figures.</p>
                    </div>
                </div>

                <div class="card_1">
                    <div class="card-header">
                        <h3>What are “qualified wages” and how to claim credits?</h3>
                        <span class="fa fa-plus"></span>
                    </div>
                    <div class="card-body">
                        <p>Qualified wages are compensation paid by an employer to some or all FTE’s in the relevant
                            quarter. Qualified wages include the employer’s qualified health plan expenses that are
                            allocable to the wages.The ERC is applied to employer’s contribution to Social Security
                            & Medicare taxes and is fully refundable. In order to claim ERC, you must calculate
                            total qualified wages and the related health insurance costs for each quarter, and
                            retroactively claim the credit through Form 941-X.</p><br>
                        <p><b>The Million Dollar Question is . . . Do They Have The Time?</b></p>
                        <ul>
                            <li>Do they have the time to dig into the text of American Rescue Plan Act of 2021</li>
                            <li>And its accompanying referenced laws like: <b>CARES Act, Families First Act, Payroll
                                    &
                                    Healthcare Enhancement Act, PPP Payroll Flexibility Act</b> and the
                                <b>Consolidated
                                    Appropriations Act. </b>
                            </li>
                            <li>Time to read the <b>IRS Interpretations and FAQ’s</b>? And cross-reference those
                                definitions with that of PPP which was separately defined and dissimilarly
                                interpreted in the <b>Small Business Administration’s Bulletins and IFRs?</b></li>
                            <li>Do they have the time to ensure accuracy in eligibility determination, maximize your
                                computation and create the supporting documentation you’ll need to support an IRS
                                audit of employer taxes?</li>
                        </ul>
                        <p>So far, we have not found a bookkeeper who is able to take all this on, while handling
                            the day-to-day of bookkeeping. If yours can, then take them up on their offer. We’re
                            happy to take a second look.</p>
                    </div>
                </div>

                <div class="card_1">
                    <div class="card-header">
                        <h3>How does the number of employees factor into the ERC?</h3>
                        <span class="fa fa-plus"></span>
                    </div>
                    <div class="card-body">
                        <p>The rules are different depending on how many employees you have. The updated 2021
                            program bumped these categories up from 100 full-time employees (FTE’s) in 2019 to 500
                            FTE’s in 2019. Employers with 500 or fewer FTE’s in 2019 can apply the ERC towards all
                            qualified wages paid to employees during those quarters, whether or not employees were
                            working at the time. Employers with more than 500 full-time employees can apply the ERC
                            towards qualified wages paid to employees who were not working during a quarter because
                            the business suspended operations or had a significant decline in gross receipts. These
                            employers can only count wages up to the amount that the employee would have been paid
                            for working an equivalent duration during the 30 days immediately preceding the period
                            of economic hardship.</p>
                    </div>
                </div>

                <div class="card_1">
                    <div class="card-header">
                        <h3>I got PPP funds already. Can I also get ERTC?</h3>
                        <span class="fa fa-plus"></span>
                    </div>
                    <div class="card-body">
                        <p>Initially with the <b>CARES Act,</b> employers could choose to apply for PPP or claim
                            ERTC credits, but not both.</p><br>
                        <p>PPP was more beneficial than ERTC for most businesses (for reasons we won’t go into here)
                            and so most businesses with under 500 employees received forgivable PPP Loans.</p><br>
                        <p>On March 11, 2021, <b>The American Rescue Plan Act of 2021</b> was signed into law and
                            included many modifications and expansions to existing elements of previous stimulus
                            programs.</p><br>
                        <p>Noteworthy modifications for business owners included:</p>
                        <ul>
                            <li><b>Businesses who applied for and received PPP funds could now also claim ERTC
                                    credits.</b></li>
                            <li>ERTC credits could be <b>retroactively claimed</b> for businesses that qualified in
                                2020.</li>
                            <li>ERTC credits were extended through 9/30/21 with lower qualification requirements.
                            </li>
                            <li>The per-employee cap on qualifying wages increased from $10,000 for all of 2020 to
                                $10,000 per quarter for the first 3 quarters of 2021.</li>
                            <li>The refundable credit amount increased from 50% of qualifying wages in 2020 to 70%
                                in 2021.</li>
                        </ul>
                        <p>So the short answer is <b>“Yes”</b> . . . you can claim ERTC even if you received PPP
                            funds.</p>
                    </div>
                </div>

                <div class="card_1">
                    <div class="card-header">
                        <h3>How do I apply for ERTC tax credits?</h3>
                        <span class="fa fa-plus"></span>
                    </div>
                    <div class="card-body">
                        <p>Unlike the <b>Payroll Protection Program</b> (administered by the Small Business
                            Administration), there is actually no “application process” for the <b>Employee
                                Retention Tax Credits.</b></p><br>
                        <p>You simply claim the ERTC tax credit like you would any other tax credit – by asserting
                            to the IRS that you can legally claim the credit.</p><br>
                        <p>When you claim a child tax credit, you do so by asserting this fact on your Form 1020
                            Personal Income Tax Return.</p><br>
                        <p>The difference is that when you claim an ERTC tax credit, you do so on your Form 941
                            Employer Quarterly Tax Filing.</p><br>
                        <p>For prior quarters, you must file an amended form (the Form 941-X) to reduce your current
                            quarter’s tax contribution and request a refund of excess credits (which is highly
                            likely).</p><br>
                        <p>Another perk of ERTC, is that since you can often estimate these credits in advance of
                            distributing cash for payroll, you can file a Form 7200 to receive a cash advance to
                            avoid waiting until the end of the quarter to apply for the refund.</p>
                    </div>
                </div>

                <div class="card_1">
                    <div class="card-header">
                        <h3>My revenue in Q1 2021 is back to pre-pandemic levels - so I must be ineligible - right?
                        </h3>
                        <span class="fa fa-plus"></span>
                    </div>
                    <div class="card-body">
                        <p>Even though you may feel like revenue is back to normal, there are some items you want to
                            consider before passing on this ERTC assessment.</p><br>
                        <p>First, even if revenues have returned to “normal” in 2021, you <b>may have qualified in
                                2020 and you can retroactively claim those credits.</b> That eligibility criteria in
                            2020 was based on revenue declines from 2019, or if your business was partially or fully
                            closed due to governmental mandate.</p><br>
                        <p>Second, while your revenue may have returned to “normal” in Q1 2021, remember that <b>we
                                are comparing your Q1 2021 to Q1 2019.</b> If 2019 was a year of growth for your
                            business, then your revenue levels 2 years ago may have been much less than Q1 2020.</p>
                        <br>
                        <p>And lastly, if your revenues were down in <b>Q4 2020 by just 20% compared to Q4 2019,</b>
                            then you may also be eligible for Q1 2021. There is a safe harbor provision that few
                            advisors are talking about, and it means that many businesses are qualifying for $7,000
                            per employee in Q1 2021.</p><br>
                        <p>I know, it seems too good to be true, but the government wants to incentivize and reward
                            you for keeping US residents employed and money flowing through our economy as we
                            rebuild bigger and stronger than before.</p>
                    </div>
                </div>

                <div class="card_1">
                    <div class="card-header">
                        <h3>I thought payroll taxes deferred in 2020 had to be re-paid. Does ERTC work the same way?
                        </h3>
                        <span class="fa fa-plus"></span>
                    </div>
                    <div class="card-body">
                        <p>You are most likely referring to a provision of the <b>CARES Act</b> that allowed
                            employers to defer the deposit and payment of the employer’s share of Social Security
                            taxes. Those deferrals must then be repaid – with at least 50% of the balance due by
                            12/31/21 and the remaining balance due by 12/31/22.</p><br>
                        <p>ERTC credits are <b>NOT</b> a deferral. They are dollar-for-dollar credits against wages
                            you’ve paid. Not taxes you’ve paid, but actual wages.</p><br>
                        <p>These credits can offset future tax contributions or you can receive a refund check –
                            it’s your choice.</p>
                        <p>And you will <b>NOT</b> have to re-pay these funds (unless, of course, you don’t provide
                            adequate documentation in the course of an audit).</p>
                    </div>
                </div>

                <div class="card_1">
                    <div class="card-header">
                        <h3>Why isn't my bank talking about this?</h3>
                        <span class="fa fa-plus"></span>
                    </div>
                    <div class="card-body">
                        <p>Your banker was probably very helpful when it came to getting your PPP funds because they
                            were effectively signing you to an SBA-guaranteed loan. The SBA paid the bank
                            administrative fees based on the PPP loans they made, and so they were incentivized to
                            educate you about the program and get all your paperwork in order.</p><br>
                        <p>Compared to the ERTC, the PPP program was also a rather simple calculation. 2 ½ times
                            your average monthly payroll including health insurance and state unemployment taxes.
                        </p><br>
                        <p>From the conversations we’ve had with bankers, they have no interest in involving
                            themselves in your employment tax compliance. For them it is a liability and beyond
                            their scope of services.</p>
                    </div>
                </div>

                <div class="card_1">
                    <div class="card-header">
                        <h3>Will my Tax CPA handle this for me since they handle my income tax returns?</h3>
                        <span class="fa fa-plus"></span>
                    </div>
                    <div class="card-body">
                        <p>Whether your tax accountant is a CPA or EA, he or she most likely only prepares your
                            Federal and State Income Tax Returns. However, ERTC credits are claimed against
                            Employment Taxes on Form 941, and cash advanced through Form 7200.</p><br>
                        <p>The complexity of the ERTC program is a beast unto itself and every tax accountant we’ve
                            talked to has said they focus on staying up-to-date on the ever-evolving income tax
                            code, and they can’t now become experts in the ERTC program as well.</p><br>
                        <p>If your tax accountant is comfortable determining your eligibility by quarter and year,
                            computing your credits, and preparing contemporaneous documentation to support an IRS
                            audit, then you should certainly let them handle all of this.</p><br>
                        <p>If you want a second set of eyes on this, we’re happy to take a look.</p>
                    </div>
                </div>

                <div class="card_1">
                    <div class="card-header">
                        <h3>What about my Payroll Service Provider? Shouldn't they be on top of this?</h3>
                        <span class="fa fa-plus"></span>
                    </div>
                    <div class="card-body">
                        <p>Your Payroll Service does an excellent job of executing the fundamentals of paying your
                            employees, paying your employment taxes and filing your quarterly reports.</p><br>
                        <p>But computing your ERTC credits requires visibility into your P&L and PPP forgiveness
                            applications. Not only that, but the complex requirements around eligibility and
                            allocating ERTC credits at the employee-level while accounting for annual and quarterly
                            qualifying wage gaps and . . . well, you can probably tell why Payroll Services are not
                            offering to do all of this for you.</p><br>
                        <p>The Payroll Services that we’ve worked with so far are happy to provide the payroll
                            registers that we need to perform the allocations. And they are happy to file the
                            <b>Amended Form 941-X</b> with the IRS on our client’s behalf.
                        </p><br>
                        <p>But that’s the extent of it.</p><br>
                        <p>In fact, most wise Payroll Services are asking clients to sign an indemnification waiver
                            before submitting a Form 941-X because the Payroll Service can take no responsibility
                            for the accuracy of the ERTC credits you are claiming.</p><br>
                        <p>For them to involve themselves in the intricacies of this calculation, it is a liability
                            and beyond their scope of services.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="container pt-3 pb-5">
    <div class="row">
        <div class="col-md-12 text-center">
            <!-- <a href="faq"><button id="browse_btn"> <i class="fas fa-arrow-right"></i>Browse All
                    FAQ's</button></a> -->
            <a href="faq" target="_blank" class="blue-button browse-faq-btn"><span class="btn-text">Browse All
                    FAQ's<i class="fas fa-arrow-right"></i></span></a>
        </div>
    </div>
</div>

<x-forms.download-erc-brochure />
@stop

@push('bottom_script')

<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.5.8/slick-theme.min.css">
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.5.8/slick.css">
<script src="{{asset('assets/js/slick.js')}}"></script>
<script src="{{asset('js/next-prev.js')}}"></script>

<style>
    #browse_btn_1 {
        color: white !important;
        padding: 7px 20px;
        position: relative;
        background-color: #0087bd;
        border-radius: 50px;
        border: 2px solid #FFFFFF !important;
        cursor: pointer;
        outline: none;
        box-shadow: 5px 5px 10px 0px rgba(178, 178, 178, 0.4);
        overflow: hidden;
        transition: 500ms;
        border-width: 2px !important;
        border-color: #0087bd;
        border-radius: 20px;
        font-size: 15px;
        font-weight: 600 !important;
    }

    #browse_btn_1:hover {
        background-color: #1758a8;
        padding: 7px 30px;
        box-shadow: 5px 5px 10px 0px rgba(178, 178, 178, 0.4);
        border: none;
        border: 2px solid #155dab;
        letter-spacing: 0cap;
        transition: all 0.5s ease 0ms !important;
    }

    #browse_btn_1 .fas {
        color: white !important;
        position: absolute;
        top: 30%;
        color: #155dab;
        transform: translateX(80%);
        opacity: 0;
    }

    #browse_btn_1:hover .fas {
        opacity: 1;
        transform: translateX(1050%);
        font-size: 13px;
    }

    @media (min-width: 992px) {

        .slider,
        .slide {
            height: 80vh;
        }
    }

    .slide {
        position: relative;
        transition: 1s;
    }

    .slide .slide__img {
        width: 100%;
        height: auto;
        overflow: hidden;
    }

    @media (min-width: 992px) {
        .slide .slide__img {
            position: absolute;
            top: 50%;
            left: 0;
            transform: translateY(-50%);
        }
    }

    .slide .slide__img img {
        max-width: 100%;
        height: auto;
        opacity: 1 !important;
        -webkit-animation-duration: 3s;
        animation-duration: 3s;
        transition: all 1s ease;
    }

    .slide .slide__content {
        position: absolute;
        top: 80%;
        left: 5%;
        transform: translate(-50%, -50%);
    }

    .slide .slide__content.slide__content__left {
        left: 15%;
        transform: translate(-15%, -50%);
    }

    .slide .slide__content.slide__content__right {
        right: 15%;
        left: auto;
        transform: translate(5%, -50%);
    }

    .slide .slide__content--headings {
        color: #FFF;
    }

    .slide .slide__content--headings h2 {
        font-size: 4.5rem;
        margin: 10px 0;
    }

    .slide .slide__content--headings .animated {
        transition: all 0.5s ease;
    }

    .slide .slide__content--headings .top-title {
        font-family: "Playball", cursive;
        font-size: 2.5rem;
    }

    .slide .slide__content--headings .title {
        font-size: 3.5rem;
    }

    .slide .slide__content--headings .button-custom {
        text-decoration: none;
        color: #333;
        padding: 1.2rem 2.5rem;
        font-size: 1.5rem;
    }

    .slider [data-animation-in] {
        opacity: 0;
        -webkit-animation-duration: 1.5s;
        animation-duration: 1.5s;
        transition: opacity 0.5s ease 0.3s;
        transition: 1s;
    }

    .slick-dotted .slick-slider {
        margin-bottom: 30px;
    }

    .slick-dots {
        position: absolute;
        bottom: 25px;
        list-style: none;
        display: block;
        text-align: center;
        padding: 0;
        margin: 0;
        width: 100%;
    }

    .slick-dots li {
        position: relative;
        display: inline-block;
        margin: 0 5px;
        padding: 0;
        cursor: pointer;
    }

    .slick-dots li button {
        border: 0;
        display: block;
        outline: none;
        line-height: 0px;
        font-size: 0px;
        color: transparent;
        padding: 5px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .slick-dots li button:hover,
    .slick-dots li button:focus {
        outline: none;
    }

    .simple-dots .slick-dots li {
        width: 20px;
        height: 20px;
    }

    .simple-dots .slick-dots li button {
        border-radius: 50%;
        background-color: white;
        opacity: 0.25;
        width: 20px;
        height: 20px;
    }

    .simple-dots .slick-dots li button:hover,
    .simple-dots .slick-dots li button:focus {
        opacity: 1;
    }

    .simple-dots .slick-dots li.slick-active button {
        color: white;
        opacity: 0.75;
    }

    .stick-dots .slick-dots li {
        height: 3px;
        width: 50px;
    }

    .stick-dots .slick-dots li button {
        position: relative;
        background-color: white;
        opacity: 0.25;
        width: 50px;
        height: 3px;
        padding: 0;
    }

    .stick-dots .slick-dots li button:hover,
    .stick-dots .slick-dots li button:focus {
        opacity: 1;
    }

    .stick-dots .slick-dots li.slick-active button {
        color: white;
        opacity: 0.75;
    }

    .stick-dots .slick-dots li.slick-active button:hover,
    .stick-dots .slick-dots li.slick-active button:focus {
        opacity: 1;
    }

    /* /////////// IMAGE ZOOM /////////// */
    @-webkit-keyframes zoomInImage {
        from {
            transform: scale3d(1, 1, 1);
            transition: 1s;
        }

        to {
            transform: scale3d(1.1, 1.1, 1.1);
            transition: 1s;
        }
    }

    @keyframes zoomInImage {
        from {
            transform: scale3d(1, 1, 1);
            transition: 1s;
        }

        to {
            transform: scale3d(1.1, 1.1, 1.1);
            transition: 1s;
        }
    }

    .zoomInImage {
        -webkit-animation-name: zoomInImage;
        animation-name: zoomInImage;
    }

    @-webkit-keyframes zoomOutImage {
        from {
            transform: scale3d(1.1, 1.1, 1.1);
            transition: 1s;
        }

        to {
            transform: scale3d(1, 1, 1);
            transition: 1s;
        }
    }

    @keyframes zoomOutImage {
        from {
            transform: scale3d(1.1, 1.1, 1.1);
            transition: 1s;
        }

        to {
            transform: scale3d(1, 1, 1);
            transition: 1s;
        }
    }

    .zoomOutImage {
        -webkit-animation-name: zoomOutImage;
        animation-name: zoomOutImage;
        transition: 1s;
    }

    .slick-nav {
        --active: #fff;
        --border: rgba(255, 255, 255, .12);
        width: 44px;
        height: 44px;
        position: absolute;
        cursor: pointer;
        top: calc(50% - 44px);
    }

    .slick-nav.prev-arrow {
        left: 3%;
        transform: scaleX(-1);
        z-index: 999;
    }

    .slick-nav.next-arrow {
        left: auto;
        right: 3%;
    }

    .slick-nav i {
        display: block;
        position: absolute;
        margin: -10px 0 0 -10px;
        width: 20px;
        height: 20px;
        left: 50%;
        top: 50%;
    }

    .slick-nav i:before,
    .slick-nav i:after {
        content: "";
        width: 10px;
        height: 2px;
        border-radius: 1px;
        position: absolute;
        left: 50%;
        top: 50%;
        background: var(--active);
        margin: -1px 0 0 -5px;
        display: block;
        transform-origin: 9px 50%;
    }

    .slick-nav i:before {
        transform: rotate(-40deg);
    }

    .slick-nav i:after {
        transform: rotate(40deg);
    }

    .slick-nav:before,
    .slick-nav:after {
        content: "";
        display: block;
        position: absolute;
        left: 1px;
        right: 1px;
        top: 1px;
        bottom: 1px;
        border-radius: 50%;
        border: 2px solid var(--border);
    }

    .slick-nav svg {
        width: 44px;
        height: 44px;
        display: block;
        position: relative;
        z-index: 1;
        color: var(--active);
        stroke-width: 2px;
        stroke-dashoffset: 126;
        stroke-dasharray: 126 126 0;
        transform: rotate(0deg);
    }

    .slick-nav.animate svg {
        -webkit-animation: stroke 1s ease forwards 0.3s;
        animation: stroke 1s ease forwards 0.3s;
    }

    .slick-nav.animate i {
        -webkit-animation: arrow 1.6s ease forwards;
        animation: arrow 1.6s ease forwards;
    }

    .slick-nav.animate i:before {
        -webkit-animation: arrowUp 1.6s ease forwards;
        animation: arrowUp 1.6s ease forwards;
    }

    .slick-nav.animate i:after {
        -webkit-animation: arrowDown 1.6s ease forwards;
        animation: arrowDown 1.6s ease forwards;
    }

    @-webkit-keyframes stroke {
        52% {
            transform: rotate(-180deg);
            stroke-dashoffset: 0;
        }

        52.1% {
            transform: rotate(-360deg);
            stroke-dashoffset: 0;
        }

        100% {
            transform: rotate(-180deg);
            stroke-dashoffset: 126;
        }
    }

    @keyframes stroke {
        52% {
            transform: rotate(-180deg);
            stroke-dashoffset: 0;
        }

        52.1% {
            transform: rotate(-360deg);
            stroke-dashoffset: 0;
        }

        100% {
            transform: rotate(-180deg);
            stroke-dashoffset: 126;
        }
    }

    @-webkit-keyframes arrow {

        0%,
        100% {
            transform: translateX(0);
            opacity: 1;
        }

        23% {
            transform: translateX(17px);
            opacity: 1;
        }

        24%,
        80% {
            transform: translateX(-22px);
            opacity: 0;
        }

        81% {
            opacity: 1;
            transform: translateX(-22px);
        }
    }

    @keyframes arrow {

        0%,
        100% {
            transform: translateX(0);
            opacity: 1;
        }

        23% {
            transform: translateX(17px);
            opacity: 1;
        }

        24%,
        80% {
            transform: translateX(-22px);
            opacity: 0;
        }

        81% {
            opacity: 1;
            transform: translateX(-22px);
        }
    }

    @-webkit-keyframes arrowUp {

        0%,
        100% {
            transform: rotate(-40deg) scaleX(1);
        }

        20%,
        80% {
            transform: rotate(0deg) scaleX(0.1);
        }
    }

    @keyframes arrowUp {

        0%,
        100% {
            transform: rotate(-40deg) scaleX(1);
        }

        20%,
        80% {
            transform: rotate(0deg) scaleX(0.1);
        }
    }

    @-webkit-keyframes arrowDown {

        0%,
        100% {
            transform: rotate(40deg) scaleX(1);
        }

        20%,
        80% {
            transform: rotate(0deg) scaleX(0.1);
        }
    }

    @keyframes arrowDown {

        0%,
        100% {
            transform: rotate(40deg) scaleX(1);
        }

        20%,
        80% {
            transform: rotate(0deg) scaleX(0.1);
        }
    }

    .slide {
        margin-left: 78px !important;

    }

    .slider {
        margin: 0px !important;
        padding: 0px !important;
    }
</style>

<script>
    $('.slider').slick({
        autoplay: true,
        speed: 800,
        lazyLoad: 'progressive',
        arrows: false,
        dots: false,
        prevArrow: '<div class="slick-nav prev-arrow"><i></i><svg><use xlink:href="#circle"></svg></div>',
        nextArrow: '<div class="slick-nav next-arrow"><i></i><svg><use xlink:href="#circle"></svg></div>',
    });



    $('.slick-nav').on('click touch', function (e) {

        e.preventDefault();

        var arrow = $(this);

        if (!arrow.hasClass('animate')) {
            arrow.addClass('animate');
            setTimeout(() => {
                arrow.removeClass('animate');
            }, 1600);
        }

    });
</script>

<script type="text/javascript">
    jQuery(document).ready(function ($) {
        function numberWithCommas(number) {
            var parts = number.toString().split(".");
            parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            return parts.join(".");
        }
        $(function () {
            $("#slider2").val(1);
            var value = $("#slider2").val();
            $('#sliderVal').text(value);

            $('#slider2').on('input', function (event) {
                var valSlider1 = $(this).val();
                $('#sliderVal').text(valSlider1);
                var commaNum = Math.round((parseFloat(valSlider1) * 26000));
                var newcommaNum = numberWithCommas(commaNum);
                var final = "$" + newcommaNum;
                $("#EstimatedMonthlyBill2").text(final);
            });
        });
    });

</script>
@endpush
