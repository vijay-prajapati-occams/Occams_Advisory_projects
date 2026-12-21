<style>
    .linear-background {
        background: linear-gradient(124.07deg, #EF6A24 19.79%, #F99D3C 88.53%);
    }

    .linear-background-secondary {
        background: linear-gradient(137.3deg, #FFA169 12.56%, #F16A1A 104.12%);
    }

    .linear-bg-primary {
        background: radial-gradient(91.5% 69.17% at 100% 69.17%, #CDEFFF 0%, #FBFBFB 100%);
    }

    .linear-bg-secondary {
        background: radial-gradient(97.86% 73.98% at 100% 26.02%, #FFDDCC 0%, #FBFBFB 100%);
    }

    .view-all-link {
        color: #F36B21;
        font-size: 18px;
        font-weight: 500;
        text-decoration: underline;
    }

    /* Marquee Animation */
    .marquee-mask {
        margin-right: 104px;
        overflow: hidden;
        mask-image: linear-gradient(to right, #00000000 0%, #000000 15%);
    }

    .marquee {
        display: flex;
        width: max-content;
        animation: marquee 8s linear infinite;
        will-change: transform;
    }

    .marquee:hover {
        animation-play-state: paused;
    }

    .marquee-group {
        display: flex;
        gap: 24px;
        flex-shrink: 0;
        padding-right: 24px;
    }

    @keyframes marquee {
        from {
            transform: translate3d(0, 0, 0);
        }

        to {
            transform: translate3d(-50%, 0, 0);
        }
    }

    /* Marquee Animation */

    .award-card {
        width: 328px;
        height: 328px;
        flex-shrink: 0;
        border-radius: 26px;
        padding: 60px 40px;
    }

    .award-card img {
        height: 50px;
        width: max-content;
    }

    .award-card h3 {
        font-size: 20px;
        color: #242424;
        margin-top: 12px;
        margin-bottom: 0;
    }

    .card-line {
        height: 1px;
        background: #00000040;
        margin: 20px 0;
    }

    .award-card p {
        font-size: 16px;
        font-weight: 300;
        color: #555555;
        margin: 0;
    }

    .awards-stack {
        width: 328px;
        height: 328px;
    }

    .stack-card {
        width: 100%;
        border-radius: 26px;
    }

    .stack-1 {
        left: 0;
        top: 40px;
        height: 80%;
    }

    .stack-2 {
        left: -20px;
        top: 30px;
        height: 85%;
    }

    .stack-3 {
        left: -40px;
        top: 20px;
        height: 90%;
    }

    .stack-4 {
        left: -60px;
        top: 10px;
        height: 95%;
    }

    .stack-5 {
        left: -80px;
        top: 0;
        height: 100%;
    }

    @media (max-width: 576px) {
        .marquee-mask {
            margin-right: 0px;
        }

        .award-card h3 {
            font-size: 18px;
        }

        .award-card p {
            font-size: 14px;
        }
    }
</style>

<section class="container overflow-hidden">
    <div class="d-none d-lg-flex justify-content-end">
        <a href="#" class="view-all-link">View All</a>
    </div>

    <div class="row align-items-center mt-5 gx-5">
        <div class="col-lg-3 col-12 text-center">
            <img src="./assets/images/2026/awards-honours.svg" alt="Awards & Honours"
                class="d-none d-lg-flex justify-content-start img-fluid">

            <img src="assets/images/awards-honours-md.svg" alt="Awards & Honours"
                class="d-inline-block d-lg-none img-fluid">
        </div>

        <div class="col-lg-9 col-12">
            <div class="position-relative overflow-hidden mt-lg-0 mt-5">
                <div class="position-absolute top-0 end-0 awards-stack d-none d-sm-block">
                    <div class="position-absolute stack-card stack-1 linear-bg-primary"></div>
                    <div class="position-absolute stack-card stack-2 linear-bg-secondary"></div>
                    <div class="position-absolute stack-card stack-3 linear-bg-primary"></div>
                    <div class="position-absolute stack-card stack-4 linear-bg-secondary"></div>
                    <div class="position-absolute stack-card stack-5 linear-bg-primary"></div>
                </div>

                <div class="marquee-mask position-relative overflow-hidden">
                    <div class="marquee">
                        <div class="marquee-group">
                            <div class="award-card linear-bg-secondary">
                                <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/09/FT_Logo.png"
                                    alt="Financial Times">
                                <h3 class="fw-semibold">Financial Times</h3>
                                <div class="card-line"></div>
                                <p>The Americas' Fastest-Growing Companies - 2020 to 2023, 2025, 2026.</p>
                            </div>

                            <div class="award-card linear-bg-primary">
                                <img src="https://occamsadvisory.com/wp-content/uploads/2023/09/fortune-new.webp"
                                    alt="Fortune America's">
                                <h3 class="fw-semibold">FORTUNE AMERICA'S</h3>
                                <div class="card-line"></div>
                                <p>Most Innovative Companies Award list - 2023.</p>
                            </div>

                            <div class="award-card linear-bg-secondary">
                                <img src="./assets/images/bronze-stevie-feb.webp" alt="Bronze Stevie Award">
                                <h3 class="fw-semibold">Bronze Stevie Award</h3>
                                <div class="card-line"></div>
                                <p>Achievement in Customer Service Success - Business Service Industries.</p>
                            </div>
                        </div>

                        <div class="marquee-group" aria-hidden="true">
                            <div class="award-card linear-bg-secondary">
                                <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/09/FT_Logo.png"
                                    alt="Financial Times">
                                <h3 class="fw-semibold">Financial Times</h3>
                                <div class="card-line"></div>
                                <p>The Americas' Fastest-Growing Companies - 2020 to 2023, 2025, 2026.</p>
                            </div>

                            <div class="award-card linear-bg-primary">
                                <img src="https://occamsadvisory.com/wp-content/uploads/2023/09/fortune-new.webp"
                                    alt="Fortune America's">
                                <h3 class="fw-semibold">FORTUNE AMERICA'S</h3>
                                <div class="card-line"></div>
                                <p>Most Innovative Companies Award list - 2023.</p>
                            </div>

                            <div class="award-card linear-bg-secondary">
                                <img src="./assets/images/bronze-stevie-feb.webp" alt="Bronze Stevie Award">
                                <h3 class="fw-semibold">Bronze Stevie Award</h3>
                                <div class="card-line"></div>
                                <p>Achievement in Customer Service Success - Business Service Industries.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex d-lg-none justify-content-center mt-4 pt-3">
        <a href="#" class="view-all-link">View All</a>
    </div>
</section>
