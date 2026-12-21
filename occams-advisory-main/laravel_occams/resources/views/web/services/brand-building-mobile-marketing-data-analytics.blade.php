{{-- @extends('layouts.web_layout') --}}
@extends('layouts.new-layout')

@section('title', "Brand Building, Mobile Marketing & Data Analytics | Occam's Advisory")

@section('meta_description',
    "Strengthen your brand with Occam's Advisory's comprehensive services in brand building,
    mobile marketing, and data analytics for a competitive edge.")

@section('meta_keywords', '')

@push('top_css')
<style>
        .bbmda-page-banner {
            background: url("./assets/images/service-images/brand-building-mobile-marketing-data-analytics.webp");
            background-position: center;
            background-size: cover;
            background-repeat: no-repeat;
        }
    </style>

    <style>
        .new-teams-box {
            margin-top: 30px !important;
            margin-top: 30px !important;

            position: relative;

        }


        .read-more-cta {
            text-decoration: none;
            padding: 3px 10px 4px 11px !important;
            margin: unset !important;
            color: white;
            font-size: 12px;
            border: 1px solid white;
            border-radius: 12px;
            font-weight: 500;
            cursor: pointer;
            position: absolute;
            bottom: 0px;
            left: 58px;
            opacity: 0;
            transition: all .5s ease-in-out;
        }

        .new-teams-box p {
            padding: 0px !important;
            margin: unset !important;
        }

        .new-teams-box h4 {
            padding: 18px 0px 0px 0px !important;
            margin: unset !important;
        }

        .teams-row {
            display: flex;
            justify-content: center;
            /* gap: 40px; */
            text-align: left !important;
        }

        .image-box-details h4 {
            color: #ffffff;
            padding: 18px 0px 4px 0px !important;
        }

        .image-box-details p {
            color: #ffffff;
            padding: 0px 0px 10px 0px !important;

        }

        .lkin-icon a {
            border: 2px solid black;
            padding: width;
            text-align: center;
            padding: 8px 15px 7px 18px;
            border-radius: 38px;
            color: black;
            font-size: 15px;
            font-weight: 500;
        }

        .lkin-icon a:hover {
            background: #0087BD;
            color: white;
            transition: all .3s ease-in-out;
            border: 1px solid #0087BD;
        }

        .fa-linkedin {
            padding-right: 4px;
            position: relative;
            top: 2px;

        }

        .left-side-deatils h1 {
            color: #FF6A00;
            font-size: 24px;
            font-weight: 100;
            line-height: 29px;
            text-align: left;
            font-family: "Lato", arial, sans-serif;

        }

        .right-side-details h1 {
            color: #FF6A00;
            font-size: 24px;
            font-weight: 100;
            line-height: 29px;
            text-align: left;
            font-family: "Lato", arial, sans-serif;

        }

        .left-side-deatils h2 {
            color: #0087BD;
            font-size: 36px;
            font-weight: 500;
            line-height: 44px;
            text-align: left;
            font-family: "Lato", arial, sans-serif;

        }

        .right-side-details h2 {
            color: #0087BD;
            font-size: 36px;
            font-weight: 500;
            line-height: 44px;
            text-align: left;
        }

        .right-side-details p {
            font-size: 16px;
            line-height: 28px;
            color: #000000;
            font-family: "Lato", arial, sans-serif;
            padding: 0px 90px 0px 0px;

        }

        .span-box button {
            border: 1px solid #CFCFCF;
            border-radius: 24px;
            padding: 8px 15px 10px 15px;
            color: #000000;
            cursor: pointer;
            background: white;
        }

        .span-box button:hover {
            background: #FF6A00;
            color: #ffffff;
            transition: all .3s ease-in-out;
            border: 1px solid white;
        }

        .line-vertical-details::before {
            content: "";
            width: 1px;
            height: 64px;
            display: block;
            background-color: #C5C5C5;
            position: absolute;
            left: -17px;
            top: 30px;
        }


        .orange-div {
            position: relative;
        }

        .orange-div::before {
            content: '';
            width: 13px;
            height: 13px;
            border-radius: 50px;
            background: #FF6A00;
            /* color: #FF6A00; */
            display: block;
            position: relative;
            top: 18px;
            margin-left: -23px;
            border: 3px solid #FFDDC5;
        }

        .verticl-line {
            padding-left: 20px;
        }

        .verticl-line h5 {
            color: #000000;
            font-size: 16px;
            line-height: 19px;
            font-weight: 700;
            margin: unset;
            font-family: "Lato", arial, sans-serif;

        }

        .verticl-line p {
            font-size: 14px;
            color: #000000;
            font-family: "Lato", arial, sans-serif;

        }

        .p-focus {
            margin-top: 60px;
        }

        .edu {
            margin-top: 60px;
        }

        .edu p {
            color: #000000;
            font-size: 16px;
            line-height: 28px;
        }

        .similar-profile h1 {
            font-size: 24px;
            color: #FF6A00;
            line-height: 29px;
            font-family: "Lato", arial, sans-serif;
            margin: unset;
        }

        .similar-profile h2 {
            color: #0087BD;
            font-size: 36px;
            line-height: 44px;
            font-family: "Lato", arial, sans-serif;
            font-weight: 700;
        }

        .span-box ul li {
            list-style: none;
        }

        .edu ul li {
            list-style: none;
        }

        .cta-box {
            display: flex;
            justify-content: start;
            align-items: center;
            gap: 20px;
            margin-top: 11px;

        }

        .ext-publi {
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            gap: 20px;
        }
    </style>
@endpush

@section('content')

    <section class="bbmda-page-banner">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="bsgi-page-title">
                        <h1 class="larger-title">BSGI</h1>
                        <p class="heading-4">Brand Building, Mobile Marketing & Data Analytics</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="mobile-space  d-block d-sm-block d-md-block d-lg-none"></div>


<div class="mobile-space"></div>

    <div class="container section" id="overview">
        <dv class="row">
            <div class="col-lg-12">
                <div class="siaa service-overview-content">
                    <h1 class="heading-4">Brand Building, Mobile Marketing & Data Analytics</h1>
                    <br><br>
                    <p class="body-text-1">
                        At Occams Advisory, we prioritize enhancing process efficiency to help businesses streamline their
                        operations and achieve sustainable growth. Our approach involves optimizing workflows, managing
                        resources effectively, and integrating automation technologies to eliminate inefficiencies and
                        accelerate task completion. By applying continuous improvement methodologies like Lean and Six
                        Sigma, we help businesses reduce costs, improve service delivery, and maintain a competitive edge.
                        <br> <br>
                        We also offer comprehensive compliance services, ensuring that businesses meet all regulatory
                        requirements and industry standards. Our expertise covers regulatory compliance, corporate
                        governance, and risk management, guiding clients through complex legal landscapes with confidence.
                        These services protect businesses from legal risks while enhancing credibility and building
                        stakeholder trust.
                        <br> <br>
                        In the realm of tax planning, we provide strategic guidance to minimize liabilities and optimize
                        financial outcomes. Our customized tax strategies help clients structure their businesses
                        efficiently, manage global tax challenges, and maximize after-tax income, preserving wealth for
                        long-term stability.
                        <br> <br>
                        For tax filing, we ensure that clients meet their obligations accurately and on time. Our team
                        handles every aspect of tax preparation, utilizes secure digital platforms for electronic filing,
                        and offers full support during audits. This comprehensive service helps clients avoid penalties,
                        reduce stress, and focus on their core business activities while maintaining full compliance with
                        tax laws.


                    </p>
                </div>
            </div>
        </dv>


        <div class="row mt-5">
            <div class="col-md-12 col-lg-12">
                <div class="siaa-tab">
                    <h1 class="heading-4">Your Brand in Marketplace matters</h1>
                    <p class="body-text-2">Brand Building, Mobile Marketing & Data Analytics</p>

                    <a href="https://calendly.com/occams-connect1/30-minute-free-consultation-servicepage" target="_blank"
                        class="orange_button"><span class="btn-text-orange cta-font">Find Out How<i
                                class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>

    <div class="mobile-space"></div>

    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="more-under-bsgi">
                    <h1>
                        <span class="new-color heading-3">Related Offerings</span>
                        <p class="caption-2">Explore how our comprehensive services help structure, optimize, and grow your
                            business with precision.</p>
                    </h1>
                </div>
            </div>
        </div>
    </div>

    <section id="explore" class="section">
        <div class="container">
            <div class="row div-row-gap">
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="service-explore-box">
                        <h1 class="subheadline_medium">Structuring, Incorporation & <br> Accounting Advisory</h1>

                        <p class="body-text-1">One of the key questions, when starting a business, is choosing a structure
                            that affords the
                            ability to meet the ascertained goals. Structural differences can affect the foundation in a
                            significant way. A solid structure</p>

                        <a href="{{ url('structuring-incorporation-accounting-advisory') }}" target="_blank"
                            class="orange_button"><span class="btn-text-orange cta-font">Read More<i
                                    class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="service-explore-box">
                        <h1 class="subheadline_medium">Process Efficiency, Compliance, Tax Planning & Filing</h1>

                        <p class="body-text-1">A business competency is in many ways driven by an analytical review of how
                            it is
                            managed. Occams
                            helps our clients by a thorough review of their process efficiency, fraud prevention,
                            operational effectiveness</p>

                        <a href="{{ url('process-efficiency-compliance-tax-planning-filing') }}" target="_blank"
                            class="orange_button"><span class="btn-text-orange cta-font">Read More<i
                                    class="fas fa-arrow-right"></i></a>
                    </div>
                </div>


                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="service-explore-box">
                        <h1 class="subheadline_medium">Digital Presence & <br>Social Media</h1>

                        <p class="body-text-1">The digital landscape has changed dramatically over the past few years.
                            Search Engine
                            Optimization (SEO) – essentially a series of tactics to increase a website’s visibility in
                            search engine results,</p>

                        <a href="{{ url('digital-presence-social-media') }}" target="_blank" class="orange_button"><span
                                class="btn-text-orange cta-font">Read More<i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="service-explore-box">
                        <h1 class="subheadline_medium">Information Technology <br> Services</h1>

                        <p class="body-text-1">Information Technology (IT) has increasingly emerged as a key enabler to
                            businesses. We at Occams
                            believe that IT should improve the ability of businesses to succeed. We help our clients
                            increase</p>

                        <a href="{{ url('information-technology-services') }}" target="_blank"
                            class="orange_button"><span class="btn-text-orange cta-font">Read
                                More<i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>



            </div>
        </div>
    </section>


    <div class="mobile-space"></div>


    <section class="section" id="deep-blog">
        <x-web.deep-blog />
    </section>

    <section class="section" id="team-members">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="more-under-bsgi">
                        <h1>
                            <span class="new-color heading-3">Featured Team Members</span>
                            <p class="caption-2">Our dedicated team drives impactful brand strategies, cutting-edge mobile
                                marketing, and insightful data analytics to elevate your business.</p>
                        </h1>
                    </div>
                </div>
            </div>
        </div>

        <div class="container">
            <div class="row teams-row">
                <div class="col-md-6 col-lg-4 new-teams-box image-box-details" data-aos="fade-up"
                    data-aos-duration="1000">
                    <img src="https://www.occamsadvisory.com/assets/images/David-King.webp" alt="David-King"
                        class="img-fluid">
                    <div class="detail-box">
                        <h4 class="heading-4">David King</h4>
                        <p class="subheadline_medium">Deputy CEO</p>
                    </div>
                    <a href="" class="read-more-cta" data-toggle="modal" data-target="#david"> Read More </a>
                </div>

                <div class="col-md-6 col-lg-4 new-teams-box image-box-details" data-aos="fade-up"
                    data-aos-duration="1000">
                    <img src="https://www.occamsadvisory.com/assets/images/Vardhman-Shah.webp" alt="Vardhaman Shah"
                        class="img-fluid">
                    <div class="detail-box">
                        <h4 class="heading-4">Vardhman Shah</h4>
                        <p class="subheadline_medium">COO (Chief Operating Officer)</p>
                    </div>
                    <a href="" data-toggle="modal" data-target="#vardhman" class="read-more-cta"> Read More </a>
                </div>

                <div class="col-md-6 col-lg-4 new-teams-box image-box-details" data-aos="fade-up"
                    data-aos-duration="1000">
                    <img src="https://www.occamsadvisory.com/uploads/authors/author-10/CQfTGyogDeDqGzn2KhxZsKBRv62FMZ3svVwrkqfv.webp"
                        alt="Llajaira Soto" class="">
                    <div class="detail-box">
                        <h4 class="heading-4">Llajaira Soto</h4>
                        <p class="subheadline_medium">AVP - Client Success</p>
                    </div>
                    <a href="" data-toggle="modal" data-target="#llajaira" class="read-more-cta"> Read More </a>
                </div>

            </div>
        </div>
    </section>

<section>
	<div class="container">
		<div class="row">
	        <div class="col-md-12 text-center mt-5 blog-cta-browser">
	            <a href="https://www.occamsadvisory.com/our-team" target="_blank" class="orange_button cta-font"><span
                   	class="btn-text-orange">Browse More Members<i class="fas fa-arrow-right"></i></a>
	        </div>
	    </div>
	</div>
</section>

    <div class="mobile-space"></div>
    {{-- help box section  --}}
    <x-help />
    <x-web.teams-popup />


@stop

@push('bottom_script')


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
        document.addEventListener('DOMContentLoaded', () => {
            const buttons = document.querySelectorAll('.tab-btn');
            const sections = document.querySelectorAll('.section');

            // Add smooth scrolling on tab click
            buttons.forEach(button => {
                button.addEventListener('click', (event) => {
                    event.preventDefault();
                    const targetId = button.getAttribute('href');
                    const targetSection = document.querySelector(targetId);

                    if (targetSection) {
                        window.scrollTo({
                            top: targetSection.offsetTop - 250, // Adjust if necessary
                            behavior: 'smooth'
                        });

                        buttons.forEach(btn => btn.classList.remove('service-active'));
                        button.classList.add('service-active');
                    }
                });
            });

            // Add active class based on section visibility
            window.addEventListener('scroll', () => {
                let currentSection = '';

                sections.forEach(section => {
                    const sectionTop = section.getBoundingClientRect().top + window.pageYOffset;
                    const sectionBottom = sectionTop + section.offsetHeight;

                    // Calculate viewport center
                    const viewportCenter = window.innerHeight / 2 + window.pageYOffset;

                    // Check if the viewport center is within the section
                    if (viewportCenter >= sectionTop && viewportCenter <= sectionBottom) {
                        currentSection = section.getAttribute('id');
                    }
                });

                buttons.forEach(button => {
                    button.classList.remove('service-active');
                    if (button.getAttribute('href') === `#${currentSection}`) {
                        button.classList.add('service-active');
                    }
                });
            });
        });
    </script>
@endpush
