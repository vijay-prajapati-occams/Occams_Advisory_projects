@push('top_css')
    <style>
        .occams-cta-box {
            position: relative;
            overflow: hidden;
            border-radius: 2.25rem;
            padding: 3.25rem 3.5rem;
            color: #fff;
            background:
                radial-gradient(circle at 8% 92%, rgba(0, 214, 255, 0.32), transparent 28%),
                radial-gradient(circle at 22% 8%, rgba(255, 153, 102, 0.3), transparent 22%),
                radial-gradient(circle at 92% 10%, rgba(34, 111, 255, 0.3), transparent 24%),
                linear-gradient(108deg, #17384d 0%, #114a67 36%, #17356d 72%, #2056b9 100%);
            box-shadow: 0 26px 60px rgba(10, 31, 66, 0.18);
        }

        .occams-cta-box::before {
            content: "";
            position: absolute;
            inset: 0;
            background: url("./assets/images/2026/calltoaction-bg.webp");
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            /* opacity: 0.22; */
        }

        .occams-cta-box::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, rgba(13, 36, 52, 0.16) 0%, rgba(13, 36, 52, 0.04) 42%, rgba(15, 36, 84, 0.22) 100%);
            pointer-events: none;
        }

        .occams-cta-box>.row {
            position: relative;
            z-index: 2;
            align-items: center;
        }

        .occams-cta-left {
            padding-right: 1.5rem;
        }

        .occams-cta-left .heading-2 {
            margin-bottom: 0.2rem;
            font-size: clamp(2rem, 3.2vw, 3.4rem);
            line-height: 0.92;
            letter-spacing: -0.04em;
            color: #ffffff;
        }

        .occams-cta-left .headline-h1 {
            margin-bottom: 0;
            font-size: clamp(3rem, 5.2vw, 5rem);
            line-height: 0.96;
            letter-spacing: -0.055em;
            color: #ffffff;
        }

        .occams-cta-left p {
            max-width: 40rem;
            color: rgba(255, 255, 255, 0.96);
            line-height: 1.45;
        }

        .divider {
            width: 100%;
            height: 1px;
            background: rgba(255, 255, 255, 0.45);
        }

        .occams-cta-right {
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 1.9rem;
            padding: 2.5rem 2.75rem 2.25rem;
            background: linear-gradient(180deg, rgba(18, 46, 82, 0.64) 0%, rgba(13, 33, 63, 0.72) 100%);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(8px);
        }

        .contact-pill {
            /* background: linear-gradient(180deg, rgba(255, 255, 255, 0.97) 0%, rgba(241, 245, 252, 0.95) 100%); */
            /* border: 2px solid #FFA169; */
            border-radius: 100px;
            margin: 0 auto;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            /* padding: 1rem 1rem; */
            overflow: visible;
            width: max-content;
            gap: 1.5rem;
            box-shadow: 0 14px 32px rgba(9, 29, 62, 0.14);
        }

        .contact-item {
            position: relative;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .contact-item .icon {
            transition: all 0.5s ease-in;
        }

        /* .contact-item span {
                                                    position: absolute;
                                                    left: 50%;
                                                    bottom: -3.25rem;
                                                    transform: translateX(-50%) translateY(8px);
                                                    background: #fff;
                                                    border: 1px solid #FFA169;
                                                    border-radius: 999px;
                                                    padding: 0.42rem 1.55rem;
                                                    color: #FFA169;
                                                    white-space: nowrap;
                                                    opacity: 0;
                                                    visibility: hidden;
                                                    transition: all 0.3s ease-in;
                                                    z-index: 5;
                                                    box-shadow: 0 10px 24px rgba(7, 23, 43, 0.12);
                                                } */

        /* .contact-item span::before {
                                                    content: "";
                                                    position: absolute;
                                                    top: -0.45rem;
                                                    left: 50%;
                                                    width: 0.85rem;
                                                    height: 0.85rem;
                                                    background: #fff;
                                                    border-left: 1px solid #FFA169;
                                                    border-top: 1px solid #FFA169;
                                                    transform: translateX(-50%) rotate(45deg);
                                                    border-radius: 2px 0 0 0;
                                                    z-index: -1;
                                                } */

        /* .contact-item:hover span {
                                                    opacity: 1;
                                                    visibility: visible;
                                                    transform: translateX(-50%) translateY(0);
                                                } */

        .occams-cta-right .headline-h6 {
            margin-bottom: 1.55rem;
            color: #ffffff;
            line-height: 1.3;
        }

        .occams-cta-right .body-text {
            margin-top: 1rem !important;
            color: rgba(255, 255, 255, 0.92);
            line-height: 1.45;
        }

        .cta-box-book-btn {
            background: linear-gradient(141deg, #FFA169 -9.14%, #F16A1A 87.72%);
            padding: 0.3125rem 1.25rem 0.3125rem 0.3125rem;
            color: white;
            border-radius: 2.5rem;
            transition: all 0.5s ease-in;
        }

        .cta-box-book-btn:hover {
            color: #ffffff;
            transform: scale(1.05);
        }

        @media (max-width: 576px) {
            .occams-cta-box {
                padding: 1.8rem 1.5rem;
                border-radius: 1.75rem;
            }

            .occams-cta-right {
                padding: 1.6rem 1.25rem 1.4rem;
                border-radius: 1.5rem;
            }

            .contact-pill {
                width: 100%;
                padding: 1.2rem 1.25rem;
                gap: 1.2rem;
                border-radius: 30px;
                flex-direction: column;
            }

            .contact-item span {
                padding: 0.4rem .4rem;
                bottom: -3rem;
            }

            .occams-cta-left {
                padding-right: 0;
            }

            .occams-cta-left .heading-2,
            .occams-cta-left .headline-h1,
            .occams-cta-left p {
                text-align: center;
            }
        }
    </style>
@endpush

<section class="container">
    <div class="occams-cta-box">
        <div class="row gx-4">
            <div class="col-lg-6">
                <div class="occams-cta-left">
                    <h1 class="heading-3 mb-0 text-sm-start text-center">Unleash</h1>
                    <h2 class="heading-2 mb-0 text-sm-start text-center">THE OCCAMS WAY</h2>

                    <div class="d-lg-none d-flex divider my-4"></div>

                    <p class="body-large mb-0 mt-3 text-sm-start text-center">
                        We offer a FREE 30-minute consultation to help you identify
                        areas of your business or personal finances where you can get
                        immediate results by using our evidence-based approach to superior results.
                    </p>
                </div>
            </div>

            <div class="col-lg-6 mt-lg-0 mt-4">
                <div class="occams-cta-right text-center">


                    <div class="contact-pill">

                        <div>
                            <a href="https://calendly.com/occams-connect1/initial-30-minute-free-consultation"
                                class="d-inline-flex align-items-center text-white rounded-pill gap-2 large-btn-icon cta-large">
                                Get in touch
                                <img src="{{ asset('assets/images/2026/icons/arrow.svg') }}" alt="Arrow Right"
                                    class="icon" />
                            </a>
                        </div>

                        <div>
                            <a href="#"
                                class="d-inline-flex align-items-center text-white rounded-pill gap-2 large-btn-icon cta-large contact-item chatButton">
                                Chat with us
                                <img src="{{ asset('assets/images/2026/icons/arrow.svg') }}" alt="Arrow Right"
                                    class="icon" />
                            </a>
                        </div>

                    </div>

                    <h6 style="margin-bottom: 0px;" class="headline-h6 mt-3">
                        We will reply within 2-4 business hours
                    </h6>
                    {{-- <p class="body-text mb-0 mt-3">
                        Get in touch with our team via live chat. They are available 24x7.
                    </p> --}}
                </div>
            </div>
        </div>
    </div>
</section>

@push('bottom_script')
@endpush
