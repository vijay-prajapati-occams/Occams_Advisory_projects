<style>
    .first_stop {
        margin: 0px 40px;
        /* background-color: yellow; */
    }

    .second_stop {
        margin: 0px 30px;
        /* background-color: rgb(14, 67, 136); */
    }

    .third_stop {
        margin: 0px 20px;
        /* background-color: rgb(255, 0, 221); */
    }

    .fourth_stop {
        margin: 0px 10px;
        /* background-color: rgb(0, 140, 255); */
    }


    .section__blocks {
        position: relative;
    }

    .second img {
        height: 500px !important;
    }

    .num__item.active {
        /* background-color: rgba(31, 41, 51, 0.5); */
        color: #ff6a00;
    }


    .container-medium {
        flex-direction: column;
        padding-left: 3em;
        padding-right: 3em;
        display: flex;
    }

    .container-medium.relative {
        position: relative;
    }

    .container-medium.relative.nav {
        padding-left: 0;
        padding-right: 0;
    }

    .color__blocks-wrap {
        position: relative;
    }

    .num__item {
        color: var(--darkest);
        border-radius: 100%;
        justify-content: center;
        align-items: center;
        width: 30px;
        height: 30px;
        display: flex;
    }

    .num__nav {
        z-index: 11;
        grid-column-gap: 16px;
        grid-row-gap: 16px;
        grid-template-rows: auto auto auto;
        grid-template-columns: 1fr;
        grid-auto-columns: 1fr;
        height: 120px;
        margin-left: 1em;
        display: grid;
        position: -webkit-sticky;
        position: sticky;
        top: 50%;
        bottom: 0%;
        left: 0%;
        right: auto;
    }

    .num__item.w--current {
        background-color: rgba(31, 41, 51, .1);
    }

    .block__wrap {
        /* background-color: #dfd1f4; */
        border-radius: 2.5em;
        flex-direction: column;
        justify-content: space-between;
        align-items: center;
        height: auto;
        margin-bottom: 1rem;
        /* padding-top: 3em;
        padding-left: 6em;
        padding-right: 6em; */
        display: flex;
        position: -webkit-sticky;
        position: sticky;
        top: 120px;
        overflow: hidden;
    }



    .block__wrap.second {
        /* background-color: #dfd177; */
        border-radius: 2em;
        justify-content: center;
        /* padding-top: 6em;
        padding-bottom: 6em; */
        top: 140px;
    }

    .block__wrap.third {
        /* background-color: #ddd1f4; */
        border-radius: 2em;
        justify-content: center;
        height: auto;
        /* padding-top: 8em;
        padding-bottom: 6em; */
        top: 160px;
    }

    .block__wrap.forth {
        /* background-color: #ccc; */
        border-radius: 2em;
        justify-content: center;
        height: auto;
        /* padding-top: 8em;
        padding-bottom: 6em; */
        top: 180px;
    }

    .block__wrap.first {
        border-radius: 2em;
    }

    .block__title {
        justify-content: center;
        width: 80%;
        margin-top: 3em;
        margin-bottom: 4em;
        display: flex;
    }

    .block__parent {
        flex-direction: row;
        justify-content: space-between;
        align-items: center;
        display: flex;
    }

    .block__parent.second {
        align-items: center;
    }

    .block__parent.first {
        align-items: flex-start;
    }

    .block__child {
        width: auto;
    }

    .block__child.text {
        width: 30%;
    }

    .block__child.image {
        border-radius: 2.25em 2.25em 0 0;
        flex-direction: row;
        align-items: flex-start;
        width: 60%;
        display: flex;
        position: relative;
        top: 6em;
        overflow: hidden;
    }

    .block__child.img-half-r {
        border-radius: 2.25em 2.25em 0 0;
        width: 65%;
        overflow: hidden;
    }

    .block__child.image-first {
        border-radius: 2.25em 2.25em 0 0;
        flex-direction: row;
        align-items: flex-start;
        width: 60%;
        display: flex;
        overflow: hidden;
    }

    .content-headings__wrapper {
        margin-bottom: 2em;
    }

    .content-headings__wrapper.top-margin {
        margin-top: 3.5em;
    }

    .p-body {
        font-size: 16px;
        font-weight: 400;
    }

    .p-body.bold {
        font-weight: 600;
    }

    .p-body.text-opacity {
        opacity: .6;
    }

    .block__img {
        width: 50vw;
        position: relative;
    }

    .h2.js-split-hero {
        flex-direction: column;
    }

    .h2.small-on-m {
        margin-top: -20px;
        margin-bottom: .4em;
    }

    .num__nav-wrapper {
        height: 100%;
        padding-top: 20em;
        padding-bottom: 20em;
        position: absolute;
    }

    .bsgi-left ul {
        list-style: none;
    }


    /* new  */

    .service-slider-card {
        position: sticky;
        top: 100px;
    }

    .service-slider-card__inner {
        will-change: transform;
        /* background: white; */
        border-radius: 2.5rem;
        display: flex;
        justify-content: space-evenly;
        overflow: hidden;
        /* box-shadow: 0 25px 50px -12px hsla(265.3, 20%, 10%, 35%); */
        transform-origin: center top;
    }

    .service-slider-cards {
        width: 100%;
        max-width: 100%;
        margin: 0 auto;
        display: grid;
        grid-template-rows: repeat(var(--cards-count), var(--card-height));
        gap: 40px 0;
    }

    .card__image-container {
        display: flex;
        width: 40%;
        flex-shrink: 0;
    }

    .card__image {
        width: 100%;
        height: 600px;
        object-fit: cover;
        aspect-ratio: 1;
    }

    .card__content {
        padding: 40px 30px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .card__title {
        /* padding: 0;
        margin: 0;
        font-size: 60px;
        font-weight: 600;
        color: #16263a; */
        /* font-weight: 600; */
        letter-spacing: 10px;
    }

    .card__description {
        line-height: 1.4;
        font-size: 24px;
        color: #16263a;
    }

    .space {
        height: 90vh;
    }

    .space--small {
        height: 40vh;
    }

    :root {
        --card-height: 600px;
    }

    @media (max-width: 600px) {
        .card__inner {
            flex-direction: column;
        }

        .card__image-container {
            width: 100%;
        }

        .card__image {
            aspect-ratio: 16 / 9;
        }

        /* .card__title {
            font-size: 32px;
        } */

        .card__description {
            font-size: 16px;
        }

        .card__content {
            padding: 30px 20px;
        }
    }

    .card__content ul {
        padding-left: 18px;
    }
</style>



{{-- new design  --}}


<div class="container d-none d-sm-none d-md-none d-lg-block">
    <div class="row">
        <div class="col-lg-12">
            <div class="service-slider-cards">
                {{-- first card  --}}

                <div class="service-slider-card" data-index="0">
                    <div class="service-slider-card__inner bsgi-left" style="background: #E7E7E7;">

                        <div class="card__content">
                            <h1 class="card__title larger-title larger-title">BSGI</h1>
                            <h2 class="heading-4">
                                <a href="{{ url('business-services-growth-incubation') }}" target="_blank">Business
                                    Services & Growth Incubation</a>
                            </h2>

                            <ul>
                                <li class="list-line body-text-3 "><a
                                        href="{{ url('structuring-incorporation-accounting-advisory') }}"
                                        target="_blank">Structuring, Incorporation & Accounting
                                        Advisory</a></li>
                                <li class="list-line body-text-3 ">
                                    <a href="{{ url('process-efficiency-compliance-tax-planning-filing') }}"
                                        target="_blank">Process Efficiency, Compliance Tax Planning
                                        &amp; Filing</a>
                                </li>

                                <li class="list-line body-text-3 ">
                                    <a href="https://digital.occamsadvisory.com/" target="_blank">Digital<img
                                            src="https://occamsadvisory.com/blog/wp-content/uploads/2025/06/new.gif"
                                            style="width: 50px; height: 50px;"></a>
                                    <span id="lottie-digital"
                                        style="display: inline-block; width: 50px; height: 50px; vertical-align: middle;"></span>
                                </li>

                                <li class="list-line body-text-3 ">
                                    <a href="{{ url('employer-of-record') }}" target="_blank">Employer of Record ( EOR
                                        )</a>
                                </li>

                                <li class="list-line body-text-3 ">
                                    <a href="{{ url('information-technology-services') }}" target="_blank">Information
                                        Technology Services</a>
                                </li>
                            </ul>
                        </div>

                        <div class="card__image-container">
                            <img class="card__image"
                                src="https://occamsadvisory.com/wp-content/uploads/2023/09/bsgi-image.webp"
                                alt="">
                        </div>
                    </div>
                </div>

                {{-- second card  --}}
                <div class="service-slider-card" data-index="0">
                    <div class="service-slider-card__inner bsgi-left" style="background: #DCF5FF;">

                        <div class="card__image-container">
                            <img class="card__image"
                                src="https://occamsadvisory.com/wp-content/uploads/2023/09/ftps-image.webp"
                                alt="">
                        </div>

                        <div class="card__content">
                            <h1 class="card__title larger-title larger-title">FTPS</h1>
                            <h2 class="heading-4"><a href="{{ url('financial-technology-payment-solutions') }}"
                                    target="_blank">Financial Technology & Payment Solutions</a></h2>

                            <ul>
                                <li class="list-line body-text-3 "><a
                                        href="{{ url('merchant-accounts-across-the-globe') }}" target="_blank">Merchant
                                        Accounts Across the Globe</a></li>
                                <li class="list-line body-text-3 "><a
                                        href="{{ url('tailored-payment-solutions-verification-services') }}"
                                        target="_blank">Tailored Payment Solutions & Verification
                                        Services</a></li>
                                <li class="list-line body-text-3 "><a
                                        href="{{ url('customized-payment-risk-management-analytics') }}"
                                        target="_blank ">Customized Payment Risk Management &
                                        Analytics</a></li>
                                <li class="list-line body-text-3 "><a href="{{ url('proprietary-fintech-platform') }}"
                                        target="_blank">Proprietary Fintech Platform</a></li>
                            </ul>
                        </div>

                    </div>
                </div>

                {{-- third card  --}}
                <div class="service-slider-card" data-index="0" style="filter: brightness(1) !important;">
                    <div class="service-slider-card__inner bsgi-left" style="background: #FFE8DC;">

                        <div class="card__content">
                            <h1 class="card__title larger-title larger-title">CMIB</h1>
                            <h2 class="heading-4"><a href="{{ url('capital-markets-investment-banking') }}"
                                    target="_blank">Capital
                                    Markets & Investment Banking</a></h2>

                            <ul>
                                <li class="list-line body-text-3 "><a
                                        href="{{ url('capital-raising-to-promote-growth') }}" target="_blank">Capital
                                        Raising to Promote Growth</a></li>
                                <li class="list-line body-text-3 "><a
                                        href="{{ url('financial-advisory-and-transaction-integration') }}"
                                        target="_blank">Financial Advisory &amp; Transaction
                                        Integration</a></li>
                                <li class="list-line body-text-3 "><a href="{{ url('sell-side-ma') }}"
                                        target="_blank">Sell-side
                                        Mergers &amp; Acquisitions</a></li>
                                <li class="list-line body-text-3 "><a href="{{ url('buy-side-ma') }}"
                                        target="_blank">Buy-side
                                        Mergers &amp; Acquisitions</a></li>
                                <li class="list-line body-text-3 " style="border-bottom: none;"><a
                                        href="{{ url('decision-science-risk-assurance') }}" target="_blank">Decision
                                        Science &amp; Risk
                                        Assurance</a></li>
                            </ul>
                        </div>

                        <div class="card__image-container">
                            <img class="card__image"
                                src="https://occamsadvisory.com/wp-content/uploads/2023/09/cmbi-image.webp"
                                alt="" style="-webkit-transform: scaleX(-1); transform: scaleX(-1)">
                        </div>
                    </div>
                </div>

                {{-- fourth card  --}}

                <div class="service-slider-card" data-index="0">
                    <div class="service-slider-card__inner bsgi-left" style="background: #EDEDED;">
                        <div class="card__image-container" style="width: 43%;">
                            <img class="card__image"
                                src="https://occamsadvisory.com/wp-content/uploads/2023/09/tax-credit-imag.webp"
                                alt="">
                        </div>
                        <div class="card__content">
                            <h1 class="card__title larger-title larger-title">TC</h1>
                            <h2 class="heading-4">
                                <a href="{{ url('tax-credits') }}" target="_blank">Tax Credits</a>
                            </h2>

                            <ul>
                                <li class="list-line body-text-3 "><a
                                        href="{{ url('employee-retention-tax-credits') }}" target="_blank">Employee
                                        Retention Credit (ERC)</a></li>
                                {{-- <ul>
                                    <li class="nav_dot body-text-3 "><a href="{{ url('audit-advisory') }}"
                                            target="_blank">Audit
                                            Advisory</a></li>
                                    <li class="nav_dot body-text-3 "><a href="https://occamsadvisory.com/blog/news/"
                                            target="_blank">News</a></li>
                                    <li class="nav_dot body-text-3 "><a href="{{ url('faq') }}"
                                            target="_blank">FAQs</a></li>
                                </ul> --}}
                                <li class="list-line body-text-3 "><a href="{{ url('research-and-development') }}"
                                        target="_blank">Research & Development (R&D)</a></li>

                                <li class="list-line body-text-3"><a href="{{ url('tariff-refunds-program') }}"
                                        target="_blank">Tariff Refunds Program (TRP) </a></li>
                            </ul>
                        </div>


                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="spacing d-none d-md-none d-sm-none d-lg-block"></div>


<script src="https://unpkg.com/aatjs/dist/aat.min.js"></script>
<script>
    // This was built using aat.js: https://github.com/TahaSh/aat

    const {
        ScrollObserver,
        valueAtPercentage
    } = aat;

    const cardsContainer = document.querySelector(".service-slider-cards");
    const cards = document.querySelectorAll(".service-slider-card");
    cardsContainer.style.setProperty("--cards-count", cards.length);
    cardsContainer.style.setProperty("--card-height", `${cards[0].clientHeight}px`);
    Array.from(cards).forEach((card, index) => {
        const offsetTop = 10 + index * 20;
        card.style.paddingTop = `${offsetTop}px`;
        if (index === cards.length - 1) {
            return;
        }
        const toScale = 1 - (cards.length - 1 - index) * 0.1;
        const nextCard = cards[index + 1];
        const cardInner = card.querySelector(".service-slider-card__inner");
        ScrollObserver.Element(nextCard, {
            offsetTop,
            offsetBottom: window.innerHeight - card.clientHeight
        }).onScroll(({
            percentageY
        }) => {
            cardInner.style.scale = valueAtPercentage({
                from: 1,
                to: toScale,
                percentage: percentageY
            });
            // cardInner.style.filter = `brightness(${valueAtPercentage({
            //     from: 1,
            //     to: 0.6,
            //     percentage: percentageY
            // })})`;
        });
    });
</script>


<script>
    document.addEventListener('scroll', function() {
        // alert("1")
        const firstSection = document.querySelector('.first');
        const secondSection = document.querySelector('.second');
        const thirdSection = document.querySelector('.third');

        function handleScroll() {
            const scrollPosition = window.scrollY;

            if (scrollPosition > 50) {
                firstSection.classList.add('first_stop');
                secondSection.classList.add('second_stop');
                thirdSection.classList.add('third_stop');

            } else {
                firstSection.classList.remove('first_stop');
                secondSection.classList.remove('second_stop')
                secondSection.classList.remove('third_stop')
            }
        }


        function debounce(func, wait) {
            let timeout;
            return function(...args) {
                clearTimeout(timeout);
                timeout = setTimeout(() => func.apply(this, args), wait);
            };
        }


        window.addEventListener('scroll', debounce(handleScroll, 100));
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sections = document.querySelectorAll('.block__wrap'); // Select all the slider sections
        const navItems = document.querySelectorAll('.num__item'); // Select all the navigation items

        // Function to remove 'active' class from all nav items
        function removeActiveClasses() {
            navItems.forEach(item => item.classList.remove('active'));
        }

        // Intersection Observer setup
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    removeActiveClasses();
                    const index = Array.from(sections).indexOf(entry
                        .target); // Get the index of the intersecting section
                    navItems[index].classList.add(
                        'active'); // Add the 'active' class to the corresponding nav item
                }
            });
        }, {
            threshold: 0.5 // Trigger when 50% of the section is in view
        });

        // Observe each section
        sections.forEach(section => observer.observe(section));
    });
</script>
