@once
    @push('top_css')
        <style>
            .hww-stack-section {
                background: #fff;
                /* margin-top: 100px;
                margin-bottom: 140px; */
            }

            .hww-stack-section .section-title {
                color: #0B1332;
                margin: 0;
            }

            .hww-stack-section .small-text {
                color: #4F576B;
            }



            .hww-stack-section .page-wrap {
                max-width: 760px;
                margin: 0 auto;
                position: relative;
                /* padding-top: 70px; */
                /* padding-bottom: 100px; */
            }

            .hww-stack-section .stack-card {
                position: relative;
                border-radius: 20px 20px 0 0;
                padding: 32px 40px;
                /* min-height: 130px; */
                /* max-height: 130px; */
                overflow: hidden;
                box-shadow: 0px -5px 10px 0px #0000001A;
                margin-bottom: -24px;
                z-index: 10;
                transition:
                    max-height 0.45s ease,
                    min-height 0.45s ease,
                    margin-bottom 0.45s ease,
                    border-radius 0.35s ease,
                    box-shadow 0.35s ease,
                    transform 0.35s ease;
            }

            .hww-stack-section .stack-card.is-active {
                max-height: 232px;
                border-radius: 20px;
                z-index: 99;
                transform: translateY(0);
                margin-bottom: 0px;
                box-shadow: 0px 10px 35px rgba(0, 0, 0, 0.18);
                z-index: 100;
            }

            .hww-stack-section .card-sub {
                color: #111111;
                margin: 0;
                opacity: 0;
                transform: translateY(-8px);
                transition: all 0.35s ease;
            }

            .hww-stack-section .stack-card.is-active .card-sub {
                opacity: 1;
                transform: translateY(0);
            }

            .hww-stack-section .card-peach {
                background: radial-gradient(97.94% 176.63% at 95.53% 100%, #FFDDCC 0%, #FFFFFF 100%);
            }

            .hww-stack-section .card-blue {
                background: radial-gradient(82.06% 210.96% at 97.87% 151%, #CDEFFF 0%, #FBFBFB 100%);
            }

            .hww-stack-section .card-grey {
                background: #F8F8F8;
            }

            .hww-stack-section .card-top {
                display: flex;
                align-items: center;
                justify-content: space-between;
            }

            .hww-stack-section .progress-dashes {
                display: flex;
                gap: 10px;
            }

            .hww-stack-section .dash {
                width: 40px;
                height: 4px;
                border-radius: 16px;
                background: #0000001A;
            }

            .hww-stack-section .dash.active {
                background: #F36B21;
            }

            .hww-stack-section .step-label,
            .hww-stack-section .step-label .num {
                color: #969696;
            }

            .hww-stack-section .card-title {
                color: #111111;
                margin: 0;
                line-height: 1.25;
            }

            @media (max-width: 991px) {




                .hww-stack-section .page-wrap {
                    margin-top: 30px;
                    padding-top: 0;
                }
            }
        </style>
    @endpush
@endonce

<section class="container hww-stack-section">
    <section class="how-work-scroll" id="howWorkSection">
        <div class="row align-items-center how-work-sticky">

            <div class="col-lg-6">
                <h2 class="section-title heading-3">How We Work</h2>
                <p class="small-text body-text mb-0">Our culture is shaped by a few key principles:</p>

                <img src="./assets/images/2026/how-we-work.png" alt="How We Work" class="img-fluid mt-4 mb-3">
            </div>

            <div class="col-lg-6">
                <div class="page-wrap">

                    <article class="stack-card card-peach">
                        <div class="">
                            <div class="d-flex align-items-center justify-content-between">
                                <h2 class="card-title headline-h5">Meaningful Work</h2>
                                <div class="step-label body-large">Step <span class="num">1</span></div>
                            </div>

                            <p class="card-sub body-text mt-2">
                                We believe people do their best when their work matters to them personally and professionally.
                            </p>
                        </div>
                    </article>

                    <article class="stack-card card-blue">
                        <div class="">
                            <div class="d-flex align-items-center justify-content-between">
                                <h2 class="card-title headline-h5">Empowered Teams</h2>
                                <div class="step-label body-large">Step <span class="num">2</span></div>
                            </div>

                            <p class="card-sub body-text mt-2">
                                Small, flexible teams take ownership and move quickly.
                            </p>
                        </div>
                    </article>

                    <article class="stack-card card-grey">
                        <div class="">
                            <div class="d-flex align-items-center justify-content-between">
                                <h2 class="card-title headline-h5">Supportive Leadership</h2>
                                <div class="step-label body-large">Step <span class="num">3</span></div>
                            </div>

                            <p class="card-sub body-text mt-2">
                                Our leaders focus on helping others grow, not just evaluating performance.
                            </p>
                        </div>
                    </article>

                    <article class="stack-card card-blue">
                        <div class="">
                            <div class="d-flex align-items-center justify-content-between">
                                <h2 class="card-title headline-h5">Smart Use of Technology</h2>
                                <div class="step-label body-large">Step <span class="num">4</span></div>
                            </div>

                            <p class="card-sub body-text mt-2">
                                We use data and technology to make better decisions faster.
                            </p>
                        </div>
                    </article>

                    <article class="stack-card card-peach">
                        <div class="">
                            <div class="d-flex align-items-center justify-content-between">
                                <h2 class="card-title headline-h5">Clear and Fast Execution</h2>
                                <div class="step-label body-large">Step <span class="num">5</span></div>
                            </div>

                            <p class="card-sub body-text mt-2">
                                We prioritize speed and impact in how we operate.
                            </p>
                        </div>
                    </article>

                    <article class="stack-card card-grey">
                        <div class="">
                            <div class="d-flex align-items-center justify-content-between">
                                <h2 class="card-title headline-h5">Benevolent Meritocracy</h2>
                                <div class="step-label body-large">Step <span class="num">6</span></div>
                            </div>

                            <p class="card-sub body-text mt-2">
                                Our meritocratic culture values outcomes, initiative, and ongoing feedback.
                            </p>
                        </div>
                    </article>

                </div>
            </div>

        </div>
    </section>
</section>

@once
    @push('bottom_script')
        <script>
            (function() {
                const section = document.getElementById("howWorkSection");
                if (!section) return;

                const cards = Array.from(section.querySelectorAll(".stack-card"));
                if (!cards.length) return;

                let activeIndex = 0;

                function setActiveCard(index) {
                    activeIndex = index;
                    cards.forEach((card, cardIndex) => {
                        card.classList.toggle("is-active", cardIndex === activeIndex);
                    });
                }

                cards.forEach((card, index) => {
                    card.addEventListener("mouseenter", () => setActiveCard(index));
                    card.addEventListener("focusin", () => setActiveCard(index));
                });

                setActiveCard(0);
            }());
        </script>
    @endpush
@endonce
