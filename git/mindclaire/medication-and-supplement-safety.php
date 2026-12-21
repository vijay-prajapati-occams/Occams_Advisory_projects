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
                    <h1>Medication & Supplement Safety with <br>   Dr. Ritu Goel and MedShadow Foundation</h1>
                    <p>Dr. Ritu Goel | 13th May, 2025 | Events </p>
                </div>

                <div class="blog-detail-img">
                    <img class="img-fluid" src="./assets/img/events/event_20.webp"
                        alt="Medication & Supplement Safety with Dr. Ritu Goel and MedShadow Foundation">
                </div>

                <div class="blog-detail-body">
                    <p>
                        As supplements become part of more daily wellness routines, understanding how they interact with
                        medications is increasingly important. Dr. Ritu Goel, Founder of MindClaire and Integrative
                        Psychiatrist, joined the MedShadow Foundation Webinar to discuss supplement safety, medication
                        interactions, and informed healthcare choices.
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
                    <img class="img-fluid" src="./assets/img/events/gallery/med-shadow-1.webp" alt="">
                </div>

                <div>
                    <img class="img-fluid" src="./assets/img/events/gallery/med-shadow-2.webp"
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