@extends('layouts.new-layout')

@section('title', "Small Business Association of Michigan ERC Partner Occams Advisory")

@section('meta_description', "Occams Advisory is excited to announce that we have partnered with The Small Business Association of Michigan (SBAM) to be their Employee Retention Credit (ERC) Preferred Partner.")

@section('meta_keywords', "")

@push('top_css')

@endpush

@section('content')
<div class="spacing"></div>


<div class="container">
  <div class="row">
    <div class="col-md-8 col-lg pb-8">
      <form id="msform" class="sbam-step-form" onsubmit="submitSmallBusiness(this);return false;">
        @csrf
        <div class="progress">
          <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" aria-valuemin="0"
            aria-valuemax="100"></div>
        </div>
        <br>
        <div class="row">
          <div class="col-md-6 text-center drop_ind">
            <span class="">Eligibility Information</span>
          </div>
          <div class="col-md-6 text-center drop_ind">
            <span class="">Additional Details</span>
          </div>
        </div>
        <fieldset>
          <div class="form-card">

            <div class="sbam-head">
              <h1>Get up to $26,000 per employee</h1>
              <p>It only takes about 8 minutes to find out if your business
                may be eligible to
                receive the
                Employee Retention Tax Credit.
              </p>
            </div>
            <div class="row">
              <div class="sbam-label col-sm-6 col-md-6">
                <label for=""><b>First Name *</b></label>
                <input class="floating__input form-control" required name="first_name" type="text"
                  placeholder="Enter your first Name" id="sbam-name">
                <label class="floating__label" data-content="Full Name *"></label>
              </div>
              <div class="sbam-label col-sm-6 col-md-6">
                <label for="">Last Name *</label>
                <input class="floating__input form-control" required name="last_name" type="text"
                  placeholder="Enter your last Name" id="sbam-name" id="sbam-name">
                <label class="floating__label" data-content="Full Name *"></label>
              </div>
            </div>
            <div class="row">
              <div class="sbam-label col-sm-6 col-md-6">
                <label for="">Email *</label>
                <input class="floating__input form-control" required name="email_id" type="email"
                  placeholder="Enter your Email">
                <label class="floating__label" data-content="Full Name *"></label>
              </div>
              <div class="sbam-label col-sm-6 col-md-6">
                <label for="">Phone Number *</label>
                <input class="floating__input form-control" required name="phone_number" type="text"
                  pattern="(?:\(\d{3}\)|\d{3})[- ]?\d{3}[- ]?\d{4}" maxlength="14"
                  placeholder="Enter your Phone Number">
                <label class="floating__label" data-content="Full Name *"></label>
              </div>
            </div>
            <div class="row">
              <div class="sbam-label col-sm-12 col-md-12">
                <label for="">Legal Company Name *</label>
                <input class="floating__input form-control" required name="company_name" type="text"
                  placeholder="Enter Legal Company Name" id="sbam-name" id="sbam-name">
                <label class="floating__label" data-content="Full Name *"></label>
              </div>
            </div>
            <div class="row">
              <div class="sbam-label col-sm-12 col-md-12">
                <label for="">Company Website*</label>
                <input class="floating__input form-control" required name="company_website" type="text"
                  placeholder="yourcompanyname.com" aria-invalid="false" id="website-url" id="sbam-name">
                <label class="floating__label" data-content="Full Name *"></label>
              </div>
            </div>
            <div class="sbam-sub-head">
              <p>If you don't have a website, type your company's name plus
                ".com" and
                exclude "www"
              </p>
            </div>
            <div class="row">
              <div class="sbam-label col-sm-6 col-md-6">
                <label for="">Full-time W2 employees in 2021 *</label>
                <input class="floating__input form-control" required name="ft_w2_2021" type="number"
                  placeholder="Enter Number">
                <label class="floating__label" data-content="Full Name *"></label>
              </div>
              <div class="sbam-label col-sm-6 col-md-6">
                <label for="">Part-time W2 employees in 2021 *</label>
                <input class="floating__input form-control" required name="pt_w2_2021" type="number"
                  placeholder="Enter Number">
                <label class="floating__label" data-content="Full Name *"></label>
              </div>
            </div>
            <div class="sbam-sub-head">
              <p>excluding owners</p>
            </div>
            <div class="sbam-sub-head">
              <h6>Every business was impacted. Check any of the following that
                delayed,
                disrupted or negatively changed your business as a
                result of
                Covid, even if it was minor.*
              </h6>
            </div>
            <div class="row">
              <div class="sbam-checkbox col-md-6">
                <input type="checkbox" id="" name="full_shutdowns" value="Full shutdowns"><label class="" for="">Full
                  shutdowns</label>
              </div>
              <div class="sbam-checkbox col-md-6">
                <input type="checkbox" id="" name="partial_shutdowns" value="Partial shutdowns"><label class=""
                  for="">Partial shutdowns</label>
              </div>
            </div>
            <div class="row">
              <div class="sbam-checkbox col-md-6">
                <input type="checkbox" id="" name="interrupted_operations" value="Interrupted operations"><label
                  class="" for="">Interrupted operations</label>
              </div>
              <div class="sbam-checkbox col-md-6">
                <input type="checkbox" id="" name="supply_chain_interruptions" value="Supply chain interruptions"><label
                  class="" for="">Supply
                  chain interruptions</label>
              </div>
            </div>
            <div class="row">
              <div class="sbam-checkbox col-md-6">
                <input type="checkbox" id="" name="inability_to_access_equipment"
                  value="Inability to access equipment"><label class="" for="">Inability to access
                  equipment</label>
              </div>
              <div class="sbam-checkbox col-md-6">
                <input type="checkbox" id="" name="limited_capacity_to_operate"
                  value="Limited capacity to operate"><label class="" for="">Limited capacity to
                  operate</label>
              </div>
            </div>
            <div class="row">
              <div class="sbam-checkbox col-md-6">
                <input type="checkbox" id="" name="inability_to_work_with_your_vendors"
                  value="Inability to work with your vendors"><label class="" for="">Inability to work with your
                  vendors</label>
              </div>
              <div class="sbam-checkbox col-md-6">
                <input type="checkbox" id="" name="reduction_in_services_or_goods_offered_to_your_customers"
                  value="Reduction in services or goods offered to your customers"><label class="" for="">Reduction in
                  services or goods
                  offered to your
                  customers</label>
              </div>
            </div>
            <div class="row">
              <div class="sbam-checkbox col-md-6">
                <input type="checkbox" id="" name="cut_down_in_your_hours_of_operation"
                  value="Cut down in your hours of operation"><label class="" for="">Cut down in your hours of
                  operation</label>
              </div>
              <div class="sbam-checkbox col-md-6">
                <input type="checkbox" id="" name="shifting_hours_to_increase_sanitation_of_your_facility"
                  value="Shifting hours to increase sanitation of your facility"><label class="" for="">Shifting hours
                  to increase
                  sanitation of your
                  facility
                </label>
              </div>
            </div>
            <div class="row">
              <div class="sbam-checkbox col-md-6">
                <input type="checkbox" id="" name="challenges_finding_and_retaining_employees"
                  value="Challenges finding and retaining employees"><label class="" for="">Challenges finding and
                  retaining
                  employees</label>
              </div>
              <div class="sbam-checkbox col-md-6">
                <input type="checkbox" id="" name="others" value="Others"><label class="" for="">Others</label>
              </div>
            </div>
            <div class="row">
              <div class="sbam-checkbox col-md-10">
                <input type="checkbox" required value="terms">
                <label>By clicking submit, I agree to the <a href="terms-&-conditions.php" target="_blank">Terms*</a>
                  and <a href="privacy-policy.php">Privacy
                    Policy</a>*</label>
              </div>
            </div>
          </div>
          <!-- <div class="sbam-btn">
      <a href="" class="next action-button" id="sbam-next">Next</a>
      </div> -->
          <input type="button" name="next" id="btn_next" class="next sbam-next action-button" style=" width: 20%;"
            value="Next" />
        </fieldset>
        <fieldset class="fieldset-2">

          <div class="form-card form-card_2">
            <div class="sbam-head">
              <h1>A couple more details</h1>
              <p>See if you qualify to work with us. No upfront costs.</p>
            </div>
            <div class="row">
              <div class="sbam-label col-sm-6 col-md-6">
                <label for="">*Full-time W2 employees in 2019*</label>
                <input class="floating__input form-control" required name="ft_w2_2019" type="number"
                  placeholder="Enter Number">
                <label class="floating__label"></label>
              </div>
              <div class="sbam-label col-sm-6 col-md-6">
                <label for="">*Part-time W2 employees in 2019*</label>
                <input class="floating__input form-control" required name="pt_w2_2019" type="number"
                  placeholder="Enter Number*">
                <label class="floating__label"></label>
              </div>
            </div>
            <div class="sbam-sub-head">
              <p>excluding owners</p>
            </div>
            <div class="row">
              <div class="sbam-label col-sm-6 col-md-6">
                <label for="">Full-time W2 employees in 2020*</label>
                <input class="floating__input form-control" required name="ft_w2_2020" type="number"
                  placeholder="Enter Number">
                <label class="floating__label"></label>
              </div>
              <div class="sbam-label col-sm-6 col-md-6">
                <label for="">*Part-time W2 employees in 2020*</label>
                <input class="floating__input form-control" required name="pt_w2_2020" type="number"
                  placeholder="Enter Number*">
                <label class="floating__label"></label>
              </div>
            </div>
            <div class="sbam-sub-head">
              <p><b>Check any and all of the quarters that your business was
                  impacted by
                  COVID.*</b>
              </p>
            </div>
            <div class="row">
              <div class="sbam-checkbox col-md-6">
                <input type="checkbox" id="" name="year_2020_Q1" value="2020 Q1"><label class="" for="">2020
                  Q1</label>
              </div>
              <div class="sbam-checkbox col-md-6">
                <input type="checkbox" id="" name="year_2020_Q2" value="2020 Q2"><label class="" for="">2020 Q2
                </label>
              </div>
            </div>
            <div class="row">
              <div class="sbam-checkbox col-md-6">
                <input type="checkbox" id="" name="year_2020_Q3" value="2020 Q3"><label class="" for="">2020
                  Q3</label>
              </div>
              <div class="sbam-checkbox col-md-6">
                <input type="checkbox" id="" name="year_2020_Q4" value="2020 Q4"><label class="" for="">2020
                  Q4</label>
              </div>
            </div>
            <div class="row">
              <div class="sbam-checkbox col-md-6">
                <input type="checkbox" id="" name="year_2021_Q1" value="2021 Q1"><label class="" for="">2021
                  Q1</label>
              </div>
              <div class="sbam-checkbox col-md-6">
                <input type="checkbox" id="" name="year_2021_Q2" value="2021 Q2"><label class="" for="">2021
                  Q2</label>
              </div>
            </div>
            <div class="row">
              <div class="sbam-checkbox col-md-12">
                <input type="checkbox" id="" name="year_2021_Q3" value="2021 Q3"><label class="" for=""> 2021
                  Q3</label>
              </div>
            </div>
            <div class="sbam-sub-head">
              <p><b>Describe how COVID has negatively impacted the business or
                  changed how it
                  operates since 2019. Be as descriptive as
                  possible.**</b>
              </p>
            </div>
            <div class="row">
              <div class="col-md-12">
                <div class="">
                  <textarea class="form-control" name="covid_negative_impact" id="exampleFormControlTextarea1" rows="3"
                    placeholder="How can we help?"></textarea>
                </div>
                <div class="sbam-sub-head mt-3 mb-5">
                  <h3>Enter how COVID impacted your business</h3>
                </div>
              </div>
            </div>
          </div>
          <input type="button" name="previous" id="previous-page" class="previous action-button-previous"
            value="Previous" style="width: 20%;" />
          <input type="submit" name="submit" class="next action-button" id="contact-submit" value="Submit"
            style="width: 20%;" />
        </fieldset>
      </form>
    </div>
    <div class="col-md-3">
      <div class="sbam_right_box">
        <h2>Getting Started</h2>
        <ul>
          <li><i class="fa-solid fa-circle-check" style="color: #f36b21;"></i>See if you qualify to work with us. No
            upfront costs</li>
          <li><i class="fa-solid fa-circle-check" style="color: #f36b21;"></i>Our independent tax professionals
            calculate your eligibility.</li>
          <li><i class="fa-solid fa-circle-check" style="color: #f36b21;"></i>If your business is eligible, claim your
            refund!</li>
        </ul>
      </div>

      <div class="sbam_video_txt">
        <h2>Client Video Testimonials</h2>
      </div>

      <div>
        <div class="col-sm-8 mx-auto">
          <div class="videos-slider-2">
            <div class="bs-overlay">
              <video controls="" style="width: 100%;">
                <source type="video/mp4"
                  src="https://www.occamsadvisory.com/wp-content/uploads/2023/04/ERC-Client-Reviews.mp4">
              </video>
            </div>

            <div class="bs-overlay">
              <video controls="" style="width: 100%;">
                <source type="video/mp4"
                  src="https://www.occamsadvisory.com/wp-content/uploads/2022/11/ERC_Qualification_Review_Call_-_Academic_Financial_Advisors_LLC-20220811_143304-Meeting_Recording_Video_v1.mov">
              </video>
            </div>

            <div class="bs-overlay">
              <video controls="" style="width: 100%;">
                <source type="video/mp4"
                  src="https://www.occamsadvisory.com/wp-content/uploads/Testimonials/Video/ERC_Qualification_Review_Call_-_Bill_The_Plumber_Inc-20220805_103158-Meeting_Recording_10-21_to_10-36.mp4">
              </video>
            </div>

            <div class="bs-overlay">
              <video controls="" style="width: 100%;">
                <source type="video/mp4"
                  src="https://www.occamsadvisory.com/wp-content/uploads/Testimonials/Video/ERC_Qualification_Review_Call_-_Diagnostic_Support_Services_Inc-20220804_220603-Meeting_Recording_17-00_to_17-38.mp4">
              </video>
            </div>


            <div class="bs-overlay">
              <video controls="" style="width: 100%;">
                <source type="video/mp4"
                  src="https://www.occamsadvisory.com/wp-content/uploads/Testimonials/Video/ERC_Qualification_Review_Call_-_Final_Liquidation_Outlet_Inc-20220809_151916-Meeting_Recording_Video.mp4">
              </video>
            </div>


            <div class="bs-overlay">
              <video controls="" style="width: 100%;">
                <source type="video/mp4"
                  src="https://www.occamsadvisory.com/wp-content/uploads/Testimonials/Video/ERC_Qualification_Review_Call_-_Neat_NH_Cleaning_Service_I_Inc.-20220803_140104-Meeting_Recording_11-42_to_12-12.mp4">
              </video>
            </div>


            <div class="bs-overlay">
              <video controls="" style="width: 100%;">
                <source type="video/mp4"
                  src="https://www.occamsadvisory.com/wp-content/uploads/Testimonials/Video/ERC_Qualification_Review_Call_-_Yorba_Linda_Auto_Service-20220805_140937-Meeting_Recording_Video.mp4">
              </video>
            </div>


            <div class="bs-overlay">
              <video controls="" style="width: 100%;">
                <source type="video/mp4"
                  src="https://www.occamsadvisory.com/wp-content/uploads/Testimonials/Video/ERC_Qualification_Review_Call_-_Tyler_Gold_PA-20220810_102919-Meeting_Recording_Video.mov">
              </video>
            </div>


            <div class="bs-overlay">
              <video controls="" style="width: 100%;">
                <source type="video/mp4"
                  src="https://www.occamsadvisory.com/wp-content/uploads/Testimonials/Video/Hong_Ying_Da_Inc_Video.mp4">
              </video>
            </div>


            <div class="bs-overlay">
              <video controls="" style="width: 100%;">
                <source type="video/mp4"
                  src="https://www.occamsadvisory.com/wp-content/uploads/2022/12/ERC_Qualification_Review_Call-Dave_Sandel_Cranes_Inc-PEO-20221207_123814-Meeting_Recording_Video.mp4">
              </video>
            </div>


            <div class="bs-overlay">
              <video controls="" style="width: 100%;">
                <source type="video/mp4"
                  src="https://www.occamsadvisory.com/wp-content/uploads/2022/12/ERC_Qualification_Review_Call-Oceanview_Diner_Norfolk-LLC-20221130_110033-Meeting_Recording_Video.mp4">
              </video>
            </div>


            <div class="bs-overlay">
              <video controls="" style="width: 100%;">
                <source type="video/mp4"
                  src="https://www.occamsadvisory.com/wp-content/uploads/2022/12/ERC_Qualification_Review_Call-Razzles_Nightclub-20221208_110631-Meeting_Recording_Video.mp4">
              </video>
            </div>



            <div class="bs-overlay">
              <video controls="" style="width: 100%;">
                <source type="video/mp4"
                  src="https://www.occamsadvisory.com/wp-content/uploads/2023/03/FM-Products-Inc.mp4">
              </video>
            </div>



            <div class="bs-overlay">
              <video controls="" style="width: 100%;">
                <source type="video/mp4"
                  src="https://www.occamsadvisory.com/wp-content/uploads/2023/03/Interstate-Tire-Lube-Inc.mp4">
              </video>
            </div>

            <div class="bs-overlay">
              <video controls="" style="width: 100%;">
                <source type="video/mp4"
                  src="https://www.occamsadvisory.com/wp-content/uploads/2023/03/Noble-Property-LLC.mp4">
              </video>
            </div>
          </div>
        </div>
      </div>
      <!-- <div class="sbam_video_txt">
        <h2>Client Video Testimonials</h2>				
      </div>
              <div class="video_slider">
                <div class="slide_sbam">
                    <iframe id="v1" class="item__video__iframe"
                src="https://www.occamsadvisory.com/wp-content/uploads/2023/04/ERC-Client-Reviews.mp4"
                frameborder="0" allow="encrypted-media" autoplay="false" allowfullscreen></iframe>
                </div>
                <div class="slide_sbam">
                    <iframe id="v1" class="item__video__iframe"
                src="https://www.occamsadvisory.com/wp-content/uploads/2023/04/ERC-Client-Reviews.mp4"
                frameborder="0" allow="encrypted-media" autoplay="false" allowfullscreen></iframe>
                </div>
                <div class="slide_sbam">
                    <iframe id="v1" class="item__video__iframe"
                src="https://www.occamsadvisory.com/wp-content/uploads/2023/04/ERC-Client-Reviews.mp4"
                frameborder="0" allow="encrypted-media" autoplay="false" allowfullscreen></iframe>
                </div>
                <div class="slide_sbam">
                    <iframe id="v1" class="item__video__iframe"
                src="https://www.occamsadvisory.com/wp-content/uploads/2023/04/ERC-Client-Reviews.mp4"
                frameborder="0" allow="encrypted-media" autoplay="false" allowfullscreen></iframe>
                </div>
                <div class="slide_sbam">
                    <iframe id="v1" class="item__video__iframe"
                src="https://www.occamsadvisory.com/wp-content/uploads/2023/04/ERC-Client-Reviews.mp4"
                frameborder="0" allow="encrypted-media" autoplay="false" allowfullscreen></iframe>
                </div>
                <div class="slide_sbam">
                    <iframe id="v1" class="item__video__iframe"
                src="https://www.occamsadvisory.com/wp-content/uploads/2023/04/ERC-Client-Reviews.mp4"
                frameborder="0" allow="encrypted-media" autoplay="false" allowfullscreen></iframe>
                </div>
                <div class="slide_sbam">
                    <iframe id="v1" class="item__video__iframe"
                src="https://www.occamsadvisory.com/wp-content/uploads/2023/04/ERC-Client-Reviews.mp4"
                frameborder="0" allow="encrypted-media" autoplay="false" allowfullscreen></iframe>
                </div>
                <div class="slide_sbam">
                    <iframe id="v1" class="item__video__iframe"
                src="https://www.occamsadvisory.com/wp-content/uploads/2023/04/ERC-Client-Reviews.mp4"
                frameborder="0" allow="encrypted-media" autoplay="false" allowfullscreen></iframe>
                </div>
            </div>   -->
      <div class="sbam_video_txt">
        <h2>Client Success Stories</h2>
      </div>


      <div class="success_slider">
        <div class="stories_slider">
          <div class="slide_sbam">
            <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/clients/client_6.png" alt=""
              class="img-fluid" />
            <h1>65 employees | $1.36MM</h1>
          </div>
          <div class="slide_sbam">
            <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/clients/client_7.png" alt=""
              class="img-fluid" />
            <h1>99 employees | $324,920</h1>
          </div>
          <div class="slide_sbam">
            <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/clients/client_8.png" alt=""
              class="img-fluid" />
            <h1>365 employees | $1.22MM</h1>
          </div>
          <div class="slide_sbam">
            <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/clients/client_9.png" alt=""
              class="img-fluid" />
            <h1>53 employees | $737,493</h1>
          </div>
          <div class="slide_sbam">
            <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/clients/client_1.png" alt=""
              class="img-fluid" />
            <h1>388 employees | 2.57MM</h1>
          </div>
          <div class="slide_sbam">
            <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/clients/client_2.png" alt=""
              class="img-fluid" />
            <h1>299 employees | $1.6MM</h1>
          </div>
          <div class="slide_sbam">
            <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/clients/client_3.png" alt=""
              class="img-fluid" />
            <h1>60 employees | $651,900</h1>
          </div>
          <div class="slide_sbam">
            <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/clients/client_4.png" alt=""
              class="img-fluid" />
            <h1>210 employees | 1.15MM</h1>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>


<div class="container award_txt text-center">
  <div class="row">
    <h2>Awards & Recognitions</h2>
  </div>
</div>

<x-web.sticker />

<div class="spacing"></div>
@stop

@push('bottom_script')

<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.5.8/slick-theme.min.css">
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.5.8/slick.css">
<script src="{{asset('assets/js/slick.js')}}"></script>
<script src="{{asset('js/next-prev.js')}}"></script>

<style type="text/css">
  .progress-bar {
    transition: none !important;
    background-image: none !important;
    background-color: #ff6a00 !important;
  }

  /*.drop_ind:before{
font-family: FontAwesome;
    display: inline-block;
    padding-right: 6px;
    vertical-align: middle;
    content: "\f0d7";
    position: relative;
    top: -137%;
    left: 20%;
    color: #ff6a00;
}*/
</style>
<script>
  

  window.onload = function () {
    $('.stories_slider').slick({
      autoplay: true,
      autoplaySpeed: 1500,
      // arrows: true,
      // prevArrow: '<button type="button" class="slick-prev"></button>',
      // nextArrow: '<button type="button" class="slick-next"></button>',
      // centerMode: true,
      slidesToShow: 1,
      slidesToScroll: 1
    });
  };
  $('.sticker_slick').slick({
    infinite: true,
    slidesToShow: 1,
    slidesToScroll: 1,
    autoplay: true,
    autoplaySpeed: 1500,

    arrows: false, // Adds arrows to sides of slider
    dots: true // Adds the dots on the bottom
  });

  $('.video_slider').slick({
    autoplay: true,
    autoplaySpeed: 1500,
    slidesToShow: 1,
    slidesToScroll: 1,
    arrows: true

  });
</script>

<script type="text/javascript">
  function submitSmallBusiness(form) {
    $.ajax({
        url: '{{url('small-business')}}',
        type: 'post',
        data: $(form).serialize(),
        success: function(data) {
            alert('Email sent successfully!');
        },
        error: function() {
            alert('Something went wrong, please try again later.')
        }
    });
}
</script>
@endpush
