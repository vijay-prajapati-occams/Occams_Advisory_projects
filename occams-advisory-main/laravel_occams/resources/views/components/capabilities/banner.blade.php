@props([
    'eyebrow' => 'CAPABILITIES',
    'headline',
    'subheadline' => null,
    'description' => null,
    'backgroundImage' => null,
    'backgroundOverlay' => 'linear-gradient(160deg, rgba(245, 249, 252, 0.92) 0%, rgba(214, 238, 245, 0.92) 100%)',
    'backgroundPosition' => 'center',
    'backgroundSize' => 'cover',
    'backgroundRepeat' => 'no-repeat',
    'headlineClass' => 'headline-h1',
    'subheadlineClass' => 'subheadline',
    'descriptionClass' => 'body-large',
])

@php
    $bannerBackground = $backgroundImage
        ? $backgroundOverlay . ", url('{$backgroundImage}')"
        : 'linear-gradient(160deg, #f5f9fc 0%, #d6eef5 100%)';
@endphp

@once
    @push('top_css')
        <style>
            .cap-banner {
                background: var(--cap-banner-background);
                background-position: var(--cap-banner-position);
                background-size: var(--cap-banner-size);
                background-repeat: var(--cap-banner-repeat);
                padding: 9rem 0 5rem;
                text-align: center;
            }

            .cap-banner__eyebrow {
                display: inline-block;
                margin-bottom: 1rem;
                color: #FF6A00;
                font-size: 0.8125rem;
                font-weight: 700;
                letter-spacing: 0.2em;
                text-transform: uppercase;
            }

            .cap-banner__headline {
                color: #0b1928;
                margin-bottom: 1rem;
            }

            .cap-banner__subheadline {
                color: #0b1928;
                margin-bottom: 0;
            }

            .cap-banner__description {
                color: #3d4f60;
            }

            @media (max-width: 767.98px) {
                .cap-banner {
                    padding: 5rem 0 3.5rem;
                }
            }
        </style>
    @endpush
@endonce

<section
    {{ $attributes->class(['cap-banner']) }}
    style="
        --cap-banner-background: {{ $bannerBackground }};
        --cap-banner-position: {{ $backgroundPosition }};
        --cap-banner-size: {{ $backgroundSize }};
        --cap-banner-repeat: {{ $backgroundRepeat }};
    "
>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10 col-lg-8">
                <span class="cap-banner__eyebrow">{{ $eyebrow }}</span>

                <h1 class="cap-banner__headline {{ $headlineClass }}">{{ $headline }}</h1>

                @if ($subheadline)
                    <p class="cap-banner__subheadline {{ $subheadlineClass }}">{{ $subheadline }}</p>
                @endif

                @if ($description)
                    <p class="cap-banner__description {{ $descriptionClass }}">{{ $description }}</p>
                @endif

                {{ $slot }}
            </div>
        </div>
    </div>
</section>

