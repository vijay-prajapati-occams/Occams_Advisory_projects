@props([
    'heading' => 'DESIGNED FOR RELEVANCE',
    'intro' => null,
    'items' => [],
])

@once
    @push('top_css')
        <style>
            .cap-relevance-section {
                padding: 5rem 0;
                background: #ffffff;
            }

            .cap-relevance-section__header {
                margin-bottom: 2.75rem;
            }

            .cap-relevance-section__heading {
                margin: 0;
                color: #0b1928;
                text-transform: uppercase;
            }

            .cap-relevance-section__intro {
                margin: 0;
                color: #566173;
                max-width: 48rem;
            }

            .cap-relevance-section__grid {
                row-gap: 1.5rem;
            }

            .cap-relevance-card {
                height: 100%;
                padding: 2.25rem 2rem;
                background: #ffffff;
                border: 1px solid #e5e7eb;
                border-radius: 1.75rem;
            }

            .cap-relevance-card__badge {
                width: 4.25rem;
                height: 4.25rem;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                margin-bottom: 1.5rem;
                border-radius: 999px;
                background: #1f293b;
                color: #ffffff;
                font-family: inter;
                font-size: 1.875rem;
                font-weight: 700;
                line-height: 1;
                letter-spacing: -0.02em;
            }

            .cap-relevance-card__title {
                margin: 0;
                color: #20293c;
            }

            .cap-relevance-card__meta {
                margin: 1rem 0 0;
                color: #c58f2f;
            }

            .cap-relevance-card__description {
                margin: 1.25rem 0 0;
                color: #566173;
            }

            @media (max-width: 991.98px) {
                .cap-relevance-section {
                    padding: 4rem 0;
                }

                .cap-relevance-section__header {
                    margin-bottom: 2rem;
                }

                .cap-relevance-section__intro {
                    margin-top: 1.25rem;
                }
            }

            @media (max-width: 767.98px) {
                .cap-relevance-section {
                    padding: 3rem 0;
                }

                .cap-relevance-card {
                    padding: 1.75rem 1.5rem;
                    border-radius: 1.5rem;
                }

                .cap-relevance-card__badge {
                    width: 3.5rem;
                    height: 3.5rem;
                    font-size: 1.5rem;
                }
            }
        </style>
    @endpush
@endonce

<section class="cap-relevance-section">
    <div class="container">
        <div class="row align-items-center cap-relevance-section__header">
            <div class="col-lg-6">
                <h2 class="cap-relevance-section__heading heading-3">{{ $heading }}</h2>
            </div>

            @if ($intro)
                <div class="col-lg-6">
                    <p class="cap-relevance-section__intro body-text-1">{{ $intro }}</p>
                </div>
            @endif
        </div>

        @if (! empty($items))
            <div class="row cap-relevance-section__grid">
                @foreach ($items as $item)
                    <div class="col-xl-3 col-md-6">
                        <article class="cap-relevance-card">
                            <span class="cap-relevance-card__badge">{{ $item['badge'] ?? '' }}</span>
                            <h3 class="cap-relevance-card__title headline-h5">{{ $item['title'] ?? '' }}</h3>

                            @if (! empty($item['meta']))
                                <p class="cap-relevance-card__meta body-small">{{ $item['meta'] }}</p>
                            @endif

                            @if (! empty($item['description']))
                                <p class="cap-relevance-card__description body-small">{{ $item['description'] }}</p>
                            @endif
                        </article>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
