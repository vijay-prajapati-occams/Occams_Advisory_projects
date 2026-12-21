@push('top_css')
    <style>
        .testi-card p {
            /* font-size: 14px; */
            color: #979797;
        }

        .testi-card h1 {

            color: #000000;

        }

        .testi-card h2 {

            color: #000000;

        }

        .testi-card {
            background-color: #FFFFFF;
            border-radius: 30px;
            box-shadow: none;
            height: 400px !important;
            /* width: 342px !important; */
            padding: 0px 30px;
            box-sizing: border-box;
            border: 1px solid #D5D5D5;
            text-wrap: pretty;
        }

        .testi-card img {
            border-radius: 50%;
            height: 64px;
            width: 64px;
        }


        /* Custom styles for pseudo-dots */
        .slick-slider {
            position: relative;
        }

        .slick-slider .slick-dots::before {
            content: "";
            position: absolute;
            bottom: 10px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
        }

        .slick-slider .slick-dots li {
            margin: 0 2px !important;
            width: 10px;
            height: 10px;
            background-color: #ccc;
            border-radius: 50%;
            transition: background-color 0.3s ease;
        }

        .slick-slider .slick-dots li.slick-active {
            background-color: #FF6A00;
            min-width: 25px;
            border-radius: 5px;
            height: 9px;
        }

        .slick-slider .slick-dots li {
            width: 9px;
            height: 10px;

        }

        .test-row .slick-dots li {
            margin: 0 3px !important;
        }

        .slick-dots li button:before {
            font-family: 'slick';
            font-size: 6px;
            line-height: 20px;
            position: absolute;
            top: 0;
            left: 0;
            width: 20px;
            height: 20px;
            content: '•';
            text-align: center;
            opacity: .25;
            color: unset !important;
            -webkit-font-smoothing: antialiased;
        }

        .slick-slide {
            margin: 0px 15px 0px 15px !important;
        }

        .five-line {
            display: -webkit-box;
            -webkit-line-clamp: 5;
            -webkit-box-orient: vertical !important;
            overflow: hidden;
        }
    </style>

    <style>
        .swiper {
            width: 100%;
            padding-top: 50px;
            padding-bottom: 50px;
            position: relative;
        }

        .swiper-slide {
            background-position: center;
            background-size: cover;
            width: 400px;
            border-radius: 10px;
            height: 100%;
            background: #0087bd;
            opacity: 70%;
            box-shadow: 0 15px 50px #0087bd(0, 0, 0, 0.2);
            filter: blur(4px);
        }

        .swiper-slide-active {
            filter: blur(0px);
            opacity: 100%;
        }

        .swiper-slide img {
            display: block;
            width: 100%;
        }

        .testi-section {
            background-color: #F1F1F1;
        }

        .swiper-3d .swiper-slide-shadow-left,
        .swiper-3d .swiper-slide-shadow-right {
            background-image: none;
        }


        .testm-quote-img {
            display: flex;
            justify-content: right;
        }

        .testm-quote-img img {
            width: 50px;
        }

        .testm-detail-img img {
            width: 64px;
            height: 64px;
            border-radius: 50%;
        }

        .test-detail-info h1 {
            font-size: 18px;
            color: #0087bd;
            text-align: left;
            line-height: 28px;
            font-weight: 500;
        }

        .test-detail-info h2 {
            font-size: 18px;
            color: #000000;
            text-align: left;
            line-height: 28px;
            font-weight: 700;
        }

        .testm-details {
            display: flex;
            justify-content: space-between;
        }

        .new-testim-box {
            padding: 20px 20px 20px 30px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 400px;
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            /* box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1); */
        }
    </style>
@endpush

<div class="container">
    <div class="row">
        <div class="col-md-12 the-occams-way text-center home-globally">
            <h1 class="heading-3">
                <span class="new-color" data-aos="zoom-in-up" data-aos-duration="1000">Employee Testimonials</span>
            </h1>
            <p class="para_cal caption-2" data-aos="zoom-in-up" data-aos-duration="1000" data-aos-delay="250">Genuine Insights into
                Our Workplace Culture</p>
        </div>
    </div>
</div>



<div class="container">
    <div class="row">
        <div class="test-row">

            {{-- new cards  --}}

            <div class="col-md-4 mr-2 ">
                <div class=" new-inc-image testi-card">
                    <div class="df" style="display: flex;">
                        <img src="https://occamsadvisory.com/blog/wp-content/uploads/2024/06/tmp_1718899070109.webp"
                            alt="" height="118" width="157">
                        <span style="padding: 20px;text-align: left;">
                            <h1 class="subheadline_medium">Steven Miltonberg</h1>
                            <h2 class="caption-2">AVP - Client Relations</h2>
                        </span>
                    </div>
                    <hr>
                    <p class="five-line body-text-1">Occams has consistently remained hyper employee focused on learning
                        and
                        evolving and supporting
                        the company's employees has far exceeded my expectations. </p>

                </div>
            </div>

            <div class="col-md-4 mr-2 ">
                <div class=" new-inc-image testi-card">
                    <div class="df" style="display: flex;">
                        <img src="https://occamsadvisory.com/blog/wp-content/uploads/2025/01/Maria-Antonio_IMG_11zon.webp" alt="" height="118" width="157">
                        <span style="padding: 20px;text-align: left;">
                            <h1 class="subheadline_medium">Maria Antonio</h1>
                            <h2 class="caption-2">AVP - Client Relations</h2>
                        </span>
                    </div>
                    <hr>
                    <p class="five-line body-text-1">"One of my most memorable moments at Occams Advisory was the
                        realization that I
                        would be working
                        with a corporate company that offered numerous benefits and opportunities for professional
                        growth. It was a moment of excitement and anticipation as I envisioned the possibilities for my
                        career development and personal advancement within the organization.

                        This realization marked a significant turning point in my professional journey, as I recognized
                        the potential for learning, advancement, and long-term stability that Occams Advisory offers. It
                        was a moment filled with hope and optimism for the future, knowing that I had found a company
                        where I could thrive and achieve my career aspirations.

                        Since that moment, I have been grateful for the support, mentorship, and opportunities for
                        growth that Occams Advisory has provided. It has been a fulfilling experience, and I look
                        forward to continuing to learn, evolve, and contribute to the success of the company in the
                        years to come."</p>
                </div>
            </div>

            <div class="col-md-4 mr-2 ">
                <div class=" new-inc-image testi-card">
                    <div class="df" style="display: flex;">
                        <img src="https://occamsadvisory.com/blog/wp-content/uploads/2025/01/Llajaira-Soto_IMG_1_11zon.webp"
                            alt="" height="118" width="157">
                        <span style="padding: 20px;text-align: left;">
                            <h1 class="subheadline_medium">Llajaira Soto</h1>
                            <h2 class="caption-2">AVP - Client Success</h2>
                        </span>
                    </div>
                    <hr>
                    <p class="five-line body-text-1">"The company's values of maximizing human potential and achievement
                        manifest in
                        my daily work
                        through a consistent emphasis on trustworthiness, reliability, and accountability.

                        Being trustworthy and reliable in the workplace means consistently demonstrating integrity
                        through actions, not just words. I take ownership of my commitments, ensuring that I deliver
                        high-quality work and meet deadlines.

                        Additionally, the company fosters an environment that encourages continuous learning and
                        professional development. This focus on growth enables me to expand my skills and knowledge,
                        which in turn enhances my ability to contribute effectively to the team and the company's
                        success. Collaborating with colleagues across various functions allows us to share expertise,
                        support one another, and collectively drive towards our goals.

                        I have seen firsthand how our values translate into tangible outcomes. For example, in working
                        with the ERC Service, our commitment to client success means we go above and beyond to ensure
                        clients receive the best possible guidance and support. This dedication not only helps our
                        clients achieve their objectives but also reflects the company's broader mission of maximizing
                        human potential and achievement.

                        Through these practices, the values of trustworthiness, reliability, and continuous improvement
                        are woven into the fabric of our daily operations, driving both individual and collective
                        success."</p>
                </div>
            </div>

            <div class="col-md-4 mr-2 ">
                <div class=" new-inc-image testi-card">
                    <div class="df" style="display: flex;">
                        <img src="https://occamsadvisory.com/blog/wp-content/uploads/2024/06/Jesse-Westfall.webp"
                            alt="" height="118" width="157">
                        <span style="padding: 20px;text-align: left;">
                            <h1 class="subheadline_medium">Jesse Westfall</h1>
                            <h2 class="caption-2">Associate - Client Relations</h2>
                        </span>
                    </div>
                    <hr>
                    <p class="five-line body-text-1">Work from home support that allows me to maximize time with family
                        outside of
                        working hours. </p>
                </div>
            </div>

            <div class="col-md-4 mr-2 ">
                <div class=" new-inc-image testi-card">
                    <div class="df" style="display: flex;">
                        <img src="https://occamsadvisory.com/blog/wp-content/uploads/2024/06/Me-b-color.webp"
                            alt="" height="118" width="157">
                        <span style="padding: 20px;text-align: left;">
                            <h1 class="subheadline_medium">Peter Braganza</h1>
                            <h2 class="caption-2">Associate - Client Relations</h2>
                        </span>
                    </div>
                    <hr>
                    <p class="five-line body-text-1">The company's values of maximizing human potential and achievement
                        resonate
                        deeply with me in my
                        daily work. Each day, I'm encouraged to push my boundaries and strive for personal growth and
                        development. Whether it's through ongoing learning opportunities, mentorship programs, or
                        challenging projects, I'm constantly inspired to maximize my potential.</p>
                </div>
            </div>

            <div class="col-md-4 mr-2 ">
                <div class=" new-inc-image testi-card">
                    <div class="df" style="display: flex;">
                        <img src="https://occamsadvisory.com/blog/wp-content/uploads/2024/06/Radhika-Garg.webp"
                            alt="" height="118" width="157">
                        <span style="padding: 20px;text-align: left;">
                            <h1 class="subheadline_medium">Radhika Garg</h1>
                            <h2 class="caption-2">Analyst - Finance & Accounting</h2>
                        </span>
                    </div>
                    <hr>
                    <p class="five-line body-text-1">The company has met my expectations in terms of Work culture, the
                        dedication
                        towards work, the
                        challenges we face across & learning that keeps us going </p>
                </div>
            </div>

            <div class="col-md-4 mr-2 ">
                <div class=" new-inc-image testi-card">
                    <div class="df" style="display: flex;">
                        <img src="https://occamsadvisory.com/blog/wp-content/uploads/2024/06/Soniya-Ghosh-3.webp"
                            alt="" height="118" width="157">
                        <span style="padding: 20px;text-align: left;">
                            <h1 class="subheadline_medium">Soniya Ghosh</h1>
                            <h2 class="caption-2">Associate - HCMI</h2>
                        </span>
                    </div>
                    <hr>
                    <p class="five-line body-text-1">"Occams Advisory has provided me with vast opportunities to explore
                        my domain
                        of work, helping to
                        shape both my personality and my outlook on various aspects of my field. Working here under
                        amazing leadership has significantly contributed to my professional development.
                        "</p>
                </div>
            </div>


        </div>
    </div>
</div>

@push('bottom_script')
    <script>
        $(document).ready(function() {
            $('.test-row').slick({
                dots: true,
                infinite: true,
                autoplay: true,
                speed: 500,
                arrows: false,
                slidesToShow: 3,
                slidesToScroll: 1,
                responsive: [{
                    breakpoint: 500,
                    settings: {
                        slidesToShow: 1,
                        slidesToScroll: 1
                    }
                }]
            });
        });
    </script>

    <script>
        var swiper = new Swiper(".mySwiper", {
            effect: "coverflow",
            grabCursor: true,
            slidesPerView: 4,
            centeredSlides: true,
            // slidesPerView: "auto",
            autoplay: {
                delay: 2500,
                disableOnInteraction: false,
                pauseOnMouseEnter: true,
            },
            speed: 1000, // Transition delay between slides (in milliseconds)
            coverflowEffect: {
                rotate: 0,
                stretch: 0,
                depth: 200,
                modifier: 2,
                slideShadows: false,
            },
            loop: true,

        });
    </script>
@endpush
