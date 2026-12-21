<style>
    .bitcoin-banner-update-box {
        display: flex;
        flex-direction: column;
        justify-content: space-around;
    }

    .bitcoin-banner-update-border {
        gap: 15px;
        border-right: 1px solid #fff;
        padding-right: 22px;
        padding-left: 22px;
    }

    .bitcoin-banner-update-border:last-child {
        border-right: 0;
        /* padding-right: 0; */
    }

    .bitcoin-banner-slider {
        margin-bottom: 0px !important;
    }

    .bitcoin-banner-slider .slick-slide {
        margin-left: 0px !important;
    }

    .btc-banner-inner-heading-orange {
        font-size: 1.37rem;
        color: #F16A21;
        line-height: normal;
    }

    .btc-banner-inner-small-heading {
        margin-bottom: 0;
        font-size: 0.87rem;
        line-height: 1.62rem;
    }

    .btc-banner-large-title {
        font-size: 1.37rem;
        line-height: normal;
        color: #fff;
        margin-bottom: 0;
    }

    .btc-banner-small-title {
        color: #FFF;
        font-family: Inter;
        font-size: 0.75rem;
        font-weight: 400;
        margin-bottom: 0;
    }

    .btc-mega-colletion-title {
        font-size: 2rem;
        color: #F16A21;
        line-height: normal;
        margin-bottom: 0;
    }

    .btc-mega-collection-text {
        margin-bottom: 0;
        font-size: 0.75rem;
        line-height: normal;
        color: #fff;
    }

    .glass-effect-banner {
        background: rgba(0, 0, 0, 0.35);
        border-radius: 30px;
        padding: 17px 20px 13px 40px;
        gap: 15px;
        backdrop-filter: blur(14px) saturate(140%);
        -webkit-backdrop-filter: blur(14px) saturate(140%);
        border: 1px solid rgba(255, 255, 255, 0.18);
    }

    @supports not ((backdrop-filter: blur(1px))) {
        .glass-effect-banner {
            background: rgba(0, 0, 0, 0.75);
        }
    }


    @media only screen and (max-width:1520px) {
        .glass-effect-banner {
            padding: 17px 20px 13px 0px !important;
        }

        .btc-banner-large-title {
            font-size: 1rem !important;
        }

        .btc-mega-colletion-title {
            font-size: 1.8rem !important;
        }

        .btc-mega-collection-text {
            font-size: 12px !important;
        }

        .bitcoin-banner-update-border {
            padding-right: 16px !important;
            padding-left: 16px !important;
        }

        .btc-banner-small-title {
            font-size: 12px !important;
        }
    }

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

    /* Hide all slides before Slick initializes */
    .bitcoin-banner-slider {
        display: none;
    }

    /* Show them once Slick is initialized */
    .bitcoin-banner-slider.slick-initialized {
        display: flex;
    }

    .bitcoin-banner-slider .slick-slide{
        min-height: 100px !important;
    }

</style>

<!-- source of truth for holdings -->
<div class="container d-done d-md-none d-lg-block  mb-6">
    <div class="row " style="position: absolute; bottom:20px;">
        <div class="col-lg-7 d-flex align-items-center glass-effect-banner">
            <div id="banner-treasury" data-btc-held="14.65" hidden></div>
            <img style="height:80px;" src="https://www.occamsadvisory.com/assets/images/bitcoin-image.webp"
                alt="bitcoin image">
            <div class=" bitcoin-banner-slider">

                <div class="d-flex align-items-center ">

                    <div>
                        <h1 class="btc-banner-inner-heading-orange">Occams Bitcoin
                            Treasury</h1>
                        <p class="text-white btc-banner-inner-small-heading">
                            Our bitcoins are held in a fault tolerant multi-institutional custody.
                        </p>
                    </div>
                </div>


                <div class="d-flex align-items-center ">
                    <div class="d-flex align-items-center bitcoin-banner-update-border" style="gap:15px;">
                        <div>
                            <h1 class="btc-mega-colletion-title" id="total-bitcoin-amount-holding">$1.46MM</h1>
                            <p class="btc-mega-collection-text">Bitcoin Treasury (USD Value)</p>
                        </div>
                    </div>

                    <div class="bitcoin-banner-update-box bitcoin-banner-update-border">
                        <h1 class="btc-banner-large-title" id="btc-price-current" style="">$112,565.60</h1>
                        <p class="btc-banner-small-title">BTC/USD</p>
                    </div>

                    <div class="bitcoin-banner-update-box bitcoin-banner-update-border">
                        <h1 class="btc-banner-large-title" id="average-btc-price-banne">$106,559.95</h1>
                        <p class="btc-banner-small-title">Avg. cost/BTC</p>
                    </div>

                    <div class="bitcoin-banner-update-box d-flex align-middle " style="gap:15px; padding-left: 22px;">
                        <h1 class="btc-banner-large-title" id="personal-btc-holding">14.65 BTC</h1>
                        <p class="btc-banner-small-title">BTC Balance</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>





<!-- BTC poller -->
<script>
    (function() {
        if (window.__btcPollerStarted) return;
        window.__btcPollerStarted = true;

        const ENDPOINTS = [
            'https://api.coingecko.com/api/v3/simple/price?ids=bitcoin&vs_currencies=usd',
            'https://api.coinbase.com/v2/prices/BTC-USD/spot',
        ];
        const REFRESH_MS = 30_000;
        const AVG_COST_PER_BTC_USD = 102995;

        // Banner elements
        const elBannerTotalUsd = document.getElementById('total-bitcoin-amount-holding');
        const elBannerPrice = document.getElementById('btc-price-current');
        const elBannerAvg = document.getElementById('average-btc-price-banner');
        const elBannerHeld = document.getElementById('personal-btc-holding');

        // Source of truth for holdings
        const elTreasury = document.getElementById('banner-treasury');

        function getHeldBTC() {
            const fromData = parseFloat(elTreasury?.dataset?.btcHeld || '');
            if (!Number.isNaN(fromData) && fromData > 0) return fromData;

            const fromBanner = parseFloat((elBannerHeld?.textContent || '').replace(/[^\d.]/g, ''));
            if (!Number.isNaN(fromBanner) && fromBanner > 0) return fromBanner;

            return 0;
        }

        function formatUSD(n) {
            return new Intl.NumberFormat('en-US', {
                style: 'currency',
                currency: 'USD',
                maximumFractionDigits: 2,
            }).format(n);
        }

        function formatUSDAbbrev(n) {
            if (n >= 1_000_000_000) return (n / 1_000_000_000).toFixed(2).replace(/\.00$/, '') + 'B';
            if (n >= 1_000_000) return (n / 1_000_000).toFixed(2).replace(/\.00$/, '') + 'MM';
            return formatUSD(n);
        }

        async function fetchPriceOnce() {
            for (const url of ENDPOINTS) {
                try {
                    const res = await fetch(url, {
                        cache: 'no-store'
                    });
                    if (!res.ok) continue;
                    const data = await res.json();
                    if (data?.bitcoin?.usd) return parseFloat(data.bitcoin.usd); // CoinGecko
                    if (data?.data?.amount) return parseFloat(data.data.amount); // Coinbase
                } catch {
                    /* try next */
                }
            }
            throw new Error('All price endpoints failed');
        }

        function updateUI(priceUSD, heldBTC) {
            const totalUSD = priceUSD * heldBTC;

            if (elBannerPrice) elBannerPrice.textContent = formatUSD(priceUSD);
            if (elBannerTotalUsd) elBannerTotalUsd.textContent = formatUSDAbbrev(totalUSD);
            if (elBannerHeld) elBannerHeld.textContent = `${heldBTC.toFixed(3)} BTC`;
            if (elBannerAvg) elBannerAvg.textContent = formatUSD(AVG_COST_PER_BTC_USD);
        }

        async function tick() {
            try {
                const [priceUSD, heldBTC] = await Promise.all([fetchPriceOnce(), getHeldBTC()]);
                window.BTC_PRICE_USD = priceUSD;
                window.BTC_HELD = heldBTC;

                updateUI(priceUSD, heldBTC);

                document.dispatchEvent(new CustomEvent('btc:update', {
                    detail: {
                        priceUSD,
                        heldBTC,
                        totalUSD: priceUSD * heldBTC
                    },
                }));
            } catch (err) {
                console.error(err);
                if (elBannerPrice) elBannerPrice.textContent = '$—';
                if (elBannerTotalUsd) elBannerTotalUsd.textContent = '—';
            }
        }

        tick();
        setInterval(tick, REFRESH_MS);
    })();
</script>
