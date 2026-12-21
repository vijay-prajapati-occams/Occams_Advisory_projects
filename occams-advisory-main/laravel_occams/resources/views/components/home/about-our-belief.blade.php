@props([
    'heading' => 'Our Beliefs',
    'items' => [
        [
            'title' => 'Relationship Capital',
            'subtitle' => 'is the asset that Appreciates',
            'image' => '/assets/images/2026/about/relationship-capital.webp',
            'alt' => 'Business professionals in conversation',
        ],
        [
            'title' => 'Human Potential',
            'subtitle' => 'is the resource worth regenerating',
            'image' => '/assets/images/2026/about/human-potential.webp',
            'alt' => 'Growth arrows above a hand',
        ],
        [
            'title' => 'Capital',
            'subtitle' => 'should be held in a form that endures',
            'image' => '/assets/images/2026/about/capital.webp',
            'alt' => 'Professional reviewing capital data on a monitor',
        ],
    ],
])

@once
    @push('top_css')
        <style>
            .about-beliefs {
                background: #ffffff;
            }

            .about-beliefs__heading {
                margin: 0 0 3rem;
                color: #050505;
                font-weight: 700;
                line-height: 1.1;
                letter-spacing: 0;
            }

            .about-beliefs__grid {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 2.8rem;
            }

            .about-beliefs__card {
                position: relative;
                overflow: hidden;
                border-radius: 26px;
            }

            .about-beliefs__image {
                display: block;
                width: 100%;
                height: auto;
                transform: scale(1.01);
                transition: transform 0.55s ease;
            }

            .about-beliefs__content {
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                z-index: 2;
                padding: 2.5rem 2rem;
                color: #ffffff;
            }

            .about-beliefs__title {
                margin: 0;
                color: #ffffff;
            }

            .about-beliefs__subtitle {
                color: rgba(255, 255, 255, 0.92);
            }

            .about-beliefs__card:hover .about-beliefs__image {
                transform: scale(1.05);
            }

            @media (max-width: 1399.98px) {
                .about-beliefs__grid {
                    gap: 2rem;
                }
            }

            @media (max-width: 991.98px) {

                .about-beliefs__heading {
                    margin-bottom: 2.25rem;
                }

                .about-beliefs__grid {
                    grid-template-columns: 1fr;
                    gap: 1.5rem;
                }

                .about-beliefs__card {
                    border-radius: 22px;
                }
            }

            @media (max-width: 575.98px) {


                .about-beliefs__heading {
                    margin-bottom: 1.6rem;
                }

                .about-beliefs__card {
                    border-radius: 18px;
                }
            }
        </style>
    @endpush
@endonce

<section class="about-beliefs">
    <div class="container">
        <h2 class="about-beliefs__heading heading-3">{{ $heading }}</h2>

        <div class="about-beliefs__grid">
            @foreach ($items as $item)
                <article class="about-beliefs__card">
                    <img
                        class="about-beliefs__image img-fluid"
                        src="{{ asset(ltrim($item['image'], '/')) }}"
                        alt="{{ $item['alt'] ?? $item['title'] }}"
                        loading="lazy"
                    >

                    <div class="about-beliefs__content">
                        <h3 class="about-beliefs__title heading-4">{{ $item['title'] }}</h3>
                        <p class="about-beliefs__subtitle body-large">{{ $item['subtitle'] }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
