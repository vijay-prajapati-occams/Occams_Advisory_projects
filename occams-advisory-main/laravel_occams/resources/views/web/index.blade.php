@extends('layouts.new-layout')

@section('title', 'Occams Advisory | Global Financing Advisory & Professional Services')

@section('meta_description',
    'Occams Advisory is a global financing advisory and professional services firm that helps
    businesses of all sizes achieve their financial and operational goals. We offer a range of services, including financial
    advisory, restructuring, tax planning, tax credits, and due diligence.')

@section('meta_keywords',
    'Occams Advisory, financial advisory, restructuring, tax planning, tax credits, due diligence,
    business advisory, Sarasota, Florida')



@section('content')


    {{-- hero section start --}}
    <x-home.hero-section />
    <div class="spacing"></div>
    {{-- hero section ends  --}}



    {{-- awards card start --}}
    <x-home.awards-cards-slider />
    <div class="spacing"></div>
    {{-- awards card ends  --}}

    {{-- podcast widget --}}
    <x-home.podcast-widget />
    <div class="spacing"></div>
    {{-- podcast widget ends --}}

    <x-home.btc-widget />
    <div class="spacing"></div>


    {{-- the occams way start --}}
    <x-home.occams-way />
    <div class="spacing"></div>
    {{-- the occams way ends --}}

    {{--  service section  --}}
    <x-home.service-section />
    <div class="spacing"></div>
    {{-- service section ends --}}

    {{-- calendly section --}}
    <x-home.free-consultation />
    <div class="spacing"></div>
    {{-- calendly section ends --}}


    {{-- impact cards  --}}
    <x-home.impact-cards />
    <div class="spacing"></div>
    {{-- impact card ends  --}}


    {{-- cliement testimonial  --}}
    <x-home.client-testimonial />
    <div class="spacing"></div>


    {{-- as seen on start --}}
    <x-home.as-seen-on />
    <div class="spacing"></div>
    {{-- as seen on ends --}}


    {{-- Blog section --}}
    <x-web.deep-blog />

    <div class="spacing"></div>

    <x-home.cta-help-box />
    <div class="spacing"></div>





@stop

@push('bottom_script')
    <script src="{{ asset('assets/js/home-page-scripts.js') }}"></script>
@endpush
