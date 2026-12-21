@extends('layouts.new-layout')

@section('title', "Newly extended employee retention credit | Occams Advisory")

@section('meta_description', "Tap into Occam's Advisory's business growth incubation services to accelerate your venture's success through expert guidance, strategy, and support.")

@section('meta_keywords', "")

@push('top_css')

@endpush

@section('content')
<section class="erc_eight_banner">
    <div class="container erc_bottom_space">
        <div class="row">
            <div class="col-md-12 erc_right_head">
                <h1>Employee Retention Credits</h1>
                <h2>Get up to $26,000 per employee from the IRS.</h2>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 erc_head_inner">
                <h2>If your Business:</h2>
                <ul>
                    <li class="list_arrow">Was closed due to a government mandate during Covid-19</li>
                    <li>Had a decrease in revenue*</li>
                    <li>Had W2 Employees</li>
                </ul>
            </div>
            <div class="col-md-5 erc_head_second_inner">
                <h1>Did you pay any of your employees W2 wages in 2020 or 2021?</h1>
                <div class="erc_eight_btn text-center">
                    <!-- <a href="#find_how"><button class="slider_btn_org">Yes<i class="fas fa-arrow-right"></i></button></a> -->
                    <a href="#find_how" class="orange_button"><span class="btn-text-orange">Yes<i
                        class="fas fa-arrow-right"></i></a>
                    <!-- <a href="#"><button class="slider_btn_org">No<i class="fas fa-arrow-right"></i></button></a> -->
                    <a href="#find_how" class="orange_button"><span class="btn-text-orange">No<i
                        class="fas fa-arrow-right"></i></a>
                </div>
                <p>(The ERC credit is calculated as a percentage of W2 wages paid – 1099 wages do NOT qualify.)</p>
            </div>
        </div>
    </div>
</section>
<div class="spacing"></div>
<div class="container">
    <div class="row">
        <div class="col-md-10 mx-auto erc_eight_list">
            <h1 class="list_arrow_s">What exactly is the Employee <br> Retention Credit?</h1>
            <p>Businesses impacted by COVID-19 can claim for and receive cash up to $5,000 for each employee on payroll
                in 2020 and up to $7,000 per quarter (excluding Q4) for each employee in 2021</p>
            <ul>
                <li class="list_arrow_s">ERCs have changed significantly since the 2020 Cares Act to allow more
                    businesses to qualify for
                    more credits</li>
                <li>Businesses that have taken PPP loans can still be qualified for ERCs!</li>
                <li>Quarters eligible for ERCs have extended through 2021, unlocking up to an additional $21,000 of ERCs
                    per employee</li>
                <li>Unlike PPP, this is not a loan! Cash received from ERCs are a no-strings-attached cash refund on
                    overpayment of payroll taxes you paid in 2020 and 2021, directly from the IRS</li>
                <li>Our experts navigate the ERC tax code and handle all the hard work to maximize the credits that your
                    business can receive, to let you focus on getting back to doing what you do best, which is growing
                    your business</li>
            </ul>
        </div>
    </div>
</div>
<div class="spacing"></div>

<section class="erc_eight_middle_banner">
    <div class="container">
        <div class="row">
            <div class="col-md-8 mx-auto erc_eight_middle">
                <h1>Why Work With Us?</h1>
                <h2>Our experts are highly qualified, method maximizes ERCs, etc.</h2>
                <h2>We offer fast turnaround, simple process, good communication.</h2>
            </div>
        </div>
    </div>
</section>
<section class="erc_eight_black">
    <div class="container">
        <div class="row">
            <div class="col-md-10 mx-auto erc_eight_black_content">
                <h1>Getting started takes 60 seconds…</h1>
                <h2>Just fill out this form and someone from our team will get in touch.</h2>
            </div>
        </div>
    </div>
</section>
<div class="spacing"></div>

<div class="container">
    <div class="row">
        <div class="erc-right-card">
            <div class="col-md-3 col-sm-12  erc_eight_card">
                <div class="">
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/01/001.jpg" alt=""
                        class="img-fluid">
                </div>
                <div class="erc_eight_card_body">
                    <h1>ERC Risk Profile</h1>
                    <h2>| Employee Retention Credit</h2>
                    <p>The arrival of the pandemic was so unexpected and jarring that many were caught off guard when
                        restrictive government orders were issued. Many small to medium sized businesses were forced…
                    </p>
                </div>
            </div>
            <div class="col-md-3  col-sm-12 erc_eight_card">
                <div class="">
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/01/002.jpg" alt=""
                        class="img-fluid">
                </div>
                <div class="erc_eight_card_body">
                    <h1>Take Advantage of the Extended Employee Retention Credit</h1>
                    <h2>| Employee Retention Credit</h2>
                    <p>In IR-2021-21, issued on January 26, 2021, the Internal Revenue Service encourages employers to
                        take advantage of the newly-extended Employee Retention Credit (ERC), which makes it easier for
                        businesses that…</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-12  erc_eight_card">
                <div class="">
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/01/003.jpg" alt=""
                        class="img-fluid">
                </div>
                <div class="erc_eight_card_body">
                    <h1>About The CARES Act Employee Retention Tax Credit</h1>
                    <h2>| Employee Retention Credit</h2>
                    <p>The recently enacted Coronavirus Aid, Relief, and Economic Security (CARES) Act provides a
                        refundable payroll tax credit for 50% of wages paid by eligible employers to certain employees
                        during the…</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="spacing"></div>

<div class="container" id="find_how">
    <div class="row">
        <div class="col-md-10 mx-auto text-center erc_right_form_head">
            <h1>Find out how much your business qualifies for:</h1>
        </div>
    </div>
</div>
<div class="spacing_column"></div>
<div class="container">
    <div class="row">
        <div class="col-md-7 mx-auto">
            <form class="erc_eight_form" onsubmit="newlyExtendedErc(this);return false;">
                @csrf
                <div class="row">
                    <div class="col-md-6 col-sm-12">
                        <label for="">Do you currently own or manage a business? *</label>
                        <select name="current_own_business" id="">
                            <option value="">Please Select</option>
                            <option>Yes</option>
                            <option>No</option>
                        </select>
                    </div>
                    <div class="col-md-6 col-sm-12">
                        <label for="">How Many W-2 Employees do you have?</label>
                        <select name="employee_on_w2" id="">
                            <option value="">Please Select</option>
                            <option>1-4</option>
                            <option>5-9</option>
                            <option>10-19</option>
                            <option>20-49</option>
                            <option>50-99</option>
                            <option>100-249</option>
                            <option>250-499</option>
                            <option>500+</option>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="form-group col-md-6">
                        <label for="eight_company_name">Company Name</label>
                        <input type="text" class="form-control" name="company_name" id="eight_company_name" placeholder="">
                    </div>
                    <div class="col-md-6">
                        <label for="eight_full_name">Full Name *</label>
                        <input type="text" class="form-control" name="full_name" id="eight_full_name" placeholder="">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 col-sm-12">
                        <label for="">State</label>
                        <select id="" class="" name="state">
                            <option value="Alabama">Alabama</option>
                            <option value="Alaska">Alaska</option>
                            <option value="Arizona">Arizona</option>
                            <option value="Arkansas">Arkansas</option>
                            <option value="California">California</option>
                            <option value="Colorado">Colorado</option>
                            <option value="Connecticut">Connecticut</option>
                            <option value="Delaware">Delaware</option>
                            <option value="Florida">Florida</option>
                            <option value="Georgia">Georgia</option>
                            <option value="Hawaii">Hawaii</option>
                            <option value="Idaho">Idaho</option>
                            <option value="Illinois">Illinois</option>
                            <option value="Indiana">Indiana</option>
                            <option value="Iowa">Iowa</option>
                            <option value="Kansas">Kansas</option>
                            <option value="Kentucky">Kentucky</option>
                            <option value="Louisiana">Louisiana</option>
                            <option value="Maine">Maine</option>
                            <option value="Maryland">Maryland</option>
                            <option value="Massachusetts">Massachusetts</option>
                            <option value="Michigan">Michigan</option>
                            <option value="Minnesota">Minnesota</option>
                            <option value="Mississippi">Mississippi</option>
                            <option value="Missouri">Missouri</option>
                            <option value="Montana">Montana</option>
                            <option value="Nebraska">Nebraska</option>
                            <option value="Nevada">Nevada</option>
                            <option value="New Hampshire">New Hampshire</option>
                            <option value="New Jersey">New Jersey</option>
                            <option value="New Mexico">New Mexico</option>
                            <option value="New York">New York</option>
                            <option value="North Carolina">North Carolina</option>
                            <option value="North Dakota">North Dakota</option>
                            <option value="Ohio">Ohio</option>
                            <option value="Oklahoma">Oklahoma</option>
                            <option value="Oregon">Oregon</option>
                            <option value="Pennsylvania">Pennsylvania</option>
                            <option value="Rhode Island">Rhode Island</option>
                            <option value="South Carolina">South Carolina</option>
                            <option value="South Dakota">South Dakota</option>
                            <option value="Tennessee">Tennessee</option>
                            <option value="Texas">Texas</option>
                            <option value="Utah">Utah</option>
                            <option value="Vermont">Vermont</option>
                            <option value="Virginia">Virginia</option>
                            <option value="Washington">Washington</option>
                            <option value="West Virginia">West Virginia</option>
                            <option value="Wisconsin">Wisconsin</option>
                            <option value="Wyoming">Wyoming</option>
                            <option value="District of Columbia">District of Columbia</option>
                            <option value="American Samoa">American Samoa</option>
                            <option value="Guam">Guam</option>
                            <option value="Northern Mariana Islands">Northern Mariana Islands</option>
                            <option value="Puerto Rico">Puerto Rico</option>
                            <option value="United States Minor Outlying Islands">United States Minor Outlying Islands
                            </option>
                            <option value="Virgin Islands">Virgin Islands</option>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="form-group col-md-6">
                        <label for="eight_phone">Phone</label>
                        <input type="Phone" class="form-control" name="phone_number" id="eight_phone" placeholder="">
                    </div>
                    <div class="col-md-6">
                        <label for="eight_email">Email</label>
                        <input type="email" class="form-control" name="email" id="eight_email" placeholder="">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 col-sm-12">
                        <label for="">Have you taken any PPP loans?</label>
                        <select name="ppp_loan" id="">
                            <option value="">Please Select</option>
                            <option>No, I haven't taken any</option>
                            <option>Yes,just one</option>
                            <option>Yes,two</option>
                        </select>
                    </div>
                    <div class="col-md-6 col-sm-12">
                        <label for="">Was your business affected by any govt restrictions?</label>
                        <select name="gov_restic" id="">
                            <option value="">Please Select</option>
                            <option>Yes</option>
                            <option>No</option>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 col-sm-12 erc_eight_submit_btn">
                        <input type="submit" value="Submit" name="submit" id="contact-submit">
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="spacing"></div>
<section class="erc_eight_black_board">
    <div class="container">
        <div class="row">
            <div class="col-md-10 eight_black_board mx-auto">
                <h1>Over 70% of eligible businesses are not even aware of this government program.</h1>
                <h2>Luckily, that is why we are here. Get started with us today so that you can get back to doing what you love.</h2>
                <div class="text-center mt-5 mb-5">
                <!-- <a href="#find_how"><button class="slider_btn_org" fdprocessedid="80rdor">Get Started <i class="fas fa-arrow-right"></i></button></a> -->
                <a href="#find_how" class="orange_button"><span class="btn-text-orange">Get Started<i
                        class="fas fa-arrow-right"></i></a>
                </div>
                <h2>We are trusted by hundreds of clients who realize that our specialized knowledge is critical to optimizing the credit they receive.</h2>
                <h2>On average, we find 40% more than our client’s CPA or payroll provider had previously found them..</h2>
            </div>
        </div>
    </div>
</section>
<div class="spacing"></div>
@stop

@push('bottom_script')
<script type="text/javascript">
function newlyExtendedErc(form)
{
    $.ajax({
        url: '{{url('newly-extended-erc')}}',
        type: 'post',
        data: $(form).serialize(),
        success: function (data) {
            alert('Email sent successfully!');
        },
        error: function() {
            alert('Something went wrong, please try again later.')
        }
    });
}
    
</script>
@endpush
