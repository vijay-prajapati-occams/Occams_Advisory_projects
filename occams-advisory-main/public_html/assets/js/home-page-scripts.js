
// hero section slider 

$(function() {
    const $heroSlider = $('.home_slick-carousel');
    const $stickerSlider = $('.sticker_slick');

    if ($heroSlider.length && typeof $.fn.slick === 'function' && !$heroSlider.hasClass('slick-initialized')) {
        $heroSlider.slick({
            infinite: true,
            slidesToShow: 1,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 8000,
            arrows: false,
            dots: false
        });
    }

    if ($stickerSlider.length && typeof $.fn.slick === 'function' && !$stickerSlider.hasClass('slick-initialized')) {
        $stickerSlider.slick({
            infinite: true,
            slidesToShow: 1,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 1500,
            arrows: false,
            dots: true
        });
    }
});
