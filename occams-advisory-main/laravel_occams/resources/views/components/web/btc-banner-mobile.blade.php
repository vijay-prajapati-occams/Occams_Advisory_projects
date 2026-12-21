<style>
    .btc-banner-small {
        display: flex;
        justify-content: space-evenly;
        align-items: center;
        border-radius: 1.125rem;
        background: rgba(0, 0, 0, 0.35);
        border: 1px solid rgba(255, 255, 255, 0.18);
        backdrop-filter: blur(14px) saturate(140%);
        padding: 15px 10px 15px 0px;
    }

    .btc-banner-small span {
        color: #F16A21;
        font-family: Inter;
        font-size: 1.625rem;
        font-weight: 600;
        line-height: normal;
    }

    @media all and (max-width: 768px) {
        .btc-banner-small-outer {
            position: absolute;
            bottom: 14% !important;
            left: 3%;
        }

        .btc-banner-small span {
            font-size: 1.25rem;
        }
         .btc-banner-small{
             padding: 0px 10px 0px 0px;
             gap: 15px;
         }
    }

    .btc-banner-small-outer {
        position: absolute;
        bottom: 3%;
    }
</style>



<div class="container d-lg-none relative">
    <div class="row">
        <div class="col-auto col-md-6 btc-banner-small-outer">
            <a href="#treasury">
                <div class="btc-banner-small">
                    <img src="./assets/images/btc-small-icon.webp" alt="">
                    <span>Our Bitcoin <br> Treasury</span>
                    <img style="height: 40px" src="./assets/images/arrow-down.png" alt="down arrow">
                </div>
            </a>
        </div>
    </div>
</div>
