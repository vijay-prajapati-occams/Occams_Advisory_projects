@extends('layouts.new-layout')

@section('title', 'Your Trusted Partner for Financial Advisory - Occams Advisory')

@section('meta_description',
    'Discover Occams Advisory, your trusted partner for comprehensive financial advisory,
    restructuring, tax planning, and due diligence services. Headquartered in Sarasota, Florida, we assist businesses of all
    sizes in achieving their financial and operational goals through our simplified problem-solving approach.')

@section('meta_keywords',
    'Occams Advisory, financial advisory, business restructuring, tax planning services, due
    diligence consultants, Sarasota-based firm, financial solutions, professional advisors, financial strategy, operational
    improvement')

    @push('top_css')
        {{-- transparent menu css  --}}
{{-- about page css  --}}
        <style>
            .about-us-banner {
                background-image: url("./assets/images/about-us-images/about-us-banner.webp");
                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;
            }

            .one-stop-image img {
                height: auto;
                width: 100%;
            }

            .one-stop-text p {
                color: #000000;

            }
        </style>

        <style type="text/css">
            .et_pb_column_10 {
                background-color: #ff6a00;
                border-radius: 30px 30px 30px 30px;
                overflow: hidden;
                padding-top: 41px;
                padding-right: 38px;
                padding-bottom: 41px;
                padding-left: 38px;
                margin: 20px 30px;
            }

            .et_pb_column_8 {
                background-color: #1dc577;
                border-radius: 30px 30px 30px 30px;
                overflow: hidden;
                padding-top: 41px;
                padding-right: 38px;
                padding-bottom: 41px;
                padding-left: 38px;
                margin: 20px 30px;
            }

            .et_pb_column_9 {
                background-color: #0087bd;
                border-radius: 30px 30px 30px 30px;
                overflow: hidden;
                padding-top: 41px;
                padding-right: 38px;
                padding-bottom: 41px;
                padding-left: 38px;
                margin: 20px 30px;
            }

            .et_pb_column {
                /*    width: 14.6667%;*/
                text-align: center;
                /*    margin-right: 38px;*/
            }

            .d-f {
                display: flex;
                width: 100%;
                justify-content: center;
            }

            .et_pb_image {
                text-align: center;
            }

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

            .click_btn {
                cursor: pointer;
                text-align: center;
                color: #fff;
                font-size: 11px;
                line-height: 16px;
            }

            .click_btn:hover {
                /* color: #0087bd !important; */
                scale: 1.2;
                transition: 0.3s all ease-in-out;
            }

            .disc_box {
                transition: all 1s ease-in-out;
            }


            .about-us-banner {
                background-image: url("./assets/images/about-us-images/about-us-banner.webp");
                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;
            }

            .one-stop-image img {
                height: auto;
                width: 100%;
            }

            .one-stop-text p {
                color: #000;

            }

            .awards-text-span span {
                font-family: inter-bold !important;
            }

            /* new chamges css  */

            .navi li a {
                font-weight: 600 !important;
            }

            .navi li button {
                font-weight: 600 !important;
            }
            .award-card-sticker h1 {

                padding-bottom: 10px !important;
            }

            .award-card-sticker h6 {

                padding-bottom: 10px !important;
            }

            .award-card-sticker p {

                color: #707070 !important;
            }
            .service-lp-tab a{
                padding: 1.5rem 0px 1rem 0px;
            }
            .share-button-container{
                top: 2px !important;
            }
            .bookmark-button {
                padding: 0px 20px 16px 0px !important;
            }

            .about_center_text p{

                color: #2e2e2e !important;
            }

            .about_tree h3{

                color: #2e2e2e !important;
            }

            .social-share-options a{
                padding: 10px !important;
            }
        </style>
    @endpush

@section('content')

    {{-- About Us Banner section  --}}

    <section class="about-us-banner">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="banner-title-box">
                        <h1 class="heading-2 ">About Us</h1>
                    </div>
                </div>
            </div>
        </div>
    </section>

<div class="mobile-space"></div>

    <section class="section" id="awards">
        <!-- Awards Tab -->
        <section id="awards" class="section">
            <x-web.sticker-test />
        </section>
    </section>

    <div class="mobile-space"></div>

    <section class="section" id="one-stop">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-12 col-sm-12">
                    <div class="one-stop-image">
                        <img src="https://www.occamsadvisory.com/assets/images/One%20Stop.gif" alt="one-stop">
                    </div>
                </div>
                <div class="col-lg-6 col-md-12 col-sm-12">
                    <div class="one-stop-text">
                        <h1>
                            <span class="new-color heading-3 text-green-700">One Stop Firm</span>
                        </h1>
                        <p class="body-text-1 ">Micro, small and medium enterprises (MSME's) have a clear and unmet need for a reliable one-stop
                            shop for business, financial & professional services. Occams Advisory was founded in 2012 to
                            meet this need as a one-stop firm that serves (MSME's) worldwide. We provide expert services
                            across three well-defined service-verticals: Business Services & Growth Incubation (BSGI),
                            Capital Markets & Investment Banking (CMIB), Financial Technology & Payment Solutions (FTPS)
                        </p>
                        <p class="body-text-1 ">We serve our clients as a trusted advisor and growth partner through their business
                            lifecycle. Through
                            the synergistic combination of Fortune 500 expertise, our own entrepreneurial
                            experience
                            and
                            a globally
                            diverse perspective, we deliver world class business and professional advisory to
                            businesses
                            and families.
                            We help entrepreneurs optimize their approach to their business by providing clarity
                            out
                            of
                            complexity
                            through customized and integrated solutions that drive long-term and sustainable
                            growth.
                            To
                            families we
                            offer a unique blend of financial and professional services that enable better
                            decision-making and lead to
                            consistently superior outcomes.</p>
                        <div class="about_btn_cntr">
                            <a href="schedule-a-free-consultation" target="_blank" class="blue-button">
                                <span class="btn-text cta-font">Get Started <i class="fas fa-arrow-right"></i>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="mobile-space"></div>

    <section class="section" id="mission">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-12 col-sm-12 d-block d-sm-block d-md-block d-lg-none">
                    <div class="one-stop-image">
                        <img src="https://www.occamsadvisory.com/assets/images/Mission.gif" alt="mission">
                    </div>
                </div>

                <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="one-stop-text">
                        <h1>
                            <span class="new-color heading-3">Mission & Values</span>
                        </h1>
                        <p class="body-text-1 ">Responsible and ethical business is our way of conducting business. We contribute to climate
                            change and environmental preservation. Our endeavor is to create positive changes to business
                            and society as a whole, with guidance from our values and principles. Commitment to responsible
                            business practices is invariably prioritized. We are building motivated teams by considering our
                            promises to collaboration, diversification, and inclusion. Our team has developed a successful
                            step-by-step process. We incorporate people with exceptional talents, abilities, and potential
                            into an environment which enhances personal growth to apex levels. Our success in attracting and
                            retaining high quality and diverse talent, is a reflection of our outreach to the global
                            societies in which we all live and work.
                        </p>
                        <p class="body-text-1 ">Founded in 2012, Occams Advisory has fulfilled an unmet need – the need for small
                            businesses to have
                            access to an affordable, one-stop shop for strategic advisory and functional
                            services.
                            Through the
                            founder’s own entrepreneurial experiences, as well as from client feedback, Occams
                            Advisory was created,
                            from day one, to serve the small business market by addressing the most pressing
                            needs
                            of entrepreneurs.
                            <br><br>
                            Our name is inspired by the principle of Occams Razor, propounded by William of
                            Occam
                            (1288-1348 AD), an
                            English Franciscan friar and scholastic philosopher. Occams Razor is a line of
                            reasoning
                            that says the
                            simplest answer is often correct. Occams Advisory uses this spirit of
                            problem-solving to
                            provide simple
                            solutions to complex problems, focusing on tangible results, measurable impact and
                            continuous
                            improvement.
                        </p>


                        <div class="about_btn_cntr">
                            <a href="schedule-a-free-consultation" target="_blank" class="blue-button">
                                <span class="btn-text cta-font">Get Started <i class="fas fa-arrow-right"></i>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="mobile-space"></div>

    <section class="section" id="our-philosophies">

        <div class="container pt-3" id="our_philo">
            <div class="row">
                <div class="about_our col-lg-12 text-center">
                    <h1 class="heading-3 " data-aos="zoom-in-down" data-aos-duration="1000" style="overflow:hidden;"><span
                            class="new-color">Our Philosophies</span></h1>
                </div>
            </div>
        </div>

        <div class="container">
            <div class="row">
                <div class="about_center_image col-lg-12 text-center mb-5">
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/05/Circels_V2.gif"
                        class="mx-auto image_responsive_custom" alt="group 5768">
                </div>
                <div class="about_center_text col-lg-12">
                    <p class="body-text-1 ">“Through our observations and learnings, we have created a logical and sequential O.C.C.A.M.S set of
                        Values and
                        Principles, across Emotional, Intellectual and Physical dimensions that human beings operate in. Our
                        beliefs are
                        grounded in latest and most advanced scientific research that explore the effects that emotions have
                        on
                        our
                        entire being originating from cells in particular, on our chromosomes and mitochondrial DNA. Leading
                        scientists
                        and neurologists have aligned to conclude that our emotions can shape our physical reality at the
                        molecular
                        level. Hence, we at Occams emphasize upon Emotions: Feelings as the single most critical building
                        block
                        of
                        Intellect: Thinking which drives and executes our Physical: Being.<br><br>
                        Click on the Trinity of O.C.C.A.M.S. philosophies that lay out our model of an ideal individual,
                        intellectual
                        and professional.”</p>
                </div>
            </div>
        </div>

        <div class="container custom-container">
            <div class="row">
                <div class="col-md-4 et_pb_column et_pb_column_1_3   et_pb_css_mix_blend_mode_passthrough">
                    <div class="et_pb_column_8">
                        <span class="et_pb_image_wrap ">
                            <img decoding="async"
                                src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Union2.svg"
                                class="img-fluid" alt="" title="" height="auto" width="auto"
                                data-lazy-src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Union2.svg"
                                data-ll-status="loaded" class="entered lazyloaded">
                            <noscript>
                                <img decoding="async"
                                    src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Union2.svg"
                                    class="img-fluid" alt="" title="" height="auto" width="auto" />
                            </noscript>
                            <div class="et_pb_text_inner">
                                <h2 style="text-align: center; color:#fff">Emotional: <br>Feeling </h2>
                                <img decoding="async" class="et_pb_image"
                                    src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Union1.svg"
                                    class="img-fluid" alt="" title="" height="auto" width="auto"
                                    data-lazy-src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Union1.svg"
                                    data-ll-status="loaded" class="">
                            </div>
                        </span>
                        <div class="et_pb_text_inner">
                            <h4 style="text-align: center; color: #fff;">Ownership</h4>
                            <p class="click_btn" target="1">Read More</p>
                            <p class="disc_box" id="di1"
                                style="text-align: center; color: rgb(255, 255, 255) !important; font-size: 11px; line-height: 16px; display: none;">
                                Ownership Emotionality means taking Accountability for the success of the Outcome of our
                                Actions. A culture
                                of Ownership &amp; Accountability, where team members are empowered to make decisions &amp;
                                take
                                Ownership
                                of the Outcomes is a characteristic of our Culture.</p>
                            <img decoding="async" class="et_pb_image"
                                src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Union1.svg"
                                class="img-fluid" alt="" title="" height="auto" width="auto"
                                data-lazy-src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Union1.svg"
                                data-ll-status="loaded" class="">
                        </div>
                        <div class="et_pb_text_inner">
                            <h4 style="text-align: center; color:#fff">Clarity</h4>
                            <p class="click_btn" target="2">
                                Read More</p>
                            <p class="disc_box" id="di2"
                                style="text-align: center; color: rgb(255, 255, 255) !important; font-size: 11px; line-height: 16px; display: none;">
                                Emotional Clarity is an Outcome of Self-Awareness. This is a surprisingly rare skill but at
                                Occams we need
                                Employees to use Models such as Antecedent-Behavior-Consequence (ABC) which is an approach
                                that
                                can be used
                                to help examine behaviors that lead to a certain kind of Emotion. To empower ourselves with
                                well-defined
                                goal, we need emotional Clarity. Else internal contradictions derail our progress.</p>
                            <img decoding="async" class="et_pb_image"
                                src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Union1.svg"
                                class="img-fluid" alt="" title="" height="auto" width="auto"
                                data-lazy-src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Union1.svg"
                                data-ll-status="loaded" class="">
                        </div>
                        <div class="et_pb_text_inner">
                            <h4 style="text-align: center; color:#fff">Connection</h4>
                            <p class="click_btn" target="3">
                                Read More</p>
                            <p class="disc_box" id="di3"
                                style="text-align: center; color: rgb(255, 255, 255) !important; font-size: 11px; line-height: 16px; display: none;">
                                Connection means feeling in touch with someone who cares about us. Each of us has an innate
                                need
                                to feel
                                safely attached to another person who will be there in our times of physical or emotional
                                need.
                                As a
                                organization driven to achieve high levels of professional excellence, we need to foster the
                                feeling of
                                Connection with our colleagues, clients and community.</p>
                            <img decoding="async" class="et_pb_image"
                                src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Union1.svg"
                                class="img-fluid" alt="" title="" height="auto" width="auto"
                                data-lazy-src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Union1.svg"
                                data-ll-status="loaded" class="">
                        </div>
                        <div class="et_pb_text_inner">
                            <h4 style="text-align: center; color:#fff">Appreciation</h4>
                            <p class="click_btn" target="4">
                                Read More</p>
                            <p class="disc_box" id="di4"
                                style="text-align: center; color: rgb(255, 255, 255) !important; font-size: 11px; line-height: 16px; display: none;">
                                Appreciation is a feeling or expression of admiration, approval, or gratitude. Gratitude or
                                gratefulness is
                                a deliberate practice that allows us to appreciate what we are blessed to have. This
                                practice
                                makes us
                                admire what is good in our lives, in people around us and in ourselves. As a result, we
                                start
                                approving and
                                accepting what people are doing and it allows us to filter out instinctively negative
                                reactions
                                and
                                thoughts. This emotional state motivates us to align with win-win outcomes for all the
                                parties
                                involved and
                                avoid prioritizing self-interest which is not sustainable.</p>
                            <img decoding="async" class="et_pb_image"
                                src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Union1.svg"
                                class="img-fluid" alt="" title="" height="auto" width="auto"
                                data-lazy-src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Union1.svg"
                                data-ll-status="loaded" class="">
                        </div>
                        <div class="et_pb_text_inner">
                            <h4 style="text-align: center; color:#fff">Manage</h4>
                            <p class="click_btn" target="5">
                                Read More</p>
                            <p class="disc_box" id="di5"
                                style="text-align: center; color: rgb(255, 255, 255) !important; font-size: 11px; line-height: 16px; display: none;">
                                Manage is to be in charge of our emotions and not let our emotions be in charge of us.
                                Though
                                sounding
                                relatively simple, this is a practice that transforms our lives. Faced with the same
                                situation
                                we can choose
                                to have an emotional reaction or a feeling that is for our better. As widely quoted,
                                ‘Between
                                stimulus and
                                response there is a space. In that space is our power to choose our response. In our
                                response
                                lies our
                                growth and our freedom.’ As we learn and get better at managing our emotions, we will see
                                the
                                direct impact
                                that our emotions have on our mindset and our actions.</p>
                            <img decoding="async" class="et_pb_image"
                                src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Union1.svg"
                                class="img-fluid" alt="" title="" height="auto" width="auto"
                                data-lazy-src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Union1.svg"
                                data-ll-status="loaded" class="">
                        </div>
                        <div class="et_pb_text_inner">
                            <h4 style="text-align: center; color:#fff">Serve</h4>
                            <p class="click_btn" target="6">
                                Read More</p>
                            <p class="disc_box" id="di6"
                                style="text-align: center; color: rgb(255, 255, 255) !important; font-size: 11px; line-height: 16px; display: none;">
                                To
                                Serve is probably the most important reason for our existence. The emotion to Serve is to
                                embrace the
                                mindset to serve our purpose, to serve our clients, our communities and our families. A
                                truly
                                effective and
                                inspiring leader is not seeking to lead people; s/he is inspired to serve them. A service
                                mindset is an
                                outlook that focuses on creating customer value, lo class="img-fluid"yalty and trust.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 et_pb_column et_pb_column_1_3   et_pb_css_mix_blend_mode_passthrough">
                    <div class="et_pb_column_9">
                        <span class="et_pb_image_wrap ">
                            <img decoding="async"
                                src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Union4.svg"
                                class="img-fluid" alt="" title="" height="auto" width="auto"
                                data-lazy-src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Union4.svg"
                                data-ll-status="loaded" class="entered lazyloaded">
                        </span>
                        <div class="et_pb_text_inner">
                            <h2 style="text-align: center; color:#fff">Intellectual: <br> Thinking </h2>
                            <img decoding="async"
                                src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Union1.svg"
                                class="img-fluid" alt="" title="" height="auto" width="auto"
                                data-lazy-src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Union1.svg"
                                data-ll-status="loaded" class="entered lazyloaded">
                        </div>
                        <div class="et_pb_text_inner">
                            <h4 style="text-align: center; color:#fff">Outcome</h4>
                            <p class="click_btn" target="7">
                                Read More</p>
                            <p class="disc_box" id="di7"
                                style="text-align: center; color: rgb(255, 255, 255) !important; font-size: 11px; line-height: 16px; display: none;">
                                Outcome Mindset is a focus on what Output &amp; Impact our Actions (or lack of Actions) are
                                creating on our
                                Employees, Team, Clients &amp; Community that you Service. Outcome Mindset consistently
                                needs
                                you to think
                                of our Actions in terms of the Observable Output that you are creating.</p>
                            <img decoding="async"
                                src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Union1.svg"
                                class="img-fluid" alt="" title="" height="auto" width="auto"
                                data-lazy-src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Union1.svg"
                                data-ll-status="loaded" class="entered lazyloaded">
                        </div>
                        <div class="et_pb_text_inner">
                            <h4 style="text-align: center; color:#fff">Curiosity</h4>
                            <p class="click_btn" target="8">
                                Read More</p>
                            <p class="disc_box" id="di8"
                                style="text-align: center; color: rgb(255, 255, 255) !important; font-size: 11px; line-height: 16px; display: none;">
                                Intellectual Curiosity envelopes the idea of stretching our minds past obvious facts to
                                absorb
                                and
                                understand Context of what you do and the Impact it creates. Curiosity is the drive to
                                understand more about
                                our work and the larger Context of its meaning to our Clients &amp; Team. Curiosity provides
                                the
                                motivation
                                to invest time and energy into pursuit of knowledge.</p>
                            <img decoding="async"
                                src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Union1.svg"
                                class="img-fluid" alt="" title="" height="auto" width="auto"
                                data-lazy-src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Union1.svg"
                                data-ll-status="loaded" class="entered lazyloaded">
                        </div>
                        <div class="et_pb_text_inner">
                            <h4 style="text-align: center; color:#fff">Commitment</h4>
                            <p class="click_btn" target="9">
                                Read More</p>
                            <p class="disc_box" id="di9"
                                style="text-align: center; color: rgb(255, 255, 255) !important; font-size: 11px; line-height: 16px; display: none;">
                                Commitment is ‘the state or quality of being dedicated to a cause, activity, etc.’. The
                                challenge most
                                professionals encounter is making promises about behaviors and outcomes, but paying
                                insufficient
                                attention
                                to the process necessary to achieve those goals.</p>
                            <img decoding="async"
                                src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Union1.svg"
                                class="img-fluid" alt="" title="" height="auto" width="auto"
                                data-lazy-src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Union1.svg"
                                data-ll-status="loaded" class="entered lazyloaded">
                        </div>
                        <div class="et_pb_text_inner">
                            <h4 style="text-align: center; color:#fff">Anticipation</h4>
                            <p class="click_btn" target="18">Read
                                More</p>
                            <p class="disc_box" id="di18"
                                style="text-align: center; color: rgb(255, 255, 255) !important; font-size: 11px; line-height: 16px; display: none;">
                                Anticipation is the act of looking forward which can be interpreted as visualization of a
                                future
                                event or
                                state. It is a scientifically researched and established dictum that visualization impacts
                                what
                                happens to
                                us. Whether we are convinced or yet to be, the act of being deliberate about what our next
                                hour,
                                day, week,
                                month or year should look like can only empower us with clarity re our own expectations.
                                This
                                clarity
                                results in goals and objectives which in turn set us up for progress in the desired
                                direction.
                            </p>
                            <img decoding="async"
                                src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Union1.svg"
                                class="img-fluid" alt="" title="" height="auto" width="auto"
                                data-lazy-src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Union1.svg"
                                data-ll-status="loaded" class="entered lazyloaded">
                        </div>
                        <div class="et_pb_text_inner">
                            <h4 style="text-align: center; color:#fff">Measure</h4>
                            <p class="click_btn" target="10">
                                Read More</p>
                            <p class="disc_box" id="di10"
                                style="text-align: center; color: rgb(255, 255, 255) !important; font-size: 11px; line-height: 16px; display: none;">
                                Measure is to ascertain the quantum or significance. When choosing where we spend our time,
                                we
                                must first
                                ask the most fundamental question – ‘is this important?’. Any activity that fails this test
                                must
                                be
                                declined. If important, an activity could be either urgent or not urgent. While important
                                &amp;
                                urgent
                                always presses upon us, our greatest success will result from focusing on activities that
                                are
                                Important but
                                not urgent. Activities such as physical exercising, relationship building, academic pursuits
                                and
                                visualizing
                                our perfect future all belong to this category.</p>
                            <img decoding="async"
                                src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Union1.svg"
                                class="img-fluid" alt="" title="" height="auto" width="auto"
                                data-lazy-src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Union1.svg"
                                data-ll-status="loaded" class="entered lazyloaded">
                        </div>
                        <div class="et_pb_text_inner">
                            <h4 style="text-align: center; color:#fff">Seek</h4>
                            <p class="click_btn" target="11">
                                Read More</p>
                            <p class="disc_box" id="di11"
                                style="text-align: center; color: rgb(255, 255, 255) !important; font-size: 11px; line-height: 16px; display: none;">
                                To Seek is to attempt or desire to obtain or achieve. It also has the philosophical meaning
                                to
                                discover the
                                nature of truth and knowledge and to find what is of basic value and importance in life. We
                                must
                                be driven
                                to seek and not to crave to be sought. Seeking makes us look for opportunities and act to
                                achieve. It is
                                fundamental to moving forward and making progress.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 et_pb_column et_pb_column_1_3   et_pb_css_mix_blend_mode_passthrough">
                    <div class="et_pb_column_10">
                        <span class="et_pb_image_wrap ">
                            <img decoding="async"
                                src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Union3.svg"
                                class="img-fluid" alt="" title="" height="auto" width="auto"
                                data-lazy-src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Union3.svg"
                                data-ll-status="loaded" class="entered lazyloaded">
                        </span>
                        <div class="et_pb_text_inner">
                            <h2 style="text-align: center; color:#fff"> Physical: <br> Being </h2>
                            <img decoding="async"
                                src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Union1.svg"
                                class="img-fluid" alt="" title="" height="auto" width="auto"
                                data-lazy-src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Union1.svg"
                                data-ll-status="loaded" class="entered lazyloaded">
                        </div>
                        <div class="et_pb_text_inner">
                            <h4 style="text-align: center; color:#fff">Ownership</h4>
                            <p class="click_btn" target="12">
                                Read More</p>
                            <p class="disc_box" id="di12"
                                style="text-align: center; color: rgb(255, 255, 255) !important; font-size: 11px; line-height: 16px; display: none;">
                                Output is the Physical Manifestation i.e. Quantifiable result of the Actions taken. At
                                Occams,
                                we are
                                encouraged and even required to have an Output Focus. Unlike cultures where Employees feel
                                content to
                                provide their Inputs, at Occams, we are needed to hyper-focus on Output.</p>
                            <img decoding="async"
                                src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Union1.svg"
                                class="img-fluid" alt="" title="" height="auto" width="auto"
                                data-lazy-src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Union1.svg"
                                data-ll-status="loaded" class="entered lazyloaded">
                        </div>
                        <div class="et_pb_text_inner">
                            <h4 style="text-align: center; color:#fff">Context</h4>
                            <p class="click_btn" target="13">
                                Read More</p>
                            <p class="disc_box" id="di13"
                                style="text-align: center; color: rgb(255, 255, 255) !important; font-size: 11px; line-height: 16px; display: none;">
                                Context is the necessary backdrop to everything that transpires or does not. Nothing exists
                                in
                                pure vacuum.
                                One can identify &amp; observe the Context of any Action. Without being curious about the
                                Context, one might
                                act with inadequate focus on Outcome which will make one less Effective than one could be.
                                Solutions crafted
                                with Context in mind tend to be more effective and serve long-term goals.</p>
                            <img decoding="async"
                                src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Union1.svg"
                                class="img-fluid" alt="" title="" height="auto" width="auto"
                                data-lazy-src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Union1.svg"
                                data-ll-status="loaded" class="entered lazyloaded">
                        </div>
                        <div class="et_pb_text_inner">
                            <h4 style="text-align: center; color:#fff">Communication</h4>
                            <p class="click_btn" target="14">
                                Read More</p>
                            <p class="disc_box" id="di14"
                                style="text-align: center; color: rgb(255, 255, 255) !important; font-size: 11px; line-height: 16px; display: none;">
                                Communication includes speaking, listening, reading, writing and a plethora of non-verbal
                                cues
                                such as body
                                language and tone. At Occams, we believe in top-tier Communication by practicing Proactive
                                Transparency,
                                Explicit Expectations. In each iteration, we ask you to be SMART – Specific (in our ask),
                                Measured (in our
                                approach), Articulate (in our expression).</p>
                            <img decoding="async"
                                src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Union1.svg"
                                class="img-fluid" alt="" title="" height="auto" width="auto"
                                data-lazy-src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Union1.svg"
                                data-ll-status="loaded" class="entered lazyloaded">
                        </div>
                        <div class="et_pb_text_inner">
                            <h4 style="text-align: center; color:#fff">Action</h4>
                            <p class="click_btn" target="15">
                                Read More</p>
                            <p class="disc_box" id="di15"
                                style="text-align: center; color: rgb(255, 255, 255) !important; font-size: 11px; line-height: 16px; display: none;">
                                Action is the physical outcome of the philosophy to Act and Not be Acted Upon. We must take
                                an
                                action to
                                progress towards our goals and vision of the future. Each thoughtful and well-directed
                                action
                                moves us along
                                the desired trajectory. The difference between acting versus waiting to be asked or to acted
                                upon is that of
                                day and night. Our core philosophy has to include a habit to be action oriented. While this
                                can
                                lead to
                                mistakes and errors, opportunities for correction and further attempts are provided as a
                                result.
                            </p>
                            <img decoding="async"
                                src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Union1.svg"
                                class="img-fluid" alt="" title="" height="auto" width="auto"
                                data-lazy-src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Union1.svg"
                                data-ll-status="loaded" class="entered lazyloaded">
                        </div>
                        <div class="et_pb_text_inner">
                            <h4 style="text-align: center; color:#fff">Metrics</h4>
                            <p class="click_btn" target="16">
                                Read More</p>
                            <p class="disc_box" id="di16"
                                style="text-align: center; color: rgb(255, 255, 255) !important; font-size: 11px; line-height: 16px; display: none;">
                                Metrics are the method of measuring something, or the results obtained. Results are the
                                objectives and
                                indisputable measure of the outcome from our efforts. Fundamental to our ability to succeed
                                is
                                the
                                commitment to the fact that our Results are the truest measure of how well directed and well
                                executed our
                                efforts are. Thus, beginning by defining the preferred Results in various walks of our lives
                                and
                                directing
                                our focus on getting there is an effective way to make progress. Metrics that measure our
                                progress in the
                                direction of preferred Results keep us honest re the efficacy of our efforts.</p>
                            <img decoding="async"
                                src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Union1.svg"
                                class="img-fluid" alt="" title="" height="auto" width="auto"
                                data-lazy-src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Union1.svg"
                                data-ll-status="loaded" class="entered lazyloaded">
                        </div>
                        <div class="et_pb_text_inner">
                            <h4 style="text-align: center; color:#fff">Simplify</h4>
                            <p class="click_btn" target="17">
                                Read More</p>
                            <p class="disc_box" id="di17"
                                style="text-align: center; color: rgb(255, 255, 255) !important; font-size: 11px; line-height: 16px; display: none;">
                                To
                                Simplify is to reduce to basic essentials, to demystify, to make things less complex.
                                Breaking
                                things down
                                to the core factors and steps facilitates the option to itemize and prioritize. Unless we
                                simplify, we run
                                the risk of being lost in complexities. Simplifying also lets us eliminate what is
                                unnecessary
                                and redundant
                                in the complexity. Simplification lets us focus on the precious few and ignore the
                                distractions
                                in a
                                situation.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>



    </section>

    <div class="mobile-space"></div>

    <section class="section" id="impact">

        <div class="container pt-3 pb-5">
            <div class="row">

                <div class="about_tree col-md-12 col-lg-6">
                    <div class="mobile-padding-about">
                        <h2 class="one_stop pt-0 pb-0 heading-3"><span class="new-color">Our Impact</span></h2>
                        <p class="body-text-1">In a world where over a billion people suffer from malnutrition, and even more lack access to
                            clean
                            water,
                            the challenges are immense. <a href="https://childliteracy.org/index.php" target=”_blank”>
                                About
                                one child in
                                every five
                                receives no education and is at risk.</a> With the world's population set to grow by at
                            least
                            two billion
                            over the next three decades, primarily in the developing world, these challenges can compound.
                            At
                            Occams
                            Advisory, we take the right action by partnering with organizations like <a
                                href="https://blossomprojects.org" target=”_blank”>blossomprojects.org</a> to implement
                            preventative and remedial steps, working toward a
                            brighter future for all.</p>
                        <br>
                        <h3 class="heading-3">Our Contributions</h3>
                        <p class="body-text-1">At Occams Advisory, we believe in the importance of cultural diversity and fostering
                            global
                            connections. It's our pleasure to share that we are a silver-level sponsor of the
                            <a href="https://wcf.artofliving.org/" target='blank'> World Culture Festival </a>,
                            taken
                            place at the National Mall in Washington, D.C., on the
                            September 29 to October 1st, 2023. This three-day celebration showcased incredible
                            talent
                            from around the world and left a lasting impact on how we perceived and connected with
                            one
                            another. We're proud to be a part of this unique event, which embodies our commitment to
                            cultural diversity and community engagement.

                        </p>
                    </div>

                    <div class="about_btn_cntr">
                        <a href="schedule-a-free-consultation" target="_blank" class="blue-button"><span
                                class="btn-text cta-font">Join Our
                                Community
                                <i class="fas fa-arrow-right"></i></span></a>
                    </div>
                </div>

                <div class="about_tree_img col-md-12 col-lg-6">
                    <div>
                    </div>
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/07/Image-24-copy.webp"
                        class="img-fluid" alt="about_tree">
                </div>
            </div>
        </div>
    </section>






@stop

@push('bottom_script')
    {{-- sticky sub navbar  --}}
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

    {{-- transparent menu js  --}}
    <script>
        $(document).ready(function() {
            $(".nav-main-box").addClass("nav-logo");
            $(".nav-logo .logo").attr("src",
                "https://occamsadvisory.com/wp-content/uploads/2023/09/white_logo.svg");
        });

        $(window).scroll(function() {
            // alert("3");
            if ($(document).scrollTop() > 50) {
                $(".nav-logo .logo").attr("src", "assets/Occams_Logo_SVG.svg");
            } else {
                $(".nav-logo .logo").attr("src",
                    "https://occamsadvisory.com/wp-content/uploads/2023/09/white_logo.svg");

            }
        });
    </script>

    <script>
        $(document).ready(function() {
            // Initial setup
            $(".nav-main-box").addClass("nav-logo");
            $(".logo_mobile").attr("src", "https://occamsadvisory.com/wp-content/uploads/2023/09/white_logo.svg");
            $('.ham-menu span').css('background-color', 'white');
        });

        $(window).scroll(function() {
            // Change logo and hamburger menu color based on scroll position
            if ($(document).scrollTop() > 50) {
                $(".logo_mobile").attr("src", "assets/Occams_Logo_SVG.svg");
                $('.ham-menu span').css('background-color', '#0087bd');
            } else {
                $(".logo_mobile").attr("src",
                    "https://occamsadvisory.com/wp-content/uploads/2023/09/white_logo.svg");
                $('.ham-menu span').css('background-color', 'white');
            }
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

    <script type="text/javascript">
        $(document).ready(function($) {
            $('.disc_box').hide();
            $('.click_btn').click(function() {
                $('.disc_box').hide();
                $('#di' + $(this).attr('target')).show();
            });
        });
    </script>
@endpush
