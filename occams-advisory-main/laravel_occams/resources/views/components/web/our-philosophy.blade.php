<style>
    .card-wrapper {
        display: flex;
        flex-direction: column;
        text-align: left;
        background: #F2F2F2;
        color: #000;
        cursor: pointer;
        overflow: hidden;
        transition: all 0.9s ease-out;
        height: 584px;
        position: relative;
    }

    .card-wrapper.expanded {
        width: 90px;
        height: 584px;
        align-items: center;
        justify-content: center;
        border-radius: 20px;
    }

    .card-wrapper.expandable {
        width: 380px;
        height: 584px;
        border-radius: 40px;
        padding: 130px 20px;
    }

    .card-content {
        display: flex;
        width: 100%;
    }

    .card-content.expanded {
        flex-direction: row;
        align-items: center;
        gap: 30px;
        transform: rotate(-90deg);
    }

    .card-content.expandable {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
        transform: rotate(0deg);
        animation: content 0.9s ease-in-out;
    }

    .card-wrapper h6 {
        margin: 0;
        white-space: nowrap;
    }

    .card-wrapper img {
        object-fit: contain;
    }

    .card-wrapper.expandable img {
        width: 50px;
        height: 50px;
    }

    .card-wrapper.expanded img {
        width: 50px;
        height: 50px;
    }

    .card-wrapper.expanded .card-icon {
        display: none;
    }

    .card-description {
        margin-top: 12px;
        animation: slide 0.9s ease-out;
    }

    .custom-gap {
        row-gap: 12px;
        column-gap: 12px;
        margin-left: 0px;
    }

    .card-image-height {
        width: 100%;
        height: 100% !important;
    }

    @keyframes slide {
        0% {
            transform: translateY(200px);
        }

        100% {
            transform: translateY(0);
        }
    }

    @keyframes content {
        0% {
            transform: translateX(300px);
        }

        100% {
            transform: translateX(0px);
        }
    }

    @keyframes slide {
        0% {
            transform: translateX(300px);
            opacity: 0.4;
        }

        100% {
            transform: translateX(0px);
            opacity: 1
        }
    }

    /* @keyframes slide {
  0% {
    transform: translate(200px, 200px);
  }
  100% {
    transform: translate(0px, 0px);
  }
} */
    /* Responsive */

    @media (max-width: 767px) {
        .card-wrapper.expanded {
            width: 100%;
            height: 45px;
            border-radius: 10px;
        }

        .card-wrapper.expandable {
            width: 100% !important;
            height: 100% !important;
            border-radius: 15px;
            padding: 16px;
            justify-content: center;
            gap: 10px;
        }

        .card-content.expanded {
            transform: rotate(0deg);
            gap: 30px;
        }

        .card-wrapper.expanded {
            padding: 0px 16px;
            align-items: flex-start;
        }

        .small-screen-wrapper {
            gap: 20px !important;
        }

        .card-description {
            margin-top: 12px;
            font-size: 14px;
        }

        /*
        .line-clamp-6 {
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 6;
            overflow: hidden;
            line-height: 1.4;
            font-size: 14px;
            color: #555;
        } */

        /* @keyframes slide {
            0% {
                transform: translateY(200px);
            }

            100% {
                transform: translateY(0);
            }
        } */
    }

    @media (min-width: 768px) {
        .card-wrapper .card-icon {
            position: absolute;
            top: 25%;
        }

        .card-wrapper.expandable .card-icon {
            top: 60px !important;
        }

    }

    @media (min-width: 768px) and (max-width: 800px) {
        .card-wrapper.expandable {
            width: 200px;
            border-radius: 15px;
        }

        .card-wrapper.expanded {
            width: 42px;
            border-radius: 10px;
        }

        .card-wrapper.expandable img {
            width: 45px !important;
            height: 45px !important;
        }

        .card-wrapper.expanded img {
            width: 35px !important;
            height: 35px !important;
        }

        .card-wrapper.expandable {
            padding: 16px;
            justify-content: center;
        }

        .card-description {
            margin-top: 12px;
            font-size: 14px;
        }
    }

    @media (min-width: 800px) and (max-width: 992px) {
        .card-wrapper.expandable {
            width: 210px;
            border-radius: 15px;
        }

        .card-wrapper.expanded {
            width: 45px;
            border-radius: 10px;
        }

        .card-wrapper.expandable img {
            width: 45px !important;
            height: 45px !important;
        }

        .card-wrapper.expanded img {
            width: 35px !important;
            height: 35px !important;
        }

        .card-wrapper.expandable {
            padding: 16px;
            justify-content: center;
        }

        .card-description {
            margin-top: 12px;
            font-size: 14px;
        }
    }

    @media (min-width: 992px) and (max-width: 1024px) {
        .card-wrapper.expandable {
            width: 275px;
        }

        .card-image-height {
            border-radius: 48px;
        }

        .card-wrapper.expanded {
            width: 53px;
            border-radius: 15px;
        }

        .card-wrapper.expandable img {
            width: 50px !important;
            height: 50px !important;
        }

        .card-wrapper.expanded img {
            width: 43px !important;
            height: 43px !important;
        }

        .card-description {
            margin-top: 12px;
            font-size: 15px;
        }
    }

    @media (min-width: 1024px) and (max-width: 1110px) {
        .card-wrapper.expandable {
            width: 300px;
        }

        .card-image-height {
            border-radius: 48px;
        }

        .card-wrapper.expanded {
            width: 58px;
        }

        .card-wrapper.expandable img {
            width: 50px !important;
            height: 50px !important;
        }

        .card-wrapper.expanded img {
            width: 43px !important;
            height: 43px !important;
        }

        .card-description {
            margin-top: 12px;
            font-size: 15px;
        }
    }

    @media (min-width: 1110px) and (max-width: 1200px) {
        .card-wrapper.expandable {
            width: 320px;
        }

        .card-image-height {
            border-radius: 48px;
        }

        .card-wrapper.expanded {
            width: 55px;
        }

        .card-wrapper.expandable img {
            width: 50px !important;
            height: 50px !important;
        }

        .card-wrapper.expanded img {
            width: 43px !important;
            height: 43px !important;
        }
    }

    @media (min-width: 1200px) and (max-width: 1350px) {
        .card-wrapper.expandable {
            width: 350px;
        }

        .card-image-height {
            border-radius: 48px;
        }

        .card-wrapper.expanded {
            width: 70px;
        }

        .card-wrapper.expandable img {
            width: 50px !important;
            height: 50px !important;
        }

        .card-wrapper.expanded img {
            width: 43px !important;
            height: 43px !important;
        }
    }

    @media (min-width: 1350px) and (max-width: 1400px) {
        .card-wrapper.expandable {
            width: 365px;
        }

        .card-image-height {
            border-radius: 48px;
        }

        .card-wrapper.expanded {
            width: 72px;
        }

        .card-wrapper.expandable img {
            width: 50px !important;
            height: 50px !important;
        }

        .card-wrapper.expanded img {
            width: 43px !important;
            height: 43px !important;
        }
    }

    @media (min-width: 1400px) {
        .card-wrapper.expandable {
            width: 380px;
        }

        .card-image-height {
            border-radius: 48px;
        }

        .card-wrapper.expanded {
            width: 88px;
        }
    }
</style>


<div class="container my-5 overflow-hidden">
    <div class="row g-md-5 g-3">
        <div class="col-12 col-md-4 col-lg-4">
            <img src="./assets/images/card-icons/mobile_intellectual.png" alt="Mobile Intellectual"
                class="d-block d-md-none card-image-height" />
            <img src="./assets/images/card-icons/tab_intellectual.png" alt="Tablet Intellectual"
                class="card-image-height d-none d-md-block d-lg-none" />
            <img src="./assets/images/card-icons/intellectual.png" alt="Desktop Intellectual"
                class="card-image-height d-none d-lg-block" />
        </div>

        <div class="col-12 col-md-8 col-lg-8 p-0 p-md-0">
            <div class="row custom-gap" id="intellectual">

            </div>
        </div>
    </div>
</div>

<div class="container my-5 overflow-hidden">
    <div class="row g-md-5 g-3">
        <div class="col-12 col-md-4 col-lg-4">
            <img src="./assets/images/card-icons/mobile_emotional.png" alt="Mobile Emotional"
                class="d-block d-md-none card-image-height" />
            <img src="./assets/images/card-icons/tab_emotional.png" alt="Tablet Emotional"
                class="card-image-height d-none d-md-block d-lg-none" />
            <img src="./assets/images/card-icons/emotional.png" alt="Desktop Emotional"
                class="card-image-height d-none d-lg-block" />
        </div>

        <div class="col-12 col-md-8 col-lg-8 p-0 p-md-0">
            <div class="row custom-gap" id="emotional">

            </div>
        </div>
    </div>
</div>

<div class="container my-5 overflow-hidden">
    <div class="row g-md-5 g-3">
        <div class="col-12 col-md-4 col-lg-4">
            <img src="./assets/images/card-icons/mobile_physical.png" alt="Mobile Physical"
                class="d-block d-md-none card-image-height" />
            <img src="./assets/images/card-icons/tab_physical.png" alt="Tablet Physical"
                class="card-image-height d-none d-md-block d-lg-none" />
            <img src="./assets/images/card-icons/physical.png" alt="Desktop Physical"
                class="card-image-height d-none d-lg-block" />
        </div>

        <div class="col-12 col-md-8 col-lg-8 p-0 p-md-0">
            <div class="row custom-gap" id="physical">

            </div>
        </div>
    </div>
</div>





<script src="./assets/js/our-philosophy.js"></script>
<script src="./assets/js/intellectual.js"></script>
<script src="./assets/js/emotional.js"></script>
<script src="./assets/js/physical.js"></script>
