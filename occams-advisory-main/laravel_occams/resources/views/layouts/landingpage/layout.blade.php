<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<?php
	// include "google_analytacs.php"
	?>
	<title>@yield('title')</title>
	<meta name="description" content="@yield('meta_description')" />
	<meta name="keywords" content="@yield('meta_keywords')" />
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

     {{-- script for popup  --}}
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"
    integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>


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

	@stack('top_css')
</head>

<body>

@yield('content')

@stack('bottom_script')

</body>


