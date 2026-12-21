@props([
    'title' => null,
    'subtitle' => null,
    'items' => [],
])

<section class="we-support-card-section">
    <div class="container">
        @if ($title)
            <div class="we-support-card-section__header">
                <h1 class="heading-3">{{ $title }}</h1>
                @if ($subtitle)
                    <p class="body-text">{{ $subtitle }}</p>
                @endif
            </div>
        @endif

        <div class="we-support-card-grid">
            @foreach ($items as $item)
                @php
                    $cardUrl = $item['url'] ?? null;
                    $cardTarget = $item['target'] ?? null;
                @endphp

                @if ($cardUrl)
                    <a href="{{ $cardUrl }}" class="we-support-card"
                        @if ($cardTarget) target="{{ $cardTarget }}" rel="noopener" @endif>
                        <span class="we-support-card__icon" aria-hidden="true">
                            @if (!empty($item['iconHtml']))
                                {!! $item['iconHtml'] !!}
                            @elseif (!empty($item['iconImage']))
                                <img src="{{ $item['iconImage'] }}" alt="">
                            @else
                                <i class="{{ $item['iconClass'] ?? 'fa-solid fa-circle' }}"></i>
                            @endif
                        </span>

                        <span class="we-support-card__content">
                            <span class="we-support-card__title heading-plus">{{ $item['title'] ?? '' }}</span>
                            @if (!empty($item['description']))
                                <span class="we-support-card__description body-text">{{ $item['description'] }}</span>
                            @endif
                        </span>
                    </a>
                @else
                    <div class="we-support-card">
                        <span class="we-support-card__icon" aria-hidden="true">
                            @if (!empty($item['iconHtml']))
                                {!! $item['iconHtml'] !!}
                            @elseif (!empty($item['iconImage']))
                                <img src="{{ $item['iconImage'] }}" alt="">
                            @else
                                <i class="{{ $item['iconClass'] ?? 'fa-solid fa-circle' }}"></i>
                            @endif
                        </span>

                        <span class="we-support-card__content">
                            <span class="we-support-card__title headline-h6">{{ $item['title'] ?? '' }}</span>
                            @if (!empty($item['description']))
                                <span class="we-support-card__description body-text">{{ $item['description'] }}</span>
                            @endif
                        </span>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</section>

@once
    @push('top_css')
        <style>

            .we-support-card-section__header {
                margin-bottom: 30px;
            }

            .we-support-card-section__header h1 {
                color: #101936;
                margin-bottom: 0;
            }

            .we-support-card-section__header p {
                color: #464C57;
                margin: 12px 0 0;
            }

            .we-support-card-grid {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 30px 30px;
            }

            .we-support-card {
                display: flex;
                flex-direction: column;
                justify-content: center;
                min-height: 220px;
                padding: 28px;
                border: 1px solid #D8D8D8;
                border-radius: 18px;
                background: #fff;
                color: inherit;
                text-decoration: none;
                box-shadow: none;
                transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
            }

            .we-support-card:hover,
            .we-support-card:focus-visible {
                border-color: transparent;
                box-shadow: -1px 9px 20px 2px rgba(0, 0, 0, 0.16);
                transform: translateY(-4px);
                text-decoration: none;
            }

            .we-support-card__icon {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 68px;
                height: 68px;
                margin-bottom: 30px;
                border-radius: 50%;
                /* background: linear-gradient(180deg, #FF8B46 0%, #FF6A21 100%); */
                color: #fff;
                flex: 0 0 auto;
                transform-style: preserve-3d;
                transition: transform 0.45s ease;
                will-change: transform;
            }

            .we-support-card:hover .we-support-card__icon,
            .we-support-card:focus-visible .we-support-card__icon {
                transform: rotateY(180deg);
            }

            .we-support-card__icon i {
                color: #fff;
                font-size: 28px;
                line-height: 1;
            }

            .we-support-card__icon img {
                /* width: 32px;
                height: 32px; */
                object-fit: contain;
            }

            .we-support-card__content {
                display: block;
            }

            .we-support-card__title {
                display: block;
                color: #1F1F1F;
                margin-bottom: 6px;
            }

            .we-support-card__description {
                display: block;
                color: #606060;
                margin-bottom: 0;
            }

            @media (max-width: 991px) {

                .we-support-card-section__header {
                    margin-bottom: 20px;
                }

                .we-support-card-grid {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                    gap: 28px;
                }
            }

            @media (max-width: 575px) {
                .we-support-card-grid {
                    grid-template-columns: 1fr;
                }

                .we-support-card {
                    min-height: 190px;
                    padding: 24px;
                }
            }
        </style>
    @endpush
@endonce
