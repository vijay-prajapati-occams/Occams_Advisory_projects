@props([
    'items' => [],
    'sectionId' => 'howWeWorkCardStack',
])

@once
    @push('top_css')
        <style>

            .how-work-stack__list {
                position: relative;
            }

            .how-work-stack__item {
                position: sticky;
                top: 108px;
                z-index: var(--stack-z, 1);
                transition: transform 0.78s cubic-bezier(0.2, 0.8, 0.2, 1),
                    opacity 0.55s ease,
                    filter 0.55s ease;
                transition-delay: 40ms;
                will-change: transform, opacity;
            }

            .how-work-stack__item + .how-work-stack__item {
                margin-top: 1.5rem;
            }

            .how-work-stack__card {
                display: grid;
                grid-template-columns: minmax(0, 1.65fr) minmax(320px, 0.92fr);
                gap: clamp(2.5rem, 5vw, 5.25rem);
                align-items: start;
                padding: clamp(3.2rem, 4.8vw, 4.4rem) clamp(2rem, 3.5vw, 3rem);
                border: 1px solid #E5E7EB;
                border-radius: 24px;
                background: #ffffff;
                box-shadow: none;
                transform-origin: top center;
                transition: transform 0.78s cubic-bezier(0.2, 0.8, 0.2, 1),
                    opacity 0.55s ease,
                    box-shadow 0.78s cubic-bezier(0.2, 0.8, 0.2, 1),
                    border-color 0.55s ease,
                    background-color 0.55s ease;
                transition-delay: 55ms;
                will-change: transform, opacity, box-shadow;
            }

            .how-work-stack__content {
                display: grid;
                grid-template-columns: minmax(0, 1fr);
                align-content: start;
                max-width: none;
            }

            .how-work-stack__title,
            .how-work-stack__description {
                transition: opacity 0.55s ease,
                    transform 0.78s cubic-bezier(0.2, 0.8, 0.2, 1),
                    color 0.45s ease,
                    max-height 0.55s ease,
                    margin 0.45s ease;
                transition-delay: 70ms;
            }

            .how-work-stack__title {
                grid-column: 1;
                grid-row: 1;
                margin: 0;
                color: #111827;
            }

            .how-work-stack__description {
                grid-column: 1;
                grid-row: 2;
                color: #464C57;
            }

            .how-work-stack__media {
                position: relative;
                overflow: hidden;
                border: 0;
                border-radius: 24px;
                background: #d9d9d9;
                margin-top: 0.2rem;
            }

            .how-work-stack__media::after {
                content: "";
                position: absolute;
                inset: 0;
                border-radius: inherit;
                background: linear-gradient(180deg, rgba(255, 255, 255, 0.02) 0%, rgba(15, 23, 42, 0.08) 100%);
                opacity: 1;
                pointer-events: none;
                transition: opacity 0.65s ease, background 0.65s ease;
                transition-delay: 65ms;
            }

            .how-work-stack__placeholder,
            .how-work-stack__media img {
                display: block;
                width: 100%;
                aspect-ratio: 1.74 / 1;
                border-radius: 24px;
                object-fit: cover;
                transform: scale(1.06);
                filter: saturate(0.88) contrast(0.95) brightness(0.97);
                transition: transform 0.95s cubic-bezier(0.2, 0.8, 0.2, 1),
                    filter 0.65s ease,
                    box-shadow 0.78s ease;
                transition-delay: 80ms;
                will-change: transform, filter;
            }

            .how-work-stack__placeholder {
                background: #d9d9d9;
            }

            .how-work-stack__item.is-current {
                z-index: 30;
            }

            .how-work-stack__item.is-current .how-work-stack__card {
                opacity: 1;
                transform: translateY(0) scale(1);
                border-color: #E5E7EB;
                background: #ffffff;
                box-shadow: none;
            }

            .how-work-stack__item.is-current .how-work-stack__title,
            .how-work-stack__item.is-future .how-work-stack__title {
                grid-column: 1;
                grid-row: 1;
                color: #111827;
            }

            .how-work-stack__item.is-current .how-work-stack__description,
            .how-work-stack__item.is-future .how-work-stack__description {
                grid-column: 1;
                grid-row: 2;
                color: #464C57;

            }

            .how-work-stack__item.is-current .how-work-stack__title,
            .how-work-stack__item.is-current .how-work-stack__description {
                opacity: 1;
                transform: translateY(0);
            }

            .how-work-stack__item.is-current .how-work-stack__description {
                overflow: visible;
                transition-delay: 0.16s;
            }

            .how-work-stack__item.is-current .how-work-stack__placeholder,
            .how-work-stack__item.is-current .how-work-stack__media img {
                transform: scale(1);
                filter: saturate(1) contrast(1.01) brightness(1);
                box-shadow: none;
            }

            .how-work-stack__item.is-current .how-work-stack__media::after {
                opacity: 0.28;
                background: linear-gradient(180deg, rgba(255, 255, 255, 0) 0%, rgba(15, 23, 42, 0.03) 100%);
            }

            .how-work-stack__item.is-past {
                z-index: 12;
            }

            .how-work-stack__item.is-future {
                z-index: calc(30 + var(--stack-z, 1));
            }

            .how-work-stack__item.is-past .how-work-stack__card {
                opacity: 0.995;
                transform: translateY(-4px) scale(1);
                box-shadow: none;
            }

            .how-work-stack__item.is-future .how-work-stack__card {
                opacity: 0.995;
                transform: translateY(10px) scale(1);
                box-shadow: none;
            }

            .how-work-stack__item.is-current + .how-work-stack__item.is-future .how-work-stack__card {
                opacity: 0.995;
                transform: translateY(8px) scale(1);
            }

            .how-work-stack__item.is-past .how-work-stack__description {
                opacity: 0;
                max-height: 0;
                margin-top: 0;
                overflow: hidden;
                transform: translateY(5px);
            }

            .how-work-stack__item.is-future .how-work-stack__description {
                opacity: 1;
                overflow: visible;
                transform: translateY(0);
            }

            .how-work-stack__item.is-past .how-work-stack__title {
                opacity: 0.96;
                transform: translateY(-1px);
            }

            .how-work-stack__item.is-future .how-work-stack__title {
                opacity: 1;
                transform: translateY(0);
            }

            .how-work-stack__item.is-past .how-work-stack__placeholder,
            .how-work-stack__item.is-past .how-work-stack__media img {
                transform: scale(1.015);
                filter: saturate(0.92) contrast(0.98) brightness(0.985);
            }

            .how-work-stack__item.is-future .how-work-stack__placeholder,
            .how-work-stack__item.is-future .how-work-stack__media img {
                transform: scale(1.025);
                filter: saturate(0.9) contrast(0.97) brightness(0.98);
            }

            .how-work-stack__item.is-past .how-work-stack__media::after {
                opacity: 0.46;
            }

            .how-work-stack__item.is-future .how-work-stack__media::after {
                opacity: 0.55;
            }

            .how-work-stack__item:focus-visible .how-work-stack__card {
                outline: 2px solid rgba(17, 24, 39, 0.52);
                outline-offset: 4px;
            }

            @media (prefers-reduced-motion: reduce) {
                .how-work-stack__item,
                .how-work-stack__card,
                .how-work-stack__title,
                .how-work-stack__description,
                .how-work-stack__placeholder,
                .how-work-stack__media img {
                    transition: none !important;
                    transform: none !important;
                    filter: none !important;
                }
            }

            @media (max-width: 1399.98px) {
                .how-work-stack__card {
                    grid-template-columns: minmax(0, 1.45fr) minmax(280px, 0.82fr);
                    gap: 2.35rem;
                }
            }

            @media (max-width: 991.98px) {



                .how-work-stack__item {
                    top: 76px;
                }

                .how-work-stack__card {
                    padding: 2.25rem 2rem 2.45rem;
                    grid-template-columns: 1fr;
                    gap: 1.5rem;
                }

                .how-work-stack__media {
                    order: -1;
                }

                .how-work-stack__content {
                    max-width: none;
                }

                .how-work-stack__item.is-past .how-work-stack__card,
                .how-work-stack__item.is-future .how-work-stack__card {
                    opacity: 1;
                    transform: none;
                    box-shadow: none;
                }

                .how-work-stack__item.is-past .how-work-stack__title,
                .how-work-stack__item.is-future .how-work-stack__title {
                    opacity: 1;
                    transform: none;
                }

                .how-work-stack__item.is-past .how-work-stack__description,
                .how-work-stack__item.is-future .how-work-stack__description {
                    opacity: 1;
                    max-height: none;
                    overflow: visible;
                    transform: none;
                }

                .how-work-stack__item.is-past .how-work-stack__placeholder,
                .how-work-stack__item.is-past .how-work-stack__media img,
                .how-work-stack__item.is-future .how-work-stack__placeholder,
                .how-work-stack__item.is-future .how-work-stack__media img {
                    transform: none;
                    filter: none;
                }
            }

            @media (max-width: 767.98px) {


                .how-work-stack__item {
                    top: 100px;
                }

                .how-work-stack__card {
                    padding: 1.7rem 1.2rem 1.85rem;
                    border-radius: 20px;
                }

                .how-work-stack__content {
                    grid-template-columns: minmax(0, 1fr);
                }


                .how-work-stack__placeholder,
                .how-work-stack__media img {
                    border-radius: 18px;
                }
            }
        </style>
    @endpush
@endonce

<section class="how-work-stack" id="{{ $sectionId }}">
    <div class="container">
        <div class="how-work-stack__list">
            @foreach ($items as $index => $item)
                @php
                    $imageSource = $item['imageUrl'] ?? $item['image'] ?? $item['imagePath'] ?? null;
                    $imageSrc = null;

                    if (!empty($imageSource)) {
                        $isAbsoluteImage = str_starts_with($imageSource, 'http://') || str_starts_with($imageSource, 'https://') || str_starts_with($imageSource, '//') || str_starts_with($imageSource, 'data:');
                        $imageSrc = $isAbsoluteImage ? $imageSource : asset(ltrim($imageSource, '/'));
                    }

                @endphp

                <article
                    class="how-work-stack__item"
                    id="{{ $item['sectionId'] ?? 'how-work-step-' . ($index + 1) }}"
                    style="--stack-z: {{ $index + 1 }};"
                    data-how-work-item
                    aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                    tabindex="0"
                >
                    <div class="how-work-stack__card">
                        <div class="how-work-stack__content">
                            <h2 class="how-work-stack__title heading-plus">{{ $item['title'] ?? '' }}</h2>

                            @if (!empty($item['description']))
                                <p class="how-work-stack__description body-text">{{ $item['description'] }}</p>
                            @endif
                        </div>

                        <div class="how-work-stack__media" aria-hidden="{{ empty($imageSrc) ? 'true' : 'false' }}">
                            @if (!empty($imageSrc))
                                <img
                                    src="{{ $imageSrc }}"
                                    alt="{{ $item['imageAlt'] ?? $item['title'] ?? '' }}"
                                    loading="{{ $index === 0 ? 'eager' : 'lazy' }}"
                                >
                            @else
                                <div class="how-work-stack__placeholder"></div>
                            @endif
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
                const stacks = document.querySelectorAll('.how-work-stack');

                stacks.forEach(function(stack) {
                    const items = Array.from(stack.querySelectorAll('[data-how-work-item]'));
                    if (!items.length) return;

                    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

                    function applyState(activeIndex) {
                        items.forEach(function(item, index) {
                            item.classList.remove('is-current', 'is-past', 'is-future');

                            if (prefersReducedMotion) {
                                item.classList.add('is-current');
                                item.setAttribute('aria-expanded', 'true');
                                return;
                            }

                            if (index < activeIndex) {
                                item.classList.add('is-past');
                            } else if (index === activeIndex) {
                                item.classList.add('is-current');
                            } else {
                                item.classList.add('is-future');
                            }

                            item.setAttribute('aria-expanded', index === activeIndex ? 'true' : 'false');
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

                    items.forEach(function(item) {
                        item.addEventListener('click', function() {
                            if (item.classList.contains('is-current')) return;

                            item.scrollIntoView({ behavior: prefersReducedMotion ? 'auto' : 'smooth', block: 'start' });
                        });

                        item.addEventListener('keydown', function(event) {
                            if (event.key !== 'Enter' && event.key !== ' ') return;
                            event.preventDefault();
                            item.click();
                        });
                    });

                    applyState(0);
                    requestUpdate();

                    window.addEventListener('scroll', requestUpdate, { passive: true });
                    window.addEventListener('resize', requestUpdate);
                });
            });
        </script>
    @endpush
@endonce
