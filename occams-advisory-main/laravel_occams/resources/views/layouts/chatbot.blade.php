<!DOCTYPE html>
<html lang="en">

<head>

    <!-- TrustBox script -->
    <script type="text/javascript" src="//widget.trustpilot.com/bootstrap/v5/tp.widget.bootstrap.min.js" async></script>
    <!-- End TrustBox script -->

    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <meta name="description" content="@yield('meta_description')" />
    <meta name="keywords" content="@yield('meta_keywords')" />
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/style/event-style.css') }}">
    {{-- <link rel="stylesheet" type="text/css" href="{{ asset('assets/style/style.css') }}"> --}}
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/style/output.css') }}">
    {{-- <link rel="stylesheet" type="text/css" href="{{ asset('assets/style/auth.css') }}"> --}}
    <link rel="icon" href="https://www.occamsadvisory.com/wp-content/uploads/2021/10/cropped-icon-new-32x32.png"
        type="image/jpeg" />
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.5.2/animate.min.css">
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.5.8/slick-theme.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.5.8/slick.css">
    <link rel="stylesheet" type="text/css" href="assets/style/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

    {{-- swiper slider  --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    {{-- service slider css  --}}

    <link rel="stylesheet" href="{{ asset('assets/style/service-slider-css.css') }}">

    {{-- new slick css  --}}
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css" />

    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />

    @include('layouts.web.google_analytacs')

    {{-- animation script  --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/animejs/3.2.2/anime.min.js"
        integrity="sha512-aNMyYYxdIxIaot0Y1/PLuEu3eipGCmsEUBrUq+7aVyPGMFH8z0eTP0tkqAvv34fzN6z+201d3T8HPb1svWSKHQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="./assets/js/website-animation.js"></script>
    <script src="./assets/js/tracker.js"></script>


    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- TrustBox script -->
    <script type="text/javascript" src="//widget.trustpilot.com/bootstrap/v5/tp.widget.bootstrap.min.js" async></script>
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
            color: #000000;
        }

        .navi li a:hover {
            color: #0087be;
        }

        .navi li button {
            font-weight: 600 !important;
            font-family: inter;
        }

        .navi li button:hover {
            color: #0087be;
        }

        .navi li a {
            display: block;
            font-size: 16px;
            padding: 7px 13px;
            border-radius: 3px;
            color: black;
            font-family: inter;
            font-weight: 600 !important;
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
            padding: 2px 10px 2px 20px;
            border: 2px solid #f36b21 !important;
            box-shadow: 5px 5px 10px 0px rgb(178 178 178 / 40%) !important;
            border-radius: 23px;
            cursor: pointer;
        }

        #btn-connect-360:hover {
            background-color: #f36b21;
            border: 2px solid #f36b21 !important;
            box-shadow: 5px 5px 10px 0px rgb(178 178 178 / 40%) !important;
            border-radius: 23px;
            border: 2px solid #fff !important;
            cursor: pointer;
            color: #fff;
        }

        .btn-text-login:hover {
            transform: translateX(-7px);
            transition: all 0.3s ease-in-out;
            display: inline-block;
        }

        .btn-text-login .fas {
            opacity: 0;
            color: white;
        }

        .btn-text-login:hover .fas {
            opacity: 1;
            transition: all 0.5s ease-in-out;
            transform: translateX(70%) !important;
        }

        #btn-smart-login {
            text-align: center !important;
            background-color: white;
            padding: 2px 10px;
            border: 2px solid #f36b21 !important;
            box-shadow: 5px 5px 10px 0px rgb(178 178 178 / 40%) !important;
            border-radius: 23px;
            cursor: pointer;
        }

        #btn-smart-login:hover {
            background-color: #f36b21;
            padding: 2px 10px;
            border: 2px solid #f36b21 !important;
            box-shadow: 5px 5px 10px 0px rgb(178 178 178 / 40%) !important;
            border-radius: 23px;
            border: 2px solid #fff !important;
            cursor: pointer;
            color: #fff;
        }

        #btn-smart-login .fas {
            opacity: 0;
            color: white;
        }

        #btn-smart-login:hover .fas {
            opacity: 1;
            transform: translateX(100%);
            transition: all 0.5s ease-in-out;
        }

        .logo {
            height: 41px;
            transition: all 0.3s ease-in-out;
        }

        .navi ul.dropdown li {
            display: block;
            line-height: 2.3;
        }

        .navi ul.dropdown-ser li {
            display: block;
            line-height: 2;
        }

        .navi ul.dropdown li:hover {
            /*            color: #0087be;        */
            color: #000000;
        }

        .navi ul.dropdown-ser li:hover {
            /*            color: #0087be;*/
            color: #000000;
        }

        .dropdown {
            border-radius: 10px;
            background-color: white;
            box-shadow: 3px 4px 6px 1px rgba(185, 185, 185, 0.28);
        }

        .dropdown-ser {
            background-color: #F8F8F8;
            box-shadow: 3px 4px 6px 1px rgba(185, 185, 185, 0.28);
            border-bottom: 6px solid #F36B21;
            overflow-y: auto !important;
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
            box-shadow: 5px 5px 10px 0px rgb(178 178 178 / 40%) !important;
        }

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
            position: fixed !important;
            z-index: 1;
            display: none;
            margin-top: -7px;

        }

        .navi li ul.dropdown-ser {
            position: fixed;
            z-index: 1;
            display: none;
            top: 98px;
            right: 0 !important;
            border-top: 2px solid #EBEBEB;
        }

        .login_menu li ul.dropdown_login {
            position: fixed !important;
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

        .navi li:hover ul.dropdown-ser {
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
            line-height: 25px
        }

        .navi .dropdown-ser li a {
            line-height: 30px;
            padding: 1px;
            margin: 1px;
            font-size: 14px;
            font-weight: 400 !important;
            color: #000000cc;
        }

        .hamburger {
            display: none;
            cursor: pointer;
            z-index: 9999;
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
            color: #f1783c !important;
            /* font-weight: 600; */
        }

        .new_dropdown ul li:hover {
            /* color: #f1783c; */
        }

        .mobile_menu {
            z-index: 9999;
            background-color: #fff;
        }

        .nav_dot {
            margin-left: 18px !important;
        }

        .mega-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 30px 0px 0px 0px;
        }

        .mega-title a {
            padding-left: 0px !important;
        }

        .mega-head-align {
            display: flex;
            flex-direction: column;
            padding-top: 15px;
        }

        .mega-head-align a {
            padding-left: 0px;
        }

        .mega-head-align img {
            margin-left: 0px;
            height: 90px;
            width: 200px;
            border-radius: 10px;
        }

        .xyz {
            display: flex;
        }

        .dropdown-ser h4 {
            font-family: inter;
            font-size: 15px;
            color: #000000;
            font-weight: 600;
        }

        .dropdown-ser h4:hover {
            color: #F36B21;
        }

        .dropdown-ser h2 {
            font-family: inter;
            letter-spacing: 5px;
            font-size: 28px;
            font-weight: 700;
            color: #000000;
            padding-top: 20px;
        }

        .mega-content {
            padding: 0px 0px 40px 9px;
            display: flex;
            justify-content: space-between;
        }

        .mega-content .nav_dot {
            margin-left: 10px !important;
        }

        /* sticky footer  */

        .sticky-footer {
            position: fixed;
            left: 0;
            bottom: 0;
            width: 100%;
            background-color: #1758A8;
            color: white;
            text-align: center;
            z-index: 9999;
            padding: 0px 14px 10px 5px;
        }

        .sticky-footer-text p {
            color: #ffffff;
            cursor: pointer;
            font-size: 10px;
            font-family: "Lato", arial, sans-serif;
        }

        #sticky-text-border {
            line-height: 17px;
            padding-left: 8px;
            text-align: left;
            padding-top: 6px;
            font-weight: 100;
            color: #ffffff;
            border-right: 1px solid white;
            padding-right: 8px;
            cursor: pointer;
            font-size: 12px;
            font-family: "Lato", arial, sans-serif;
        }

        .sticky-footer-text-right p {
            color: #ffffff;

        }

        .sticky-footer-text {
            display: flex;
            margin-top: 18px;
            height: 58px;
        }

        .sticky-footer-text-a {
            margin-top: 2px;
            width: 180px;
            height: 45px;
            padding: 12px 0px 10px 0px;
            font-size: 12px;
            cursor: pointer;
            background: #F1783C;
            border-radius: 23px;
            color: white;
            border: 2px solid white;
        }

        .sticky-icon-position {
            position: relative;
            top: 11px;
            font-size: 24px;
            padding-left: 15px;
        }

        #sticky-footer-book {
            padding-left: 10px;
            padding-top: 5px;
            color: #ffffff;
            /* padding-right: 8px; */
            cursor: pointer;
            font-size: 12px;
            font-family: "Lato", arial, sans-serif;
            text-align: left;
        }

        @media only screen and (min-width: 1890px) and (max-width:2400px) {
            .nav-after-login {
                width: 9% !important;
            }
        }

        @media only screen and (min-width: 2401px) and (max-width:5000px) {
            .nav-after-login {
                width: 7% !important;
            }
        }

        .nav-after-login {
            width: 12%;
        }

        .ser-title {
            font-size: 16px;
            font-weight: 600;
            padding: 20px 0px 0px 0px;
        }

        /*---------------------
HAMBURGER MENU
----------------------*/
        .logo_mobile {
            height: 46px;
            margin: 15px 0px 0px 3px;
        }

        .hamburger-menu {
            /* position: absolute; */
            top: 5px;
            left: 350px;
            padding-top: 20px;
            padding-right: 15px;
            width: 10%;
            height: 82px;
            cursor: pointer;
            z-index: 9998;
            /* background: #ebebeb; */
            -webkit-tap-highlight-color: rgba(255, 255, 255, 0);
        }

        .bar,
        .bar:after,
        .bar:before {
            width: 30px;
            height: 3px;
        }

        .bar {
            float: inline-end;
            position: relative;
            transform: translateY(10px);
            background: #1758A8;
            transition: all 0ms 300ms;
        }

        .bar.animate {
            background: rgba(255, 255, 255, 0);
        }

        .bar:before {
            content: "";
            position: absolute;
            left: 0;
            bottom: 10px;
            background: #1758A8;
            transition: bottom 300ms 300ms cubic-bezier(0.23, 1, 0.32, 1), transform 300ms cubic-bezier(0.23, 1, 0.32, 1);
        }

        .bar:after {
            content: "";
            position: absolute;
            left: 0;
            top: 10px;
            background: #1758A8;
            transition: top 300ms 300ms cubic-bezier(0.23, 1, 0.32, 1), transform 300ms cubic-bezier(0.23, 1, 0.32, 1);
        }

        .bar.animate:after {
            top: 0;
            transform: rotate(45deg);
            transition: top 300ms cubic-bezier(0.23, 1, 0.32, 1), transform 300ms 300ms cubic-bezier(0.23, 1, 0.32, 1);
        }

        .bar.animate:before {
            bottom: 0;
            transform: rotate(-45deg);
            transition: bottom 300ms cubic-bezier(0.23, 1, 0.32, 1), transform 300ms 300ms cubic-bezier(0.23, 1, 0.32, 1);
        }

        /*---------------------
Mobiles Menu
----------------------*/
        /*---------------------
 Mobiles Menu - Design
 ----------------------*/
        .mobile-menu ul {
            margin: 0;
            padding: 0;
        }

        .mobile-menu li {
            list-style: none;
            font-weight: 600;
            font-size: 1.25rem;
            line-height: 30px;
            margin: 23px 50px 26px 0px;
            padding: 0px 5px 20px 5px;
            position: relative;
            text-align: left;
            /* padding-left: 15px; */
            font-family: inter !important;
        }

        .has-children.open .children {
            display: block;
        }

        .mobile-menu li:first-child {
            margin-top: 35px;
        }

        .mobile-menu li:hover {
            /* background: #cccccc; */
        }

        .mobile-menu li a {
            text-decoration: none;
            color: black;
        }

        /* Mobiles Menu - Slide IN */

        .mobile-menu {
            top: 89px;
            max-width: 100%;
            left: -100%;
            width: 100%;
            background: #F8F8F8;
            opacity: 100%;
            color: black;
            height: auto;
            position: fixed;
            z-index: 9997;
            overflow-y: auto;
            -webkit-transform: translate3d(0, 0, 205px);
            -moz-transform: translate3d(0, 0, 205px);
            transform: translate3d(0, 0, 205px);
            -webkit-transition: all 500ms ease-in-out;
            -moz-transition: all 500ms ease-in-out;
            transition: all 500ms ease-in-out;
            padding: 0px 45px;
        }

        .mobile-menu.active {
            position: absolute;
            left: 0;
            -webkit-transform: translate3d(0, 0, 0);
            -moz-transform: translate3d(0, 0, 0);
            transform: translate3d(0, 0, 0);
            -webkit-transition: all 500ms ease-in-out;
            -moz-transition: all 500ms ease-in-out;
            transition: all 500ms ease-in-out;
            height: 100vh;
        }

        /* Mobiles Menu - Dropdown Submenu */

        .has-children:hover {
            cursor: pointer;
        }

        .children {
            display: none;
            color: #1758A8 !important;
        }

        .mobile-menu .children li:first-child {
            margin-top: 20px !important;
        }

        .icon-arrow {
            position: absolute;
            display: block;
            font-size: 0.7em;
            color: black;
            top: 5px;
            right: 10px;
            transform: rotate(0deg);
            -webkit-transform: rotate(0deg);
            -moz-transform: rotate(0deg);
            transition: 0.6s;
            -webkit-transition: 0.6s;
            -moz-transition: 0.6s;
        }

        .icon-arrow:after {
            content: "▼";
            right: 168px !important;
            top: -3px !important;
        }

        .icon-arrow.open {
            transform: rotate(-180deg);
            -webkit-transform: rotate(-180deg);
            -moz-transform: rotate(-180deg);
            transition: 0.6s;
            -webkit-transition: 0.6s;
            -moz-transition: 0.6s;
        }

        .child_list {
            font-weight: 500;
            font-size: 18px;
            color: #1758A8 !important;
            line-height: 1;
        }

        .children li {
            margin: 15px 0px 0px 0px !important;
            padding: unset !important;
            padding-bottom: 15px !important;
        }

        .mob-login-btn {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .mob-login-btn a {
            padding: 12px 40px 12px 50px !important;
            font-size: 20px !important;
            color: #000000 !important;
            font-weight: 400 !important;

        }

        /* experiment */
        .lock-scroll {
            overflow: hidden;
        }

        .span-cta {
            font-size: 24px;
            border: 2px solid #F1783C;
            border-radius: 20px;
            padding: 6px 20px 7px 25px;
            color: #0087bd;
        }

        .navi .active {
            color: #F1783C;
            background-color: transparent !important;
            font-weight: 600;
        }

        .mobile-menu .active {
            color: #F1783C !important;
            /* font-weight: 600 !important; */
        }

        .navi button {
            border: none;
            background: white;
            height: 20px;
            font-size: 15px;
            font-weight: 600;
        }

        .service-tax-list {
            padding-left: 22px !important;
        }

        .nav-main-box {
            position: fixed;
            z-index: 999999;
            height: 98px;
            background: white;
        }

        .servc-tax-sec {
            padding-right: 0px !important;
            /* padding-left: 23px; */
        }

        .servc-tax-sec-list {
            padding-left: 10px;
        }

        .servc-cmib-sec {
            padding-left: 5px;
        }

        .res-dropdown p {
            font-family: inter;
            font-weight: 300;
            color: #2E2E2E;
            margin-bottom: 0px;
            letter-spacing: 0.5px;
            padding-bottom: 33px;
            padding-top: 5px;
            line-height: 23.8px;
            font-size: 15px;
        }

        .nav-logo {}

        .res-sub-title h2 {
            font-size: 14px;
            font-weight: 600;
            letter-spacing: 1px;
            padding-top: 0px;
            color: #000000;
            margin-bottom: 0px;
        }

        @media screen and (min-device-width: 1000px) and (max-device-width: 1603px) {
            .mega-head-align img {
                margin-left: 0px;
                height: 60px;
                width: 120px;
                border-radius: 10px;
            }

            .dropdown-ser h2 {
                letter-spacing: 5px;
                font-size: 24px;
                font-weight: 600;
                color: #000000;
                padding-top: 20px;
            }



            .dropdown-ser h4 {
                font-size: 12px;
                color: #000000;
                font-weight: 600;
            }

            .navi .dropdown-ser li a {
                line-height: 26px;
                padding: 1px;
                margin: 1px;
                font-size: 14px;
                font-family: inter;
                font-weight: 600;
                color: #000000cc !important;
            }

            .res-sub-title h2 {
                font-size: 14px;
                font-weight: 600;
                letter-spacing: 1px;
                padding-bottom: 10px;
                padding-top: 0px;
            }


        }

        .navi ul.res-dropdown li {
            display: block;
            line-height: 2;
        }

        .navi ul.res-dropdown li:hover {
            color: #000000;
        }


        .navi li:hover ul.res-dropdown {
            display: block;
        }

        @media screen and (min-device-width: 1920px) and (max-device-width: 2560px) {

            .navi li ul.res-dropdown {
                position: fixed !important;
                z-index: 1;
                display: none;
                margin-top: -7px !important;
                padding: 0px 30px 0px 30px;
                border-top: 2px solid #EBEBEB;
                right: 0;
            }

        }

        .service-dot-relative {
            position: relative;
        }

        .service-dot::after {
            content: "";
            position: absolute;
            width: 10px;
            height: 10px;
            border-radius: 50px;
            background: #F1783C !important;
            top: 56px;
            right: 600px !important;
            z-index: 999999 !important;
            display: none;
        }

        .service-dot:hover::after {
            display: block;
        }

        .navi ul.res-dropdown li {
            display: block;
            line-height: 2;
        }

        .navi ul.res-dropdown li:hover {
            color: #000000;
        }

        .navi li ul.res-dropdown {
            position: fixed;
            z-index: 1;
            display: none;
            margin-top: -7px !important;
            right: 0;
            padding: 30px;
            border-top: 2px solid #EBEBEB;
            box-shadow: 3px 4px 6px 1px rgba(185, 185, 185, 0.28);
        }

        .navi li:hover ul.res-dropdown {
            display: block;
        }



        .service-dot::after {
            content: "";
            position: absolute;
            width: 7px;
            height: 7px;
            border-radius: 50px;
            background: #F1783C !important;
            top: 62px;
            right: 510px;
            z-index: 999999 !important;
            display: none;
        }

        .service-dot:hover::after {
            display: block;
        }

        .service-dot-relative {
            position: relative;
        }


        .resource-dot::after {
            content: "";
            position: absolute;
            width: 7px;
            height: 7px;
            border-radius: 50px;
            background: #F1783C !important;
            top: 62px;
            right: 300px;
            z-index: 999999 !important;
            display: none;
        }

        .resource-dot:hover::after {
            display: block;
        }

        .resource-dot-relative {
            position: relative;
        }

        .mob-header-box {
            display: flex;
            flex-direction: row;
            justify-content: space-between;
            align-items: center;
        }

        .mob-header-box a {
            color: #000 !important;
        }


        .ham-menu {
            height: 36px;
            width: 35px;
            margin-left: auto;
            position: relative;
        }

        .ham-menu span {
            height: 3px;
            width: 80%;
            background-color: #0087bd;
            border-radius: 25px;
            position: absolute;
            top: 50%;
            transform: translate(-50%, -50%);
            transition: .3s ease;
        }

        .ham-menu span:nth-child(1) {
            top: 25%;

        }

        .ham-menu span:nth-child(3) {
            top: 75%;
        }

        .ham-menu.mob-active span:nth-child(1) {
            top: 50%;
            transform: translate(-50%, -50%) rotate(45deg);
        }

        .ham-menu.mob-active span:nth-child(2) {
            opacity: 0;
        }

        .ham-menu.mob-active span:nth-child(3) {
            top: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
        }

        .menu-back-btn {
            color: #000 !important;
            background-color: #fff !important;
            border-radius: 50px;
            padding: 12px 30px 12px 23px;
            border: 1px solid #828383;
            text-align: center;
            margin: 40px 0px 40px 0px;
            font-weight: 600;
            font-family: 'inter' !important;

        }

        #servicesMenu i {
            padding-right: 5px;
        }

        #resourceMenu i {
            padding-right: 5px;
        }

        .service-new-menu-box li:first-child {
            margin-top: 20px;
        }

        .resource-new-menu-box li:first-child {
            margin-top: 20px;
        }

        .resource-new-menu-box li {
            text-transform: uppercase;
            font-family: inter-semi-bold;
        }

        .service-new-menu-box li {
            color: #000 !important;
            font-family: Inter;
            font-size: 1.625rem !important;
            font-style: normal !important;
            font-weight: 700 !important;
            line-height: normal !important;
            letter-spacing: 0.325rem;
        }

        .service-new-menu-box p {
            color: #000;
            font-family: Inter;
            font-size: 1rem;
            font-style: normal;
            font-weight: 600;
            line-height: 1.5rem;
            letter-spacing: 1px !important;
            padding: 8px 0px 0px 0px;
            margin: 0px;
        }

        .dropdown-menu-login {
            position: absolute;
            z-index: 1000;
            display: none;
            min-width: 10rem;
            padding: .5rem 0;
            margin: 0;
            font-size: 1rem;
            color: #212529;
            text-align: left;
            list-style: none;
            line-height: normal;
            transition: all 0.3s ease
        }

        .dropdown-item:hover {
            background: none !important;
        }

        .dropdown-item:hover img {
            transform: scale(1.1)
        }

        .dropdown-login ul li {
            line-height: 10px !important;
        }

        .dropdown-item.active,
        .dropdown-item:active {
            background: none !important;
        }

        /* Show Bootstrap dropdown on hover */
        .dropdown-login:hover .dropdown-menu-login {
            display: block;
            margin-top: 0;
            /* optional, aligns it properly */
        }

        /* Rotate the arrow icon on hover */
        .dropdown-login:hover .fa-chevron-down {
            transform: rotate(180deg);
            transition: transform 0.3s ease;
        }
    </style>

    @stack('top_css')

</head>

<body>
    <section class="nav-main-box transparent_menu fixed-top">
        <div class="container">
            <div class="row d-none d-lg-block">
                <div class="col-md-12 ">
                    <div class="sub-nav-menu">
                        <ul>
                            <li><a href="{{ url('career') }}">Career</a></li>
                            <li><a href="https://occamsadvisory.com/blog/">Blog</a></li>
                            <li><a href="{{ url('awards') }}">Awards</a></li>
                            {{-- <li><a  href="{{url('download')}}">Download</a></li> --}}
                        </ul>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="navi_main d-none d-sm-none d-md-none d-lg-flex ">
                    <div class="">
                        <a href="https://www.occamsadvisory.com">
                            <img id="logo" class="logo img-fluid"
                                src="https://occamsadvisory.com/blog/wp-content/uploads/2024/12/Occams_Logo_SVG.svg">
                        </a>
                    </div>
                    <ul class="navi service-dot-relative">
                        <li class=""><a href="{{ url('about') }}" class="link">About</a></li>
                        <li class="service-dot">
                            <a href="{{ url('our-services') }}" class="link  service-btn">Services<i
                                    class="fa-solid fa-chevron-down fa-xs"></i></a>
                            <ul class="dropdown-ser col-lg-12">
                                <div class="container p-0">
                                    <div class="row">
                                        <div class="service-tab-inner-text">
                                            <p>Services</p>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-3">
                                            <div class="service-menu-items">
                                                <div class="service-main-menu">

                                                    <a href="{{ url('business-services-growth-incubation') }}">
                                                        <div
                                                            class="service-menu-main-box bsgi-service-inner-left active-hover">
                                                            <div class="service-main-menu-inner-box">
                                                                <h2>BSGI</h2>
                                                                <img src="https://occamsadvisory.com/blog/wp-content/uploads/2025/07/Group-1000001897.png"
                                                                    alt="arrow">
                                                            </div>
                                                            <div>
                                                                <h4 class="">Business Services & Growth Incubation
                                                                </h4>
                                                            </div>
                                                        </div>
                                                    </a>


                                                    <a href="{{ url('financial-technology-payment-solutions') }}">
                                                        <div class="service-menu-main-box ftps-service-inner-left">
                                                            <div class="service-main-menu-inner-box">
                                                                <h2>FTPS</h2>
                                                                <img src="https://occamsadvisory.com/blog/wp-content/uploads/2025/07/Group-1000001897.png"
                                                                    alt="arrow">
                                                            </div>
                                                            <div>
                                                                <h4 class="">Financial Technology & Payment
                                                                    Solutions
                                                                </h4>
                                                            </div>
                                                        </div>
                                                    </a>

                                                    <a href="{{ url('capital-markets-investment-banking') }}">
                                                        <div class="service-menu-main-box cmib-service-inner-left">
                                                            <div class="service-main-menu-inner-box">
                                                                <h2>CMIB</h2>
                                                                <img src="https://occamsadvisory.com/blog/wp-content/uploads/2025/07/Group-1000001897.png"
                                                                    alt="arrow">
                                                            </div>
                                                            <div>
                                                                <h4 class="">Capital Market & Investment Banking
                                                                </h4>
                                                            </div>
                                                        </div>
                                                    </a>

                                                    <a href="{{ url('tax-credits') }}">
                                                        <div class="service-menu-main-box tax-service-inner-left">
                                                            <div class="service-main-menu-inner-box">
                                                                <h2>TC</h2>
                                                                <img src="https://occamsadvisory.com/blog/wp-content/uploads/2025/07/Group-1000001897.png"
                                                                    alt="arrow">
                                                            </div>
                                                            <div>
                                                                <h4 class="">Tax Advisory and Tax Credits</h4>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-9">

                                            {{-- bsgi service  --}}
                                            <div class="bsgi-service-inner-right row " style="height: 100%;">
                                                <div
                                                    class="bsgi-service-inner-right-menu-items service-inner-right-background col-lg-7">

                                                    <div class="anchor-box-div">
                                                        <a href="{{ url('employer-of-record') }}">
                                                            <div class="service-inner-menu-list">
                                                                <h6 class="service-inner-menu-list-head">Employer of
                                                                    Record (EOR) <img style="height: 40px"
                                                                        class=""
                                                                        src="https://occamsadvisory.com/blog-assets/wp-content/uploads/2025/06/new.gif"
                                                                        alt=""> </h6>
                                                                <p>We handle payroll, contracts, taxes, and benefits, so
                                                                    you can focus on growth.</p>
                                                            </div>
                                                        </a>
                                                    </div>

                                                    <div class="anchor-box-div">
                                                        <a
                                                            href="{{ url('structuring-incorporation-accounting-advisory') }}">
                                                            <div class="service-inner-menu-list">
                                                                <h6 class="service-inner-menu-list-head">Structuring,
                                                                    Incorporation & Accounting Advisory</h6>
                                                                <p>Expert guidance for business formation, legal
                                                                    structuring, and financial setup. </p>
                                                            </div>
                                                        </a>
                                                    </div>


                                                    <div class="anchor-box-div">
                                                        <a
                                                            href="{{ url('process-efficiency-compliance-tax-planning-filing') }}">
                                                            <div class="service-inner-menu-list">
                                                                <h6 class="service-inner-menu-list-head">Process
                                                                    Efficiency, Compliance, Tax Planning & Filing</h6>
                                                                <p>Streamlining operations, ensuring regulatory
                                                                    adherence,
                                                                    and optimizing tax strategies. </p>
                                                            </div>
                                                        </a>
                                                    </div>


                                                    {{-- <div class="anchor-box-div">
                                                        <a
                                                            href="{{ url('beneficial-ownership-information-report-filing') }}">
                                                            <div class="service-inner-menu-list">
                                                                <h6 class="service-inner-menu-list-head">Beneficial
                                                                    Ownership Information Report</h6>
                                                                <p>Simplify Beneficial Ownership Information Report
                                                                    compliance for businesses through filing & ensuring
                                                                    timely, accurate submission.</p>
                                                            </div>
                                                        </a>
                                                    </div> --}}

                                                    <div class="anchor-box-div">
                                                        <a href="{{ url('information-technology-services') }}">
                                                            <div class="service-inner-menu-list">
                                                                <h6 class="service-inner-menu-list-head">Information
                                                                    Technology Services</h6>
                                                                <p>Delivering innovative tech solutions to enhance
                                                                    operations and drive business growth.  </p>
                                                            </div>
                                                        </a>
                                                    </div>


                                                    <div class="anchor-box-div">
                                                        <a href="https://digital.occamsadvisory.com/">
                                                            <div class="service-inner-menu-list">
                                                                <h6 class="service-inner-menu-list-head">Digital</h6>
                                                                <p>Crafting strong brand identity, engaging customers
                                                                    and
                                                                    fostering active community engagement.</p>
                                                            </div>
                                                        </a>
                                                    </div>

                                                </div>
                                                <div class="bsgi-service-inner-right-menu-video col-lg">
                                                    <div>
                                                        <img class="img-fluid"
                                                            src="https://occamsadvisory.com/blog/wp-content/uploads/2025/07/bsgi.webp"
                                                            alt="">

                                                        <h5>Learn more about BSGI services</h5>
                                                        <ul style="position: relative">
                                                            <li style="list-style-type: disc;">Discover comprehensive
                                                                solutions designed to accelerate
                                                                your business success. </li>
                                                        </ul>
                                                    </div>
                                                    <hr>
                                                    <div class="service-right-support-main-box">
                                                        <div class="service-right-support-box">
                                                            <h3>Need different services?  </h3>
                                                            <p>Our team is always at your disposal.  </p>
                                                        </div>

                                                        <div>
                                                            <a style="cursor: pointer;"
                                                                class="service-right-support-box-button chatButton">Talk
                                                                to support</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- ftps service  --}}
                                            <div class="ftps-service-inner-right row"
                                                style="display: none; height: 100%;">
                                                <div
                                                    class="bsgi-service-inner-right-menu-items  service-inner-right-background  col-md-7">

                                                    <div class="anchor-box-div">
                                                        <a href="{{ url('merchant-accounts-across-the-globe') }}">
                                                            <div class="service-inner-menu-list">
                                                                <h6 class="service-inner-menu-list-head">Merchant
                                                                    Accounts Across the Globe</h6>
                                                                <p>Facilitating global payment acceptance for businesses
                                                                    through diverse merchant accounts.</p>
                                                            </div>
                                                        </a>
                                                    </div>


                                                    <div class="anchor-box-div">
                                                        <a
                                                            href="{{ url('tailored-payment-solutions-verification-services') }}">
                                                            <div class="service-inner-menu-list">
                                                                <h6 class="service-inner-menu-list-head">Tailored
                                                                    Payment
                                                                    Solutions & Verification Services</h6>
                                                                <p>Customized payment processing and robust identity
                                                                    verification for transactions. </p>
                                                            </div>
                                                        </a>
                                                    </div>


                                                    <div class="anchor-box-div">
                                                        <a
                                                            href="{{ url('customized-payment-risk-management-analytics') }}">
                                                            <div class="service-inner-menu-list">
                                                                <h6 class="service-inner-menu-list-head">Customized
                                                                    Payment
                                                                    Risk Management & Analytics</h6>
                                                                <p>Mitigating transaction risks and analyzing data for
                                                                    secure payment operations.</p>
                                                            </div>
                                                        </a>
                                                    </div>

                                                    <div class="anchor-box-div">
                                                        <a href="{{ url('proprietary-fintech-platform') }}">
                                                            <div class="service-inner-menu-list">
                                                                <h6 class="service-inner-menu-list-head">Proprietary
                                                                    Fintech Platform</h6>
                                                                <p>An innovative, in-house financial technology platform
                                                                    driving modern payment solutions. </p>
                                                            </div>
                                                        </a>
                                                    </div>

                                                </div>
                                                <div class="bsgi-service-inner-right-menu-video col-lg">
                                                    <div>
                                                        <img class="img-fluid"
                                                            src="https://occamsadvisory.com/blog/wp-content/uploads/2025/07/ftps.webp"
                                                            alt="">

                                                        <h5>Learn more about FTPS services</h5>
                                                        <ul style="position :relative;">
                                                            <li style="list-style-type: disc;">Discover comprehensive
                                                                solutions designed to accelerate
                                                                your business success. </li>
                                                        </ul>
                                                    </div>
                                                    <hr>
                                                    <div class="service-right-support-main-box">
                                                        <div class="service-right-support-box">
                                                            <h3>Need different services?  </h3>
                                                            <p>Our team is always at your disposal.  </p>
                                                        </div>

                                                        <div>
                                                            <a style="cursor: pointer;"
                                                                class="service-right-support-box-button chatButton">Talk
                                                                to support</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- cmib service  --}}
                                            <div class="cmib-service-inner-right row"
                                                style="display: none; height: 100%;">
                                                <div
                                                    class="bsgi-service-inner-right-menu-items service-inner-right-background col-md-7">

                                                    <div class="anchor-box-div">
                                                        <a href="{{ url('capital-raising-to-promote-growth') }}">
                                                            <div class="service-inner-menu-list">
                                                                <h6 class="service-inner-menu-list-head">Capital
                                                                    Raising to Promote Growth</h6>
                                                                <p>Securing vital funds to fuel business expansion and
                                                                    strategic development. </p>
                                                            </div>
                                                        </a>
                                                    </div>


                                                    <div class="anchor-box-div">
                                                        <a
                                                            href="{{ url('financial-advisory-and-transaction-integration') }}">
                                                            <div class="service-inner-menu-list">
                                                                <h6 class="service-inner-menu-list-head">Financial
                                                                    Advisory
                                                                    and Transaction Integration</h6>
                                                                <p>Expert guidance for financial decisions and seamless
                                                                    deal
                                                                    execution. </p>
                                                            </div>
                                                        </a>

                                                    </div>

                                                    <div class="anchor-box-div">
                                                        <a href="{{ url('sell-side-ma') }}">
                                                            <div class="service-inner-menu-list">
                                                                <h6 class="service-inner-menu-list-head">Sell-Side M&A
                                                                </h6>
                                                                <p>dvising companies on strategic sales, ensuring
                                                                    optimal
                                                                    value realization. </p>
                                                            </div>
                                                        </a>
                                                    </div>

                                                    <div class="anchor-box-div">
                                                        <a href="{{ url('buy-side-ma') }}">
                                                            <div class="service-inner-menu-list">
                                                                <h6 class="service-inner-menu-list-head">Buy-Side M&A
                                                                </h6>
                                                                <p>ssisting in identifying, acquiring, and integrating
                                                                    target companies effectively. </p>
                                                            </div>
                                                        </a>
                                                    </div>

                                                    <div class="anchor-box-div">
                                                        <a href="{{ url('decision-science-risk-assurance') }}">
                                                            <div class="service-inner-menu-list">
                                                                <h6 class="service-inner-menu-list-head">Decision
                                                                    Science
                                                                    and Risk Assurance</h6>
                                                                <p>Leveraging data for informed decisions and robust
                                                                    risk
                                                                    mitigation.</p>
                                                            </div>
                                                        </a>
                                                    </div>
                                                </div>

                                                <div class="bsgi-service-inner-right-menu-video col-lg">
                                                    <div>
                                                        <img class="img-fluid"
                                                            src="https://occamsadvisory.com/blog/wp-content/uploads/2025/07/cmib.webp"
                                                            alt="">

                                                        <h5>Learn more about CMIB services</h5>
                                                        <ul style="position: relative">
                                                            <li style="list-style-type: disc;">Discover comprehensive
                                                                solutions designed to accelerate
                                                                your business success. </li>
                                                        </ul>
                                                    </div>
                                                    <hr>
                                                    <div class="service-right-support-main-box">
                                                        <div class="service-right-support-box">
                                                            <h3>Need different services?  </h3>
                                                            <p>Our team is always at your disposal.  </p>
                                                        </div>

                                                        <div>
                                                            <a style="cursor: pointer;"
                                                                class="service-right-support-box-button chatButton">Talk
                                                                to support</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- tax credit service  --}}
                                            <div class="tax-service-inner-right row"
                                                style="display: none; height: 100%;">
                                                <div
                                                    class="bsgi-service-inner-right-menu-items service-inner-right-background col-md-7">

                                                    <div class="anchor-box-div">
                                                        <a href="{{ url('employee-retention-tax-credits') }}">
                                                            <div class="service-inner-menu-list">
                                                                <h6 class="service-inner-menu-list-head">Employee
                                                                    Retention Credit (ERC)</h6>
                                                                <p>COVID-19 relief for businesses retaining employees
                                                                    despite pandemic impacts.</p>
                                                            </div>
                                                        </a>
                                                    </div>

                                                    <div class="anchor-box-div">
                                                        <a href="{{ url('research-and-development') }}">
                                                            <div class="service-inner-menu-list">
                                                                <h6 class="service-inner-menu-list-head">Research &
                                                                    Development Tax Credit for 2024</h6>
                                                                <p>Incentivizes businesses for innovation through
                                                                    qualified research activities in 2024. </p>
                                                            </div>
                                                        </a>
                                                    </div>



                                                </div>
                                                <div class="bsgi-service-inner-right-menu-video col-lg">
                                                    <div>
                                                        <img class="img-fluid"
                                                            src="https://occamsadvisory.com/blog/wp-content/uploads/2025/07/tc.webp"
                                                            alt="">

                                                        <h5>Learn more about TC services</h5>
                                                        <ul style="position: relative">
                                                            <li style="list-style-type: disc;">Discover comprehensive
                                                                solutions designed to accelerate
                                                                your business success. </li>
                                                        </ul>
                                                    </div>
                                                    <hr>
                                                    <div class="service-right-support-main-box">
                                                        <div class="service-right-support-box">
                                                            <h3>Need different services?  </h3>
                                                            <p>Our team is always at your disposal.  </p>
                                                        </div>

                                                        <div>
                                                            <a style="cursor: pointer;"
                                                                class="service-right-support-box-button chatButton">Talk
                                                                to support</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </ul>
                        </li>
                        <li><a href="https://digital.occamsadvisory.com/" class="link" target="_blank">
                                <img src="https://occamsadvisory.com/blog/wp-content/uploads/2025/06/new.gif"
                                    style="width: 50px;height: 50px;margin-top: -44px;margin-right: -50px;">Digital</a>
                        </li>
                        <li><a href="{{ url('our-team') }}" class="link">Team</a></li>
                        <li class="resource-dot">
                            <button href="#" class="link resource-btn">Resources<i
                                    class="fa-solid fa-chevron-down fa-xs"></i></button>
                            <ul class="res-dropdown col-md-12">
                                <div class="container">
                                    <div class="row">
                                        <div class="col-lg-12 resource-inner-title">
                                            <h5>Resources</h5>
                                        </div>
                                    </div>

                                    <div class="row resource-inner-menu">
                                        <div class="col-lg-4">
                                            <div class="res-inner-left-box">
                                                <ul>
                                                    <li>
                                                        <a href="{{ url('https://occamsadvisory.com/blog/') }}">BLOGS
                                                            <i class="fa-solid fa-chevron-right"></i></a>
                                                        <img src="https://occamsadvisory.com/blog/wp-content/uploads/2025/07/Group-1000001897.png"
                                                            alt="">
                                                    </li>
                                                    <li>
                                                        <a href="{{ url('awards') }}">Recognitions <i
                                                                class="fa-solid fa-chevron-right"></i></a>
                                                        <img src="https://occamsadvisory.com/blog/wp-content/uploads/2025/07/Group-1000001897.png"
                                                            alt="">
                                                    </li>
                                                    <li>
                                                        <a href="{{ url('podcasts') }}">PODCAST & WEBINAR <i
                                                                class="fa-solid fa-chevron-right"></i></a>
                                                        <img src="https://occamsadvisory.com/blog/wp-content/uploads/2025/07/Group-1000001897.png"
                                                            alt="">
                                                    </li>
                                                    <li>
                                                        <a
                                                            href="{{ url('https://occamsadvisory.com/blog/media-mentions/') }}">Media
                                                            Mentions <i class="fa-solid fa-chevron-right"></i></a>
                                                        <img src="https://occamsadvisory.com/blog/wp-content/uploads/2025/07/Group-1000001897.png"
                                                            alt="">
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class=res-inner-middle-box>
                                                <ul>
                                                    <li>
                                                        <a href="{{ url('events') }}">EVENTS <i
                                                                class="fa-solid fa-chevron-right"></i></a>
                                                        <img src="https://occamsadvisory.com/blog/wp-content/uploads/2025/07/Group-1000001897.png"
                                                            alt="">
                                                    </li>
                                                    <li>
                                                        <a href="{{ url('insights') }}">MICRO INSIGHTS <i
                                                                class="fa-solid fa-chevron-right"></i></a>
                                                        <img src="https://occamsadvisory.com/blog/wp-content/uploads/2025/07/Group-1000001897.png"
                                                            alt="">
                                                    </li>
                                                    <li>
                                                        <a href="{{ url('testimonials') }}">Video Testimonials <i
                                                                class="fa-solid fa-chevron-right"></i></a>
                                                        <img src="https://occamsadvisory.com/blog/wp-content/uploads/2025/07/Group-1000001897.png"
                                                            alt="">
                                                    </li>
                                                    <li>
                                                        <a
                                                            href="{{ url('https://occamsadvisory.com/blog/press-release/') }}">Press
                                                            Release <i class="fa-solid fa-chevron-right"></i></a>
                                                        <img src="https://occamsadvisory.com/blog/wp-content/uploads/2025/07/Group-1000001897.png"
                                                            alt="">
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class=res-inner-right-box>
                                                <img class="img-fluid"
                                                    src="https://occamsadvisory.com/blog/wp-content/uploads/2025/07/resources.webp"
                                                    alt="">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                        </li>
                    </ul>
                    </li>
                    <li><a href="{{ url('contact') }}" class="link">Contact</a></li>


                    {{-- new login menu   --}}
                    <li>
                        @if (Auth::check())
                            {{-- Logged in: Show dropdown menu --}}
                            <button class="link login-btn">
                                <span class="login-btn-cta">
                                    {{ Auth::user()->name }}
                                    <i class="fa-solid fa-user fa-xs"></i>
                                </span>
                            </button>

                            <ul class="dropdown login_nav nav-after-login col-md-2">
                                <li><a href="{{ url('profile') }}">Profile</a></li>
                                <li><a href="{{ url('change-password') }}">Change Password</a></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit"
                                            onclick="event.preventDefault(); this.closest('form').submit();">
                                            Log out
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        @else
                            {{-- Not logged in: Show Login button only --}}
                            {{-- <a class="link login-btn" href="{{ url('login') }}">
                                <span class="login-btn-cta">
                                    Login
                                    <i class="fa-solid fa-arrow-down fa-xs"></i>
                                </span>
                            </a> --}}

                            <div class="dropdown-login">
                                <a class="link login-btn" href="{{ url('login') }}" role="button"
                                    id="loginDropdown" aria-expanded="false">
                                    <span class="login-btn-cta">
                                        Login
                                        <i class="fa-solid fa-chevron-down fa-xs"></i>
                                    </span>
                                </a>

                                <ul class="dropdown-menu-login" aria-labelledby="loginDropdown">
                                    <li>
                                        <a class="dropdown-item" href="{{ url('login') }}" target="_blank">
                                            <img src="https://www.occamsadvisory.com/assets/images/user-login.svg" alt="login icon"></a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="https://businessappdigital.occamsadvisory.com/"
                                            target="_blank">
                                            <img src="https://www.occamsadvisory.com/assets/images/digital-login.svg" alt="digital login"></a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item"
                                            href="https://portal.occamsadvisory.com/reporting"
                                            target="_blank">
                                            <img src="https://www.occamsadvisory.com/assets/images/2026/icons/occams-crm.svg" alt="affiliate login" width="153" height="44">
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        @endif
                    </li>
                    </ul>
                </div>
                <div id="mob-header" class="d-block d-sm-block d-xs-block d-md-block d-lg-none">
                    <header class="mob-header-box">
                        <div>
                            <a href="{{ url('https://www.occamsadvisory.com') }}"><img class="logo_mobile img-fluid"
                                    src="https://occamsadvisory.com/blog/wp-content/uploads/2024/12/Occams_Logo_SVG.svg"></a>
                        </div>


                        <div class="col-sm">
                            <div class="ham-menu">
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>
                        </div>

                        <nav class="mobile-menu">
                            <div class="mob-inner-sub-menu">
                                <ul>
                                    <li><a href="{{ url('career') }}">Career</a></li>
                                    <li><a href="https://occamsadvisory.com/blog/">Blog</a></li>
                                    <li><a href="{{ url('awards') }}">Awards</a></li>
                                    {{-- <li><a href="{{ url('download') }}">Download</a></li> --}}
                                </ul>
                            </div>
                            <ul>
                                <li><a href="{{ url('about') }}" class="link">About</a></li>
                                <li id="serviceMenuToggle" class="">Services <i
                                        class="fa-solid fa-chevron-right fa-xs"></i>

                                <li><a href="https://digital.occamsadvisory.com/" class="link">Digital<img
                                            src="https://occamsadvisory.com/blog/wp-content/uploads/2025/06/new.gif"
                                            style="width: 50px; height: 50px;"></a></li>
                                <li><a href="{{ url('our-team') }}" class="link">Team</a></li>
                                <li id="resourceMenuToggle" class="">Resources <i
                                        class="fa-solid fa-chevron-right fa-xs"></i>
                                </li>
                                <li style="border:unset; padding-bottom:unset !important;"><a
                                        href="{{ url('contact') }}">Contact</a>
                                </li>
                            </ul>

                            <div class="mob-login-btn align-items-start">

                                @if (Auth::check())
                                    <span class="span-cta">
                                        {{ Auth::user()->name }}
                                    </span>
                                @else
                                    <span class="span-cta" style="visibility: hidden">

                                    </span>
                                @endif

                                @if (Auth::check())
                                    <ul class=" col-md-2">

                                        <li><a href="{{ url('profile') }}">Profile</a></li>
                                        <li><a href="{{ url('change-password') }}">Change Password</a></li>
                                        <li>
                                            <form method="POST" action="{{ route('logout') }}">
                                                @csrf
                                                <a href="#"
                                                    onclick="event.preventDefault();this.closest('form').submit();">
                                                    Log out
                                                </a>
                                            </form>
                                        </li>

                                    </ul>
                                @else
                                    <a style="color: #fff !important; padding-right: 50px !important;"
                                        class="link login-btn login-btn-cta" href="{{ url('login') }}">Login</a>
                                @endif

                            </div>
                        </nav>

                        {{-- service mobile menu items  --}}
                        <div id="servicesMenu" class=" mobile-menu" style="display: none;">
                            <button class="menu-back-btn" onclick="toggleServicesMenu()"><i
                                    class="fa-solid fa-chevron-left"></i> Back</button>
                            <ul class="service-new-menu-box">

                                <li>
                                    <a href="{{ url('our-services') }}" class="">OVERVIEW</a>
                                </li>

                                <li>
                                    <a href="{{ url('business-services-growth-incubation') }}"
                                        class="">BSGI</a>
                                    <p>Business Services & <br>
                                        Growth Incubation</p>
                                </li>

                                <li style="border:unset; padding-bottom:unset !important;">
                                    <a href="{{ url('financial-technology-payment-solutions') }}"
                                        class="">FTPS</a>
                                    <p>Financial Technology & <br>
                                        Payment Solutions</p>
                                </li>

                                <li>
                                    <a href="{{ url('capital-markets-investment-banking') }}" class="">CMIB</a>
                                    <p>Capital Markets & <br>
                                        Investment Banking</p>
                                </li>
                                <li>
                                    <a href="{{ url('tax-credits') }}">
                                        TC
                                    </a>
                                    <p>
                                        Tax Advisory and Tax Credits
                                    </p>
                                </li>
                            </ul>
                        </div>

                        {{-- resource mobile menu items  --}}
                        <div id="resourceMenu" class="mobile-menu" style="display: none;">
                            <button class="menu-back-btn" onclick="toggleResourceMenu()"><i
                                    class="fa-solid fa-chevron-left"></i> Back</button>
                            <ul class="resource-new-menu-box">
                                <li><a href="{{ url('https://occamsadvisory.com/blog/') }}" class="">Blogs <i
                                            class="fa-solid fa-chevron-right fa-xs"></i></a>
                                </li>
                                <li><a href="{{ url('podcasts') }}" class="">Podcast & Webinar <i
                                            class="fa-solid fa-chevron-right fa-xs"></i></a>
                                </li>
                                <li><a href="{{ url('events') }}" class="">Events <i
                                            class="fa-solid fa-chevron-right fa-xs"></i></a></li>
                                <li><a href="{{ url('insights') }}" class="">Micro Insights <i
                                            class="fa-solid fa-chevron-right fa-xs"></i></a>
                                </li>
                                <li><a href="{{ url('awards') }}" class="">Recognitions <i
                                            class="fa-solid fa-chevron-right fa-xs"></i></a></li>
                                <li><a href="{{ url('https://occamsadvisory.com/blog/media-mentions') }}"
                                        class="">Media Mentions <i
                                            class="fa-solid fa-chevron-right fa-xs"></i></a></li>
                                <li><a href="{{ url('testimonials') }}" class="">
                                        Testimonials <i class="fa-solid fa-chevron-right fa-xs"></i></a></li>
                                <li style="border:unset; padding-bottom:unset !important;"><a
                                        href="{{ url('https://occamsadvisory.com/blog/press-release/') }}"
                                        class="">Press Releases <i
                                            class="fa-solid fa-chevron-right fa-xs"></i></a></li>
                            </ul>
                        </div>
                    </header>
                </div>
            </div>
        </div>
    </section>


    @yield('content')

    @include('layouts.web.footer-chatbot')


    @push('bottom_script')
        <script>
            $(document).ready(function() {
                // Cache the logo element and both logo URLs
                var $logo = $('#logo');
                var whiteLogo = 'https://occamsadvisory.com/wp-content/uploads/2023/09/white_logo.svg';
                var colorLogo = 'https://occamsadvisory.com/blog-assets/wp-content/uploads/2024/12/Occams_Logo_SVG.svg';

                $('.resource-dot, .service-dot').hover(
                    function() {
                        // Hover in: switch to scroll_menu and color logo
                        $('.nav-main-box').addClass('scroll_menu').removeClass('transparent_menu');
                        $logo.attr('src', colorLogo);
                    },
                    function() {
                        // Hover out: only revert to transparent_menu if near top
                        if ($(window).scrollTop() <= 50) {
                            $('.nav-main-box').removeClass('scroll_menu').addClass('transparent_menu');
                            $logo.attr('src', whiteLogo);
                        } else {
                            // Keep scroll_menu and color logo
                            $('.nav-main-box').addClass('scroll_menu').removeClass('transparent_menu');
                            $logo.attr('src', colorLogo);
                        }
                    }
                );
            });
        </script>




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
                const menuBoxes = document.querySelectorAll('.service-menu-main-box');
                const rightPanels = document.querySelectorAll(
                    '.bsgi-service-inner-right, .ftps-service-inner-right, .cmib-service-inner-right, .tax-service-inner-right'
                );

                menuBoxes.forEach((box) => {
                    box.addEventListener('mouseenter', () => {
                        // Remove hover class from all boxes
                        menuBoxes.forEach(b => b.classList.remove('active-hover'));

                        // Add hover class to the current one
                        box.classList.add('active-hover');

                        // Hide all panels
                        rightPanels.forEach(panel => panel.style.display = 'none');

                        // Show the matched panel
                        const matchedClass = Array.from(box.classList).find(cls =>
                            cls.endsWith('-service-inner-left')
                        );

                        if (matchedClass) {
                            const targetClass = matchedClass.replace('-left', '-right');
                            const targetPanel = document.querySelector(`.${targetClass}`);
                            if (targetPanel) {
                                targetPanel.style.display = 'flex';
                            }
                        }
                    });
                });
            });
        </script>
    @endpush





    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script>


    {{-- All script  --}}

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"
        integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="assets/js/popper.min.js"></script>

    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/11.0.4/js/utils.js"></script>
    <script src="https://kenwheeler.github.io/slick/slick/slick.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"
        integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous">
    </script>
    {{-- <script src="//code.tidio.co/f0hx9brbisijbxm6slajla7gkzmrbqbf.js" async></script> --}}

    {{-- swiper js  --}}

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>




    {{-- <script>
        document.addEventListener('DOMContentLoaded', function() {
            var chatButtons = document.getElementsByClassName('chatButton');
            for (var i = 0; i < chatButtons.length; i++) {
                chatButtons[i].addEventListener('click', function() {
                    tidioChatApi.display(true); // Displays the chat widget
                    tidioChatApi.open(); // Opens the chat window
                });
            }
        });
    </script> --}}

    {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.11.3/gsap.min.js"></script> --}}


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const dropdowns = document.querySelectorAll('.has-children');

            dropdowns.forEach(dropdown => {
                dropdown.addEventListener('click', function() {
                    this.classList.toggle('open');
                    const childrenMenu = this.querySelector('.children');
                    childrenMenu.classList.toggle('show');
                });
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            $('.slick-prev').attr('id', 'slick_prev');
            $('.slick-next').attr('id', 'slick-next');
        });
    </script>
    <script>
        $(document).ready(function() {
            $(window).scroll(function() {
                // alert("3");
                if ($(document).scrollTop() > 50) {
                    $(".nav-main-box").addClass("scrool_menu");
                    $(".nav-main-box").removeClass("transparent_menu");
                    $(".nav-main-box").css({
                        "background": "#fff"
                    });
                } else {
                    $(".nav-main-box").removeClass("scrool_menu");
                    $(".nav-main-box").addClass("transparent_menu");
                }
            });
        });

        $('#home_video_popup').on('show.bs.modal', function(event) {
            $('#play_pause').trigger('play');
            $("#play_pause").prop('muted', false);
        });

        $('#home_video_popup').on('hidden.bs.modal', function(e) {
            // $(this).find('video').attr("src", "");
            $('#play_pause').trigger('pause');
        });



        $(document).ready(function() {
            $(".card-header").click(function() {
                // self clicking close
                if ($(this).next(".card-body").hasClass("active")) {
                    $(this).next(".card-body").removeClass("active").slideUp()
                    $(this).children("span").removeClass("fa-minus").addClass("fa-plus")
                } else {
                    $(".card_1 .card-body").removeClass("active").slideUp()
                    $(".card_1 .card-header span").removeClass("fa-minus").addClass("fa-plus");
                    $(this).next(".card-body").addClass("active").slideDown()
                    $(this).children("span").removeClass("fa-plus").addClass("fa-minus")
                }
            })
        })


        $(document).ready(function() {
            $('.slider__main').slick({
                infinite: false,
                slidesToShow: 1,
                slidesToScroll: 1,
                arrows: false,
                dots: false,
            });
            $('.slider__thumbs').slick({
                infinite: true,
                // slidesToShow: 3,
                // slidesToScroll: 3,
                variableWidth: true,
                arrows: true,
                dots: true,
                centerPadding: '40px',
                slidesToShow: 1,
                slidesToScroll: 1,
                autoplay: true,
                autoplaySpeed: 2000,

            });

            $('.slider__thumbs .item').click(function(e) {
                e.preventDefault();
                var currentIndex = $(this).index();
                $('.slider__thumbs .item').removeClass('active');
                $(this).addClass('active');
                $('.slider__main').slick('slickGoTo', currentIndex);
            });
            $('.slider__main').on('swipe', function(event, slick, direction) {
                var currentIndex = $('.slider__main').slick('slickCurrentSlide');
                $('.slider__thumbs .item').removeClass('active');
                $('.slider__thumbs .item').eq(currentIndex).addClass('active');
                $('.slider__thumbs').slick('slickGoTo', currentIndex);
            });

            $('.slider--vdo .slider__main').on('beforeChange', function(event, slick, direction) {
                $('#v1')[0].contentWindow.postMessage('{"event":"command","func":"' + 'pauseVideo' +
                    '","args":""}', '*');
                $('#v2')[0].contentWindow.postMessage('{"event":"command","func":"' + 'pauseVideo' +
                    '","args":""}', '*');
                $('#v3')[0].contentWindow.postMessage('{"event":"command","func":"' + 'pauseVideo' +
                    '","args":""}', '*');
                $('#v4')[0].contentWindow.postMessage('{"event":"command","func":"' + 'pauseVideo' +
                    '","args":""}', '*');
                $('#v5')[0].contentWindow.postMessage('{"event":"command","func":"' + 'pauseVideo' +
                    '","args":""}', '*');
            });

            $('.slider__thumbs .item').width($('.slider__main').width() / 3 - 20);
        })

        $(window).on('resize', function() {
            $('.slider__thumbs .item').width($('.slider__main').width() / 3 - 20);
        })
    </script>

    {{-- <script type="text/javascript">
        // chat bot
        document.addEventListener('DOMContentLoaded', function() {
            var chatButtons = document.getElementsByClassName('chatButton');
            // alert();
            for (var i = 0; i < chatButtons.length; i++) {
                chatButtons[i].addEventListener('click', function() {
                    // alert();
                    tidioChatApi.display(true); // Displays the chat widget
                    tidioChatApi.open(); // Opens the chat window
                });
            }
        });
    </script> --}}

    <script type="text/javascript">
        // alert();
        // });
        $(document).ready(function() {

            var current_fs, next_fs, previous_fs; //fieldsets
            var opacity;
            var current = 1;
            var steps = $("fieldset").length;

            setProgressBar(current);

            $(".next").click(function() {
                var field_1 = $("#field_1");
                var field_2 = $("#field_2");
                var field_3 = $("#field_3");
                var field_4 = $("#field_4");
                var field_5 = $("#field_5");
                if (field_1.val() == "default") {
                    //If the "Please Select" option is selected display error.
                    $(".error_field_1").css("display", "block");
                    // alert("Please select How many W2 employees are on your payroll?");
                    return false;
                } else if (field_3.val() == "default") {
                    //If the "Please Select" option is selected display error.
                    $(".error_field_3").css("display", "block");
                    return false;
                } else if (field_4.val() == "default") {
                    //If the "Please Select" option is selected display error.
                    $(".error_field_4").css("display", "block");
                    return false;
                } else if (field_5.val() == "default") {
                    //If the "Please Select" option is selected display error.
                    $(".error_field_5").css("display", "block");
                    return false;
                }
                current_fs = $(this).parent();
                next_fs = $(this).parent().next();

                //Add Class Active
                $("#progressbar li").eq($("fieldset").index(next_fs)).addClass("active");

                //show the next fieldset
                next_fs.show();
                //hide the current fieldset with style
                current_fs.animate({
                    opacity: 0
                }, {
                    step: function(now) {
                        // for making fielset appear animation
                        opacity = 1 - now;

                        current_fs.css({
                            'display': 'none',
                            'position': 'relative'
                        });
                        next_fs.css({
                            'opacity': opacity
                        });
                    },
                    duration: 500
                });
                setProgressBar(++current);
            });

            $(".previous").click(function() {

                current_fs = $(this).parent();
                previous_fs = $(this).parent().prev();

                //Remove class active
                $("#progressbar li").eq($("fieldset").index(current_fs)).removeClass("active");

                //show the previous fieldset
                previous_fs.show();

                //hide the current fieldset with style
                current_fs.animate({
                    opacity: 0
                }, {
                    step: function(now) {
                        // for making fielset appear animation
                        opacity = 1 - now;

                        current_fs.css({
                            'display': 'none',
                            'position': 'relative'
                        });
                        previous_fs.css({
                            'opacity': opacity
                        });
                    },
                    duration: 500
                });
                setProgressBar(--current);
            });

            function setProgressBar(curStep) {
                var percent = parseFloat(100 / steps) * curStep;
                percent = percent.toFixed();
                $(".progress-bar")
                    .css("width", percent + "%")
            }



        });
    </script>
    <script type="text/javascript">
        // alert();
        function show1() {
            document.getElementById('individual_box').style.display = 'none';
            document.getElementById('business_box').style.display = 'block';
        }

        function show2() {
            document.getElementById('individual_box').style.display = 'block';
            document.getElementById('business_box').style.display = 'none';
        }
    </script>


    <!-- ///////////////Slick Slider for video//////////////////////// -->
    <script type="text/javascript">
        $('.videos-slider-2').slick({
            autoplay: false,
            slidesToScroll: 1,
            slidesToShow: 1,
            arrows: false,
            dots: false,
            prevHtml: '<i class="fa fa-angle-left"></i>',
            nextHtml: '<i class="fa fa-angle-right"></i>',
            asNavFor: '.slider-nav-thumbnails',
        });

        $('.slider-nav-thumbnails').slick({
            autoplay: false,
            slidesToShow: 1,
            slidesToScroll: 1,
            asNavFor: '.videos-slider-2',
            dots: true,
            focusOnSelect: true,
            arrows: true,
            variableWidth: true
        });

        // Remove active class from all thumbnail slides
        $('.slider-nav-thumbnails .slick-slide').removeClass('slick-active');

        // Set active class to first thumbnail slides
        $('.slider-nav-thumbnails .slick-slide').eq(0).addClass('slick-active');

        // On before slide change match active thumbnail to current slide
        $('.videos-slider-2').on('beforeChange', function(event, slick, currentSlide, nextSlide) {
            var mySlideNumber = nextSlide;
            $('.slider-nav-thumbnails .slick-slide').removeClass('slick-active');
            $('.slider-nav-thumbnails .slick-slide').eq(mySlideNumber).addClass('slick-active');
        });
    </script>
    <script type="text/javascript">
        jQuery(document).ready(function($) {
            if ($(window).width() <= 600) {
                // jQuery('.one_stop').innerText("hello world");
                jQuery('.sub_menu_footer').hide();
                jQuery('.title_click').click(function() {
                    jQuery('.sub_menu_footer').hide();
                    jQuery('#sub_menu' + $(this).attr('target')).show();
                    // alert('show')
                });
            }
        });
    </script>

    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>

    <script>
        AOS.init();
        // duration: 4200;
    </script>




    {{-- active class js  --}}

    {{-- <script>
        $(document).ready(function() {
            const pathname = window.location.pathname;

            // Utility: check if current pathname matches href
            function isLinkMatch(element) {
                const href = $(element).attr('href');
                if (!href || href === '#') return false;
                try {
                    const linkPath = new URL(href, window.location.origin).pathname;
                    return pathname === linkPath;
                } catch (e) {
                    return false;
                }
            }

            // ===========================
            // 1. Services Main Button + Inner Menu
            // ===========================

            const serviceLinks = $('.dropdown-ser').find('a');
            const servicesActive = serviceLinks.filter(function() {
                return isLinkMatch(this);
            }).length > 0;

            if (servicesActive) {
                $('.service-btn').addClass('active');
            }

            // Highlight active service menu item (BSGI, FTPS, etc.)
            serviceLinks.each(function() {
                if (isLinkMatch(this)) {
                    $(this).find('.service-menu-main-box').addClass('active');
                }
            });

            // ===========================
            // 2. Resources Main Button
            // ===========================

            const resourceLinks = $('.res-dropdown').find('a');
            const resourcesActive = resourceLinks.filter(function() {
                return isLinkMatch(this);
            }).length > 0;

            if (resourcesActive) {
                $('.resource-btn').addClass('active');
            }

            // ===========================
            // 3. Login Menu (if needed)
            // ===========================

            const loginLinks = $('.login_nav').find('a');
            const loginActive = loginLinks.filter(function() {
                return isLinkMatch(this);
            }).length > 0;

            if (loginActive) {
                $('.login-btn').addClass('active');
            }

            // ===========================
            // 4. Direct Nav Links (non-dropdowns)
            // ===========================

            $('.navi a:not(.dropdown-ser), .mobile-menu a:not(.dropdown-ser)').each(function() {
                const href = $(this).attr('href');
                if (href && pathname === new URL(href, window.location.origin).pathname) {
                    $(this).addClass('active');
                }
            });

            // ===========================
            // 5. Highlight Service Sub-Links (Inside Detail Panels)
            // ===========================

            $('.bsgi-service-inner-right a, .ftps-service-inner-right a, .cmib-service-inner-right a, .tax-service-inner-right a')
                .each(function() {
                    if (isLinkMatch(this)) {
                        $(this).addClass('active');
                    }
                });
        });
    </script> --}}

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const shareButton = document.querySelector(".share-button");
            const shareOptions = document.getElementById("shareOptions");

            function toggleShareOptions() {
                shareOptions.classList.toggle("show");
            }

            function closeShareOptions(event) {
                if (!shareButton.contains(event.target) && !shareOptions.contains(event.target)) {
                    shareOptions.classList.remove("show");
                }
            }

            shareButton.addEventListener("click", function(event) {
                event.stopPropagation(); // Prevents immediate closing when clicking the button
                toggleShareOptions();
            });

            document.addEventListener("click", closeShareOptions);
        });
    </script>




    {{-- bookmark script  --}}

    <script>
        function bookmarkPage() {
            const title = document.title;
            const url = window.location.href;

            if (window.sidebar && window.sidebar.addPanel) {
                // Firefox <=22
                window.sidebar.addPanel(title, url, '');
            } else if (window.external && ('AddFavorite' in window.external)) {
                // IE Favorites
                window.external.AddFavorite(url, title);
            } else if (window.opera && window.print) {
                // Opera Hotlist
                this.title = title;
                return true;
            } else {
                // For other browsers that do not support this functionality
                alert('Press ' + (navigator.userAgent.toLowerCase().indexOf('mac') != -1 ? 'Command/Cmd' : 'Ctrl') +
                    ' + D to bookmark this page.');
            }
        }
    </script>


    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const hamMenu = document.querySelector('.ham-menu');
            const mobNav = document.querySelector('.mobile-menu');

            hamMenu.addEventListener('click', () => {
                hamMenu.classList.toggle('mob-active');
                mobNav.classList.toggle('mob-active');
                $(".mobile-menu").toggleClass("active");
            });
        });
    </script>

    <script>
        // Function to toggle the Services submenu
        function toggleServicesMenu() {
            const servicesMenu = document.getElementById('servicesMenu');
            const isHidden = servicesMenu.style.display === 'none';

            // Toggle visibility
            servicesMenu.style.display = isHidden ? 'block' : 'none';
        }

        // Add event listener for clicking the "Services" menu item
        document.getElementById('serviceMenuToggle').addEventListener('click', function() {
            toggleServicesMenu();
        });
    </script>

    <script>
        function toggleResourceMenu() {
            const resourceMenu = document.getElementById('resourceMenu');
            const isHiddenres = resourceMenu.style.display === 'none'


            resourceMenu.style.display = isHiddenres ? 'block' : 'none';

        }
        document.getElementById('resourceMenuToggle').addEventListener('click', function() {
            toggleResourceMenu();
        });
    </script>


    <script>
        // Replace in <img src="">
        document.querySelectorAll("img").forEach(img => {
            if (img.src.includes("/blog/")) {
                img.src = img.src.replace("/blog/", "/blog-assets/");
            }
        });

        // Replace in background-image styles
        document.querySelectorAll("*").forEach(el => {
            const bg = window.getComputedStyle(el).getPropertyValue('background-image');
            if (bg.includes('/blog/')) {
                const newBg = bg.replace('/blog/', '/blog-assets/');
                el.style.backgroundImage = newBg;
            }
        });

        // Replace in <a href="...pdf">
        document.querySelectorAll("a[href$='.pdf']").forEach(link => {
            if (link.href.includes("/blog/")) {
                link.href = link.href.replace("/blog/", "/blog-assets/");
            }
        });
    </script>



    @stack('bottom_script')
</body>

</html>
