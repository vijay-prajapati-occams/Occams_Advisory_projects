@props([
    'items' => [],
    'sectionId' => 'cardStackTextOnly',
])

@once
    @push('top_css')
        <style>
            .text-card-stack__list {
                position: relative;
            }

            .text-card-stack__item {
                position: sticky;
                top: 108px;
                z-index: var(--stack-z, 1);
            }

            .text-card-stack__item + .text-card-stack__item {
                margin-top: 1.5rem;
            }

            .text-card-stack__card {
                border: 1px solid #E8E8ED;
                border-radius: 1.875rem;
                padding: clamp(2rem, 4vw, 3.125rem) clamp(1.5rem, 4vw, 3.25rem);
                transition: transform 0.25s ease, box-shadow 0.25s ease;
            }

            .text-card-stack__card--orange {
                background: radial-gradient(107.28% 98.64% at 100% 26.02%, #FDC 0%, #FBFBFB 100%);
            }

            .text-card-stack__card--orange:hover {
                box-shadow: -1px 9px 20px 2px rgba(243, 107, 33, 0.16);
                transform: scale(1.02);
            }

            .text-card-stack__card--blue {
                background: radial-gradient(102.18% 96.64% at 100% 69.17%, #CDEFFF 0%, #FBFBFB 100%);
            }

            .text-card-stack__card--blue:hover {
                box-shadow: -1px 9px 20px 2px rgba(45, 146, 204, 0.16);
                transform: scale(1.02);
            }

            .text-card-stack__title {
                color: #000;
                margin-bottom: 18px;
            }

            .text-card-stack__body {
                color: #464C57;
                margin-bottom: 0;
            }

            @media (max-width: 991.98px) {
                .text-card-stack__item {
                    position: static;
                }

                .text-card-stack__card:hover {
                    transform: none;
                }
            }
        </style>
    @endpush
@endonce

@if (!empty($items))
    <section class="text-card-stack" id="{{ $sectionId }}">
        <div class="container">
            <div class="text-card-stack__list">
                @foreach ($items as $item)
                    @php
                        $tone = $item['tone'] ?? ($loop->odd ? 'orange' : 'blue');
                    @endphp

                    <article
                        class="text-card-stack__item"
                        style="--stack-z: {{ $loop->iteration }};"
                    >
                        <div class="text-card-stack__card text-card-stack__card--{{ $tone }}">
                            @if (!empty($item['title']))
                                <h1 class="text-card-stack__title heading-plus">{{ $item['title'] }}</h1>
                            @endif

                            @if (!empty($item['body']))
                                <p class="text-card-stack__body body-small">{{ $item['body'] }}</p>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif
