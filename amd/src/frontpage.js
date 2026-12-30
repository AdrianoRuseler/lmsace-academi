define(['jquery', 'theme_academi/slick'], function($) {
    'use strict';
    return {
        /**
         * Start the slider of the course cards.
         * @param {String} selector
         */
        init: function(selector) {
            $(selector).slick({
                arrows: true,
                dots: true,
                swipe: true,
                infinite: false,
                slidesToShow: 4,
                slidesToScroll: 4,
                rows: 0,
                rtl: $('body').hasClass('dir-rtl'),
                responsive: [
                    {
                        breakpoint: 991,
                        settings: {
                            slidesToShow: 3,
                            slidesToScroll: 3,
                        }
                    },
                    {
                        breakpoint: 767,
                        settings: {
                            slidesToShow: 2,
                            slidesToScroll: 2,
                        }
                    },
                    {
                        breakpoint: 575,
                        settings: {
                            slidesToShow: 1,
                            slidesToScroll: 1,
                        }
                    }
                ],
            });
        },
    };
});
