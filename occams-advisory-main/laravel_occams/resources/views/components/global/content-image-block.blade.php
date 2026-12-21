@props([
    'eyebrowText' => '',
    'sectionTitle' => '',
    'supportingTitle' => '',
    'sectionDescs' => [],
    'imgPath' => '',
    'imgUrl' => '',
    'imgAlt' => '',
    'imagePosition' => 'right',
    'contentBackgroundColor' => '#FFE8DC',
    'contentTextColor' => '#34405A',
    'dividerColor' => '#F3A889',
    'readMoreUrl' => '',
    'viewAllUrl' => '',
])

@php
    $imageOnRight = $imagePosition === 'right';
    $contentRadius = $imageOnRight
        ? '1.25rem 0 0 1.25rem'
        : '0 1.25rem 1.25rem 0';
    $imageRadius = $imageOnRight
        ? '0 1.25rem 1.25rem 0'
        : '1.25rem 0 0 1.25rem';
    $hasReadMoreCta = filled($readMoreUrl);
    $hasViewAllCta = filled($viewAllUrl);
    $hasCtas = $hasReadMoreCta || $hasViewAllCta;
@endphp

@once
    @push('top_css')
        <style>
            .content-image-block__row {
                min-height: 420px;
            }

            .content-image-block__content-col,
            .content-image-block__image-col {
                display: flex;
            }

            .content-image-block__content {
                width: 100%;
                min-height: 100%;
                background: var(--content-image-block-bg);
                color: var(--content-image-block-text-color);
                border-radius: var(--content-image-block-content-radius);
                padding: clamp(2rem, 4vw, 2.5rem);
                display: flex;
                flex-direction: column;
                justify-content: center;
            }

            .content-image-block__eyebrow {
                color: #F36B32;
                letter-spacing: 0.14rem;
                margin-bottom: 0.75rem;
            }

            .content-image-block__title {
                color: #071235;
                margin-bottom: 0;
            }

            .content-image-block__divider {
                width: 100%;
                height: 1px;
                background: var(--content-image-block-divider-color);
                margin: 1rem 0;
            }

            .content-image-block__descriptions p {
                color: inherit;
                margin-bottom: 0;
            }

            .content-image-block__descriptions p+p {
                margin-top: 1rem;
            }

            .content-image-block__image {
                display: flex;
                justify-content: center;
                align-items: stretch;
                width: 100%;
                min-height: 100%;
                overflow: hidden;
                border-radius: var(--content-image-block-image-radius);
            }

            .content-image-block__image img {
                display: block;
                width: 100%;
                height: 100%;
                min-height: 420px;
                object-fit: cover;
                transition: transform 0.5s ease;
            }

            @media (hover: hover) and (pointer: fine) {
                .content-image-block__image:hover img {
                    transform: scale(1.06);
                }
            }

            .content-card-cta-box {
                display: flex;
                gap: 16px;
                margin-top: 30px;

            }

            @media (max-width: 991.98px) {
                .content-image-block__row {
                    min-height: 0;
                }

                .content-image-block__content {
                    border-radius: 1.25rem 1.25rem 0 0;
                    padding: 2rem;
                }

                .content-image-block .content-image-block__image {
                    border-radius: 0 0 1.25rem 1.25rem;
                }

                .content-image-block .content-image-block__image img {
                    min-height: 300px;
                }
            }

            @media (min-width: 768px) and (max-width: 991.98px) {
                .content-image-block .content-image-block__image img {
                    transform: scale(1.02);
                }
            }
        </style>
    @endpush
@endonce


<section
    {{ $attributes->class(['content-image-block']) }}
    style="--content-image-block-bg: {{ $contentBackgroundColor }}; --content-image-block-text-color: {{ $contentTextColor }}; --content-image-block-divider-color: {{ $dividerColor }}; --content-image-block-content-radius: {{ $contentRadius }}; --content-image-block-image-radius: {{ $imageRadius }};"
>
    <div class="container">
        <div class="row g-0 content-image-block__row">
            <div
                class="col-lg-6 col-md-12 col-12 content-image-block__content-col {{ $imagePosition == 'right' ? 'order-lg-1' : 'order-lg-2' }}">
                <div class="content-image-block__content">
                    @if ($eyebrowText)
                        <h6 class="eyebrow content-image-block__eyebrow">
                            {{ $eyebrowText }}</h6>
                    @endif

                    <h2 class="heading-3 content-image-block__title">
                        {{ $sectionTitle }}</h2>
                    <h6 class=body-large> {{ $supportingTitle }}</h6>
                    <div class="content-image-block__divider"></div>

                    <div class="content-image-block__descriptions">
                        @foreach ($sectionDescs as $sectionDesc)
                            <p class="body-text">{{ $sectionDesc }}</p>
                        @endforeach
                    </div>

                    @if ($hasCtas)
                        <div class="content-card-cta-box">
                            @if ($hasReadMoreCta)
                                <div>
                                    <a
                                        href="{{ $readMoreUrl }}"
                                        target='_blank'
                                        class="d-inline-flex align-items-center text-white rounded-pill regular-btn btn-professional cta-medium"
                                    >
                                        Read More
                                    </a>
                                </div>
                            @endif

                            @if ($hasViewAllCta)
                                <div>
                                    <a
                                        href="{{ $viewAllUrl }}"
                                        target='_blank'
                                        class="d-inline-flex align-items-center rounded-pill regular-btn btn-professional secondary-btn cta-medium"
                                    >
                                        View All
                                    </a>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            <div
                class="col-lg-6 col-md-12 col-12 content-image-block__image-col {{ $imagePosition == 'right' ? 'order-lg-2' : 'order-lg-1' }}">
                <div class="content-image-block__image">
                    <img
                        class="img-fluid"
                        src="{{ $imgPath ?: $imgUrl }}"
                        alt="{{ $sectionTitle }}"
                    >
                </div>
            </div>
        </div>
    </div>
</section>
