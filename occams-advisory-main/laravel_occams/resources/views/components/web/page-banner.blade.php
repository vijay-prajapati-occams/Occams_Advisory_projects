@props([
    'desktopImage',
    'mobileImage' => null,
    'eyebrow' => null,
    'headline' => null,
    'subheadline' => null,
    'description' => null,
    'headlineClass' => 'larger-title',
    'subheadlineClass' => 'heading-4',
    'descriptionClass' => 'body-text-2',
    'sectionClass' => '',
    'contentClass' => '',
])

@php
    $resolveImage = static function (?string $path): ?string {
        if (blank($path)) {
            return null;
        }

        if (\Illuminate\Support\Str::startsWith($path, ['http://', 'https://', '//', 'data:'])) {
            return $path;
        }

        return asset(ltrim($path, './'));
    };

    $desktopImageUrl = $resolveImage($desktopImage);
    $mobileImageUrl = $resolveImage($mobileImage ?: $desktopImage);
@endphp

@once
    @push('top_css')
        <style>
            .oa-page-banner {
                background-image: var(--oa-page-banner-image);
                background-position: center;
                background-repeat: no-repeat;
                background-size: cover;
            }

            .oa-page-banner__content {
                padding: 17.37rem 0 12.5rem;
                color: #fff;
            }

            .oa-page-banner__eyebrow {
                display: inline-block;
                margin-bottom: 1rem;
                color: inherit;
                font-size: 0.875rem;
                font-weight: 700;
                letter-spacing: 0.24rem;
                text-transform: uppercase;
            }

            .oa-page-banner__headline,
            .oa-page-banner__subheadline,
            .oa-page-banner__description {
                color: inherit;
            }

            .oa-page-banner__headline {
                margin-bottom: 0.75rem;
                letter-spacing: 0.875rem;
            }

            .oa-page-banner__subheadline:last-child,
            .oa-page-banner__description:last-child {
                margin-bottom: 0;
            }

            .oa-page-banner__description {
                max-width: 58rem;
                margin-top: 1.5rem;
            }

            @media (max-width: 991.98px) {
                .oa-page-banner__content {
                    padding: 12rem 0 7rem;
                }

                .oa-page-banner__headline {
                    letter-spacing: 0.35rem;
                }

                .oa-page-banner__description {
                    max-width: 100%;
                }
            }
        </style>
    @endpush
@endonce

<section class="oa-page-banner mobile_display_none {{ $sectionClass }}"
    style="--oa-page-banner-image: url('{{ $desktopImageUrl }}');">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="oa-page-banner__content {{ $contentClass }}">
                    @if ($eyebrow)
                        <span class="oa-page-banner__eyebrow">{{ $eyebrow }}</span>
                    @endif

                    @if ($headline)
                        <h1 class="oa-page-banner__headline {{ $headlineClass }}">{{ $headline }}</h1>
                    @endif

                    @if ($subheadline)
                        <p class="oa-page-banner__subheadline {{ $subheadlineClass }}">{{ $subheadline }}</p>
                    @endif

                    @if ($description)
                        <p class="oa-page-banner__description {{ $descriptionClass }}">{{ $description }}</p>
                    @endif

                    {{ $slot }}
                </div>
            </div>
        </div>
    </div>
</section>

<section class="oa-page-banner mobile_display_block {{ $sectionClass }}"
    style="--oa-page-banner-image: url('{{ $mobileImageUrl }}');">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="oa-page-banner__content {{ $contentClass }}">
                    @if ($eyebrow)
                        <span class="oa-page-banner__eyebrow">{{ $eyebrow }}</span>
                    @endif

                    @if ($headline)
                        <h1 class="oa-page-banner__headline {{ $headlineClass }}">{{ $headline }}</h1>
                    @endif

                    @if ($subheadline)
                        <p class="oa-page-banner__subheadline {{ $subheadlineClass }}">{{ $subheadline }}</p>
                    @endif

                    @if ($description)
                        <p class="oa-page-banner__description {{ $descriptionClass }}">{{ $description }}</p>
                    @endif

                    {{ $slot }}
                </div>
            </div>
        </div>
    </div>
</section>
