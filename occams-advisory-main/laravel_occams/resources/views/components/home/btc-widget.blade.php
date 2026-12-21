<style>
    /* ── Slide wrapper ── */
    .btc-slide-wrap {
        position: relative;
        overflow: hidden;
    }

    /* ── Hero ── */
    .btc-hero {
        background-repeat: no-repeat;
        background-size: 430px 430px;
        background-position: center;
        width: 100%;
        height: 430px;
        overflow: visible;
    }

    .btc-text {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        font-size: 120px;
        font-weight: 700;
        line-height: 1;
        white-space: nowrap;
        z-index: 1;
        background: linear-gradient(90deg, #F36B21 0%, #1758A8 100%);
        background-clip: text;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        opacity: 0.20;
        transition: opacity 0.4s ease-in;
    }

    .btc-content:hover .btc-text {
        opacity: 0.90;
    }

    .btc-left {
        right: calc(50% + 165px);
    }

    .btc-right {
        left: calc(50% + 165px);
    }

    .btc-coin-img {
        width: 240px;
        height: 240px;
        object-fit: contain;
        flex-shrink: 0;
        z-index: 3;
        cursor: pointer;
        transition: transform 0.4s ease-in-out;
    }

    .btc-coin-img:hover {
        transform: scale(1.08);
        box-shadow: 0 438px 123px 0 rgba(0, 0, 0, 0.00), 0 100px 112px 0 rgba(0, 0, 0, 0.03), 0 0px 95px 0 rgba(0, 0, 0, 0.10), 0 70px 70px 0 rgba(0, 0, 0, 0.17), 0 18px 39px 0 rgba(0, 0, 0, 0.20); border-radius: 100%
    }

    /* ── Treasury overlay panel ── */
    .btc-treasury-layer {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        background: #fff;
        transform: translateX(100%);
        transition: transform 0.55s cubic-bezier(0.4, 0, 0.2, 1);
        z-index: 10;
        padding: 20px 0 24px;
    }

    .btc-treasury-layer.is-open {
        transform: translateX(0);
    }

    /* ── Card ── */
    .btc-treasury-card {
        position: relative;
        border-radius: 24px;
        border: 1.5px solid #F5C0A0;
        background: linear-gradient(110deg, #ffffff 0%, #FFE8DC 50%, #FFD0B0 100%);
        padding: 40px 48px 28px;
        overflow: hidden;
    }

    .btc-treasury-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 48%;
        height: 100%;
        background-image: radial-gradient(circle, rgba(243, 107, 33, 0.13) 2px, transparent 2px);
        background-size: 28px 28px;
        pointer-events: none;
    }

    .btc-treasury-inner {
        position: relative;
        z-index: 1;
    }

    /* ── Close button ── */
    .btc-close-btn {
        position: absolute;
        top: 16px;
        right: 16px;
        z-index: 20;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        border: 1.5px solid rgba(0, 0, 0, 0.15);
        background: rgba(255, 255, 255, 0.9);
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        color: #1a1a1a;
        transition: background 0.2s ease, transform 0.2s ease;
    }

    .btc-close-btn:hover {
        background: #fff;
        transform: rotate(90deg);
    }

    /* ── Left column ── */
    .btc-treasury-heading {
        font-size: 44px;
        font-weight: 700;
        line-height: 1.1;
        background: linear-gradient(90deg, #F36B21 0%, #1758A8 100%);
        background-clip: text;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin: 20px 0 14px;
    }

    .btc-treasury-sub {
        color: #555;
        font-size: 16px;
        max-width: 300px;
        margin: 0;
        line-height: 1.55;
    }

    .btc-coin {
        display: block;
        max-width: 110px;
        width: 100%;
        height: auto;
        filter: drop-shadow(0 8px 18px rgba(0, 0, 0, 0.12));
        animation: btc-float 6s ease-in-out infinite;
        transition: transform 300ms ease, filter 300ms ease;
    }

    .btc-coin:hover {
        transform: translateY(-4px) scale(1.03);
        filter: drop-shadow(0 14px 28px rgba(0, 0, 0, 0.16));
    }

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

    @media (prefers-reduced-motion: reduce) {
        .btc-coin {
            animation: none;
        }
    }

    /* ── Right column ── */
    .btc-treasury-value {
        /* font-size: 80px;
        font-weight: 800;
        line-height: 1;
        background: linear-gradient(90deg, #F36B21 0%, #1758A8 100%);
        background-clip: text;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent; */
        margin-bottom: 6px;
    }

    .btc-treasury-value-label {
        color: #555;
        font-size: 15px;
        margin-bottom: 28px;
    }

    .bitcoin-inner-box-price {
        margin-bottom: 28px;
        padding-left: 12px;
        border-left: 4px solid #F16A21;
    }

    .bitcoin-inner-box-price h6 {
        color: #1a1a1a;
        margin-bottom: 4px;
        font-weight: 700;
    }

    .bitcoin-inner-box-price p {
        color: #666;
        margin: 0;
        font-size: 14px;
    }

    .btc-disclaimer {
        color: #888;
        font-size: 0.8rem;
        margin-top: 4px;
        padding-top: 16px;
        border-top: 1px solid rgba(0, 0, 0, 0.08);
    }

    @media (min-width: 992px) and (max-width: 1400px) {
        .btc-text {
            font-size: 70px;
        }

        .login-btn-cta {
            padding: 14px 18px 14px 22px !important;
        }
        .book-a-free p {
            padding: 0px !important;
        }
    }

    /* ── Tablet (768px – 991px) ── */
    @media (min-width: 768px) and (max-width: 991px) {
        .btc-hero {
            height: 340px;
            background-size: 340px 340px;
        }

        .btc-text {
            font-size: 50px;
        }

        .btc-left {
            right: calc(50% + 140px);
        }

        .btc-right {
            left: calc(50% + 125px);
        }

        .btc-coin-img {
            width: 200px;
            height: 200px;
        }

        .btc-treasury-card {
            padding: 32px 32px 24px;
        }

        .btc-treasury-heading {
            font-size: 36px;
        }

        .btc-treasury-value {
            font-size: 64px;
        }
         .book-a-free p {
            padding: 0px !important;
        }
    }

    /* ── Mobile (≤ 767px) ── */
    @media (max-width: 767px) {
        .btc-hero {
            height: auto;
            min-height: 320px;
            background-size: 200px 200px;
            overflow: hidden;
        }

        .btc-content {
            flex-direction: column !important;
            gap: 12px;
            padding: 32px 0;
        }

        .btc-text {
            position: static;
            transform: none;
            font-size: 44px;
        }

        .btc-left,
        .btc-right {
            position: static;
            left: auto;
            right: auto;
        }

        .btc-coin-img {
            width: 150px;
            height: 150px;
        }

        .btc-treasury-layer {
            padding: 16px 0 20px;
        }

        .btc-treasury-card {
            padding: 28px 20px 20px;
            border-radius: 18px;
        }

        .btc-treasury-heading {
            font-size: 28px;
            margin: 14px 0 10px;
        }

        .btc-treasury-sub {
            font-size: 14px;
            max-width: 100%;
        }

        .btc-treasury-value {
            font-size: 52px;
        }

        .btc-treasury-value-label {
            font-size: 13px;
            margin-bottom: 20px;
        }

        .bitcoin-inner-box-price {
            margin-bottom: 20px;
        }
    }
</style>


<div class="btc-slide-wrap" id="btcSlideWrap">

    {{-- Hero layer --}}
    <div class="btc-hero-layer">
        <div class="container">
            <section class="btc-hero position-relative mx-auto"
                style="background-image: url('./assets/images/2026/bitcoin-bg.png');">
                <div class="btc-content h-100 d-flex align-items-center justify-content-center position-relative">
                    <h2 class="btc-text btc-left mb-0">Bitcoin</h2>
                    <img src="./assets/images/2026/bitcoin.png" alt="Bitcoin" class="btc-coin-img position-relative" />
                    <h2 class="btc-text btc-right mb-0">Treasury</h2>
                </div>
            </section>
            <div class="text-center pt-5">
                <h1 class="body-text">For founders, family offices, and corporate treasuries that view Bitcoin as a
                    strategic reserve
                    asset, Custody architecture, and Capital stack engineering. </h1>
            </div>
        </div>
    </div>

    {{-- Treasury panel — slides in from right --}}
    <div class="btc-treasury-layer" id="treasury" data-btc-held="14.65">

        <div class="container">
            <div class="row">
                <div class="btc-treasury-card">
                    <button class="btc-close-btn" id="btcCloseBtn" aria-label="Close treasury">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                    <div class="btc-treasury-inner">
                        <div class="row align-items-center">

                            {{-- Left column --}}
                            <div class="col-lg-5 col-md-12 mb-4 mb-lg-0">
                                <img class="btc-coin" src="./assets/images/bitcoin-image.webp" alt="bitcoin">
                                <h2 class="btc-treasury-heading">Bitcoin Treasury</h2>
                                <p class="btc-treasury-sub">Our bitcoins are held in a fault tolerant
                                    multi-institutional
                                    custody.</p>
                            </div>

                            {{-- Right column --}}
                            <div class="col-lg-7 col-md-12">
                                <div>
                                    <h1 class="btc-treasury-value extra-large-font">
                                        <span class="new-color " id="marketValue">$—</span>
                                    </h1>
                                    <p class="btc-treasury-value-label">Bitcoin Treasury (USD Value)</p>
                                </div>

                                <div class="row">
                                    <div class="col-6">
                                        <div class="bitcoin-inner-box-price">
                                            <h6 id="btcPrice" class="heading-2">$—</h6>
                                            <p>BTC/USD</p>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="bitcoin-inner-box-price">
                                            <h6 class="heading-2">$106,559.95</h6>
                                            <p>Avg. Acquisition Price</p>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="bitcoin-inner-box-price">
                                            <h6 id="btcHeld" class="heading-2">14.65 BTC</h6>
                                            <p>BTC Held</p>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="bitcoin-inner-box-price">
                                            <h6 class="heading-2">5%</h6>
                                            <p>of our free cash flow</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <p class="btc-disclaimer">Disclaimer: All figures are in USD. Not investment, tax, or legal
                            advice;
                            no offer or solicitation of
                            securities. BTC holdings shown may lag actual purchases by few weeks.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div><!-- /#btcSlideWrap -->


<script>
    (function() {
        const wrap = document.getElementById('btcSlideWrap');
        const treasury = document.getElementById('treasury');
        const heroLayer = wrap.querySelector('.btc-hero-layer');
        const coinImg = wrap.querySelector('.btc-coin-img');
        const closeBtn = document.getElementById('btcCloseBtn');

        function openTreasury() {
            const heroH = heroLayer.offsetHeight;
            const targetH = Math.max(heroH, treasury.scrollHeight);

            wrap.style.height = heroH + 'px';
            wrap.offsetHeight;
            wrap.style.transition = 'height 0.55s cubic-bezier(0.4, 0, 0.2, 1)';
            wrap.style.height = targetH + 'px';
            treasury.classList.add('is-open');
        }

        function closeTreasury() {
            const heroH = heroLayer.offsetHeight;
            treasury.classList.remove('is-open');
            wrap.style.transition = 'height 0.55s cubic-bezier(0.4, 0, 0.2, 1)';
            wrap.style.height = heroH + 'px';
            setTimeout(function() {
                wrap.style.height = '';
                wrap.style.transition = '';
            }, 600);
        }

        coinImg.addEventListener('click', openTreasury);
        closeBtn.addEventListener('click', closeTreasury);
    })();
</script>

<script>
    (function() {
        const ENDPOINTS = [
            'https://api.coingecko.com/api/v3/simple/price?ids=bitcoin&vs_currencies=usd',
            'https://api.coinbase.com/v2/prices/BTC-USD/spot'
        ];

        const elMarketValue = document.getElementById('marketValue');
        const elBtcPrice = document.getElementById('btcPrice');
        const elTreasury = document.getElementById('treasury');
        const elBtcHeld = document.getElementById('btcHeld');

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

        function formatUSDAbbrev(n) {
            if (n >= 1_000_000_000) return (n / 1_000_000_000).toFixed(2).replace(/\.00$/, '') + 'B';
            if (n >= 1_000_000) return (n / 1_000_000).toFixed(2).replace(/\.00$/, '') + 'MM';
            return formatUSD(n);
        }

        async function fetchPrice() {
            for (const url of ENDPOINTS) {
                try {
                    const res = await fetch(url, {
                        cache: 'no-store'
                    });
                    if (!res.ok) continue;
                    const data = await res.json();
                    if (data?.bitcoin?.usd) return parseFloat(data.bitcoin.usd);
                    if (data?.data?.amount) return parseFloat(data.data.amount);
                } catch (_) {
                    /* try next */
                }
            }
            throw new Error('All price endpoints failed');
        }

        async function updateTreasury() {
            try {
                const price = await fetchPrice();
                const held = getHeldBTC();
                const value = price * held;
                if (elBtcPrice) elBtcPrice.textContent = formatUSD(price);
                if (elMarketValue) elMarketValue.textContent = '$' + formatUSDAbbrev(value).replace(/^\$/, '');
            } catch (err) {
                console.error(err);
                if (elMarketValue) elMarketValue.textContent = '$—';
                if (elBtcPrice) elBtcPrice.textContent = '$—';
            }
        }

        updateTreasury();
        setInterval(updateTreasury, 30 * 1000);
    })();
</script>
