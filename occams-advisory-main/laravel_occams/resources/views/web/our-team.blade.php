@extends('layouts.new-layout')

@section('title', "Meet the Occams Advisory Team | Skilled Professionals Driving Success")

@section('meta_description',
    "Get to know the dedicated team behind Occam's Advisory, a diverse group of skilled
    professionals committed to helping businesses thrive and achieve their goals.")

@section('meta_keywords', '')

@push('top_css')
    <link rel="stylesheet" href="css/animate.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <style>
        .left-slider img {
            /* height: 280px; */
            width: 352px;
            border-radius: 38px 38px 38px 38px;
        }

        .left-slider p {
            font-size: 24px;
            color: white;
            line-height: 32px;
            padding-top: 33px;
            padding-bottom: 8px;
            margin: unset;
            /* text-align: left; */
        }

        .left-slider h2 {
            color: white;
            font-size: 17px;
            line-height: 21px;
            padding-top: 0px;
            /* text-align: left; */
        }

        .left-slider {
            margin-top: 80px;
            position: relative;
            right: -100px;
        }

        .fa-linkedin {
            border-right: 1px solid white;
            padding-right: 12px;
            font-size: 20px;

        }

        .right-slider {
            border-radius: 38px;
            color: white !important;
            margin-top: 50px;
        }

        .right-slider p {
            color: white !important;
            font-size: 16px;
            line-height: 19px;
            font-weight: 100;
        }

        .right-slider h1 {
            font-size: 36px;
            line-height: 44px;
            color: #ffffff;
            font-weight: 600;
        }

        .right-slider h2 {
            font-size: 21px;
            color: #ffffff;
            line-height: 25px;
            padding-bottom: 15px;
        }

        .div-space {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 20px;
        }

        .slider-heading {
            /* background-color: #1758A8; */
            border-radius: 0px 0px 38px 38px;
            text-align: left;
            padding: 0px 0px 10px 30px;
            height: 170px;
            position: relative;
            top: 50px;
            left: 10px;
            height: 110px;
        }

        .slider-heading a {
            border: 2px solid white;
            border-radius: 20px;
            padding: 8px 20px 8px 20px;
            font-size: 20px;
            color: white;
            text-decoration: none;
            padding-bottom: 10px;
            cursor: pointer;
        }

        .slick-prev {
            width: 29px;
            position: relative;
            top: 47% !important;
            left: -700px;
            font-size: 20px !important;
            color: white;
            border: 1px solid white;
            padding: 7px 2px 5px 1px;
            border-radius: 30px;
            height: 28px !important;
            font-size: 14px !important;
            font-weight: 100 !important;
            z-index: 9999;

        }

        .slick-next {
            position: relative;
            top: -50%;
            left: 650px;
            font-size: 20px !important;
            right: 2px !important;
            color: white;
            border: 1px solid white;
            padding: 6px 1px 5px 1px;
            border-radius: 30px;
            height: 28px !important;
            width: 29px;
            font-size: 14px !important;
            font-weight: 100 !important;
        }

        .slick-next:hover {
            color: white;
        }

        .slick-prev:hover {
            color: white;
        }

        .slick-prev.clicked,
        .slick-next.clicked {
            /* background-color: white; */
            color: white;
        }

        .new-teams-box img {
            width: 330px;
            height: 400px;
            /* background: red; */
            border-radius: 38px;
            /* box-shadow: inset 0px 0px 1.5px 0px black; */
            /* box-shadow: 0px 3px 6px #00000029; */
        }

        .new-teams-box {
            /* background: yellow; */
            margin-top: 30px !important;
            margin-top: 30px !important;
            width: 370px;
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
            gap: 10px;
            text-align: left !important;
        }

        .animate__flipInX {
            --animate-duration: 800ms;
            --animate-delay: 0.9s;
        }

        .image-box-details h4 {
            font-size: 24px;
            color: #ffffff;
            line-height: 34px;
            font-family: "Lato", arial, sans-serif;
            padding: 18px 0px 4px 0px !important;
        }

        .image-box-details p {
            font-size: 16px;
            color: #ffffff;
            line-height: 24px;
            font-family: "Lato", arial, sans-serif;
            padding: 0px 0px 0px 0px !important;
        }

        .new-slider-background {
            background: linear-gradient(125deg, #1758A8, #0087BD);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .service_content-teams h1 {
            color: #ffffff;
            position: relative;
            font-size: 50px;
            /* text-align: center; */
            -webkit-box-reflect: below -5px linear-gradient(transparent, #0004);
        }

        .service_content-teams span {
            position: relative;
            display: inline-block;
        }

        .orange_button {
            padding: 8px 10px 9px 25px;
            font-size: 12px;
        }

        .orange_button .btn-text-orange .fas {
            transform: translateX(40%) !important;
            font-size: 11px;
            transition: all 0.3s ease-in;
        }
    </style>
@endpush

@section('content')

    <div class="container-fluid our_team services mobile_display_none">
        <div class="container">
            <div class="row">
                <div class="col-md-6 service_content-teams">
                    <h1 class=" horizontal-line banner-text">Our Team</h1>
                    {{-- <h4 class=" drop-in"></h4> --}}
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid our_team-mobile services mobile_display_block">
        <div class="container">
            <div class="row">
                <div class="col-md-6 service_content_team">
                    <h2 class="horizontal-line drop-in">Our</h2>
                    <h1 class="drop-in-2">Team</h1>
                </div>
            </div>
        </div>
    </div>



    <div class="spacing"></div>

    <div class="container pb-5">
        <div class="row">
            <div class="col-md-6 text-center" data-aos="zoom-in-up" data-aos-duration="1000">
                <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/03/Image-22.png" class="img-fluid">
            </div>
            <div class="col-md-6 mobile-view-padding one_stop">
                <h1 data-aos="zoom-in-up" data-aos-duration="1000">Our Empowered</h1>
                <h2 class="horizontal-line-orange" data-aos="zoom-in-down" data-aos-duration="1000">TEAM</h2>
                <p>We believe in engaging people who are instinctively inclined to support our clients and yet challenge
                    them to superior levels. Our people measure our success by a singular yardstick – the measurable impact
                    of our services to our clients. We strive to build a work-culture where client’s success is synonymous
                    with ours.</p>
                <p>We believe that success is to do the right things for our clients, our people and our communities. Ours
                    is a team of people who are smart and driven but who solely focus on output and getting work done. We
                    value the relationships that we build. Unless we can become an extension of our clients’ agenda and
                    expectations, we consider ourselves sub-optimal in our efforts. Our single-minded dedication to our
                    clients’ ends is the reason why our clients recommend us to others. People at Occams work hard but try
                    not to take ourselves too seriously.</p>
                <!-- <a href="about #our_philo" target="_blank"><button class="one-stop-btn">Read More<i
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          class="fas fa-arrow-right"></i></button></a> -->
                <a href="about#our_philo" target="_blank" class="blue-button"><span class="btn-text">Read More<i
                            class="fas fa-arrow-right"></i></span></a>
            </div>
        </div>
    </div>

    <div class="spacing"></div>

    {{-- new slider revised  --}}

    <section class="new-slider-background">
        <div class="container">
            <div class="row d-flex justify-content-center">

                <div class="col-md-5 left-slider">

                    <div class="left-slider-box">
                        <img src="assets/images/anupan-stayasheel-slider.webp" alt="AS" class="img-fluid animated"
                            data-animation-in="fadeInLeft">
                        <div class="slider-heading">
                            <a href="https://www.linkedin.com/in/anupamsatyasheel/" target="_blank"><i
                                    class="fa-brands fa-linkedin"></i> Follow on Linked In</a>
                        </div>
                    </div>

                    <div>
                        <img src="assets/images/david-king-slider.webp" alt="David-King" class="img-fluid">
                        <div class="slider-heading">
                            <a href="https://www.linkedin.com/in/thekingconsulting/" target="_blank"><i
                                    class="fa-brands fa-linkedin"></i> Follow on Linked In</a>
                        </div>
                    </div>

                 

                    <div>
                        <img src="assets/images/john-slider.webp" alt="john" class="img-fluid">
                        <div class="slider-heading">
                            <a href="https://www.linkedin.com/in/john-bruner/" target="_blank"><i
                                    class="fa-brands fa-linkedin"></i> Follow on Linked In</a>
                        </div>
                    </div>

                    <div>
                        <img src="assets/images/josh-slider.webp" alt="josh" class="img-fluid">
                        <div class="slider-heading">
                            <a href="https://www.linkedin.com/in/joshwestfall/" target="_blank"><i
                                    class="fa-brands fa-linkedin"></i> Follow on Linked In</a>
                        </div>
                    </div>

                    <div>
                        <img src="assets/images/maria-antonio-slider.webp" alt="maria" class="img-fluid">
                        <div class="slider-heading">
                            <a href="https://www.linkedin.com/in/maria-antonio-3a3344203/" target="_blank"><i
                                    class="fa-brands fa-linkedin"></i> Follow on Linked In</a>
                        </div>
                    </div>

                    <div>
                        <img src="assets/images/nadeem-slider.webp" alt="Nadeen" class="img-fluid">
                        <div class="slider-heading">
                            <a href="https://www.linkedin.com/in/nedeen/" target="_blank"><i
                                    class="fa-brands fa-linkedin"></i> Follow on Linked In</a>
                        </div>
                    </div>

                    <div>
                        <img src="assets/images/vardhaman-shah-slider.webp" alt="josh" class="img-fluid">
                        <div class="slider-heading">
                            <a href="https://www.linkedin.com/in/vardhmanshah/" target="_blank"><i
                                    class="fa-brands fa-linkedin"></i> Follow on Linked In</a>
                        </div>
                    </div>

                    <div>
                        <img src="assets/images/mukarram-sir.webp" alt="mukarram-sir" class="img-fluid">
                        <div class="slider-heading">
                            <a href="https://www.linkedin.com/in/mukarram-dhorajiwala/" target="_blank"><i
                                    class="fa-brands fa-linkedin"></i> Follow on Linked In</a>
                        </div>
                    </div>

                    <div>
                        <img src="https://occamsadvisory.com/blog/wp-content/uploads/2024/02/Jamie-Brown.webp"
                            alt="Jamie" class="img-fluid">
                        <div class="slider-heading">
                            <a href="https://www.linkedin.com/in/jamie-brown-33011916a/" target="_blank"><i
                                    class="fa-brands fa-linkedin"></i> Follow on Linked In</a>
                        </div>
                    </div>

                    <div>
                        <img src="https://occamsadvisory.com/blog/wp-content/uploads/2024/02/Llajaira-Soto-.webp"
                            alt="Llajaira-Soto" class="img-fluid">
                        <div class="slider-heading">
                            <a href="https://www.linkedin.com/in/llajaira-soto-3312b670/" target="_blank"><i
                                    class="fa-brands fa-linkedin"></i> Follow on Linked In</a>
                        </div>
                    </div>

                    <div>
                        <img src="https://occamsadvisory.com/blog/wp-content/uploads/2024/02/Leonard-El.webp"
                            alt="Leonard-El" class="img-fluid">
                        <div class="slider-heading">
                            <a href="https://www.linkedin.com/in/leonard-e-9926008/" target="_blank"><i
                                    class="fa-brands fa-linkedin"></i> Follow on Linked In</a>
                        </div>
                    </div>

                    <div>
                        <img src="https://occamsadvisory.com/blog/wp-content/uploads/2024/02/Rajat-Garg.webp"
                            alt="rajat" class="img-fluid">
                        <div class="slider-heading">
                            <a href="https://www.linkedin.com/in/ca-rajat-garg-273a5a101/" target="_blank"><i
                                    class="fa-brands fa-linkedin"></i> Follow on Linked In</a>
                        </div>
                    </div>

                    {{-- <div>
                        <img src="https://occamsadvisory.com/blog/wp-content/uploads/2024/02/Supriya-Oberoi.webp"
                            alt="supriya" class="img-fluid">
                        <div class="slider-heading">
                            <a href="https://www.linkedin.com/in/supriya-oberoi-9063213/" target="_blank"><i
                                    class="fa-brands fa-linkedin"></i> Follow on Linked In</a>
                        </div>
                    </div> --}}

                    <div>
                        <img src="assets/images/ramaki-1.webp" alt="supriya" class="img-fluid">
                        <div class="slider-heading">
                            <a href="https://www.linkedin.com/in/ramki-ramanarayanan-a629a5/" target="_blank"><i
                                    class="fa-brands fa-linkedin"></i> Follow on Linked In</a>
                        </div>
                    </div>

                    <div>
                        <img src="assets/images/nitin-a-1.webp" alt="supriya" class="img-fluid">
                        <div class="slider-heading">
                            <a href="https://www.linkedin.com/in/nitin-a-b6a30012a/" target="_blank"><i
                                    class="fa-brands fa-linkedin"></i> Follow on Linked In</a>
                        </div>
                    </div>

                    <div>
                        <img src="assets/images/shannon-robinson-1.webp" alt="supriya" class="img-fluid">
                        <div class="slider-heading">
                            <a href="https://www.linkedin.com/in/shannon-robinson-adkins-081883217/" target="_blank"><i
                                    class="fa-brands fa-linkedin"></i> Follow on Linked In</a>
                        </div>
                    </div>


                    <div>
                        <img src="assets/images/steven-miltonberg-1.webp" alt="supriya" class="img-fluid">
                        <div class="slider-heading">
                            <a href="https://www.linkedin.com/in/steven-miltonberg-55a196218/" target="_blank"><i
                                    class="fa-brands fa-linkedin"></i> Follow on Linked In</a>
                        </div>
                    </div>

                    <div>
                        <img src="https://occamsadvisory.com/blog/wp-content/uploads/2024/03/Priyanka-B-1.webp"
                            alt="supriya" class="img-fluid">
                        <div class="slider-heading">
                            <a href="https://www.linkedin.com/in/priyanka-bathwal-54708365/" target="_blank"><i
                                    class="fa-brands fa-linkedin"></i> Follow on Linked In</a>
                        </div>
                    </div>

                    <div>
                        <img src="assets/images/christopher-torres-1.webp" alt="supriya" class="img-fluid">
                        <div class="slider-heading">
                            <a href="#" target="_blank"><i class="fa-brands fa-linkedin"></i> Follow on Linked
                                In</a>
                        </div>
                    </div>


                </div>

                <div class="col-md-5 right-slider">
                    <div>
                        <h1>Anupam Satyasheel</h1>
                        <h2>Founder & Group CEO</h2>
                        <p>Anupam founded Occams Advisory in 2011 and has served as the CEO since 2012. Anupam has advised
                            many
                            CEOs and boards. Under his leadership, Occams has achieved exceptional results for its clients
                            across industries and geographies. Prior to founding Occams, Anupam spent over half a decade on
                            Wall
                            Street with names like Barclays, Merrill Lynch, Scotia Capital et al.</p>

                        <p>Anupam lives and works from Long Beach, CA with his physician wife and two boys. He spends his
                            evenings balancing professional after-hours with baseball and golf with his boys, culinary
                            experiments with his family and deep dive into books on growth, success, and astrophysics.
                            Anupam
                            also serves on the boards of Child Literacy and The Blossom Project, charities dedicated to
                            providing educational opportunities to children in need.</p>
                        <a href="https://occamsadvisory.com/teams/anupam-satyasheel" target="_blank"
                            class="orange_button">
                            <span class="btn-text-orange">Go to Bio Page
                                <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>

                    <div>
                        <h1>David King</h1>
                        <h2>Deputy CEO</h2>
                        <p>David exemplifies a leader focused on results and growth, blending strategic acumen with a track
                            record of execution. Currently serving as the Deputy CEO at Occams Advisory, his extensive
                            experience in global banking across Europe laid the foundation for his entrepreneurial journey
                            in the United States. David's lateral thinking adds valuable perspectives to our strategic
                            vision, contributing significantly to our client's growth trajectory.</p>

                        <p>Residing and operating from Sarasota, Florida, David embraces a multifaceted life. Beyond his
                            professional endeavors, he cherishes his roles as a father to two boys, a devoted husband, a
                            caring son, and an esteemed community leader. David is an avid sports fan and enjoys nothing
                            more than watching his sons from the side of the field. His favorite downtime is spending time
                            in the tranquil stunning waters of the Gulf of Mexico in Florida.</p>
                    </div>

                    <div>
                        <h1>Amber E Kellogg</h1>
                        <h2>VP - Affiliate Origination & Management</h2>

                        <p>Through her unique perspectives acquired via distinguished tenure with a luxury fashion brand and
                            a globally leading bulge bracket bank, Amber combines creative problem solving with
                            well-designed solution mapping to enhance the business and lives of entrepreneurs. Over her
                            three decades of professional career, Amber has collaborated with fashion designers and
                            financial planners. She has cultivated and perfected a unique mindset which secures upsides for
                            businesses in transformational ways.</p>

                        <p>As and AVP of client relations at Occams Advisory, Amber originates new client relationships and
                            cultivates the existing ones to problem solve in her own distinguished and distinguishing style.
                            Amber’s client centric thinking and problem-solving orientation are distinctly matched with
                            Occams philosophy.</p>

                        <p>Amber lives and works from Phoenix, AZ which she calls her home after her decades in Missouri,
                            Wyoming and Colorado, wherein she still nurtures a unique social and business fan-following.</p>
                    </div>

                    <div>
                        <h1>John Bruner</h1>
                        <h2>VP - Tax Advisory</h2>

                        <p>John joined Occams Advisory in 2023 bringing over a decade of experience in client facing
                            positions. He specializes in Go to market strategy and is a “builder” to his core. As VP of Tax
                            Advisory,
                            overseeing Occams’ R&D Tax Credit division, he spearheads strategic initiatives focused on
                            maximizing revenue streams and driving top-line growth.</p>

                        <p>John attended the University of North Carolina at Chapel Hill (UNC) and lives tucked into the
                            mountains of Manitou Springs, Colorado. He is an avid skier, trail runner, and musician.</p>
                    </div>

                    <div>
                        <h1>Josh Westfall</h1>
                        <h2>Chief Revenue Officer – Tax Advisory</h2>

                        <p>Josh has a decade of experience in client facing roles, with a specialty in financial services
                            and tax advisory. As a VP of Tax Advisory at Occams, he heads our R&D tax credit practice
                            helping clients save thousands on their tax liabilities.</p>

                        <p>Josh graduated from Ohio State, and still lives near Columbus, OH on a small horse farm. When not
                            tending to the farm, he enjoys golfing and all things Ohio State football and Cleveland sports.
                        </p>
                    </div>

                    <div>
                        <h1>Maria Antonio</h1>
                        <h2>AVP – Client Success</h2>

                        <p>Maria Antonio leads with accuracy, efficiency, and transparency by guiding in a productive,
                            professional, and consistent manner. She focuses on preparing documents and deliverables
                            ensuring clients are cared for and understood while maintaining client service and retention as
                            her highest priority. Her loyalty, integrity and appreciation for her clients is priceless.</p>

                        <p>Originally from Mexico, Maria and her husband embrace the entrepreneurial spirit by managing and
                            running their own trucking company and livestock farm. Maria has a keen eye for design and has
                            hopes to patent her own products one day. Outside of work Maria enjoys time with her family.
                            They enjoy baking, traveling, UTV rides and road trips.</p>
                    </div>

                    <div>
                        <h1>Nedeen Nasser</h1>
                        <h2>Corporate Counsel</h2>

                        <p>Nedeen brings a rare and refreshing wholistic approach to legal matters for small businesses.
                            Through a synergistic emphasis on the union of tax intelligence, intellectual property, and
                            transactional legal practice, she seeks to create a proactive approach for her clients’
                            businesses. With expertise and insights across a wide array of agreements and corporate
                            documents for businesses including but not limited to agreements for advertising, writing
                            services, non-disclosure, licensing, and purchase & sales, Nedeen is the Swiss knife of
                            corporate law.</p>

                        <p>Nedeen holds a Doctor of Law (JD) degree from Sandra Day O’Connor College of Law at Arizona State
                            University and a Bachelor’s Degree in Philosophy from University of California, Los Angeles
                            (UCLA). From her offices in Los Angeles Metropolitan, she serves her clients. Beyond her work
                            hours, she loves to spend time with her parents and siblings’ families.</p>
                    </div>

                    <div>
                        <h1>Vardhman Shah</h1>
                        <h2>COO (Chief Operating Officer)</h2>

                        <p>Vardhman has a successful record in converting concepts into results. Across his stints in
                            heading business operations and a demonstrated history of working in the information technology
                            and financial services industry, he has excelled in creating results while balancing abstract
                            ideas from leadership and ground level challenges from rank and file.</p>

                        <p>With exceptional skills in negotiation, customer acquisition, sales & sales operations, and
                            customer satisfaction, Vardhman brings organized coherence to Occams’ execution support team.
                            Vardhman holds a Post Graduate Diploma in Financial Market & Wealth Management from LN College
                            of Management Studies in Mumbai. He spends time across Mumbai, India and Toronto, Canada.</p>
                    </div>

                    <div>
                        <h1>Mukarram Dhorajiwala</h1>
                        <h2>CXO (Chief Experience Officer)</h2>

                        <p>Mukarram is a seasoned Business Development & Systems professional with extensive expertise in
                            branding and innovation. His diversified exposure spans across functions such as Marketing,
                            Software Development & Design, Financial Modelling, & Digital Marketing Strategy.</p>
                        <p>Mukarram holds a management degree from University of Mumbai. In his spare time, Mukarram is a
                            dedicated husband, doting father to a 1-year-old and a branding fanatic. His passions include
                            astrophysics and politics. Mukarram lives and works from Toronto, Canada</p>
                    </div>

                    <div>
                        <h1>Jamie Brown</h1>
                        <h2>AVP – Client Relationship</h2>

                        <p>Jamie Brown is an expert in student loan enrollment options. She has been with Occams for 5
                            years. Jamie began her career with us as an intake specialist and has expanded her knowledge and
                            expertise across various aspects of the Personal Finance business. In her role as Enrollment
                            Specialist she has a unique understanding of the process for enrolling in and maintaining
                            success in student loan repayment programs. She prides herself on her customer service and her
                            intention to find the best program for each client. She strives to demystify the student loan
                            repayment process and help her clients achieve success in conquering their debt burdens.</p>

                        <p>Jamie is a loyal, hardworking individual as well as an encouraging team member and leader with
                            integrity and compassion at the forefront of her performance. Her passions include music,
                            singing, song writing and most importantly spending time with her two children and husband. She
                            strives to teach her children to be strong, fearless, passionate and respectful to others.</p>
                    </div>

                    <div>
                        <h1>Llajaira Soto</h1>
                        <h2>AVP - Client Relations</h2>

                        <p>Llajaira is a seasoned professional with pedigree in financial services and fin-tech startups.
                            With decades in senior roles in Fraud Prevention, Risk Management and Operations, Llajaira has
                            strong supervisory, investigative, and problem-solving skills. She has created and documented
                            procedures and trained teams with impressive results</p>

                        <p>Llajaira has an energetic personality that easily emanates across the team. How effortlessly she
                            executes projects while juggling a busy personal life. Her free time is typically spent with her
                            family, church community and honing her merengue skills.</p>
                    </div>

                    <div>
                        <h1>Leonard El</h1>
                        <h2>AVP – Client Relationship</h2>

                        <p>Leonard is an integral part of the team at Occam’s Advisory. He originates leads, and builds
                            relationships with both current and future clients. He has served in several segments of the
                            finance throughout his career. His background has extended in Marketing and Sales, both local
                            and international markets. Leonard has also been an avid volunteer and a member for 15 years to
                            worldwide nonprofit known as the Art of Living, where he has played a role in several Seva
                            (service) projects for the community, both locally and globally.</p>

                        <p>He was born in Passaic, New Jersey but, grew up and was raised in the Philadelphia, PA area.
                            Around 2008 due to market conditions, he wanted a change and decided to move South, who has been
                            part of the Sarasota, Florida community for over 10+ years which affords him the balance of work
                            and immediate family by embracing the opportunity to support his 99-year-old Grandfather, and
                            Mother throughout, their retirement</p>
                    </div>

                    <div>
                        <h1>Rajat Garg</h1>
                        <h2>Vice-President Client Success</h2>

                        <p>Rajat is an associate member of Institute of Chartered Accountant of India with invaluable
                            experience in financial reporting and accounting across a range of industries. He has worked
                            with several start-ups and steered them to superior compliance and financial management. Rajat
                            has invaluable experience of providing professional advice in strategic sectors such as
                            financial reporting, taxation and auditing, accounting, and corporate finance.</p>

                        <p>At Occams, Rajat oversees tax advisory and accounting. He has led the evolution of Tax Advisory
                            practice at Occams and empowered its growth. Rajat allocates his time between National Capital
                            Region in India and Occams offices in United States. In addition to his interest in sports,
                            Rajat also is an aspiring food entrepreneur with ideas that could revolutionize culinary
                            experience for foodies.</p>
                    </div>

                    {{-- <div>
                        <h1>Supriya Oberoi</h1>
                        <h2>Executive Advisor – Marketing & Branding</h2>

                        <p>Supriya is an experienced marketing and strategy professional with extensive experience in global
                            marketing and expansion, brand/product management, strategy development, market research and
                            consulting within the consumer goods, fashion / retail, education, and pharmaceutical
                            industries. At Occams, Supriya often engages as a subject matter expert and key advisor to
                            clients on their crucial marketing and branding initiatives.</p>

                        <p>Some of Supriya’s key specialties include brand management, new product launch, global brand
                            expansion, digital marketing, public relations and social media, marketing plan development,
                            marketing campaign development, portfolio optimization, primary and secondary research,
                            competitive assessment, pricing, market entry strategies, market and opportunity assessments,
                            retail store expansion and in-store merchandising.</p>

                        <p>Supriya holds Bachelor in Business Studies from the College of Business Studies, University of
                            Delhi and a Master in Business Administration from the Darden School of Business, University of
                            Virginia. Supriya is a travel and culinary enthusiast. She lives in New York City.</p>
                    </div> --}}

                    <div>
                        <h1>Ramki Ramanarayanan</h1>
                        <h2>Divisional CEO</h2>

                        <p>For almost 20 years, Ramki has served with distinction in investment banking, private equity, and
                            financial strategy. Ramki leads Occams Capital providing acquisition-driven growth, capital
                            raising, joint venture and owner-exit strategies. With execution track record of over $2 billion
                            in investment banking and PE transactions, including middle-market and lower middle-market M&A
                            and capital raising, private equity portfolio management, and debt and equity public offerings,
                            Ramki’s alma maters include Wells Fargo Securities, Robert W. Baird & Co and Current Capital.
                        </p>

                        <p>Ramki holds an undergraduate degree in production engineering and an MBA from the Fuqua School of
                            Business at Duke University. Ramki’s current and previous non-profit affiliations include Child
                            Rights & You, Teach for America, Chicago, and Working In The Schools. Ramki and his wife live in
                            Chicago, where they enjoy balancing the intense work life with solitude in nature.</p>
                    </div>

                    <div>
                        <h1>Nitin Aggarwal</h1>
                        <h2>CEO – India</h2>

                        <p>Nitin Aggarwal is the Chief Operating Officer of Occams Advisory in India and he runs the large
                            team of professionals who deliver exceptional services to Occams US based clients. In this role,
                            Nitin has created immense value for the clients.</p>

                        <p>Previously, Nitin co-founded 247 Experts in 2012 and served as the company’s CEO between 2012 and
                            2015. During his tenure, the company grew to become a major player in digital marketing, support
                            services, mobile application clients across all continents. Nitin was responsible for setting
                            247’s strategic direction and spearheading its international operations and in digital
                            marketing, mobile applications and IT support. Prior to founding 247 Experts, Nitin worked as a
                            digital marketing consultant, based out of New Delhi & Dehradun, India. He has been a recognized
                            leader in affiliate marketing.</p>

                        <p>Nitin holds a Bachelor of Technology degree from IIT, Allahabad.</p>
                    </div>

                    <div>
                        <h1>Shannon Robinson-Adkins</h1>
                        <h2>Associate - Client Relations</h2>

                        <p>Shannon is born and raised in Sarasota, FL. Her family of three beautiful girls are her whole
                            world. Shannon is an animal lover and advocate and loves spending time outdoors with her family.
                            They are an avid water activity family and maximize their time enjoying Florida’s beautiful
                            weather. Shannon has been with Occams Advisory for over two years and is an integral part of our
                            team. She is always an advocate for the team and willing to help and participate in any
                            objective that comes her way.
                        </p>
                    </div>

                    <div>
                        <h1>Steven Miltonberg</h1>
                        <h2>AVP – Client Relationship</h2>

                        <p>Steven is a team-oriented, process driven leader with deep niche experience spanning strategy,
                            marketing, product management, business development, complex sales, partner programs, ROI
                            analysis, product launch, market research and product definition. Having spent the past few
                            years as AVP of Client Relations for Occam’s advisory, Steven gets to set his business expansion
                            and account managing skills to the test daily.</p>

                        <p>Steven is from Southern California originally, where he attended school at California State
                            University, Long Beach. He now resides in Dallas, Texas with his two young daughters. Outside of
                            his passion for work, his other interests include hiking and fishing the southern coasts as well
                            as traveling and dining throughout the country.</p>
                    </div>

                    <div>
                        <h1>Priyanka Bathwal</h1>
                        <h2>AVP - Finance</h2>

                        <p>Priyanka is a Certified Public Accountant and a Chartered Accountant. She also holds a
                            postgraduate degree in Commerce. She works as a Tax Advisor at Occams and helps businesses with
                            ever-growing filing requirements and proper tax planning to help save taxes and claim refunds.
                            She believes the right advice can help businesses save a lot of money and effort. Priyanka has
                            worked as a partner in a professional firm where she gained experience in taxation, auditing,
                            accounting, and regulation. One day she wants to be The Secretary of The US Department of
                            Treasury.</p>

                        <p>Priyanka is a caring wife and a mom to an adorable daughter, with whom she loves to draw and
                            paint. Her creative mind encouraged her to get a diploma in Fashion Technology. She is a
                            spiritual person who values culture and practices meditation.</p>
                    </div>

                    <div>
                        <h1>Christopher Torres</h1>
                        <h2>Executive Advisor – Business Origination</h2>

                        <p>Chris Torres has built his career through his market leading insights into client psychology and
                            risk preferences. As a seasoned insurance professional, he is a veteran of financial services
                            and an expert on the drivers of critical insurable risks that impact small and medium
                            businesses. His ability to persuade and influence business leaders to decisions that are
                            challenging in the short term but beneficial in the long term makes him a distinguished leader
                            in this space.</p>

                        <p>At Occams, Chris leads a broad range of affiliates who seek and secure market expansion and
                            business origination opportunities for Occams’ tax credit team. In his rather short tenure of
                            just over two years, Chris has forged various crucial partnerships that have brought hundreds of
                            clients and dozens of large ticket opportunities to Occams.</p>

                        <p>Chris lives and works in Phoenix, AZ with his family and has a national mandate for expanding
                            Occams’ client serving business solutions.</p>
                    </div>

                </div>
            </div>
        </div>
    </section>

    {{-- new slider started  --}}

    {{-- new slider ends  --}}

    <div class="spacing"></div>

    {{-- <div class="main-container"> --}}
    <div class="container">
        <div class="row teams-row">
            <div class="col-md-4 new-teams-box image-box-details" data-aos="fade-up" data-aos-duration="1000">
                <img src="assets/images/Anupam-Satyashel.webp" class="img-fluid">
                <div class="detail-box">
                    <h4>Anupam Satyasheel</h4>
                    <p>Founder & Group CEO</p>
                </div>
                <a href="{{ url('teams/anupam-satyasheel') }}" class="read-more-cta" data-toggle="" target="_blank"
                    data-target="#anupam"> Read
                    More
                </a>
            </div>

            <div class="col-md-4 new-teams-box image-box-details" data-aos="fade-up" data-aos-duration="1000">
                <img src="assets/images/David-King.webp" alt="David-King" class="img-fluid">
                <div class="detail-box">
                    <h4>David King</h4>
                    <p>Deputy CEO</p>
                </div>
                <a href="" class="read-more-cta" data-toggle="modal" data-target="#david"> Read More </a>
            </div>

            <div class="col-md-4 new-teams-box image-box-details" data-aos="fade-up" data-aos-duration="1000">
                <img src="assets/images/Vardhman-Shah.webp" alt="Vardhaman Shah" class="img-fluid">
                <div class="detail-box">
                    <h4>Vardhman Shah</h4>
                    <p>COO (Chief Operating Officer)</p>
                </div>
                <a href="" data-toggle="modal" data-target="#vardhman" class="read-more-cta"> Read More </a>
            </div>



            <div class="col-md-4 new-teams-box image-box-details" data-aos="fade-up" data-aos-duration="1000">
                <img src="assets/images/ramaki-b.webp" alt="Ramki Ramanarayanan">
                <div class="detail-box">
                    <h4>Ramki Ramanarayanan</h4>
                    <p>Divisional CEO</p>
                </div>
                <a href="" data-toggle="modal" data-target="#ramki" class="read-more-cta"> Read More </a>
            </div>

            <div class="col-md-4 new-teams-box image-box-details" data-aos="fade-up" data-aos-duration="1000">
                <img src="assets/images/mukarram-sir_.webp" alt="Mukarram Dhorajiwala">
                <div class="detail-box">
                    <h4>Mukarram Dhorajiwala</h4>
                    <p>CXO (Chief Experience Officer)</p>
                </div>
                <a href="" data-toggle="modal" data-target="#mukarram" class="read-more-cta"> Read More </a>
            </div>
            <div class="col-md-4 new-teams-box image-box-details" data-aos="fade-up" data-aos-duration="1000">
                <img src="assets/images/josh.webp" alt="josh">
                <div class="detail-box">
                    <h4>Josh Westfall</h4>
                    <p>Chief Revenue Officer – Tax Advisory</p>
                </div>
                <a href="" data-toggle="modal" data-target="#josh" class="read-more-cta"> Read More </a>
            </div>
            <div class="col-md-4 new-teams-box image-box-details" data-aos="fade-up" data-aos-duration="1000">
                <img src="assets/images/nitin-a-b.webp" alt="Nitin Aggarwal">
                <div class="detail-box">
                    <h4>Nitin Aggarwal</h4>
                    <p>CEO – India</p>
                </div>
                <a href="" data-toggle="modal" data-target="#nitin" class="read-more-cta"> Read More </a>
            </div>
            <div class="col-md-4 new-teams-box image-box-details" data-aos="fade-up" data-aos-duration="1000">
                <img src="https://occamsadvisory.com/blog/wp-content/uploads/2024/02/Llajaira-Soto-_1.webp"
                    alt="Llajaira Soto">
                <div class="detail-box">
                    <h4>Llajaira Soto</h4>
                    <p>AVP - Client Relations</p>
                </div>
                <a href="" data-toggle="modal" data-target="#llajaira" class="read-more-cta"> Read More </a>
            </div>
            <div class="col-md-4 new-teams-box image-box-details" data-aos="fade-up" data-aos-duration="1000">
                <img src="https://occamsadvisory.com/blog/wp-content/uploads/2024/02/Jamie-Brown_1.webp"
                    alt="Jamie Brown">
                <div class="detail-box">
                    <h4>Jamie Brown</h4>
                    <p>AVP – Client Relationship</p>
                </div>
                <a href="" data-toggle="modal" data-target="#jamie" class="read-more-cta"> Read More </a>
            </div>
            <div class="col-md-4 new-teams-box image-box-details" data-aos="fade-up" data-aos-duration="1000">
                <img src="assets/images/Maria-Antonio.webp" alt="Maria-Antonio">
                <div class="detail-box">
                    <h4>Maria Antonio</h4>
                    <p>AVP – Client Success</p>
                </div>
                <a href="" data-toggle="modal" data-target="#maria" class="read-more-cta"> Read More </a>
            </div>
            <div class="col-md-4 new-teams-box image-box-details" data-aos="fade-up" data-aos-duration="1000">
                <img src="https://occamsadvisory.com/blog/wp-content/uploads/2024/02/Rajat-Garg_1.webp" alt="Rajat Garg">
                <div class="detail-box">
                    <h4>Rajat Garg</h4>
                    <p>Vice-President Client Success</p>
                </div>
                <a href="" data-toggle="modal" data-target="#rajat" class="read-more-cta"> Read More </a>
            </div>
            <div class="col-md-4 new-teams-box image-box-details" data-aos="fade-up" data-aos-duration="1000">
                <img src="https://occamsadvisory.com/blog/wp-content/uploads/2024/02/Leonard-El_1.webp" alt="Leonard El">
                <div class="detail-box">
                    <h4>Leonard El</h4>
                    <p>AVP – Client Relationship</p>
                </div>
                <a href="" data-toggle="modal" data-target="#leonard" class="read-more-cta"> Read More </a>
            </div>
            <div class="col-md-4 new-teams-box image-box-details" data-aos="fade-up" data-aos-duration="1000">
                <img src="assets/images/Nedeen-Nasser.webp" alt="Nedeen Nasser">
                <div class="detail-box">
                    <h4>Nedeen Nasser</h4>
                    <p>Corporate Counsel</p>
                </div>
                <a href="" data-toggle="modal" data-target="#nedeen" class="read-more-cta"> Read More </a>
            </div>
            <div class="col-md-4 new-teams-box image-box-details" data-aos="fade-up" data-aos-duration="1000">
                <img src="assets/images/shannon-robinson-b.webp" alt="Shannon Robinson-Adkins">
                <div class="detail-box">
                    <h4>Shannon <br>Robinson-Adkins</h4>
                    <p>Associate - Client Relations</p>
                </div>
                <a href="" data-toggle="modal" data-target="#shannon" class="read-more-cta"> Read More </a>
            </div>
            <div class="col-md-4 new-teams-box image-box-details" data-aos="fade-up" data-aos-duration="1000">
                <img src="assets/images/steven-miltonberg-b.webp" alt="Steven Miltonberg">
                <div class="detail-box">
                    <h4>Steven Miltonberg</h4>
                    <p>AVP – Client Relationship</p>
                </div>
                <a href="" data-toggle="modal" data-target="#steven" class="read-more-cta"> Read More </a>
            </div>
            <div class="col-md-4 new-teams-box image-box-details" data-aos="fade-up" data-aos-duration="1000">
                <img src="https://occamsadvisory.com/blog/wp-content/uploads/2024/03/Priyanka-B.webp"
                    alt="Priyanka Bathwal">
                <div class="detail-box">
                    <h4>Priyanka Bathwal</h4>
                    <p>AVP - Finance</p>
                </div>
                <a href="" data-toggle="modal" data-target="#priyanka" class="read-more-cta"> Read More </a>
            </div>
            <div class="col-md-4 new-teams-box image-box-details" data-aos="fade-up" data-aos-duration="1000">
                <img src="assets/images/christopher-torres_b.webp" alt="Christopher Torres">
                <div class="detail-box">
                    <h4>Christopher Torres</h4>
                    <p>Executive Advisor – Business Origination</p>
                </div>
                <a href="" data-toggle="modal" data-target="#christopher" class="read-more-cta"> Read More </a>
            </div>

            <div class="col-md-4 new-teams-box image-box-details" data-aos="fade-up" data-aos-duration="1000">
                <img src="assets/images/John-Bruner.webp" alt="John Bruner">
                <div class="detail-box">
                    <h4>John Bruner</h4>
                    <p>VP - Tax Advisory</p>
                </div>
                <a href="" data-toggle="modal" data-target="#bruner" class="read-more-cta"> Read More </a>
            </div>

            <div class="col-md-4 new-teams-box">
                {{-- <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/09/Anupam-Satyasheel_2.webp"> --}}
                {{-- <h4>Anupam Satyasheel</h4> --}}
                {{-- <p>Founder</p> --}}
                {{-- <a href="" data-toggle="modal" data-target="#anupam"> Read More </a> --}}
            </div>
            <div class="col-md-4 new-teams-box">
                {{-- <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/09/Anupam-Satyasheel_2.webp"> --}}
                {{-- <h4>Anupam Satyasheel</h4> --}}
                {{-- <p>Founder</p> --}}
                {{-- <a href="" data-toggle="modal" data-target="#anupam"> Read More </a> --}}
            </div>


        </div>
    </div>
    {{-- </div> --}}


    <div class="spacing"></div>
    {{-- awards started  --}}
    <x-web.sticker />
    {{-- awards ended  --}}
    <div class="spacing"></div>

    {{-- client testimonial section  --}}
    <div class="container">
        <div class="row">
            <div class="col-md-12 the-occams-way text-center home-globally">
                <h1 data-aos="zoom-in-down" data-aos-duration="1000"><span class="client_text text_line">Employee</span>
                    <br>
                    <span class="testimonials_txt">Testimonials</span>
                </h1>
            </div>
        </div>
    </div>


    <div class="container-fluid mb-5">
        <div class="row">
            <div class="col-md-6">
                <div class="testimonial_box2">
                    <div class="team_slick-carousel slick-track ">
                        <!-- Inside the containing div, add one div for each slide -->
                        <div>
                            <!-- You can put an image or text inside each slide div -->
                            <blockquote>
                                <p><span style="color: #000000;"><strong>I have had a wonderful experience at Occam’s
                                            Paradigm’s and have learned a great deal about financial advisory. Occam’s
                                            provides a great service to customers because they understand the crucial
                                            variables and prioritize to your critical needs.</strong></span>
                                </p>
                                <footer>-Keerti Hariharan</footer>
                            </blockquote>
                        </div>
                        <div>
                            <blockquote>
                                <p><span style="color: #000000;"><strong>I have had a wonderful experience at Occam’s
                                            Paradigm’s and have learned a great deal about financial advisory. Occam’s
                                            provides a great service to customers because they understand the crucial
                                            variables and prioritize to your critical needs.</strong></span></p>
                                <footer>-Jonah Leykam</footer>
                            </blockquote>
                        </div>
                        <div>
                            <blockquote>
                                <p><span style="color: #000000;"><strong>Occam’s Paradigm’s financial advisory division
                                            provides great all-around service to the customer. Whether it be capital
                                            raising, debt refinancing, or serving as a strategic CFO, Occam’s superior
                                            service can help any company grow.</strong></span></p>
                                <footer>-Eric Bippen</footer>
                            </blockquote>
                        </div>
                        <div>
                            <blockquote>
                                <p><span style="color: #000000;"><strong>Its a pleasure working with Occam’s Paradigm,
                                            where main focus is on team work and client satisfaction. Great exposure and
                                            learning opportunities.</strong></span></p>
                                <footer>– CA Rajat Garg</footer>
                            </blockquote>
                        </div>
                        <div>
                            <blockquote>
                                <p><span style="color: #000000;"><strong>I’ve had the opportunity to work as an
                                            Associate-Advisor with Occam’s Paradigm for over a year now. Occam’s Paradigm is
                                            a great place to work at where everyday, there are new clients & deals to engage
                                            in, new challenges to learn from, and new achievements to add to your
                                            experience. Anupam is a great manager who is passionate, encouraging, kind and
                                            overall a great mentor.</strong></span>
                                </p>
                                <footer>– Rupa Ramachandran</footer>
                            </blockquote>
                        </div>
                        <div>
                            <blockquote>
                                <p><span style="color: #000000;"><strong>Its a pleasure working with Occam’s Paradigm,
                                            where
                                            main focus is on team work and client satisfaction. Great exposure and learning
                                            opportunities.</strong></span>
                                </p>
                                <footer>-Jason Bryant</footer>
                            </blockquote>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="image_cont mobile_display_none">
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/04/cheerful-business-woman-make-winner-gesture.png"
                        width="100%" alt="">
                </div>
            </div>
        </div>
    </div>

    {{-- client testimoial section ended  --}}
    <div class="spacing"></div>

    {{-- blog section  --}}

    <x-web.deep-blog />

    <div class="spacing"></div>

    {{-- event section  --}}
    <div class="container">
        <div class="row">
            <div class="col-md-12 the-occams-way text-center home-globally">
                <h1 data-aos="zoom-in-up" data-aos-duration="1000"><span class="text_line blog_txt">Our</span> <br>
                    <span class="testimonials_txt">Events</span>
                </h1>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-md-4 spacing-on-mobile">
                <div class="event-img-mobile">
                    <img src="https://www.occamsadvisory.com/uploads/events/event-10/ltRjrHUIpaaxyakEZK7selbXPgPceK7FXVz3NoS2.webp"
                        alt="first-event-teams" class="img-fluid">
                </div>
                <div class="event-text-mobile event-text event-text-teams">
                    <p>21 November 2023 | Main Cross St. Findlay, OH</p>
                    <h1>Findlay Hancock - Small Business Workshop</h1>
                    <h6>Occams Advisory Inc. participated in the Findlay-Hancock Small Business Workshop on Nov 21, 2023.
                        Held at 123 E. Main Cross St., Findlay, OH, the event was a dynamic forum for small business
                        insights and networking.</h6>
                    <div class="text-center">
                        <a href="https://occamsadvisory.com/events/findlay-hancock" target="_blank"
                            class="orange_button"><span class="btn-text-orange">Read More
                                <i class="fas fa-arrow-right"></i></span></a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 spacing-on-mobile">
                <div class="event-img-mobile">
                    <img src="https://www.occamsadvisory.com/uploads/events/event-11/Ogt4WCEnEaIybjqOyLBo5q0GEqQX2QgZY2BJTmG0.webp"
                        alt="event-teams-second" class="img-fluid">
                </div>
                <div class="event-text-mobile event-text event-text-teams">
                    <p>03 November 2023 | Atlanta GA</p>
                    <h1>SAASOA Food & Petroleum Expo 2023</h1>
                    <h6>Occams Advisory Inc. participated in the SAASOA Food & Petroleum Expo 2023, a major gathering of
                        5000 store owners at the Atlanta Convention Center, GA, from Nov 3-5. The event was a nexus for
                        industry insights and networking.</h6>
                    <div class="text-center">
                        <a href="https://occamsadvisory.com/events/saasoa-expo" target="_blank"
                            class="orange_button"><span class="btn-text-orange">Read More
                                <i class="fas fa-arrow-right"></i></span></a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 spacing-on-mobile">
                <div class="event-img-mobile">
                    <img src="https://www.occamsadvisory.com/uploads/events/event-11/Ogt4WCEnEaIybjqOyLBo5q0GEqQX2QgZY2BJTmG0.webp"
                        alt="event-teams-third" class="img-fluid">
                </div>
                <div class="event-text-mobile event-text event-text-teams">
                    <p>25 October 2023 | El Conquistador Tucson, AZ</p>
                    <h1>Oro Valley Business Expo and Luncheon</h1>
                    <h6>Occams Advisory Inc. shone at the Oro Valley Business Expo and Luncheon with Amber Kellogg, AVP
                        Client Management, speaking. Held on Oct 25, 2023, at El Conquistador, Tucson, AZ, the event was a
                        hub of innovative ideas and networking.</h6>
                    <div class="text-center">
                        <a href="https://occamsadvisory.com/events/Oro-valley-chamber" target="_blank"
                            class="orange_button"><span class="btn-text-orange">Read More
                                <i class="fas fa-arrow-right"></i></span></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-end mt-3">
            <a href="https://occamsadvisory.com/events" target="_blank">Browse All</a>
        </div>
    </div>

    {{-- blog section ended  --}}
    <div class="spacing"></div>
    <x-help />
    <x-web.teams-popup />

@stop

@push('bottom_script')
    {{-- animation script  --}}
    <script src="https://cdn.jsdelivr.net/npm/animejs"></script> <!-- Include Anime.js -->
    <script src="./assets/js/website-animation.js"></script>
    <script>
        const container = document.querySelector('.main-container')
        for (var i = 0; i <= 100; i++) {
            const block = document.createElement('div');
            var containerWidth = container.clientWidth;
            var containerHeight = container.clientHeight;
            block.classList.add('block');
            container.appendChild(block)
        }

        function animateblock() {
            anime({
                targets: '.block',
                translateX: function() {
                    return anime.random(-containerWidth, containerWidth)
                },
                translateY: function() {
                    return anime.random(-containerHeight, containerHeight)
                },
                scale: function() {
                    return anime.random(1, 2)
                },

                // easing: 'easeOutElastic(amplitude, period)',
                // easing: 'easeInOutQuad',
                easing: 'linear',
                duration: 5000,
                delay: anime.stagger(10),
                complete: animateblock,
            })
        }
        animateblock()
    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/wow/1.1.2/wow.min.js"
        integrity="sha512-Eak/29OTpb36LLo2r47IpVzPBLXnAMPAVypbSZiZ4Qkf8p/7S/XRG5xp7OKWPPYfJT6metI+IORkR5G8F900+g=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
        new WOW().init();
    </script>
    <script>
        $(document).ready(function() {
            $('.left-slider').slick({
                slidesToShow: 1,
                slidesToScroll: 1,
                autoplay: true,
                arrows: false,
                fade: true,
                cssEase: 'linear',
                autoplaySpeed: 2000,
                asNavFor: '.right-slider' // Synchronize with the right-slider
            });

            $('.right-slider').slick({
                slidesToShow: 1,
                slidesToScroll: 1,
                autoplay: true,
                asNavFor: '.left-slider',
                arrows: true,
                prevArrow: '<button type="button" class="slick-prev"><i class="fa-solid fa-arrow-left"></i></button>',
                nextArrow: '<button type="button" class="slick-next"><i class="fa-solid fa-arrow-right"></i></button>',
                fade: true,
                cssEase: 'linear'
            });
        });
    </script>

    <script type="text/javascript">
        $('.team_slick-carousel').slick({
            infinite: true,
            slidesToShow: 1,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 2000,
            cssEase: 'ease-in',
            arrows: false, // Adds arrows to sides of slider
            dots: true // Adds the dots on the bottom
        });
        $(".team_slider").slick({
            slidesToShow: 1,
            infinite: true,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 5000,
            // dots: true,
            arrows: true,
            fade: true,
            cssEase: 'linear',
        }).slickAnimation();
    </script>
    <script>
        $(document).ready(function() {
            $('.slick-prev, .slick-next').on('click', function() {
                // Add a class to the button when clicked
                $(this).addClass('clicked');
            });
        });
    </script>
@endpush
