@props([
    'sectionId' => 'whatIntegrationProduces',
    'heading' => 'What integration produces',
    'items' => [
        [
            'icon' => '/assets/images/2026/icons/coodination.svg',
            'text' => 'Coordination without the management burden. The client gets specialist-grade work in every practice without the job of managing eight specialist firms. The coordination is our responsibility, not the client\'s.',
        ],
        [
            'icon' => '/assets/images/2026/icons/decission.svg',
            'text' => 'Decisions made with complete information. Because one firm sees strategy, capital, tax, and operations at once, the advice accounts for second-order effects a single-discipline advisor would miss.',
        ],
        [
            'icon' => '/assets/images/2026/icons/compounding.svg',
            'text' => 'Compounding institutional memory. The firm remembers. The preparation done at the Build stage is in the file when the transaction runs at the Scale stage; nothing is rebuilt from scratch, nothing is re-explained.',
        ],
        [
            'icon' => '/assets/images/2026/icons/a-single-standard.svg',
            'text' => 'A single standard of work. The operator\'s discipline, the specialist depth, and the patience that define the firm apply identically across every practice.',
        ],
    ],
])

@once
    @push('top_css')
        <style>
            .integration-produces {
                background: #ffffff;
            }

            .integration-produces__heading {
                margin: 0 0 2rem;
                color: #050505;
                font-weight: 700;
                line-height: 1.12;
                letter-spacing: 0;
            }

            .integration-produces__grid {
                display: grid;
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: 2rem;
            }

            .integration-produces__card {
                display: flex;
                flex-direction: column;
                align-items: flex-start;
                /* padding: 1rem 1.5rem 1rem; */
                padding: 2rem 2.5rem;
                border: 1px solid rgba(17, 24, 39, 0.04);
                border-radius: 28px;
                background: var(--integration-card-bg, #ffe8dc);
                transition: box-shadow 0.28s ease, transform 0.28s ease;
            }

            .integration-produces__card:hover,
            .integration-produces__card:focus-within {
                box-shadow: var(--integration-card-shadow);
                transform: translateY(-2px) scale(1.02);
            }

            .integration-produces__icon-wrap {
                display: grid;
                place-items: center;
                margin-bottom: 1rem;
                border-radius: 999px;

            }

            .integration-produces__icon {
                display: block;
                width: 3.5rem;
                height: 3.5rem;
                object-fit: contain;
                transition: transform 0.42s ease;
                transform-style: preserve-3d;
            }

            .integration-produces__card:hover .integration-produces__icon,
            .integration-produces__card:focus-within .integration-produces__icon {
                transform: rotateY(180deg);
            }

            .integration-produces__text {
                margin: 0;
                color: #000;
            }

            @media (max-width: 1399.98px) {
                .integration-produces__grid {
                    gap: 1.5rem;
                }

                .integration-produces__card {
                    padding: 1rem 1.5rem 1rem;
                }
            }

            @media (max-width: 1199.98px) {
                .integration-produces__grid {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                }

            }

            @media (max-width: 991.98px) {

                .integration-produces__heading {
                    margin-bottom: 2rem;
                }

                .integration-produces__card {
                    border-radius: 24px;
                }
            }

            @media (max-width: 767.98px) {
                .integration-produces__grid {
                    grid-template-columns: 1fr;
                }

                .integration-produces__card {
                    min-height: auto;
                }
            }

            @media (max-width: 575.98px) {

                .integration-produces__heading {
                    margin-bottom: 1rem;
                }

                .integration-produces__grid {
                    gap: 1rem;
                }

                .integration-produces__card {
                    padding: 1.75rem 1.45rem 1.95rem;
                    border-radius: 18px;
                }

                .integration-produces__icon-wrap {
                    width: 4.35rem;
                    height: 4.35rem;
                    margin-bottom: 1.25rem;
                }

                .integration-produces__icon {
                    width: 2.85rem;
                    height: 2.85rem;
                }
            }
        </style>
    @endpush
@endonce

<section class="integration-produces" id="{{ $sectionId }}">
    <div class="container">
        <h2 class="integration-produces__heading heading-plus">{{ $heading }}</h2>

        <div class="integration-produces__grid">
            @foreach ($items as $index => $item)
                @php
                    $cardBg = $index % 2 === 0 ? '#FFE8DC' : '#DDF7FF';
                    $cardShadow = $index % 2 === 0 ? '-1px 9px 20px 2px rgba(243, 107, 33, 0.16)' : '-1px 9px 20px 2px rgba(45, 146, 204, 0.16)';
                @endphp

                <article class="integration-produces__card"
                    style="--integration-card-bg: {{ $item['background'] ?? $cardBg }}; --integration-card-shadow: {{ $item['shadow'] ?? $cardShadow }};">
                    <span class="integration-produces__icon-wrap" aria-hidden="true">
                        <img class="integration-produces__icon" src="{{ asset($item['icon']) }}" alt=""
                            loading="lazy">
                    </span>

                    <p class="integration-produces__text body-text">{{ $item['text'] ?? '' }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>
