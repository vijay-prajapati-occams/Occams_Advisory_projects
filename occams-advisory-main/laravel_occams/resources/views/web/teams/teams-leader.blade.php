@extends('layouts.new-layout')

@section('title', '')

@section('meta_description', '')

@section('meta_keywords', '')

@push('top_css')
    <style>
        .orange_button {
            padding: 7px 10px 6px 19px;
            position: relative;
            background-color: white;
            border-radius: 50px;
            border: 2px solid #FF6A00;
            cursor: pointer;
            outline: none;
            box-shadow: 5px 5px 10px 0px rgba(178, 178, 178, 0.4);
            overflow: hidden;
            transition: 500ms;
            color: black !important;
            border-width: 2px !important;
            border-radius: 5px;
            font-size: 10px;
            font-weight: 600 !important;
            font-family: "Lato", arial, sans-serif;
        }
        
    </style>
@endpush

@section('content')
    <section class="team-lead-banner">
        <div class="container">
            <div class="row">
                <div class="col-md-12 team-lead-banner-head">
                    <h1>Leadership Teams</h1>
                </div>
            </div>
        </div>
    </section>

    <div class="spacing"></div>

    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <img class="img-fluid" src="https://www.occamsadvisory.com/wp-content/uploads/2023/03/Image-22.png"
                    alt="teams handshake">
            </div>
            <div class="col-md-6 leader-empowered">
                <h1 class="horizontal-line-teams-orange">Our Empowered Team</h1>
                <h2>With a view to align and empower the organization, 6 leadership teams have been organized under the
                    leadership of thoroughly assessed leaders. Their term will be for rest of 2024. Their contributions will
                    be reviewed and if needed new roles will be assigned in December 2024 for 2025.</h2>
            </div>
        </div>
    </div>

    <div class="spacing"></div>



    <div class="container">
        <div class="row leader-card-section">
            <div class="col-md-5 col-xs-12 col-sm-12 leader-catg-card">
                <a href="{{ url('/teams-leader/slat') }}" target="_blank">
                    <h1>Strategic Leadership & Articulate Thinking (SLAT)</h1>
                    <p>This is the top-level leadership group responsible for setting the strategic direction of the
                        organization. They articulate the vision and mission of the organization and ensure that all groups
                        align with this strategic direction in belief and execution.</p>
                    <a href="{{ url('/teams-leader/slat') }}" target="_blank" class="orange_button"><span
                            class="btn-text-orange">View Profiles<i class="fas fa-arrow-right"></i></a>
                </a>
            </div>
            <div class="col-md-5 col-xs-12 col-sm-12 leader-catg-card">
                <a href="{{ url('/teams/labs') }}" target="_blank">
                    <h1>Leadership Advisory Board for Scalability (LABS)</h1>
                    <p>LABS advises the SLAT on highest organizational priorities and continuously changing regulatory,
                        technological, and economic landscape. They provide insights and recommendations on how to scale the
                        organization effectively and efIiciently.</p>
                    <a href="{{ url('/teams/labs') }}" target="_blank" class="orange_button"><span
                            class="btn-text-orange">View Profiles<i class="fas fa-arrow-right"></i></a>
                </a>
            </div>
            <div class="col-md-5 col-xs-12 col-sm-12 leader-catg-card">
                <a href="{{ url('/teams/mets') }}" target="_blank">
                    <h1>Management, Execution, and Tactical Scalability (METS)</h1>
                    <p>This group is responsible for the dayto-day management of the organization. They execute the
                        strategies
                        set by the SLAT and advised by the LABS. They also handle tactical scalability, ensuring that the
                        organization can adapt and scale in response to changes in the business environment.</p>
                    <a href="{{ url('/teams/mets') }}" target="_blank" class="orange_button"><span
                            class="btn-text-orange">View Profiles<i class="fas fa-arrow-right"></i></a>
                </a>
            </div>
            <div class="col-md-5 col-xs-12 col-sm-12 leader-catg-card">
                <a href="{{url('/teams/step')}}" target="_blank">
                    <h1>Scalability, Technology, Efficiency & Productivity (STEP)</h1>
                    <p>This group focuses on the technological aspects of scalability agenda. They work on improving ef
                        eficiency and productivity leveraging most effective and advanced technological adoption across
                            aspects of the organization.</p>
                            <a href="{{url('/teams/step')}}" target="_blank" class="orange_button"><span class="btn-text-orange">View
                                    Profiles<i class="fas fa-arrow-right"></i></a>
                </a>
            </div>
            <div class="col-md-5 col-xs-12 col-sm-12 leader-catg-card">
                <a href="{{url('/teams/core')}}" target="_blank">
                    <h1>Client Origination & Relationship Enhancement (CORE)</h1>
                    <p>CORE is responsible for client acquisition and relationship management. They work on originating new
                        client relationships and enhancing existing ones. This includes establishing and following
                        methodology
                        to capture, measure and enhance client experience journey.</p>
                    <a href="{{url('/teams/core')}}" target="_blank" class="orange_button"><span class="btn-text-orange">View Profiles<i
                                class="fas fa-arrow-right"></i></a>
                </a>
            </div>
            <div class="col-md-5 col-xs-12 col-sm-12 leader-catg-card">
                <a href="{{url('/teams/care')}}" target="_blank">
                    <h1>Channel Affiliate Recruiting & Engagement (CARE)</h1>
                    <p>This group focuses on the technological aspects of scalability agenda. They work on improving
                        efficiency
                        and productivity leveraging most effective and advanced technological adoption across aspects of the
                        organization.</p>
                    <a href="{{url('/teams/care')}}" target="_blank" class="orange_button"><span class="btn-text-orange">View Profiles<i
                                class="fas fa-arrow-right"></i></a>
                </a>
            </div>
        </div>
    </div>

    <div class="spacing"></div>

    <x-help />

    <div class="spacing"></div>


@stop

@push('bottom_script')
@endpush
