@extends('layouts.new-layout')

@section('title', 'Bitcoin | Occmas Advisory')

@section('meta_description', '')

@section('meta_keywords', '')

@push('top_css')
<style>
        .bitcoin-page-banner {
            background: url("./assets/images/service-images/bfsp-banner.webp");
            background-position: center;
            background-size: cover;
            background-repeat: no-repeat;
        }



        .service-lp-tab button.active {
            color: #000;
            border-radius: 2.1875rem;
            border: 2px solid #F36B21;
        }

        .bsgi-page-title h1 {
            color: #FFF;
            letter-spacing: 0.875rem;
        }

        .bsgi-page-title p {
            color: #FFF;
        }

        .service-overview-content h2 {
            color: #000;

        }

        .service-overview-image {
            position: relative;
        }

        .service-overview-content p {
            color: #2E2E2E;
        }

        .service-overview-image img {
            height: auto;
            border-radius: 2.5rem;
        }

        .more-under-bsgi {
            text-align: center;
        }

        .image-content {
            position: absolute;
            top: 50px;
            padding: 0px 50px;
        }

        .image-content h6 {
            color: #FFF;
            font-family: Inter;
            font-size: 2rem;
            font-style: normal;
            font-weight: 600;
            line-height: 2.8125rem;
        }

        .image-content p {
            color: #FFF;
            font-family: Inter;
            font-size: 1.125rem;
            font-style: normal;
            font-weight: 300;
            line-height: normal;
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



        /* Change the background color of the confirm button to #ff7b00 */
        .swal2-popup .custom-confirm-button {
            background-color: #ff7b00 !important;
            /* Orange background */
            color: white;
            /* Text color */
            border: none !important;
            border-radius: 5px;
            /* Optional: Rounded corners */
            outline: none !important;
            box-shadow: none !important;

        }

        /* Optional: Change the hover color */
        .swal2-popup .custom-confirm-button:hover {
            background-color: #e66a00;
            /* Darker orange on hover */
            border: none !important;
            outline: none !important;
            box-shadow: none !important;
        }

        .bfsp-title {
            padding-right: 300px;
        }
    </style>
@endpush

@section('content')
    <section class="bitcoin-page-banner">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="bsgi-page-title">
                        <h1 class="heading-2">BFSP<span style="letter-spacing: 0px;">(Bitcoin Financial Strategy and
                                Products)</span> </h1>
                        <p class="body-text-2 bfsp-title">Empowering companies and individuals with Bitcoin-native solutions
                            for
                            capital
                            resilience, financial sovereignty, and enduring wealth protection. Explore how Bitcoin can
                            become a cornerstone of your long-term strategy.</p>
                        <div class="mt-6">
                            <a href="" target="_blank" title="Download Now" class="orange_button cta-font"
                                onclick="showAlert(event)">
                                Download the Bitcoin Treasury Playbook
                            </a>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>




<div class="spacing mobile_display_none" id="bgsi-overview"></div>

    {{-- overview section  --}}


    <div class="container section" id="overview">
        <div class="row">
            <div class="col-md-12 col-lg-6 d-flex justify-content-center align-items-center">
                <div class="service-overview-image" data-aos="fade-up" data-aos-duration="1200" data-aos-delay="250" >
                    <div>
                        <img src="./assets/images/service-images/Bit-Coin-light.gif" alt="overview">
                    </div>
                </div>
            </div>

            <div class="col-md-12 col-lg-6">
                <div class="service-overview-content">
                    <h1 data-aos="fade-up" data-aos-duration="500">
                        <span class="new-color heading-1-bold">Overview</span>
                    </h1>
                    <h2 class="heading-4" data-aos="fade-up" data-aos-duration="1200" data-aos-delay="250">Bitcoin Financial
                        Strategy and Products</h2>


                    <p class="body-text-1" data-aos="fade-up" data-aos-duration="1500" data-aos-delay="300">
                        <b> BFSP is built for individuals and institutions ready to align their financial strategy with
                            Bitcoin’s first principles — </b> scarcity, sovereignty, decentralization, and long-term
                        sustainability.

                        <br><br>

                        In an era defined by fiat fragility, inflationary erosion, and systemic uncertainty, BFSP offers a
                        principled path forward. We don’t just advise on Bitcoin; we help you operate on a <b>Bitcoin
                            Standard</b>
                        through embedded, compliant, and capital-efficient offerings.

                        <br><br>

                        Our goal is to help MSMEs, executives, family offices, and institutions transition from fiat-centric
                        portfolios to <b>Bitcoin-aligned capital </b>frameworks, while maintaining regulatory, custodial,
                        and
                        operational clarity.

                        <br><br>

                        <b>Note:</b> All Bitcoin-native financial solutions under this vertical are executed through
                        21Million
                        Inc., a purpose-built capital allocation and advisory platform designed to help clients operate on a
                        Bitcoin standard.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="mobile-space" id="explore-bsgi"></div>


    <section class="section" id="explore">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="more-under-bsgi">
                        <h1 data-aos="zoom-in-up" data-aos-duration="1000">
                            <span class="new-color heading-3">Explore Capabilities</span>
                        </h1>
                        <p class="caption-2" data-aos="zoom-in-up" data-aos-duration="1000" data-aos-delay="250">Each
                            sub-offering has its own dedicated scope, product design, and value
                            proposition. Together, they form an integrated capital architecture</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- <div class="mobile-space"></div> --}}


        <div class="container">
            <div class="row div-row-gap">

                <div class="col-lg-4 col-md-6 col-sm-12" data-aos="fade-up" data-aos-duration="500">
                    <div class="service-explore-box">
                        <h1 class="subheadline_medium">Bitcoin Corporate Treasury Advisory</h1>

                        <p class="body-text-1">Helping companies move from fiat cash drag to a Bitcoin-aligned treasury
                            strategy that preserves long-term value, enhances capital efficiency, and reinforces corporate
                            resilience.</p>

                        <a href="{{ url('bitcoin/bitcoin-corporate-treasury-advisory') }}" target="_blank"
                            class="orange_button cta-font"><span class="btn-text-orange">Read More<i
                                    class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12" data-aos="fade-up" data-aos-duration="800"
                    data-aos-delay="150">
                    <div class="service-explore-box">
                        <h1 class="subheadline_medium">Personal Bitcoin Wealth Management</h1>

                        <p class="body-text-1">Tailored strategies for executives and HNWIs to accumulate, custody, and
                            optimize Bitcoin holdings with security, privacy, and intergenerational intent.</p>

                        <a href="{{ url('bitcoin/personal-bitcoin-wealth-management') }}" target="_blank"
                            class="orange_button cta-font "><span class="btn-text-orange">Read More<i
                                    class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12" data-aos="fade-up" data-aos-duration="1200"
                    data-aos-delay="200">
                    <div class="service-explore-box">
                        <h1 class="subheadline_medium">Bitcoin Retirement Solutions (IRA)</h1>

                        <p class="body-text-1">Empowering employees to save for the future in Bitcoin via tax-advantaged
                            IRA plans, with seamless onboarding, custody, and education built-in.</p>

                        <a href="{{ url('bitcoin/bitcoin-retirement-solutions') }}" target="_blank"
                            class="orange_button cta-font "><span class="btn-text-orange">Read More<i
                                    class="fas fa-arrow-right"></i></a>
                    </div>
                </div>


                <div class="col-lg-4 col-md-6 col-sm-12" data-aos="fade-up" data-aos-duration="500">
                    <div class="service-explore-box">
                        <h1 class="subheadline_medium">Institutional-Grade Bitcoin Custody</h1>

                        <p class="body-text-1">Secure your Bitcoin without compromising sovereignty. Choose between
                            regulated custodians, multisig vaults, or self-custody frameworks tailored to your risk profile.
                        </p>

                        <a href="{{ url('bitcoin/institutional-grade-bitcoin-custody') }}" target="_blank"
                            class="orange_button cta-font "><span class="btn-text-orange">Read More<i
                                    class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12" data-aos="fade-up" data-aos-duration="800"
                    data-aos-delay="150">
                    <div class="service-explore-box">
                        <h1 class="subheadline_medium">Bitcoin Insurance Products</h1>

                        <p class="body-text-1">Coverage that protects against theft, operational loss, or custody
                            compromise — built for both institutional allocators and private holders.</p>

                        <a href="{{ url('bitcoin/bitcoin-insurance-products') }}" target="_blank"
                            class="orange_button cta-font "><span class="btn-text-orange">Read
                                More<i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12" data-aos="fade-up" data-aos-duration="1200"
                    data-aos-delay="200">
                    <div class="service-explore-box">
                        <h1 class="subheadline_medium">Bitcoin-Collateralized Lending</h1>

                        <p class="body-text-1">Access fiat liquidity without selling your Bitcoin. Lending solutions that
                            respect the asset while unlocking capital flexibility.</p>

                        <a href="{{ url('bitcoin/bitcoin-collateralized-lending') }}" target="_blank"
                            class="orange_button cta-font "><span class="btn-text-orange">Read
                                More<i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12" data-aos="fade-up" data-aos-duration="500">
                    <div class="service-explore-box">
                        <h1 class="subheadline_medium">Bitcoin Fund Access & Onboarding</h1>

                        <p class="body-text-1">Access professionally managed Bitcoin fund products via Alpha, Alpha+, and
                            Benchmark+, with integrated onboarding, compliance, and LP support.</p>

                        <a href="{{ url('bitcoin/bitcoin-fund-access-&-onboarding') }}" target="_blank"
                            class="orange_button cta-font "><span class="btn-text-orange">Read
                                More<i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>


            </div>
        </div>
    </section>

    <div class="mobile-space"></div>

    <!-- Awards Tab -->
    <section id="awards" class="section">
        <x-web.sticker />
    </section>

    <div class="mobile-space"></div>
    {{-- blog section  --}}

    <section class="section" id="deep-blog">
        <x-web.deep-blog />
    </section>


    <section class="section" id="team-members">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="more-under-bsgi">
                        <h1 data-aos="zoom-in-up" data-aos-duration="1000">
                            <span class="new-color heading-3">Leadership Team</span>
                        </h1>
                        <p class="caption-2" data-aos="zoom-in-up" data-aos-duration="1000" data-aos-delay="250">Meet
                            the experts who drive success at Occams Advisory. Their dedication and expertise empower our
                            clients every day.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="container">
            <div class="row teams-row">

                <div class="col-md-4 new-teams-box image-box-details" data-aos="fade-up" data-aos-duration="500">
                    <img src="https://occamsadvisory.com/uploads/authors/author-1/tvrG1PBzotTAHmQcIcMfbwMMIHmRAlStNcjeIov8.webp"
                        alt="Anupam Satyasheel" class="img-fluid">
                    <div class="detail-box">
                        <h4 class="heading-4">Anupam Satyasheel</h4>
                        <p class="subheadline_medium">Founder and Group CEO</p>
                    </div>
                    <a href="https://www.occamsadvisory.com/teams/anupam-satyasheel" class="read-more-cta"
                        target="_blank"> Read More </a>
                </div>

                <div class="col-md-4 new-teams-box image-box-details" data-aos="fade-up" data-aos-duration="800"
                    data-aos-delay="150">
                    <img src="https://occamsadvisory.com/uploads/authors/author-3/DfSI3Oc8tbc983V47pEAIoPgfev9595Uz0iGUMSf.webp"
                        alt="Mukarram" class="">
                    <div class="detail-box">
                        <h4 class="heading-4">Mukarram Dhorajiwala</h4>
                        <p class="subheadline_medium">CXO (Chief Experience Officer)</p>
                    </div>
                    <a href="https://www.occamsadvisory.com/teams/mukarram-dhorajiwala" target="_blank"
                        class="read-more-cta"> Read More </a>
                </div>

                <div class="col-md-4 new-teams-box image-box-details" data-aos="fade-up" data-aos-duration="1200"
                    data-aos-delay="200">
                    <img src="https://www.occamsadvisory.com/assets/images/Vardhman-Shah.webp" alt="Vardhaman Shah"
                        class="img-fluid">
                    <div class="detail-box">
                        <h4 class="heading-4">Vardhman Shah</h4>
                        <p class="subheadline_medium">COO (Chief Operating Officer)</p>
                    </div>
                    <a href="" data-toggle="modal" data-target="#vardhman" class="read-more-cta"> Read More </a>
                </div>


            </div>
        </div>
    </section>

    <section>
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center mt-5 blog-cta-browser">
                    <a href="https://www.occamsadvisory.com/our-team" target="_blank"
                        class="orange_button cta-font"><span class="btn-text-orange">Browse More Members<i
                                class="fas fa-arrow-right"></i></a>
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


    {{-- script for alert  --}}
    <script>
        function showAlert(event) {
            event.preventDefault(); // Prevent the default link behavior (navigation)

            // Show SweetAlert popup
            Swal.fire({
                title: 'Trusted by companies building the next financial frontier.',
                text: 'Bitcoin isn’t just an investment. It’s a strategy for the future.',
                icon: 'success', // Checkmark icon
                showCancelButton: true,
                confirmButtonText: 'Download PDF',
                cancelButtonText: 'Close',
                reverseButtons: true,
                customClass: {
                    confirmButton: 'custom-confirm-button' // Add a custom class for the confirm button
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // Create an invisible link element for downloading the file
                    const link = document.createElement('a');
                    link.href = './assets/documents/E-Bitcoin_Treasury_Playbook.pdf'; // Path to the PDF
                    link.download = 'E-Bitcoin_Treasury_Playbook.pdf'; // Set the download name
                    link.style.display = 'none'; // Make the link invisible

                    // Append the link to the body, click it to start the download, and remove it after
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                }
            });
        }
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

    {{-- script to add active classes to tab while scrolling  --}}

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
                            top: targetSection.offsetTop - 50, // Adjust if necessary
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
