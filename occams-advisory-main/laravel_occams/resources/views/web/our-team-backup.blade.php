@extends('layouts.new-layout')
{{-- @extends('layouts.ashfaq') --}}
{{-- @extends('layouts.teams-popup') --}}

@section('title', "Meet the Occam's Advisory Team | Skilled Professionals Driving Success")

@section('meta_description',
    "Get to know the dedicated team behind Occam's Advisory, a diverse group of skilled
    professionals committed to helping businesses thrive and achieve their goals.")

@section('meta_keywords', '')

@push('top_css')
    <style>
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
    </style>
@endpush

@section('content')
    <div class="container-fluid our_team services mobile_display_none">
        <div class="container">
            <div class="row">
                <div class="col-md-6 service_content-teams">
                    <h1 class="drop-in-2">Our</h1>
                    <h4 class="horizontal-line drop-in">Teams</h4>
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
            <div class="col-md-6 text-center">
                <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/03/Image-22.png" class="img-fluid">
            </div>
            <div class="col-md-6 mobile-view-padding one_stop h1">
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
    <div class="container-fluid"
        style="background-image:linear-gradient(118deg,#1758a8 0%,#0087bd 100%)!important; padding:10px 0px !important;">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="team_slider">
                        <div class="team_slider_element">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="team_img_rapper">
                                        <img class="animated" data-animation-in="fadeInLeft"
                                            src="assets/images/Anupam-Satyasheel.webp">
                                    </div>
                                </div>
                                <div class="col-md-6 team_slider_text">
                                    <div class="team_content animated" data-animation-in="fadeInUp">
                                        <h3>Anupam Satyasheel</h3>
                                        <h4>Founder</h4>
                                        <p>
                                            Anupam founded Occams Advisory in 2011 and has served as the CEO since 2012.
                                            Anupam has advised many CEOs and boards. Under his leadership, Occams has
                                            achieved exceptional results for its clients across industries and geographies.
                                            Prior to founding Occams, Anupam spent over half a decade on Wall Street with
                                            names like Barclays, Merrill Lynch, Scotia Capital et al.
                                        </p>
                                        <p>Anupam lives and works from Long Beach, CA with his physician wife and two boys.
                                            He spends his evenings balancing professional after-hours with baseball and golf
                                            with his boys, culinary experiments with his family and deep dive into books on
                                            growth, success, and astrophysics. Anupam also serves on the boards of Child
                                            Literacy and The Blossom Project, charities dedicated to providing educational
                                            opportunities to children in need.
                                        </p>
                                        <!-- <a class="read_more" href="" data-toggle="modal" data-target="#anupam">Read
                                                                  more</a> -->
                                        <a href="" data-toggle="modal" data-target="#anupam"
                                            class="blue-button mb-3"><span class="btn-text">Read More<i
                                                    class="fas fa-arrow-right"></i></span></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="team_slider_element">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="team_img_rapper">
                                        <img class="animated" data-animation-in="fadeInLeft"
                                            src="https://www.occamsadvisory.com/wp-content/uploads/2022/09/Mask-Group-29@2x.png">
                                    </div>
                                </div>
                                <div class="col-md-6 team_slider_text">
                                    <div class="team_content animated" data-animation-in="fadeInUp">
                                        <h3>Supriya Oberoi</h3>
                                        <h4>Executive Advisor – Marketing & Branding</h4>
                                        <p>
                                            Supriya is an experienced marketing and strategy professional with extensive
                                            experience in global marketing and expansion, brand/product management, strategy
                                            development, market research and consulting within the consumer goods, fashion /
                                            retail, education, and pharmaceutical industries. At Occams, Supriya often
                                            engages as a subject matter expert and key advisor to clients on their crucial
                                            marketing and branding initiatives.
                                        </p>
                                        <p>Some of Supriya’s key specialties include brand management, new product launch,
                                            global brand expansion, digital marketing, public relations and social media,
                                        </p>
                                        <!-- <a class="read_more" href="" data-toggle="modal" data-target="#superiya">Read
                                                                  more</a> -->
                                        <a href="" data-toggle="modal" data-target="#superiya"
                                            class="blue-button mb-3"><span class="btn-text">Read More<i
                                                    class="fas fa-arrow-right"></i></span></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="team_slider_element">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="team_img_rapper">
                                        <img class="animated" data-animation-in="fadeInLeft"
                                            src="https://www.occamsadvisory.com/wp-content/uploads/2022/09/Mask-Group-25@2x.png">
                                    </div>
                                </div>
                                <div class="col-md-6 team_slider_text">
                                    <div class="team_content animated" data-animation-in="fadeInUp">
                                        <h3>Ramki Ramanarayanan</h3>
                                        <h4>Divisional CEO</h4>
                                        <p>For almost 20 years, Ramki has served with distinction in investment banking,
                                            private equity, and financial strategy. Ramki leads Occams Capital providing
                                            acquisition-driven growth, capital raising, joint venture and owner-exit
                                            strategies. With execution track record of over $2 billion in investment banking
                                            and PE transactions, including middle-market and lower middle-market M&A and
                                            capital raising, private equity portfolio management, and debt and equity public
                                            offerings, Ramki’s alma maters include Wells Fargo Securities, Robert W. Baird &
                                            Co and Current Capital.
                                        </p>
                                        <!-- <a href="" data-toggle="modal" data-target="#ramki">Read more</a> -->
                                        <a href="" data-toggle="modal" data-target="#ramki"
                                            class="blue-button mb-3"><span class="btn-text">Read More<i
                                                    class="fas fa-arrow-right"></i></span></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="team_slider_element">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="team_img_rapper">
                                        <img class="animated" data-animation-in="fadeInLeft"
                                            src="https://www.occamsadvisory.com/wp-content/uploads/2022/05/Mask-Group-27.png">
                                    </div>
                                </div>
                                <div class="col-md-6 team_slider_text">
                                    <div class="team_content animated" data-animation-in="fadeInUp">
                                        <h3>David King</h3>
                                        <h4>Deputy CEO</h4>
                                        <p>David is a result and growth-oriented leader with executable strategic thinking.
                                            He spent many years with global banks in Europe before starting his
                                            entrepreneurial career in United States. David also is a lateral thinker whose
                                            critical inputs for our strategic vision have powered client’s growth.
                                        </p>
                                        <p>
                                            David lives and works from Sarasota, FL. As a father of two boys, a dedicated
                                            husband, a caring son, and a widely liked community leader, David balances many
                                            roles in personal life too.
                                        </p>
                                        <!-- <a href="" data-toggle="modal" data-target="#david">Read more</a> -->
                                        <a href="" data-toggle="modal" data-target="#david"
                                            class="blue-button mb-3"><span class="btn-text">Read More<i
                                                    class="fas fa-arrow-right"></i></span></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="team_slider_element">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="team_img_rapper">
                                        <img class="animated" data-animation-in="fadeInLeft"
                                            src="https://occamsadvisory.com/uploads/aa/Mukarram-Dhorajiwala.webp">
                                    </div>
                                </div>
                                <div class="col-md-6 team_slider_text">
                                    <div class="team_content animated" data-animation-in="fadeInUp">
                                        <h3>Mukarram Dhorajiwala</h3>
                                        <h4>Head Marketing & Branding</h4>
                                        <p>Mukarram is a seasoned Business Development & Systems professional with extensive
                                            expertise in branding and innovation. His diversified exposure spans across
                                            functions such as Marketing, Software Development & Design, Financial Modelling,
                                            & Digital Marketing Strategy.
                                        </p>
                                        <p>
                                            Mukarram holds a management degree from University of Mumbai. In his spare time,
                                            Mukarram is a dedicated husband, doting father to a 1-year-old and a branding
                                            fanatic. His passions include astrophysics and politics. Mukarram lives and
                                            works from Toronto, Canada.
                                        </p>
                                        <!-- <a href="" data-toggle="modal" data-target="#mukarram">Read more</a> -->
                                        <a href="" data-toggle="modal" data-target="#mukarram"
                                            class="blue-button mb-3"><span class="btn-text">Read More<i
                                                    class="fas fa-arrow-right"></i></span></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="team_slider_element">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="team_img_rapper">
                                        <img class="animated" data-animation-in="fadeInLeft"
                                            src="https://www.occamsadvisory.com/wp-content/uploads/2022/05/Mask-Group-33.png">
                                    </div>
                                </div>
                                <div class="col-md-6 team_slider_text">
                                    <div class="team_content animated" data-animation-in="fadeInUp">
                                        <h3>Vardhman Shah</h3>
                                        <h4>Vice-President Client Origination</h4>
                                        <p>Vardhman has a successful record in converting concepts into results. Across his
                                            stints in heading business operations and a demonstrated history of working in
                                            the information technology and financial services industry, he has excelled in
                                            creating results while balancing abstract ideas from leadership and ground level
                                            challenges from rank and file.
                                        </p>
                                        <p>
                                            With exceptional skills in negotiation, customer acquisition, sales & sales
                                            operations, and customer satisfaction, Vardhman brings organized coherence to
                                            Occams’ execution support team.
                                        </p>
                                        <!-- <a href="" data-toggle="modal" data-target="#vardhman">Read more</a> -->
                                        <a href="" data-toggle="modal" data-target="#vardhman"
                                            class="blue-button mb-3"><span class="btn-text">Read More<i
                                                    class="fas fa-arrow-right"></i></span></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="team_slider_element">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="team_img_rapper">
                                        <img class="animated" data-animation-in="fadeInLeft"
                                            src="https://www.occamsadvisory.com/wp-content/uploads/2022/09/Josh-Westfall.png">
                                    </div>
                                </div>
                                <div class="col-md-6 team_slider_text">
                                    <div class="team_content animated" data-animation-in="fadeInUp">
                                        <h3>Josh Westfall</h3>
                                        <h4>Chief Revenue Officer – Tax Advisory</h4>
                                        <p>Josh has a decade of experience in client facing roles, with a specialty in
                                            financial services and tax advisory. As a VP of Tax Advisory at Occams, he heads
                                            our R&D tax credit practice helping clients save thousands on their tax
                                            liabilities.
                                        </p>
                                        <p>
                                            Josh graduated from Ohio State, and still lives near Columbus, OH on a small
                                            horse farm. When not tending to the farm, he enjoys golfing and all things Ohio
                                            State football and Cleveland sports.
                                        </p>
                                        <!-- <a href="" data-toggle="modal" data-target="#josh">Read more</a> -->
                                        <a href="" data-toggle="modal" data-target="#josh"
                                            class="blue-button mb-3"><span class="btn-text">Read More<i
                                                    class="fas fa-arrow-right"></i></span></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="team_slider_element">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="team_img_rapper">
                                        <img class="animated" data-animation-in="fadeInLeft"
                                            src="https://www.occamsadvisory.com/wp-content/uploads/2022/05/Mask-Group-30.png">
                                    </div>
                                </div>
                                <div class="col-md-6 team_slider_text">
                                    <div class="team_content animated" data-animation-in="fadeInUp">
                                        <h3>Nitin Aggarwal</h3>
                                        <h4>CEO – India</h4>
                                        <p>Nitin Aggarwal is the Chief Operating Officer of Occams Advisory in India and he
                                            runs the large team of professionals who deliver exceptional services to Occams
                                            US based clients. In this role, Nitin has created immense value for the clients.
                                        </p>
                                        <p>
                                            Previously, Nitin co-founded 247 Experts in 2012 and served as the company’s CEO
                                            between 2012 and 2015. During his tenure, the company grew to become a major
                                            player in digital marketing, support services, mobile application clients across
                                            all continents.
                                        </p>
                                        <!-- <a href="" data-toggle="modal" data-target="#nitin">Read more</a> -->
                                        <a href="" data-toggle="modal" data-target="#nitin"
                                            class="blue-button mb-3"><span class="btn-text">Read More<i
                                                    class="fas fa-arrow-right"></i></span></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="team_slider_element">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="team_img_rapper">
                                        <img class="animated" data-animation-in="fadeInLeft"
                                            src="https://www.occamsadvisory.com/wp-content/uploads/2023/01/Llajaira-Soto_V1.png">
                                    </div>
                                </div>
                                <div class="col-md-6 team_slider_text">
                                    <div class="team_content animated" data-animation-in="fadeInUp">
                                        <h3>Llajaira Soto</h3>
                                        <h4>Vice-President Client Relations </h4>
                                        <p>Llajaira is a seasoned professional with pedigree in financial services and
                                            fin-tech startups. With decades in senior roles in Fraud Prevention, Risk
                                            Management and Operations, Llajaira has strong supervisory, investigative, and
                                            problem-solving skills. She has created and documented procedures and trained
                                            teams with impressive results.
                                        </p>
                                        <p>
                                            Llajaira has an energetic personality that easily emanates across the team. How
                                            effortlessly she executes projects while juggling a busy personal life. Her free
                                            time is typically spent with her family, church community and honing her
                                            merengue skills.
                                        </p>
                                        <!-- <a href="" data-toggle="modal" data-target="#llajaira">Read more</a> -->
                                        <a href="" data-toggle="modal" data-target="#llajaira"
                                            class="blue-button mb-3"><span class="btn-text">Read More<i
                                                    class="fas fa-arrow-right"></i></span></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="team_slider_element">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="team_img_rapper">
                                        <img class="animated" data-animation-in="fadeInLeft"
                                            src="https://www.occamsadvisory.com/wp-content/uploads/2022/01/Mask-Group-5.png">
                                    </div>
                                </div>
                                <div class="col-md-6 team_slider_text">
                                    <div class="team_content animated" data-animation-in="fadeInUp">
                                        <h3>Jamie Brown </h3>
                                        <h4>AVP – Client Relationship</h4>
                                        <p>
                                            Jamie Brown is an expert in student loan enrollment options. She has been with
                                            Occams for 5 years. Jamie began her career with us as an intake specialist and
                                            has expanded her knowledge and expertise across various aspects of the Personal
                                            Finance business. In her role as Enrollment Specialist she has a unique
                                            understanding of the process for enrolling in and maintaining success in student
                                            loan repayment programs. She prides herself on her customer service and her
                                            intention to find the best program for each client.
                                        </p>
                                        <!-- <a href="" data-toggle="modal" data-target="#jamie">Read more</a> -->
                                        <a href="" data-toggle="modal" data-target="#jamie"
                                            class="blue-button mb-3"><span class="btn-text">Read More<i
                                                    class="fas fa-arrow-right"></i></span></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="team_slider_element">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="team_img_rapper">
                                        <img class="animated" data-animation-in="fadeInLeft"
                                            src="https://www.occamsadvisory.com/wp-content/uploads/2022/01/Mask-Group-4.png">
                                    </div>
                                </div>
                                <div class="col-md-6 team_slider_text">
                                    <div class="team_content animated" data-animation-in="fadeInUp">
                                        <h3>Maria Antonio</h3>
                                        <h4>AVP – Client Success</h4>
                                        <p>Maria Antonio leads with accuracy, efficiency, and transparency by guiding in a
                                            productive, professional, and consistent manner. She focuses on preparing
                                            documents and deliverables ensuring clients are cared for and understood while
                                            maintaining client service and retention as her highest priority. Her loyalty,
                                            integrity and appreciation for her clients is priceless.
                                        </p>
                                        <p>
                                            Originally from Mexico, Maria and her husband embrace the entrepreneurial spirit
                                            by managing and running their own trucking company and livestock farm.
                                        </p>
                                        <!-- <a href="" data-toggle="modal" data-target="#maria">Read more</a> -->
                                        <a href="" data-toggle="modal" data-target="#maria"
                                            class="blue-button mb-3"><span class="btn-text">Read More<i
                                                    class="fas fa-arrow-right"></i></span></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="team_slider_element">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="team_img_rapper">
                                        <img class="animated" data-animation-in="fadeInLeft"
                                            src="https://www.occamsadvisory.com/wp-content/uploads/2022/01/Mask-Group-6.png">
                                    </div>
                                </div>
                                <div class="col-md-6 team_slider_text">
                                    <div class="team_content animated" data-animation-in="fadeInUp">
                                        <h3>Rajat Garg</h3>
                                        <h4>Vice-President Client Success</h4>
                                        <p>Rajat is an associate member of Institute of Chartered Accountant of India with
                                            invaluable experience in financial reporting and accounting across a range of
                                            industries. He has worked with several start-ups and steered them to superior
                                            compliance and financial management. Rajat has invaluable experience of
                                            providing professional advice in strategic sectors such as financial reporting,
                                            taxation and auditing, accounting, and corporate finance.
                                        </p>
                                        <p>
                                            At Occams, Rajat oversees tax advisory and accounting.
                                        </p>
                                        <!-- <a href="" data-toggle="modal" data-target="#rajat">Read more</a> -->
                                        <a href="" data-toggle="modal" data-target="#rajat"
                                            class="blue-button mb-3"><span class="btn-text">Read More<i
                                                    class="fas fa-arrow-right"></i></span></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="team_slider_element">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="team_img_rapper">
                                        <img class="animated" data-animation-in="fadeInLeft"
                                            src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/Leonard-El.png">
                                    </div>
                                </div>
                                <div class="col-md-6 team_slider_text">
                                    <div class="team_content animated" data-animation-in="fadeInUp">
                                        <h3>Leonard El </h3>
                                        <h4>AVP – Client Relationship</h4>
                                        <p>
                                            Leonard is an integral part of the team at Occam’s Advisory. He originates
                                            leads, and builds relationships with both current and future clients. He has
                                            served in several segments of the finance throughout his career. His background
                                            has extended in Marketing and Sales, both local and international markets.
                                            Leonard has also been an avid volunteer and a member for 15 years to worldwide
                                            nonprofit known as the Art of Living,
                                        </p>
                                        <!-- <a href="" data-toggle="modal" data-target="#leonard">Read more</a> -->
                                        <a href="" data-toggle="modal" data-target="#leonard"
                                            class="blue-button mb-3"><span class="btn-text">Read More<i
                                                    class="fas fa-arrow-right"></i></span></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="team_slider_element">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="team_img_rapper">
                                        <img class="animated" data-animation-in="fadeInLeft"
                                            src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/Nedeen-Nasser.png">
                                    </div>
                                </div>
                                <div class="col-md-6 team_slider_text">
                                    <div class="team_content animated" data-animation-in="fadeInUp">
                                        <h3>Nedeen Nasser </h3>
                                        <h4>Corporate Counsel</h4>
                                        <p>
                                            Nedeen brings a rare and refreshing wholistic approach to legal matters for
                                            small businesses. Through a synergistic emphasis on the union of tax
                                            intelligence, intellectual property, and transactional legal practice, she seeks
                                            to create a proactive approach for her clients’ businesses. With expertise and
                                            insights across a wide array of agreements and corporate documents for
                                            businesses including but not limited to agreements for advertising, writing
                                            services, non-disclosure, licensing, and purchase & sales, Nedeen is the Swiss
                                            knife of corporate law.
                                        </p>
                                        <!-- <a href="" data-toggle="modal" data-target="#nedeen">Read more</a> -->
                                        <a href="" data-toggle="modal" data-target="#nedeen"
                                            class="blue-button mb-3"><span class="btn-text">Read More<i
                                                    class="fas fa-arrow-right"></i></span></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="team_slider_element">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="team_img_rapper">
                                        <img class="animated" data-animation-in="fadeInLeft"
                                            src="https://www.occamsadvisory.com/wp-content/uploads/2022/05/Shannon-Adkins.png">
                                    </div>
                                </div>
                                <div class="col-md-6 team_slider_text">
                                    <div class="team_content animated" data-animation-in="fadeInUp">
                                        <h3>Shannon Robinson-Adkins</h3>
                                        <h4>Associate - Client Relations</h4>
                                        <p>
                                            Shannon is born and raised in Sarasota, FL. Her family of three beautiful girls
                                            are her whole world. Shannon is an animal lover and advocate and loves spending
                                            time outdoors with her family. They are an avid water activity family and
                                            maximize their time enjoying Florida’s beautiful weather. Shannon has been with
                                            Occams Advisory for over two years and is an integral part of our team. She is
                                            always an advocate for the team and willing to help and participate in any
                                            objective that comes her way.
                                        </p>
                                        <!-- <a href="" data-toggle="modal" data-target="#shannon">Read more</a> -->
                                        <a href="" data-toggle="modal" data-target="#shannon"
                                            class="blue-button mb-3"><span class="btn-text">Read More<i
                                                    class="fas fa-arrow-right"></i></span></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="team_slider_element">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="team_img_rapper">
                                        <img class="animated" data-animation-in="fadeInLeft"
                                            src="https://www.occamsadvisory.com/wp-content/uploads/2022/05/Steven-Miltonberg.png">
                                    </div>
                                </div>
                                <div class="col-md-6 team_slider_text">
                                    <div class="team_content animated" data-animation-in="fadeInUp">
                                        <h3>Steven Miltonberg </h3>
                                        <h4>AVP – Client Relationship</h4>
                                        <p>Steven is a team-oriented, process driven leader with deep niche experience
                                            spanning strategy, marketing, product management, business development, complex
                                            sales, partner programs, ROI analysis, product launch, market research and
                                            product definition. Having spent the past few years as AVP of Client Relations
                                            for Occam’s advisory, Steven gets to set his business expansion and account
                                            managing skills to the test daily.
                                        </p>
                                        <p>
                                            Steven is from Southern California originally, where he attended school at
                                            California State University, Long Beach.
                                        </p>
                                        <!-- <a href="" data-toggle="modal" data-target="#steven">Read more</a> -->
                                        <a href="" data-toggle="modal" data-target="#steven"
                                            class="blue-button mb-3"><span class="btn-text">Read More<i
                                                    class="fas fa-arrow-right"></i></span></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="team_slider_element">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="team_img_rapper">
                                        <img class="animated" data-animation-in="fadeInLeft"
                                            src="https://www.occamsadvisory.com/wp-content/uploads/2022/08/Mask-Group-6.png">
                                    </div>
                                </div>
                                <div class="col-md-6 team_slider_text">
                                    <div class="team_content animated" data-animation-in="fadeInUp">
                                        <h3>Priyanka Bathwal </h3>
                                        <h4>AVP – Tax Advisory</h4>
                                        <p>
                                            Priyanka is a Certified Public Accountant and a Chartered Accountant. She also
                                            holds a postgraduate degree in Commerce. She works as a Tax Advisor at Occams
                                            and helps businesses with ever-growing filing requirements and proper tax
                                            planning to help save taxes and claim refunds. She believes the right advice can
                                            help businesses save a lot of money and effort. Priyanka has worked as a partner
                                            in a professional firm where she gained experience in taxation, auditing,
                                            accounting, and regulation.
                                        </p>
                                        <!-- <a href="" data-toggle="modal" data-target="#priyanka">Read more</a> -->
                                        <a href="" data-toggle="modal" data-target="#priyanka"
                                            class="blue-button mb-3"><span class="btn-text">Read More<i
                                                    class="fas fa-arrow-right"></i></span></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="team_slider_element">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="team_img_rapper">
                                        <img class="animated" data-animation-in="fadeInLeft"
                                            src="https://www.occamsadvisory.com/wp-content/uploads/2023/03/Mask-Group-5658-e1680110669746.png">
                                    </div>
                                </div>
                                <div class="col-md-6 team_slider_text">
                                    <div class="team_content animated" data-animation-in="fadeInUp">
                                        <h3>Christopher Torres</h3>
                                        <h4>Executive Advisor – Business Origination</h4>
                                        <p>Chris Torres has built his career through his market leading insights into client
                                            psychology and risk preferences. As a seasoned insurance professional, he is a
                                            veteran of financial services and an expert on the drivers of critical insurable
                                            risks that impact small and medium businesses. His ability to persuade and
                                            influence business leaders to decisions that are challenging in the short term
                                            but beneficial in the long term makes him a distinguished leader in this space.
                                        </p>
                                        <p>
                                            At Occams, Chris leads a broad range of affiliates who seek and secure market
                                            expansion and business origination opportunities for Occams’ tax credit team. In
                                            his rather short tenure of just over two years, Chris has forged various crucial
                                            partnerships that have brought hundreds of clients and dozens of large ticket
                                            opportunities to Occams.
                                        </p>
                                        <!-- <a href="" data-toggle="modal" data-target="#christopher">Read more</a> -->
                                        <a href="" data-toggle="modal" data-target="#christopher"
                                            class="blue-button mb-3"><span class="btn-text">Read More<i
                                                    class="fas fa-arrow-right"></i></span></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="team_slider_element">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="team_img_rapper">
                                        <img class="animated" data-animation-in="fadeInLeft"
                                            src="https://www.occamsadvisory.com/wp-content/uploads/2023/03/Mask-Group-5657.png">
                                    </div>
                                </div>
                                <div class="col-md-6 team_slider_text">
                                    <div class="team_content animated" data-animation-in="fadeInUp">
                                        <h3>Amber E Kellogg</h3>
                                        <h4>VP - Affiliate Origination & Management</h4>
                                        <p>Through her unique perspectives acquired via distinguished tenure with a luxury
                                            fashion brand and a globally leading bulge bracket bank, Amber combines creative
                                            problem solving with well-designed solution mapping to enhance the business and
                                            lives of entrepreneurs. Over her three decades of professional career, Amber has
                                            collaborated with fashion designers and financial planners. She has cultivated
                                            and perfected a unique mindset which secures upsides for businesses in
                                            transformational ways.
                                        </p>
                                        <p>
                                            As and AVP of client relations at Occams Advisory, Amber originates new client
                                            relationships and cultivates the existing ones to problem solve in her own
                                            distinguished and distinguishing style. Amber’s client centric thinking and
                                            problem-solving orientation are distinctly matched with Occams philosophy.
                                        </p>
                                        <!-- <a href="" data-toggle="modal" data-target="#amber">Read more</a> -->
                                        <a href="" data-toggle="modal" data-target="#amber"
                                            class="blue-button mb-3"><span class="btn-text">Read More<i
                                                    class="fas fa-arrow-right"></i></span></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="team_slider_element">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="team_img_rapper">
                                        <img class="animated" data-animation-in="fadeInLeft"
                                            src="https://www.occamsadvisory.com/wp-content/uploads/2023/06/Brennan-Hiegel_2.png">
                                    </div>
                                </div>
                                <div class="col-md-6 team_slider_text">
                                    <div class="team_content animated" data-animation-in="fadeInUp">
                                        <h3>Brennan Hiegel</h3>
                                        <h4>Head - Partnerships</h4>
                                        <p>Hey there! I’m Brennan Hiegel, a proud Columbus, Ohio native with a passion for
                                            all things product management and Scrum. I’ve got a knack for building
                                            relationships, which I put to good use as the VP of Client Relations at Occams
                                            Advisory. Before that, I was juggling roles at Beam Benefits and CoverMyMeds,
                                            where I honed my skills as a Program Manager and Senior Financial Analyst.
                                        </p>
                                        <p>
                                            I’m a certified Product Manager from UC Berkeley Executive Education and a
                                            Professional Scrum Master and Product Owner from Scrum.org. But don’t let all
                                            these formal titles fool you, I’m all about keeping things light and fun in the
                                            workplace.
                                        </p>
                                        <!-- <a href="" data-toggle="modal" data-target="#brennan">Read more</a> -->
                                        <a href="" data-toggle="modal" data-target="#brennan"
                                            class="blue-button mb-3"><span class="btn-text">Read More<i
                                                    class="fas fa-arrow-right"></i></span></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="spacing"></div>
    <div class="container mt-3">
        <div class="row team_black_txt">
            <div class="col-md-3">
                <div class="teams_box">
                    <a href="" data-toggle="modal" data-target="#anupam">
                        <div class="team_img">
                            <img src="assets/images/Anupam-Satyasheel.webp">
                        </div>
                        <h4>Anupam Satyasheel</h4>
                        <p>Founder</p>
                    </a>
                </div>
            </div>
            <div class="col-md-3">
                <div class="teams_box">
                    <a href="" data-toggle="modal" data-target="#superiya">
                        <div class="team_img">
                            <img
                                src="https://www.occamsadvisory.com/wp-content/uploads/2022/09/Mask-Group-29@2x-150x150.png">
                        </div>
                        <h4>Supriya Oberoi</h4>
                        <p>Executive Advisor – Marketing &amp; Branding</p>
                    </a>
                </div>
            </div>
            <div class="col-md-3">
                <div class="teams_box">
                    <a href="https://www.linkedin.com/in/ramki-ramanarayanan-a629a5/" data-toggle="modal"
                        data-target="#ramki">
                        <div class="team_img">
                            <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/05/Mask-Group-25.png">
                        </div>
                        <h4>Ramki Ramanarayanan</h4>
                        <p>Divisional CEO</p>
                    </a>
                </div>
            </div>
            <div class="col-md-3">
                <div class="teams_box">
                    <a href="https://www.linkedin.com/in/thekingconsulting/" data-toggle="modal" data-target="#david">
                        <div class="team_img">
                            <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/05/Mask-Group-27.png">
                        </div>
                        <h4>David King</h4>
                        <p>Deputy CEO</p>
                    </a>
                </div>
            </div>
            <div class="col-md-3">
                <div class="teams_box">
                    <a href="https://www.linkedin.com/in/mukarram-dhorajiwala-8400ba22/?originalSubdomain=in"
                        data-toggle="modal" data-target="#mukarram">
                        <div class="team_img">
                            <img src="https://occamsadvisory.com/uploads/aa/Mukarram-Dhorajiwala.webp">
                        </div>
                        <h4>Mukarram Dhorajiwala</h4>
                        <p>Head Marketing & Branding</p>
                    </a>
                </div>
            </div>
            <div class="col-md-3">
                <div class="teams_box">
                    <a href="https://www.linkedin.com/in/vardhmanshah/" data-toggle="modal" data-target="#vardhman">
                        <div class="team_img">
                            <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/05/Mask-Group-33.png">
                        </div>
                        <h4>Vardhman Shah</h4>
                        <p>Vice-President Client Origination</p>
                    </a>
                </div>
            </div>
            <div class="col-md-3">
                <div class="teams_box">
                    <a href="https://www.linkedin.com/in/joshwestfall/?originalSubdomain=in" data-toggle="modal"
                        data-target="#josh">
                        <div class="team_img">
                            <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/09/Josh-Westfall-150x150.png">
                        </div>
                        <h4>Josh Westfall</h4>
                        <p>Chief Revenue Officer – Tax Advisory</p>
                    </a>
                </div>
            </div>
            <div class="col-md-3">
                <div class="teams_box">
                    <a href="https://www.linkedin.com/in/nitin-a-b6a30012a/" data-toggle="modal" data-target="#nitin">
                        <div class="team_img">
                            <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/05/Mask-Group-30.png">
                        </div>
                        <h4>Nitin Aggarwal</h4>
                        <p>CEO – India</p>
                    </a>
                </div>
            </div>
            <div class="col-md-3">
                <div class="teams_box">
                    <a href="https://www.linkedin.com/in/llajaira-soto-3312b670/" data-toggle="modal"
                        data-target="#llajaira">
                        <div class="team_img">
                            <img
                                src="https://www.occamsadvisory.com/wp-content/uploads/2023/01/Llajaira-Soto_V1-150x150.png">
                        </div>
                        <h4>Llajaira Soto</h4>
                        <p>Vice-President Client Relations</p>
                    </a>
                </div>
            </div>
            <div class="col-md-3">
                <div class="teams_box">
                    <a href="https://www.linkedin.com/in/jamie-brown-33011916a/" data-toggle="modal"
                        data-target="#jamie">
                        <div class="team_img">
                            <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/01/Mask-Group-5.png">
                        </div>
                        <h4>Jamie Brown </h4>
                        <p>AVP – Client Relationship</p>
                    </a>
                </div>
            </div>
            <div class="col-md-3">
                <div class="teams_box">
                    <a href="https://www.linkedin.com/public-profile/in/maria-antonio-3a3344203/?challengeId=AQHSbbEZwyA6VwAAAXcX75L3Sn-3288pg-jQPb2osCvuFvTGOyrP7pNAqC6kpsvcz419bEn1eyWiStGswkPJ_sU1z2YMJ_-rrw&submissionId=1ab0154d-fb78-5b16-a0cb-bb3daa108463"
                        data-toggle="modal" data-target="#maria">
                        <div class="team_img">
                            <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/01/Mask-Group-4.png">
                        </div>
                        <h4>Maria Antonio</h4>
                        <p>AVP – Client Success</p>
                    </a>
                </div>
            </div>
            <div class="col-md-3">
                <div class="teams_box">
                    <a href="https://www.linkedin.com/in/ca-rajat-garg-273a5a101/" data-toggle="modal"
                        data-target="#rajat">
                        <div class="team_img">
                            <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/01/Mask-Group-6.png">
                        </div>
                        <h4>Rajat Garg</h4>
                        <p>Vice-President Client Success</p>
                    </a>
                </div>
            </div>
            <div class="col-md-3">
                <div class="teams_box">
                    <a href="https://www.linkedin.com/in/leonard-e-9926008/?originalSubdomain=in" data-toggle="modal"
                        data-target="#leonard">
                        <div class="team_img">
                            <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/Leonard-El.png">
                        </div>
                        <h4>Leonard El </h4>
                        <p>AVP – Client Relationship</p>
                    </a>
                </div>
            </div>
            <div class="col-md-3">
                <div class="teams_box">
                    <a href="https://www.linkedin.com/in/nedeen/?originalSubdomain=in" data-toggle="modal"
                        data-target="#nedeen">
                        <div class="team_img">
                            <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/Nedeen-Nasser.png">
                        </div>
                        <h4>Nedeen Nasser</h4>
                        <p>Corporate Counsel</p>
                    </a>
                </div>
            </div>
            <div class="col-md-3">
                <div class="teams_box">
                    <a href="https://www.linkedin.com/search/results/all/?keywords=Shannon%20Robinson-Adkins&origin=GLOBAL_SEARCH_HEADER&sid=Xdu"
                        data-toggle="modal" data-target="#shannon">
                        <div class="team_img">
                            <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/05/Shannon-Adkins.png">
                        </div>
                        <h4>Shannon Robinson-Adkins</h4>
                        <p>Associate - Client Relations</p>
                    </a>
                </div>
            </div>
            <div class="col-md-3">
                <div class="teams_box">
                    <a href="https://www.linkedin.com/in/steven-miltonberg-55a196218/" data-toggle="modal"
                        data-target="#steven">
                        <div class="team_img">
                            <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/05/Steven-Miltonberg.png">
                        </div>
                        <h4>Steven Miltonberg</h4>
                        <p>AVP – Client Relationship</p>
                    </a>
                </div>
            </div>
            <div class="col-md-3">
                <div class="teams_box">
                    <a href="https://www.linkedin.com/in/priyanka-bathwal-54708365/" data-toggle="modal"
                        data-target="#priyanka">
                        <div class="team_img">
                            <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/08/Mask-Group-6.png">
                        </div>
                        <h4>Priyanka Bathwal</h4>
                        <p>AVP – Tax Advisory</p>
                    </a>
                </div>
            </div>
            <div class="col-md-3">
                <div class="teams_box">
                    <a href="https://www.linkedin.com/in/chris-torres-299056126/" data-toggle="modal"
                        data-target="#christopher">
                        <div class="team_img">
                            <img
                                src="https://www.occamsadvisory.com/wp-content/uploads/2023/03/Mask-Group-5658-e1680110669746.png">
                        </div>
                        <h4>Christopher Torres</h4>
                        <p>Executive Advisor – Business Origination</p>
                    </a>
                </div>
            </div>
            <div class="col-md-3">
                <div class="teams_box">
                    <a href="https://www.linkedin.com/in/amberekellogg/" data-toggle="modal" data-target="#amber">
                        <div class="team_img">
                            <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/03/Mask-Group-5657.png">
                        </div>
                        <h4>Amber E Kellogg</h4>
                        <p>VP - Affiliate Origination & Management</p>
                    </a>
                </div>
            </div>
            <div class="col-md-3">
                <div class="teams_box">
                    <a href="https://www.linkedin.com/in/amberekellogg/" data-toggle="modal" data-target="#brennan">
                        <div class="team_img">
                            <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/06/Brennan-Hiegel_2.png">
                        </div>
                        <h4>Brennan Hiegel</h4>
                        <p>Head - Partnerships</p>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="spacing"></div>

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
                        src="https://occamsadvisory.com/blog/wp-content/uploads/2023/12/1080x675_V3-1.webp"
                        alt="Card image cap">
                    <div class="deepin_body">
                        <h5 class="card-title">Conquering Complexities</h5>
                        <div class="et_pb_divider_internal_deepblog"></div>
                        <p class="card-text">Blog At A Glance: Introduction Real-Life Scenarios Frequently Asked Questions
                            Conclusion Sources and Citations Introduction In the high-stakes world of finance, navigating
                            major transactions like mergers, acquisitions, or divestitures can feel like traversing a...</p>
                        <div class="text-center deep_btn_1">
                            <!-- <a href="https://occamsadvisory.com/blog/growth-in-business-everything-you-need-to-know/"
                                                                                                                               target="_blank"><button class="slider_btn_org">Meet Us <i
                                                                                                                                 class="fas fa-arrow-right"></i></button></a> -->
                            <a href="https://occamsadvisory.com/blog/conquering-complexities-in-finance-mastering-mergers-acquisitions-and-divestitures-with-occams-advisory/"
                                target="_blank" class="orange_button"><span class="btn-text-orange">Read More<i
                                        class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 deep_card_block">
                <div class="deep_card">
                    <img class="card-img-top"
                        src="https://occamsadvisory.com/blog/wp-content/uploads/2023/12/1080x675_V1.webp"
                        alt="Card image cap">
                    <div class="deepin_body">
                        <h5 class="card-title">Diluting or Borrowing</h5>
                        <div class="et_pb_divider_internal_deepblog"></div>
                        <p class="card-text">Blog At A Glance: Introduction Real-Life Scenarios Frequently Asked Questions
                            Conclusion Sources and Citations Every business, at some point, grapples with the critical
                            question of how to finance its growth. Two primary options stand out: equity financing and
                            debt...</p>
                        <div class="text-center deep_btn_2">
                            <!-- <a href="https://occamsadvisory.com/blog/the-impact-of-us-debt-default-on-small-businesses-and-strategies-for-mitigation/"
                                                                                                                               target="_blank"><button class="slider_btn_org">Meet Us <i
                                                                                                                                 class="fas fa-arrow-right"></i></button></a> -->
                            <a href="https://occamsadvisory.com/blog/diluting-or-borrowing-choosing-the-right-funding-path-for-your-business/"
                                target="_blank" class="orange_button"><span class="btn-text-orange">Read More<i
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
                        <h5 class="card-title">Occams Advisory and Proprietary Fintech Platforms</h5>
                        <div class="et_pb_divider_internal_deepblog"></div>
                        <p class="card-text">Blog At A Glance: Introduction Real-Life Scenarios Frequently Asked Questions
                            Conclusion Sources and Citations Introduction In today's dynamic business landscape, navigating
                            the complexities of financial transactions can be a daunting task. Occams Advisory, a global...
                        </p>
                        <div class="text-center deep_btn_3">
                            <!-- <a href="https://occamsadvisory.com/blog/the-impact-of-the-covid-19-pandemic-on-the-hvac-industry-in-the-usa-and-the-role-of-employee-retention-tax-credit-in-recovery/"
                                                                                                                               target="_blank"><button class="slider_btn_org">Meet Us <i
                                                                                                                                 class="fas fa-arrow-right"></i></button></a> -->
                            <a href="https://occamsadvisory.com/blog/occams-advisorys-fintech-solutions-streamlining-business-financial-processes/"
                                target="_blank" class="orange_button"><span class="btn-text-orange">Read More<i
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
                    <img src="https://www.occamsadvisory.com/uploads/events/event-11/Ogt4WCEnEaIybjqOyLBo5q0GEqQX2QgZY2BJTmG0.webp" alt="event-teams-third"
                        class="img-fluid">
                </div>
                <div class="event-text-mobile event-text event-text-teams">
                    <p>25 October 2023 | El Conquistador Tucson, AZ</p>
                    <h1>Oro Valley Business Expo and Luncheon</h1>
                    <h6>Occams Advisory Inc. shone at the Oro Valley Business Expo and Luncheon with Amber Kellogg, AVP
                        Client Management, speaking. Held on Oct 25, 2023, at El Conquistador, Tucson, AZ, the event was a
                        hub of innovative ideas and networking.</h6>
                    <div class="text-center">
                        <a href="https://occamsadvisory.com/events/Oro-valley-chamber" target="_blank" class="orange_button"><span class="btn-text-orange">Read More
                                <i class="fas fa-arrow-right"></i></span></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-end mt-3">
            <a href="https://occamsadvisory.com/events" target="_blank">Browse All</a>
        </div>
    </div>


    <div class="spacing"></div>
    <x-help />
    <x-web.teams-popup />

@stop

@push('bottom_script')
    <script type="text/javascript">
        $('.team_slick-carousel').slick({
            infinite: true,
            slidesToShow: 1,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 2000,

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
@endpush
