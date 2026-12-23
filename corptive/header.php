<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<?php
	// include "google_analytacs.php"
	?>
	<title>
		<?php echo $title; ?>
	</title>
	<meta name="description" content=" <?php echo $meta; ?>" />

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
			/*			width: 100%;*/
			/*			font-size: 2px !important;*/
			line-height: 2.3;
		}

		.navi ul.dropdown li:hover {
			color: #0087be;
		}

		.dropdown {
			/*			border: 2px solid orange;*/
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
		.nav_dot{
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

				<ul class="navi">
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
												class="link nav_dot">Structure, Incorporation & Accounting Advisory</a></li>
										<li><a href="process-efficiency-compliance-tax-planning-filing" target="_blank"
												class="link nav_dot">Process Efficiency, Mobile Marketing & Data
												Analytics</a></li>
										<li><a href="brand-building-mobile-marketing-data-analytics" target="_blank"
												class="link nav_dot">Brand Building, Mobile Marketing & Data Analytics</a></li>
										<li><a href="digital-presence-social-media" target="_blank" class="link nav_dot">Digital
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
												class="link nav_dot">Financial Advisory and Transaction Integration</a></li>
										<li><a href="sell-side-ma" target="_blank" class="link nav_dot">Sell-side M&A</a>
										</li>
										<li><a href="buy-side-ma" target="_blank" class="link nav_dot">Buy-side M&A</a></li>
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
										<li><a href="proprietary-fintech-platform" target="_blank" class="link nav_dot">Property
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
									<!-- <ul class="dropdown-menu multi-level">
										<li><a href="#">Action</a></li>
										<li><a href="#">Another action</a></li>
										<li><a href="#">Something else here</a></li>
										<li class="divider"></li>
										<li><a href="#">Separated link</a></li>
										<li class="divider"></li>
										<li><a href="#">One more separated link</a></li>
										<li class="dropdown-submenu">
											<a href="#" class="dropdown-toggle" data-toggle="dropdown">Dropdown</a>
											<ul class="dropdown-menu">
												<li><a href="#">Action</a></li>
												<li class="dropdown-submenu">
													<a href="#" class="dropdown-toggle" data-toggle="dropdown">Dropdown</a>
													<ul class="dropdown-menu">
														<li class="dropdown-submenu">
															<a href="#" class="dropdown-toggle" data-toggle="dropdown">Dropdown</a>
															<ul class="dropdown-menu">
																<li><a href="#">Action</a></li>
																<li><a href="#">Another action</a></li>
																<li><a href="#">Something else here</a></li>
																<li class="divider"></li>
																<li><a href="#">Separated link</a></li>
																<li class="divider"></li>
																<li><a href="#">One more separated link</a></li>
															</ul>
														</li>
													</ul>
												</li>
											</ul>
										</li>
									</ul> -->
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
								</li><!-- 
								<li>
									<a href="#" class="dropdown-toggle" data-toggle="dropdown">Menu 2 <b class="caret"></b></a>
									<ul class="dropdown-menu">
										<li><a href="#">Action</a></li>
										<li><a href="#">Another action</a></li>
										<li><a href="#">Something else here</a></li>
										<li class="divider"></li>
										<li><a href="#">Separated link</a></li>
										<li class="divider"></li>
										<li><a href="#">One more separated link</a></li>
									</ul>
								</li> -->
							</ul>
						</div><!--/.nav-collapse -->
					</div>
				</div>
			</div>
		</div>
	</div>

</body>
<!-- <script>
	const hamburger = document.querySelector(".hamburger");
	const navMenu = document.querySelector(".navi")
	const loginMenu = document.querySelector(".login_menu")

	hamburger.addEventListener("click", () => {
		hamburger.classList.toggle("active");
		navMenu.classList.toggle("active");
		loginMenu.classList.toggle("active");
	})

	document.querySelectorAll(".link").forEach(n => n.addEventListener("click", () => {
		hamburger.classList.remove('active');
		navMenu.classList.remove('active');
		loginMenu.classList.remove('active');
	}))
</script> -->

</html>