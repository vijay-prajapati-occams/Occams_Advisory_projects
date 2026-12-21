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
                color: #000;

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


            .about_center_text p {

                color: #2e2e2e !important;
            }

            .about_tree h3 {

                color: #2e2e2e !important;
            }

            .social-share-options a {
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
            <x-web.sticker />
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
                        <p class="body-text-1 ">Micro, small and medium enterprises (MSME's) have a clear and unmet need for
                            a reliable one-stop
                            shop for business, financial & professional services. Occams Advisory was founded in 2012 to
                            meet this need as a one-stop firm that serves (MSME's) worldwide. We provide expert services
                            across three well-defined service-verticals: Business Services & Growth Incubation (BSGI),
                            Capital Markets & Investment Banking (CMIB), Financial Technology & Payment Solutions (FTPS)
                        </p>

                        <div class="accordian">
                            <div class="card_1 ">
                                <div class="card-header" style="background-color:rgba(0,0,0,0)">
                                    <h3 class="caption-2"><B>Know More </B></h3>
                                    <span class="fa fa-plus" style="background:#0087bd; color:white;"></span>
                                </div>
                                <div class="card-body" style="display: none;">
                                    <p class="body-text-1">We serve our clients as a trusted advisor and growth partner
                                        through their
                                        business lifecycle. Through the synergistic combination of Fortune 500 expertise,
                                        our own
                                        entrepreneurial experience and a globally
                                        diverse perspective, we deliver world class business and professional advisory to
                                        businesses and
                                        families. We help entrepreneurs optimize their approach to their business by
                                        providing clarity out
                                        of complexity through customized and integrated solutions that drive long-term and
                                        sustainable
                                        growth. To families we offer a unique blend of financial and professional services
                                        that enable
                                        better decision-making and lead to consistently superior outcomes.</p>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="about_btn_cntr">
                        <a href="{{ url('schedule-a-free-consultation') }}" target="_blank" class="orange_button">
                            <span class="btn-text-orange cta-font">Get Started<i class="fas fa-arrow-right"></i> </span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </section>

    <div class="mobile-space" id="mission&value"></div>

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
                        <p class="body-text-1 ">Responsible and ethical business is our way of conducting business. We
                            contribute to climate
                            change and environmental preservation. Our endeavor is to create positive changes to business
                            and society as a whole, with guidance from our values and principles. Commitment to responsible
                            business practices is invariably prioritized. We are building motivated teams by considering our
                            promises to collaboration, diversification, and inclusion. Our team has developed a successful
                            step-by-step process. We incorporate people with exceptional talents, abilities, and potential
                            into an environment which enhances personal growth to apex levels. Our success in attracting and
                            retaining high quality and diverse talent, is a reflection of our outreach to the global
                            societies in which we all live and work.
                        </p>
                        <p class="body-text-1 ">Founded in 2012, Occams Advisory has fulfilled an unmet need – the need for
                            small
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
                            <a href="{{ url('schedule-a-free-consultation') }}" target="_blank" class="orange_button">
                                <span class="btn-text-orange cta-font">Let's Partner<i class="fas fa-arrow-right"></i>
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
                    <h1 class="heading-3 " data-aos="zoom-in-down" data-aos-duration="1000" style="overflow:hidden;">
                        <span class="new-color">Our Philosophies</span>
                    </h1>
                </div>
            </div>
        </div>

        <div class="container">
            <div class="row">
                <div class="about_center_image col-lg-12 text-center mb-5">
                    <img src="./assets/images/The-Occams-Way_animation.gif" class="img-fluid" alt="group 5768">
                </div>
                <div class="about_center_text col-lg-12">
                    <p class="body-text-1 ">“Through our observations and learnings, we have created a logical and
                        sequential O.C.C.A.M.S set of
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

        <x-web.our-philosophy />


    </section>

    <div class="mobile-space"></div>

    <section class="section" id="impact">

        <div class="container pt-3 pb-5">
            <div class="row">

                <div class="about_tree col-md-12 col-lg-6">
                    <div class="mobile-padding-about">
                        <h2 class="one_stop pt-0 pb-0 heading-3"><span class="new-color">Our Impact</span></h2>
                        <p class="body-text-1">In a world where over a billion people suffer from malnutrition, and even
                            more lack access to
                            clean
                            water,
                            the challenges are immense. <a href="https://childliteracy.com/index.php" target=”_blank”>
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
                                href="https://childliteracy.com/" target=”_blank”>ChildLiteracy.com</a> to implement
                            preventative and remedial steps, working toward a
                            brighter future for all.</p>
                        <br>

                        <div class="accordian">
                            <div class="card_1 ">
                                <div class="card-header" style="background-color:rgba(0,0,0,0)">
                                    <h3 class="caption-2"><B>Know More </B></h3>
                                    <span class="fa fa-plus" style="background:#0087bd; color:white;"></span>
                                </div>
                                <div class="card-body" style="display: none;">
                                    <h3 class="subheadline_medium">Our Contributions</h3>
                                    <p class="body-text-1">At Occams Advisory, we believe in the importance of cultural
                                        diversity and
                                        fostering
                                        global
                                        connections. It's our pleasure to share that we are a silver-level sponsor of the
                                        <a href="https://wcf.artofliving.org/" target='blank'> World Culture Festival
                                        </a>,
                                        taken
                                        place at the National Mall in Washington, D.C., on the
                                        September 29 to October 1st, 2023. This three-day celebration showcased incredible
                                        talent
                                        from around the world and left a lasting impact on how we perceived and connected
                                        with
                                        one
                                        another. We're proud to be a part of this unique event, which embodies our
                                        commitment to
                                        cultural diversity and community engagement.

                                    </p>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="about_btn_cntr">
                        <a href="{{ url('schedule-a-free-consultation') }}" target="_blank" class="orange_button">
                            <span class="btn-text-orange cta-font">Join Our Community<i class="fas fa-arrow-right"></i>
                            </span>
                        </a>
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

  <script>
        document.querySelectorAll("img").forEach(img => {
            if (img.src.includes("/blog/")) {
                img.src = img.src.replace("/blog/", "/blog-assets/");
            }
        });


        document.querySelectorAll("*").forEach(el => {
            const bg = window.getComputedStyle(el).getPropertyValue('background-image');
            if (bg.includes('/blog/')) {
                const newBg = bg.replace('/blog/', '/blog-assets/');
                el.style.backgroundImage = newBg;
            }
        });


        document.querySelectorAll("a[href$='.pdf']").forEach(link => {
            if (link.href.includes("/blog/")) {
                link.href = link.href.replace("/blog/", "/blog-assets/");
            }
        });
    </script>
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
                $(".nav-logo .logo").attr("src",
                    "https://occamsadvisory.com/wp-content/uploads/2023/09/Occams_Logo_SVG.svg");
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
            $(".logo_mobile").attr("src",
                "https://occamsadvisory.com/wp-content/uploads/2023/09/white_logo.svg");
            $('.ham-menu span').css('background-color', 'white');
        });

        $(window).scroll(function() {
            // Change logo and hamburger menu color based on scroll position
            if ($(document).scrollTop() > 50) {
                $(".logo_mobile").attr("src",
                    "https://occamsadvisory.com/wp-content/uploads/2023/09/Occams_Logo_SVG.svg");
                $('.ham-menu span').css('background-color', '#0087bd');
            } else {
                $(".logo_mobile").attr("src",
                    "https://occamsadvisory.com/wp-content/uploads/2023/09/white_logo.svg");
                $('.ham-menu span').css('background-color', 'white');
            }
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
