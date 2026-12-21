<?php
$title = "MindClaire | Celebrating Childhood, Compassion & Care at CHOC Gala 2026";
$meta = "Celebrating Childhood, Compassion & Care at CHOC Gala 2026";
$metakeyword = "";
include "header.php";
?>

<div class="head-space"></div>

<div class="container">
    <div class="row d-flex justify-content-between">
        <div class="col-md-8">
            <div class="blog-details-box">
                <div class="detail-blog-head">
                    <h1>MindClaire Joins the CHOC Gala 2026 in Celebrating Hope & Healing</h1>
                    <p>Dr. Ritu Goel | 9th May, 2025 | Events </p>
                </div>

                <div class="blog-detail-img">
                    <img class="img-fluid" src="./assets/img/events/event_19.webp"
                        alt="MindClaire Joins the CHOC Gala 2026 in Celebrating Hope & Healing">
                </div>

                <div class="blog-detail-body">
                    <p>
                        Dr. Ritu Goel, Founder of MindClaire, was honored to attend the CHOC Gala 2026, celebrating the
                        meaningful theme “Long Live Childhood” and supporting compassionate care for children and
                        families
                    </p>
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
                    <img class="img-fluid" src="./assets/img/events/gallery/choc-1.webp" alt="">
                </div>

                <div>
                    <img class="img-fluid" src="./assets/img/events/gallery/choc-2.webp"
                        alt="slider_1">
                </div>

                <div>
                    <img class="img-fluid" src="./assets/img/events/gallery/choc-3.webp"
                        alt="slider_1">
                </div>

                <div>
                    <img class="img-fluid" src="./assets/img/events/gallery/choc-4.webp"
                        alt="slider_1">
                </div>

                <div>
                    <img class="img-fluid" src="./assets/img/events/gallery/choc-5.webp"
                        alt="slider_1">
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