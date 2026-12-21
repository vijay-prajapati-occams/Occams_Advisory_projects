<style>
    .about-us-banner {
        background-image: url('./assets/images/about-us-images/about-us-banner.webp');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
    }
</style>

<section class="about-us-banner">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="banner-title-box">
                    <h1 class="heading-2">About Us</h1>
                </div>
            </div>
        </div>
    </div>
</section>

@push('bottom_script')
<script>
$(document).ready(function () {
    $('.nav-main-box').addClass('nav-logo');
    $('.logo_mobile').attr('src', 'https://occamsadvisory.com/wp-content/uploads/2023/09/white_logo.svg');
    $('.ham-menu span').css('background-color', 'white');
});

$(window).scroll(function () {
    if ($(document).scrollTop() > 50) {
        $('.logo_mobile').attr('src', 'https://occamsadvisory.com/wp-content/uploads/2023/09/Occams_Logo_SVG.svg');
        $('.ham-menu span').css('background-color', '#0087bd');
    } else {
        $('.logo_mobile').attr('src', 'https://occamsadvisory.com/wp-content/uploads/2023/09/white_logo.svg');
        $('.ham-menu span').css('background-color', 'white');
    }
});
</script>
@endpush
