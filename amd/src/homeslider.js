define(['jquery', 'theme_academi/slick'], function($) {
    'use strict';

    /**
     * Hide the text of a slide, so it is not seen while the slide moves in.
     * @param {jQuery} $slide The slide.
     */
    function holdText($slide) {
        $slide.find('.slide-text').removeClass('overlay-in').addClass('slide-text-pending');
        $slide.find('.heading-content [data-animation]').each(function() {
            $(this).removeClass($(this).attr('data-animation')).addClass('slide-text-pending');
        });
    }

    /**
     * Play the text animation of a slide, which the styles (carousel.scss) run and stagger.
     * The overlay box behind the text fades in first, just before the text.
     * @param {jQuery} $slide The slide.
     */
    function playText($slide) {
        $slide.find('.slide-text').removeClass('slide-text-pending').addClass('overlay-in');
        $slide.find('.heading-content [data-animation]').each(function() {
            $(this).removeClass('slide-text-pending').addClass($(this).attr('data-animation'));
        });
    }

    /**
     * Show the text of the current slide only. Slick adds copies of the slides to loop without a jump, so
     * each copy is kept in the same state as its slide.
     * @param {Object} slick Slick instance.
     * @param {Number} current Index of the current slide.
     */
    function updateText(slick, current) {
        slick.$slideTrack.children('.slick-slide').each(function() {
            var index = parseInt($(this).attr('data-slick-index'), 10);
            var slide = ((index % slick.slideCount) + slick.slideCount) % slick.slideCount;
            if (slide === current) {
                playText($(this));
            } else {
                holdText($(this));
            }
        });
    }

    return {
        init: function(selector, options) {
            var $slider = $(selector);
            if (!$slider.length) {
                return;
            }
            var $controls = $slider.siblings('.controls');
            var shown = 0;

            $slider.on('init', function(e, slick) {
                updateText(slick, shown);
            }).on('afterChange', function(e, slick, current) {
                // A swipe that is let go too early returns to the same slide.
                if (current !== shown) {
                    shown = current;
                    updateText(slick, current);
                }
            });

            $slider.slick({
                prevArrow: $controls.find('.prevBtn'),
                nextArrow: $controls.find('.nextBtn'),
                autoplay: options.autoplay === 'true',
                autoplaySpeed: options.interval,
                speed: 1400,
                cssEase: 'ease-in-out',
                infinite: true,
                // Swipe on touch screens only, so the text can still be selected with the mouse.
                draggable: false,
                rows: 0,
                rtl: $('body').hasClass('dir-rtl')
            });
        }
    };
});
