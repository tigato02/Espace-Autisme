/**
 * Social Login JavaScript
 *
 * @package Forumax_Pro
 * @subpackage SocialLogin
 */

(function ($) {
	'use strict';

	var FRMX_Social_Login = {

		init: function () {
			this.bindEvents();
		},

		bindEvents: function () {
			$(document).on('click', '.frmx-social-login-btn', this.handleSocialLogin);
		},

		handleSocialLogin: function (e) {
			e.preventDefault();

			var $button = $(this);
			var provider = $button.data('provider');
			var redirectTo = window.location.href;

			// Check if there is a redirect_to in the current URL
			var urlParams = new URLSearchParams(window.location.search);
			if (urlParams.has('redirect_to')) {
				redirectTo = urlParams.get('redirect_to');
			}

			if (!provider) {
				return;
			}

			// Open popup window
			var width = 600, height = 600;
			var left = (screen.width / 2) - (width / 2);
			var top = (screen.height / 2) - (height / 2);
			var popup = window.open('', 'frmx_social_login', 'width=' + width + ',height=' + height + ',top=' + top + ',left=' + left + ',status=no,resizable=yes,scrollbars=yes');

			if (popup) {
				popup.document.write('<div style="display:flex;justify-content:center;align-items:center;height:100vh;font-family:sans-serif;">Logging in...</div>');
			}

			// Make AJAX request
			$.ajax({
				url: frmx_social_login.ajax_url,
				type: 'POST',
				data: {
					action: 'social_login',
					provider: provider,
					nonce: frmx_social_login.nonce,
					redirect_to: redirectTo,
					is_popup: 1
				},
				success: function (response) {
					$button.removeClass('loading');

					if (response.success && response.data.redirect) {
						if (popup) {
							popup.location.href = response.data.redirect;
						} else {
							window.location.href = response.data.redirect;
						}
					} else {
						if (popup) {
							popup.close();
						}
						// Show error message
						var errorMessage = response.data && response.data.message ?
							response.data.message :
							frmx_social_login.i18n.error_generic;

						FRMX_Social_Login.showError(errorMessage);
					}
				},
				error: function (xhr, status, error) {
					$button.removeClass('loading');
					if (popup) {
						popup.close();
					}
					FRMX_Social_Login.showError(frmx_social_login.i18n.error_generic);
				}
			});
		},

		showError: function (message) {
			// Remove existing error messages
			$('.frmx-social-login-error').remove();

			// Create and show error message
			var $error = $('<div class="frmx-social-login-error" style="color: #dc3232; margin: 10px 0; padding: 8px 12px; background: #fff; border: 1px solid #dc3232; border-radius: 4px;">' + message + '</div>');

			$('.frmx-social-login').prepend($error);

			// Auto-hide after 5 seconds
			setTimeout(function () {
				$error.fadeOut(function () {
					$(this).remove();
				});
			}, 5000);
		}
	};

	// Initialize when document is ready
	$(document).ready(function () {
		FRMX_Social_Login.init();
	});

})(jQuery);
