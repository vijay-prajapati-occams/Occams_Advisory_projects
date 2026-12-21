@props([
    'title',
    'lead',
    'description',
    'designedFor',
    'image' => null,
    'imageAlt' => null,
    'theme' => 'white',
    'imagePosition' => 'left',
])

@php
    $themeClasses = [
        'white' => 'cap-service-section--white',
        'orange' => 'cap-service-section--orange',
        'blue' => 'cap-service-section--blue',
    ];

    $positionClasses = [
        'left' => '',
        'right' => 'cap-service-card__row--reverse',
    ];

    $sectionThemeClass = $themeClasses[$theme] ?? $themeClasses['white'];
    $positionClass = $positionClasses[$imagePosition] ?? $positionClasses['left'];
    $resolvedImageAlt = $imageAlt ?: $title;
@endphp

@once
    @push('top_css')
        <style>
            .cap-service-section {
                padding: 4.5rem 0;
            }

            .cap-service-section--white {
                background: #ffffff;
            }

            .cap-service-section--orange {
                background: radial-gradient(107.28% 98.64% at 100% 26.02%, #FDC 0%, #FBFBFB 100%);
            }

            .cap-service-section--blue {
                background: radial-gradient(102.18% 96.64% at 100% 69.17%, #CDEFFF 0%, #FBFBFB 100%);
            }

            .cap-service-card {
                background: #ffffff;
                border: 1px solid #e5e7eb;
                border-radius: 2rem;
                overflow: hidden;
                box-shadow: 0 10px 30px rgba(11, 25, 40, 0.04);
            }

            .cap-service-card__row {
                --bs-gutter-x: 0;
                --bs-gutter-y: 0;
            }

            .cap-service-card__row--reverse {
                flex-direction: row-reverse;
            }

            .cap-service-card__media-col,
            .cap-service-card__content-col {
                display: flex;
                min-width: 0;
            }

            .cap-service-card__media,
            .cap-service-card__content {
                min-width: 0;
            }

            .cap-service-card__media {
                width: 100%;
                position: relative;
                background-color: #091c29;
                overflow: hidden;
            }

            .cap-service-card__media::after {
                content: "";
                position: absolute;
                inset: 0;
                background: linear-gradient(180deg, rgba(9, 28, 41, 0.12) 0%, rgba(9, 28, 41, 0.72) 100%);
            }

            .cap-service-card__image {
                width: 100%;
                height: 100%;
                object-fit: cover;
                display: block;
            }

            .cap-service-card__media-copy {
                position: absolute;
                inset: 0;
                z-index: 1;
            }

            .cap-service-card__media-title {
                position: absolute;
                left: 4rem;
                right: 3rem;
                bottom: 4rem;
                margin: 0;
                color: #ffffff;
                letter-spacing: -0.02em;
            }

            .cap-service-card__content {
                width: 100%;
                padding: 1rem 2rem;
                display: flex;
                flex-direction: column;
                justify-content: center;
                background: #ffffff;
            }

            .cap-service-card__lead {
                margin: 0;
                padding-left: 1.5rem;
                border-left: 4px solid #1d9bf0;
                color: #20293c;
            }

            .cap-service-card__description {
                margin: 1.75rem 0 0;
                color: #566173;
            }

            .cap-service-card__meta {
                margin-top: 1rem;
                padding-top: 1.5rem;
                border-top: 1px solid #e5e7eb;
            }

            .cap-service-card__meta-label {
                margin: 0 0 0.5rem;
                color: #70798c;
                font-family: inter;
                font-size: 0.875rem;
                font-weight: 700;
                line-height: 1.2;
                letter-spacing: 0.18em;
                text-transform: uppercase;
            }

            .cap-service-card__meta-text {
                margin: 0;
                color: #20293c;
            }

            @media (min-width: 768px) and (max-width: 991.98px) {
                .cap-service-card__media {
                    height: 400px;
                }
            }

            @media (max-width: 767.98px) {
                .cap-service-section {
                    padding: 2.5rem 0;
                }

                .cap-service-card__row,
                .cap-service-card__row--reverse {
                    flex-direction: column;
                }

                .cap-service-card__media-col,
                .cap-service-card__content-col {
                    flex: 0 0 100%;
                    width: 100%;
                    max-width: 100%;
                }

                .cap-service-card {
                    border-radius: 1.5rem;
                }

                .cap-service-card__content {
                    padding: 2rem 1.5rem;
                }

                .cap-service-card__media {
                    min-height: 18rem;
                }

                .cap-service-card__media-title {
                    left: 1.5rem;
                    right: 1.5rem;
                    bottom: 1.5rem;
                }

                .cap-service-card__description {
                    margin-top: 2rem;
                }


            }
        </style>
    @endpush
@endonce

<section class="cap-service-section {{ $sectionThemeClass }}">
    <div class="container">
        <div class="cap-service-card">
            <div class="row cap-service-card__row {{ $positionClass }}">
                <div class="col-lg-5 col-md-12 col-12 cap-service-card__media-col">
                    <div class="cap-service-card__media">
                        <img src="{{ $image }}" alt="{{ $resolvedImageAlt }}"
                            class="img-fluid cap-service-card__image">

                        <div class="cap-service-card__media-copy">
                            <h2 class="cap-service-card__media-title">{{ $title }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7 col-md-12 col-12 cap-service-card__content-col">
                    <div class="cap-service-card__content">
                        <p class="cap-service-card__lead heading-plus">{{ $lead }}</p>

                        <p class="cap-service-card__description body-text">{{ $description }}</p>

                        <div class="cap-service-card__meta">
                            <p class="cap-service-card__meta-label body-text-1">Designed For</p>
                            <p class="cap-service-card__meta-text body-text-1">{{ $designedFor }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
