@php
    $careerHowWeWorkCards = [
        [
            'title' => 'Meaningful Work',
            'description' => 'Pick a plan. Send unlimited requests.',
            'image' => asset('assets/images/2026/career/Meaningful-Work.svg'),
            'alt' => 'Meaningful Work',
            'modifier' => 'career-hww-card--orange',
        ],
        [
            'title' => 'Empowered Teams',
            'description' => 'Complete design, marketing, and web tasks faster.',
            'image' => asset('assets/images/2026/career/Empowered Teams.svg'),
            'alt' => 'Empowered Teams',
            'modifier' => 'career-hww-card--blue',
        ],
        [
            'title' => 'Supportive Leadership',
            'description' => 'Complete design, marketing, and web tasks faster.',
            'image' => asset('assets/images/2026/career/Supportive Leadership.svg'),
            'alt' => 'Supportive Leadership',
            'modifier' => 'career-hww-card--grey',
        ],
        [
            'title' => 'Smart Use of Technology',
            'description' => 'Pick a plan. Send unlimited requests.',
            'image' => asset('assets/images/2026/career/Smart usage of tech.svg'),
            'alt' => 'Smart Use of Technology',
            'modifier' => 'career-hww-card--orange',
        ],
        [
            'title' => 'Clear and Fast Execution',
            'description' => 'Complete design, marketing, and web tasks faster.',
            'image' => asset('assets/images/2026/career/Clear and Fast Execution.svg'),
            'alt' => 'Clear and Fast Execution',
            'modifier' => 'career-hww-card--blue',
        ],
        [
            'title' => 'Benevolent Meritocracy',
            'description' => 'Complete design, marketing, and web tasks faster.',
            'image' => asset('assets/images/2026/career/Benevolent  Meritocracy.svg'),
            'alt' => 'Benevolent Meritocracy',
            'modifier' => 'career-hww-card--grey',
        ],
    ];
@endphp

<section class="career-how-we-work">

    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="career-hww-header">
                    <h2 class="career-hww-title heading-3">How We Work</h2>
                    <p class="career-hww-subtitle body-text">Our culture is shaped by a few key principles:</p>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row" style="row-gap: 26px;">
            @foreach ($careerHowWeWorkCards as $card)
                <div class="col-lg-6 col-md-12">
                    <div class="career-hww-card {{ $card['modifier'] }}">
                        <div class="career-hww-icon">
                            <img class="img-fluid" src="{{ $card['image'] }}" alt="{{ $card['alt'] }}" />
                        </div>
                        <div>
                            <h3 class="career-hww-card-title headline-h4">{{ $card['title'] }}</h3>
                            <p class="career-hww-card-desc body-text pt-1">{{ $card['description'] }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<style>
    .career-how-we-work {
        background: #fff;
    }

    .career-hww-container {
        margin: 0 auto;
        padding: 0 24px;
    }

    .career-hww-header {
        margin-bottom: 48px;
    }

    .career-hww-title {

        color: #0B1332;
        margin: 0 0 8px;

    }

    .career-hww-subtitle {

        color: #4F576B;
        margin: 0;
    }

    .career-hww-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }

    .career-hww-card {
        padding: 20px 32px;
        border-radius: 1.25rem;
        display: flex;
        flex-direction: column;
        gap: 16px;
        transform: scale(1);
        transition: transform 0.32s ease, box-shadow 0.32s ease;
    }

    .career-hww-card--orange {
        background: radial-gradient(179.99% 144.7% at 95.53% 100%, #FFDDCC 0%, #FFF 100%);
    }

    .career-hww-card--blue {
        background: radial-gradient(226.36% 188.75% at 97.87% 151%, #CDEFFF 0%, #FBFBFB 100%);
    }

    .career-hww-card--grey {
        background: #F8F8F8;
    }

    .career-hww-icon img {
        transform-origin: center;
        transition: transform 0.5s ease-in-out;
    }

    .career-hww-card:hover {
        transform: scale(1.02);
    }

    .career-hww-card:hover .career-hww-icon img {
        transform: rotateY(180deg);
    }

    .career-hww-card--orange:hover {
           box-shadow: -1px 9px 20px 2px rgba(243, 107, 33, 0.16);
    }

    .career-hww-card--blue:hover {
        box-shadow: -1px 9px 20px 2px rgba(45, 146, 204, 0.16);
    }

    .career-hww-card--grey:hover {
        box-shadow: -1px 9px 20px 2px rgba(15, 28, 46, 0.12);
    }

    .career-hww-card-title {

        color: #0f1c2e;
        margin: 0;

    }

    .career-hww-card-desc {

        color: #B0B0B0;
        margin: 0;

    }

    @media (max-width: 768px) {
        .career-hww-grid {
            grid-template-columns: 1fr;
        }

        .career-hww-title {
            font-size: 1.625rem;
        }
    }
</style>
