@extends('layouts.landingpage.layout')

@section('title', "Qualify for Employee Retention Tax Credits upto $26000 | Book 15-min expert consultation")

@section('meta_description', "KEYWORD with Occam's Advisory! Discover our expert consulting services for innovative strategies & measurable results.")

@section('meta_keywords', "")

@push('top_css')

@endpush

@section('content')

@include('layouts.landingpage.header')

<section class="erc_fifth">
    <div class="container">
        <div class="row">
            <div class="col-md-12 erc_third_banner_title">
                <h6><i>Find out if you qualify for</i></h6>
                <h1>Employee Retention Tax Credit (ERTC).</h1>
            </div>
        </div>
        <div class="row">
            <!-- <div class="col-md-1"></div> -->
            <div class="col-md-12 mb-5 mx-auto mt-5">
                <div class="col-md-10 mx-auto">
                    <form class="erc_third_form mobile_display_none" onsubmit="erc5(this);return false;">
                        @csrf
                        <div class="row">
                            <div class="col-md-5">
                                <label for=""> How many W2 employees are on your payroll?</label>
                                <select name="employee_on_w2" id="">
                                    <option value="">Select </option>
                                    <option>0-10</option>
                                    <option>11-50</option>
                                    <option>51-100</option>
                                    <option>101-500</option>
                                </select>
                            </div>
                            <div class="col-md-3 text-center">
                                <input type="text" name="full_name" id="" placeholder="Enter full name">
                            </div>
                            <div class="col-md-3 text-center">
                                <input type="text" name="company_name" id="" placeholder="Enter Company Name">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-5">
                                <label for=""> Did Your Business Receive PPP Loans In 2020 Or 2021?</label>
                                <select name="ppp_in_2020_2021" id="">
                                    <option value="">Please Select one</option>
                                    <option>Yes</option>
                                    <option>No</option>
                                </select>
                            </div>
                            <div class="col-md-3 text-center">
                                <input type="email" name="email" id="" placeholder="Email*">
                            </div>
                            <div class="col-md-3 text-center">
                                <input type="text" name="phone_number" id="" placeholder="Enter Phone Number" pattern="^\(?\d{3}\)?[-.\s]?\d{3}[-.\s]?\d{4}$" required>
                            </div>
                        </div>
                        <div class="row ">
                            <div class="col-md-12 erc_third_sbmt">
                                <input type="submit" name="submit" class="" id="" value="Find out Now" />
                            </div>
                        </div>
                    </form>
                    <form class="erc_third_form mobile_display_block" onsubmit="erc6(this);return false;">
                        @csrf
                        <div class="row">
                            <div class="col-sm-12">
                                <label for=""> How many W2 employees are on your payroll?</label>
                                <select name="employee_on_w2" id="">
                                    <option value="">Select </option>
                                    <option>0-10</option>
                                    <option>11-50</option>
                                    <option>51-100</option>
                                    <option>101-500</option>
                                </select>
                            </div>
                            <div class="col-sm-12">
                                <label for=""> Did Your Business Receive PPP Loans In 2020 Or 2021?</label>
                                <select name="ppp_in_2020_2021" id="">
                                    <option value="">Please Select one</option>
                                    <option>Yes</option>
                                    <option>No</option>
                                </select>
                            </div>
                            <div class="col-sm-12 text-center">
                                <input type="text" name="full_name" id="" placeholder="Enter full name">
                            </div>
                            <div class="col-sm-12 text-center">
                                <input type="text" name="company_name" id="" placeholder="Enter Company Name">
                            </div>
                            <div class="col-sm-12 text-center">
                                <input type="email" name="email" id="" placeholder="Email*">
                            </div>
                            <div class="col-sm-12 text-center">
                                <input type="text" name="phone_number" id="" placeholder="Enter Phone Number" pattern="^\(?\d{3}\)?[-.\s]?\d{3}[-.\s]?\d{4}$" required>
                            </div>
                            <div class="row ">
                                <div class="col-sm-12 erc_third_sbmt">
                                    <input type="submit" name="submit" class="" id="" value="Find out Now" />
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <p class="form_para_bottom">Note : Applied for PPP? Don’t worry you can still
                    qualify for ERC</p>
            </div>
        </div>
    </div>
</section>
<div class="spacing"></div>

<x-web.sticker />

<div class="spacing"></div>
<div class="container">
    <div class="row">
        <div class="col-md-1"></div>
        <div class="col-md-4">
            <div class="erc_third_white_box">
                <h1><span>DID YOU</span> <br> <span> KNOW?</span></h1>
            </div>
        </div>
        <div class="col-md-5">
            <div class="erc_fact_mob">
                <h1><span class="erc-blue-color">ERC Facts</span> <span> |
                    </span><span class="erc-orange-color"> No need to
                        Repay</span></h1>
                <ul class="erc_fact">
                    <li>Applied for PPP? Don’t worry you can still qualify</li>
                    <li>You can qualify even if the revenue did not decline</li>
                    <li>Over <b style="color: #666; font-family: Lato,arial, sans-serif;">16 Million</b> businesses
                        qualify</li>
                    <li>A firm of 20 Employees can possibly claim <b style="color: #666; font-family: Lato,arial, sans-serif;">$500,000</b></li>
                    <li>In 2021, 56% of firms showed a decrease in demand</li>
                    <li><b style="color: #666; font-family: Lato,arial, sans-serif;">1200MM+</b> ERC’s claimed for
                        small-businesses</li>
                    <li>The credit can be <b style="color: #666; font-family: Lato,arial, sans-serif;">claimed
                            retroactively</b> starting 2020</li>
                    <li>The ERC filing window closes in <b style="color: #666; font-family: Lato,arial, sans-serif;">April 15, 2025</b></li>
                </ul>
            </div>
        </div>
        <div class="col-md-2"></div>
    </div>
</div>
<div class="spacing"></div>
<div class="container">
    <div class="row">
        <div class="col-md-1"></div>
        <div class="col-md-5">
            <div class="fifth_erc">
                <div class="slide">
                    <h5><i>My business received a Paycheck Protection Program loan, so I don’t qualify</i></h5>
                    <p>Initially, an employer could not qualify for both the ERC and the Paycheck Protection Program
                        (PPP).
                        The Relief Act in December 2020 changed this rule retroactively all the way back to March 27,
                        2020,
                        allowing eligible employers to claim the ERC on any qualified wages that are not counted as
                        payroll
                        costs in obtaining PPP loan forgiveness. Any wages that could count toward eligibility for the
                        #ERC
                        or #PPP loan forgiveness can be applied to either of these two programs, but not both.</p>
                </div>
                <div class="slide">
                    <h5>It’s too late for my business to claim the credit</h5>
                    <p>
                        If your business recovered from a “substantial decline in gross receipts”, and you didn’t
                        previously file for the credit you may still file for a retroactive #ERTC refund. Despite the
                        expiration date of October 1, 2021, you can still take advantage of the employee retention tax
                        credits if your business is eligible. Businesses have three years after the program ends to look
                        back at wages paid after March 12, 2020 in order to determine eligibility.
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="erc_third_white_box">
                <p>ERC:</p>
                <h1>MYTHS</h1>
            </div>
        </div>
    </div>
</div>
<div class="spacing"></div>
<div class="container erc-first-page-client-story mt-5">
    <div class="row">
        <div class="col-md-12">
            <h3>Client Success Stories</h3>
            <p>Below are the tax credits that we helped our clients qualify for <br> under the CARES Act.</p>
        </div>
    </div>
</div>
<div class="container erc-first-page-slider">
    <div class="row">
        <div class="col-md-12">
            <div class="slider">
                <div class="slide">
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/clients/client_6.png" alt="" class="img-fluid" />
                    <h1>65 employees | $1.36MM</h1>
                </div>
                <div class="slide">
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/clients/client_7.png" alt="" class="img-fluid" />
                    <h1>99 employees | $324,920</h1>
                </div>
                <div class="slide">
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/clients/client_8.png" alt="" class="img-fluid" />
                    <h1>365 employees | $1.22MM</h1>
                </div>
                <div class="slide">
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/clients/client_9.png" alt="" class="img-fluid" />
                    <h1>53 employees | $737,493</h1>
                </div>
                <div class="slide">
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/clients/client_1.png" alt="" class="img-fluid" />
                    <h1>388 employees | 2.57MM</h1>
                </div>
                <div class="slide">
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/clients/client_2.png" alt="" class="img-fluid" />
                    <h1>299 employees | $1.6MM</h1>
                </div>
                <div class="slide">
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/clients/client_3.png" alt="" class="img-fluid" />
                    <h1>60 employees | $651,900</h1>
                </div>
                <div class="slide">
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/clients/client_4.png" alt="" class="img-fluid" />
                    <h1>210 employees | 1.15MM</h1>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="spacing"></div>
<div class="container pt-5" id="talk_to_us" id="book-calender">
    <div class="row">
        <div class="col-md-12 book-a-free text-center home-globally">
            <h1><span class="text_line book_txt">BOOK</span> <br> <span class="free_const_txt">A Free
                    Consultation</span></h1>
            <p class="para_cal">Book a no-obligation 15-minute consult and join thousands of other<br> business that we
                are helping qualify for the program</p>
        </div>
        <iframe src="https://calendly.com/occamsconnect/15-minute-meeting_landingpage5?month=2023-06" width="320px" height="720px" frameborder="0" style=" border-radius: 22px;"></iframe>
    </div>
    <div class="row">
        <!-- <div class="calendly-inline-widget" data-url="https://calendly.com/occamsconnect/erc-initial-15-minute-meeting-hp" style="min-width:320px;height:720px;"></div> -->
    </div>
</div>
<div class="spacing"></div>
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
                        <!-- <a href="#talk_to_us" class="lets_talk_five"><button class="one-stop-btn-talk text-center">Book
                                Free Consultation<i class="fas fa-arrow-right"></i></button></a> -->
                        <a href="#talk_to_us" class="blue-button" style="margin: 0px 107px;text-align: center;"><span class="btn-text">Book
                                Free Consultation<i class="fas fa-arrow-right"></i></span></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<div class="spacing"></div>
<div class="container">
    <div class="row">
        <div class="col-md-7 erc_five_expert">
            <div class="erc_five_expert_content">
                <h1>Talk with our</h1>
                <h2>Tax Experts today!</h2>
                <p>We can determine if your business qualifies as ERC eligible employer, both small and large
                    businesses.</p>
                <div class="step_main_btn-mobile">
                    <!-- <a href="#book-calender"><button class="schedule_free_btn"> <i class="fas fa-arrow-right"></i>Book
                            Free Consultation</button></a> -->
                    <a href="#talk_to_us" class="apponmt-btn-white check-your_business-btn"><span class="btn-text-apponmt">Book
                            Free Consultation<i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="erc_five_expert_box">
                <div class="row">
                    <div class="col-md">
                        <img src="https://occamsadvisory.com/wp-content/uploads/2022/01/Mask-Group-3-2.png" alt="">
                        <h6>Anupam Satyasheel</h6>
                        <p>22+ Years Experience</p>
                    </div>
                    <div class="col-md">
                        <img src="https://occamsadvisory.com/wp-content/uploads/2022/01/Mask-Group-4.png" alt="">
                        <h6>Maria Antonia</h6>
                        <p>7+ Years Experience</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md">
                        <img src="https://occamsadvisory.com/wp-content/uploads/2022/01/Mask-Group-5-1.png" alt="">
                        <h6>David King</h6>
                        <p>20+ Years Experience</p>
                    </div>
                    <div class="col-md">
                        <img src="https://occamsadvisory.com/wp-content/uploads/2022/01/Mask-Group-6.png" alt="">
                        <h6>Rajat Garg</h6>
                        <p>12+ Years Experience</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="spacing"></div>
<div class="container">
    <div class="row">
        <div class="col-md-12 faq_align">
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
                <div class="card_1">
                    <div class="card-header">
                        <h3>Why did the IRS issue a warning about 3rd party processing companies?</h3>
                        <span class="fa fa-plus"></span>
                    </div>
                    <div class="card-body">
                        <p>The IRS issued these warnings, as there are many fly-by-night, so-called ERC “experts” or
                            “consultants” that are misrepresenting their experiences and the parameters of the ERC
                            program to employers. The ERC is a complicated tax program that requires deep expertise
                            and understand of the nuances. When choosing an ERC company look for companies with a
                            proven real track record and watch out for red flags (e..g, large upfront cost, no CPAs
                            or tax professionals on staff)</p>
                    </div>
                </div>
                <div class="card_1">
                    <div class="card-header">
                        <h3>How long does the IRS have to audit my ERC?</h3>
                        <span class="fa fa-plus"></span>
                    </div>
                    <div class="card-body">
                        <p>“The IRS Audit period for ERC is:</p>
                        <p>3 years for 2020 and Q1,Q2 of 2021</p>
                        <p>5 years for Q3 of 2021 “</p>
                    </div>
                </div>
                <div class="card_1">
                    <div class="card-header">
                        <h3>Are there any restrictions on how I can spend my ERC refund?</h3>
                        <span class="fa fa-plus"></span>
                    </div>
                    <div class="card-body">
                        <p>Unlike a loan or other form of business funding, the Employee Retention Credit (ERC) is a
                            fully refundable tax credit that does not come with limitations on how it can be spent.
                            As a result, businesses that qualify for the ERC can choose to spend their refund in any
                            way they see fit.</p>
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
<div class="spacing"></div>

@include('layouts.web.footer')

@stop

@push('bottom_script')
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.5.8/slick-theme.min.css">
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.5.8/slick.css">
<script src="{{asset('assets/js/slick.js')}}"></script>

<script>
    $('.fifth_erc').slick({
        infinite: true,
        slidesToShow: 1,
        slidesToScroll: 1,
        autoplay: false,
        autoplaySpeed: 1500,

        arrows: false, // Adds arrows to sides of slider
        dots: true // Adds the dots on the bottom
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

<script>
    window.onload = function () {
        $('.slider').slick({
            autoplay: true,
            autoplaySpeed: 1500,
            arrows: true,
            prevArrow: '<button type="button" class="slick-prev"></button>',
            nextArrow: '<button type="button" class="slick-next"></button>',
            // centerMode: true,
            slidesToShow: 4,
            slidesToScroll: 1,
            responsive: [
                {
                    breakpoint: 1024,
                    settings: {
                        slidesToShow: 3,
                        slidesToScroll: 5
                    }
                },
                {
                    breakpoint: 800,
                    settings: {
                        slidesToShow: 2,
                        slidesToScroll: 1
                    }
                },
                {
                    breakpoint: 480,
                    settings: {
                        slidesToShow: 1,
                        slidesToScroll: 1
                    }
                }

            ]
        });
    };

</script>

<script type="text/javascript">
    function erc5(form){
        $.ajax({
            url: "{{url('/erc-5-6')}}",
            type: "POST",
            data: $(form).serialize(),
            success: function(res) {
                alert('Email sent successfully!')
            },
            error: function(error) {
                alert('Something went wrong, please try again later')
            }
        })
    }
</script>
@endpush
