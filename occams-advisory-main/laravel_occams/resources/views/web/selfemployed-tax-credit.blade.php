@extends('layouts.new-layout')

@section('title', "Maximizing Self-Employed Tax Credit: Occams Advisory's Guide for Pandemic Financial Relief")

@section('meta_description',
    'Explore how Occams Advisory is empowering self-employed individuals to maximize their
    financial relief during the COVID-19 pandemic by claiming the Self-Employed Tax Credit (SETC). Discover expert tax
    consultation services and strategies that can help you secure essential financial support and optimize tax benefits in
    these challenging times.')

@section('meta_keywords',
    'Self-Employed Tax Credit, SETC, Occams Advisory, COVID-19 tax relief, tax efficiency
    services, FFCRA, pandemic financial support, expert tax consultation for self-employed, maximize tax benefits, financial
    security during the pandemic.')

    @push('top_css')
        <style>
            .stc-banner {
                background: url("https://occamsadvisory.com/blog/wp-content/uploads/2024/03/shutterstock_520059280.webp");
                background-position: center;
                background-size: cover;
                background-repeat: no-repeat;

            }

            .stc-banner-head {
                padding: 50px 0px 70px 0px;
            }

            .stc-banner-head h1 {
                font-size: 46px;
                color: #FFFFFF;
                line-height: 69px;
            }

            .stc-banner-head p {
                color: #FFFFFF;
                font-size: 18px;
                letter-spacing: -0.18px;
                line-height: 27px;
            }

            .blue-button {
                background: white !important;
                color: #0087bd !important;
                border-radius: 12px !important;
            }

            .stc-about h1 {
                font-size: 28px;
                color: #1758A8;
                line-height: 50px;
                text-align: center;
                font-weight: 600;
            }

            .stc-about p {
                font-size: 16px;
                color: #343434;
                line-height: 22px;
                text-align: center;
            }

            .stc-why h1 {
                color: #1758A8;
                font-size: 28px;
                line-height: 50px;
                font-weight: 600;
                padding: 20px 0px 0px 0px;
                text-align: center;

            }

            .stc-why-grid {
                display: flex;
                align-items: center;
                justify-content: space-between;
            }

            .stc-card h1 {
                color: #FF6A00;
                font-size: 24px;
                line-height: 50px;
                text-align: left;
                font-weight: 600;
            }

            .stc-card p {
                color: #343434;
                font-size: 16px;
                line-height: 26px;
                text-align: left;
                font-weight: 100;
            }

            .stc-card-text p {
                color: #343434;
                font-size: 16px;
                line-height: 26px;
                text-align: center;
                font-weight: 100;
            }

            .stc-card-text h1 {
                color: #FF6A00;
                font-size: 24px;
                line-height: 50px;
                text-align: center;
                font-weight: 600;
            }

            .stc-why-grid img {
                border-radius: 12px;
            }

            .elig-card {
                border-radius: 10px;
                border: 2px solid #1758A8;
                width: 410px;
                display: flex;
                justify-content: center;
                align-items: center;
                height: 101px;
                gap: 10px;
            }

            .elig-card img {
                height: 32px;
            }

            .elig-card-sect {
                display: flex;
                justify-content: space-between;
                grid-row-gap: 40px;

            }

            .talk_expert_img img {
                border-radius: 50%;
            }

            .spacing {
                padding: 20px 0px;
            }

            /* Mobile responsive css  */

            @media screen and (min-width:0px) and (max-width:500px) {
                .stc-banner-head {
                    padding: 50px 0px 70px 10px !important;
                }

                .stc-banner-head h1 {
                    font-size: 40px !important;
                    color: #FFFFFF;
                    line-height: 50px !important;
                }

                .spacing {
                    padding: 20px 0px !important;
                }

                .stc-card h1 {
                    font-size: 23px !important;
                    line-height: 32px !important;
                    padding-top: 14px !important;
                }

                .elig-card {
                    width: 370px !important;
                }

                .elig-card-sect {
                    justify-content: center !important;
                }

                .talk_expert_mob_img img {
                    border-radius: 50%;
                }



            }
        </style>
    @endpush

@section('content')
    <section class="stc-banner">
        <div class="container">
            <div class="row">
                <div class="col-md-12 stc-banner-head">
                    <div>
                        <h1>Self- Employed Tax Credit (SETC)</h1>
                        <p>Get Up to $32,220 as a Tax-Free SETC Refund Check</p>
                    </div>
                    <div>
                        <a style="font-weight: 500 !important;" href="#" target="_blank" class="blue-button"><span
                                class="btn-text">Qualify in minutes<i class="fas fa-arrow-right"></i></span></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="spacing"></div>

    <div class="container" data-aos="fade-up" data-aos-duration="700">
        <div class="row">
            <div class="col-md-12 stc-about">
                <h1>WHAT IS SETC?</h1>
                <p>Each year the U.S. government provides billions of dollars to innovative businesses <br> for developing
                    and
                    improving technologies, products, and processes.</p>
            </div>
        </div>
    </div>


    <div class="container" data-aos="fade-up" data-aos-duration="1000">
        <div class="row">
            <div class="col-md-12 stc-why">
                <h1>IF YOU HAD TO MISS DAY OF WORK BECAUSE</h1>
            </div>
        </div>
    </div>

    <div class="spacing"></div>

    <div class="container">
        <div class="row stc-why-grid">
            <div class="col-md-6" data-aos="fade-up" data-aos-duration="800" data-aos-delay="">
                <img src="https://occamsadvisory.com/blog/wp-content/uploads/2024/03/shutterstock_1861441990.webp"
                    alt="" class="img-fluid">
            </div>
            <div class="col-md-6 stc-card" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
                <h1>You had symptoms</h1>
                <p>You had COVID-19 symptoms, COVID-19 related illness, had COVID-19, were told to quarantine because of
                    government orders, took time off for COVID-19 vaccination appointments, experienced side effects from
                    the COVID-19 vaccines, or were exposed to or affected by COVID-19.</p>
            </div>
        </div>
    </div>

    <div class="spacing"></div>

    <div class="container">
        <div class="row stc-why-grid">
            <div class="col-md-6 col-xs-12 stc-card" data-aos="fade-up" data-aos-duration="800" data-aos-delay="">
                <h1>You had to care for someone else</h1>
                <p>You had to care for someone (a friend, a neighbor, or relative) who had COVID-19 symptoms, had COVID-19
                    related illness, had COVID-19, were told to quarantine because of government orders, took them to their
                    vaccine appointments, had to care for them due to the side effects from COVID-19 vaccines, or were
                    exposed to or affected by COVID-19.</p>
            </div>
            <div class="col-md-6 col-xs-12" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
                <img src="https://occamsadvisory.com/blog/wp-content/uploads/2024/03/shutterstock_1715816440.webp"
                    alt="" class="img-fluid">
            </div>
        </div>
    </div>

    <div class="spacing"></div>

    <div class="container">
        <div class="row stc-why-grid">
            <div class="col-md-6 col-xs-12" data-aos="fade-up" data-aos-duration="800" data-aos-delay="">
                <img src="https://occamsadvisory.com/blog/wp-content/uploads/2024/03/shutterstock_1920335810.webp"
                    alt="" class="img-fluid">
            </div>
            <div class="col-md-6 col-xs-12 stc-card" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
                <h1>You had to care for your child / children</h1>
                <p>You had to care for a child or children (under the age of 18) whose school or childcare closed or moved
                    to remote/virtual learning due to COVID-19, were sick with COVID-19 at home, took them to their vaccine
                    appointments, had to care for them due to the side effects from COVID-19 vaccines, were advised to
                    quarantine due to COVID-19, or were exposed to or affected by COVID-19.</p>
            </div>
        </div>
    </div>

    <div class="spacing"></div>

    <div class="container mt-4 mb-3" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="">
        <div class="row">
            <div class="col-md-12  stc-about">
                <h1>ARE YOU ELIGIBLE?</h1>
            </div>
        </div>
    </div>

    <div class="container" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="">
        <div class="row">
            <div class="col-md-12  stc-card-text">
                <h1>Who Qualifies for SETC?</h1>
                <p class="">All Individuals with Non-W2 Income Qualify.</p>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row elig-card-sect">
            <div class="col-md-4  elig-card" data-aos="fade-up" data-aos-duration="800" data-aos-delay="">
                <img src="./assets/images/check-box.png" alt="">
                <h6>Self Employed</h6>
            </div>

            <div class="col-md-4  elig-card" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
                <img src="./assets/images/check-box.png" alt="">
                <h6>1099 Contractors</h6>
            </div>

            <div class="col-md-4  elig-card" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="300">
                <img src="./assets/images/check-box.png" alt="">
                <h6>Sole Proprietors</h6>
            </div>

            <div class="col-md-4  elig-card" data-aos="fade-up" data-aos-duration="800" data-aos-delay="">
                <img src="./assets/images/check-box.png" alt="">
                <h6>Single Member LLC</h6>
            </div>

            <div class="col-md-4  elig-card" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
                <img src="./assets/images/check-box.png" alt="">
                <h6>Filed Schedule C or SE</h6>
            </div>

            <div class="col-md-4  elig-card" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="300">
                <img src="./assets/images/check-box.png" alt="">
                <h6>Self-Employed Couples <br> who filed jointly</h6>
            </div>
        </div>
    </div>

    <div class="spacing"></div>

    <div class="container">
        <div class="row stc-why-grid">
            <div class="col-md-6 col-xs-12 stc-card" data-aos="fade-up" data-aos-duration="800" data-aos-delay="">

                <p>Do you fall into one of these categories? Great! 90% of those mentioned above who had to take time off
                    work in 2020 or 2021 due to COVID-related circumstances qualify for the SETC refund. If you are one of
                    those who qualify.</p>

                <p> You could receive up to $32,220 for individuals and $64,440 for couples who filed
                    jointly.</p>
            </div>
            <div class="col-md-6 col-xs-12" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
                <img src="https://occamsadvisory.com/blog/wp-content/uploads/2024/03/shutterstock_2349830655.webp"
                    alt="" class="img-fluid">
            </div>
        </div>
    </div>

    <div class="spacing"></div>

    <div class="container talk_expert" data-aos="fade-up" data-aos-duration="1000">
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

                        <a href="#talk_to_us" class="apponmt-btn-white book-free-transp"><span
                                class="btn-text-apponmt">Book
                                Free
                                Consultation<i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mobile_display_none left-space-expert talk_expert_img">
                <div class="row">
                    <div class="col-md-6 text-center">
                        <img src="https://occamsadvisory.com/assets/images/Anupam-Satyashel-1.webp"
                            alt=" Anupam Satyasheel" width="150" height="150" class="img-fluid">
                        <a href="https://www.linkedin.com/in/anupamsatyasheel/" target="_blank">
                            <p><i class="fa-brands fa-linkedin"></i> Anupam Satyasheel <br>Founder</p>
                        </a>
                    </div>
                    <div class="col-md-6 text-center">
                        <img src="https://occamsadvisory.com/assets/images/david-king-slider.webp" alt="David King"
                            width="150" height="150" class="img-fluid">
                        <a href="https://www.linkedin.com/in/thekingconsulting/" target="_blank">
                            <p><i class="fa-brands fa-linkedin"></i> David King <br>Deputy CEO</p>
                        </a>
                    </div>
                    <div class="col-md-6 text-center">
                        <img src="https://occamsadvisory.com/assets/images/josh-slider.webp" alt="Maria Antonia"
                            width="150" height="150" class="img-fluid">
                        <a href="https://www.linkedin.com/in/joshwestfall/" target="_blank">
                            <p><i class="fa-brands fa-linkedin"></i> Josh Westfall<br>Chief Revenue Officer – Tax Advisory
                            </p>
                        </a>
                    </div>
                    <div class="col-md-6 text-center">
                        <img src="https://occamsadvisory.com/assets/images/john-slider.webp" alt="Rajat Garg"
                            width="150" height="150" class="img-fluid">
                        <a href="https://www.linkedin.com/in/john-bruner/" target="_blank">
                            <p><i class="fa-brands fa-linkedin"></i> John Bruner<br>VP - Tax Advisory</p>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-xs-12 mobile_display_block pt-4">
                <div class="row">
                    <div class="slider_slick-team talk_expert_mob_img col-md-12">
                        <div class="slide text-left">
                            <img src="https://occamsadvisory.com/assets/images/Anupam-Satyashel-1.webp"
                                alt=" Anupam Satyasheel" height="150" class="mx-auto">
                            <a href="https://www.linkedin.com/in/anupamsatyasheel/" target="_blank">
                                <p><i class="fa-brands fa-linkedin"></i> Anupam Satyasheel <br>Founder</p>
                            </a>
                        </div>
                        <div class="slide text-left">
                            <img src="https://occamsadvisory.com/assets/images/david-king-slider.webp" alt="David King"
                                height="150" class="mx-auto">
                            <a href="https://www.linkedin.com/in/thekingconsulting/" target="_blank">
                                <p><i class="fa-brands fa-linkedin"></i> David King <br>Deputy CEO</p>
                            </a>
                        </div>
                        <div class="slide text-left">
                            <img src="https://occamsadvisory.com/assets/images/josh-slider.webp" alt="Maria Antonia"
                                height="150" class="mx-auto">
                            <a href="https://www.linkedin.com/in/joshwestfall/" target="_blank">
                                <p><i class="fa-brands fa-linkedin"></i> Josh Westfall <br>Chief Revenue Officer – Tax
                                    Advisory</p>
                            </a>
                        </div>
                        <div class="slide text-left">
                            <img src="https://occamsadvisory.com/assets/images/john-slider.webp" alt="John"
                                height="150" class="mx-auto">
                            <a href="https://www.linkedin.com/in/john-bruner/" target="_blank">
                                <p><i class="fa-brands fa-linkedin"></i>John Bruner<br>VP - Tax Advisory</p>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="spacing"></div>
    <section>
        <div class="container mt-5 pt-5" id="sch_free_c">
            <div class="row">
                <div class="col-md-12 book-a-free text-center home-globally">
                    <h1><span class="text_line" style="font-size:24px; color:#ff6a00; font-weight:550;">BOOK</span> <br>
                        <span style="font-size:36px; color:#0087bd; line-height:0.9 !important;">A Free Consultation</span>
                    </h1>
                    <p class="para_cal" style="text-align:center;color: #afafaf; font-size: 14px;">Book a no-obligation
                        15-minute consult and
                        join <b>thousands of<br> other business</b> that we are helping qualify for the program</p>
                </div>
                <iframe src="https://calendly.com/occamsconnect/taxcredits-lp" width="320px" height="720px"
                    frameborder="0" style=" border-radius: 22px;"></iframe>
                <script type="text/javascript" src="https://assets.calendly.com/assets/external/widget.js" async></script>
            </div>
        </div>
    </section>

    <div class="spacing"></div>

    <x-web.sticker />

    <div class="spacing"></div>

    <div class="container">
        <div class="row">
            <div class="col-md-10 mx-auto the-occams-way text-center home-globally">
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
    <x-web.deep-blog />
    <div class="spacing"></div>

@stop

@push('bottom_script')
    <script>
        $(document).ready(function() {
            $('.slider_slick-team').slick({
                slidesToShow: 1,
                slidesToScroll: 1,
                autoplay: true,
                dots: true,
                arrows: true,
                prevArrow: '<button type="button" class="slick-prev"><i class="fa-solid fa-arrow-left"></i></button>',
                nextArrow: '<button type="button" class="slick-next custom-active"><i class="fa-solid fa-arrow-right"></i></button>',
                fade: true,
                cssEase: 'linear',
                // centerMode: true,
                // centerPadding: '25%',
                autoplaySpeed: 2000,

            });
        });
    </script>
@endpush
