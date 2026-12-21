@extends('layouts.new-layout')

@push('top_css')
<link rel="stylesheet" type="text/css" href="{{asset('assets/style/auth.css')}}">
@endpush

@section('content')
<section class="backoffice_banner">
    <div class="container">
        <div class="row">

            <div class="col-md-12 col-sm-12 col-lg-6" style="margin:45px 0px 40px 0px !important;">
                <form id="form" class="backoffice_form backoffice_form-register" onsubmit="register();return false" autocomplete="off">
                    @csrf
                    <h1 class="heading-3">Create Account</h1>
                    <div id="register-fields">
                        <div class="row">
                            {{-- <label for="exampleInputEmail1">Name</label> --}}
                            <input class="body-text-2" type="text" name="name" placeholder="Enter your Full Name" value="{{old('name')}}" required>
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>
                        <div class="row">
                            {{-- <label for="exampleInputEmail1">Email Address</label> --}}
                            <input class="body-text-2"  id="email" type="email" name="email" placeholder="Enter your Email" value="{{old('email')}}" required>
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>
                        <div class="row">
                            <label for="exampleInputPassword1">
                                Password
                                {{-- <i style="color: gray;" id="eyeIcon" class="fa fa-eye toggle register-eye-pass" onclick="togglePassword(this,'password')"></i>  --}}
                                <i style="color: gray;"  class="fa fa-info-circle info-icon"></i>
                                <div class="info-circle" style="top: 50px">
                                    <div class="popup">
                                        <h1><b>Create New Password</b></h1>
                                        <h2>Password Must have</h2>
                                        <p class="orange-dot-info"> Between 8 and 16 character</p>
                                        <p class="orange-dot-info"> Include atleast two of the following:</p>
                                        <ul class="pass-info-li">
                                            <li><i class="fa-solid fa-arrow-right fa-xs"></i> An uppercase character</li>
                                            <li><i class="fa-solid fa-arrow-right fa-xs"></i> A lowercase character</li>
                                            <li><i class="fa-solid fa-arrow-right fa-xs"></i> A number</li>
                                            <li><i class="fa-solid fa-arrow-right fa-xs"></i> A special character</li>
                                        </ul>
                                    </div>
                                </div>
                            </label>
                            <input class="body-text-2"  id="password" type="password" name="password" placeholder="Enter Password" pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,16}$" required>

                            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                        </div>
                        <div class="row">
                            {{-- <label for="exampleInputPassword1">
                                Confirm Password
                                <i  id="eyeIcon" class="fa fa-eye toggle register-eye" onclick="togglePassword(this,'password_confirmation')"></i>
                            </label> --}}
                            <input class="body-text-2"  id="password_confirmation" type="password" name="password_confirmation" placeholder="Confirm Password" required>
                        </div>
                        <div class="row mt-3">
                            <button class="back_office_btn cta-font" type="button" onclick="sendOtp()">Send OTP</button>
                            <p id="waiting" class="text-center" style="display: none">Please wait...</p>
                        </div>
                    </div>
                    <div id="otp-field" style="display: none">
                        <div class="row">
                            <small class="p-0 btn-link text-center page-nav" style="cursor: pointer;" onclick="changeEmail()">Change Email</small>
                            <label for="exampleInputEmail1"> OTP
                                <div class="float-end">
                                    <small id="resendOtp" style="cursor: pointer;"
                                        onclick="resendOTP();sendOtp();">
                                        Resend OTP
                                    </small>
                                    <div id="timerWrap" style="display: none;">Resend OTP In <small id="timer"></small></div>
                                </div>
                            </label>
                            <input type="text" name="otp" placeholder="Enter OTP" value="{{old('password')}}" required>
                            <x-input-error :messages="$errors->get('otp')" class="mt-2" />
                        </div>
                        <div class="row form-check">
                            <input type="checkbox" required class="form-check-input input-box-border" id="checkbox1" style="margin-top:10px;">
                            <label class="office_check_box" for="checkbox1">By continuing, you agree to Occams Advisory
                                <a href="#">Privacy Policy</a> and <a href="#">Terms and Conditions</a>.
                            </label>
                        </div>
                        <div class="row">
                            <button class="back_office_btn cta-font" type="submit">Sign Up</button>
                        </div>
                    </div>

                </form>
            </div>

            <div class="col-lg-6 col-md-12 col-sm-12 backoffice_right_text">
                {{-- <h1 class="heading-1-bold">GAIN UNLIMITED ACCESS TO ELEVATE YOUR BUSINESS POTENTIAL!</h1> --}}
                <h1 class="heading-1-bold">CREATE ACCOUNT IN JUST 2 STEPS!</h1>
                <p class="subheadline_medium">Gain access to our highly curated blogs, micro-insights and podcasts. </p>
            </div>
        </div>
    </div>
</section>

<div class="spacing"></div>
@stop

@push('bottom_script')
<script type="text/javascript">
    function togglePassword(el,id) {
        let type = $('#'+id).attr('type');
        if(type == 'password') {
            $(el).toggleClass('fa-eye-slash fa-eye')
            $('#'+id).attr('type', 'text')
        }else{
            $(el).toggleClass('fa-eye-slash fa-eye')
            $('#'+id).attr('type', 'password')
        }
    }

    function sendOtp()
    {
        $('#waiting').show();

        const data = $('#form').serialize();

        $.ajax({
            url: "{{url('email-verification-otp')}}",
            type: "POST",
            data: data,
            success: function (res) {
                if(res.status == 200) {
                    $('#register-fields').hide();
                    $('#otp-field').show();
                }
                // alert("OTP sent successfully!")
            },
            error: function (err) {
                if(err.status == 422) {
                    let res = err.responseJSON;
                    let msg = res.message;
                    alert(msg)
                } else {
                    alert("Something went wrong, please try again later!")
                }
            },
            complete: function () {
                $('#waiting').hide();
            }
        })
    }

    function resendOTP() {
        $('#resendOtp').hide();
        $('#timerWrap').show();
        let timer = 60;
        myInterval = setInterval(function(){
            $('#timer').html(timer);
            timer--;

            if(timer <= 0){
                clearInterval(myInterval);
                $('#resendOtp').show();
                $('#timerWrap').hide();
                $('#timer').html(60);
            }

        }, 1000);
    }

    function changeEmail() {
        $('#otp-field').hide();
        $('#register-fields').show();
        $('#email').val('')
    }

    function register() {
        $.ajax({
            url: '{{route('register')}}',
            type: 'POST',
            data: $('#form').serialize(),
            success: function(res) {
                if(res.status == 200){
                    window.location = "{{url('insights')}}";
                }
            },
            error: function(err) {
                if(err.status == 422){
                    alert('Invalid OTP')
                }else{
                    alert('Something went wrong, please try again later.')
                }
            }
        })

        return false;
    }
</script>
@endpush
