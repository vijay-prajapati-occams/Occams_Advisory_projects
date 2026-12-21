@props([
    'items' => [],
    'stickyTop' => 88,
])

@php
    $subnavId = 'cap-subnav-' . uniqid();
@endphp

@once
    @push('top_css')
        <style>
            .cap-subnav {
                position: sticky;
                top: var(--cap-subnav-top, 88px);
                z-index: 20;
                padding: 1rem 0 1.5rem;
                background: transparent;
            }

            .cap-subnav__shell {
                display: inline-flex;
                align-items: center;
                gap: 0.4rem;
                padding: 0.65rem;
                border-radius: 999px;
                background: #efefef;
                max-width: 100%;
                overflow-x: auto;
                scrollbar-width: none;
            }

            .cap-subnav__shell::-webkit-scrollbar {
                display: none;
            }

            .cap-subnav__link {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: 0.9rem 1.45rem;
                border-radius: 999px;
                color: #20242d;
                text-decoration: none;
                white-space: nowrap;
                transition: background-color 180ms ease, color 180ms ease;
            }

            .cap-subnav__link:hover {
                color: #111827;
                background: rgba(255, 255, 255, 0.72);
            }

            .cap-subnav__link.is-active {
                background: #000;
                color: #fff;
            }

            @media (max-width: 767.98px) {
                .cap-subnav {
                    display: none;
                }
            }
        </style>
    @endpush
@endonce

@push('bottom_script')
    <script>
        (function() {
            const nav = document.getElementById(@json($subnavId));
            if (!nav) return;

            const links = Array.from(nav.querySelectorAll('[data-subnav-link]'));
            const targets = links
                .map((link) => document.getElementById(link.dataset.target))
                .filter(Boolean);

            if (!links.length || !targets.length) return;

            function setActive(id) {
                links.forEach((link) => {
                    link.classList.toggle('is-active', link.dataset.target === id);
                });
            }

            links.forEach((link) => {
                link.addEventListener('click', function(event) {
                    const id = link.dataset.target;
                    const target = document.getElementById(id);
                    if (!target) return;

                    event.preventDefault();
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start',
                    });
                    setActive(id);
                });
            });

            const observer = new IntersectionObserver((entries) => {
                const visible = entries
                    .filter((entry) => entry.isIntersecting)
                    .sort((a, b) => b.intersectionRatio - a.intersectionRatio);

                if (!visible.length) return;
                setActive(visible[0].target.id);
            }, {
                root: null,
                rootMargin: '-24% 0px -55% 0px',
                threshold: [0.2, 0.35, 0.5, 0.65],
            });

            targets.forEach((target) => observer.observe(target));
            setActive(links[0].dataset.target);
        })();
    </script>
@endpush

@if (!empty($items))
    <nav
        id="{{ $subnavId }}"
        class="cap-subnav"
        aria-label="Section navigation"
        style="--cap-subnav-top: {{ (int) $stickyTop }}px;"
    >
        <div class="container text-center">
            <div class="cap-subnav__shell">
                @foreach ($items as $item)
                    @if (!empty($item['targetId']) && !empty($item['label']))
                        <a
                            href="#{{ $item['targetId'] }}"
                            class="cap-subnav__link page-nav{{ $loop->first ? ' is-active' : '' }}"
                            data-subnav-link
                            data-target="{{ $item['targetId'] }}"
                        >
                            {{ $item['label'] }}
                        </a>
                    @endif
                @endforeach
            </div>
        </div>
    </nav>
@endif
