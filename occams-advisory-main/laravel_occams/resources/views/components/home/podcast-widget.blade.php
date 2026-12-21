<style>
    .linear-background-secondary {
        background: linear-gradient(137.3deg, #FFA169 12.56%, #F16A1A 104.12%);
    }

    .voice-line {
        height: 2px;
        background: linear-gradient(270deg, #FFFFFF 0%, #CACACA 48.08%, #FFFFFF 100%) !important;
        z-index: 0;
    }

    .voice-dot {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        flex-shrink: 0;
    }

    .voice-bar {
        width: 50px;
        border-radius: 999px;
        flex-shrink: 0;
        animation-name: voiceAnimation;
        animation-duration: var(--speed, 1.5s);
        animation-timing-function: ease-in-out;
        animation-iteration-count: infinite;
        animation-direction: alternate;
        animation-delay: var(--delay, 0s);
        transform-origin: center;
    }

    .light-blue {
        background: #DCF5FF;
    }

    .peach {
        background: #FFE8DC;
    }

    .orange {
        background: #FE9F66;
    }

    .orange-2 {
        background: #FFA069;
    }

    .podcast-border {
        border: 5px solid rgba(255, 90, 0, 0.3);
        border-radius: 999px;
    }

    .podcast-card {
        padding: 24px 43px 24px 18px;
        border-radius: 999px;
        height: auto;
    }

    .podcast-desc {
        color: #363636;
        margin-top: 6px;
    }

    .podcast-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        position: relative;
        padding: 4px 26px 5px 24px;
        border: 1px solid #fff;
        border-radius: 999px;
        color: #fff;
        text-decoration: none;
        transition: color 0.25s ease, border-color 0.25s ease, background-color 0.25s ease;
    }

    .podcast-btn:hover,
    .podcast-btn:focus-visible {
        color: #fff;
        border-color: #fff;
        background-color: rgba(255, 255, 255, 0.08);
        text-decoration: none;
    }

    .podcast-btn__label {
        display: inline-block;
        transition: transform 0.25s ease;
        transform: translateX(0);
    }

    .podcast-btn:hover .podcast-btn__label,
    .podcast-btn:focus-visible .podcast-btn__label {
        transform: translateX(-10px);
    }

    .podcast-btn__icon {
        position: absolute;
        right: 24px;
        opacity: 0;
        transform: translateX(-8px);
        transition: opacity 0.2s ease, transform 0.25s ease;
    }

    .podcast-btn:hover .podcast-btn__icon,
    .podcast-btn:focus-visible .podcast-btn__icon {
        opacity: 1;
        transform: translateX(4px);
    }

    .podcast-btn__icon i {
        font-size: 12px;
        margin-top: 2px;
        display: block;
    }

    .podcast-btn:focus-visible {
        outline: 2px solid rgba(255, 255, 255, 0.75);
        outline-offset: 2px;
    }

    @keyframes voiceAnimation {
        from {
            transform: scaleY(0.9);
        }

        to {
            transform: scaleY(1.15);
        }
    }

    @media (max-width: 1200px) {
        .podcast-img {
            height: 100px;
        }

        .podcast-card {
            padding: 24px 26px 24px 18px;
            border-radius: 999px;
        }
    }

    @media(max-width: 992px) {
        .podcast-card {
            padding: 18px 24px;
            height: 380px;
        }

        .voice-bar {
            width: 40px;
        }
        .center-widget-content{
            text-align: center;
        }
    }


    /* MOBILE VERTICAL */
    .voice-line-mobile {
        width: 2px;
        background: linear-gradient(270deg, #FFFFFF 0%, #CACACA 48.08%, #FFFFFF 100%);
        z-index: 0;
    }

    .voice-bar-horizontal {
        height: 40px;
        border-radius: 999px;
        flex-shrink: 0;
        animation-name: voiceHorizontal;
        animation-duration: var(--speed, 1.5s);
        animation-timing-function: ease-in-out;
        animation-iteration-count: infinite;
        animation-direction: alternate;
        animation-delay: var(--delay, 0s);
    }

    .podcast-img-mobile {
        height: 90px;
    }

    .podcast-border-mobile {
        border: 5px solid rgba(255, 90, 0, 0.3);
        border-radius: 999px;
    }

    .podcast-card-mobile {
        padding: 24px 43px 24px 18px;
        height: auto;
        border-radius: 999px;
    }

    .podcast-title-mobile {
        line-height: 1.1;
        color: #fff;
        margin-bottom: 10px;
    }

    .podcast-desc-mobile {
        color: #363636;
        margin-bottom: 16px;
    }

    @keyframes voiceHorizontal {

        from {
            transform: scaleY(0.9);
        }

        to {
            transform: scaleX(1.15);
        }

    }



    .voice-bar:nth-of-type(2),
    .voice-bar-horizontal:nth-of-type(2) {
        --speed: 1.1s;
        --delay: -0.2s;
    }

    .voice-bar:nth-of-type(3),
    .voice-bar-horizontal:nth-of-type(3) {
        --speed: 1.6s;
        --delay: -0.6s;
    }

    .voice-bar:nth-of-type(4),
    .voice-bar-horizontal:nth-of-type(4) {
        --speed: 0.95s;
        --delay: -0.1s;
    }

    .voice-bar:nth-of-type(6),
    .voice-bar-horizontal:nth-of-type(6) {
        --speed: 1.8s;
        --delay: -0.8s;
    }

    .voice-bar:nth-of-type(7),
    .voice-bar-horizontal:nth-of-type(7) {
        --speed: 1.25s;
        --delay: -0.4s;
    }

    .voice-bar:nth-of-type(8),
    .voice-bar-horizontal:nth-of-type(8) {
        --speed: 1.55s;
        --delay: -0.7s;
    }
</style>


<section class="d-none d-md-flex position-relative">
    <div class="container position-relative">
        <div class="voice-line position-absolute top-50 start-0 w-100 translate-middle-y"></div>

        <div class="position-relative z-1 d-flex align-items-center w-auto justify-content-center gap-xl-4 gap-3">
            <div class="voice-dot light-blue"></div>
            <div class="voice-bar peach" style="height:125px"></div>
            <div class="voice-bar orange" style="height:83px"></div>
            <div class="voice-bar light-blue" style="height:170px"></div>

            <div class="podcast-border">
                <div class="podcast-card linear-background-secondary">
                    <div class="d-flex flex-column flex-lg-row w-auto align-items-center gap-xl-4 gap-3">
                        <img src="./assets/images/2026/podcast-gif.gif" alt="Podcast Gif"
                            class="h-xl-auto flex-shrink-0 podcast-img">

                        <div class="center-widget-content">
                            <h5 class="heading-4 text-white">
                                Inception to <br> Infinity Podcast
                            </h5>

                            <p class="podcast-desc body-text">
                                A dialogue for system builders on
                                <br class="d-none d-xl-block">
                                capital, tech, & governance.
                            </p>

                            <a href="https://podcast.occamsadvisory.com/" target="_blank"
                                class="d-inline-flex align-items-center text-white rounded-pill gap-2 small-btn-icon cta-small"
                                style="background: transparent; border: 1px solid white;">
                                Go to podcast
                                <img src="{{ asset('assets/images/2026/icons/arrow.svg') }}" alt="Arrow Right" class="icon" />
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="voice-bar light-blue" style="height:145px"></div>
            <div class="voice-bar peach" style="height:103px"></div>
            <div class="voice-bar light-blue" style="height:129px"></div>
            <div class="voice-dot orange-2"></div>
        </div>
    </div>
</section>

<!-- Mobile Section -->
<section class="d-flex d-md-none position-relative">
    <div class="container position-relative">
        <div class="voice-line-mobile position-absolute top-0 start-50 translate-middle-x h-100"></div>

        <div class="position-relative z-1 d-flex flex-column align-items-center gap-3">
            <div class="voice-dot light-blue"></div>
            <div class="voice-bar-horizontal light-blue" style="width:160px"></div>

            <div class="podcast-border-mobile">
                <div class="podcast-card-mobile linear-background-secondary">
                    <div class="d-flex flex-sm-row flex-row align-items-center gap-2 w-auto">
                        <img src="./assets/images/2026/podcast-gif.gif" alt="Podcast Gif" class="podcast-img-mobile">

                        <div class="">
                            <h5 class="podcast-title-mobile heading-4">
                                Inception to <br> Infinity Podcast
                            </h5>

                            <p class="podcast-desc-mobile body-text">
                                A dialogue for system builders on capital, tech, & governance.
                            </p>

                            <a href="https://podcast.occamsadvisory.com/" target="_blank"
                                class="d-inline-flex align-items-center text-white rounded-pill gap-2 small-btn-icon cta-small"
                                style="background: transparent; border: 1px solid white;">
                                Go to podcast
                                <img src="{{ asset('assets/images/2026/icons/arrow.svg') }}" alt="Arrow Right" class="icon" />
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="voice-bar-horizontal light-blue" style="width:140px"></div>
            <div class="voice-bar-horizontal peach" style="width:100px"></div>
            <div class="voice-dot orange-2"></div>
        </div>
    </div>
</section>
