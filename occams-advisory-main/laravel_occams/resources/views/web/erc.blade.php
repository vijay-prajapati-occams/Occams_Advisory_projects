@extends('layouts.new-layout')

@section('title', "Apply for Employee Retention Tax Credits | Book 15-min expert consultation")

@section('meta_description', "")

@section('meta_keywords', "")

@push('top_css')

@endpush

@section('content')
<div class="spacing"></div>
<div class="container erc-first-page">
    <div class="row">
        <div class="col-md-1"></div>
        <div class="erc_left col-md-7">
            <div class="erc-heading">
                <h1>Employee Retention Credit (ERC)</h1>
                <h5>$1 Billion+ ERCs Claimed in 2021</h5>
            </div>
            <div class="erc-video mt-5">
                <video class="erc_video_space" autoplay="autoplay" controls="controls" width="500" height="auto">
                    <source src="https://occamsadvisory.com/wp-content/uploads/2022/01/OA-ERC-Video-Latest-1.mp4" type="video/mp4">
                </video>
            </div>
            <div class="big-circle text-center mt-5">
                <h1>Qualify for up to $26,000 per employee</h1>
                <h5>or Get $1000s per Employee | No Need to Repay</h5>
            </div>
            <div class="erc-right-btn mt-2 mb-4">
                <!-- <a href="#apply_now" class="first-erc-page-btn text-center">Quick Apply</a> -->
                <a href="#apply_now" class="orange_button first-erc-page-btn"><span class="btn-text-orange">Quick
                        Apply<i class="fas fa-arrow-right" style="font-size:20px !important;"></i></a>
            </div>
        </div>
        <div class="erc_right col-md-3">
            <div class="erc-right-text">
                <h5>FREE LEADING INSIGHTS ON EMPLOYEE <br> RETENTION CREDIT</h5>
                <p>Download our leading insights on the employee retention credit to help you qualify before it ends.
                </p>
            </div>
            <div>
                <img src="https://www.occamsadvisory.com/wp-content/uploads/2021/12/16.12.2021_20.43.53_REC-1.png" alt="" class="img-fluid">
            </div>
        </div>
        <div class="col-md-1"></div>
    </div>
</div>
<div class="container">
    <div class="row">
        <div class="col-md-1"></div>
        <div class="col-md-7">
            <div class="erc-first-page-middle-text">
                <h1>Has your business been impacted by COVID-19?</h1>
                <ul>
                    <li>If yes, you may qualify for up to $26,000 PER employee in Employee Retention Credit (ERC). The
                        Employee Retention Credit (ERC) is exactly what it sounds like—business owners are being
                        rewarded for their efforts to keep employees on payroll during the pandemic.</li>
                    <li>The ERC has gone through significant updates. Even if you and your advisor have reviewed this
                        before, we encourage you to take another look with one of our specialists to uncover all
                        qualifying activities and wages that will maximize your benefit and/or refund.</li>
                </ul>
            </div>
            <div class="erc-first-step">
                <h1>Occams Advisory has a simple three-step enrolling process:</h1>
            </div>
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
                <h3>We are actively working with business owners from all industries to assist them in claiming this
                    valuable tax reduction before the quarterly deadline. We can speed the application process for our
                    clients because of our intimate relationships with industry specialists and IRS commissioners.</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="first-erc-page-right-btn mt-4 mb-4">
                <!-- <a class="first-erc-page-btn-download text-center" href="" data-toggle="modal" data-target="#download_now">Download Now</a> -->
                <a href="javascript:void(0)" data-toggle="modal" data-target="#download_now" class="orange_button"><span class="btn-text-orange">Download Now<i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="erc_right">
                <div class="artilce_body">
                    <h1>RECENT ARTICLES</h1>
                    <div class="erc_article">
                        <a href="" id="occams_article" class="text-center">The Impact of US Debt Default on Small
                            Businesses and Strategies for Mitigation</a> <br> <br>
                        <a href="" id="by_occams">by Occams Advisory | Jun 22, 2023</a>
                    </div> <br> <br>
                    <div class="erc_article">
                        <a href="" id="occams_article" class="text-center">The Impact of the COVID-19 Pandemic on the
                            HVAC Industry in the USA and the Role of Employee Retention Tax Credit in Recovery</a> <br>
                        <br>
                        <a href="" id="by_occams">by Occams Advisory | Jun 14, 2023</a>
                    </div> <br> <br>
                    <div class="erc_article">
                        <a href="" id="occams_article" class="text-center">Phishing attack targets accountants as Tax
                            Day approaches</a> <br> <br>
                        <a href="" id="by_occams">by Occams Advisory | Apr 21, 2023</a>
                    </div> <br><br>
                    <div class="erc_article">
                        <a href="" id="occams_article" class="text-center">Don’t believe these 4 tax myths. Here’s what
                            you need to know before you file this year’s return</a> <br> <br>
                        <a href="" id="by_occams">by Occams Advisory | Apr 6, 2023</a>
                    </div> <br><br>
                    <div class="erc_article">
                        <a href="" id="occams_article" class="text-center">THINK YOUR ESSENTIAL BUSINESS IS INELIGIBLE
                            FOR THE ERC? THINK AGAIN.</a> <br> <br>
                        <a href="" id="by_occams">by Occams Advisory | Mar 20, 2023</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-1"></div>
    </div>
</div>
<div class="container">
    <div class="row">
        <div class="col-md-1"></div>
        <div class="col-md-7">

            <div class="first-erc-calender">
                <div class="calender-circle">
                    <h1>Book a Free Consultation</h1>
                </div>
            </div>
            <div class="calender-para col-md-12 text-center">
                <p>Book a no-obligation 15-minute consult and join <strong> thousands of other business</strong>
                    that we are helping qualify for the program</p>
            </div>
            <iframe src="https://calendly.com/occamsconnect/erc-initial-15-minute-meeting-lp" style="min-width:720px;height:720px;"></iframe>
            <div class="first-erc-inner-para">
                <h3>The ERC is available to businesses who were impacted by the pandemic. Many business owners had to
                    adapt to Government-mandated shutdowns last year. Restaurants that could not let customers dine
                    indoors or a manufacturer that had to slow their production due to COVID19 restrictions are examples
                </h3>
                <h3>Here are some impacts to consider that qualify your business for the Employee Retention Credit:</h3>
                <ol>
                    <li>Full / Partial shutdowns </li>
                    <li>Interruption/ Reduction / Limitation on operations </li>
                    <li>Supply chain interruptions/ Inability to access equipment </li>
                    <li>Reduction in services or goods offered to your customers </li>
                    <li>Reduction in hours of operation </li>
                </ol>
            </div>
        </div>
        <div class="col-md-4"></div>
    </div>
</div>

<x-covid-impacted-industry />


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

<x-forms.erc-form />

<x-forms.download-erc-brochure />



<div class="spacing"></div>

@stop

@push('bottom_script')
<script>
    window.onload = function () {
        $('.slider').slick({
            autoplay: true,
            autoplaySpeed: 1700,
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
@endpush
