/**
 * Forumax Pro - Real-time Topic Alerts
 */
; (function ($) {
    'use strict';

    const RealTimeAlerts = {
        lastCheck: null,
        config: null,

        init: function () {
            if (typeof bbpc_pro_localize_script === 'undefined' || !bbpc_pro_localize_script.real_time_alerts) {
                return;
            }

            this.config = bbpc_pro_localize_script.real_time_alerts;

            // weak comparison to catch '1', 1, 'true', true
            if (this.config.enabled != true && this.config.enabled != 'true' && this.config.enabled != 1 && this.config.enabled != '1') {
                return;
            }

            this.lastCheck = this.config.now;
            this.startPolling();
        },

        startPolling: function () {
            const self = this;
            const interval = parseInt(this.config.interval) * 1000;

            setInterval(function () {
                self.checkNewTopics();
            }, interval);
        },

        checkNewTopics: function () {
            const self = this;

            $.ajax({
                url: bbpc_pro_localize_script.ajaxurl,
                type: 'POST',
                data: {
                    action: 'forumax_check_new_topics',
                    nonce: bbpc_pro_localize_script.nonce,
                    last_check: self.lastCheck
                },
                success: function (response) {
                    if (response.success) {
                        if (response.data.count > 0) {
                            self.showNotification(response.data.count, response.data.url);
                        }
                        // Update lastCheck from server time to ensure synchronization
                        if (response.data.now) {
                            self.lastCheck = response.data.now;
                        }
                    }
                }
            });
        },

        showNotification: function (count, url) {
            const self = this;
            const label = this.config.label.replace('%d', count);

            // Remove existing notification if any
            $('.forumax-rt-alert').remove();

            const $alert = $('<div class="forumax-rt-alert">' +
                '<div class="forumax-rt-alert-content">' +
                '<span class="forumax-rt-alert-icon"><i class="icon_chat_alt"></i></span>' +
                '<span class="forumax-rt-alert-text">' + label + '</span>' +
                '</div>' +
                '</div>');

            $('body').append($alert);

            // Animate in
            setTimeout(function () {
                $alert.addClass('is-visible');
            }, 100);

            $alert.on('click', function () {
                window.location.href = url;
            });

            // Auto-hide after 10 seconds if not clicked
            setTimeout(function () {
                $alert.removeClass('is-visible');
                setTimeout(function () {
                    $alert.remove();
                }, 500);
            }, 10000);
        }
    };

    $(document).ready(function () {
        RealTimeAlerts.init();
    });

})(jQuery);
