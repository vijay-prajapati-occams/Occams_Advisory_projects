{{-- @extends('layouts.web_layout') --}}
@extends('layouts.new-layout')

@section('title', "Financial Technology & Payment Solutions | Occam's Advisory")

@section('meta_description',
    "Explore secure and efficient transactions for your business with Occam's Advisory's
    financial technology payment solutions.")

@section('meta_keywords', '')


@push('top_css')
<style>
        .ftps-page-banner {
            background: url("./assets/images/service-images/financial-technology-payment-solutions-banner.webp");
            background-position: center;
            background-size: cover;
            background-repeat: no-repeat;
        }

        .ftps-page-banner-mobile {
            background: url("./assets/images/service-images/financial-technology-payment-solutions-banner-mobile.webp");
            background-position: center;
            background-size: cover;
            background-repeat: no-repeat;
            height: 100vh;
        }


        .ftps-page-title h1 {
            color: #FFF;
            font-family: Inter;
            font-size: 4.375rem;
            font-style: normal;
            font-weight: 700;
            line-height: normal;
            letter-spacing: 0.875rem;
        }

        .ftps-page-title p {
            color: #FFF;
            font-family: Inter;
            font-size: 2rem;
            font-style: normal;
            font-weight: 600;
            line-height: normal;
        }

        .ftps-page-title {
            padding: 255px 0px 250px 0px;
        }
    </style>

    <style>
        .new-teams-box {
            /* background: yellow; */
            margin-top: 30px !important;
            margin-top: 30px !important;
            /* width: 342px; */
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
    <x-web.page-banner desktop-image="./assets/images/service-images/financial-technology-payment-solutions-banner.webp"
        mobile-image="./assets/images/service-images/financial-technology-payment-solutions-banner-mobile.webp"
        headline="FTPS" subheadline="Financial Technology & Payment Solutions" />

    <div class="spacing d-none d-sm-block d-md-block d-lg-none"></div>



<div class="spacing mobile_display_none" id="ftps-overview"></div>


    <div class="container section" id="overview">
        <div class="row">
            <div class="col-md-12 col-lg-6">
                <div class="service-overview-image">
                    <img src="https://occamsadvisory.com/assets/images/Financial-Technology-&-Payment-Solutions.gif"
                        alt="overview">
                </div>
            </div>

            <div class="col-md-12 col-lg-6 center-div-box">
                <div class="service-overview-content">
                    <h1>
                        <span style="font-size: 3.25rem" class="new-color heading-1-bold">Overview</span>
                    </h1>
                    <h2 class="heading-4">Financial Technology & Payment Solutions</h2>
                    <p class="body-text-1">At Occams Group, we provide tailor-made Financial Technology & Payment Solutions
                        designed to meet your business's specific needs. We blend global capabilities with local expertise
                        to ensure smooth and efficient operations across borders. Our solutions incorporate the latest
                        financial technologies, offering innovative tools that simplify and secure your financial
                        operations. We prioritize delivering customized, cost-effective payment systems that align with your
                        business goals, seamlessly integrating with your existing systems to enhance efficiency. Partnering
                        with Occams Group means gaining a strategic ally dedicated to your success, helping you confidently
                        navigate the financial landscape while you focus on growing your business.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="spacing" id="ftps-explore"></div>

    <section class="section" id="explore">
        <div class="container">
            <div class="row">
                <div class="col-lg-12" data-aos="zoom-in-down" data-aos-duration="1000" style="overflow:hidden;">
                    <div class="more-under-bsgi">
                        <h1>
                            <span class="new-color heading-3">Explore Capabilities</span>
                            <p class="caption-2">Explore More: Comprehensive Business Solutions Tailored for Growth and
                                Efficiency</p>
                        </h1>
                    </div>
                </div>
            </div>
        </div>

        {{-- <div class="spacing"></div> --}}


        <div class="container">
            <div class="row div-row-gap">
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="service-explore-box">
                        <h1 class="subheadline_medium">Merchant Accounts Across the Globe</h1>

                        <p class="body-text-1">Payment processing is complex landscape to begin with. When you think
                            international or offshore
                            solutions which most people associate with high-risk payments, one usually thinks of tax-haven
                        </p>

                        <a href="{{ url('merchant-accounts-across-the-globe') }}" target="_blank"
                            class="orange_button cta-font"><span class="btn-text-orange">Read More<i
                                    class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="service-explore-box">
                        <h1 class="subheadline_medium">Tailored Payment Solutions & Verification Services</h1>

                        <p class="body-text-1">Each business has its unique challenges. The risk factors that it faces
                            emanate
                            from the way it operates and the way it is structured. The geographic locations, supply-chain,
                            employee</p>

                        <a href="{{ url('tailored-payment-solutions-verification-services') }}" target="_blank"
                            class="orange_button cta-font"><span class="btn-text-orange">Read More<i
                                    class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="service-explore-box">
                        <h1 class="subheadline_medium">Customized Payment Risk Management & Analytics</h1>

                        <p class="body-text-1">We provide industry’s most comprehensive Risk Verification suite. To our
                            high-risk industry
                            clients our Risk Verification focus and industry leading Risk Analysis provide a safety-net and
                            assurance.</p>

                        <a href="{{ url('customized-payment-risk-management-analytics') }}" target="_blank"
                            class="orange_button cta-font"><span class="btn-text-orange">Read More<i
                                    class="fas fa-arrow-right"></i></a>
                    </div>
                </div>


                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="service-explore-box">
                        <h1 class="subheadline_medium">Proprietary Fintech Platform</h1>

                        <p class="body-text-1">We bring our merchants a range of solutions suitable for all risk categories
                            from traditional &
                            low risk to emerging & high risk. We specialize in cutting-edge high-risk solutions even for
                            international merchants. Proprietary Fintech Platform</p>

                        <a href="{{ url('proprietary-fintech-platform') }}" target="_blank" class="orange_button"><span
                                class="btn-text-orange cta-font">Read More<i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

<section>
	<div class="container">
		<div class="row">
		    <div class="row">
		        <div class="col-md-12 text-center mt-5 blog-cta-browser">
		            <a href="https://www.occamsadvisory.com/our-team" target="_blank" class="orange_button cta-font"><span
		                    class="btn-text-orange">Browse More Members<i class="fas fa-arrow-right"></i></a>
		        </div>
		    </div>
		</div>
	</div>
</section>

    <div class="spacing"></div>

    <!-- Awards Tab -->
    <section id="awards" class="section">
        <x-web.sticker />
    </section>

    <div class="spacing"></div>
    {{-- blog section  --}}

    <section class="section" id="deep-blog">
        <x-web.deep-blog />
    </section>

    <section class="section" id="team-members">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="more-under-bsgi">
                        <h1>
                            <span class="new-color heading-3">Leadership Team</span>
                            <p class="caption-2">Your Strategic Partners: The Minds Shaping Our World-Class Services</p>
                        </h1>
                    </div>
                </div>
            </div>
        </div>

        <div class="container">
            <div class="row teams-row">
                <div class="col-md-4 new-teams-box image-box-details" data-aos="fade-up" data-aos-duration="1000">
                    <img src="https://www.occamsadvisory.com/assets/images/David-King.webp" alt="David-King"
                        class="img-fluid">
                    <div class="detail-box">
                        <h4 class="heading-4">David King</h4>
                        <p class="subheadline_medium">Deputy CEO</p>
                    </div>
                    <a href="" class="read-more-cta" data-toggle="modal" data-target="#david"> Read More </a>
                </div>

                <div class="col-md-4 new-teams-box image-box-details" data-aos="fade-up" data-aos-duration="1000">
                    <img src="https://www.occamsadvisory.com/assets/images/Vardhman-Shah.webp" alt="Vardhaman Shah"
                        class="img-fluid">
                    <div class="detail-box">
                        <h4 class="heading-4">Vardhman Shah</h4>
                        <p class="subheadline_medium">COO (Chief Operating Officer)</p>
                    </div>
                    <a href="" data-toggle="modal" data-target="#vardhman" class="read-more-cta"> Read More </a>
                </div>

                <div class="col-md-4 new-teams-box image-box-details" data-aos="fade-up" data-aos-duration="1000">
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
        document.addEventListener("DOMContentLoaded", function() {
            const tab = document.querySelector('.service-lp-tab');
            const tabOffsetTop = tab.offsetTop;

            window.addEventListener('scroll', function() {
                if (window.pageYOffset > tabOffsetTop) {
                    tab.classList.add('sticky');
                } else {
                    tab.classList.remove('sticky');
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


    <script>
        // Function to handle the toggling of content
        function toggleContent(event) {
            event.preventDefault(); // Prevent the default action of the link

            // Find the closest .row element and its child elements
            const row = event.target.closest('.row');
            const contentBox = row.querySelector('.content-box');
            const readMoreLink = row.querySelector('.toggle-link:not(.read-less)');
            const readLessLink = row.querySelector('.read-less');

            // If the content is hidden, show it and update link visibility
            if (contentBox.style.display === "none" || contentBox.style.display === "") {
                // Hide all content boxes and "Read More" links
                document.querySelectorAll('.content-box').forEach(box => box.style.display = 'none');
                document.querySelectorAll('.toggle-link:not(.read-less)').forEach(link => link.style.display = 'inline');
                document.querySelectorAll('.read-less').forEach(link => link.style.display = 'none');

                // Show the current content box and "Read Less" link
                contentBox.style.display = 'block';
                readMoreLink.style.display = 'none';
                readLessLink.style.display = 'inline';
            } else {
                // Hide the current content box and show the "Read More" link
                contentBox.style.display = 'none';
                readMoreLink.style.display = 'inline';
                readLessLink.style.display = 'none';
            }
        }

        // Attach the click event listener to all toggle links
        document.querySelectorAll('.toggle-link').forEach(link => {
            link.addEventListener('click', toggleContent);
        });

        // Initialize: Hide all content boxes and "Read Less" links
        document.querySelectorAll('.content-box').forEach(box => box.style.display = 'none');
        document.querySelectorAll('.read-less').forEach(link => link.style.display = 'none');
    </script>
@endpush
