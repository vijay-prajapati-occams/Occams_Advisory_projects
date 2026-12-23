<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>
    </title>
    <meta name="description" content="" />

    <link rel="stylesheet" type="text/css" href="assets/style/style.css">
    <link rel="icon" href="https://www.occamsadvisory.com/wp-content/uploads/2021/10/cropped-icon-new-32x32.png"
        type="image/jpeg" />
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.5.2/animate.min.css">
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.5.8/slick-theme.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.5.8/slick.css">
    <!-- <link rel="stylesheet" type="text/css" href="assets/style/bootstrap.min.css"> -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>

    <style type="text/css">
        .login_menu {
            display: flex;
            /* flex-wrap: wrap; */
            align-items: center;
            justify-content: flex-end;
        }

        .login_menu ul {
            display: flex;
            flex-wrap: wrap;
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
            padding: 0px;
        }

        .login_menu li {
            display: inline-block;
            line-height: 80px;
            margin: 0 5px;
            color: black;
        }

        .login_menu a:hover {
            color: orange !important;
        }

        .login_menu li a {
            font-size: 15px;
            padding: 7px 13px;
            color: black;
        }

        .navi li {
            display: inline-block;
            line-height: 80px;
            margin: 0 0px;
            color: black;
        }

        .navi li a:hover {
            color: #0087be;
        }

        .navi li a {
            display: block;
            font-size: 15px;
            padding: 7px 13px;
            border-radius: 3px;
            color: black;
        }

        #btn {
            background-color: white;
            padding: 4px 30px 4px 30px;
            border: 2px solid #f36b21 !important;
            box-shadow: 5px 5px 10px 0px rgb(178 178 178 / 40%) !important;
            border-radius: 23px;
            cursor: pointer;
        }

        #btn-connect-360 {
            background-color: white;
            padding: 0px;
            border: 2px solid #f36b21 !important;
            box-shadow: 5px 5px 10px 0px rgb(178 178 178 / 40%) !important;
            border-radius: 23px;
            cursor: pointer;
        }

        #btn-connect-360:hover {
            background-color: #f36b21;
            padding: 0px;
            border: 2px solid #f36b21 !important;
            box-shadow: 5px 5px 10px 0px rgb(178 178 178 / 40%) !important;
            border-radius: 23px;
            cursor: pointer;
            color: #fff;
        }

        #btn-smart-login {
            background-color: white;
            padding: 0px;
            border: 2px solid #f36b21 !important;
            box-shadow: 5px 5px 10px 0px rgb(178 178 178 / 40%) !important;
            border-radius: 23px;
            cursor: pointer;
        }

        #btn-smart-login:hover {
            background-color: #f36b21;
            padding: 0px;
            border: 2px solid #f36b21 !important;
            box-shadow: 5px 5px 10px 0px rgb(178 178 178 / 40%) !important;
            border-radius: 23px;
            cursor: pointer;
            color: #fff;
        }

        .logo {
            height: 44px;
        }

        .navi ul.dropdown li {
            display: block;
            /*          width: 100%;*/
            /*          font-size: 2px !important;*/
            line-height: 2.3;
        }

        .navi ul.dropdown li:hover {
            color: #0087be;
        }

        .dropdown {
            /*          border: 2px solid orange;*/
            border-radius: 10px;
            background-color: white;
        }


        .dropdown_login {
            padding: 12px;
            border-radius: 10px;
            background-color: white;
            position: absolute;
            right: 8%;
            box-shadow: 5px 5px 10px 0px rgb(178 178 178 / 40%) !important;
        }

        .dropdown_tax-credit {
            padding: 12px;
            border-radius: 10px;
            background-color: white;
            position: absolute;
            /* right: 10%; */
            box-shadow: 5px 5px 10px 0px rgb(178 178 178 / 40%) !important;
        }

        /* CSS for Disc shape icon before of link */
        /* .tax-credit-item ul li::before {
            content: "•";
            color: orange;
            font-size:15px;
        } */

        .login_menu ul.dropdown_login li {
            display: block;
            background-color: white;
            line-height: 2;

        }

        .login_menu ul.dropdown_tax-credit li {
            display: block;
            background-color: white;
            line-height: 1.6 !important;

        }

        .navi li ul.dropdown {
            position: absolute;
            z-index: 1;
            display: none;
            margin-top: -8px;

        }

        .login_menu li ul.dropdown_login {
            position: absolute;
            z-index: 1;
            display: none;
        }

        .login_menu li ul.dropdown_tax-credit {
            position: absolute;
            z-index: 1;
            display: none;
        }

        .navi li:hover ul.dropdown {
            display: block;
        }

        .login_menu li:hover ul.dropdown_login {
            display: block;
        }

        .login_menu li:hover ul.dropdown_tax-credit {
            display: block;
        }

        .navi .dropdown li a {
            padding: 1px;
            margin: 1px;
            font-size: 14px;
            font-weight: 400;
        }

        .hamburger {
            display: none;
            cursor: pointer;
            z-index: 9999;
        }

        .bar {
            /* position: absolute; */
            display: block;
            width: 25px;
            height: 3px;
            margin: 5px 0px 5px 500px;
            -webkit-transition: all 0.3s ease-in-out;
            transition: all 0.3s ease-in-out;
            background-color: black;
        }

        @media(max-width: 1200px) {
            .hamburger {
                display: block;
                position: absolute;
                top: 12%;
                right: 4%;
            }

            .hamburger.active .bar:nth-child(2) {
                opacity: 0;
            }

            .hamburger.active .bar:nth-child(1) {
                transform: translateY(8px) rotate(45deg);
            }

            .hamburger.active .bar:nth-child(3) {
                transform: translateY(-8px) rotate(-45deg);
            }

            .navi {
                position: fixed;
                left: -100%;
                top: 24%;
                display: flex;
                flex-direction: column;
                width: 100%;
                height: 50%;
                text-align: center;
                transition: 0.3s;
                z-index: 999;
            }

            /* .login_menu {
                display: inline-block;
                position: fixed;
                left: 0%;
                top: -28%;
                display: flex;
                flex-direction: column;
                width: 100%;
                height: 50%;
                text-align: center;
                transition: 0.3s;
                z-index: 99;
            } */
            /* .login_menu.active{
                left: 0;
            } */

            .navi li {
                line-height: 10px !important;
            }

            .navi.active {
                left: 0;
            }

            .login_menu.active {
                left: 100;
            }

            @media screen and (max-width:768px) {
                .login_menu .dropdown_login {
                    position: absolute;
                    left: 25%;
                }
            }

            @media screen and (max-width:1024px) {
                .login_menu .dropdown_login {
                    position: absolute;
                    left: 25%;
                }
            }
        }

        .input-box {
            position: relative;
            width: 100%;
            max-width: 60px;
            height: 55px;
            margin: 0 50px;
            background-color: #fff;
            border-radius: 6px;
            transition: all 0.5s ease-in-out;
        }

        .input-box.open {
            max-width: 350px;
        }

        .input-box input {
            position: relative;
            width: 100%;
            height: 100%;
            font-size: 16px;
            font-weight: 400;
            color: #333;
            padding: 0 15px;
            border: none;
            border-radius: 6px;
            outline: none;
            transition: all 0.5s ease-in-out;
        }

        .input-box.open input {
            padding: 0 15px 0 65px;
        }

        .input-box .search {
            position: absolute;
            top: 0;
            left: 0;
            width: 70px;
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #fff;
            border-radius: 6px;
            cursor: pointer;
        }

        .input-box.open .search {
            border-radius: 6px 0 0 6px;
        }

        .search .search-icon {
            font-size: 30px;
            color: #1c1c1c;
        }

        .input-box .close-icon {
            position: absolute;
            top: 50%;
            right: -45px;
            font-size: 30px;
            color: #1c1c1c;
            padding: 5px;
            transform: translateY(-50%);
            transition: all 0.5s ease-in-out;
            cursor: pointer;
            pointer-events: none;
            opacity: 0;
        }

        .input-box.open .close-icon {
            transform: translateY(-50%) rotate(180deg);
            pointer-events: auto;
            opacity: 1;
        }

        .fa-chevron-down:before {
            content: "\f078";
            padding: 7px;
        }

        .tax-credit-item ul li {
            text-decoration: dotted;
            line-height: 1 !important;
            list-style: inside;

        }

        .new_dropdown li a:hover {
            color: #f1783c;
        }

        .new_dropdown ul li:hover {
            color: #f1783c;
        }

        .mobile_menu {
            z-index: 9999;
            background-color: #fff;
        }

        .nav_dot {
            margin-left: 18px !important;
        }

        .nav_dot::before {
            position: absolute !important;
            border-radius: 20px;
            margin: 15px 20px 0px -16px !important;
            vertical-align: middle !important;
            display: inline-block !important;
            width: 6px !important;
            height: 6px !important;
            background: #FF6A00 !important;
            content: "" !important;
        }

        .work_with_us h1 {
            font-size: 30px;
            color: #1758a8;
            font-weight: 600;
            text-align: center;
        }

        .work_with_us h2 {
            font-size: 17px;
            color: #888888;
            text-align: center;
            font-weight: 100;
            line-height: 26px;
        }
    </style>
</head>

<body>

    <div class="container-fluid">
        <div class="row">
            <div class="transparent_menu navi_main display_none_mobile">

                <div class="col-md-2">
                    <a href="https://www.occamsadvisory.com/"><img class="logo img-fluid"
                            src="assets/Occams_Logo_SVG.svg"></a>
                </div>

                <ul class="navi" style="visibility: hidden;">
                    <li><a href="about" class="link">About</a></li>
                    <li><a href="#" class="link">Services<i class="fa-solid fa-chevron-down fa-xs"></i></a>
                        <ul class="dropdown dropdown_mega_menu mega_menu col-md-10">
                            <div class="row" style="    margin: -5px;">
                                <li class="col-md-4"><a
                                        style="color:#0087be; font-size:15px; font-weight:500;    padding-top: 13px;"
                                        href="business-services-growth-incubation"><span
                                            class="custom_menu_icon_1 mega_menu_sub">Business Services &
                                            Growth Incubation</span></a>
                                    <ul class="new_dropdown">
                                        <li><a href="structuring-incorporation-accounting-advisory" target="_blank"
                                                class="link nav_dot">Structure, Incorporation & Accounting Advisory</a>
                                        </li>
                                        <li><a href="process-efficiency-compliance-tax-planning-filing" target="_blank"
                                                class="link nav_dot">Process Efficiency, Mobile Marketing & Data
                                                Analytics</a></li>
                                        <li><a href="brand-building-mobile-marketing-data-analytics" target="_blank"
                                                class="link nav_dot">Brand Building, Mobile Marketing & Data
                                                Analytics</a></li>
                                        <li><a href="digital-presence-social-media" target="_blank"
                                                class="link nav_dot">Digital
                                                Presence & Social Media</a></li>
                                        <li><a href="information-technology-services" target="_blank"
                                                class="link nav_dot">Information Technology Services</a></li>
                                    </ul>
                                </li>
                                <li class="col-md-4">
                                    <a style="color:#0087be; font-size:15px; font-weight:500;    padding-top: 13px;"
                                        href="capital-markets-investment-banking"><span
                                            class="custom_menu_icon_2 mega_menu_sub">CAPITAL MARKETS &
                                            INVESTMENT BANKING</span></a>
                                    <ul class="new_dropdown">
                                        <li><a href="capital-raising-to-promote-growth" target="_blank"
                                                class="link nav_dot">Capital Raising to Promote Growth</a></li>
                                        <li><a href="financial-advisory-and-transaction-integration" target="_blank"
                                                class="link nav_dot">Financial Advisory and Transaction Integration</a>
                                        </li>
                                        <li><a href="sell-side-ma" target="_blank" class="link nav_dot">Sell-side
                                                M&A</a>
                                        </li>
                                        <li><a href="buy-side-ma" target="_blank" class="link nav_dot">Buy-side M&A</a>
                                        </li>
                                        <li><a href="decision-science-risk-assurance" target="_blank"
                                                class="link nav_dot">Decision Science and Risk Assurance</a></li>
                                    </ul>
                                </li>

                                <li class="col-md-4">
                                    <a style="color:#0087be; font-size:15px; font-weight:500;    padding-top: 13px;"
                                        href="financial-technology-payment-solutions"><span
                                            class="custom_menu_icon_2 mega_menu_sub">Financial Technology & Payment
                                            Solutions</span></a>
                                    <ul class="new_dropdown">
                                        <li><a href="merchant-accounts-across-the-globe" target="_blank"
                                                class="link nav_dot">Merchant Accounts Across the Globe</a></li>
                                        <li><a href="tailored-payment-solutions-verification-services" target="_blank"
                                                class="link nav_dot">Tailored Payment Solutions & Verification
                                                Service</a></li>
                                        <li><a href="customized-payment-risk-management-analytics" target="_blank"
                                                class="link nav_dot">Customized Payment Risk Management & Analytics</a>
                                        </li>
                                        <li><a href="proprietary-fintech-platform" target="_blank"
                                                class="link nav_dot">Property
                                                Fintech Plateform</a></li>
                                    </ul>
                                </li>
                            </div>

                        </ul>
                    </li>
                    <li><a href="#">Tax Credit<i class="fa-solid fa-chevron-down fa-xs"></i></a>
                        <ul class="dropdown tax_credit_nav col-md-2" style="width: 19%; padding-bottom:0px;">
                            <li><a href="" class="link disc-hide"
                                    style="font-weight:600; font-size:16px; color:#0087be; line-height:1;">Employee
                                    Retention Credit(ERC)</a></li>
                            <li><a href="employee-retention-tax-credits" class="link nav_dot">Employee
                                    Retention Credit</a></li>
                            <li><a href="https://occamsadvisory.com/blog/news/" class="link nav_dot">News</a></li>
                            <li><a href="faq" class="link nav_dot">FAQs</a></li>
                            <li><a href="research-and-development" class="link"
                                    style="font-weight:500;    padding-bottom: 30px; font-size:15px; color:#0087be; line-height:1;">Research
                                    & Development (R&D)</a></li>
                        </ul>
                    </li>
                    <li><a href="our-team" class="link">Team</a></li>
                    <li><a href="#">Resources<i class="fa-solid fa-chevron-down fa-xs"></i></a>
                        <ul class="dropdown resource_nav col-md-2">
                            <li><a href="https://occamsadvisory.com/blog/" class="link">Blogs</a></li>
                            <li><a href="https://occamsadvisory.com/blog/press-release-2/" class="link">Press
                                    Release</a></li>
                            <!-- <li><a href="#" class="link">Podcast</a></li>
                            <li><a href="#" class="link">Micro Insights</a></li> -->
                            <li><a href="testimonials" class="link">Client Testimonials</a></li>
                        </ul>
                    </li>
                    <li><a href="contact" class="link">Contact</a></li>
                    <li><a href="#"><span class="login-btn-cta">Login<i
                                    class="fa-solid fa-chevron-down fa-xs"></i></span></a>
                        <ul class="dropdown login_nav col-md-2">
                            <li class="pb-3 text-center link"><a
                                    href="https://portal.occamsadvisory.com/portal/wp-login.php"
                                    id="btn-connect-360">Connect 360 Login</a>
                            </li>
                            <li class="pt-1 text-center link"><a href="https://occams.sharepoint.com/sites/OccamsSmart"
                                    id="btn-smart-login">SMART Login</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
            <div class="mobile_menu mobile_display_block">
                <div class="navbar navbar-default navbar-fixed-top" role="navigation">
                    <div class="container">
                        <div class="navbar-header">
                            <div class="hamburger navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                                <spam class="bar"></spam>
                                <spam class="bar"></spam>
                                <spam class="bar"></spam>
                            </div>
                            <div class="col-md-2">
                                <a href="index"><img class="logo img-fluid" src="assets/Occams_Logo_SVG.svg"></a>
                            </div>

                        </div>
                        <div class="collapse navbar-collapse">
                            <ul class="nav navbar-nav">
                                <li class="active"><a href="#">Home</a></li>
                                <li>
                                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">Service <b
                                            class="caret"></b></a>
                                    <ul class="dropdown-menu multi-level">
                                        <li class="col-md-4"
                                            style="color:#0087be; font-size:15px; font-weight:500;    padding-top: 13px;">
                                            <span class="mega_menu_sub">Business Services & Growth Incubation</span>
                                        </li>
                                        <li class="col-md-4"
                                            style="color:#0087be; font-size:15px; font-weight:500;    padding-top: 13px;">
                                            <span class="mega_menu_sub">Capital Markets & Investment Banking</span>
                                        </li>
                                        <li class="col-md-4"
                                            style="color:#0087be; font-size:15px; font-weight:500;    padding-top: 13px;">
                                            <span class="mega_menu_sub">Financial Technology & Payment Solutions</span>
                                        </li>
                                    </ul>
                                </li>
                                <li>
                                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">Tax Credit <b
                                            class="caret"></b></a>
                                    <ul class="dropdown-menu">
                                        <a href="#" class="link disc-hide"
                                            style="font-weight:600; font-size:16px; color:#0087be; line-height:1;">Employee
                                            Retention Credit(ERC)</a>
                                        <li><a href="employee-retention-tax-credits" class="link">Employee Retention
                                                Credit</a>
                                        </li>
                                        <li><a href="https://revamp.occamsadvisory.com/blog/news/" class="link">News</a>
                                        </li>
                                        <li><a href="faq" class="link">FAQs</a></li>
                                        <a href="research-and-development" class="link"
                                            style="font-weight:500;    padding-bottom: 30px; font-size:15px; color:#0087be; line-height:1;">Research
                                            & Development (R&D)</a>
                                    </ul>
                                </li>
                                <li><a href="our-team" class="link">Team</a></li>
                                <li>
                                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">Resources <b
                                            class="caret"></b></a>
                                    <ul class="dropdown-menu">
                                        <li><a href="https://occamsadvisory.com/blog/" class="link">Blogs</a></li>
                                        <li><a href="https://revamp.occamsadvisory.com/blog/press-release-2/"
                                                class="link">Press Release</a></li>
                                        <li><a href="#" class="link">Podcast</a></li>
                                        <li><a href="#" class="link">Micro Insights</a></li>
                                        <li><a href="http://localhost/occams-revamp/testimonials.php"
                                                class="link">Client Testimonials</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>
<div class="container-fluid step step_form_main pt-5 pb-5" id="check_your_business_eligibility">
    <div class="row">
        <div class="step_main col-md-7">
            <p id="form-heading"><i>Learn how to get the</i></p>
            <h1><span>Employee Retention</span><br><span>Tax Credit for 2021</span> </h1>
            <h3>"Applied for PPP? Don’t worry you can still qualify for ERC"</h3>
            <div class="step_main_btn-mobile pt-3">
            </div>
            <div class="tax_video_erc_corptive col-md-7" style="padding-top: 30px;">
                <video class="video_scroll" controls="">
                    <source src="https://www.occamsadvisory.com/wp-content/uploads/2023/08/ERC-Video.webmhd.webm"
                        type="video/mp4">
                </video>
            </div>
        </div>

        <div class="col-md-5">
            <div class="" style="text-align: center;width: 80%;font-size: 24px; color: #fff; font-weight: 600;">Book a
                Free Consultation</div>
            <iframe src="https://calendly.com/occamsconnect/erc-initial-15-minute-meeting-lp1" width="80%"
                height="620px" frameborder="0" style=" border-radius: 22px;"></iframe>
        </div>
    </div>
</div>
<div class="container erc-lp-support pt-5 pb-5">
    <div class="row">
        <div class="col-md-12 text-center">
            <h1> <span class="erc-blue-color">Get the Support Your</span> <span class="erc-orange-color">Business
                    Deserves with ERC Tax Credits</span></h1>
            <h2 class="erc-grey-color">Dedicated
                specialists
                that will interpret highly complex program
                rules and <br> will be available to answer your questions.</h2>
        </div>
    </div>
</div>

<div class="container erc-lp-support pb-3">
    <div class="row">
        <div class="col-md-4"></div>
        <div class="col-md-5 erc_fact_mob">
            <h1><span class="erc-blue-color">ERC Facts</span> <span> |
                </span><span class="erc-orange-color"> No need to
                    Repay</span></h1>
            <ul class="erc_fact">
                <li>Businesses partially impacted by suspension orders may still qualify.</li>
                <li>Qualify for up to <b style="color: #666; font-family: Lato,arial, sans-serif;">$26,000</b> per
                    employee</li>
                <li>Over <b style="color: #666; font-family: Lato,arial, sans-serif;">16 Million</b> businesses qualify
                </li>
                <li>A firm of 20 Employees can possibly claim <b
                        style="color: #666; font-family: Lato,arial, sans-serif;">$500,000</b></li>
                <li>In 2021, 56% of firms showed a decrease in demand</li>
                <li><b style="color: #666; font-family: Lato,arial, sans-serif;">1 Billion+</b> ERC’s claimed for
                    small-businesses</li>
                <li>The credit can be <b style="color: #666; font-family: Lato,arial, sans-serif;">claimed
                        retroactively</b> starting 2020</li>
            </ul>
            <div class="pt-2" style="padding-left: 50px;">
                <a href="#check_your_business_eligibility"><button class="erc-fact-btn"> Check Your Business
                        Eligibility<i class="fas fa-arrow-right"></i></button></a>
            </div>
        </div>
    </div>
</div>
<div class="container pt-3">
    <div class="row">
        <div class="col-md-12 text-center">
            <h1> <span class="erc-blue-color">Small Business</span> <span class="erc-orange-color">Success
                    Stories</span></h1>
            <h2 class="erc-grey-color">Below are the tax
                credits that we helped our clients qualify for under the CARES Act.</h2>
        </div>
    </div>
</div>

<div class="container">
    <div class="row">
        <!-- <div class="col-md-12"> -->
        <div class="slider_slick">
            <div class="slide ">
                <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/07/slider-image-1.webp" alt=""
                    class="img-fluid">
            </div>
            <div class="slide">
                <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/07/slider-image-2.webp" alt=""
                    class="img-fluid" />
            </div>
            <div class="slide">
                <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/07/slider-image-3.webp" alt=""
                    class="img-fluid" />

            </div>
            <div class="slide">
                <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/07/slider-image-4.webp" alt=""
                    class="img-fluid" />

            </div>
            <div class="slide">
                <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/07/slider-image-5.webp" alt=""
                    class="img-fluid" />

            </div>
        </div>
        <!-- </div> -->
    </div>
</div>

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
                    <a href="#book_free"><button class="book_free_btn"> <i class="fas fa-arrow-right"></i>Book Free
                            Consultation</button></a>
                </div>
            </div>

        </div>
        <div class="col-md-6 mobile_display_none left-space-expert talk_expert_img">
            <div class="row">
                <div class="col-md-6 text-center">
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/07/Anupam-Satyasheel.webp"
                        alt=" Anupam Satyasheel" width="150" height="150" class="img-fluid">
                    <a href="https://www.linkedin.com/in/anupamsatyasheel/" target="_blank">
                        <p><i class="fa-brands fa-linkedin"></i> Anupam Satyasheel <br>22+ Years Experience</p>
                    </a>

                </div>
                <div class="col-md-6 text-center">
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/07/david-King.webp"
                        alt="David King" width="150" height="150" class="img-fluid">
                    <a href="https://www.linkedin.com/in/thekingconsulting/" target="_blank">
                        <p><i class="fa-brands fa-linkedin"></i> David King <br>20+ Years Experience</p>
                    </a>

                </div>
                <div class="col-md-6 text-center">
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/07/maria-antonia.webp"
                        alt="Maria Antonia" width="150" height="150" class="img-fluid">
                    <a href="https://www.linkedin.com/in/maria-antonio-3a3344203/" target="_blank">
                        <p><i class="fa-brands fa-linkedin"></i> Maria Antonia <br>7+ Years Experience</p>
                    </a>

                </div>
                <div class="col-md-6 text-center">
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/07/rajat-garg.webp"
                        alt="Rajat Garg" width="150" height="150" class="img-fluid">
                    <a href="https://www.linkedin.com/in/ca-rajat-garg-273a5a101/" target="_blank">
                        <p><i class="fa-brands fa-linkedin"></i> Rajat Garg <br>12+ Years Experience</p>
                    </a>

                </div>
            </div>

        </div>
        <div class="col-xs-12 mobile_display_block pt-4">
            <div class="row">
                <div class="slider_slick-team col-md-12">
                    <div class="slide text-left">
                        <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/07/Anupam-Satyasheel.webp"
                            alt=" Anupam Satyasheel" height="150" class="mx-auto">
                        <a href="https://www.linkedin.com/in/anupamsatyasheel/" target="_blank">
                            <p><i class="fa-brands fa-linkedin"></i> Anupam Satyasheel <br>22+ Years Experience</p>
                        </a>
                    </div>
                    <div class="slide text-left">
                        <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/07/david-King.webp"
                            alt="David King" height="150" class="mx-auto">
                        <a href="https://www.linkedin.com/in/thekingconsulting/" target="_blank">
                            <p><i class="fa-brands fa-linkedin"></i> David King <br>20+ Years Experience</p>
                        </a>
                    </div>
                    <div class="slide text-left">
                        <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/07/maria-antonia.webp"
                            alt="Maria Antonia" height="150" class="mx-auto">
                        <a href="https://www.linkedin.com/in/maria-antonio-3a3344203/" target="_blank">
                            <p><i class="fa-brands fa-linkedin"></i> Maria Antonia <br>7+ Years Experience</p>
                        </a>

                    </div>
                    <div class="slide text-left">
                        <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/07/rajat-garg.webp"
                            alt="Rajat Garg" height="150" class="mx-auto">
                        <a href="https://www.linkedin.com/in/ca-rajat-garg-273a5a101/" target="_blank">
                            <p><i class="fa-brands fa-linkedin"></i> Rajat Garg <br>12+ Years Experience</p>
                        </a>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="container pt-5">
    <div class="row d-flex justify-content-center">
        <div class="fortune col-md-12 mx-auto">
            <p class="">Featured In:</p>
            <div class="et_pb_module et_pb_image et_pb_image_6 text-center">
                <a href="https://www.ft.com/content/6ee8f978-a2e0-4644-b7c7-0718a334adb7" target="_blank"><img
                        src="https://www.occamsadvisory.com/wp-content/uploads/2023/07/fortune.webp" alt=""
                        class="img-fluid" width="107" height="25"></a>
            </div>
            <div class="et_pb_module et_pb_image et_pb_image_7">
                <a href="https://www.ft.com/content/6ee8f978-a2e0-4644-b7c7-0718a334adb7"><img
                        src="https://www.occamsadvisory.com/wp-content/uploads/2023/07/financial-times.webp"
                        class="img-fluid" width="81" height="80" alt=""></a>
            </div>
            <div class="et_pb_module et_pb_image et_pb_image_8">
                <a href="https://www.inc.com/inc5000/2021"><img
                        src="https://www.occamsadvisory.com/wp-content/uploads/2023/07/inc5000-badge.webp"
                        class="img-fluid" width="81" height="80" alt=""></a>
            </div>
        </div>
    </div>
</div>


<?php
include "video_testimonial.php";
?>

<div class="spacing"></div>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-8 mx-auto work_with_us">
            <h1>Why Work With Us</h1>
            <h2>Most businesses qualify, even if your CPA or “tax professional” suggests you don't.</h2>
        </div>
    </div>
</div>
<div class="container mt-5">
    <div class="row">
        <div class="col-md-8 mx-auto work_with_us">
            <h1>No Fees Unless You Get Refunds</h1>
            <h2>Our service is led by a team of experts who specialize in the ERTC. With years of experience in the tax
                industry, our
                team know the ins and outs of the credit and can help your business get the most out of it. By choosing
                our service,
                you can rest assured that your tax filings will be handled by the best in the business.</h2>
        </div>
    </div>
</div>
<div class="container mt-5">
    <div class="row">
        <div class="col-md-8 mx-auto work_with_us">
            <h1>Audit Protection Program</h1>
            <h2>When it comes to taxes, audits can be a nightmare for businesses. That's why we offer audit protection
                for all of our
                clients. With our service, you can be confident that your tax filings are accurate and complete, and in
                the unlikely
                event that your business is audited, we will be there to help you navigate the process.</h2>
        </div>
    </div>
</div>
<div class="container mt-5">
    <div class="row">
        <div class="col-md-8 mx-auto work_with_us">
            <h1>Complete Disclosure</h1>
            <h2>We believe in complete transparency when it comes to your taxes. That's why we provide complete
                disclosure of all
                fees and charges upfront, so you know exactly what you're paying for. We also provide detailed reports
                on your tax
                filings, so you can see exactly how the credit is benefiting your business.</h2>
        </div>
    </div>
</div>
<div class="container mt-5">
    <div class="row">
        <div class="col-md-8 mx-auto work_with_us">
            <h1>Award Winning Support</h1>
            <h2>We understand that time is money,especially for business. That's why we pride ourselves on quick and
                prompt customer service service. Our team is available to answer your question and provide expert
                guidance at any time, so you can get support you need when you need it.</h2>
        </div>
    </div>
</div>

<div class="spacing"></div>

<div class="container">
    <div class="row">
        <div class="col-md-12 faq_align">
            <h1>– FAQ’s</h1>
            <div class="accordian pt-5">
                <div class="card_1">
                    <div class="card-header">
                        <h3>What is the Employee Retention Tax Credit (ERTC) and how is it different from the
                            Payroll Protection Program (PPP)?</h3>
                        <span class="fa fa-minus"></span>
                    </div>
                    <div class="card-body">
                        <p>The <b>Coronavirus Aid, Relief, and Economic Security Act</b> (also known as the <b>CARES
                                Act</b> ) was
                            signed into law on March 27, 2020. It included two programs to assist businesses with
                            keeping workers employed: the <b>Payroll Protection Program (PPP)</b> administered by
                            the <i>Small
                                Business Adminstration</i> and <b>Employee Retention Tax Credit (ERTC)</b>
                            administered by the
                            Internal Revenue Service. </p><br>

                        <p>PPP funds are distributed based on 2.5 months of payroll and a minimum of 80% of the
                            funds must be used on payroll to be eligible for forgiveness. Additionally, PPP funds
                            are not taxable as revenue and you may still take deductions for the payroll covered by
                            PPP.</p><br>

                        <p>ERTC tax credits, however, are credits (or refunds) for a percentage of payroll in each
                            quarter that you qualify. There are specific rules for determining eligibility by
                            quarter, and limiting the dollars that can be claimed for each employee.</p>

                    </div>
                </div>

                <div class="card_1">
                    <div class="card-header">
                        <h3>ERC eligibility requirements</h3>
                        <span class="fa fa-plus"></span>
                    </div>
                    <div class="card-body">
                        <p>Employer eligibility is largely determined by one of two key factors, at least one of
                            which must apply in the calendar quarter the employer wishes to utilize the credit: Full
                            or partial closure due to a government order. A business is eligible for the ERC if they
                            were forced to fully or partially suspend operations (FPSO) or reduce business because
                            of a government COVID-19 order. Credit applies only for the part of the quarter the
                            business is suspended, not the entire quarter. There are certain businesses that
                            generally do not meet this description and would not qualify:</p>
                        <p>Those considered essential, unless they have supply of critical material or goods
                            disrupted in a manner that affects their ability to continue to operate. Businesses
                            shuttered but continuing their operations largely as normal (telework). A significant
                            decline in gross receipts</p>
                        <p>For tax year 2020, the business must have seen a 50 percent drop in gross receipts when
                            comparing a quarter in 2020 with the corresponding quarter in 2019.Beginning in 2021,
                            businesses must have seen more than a 20 percent drop in gross receipts in Q1 and Q2
                            compared to the same quarter in 2019. A new business is allowed to use gross receipts
                            for the quarter in which it started business as a reference for any quarter in which it
                            did not have 2019 figures.</p>
                    </div>
                </div>

                <div class="card_1">
                    <div class="card-header">
                        <h3>What are “qualified wages” and how to claim credits?</h3>
                        <span class="fa fa-plus"></span>
                    </div>
                    <div class="card-body">
                        <p>Qualified wages are compensation paid by an employer to some or all FTE’s in the relevant
                            quarter. Qualified wages include the employer’s qualified health plan expenses that are
                            allocable to the wages.The ERC is applied to employer’s contribution to Social Security
                            & Medicare taxes and is fully refundable. In order to claim ERC, you must calculate
                            total qualified wages and the related health insurance costs for each quarter, and
                            retroactively claim the credit through Form 941-X.</p><br>
                        <p><b>The Million Dollar Question is . . . Do They Have The Time?</b></p>
                        <ul>
                            <li>Do they have the time to dig into the text of American Rescue Plan Act of 2021</li>
                            <li>And its accompanying referenced laws like: <b>CARES Act, Families First Act, Payroll
                                    &
                                    Healthcare Enhancement Act, PPP Payroll Flexibility Act</b> and the
                                <b>Consolidated
                                    Appropriations Act. </b>
                            </li>
                            <li>Time to read the <b>IRS Interpretations and FAQ’s</b>? And cross-reference those
                                definitions with that of PPP which was separately defined and dissimilarly
                                interpreted in the <b>Small Business Administration’s Bulletins and IFRs?</b></li>
                            <li>Do they have the time to ensure accuracy in eligibility determination, maximize your
                                computation and create the supporting documentation you’ll need to support an IRS
                                audit of employer taxes?</li>
                        </ul>
                        <p>So far, we have not found a bookkeeper who is able to take all this on, while handling
                            the day-to-day of bookkeeping. If yours can, then take them up on their offer. We’re
                            happy to take a second look.</p>
                    </div>
                </div>

                <div class="card_1">
                    <div class="card-header">
                        <h3>How does the number of employees factor into the ERC?</h3>
                        <span class="fa fa-plus"></span>
                    </div>
                    <div class="card-body">
                        <p>The rules are different depending on how many employees you have. The updated 2021
                            program bumped these categories up from 100 full-time employees (FTE’s) in 2019 to 500
                            FTE’s in 2019. Employers with 500 or fewer FTE’s in 2019 can apply the ERC towards all
                            qualified wages paid to employees during those quarters, whether or not employees were
                            working at the time. Employers with more than 500 full-time employees can apply the ERC
                            towards qualified wages paid to employees who were not working during a quarter because
                            the business suspended operations or had a significant decline in gross receipts. These
                            employers can only count wages up to the amount that the employee would have been paid
                            for working an equivalent duration during the 30 days immediately preceding the period
                            of economic hardship.</p>
                    </div>
                </div>

                <div class="card_1">
                    <div class="card-header">
                        <h3>I got PPP funds already. Can I also get ERTC?</h3>
                        <span class="fa fa-plus"></span>
                    </div>
                    <div class="card-body">
                        <p>Initially with the <b>CARES Act,</b> employers could choose to apply for PPP or claim
                            ERTC credits, but not both.</p><br>
                        <p>PPP was more beneficial than ERTC for most businesses (for reasons we won’t go into here)
                            and so most businesses with under 500 employees received forgivable PPP Loans.</p><br>
                        <p>On March 11, 2021, <b>The American Rescue Plan Act of 2021</b> was signed into law and
                            included many modifications and expansions to existing elements of previous stimulus
                            programs.</p><br>
                        <p>Noteworthy modifications for business owners included:</p>
                        <ul>
                            <li><b>Businesses who applied for and received PPP funds could now also claim ERTC
                                    credits.</b></li>
                            <li>ERTC credits could be <b>retroactively claimed</b> for businesses that qualified in
                                2020.</li>
                            <li>ERTC credits were extended through 9/30/21 with lower qualification requirements.
                            </li>
                            <li>The per-employee cap on qualifying wages increased from $10,000 for all of 2020 to
                                $10,000 per quarter for the first 3 quarters of 2021.</li>
                            <li>The refundable credit amount increased from 50% of qualifying wages in 2020 to 70%
                                in 2021.</li>
                        </ul>
                        <p>So the short answer is <b>“Yes”</b> . . . you can claim ERTC even if you received PPP
                            funds.</p>
                    </div>
                </div>

                <div class="card_1">
                    <div class="card-header">
                        <h3>How do I apply for ERTC tax credits?</h3>
                        <span class="fa fa-plus"></span>
                    </div>
                    <div class="card-body">
                        <p>Unlike the <b>Payroll Protection Program</b> (administered by the Small Business
                            Administration), there is actually no “application process” for the <b>Employee
                                Retention Tax Credits.</b></p><br>
                        <p>You simply claim the ERTC tax credit like you would any other tax credit – by asserting
                            to the IRS that you can legally claim the credit.</p><br>
                        <p>When you claim a child tax credit, you do so by asserting this fact on your Form 1020
                            Personal Income Tax Return.</p><br>
                        <p>The difference is that when you claim an ERTC tax credit, you do so on your Form 941
                            Employer Quarterly Tax Filing.</p><br>
                        <p>For prior quarters, you must file an amended form (the Form 941-X) to reduce your current
                            quarter’s tax contribution and request a refund of excess credits (which is highly
                            likely).</p><br>
                        <p>Another perk of ERTC, is that since you can often estimate these credits in advance of
                            distributing cash for payroll, you can file a Form 7200 to receive a cash advance to
                            avoid waiting until the end of the quarter to apply for the refund.</p>
                    </div>
                </div>

                <div class="card_1">
                    <div class="card-header">
                        <h3>My revenue in Q1 2021 is back to pre-pandemic levels - so I must be ineligible - right?
                        </h3>
                        <span class="fa fa-plus"></span>
                    </div>
                    <div class="card-body">
                        <p>Even though you may feel like revenue is back to normal, there are some items you want to
                            consider before passing on this ERTC assessment.</p><br>
                        <p>First, even if revenues have returned to “normal” in 2021, you <b>may have qualified in
                                2020 and you can retroactively claim those credits.</b> That eligibility criteria in
                            2020 was based on revenue declines from 2019, or if your business was partially or fully
                            closed due to governmental mandate.</p><br>
                        <p>Second, while your revenue may have returned to “normal” in Q1 2021, remember that <b>we
                                are comparing your Q1 2021 to Q1 2019.</b> If 2019 was a year of growth for your
                            business, then your revenue levels 2 years ago may have been much less than Q1 2020.</p>
                        <br>
                        <p>And lastly, if your revenues were down in <b>Q4 2020 by just 20% compared to Q4 2019,</b>
                            then you may also be eligible for Q1 2021. There is a safe harbor provision that few
                            advisors are talking about, and it means that many businesses are qualifying for $7,000
                            per employee in Q1 2021.</p><br>
                        <p>I know, it seems too good to be true, but the government wants to incentivize and reward
                            you for keeping US residents employed and money flowing through our economy as we
                            rebuild bigger and stronger than before.</p>
                    </div>
                </div>

                <div class="card_1">
                    <div class="card-header">
                        <h3>I thought payroll taxes deferred in 2020 had to be re-paid. Does ERTC work the same way?
                        </h3>
                        <span class="fa fa-plus"></span>
                    </div>
                    <div class="card-body">
                        <p>You are most likely referring to a provision of the <b>CARES Act</b> that allowed
                            employers to defer the deposit and payment of the employer’s share of Social Security
                            taxes. Those deferrals must then be repaid – with at least 50% of the balance due by
                            12/31/21 and the remaining balance due by 12/31/22.</p><br>
                        <p>ERTC credits are <b>NOT</b> a deferral. They are dollar-for-dollar credits against wages
                            you’ve paid. Not taxes you’ve paid, but actual wages.</p><br>
                        <p>These credits can offset future tax contributions or you can receive a refund check –
                            it’s your choice.</p>
                        <p>And you will <b>NOT</b> have to re-pay these funds (unless, of course, you don’t provide
                            adequate documentation in the course of an audit).</p>
                    </div>
                </div>

                <div class="card_1">
                    <div class="card-header">
                        <h3>Why isn't my bank talking about this?</h3>
                        <span class="fa fa-plus"></span>
                    </div>
                    <div class="card-body">
                        <p>Your banker was probably very helpful when it came to getting your PPP funds because they
                            were effectively signing you to an SBA-guaranteed loan. The SBA paid the bank
                            administrative fees based on the PPP loans they made, and so they were incentivized to
                            educate you about the program and get all your paperwork in order.</p><br>
                        <p>Compared to the ERTC, the PPP program was also a rather simple calculation. 2 ½ times
                            your average monthly payroll including health insurance and state unemployment taxes.
                        </p><br>
                        <p>From the conversations we’ve had with bankers, they have no interest in involving
                            themselves in your employment tax compliance. For them it is a liability and beyond
                            their scope of services.</p>
                    </div>
                </div>

                <div class="card_1">
                    <div class="card-header">
                        <h3>Will my Tax CPA handle this for me since they handle my income tax returns?</h3>
                        <span class="fa fa-plus"></span>
                    </div>
                    <div class="card-body">
                        <p>Whether your tax accountant is a CPA or EA, he or she most likely only prepares your
                            Federal and State Income Tax Returns. However, ERTC credits are claimed against
                            Employment Taxes on Form 941, and cash advanced through Form 7200.</p><br>
                        <p>The complexity of the ERTC program is a beast unto itself and every tax accountant we’ve
                            talked to has said they focus on staying up-to-date on the ever-evolving income tax
                            code, and they can’t now become experts in the ERTC program as well.</p><br>
                        <p>If your tax accountant is comfortable determining your eligibility by quarter and year,
                            computing your credits, and preparing contemporaneous documentation to support an IRS
                            audit, then you should certainly let them handle all of this.</p><br>
                        <p>If you want a second set of eyes on this, we’re happy to take a look.</p>
                    </div>
                </div>

                <div class="card_1">
                    <div class="card-header">
                        <h3>What about my Payroll Service Provider? Shouldn't they be on top of this?</h3>
                        <span class="fa fa-plus"></span>
                    </div>
                    <div class="card-body">
                        <p>Your Payroll Service does an excellent job of executing the fundamentals of paying your
                            employees, paying your employment taxes and filing your quarterly reports.</p><br>
                        <p>But computing your ERTC credits requires visibility into your P&L and PPP forgiveness
                            applications. Not only that, but the complex requirements around eligibility and
                            allocating ERTC credits at the employee-level while accounting for annual and quarterly
                            qualifying wage gaps and . . . well, you can probably tell why Payroll Services are not
                            offering to do all of this for you.</p><br>
                        <p>The Payroll Services that we’ve worked with so far are happy to provide the payroll
                            registers that we need to perform the allocations. And they are happy to file the
                            <b>Amended Form 941-X</b> with the IRS on our client’s behalf.
                        </p><br>
                        <p>But that’s the extent of it.</p><br>
                        <p>In fact, most wise Payroll Services are asking clients to sign an indemnification waiver
                            before submitting a Form 941-X because the Payroll Service can take no responsibility
                            for the accuracy of the ERTC credits you are claiming.</p><br>
                        <p>For them to involve themselves in the intricacies of this calculation, it is a liability
                            and beyond their scope of services.</p>
                    </div>
                </div>

                <div class="card_1">
                    <div class="card-header">
                        <h3>Why did the IRS issue a warning about 3rd party processing companies?</h3>
                        <span class="fa fa-plus"></span>
                    </div>
                    <div class="card-body">
                        <p>The IRS issued these warnings, as there are many fly-by-night, so-called ERC “experts” or
                            “consultants” that are misrepresenting their experiences and the parameters of the ERC
                            program to employers. The ERC is a complicated tax program that requires deep expertise
                            and understand of the nuances. When choosing an ERC company look for companies with a
                            proven real track record and watch out for red flags (e..g, large upfront cost, no CPAs
                            or tax professionals on staff)</p>
                    </div>
                </div>

                <div class="card_1">
                    <div class="card-header">
                        <h3>How long does the IRS have to audit my ERC?</h3>
                        <span class="fa fa-plus"></span>
                    </div>
                    <div class="card-body">
                        <p>“The IRS Audit period for ERC is:</p>
                        <p>3 years for 2020 and Q1,Q2 of 2021</p>
                        <p>5 years for Q3 of 2021 “</p>
                    </div>
                </div>

                <div class="card_1">
                    <div class="card-header">
                        <h3>Are there any restrictions on how I can spend my ERC refund?</h3>
                        <span class="fa fa-plus"></span>
                    </div>
                    <div class="card-body">
                        <p>Unlike a loan or other form of business funding, the Employee Retention Credit (ERC) is a
                            fully refundable tax credit that does not come with limitations on how it can be spent.
                            As a result, businesses that qualify for the ERC can choose to spend their refund in any
                            way they see fit.</p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
<?php
include "footer.php";
?>

<script>
    window.onload = function () {
        $('.slider_slick').slick({
            autoplay: true,
            autoplaySpeed: 1500,
            arrows: false,
            prevArrow: '<button type="button" class="slick-prev"></button>',
            nextArrow: '<button type="button" class="slick-next"></button>',
            centerMode: false,
            slidesToShow: 4,
            slidesToScroll: 1,
            responsive: [
                {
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
                        slidesToScroll: 1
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