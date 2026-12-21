@props([
    'sectionNumber' => '01',
    'sectionTotal' => '09',
    'sectionLabel' => 'Industries',
    'headline' => null,
    'subtitle' => null,
    'introParagraphs' => [],
    'valueHeading' => null,
    'valueText' => null,
    'workMostLabel' => 'Where we work most',
    'workItems' => [],
    'representativeTitle' => null,
    'representativeText' => null,
    'designedForLabel' => 'Designed For',
    'designedForText' => null,
    'caseStudy' => [],
])

@php
    $defaultCaseStudy = [
        'eyebrow' => 'Featured outcome',
        'value' => null,
        'description' => null,
        'ctaText' => null,
        'ctaLink' => '#',
        'image' => null,
        'imageAlt' => $headline ?: 'Industry case study',
    ];

    $caseStudy = array_merge($defaultCaseStudy, $caseStudy);
    $caseStudyLink = trim((string) ($caseStudy['ctaLink'] ?? ''));
    $hasCaseStudyLink = $caseStudyLink !== '' && $caseStudyLink !== '#';
@endphp



@once
    @push('top_css')
        <style>
            .industry-card-section {
                padding: 3rem 0rem 0rem 0rem;
            }

            .industry-card {
                background: #fdfdfd;
                border: 1px solid #f5f5f5;
                border-radius: 2rem;
                padding: clamp(1.5rem, 4vw, 4rem);
                box-shadow: 0 20px 60px rgba(15, 23, 42, 0.04);
            }

            .industry-card__kicker {
                display: flex;
                align-items: center;
                gap: 0.75rem;
                margin-bottom: 3rem;
                color: #1f2937;
                text-transform: uppercase;
            }

            .industry-card__kicker-current {
                color: #ff6a00;
            }

            .industry-card__kicker-separator {
                color: #9ca3af;
            }

            .industry-card__hero {
                display: grid;
                grid-template-columns: minmax(0, 1.8fr) minmax(300px, 0.72fr);
                gap: clamp(2rem, 5vw, 4rem);
                align-items: start;
            }

            .industry-card__hero--full {
                grid-template-columns: minmax(0, 1fr);
            }

            .industry-card__headline {
                margin-bottom: 1.35rem;
                color: #172033;
            }

            .industry-card__subtitle {
                margin: 0 0 1.6rem;
                color: #596579;
            }

            .industry-card__intro {
                display: grid;
                gap: 0.25rem;
            }

            .industry-card__intro p {
                margin: 0;
                color: #171717;
            }

            .industry-card__case-study {
                position: relative;
                overflow: hidden;
                width: 100%;
                min-height: 17.3rem;
                padding: 1.7rem;
                border-radius: 1.25rem;
                color: #fff;
                background-color: #182131;
                display: flex;
                align-items: flex-end;
            }

            .industry-card__case-study-image {
                position: absolute;
                inset: 0;
                width: 100%;
                height: 100%;
                object-fit: cover;
                transform: scale(1);
                transition: transform 0.5s ease;
            }

            .industry-card__case-study:hover .industry-card__case-study-image {
                transform: scale(1.06);
            }

            .industry-card__case-study::after {
                content: '';
                position: absolute;
                inset: 0;
                background: linear-gradient(180deg, rgba(13, 19, 33, 0.28) 0%, rgba(13, 19, 33, 0.72) 100%);
                pointer-events: none;
            }

            .industry-card__case-study-content {
                position: relative;
                z-index: 1;
                max-width: 18.5rem;
            }

            .industry-card__case-study-eyebrow {
                display: inline-block;
                margin-bottom: 1rem;
                color: #f7a266;
                text-transform: uppercase;
            }

            .industry-card__case-study-value {
                margin-bottom: 0.75rem;
                color: #fff;
            }

            .industry-card__case-study-description {
                margin-bottom: 1.25rem;
                color: rgba(255, 255, 255, 0.9);
            }

            .industry-card__section-label {
                margin: 0 0 1rem;
                color: #9a958d;
                text-transform: uppercase;
            }

            .industry-card__value {
                margin-top: clamp(3rem, 5vw, 4.5rem);
            }

            .industry-card__value-title {
                margin: 0 0 1rem;
                color: #171717;
            }

            .industry-card__value-text {
                margin: 0;
                color: #171717;
            }

            .industry-card__work {
                margin-top: 3rem;
            }

            .industry-card__work-grid {
                display: grid;
                grid-template-columns: repeat(6, minmax(0, 1fr));
                gap: 1.5rem;
            }

            .industry-card__work-card {
                min-height: 11.5rem;
                height: 100%;
                padding: 2rem;
                border: 1px solid #eceff3;
                border-radius: 1rem;
                background: #fff;
                box-shadow: 0 10px 30px rgba(15, 23, 42, 0.02);
                transition: transform 0.25s ease, box-shadow 0.25s ease, filter 0.25s ease;
            }

            .industry-card__work-card:hover {
                transform: translateY(-6px);
                box-shadow: 0 18px 38px rgba(24, 29, 77, 0.12);
                filter: saturate(1.02);
            }

            .industry-card__work-card--wide {
                grid-column: span 3;
            }

            .industry-card__work-card--third {
                grid-column: span 2;
            }

            .industry-card__work-icon {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 2.5rem;
                height: 2.5rem;
                margin-bottom: 1.9rem;
                border-radius: 999px;
                background: #fff1e7;
                color: #ff6a00;
            }

            .industry-card__work-icon img {
                display: block;
                width: 1.45rem;
                height: 1.45rem;
                object-fit: contain;
                transition: transform 0.35s ease;
                transform-style: preserve-3d;
            }

            .industry-card__work-card:hover .industry-card__work-icon img {
                transform: rotateY(180deg);
            }

            .industry-card__work-text {
                margin-bottom: 0;
                color: #2d3648;
            }

            .industry-card__representative {
                margin-top: 3rem;
                padding: clamp(1.5rem, 3vw, 2.5rem);
                border: 1px solid #f4ded1;
                border-radius: 1.25rem;
                background: linear-gradient(107deg, #fff 0%, #ffe3d3 100%);
                transition: transform 0.25s ease, box-shadow 0.25s ease;
            }

            .industry-card__representative:hover {
                box-shadow: -1px 9px 20px 2px rgba(243, 107, 33, 0.16);
                transform: scale(1.02);
            }

            .industry-card__representative-title {
                margin: 0 0 1rem;
                color: #171717;
            }

            .industry-card__representative-text {
                margin: 0 0 1.75rem;
                color: #464C57;
            }

            .industry-card__designed {
                padding-top: 1.5rem;
                border-top: 1px solid #f4ded1;
            }

            .industry-card__designed-label {
                margin: 0 0 0.7rem;
                color: #8c93a0;
                text-transform: uppercase;
            }

            .industry-card__designed-text {
                margin: 0;
                color: #1B2332;
            }

            @media (max-width: 1199.98px) {
                .industry-card__hero {
                    grid-template-columns: minmax(0, 1fr);
                }

                .industry-card__case-study {
                    min-height: 20rem;
                }
            }

            @media (max-width: 991.98px) {
                .industry-card__work-grid {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                }

                .industry-card__work-card,
                .industry-card__work-card--wide,
                .industry-card__work-card--third {
                    grid-column: span 1;
                }
            }

            @media (max-width: 767.98px) {
                .industry-card-section {
                    padding: 2rem 0 3.5rem;
                }

                .industry-card {
                    padding: 1.5rem;
                    border-radius: 1.5rem;
                }

                .industry-card__kicker {
                    flex-wrap: wrap;
                    gap: 0.4rem;
                    margin-bottom: 2rem;
                }

                .industry-card__work-grid {
                    grid-template-columns: minmax(0, 1fr);
                }

                .industry-card__work-card {
                    min-height: auto;
                    padding: 1.5rem;
                }

                .industry-card__case-study {
                    min-height: 18rem;
                    padding: 1.5rem;
                }
            }
        </style>
    @endpush
@endonce

<section {{ $attributes->class(['industry-card-section']) }}>
    <div class="container">
        <div class="industry-card">
            <div class="industry-card__kicker eyebrow">
                <span
                    class="industry-card__kicker-current">{{ $sectionNumber }}</span>
                <span class="industry-card__kicker-separator">/
                    {{ $sectionTotal }}</span>
                <span>{{ $sectionLabel }}</span>
            </div>

            <div class="industry-card__hero {{ $hasCaseStudyLink ? '' : 'industry-card__hero--full' }}">
                <div>
                    @if ($headline)
                        <h2 class="industry-card__headline heading-2">
                            {{ $headline }}</h2>
                    @endif

                    @if ($subtitle)
                        <p class="industry-card__subtitle body-large">
                            {{ $subtitle }}</p>
                    @endif

                    @if (!empty($introParagraphs))
                        <div class="industry-card__intro body-small">
                            @foreach ($introParagraphs as $paragraph)
                                <p>{{ $paragraph }}</p>
                            @endforeach
                        </div>
                    @endif
                </div>

                @if ($hasCaseStudyLink)
                    <div>
                        <div class="industry-card__case-study">
                            @if ($caseStudy['image'])
                                <img
                                    class="industry-card__case-study-image"
                                    src="{{ $caseStudy['image'] }}"
                                    alt="{{ $caseStudy['imageAlt'] }}"
                                >
                            @endif

                            <div class="industry-card__case-study-content">
                                @if ($caseStudy['eyebrow'])
                                    <span
                                        class="industry-card__case-study-eyebrow body-text"
                                    >{{ $caseStudy['eyebrow'] }}</span>
                                @endif

                                @if ($caseStudy['value'])
                                    <div
                                        class="industry-card__case-study-value headline-h1">
                                        {{ $caseStudy['value'] }}
                                    </div>
                                @endif

                                @if ($caseStudy['description'])
                                    <p
                                        class="industry-card__case-study-description body-small">
                                        {{ $caseStudy['description'] }}</p>
                                @endif

                                @if ($caseStudy['ctaText'])
                                    <a
                                        href="{{ $caseStudyLink }}"
                                        class="d-inline-flex align-items-center text-white rounded-pill gap-2 small-btn-icon cta-small"
                                    >
                                        {{ $caseStudy['ctaText'] }}
                                        <img
                                            src="{{ asset('assets/images/2026/icons/arrow.svg') }}"
                                            alt="Arrow Right"
                                            class="icon"
                                        />
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            @if ($valueHeading || $valueText)
                <div class="industry-card__value">
                    @if ($valueHeading)
                        <h3 class="industry-card__value-title body-large">
                            {{ $valueHeading }}</h3>
                    @endif

                    @if ($valueText)
                        <p class="industry-card__value-text body-small">
                            {{ $valueText }}</p>
                    @endif
                </div>
            @endif

            @if (!empty($workItems))
                <div class="industry-card__work">
                    <p class="industry-card__section-label caption">
                        {{ $workMostLabel }}</p>

                    <div class="industry-card__work-grid">
                        @foreach ($workItems as $workItem)
                            <article
                                class="industry-card__work-card {{ $workItem['class'] ?? '' }}"
                            >
                                <span
                                    class="industry-card__work-icon"
                                    aria-hidden="true"
                                >
                                    <img
                                        src="{{ asset('assets/images/2026/icons/indutry-page-icon.svg') }}"
                                        alt=""
                                    >
                                </span>
                                <p class="industry-card__work-text body-text">
                                    {{ $workItem['text'] ?? '' }}</p>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($representativeTitle || $representativeText || $designedForText)
                <div class="industry-card__representative">
                    @if ($representativeTitle)
                        <h3
                            class="industry-card__representative-title body-large">
                            {{ $representativeTitle }}</h3>
                    @endif

                    @if ($representativeText)
                        <p
                            class="industry-card__representative-text body-small">
                            {{ $representativeText }}</p>
                    @endif

                    @if ($designedForText)
                        <div class="industry-card__designed">
                            <p class="industry-card__designed-label page-nav">
                                {{ $designedForLabel }}</p>
                            <p class="industry-card__designed-text body-small">
                                {{ $designedForText }}</p>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>
</section>
