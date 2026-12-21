@props([
    'eyebrow' => 'CAPABILITIES',
    'headline',
    'subheadline' => null,
    'description' => null,
    'backgroundImage' => null,
    'backgroundOverlay' => 'linear-gradient(120deg, rgba(250, 251, 252, 0.94) 0%, rgba(214, 238, 251, 0.94) 72%, rgba(195, 230, 248, 0.92) 100%)',
    'backgroundPosition' => 'center',
    'backgroundSize' => 'cover',
    'backgroundRepeat' => 'no-repeat',
    'sectionClass' => '',
])

@php
    $bannerBackground = $backgroundImage
        ? $backgroundOverlay . ", url('{$backgroundImage}')"
        : 'linear-gradient(120deg, #fbfcfd 0%, #e7f5fd 70%, #d6eefb 100%)';
@endphp

@once
    @push('top_css')
        <style>
            .cap-banner-updated {
                background: var(--cap-banner-updated-background);
                background-position: var(--cap-banner-updated-position);
                background-size: var(--cap-banner-updated-size);
                background-repeat: var(--cap-banner-updated-repeat);
                padding: 8rem 0 4.75rem;
                color: #152238;
            }

            .cap-banner-updated__inner {
                min-height: 320px;
                display: flex;
                flex-direction: column;
                justify-content: flex-end;
            }

            .cap-banner-updated__eyebrow {
                display: inline-block;
                margin-bottom: 1rem;
                color: #ff6a00;
                text-transform: uppercase;
            }

            .cap-banner-updated__divider {
                width: 100%;
                height: 1px;
                background: rgba(21, 34, 56, 0.12);
                margin-bottom: 2.4rem;
            }

            .cap-banner-updated__content {
                align-items: start;
            }

            .cap-banner-updated__headline {
                margin: 0;
                color: #1a2439;
            }

            .cap-banner-updated__subheadline {
                margin: 0;
                color: #1f3049;
            }

            .cap-banner-updated__description {
                margin: 0;
                color: #2f3f58;

            }

            @media (max-width: 1199.98px) {
                .cap-banner-updated {
                    padding: 7.25rem 0 4.25rem;
                }

                .cap-banner-updated__inner {
                    min-height: 340px;
                }
            }

            @media (max-width: 991.98px) {
                .cap-banner-updated {
                    padding: 6.25rem 0 4rem;
                }

                .cap-banner-updated__inner {
                    min-height: auto;
                    padding-top: 70px;
                }

                .cap-banner-updated__divider {
                    margin-bottom: 2rem;
                }

                .cap-banner-updated__content {
                    row-gap: 1.75rem;
                }

                .cap-banner-updated__subheadline,
                .cap-banner-updated__description {
                    max-width: none;
                }
            }

            @media (min-width: 768px) and (max-width: 991.98px) {
                .cap-banner-updated {
                    padding: 6.75rem 0 3.5rem;
                }

                .cap-banner-updated__inner {
                    min-height: 360px;
                }

                .cap-banner-updated__eyebrow {
                    margin-bottom: 1.35rem;
                }

                .cap-banner-updated__divider {
                    margin-bottom: 1.8rem;
                }

                .cap-banner-updated__content {
                    row-gap: 0;
                    column-gap: 0;
                    align-items: start;
                }

                .cap-banner-updated__headline {
                    max-width: 280px;
                    line-height: 1.02;
                }

                .cap-banner-updated__subheadline {
                    font-size: 2.05rem;
                    line-height: 1.08;
                }

                .cap-banner-updated__description {
                    font-size: 1rem;
                    line-height: 1.6;
                }
            }

            @media (max-width: 767.98px) {
                .cap-banner-updated {
                    padding: 5.25rem 0 3.25rem;
                }

                .cap-banner-updated__eyebrow {
                    margin-bottom: 1.4rem;
                    font-size: 0.78rem;
                    letter-spacing: 0.22em;
                }

                .cap-banner-updated__divider {
                    margin-bottom: 1.5rem;
                }

                .cap-banner-updated__content {
                    row-gap: 0rem;
                }

            }
        </style>
    @endpush
@endonce

<section
    {{ $attributes->class(['cap-banner-updated', $sectionClass]) }}
    style="
        --cap-banner-updated-background: {{ $bannerBackground }};
        --cap-banner-updated-position: {{ $backgroundPosition }};
        --cap-banner-updated-size: {{ $backgroundSize }};
        --cap-banner-updated-repeat: {{ $backgroundRepeat }};
    "
>
    <div class="container">
        <div class="cap-banner-updated__inner">
            <span class="cap-banner-updated__eyebrow eyebrow">{{ $eyebrow }}</span>
            <div class="cap-banner-updated__divider"></div>

            <div class="row cap-banner-updated__content gy-4">
                <div class="col-12 col-lg-4">
                    <h1 class="cap-banner-updated__headline heading-2">{!! $headline !!}</h1>
                </div>

                @if ($subheadline)
                    <div class="col-12 col-lg-4">
                        <p class="cap-banner-updated__subheadline heading-plus">{!! $subheadline !!}</p>
                    </div>
                @endif

                @if ($description)
                    <div class="col-12 col-lg-4">
                        <p class="cap-banner-updated__description body-text">{{ $description }}</p>
                    </div>
                @endif
            </div>

            {{ $slot }}
        </div>
    </div>
</section>
