@extends('layouts.new-layout')

@section('title', 'Schedule A Free Consultation | Occams Advisory')

@section('meta_description', '')

@section('meta_keywords', '')

@push('top_css')
<style>
        .contact-us-banner {
            background-image: url("./assets/images/contact-page/contact-us.webp");
            background-size: cover;
            background-position: top;
            background-repeat: no-repeat;
        }

        .location_box {
            border: 1px solid #C9C9C9;
            border-radius: 1.25rem;
            padding: 70px 50px;
            height: 100%;
            transition: all 0.5s ease !important;
        }

        .location_box:hover {
            box-shadow: 0px 10px 15px 0px rgb(0 0 0 / 13%);
            border: 1px solid #fff;
        }

        .contact-location-title {
            padding-bottom: 30px;
        }

        .form_intro {
            padding-bottom: 20px;
        }
    </style>
@endpush

@section('content')
    {{-- Hero section   --}}

    <section class="contact-us-banner">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-12">
                    <div class="banner-title-box">
                        <h1 class="heading-2">Schedule a <br> Free Consultation</h1>
                    </div>
                </div>
            </div>
        </div>
    </section>


{{-- contact form section   --}}
    <section class="section" id="send-us-a-message">
        <div class="container contact-form-main">
            <div class="row">
                <div class="col-lg-12">
                    <div class="contact_form">
                        <div class="form_intro text-center">
                            <h1 class="heading-3" data-aos="zoom-in-up" data-aos-duration="1000" style="overflow:hidden;">
                                <span class="new-color">Send Us A Message</span>
                            </h1>
                            <p data-aos="zoom-in-up" data-aos-duration="1200" data-aos-delay="150"
                                style="overflow:hidden; color:#707070;" class="caption-2 para_cal">Fill out your details and
                                we will get back to you.</p>
                        </div>
                        <x-forms.contact-form />
                    </div>
                </div>
            </div>
        </div>
    </section>

     {{-- location Presence section  --}}

    <section class="section" id="location-global-presence">

        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="text-center contact-location-title">
                        <h1 class="heading-3" data-aos="zoom-in-up" data-aos-duration="1000">
                            <span class="new-color">Location Global Presence</span>
                        </h1>
                    </div>
                </div>
            </div>
        </div>


        <div class="container">
            <div class="row gy-4">
                {{-- USA   --}}
                <div class="col-lg-4 col-sm-12 col-md-6">
                    <div class="location_box" data-aos="zoom-in-up" data-aos-duration="1000">
                        <h1 class="heading-4">USA</h1>
                        <h2 class="heading-3">
                            <span class="new-color">
                                Florida
                            </span>
                        </h2>
                        <p>2170 Main St, Ste. 203, <br> Sarasota, FL 34237</p>

                        <div>
                            <a href="https://share.google/EW6dnL0tJtJKBVmO9" target="_blank" class="orange_button">
                                <span class="btn-text-orange cta-font">
                                    See Location <i class="fas fa-arrow-right"></i>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
                {{-- india --}}
                <div class="col-lg-4 col-sm-12 col-md-6">
                    <div class="location_box" data-aos="zoom-in-up" data-aos-duration="1200" data-aos-delay="150">
                        <h1 class="heading-4">INDIA</h1>
                        <h2 class="heading-3">
                            <span class="new-color">
                                Mumbai
                            </span>
                        </h2>
                        <p>2A 4040, Oberoi Garden Estates, Chandivali Farm Road, Andheri East, Mumbai 400072</p>

                        <div>
                            <a href="https://share.google/fuA76H7N7g5foHwz3" target="_blank" class="orange_button">
                                <span class="btn-text-orange cta-font">See Location<i
                                        class="fas fa-arrow-right"></i></span>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-sm-12 col-md-6">
                    <div class="location_box" data-aos="zoom-in-up" data-aos-duration="1500" data-aos-delay="200">
                        <h1 class="heading-4">INDIA</h1>
                        <h2 class="heading-3">
                            <span class="new-color">
                                Delhi
                            </span>
                        </h2>
                        <p>A-41, Mathura Rd, Block B, Mohan Cooperative Industrial Estate, Saidabad, New Delhi, Delhi
                            110044</p>

                        <div>
                            <a href="https://share.google/72xDHpy0P0AnAGzYP" target="_blank" class="orange_button">
                                <span class="btn-text-orange cta-font">
                                    See Location <i class="fas fa-arrow-right"></i>
                                </span>
                            </a>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="spacing"></div>

    <x-help />

@stop

@push('bottom_script')
    <script>
        $(document).ready(function() {
            // alert();
            $('.hear_about_us2, .hear_about_us1').hide();
            $("input[type='radio']").click(function() {
                var radioValue = $("input[name='fruit']:checked").val();
                //   alert(radioValue);
                $('.' + radioValue).show().siblings().hide();

            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tab = document.querySelector('.service-lp-tab');
            const tabOffSetTop = tab.offsetTop;

            window.addEventListener('scroll', function() {
                if (window.pageYOffset > tabOffSetTop) {
                    tab.classList.add('sticky')
                } else {
                    tab.classList.remove('sticky')
                }
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const currentUrl = encodeURIComponent(window.location.href); // Get and encode the current URL
            const facebookShareUrl = `https://www.facebook.com/sharer/sharer.php?u=${currentUrl}`;
            const twitterShareUrl = `https://twitter.com/intent/tweet?url=${currentUrl}&text=Check+out+this+page!`;
            const linkedinShareUrl =
                `https://www.linkedin.com/shareArticle?mini=true&url=${currentUrl}&title=Check+this+out!&summary=Found+this+amazing+page!`;

            document.querySelector('.facebook').href = facebookShareUrl;
            document.querySelector('.twitter').href = twitterShareUrl;
            document.querySelector('.linkedin').href = linkedinShareUrl;
        });
    </script>
@endpush
