@extends('layouts.new-layout')

@push('top_css')
<link rel="stylesheet" type="text/css" href="{{asset('assets/style/auth.css')}}">
@endpush

@section('content')
<section class="backoffice_banner">
    <div class="container">
        <div class="row">
            <div class="col-md-7"></div>
            <div class="col-md-5" style="margin:100px 0px 200px 0px">
                <form method="POST" action="{{ route('password.store') }}" class="backoffice_form"
                    style="border-radius: 26px; padding: 65px 60px !important;">
                    @csrf

                    <!-- Password Reset Token -->
                    <input type="hidden" name="token" value="{{ $request->route('token') }}">

                    <h1>Reset Password</h1>
                    <div class="row">
                        <label for="exampleInputEmail1">Enter your registered email</label>
                        <input type="email" name="email" placeholder="Example@gmail.com" value="{{old('email', $request->email)}}" required>
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>
                    <div class="row">
                        <label>
                            Password
                            <i id="eyeIcon" class="fa fa-eye toggle" onclick="togglePassword(this,'password')" style="right: -2px"></i>
                            <i class="fa fa-info-circle info-icon"></i>
                            <div class="info-circle" style="top: 50px">
                                <div class="popup" style="left: -310px;">
                                    <h1>Create New Password</h1>
                                    <h2>Password Must have</h2>
                                    <p>-Between 8 and 16 character</p>
                                    <p>-Include atleast two of the following:</p>
                                    <ul>
                                        <li>-An uppercase character</li>
                                        <li>-A lowercase character</li>
                                        <li>-A number</li>
                                        <li>-A special character</li>
                                    </ul>
                                </div>
                            </div>
                        </label>

                        <input id="password" type="password" name="password" pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,16}$" required>

                        {{-- <button style="right: -313px;" type="button" id="btnToggle" class="toggle"><i id="eyeIcon"
                                class="fa fa-eye"></i></button> --}}
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>
                    <div class="row">
                        <label>
                            Confirm Password
                            <i id="eyeIcon" class="fa fa-eye toggle" onclick="togglePassword(this,'password_confirmation')" style="right: -225px"></i>
                        </label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required>

                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>
                    <div class="row">
                        <button class="back_office_btn" type="submit" name="submit">Reset Password</button>
                    </div>
                    <div class="row">
                        <p class="office_sign_up">Back to <a href="{{url('login')}}">Login</a></p>
                    </div>
                </form>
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
</script>
@endpush
