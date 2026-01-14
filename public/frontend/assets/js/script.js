// =================owl-carousel=============

$(document).ready(function () {
    $(".owl-carousel").owlCarousel({
        loop: true,
        margin: 10,
        nav: true,
        dots: false,
        autoplay: true,
        autoplayTimeout: 3000,
        responsive: {
            0: { items: 1 },
            600: { items: 2 },
            1000: { items: 1 }
        }
    });
});

jQuery(document).ready(function($) {
            $(".owl-carousel").owlCarousel();
            
        });

// =================products==================

$(".img-container").hover(function () {
    $(".img-container").removeClass("active");
    $(this).addClass("active")

});