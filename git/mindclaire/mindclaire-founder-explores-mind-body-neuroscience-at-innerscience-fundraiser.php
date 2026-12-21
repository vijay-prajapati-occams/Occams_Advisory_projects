<?php
$title = "MindClaire | Dr. Ritu Goel Explores Mind-Body Neuroscience at InnerScience Fundraiser";
$meta = "Dr. Ritu Goel, Founder of MindClaire, attended a fundraiser dinner hosted by the InnerScience Research Fund, supporting scientific research into meditation and mind-body practices.";
$metakeyword = "";
include "header.php";
?>

<div class="head-space"></div>

<div class="container">
    <div class="row d-flex justify-content-between">
        <div class="col-md-8">
            <div class="blog-details-box">

                <div class="detail-blog-head">
                    <h1>MindClaire Founder Dr. Ritu Goel Explores Mind-Body Neuroscience at InnerScience Fundraiser</h1>
                    <p>Dr. Ritu Goel | Aug 27th, 2026 | Events </p>
                </div>

                <div class="blog-detail-img">
                    <img class="img-fluid" src="./assets/img/events/event_21.webp"
                        alt="MindClaire Founder Dr. Ritu Goel Explores Mind-Body Neuroscience at InnerScience Fundraiser">
                </div>

                <div class="blog-detail-body">
                    <p>Dr. Ritu Goel, MD, Founder of MindClaire, recently attended a fundraiser dinner hosted by the
                        InnerScience Research Fund, supporting scientific research into meditation and mind-body
                        practices. During the event, she connected with Dr. Hemal Patel, PhD, lead researcher on Dr. Joe
                        Dispenza&rsquo;s research team at UC San Diego, to discuss the neuroscience of mind-body
                        practices and their potential relevance to adolescent and Transitional Age Youth mental health.
                    </p>
                </div>

                <div class="blog-readmore">
                    <a href="https://lnkd.in/p/gfJ9gi3q" target="_blank">Read More
                        <img src="./assets/img/cta_arrow.svg" alt=""></a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <?php
            include 'recent_event.php'
                ?>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-lg-12 blog-detail-body mb-3 text-center">
            <h3>Gallery </h3>
        </div>

        <div class="col-lg-10 mx-auto">
            <div class="about-slider">
                <div>
                    <img class="img-fluid" src="./assets/img/events/gallery/Inner-science-fundraiser.webp" alt="">
                </div>

                <div>
                    <img class="img-fluid" src="./assets/img/events/gallery/Inner-science-fundraiser-2.webp" alt="">
                </div>

                <div>
                    <img class="img-fluid" src="./assets/img/events/gallery/Inner-science-fundraiser-3.webp" alt="">
                </div>

                <div>
                    <img class="img-fluid" src="./assets/img/events/gallery/Inner-science-fundraiser-4.webp" alt="">
                </div>
            </div>
        </div>
    </div>
</div>

<div class="spacing"></div>
<?php
include 'footer.php';
?>
<style>
.nav a {
    color: #000000;
}

/* Gallery sources vary in aspect ratio, so crop every slide to the same
   1689:931 frame the choc / iit galleries render at */
.about-slider .slick-track {
    display: flex;
    align-items: center;
}

.about-slider .slick-slide img {
    width: 100% !important;
    aspect-ratio: 1689 / 931;
    object-fit: cover;
    object-position: center;
    border-radius: 30px;
}

.slick-next {
    font-size: 20px;
    color: #9D4EDD !important;
    z-index: 99;
    background-color: #fff;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 0px 4px #00000070;
}

.slick-prev:hover,
.slick-prev:focus,
.slick-next:hover,
.slick-next:focus {
    background-color: #fff !important;
}

.slick-prev {
    font-size: 20px;
    color: #9D4EDD !important;
    z-index: 99;
    background-color: #fff;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 0px 4px #00000070;
}

.slick-dots {
    bottom: 17px;
}

.slick-dots li.slick-active button:before {
    background-color: white;
    min-width: 25px;
    border-radius: 5px;
    height: 9px;
    color: transparent;
    top: 5px;
    opacity: 1;
}

.slick-dots li button:before {
    color: white;
    font-size: 10px;
    opacity: 1;
    transition: all 0.3s ease;
}
</style>
