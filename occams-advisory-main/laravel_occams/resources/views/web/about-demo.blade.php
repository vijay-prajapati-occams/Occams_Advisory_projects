@extends('layouts.new-layout')

@section('title', 'Your Trusted Partner for Financial Advisory - Occams Advisory')

@section('meta_description',
    'Discover Occams Advisory, your trusted partner for comprehensive financial advisory,
    restructuring, tax planning, and due diligence services. Headquartered in Sarasota, Florida, we assist businesses
    of all sizes in achieving their financial and operational goals through our simplified problem-solving approach.')

@section('meta_keywords',
    'Occams Advisory, financial advisory, business restructuring, tax planning services, due
    diligence consultants, Sarasota-based firm, financial solutions, professional advisors, financial strategy,
    operational improvement')

@section('content')

          <x-capabilities.banner-updated class="who-we-serve-banner" eyebrow=""
        headline="WHO WE ARE"
        description="We are a globally integrated professional services and applied-intelligence firm built for the founders and operators of the middle market. "
        backgroundImage="{{ asset('assets/images/2026/capabilities-banner.webp') }}" />

    <div class="spacing"></div>

    <x-home.about-our-belief />

    <div class="spacing" id="mission&value"></div>

    <x-home.about-philosophy-new />

    <div class="spacing"></div>

    {{-- <x-home.about-philosophies /> --}}

    <x-home.about-value />

    <div class="spacing"></div>

    <x-home.about-empowered-team />

    <div class="spacing"></div>

    <x-home.leader-slider />

    <div class="spacing d-none d-md-block"></div>

    <x-home.explore-teams />

    <div class="spacing"></div>

    <x-home.employee-testimonial />

    <div class="spacing"></div>

    <x-home.about-impact />

    <div class="spacing"></div>

@stop

@push('bottom_script')
    <script>
        document.querySelectorAll('img').forEach(function(img) {
            if (img.src.includes('/blog/')) {
                img.src = img.src.replace('/blog/', '/blog-assets/');
            }
        });

        document.querySelectorAll('a[href$=".pdf"]').forEach(function(link) {
            if (link.href.includes('/blog/')) {
                link.href = link.href.replace('/blog/', '/blog-assets/');
            }
        });
    </script>
@endpush
