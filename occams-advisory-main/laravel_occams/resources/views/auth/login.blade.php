@extends('layouts.new-layout')

@push('top_css')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/style/auth.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <style>
        /* --- SVG Arrow Button Animation --- */
        .arrow-circle {
            width: 45px;
            height: 45px;
            background: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: box-shadow 0.2s;
            color: #000;
            font-size: 20px;
            font-weight: bold;
            cursor: pointer;
            /* Remove old i-icon arrow animation styles */
            /* Remove .arrow-circle.animated i */
            /* Remove .arrow-circle i */
            /* Remove old sibling combinator hover/focus */
        }

        .arrow-circle .arrow-icon {
            position: relative;
            top: 0;
            transition: transform 0.3s cubic-bezier(0.33, 1, 0.68, 1);
            vertical-align: middle;
        }

        .arrow-circle .arrow-icon--circle {
            stroke: #F36B21;
            stroke-width: 2;
            stroke-dasharray: 95;
            stroke-dashoffset: 95;
            transition: stroke-dashoffset 0.3s cubic-bezier(0.33, 1, 0.68, 1);
        }

        .arrow-circle:hover .arrow-icon,
        .arrow-circle.hovered .arrow-icon {
            transform: translate3d(0px, 0, 0);
        }

        .arrow-circle:hover .arrow-icon--circle,
        .arrow-circle.hovered .arrow-icon--circle {
            stroke-dashoffset: 0;
        }


        .blue-affi {
            background-color: #0788BE;
        }

        @media (max-width: 767px) {
            .col-md-6 {
                margin-bottom: 20px;
            }

            .login-card {
                margin-left: auto;
                margin-right: auto;
            }
        }

        @media only screen and (min-width: 990px) and (max-width:1399px) {
            .login-card {
                width: 216px;
            }

            .logo-img {
                height: 20px;
            }
        }
    </style>
@endpush

@section('content')
    <section class="backoffice_banne">

        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-12 col-sm-12 my-auto" style="margin: 100px 0px 0px 0px !important;">
                    <div>
                        <form action="{{ route('login') }}" method="POST" class="backoffice_form">

                            @csrf()

                            {{-- <h1>Log in or create account</h1> --}}
                            <h1 class="heading-3">Log in or Sign up </h1>
                            <x-input-error :messages="$errors->get('email')" class="mt-1" />
                            <div class="row">
                                {{-- <label for="exampleInputEmail1">Email Address</label> --}}
                                <input class="body-text-2" type="email" name="email" placeholder="Enter your Email ID"
                                    value="{{ old('email') }}" required>

                            </div>
                            <div class="row">
                                <label class="parent-for-pass" for="exampleInputPassword1">

                                    {{-- <i id="eyeIcon" class="fa fa-eye toggle eye-password-icon" onclick="togglePassword(this,'password')"
                                        style="right: -466px; color:grey;"></i> --}}
                                    <span class="office_forgot_password page-nav">
                                        <a href="{{ url('forgot-password') }}">Forgot Password</a>
                                    </span>
                                </label>
                                <input class="body-text-2" id="password" type="password" name="password"
                                    placeholder="Enter Password" required>
                            </div>

                            <div class="row form-check check-box-space-lg">
                                <input type="checkbox" class="form-check-input input-box-border" id="exampleCheck"
                                    style="margin-top: 14px;" required>
                                <label style="margin-left: 0px" class="office_check_box caption-2" for="exampleCheck">
                                    By continuing, you agree to Occams Advisory
                                    <a href="https://www.iubenda.com/privacy-policy/89600218"
                                        class="iubenda-white iubenda-noiframe iubenda-embed iubenda-noiframe "
                                        title="Privacy Policy ">Privacy Policy</a>
                                    <script type="text/javascript">
                                        (function(w, d) {
                                            var loader = function() {
                                                var s = d.createElement("script"),
                                                    tag = d.getElementsByTagName("script")[0];
                                                s.src = "https://cdn.iubenda.com/iubenda.js";
                                                tag.parentNode.insertBefore(s, tag);
                                            };
                                            if (w.addEventListener) {
                                                w.addEventListener("load", loader, false);
                                            } else if (w.attachEvent) {
                                                w.attachEvent("onload", loader);
                                            } else {
                                                w.onload = loader;
                                            }
                                        })(window, document);
                                    </script> and
                                    <a href="https://www.iubenda.com/terms-and-conditions/89600218"
                                        class="iubenda-white iubenda-noiframe iubenda-embed iubenda-noiframe "
                                        title="Terms and Conditions ">Terms and Conditions</a>
                                    <script type="text/javascript">
                                        (function(w, d) {
                                            var loader = function() {
                                                var s = d.createElement("script"),
                                                    tag = d.getElementsByTagName("script")[0];
                                                s.src = "https://cdn.iubenda.com/iubenda.js";
                                                tag.parentNode.insertBefore(s, tag);
                                            };
                                            if (w.addEventListener) {
                                                w.addEventListener("load", loader, false);
                                            } else if (w.attachEvent) {
                                                w.attachEvent("onload", loader);
                                            } else {
                                                w.onload = loader;
                                            }
                                        })(window, document);
                                    </script>
                                </label>
                            </div>
                            <div class="row form-check">
                                <input style="margin-top: 14px;" type="checkbox" name="remember"
                                    class="form-check-input input-box-border" id="exampleCheck1">
                                <label style="margin-left: 0px" class="office_check_box caption-2"
                                    for="exampleCheck1">Remember me</label>
                            </div>
                            <div class="row">
                                <button class="back_office_btn cta-font" type="submit" name="submit">login</button>

                            </div>
                          
                            <div class="row">
                                <p class="office_sign_up page-nav">Don't have an account?
                                    <a class="portal-cta" href="{{ url('register') }}">Sign up</a>
                                </p>
                            </div>
                        </form>
                    </div>

                    <div class="container py-5">
                        <div class="row g-4">
                            <!-- Box 1: Occams Digital -->
                            <div class="col-md-6">
                                <div class="login-card">
                                    <div class="text-area">
                                        <img src="https://digital.occamsadvisory.com/assets/image/Occams-Digital_Logo.svg"
                                            alt="Occams Digital Logo" class="logo-img">
                                        <div class="desc">Occams Digital subscriber</div>
                                        <div class="login-link">
                                            <a href="http://businessappdigital.occamsadvisory.com/">click here for log
                                                in</a>
                                        </div>
                                    </div>
                                    <a href="http://businessappdigital.occamsadvisory.com/" class="arrow-circle">
                                        <!-- Animated SVG Arrow -->
                                        <svg class="arrow-icon" xmlns="http://www.w3.org/2000/svg" width="45"
                                            height="45" viewBox="0.3 0.2 31.5 31">
                                            <g fill="none" stroke="#000" stroke-width="1.5" stroke-linejoin="round"
                                                stroke-miterlimit="10">
                                                <circle class="arrow-icon--circle" cx="16" cy="16"
                                                    r="15.12" />
                                                <path class="arrow-icon--arrow"
                                                    d="M16.14 9.93L22.21 16l-6.07 6.07M8.23 16h13.98" />
                                            </g>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                            <!-- Box 2: Affiliate / Client -->
                            <div class="col-md-6">
                                <div class="login-card blue-affi">
                                    <div class="text-area">
                                        <img src="https://occamsadvisory.com/wp-content/uploads/2023/09/white_logo.svg"
                                            alt="Occams Logo" class="logo-img">
                                        <div class="desc">Affiliate partner or client</div>
                                        <div class="login-link">
                                            <a href="https://portal.occamsadvisory.com/portal/wp-login.php">click here for
                                                log in</a>
                                        </div>
                                    </div>
                                    <a href="https://portal.occamsadvisory.com/portal/wp-login.php" class="arrow-circle">
                                        <!-- Animated SVG Arrow -->
                                        <svg class="arrow-icon" xmlns="http://www.w3.org/2000/svg" width="45"
                                            height="45" viewBox="0.3 0.2 31.5 31">
                                            <g fill="none" stroke="#000" stroke-width="1.5" stroke-linejoin="round"
                                                stroke-miterlimit="10">
                                                <circle class="arrow-icon--circle" cx="16" cy="16"
                                                    r="15.12" />
                                                <path class="arrow-icon--arrow"
                                                    d="M16.14 9.93L22.21 16l-6.07 6.07M8.23 16h13.98" />
                                            </g>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>


                    {{-- <form action="" class="form-blue">
                    <div class="row ">
                        <div class="col-md-6 extra-padding">
                            <p>Affiliate Portal Access</p>
                        </div>
                        <div class="col-md-6 connect-360-cta">
                            <button><a  href="https://portal.occamsadvisory.com/portal/wp-login.php">Connect 360</a></button>
                        </div>
                    </div>
                </form> --}}
                </div>
                <div class="col-lg-6 col-md-12 col-sm-12 backoffice_right_text">
                    <h1 class="heading-1-bold">GAIN UNLIMITED ACCESS TO ELEVATE YOUR BUSINESS POTENTIAL!</h1>
                    <p class="subheadline_medium">Gain access to our highly curated blogs, micro-insights and podcasts.
                    </p>
                </div>

            </div>
        </div>

    </section>

    <div class="spacing"></div>
@stop

@push('bottom_script')
    <script type="text/javascript">
        function togglePassword(el, id) {
            let type = $('#' + id).attr('type');
            if (type == 'password') {
                $(el).toggleClass('fa-eye-slash fa-eye')
                $('#' + id).attr('type', 'text')
            } else {
                $(el).toggleClass('fa-eye-slash fa-eye')
                $('#' + id).attr('type', 'password')
            }
        }
    </script>

    <script>
        // Card entrance animation
        document.addEventListener("DOMContentLoaded", function() {
            const cards = document.querySelectorAll('.login-card');

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                    }
                });
            }, {
                threshold: 0.1
            });

            cards.forEach(card => observer.observe(card));

            // Arrow animation on link hover
            document.querySelectorAll('.login-card').forEach(card => {
                const link = card.querySelector('.login-link a');
                const arrowCircle = card.querySelector('.arrow-circle');
                link.addEventListener('mouseenter', () => {
                    arrowCircle.classList.add('animated');
                });
                link.addEventListener('mouseleave', () => {
                    // Remove & re-add for re-trigger animation if user hovers again quickly
                    arrowCircle.classList.remove('animated');
                    void arrowCircle.offsetWidth; // force reflow
                });
                link.addEventListener('focus', () => {
                    arrowCircle.classList.add('animated');
                });
                link.addEventListener('blur', () => {
                    arrowCircle.classList.remove('animated');
                });
                // When animation ends, remove class to allow repeat
                arrowCircle.addEventListener('animationend', () => {
                    arrowCircle.classList.remove('animated');
                });
            });
        });
    </script>

    <script>
        document.querySelectorAll('.login-card').forEach(function(card) {
            var link = card.querySelector('.login-link a');
            var arrow = card.querySelector('.arrow-circle');

            link.addEventListener('mouseenter', function() {
                arrow.classList.add('hovered');
            });
            link.addEventListener('mouseleave', function() {
                arrow.classList.remove('hovered');
            });
        });
    </script>
@endpush
