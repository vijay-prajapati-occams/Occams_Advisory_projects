@extends('layouts.new-layout')

@push('top_css')
<link rel="stylesheet" type="text/css" href="{{asset('assets/style/auth.css')}}">
@endpush

@section('content')
<section class="backoffice_banner">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-md-12 col-sm-12" style="margin:100px 0px 200px 0px">
                <form method="POST" action="{{ route('password.email') }}" class="backoffice_form">
                    @csrf


                    <h1 class="heading-3">Reset Password</h1>
                    <x-auth-session-status class="mb-4" :status="session('status')" />
                    <div class="row">
                        {{-- <label for="exampleInputEmail1">Enter your registered email</label> --}}
                        <input class="body-text-2" type="email" name="email" id="" placeholder="Enter your registered email" required>
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>
                    <div class="row mt-3">
                        <button class="back_office_btn" type="submit" name="submit">Send Verification Code</button>
                    </div>
                    <div class="row">
                        <p class="office_sign_up cta-font">Back to <a href="{{url('login')}}">Login</a></p>
                    </div>
                </form>
            </div>
            <div class="col-lg-6 col-md-12 col-sm-12 backoffice_right_text">
                <h1 class="heading-1-bold">GAIN UNLIMITED ACCESS TO ELEVATE YOUR BUSINESS POTENTIAL!</h1>
                <p class="subheadline_medium">Gain access to our highly curated blogs, micro-insights and podcasts. </p>
            </div>
        </div>
    </div>
</section>

<div class="spacing"></div>
@stop
