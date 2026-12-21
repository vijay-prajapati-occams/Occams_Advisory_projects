@extends('layouts.new-layout')

@section('title', "")

@section('meta_description', "")

@section('meta_keywords', "")

@push('top_css')

  {{-- transparent menu  css --}}

<style>
    .drop-in {
        animation: drop-in 1s ease 200ms backwards;
    }

    .drop-in-2 {
        animation: drop-in 1200ms ease 500ms backwards;
    }

    @keyframes drop-in {
        from {
            opacity: 0;
            transform: translateX(-100px);
        }

        to {
            opacity: 1;
            transform: translate(0px);
        }
    }

@media only screen and (min-width: 601px) and (max-width: 1024px) {
    .video-testi-banner{
        background-position: 66% !important;
    }
    .banner-title-box h1{
        padding-right: 310px !important;

    }
    .video-testi-title h6{
        padding: 10px 100px 0px 100px !important;
    }
}


@media only screen and (min-width: 0px) and (max-width: 600px) {
    .video-testi-title h6{
        padding: 0px !important;
        margin-bottom: 50px;
    }
    .video-testi-banner{
        background-position: 79% !important;
    }
    .banner-title-box h1{
        padding-right: 140px !important;
    }

}



.video-testi-title h6 {
            padding: 0px 172px;
            color: #707070;
            margin-bottom: 70px;
        }

        .video-test-box video {
            border-radius: 30px;
            padding: 8px;
        }

        .video-test-box {
            row-gap: 20px;
        }

        /* Mobile big screen Responsive */
        @media only screen and (max-width:500px) {
            .video-test-box video {
                border-radius: 18px;
            }
        }
</style>
@endpush

@section('content')
<section class="video-testi-banner">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 banner-title-box">
                <h1 class="heading-2">Client Video Testimonials</h1>
            </div>
        </div>
    </div>
</section>

<div class="spacing"></div>

{{-- <x-video-testimonial /> --}}


<div class="container">
    <div class="row">
        <div class="row">
            <div class="col-md-12 video-testi-title">
                <h1 class="heading-3 text-center">
                    <span class="new-color" style="">Voices of Delight Real Stories of Success and
                        Satisfaction</span>
                </h1>
                <h6 class="caption-2 text-center">Discover our satisfied clients' firsthand experiences and glowing
                    endorsements
                    through captivating video
                    testimonials, providing genuine insights into their success stories and why they choose us.</h6>
            </div>
        </div>
    </div>
</div>



<div class="container">
    <div class="row video-test-box">

        {{-- 1  --}}
        <div class="col-lg-6 col-md-12 col-sm-12">
            <video controls="" style="width: 100%;">
                <source type="video/mp4"
                    src="https://occamsadvisory.com/wp-content/uploads/2023/09/Business_owner_Review_V3.mp4">
            </video>
        </div>

        {{-- 2 --}}
        <div class="col-lg-6 col-md-12 col-sm-12">
            <video controls="" style="width: 100%;">
                <source type="video/mp4"
                    src="https://www.occamsadvisory.com/wp-content/uploads/2022/11/ERC_Qualification_Review_Call_-_Academic_Financial_Advisors_LLC-20220811_143304-Meeting_Recording_Video_v1.mov">
            </video>
        </div>

        {{-- 3 --}}
        <div class="col-lg-6 col-md-12 col-sm-12">
            <video controls="" style="width: 100%;">
                <source type="video/mp4"
                    src="https://www.occamsadvisory.com/wp-content/uploads/Testimonials/Video/ERC_Qualification_Review_Call_-_Bill_The_Plumber_Inc-20220805_103158-Meeting_Recording_10-21_to_10-36.mp4">
            </video>
        </div>

        {{-- 4 --}}
        <div class="col-lg-6 col-md-12 col-sm-12">
            <video controls="" style="width: 100%;">
                <source type="video/mp4"
                    src="https://www.occamsadvisory.com/wp-content/uploads/Testimonials/Video/ERC_Qualification_Review_Call_-_Diagnostic_Support_Services_Inc-20220804_220603-Meeting_Recording_17-00_to_17-38.mp4">
            </video>
        </div>

        {{-- 5 --}}
        <div class="col-lg-6 col-md-12 col-sm-12">
            <video controls="" style="width: 100%;">
                <source type="video/mp4"
                    src="https://www.occamsadvisory.com/wp-content/uploads/Testimonials/Video/ERC_Qualification_Review_Call_-_Final_Liquidation_Outlet_Inc-20220809_151916-Meeting_Recording_Video.mp4">
            </video>
        </div>

        {{-- 6 --}}
        <div class="col-lg-6 col-md-12 col-sm-12">
            <video controls="" style="width: 100%;">
                <source type="video/mp4"
                    src="https://www.occamsadvisory.com/wp-content/uploads/Testimonials/Video/ERC_Qualification_Review_Call_-_Neat_NH_Cleaning_Service_I_Inc.-20220803_140104-Meeting_Recording_11-42_to_12-12.mp4">
            </video>
        </div>

        {{-- 7 --}}
        <div class="col-lg-6 col-md-12 col-sm-12">
            <video controls="" style="width: 100%;">
                <source type="video/mp4"
                    src="https://www.occamsadvisory.com/wp-content/uploads/Testimonials/Video/ERC_Qualification_Review_Call_-_Tyler_Gold_PA-20220810_102919-Meeting_Recording_Video.mov">
            </video>
        </div>

        {{-- 8 --}}
        <div class="col-lg-6 col-md-12 col-sm-12">
            <video controls="" style="width: 100%;">
                <source type="video/mp4"
                    src="https://www.occamsadvisory.com/wp-content/uploads/Testimonials/Video/Hong_Ying_Da_Inc_Video.mp4">
            </video>
        </div>

        {{-- 9 --}}
        <div class="col-lg-6 col-md-12 col-sm-12">
            <video controls="" style="width: 100%;">
                <source type="video/mp4"
                    src="https://www.occamsadvisory.com/wp-content/uploads/2022/12/ERC_Qualification_Review_Call-Dave_Sandel_Cranes_Inc-PEO-20221207_123814-Meeting_Recording_Video.mp4">
            </video>
        </div>

        {{-- 10 --}}
        <div class="col-lg-6 col-md-12 col-sm-12">
            <video controls="" style="width: 100%;">
                <source type="video/mp4"
                    src="https://www.occamsadvisory.com/wp-content/uploads/2022/12/ERC_Qualification_Review_Call-Oceanview_Diner_Norfolk-LLC-20221130_110033-Meeting_Recording_Video.mp4">
            </video>
        </div>

        {{-- 11 --}}
        <div class="col-lg-6 col-md-12 col-sm-12">
            <video controls="" style="width: 100%;">
                <source type="video/mp4"
                    src="https://www.occamsadvisory.com/wp-content/uploads/2022/12/ERC_Qualification_Review_Call-Razzles_Nightclub-20221208_110631-Meeting_Recording_Video.mp4">
            </video>
        </div>

        {{-- 12 --}}
        <div class="col-lg-6 col-md-12 col-sm-12">
            <video controls="" style="width: 100%;">
                <source type="video/mp4"
                    src="https://www.occamsadvisory.com/wp-content/uploads/2023/03/FM-Products-Inc.mp4">
            </video>
        </div>

        {{-- 13 --}}
        <div class="col-lg-6 col-md-12 col-sm-12">
            <video controls="" style="width: 100%;">
                <source type="video/mp4"
                    src="https://www.occamsadvisory.com/wp-content/uploads/2023/03/Interstate-Tire-Lube-Inc.mp4">
            </video>
        </div>

        {{-- 14 --}}
        <div class="col-lg-6 col-md-12 col-sm-12">
            <video controls="" style="width: 100%;">
                <source type="video/mp4"
                    src="https://www.occamsadvisory.com/wp-content/uploads/2023/03/Noble-Property-LLC.mp4">
            </video>
        </div>

    </div>
</div>



<div class="spacing"></div>



<div class="container">
	<div class="row">
		<div class="col-md-12 the-occams-way text-center home-globally">
			<h1 data-aos="fade-up" data-aos-duration="1000">

                <span class="heading-3 new-color">Clients Testimonials</span>

			</h1>
		</div>
	</div>
</div>
<div class="spacing"></div>


<div class="container">
    <div class="row">
        <div class="col-md-6" style="text-align: right;padding-right: 50px;"><img
                src="assets/images/handsome-businessman-suit-glasses-cross-arms-chest-look.png"></div>
        <div class="col-md-4" style="    padding-left: 30px;">
            <!-- TrustBox widget - Mini Carousel -->
            {{-- <div class="trustpilot-widget" data-locale="en-US" data-template-id="539ad0ffdec7e10e686debd7"
                data-businessunit-id="6463bb841c5698bd36af7c3f" data-style-height="350px" data-style-width="100%"
                data-theme="light" data-stars="1,2,3,4,5" data-review-languages="en">
                <a href="https://www.trustpilot.com/review/occamsadvisory.com" target="_blank"
                    rel="noopener">Trustpilot</a>
            </div> --}}

            <!-- TrustBox widget - Mini -->
            <div class="trustpilot-widget" data-locale="en-US" data-template-id="53aa8807dec7e10d38f59f32"
                data-businessunit-id="6463bb841c5698bd36af7c3f" data-style-height="150px" data-style-width="100%"
                data-theme="light"> <a href="https://www.trustpilot.com/review/occamsadvisory.com" target="_blank"
                    rel="noopener">Trustpilot</a> </div> <!-- End TrustBox widget -->
            <!-- End TrustBox widget -->

            <div class="trust-pilot-crousal">
                <div>
                    <h1 class="body-text-2">Working with Occams was a fantastic experience. They were excellent
                        communicators and came
                        through on all of their promises. I was a little skeptical of at first, as I am sure most people
                        were, but they delivered!</h1>
                    <h6 class="">Rye Nazarian</h6>
                </div>

                <div>
                    <h1 class="body-text-2">All representatives were very knowledgeable and customer service oriented.
                        I felt they wanted to
                        assist me and insure my needs were met. All my questions and concerns were addressed in a caring
                        and professional manner- Thank you Fidelity and OCCAMS for your support in this effort!!!!!</h1>
                    <h6 class="">Bennie O Brooks</h6>
                </div>

                <div>
                    <h1 class="body-text-2">The company was clear in what they needed from us to get the application
                        submitted, and they
                        handled the rest. They do not get paid until you do.</h1>
                    <h6 class="">Susan Szymborski</h6>
                </div>

                <div>
                    <h1 class="body-text-2">Did exactly what they said they would do and they got us all this money
                        that we didn’t even know
                        about. Very easy and pleasant experience.</h1>
                    <h6 class="">Jeremy Henri</h6>
                </div>

                <div>
                    <h1 class="body-text-2">Great experience
                        All of the people I worked with were very professional and prompt in answering all the questions
                        I had.
                        Great Job!! To all involved</h1>
                    <h6 class="">Bill Wegleitner</h6>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="spacing"></div>

<x-web.deep-blog />

<div class="spacing"></div>
<div class="spacing"></div>

@stop

@push('bottom_script')

<script type="text/javascript">
    $(document).ready(function() {
        $('.trust-pilot-crousal').slick({
            dots: true,
            infinite: true,
            autoplay: true,
            speed: 1000,
            slidesToShow: 1,
            adaptiveHeight: false,
            vertical: false,
            verticalSwiping: true,
            arrows: false
        });

    });
</script>

@endpush
