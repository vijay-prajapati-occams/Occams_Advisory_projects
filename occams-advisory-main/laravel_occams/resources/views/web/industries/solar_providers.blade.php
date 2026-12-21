@extends('layouts.new-layout')

@section('title', "Solar Providers | Occams Advisory")

@section('meta_description', "Tap into Occam's Advisory's business growth incubation services to accelerate your venture's success through expert guidance, strategy, and support.")

@section('meta_keywords', "")

@push('top_css')

@endpush

@section('content')
<section class="solar_banner">
    <div class="container">
        <div class="row">
            <div class="col-md-6 healthcare_banner_head">
                <h2 class="horizontal-line-orange">Solar</h2>
                <h1>Providers</h1>
                <a href="#book-cal"><button class="slider_btn_org">Book Free Consultation <i
                            class="fas fa-arrow-right"></i></button></a>
            </div>
            <div class="col-md-6"></div>
        </div>
    </div>
</section>

<div class="spacing_column"></div>

<div class="container">
    <div class="row">
        <div class="col-md-8">
            <div class="health_inner_head">
                <h1>Solar providers can still access cash relief from the Employee Retention Credit.</h1>
            </div>
            <div class="health_inner_list">
                <h1>How to qualify?</h1>
                <ul>
                    <li>Full shutdowns and Partial shutdowns</li>
                    <li>Manufacturing and sales offices</li>
                    <li>Distribution centers</li>
                    <li>Staffing shortages- recruiting, retention, current staff getting COVID-19 and unable to work</li>
                    <li>PPE measures that resulted in a drop in productivity</li>
                    <li>Restriction on marketing avenues such as tradeshows and conferences due to government mandates</li>
                    <li>Supply chain issues</li>
                    <li>Inability to access equipment</li>
                    <li>Delay or complete inability to obtain key materials</li>
                    <li>Cut down in your hours of operation</li>
                    <li>Shifting hours to increase sanitation of your facility</li>
                </ul>
            </div>
            <div class="spacing_column"></div>
            <div class="health_calender">
                <h1>Have more questions?</h1>
                <h1>Book a Free Consultation</h1>
                <p>Book a no-obligation 15-minute consult and join 500+ other businesses that we are helping qualify for
                    the program</p>
                <div class="col-sm-12" id="book-cal">
                    <iframe src="https://calendly.com/occamsconnect/erc-initial-15-minute-meeting-lp1" width="820px" height="720px" frameborder="0" style=" border-radius: 22px;"></iframe>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="health_side_image text-center">
                <img src="https://www.occamsadvisory.com/wp-content/uploads/2021/12/16.12.2021_20.43.53_REC-1.png"
                    alt="" height="200" width="200">
                <div class="text-center">
                    <a href=""><button class="health_org_btn">ERC 2022 Insights</button></a>
                </div>
            </div>
            <div class="health_inner_btn text-center">
                <h1>More ERC Industries</h1>
                <div class="health_inner">
                    <a href="home_healthcare" class="health_btn_deactive"><img
                            src="https://www.occamsadvisory.com/wp-content/uploads/2022/10/1.png" alt="">Home
                        Healthcare</a>
                </div>
                <div class="health_inner health_btn_space ">
                    <a href="senior_healthcare" class="health_btn_deactive senior_health_align"><img
                            src="https://www.occamsadvisory.com/wp-content/uploads/2022/10/2.png" alt="">Senior
                        Healthcare</a>
                </div>
                <div class="health_inner health_btn_space ">
                    <a href="nonprofit" class="health_btn_deactive nonprofit_health_align"><img
                            src="https://www.occamsadvisory.com/wp-content/uploads/2022/10/3.png" alt="">Nonprofits</a>
                </div>
                <div class="health_inner health_btn_space ">
                    <a href="manufacturing" class="health_btn_deactive manufact_align"><img
                            src="https://www.occamsadvisory.com/wp-content/uploads/2022/10/4.png"
                            alt="">Manufacturing</a>
                </div>
                <div class="health_inner health_btn_space ">
                    <a href="food_services" class="health_btn_deactive food_serv_align"><img
                            src="https://www.occamsadvisory.com/wp-content/uploads/2022/10/5.png" alt="">Food
                        Services</a>
                </div>
                <div class="health_inner health_btn_space ">
                    <a href="construction" class="health_btn_deactive construction_align"><img
                            src="https://www.occamsadvisory.com/wp-content/uploads/2022/10/6.png"
                            alt="">Construction</a>
                </div>
                <div class="health_inner health_btn_space ">
                    <a href="solar_providers" class="health_btn_active solar_align"><img
                            src="https://www.occamsadvisory.com/wp-content/uploads/2022/10/7.png" alt="">Solar
                        Providers</a>
                </div>
                <div class="health_inner health_btn_space ">
                    <a href="hvac_suppliers" class="health_btn_deactive havc_align"><img
                            src="https://www.occamsadvisory.com/wp-content/uploads/2022/10/8.png" alt="">HVAC
                        Suppliers</a>
                </div>
                <div class="health_inner health_btn_space ">
                    <a href="car_dealerships" class="health_btn_deactive car_align"><img
                            src="https://www.occamsadvisory.com/wp-content/uploads/2022/10/9.png" alt="">Car
                        Dealerships</a>
                </div>
                <div class="health_inner health_btn_space ">
                    <a href="gyms" class="health_btn_deactive gym_align"><img
                            src="https://www.occamsadvisory.com/wp-content/uploads/2022/10/10.png" alt="">Gyms</a>
                </div>
                <div class="health_inner health_btn_space ">
                    <a href="" class="health_btn_deactive title_company"><img
                            src="https://www.occamsadvisory.com/wp-content/uploads/2022/10/title-svgrepo-com-1.png"
                            alt="">Title
                        Companies</a>
                </div>

            </div>
        </div>
    </div>
</div>

<div class="spacing"></div>
@stop

@push('bottom_script')

@endpush
