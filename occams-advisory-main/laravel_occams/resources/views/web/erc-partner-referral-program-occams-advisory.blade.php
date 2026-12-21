@extends('layouts.new-layout')

@section('title', "Become an erc referral partner with occams advisory | Occams Advisory")

@section('meta_description', "Tap into Occam's Advisory's business growth incubation services to accelerate your venture's success through expert guidance, strategy, and support.")

@section('meta_keywords', "")

@push('top_css')

@endpush

@section('content')
<section class="erc_nine_banner" id="get_started">
    <div class="container-fluid spacing_orange_banner">
        <div class="row">
            <div class="col-md-6 nine_orange_head">
                <h1>ERC Partner Referral Program</h1>
            </div>
        </div>
    </div>
</section>
<div class="spacing"></div>
<div class="container">
    <div class="row">
        <div class="col-md-1"></div>
        <div class="col-md-8 erc_nine_body">
            <h1>Discover What ERC Partner Referral Program Can Do For You!</h1>
            <h2>Occams Advisory ERC Partner Referral Program compensates our partners for educating and referring their
                clients to Occams Advisory’ Employee Retention Credit (ERC) Services.</h2>
            <div>
                <video controls="" autoplay="">
                    <source
                        src="https://synthesia-ttv-data.s3-eu-west-1.amazonaws.com/video_data/19e7d23b-56df-4813-ad04-ed999f8b2cbc/transfers/target_transfer.mp4"
                        type="video/mp4">
                </video>
            </div>
            <h3>Benefits of the Referral Program</h3>
            <ul class="inner_list_first">
                <li class="check_box"> <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/svg/check.svg" alt=""> Extend your capabilities & access services outside your specialty</li>
                <li><img src="https://www.occamsadvisory.com/wp-content/uploads/2023/svg/check.svg" alt=""> Add additional value to your clients and prospects</li>
                <li><img src="https://www.occamsadvisory.com/wp-content/uploads/2023/svg/check.svg" alt=""> Earn goodwill and credibility by informing your contacts about the ERC program</li>
                <li><img src="https://www.occamsadvisory.com/wp-content/uploads/2023/svg/check.svg" alt=""> Collaborate with an established accounting services company recognized for its integrity and
                    reliability</li>
                <li><img src="https://www.occamsadvisory.com/wp-content/uploads/2023/svg/check.svg" alt=""> Partner with tax credit specialists able to scale and fulfill filings</li>
                <li><img src="https://www.occamsadvisory.com/wp-content/uploads/2023/svg/check.svg" alt=""> Join forces with a team whose services complement rather than compete with your own</li>
                <li><img src="https://www.occamsadvisory.com/wp-content/uploads/2023/svg/check.svg" alt=""> Increase bandwidth</li>
                <li><img src="https://www.occamsadvisory.com/wp-content/uploads/2023/svg/check.svg" alt=""> Make significant passive income just by making warm introductions</li>
                <li><img src="https://www.occamsadvisory.com/wp-content/uploads/2023/svg/check.svg" alt=""> Occams Advisory makes the process easy by providing a complete marketing toolkit</li>
                <li><img src="https://www.occamsadvisory.com/wp-content/uploads/2023/svg/check.svg" alt=""> Lead submission and tracking tools</li>
            </ul>
            <div class="spacing_column"></div>
            <h1>How It Works</h1>
            <ol>
                <li> Referral Partner distributes Occams messages to its database</li>
                <li>Partner’s clients review and decide to act on the information</li>
                <li> Occams works with clients:</li>
                <ul class="inner_list_second">
                    <li>Determine qualifications</li>
                    <li>Determine ERC amount</li>
                    <li>Files Amended Returns for ERC</li>
                </ul>
                <li> Client receives ERC Refund check from IRS</li>
                <li> Referral Fee (if applicable) to Referral Partner</li>
            </ol>
            <div class="nine_inner_btn">
                <!-- <a href="#get_started"><button type="submit" name="submit" class="slider_btn_org">Get Started Now<i class="fas fa-arrow-right"></i></button></a> -->
                <a href="#get_started" class="orange_button"><span class="btn-text-orange">Find Out How<i
                        class="fas fa-arrow-right"></i></a>
            </div>
        </div>
        <div class="col-md-3">

            <div class="erc_right mb-4">
                <div class="erc_nine_right_body">
                    <h1>Contact Us</h1>
                    <h2>Please fill out the form below and one of our representatives will be in touch with you about
                        your <b>Referral Partner application</b> soon.</h2>
                    <form class="erc_nine_form" onsubmit="ercPartnerProgram(this);return false;">
                        @csrf
                        <div class="row">
                            <div class="col-md-12">
                                <input type="text" name="full_name" placeholder="Name">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <input type="text" name="city" placeholder="City">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <input type="email" name="email" placeholder="Email">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <input type="tel" name="phone_number" placeholder="Phone">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-8 col-sm-6 mb-3 mt-2">
                                <input type="submit" name="submit" value="Get Started Now" id="contact-submit">
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="erc_right">
                <div class="artilce_body">
                    <h1>RECENT ARTICLES</h1>
                    <div class="erc_article">
                        <a href="" id="occams_article" class="text-center">For the 7th Time, Occams Advisory Makes the
                            Inc. 5000 in 2023.</a> <br> <br>
                        <a href="" id="by_occams">by Occams Advisory | Aug 23, 2023</a>
                    </div> <br> <br>
                    <div class="erc_article">
                        <a href="" id="occams_article" class="text-center">The Impact of US Debt Default on Small
                            Businesses and Strategies for Mitigation<br>
                            <a href="" id="by_occams">by Occams Advisory | Jun 22, 2023</a>
                    </div> <br> <br>
                    <div class="erc_article">
                        <a href="" id="occams_article" class="text-center">The Impact of the COVID-19 Pandemic on the
                            HVAC Industry in the USA and the Role of Employee Retention Tax Credit in Recovery</a> <br>
                        <br>
                        <a href="" id="by_occams">by Occams Advisory | Jul 14, 2023</a>
                    </div> <br><br>
                    <div class="erc_article">
                        <a href="" id="occams_article" class="text-center">Phishing attack targets accountants as Tax Day approaches</a> <br> <br>
                        <a href="" id="by_occams">by Occams Advisory | Apr 21, 2023</a>
                    </div> <br><br>
                    <div class="erc_article">
                        <a href="" id="occams_article" class="text-center">Don’t believe these 4 tax myths. Here’s what you need to know before you file this year’s return</a> <br> <br>
                        <a href="" id="by_occams">by Occams Advisory | Apr 26, 2023</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="spacing"></div>
@stop

@push('bottom_script')
<script type="text/javascript">
    function ercPartnerProgram(form){
        $.ajax({
            url: "{{url('/erc-partner-program')}}",
            type: "POST",
            data: $(form).serialize(),
            success: function(res) {
                alert('Email sent successfully!')
                location.reload();
            },
            error: function(error) {
                alert('Something went wrong, please try again later')
            }
        })
    }
</script>
@endpush
