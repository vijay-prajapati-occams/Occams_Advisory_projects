@extends('layouts.qclayout')

@section('title', '')

@section('meta_description', '')

@section('meta_keywords', '')

@push('top_css')
    <style type="text/css">
        .spacing {
            padding: 30px 0px;
        }

        .blog-banner {
            background: url('https://occamsadvisory.com/blog/wp-content/uploads/2023/08/risk-strategy-business-hand-stopping-wooden-block-domino-business-crisis-effect-risk-protection-concept-business-solution-intervention-copy-scaled-1.webp');
            background-size: cover;
            background-position: center;
        }

        .blog-testi-box {
            padding: 170px 0px 90px 0px;
            z-index: 9999;
        }

        .blog-testimonial-box p {
            font-size: 17px;
            font-weight: 500;
            color: #fff !important;
        }

        .blog_slick-carousel {
            bottom: 0px;
            left: -30px;
            color: #fff !important;
        }

        .blog_slick-carousel {
            position: relative !important;
        }

        .blog_slick-carousel blockquote {
            display: block;
        }

        .blog-orange_button {
            padding: 10px 10px 10px 20px;
            position: relative;
            background-color: #ff6a00;
            border-radius: 50px;
            cursor: pointer;
            outline: none;
            overflow: hidden;
            transition: 500ms;
            color: #FFFFFF !important;
            border-width: 2px !important;
            border-radius: 53px;
            font-size: 15px;
            font-weight: 100 !important;
        }

        .blog-orange_button .blog-btn-text-orange .fas {
            opacity: 0;
            transform: translateX(50%) !important;
            font-size: 13px;
        }

        .blog-btn-text-orange:hover .fas {
            opacity: 1;
            transition: all 0.3s ease-in-out;
            transform: translateX(70%) !important;
        }

        .blog-btn-text-orange:hover {
            transform: translateX(-7px);
            transition: all 0.3s ease-in-out;
            display: inline-block;
        }

        .aply_now.fa-arrow-right {
            position: absolute;
            font-size: 13px;
            top: 33%;
            color: white;
            transform: translateX(600%);
            opacity: 0;
        }

        .aply_now:hover .fa-arrow-right {
            opacity: 1;
            transform: translateX(90%) !important;
            font-size: 13px;
            transition: 0.5s all ease-in-out;
        }

        blockquote {
            border-color: #2ea3f2;
        }

        blockquote h1 {
            color: #fff;
            font-weight: 700 !important;
            font-family: Mutka;
            font-size: 40px;
            letter-spacing: 2px;
            padding-bottom: 20px;
        }

        blockquote h5 {
            margin-top: 0;
            margin-bottom: .5rem;
            font-weight: 500;
            line-height: 1.2;
            font-size: 28px;
        }

        blockquote p {
            color: #fff;
            font-weight: 500 !important;

        }

        blockquote i {
            color: #fff;
            font-weight: 700;
            text-transform: capitalize !important;
        }

        .blockquote footer {
            color: white;
        }

        .blog-filt-btn {
            text-align: center;
            color: #000000;
            font-size: 16px;
            padding: 10px 20px 10px 20px;
            border-radius: 35px;
            border: 1px solid #828383;
            cursor: pointer;
            margin-left: 6px;
            background-color: #ffff;
        }

        .blog-filt-btn:hover {
            color: #000000;
        }

        .card-block {
            padding: 20px;
        }

        .blog-card {
            border-radius: 16px 16px 16px 16px;
            overflow: hidden;
        }

        .blog-card img {
            margin-bottom: 15px;
            border-radius: 20px;
        }

        .card-img-top {
            width: 100%;
        }

        .deepin_body {
            padding: 30px 30px;
            border: 1px solid #D5D5D5;
            border-radius: 20px;
        }

        .card-title {
            font-weight: 600;
            font-size: 16px;
            color: #0087bd !important;
            line-height: 1.4em;
        }

        .blog-date {
            margin: unset;
        }

        .et_pb_divider_internal_deepblog {
            margin-left: -28px;
        }

        .et_pb_divider_internal_deepblog:before {
            border-top-color: #2a2a2a;
            border-top-width: 2px;
        }

        .et_pb_divider_internal_deepblog:before {
            content: "";
            width: 18%;
            height: 12px;
            display: block;
            border-top-color: #000 !important;
            border-top: 3px solid rgb(0 0 0);
            position: relative;
            left: 29px;
        }

        .card-text {
            font-size: 16px;
            padding-top: 14px;
        }

        .text-left_tax {
            padding: 100px;
        }

        .deep_btn_1 {
            padding-top: 23px;
        }

        .srch-fltr {
            border: none;
            background-color: unset;
        }





        @media only screen and (max-width:500px) {

            .blog-testimonial-box {
                padding: 20px 0px 0px 0px !important;
                margin: 0px 0px 0px 0px !important;
            }

            .blog-testimonial-box p {
                font-size: 12px !important;
            }

            .resp_bnr_txt_blog h5 {
                font-size: 14px;
            }

            .resp_bnr_txt_blog h1 {
                font-size: 20px !important;
            }

        }

        .blog-testimonial-box {
            position: relative;
        }

        .blog_slick-carousel .slick-dots {
            bottom: -63px;
            left: -307px;
        }

        .blog_slick-carousel .slick-dots li button:before {
            font-size: 16px;
            margin: 0px 5px;
        }

    </style>
@endpush

@section('content')

    <section class="blog-banner">
        <div class="container">
            <div class="row">
                <div class="col-md-6 blog-testi-box">
                    <div class=blog-testimonial-box>
                        <div class="blog_slick-carousel resp_bnr_txt_blog">
                            <blockquote>
                                <h1>Blog Deep Insights</h1>
                                <h5>The Future of R&D Tax Credits: Adapting to Emerging Technologies</h5>
                                <p>Blog At A Glance: Executive Summary Introduction Understanding Emerging Technologies
                                    Identifying Qualifying R&D Activities Documentation and Compliance Case Studies Adapting
                                    Documentation and Compliance for New Technologies Future Trends in R&D Tax Credits...
                                </p>
                                <a href="" target="_blank" class="blog-orange_button"><span
                                        class="blog-btn-text-orange">Read More<i class="fas fa-arrow-right"></i></a>
                            </blockquote>

                            <blockquote>
                                <h1>Blog Deep Insights</h1>
                                <h5>The Future of R&D Tax Credits: Adapting to Emerging Technologies</h5>
                                <p>Blog At A Glance: Executive Summary Introduction Understanding Emerging Technologies
                                    Identifying Qualifying R&D Activities Documentation and Compliance Case Studies Adapting
                                    Documentation and Compliance for New Technologies Future Trends in R&D Tax Credits...
                                </p>
                                <a href="" target="_blank" class="blog-orange_button"><span
                                        class="blog-btn-text-orange">Read More<i class="fas fa-arrow-right"></i></a>
                            </blockquote>

                            <blockquote>
                                <h1>Blog Deep Insights</h1>
                                <h5>The Future of R&D Tax Credits: Adapting to Emerging Technologies</h5>
                                <p>Blog At A Glance: Executive Summary Introduction Understanding Emerging Technologies
                                    Identifying Qualifying R&D Activities Documentation and Compliance Case Studies Adapting
                                    Documentation and Compliance for New Technologies Future Trends in R&D Tax Credits...
                                </p>
                                <a href="" target="_blank" class="blog-orange_button"><span
                                        class="blog-btn-text-orange">Read More<i class="fas fa-arrow-right"></i></a>
                            </blockquote>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="spacing"></div>

    <div class="container">
        <div class="row">
            <div class="col-7"></div>
            <div class="col-5">
                <div>
                    <button class="blog-filt-btn">Newest</button>
                    <button class="blog-filt-btn">Popularity <i class="fa-solid fa-chevron-down fa-xs"></i></button>
                    <button class="blog-filt-btn">By Category <i class="fa-solid fa-chevron-down fa-xs"></i></button>
                    <button class="srch-fltr"><i class="fa-solid fa-magnifying-glass fa-2xl"></i></button>
                </div>
            </div>
        </div>
    </div>

    <div class="spacing"></div>

    <div class="container">
        <div class="row">
            <div class="col-md-4 card-block" data-aos="fade-up" data-aos-duration="500">
                <div class="blog-card">
                    <img class="card-img-top" src="https://occamsadvisory.com/blog/wp-content/uploads/2024/07/image-8.webp"
                        alt="Card image cap">
                    <div class="deepin_body">
                        <h5 class="card-title">How US Businesses Can Use Capital Efficiency to Disrupt the Status Quo in Q2
                            2024</h5>
                        <p class="blog-date">Jul 16, 2024</p>
                        <div class="et_pb_divider_internal_deepblog"></div>
                        <p class="card-text">Blog At A Glance: What is corporate risk? Business risk is a business or
                            organization's vulnerability to factor(s) that can decrease its profitability or cause it to
                            collapse. Anything that undermines the ability of a company to fulfil its financial targets is
                            called a business risk ...</p>
                        <div class="text-left deep_btn_1">

                            <a href="" target="_blank" class="blog-orange_button"><span
                                    class="blog-btn-text-orange">Read More<i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 card-block" data-aos="fade-up" data-aos-duration="500">
                <div class="blog-card">
                    <img class="card-img-top" src="https://occamsadvisory.com/blog/wp-content/uploads/2024/07/image-9.webp"
                        alt="Card image cap">
                    <div class="deepin_body">
                        <h5 class="card-title">Launching Your Business in Q2 2024: Essential Tips from Occams Advisory</h5>
                        <p class="blog-date">Jul 16, 2024</p>
                        <div class="et_pb_divider_internal_deepblog"></div>
                        <p class="card-text">Blog At A Glance: It seems like a lifetime ago that Visa revealed it was buying
                            Plaid for a whopping $5bn, a Californian fintech based on banking infrastructure. That was at
                            the dawn of the new year in January 2020. At the price tag, Fintech pundits swooned, and the
                            cynics stood up....</p>
                        <div class="text-left deep_btn_1">

                            <a href="" target="_blank" class="blog-orange_button"><span
                                    class="blog-btn-text-orange">Read More<i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 card-block" data-aos="fade-up" data-aos-duration="500">
                <div class="blog-card">
                    <img class="card-img-top" src="https://occamsadvisory.com/blog/wp-content/uploads/2024/07/image-10.webp"
                        alt="Card image cap">
                    <div class="deepin_body">
                        <h5 class="card-title">How Occams Advisory Helped a Local SME Maximize Tax Advantages</h5>
                        <p class="blog-date">Jul 16, 2024</p>
                        <div class="et_pb_divider_internal_deepblog"></div>
                        <p class="card-text">Blog At A Glance: Very day, small company owners face a variety of challenges,
                            and accounting is a major one. As an entrepreneur, here's how to stay on top of your finances.
                            As a small business owner, there are many hats you ought to wear. Marketing your company,
                            recruiting the right...</p>
                        <div class="text-left deep_btn_1">

                            <a href="" target="_blank" class="blog-orange_button"><span
                                    class="blog-btn-text-orange">Read More<i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 card-block" data-aos="fade-up" data-aos-duration="500">
                <div class="blog-card">
                    <img class="card-img-top" src="https://occamsadvisory.com/blog/wp-content/uploads/2024/07/image-8.webp"
                        alt="Card image cap">
                    <div class="deepin_body">
                        <h5 class="card-title">How US Businesses Can Use Capital Efficiency to Disrupt the Status Quo in Q2
                            2024</h5>
                        <p class="blog-date">Jul 16, 2024</p>
                        <div class="et_pb_divider_internal_deepblog"></div>
                        <p class="card-text">Blog At A Glance: What is corporate risk? Business risk is a business or
                            organization's vulnerability to factor(s) that can decrease its profitability or cause it to
                            collapse. Anything that undermines the ability of a company to fulfil its financial targets is
                            called a business risk ...</p>
                        <div class="text-left deep_btn_1">

                            <a href="" target="_blank" class="blog-orange_button"><span
                                    class="blog-btn-text-orange">Read More<i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 card-block" data-aos="fade-up" data-aos-duration="500">
                <div class="blog-card">
                    <img class="card-img-top"
                        src="https://occamsadvisory.com/blog/wp-content/uploads/2024/07/image-9.webp"
                        alt="Card image cap">
                    <div class="deepin_body">
                        <h5 class="card-title">Launching Your Business in Q2 2024: Essential Tips from Occams Advisory</h5>
                        <p class="blog-date">Jul 16, 2024</p>
                        <div class="et_pb_divider_internal_deepblog"></div>
                        <p class="card-text">Blog At A Glance: It seems like a lifetime ago that Visa revealed it was
                            buying Plaid for a whopping $5bn, a Californian fintech based on banking infrastructure. That
                            was at the dawn of the new year in January 2020. At the price tag, Fintech pundits swooned, and
                            the cynics stood up....</p>
                        <div class="text-left deep_btn_1">

                            <a href="" target="_blank" class="blog-orange_button"><span
                                    class="blog-btn-text-orange">Read More<i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 card-block" data-aos="fade-up" data-aos-duration="500">
                <div class="blog-card">
                    <img class="card-img-top"
                        src="https://occamsadvisory.com/blog/wp-content/uploads/2024/07/image-10.webp"
                        alt="Card image cap">
                    <div class="deepin_body">
                        <h5 class="card-title">How Occams Advisory Helped a Local SME Maximize Tax Advantages</h5>
                        <p class="blog-date">Jul 16, 2024</p>
                        <div class="et_pb_divider_internal_deepblog"></div>
                        <p class="card-text">Blog At A Glance: Very day, small company owners face a variety of challenges,
                            and accounting is a major one. As an entrepreneur, here's how to stay on top of your finances.
                            As a small business owner, there are many hats you ought to wear. Marketing your company,
                            recruiting the right...</p>
                        <div class="text-left deep_btn_1">

                            <a href="" target="_blank" class="blog-orange_button"><span
                                    class="blog-btn-text-orange">Read More<i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 card-block" data-aos="fade-up" data-aos-duration="500">
                <div class="blog-card">
                    <img class="card-img-top"
                        src="https://occamsadvisory.com/blog/wp-content/uploads/2024/07/image-8.webp"
                        alt="Card image cap">
                    <div class="deepin_body">
                        <h5 class="card-title">How US Businesses Can Use Capital Efficiency to Disrupt the Status Quo in Q2
                            2024</h5>
                        <p class="blog-date">Jul 16, 2024</p>
                        <div class="et_pb_divider_internal_deepblog"></div>
                        <p class="card-text">Blog At A Glance: What is corporate risk? Business risk is a business or
                            organization's vulnerability to factor(s) that can decrease its profitability or cause it to
                            collapse. Anything that undermines the ability of a company to fulfil its financial targets is
                            called a business risk ...</p>
                        <div class="text-left deep_btn_1">

                            <a href="" target="_blank" class="blog-orange_button"><span
                                    class="blog-btn-text-orange">Read More<i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 card-block" data-aos="fade-up" data-aos-duration="500">
                <div class="blog-card">
                    <img class="card-img-top"
                        src="https://occamsadvisory.com/blog/wp-content/uploads/2024/07/image-9.webp"
                        alt="Card image cap">
                    <div class="deepin_body">
                        <h5 class="card-title">Launching Your Business in Q2 2024: Essential Tips from Occams Advisory</h5>
                        <p class="blog-date">Jul 16, 2024</p>
                        <div class="et_pb_divider_internal_deepblog"></div>
                        <p class="card-text">Blog At A Glance: It seems like a lifetime ago that Visa revealed it was
                            buying Plaid for a whopping $5bn, a Californian fintech based on banking infrastructure. That
                            was at the dawn of the new year in January 2020. At the price tag, Fintech pundits swooned, and
                            the cynics stood up....</p>
                        <div class="text-left deep_btn_1">

                            <a href="" target="_blank" class="blog-orange_button"><span
                                    class="blog-btn-text-orange">Read More<i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 card-block" data-aos="fade-up" data-aos-duration="500">
                <div class="blog-card">
                    <img class="card-img-top"
                        src="https://occamsadvisory.com/blog/wp-content/uploads/2024/07/image-10.webp"
                        alt="Card image cap">
                    <div class="deepin_body">
                        <h5 class="card-title">How Occams Advisory Helped a Local SME Maximize Tax Advantages</h5>
                        <p class="blog-date">Jul 16, 2024</p>
                        <div class="et_pb_divider_internal_deepblog"></div>
                        <p class="card-text">Blog At A Glance: Very day, small company owners face a variety of challenges,
                            and accounting is a major one. As an entrepreneur, here's how to stay on top of your finances.
                            As a small business owner, there are many hats you ought to wear. Marketing your company,
                            recruiting the right...</p>
                        <div class="text-left deep_btn_1">

                            <a href="" target="_blank" class="blog-orange_button"><span
                                    class="blog-btn-text-orange">Read More<i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@stop

@push('bottom_script')
    <script type="text/javascript">
        $('.blog_slick-carousel').slick({
            infinite: true,
            slidesToShow: 1,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 2000,
            arrows: false, // Adds arrows to sides of slider
            dots: true // Adds the dots on the bottom

        });
    </script>
@endpush
