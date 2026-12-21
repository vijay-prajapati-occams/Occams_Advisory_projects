<style>
    .card-flip {
        perspective: 1000px;
        border: none;
        background: transparent;
    }

    .card-inner {
        position: relative;
        width: 100%;
        height: 456px;
        transition: transform 1s ease-in-out;
        transform-style: preserve-3d;
    }


    .card-flip:hover .card-inner {
        transform: rotateY(-180deg);
    }


    .card-front,
    .card-back {
        position: absolute;
        width: 100%;
        height: 100%;
        backface-visibility: hidden;
        border-radius: 30px;
        overflow: hidden;
    }

    .card-front img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        position: relative;
    }

    .card-front .overlay {
        position: absolute;
        top: 0;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        padding: 35px 25px;
    }

    .step-flip {
        color: #ff6600;
        font-weight: 500;
        font-size: 22px;
        margin-bottom: 0.3rem;
    }

    .step-title {
        font-size: 32px;
        font-weight: 600;
        color: #000;
        margin: 0;
    }

    .card-back {
        display: flex;
        align-items: center;
        justify-content: center;
        transform: rotateY(180deg);
        border: 2px solid #EDEDED;
        box-shadow:
            2px 3px 7px 0px #8C8C8C1A,
            9px 10px 14px 0px #8C8C8C17,
            20px 23px 18px 0px #8C8C8C0D,
            35px 41px 22px 0px #8C8C8C03,
            55px 64px 24px 0px #8C8C8C00;
    }

    .card-back .back {
        position: absolute;
        top: 0;
        height: 100%;
        display: flex;
        flex-direction: column;
        padding: 35px 25px;
        /* justify-content: flex-end; */
    }

    .back .step-flip {
        color: #ff6600;
        font-weight: 500;
        font-size: 20px;
        margin-bottom: 0.3rem;
    }

    .back .step-title {
        font-size: 24px;
        font-weight: 500;
        color: #000;
        margin: 0;
    }

    .back-content {
        display: flex;
        flex-direction: column;
        background-color: #DCF5FF;
        padding: 16px 20px;
        border-radius: 12px;
        height: 100px;
        margin-top: 24px;
    }

    .back-content .step-flip {
        color: #000;
        font-weight: 500;
        font-size: 18px;
        margin: 0;
    }

    .back-content .step-title {
        font-size: 13px;
        font-weight: 400;
        color: #000;
    }

    .back-content-des {
        display: flex;
        flex-direction: column;
        background-color: #DCF5FF;
        padding: 16px 20px;
        border-radius: 12px;
        height: 184px;
        margin-top: 12px;
    }

    .back-content-des .step-flip {
        color: #000;
        font-weight: 500;
        font-size: 18px;
        margin: 0;
    }

    .back-content-des .step-title {
        font-size: 13px;
        font-weight: 400;
        color: #000;
    }

    .back-step-des {
        display: flex;
        flex-direction: column;
        background-color: #DCF5FF;
        padding: 16px 20px;
        border-radius: 12px;
        height: 270px;
        margin-top: 12px;
    }

    .back-step-des .step-flip {
        color: #000;
        font-weight: 500;
        font-size: 18px;
        margin: 0;
    }

    .back-step-des .step-title {
        font-size: 13px;
        font-weight: 400;
        color: #000;
    }

    @media screen and (max-width: 600px) {

        .card-front,
        .card-back {
            border-radius: 20px;
        }
    }
</style>




<div class="container my-5">
    <div class="row g-4 justify-content-center">
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card-flip">
                <div class="card-inner">
                    <div class="card-front">
                        <img src="https://www.occamsadvisory.com/assets/images/eor/step_one.svg" alt="Step One">
                        <div class="overlay">
                            <p class="step-flip">Step 1</p>
                            <h3 class="step-title">Lay the legal Groundwork</h3>
                        </div>
                    </div>

                    <div class="card-back">
                        <div class="back">
                            <p class="step-flip">Step 1</p>
                            <h3 class="step-title">Lay the legal Groundwork</h3>

                            <div class="back-content">
                                <p class="step-flip">What You’ll Do</p>
                                <p class="step-title">Identify India as your next growth market.</p>
                            </div>

                            <div class="back-content-des">
                                <p class="step-flip">What we’ll handle</p>
                                <p class="step-title">We become your legal employer in India and onboard your hires
                                    compliantly without the need to set up an individual entity of your business in
                                    India.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-4">
            <div class="card-flip">
                <div class="card-inner">
                    <div class="card-front">
                        <img src="https://www.occamsadvisory.com/assets/images/eor/step_two.svg" alt="step_two" />
                        <div class="overlay">
                            <p class="step-flip">Step 2</p>
                            <h3 class="step-title">Share your JD</h3>
                        </div>
                    </div>

                    <div class="card-back">
                        <div class="back">
                            <p class="step-flip">Step 2</p>
                            <h3 class="step-title">Share your JD</h3>

                            <div class="back-content">
                                <p class="step-flip">What You’ll Do</p>
                                <p class="step-title">Share the role and salary range.</p>
                            </div>

                            <div class="back-content-des">
                                <p class="step-flip">What we’ll handle</p>
                                <p class="step-title">We prepare a compliant offer and employment terms</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-4">
            <div class="card-flip">
                <div class="card-inner">
                    <div class="card-front">
                        <img src="https://www.occamsadvisory.com/assets/images/eor/step_three.svg" alt="step_three" />
                        <div class="overlay">
                            <p class="step-flip">Step 3</p>
                            <h3 class="step-title">Estimate Costs</h3>
                        </div>
                    </div>

                    <div class="card-back">
                        <div class="back">
                            <p class="step-flip">Step 3</p>
                            <h3 class="step-title">Estimate Costs</h3>

                            <div class="back-content">
                                <p class="step-flip">What You’ll Do</p>
                                <p class="step-title">Plan your budget per employee.</p>
                            </div>

                            <div class="back-content-des">
                                <p class="step-flip">What we’ll handle</p>
                                <p class="step-title">Our Employee Cost Calculator gives accurate cost breakdowns.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-4">
            <div class="card-flip">
                <div class="card-inner">
                    <div class="card-front">
                        <img src="https://www.occamsadvisory.com/assets/images/eor/step_four.svg" alt="step_four" />
                        <div class="overlay">
                            <p class="step-flip">Step 4</p>
                            <h3 class="step-title">Hire the right people</h3>
                        </div>
                    </div>

                    <div class="card-back">
                        <div class="back">
                            <p class="step-flip">Step 4</p>
                            <h3 class="step-title">Hire the right people</h3>

                            <div class="back-content">
                                <p class="step-flip">What You’ll Do</p>
                                <p class="step-title">Recruit talent directly through your channels or we can help
                                    you with the hiring</p>
                            </div>

                            <div class="back-content-des">
                                <p class="step-flip">What we’ll handle</p>
                                <p class="step-title">We prepare contracts, process documentation, and onboard
                                    employees.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-4">
            <div class="card-flip">
                <div class="card-inner">
                    <div class="card-front">
                        <img src="https://www.occamsadvisory.com/assets/images/eor/step_five.svg" alt="step_five" />
                        <div class="overlay">
                            <p class="step-flip">Step 5</p>
                            <h3 class="step-title">Understand local rules</h3>
                        </div>
                    </div>

                    <div class="card-back">
                        <div class="back">
                            <p class="step-flip">Step 5</p>
                            <h3 class="step-title">Understand local rules</h3>

                            <div class="back-step-des">
                                <p class="step-flip">What we’ll handle</p>
                                <p class="step-title">We align your policies with India’s labor and tax laws.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="col-12 col-md-6 col-lg-4">
            <div class="card-flip">
                <div class="card-inner">
                    <div class="card-front">
                        <img src="https://www.occamsadvisory.com/assets/images/eor/step_six.svg" alt="step_four" />
                        <div class="overlay">
                            <p class="step-flip">Step 6</p>
                            <h3 class="step-title">Manage Payroll, Taxes & Compliance</h3>
                        </div>
                    </div>

                    <div class="card-back">
                        <div class="back" style="padding: 18px 25px 35px 25px;">
                            <p class="step-flip">Step 6</p>
                            <h3 class="step-title">Manage Payroll, Taxes & Compliance</h3>

                            <div class="back-content">
                                <p class="step-flip">What You’ll Do</p>
                                <p class="step-title">Identify India as your next growth market.</p>
                            </div>

                            <div class="back-content-des">
                                <p class="step-flip">What we’ll handle</p>
                                <p class="step-title">We run monthly payrolls, handle deductions, and file taxes.</p>
                                <p class="step-title">We become your legal employer in India and onboard your hires
                                    compliantly without the need to set up an individual entity of your business in
                                    India.</p>


                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row ">
        <div class="col-lg-12 d-flex justify-content-center mt-5">
            <div class="mb-4">
                {{-- <a href="./assets/documents/eor-checkout.pdf" download class="orange_button cta-font">
                    <span class="btn-text-orange">
                        Download the Full Checklist <i class="fas fa-arrow-right"></i>
                    </span>
                </a> --}}

                <a href= "" data-toggle="modal" data-target="#download-eor-checkout" class="orange_button">
                    <span class="btn-text-orange">Download this checklist<i class="fas fa-arrow-right"></i>
                    </span>
                </a>

            </div>
        </div>
    </div>
</div>
