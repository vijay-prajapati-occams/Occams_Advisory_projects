@extends('layouts.new-layout')

@section('title', 'Maximize Your Business Profits with Our Tax Credit Services')

@section('meta_description',
    'Unlock significant tax savings with our expert tax credit services. We specialize in
    helping businesses claim maximum refunds for Employee Retention Tax Credit (ERTC), Research and Development (R&D) Tax
    Credit, and more. Our team of professionals will assess your eligibility, prepare and file your claim, and ensure you
    receive the maximum allowable credit.')

@section('meta_keywords',
    'tax credit services, employee retention tax credit, ertc, research and development tax
    credit, r&d tax credit, tax refundt, ax savings, business tax credits, tax credit claim, tax credit experts, tax credit
    consulting')

    @push('top_css')
<style>
            .tc-page-banner {
                background: url("./assets/images/service-images/tax-credit-banner.webp");
                background-position: center;
                background-size: cover;
                background-repeat: no-repeat;
            }

            .cmib-page-banner-mobile {
                background: url("./assets/images/service-images/capital-markets-investment-banking-banner-mobile.webp");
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

            .bsgi-page-title {
                padding: 17.37rem 0rem 12.5rem 0rem;
            }
        </style>
    @endpush

@section('content')
    <x-web.page-banner desktop-image="./assets/images/service-images/tax-credit-banner.webp" headline="TC"
        subheadline="Tax Credit" />

    <div class="mobile-space d-none d-sm-block d-md-block d-lg-none"></div>

    <section class="service-lp-tab mobile_display_none">
        <div class="container ">
            <div class="row">
                <div class="col-lg-10">
                    <div class="service-tabs-box">
                        <a href="#overview" class="tab-btn page-nav">Overview</a>
                        <a href="#explore" class="tab-btn page-nav">Explore Capabilities</a>
                        <a href="#deep-blog" class="tab-btn page-nav">Blogs - Deep Insights</a>
                        <a href="#awards" class="tab-btn page-nav">Awards</a>
                        <a href="#team-members" class="tab-btn page-nav">Team Members</a>

                    </div>
                </div>

                <div class="col-lg-2">
                    <div class="sticky-share-box">
                        <div class="share-button-container">
                            <button class="share-button" onclick="toggleShareOptions()">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none">
                                    <g clip-path="url(#clip0_1869_253)">
                                        <path
                                            d="M18 16.08C17.24 16.08 16.56 16.38 16.04 16.85L8.91 12.7C8.96 12.47 9 12.24 9 12C9 11.76 8.96 11.53 8.91 11.3L15.96 7.19C16.5 7.69 17.21 8 18 8C19.66 8 21 6.66 21 5C21 3.34 19.66 2 18 2C16.34 2 15 3.34 15 5C15 5.24 15.04 5.47 15.09 5.7L8.04 9.81C7.5 9.31 6.79 9 6 9C4.34 9 3 10.34 3 12C3 13.66 4.34 15 6 15C6.79 15 7.5 14.69 8.04 14.19L15.16 18.35C15.11 18.56 15.08 18.78 15.08 19C15.08 20.61 16.39 21.92 18 21.92C19.61 21.92 20.92 20.61 20.92 19C20.92 17.39 19.61 16.08 18 16.08Z"
                                            fill="#323232" />
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_1869_253">
                                            <rect width="24" height="24" fill="white" />
                                        </clipPath>
                                    </defs>
                                </svg>
                            </button>

                            <div class="social-share-options" id="shareOptions">
                                <a href="#" target="_blank" rel="noopener noreferrer" class="facebook"
                                    aria-label="Share on Facebook">
                                    <i class="fa-brands fa-facebook"></i>
                                </a>
                                <a href="#" target="_blank" rel="noopener noreferrer" class="twitter"
                                    aria-label="Share on Twitter">
                                    <i class="fa-brands fa-twitter"></i>
                                </a>
                                <a href="#" target="_blank" rel="noopener noreferrer" class="linkedin"
                                    aria-label="Share on LinkedIn">
                                    <i class="fa-brands fa-linkedin"></i>
                                </a>
                            </div>


                        </div>
                        <button class="bookmark-button" onclick="bookmarkPage()">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none">
                                <g clip-path="url(#clip0_1881_636)">
                                    <path
                                        d="M17 3H7C5.9 3 5.01 3.9 5.01 5L5 21L12 18L19 21V5C19 3.9 18.1 3 17 3ZM17 18L12 15.82L7 18V5H17V18Z"
                                        fill="#323232" />
                                </g>
                                <defs>
                                    <clipPath id="clip0_1881_636">
                                        <rect width="24" height="24" fill="white" />
                                    </clipPath>
                                </defs>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="spacing mobile_display_none"></div>


    <div class="container section" id="overview">
        <div class="row">
            <div class="col-md-6">
                <div class="service-overview-image">
                    <img src="./assets/images/service-images/Donat.gif" alt="overview">
                </div>
            </div>

            <div class="col-md-6">
                <div class="service-overview-content">
                    <h1>
                        <span class="new-color heading-1-bold">Overview</span>
                    </h1>
                    <h2 class="heading-4">Tax Credits</h2>
                    <p class="body-text-1">At Occams Advisory, we specialize in maximizing your business’s tax credits,
                        enabling substantial federal tax savings for activities that drive growth and innovation. Our expert
                        team offers comprehensive guidance, ensuring you capture every eligible credit while adhering to all
                        federal regulations.
                    </p>
                    <br>
                    <p class="body-text-1">We provide specialized services including R&D Tax Credits, Employee Retention
                        Credit (ERC) portfolio acquisitions and management, and Cost Segregation to optimize your tax
                        position and support your business objectives. Our tax credit solutions deliver guaranteed
                        valuations, full IRS compliance and follow-up, and a seamless, hands-off process so you can focus on
                        your next chapter.
                    </p>
                    <br>
                    <p class="body-text-1">Partner with Occams Advisory to leverage all available federal incentives,
                        accelerate your growth, and secure your financial future.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="mobile-space"></div>

    <section class="section" id="explore">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="more-under-bsgi">
                        <h1>
                            <span class="new-color heading-3">Explore Capabilities</span>
                            <p class="caption-2">Unlock significant savings and boost your business with Occams. We help you
                                navigate and
                                optimize tax credits, allowing you to reinvest in growth and innovation. Partner with us for
                                lasting financial success.</p>
                        </h1>
                    </div>
                </div>
            </div>
        </div>

        {{-- <div class="mobile-space"></div> --}}


        <div class="container">
            <div class="row">

                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="service-explore-box">
                        <h1 class="subheadline_medium">Employee Retention Credit (ERC)</h1>

                        <p class="body-text-1">The Employee Retention Credit (ERC) is a tax credit designed to encourage
                            businesses to keep
                            employees on their payroll during the pandemic. It provides financial relief to businesses by
                            covering the wages paid to employees. <br><br></p>

                        <a href="{{ url('employee-retention-tax-credits') }}" target="_blank" class="orange_button"><span
                                class="btn-text-orange cta-font">Read More<i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="service-explore-box">
                        <h1 class="subheadline_medium">Research & Development Tax Credit</h1>

                        <p class="body-text-1">The R&D Tax Credit incentivises innovation by allowing businesses to reduce
                            tax liability for research expenditures. It promotes technological advancements,
                            economic growth, & competitiveness, benefiting companies & enabling R&D.</p>

                        <a href="{{ url('research-and-development') }}" target="_blank" class="orange_button"><span
                                class="btn-text-orange cta-font">Read More<i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="service-explore-box">
                        <h1 class="subheadline_medium">Tariff Refund Program (TRP)</h1>

                        <p class="body-text-1">TThe Supreme Court has ruled certain IEEPA-based tariffs unauthorized. If
                            your business imported goods, you may be eligible for a significant refund if the liquidation
                            entry is protested before its 180 day deadline</p>

                        <a href="{{ url('tariff-refunds-program') }}" target="_blank"
                            class="orange_button"><span class="btn-text-orange cta-font">Read More<i
                                    class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

            </div>
        </div>

    </section>

    <div class="mobile-space"></div>



    <section class="section" id="deep-blog">
        <x-web.deep-blog />
    </section>

    <!-- Awards Tab -->
    <section id="awards" class="section">
        <x-web.sticker />
    </section>

    <div class="mobile-space"></div>

    <section class="section" id="team-members">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="more-under-bsgi">
                        <h1>
                            <span class="new-color heading-3">Featured Team Members</span>
                            <p class="caption-2">Meet the experts who drive success at Occams Advisory. Their dedication
                                and expertise empower
                                our clients every day.</p>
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
                    <a href="" class="read-more-cta cta-font" data-toggle="modal" data-target="#david"> Read More
                    </a>
                </div>

                <div class="col-md-4 new-teams-box image-box-details" data-aos="fade-up" data-aos-duration="1000">
                    <img src="https://www.occamsadvisory.com/assets/images/Vardhman-Shah.webp" alt="Vardhaman Shah"
                        class="img-fluid">
                    <div class="detail-box">
                        <h4 class="heading-4">Vardhman Shah</h4>
                        <p class="subheadline_medium">COO (Chief Operating Officer)</p>
                    </div>
                    <a href="" data-toggle="modal" data-target="#vardhman" class="read-more-cta cta-font"> Read
                        More </a>
                </div>

                <div class="col-md-4 new-teams-box image-box-details" data-aos="fade-up" data-aos-duration="1000">
                    <img src="https://www.occamsadvisory.com/uploads/authors/author-10/CQfTGyogDeDqGzn2KhxZsKBRv62FMZ3svVwrkqfv.webp"
                        alt="Llajaira Soto" class="">
                    <div class="detail-box">
                        <h4 class="heading-4">Llajaira Soto</h4>
                        <p class="subheadline_medium">AVP - Client Success</p>
                    </div>
                    <a href="" data-toggle="modal" data-target="#llajaira" class="read-more-cta cta-font"> Read
                        More </a>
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
@endpush
