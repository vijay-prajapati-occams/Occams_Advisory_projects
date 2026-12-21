@props([
    'sectionId' => 'whyOneFirm',
    'heading' => 'Why One Firm',
    'subheading' => 'The case for the integrated model.',
    'paragraphs' => [
        'Consider what a typical growing business is asked to manage: a bookkeeper, a tax preparer, a fractional CFO, an M&A advisor, a marketing agency, a payments consultant, an AI vendor, an insurance broker, and a wealth manager, each engaged separately, each with its own incentives, none with a complete view of the business, and the founder left to integrate all of it. The cost of that fragmentation is beyond fees. It is the strategy that falls between the seams, the tax election missed because the CFO and the preparer never spoke, the exit multiple lost because nobody was preparing for it, the marketing spend that finance never measured. Fragmentation is the most expensive thing in a middle-market business, and nobody puts it on the P&L.',
        'The integrated model solves this structurally. One firm, one relationship lead, one view of the business across strategy, operations, capital, tax, payments, marketing, and intelligence. The advisor who counsels the strategic decision has the same real-time view of the financial reality that the client does. The team preparing the business for sale is the same team that built its operating discipline years earlier. Nothing falls between the seams, because there are no seams.',
    ],
    'image' => '/assets/images/2026/how-we-wrok/why-one-firm.webp',
    'imagePath' => null,
    'imageUrl' => null,
    'imageAlt' => 'Why one firm',
])

@php
    $imageSource = $imageUrl ?? $image ?? $imagePath ?? null;
    $imageSrc = null;

    if (!empty($imageSource)) {
        $isAbsoluteImage = str_starts_with($imageSource, 'http://') ||
            str_starts_with($imageSource, 'https://') ||
            str_starts_with($imageSource, '//') ||
            str_starts_with($imageSource, 'data:');
        $imageSrc = $isAbsoluteImage ? $imageSource : asset(ltrim($imageSource, '/'));
    }
@endphp

@once
    @push('top_css')
        <style>
            .why-one-firm {
                background: #ffffff;
            }

            .why-one-firm__grid {
                display: grid;
                grid-template-columns: minmax(0, 0.95fr) minmax(320px, 0.9fr);
                gap: clamp(3rem, 6vw, 6.5rem);
                align-items: center;
            }

            .why-one-firm__copy {
                max-width: 45rem;
            }

            .why-one-firm__heading {
                margin: 0;
                color: #101828;
            }

            .why-one-firm__subheading {
                margin: .4rem 0 0;
                color: #4F576B;;
            }

            .why-one-firm__body {
                display: grid;
                gap: 1rem;
                margin-top: 1rem;
            }

            .why-one-firm__body p {
                margin: 0;
                color: #344054;
                line-height: 1.62;
            }

            .why-one-firm__media {
                position: relative;
                overflow: hidden;
                width: 100%;
                min-height: 34rem;
                border: 1px solid rgba(17, 24, 39, 0.05);
                border-radius: 28px;
                background:
                    linear-gradient(135deg, rgba(255, 255, 255, 0.34) 0%, rgba(255, 255, 255, 0) 38%),
                    linear-gradient(180deg, #e7e8eb 0%, #d4d6db 100%);
            }

            .why-one-firm__media::after {
                content: "";
                position: absolute;
                inset: 0;
                border-radius: inherit;
                background: linear-gradient(180deg, rgba(255, 255, 255, 0.08) 0%, rgba(15, 23, 42, 0.06) 100%);
                pointer-events: none;
            }

            .why-one-firm__image {
                display: block;
                width: 100%;
                height: 100%;
                min-height: inherit;
                object-fit: cover;
            }

            @media (max-width: 1199.98px) {
                .why-one-firm__grid {
                    grid-template-columns: minmax(0, 1fr) minmax(300px, 0.8fr);
                    gap: 3rem;
                }

                .why-one-firm__media {
                    min-height: 30rem;
                }
            }

            @media (max-width: 991.98px) {

                .why-one-firm__grid {
                    grid-template-columns: 1fr;
                    gap: 2.5rem;
                }

                .why-one-firm__copy {
                    max-width: none;
                }

                .why-one-firm__media {
                    min-height: 24rem;
                    border-radius: 24px;
                }
            }

            @media (max-width: 575.98px) {

                .why-one-firm__subheading {
                    margin-top: 0.95rem;
                }

                .why-one-firm__body {
                    gap: 1.35rem;
                    margin-top: 1.6rem;
                }

                .why-one-firm__media {
                    min-height: 16.5rem;
                    border-radius: 18px;
                }
            }
        </style>
    @endpush
@endonce

<section class="why-one-firm" id="{{ $sectionId }}">
    <div class="container">
        <div class="why-one-firm__grid">
            <div class="why-one-firm__copy">
                <h2 class="why-one-firm__heading heading-3">{{ $heading }}</h2>
                <p class="why-one-firm__subheading body-text">{{ $subheading }}</p>

                <div class="why-one-firm__body">
                    @foreach ($paragraphs as $paragraph)
                        <p class="body-text">{{ $paragraph }}</p>
                    @endforeach
                </div>
            </div>

            <div class="why-one-firm__media" aria-hidden="{{ empty($imageSrc) ? 'true' : 'false' }}">
                @if (!empty($imageSrc))
                    <img class="why-one-firm__image" src="{{ $imageSrc }}" alt="{{ $imageAlt }}" loading="lazy">
                @endif
            </div>
        </div>
    </div>
</section>
