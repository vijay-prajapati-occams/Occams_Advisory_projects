@extends('layouts.new-layout')

@section('title', "Thank-you | Occams Advisory")

@section('meta_description', "")

@section('meta_keywords', "")

@push('top_css')

@endpush

@section('content')
<div class="spacing_thank-you"></div>

<div class="container">
    <div class="row">
        <div class="col-md-8 mx-auto thank-you-banner">
            <div class="thank-you-text">
                <h1>Thank You</h1>
                <h2>for contacting us! We will be in touch with you shortly.</h2>
            </div>
            <div class="thank-you-btn">
                <!-- <button class="slider_btn_org"><a href="" download="https://www.occamsadvisory.com/wp-content/uploads/Employment%20Retention%20Credit%202022.pdf.pdf">Download
                        brochure</a><i class="fas fa-arrow-right"></i></button> -->
                <a href=""
                    download="https://www.occamsadvisory.com/wp-content/uploads/Employment%20Retention%20Credit%202022.pdf.pdf"
                    class="orange_button"><span class="btn-text-orange">Download
                        brochure<i class="fas fa-arrow-right"></i></a>
                <!-- <button class="slider_btn_org"><a class="et_pb_button et_pb_button_0 et_pb_bg_layout_dark"
                        href="https://www.occamsadvisory.com/">Go to homepage</a><i
                        class="fas fa-arrow-right"></i></button> -->
                <a href="https://www.occamsadvisory.com/" class="orange_button"><span class="btn-text-orange">Go to homepage<i
                            class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</div>


<div class="spacing_thank-you"></div>
@stop

@push('bottom_script')

@endpush
