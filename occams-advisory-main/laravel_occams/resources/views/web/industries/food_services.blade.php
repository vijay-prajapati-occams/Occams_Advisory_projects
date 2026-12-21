@extends('layouts.new-layout')

@section('title', "Food Services | Occams Advisory")

@section('meta_description', "Tap into Occam's Advisory's business growth incubation services to accelerate your venture's success through expert guidance, strategy, and support.")

@section('meta_keywords', "")

@push('top_css')

@endpush

@section('content')
<section class="food_banner">
    <div class="container">
        <div class="row">
            <div class="col-md-6 healthcare_banner_head">
                <h2 class="horizontal-line-orange">Food</h2>
                <h1>Services</h1>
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
                <h1>Food services can still access cash relief from the Employee Retention Credit.</h1>
            </div>
            <div class="health_inner_list">
                <h1>How to qualify?</h1>
                <ul>
                    <li>Full shutdowns and Partial shutdowns</li>
                    <li>Not allowed to dine inside the restaurant</li>
                    <li>ISupply chain interruptions</li>
                    <li>Inability to access equipment</li>
                    <li>Limited capacity to operate</li>
                    <li>Inability to work with your vendors</li>
                    <li>Reduction in services or goods offered to your customers</li>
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
                <div id="book-cal">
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
                    <a href="food_services" class="health_btn_active food_serv_align"><img
                            src="https://www.occamsadvisory.com/wp-content/uploads/2022/10/5.png" alt="">Food
                        Services</a>
                </div>
                <div class="health_inner health_btn_space ">
                    <a href="construction" class="health_btn_deactive construction_align"><img
                            src="https://www.occamsadvisory.com/wp-content/uploads/2022/10/6.png"
                            alt="">Construction</a>
                </div>
                <div class="health_inner health_btn_space ">
                    <a href="solar_providers" class="health_btn_deactive solar_align"><img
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
