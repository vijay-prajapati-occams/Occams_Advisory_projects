@php
    $icCards = [
        [
            'title' => 'Team',
            'desc' =>
                'We believe in engaging people who are instinctively inclined to support our clients and yet challenge them to superior levels. Our people measure our success by a singular yardstick - the measurable impact of our services to our clients. We strive to build a work-culture where client\'s success is synonymous with ours.',
            'cta' => 'Meet Us',
            'href' => 'who-we-are#explore-teams',
            'image' => './assets/images/2026/team.webp',
            'alt' => 'Team',
        ],
        [
            'title' => 'Impact',
            'desc' =>
                'In a world where over a billion are malnourished and even more lack clean water, one in five children receives no education and faces significant risks. It\'s crucial to implement both preventive and remedial measures to address these issues. We must act swiftly to ensure global well-being and sustainability.',
            'cta' => 'Read More',
            'href' => 'who-we-are#impact',
            'image' => './assets/images/2026/impact.webp',
            'alt' => 'Impact',
        ],
        [
            'title' => 'Philosophy',
            'desc' =>
                'To us, our clients\' business is our business. We train to think like our clients\' partners, making their goals our primary focus. We strive to understand and align with their aspirations. At Occams, our values are straightforward and easy to follow, reflecting our deep dedication to client success.',
            'cta' => 'Know Us',
            'href' => 'who-we-are#our_philo',
            'image' => './assets/images/2026/philosophy.webp',
            'alt' => 'Philosophy',
        ],
    ];
@endphp

<style>
    .ic-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
        align-items: stretch;
    }

    .ic-card {
        position: relative;
        overflow: hidden;
        border-radius: 24px;
        height: 440px;
        cursor: pointer;
        isolation: isolate;
        transition: box-shadow 0.45s ease;
    }

    .ic-card.is-active {
        z-index: 2;
        box-shadow: 0 28px 50px rgba(0, 0, 0, 0.18);
    }

    .ic-card__img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center top;
        transform: scale(1);
        transition: transform 0.8s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .ic-card.is-active .ic-card__img {
        transform: scale(1.08);
    }

    .ic-card__overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top,
                rgba(0, 0, 0, 0.80) 0%,
                rgba(0, 0, 0, 0.40) 38%,
                rgba(0, 0, 0, 0.08) 100%);
        transition: background 0.55s ease;
    }

    .ic-card.is-active .ic-card__overlay {
        background: linear-gradient(to top,
                rgba(0, 0, 0, 0.88) 0%,
                rgba(0, 0, 0, 0.54) 42%,
                rgba(0, 0, 0, 0.14) 100%);
    }

    .ic-card__body {
        position: absolute;
        bottom: 32px;
        left: 30px;
        right: 30px;
        z-index: 2;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        transform: translateY(0);
        transition: transform 0.55s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .ic-card.is-active .ic-card__body {
        transform: translateY(-4px);
    }

    .ic-card__title {
        margin: 0;
        color: #fff;
        transform: translateY(0);
        transition: margin-bottom 0.45s ease, transform 0.55s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .ic-card.is-active .ic-card__title {
        margin-bottom: 16px;
        transform: translateY(0);
    }

    .ic-card__expand {
        max-height: 0;
        opacity: 0;
        overflow-x: visible;
        overflow-y: hidden;
        transform: translateY(36px);
        transition:
            max-height 2s cubic-bezier(0.22, 1, 0.36, 1),
            opacity 0.35s ease 0.08s,
            transform 0.55s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .ic-card.is-active .ic-card__expand {
        max-height: 320px;
        opacity: 1;
        transform: translateY(0);
    }

    .ic-card__desc {
        margin: 0 0 22px;
        color: rgba(255, 255, 255, 0.88);
    }

    .ic-card__cta {
        position: relative;
        z-index: 2;
        transform-origin: left center;
    }

    .ic-card__cta.btn-professional {
        border: 2px solid transparent;
        box-sizing: border-box;
    }

    .ic-card__cta.btn-professional:hover {
        border-color: #FFA169 !important;
    }



    .ic-card__progress {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: rgba(255, 255, 255, 0.18);
        z-index: 3;
        opacity: 0;
        transition: opacity 0.35s ease;
    }

    .ic-card.is-active .ic-card__progress {
        opacity: 1;
    }

    .ic-progress-fill {
        height: 100%;
        width: 0%;
        background: #f26522;
        border-radius: 0 2px 2px 0;
    }

    @media (max-width: 991px) {
        .ic-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .ic-card {
            height: 400px;
        }
    }

    @media (max-width: 600px) {
        .ic-grid {
            grid-template-columns: minmax(0, 1fr);
            gap: 14px;
        }

        .ic-card {
            height: 380px;
            border-radius: 20px;
        }

        .ic-card__body {
            bottom: 24px;
            left: 22px;
            right: 22px;
        }
    }
</style>

<div class="container ic-section">
    <div class="ic-grid" id="icGrid">
        @foreach ($icCards as $index => $card)
            <div class="ic-card {{ $index === 0 ? 'is-active' : '' }}" data-ic-index="{{ $index }}"
                aria-label="{{ $card['title'] }}">
                <img class="ic-card__img" src="{{ $card['image'] }}" alt="{{ $card['alt'] }}"
                    loading="{{ $index === 0 ? 'eager' : 'lazy' }}">
                <div class="ic-card__overlay"></div>

                <div class="ic-card__body">
                    <h3 class="heading-3 ic-card__title">{{ $card['title'] }}</h3>
                    <div class="ic-card__expand">
                        <p class="body-large ic-card__desc">{{ $card['desc'] }}</p>

                        <a href="{{ url($card['href']) }}"
                            class="d-inline-flex align-items-center text-white rounded-pill regular-btn btn-professional cta-medium ic-card__cta">
                            {{ $card['cta'] }}
                        </a>
                    </div>
                </div>

                <div class="ic-card__progress">
                    <div class="ic-progress-fill"></div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<script>
    (function() {
        const DURATION = 5000;
        const grid = document.getElementById('icGrid');
        if (!grid) return;

        const cards = Array.from(grid.querySelectorAll('.ic-card'));
        let current = 0;
        let rafId = null;
        let startTime = null;
        let paused = false;

        function setActive(index) {
            cancelAnimationFrame(rafId);

            cards.forEach((card, i) => {
                card.classList.toggle('is-active', i === index);
                const fill = card.querySelector('.ic-progress-fill');
                if (fill) fill.style.width = '0%';
            });

            current = index;
            startTime = null;
            if (!paused) tick();
        }

        function tick(ts) {
            if (paused) return;

            if (!startTime) startTime = ts || performance.now();
            const elapsed = (ts || performance.now()) - startTime;
            const progress = Math.min(elapsed / DURATION, 1);

            const fill = cards[current].querySelector('.ic-progress-fill');
            if (fill) fill.style.width = (progress * 100) + '%';

            if (progress < 1) {
                rafId = requestAnimationFrame(tick);
            } else {
                setActive((current + 1) % cards.length);
            }
        }

        cards.forEach((card, i) => {
            card.addEventListener('mouseenter', () => setActive(i));
            card.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') setActive(i);
            });
        });

        grid.addEventListener('mouseenter', () => {
            paused = true;
            cancelAnimationFrame(rafId);
        });

        grid.addEventListener('mouseleave', () => {
            paused = false;
            startTime = null;
            const fill = cards[current].querySelector('.ic-progress-fill');
            if (fill) fill.style.width = '0%';
            tick();
        });

        setActive(0);
    })();
</script>
