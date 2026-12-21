@extends('layouts.new-layout')

@section('title', "")

@section('meta_description', "")

@section('meta_keywords', "")

@push('top_css')

@endpush

@section('content')
<div class="spacing"></div>
<div class="container erc-second">
    <div class="row">
        <div class="col-md-6 erc-second-bnr">
            <h1>Employee Retention Credit (ERC)</h1>
            <div class="erc-second-inner mt-4">
                <h6>ERC Myths:</h6>
                <ul>
                    <li>My business received PPP, so i can’t qualify for ERC</li>
                    <li>Business revenue did not decline during lockdown, so i can’t qualify</li>
                    <li>The deadline to apply for ERC has passed</li>
                    <li>CPA or accountant said the business cannot qualify for ERC</li>
                </ul>
            </div>
            <div class="erc-second-bnr-btn">
                <!-- <a href="#book_cal"><button class="schedule_free_btn_blue"> <i class="fas fa-arrow-right"></i>Book Free
                        Consultation</button></a> -->
                <a href="" target="_blank" class="blue-button"><span class="btn-text">Book Free
                        Consultation<i class="fas fa-arrow-right"></i></span></a>
            </div>
        </div>
    </div>
</div>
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
            <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/08/Group-6898.webp" alt="" class="img-fluid">
        </div>
    </div>
</div>
<div class="container">
    <div class="row">
        <div class="col-md-12 erc_second_exp">
            <h1>Examples of</h1>
            <h2>Full & Partial Suspensions.</h2>
        </div>
    </div>
</div>
<div class="container mobile_display_none">
    <div class="row">
        <!-- <div class="col-md-12 col-sm-12 mx-auto erc-second-card-main">
            <div class="col-md-4 col-sm-12 erc-second-card">
                <div class="erc-second-card-body">
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/10/Group-6990@2x.png" alt=""
                        height="50" width="60">
                    <p>Disruption of supply chains</p>
                </div>
            </div>
            <div class="col-md-4 col-sm-12 erc-second-card">
                <div class="erc-second-card-body">
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/10/Group-6921.png" alt=""
                        height="50" width="60">
                    <p>Examples of Full & Partial Suspensions.</p>
                </div>
            </div> -->
        <!-- <div class="col-md-4 col-sm-12 erc-second-card">
                <div class="erc-second-card-body">
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/10/Group-6922.png" alt=""
                        height="50" width="60"> -->
        <!-- <p>Interruption in office operations</p> -->
        <div class="col-md-12 exam_box">
            <div class="col-md-3">
                <div class="examp_sec">
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/04/Cleaning-.png" height="50" width="50">
                    <p><span>Cleaning &</span><br><span>Sanitizing</span></p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="examp_sec">
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/04/Group-7415.png" height="50" width="50">
                    <p><span>Capacity</span><br><span>Restrictions</span></p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="examp_sec">
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/04/Supply-Chain.png" height="50" width="50">
                    <p><span>Supply Chain</span><br><span>Disruptions</span></p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="examp_sec">
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/04/Travel-Restrictions.png" height="50" width="50">
                    <p><span>Travel</span><br><span>Restrictions</span></p>
                </div>
            </div>
        </div>
        <div class="col-md-12 exam_box">
            <div class="col-md-3">
                <div class="examp_sec">
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/04/Commerce-Disruptions.png" height="50" width="50">
                    <p><span>Commerce</span><br><span>Disruptions</span></p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="examp_sec">
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/04/Gathering-Limitations.png" height="50" width="50">
                    <p><span>Gathering</span><br><span>Limitations</span></p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="examp_sec">
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/04/Vendor-Restrictions.png" height="50" width="50">
                    <p><span>Vendor</span><br><span>Restrictions</span></p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="examp_sec">
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/04/Full-Partial-Shutdowns.png" height="50" width="50">
                    <p><span>Full/Partial</span><br><span>Shutdowns</span></p>
                </div>
            </div>
        </div>
        <div class="col-md-12 exam_box">
            <div class="col-md-3">
            </div>
            <div class="col-md-3">
                <div class="examp_sec">
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/04/Jobsite-Shutdowns.png" height="50" width="50">
                    <p><span>Jobsite</span><br><span>Shutdowns</span></p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="examp_sec">
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/04/Work-From-Home-Order.png" height="50" width="50">
                    <p><span>Work From</span><br><span>Home Order</span></p>
                </div>
            </div>
            <div class="col-md-3">
            </div>
        </div>
    </div>
    <div class="box-space"></div>
    <div class="row">
        <div class="col-md-12 mx-auto erc-second-card-main">
            <div class="col-md-4 erc-second-card">
                <div class="erc-second-card-body">
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/10/Group-6923.png" alt="" height="50" width="60">
                    <p>Reduction in services or goods</p>
                </div>
            </div>
            <div class="col-md-4 erc-second-card">
                <div class="erc-second-card-body">
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/10/Group-6924.png" alt="" height="50" width="60">
                    <p>Shifting hours to increase sanitation of your facility</p>
                </div>
            </div>
            <div class="col-md-4 erc-second-card">
                <div class="erc-second-card-body">
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/10/Group-6925.png" alt="" height="50" width="60">
                    <p>Inability to work with your vendors</p>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
</div>
</div>
<div class="spacing"></div>
<div class="container mt-5">
    <div class="row">
        <div class="col-md-1"></div>
        <div class="col-md-7">
            <div class="erc-second-lst">
                <h1>Has your business been impacted by COVID-19?</h1>
                <ul>
                    <li>If yes, you may qualify for up to $26,000 PER employee in Employee Retention Credit
                        (ERC). The
                        Employee Retention Credit (ERC) is exactly what it sounds like—business owners are being
                        rewarded for their efforts to keep employees on payroll during the pandemic.</li>
                    <li>The ERC has gone through significant updates. Even if you and your advisor have reviewed
                        this
                        before, we encourage you to take another look with one of our specialists to uncover all
                        qualifying activities and wages that will maximize your benefit and/or refund.</li>
                </ul>
            </div>
            <div class="erc-first-step">
                <h1>Occams Advisory has a simple three-step enrolling process:</h1>
            </div>
            <!-- <div class="step_container">
                <div class="step_1">
                    <div class="step_title">
                        <p>STEP 1</p>
                    </div>
                    <div class="step_img">
                        <img src="https://occamsadvisory.com/wp-content/uploads/2021/12/Group-5360.png" alt="step 1">
                    </div>
                    <div class="step_contect">
                        <h2>A risk-free, no-cost<br>
                            preliminary assessment</h2>
                    </div>
                </div>
                <div class="step_2">
                    <div class="step_title">
                        <p>STEP 2</p>
                    </div>
                    <div class="step_img">
                        <img src="https://occamsadvisory.com/wp-content/uploads/2021/12/Group-5361-1.png" alt="step 2">
                    </div>
                    <div class="step_contect">
                        <h2>Certification of<br>
                            qualified projects</h2>
                    </div>
                </div>
                <div class="step_3">
                    <div class="step_title">
                        <p>STEP 3</p>
                    </div>
                    <div class="step_img">
                        <img src="https://occamsadvisory.com/wp-content/uploads/2021/12/Group-5367.png" alt="step 3">
                    </div>
                    <div class="step_contect">
                        <h2>Delivery of your<br>
                            comprehensive study</h2>
                    </div>
                </div>
            </div> -->
            <div class="step_container">
                <div class="row">
                    <div class="step_1  col-md-4 col-sm-12">
                        <div class="step_title">
                            <p>STEP 1</p>
                        </div>
                        <div class="step_img">
                            <img src="https://occamsadvisory.com/wp-content/uploads/2021/12/Group-5360.png" alt="step 1">
                        </div>
                        <div class="step_contect">
                            <h2>A risk-free, no-cost<br>
                                preliminary assessment</h2>
                        </div>
                    </div>
                    <div class="step_2 col-md-4 col-sm-12">
                        <div class="step_title">
                            <p>STEP 2</p>
                        </div>
                        <div class="step_img">
                            <img src="https://occamsadvisory.com/wp-content/uploads/2021/12/Group-5361-1.png" alt="step 2">
                        </div>
                        <div class="step_contect">
                            <h2>Certification of<br>
                                qualified projects</h2>
                        </div>
                    </div>
                    <div class="step_3 col-md-4 col-sm-12">
                        <div class="step_title">
                            <p>STEP 3</p>
                        </div>
                        <div class="step_img">
                            <img src="https://occamsadvisory.com/wp-content/uploads/2021/12/Group-5367.png" alt="step 3">
                        </div>
                        <div class="step_contect">
                            <h2>Delivery of your<br>
                                comprehensive study</h2>
                        </div>
                    </div>
                </div>
            </div>
            <div class="first-erc-inner-text">
                <h3>We are actively working with business owners from all industries to assist them in claiming
                    this
                    valuable tax reduction before the quarterly deadline. We can speed the application process
                    for our
                    clients because of our intimate relationships with industry specialists and IRS
                    commissioners.</h3>
            </div>
            <div class="first-erc-calender" id="erc-2-calender">
                <div class="calender-circle">
                    <h1>Book a Free Consultation</h1>
                </div>
            </div>
            <div class="calender-para col-md-12 text-center">
                <p>Book a no-obligation 15-minute consult and join <strong> thousands of other business</strong>
                    that we are helping qualify for the program</p>
            </div>
            <iframe src="https://calendly.com/occamsconnect/erc-initial-15-minute-meeting-lp2" style="min-width:720px;height:720px;"></iframe>
            <div class="first-erc-inner-para">
                <h3>The ERC is available to businesses who were impacted by the pandemic. Many business owners
                    had to
                    adapt to Government-mandated shutdowns last year. Restaurants that could not let customers
                    dine
                    indoors or a manufacturer that had to slow their production due to COVID19 restrictions are
                    examples
                </h3>
                <h3>Here are some impacts to consider that qualify your business for the Employee Retention
                    Credit:</h3>
                <ol>
                    <li>Full / Partial shutdowns </li>
                    <li>Interruption/ Reduction / Limitation on operations </li>
                    <li>Supply chain interruptions/ Inability to access equipment </li>
                    <li>Reduction in services or goods offered to your customers </li>
                    <li>Reduction in hours of operation </li>
                </ol>
            </div>
        </div>
        <div class="col-md-3">
            <div class="erc_right">
                <div class="erc-right-text">
                    <h5>FREE LEADING INSIGHTS ON EMPLOYEE <br> RETENTION CREDIT</h5>
                    <p>Download our leading insights on the employee retention credit to help you qualify before
                        it ends.
                    </p>
                </div>
                <div>
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2021/12/16.12.2021_20.43.53_REC-1.png" alt="" class="img-fluid">
                </div>
            </div>
            <div class="first-erc-page-right-btn mt-4 mb-4">
                <!-- <a class="first-erc-page-btn-download text-center" href="" data-toggle="modal"
                    data-target="#download_now">Download Now</a> -->
                <a href="" data-toggle="modal" data-target="#download_now" class="orange_button"><span class="btn-text-orange">Download Now<i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="erc_right">
                <div class="artilce_body">
                    <h1>RECENT ARTICLES</h1>
                    <div class="erc_article">
                        <a href="" id="occams_article" class="text-center">The Impact of US Debt Default on
                            Small
                            Businesses
                            and Strategies for Mitigation</a> <br> <br>
                        <a href="" id="by_occams">by Occams Advisory | Jun 22, 2023</a>
                    </div> <br> <br>
                    <div class="erc_article">
                        <a href="" id="occams_article" class="text-center">The Impact of the COVID-19 Pandemic
                            on the
                            HVAC
                            Industry in the USA and the Role of Employee Retention Tax Credit in Recovery</a>
                        <br> <br>
                        <a href="" id="by_occams">by Occams Advisory | Jun 14, 2023</a>
                    </div> <br> <br>
                    <div class="erc_article">
                        <a href="" id="occams_article" class="text-center">Phishing attack targets accountants
                            as Tax
                            Day approaches</a> <br> <br>
                        <a href="" id="by_occams">by Occams Advisory | Apr 21, 2023</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<x-covid-impacted-industry />

<div class="spacing"></div>

<x-video-testimonial />

<div class="container erc-first-page-client-story mt-5">
    <div class="row">
        <div class="col-md-12 erc_sucess_story">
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
<!-- <div class="container-fluid erc-first-page-form">
    <div class="row">
        <div class="erc-first-page-form-title col-md-12 text-center pt-3 pb-4">
            <h1>Apply Now</h1>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6 text-center">
            <form action="">
                <div class="row">
                    <div class="col">
                        <input type="text" class="form-control" placeholder="Full name*">
                    </div>
                </div><br>
                <div class="row">
                    <div class="col">
                        <input type="text" class="form-control" placeholder="Business name*">
                    </div>
                </div> <br>
                <div class="row">
                    <div class="col">
                        <input type="text" class="form-control" placeholder="Phone*">
                    </div>
                    <div class="col">
                        <input type="text" class="form-control" placeholder="Email*">
                    </div>
                </div>
                <div class="form-group">
                    <label for="exampleFormControlTextarea1"></label>
                    <textarea class="form-control" id="exampleFormControlTextarea1" rows="5"
                        placeholder="Tell us a litle bit about your company"></textarea>
                </div><br>
                <div class="pb-4">
                    <button id="first-erc-btn">Submit</button>
                </div>
            </form>
        </div>
        <div class="col-md-6 erc-form-contact pb-5 mobile_display_none">
            <p>Send us an email at</p>
            <p style="text-decoration: underline;">connect@occamsadvisory.com </p>
            <p>or fill out our contact form to get started.</p>
        </div>

    </div>
</div> -->
{{-- <div class="container-fluid erc-first-page-form" id="apply_now">
    <div class="row">
        <div class="erc-first-page-form-title col-md-12 text-center pt-3 pb-4">
            <h1>Apply Now</h1>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6 text-center">
            <form action="">
                <div class="row">
                    <div class="col">
                        <input type="text" class="form-control" name="full-name" placeholder="Full name*">
                    </div>
                </div><br>
                <div class="row">
                    <div class="col">
                        <input type="text" class="form-control" name="business_name" placeholder="Business name*">
                    </div>
                </div> <br>
                <div class="row">
                    <div class="col">
                        <input type="text" class="form-control" name="phone_number" placeholder="Phone*">
                    </div>
                    <div class="col">
                        <input type="text" class="form-control" name="email" placeholder="Email*">
                    </div>
                </div>
                <div class="form-group">
                    <label for="exampleFormControlTextarea1"></label>
                    <textarea class="form-control" id="exampleFormControlTextarea1" name="text_area" rows="5" placeholder="Tell us a litle bit about your company"></textarea>
                </div><br>
                <div class="pb-4">
                    <input type="submit" name="submit" class="next action-button" id="first-erc-btn" value="Submit" style="width: 30%;" />
                </div>
            </form>
        </div>
        <div class="col-md-6 erc-form-contact pb-5 mobile_display_none">
            <p>Send us an email at</p>
            <p style="text-decoration: underline;">connect@occamsadvisory.com </p>
            <p>or fill out our contact form to get started.</p>
        </div>
    </div>
</div> --}}

<x-forms.erc-form />

<x-forms.download-erc-brochure />

<div class="spacing"></div>

@stop

@push('bottom_script')

@endpush
