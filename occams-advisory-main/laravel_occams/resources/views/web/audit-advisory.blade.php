@extends('layouts.new-layout')

@section('title', 'Comprehensive ERC Audit Advisory Services - Stay Compliant with Occams')

@section('meta_description',
    'Expert ERC Audit Advisory services to navigate the complexities of Employee Retention
    Credit compliance. Discover how Occams can help your business avoid fraud, meet IRS requirements, and maximize your ERC
    benefits with our specialized audit support and in-depth eligibility assessments.')

@section('meta_keywords',
    'ERC Audit Advisory, Employee Retention Credit Services, Tax Compliance Solutions, IRS Audit
    Support, Fraud Prevention in ERC, ERC Eligibility Assessment, Business Tax Advisory, Occams Audit Services, Payroll Tax
    Credit Consultation, Corporate Tax Compliance Strategies')

    @push('top_css')
        <style>
            .talk_expert_img img {
                border-radius: 50%;
            }

            .slider_slick-team img {
                border-radius: 50%;
            }

            @media screen and (min-width:700px) and (max-width:1330px) {
                .audit-advisory-section-space {
                    width: 100% !important;
                    padding: 60px 0px 35px 0px !important;

                }

                .audit-section-image img {
                    height: 270px !important;
                    width: 450px !important;
                }
            }
        </style>
    @endpush

@section('content')
    <section class="audit-banner">
        <div class="container ">
            <div class="row mx-auto">
                <div class="col-md-6 audit-heading">
                    <h1>ERC Audit Advisory For 2024</h1>

                    <div class="audit-heading-btn mt-4">

                        <a href="#talk_to_us" class="apponmt-btn-white"
                            style="    background-color: unset !important;
                            font-family: unset !important;
                            color: white !important;
                            border: 2px solid white !important;">
                            <span class="btn-text-apponmt">Book Free Consultation<i class="fas fa-arrow-right"></i></span>
                        </a>
                    </div>
                </div>
                <div class="col-md-6 audit-step-form">
                    <x-forms.audit-tax />
                </div>
            </div>
        </div>
    </section>

    <div class="spacing"></div>

    <div class="container">
        <div class="row mx-auto audit-advisory-section-space audit-occmas-section">
            <div class="col-md-6 audit-section-image">
                <img src="https://occamsadvisory.com/blog/wp-content/uploads/2024/01/shutterstock_2145063073.webp"
                    alt="audit-image-1">
            </div>
            <div class="col-md-6 audit-advisory-section">
                <h1>Occams ERC Audit Advisory:</h1>
                <p>
                    Our ERC Audit Advisory includes leading risk management strategies and processes Occams deploys to
                    manage the risk that either an ineligible employer has claimed ERC, or the amounts claimed are not per
                    the guidance provided by lawmakers and the program’s agent IRS. In recognition of the extraordinary
                    challenges faced by ERC advisory service providers, Occams has developed for all ERC claimants,
                    expertise directly related to the response to, and managing various ERC audit risks up to the tax court.
                </p>
            </div>
        </div>
    </div>

    <div class="spacing"></div>

    <div class="container">
        <div class="row">
            <div class="col-md-12 audit-scope-section">
                <h1>Scope of Audit Advisory:</h1>
                <p>We will be offering specifically trained research analysts, and subject matter specialists dedicated to
                    the ERC Program. Our services will include:</p>
            </div>
        </div>
        <div class="row audit-advisory-section-space">
            <div class="col-md-6 audit-scope-image">
                <img src="https://occamsadvisory.com/blog/wp-content/uploads/2024/01/shutterstock_1516328117.webp"
                    alt="audit-img" class="img-fluid">
            </div>
            <div class="col-md-6 audit-scope-list">
                <ol>
                    <li>Review of ERC computations, including adjustments of PPP loan/s (if applicable), exclusion of
                        majority owners’ family members’ payroll from ERC eligible payroll, and all other statutory
                        adjustments</li>
                    <li>Preliminary assessment of eligibility based on criteria as available under the Program</li>
                    <li>Conduct detailed interview with You to establish ERC eligibility and compilation of metrics as
                        evidence for eligibility</li>
                    <li>Extending audit support for the maximum period of potential audit by
                        IRS</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="spacing"></div>

    <div class="container talk_expert">
        <div class="row">
            <div class="col-md-6  text-left">
                <div class="talk_expert_text">
                    <h1 class="erc-blue-clr">Talk with our</h1>
                    <h2 class="erc-orange-clr">Tax Experts today!</h2>
                    <p>Payroll providers and other professionals do not have the time to dive into the legislation and
                        other
                        moving parts of the ERC program. That is why we put together a team of dedicated tax
                        professionals
                        who can work with business owners and financial officers to ensure you receive the maximum
                        benefit
                        from this important, but often misunderstood relief program.</p>
                    <p>So, even if you already got an opinion from another tax professional, we encourage you to spend
                        15
                        minutes with our team for trusted due diligence on your eligibility for ERC and why you may be
                        entitled even if you did not experience a drop in revenue.</p>
                    <div class="pt-3 mobile-align-address">
                        <!-- <a href="#book_free"><button class="book_free_btn"> Book Free Consultation<i
                                                                        class="fas fa-arrow-right"></i></button></a> -->
                        <a href="#talk_to_us" class="apponmt-btn-white book-free-transp"><span class="btn-text-apponmt">Book
                                Free
                                Consultation<i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mobile_display_none left-space-expert talk_expert_img">
                <div class="row">
                    <div class="col-md-6 text-center">
                        <img src="https://occamsadvisory.com/blog/wp-content/uploads/2024/04/Anupan-Stayasheel_1.webp"
                            alt=" Anupam Satyasheel" width="150" height="150" class="img-fluid">
                        <a href="https://www.linkedin.com/in/anupamsatyasheel/" target="_blank">
                            <p><i class="fa-brands fa-linkedin"></i> Anupam Satyasheel <br>Founder</p>
                        </a>
                    </div>
                    <div class="col-md-6 text-center">
                        <img src="https://occamsadvisory.com/blog/wp-content/uploads/2024/04/Occams-Day-1-Westin-9-copy_1.webp"
                            alt="David King" width="150" height="150" class="img-fluid">
                        <a href="https://www.linkedin.com/in/thekingconsulting/" target="_blank">
                            <p><i class="fa-brands fa-linkedin"></i> David King <br>Deputy CEO</p>
                        </a>
                    </div>
                    <div class="col-md-6 text-center">
                        <img src="https://occamsadvisory.com/blog/wp-content/uploads/2024/04/Occams-Day-1-Westin-12-copy_1.webp"
                            alt="Maria Antonia" width="150" height="150" class="img-fluid">
                        <a href="https://www.linkedin.com/in/joshwestfall/" target="_blank">
                            <p><i class="fa-brands fa-linkedin"></i> Josh Westfall<br>Chief Revenue Officer – Tax Advisory
                            </p>
                        </a>
                    </div>
                    <div class="col-md-6 text-center">
                        <img src="https://occamsadvisory.com/blog/wp-content/uploads/2024/04/Occams-Day-1-Westin-18-copy_1.webp"
                            alt="Amber" width="150" height="150" class="img-fluid">
                        <a href="https://www.linkedin.com/in/amberekellogg/" target="_blank">
                            <p><i class="fa-brands fa-linkedin"></i> Amber E Kellogg<br>VP - Affiliate Origination &
                                Management</p>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-xs-12 mobile_display_block pt-4">
                <div class="row">
                    <div class="slider_slick-team col-md-12">
                        <div class="slide text-left">
                            <img src="https://occamsadvisory.com/blog/wp-content/uploads/2024/04/Anupan-Stayasheel_1.webp"
                                alt=" Anupam Satyasheel" height="150" class="mx-auto">
                            <a href="https://www.linkedin.com/in/anupamsatyasheel/" target="_blank">
                                <p><i class="fa-brands fa-linkedin"></i> Anupam Satyasheel <br>Founder</p>
                            </a>
                        </div>
                        <div class="slide text-left">
                            <img src="https://occamsadvisory.com/blog/wp-content/uploads/2024/04/Occams-Day-1-Westin-9-copy_1.webp"
                                alt="David King" height="150" class="mx-auto">
                            <a href="https://www.linkedin.com/in/thekingconsulting/" target="_blank">
                                <p><i class="fa-brands fa-linkedin"></i> David King <br>Deputy CEO</p>
                            </a>
                        </div>
                        <div class="slide text-left">
                            <img src="https://occamsadvisory.com/blog/wp-content/uploads/2024/04/Occams-Day-1-Westin-12-copy_1.webp"
                                alt="Maria Antonia" height="150" class="mx-auto">
                            <a href="https://www.linkedin.com/in/joshwestfall/" target="_blank">
                                <p><i class="fa-brands fa-linkedin"></i> Josh Westfall <br>Chief Revenue Officer – Tax
                                    Advisory</p>
                            </a>
                        </div>
                        <div class="slide text-left">
                            <img src="https://occamsadvisory.com/blog/wp-content/uploads/2024/04/Occams-Day-1-Westin-18-copy_1.webp"
                                alt="Rajat Garg" height="150" class="mx-auto">
                            <a href="https://www.linkedin.com/in/amberekellogg/" target="_blank">
                                <p><i class="fa-brands fa-linkedin"></i> Amber E Kellogg<br>VP - Affiliate Origination &
                                    Management</p>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="spacing"></div>

    <div class="container" id="talk_to_us">
        <div class="row">
            <div class="col-md-12 book-a-free text-center home-globally">
                <h1 data-aos="zoom-in-up" data-aos-duration="1000"><span class="text_line book_txt">BOOK</span> <br>
                    <span class="free_const_txt">A Free
                        Consultation</span>
                </h1>
                <p class="para_cal" data-aos="zoom-in-down" data-aos-duration="1000">Book a no-obligation 15-minute
                    consult and join thousands of other<br> business that we are helping qualify for the program.</p>
            </div>
            <iframe src="https://calendly.com/occams-connect1/30-minute-free-consultation-clone" width="320px"
                height="720px" frameborder="0" style=" border-radius: 22px;"></iframe>
        </div>
    </div>

    <div class="spacing"></div>

    <x-web.sticker />

    <div class="spacing"></div>

    {{-- trust pilot client testimonial section  --}}

    <div class="container">
        <div class="row">
            <div class="col-md-12 the-occams-way text-center home-globally">
                <h1 data-aos="zoom-in-up" data-aos-duration="1000"><span class="text_line client_text"
                        style="">Clients</span> <br>
                    <span class="testimonials_txt" style="">Testimonials</span>
                </h1>
            </div>
        </div>
    </div>

    <div class="container mt-2 mb-5">
        <div class="row">
            <div class="col-md-6" style="text-align: right;padding-right: 50px;"><img
                    src="assets/images/handsome-businessman-suit-glasses-cross-arms-chest-look.png"></div>
            <div class="col-md-4" style="    padding-left: 30px;">
                <!-- TrustBox widget - Mini Carousel -->
                <div class="trustpilot-widget" data-locale="en-US" data-template-id="539ad0ffdec7e10e686debd7"
                    data-businessunit-id="6463bb841c5698bd36af7c3f" data-style-height="350px" data-style-width="100%"
                    data-theme="light" data-stars="1,2,3,4,5" data-review-languages="en">
                    <a href="https://www.trustpilot.com/review/occamsadvisory.com" target="_blank"
                        rel="noopener">Trustpilot</a>
                </div>
                <!-- End TrustBox widget -->
            </div>
        </div>
    </div>

    <div class="spacing"></div>

    {{-- blog section  --}}

    <div class="container">
        <div class="row">
            <div class="col-md-12 the-occams-way text-center home-globally">
                <h1 data-aos="zoom-in-up" data-aos-duration="1000"><span class="text_line blog_txt">BLOG</span> <br>
                    <span class="testimonials_txt">Deep Insights</span>
                </h1>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-md-4 deep_card_block">
                <div class="deep_card">
                    <img class="card-img-top"
                        src="https://occamsadvisory.com/blog/wp-content/uploads/2023/10/1080x675_V3.webp"
                        alt="Card image cap">
                    <div class="deepin_body">
                        <h5 class="card-title">Occams ERC Audit Advisory: Mitigating Risks and Ensuring Compliance</h5>
                        <div class="et_pb_divider_internal_deepblog"></div>
                        <p class="card-text">The Employee Retention Credit (ERC) has been a lifeline for many businesses
                            during the COVID-19 pandemic. However, the complexity of the ERC program and the recent surge in
                            fraudulent claims have made ERC claimants and recipients at high risk of audits.</p>
                        <div class="text-center deep_btn_1">
                            <a href="https://occamsadvisory.com/blog/erc-audit-advisory/" target="_blank"
                                class="orange_button"><span class="btn-text-orange">Read More<i
                                        class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 deep_card_block">
                <div class="deep_card">
                    <img class="card-img-top"
                        src="https://occamsadvisory.com/blog/wp-content/uploads/2023/12/1080x675-1.jpg"
                        alt="Card image cap">
                    <div class="deepin_body">
                        <h5 class="card-title">From Panic to Poise: Unraveling the Mystery of the IRS Audit (and Winning)
                        </h5>
                        <div class="et_pb_divider_internal_deepblog"></div>
                        <p class="card-text">The dreaded IRS audits. It’s enough to send shivers down anyone’s spine.
                            Images of mountains of paperwork, confusing jargon, and stern-faced agents flash before our
                            eyes. But fear not, taxpayers! An audit doesn’t have to be a nightmare. With the right...</p>
                        <div class="text-center deep_btn_2">
                            <a href="https://occamsadvisory.com/blog/irs-erc-audit-tips/" target="_blank"
                                class="orange_button"><span class="btn-text-orange">Read More<i
                                        class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 deep_card_block">
                <div class="deep_card">
                    <img class="card-img-top"
                        src="https://occamsadvisory.com/blog/wp-content/uploads/2023/11/1080x675_V7.webp"
                        alt="Card image cap">
                    <div class="deepin_body">
                        <h5 class="card-title">Sleepless Nights from Your ERC Claim? Occams Advisory’s Tax Wizards Expose
                            Hidden Audit Dangers</h5>
                        <div class="et_pb_divider_internal_deepblog"></div>
                        <p class="card-text">The hangover from the pandemic lingers. Your business survived but claiming
                            the Employee Retention Credit (ERC) left you with an uneasy feeling. Was everything filed
                            correctly? Did you miss a crucial detail? Don’t toss and turn – Occams Advisory, your
                            tax-wielding...</p>
                        <div class="text-center deep_btn_3">
                            <a href="https://occamsadvisory.com/blog/magical-erc-audit-advisory/" target="_blank"
                                class="orange_button"><span class="btn-text-orange">Read More<i
                                        class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-end">
                <a href="https://occamsadvisory.com/blog/" target="_blank">Browse All</a>
            </div>
        </div>
    </div>

    <div class="spacing"></div>

@stop

@push('bottom_script')
    <script>
        window.onload = function() {
            $('.slider_slick').slick({
                autoplay: true,
                autoplaySpeed: 1500,
                arrows: false,
                prevArrow: '<button type="button" class="slick-prev"></button>',
                nextArrow: '<button type="button" class="slick-next"></button>',
                centerMode: false,
                slidesToShow: 3,
                slidesToScroll: 1,
                responsive: [{
                        breakpoint: 1024,
                        settings: {
                            slidesToShow: 3,
                            slidesToScroll: 5
                        }
                    },
                    {
                        breakpoint: 800,
                        settings: {
                            slidesToShow: 2,
                            slidesToScroll: 4
                        }
                    },
                    {
                        breakpoint: 480,
                        settings: {
                            slidesToShow: 1,
                            slidesToScroll: 1
                        }
                    }

                ]
            });
            $('.slider_slick-team').slick({
                autoplay: true,
                autoplaySpeed: 1500,
                // centerMode: true,
                slidesToShow: 1,
                slidesToScroll: 1,
            });
        };
    </script>
@endpush
