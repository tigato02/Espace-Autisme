(function ($) {
    'use strict'

    $(document).ready(function () {

        // Attachment lightbox
        $('.bbp-attachments li a.bbpc-lightbox').on('click', function (e) {
            e.preventDefault();
            $('body').append($('<div class="bbpc-attachment-lightbox"><div class="bbpc-attachment-lightbox-inner"><span>&times;</span><img src="' + $(this).attr('href') + '"></div></div>'));

            // if click on close button
            $('.bbpc-attachment-lightbox > .bbpc-attachment-lightbox-inner > span').on('click', function () {
                $('.bbpc-attachment-lightbox').remove();
            });

            // if click on outside of image, if click is on image then it will not close
            $('.bbpc-attachment-lightbox').on('click', function (e) {
                if (e.target === this) {
                    $('.bbpc-attachment-lightbox').remove();
                }
            });
        });

        $(document).on('click', '.bbpc-nav-notification', function (e) {
            console.log('Notification click intercepted');

            // Only toggle if the click is on the icon or the link, not inside the dropdown itself
            if ($(e.target).closest('.bbpc-notification-wrap').length) {
                console.log('Clicked inside wrap, returning');
                return;
            }

            e.preventDefault();
            e.stopPropagation();

            var $this = $(this);
            var $wrap = $this.find('.bbpc-notification-wrap');

            if ($this.hasClass('active')) {
                console.log('Closing dropdown');
                $this.removeClass('active');
                $wrap.hide();
                $wrap.attr('style', 'display: none !important');
            } else {
                console.log('Opening dropdown');
                // Close other open notifications first
                $('.bbpc-nav-notification').removeClass('active');
                $('.bbpc-nav-notification .bbpc-notification-wrap').hide();
                $('.bbpc-nav-notification .bbpc-notification-wrap').attr('style', 'display: none !important');

                $this.addClass('active');
                $wrap.show();
                $wrap.attr('style', 'display: block !important');
            }
        });

        $(document).on('click', function (e) {
            if (!$(e.target).closest('.bbpc-nav-notification').length) {
                $('.bbpc-nav-notification').removeClass('active');
                $('.bbpc-nav-notification .bbpc-notification-wrap').hide();
                $('.bbpc-nav-notification .bbpc-notification-wrap').attr('style', 'display: none !important');
            }
        });





        $('.bbpc-mark-all-as-read').on('click', function () {
            $.ajax({
                url: bbpc_pro_localize_script.ajaxurl,
                type: 'post',
                data: {
                    action: 'bbpc_mark_all_as_read',
                    nonce: bbpc_pro_localize_script.nonce
                },
                success: function (response) {
                    $('.bbpc-notification-item').removeClass('bbpc-notify-unread');
                    $('.bbpc-notify-read').remove();
                    $('.bbpc-nav-notification sup').remove();
                }
            });
        });

        // Load more notifications
        $(document).on('click', '.bbpc-load-more-notifications', function (e) {
            e.preventDefault();
            var $btn = $(this);
            var $wrap = $btn.closest('.bbpc-notification-wrap');
            var offset = parseInt($wrap.attr('data-offset'));
            var $footer = $btn.closest('.bbpc-notification-footer');

            if ($btn.hasClass('loading')) {
                return;
            }

            // Create and show skeleton loader
            var skeletonHtml =
                '<div class="bbpc-notification-loader">' +
                '<div class="loader-circle"></div>' +
                '<div class="bars">' +
                '<div class="loader-bar"></div>' +
                '<div class="loader-bar"></div>' +
                '</div>' +
                '</div>';

            $btn.addClass('loading').hide();
            $footer.prepend(skeletonHtml);

            $.ajax({
                url: bbpc_pro_localize_script.ajaxurl,
                type: 'post',
                data: {
                    action: 'bbpc_load_more_notifications',
                    offset: offset,
                    nonce: bbpc_pro_localize_script.nonce
                },
                success: function (response) {
                    if (response.html) {
                        $footer.before(response.html);
                        $wrap.attr('data-offset', response.new_offset);

                        if (!response.has_more) {
                            $footer.hide();
                        }
                    } else {
                        $footer.hide();
                    }
                },
                error: function () {
                    console.error('Error loading more notifications');
                },
                complete: function () {
                    $btn.removeClass('loading').show();
                    $footer.find('.bbpc-notification-loader').remove();
                }
            });
        });

    });
})(jQuery);
