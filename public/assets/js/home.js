(function ($) {
    'use strict';

    $(function () {
        const quotes = $('.hm-quotes');

        // "Read more" is only shown on testimonials that are cut off.
        function markLongQuotes() {
            quotes.find('.hm-quote:not(.is-open)').each(function () {
                const text = this.querySelector('blockquote');
                this.querySelector('.hm-quote__more').hidden = text.scrollHeight <= text.clientHeight + 2;
            });
        }

        quotes.on('init setPosition', markLongQuotes);
        quotes.on('click', '.hm-quote__more', function () {
            const open = $(this).closest('.hm-quote').toggleClass('is-open').hasClass('is-open');
            $(this).text(open ? 'Show less' : 'Read more').attr('aria-expanded', open);
        });

        quotes.slick({
            slidesToShow: 3,
            infinite: false,
            prevArrow: '[data-quotes="prev"]',
            nextArrow: '[data-quotes="next"]',
            responsive: [
                {breakpoint: 1100, settings: {slidesToShow: 2}},
                {breakpoint: 700, settings: {slidesToShow: 1}}
            ]
        });

        if (document.fonts) {
            document.fonts.ready.then(markLongQuotes);
        }
    });
}(jQuery));
