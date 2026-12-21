<style>
    .card-wrapper {
        display: flex;
        flex-direction: column;
        text-align: left;
        background: #F2F2F2;
        color: #000;
        cursor: pointer;
        overflow: hidden;
        transition: all 0.9s ease-in-out;
        position: relative;
    }

    .card-wrapper.expanded {
        width: 80px;
        height: 580px;
        align-items: center;
        justify-content: center;
        border-radius: 20px;
    }

    .card-wrapper.expandable {
        width: 400px;
        height: 580px;
        border-radius: 40px;
        padding: 120px 45px;
    }

    .card-content {
        display: flex;
        width: 100%;
        transition: transform 0.9s ease-in-out;
    }

    .card-content.expanded {
        flex-direction: row;
        align-items: center;
        gap: 30px;
        transform: rotate(-90deg);
        position: relative;
        top: 30%;
    }

    .card-content.expandable {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
        transform: rotate(0deg);
    }
    .card-description p{
        font-size: 18px;
    }

    .card-wrapper h6 {
        white-space: nowrap;
    font-size: 32px;
    font-weight: 400 !important;
    }

    .card-wrapper img {
        object-fit: contain;
        transition: all 0.6s ease-in-out;
    }

    .card-wrapper.expandable img {
        width: 50px;
        height: 50px;
    }

    .card-wrapper.expanded img {
        width: 50px;
        height: 50px;
    }

    .card-description {
        margin-top: 20px;
        animation: slide 0.9s ease-in;
    }

    .custom-gap {
        row-gap: 20px;
        column-gap: 20px;
        width: 100%;
        margin-right: auto;
        margin-left: auto;
    }

    #emotional {
        justify-content: center;
        margin-left: auto;
        margin-right: auto;
    }

    @keyframes slide {
        0% {
            transform: translateX(300px);
        }

        100% {
            transform: translateX(0);
        }
    }

    /* Responsive */

    @media (max-width: 991px) {
        .tariff-cards-row {
            row-gap: 18px !important;
        }

        .card-wrapper h6 {
            font-size: 20px;
        }

        .card-description p {
            font-size: 14px;
        }

        #emotional {
            width: 100%;
            padding-left: 0;
            padding-right: 0;
        }

        .custom-gap {
            width: 100%;
            row-gap: 16px;
            column-gap: 16px;
            margin-left: 0;
            margin-right: 0;
        }

        #emotional > [class*="col-"] {
            padding-left: 0;
            padding-right: 0;
        }

        .card-wrapper {
            width: auto;
            max-width: 100%;
        }

        .card-wrapper.expanded {
            width: 100% !important;
            height: 90px;
            border-radius: 20px;
        }

        .card-wrapper.expandable {
            width: 100% !important;
            height: 200px !important;
            border-radius: 15px;
            padding: 22px;
            justify-content: center;
            gap: 20px;
        }

        .card-content.expanded {
            transform: rotate(0deg);
            gap: 30px;
            top: 0%;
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
    }

    @media (min-width: 768px) {
        .card-wrapper .card-icon {
            position: absolute;
            top: 25%;
        }
    }

    @media (min-width: 992px) {
        .custom-gap {
            width: fit-content;
        }
    }

    @media (min-width: 768px) and (max-width: 800px) {
        .tariff-cards-row {
            row-gap: 20px;
        }

        .card-wrapper.expandable {
            width: 250px;
            height: 360px !important;
            border-radius: 15px;
        }

        .card-wrapper.expanded {
            width: 60px;
            height: 360px !important;
            border-radius: 15px;
        }

        .card-wrapper.expandable img {
            width: 45px !important;
            height: 45px !important;
        }

        .card-wrapper.expanded img {
            width: 30px !important;
            height: 30px !important;
        }

        .card-wrapper.expandable {
            padding: 16px;
            justify-content: center;
        }

        .card-description {
            margin-top: 12px;
            font-size: 14px;
        }

        .card-wrapper.expandable .card-icon {
            top: 30px !important;
        }
    }

    @media (min-width: 800px) and (max-width: 992px) {
        .tariff-cards-row {
            row-gap: 20px;
        }

        .card-wrapper.expandable {
            width: 270px;
            height: 390px !important;
            border-radius: 15px;
        }

        .card-wrapper.expanded {
            width: 62px;
            height: 390px !important;
            border-radius: 15px;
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

        .card-wrapper.expandable .card-icon {
            top: 45px !important;
        }
    }

    @media (min-width: 992px) and (max-width: 1024px) {
        .tariff-cards-row {
            row-gap: 20px;
        }

        .card-wrapper.expandable {
            width: 320px;
            height: 450px !important;
        }

        .card-wrapper.expanded {
            width: 66px;
            height: 450px !important;
            border-radius: 15px;
        }

        .card-wrapper.expandable img {
            width: 50px !important;
            height: 50px !important;
        }

        .card-wrapper.expanded img {
            width: 40px !important;
            height: 40px !important;
        }

        .card-description {
            margin-top: 12px;
            font-size: 15px;
        }

        .card-wrapper.expandable .card-icon {
            top: 50px !important;
        }
    }

    @media (min-width: 1024px) and (max-width: 1110px) {
        .card-wrapper.expandable {
            width: 310px;
            height: 465px !important;
        }

        .card-wrapper.expanded {
            width: 70px;
            height: 465px !important;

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

        .card-wrapper.expandable .card-icon {
            top: 50px !important;
        }
    }

    @media (min-width: 1110px) and (max-width: 1200px) {
        .card-wrapper.expandable {
            width: 330px;
            height: 465px !important;
        }

        .card-wrapper.expanded {
            width: 65px;
            height: 465px !important;
        }

        .card-wrapper.expandable img {
            width: 50px !important;
            height: 50px !important;
        }

        .card-wrapper.expanded img {
            width: 43px !important;
            height: 43px !important;
        }

        .card-wrapper.expandable .card-icon {
            top: 50px !important;
        }
    }

    @media (max-width: 991px) {
        .card-wrapper .card-icon {
            position: static !important;
            top: auto !important;
        }

        .card-content.expanded {
            transform: rotate(0deg) !important;
            top: 0 !important;
        }

        .card-wrapper.expanded {
            width: 100% !important;
            height: 90px !important;
            padding: 0 16px !important;
            align-items: flex-start !important;
            border-radius: 20px;
        }

        .card-wrapper.expandable {
            width: 100% !important;
            height: 200px !important;
            padding: 22px !important;
            justify-content: center;
            border-radius: 15px;
        }
    }
</style>





<div class="container">
    <div class="row g-md-4 g-3 justify-content-center align-items-center tariff-cards-row">
        <div style="margin-top: 0px;" class="col-12 col-md-12 col-lg-auto d-flex justify-content-center">
            <img src="./assets/images/tarrif-refund/mobile-easy-process.svg" alt="Mobile Emotional"
                class="d-block d-lg-none "  style="width: 100%;"/>
            <img src="./assets/images/tarrif-refund/easy-process.svg" alt="Desktop Emotional"
                class="img-fluid d-none d-lg-block" />
        </div>

        <div style="margin-top: 0px;" class="col-12 col-md-12 col-lg-auto d-flex justify-content-center">
            <div class="row custom-gap justify-content-center mx-auto" id="emotional">

            </div>
        </div>
    </div>
</div>
