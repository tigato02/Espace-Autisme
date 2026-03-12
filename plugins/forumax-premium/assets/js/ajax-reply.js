/**
 * Forumax Pro - AJAX Reply Handler
 *
 * Intercepts the bbPress reply form submission and handles it via AJAX,
 * appending the new reply to the replies list without a page reload.
 *
 * @package Forumax_Pro
 * @since   2.2.0
 */
; (function ( $ ) {
	'use strict';

	/**
	 * AJAX Reply Module
	 */
	var FrmxAjaxReply = {

		/**
		 * Cache DOM elements
		 */
		$form: null,
		$submitBtn: null,
		$repliesContainer: null,
		$contentField: null,
		isSubmitting: false,
		lastReplyId: 0,
		pollTimer: null,

		/**
		 * Initialize the AJAX reply handler.
		 */
		init: function () {
			this.$form = $( '#new-post' ).closest( '.bbp-reply-form' ).find( 'form#new-post' );

			if ( ! this.$form.length ) {
				return;
			}

			this.$submitBtn = this.$form.find( '#bbp_reply_submit' );
			this.$repliesContainer = $( '.reply-result' );

			// If no .reply-result exists, find the replies loop container.
			if ( ! this.$repliesContainer.length ) {
				this.$repliesContainer = $( '.bbp-replies' ).find( '.reply-result' );
			}

			// Fallback: find any replies container.
			if ( ! this.$repliesContainer.length ) {
				this.$repliesContainer = $( '#topic-' + frmx_ajax_reply.topic_id + '-replies .reply-result' );
			}

			// Last resort fallback: use the replies wrapper directly.
			if ( ! this.$repliesContainer.length ) {
				this.$repliesContainer = $( '#topic-' + frmx_ajax_reply.topic_id + '-replies' );
			}

			// Track the last reply ID for polling.
			this.lastReplyId = parseInt( frmx_ajax_reply.last_reply_id, 10 ) || 0;

			this.bindEvents();
			this.startPolling();
		},

		/**
		 * Bind event handlers.
		 */
		bindEvents: function () {
			this.$form.on( 'submit', $.proxy( this.handleSubmit, this ) );
		},

		/**
		 * Handle form submission via AJAX.
		 *
		 * @param {Event} e The form submit event.
		 */
		handleSubmit: function ( e ) {
			e.preventDefault();

			if ( this.isSubmitting ) {
				return;
			}

			var replyContent = this.getReplyContent();

			if ( ! replyContent || ! replyContent.trim() ) {
				this.showNotice( frmx_ajax_reply.i18n.empty_content, 'error' );
				return;
			}

			this.isSubmitting = true;
			this.setLoadingState( true );

			var formData = new FormData();
			formData.append( 'action', 'frmx_ajax_reply' );
			formData.append( '_wpnonce', frmx_ajax_reply.nonce );
			formData.append( 'bbp_topic_id', frmx_ajax_reply.topic_id );
			formData.append( 'bbp_reply_content', replyContent );

			// Include reply-to ID if threaded reply.
			var replyTo = this.$form.find( 'input[name="bbp_reply_to"]' ).val();
			if ( replyTo ) {
				formData.append( 'bbp_reply_to', replyTo );
			}

			// Include subscription checkbox.
			if ( this.$form.find( '#bbp_topic_subscription' ).is( ':checked' ) ) {
				formData.append( 'bbp_topic_subscription', 'bbp_subscribe' );
			}

			// Include anonymous reply checkbox.
			if ( this.$form.find( '#anonymous_reply' ).is( ':checked' ) ) {
				formData.append( 'anonymous_reply', '1' );
			}

			// Include private reply checkbox.
			if ( this.$form.find( '#bbp_private_reply' ).is( ':checked' ) ) {
				formData.append( 'bbp_private_reply', '1' );
			}

			// Include best answer (solved topic) checkbox.
			if ( this.$form.find( '#forumax_solve_topic' ).is( ':checked' ) ) {
				formData.append( 'bbp_best_answer', '1' );
			}

			// Include file attachments.
			this.$form.find( 'input[name="bbpc_attachment[]"]' ).each( function () {
				var files = this.files;
				if ( files && files.length > 0 ) {
					for ( var i = 0; i < files.length; i++ ) {
						formData.append( 'bbpc_attachment[]', files[ i ] );
					}
				}
			} );

			var self = this;

			$.ajax( {
				url: frmx_ajax_reply.ajaxurl,
				type: 'POST',
				data: formData,
				processData: false,
				contentType: false,
				success: function ( response ) {
					if ( response.success ) {
						self.onSuccess( response.data );
					} else {
						self.onError( response.data.message );
					}
				},
				error: function () {
					self.onError( frmx_ajax_reply.i18n.error );
				},
				complete: function () {
					self.isSubmitting = false;
					self.setLoadingState( false );
				}
			} );
		},

		/**
		 * Handle successful reply submission.
		 *
		 * @param {Object} data Response data containing HTML and reply info.
		 */
		onSuccess: function ( data ) {
			// Handle pending reply (awaiting approval).
			if ( data.pending ) {
				this.clearForm();
				this.showNotice( data.message, 'success' );
				return;
			}

			// If replies container doesn't exist (first reply), create it.
			if ( ! this.$repliesContainer.length ) {
				var $wrapper = $( '<div id="topic-' + frmx_ajax_reply.topic_id + '-replies" class="all-answers"><div class="reply-result"></div></div>' );
				this.$form.closest( '.bbp-reply-form' ).before( $wrapper );
				this.$repliesContainer = $wrapper.find( '.reply-result' );
			}

			// Append the new reply to the container.
			var $newReply = $( data.html ).hide();
			this.$repliesContainer.append( $newReply );

			// Animate the new reply into view.
			$newReply.slideDown( 400, function () {
				$( this ).addClass( 'frmx-reply-highlight' );

				// Remove highlight after animation.
				setTimeout( function () {
					$newReply.removeClass( 'frmx-reply-highlight' );
				}, 3000 );
			} );

			// Scroll to the new reply.
			$( 'html, body' ).animate( {
				scrollTop: $newReply.offset().top - 100
			}, 500 );

			// Clear the reply form.
			this.clearForm();

			// Update reply count if visible.
			this.updateReplyCount( data.reply_count );

			// Track the new reply ID for polling.
			if ( data.reply_id && data.reply_id > this.lastReplyId ) {
				this.lastReplyId = data.reply_id;
			}

			// Show success notice.
			this.showNotice( data.message, 'success' );

			// Re-initialize frmxNiceSelect on new reply admin links.
			if ( $.fn.frmxNiceSelect ) {
				$newReply.find( '.bbp-admin-dropdown-menu.frmx-admin-links-select' ).each( function () {
					var $select = $( this );
					$select.nextAll( '.nice-select, .frmx-nice-select' ).remove();
					$select.frmxNiceSelect();
					$select.next( '.frmx-nice-select' ).removeClass( 'nice-select' );
				} );
			}

			// Trigger custom event for other scripts to hook into.
			$( document ).trigger( 'frmx_ajax_reply_success', [ data ] );
		},

		/**
		 * Handle reply submission error.
		 *
		 * @param {string} message Error message to display.
		 */
		onError: function ( message ) {
			this.showNotice( message || frmx_ajax_reply.i18n.error, 'error' );
		},

		/**
		 * Get the reply content from the editor.
		 *
		 * Supports both TinyMCE visual editor and plain textarea.
		 *
		 * @return {string} The reply content.
		 */
		getReplyContent: function () {
			// Check for TinyMCE editor first.
			if ( typeof tinymce !== 'undefined' ) {
				var editor = tinymce.get( 'bbp_reply_content' );
				if ( editor && ! editor.isHidden() ) {
					return editor.getContent();
				}
			}

			// Fallback to textarea.
			var $textarea = this.$form.find( '#bbp_reply_content, textarea[name="bbp_reply_content"]' );
			return $textarea.val() || '';
		},

		/**
		 * Clear the reply form after successful submission.
		 */
		clearForm: function () {
			// Clear TinyMCE editor.
			if ( typeof tinymce !== 'undefined' ) {
				var editor = tinymce.get( 'bbp_reply_content' );
				if ( editor ) {
					editor.setContent( '' );
				}
			}

			// Clear textarea.
			this.$form.find( '#bbp_reply_content, textarea[name="bbp_reply_content"]' ).val( '' );

			// Reset checkboxes.
			this.$form.find( '#anonymous_reply' ).prop( 'checked', false );

			// Clear file attachments — reset inputs and remove extra rows.
			var $attachmentContainer = this.$form.find( '.bbpc_attachments' );
			if ( $attachmentContainer.length ) {
				// Remove all file inputs except the first one.
				$attachmentContainer.find( 'input[type="file"]' ).not( ':first' ).remove();

				// Clear the remaining file input.
				$attachmentContainer.find( 'input[type="file"]:first' ).val( '' );

				// Re-add the "Add another file" link if it was removed.
				if ( ! $attachmentContainer.find( '.bbpc-attachment-addfile' ).length ) {
					$attachmentContainer.append(
						'<a class="bbpc-attachment-addfile" href="#">' +
						( frmx_ajax_reply.i18n.add_file || '+ Add another file' ) +
						'</a>'
					);
				}
			}

			// Cancel any threaded reply.
			this.$form.find( 'input[name="bbp_reply_to"]' ).val( '0' );
			this.$form.find( '#bbp-cancel-reply-to-link' ).trigger( 'click' );
		},

		/**
		 * Toggle form loading state.
		 *
		 * @param {boolean} isLoading Whether the form is in a loading state.
		 */
		setLoadingState: function ( isLoading ) {
			if ( isLoading ) {
				this.$submitBtn
					.prop( 'disabled', true )
					.addClass( 'frmx-loading' );

				// Store original text and replace with spinner.
				this.$submitBtn.data( 'original-text', this.$submitBtn.text() );
				this.$submitBtn.html(
					'<span class="frmx-spinner"></span> ' + frmx_ajax_reply.i18n.submitting
				);
			} else {
				this.$submitBtn
					.prop( 'disabled', false )
					.removeClass( 'frmx-loading' );

				// Restore original button text.
				var originalText = this.$submitBtn.data( 'original-text' );
				if ( originalText ) {
					this.$submitBtn.text( originalText );
				}
			}
		},

		/**
		 * Update the visible reply count on the page.
		 *
		 * @param {number} count The new reply count.
		 */
		updateReplyCount: function ( count ) {
			if ( typeof count === 'undefined' ) {
				return;
			}

			// Update various reply count selectors.
			$( '.bbp-topic-reply-count .frmx-count, .topic-reply-count .frmx-count' ).text( count );
			$( '.bbp-reply-count-number' ).text( count );
		},

		/**
		 * Show a temporary notice above the reply form.
		 *
		 * @param {string} message Notice message text.
		 * @param {string} type    Notice type: 'success' or 'error'.
		 */
		showNotice: function ( message, type ) {
			// Remove any existing notices.
			$( '.frmx-ajax-reply-notice' ).remove();

			var iconSvg = '';
			if ( 'success' === type ) {
				iconSvg = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>';
			} else {
				iconSvg = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>';
			}

			var $notice = $(
				'<div class="frmx-ajax-reply-notice frmx-notice-' + type + '">' +
				   '<span class="frmx-notice-icon">' + iconSvg + '</span>' +
				   '<span class="frmx-notice-text">' + message + '</span>' +
				   '<button type="button" class="frmx-notice-close" aria-label="Close">&times;</button>' +
				'</div>'
			);

			// Insert before the form.
			this.$form.closest( '.bbp-reply-form' ).before( $notice );
			$notice.hide().slideDown( 300 );

			// Bind close button.
			$notice.find( '.frmx-notice-close' ).on( 'click', function () {
				$notice.slideUp( 200, function () {
					$( this ).remove();
				} );
			} );

			// Auto-remove after 5 seconds.
			setTimeout( function () {
				$notice.slideUp( 300, function () {
					$( this ).remove();
				} );
			}, 5000 );
		},

		/**
		 * Start polling for new replies from other users.
		 *
		 * Uses a two-step approach:
		 * 1. Lightweight heartbeat — just checks if new replies exist (cheap).
		 * 2. Fetch HTML — only when heartbeat confirms new replies (expensive).
		 *
		 * Also includes inactivity timeout to stop polling after 10 minutes.
		 */
		startPolling: function () {
			var self     = this;
			var interval = ( parseInt( frmx_ajax_reply.poll_interval, 10 ) || 30 ) * 1000;

			// Inactivity timeout: 10 minutes.
			this.inactivityLimit = 10 * 60 * 1000;
			this.lastActivity    = Date.now();

			// Track user activity to reset the inactivity timer.
			$( document ).on( 'mousemove.frmxPoll keydown.frmxPoll scroll.frmxPoll click.frmxPoll', function () {
				self.lastActivity = Date.now();

				// Restart polling if it was stopped due to inactivity.
				if ( ! self.pollTimer ) {
					self.pollTimer = setInterval( function () {
						self.heartbeat();
					}, interval );
				}
			} );

			this.pollTimer = setInterval( function () {
				self.heartbeat();
			}, interval );

			// Pause polling when the tab is hidden.
			$( document ).on( 'visibilitychange.frmxPoll', function () {
				if ( document.hidden ) {
					self.stopPolling();
				} else {
					self.lastActivity = Date.now();
					self.heartbeat();
					self.pollTimer = setInterval( function () {
						self.heartbeat();
					}, interval );
				}
			} );
		},

		/**
		 * Stop polling timer.
		 */
		stopPolling: function () {
			if ( this.pollTimer ) {
				clearInterval( this.pollTimer );
				this.pollTimer = null;
			}
		},

		/**
		 * Lightweight heartbeat — only checks if new replies exist.
		 *
		 * No HTML rendering on the server, just a transient cache read.
		 */
		heartbeat: function () {
			// Don't poll while submitting.
			if ( this.isSubmitting ) {
				return;
			}

			// Stop polling if user has been inactive for too long.
			if ( Date.now() - this.lastActivity > this.inactivityLimit ) {
				this.stopPolling();
				return;
			}

			var self = this;

			$.ajax( {
				url: frmx_ajax_reply.ajaxurl,
				type: 'POST',
				data: {
					action: 'frmx_reply_heartbeat',
					_wpnonce: frmx_ajax_reply.nonce,
					topic_id: frmx_ajax_reply.topic_id,
					last_reply_id: self.lastReplyId
				},
				success: function ( response ) {
					if ( response.success && response.data.has_new ) {
						// New replies found — fetch their full HTML.
						self.fetchNewReplies();
					}
				}
			} );
		},

		/**
		 * Fetch full HTML for new replies.
		 *
		 * Only called when heartbeat confirms new replies exist.
		 */
		fetchNewReplies: function () {
			var self = this;

			$.ajax( {
				url: frmx_ajax_reply.ajaxurl,
				type: 'POST',
				data: {
					action: 'frmx_fetch_new_replies',
					_wpnonce: frmx_ajax_reply.nonce,
					topic_id: frmx_ajax_reply.topic_id,
					last_reply_id: self.lastReplyId
				},
				success: function ( response ) {
					if ( response.success && response.data.new_replies && response.data.new_replies.length > 0 ) {
						self.appendPolledReplies( response.data );
					}
				}
			} );
		},

		/**
		 * Append new replies received from polling.
		 *
		 * @param {Object} data Response data with new_replies array.
		 */
		appendPolledReplies: function ( data ) {
			var self = this;

			// If replies container doesn't exist (first reply), create it.
			if ( ! self.$repliesContainer.length ) {
				var $wrapper = $( '<div id="topic-' + frmx_ajax_reply.topic_id + '-replies" class="all-answers"><div class="reply-result"></div></div>' );
				self.$form.closest( '.bbp-reply-form' ).before( $wrapper );
				self.$repliesContainer = $wrapper.find( '.reply-result' );
			}

			$.each( data.new_replies, function ( index, reply ) {
				// Avoid duplicates — check if reply already exists in DOM.
				if ( $( '#post-' + reply.id ).length ) {
					return true; // continue to next.
				}

				var $newReply = $( reply.html ).hide();
				self.$repliesContainer.append( $newReply );

				$newReply.slideDown( 400, function () {
					$( this ).addClass( 'frmx-reply-highlight' );

					setTimeout( function () {
						$newReply.removeClass( 'frmx-reply-highlight' );
					}, 3000 );
				} );

				// Re-initialize frmxNiceSelect on polled reply admin links.
				if ( $.fn.frmxNiceSelect ) {
					$newReply.find( '.bbp-admin-dropdown-menu.frmx-admin-links-select' ).each( function () {
						var $select = $( this );
						$select.nextAll( '.nice-select, .frmx-nice-select' ).remove();
						$select.frmxNiceSelect();
						$select.next( '.frmx-nice-select' ).removeClass( 'nice-select' );
					} );
				}
			} );

			// Update the last reply ID.
			if ( data.last_reply_id ) {
				this.lastReplyId = parseInt( data.last_reply_id, 10 );
			}

			// Update reply count.
			this.updateReplyCount( data.reply_count );

			// Trigger custom event.
			$( document ).trigger( 'frmx_ajax_reply_polled', [ data ] );
		}
	};

	/**
	 * Initialize on document ready.
	 */
	$( document ).ready( function () {
		if ( typeof frmx_ajax_reply !== 'undefined' && frmx_ajax_reply.enabled ) {
			FrmxAjaxReply.init();
		}
	} );

} )( jQuery );
