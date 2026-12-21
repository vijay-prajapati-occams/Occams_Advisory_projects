@extends('layouts.new-layout')

@section('title', '')

@section('meta_description', '')

@section('meta_keywords', '')

@push('top_css')
<style>
        .find-a-job-banner {
            background-image: url("../assets/images/career/find-a-job-banner.webp");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        #khembedjobs {
            width: 100%;
            max-width: 100%;
        }
    </style>
@endpush

@section('content')

    {{-- Hero section  --}}

    <section class="find-a-job-banner">
        <div class="container">
            <div class="row">
                <div class="col-md-12 col-lg-6">
                    <div class="banner-title-box">
                        <h1 class="heading-2 ">Your Potential, Our Purpose</h1>
                        <p class="body-text-2 text-white">At Occams, we don’t just fill roles, we foster careers. Join a team
                            where your growth matters, your work drives real results, and your impact lasts.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="spacing"></div>

    {{-- Hero section  ends --}}



    <div class="container" style="position: relative;">
        <div class="row">
            <div class="col-lg-12">
                <div id="khembedjobs"></div>
            </div>
        </div>
    </div>

    <div class="spacing"></div>
    <div class="spacing"></div>
    <div class="spacing"></div>
    <div class="spacing"></div>
    <div class="spacing"></div>
@stop

@push('bottom_script')
    <script>
        window.khConfig = {
            identifier: 'c80d5b43-12c0-48b6-98d6-5a59853e76b3',
            domain: 'https://occamsadvisory.keka.com/careers/',
            targetContainer: '#khembedjobs'
        };
    </script>
    <script src="https://occamsadvisory.keka.com/careers/api/embedjobs/js/c80d5b43-12c0-48b6-98d6-5a59853e76b3" defer>
    </script>
@endpush
