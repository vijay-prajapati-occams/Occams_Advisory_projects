<style>
    .bitcoin-banner-section {
        background: linear-gradient(0deg, #FFE8DC 0%, #FFE8DC 100%), #FFF;
        padding: 50px 0px 40px 0px;

    }

    .bitcoin-banner-section p {
        padding-bottom: 0px;
        margin-bottom: 0px;
    }

    .bitcoin-banner-section h6 {
        padding-bottom: 0px;
        margin-bottom: 0px;
    }

    .bitcoin-inner-box-space {
        padding: 15px 0px 0px 0px;
    }

    .bitcoin-inner-box-price {
        margin-bottom: 40px;
        padding-left: 10px;
        border-left: 4px solid #F16A21;
    }

    .bitcoin-inner-box-price p {
        color: #2C3847
    }

    .bitcoin-inner-box-space p {
        color: #707070;
    }

    .desclaimer-bitcoin p {
        color: #707070;
        font-size: 0.87rem;
    }

    .bitcoin-treasury-box p {
        padding-right: 350px;
    }

    .btc-coin {
        display: block;
        max-width: 120px;
        width: 100%;
        height: auto;
        will-change: transform, filter;
        filter: drop-shadow(0 8px 18px rgba(0, 0, 0, 0.12));
        animation: btc-float 6s ease-in-out infinite;
        transition: transform 300ms ease, filter 300ms ease;
    }

    .btc-coin:hover {
        transform: translateY(-4px) scale(1.03);
        filter: drop-shadow(0 14px 28px rgba(0, 0, 0, 0.16));
    }

    /* gentle float */
    @keyframes btc-float {
        0% {
            transform: translateY(0) rotate(0deg);
        }

        50% {
            transform: translateY(-10px) rotate(1.2deg);
        }

        100% {
            transform: translateY(0) rotate(0deg);
        }
    }

    /* respect reduced motion */
    @media (prefers-reduced-motion: reduce) {
        .btc-coin {
            animation: none;
        }
    }
</style>


<section id="treasury" class="" data-btc-held="14.65">
    <div class="container">
        <div class="row bitcoin-inner-box-space bitcoin-banner-section">
            <div class="col-lg-7 col-md-12 d-flex align-items-center">
                <div class="bitcoin-treasury-box">
                    <img class="btc-coin" src="./assets/images/bitcoin-image.webp" alt="bitcoin">
                    <h2 class="heading-1-bold ">
                        <span class="new-color">Our Bitcoin Treasury</span>
                    </h2>
                    <p class="subheadline_medium">Our bitcoins are held in a fault tolerant multi-institutional custody.
                    </p>
                </div>
            </div>

            <div class="col-lg-5 btc-coin-mobile-sapce">
                <div>
                    <div class="mb-4">

                        <h1 class="extra-large-font">
                            <span id="marketValue" class="new-color">$—</span>
                        </h1>
                        <p class="body-text-1">Bitcoin Treasury (USD Value)</p>
                    </div>

                    <div class="row">
                        <div class="col-lg-6 col-md-6">
                            <div class="bitcoin-inner-box-price">

                                <h6 id="btcPrice" class="heading-2">$—</h6>
                                <p class="body-text-1">BTC/USD</p>
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6">
                            <div class="bitcoin-inner-box-price">
                                <h6 class="heading-2">$106,559.95</h6>
                                <p class="body-text-1">Avg. Acquisition Price</p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-6 col-md-6">
                            <div class="bitcoin-inner-box-price">
                                <h6 id="btcHeld" class="heading-2">14.65 BTC</h6>
                                <p class="body-text-1">BTC Held</p>
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6">
                            <div class="bitcoin-inner-box-price">
                                <h6 class="heading-2">5%</h6>
                                <p class="body-text-1">of our free cash flow</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12 desclaimer-bitcoin">
                <p>Disclaimer: All figures are in USD. Not investment, tax, or legal advice; no offer or solicitation of
                    securities. BTC holdings shown may lag actual purchases by few weeks.</p>
            </div>
        </div>
    </div>
</section>



<script>
    (function() {
        // Primary: CoinGecko (no key). Fallback: Coinbase spot.
        const ENDPOINTS = [
            'https://api.coingecko.com/api/v3/simple/price?ids=bitcoin&vs_currencies=usd',
            'https://api.coinbase.com/v2/prices/BTC-USD/spot'
        ];

        const elMarketValue = document.getElementById('marketValue');
        const elBtcPrice = document.getElementById('btcPrice');
        const elTreasury = document.getElementById('treasury');
        const elBtcHeld = document.getElementById('btcHeld');

        // Read holdings (fallback to text if data attribute missing)
        function getHeldBTC() {
            const fromData = parseFloat(elTreasury?.dataset?.btcHeld || '');
            if (!isNaN(fromData)) return fromData;

            const text = (elBtcHeld?.textContent || '').replace(/[^\d.]/g, '');
            const fromText = parseFloat(text);
            return isNaN(fromText) ? 0 : fromText;
        }

        function formatUSD(n) {
            return new Intl.NumberFormat('en-US', {
                style: 'currency',
                currency: 'USD',
                maximumFractionDigits: 2
            }).format(n);
        }

        // For the big headline: $1.25MM style for millions, else regular USD
        function formatUSDAbbrev(n) {
            if (n >= 1_000_000_000) return (n / 1_000_000_000).toFixed(2).replace(/\.00$/, '') + 'B';
            if (n >= 1_000_000) return (n / 1_000_000).toFixed(2).replace(/\.00$/, '') + 'MM';
            return formatUSD(n);
        }

        async function fetchPrice() {
            // Try endpoints in order; return first success
            for (const url of ENDPOINTS) {
                try {
                    const res = await fetch(url, {
                        cache: 'no-store'
                    });
                    if (!res.ok) continue;

                    const data = await res.json();
                    if (data?.bitcoin?.usd) return parseFloat(data.bitcoin.usd); // CoinGecko
                    if (data?.data?.amount) return parseFloat(data.data.amount); // Coinbase
                } catch (_) {
                    /* try next */
                }
            }
            throw new Error('All price endpoints failed');
        }

        async function updateTreasury() {
            try {
                const price = await fetchPrice(); // USD per BTC
                const held = getHeldBTC(); // BTC
                const value = price * held; // USD

                if (elBtcPrice) elBtcPrice.textContent = formatUSD(price);
                if (elMarketValue) elMarketValue.textContent = '$' + formatUSDAbbrev(value).replace(/^\$/, '');
            } catch (err) {
                console.error(err);
                if (elMarketValue) elMarketValue.textContent = '$—';
                if (elBtcPrice) elBtcPrice.textContent = '$—';
            }
        }

        // Initial load and refresh every 60s
        updateTreasury();
        setInterval(updateTreasury, 30 * 1000);
    })();
</script>
