@php
    $teams = [
        [
            'slug' => 'slat',
            'name' => 'Strategic Leadership & Articulate Thinking (SLAT)',
            'desc' =>
                'This is the top-level leadership group responsible for setting the strategic direction of the organization. They articulate the vision and mission of the organization and ensure that all groups align with this strategic direction in belief and execution.',
        ],
        [
            'slug' => 'labs',
            'name' => 'Leadership Advisory Board for Scalability (LABS)',
            'desc' =>
                'LABS advises the SLAT on highest organizational priorities and continuously changing regulatory, technological, and economic landscape. They provide insights and recommendations on how to scale the organization effectively and efficiently.',
        ],
        [
            'slug' => 'mets',
            'name' => 'Management, Execution, and Tactical Scalability (METS)',
            'desc' =>
                'This group is responsible for the day-to-day management of the organization. They execute the strategies set by the SLAT and advised by the LABS. They also handle tactical scalability, ensuring that the organization can adapt and scale in response to changes in the business environment.',
        ],
        [
            'slug' => 'step',
            'name' => 'Scalability, Technology, Efficiency & Productivity (STEP)',
            'desc' =>
                'This group focuses on the technological aspects of scalability agenda. They work on improving efficiency and productivity leveraging most effective and advanced technological adoption across aspects of the organization.',
        ],
        [
            'slug' => 'core',
            'name' => 'Client Origination & Relationship Enhancement (CORE)',
            'desc' =>
                'CORE is responsible for client acquisition and relationship management. They work on originating new client relationships and enhancing existing ones. This includes establishing and following methodology to capture, measure and enhance client experience journey.',
        ],
        [
            'slug' => 'care',
            'name' => 'Channel Affiliate Recruiting & Engagement (CARE)',
            'desc' =>
                'This group focuses on the technological aspects of scalability agenda. They work on improving efficiency and productivity leveraging most effective and advanced technological adoption across aspects of the organization.',
        ],
        [
            'slug' => 'bmap',
            'name' => 'Branding, Marketing Acumen and Performance (BMAP)',
            'desc' =>
                'BMAP at Occams is dedicated to driving brand equity and marketing excellence. Our integrated approach combines immersive design, strategic media utilization, and targeted distribution networks with insightful market analysis to enhance brand performance and business growth.',
        ],
        [
            'slug' => 'grid',
            'name' => 'Generative-AI, Research, Infrastructure & Digitization (GRID)',
            'desc' =>
                'Occams Advisory\'s TOAD team enhances efficiency through advanced tech integration, optimizing operations, and driving automation and digitization for business growth.',
        ],
        [
            'slug' => 'farl',
            'name' => 'Finance, Accounting, Risk & Legal (FARL)',
            'desc' =>
                'The FARL division at Occams Advisory consists of dedicated professionals in finance, risk management, accounting, and legal, ensuring operational excellence and propelling business success.',
        ],
    ];
@endphp

<style>
    .leader-catg-card {
        border: 1px solid #D5D5D5;
        border-radius: 15px;
        box-sizing: border-box;
        padding: 20px 27px 40px 30px;
        transition: all .3s ease-in-out;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .leader-catg-card:hover {
        box-shadow: 0px 0px 10px 3px #D5D5D5;
    }

    .leader-catg-card a {
        text-decoration: none;
    }

    .leader-catg-card p {
        color: #000000;
        padding-bottom: 0;
    }

    .leader-catg-card h1 {
        color: #1758A8;
        text-align: left;
        padding: 10px 10px 10px 0px;
        border-bottom: 0.5px solid #D5D5D5;
    }
    .explore-teams-head h1{
        margin-bottom: 50px;
    }
</style>

<section class="section" id="explore-teams">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="explore-teams-head text-center mb-3">
                    <h1 class="heading-3">
                        <span class="">Explore Teams</span>
                    </h1>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row" style="row-gap: 30px;">
            @foreach ($teams as $team)
                <div class="col-md-6 col-lg-4 col-xs-12 col-sm-12">
                    <div class="leader-catg-card">
                        <a href="{{ url('/our-team/' . $team['slug']) }}" target="_blank">
                            <h1 class="headline-h6">{{ $team['name'] }}</h1>
                            <p class="body-text">{{ $team['desc'] }}</p>
                        </a>
                        <div>
                            <a href="{{ url('/our-team/' . $team['slug']) }}" target="_blank"
                                class="d-inline-flex align-items-center text-white rounded-pill regular-btn btn-professional cta-medium">
                              View Members
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
