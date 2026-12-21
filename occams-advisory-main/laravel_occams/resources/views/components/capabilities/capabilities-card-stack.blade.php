@props([
    'items' => [],
    'sectionId' => 'capabilitiesCardStack',
])

@once
    @push('top_css')
        <style>

            .cap-card-stack__list {
                position: relative;
                /* padding: 0 1.75rem 1.25rem; */
            }

            .cap-card-stack__item {
                position: relative;
                z-index: var(--stack-z, 1);
                transition: transform 0.78s cubic-bezier(0.2, 0.8, 0.2, 1),
                    opacity 0.55s ease,
                    filter 0.55s ease;
                transition-delay: 40ms;
                will-change: transform, opacity;
            }

            .cap-card-stack__card {
                background: linear-gradient(180deg, #ffffff 0%, #fcfcfd 100%);
                padding: 44px 30px;
                border: 1px solid rgba(17, 24, 39, 0.06);
                border-radius: 0.75rem;
                transform-origin: top center;
                transition: transform 0.78s cubic-bezier(0.2, 0.8, 0.2, 1),
                    opacity 0.55s ease,
                    box-shadow 0.78s cubic-bezier(0.2, 0.8, 0.2, 1),
                    border-color 0.55s ease,
                    background-color 0.55s ease;
                transition-delay: 55ms;
                box-shadow: 0 14px 34px rgba(15, 23, 42, 0.05);
                will-change: transform, opacity, box-shadow;
            }

            .cap-card-stack__row {
                display: grid;
                grid-template-columns: minmax(0, 0.95fr) minmax(0, 1.02fr) minmax(280px, 0.88fr);
                gap: 3.2rem;
                align-items: start;
            }

            .cap-card-stack__left {
                max-width: 25rem;
                display: grid;
                grid-template-columns: 2.4rem minmax(0, 1fr);
                column-gap: 1.15rem;
                align-content: start;
            }

            .cap-card-stack__title-wrap {
                display: contents;
            }

            .cap-card-stack__index {
                display: block;
                color: #101828;
                grid-column: 1;
                grid-row: 1;
            }

            .cap-card-stack__title {
                display: block;
                margin: 0;
                color: #111827;
                grid-column: 2;
                grid-row: 1;
                line-height: 1.12;
            }

            .cap-card-stack__lead {
                margin: 1.15rem 0 0;
                color: #344054;
                grid-column: 2;
                grid-row: 2;
                max-width: 22rem;
                line-height: 1.56;
            }

            .cap-card-stack__body {
                color: #475467;
                max-width: 39rem;
                padding-right: 0.5rem;
            }

            .cap-card-stack__body p {
                margin: 0;
                line-height: 1.62;
            }

            .cap-card-stack__bullets {
                list-style: none;
                padding: 0;
                margin: 0 0 0.85rem;
            }

            .cap-card-stack__bullets li {
                position: relative;
                padding-left: 1.1em;
                line-height: 1.62;
            }

            .cap-card-stack__bullets li::before {
                content: "•";
                position: absolute;
                left: 0;
                color: #737A87;
            }

             .cap-card-stack__index,
             .cap-card-stack__title,
             .cap-card-stack__lead,
             .cap-card-stack__eyebrow,
             .cap-card-stack__body p {
                transition: opacity 0.55s ease, transform 0.78s cubic-bezier(0.2, 0.8, 0.2, 1), color 0.45s ease;
                transition-delay: 70ms;
             }

            .cap-card-stack__eyebrow {
                display: block;
                margin: 1.45rem 0 0.7rem;
                color: #737A87;
                text-transform: uppercase;
            }

            .cap-card-stack__image {
                width: 100%;
                aspect-ratio: 1.76 / 1;
                object-fit: cover;
                border-radius: 18px;
                display: block;
                transform: scale(1.06);
                filter: saturate(0.88) contrast(0.95) brightness(0.97);
                transition: transform 0.95s cubic-bezier(0.2, 0.8, 0.2, 1),
                    filter 0.65s ease,
                    box-shadow 0.78s ease;
                transition-delay: 80ms;
                will-change: transform, filter;
            }

            .cap-card-stack__image-wrap {
                position: relative;
                overflow: hidden;
                border-radius: 22px;
                background: linear-gradient(180deg, rgba(248, 250, 252, 0.96) 0%, rgba(241, 245, 249, 0.92) 100%);
                border: 1px solid rgba(17, 24, 39, 0.05);
            }

            .cap-card-stack__image-wrap::after {
                content: "";
                position: absolute;
                inset: 0;
                border-radius: inherit;
                background: linear-gradient(180deg, rgba(255, 255, 255, 0.02) 0%, rgba(15, 23, 42, 0.08) 100%);
                opacity: 1;
                transition: opacity 0.65s ease, background 0.65s ease;
                transition-delay: 65ms;
                pointer-events: none;
            }

            .cap-card-stack__item + .cap-card-stack__item {
                margin-top: 1.5rem;
            }

            .cap-card-stack__item {
                position: sticky;
                top: 108px;
            }

            .cap-card-stack__item.is-current {
                z-index: 30;
            }

            .cap-card-stack__item.is-current .cap-card-stack__card {
                transform: translateY(0) scale(1);
                opacity: 1;
                background: linear-gradient(180deg, #ffffff 0%, #fdfdfd 100%);
                border-color: rgba(17, 24, 39, 0.08);
                box-shadow: 0 22px 54px rgba(15, 23, 42, 0.075);
            }

            .cap-card-stack__item.is-current .cap-card-stack__image {
                transform: scale(1);
                filter: saturate(1) contrast(1.01) brightness(1);
                box-shadow: 0 24px 54px rgba(15, 23, 42, 0.16);
            }

            .cap-card-stack__item.is-current .cap-card-stack__image-wrap::after {
                opacity: 0.28;
                background: linear-gradient(180deg, rgba(255, 255, 255, 0) 0%, rgba(15, 23, 42, 0.03) 100%);
            }

            .cap-card-stack__item.is-current .cap-card-stack__index,
            .cap-card-stack__item.is-current .cap-card-stack__title,
            .cap-card-stack__item.is-current .cap-card-stack__lead,
            .cap-card-stack__item.is-current .cap-card-stack__eyebrow,
            .cap-card-stack__item.is-current .cap-card-stack__body p {
                opacity: 1;
                transform: translateY(0);
            }

            .cap-card-stack__item.is-current .cap-card-stack__lead {
                transition-delay: 0.12s;
            }

            .cap-card-stack__item.is-current .cap-card-stack__body p {
                transition-delay: 0.2s;
            }

            .cap-card-stack__item.is-current .cap-card-stack__eyebrow {
                transition-delay: 0.26s;
            }

            .cap-card-stack__item.is-past {
                z-index: 12;
            }

            .cap-card-stack__item.is-future {
                z-index: calc(30 + var(--stack-z, 1));
            }

            .cap-card-stack__item.is-past .cap-card-stack__card {
                transform: translateY(-4px) scale(1);
                opacity: 0.995;
                box-shadow: 0 10px 24px rgba(15, 23, 42, 0.035);
            }

            .cap-card-stack__item.is-past .cap-card-stack__image {
                transform: scale(1.015);
                filter: saturate(0.92) contrast(0.98) brightness(0.985);
            }

            .cap-card-stack__item.is-past .cap-card-stack__image-wrap::after {
                opacity: 0.46;
            }

            .cap-card-stack__item.is-past .cap-card-stack__index,
            .cap-card-stack__item.is-past .cap-card-stack__title,
            .cap-card-stack__item.is-past .cap-card-stack__lead,
            .cap-card-stack__item.is-past .cap-card-stack__eyebrow,
            .cap-card-stack__item.is-past .cap-card-stack__body p {
                opacity: 0.96;
                transform: translateY(-1px);
            }

            .cap-card-stack__item.is-future .cap-card-stack__card {
                transform: translateY(10px) scale(1);
                opacity: 0.4;
                box-shadow: 0 8px 18px rgba(15, 23, 42, 0.025);
            }

            .cap-card-stack__item.is-future .cap-card-stack__image {
                transform: scale(1.025);
                filter: saturate(0.9) contrast(0.97) brightness(0.98);
            }

            .cap-card-stack__item.is-future .cap-card-stack__image-wrap::after {
                opacity: 0.55;
            }

            .cap-card-stack__item.is-future .cap-card-stack__index,
            .cap-card-stack__item.is-future .cap-card-stack__title,
            .cap-card-stack__item.is-future .cap-card-stack__lead,
            .cap-card-stack__item.is-future .cap-card-stack__eyebrow,
            .cap-card-stack__item.is-future .cap-card-stack__body p {
                opacity: 0.93;
                transform: translateY(5px);
            }

            .cap-card-stack__item.is-current + .cap-card-stack__item.is-future .cap-card-stack__card {
                opacity: 0.995;
                transform: translateY(8px) scale(1);
            }

            @media (prefers-reduced-motion: reduce) {
                .cap-card-stack__item,
                .cap-card-stack__card,
                .cap-card-stack__index,
                .cap-card-stack__title,
                .cap-card-stack__lead,
                .cap-card-stack__eyebrow,
                .cap-card-stack__body p,
                .cap-card-stack__image {
                    transition: none !important;
                    transform: none !important;
                    filter: none !important;
                }

                .cap-card-stack__item.is-past .cap-card-stack__index,
                .cap-card-stack__item.is-past .cap-card-stack__title,
                .cap-card-stack__item.is-past .cap-card-stack__lead,
                .cap-card-stack__item.is-past .cap-card-stack__eyebrow,
                .cap-card-stack__item.is-past .cap-card-stack__body p,
                .cap-card-stack__item.is-future .cap-card-stack__index,
                .cap-card-stack__item.is-future .cap-card-stack__title,
                .cap-card-stack__item.is-future .cap-card-stack__lead,
                .cap-card-stack__item.is-future .cap-card-stack__eyebrow,
                .cap-card-stack__item.is-future .cap-card-stack__body p {
                    opacity: 1;
                }
            }

            @media (max-width: 1399.98px) {
                .cap-card-stack__row {
                    grid-template-columns: minmax(0, 1fr) minmax(0, 1fr) minmax(260px, 0.84fr);
                    gap: 2.35rem;
                }
            }

            @media (max-width: 991.98px) {


                .cap-card-stack__list {
                    padding: 8vh 1.1rem 12vh;
                }

                .cap-card-stack__card {
                    padding: 1.95rem 2rem 2.15rem;
                }

                .cap-card-stack__item {
                    top: 76px;
                }

                .cap-card-stack__left {
                    max-width: none;
                }

                .cap-card-stack__item + .cap-card-stack__item {
                    margin-top: 1.5rem;
                }
            }

            @media (min-width: 768px) and (max-width: 991.98px) {
                .cap-card-stack__card {
                    padding: 1.85rem 2rem 2.1rem;
                }

                .cap-card-stack__row {
                    grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
                    gap: 2rem 2.1rem;
                    align-items: start;
                }

                .cap-card-stack__image-wrap {
                    grid-column: 1 / -1;
                    grid-row: 1;
                    order: -1;
                }

                .cap-card-stack__left {
                    grid-column: 1;
                    grid-row: 2;
                    max-width: none;
                }

                .cap-card-stack__body {
                    grid-column: 2;
                    grid-row: 2;
                    padding-top: 0.25rem;
                }

                .cap-card-stack__image {
                    aspect-ratio: 2.28 / 1;
                    border-radius: 22px;
                }
            }

            @media (max-width: 767.98px) {
                .cap-card-stack__list {
                    padding: 4vh 0.7rem 9vh;
                }

                .cap-card-stack__item {
                    top: 100px;
                }

                .cap-card-stack__row {
                    grid-template-columns: 1fr;
                    gap: 1.5rem;
                }

                .cap-card-stack__image-wrap {
                    order: -1;
                }

                .cap-card-stack__card {
                    padding: 1.45rem 1.2rem 1.6rem;
                    border-radius: 0.75rem;
                }

                .cap-card-stack__title {
                    display: block;
                }

                .cap-card-stack__title-wrap {
                    display: contents;
                }

                .cap-card-stack__left {
                    grid-template-columns: 2rem minmax(0, 1fr);
                    column-gap: 0.9rem;
                }

                .cap-card-stack__lead {
                    margin-top: 0.8rem;
                }



                .cap-card-stack__image {
                    border-radius: 18px;
                }

                .cap-card-stack__item + .cap-card-stack__item {
                    margin-top: 1.5rem;
                }
            }

            @media (max-width: 991.98px) {
                .cap-card-stack__item.is-past .cap-card-stack__card,
                .cap-card-stack__item.is-future .cap-card-stack__card {
                    transform: none;
                    opacity: 1;
                    box-shadow: none;
                }

                .cap-card-stack__item.is-past .cap-card-stack__index,
                .cap-card-stack__item.is-past .cap-card-stack__title,
                .cap-card-stack__item.is-past .cap-card-stack__lead,
                .cap-card-stack__item.is-past .cap-card-stack__eyebrow,
                .cap-card-stack__item.is-past .cap-card-stack__body p,
                .cap-card-stack__item.is-future .cap-card-stack__index,
                .cap-card-stack__item.is-future .cap-card-stack__title,
                .cap-card-stack__item.is-future .cap-card-stack__lead,
                .cap-card-stack__item.is-future .cap-card-stack__eyebrow,
                .cap-card-stack__item.is-future .cap-card-stack__body p {
                    opacity: 1;
                    transform: none;
                }

                .cap-card-stack__item.is-past .cap-card-stack__image,
                .cap-card-stack__item.is-future .cap-card-stack__image {
                    transform: none;
                    filter: none;
                }
            }
        </style>
    @endpush
@endonce

<section class="cap-card-stack" id="{{ $sectionId }}">
    <div class="container">
        <div class="cap-card-stack__list">
            @foreach ($items as $index => $item)
                <article
                    class="cap-card-stack__item"
                    id="{{ $item['sectionId'] ?? 'cap-card-stack-item-' . ($index + 1) }}"
                    style="--stack-step: {{ $index }}; --stack-z: {{ $index + 1 }};"
                    data-stack-item
                >
                    <div class="cap-card-stack__card">
                        <div class="cap-card-stack__row">
                            <div class="cap-card-stack__left">
                                <div class="cap-card-stack__title-wrap">
                                    <span class="cap-card-stack__index heading-plus">{{ $item['index'] ?? sprintf('%02d.', $index + 1) }}</span>
                                    <h2 class="cap-card-stack__title heading-plus">{{ $item['title'] }}</h2>
                                </div>

                                @if (!empty($item['lead']))
                                    <p class="cap-card-stack__lead body-text">{{ $item['lead'] }}</p>
                                @endif
                            </div>

                            <div class="cap-card-stack__body">
                                @if (!empty($item['description']))
                                    <p class="body-small">{!! $item['description'] !!}</p>
                                @endif

                                @if (!empty($item['designedFor']))
                                    <span class="cap-card-stack__eyebrow page-nav">Designed For</span>
                                    <p class="body-small" >{{ $item['designedFor'] }}</p>
                                @endif
                            </div>

                            <div class="cap-card-stack__image-wrap">
                                <picture>
                                    @if (!empty($item['tabletImage']))
                                        <source media="(min-width: 768px) and (max-width: 991.98px)" srcset="{{ $item['tabletImage'] }}">
                                    @endif
                                    <img
                                        class="cap-card-stack__image"
                                        src="{{ $item['image'] }}"
                                        alt="{{ $item['imageAlt'] ?? $item['title'] }}"
                                        loading="{{ $index < 2 ? 'eager' : 'lazy' }}"
                                    >
                                </picture>
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

@once
    @push('bottom_script')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const stacks = document.querySelectorAll('.cap-card-stack');

                stacks.forEach(function(stack) {
                    const items = Array.from(stack.querySelectorAll('[data-stack-item]'));
                    if (!items.length) return;

                    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

                    function applyState(activeIndex) {
                        items.forEach(function(item, index) {
                            item.classList.remove('is-current', 'is-past', 'is-future');

                            if (prefersReducedMotion) {
                                item.classList.add('is-current');
                                return;
                            }

                            if (index < activeIndex) {
                                item.classList.add('is-past');
                            } else if (index === activeIndex) {
                                item.classList.add('is-current');
                            } else {
                                item.classList.add('is-future');
                            }
                        });
                    }

                    function findActiveIndex() {
                        let activeIndex = 0;

                        items.forEach(function(item, index) {
                            const rect = item.getBoundingClientRect();
                            const stickyTop = parseFloat(window.getComputedStyle(item).top) || 0;

                            if (rect.top <= stickyTop + 2) {
                                activeIndex = index;
                            }
                        });

                        applyState(activeIndex);
                    }

                    let ticking = false;

                    function requestUpdate() {
                        if (ticking) return;

                        ticking = true;
                        window.requestAnimationFrame(function() {
                            findActiveIndex();
                            ticking = false;
                        });
                    }

                    applyState(0);
                    requestUpdate();

                    window.addEventListener('scroll', requestUpdate, { passive: true });
                    window.addEventListener('resize', requestUpdate);
                });
            });
        </script>
    @endpush
@endonce
