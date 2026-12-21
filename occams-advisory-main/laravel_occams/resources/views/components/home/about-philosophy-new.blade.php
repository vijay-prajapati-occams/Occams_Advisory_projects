@props([
    'heading' => 'Philosophy',
    'subheading' => 'Relationships Compound. Value Regenerates.',
    'paragraphs' => [
        'In an economy increasingly mediated by machines, the relationships built with customers, partners, employees, and the providers of capital are the one asset that gains value with time. Nearly everything else on a balance sheet depreciates. Relationships compound.',
        'This is not a marketing posture. It is the conviction at the center of how we work, and it leads to a larger belief: that the next century of value creation will reward what regenerates and punish what merely extracts.',
        'For two centuries the dominant economic model has been linear: take, make, waste. It built extraordinary prosperity, and an equally extraordinary set of liabilities, depleted resources, hollowed-out communities, and balance sheets that look strong only because the true costs were never counted.',
        'A regenerative model reverses the logic. The companies that endure are not the ones that strip-mine a market and move on. They reinvest in their people, their customers, their communities, and the durability of what they have built. Value is not a quantity you extract once. It is a capacity you cultivate so that it produces repeatedly.',
    ],
    'image' => '/assets/images/2026/about/philosophy.webp',
    'imageAlt' => 'Business professionals shaking hands',
])

@once
    @push('top_css')
        <style>
            .about-philosophy {
                background: #ffffff;
            }

            .about-philosophy__grid {
                display: grid;
                grid-template-columns: minmax(0, 0.95fr) minmax(360px, 0.9fr);
                gap: clamp(3rem, 1vw, 6.5rem);
                align-items: center;
            }

            .about-philosophy__copy {
                max-width: 55rem;
            }

            .about-philosophy__heading {
                margin: 0;
                color: #050505;
            }

            .about-philosophy__subheading {
                margin: .6rem 0 .8rem;
                color: #050505;

            }

            .about-philosophy__body {
                display: grid;
                gap: .5rem;
            }

            .about-philosophy__body p {
                margin: 0;
                color: #464C57;
            }

            .about-philosophy__media {
                display: flex;
                align-items: center;
                justify-content: center;
                overflow: hidden;
                width: 100%;
                border-radius: 28px;
                background: #f3f4f6;
            }

            .about-philosophy__image {
                display: block;
                width: 100%;
                height: auto;
            }

            .about-philosophy__infinite-image {
                display: block;
                margin-inline: auto;
            }

            @media (max-width: 1199.98px) {
                .about-philosophy__grid {
                    grid-template-columns: minmax(0, 1fr) minmax(320px, 0.82fr);
                    gap: 3rem;
                }
            }

            @media (max-width: 991.98px) {


                .about-philosophy__grid {
                    grid-template-columns: 1fr;
                    gap: 2.5rem;
                }

                .about-philosophy__copy {
                    max-width: none;
                }

                .about-philosophy__media {
                    border-radius: 24px;
                }
            }

            @media (max-width: 575.98px) {


                .about-philosophy__media {
                    border-radius: 18px;
                }
            }
        </style>
    @endpush
@endonce

<section class="about-philosophy" id="our_philo">
    <div class="container">
        <div class="about-philosophy__grid">
            <div class="about-philosophy__copy">
                <h2 class="about-philosophy__heading heading-3">{{ $heading }}</h2>
                <h3 class="about-philosophy__subheading heading-plus">{{ $subheading }}</h3>

                <div class="about-philosophy__body">
                    @foreach ($paragraphs as $paragraph)
                        <p class="body-text">{{ $paragraph }}</p>
                    @endforeach
                </div>
            </div>

            <div class="about-philosophy__media">
                <img class="about-philosophy__image img-fluid" src="{{ asset(ltrim($image, '/')) }}"
                    alt="{{ $imageAlt }}" loading="lazy">
            </div>
        </div>
    </div>

    <div class="spacing"></div>

    <div class="container">
        <div class="row">
            <div class="col-lg-12 ">
                <div class="text-center">
                    <img class="about-philosophy__infinite-image img-fluid d-none d-lg-block" src="{{ asset('/assets/images/2026/about/philosophy-infinite.webp') }}"
                        alt="infinity image">
                    <img class="about-philosophy__infinite-image img-fluid d-block d-lg-none" src="{{ asset('/assets/images/2026/about/philosophy-infinite-mobile.svg') }}" alt="infinity image">
                </div>
            </div>
        </div>
    </div>
</section>
