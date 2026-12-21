@props([
    'items' => [
        [
            'question' => 'Do we have to commit to everything at once?',
            'answer' => 'No. Most relationships begin with a single problem, an R&D credit study, a payments placement, a Start-stage subscription, a readiness diagnostic. The firm is designed so that one engagement can expand into others as trust is earned and needs emerge, without ever forcing a bundle you do not need. You engage exactly the scope the situation calls for.',
        ],
        [
            'question' => 'How is OccamsOS different from hiring a fractional CFO or a consultant?',
            'answer' => 'A fractional CFO is one person with one skill set. OccamsOS is the whole firm, strategy, operations, capital readiness, tax cadence, and applied intelligence, delivered through one named relationship lead and priced as a single monthly subscription calibrated to your stage. You get senior, multi-disciplinary judgment with one point of accountability, rather than a single hire whose ceiling is their own expertise.',
        ],
        [
            'question' => 'What does an engagement cost?',
            'answer' => 'Pure-Play engagements are priced to their outcome, monthly work fees plus success fees for transactions, fixed or contingency fees for recoveries, flat subscriptions for digital execution. OccamsOS is a flat monthly subscription sized to the stage and complexity of the business; we share specifics in conversation, because the right number depends on the work, not a published rate card that fits no one exactly.',
        ],
        [
            'question' => 'How quickly do we see value?',
            'answer' => 'It depends on the work, but the first ninety days of any OccamsOS engagement are designed explicitly to demonstrate fit, if the work is not delivering against the agreed scope by Day 90, the relationship dissolves without penalty. Episodic engagements are scoped with clear milestones from the outset. Occams Digital delivers most individual tasks within one to three business days.',
        ],
        [
            'question' => 'Can we engage you for just one transaction?',
            'answer' => 'Yes. Every Pure-Play practice is available to non-subscribers with an engagement letter scoped to the specific work. Many of our longest relationships began as a single transaction; none of them were required to become more than that.',
        ],
        [
            'question' => 'Who actually does the work?',
            'answer' => 'Senior people with operating experience in your stage and sector, supported by analysts who run the diligence, modeling, and execution. The seniority in the room scales with the engagement, from an experienced associate at the earliest stage to a Managing Director and direct CEO presence at the top, but the standard of the work does not change.',
        ],
        [
            'question' => 'What if you are not the right firm for us?',
            'answer' => 'We will tell you so in the first conversation, at no cost, and where appropriate point you to a firm whose specialization fits the work better than ours. Our list of industries and capabilities is finite by design. Saying no honestly is how we protect the standard of what we say yes to.',
        ],
        [
            'question' => 'Do we own what you create?',
            'answer' => 'Yes. Deliverables, designs, websites, models, reports, code, are owned by you on delivery. Occams Digital work in particular is yours outright the moment it is delivered, with full rights to use it however you choose.',
        ],
    ],
    'sectionId' => 'howWeWorkFaq',
    'heading' => 'Got a Questions?',
    'intro' => 'Quick answers to your most common questions',
])

@once
    @push('top_css')
        <style>
            .how-work-faq {
                background: #ffffff;
            }

            .how-work-faq__header {
                max-width: 48rem;
                margin: 0 auto 3.75rem;
                text-align: center;
            }

            .how-work-faq__heading {
                margin: 0;
                color: #050505;
            }

            .how-work-faq__intro {
                margin: 1rem 0 0;
                color: #4F576B;;
                line-height: 1.5;
            }

            .how-work-faq__list {
                display: grid;
                gap: 1.55rem;
            }

            .how-work-faq__item {
                overflow: hidden;
                border: 1px solid rgba(17, 24, 39, 0.04);
                border-radius: 8px;
                background: var(--faq-bg, #ffe8dc);
                transition: box-shadow 0.32s ease, border-color 0.32s ease, transform 0.32s ease;
            }

            .how-work-faq__item.is-open {
                border-color: rgba(17, 24, 39, 0.06);
                box-shadow: 0 18px 42px rgba(15, 23, 42, 0.055);
            }

            .how-work-faq__button {
                display: flex;
                width: 100%;
                align-items: center;
                justify-content: space-between;
                gap: 1.5rem;
                padding: 1.5rem 2.35rem 1.5rem;
                border: 0;
                background: transparent;
                color: #111827;
                text-align: left;
                cursor: pointer;
            }

            .how-work-faq__question {
                display: block;
            }

            .how-work-faq__icon {
                position: relative;
                flex: 0 0 1.2rem;
                width: 1.2rem;
                height: 1.2rem;
                color: #050505;
                transition: transform 0.28s ease;
            }

            .how-work-faq__icon::before,
            .how-work-faq__icon::after {
                content: "";
                position: absolute;
                top: 50%;
                left: 50%;
                width: 0.72rem;
                height: 2px;
                border-radius: 999px;
                background: currentColor;
                transform-origin: center;
                transition: transform 0.28s ease;
            }

            .how-work-faq__icon::before {
                transform: translate(-82%, -50%) rotate(45deg);
            }

            .how-work-faq__icon::after {
                transform: translate(-20%, -50%) rotate(-45deg);
            }

            .how-work-faq__item.is-open .how-work-faq__icon::before {
                transform: translate(-82%, -50%) rotate(-45deg);
            }

            .how-work-faq__item.is-open .how-work-faq__icon::after {
                transform: translate(-20%, -50%) rotate(45deg);
            }

            .how-work-faq__panel {
                display: grid;
                grid-template-rows: 0fr;
                transition: grid-template-rows 0.34s ease;
            }

            .how-work-faq__item.is-open .how-work-faq__panel {
                grid-template-rows: 1fr;
            }

            .how-work-faq__panel-inner {
                overflow: hidden;
            }

            .how-work-faq__answer {
                margin: 0;
                padding: 0 2.35rem 2.05rem;
                color: #98a2b3;
                line-height: 1.5;
            }

            .how-work-faq__button:focus-visible {
                outline: 2px solid rgba(17, 24, 39, 0.5);
                outline-offset: -6px;
            }

            @media (prefers-reduced-motion: reduce) {
                .how-work-faq__item,
                .how-work-faq__icon,
                .how-work-faq__icon::before,
                .how-work-faq__icon::after,
                .how-work-faq__panel {
                    transition: none !important;
                }
            }

            @media (max-width: 991.98px) {

                .how-work-faq__header {
                    margin-bottom: 3rem;
                }

                .how-work-faq__button {
                    padding: 1.6rem 1.5rem;
                }

                .how-work-faq__answer {
                    padding: 0 1.5rem 1.6rem;
                }
            }

            @media (max-width: 575.98px) {


                .how-work-faq__header {
                    margin-bottom: 2.25rem;
                    text-align: left;
                }

                .how-work-faq__list {
                    gap: 1rem;
                }

                .how-work-faq__button {
                    gap: 1rem;
                    padding: 1.25rem 1.15rem;
                }

                .how-work-faq__answer {
                    padding: 0 1.15rem 1.3rem;
                }
            }
        </style>
    @endpush
@endonce

<section class="how-work-faq" id="{{ $sectionId }}">
    <div class="container">
        <div class="how-work-faq__header">
            <h2 class="how-work-faq__heading heading-3">{{ $heading }}</h2>
            <p class="how-work-faq__intro body-text">{{ $intro }}</p>
        </div>

        <div class="how-work-faq__list" data-how-work-faq>
            @foreach ($items as $index => $item)
                @php
                    $itemId = $sectionId . '-item-' . ($index + 1);
                    $panelId = $sectionId . '-panel-' . ($index + 1);
                    $isOpen = $index === 0;
                    $itemBg = $index % 2 === 0 ? '#FFE8DC' : '#DDF7FF';
                @endphp

                <article
                    class="how-work-faq__item{{ $isOpen ? ' is-open' : '' }}"
                    style="--faq-bg: {{ $item['background'] ?? $itemBg }};"
                    data-faq-item
                >
                    <button
                        class="how-work-faq__button"
                        type="button"
                        id="{{ $itemId }}"
                        aria-expanded="{{ $isOpen ? 'true' : 'false' }}"
                        aria-controls="{{ $panelId }}"
                        data-faq-toggle
                    >
                        <span class="how-work-faq__question heading-plus">{{ $item['question'] ?? '' }}</span>
                        <span class="how-work-faq__icon" aria-hidden="true"></span>
                    </button>

                    <div
                        class="how-work-faq__panel"
                        id="{{ $panelId }}"
                        role="region"
                        aria-labelledby="{{ $itemId }}"
                        data-faq-panel
                    >
                        <div class="how-work-faq__panel-inner">
                            <p class="how-work-faq__answer body-text">{{ $item['answer'] ?? '' }}</p>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center mt-5">
                <div>
                      <a href="https://calendly.com/occams-connect1/initial-30-minute-free-consultation" target="_blank" class="d-inline-flex align-items-center text-white rounded-pill regular-btn btn-professional cta-medium">
                                       Still Have Questions? <b>&nbsp; Get in touch</b></a>
                </div>
            </div>
        </div>
    </div>
</section>

@once
    @push('bottom_script')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const faqLists = document.querySelectorAll('[data-how-work-faq]');

                faqLists.forEach(function(list) {
                    const items = Array.from(list.querySelectorAll('[data-faq-item]'));

                    function setOpen(openItem) {
                        items.forEach(function(item) {
                            const isOpen = item === openItem;
                            const toggle = item.querySelector('[data-faq-toggle]');

                            item.classList.toggle('is-open', isOpen);

                            if (toggle) {
                                toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                            }
                        });
                    }

                    items.forEach(function(item) {
                        const toggle = item.querySelector('[data-faq-toggle]');
                        if (!toggle) return;

                        toggle.addEventListener('click', function() {
                            if (item.classList.contains('is-open')) return;
                            setOpen(item);
                        });
                    });
                });
            });
        </script>
    @endpush
@endonce
