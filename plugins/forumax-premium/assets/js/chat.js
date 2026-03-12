/**
 * Forumax Chat JavaScript
 *
 * Handles all chat interactions including messaging, file uploads, emoji picker,
 * and real-time updates via AJAX polling.
 *
 * @package Forumax_Pro
 */

(function ($) {
	'use strict';

	// Chat state
	const ForumaxChat = {
		currentUserId: null,
		currentConversation: null,
		isOpen: false,
		messages: [],
		sentMessageIds: [], // Track IDs of messages we've sent to prevent duplicates
		conversations: [],
		replyTo: null,
		attachment: null,
		pollingInterval: null,
		backgroundPollingInterval: null,
		pollIntervalMs: 2000,
		strings: {},
		lastSyncTime: null,
		pendingPollRequest: null,
		isWindowFocused: true,
		isInputFocused: false,
		consecutiveEmptyFetches: 0,
		consecutiveErrors: 0,
		lastActivity: Date.now(),
		lastMessageTime: Date.now(),
		minInterval: 2000,
		maxInterval: 10000,
		backoffMultiplier: 1.5,
		lastMessageId: 0,

		/**
		 * Initialize chat
		 */
		init: function () {
			if (typeof forumaxChat === 'undefined') {
				return;
			}

			this.currentUserId = parseInt(forumaxChat.currentUserId);
			this.strings = forumaxChat.strings || {};

			this.bindEvents();
			this.bindFocusEvents();
			this.loadUnreadCount();
			this.startBackgroundPolling();
		},

		/**
		 * Bind window and input focus events
		 */
		bindFocusEvents: function () {
			const self = this;

			window.addEventListener('focus', function () {
				self.isWindowFocused = true;
				self.consecutiveEmptyFetches = 0;
				self.consecutiveErrors = Math.max(0, self.consecutiveErrors - 1);
				self.updateActivity();
				if (self.isOpen && self.currentConversation) {
					self.pollNewMessages();
				}
			});

			window.addEventListener('blur', function () {
				self.isWindowFocused = false;
				self.adjustPollingInterval();
			});

			document.addEventListener('visibilitychange', function () {
				self.isWindowFocused = !document.hidden;
				if (self.isWindowFocused) {
					self.consecutiveEmptyFetches = 0;
					self.consecutiveErrors = Math.max(0, self.consecutiveErrors - 1);
					self.updateActivity();
					if (self.isOpen && self.currentConversation) {
						self.pollNewMessages();
					}
				} else {
					self.adjustPollingInterval();
				}
			});

			$(document).on('focus', '#forumax-chat-input', function () {
				self.isInputFocused = true;
				self.updateActivity();
			});

			$(document).on('blur', '#forumax-chat-input', function () {
				self.isInputFocused = false;
				self.adjustPollingInterval();
			});

			// Update activity on user interaction
			$(document).on('mousemove click keydown', function () {
				self.updateActivity();
			});
		},

		/**
		 * Update last activity time and adjust polling
		 */
		updateActivity: function () {
			this.lastActivity = Date.now();
			this.adjustPollingInterval();
		},

		/**
		 * Calculate and adjust polling interval based on state
		 */
		adjustPollingInterval: function () {
			const now = Date.now();
			const idleTime = now - this.lastActivity;
			const timeSinceLastMessage = now - this.lastMessageTime;
			let newInterval = this.minInterval;

			if (this.consecutiveErrors > 0) {
				const exp = Math.pow(this.backoffMultiplier, Math.min(this.consecutiveErrors, 5));
				newInterval = Math.min(this.maxInterval, this.minInterval * exp);
			} else if (!this.isWindowFocused && document.hidden) {
				newInterval = Math.min(this.maxInterval, this.minInterval + (idleTime / 60000) * 1000 + 2000);
			} else if (idleTime > 30000) {
				newInterval = this.minInterval + 500;
			}

			// Add backoff for consecutive empty fetches
			if (this.consecutiveEmptyFetches > 0) {
				newInterval += Math.min(3000, 300 * this.consecutiveEmptyFetches);
			}

			newInterval = Math.max(this.minInterval, Math.min(this.maxInterval, Math.round(newInterval)));

			if (newInterval !== this.pollIntervalMs) {
				const speedsUp = newInterval < this.pollIntervalMs;
				this.pollIntervalMs = newInterval;
				if (this.pollingInterval || this.backgroundPollingInterval) {
					this.restartTimers();
				}
				// If we just sped up to minInterval, trigger an immediate poll for that "instant" feel
				if (speedsUp && newInterval === this.minInterval && this.isOpen && this.currentConversation) {
					this.pollNewMessages();
				}
			}
		},

		/**
		 * Restart polling timers with current interval
		 */
		restartTimers: function () {
			if (this.pollingInterval) {
				this.stopPolling();
				this.startPolling();
			}
			if (this.backgroundPollingInterval) {
				this.stopBackgroundPolling();
				this.startBackgroundPolling();
			}
		},

		/**
		 * Bind all event handlers
		 */
		bindEvents: function () {
			const self = this;

			// Toggle chat
			$(document).on('click', '#forumax-chat-toggle', function () {
				self.toggleChat();
			});

			// Close chat
			$(document).on('click', '.forumax-chat-close', function () {
				self.closeChat();
			});

			// Back to conversations
			$(document).on('click', '.forumax-chat-back', function () {
				self.showConversationsList();
			});

			// Open conversation
			$(document).on('click', '.forumax-conversation-item', function () {
				const userId = $(this).data('user-id');
				const userName = $(this).data('user-name');
				const userAvatar = $(this).data('user-avatar');
				self.openConversation(userId, userName, userAvatar);
			});

			// Send message
			$(document).on('click', '.forumax-chat-send-btn', function () {
				self.sendMessage();
			});

			// Enter to send (Shift+Enter for newline)
			$(document).on('keydown', '#forumax-chat-input', function (e) {
				if (e.key === 'Enter' && !e.shiftKey) {
					e.preventDefault();
					self.sendMessage();
				}
			});

			// Auto-resize textarea
			$(document).on('input', '#forumax-chat-input', function () {
				this.style.height = 'auto';
				this.style.height = Math.min(this.scrollHeight, 100) + 'px';
			});

			// Reply to message
			$(document).on('click', '.forumax-message-reply-btn', function () {
				const messageData = $(this).closest('.forumax-chat-message').data();
				self.setReplyTo(messageData);
			});

			// Cancel reply
			$(document).on('click', '.forumax-chat-reply-cancel', function () {
				self.clearReplyTo();
			});

			// Like message
			$(document).on('click', '.forumax-message-like-btn', function () {
				const messageId = $(this).closest('.forumax-chat-message').data('message-id');
				self.likeMessage(messageId, $(this));
			});

			// File attachment
			$(document).on('click', '.forumax-chat-attach-btn', function () {
				$('#forumax-chat-file-input').trigger('click');
			});

			$(document).on('change', '#forumax-chat-file-input', function () {
				const file = this.files[0];
				if (file) {
					self.uploadAttachment(file);
				}
				this.value = '';
			});

			// Cancel attachment
			$(document).on('click', '.forumax-chat-attachment-cancel', function () {
				self.clearAttachment();
			});

			// Emoji picker
			$(document).on('click', '.forumax-chat-emoji-btn', function (e) {
				e.stopPropagation();
				self.toggleEmojiPicker();
			});

			$(document).on('click', '.forumax-emoji-item', function () {
				const emoji = $(this).data('emoji');
				self.insertEmoji(emoji);
			});

			// Emoji search
			$(document).on('input', '.forumax-emoji-search', function () {
				const query = $(this).val().toLowerCase();
				self.filterEmoji(query);
			});

			// Close emoji picker on outside click
			$(document).on('click', function (e) {
				if (!$(e.target).closest('.forumax-emoji-picker, .forumax-chat-emoji-btn').length) {
					$('#forumax-emoji-picker').hide();
				}
			});

			// Load more messages
			$(document).on('click', '.forumax-chat-load-more', function () {
				self.loadMoreMessages();
			});

			// Author hover card "Message" button click only
			$(document).on('click', '.forumax-chat-author-btn', function (e) {
				e.preventDefault();
				e.stopPropagation();

				// Find source of data (could be wrap OR portaled card)
				const $source = $(this).closest('.forumax-chat-author-wrap, .forumax-author-hover-card');
				const userId = $source.data('user-id');
				const userName = $source.data('user-name');
				const userAvatar = $source.data('user-avatar');

				if (userId) {
					self.openChat();
					self.openConversation(userId, userName, userAvatar);

					// Close hover card immediately
					self.returnHoverCard();
				}
			});

			// Assistant avatar click (in header bar)
			$(document).on('click', '.forumax-assistant-avatar', function (e) {
				e.preventDefault();
				const userId = $(this).data('user-id');
				const userName = $(this).data('user-name');
				const userAvatar = $(this).data('user-avatar');

				self.openConversation(userId, userName, userAvatar);
			});

			// Image preview in messages
			$(document).on('click', '.forumax-message-attachment img', function () {
				const src = $(this).attr('src');
				window.open(src, '_blank');
			});

			// Delete message
			$(document).on('click', '.forumax-message-delete-btn', function () {
				const $messageBubble = $(this).closest('.forumax-chat-message');
				const messageId = $messageBubble.attr('data-message-id');

				// Confirm deletion
				if (!confirm(self.strings.confirmDelete)) {
					return;
				}

				self.deleteMessage(messageId, $messageBubble);
			});

			// Author hover card positioning
			$(document).on('mouseenter', '.forumax-chat-author-wrap', function () {
				const $wrap = $(this);
				clearTimeout(self.hoverTimeout);
				self.positionHoverCard($wrap);
			});

			$(document).on('mouseleave', '.forumax-chat-author-wrap', function () {
				const $wrap = $(this);
				self.hoverTimeout = setTimeout(function () {
					self.returnHoverCard($wrap);
				}, 300);
			});

			// Keep card open when hovering the card itself
			$(document).on('mouseenter', '#forumax-hover-portal .forumax-author-hover-card, .forumax-chat-author-wrap .forumax-author-hover-card', function () {
				clearTimeout(self.hoverTimeout);
			});

			$(document).on('mouseleave', '#forumax-hover-portal .forumax-author-hover-card, .forumax-chat-author-wrap .forumax-author-hover-card', function () {
				const $card = $(this);
				self.hoverTimeout = setTimeout(function () {
					const $wrap = $card.closest('.forumax-chat-author-wrap');
					self.returnHoverCard($wrap);
				}, 300);
			});
		},

		/**
		 * Toggle chat open/close
		 */
		toggleChat: function () {
			if (this.isOpen) {
				this.closeChat();
			} else {
				this.openChat();
			}
		},

		/**
		 * Open chat
		 */
		openChat: function () {
			this.isOpen = true;
			$('#forumax-chat-container').show();
			$('#forumax-chat-toggle').addClass('is-open');
			$('.forumax-chat-icon-open').hide();
			$('.forumax-chat-icon-close').show();

			this.loadConversations();
			this.startPolling();
		},

		/**
		 * Close chat
		 */
		closeChat: function () {
			this.isOpen = false;
			$('#forumax-chat-container').hide();
			$('#forumax-chat-toggle').removeClass('is-open');
			$('.forumax-chat-icon-open').show();
			$('.forumax-chat-icon-close').hide();
			$('#forumax-emoji-picker').hide();

			this.stopPolling();
		},

		/**
		 * Show conversations list view
		 */
		showConversationsList: function () {
			this.currentConversation = null;
			$('#forumax-chat-conversation').hide();
			$('#forumax-chat-list').show();
			this.loadConversations();
		},

		/**
		 * Load conversations list
		 */
		/**
		 * Load conversations list
		 */
		loadConversations: function (isBackground) {
			const self = this;
			const $container = $('.forumax-chat-conversations');

			// Only show loading spinner if NOT in background mode
			if (!isBackground) {
				$container.html('<div class="forumax-chat-loading"><div class="forumax-chat-spinner"></div><span>' + this.strings.loading + '</span></div>');
			}

			$.ajax({
				url: forumaxChat.restUrl + '/conversations',
				type: 'GET',
				beforeSend: function (xhr) {
					xhr.setRequestHeader('X-WP-Nonce', forumaxChat.restNonce);
				},
				global: !isBackground,
				success: function (response) {
					if (response.success && response.conversations) {
						self.conversations = response.conversations;
						self.renderConversations();
					} else {
						if (!isBackground || self.conversations.length === 0) {
							$container.html('<div class="forumax-chat-empty"><svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2-2z"></path></svg><p>' + self.strings.noConversations + '</p></div>');
						}
					}
				},
				error: function () {
					if (!isBackground) {
						$container.html('<div class="forumax-chat-empty"><p>' + self.strings.errorLoading + '</p></div>');
					}
				}
			});
		},

		/**
		 * Render conversations list
		 */
		renderConversations: function () {
			const self = this;
			const $container = $('.forumax-chat-conversations');

			if (this.conversations.length === 0) {
				$container.html('<div class="forumax-chat-empty"><svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2-2z"></path></svg><p>' + this.strings.noConversations + '</p></div>');
				return;
			}

			let html = '';

			// let shownAssistantLabel = false; // Removed
			// let shownRegularLabel = false; // Removed

			this.conversations.forEach(function (conv) {

				// Add assistant label

				const isAssistantClass = conv.is_assistant ? ' is-assistant' : '';
				html += '<div class="forumax-conversation-item' + isAssistantClass + '" data-user-id="' + conv.user_id + '" data-user-name="' + self.escapeHtml(conv.user_name) + '" data-user-avatar="' + conv.user_avatar + '">';
				html += '<img class="forumax-conversation-avatar" src="' + conv.user_avatar + '" alt="">';
				html += '<div class="forumax-conversation-info">';
				html += '<p class="forumax-conversation-name">' + self.escapeHtml(conv.user_name) + '</p>';
				html += '<p class="forumax-conversation-preview">' + self.escapeHtml(conv.last_message || '') + '</p>';
				html += '</div>';
				html += '<div class="forumax-conversation-meta">';
				if (conv.last_message_time) {
					html += '<span class="forumax-conversation-time">' + conv.last_message_time + '</span>';
				}
				if (conv.unread_count > 0) {
					html += '<span class="forumax-conversation-badge">' + conv.unread_count + '</span>';
				}
				html += '</div>';
				html += '</div>';
			});

			$container.html(html);
		},

		/**
		 * Start background polling for notifications
		 */
		startBackgroundPolling: function () {
			const self = this;

			// Safety check
			if (typeof forumaxChat === 'undefined') return;

			if (this.backgroundPollingInterval) return;

			// Run every 3 seconds to ensure "instant" notification feel
			this.backgroundPollingInterval = setInterval(function () {
				self.pollBackground();
			}, 3000);
		},

		/**
		 * Poll background data (unread count)
		 */
		pollBackground: function () {
			this.loadUnreadCount();

			// Also refresh conversations list if open (to show new message previews)
			if (this.isOpen && !this.currentConversation) {
				this.loadConversations(true); // Pass true for background (background=true)
			}
		},
		initProfileHistory: function () {
			const self = this;
			const $profileContainer = $('.forumax-profile-conversations-list');

			if (!$profileContainer.length) {
				return;
			}

			// Fallback strings
			const loadingText = this.strings.loading || 'Loading...';
			const noConversationsText = this.strings.noConversations || 'No conversations yet.';
			const errorText = this.strings.errorLoading || 'Error loading conversations.';

			const limit = $profileContainer.data('limit') || 5;
			const infinite = $profileContainer.data('infinite') === true;

			// Check initialization
			if ($profileContainer.hasClass('initialized')) return;
			$profileContainer.addClass('initialized');

			this.profilePage = 1;

			$profileContainer.html('<div class="forumax-chat-loading"><div class="forumax-chat-spinner"></div><span>' + loadingText + '</span></div>');

			this.loadProfileConversations(limit, infinite, false);
		},

		loadProfileConversations: function (limit, infinite, append) {
			const self = this;
			const $profileContainer = $('.forumax-profile-conversations-list');
			const $loadMore = $('.forumax-chat-history-load-more');

			$.ajax({
				url: forumaxChat.restUrl + '/conversations',
				type: 'GET',
				beforeSend: function (xhr) {
					xhr.setRequestHeader('X-WP-Nonce', forumaxChat.restNonce);
				},
				data: {
					page: this.profilePage,
					limit: limit
				},
				success: function (response) {
					if (response.success && response.conversations) {
						// If appending, add to existing list
						if (append) {
							self.conversations = self.conversations.concat(response.conversations);
						} else {
							self.conversations = response.conversations;
						}
						self.renderProfileConversations($profileContainer, append);

						// Handle Load More button visibility
						if (infinite && response.has_more) {
							// Infinite scroll via button

							$loadMore.show();
							$loadMore.off('click').on('click', function (e) {
								e.preventDefault();
								self.profilePage++;
								self.loadProfileConversations(limit, infinite, true);
							});

							// Infinite scroll
							$(window).off('scroll.chatHistory').on('scroll.chatHistory', function () {
								if ($(window).scrollTop() + $(window).height() > $loadMore.offset().top - 100) {
									if (!$loadMore.hasClass('loading')) {
										$loadMore.addClass('loading');
										self.profilePage++;
										self.loadProfileConversations(limit, infinite, true);
									}
								}
							});
						} else {
							$loadMore.hide();
							$(window).off('scroll.chatHistory');
						}

						$loadMore.removeClass('loading');

					} else {
						if (!append) {
							$profileContainer.html('<div class="forumax-chat-empty"><svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2-2z"></path></svg><p>' + self.strings.noConversations + '</p></div>');
						} else {
							$loadMore.hide(); // No more to load
						}
					}
				},
				error: function () {
					if (!append) {
						$profileContainer.html('<div class="forumax-chat-empty"><p>' + self.strings.errorLoading + '</p></div>');
					}
				}
			});
		},

		/**
		 * Render conversations list for profile page
		 */
		renderProfileConversations: function ($container, append) {
			const self = this;

			if (this.conversations.length === 0 && !append) {
				$container.html('<div class="forumax-chat-empty"><svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2-2z"></path></svg><p>' + this.strings.noConversations + '</p></div>');
				return;
			}

			let html = '';

			// Render logic

			this.conversations.forEach(function (conv) {
				// Prevent duplicates
				if (append && $container.find(`.forumax-profile-conversation[data-user-id="${conv.user_id}"]`).length > 0) return;

				const isAssistantClass = conv.is_assistant ? ' is-assistant' : '';
				html += '<div class="forumax-conversation-item forumax-profile-conversation' + isAssistantClass + '" data-user-id="' + conv.user_id + '" data-user-name="' + self.escapeHtml(conv.user_name) + '" data-user-avatar="' + conv.user_avatar + '">';
				html += '<img class="forumax-conversation-avatar" src="' + conv.user_avatar + '" alt="">';
				html += '<div class="forumax-conversation-info">';
				html += '<p class="forumax-conversation-name">' + self.escapeHtml(conv.user_name) + '</p>';
				html += '<p class="forumax-conversation-preview">' + self.escapeHtml(conv.last_message || '') + '</p>';
				html += '</div>';
				html += '<div class="forumax-conversation-meta">';
				if (conv.last_message_time) {
					html += '<span class="forumax-conversation-time">' + conv.last_message_time + '</span>';
				}
				if (conv.unread_count > 0) {
					html += '<span class="forumax-conversation-badge">' + conv.unread_count + '</span>';
				}
				html += '</div>';
				html += '</div>';
			});

			if (append) {
				$container.append(html); // Correct append logic
			} else {
				$container.html(html);
			}

			// Bind click to open floating chat
			$container.find('.forumax-profile-conversation').off('click').on('click', function () {
				const userId = $(this).data('user-id');
				const userName = $(this).data('user-name');
				const userAvatar = $(this).data('user-avatar');
				self.openChat();
				self.openConversation(userId, userName, userAvatar);
			});
		},

		/**
		 * Open a specific conversation
		 */
		openConversation: function (userId, userName, userAvatar) {
			const self = this;

			this.currentConversation = {
				userId: userId,
				userName: userName,
				userAvatar: userAvatar,
				page: 1,
				hasMore: false
			};

			// Update header
			$('.forumax-chat-user-avatar').attr('src', userAvatar);
			$('.forumax-chat-user-name').text(userName);

			// Show conversation view
			$('#forumax-chat-list').hide();
			$('#forumax-chat-conversation').show();

			// Clear input and states
			$('#forumax-chat-input').val('').css('height', 'auto');
			this.clearReplyTo();
			this.clearAttachment();

			// Load messages
			this.loadMessages(false);

			// Mark as read
			this.markAsRead(userId);
		},

		/**
		 * Load messages for current conversation
		 */
		loadMessages: function (append) {
			const self = this;
			const $container = $('#forumax-chat-messages');

			if (!this.currentConversation) return;

			if (!append) {
				$container.html('<div class="forumax-chat-loading"><div class="forumax-chat-spinner"></div><span>' + this.strings.loading + '</span></div>');
			}

			$.ajax({
				url: forumaxChat.restUrl + '/messages',
				type: 'GET',
				beforeSend: function (xhr) {
					xhr.setRequestHeader('X-WP-Nonce', forumaxChat.restNonce);
				},
				data: {
					user_id: this.currentConversation.userId,
					page: this.currentConversation.page,
					limit: 20
				},
				success: function (response) {
					if (response.success) {
						if (append) {
							// Prepend pagination case
							const oldScrollHeight = $container[0].scrollHeight;
							const oldScrollTop = $container.scrollTop();

							self.mergeMessages(response.messages);
							self.currentConversation.hasMore = response.has_more;
							self.renderMessages();

							// Adjust scroll to maintain position
							const newScrollHeight = $container[0].scrollHeight;
							$container.scrollTop(oldScrollTop + (newScrollHeight - oldScrollHeight));
						} else {
							self.messages = response.messages;
							self.currentConversation.hasMore = response.has_more;
							self.lastSyncTime = response.server_time;
							if (self.messages.length > 0) {
								const numericIds = self.messages.map(m => parseInt(m.id)).filter(id => !isNaN(id));
								if (numericIds.length > 0) {
									self.lastMessageId = Math.max(...numericIds);
								}
							}
							self.renderMessages();
							self.scrollToBottom();
						}
					} else {
						if (!append) {
							$container.html('<div class="forumax-chat-empty"><p>' + self.strings.noMessages + '</p></div>');
						}
					}
				},
				error: function () {
					if (!append) {
						$container.html('<div class="forumax-chat-empty"><p>' + self.strings.errorLoading + '</p></div>');
					}
				}
			});
		},

		/**
		 * Load more messages (pagination)
		 */
		loadMoreMessages: function () {
			if (!this.currentConversation || !this.currentConversation.hasMore) return;

			this.currentConversation.page++;
			this.loadMessages(true);
		},

		/**
		 * Render messages
		 */
		renderMessages: function () {
			const self = this;
			const $container = $('#forumax-chat-messages');

			if (this.messages.length === 0) {
				$container.html('<div class="forumax-chat-empty"><p>' + this.strings.noMessages + '</p></div>');
				return;
			}

			let html = '';
			if (this.currentConversation.hasMore) {
				html += '<button class="forumax-chat-load-more">' + this.strings.loadMore + '</button>';
			}

			this.messages.forEach(function (msg) {
				html += self.renderMessage(msg);
			});

			$container.html(html);
		},

		/**
		 * Render single message
		 */
		renderMessage: function (msg) {
			const self = this;
			const isOwn = msg.is_own;
			const msgClass = isOwn ? 'is-own' : 'is-other';

			let html = '<div class="forumax-chat-message ' + msgClass + '" data-message-id="' + msg.id + '" data-sender-name="' + self.escapeHtml(msg.sender_name) + '" data-message-text="' + self.escapeHtml(msg.message) + '">';

			// Avatar (Positioned via flex-direction in CSS)
			html += '<div class="forumax-message-avatar-wrapper">';
			html += '<img class="forumax-message-sender-avatar" src="' + msg.sender_avatar + '" alt="">';
			html += '</div>';

			// Content Wrapper (Name + Bubble + Meta)
			html += '<div class="forumax-message-content-wrapper">';

			// Sender Name (Only for others)
			if (!isOwn) {
				html += '<span class="forumax-message-sender-name">' + self.escapeHtml(msg.sender_name) + '</span>';
			}

			// Check for emoji-only or media-only content
			const isMediaOnly = msg.attachment_url && !msg.message;

			// Simple emoji detection (matches common emoji ranges and spaces)
			const emojiRegex = /^[\u{1F300}-\u{1F9FF}\u{2600}-\u{26FF}\u{2700}-\u{27BF}\u{1F600}-\u{1F64F}\u{1F680}-\u{1F6FF}\u{1F1E6}-\u{1F1FF}\s]+$/u;
			const isEmojiOnly = !msg.attachment_url && msg.message && msg.message.length < 50 && emojiRegex.test(msg.message);

			let bubbleClasses = 'forumax-message-bubble';
			if (isMediaOnly) bubbleClasses += ' is-media-only';
			if (isEmojiOnly) bubbleClasses += ' is-emoji-only';
			if (msg.likes > 0) bubbleClasses += ' is-loved';

			html += '<div class="' + bubbleClasses + '">';

			// Loved Indicator (Heart in corner)
			if (msg.likes > 0) {
				html += '<div class="forumax-message-loved-indicator">';
				html += '<svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="currentColor"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>';
				html += '</div>';
			}

			// Reply quote
			if (msg.reply_to_message) {
				html += '<div class="forumax-message-reply-quote">';
				html += '<span class="forumax-reply-quote-sender">' + self.escapeHtml(msg.reply_to_message.sender_name) + '</span>';
				html += '<p class="forumax-reply-quote-text">' + self.escapeHtml(msg.reply_to_message.message) + '</p>';
				html += '</div>';
			}

			// Message content
			if (msg.message) {
				const contentClass = isEmojiOnly ? 'forumax-message-content is-large-emoji' : 'forumax-message-content';
				html += '<div class="' + contentClass + '">' + self.escapeHtml(msg.message).replace(/\n/g, '<br>') + '</div>';
			}

			// Attachment
			if (msg.attachment_url) {
				html += self.renderAttachment(msg.attachment_url, msg.attachment_type, msg.attachment_name);
			}

			html += '</div>'; // End bubble

			// Message meta and actions
			html += '<div class="forumax-message-meta">';
			html += '<span class="forumax-message-time">' + msg.time_ago + '</span>';

			// Actions
			html += '<div class="forumax-message-actions">';
			html += '<button class="forumax-message-action-btn forumax-message-reply-btn" title="' + this.strings.replyTo + '"><svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 17 4 12 9 7"></polyline><path d="M20 18v-2a4 4 0 0 0-4-4H4"></path></svg></button>';

			// Delete button (own messages only)
			if (msg.is_own) {
				html += '<button class="forumax-message-action-btn forumax-message-delete-btn" title="' + this.strings.deleteMessage + '"><svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg></button>';
			}

			// Like Button: Only for the receiver (not the sender themselves)
			if (!msg.is_own) {
				const isLiked = msg.likes > 0;
				html += '<button class="forumax-message-action-btn forumax-message-like-btn' + (isLiked ? ' is-liked' : '') + '" title="' + (isLiked ? this.strings.unlike : this.strings.like) + '"><svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="' + (isLiked ? 'currentColor' : 'none') + '" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg></button>';
			}

			html += '</div>'; // End actions
			html += '</div>'; // End meta
			html += '</div>'; // End content wrapper

			html += '</div>'; // End message container

			return html;
		},

		/**
		 * Render attachment
		 */
		renderAttachment: function (url, type, name) {
			let html = '<div class="forumax-message-attachment">';

			if (type === 'image') {
				html += '<img src="' + url + '" alt="' + this.escapeHtml(name || 'Image') + '" loading="lazy">';
			} else if (type === 'video') {
				html += '<video controls src="' + url + '"></video>';
			} else {
				html += '<a href="' + url + '" class="forumax-message-attachment-file" target="_blank" download>';
				html += '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"></path><polyline points="13 2 13 9 20 9"></polyline></svg>';
				html += '<span>' + this.escapeHtml(name || 'Download file') + '</span>';
				html += '</a>';
			}

			html += '</div>';
			return html;
		},

		/**
		 * Send message
		 */
		sendMessage: function () {
			const self = this;
			const $input = $('#forumax-chat-input');
			const message = $input.val().trim();

			if (!message && !this.attachment) return;
			if (!this.currentConversation) return;

			const data = {
				action: 'forumax_send_message',
				nonce: forumaxChat.nonce,
				receiver_id: this.currentConversation.userId,
				message: message
			};

			const attachmentData = this.attachment ? { ...this.attachment } : null;
			const replyToId = this.replyTo ? this.replyTo.id : 0;

			// Optimistic UI - add message immediately
			const tempMsg = {
				id: 'temp-' + Date.now(),
				sender_id: this.currentUserId,
				sender_name: forumaxChat.currentUserName,
				sender_avatar: forumaxChat.currentUserAvatar,
				message: message,
				attachment_url: attachmentData ? attachmentData.url : null,
				attachment_type: attachmentData ? attachmentData.type : null,
				attachment_name: attachmentData ? attachmentData.name : null,
				reply_to_id: replyToId || null,
				reply_to_message: this.replyTo ? {
					sender_name: this.replyTo.senderName,
					message: this.replyTo.message
				} : null,
				likes: 0,
				is_liked: false,
				time_ago: this.strings.justNow,
				is_own: true
			};

			$('#forumax-chat-messages').append(this.renderMessage(tempMsg));
			this.scrollToBottom();

			// Clear input
			$input.val('').css('height', 'auto');
			this.clearReplyTo();
			this.clearAttachment();

			// Send via REST API
			$.ajax({
				url: forumaxChat.restUrl + '/send',
				type: 'POST',
				beforeSend: function (xhr) {
					xhr.setRequestHeader('X-WP-Nonce', forumaxChat.restNonce);
				},
				data: {
					receiver_id: this.currentConversation.userId,
					message: message,
					attachment_url: attachmentData ? attachmentData.url : '',
					attachment_type: attachmentData ? attachmentData.type : '',
					attachment_name: attachmentData ? attachmentData.name : '',
					reply_to_id: replyToId
				},
				success: function (response) {
					if (response.success) {
						// Replace temp msg in state
						self.sentMessageIds.push(response.message_id);

						// Update message in state
						const tempIdx = self.messages.findIndex(m => m.id === tempMsg.id);
						if (tempIdx !== -1) {
							self.messages[tempIdx].id = response.message_id;
						}

						// Update last sync and message ID
						if (response.created_at) self.lastSyncTime = response.created_at;
						if (response.message_id) {
							self.lastMessageId = Math.max(self.lastMessageId, parseInt(response.message_id));
						}

						// Rerender or just update ID in DOM
						const $msg = $('.forumax-chat-message[data-message-id="' + tempMsg.id + '"]');
						if ($msg.length) {
							$msg.attr('data-message-id', response.message_id).removeClass('is-temp');
						}

						self.consecutiveEmptyFetches = 0;
						self.adjustPollingInterval();
					} else {
						// Error cleanup
						$('.forumax-chat-message[data-message-id="' + tempMsg.id + '"]').remove();
						alert(response.message || self.strings.errorSending);
					}
				},
				error: function (response) {
					$('.forumax-chat-message[data-message-id="' + tempMsg.id + '"]').remove();
					const errorMsg = response.responseJSON ? response.responseJSON.message : self.strings.errorSending;
					alert(errorMsg);
				}
			});
		},

		/**
		 * Delete message
		 */
		deleteMessage: function (messageId, $element) {
			const self = this;

			$.ajax({
				url: forumaxChat.restUrl + '/delete',
				type: 'POST',
				beforeSend: function (xhr) {
					xhr.setRequestHeader('X-WP-Nonce', forumaxChat.restNonce);
				},
				data: {
					message_id: messageId
				},
				success: function (response) {
					if (response.success) {
						// Remove from DOM
						$element.fadeOut(300, function () {
							$(this).remove();
						});
					} else {
						alert(response.message || 'Error deleting message');
					}
				}
			});
		},

		/**
		 * Like/unlike message
		 */
		likeMessage: function (messageId, $btn) {
			const self = this;

			$.ajax({
				url: forumaxChat.restUrl + '/like',
				type: 'POST',
				beforeSend: function (xhr) {
					xhr.setRequestHeader('X-WP-Nonce', forumaxChat.restNonce);
				},
				data: {
					message_id: messageId
				},
				success: function (response) {
					if (response.success) {
						$btn.toggleClass('is-liked', response.action === 'liked');
						$btn.attr('title', response.action === 'liked' ? self.strings.unlike : self.strings.like);
						$btn.find('svg').attr('fill', response.action === 'liked' ? 'currentColor' : 'none');
					}
				}
			});
		},

		/**
		 * Set reply to message
		 */
		setReplyTo: function (messageData) {
			this.replyTo = {
				id: messageData.messageId,
				senderName: messageData.senderName,
				message: messageData.messageText
			};

			$('.forumax-chat-reply-sender').text(messageData.senderName);
			$('.forumax-chat-reply-text').text(messageData.messageText);
			$('#forumax-chat-reply-preview').show();
			$('#forumax-chat-input').focus();
		},

		/**
		 * Clear reply to
		 */
		clearReplyTo: function () {
			this.replyTo = null;
			$('#forumax-chat-reply-preview').hide();
		},

		/**
		 * Upload attachment
		 */
		uploadAttachment: function (file) {
			const self = this;

			// Validate file size
			if (file.size > forumaxChat.maxFileSize) {
				alert(this.strings.fileTooLarge + ' (' + forumaxChat.maxFileSizeFormatted + ')');
				return;
			}

			// Validate file type
			const ext = file.name.split('.').pop().toLowerCase();
			if (forumaxChat.allowedFileTypes.indexOf(ext) === -1) {
				alert(this.strings.invalidFileType);
				return;
			}

			// Show upload preview with optional thumbnail
			const $thumb = $('#forumax-chat-attachment-thumb');

			if (file.type.startsWith('image/')) {
				const reader = new FileReader();
				reader.onload = function (e) {
					$thumb.attr('src', e.target.result).show();
				};
				reader.readAsDataURL(file);
			} else {
				$thumb.hide();
			}

			$('.forumax-chat-attachment-name').text(file.name);
			$('.forumax-chat-attachment-progress-bar').css('width', '0%');
			$('#forumax-chat-attachment-preview').show();

			const formData = new FormData();
			formData.append('action', 'forumax_upload_attachment');
			formData.append('nonce', forumaxChat.nonce);
			formData.append('file', file);

			$.ajax({
				url: forumaxChat.restUrl + '/upload',
				type: 'POST',
				beforeSend: function (xhr) {
					xhr.setRequestHeader('X-WP-Nonce', forumaxChat.restNonce);
				},
				data: formData,
				processData: false,
				contentType: false,
				xhr: function () {
					const xhr = new window.XMLHttpRequest();
					xhr.upload.addEventListener('progress', function (e) {
						if (e.lengthComputable) {
							const percent = Math.round((e.loaded / e.total) * 100);
							$('.forumax-chat-attachment-progress-bar').css('width', percent + '%');
							if (percent >= 100) {
								$('.forumax-chat-attachment-ready').fadeIn(200);
							}
						}
					}, false);
					return xhr;
				},
				success: function (response) {
					if (response.success) {
						self.attachment = {
							url: response.url,
							type: response.type,
							name: response.name
						};
						$('.forumax-chat-attachment-progress-bar').css('width', '100%');
						$('.forumax-chat-attachment-ready').show();
					} else {
						alert(response.message || self.strings.errorSending);
						self.clearAttachment();
					}
				},
				error: function (response) {
					const errorMsg = response.responseJSON ? response.responseJSON.message : self.strings.errorSending;
					alert(errorMsg);
					self.clearAttachment();
				}
			});
		},

		/**
		 * Clear attachment
		 */
		clearAttachment: function () {
			this.attachment = null;
			$('.forumax-chat-attachment-ready').hide();
			$('#forumax-chat-attachment-preview').hide();
		},

		/**
		 * Toggle emoji picker
		 */
		toggleEmojiPicker: function () {
			$('#forumax-emoji-picker').toggle();
		},

		/**
		 * Insert emoji into input
		 */
		insertEmoji: function (emoji) {
			const $input = $('#forumax-chat-input');
			const cursorPos = $input[0].selectionStart;
			const value = $input.val();
			$input.val(value.substring(0, cursorPos) + emoji + value.substring(cursorPos));
			$input[0].setSelectionRange(cursorPos + emoji.length, cursorPos + emoji.length);
			$input.focus();
			$('#forumax-emoji-picker').hide();
		},



		/**
		 * Mark messages as read
		 */
		markAsRead: function (userId) {
			$.ajax({
				url: forumaxChat.restUrl + '/mark-as-read',
				type: 'POST',
				beforeSend: function (xhr) {
					xhr.setRequestHeader('X-WP-Nonce', forumaxChat.restNonce);
				},
				global: false, // Silent
				data: {
					user_id: userId
				}
			});
		},

		/**
		 * Load unread count
		 */
		loadUnreadCount: function () {
			const self = this;

			$.ajax({
				url: forumaxChat.restUrl + '/unread-count',
				type: 'GET',
				beforeSend: function (xhr) {
					xhr.setRequestHeader('X-WP-Nonce', forumaxChat.restNonce);
				},
				global: false, // Silent
				success: function (response) {
					if (response.success) {
						self.updateBadge(response.count);
					}
				}
			});
		},

		/**
		 * Update unread badge
		 */
		updateBadge: function (count) {
			const $badge = $('#forumax-chat-badge');
			if (count > 0) {
				$badge.text(count > 99 ? '99+' : count).show();
			} else {
				$badge.hide();
			}
		},

		/**
		 * Scroll to bottom of messages
		 */
		scrollToBottom: function () {
			const $container = $('#forumax-chat-messages');
			$container.scrollTop($container[0].scrollHeight);
		},


		/**
		 * Start polling for new messages
		 */
		startPolling: function () {
			const self = this;

			if (this.pollingInterval) return;

			// Clear background poller if running to avoid duplicate requests
			this.stopBackgroundPolling();

			this.pollingInterval = setInterval(function () {
				if (self.currentConversation) {
					self.pollNewMessages();
				}
				self.loadUnreadCount();
			}, this.pollIntervalMs);
		},

		/**
		 * Start background polling for notifications
		 */
		startBackgroundPolling: function () {
			const self = this;

			// Safety check
			if (typeof forumaxChat === 'undefined') return;

			// If main polling is active, do not start background polling
			if (this.pollingInterval) return;

			if (this.backgroundPollingInterval) return;

			// Use dynamic interval for background polling too
			this.backgroundPollingInterval = setInterval(function () {
				self.pollBackground();
			}, this.pollIntervalMs);
		},

		/**
		 * Poll background data (unread count)
		 */
		pollBackground: function () {
			this.loadUnreadCount();

			// Also refresh conversations list if open (to show new message previews)
			if (this.isOpen && !this.currentConversation) {
				this.loadConversations();
			}
		},

		/**
		 * Stop polling
		 */
		stopPolling: function () {
			if (this.pollingInterval) {
				clearInterval(this.pollingInterval);
				this.pollingInterval = null;
			}
			// When stopping main polling (chat closed), restart background polling
			this.startBackgroundPolling();
		},

		/**
		 * Stop background polling
		 */
		stopBackgroundPolling: function () {
			if (this.backgroundPollingInterval) {
				clearInterval(this.backgroundPollingInterval);
				this.backgroundPollingInterval = null;
			}
		},

		pollNewMessages: function () {
			const self = this;

			if (!this.currentConversation) return;

			// Skip if request already in progress (prevents aborting valid slow requests on XAMPP)
			if (this.pendingPollRequest) {
				return;
			}

			// Use REST API for syncing
			this.pendingPollRequest = $.ajax({
				url: forumaxChat.restUrl + '/sync',
				type: 'GET',
				beforeSend: function (xhr) {
					xhr.setRequestHeader('X-WP-Nonce', forumaxChat.restNonce);
				},
				data: {
					user_id: this.currentConversation.userId,
					after_id: this.lastMessageId || 0,
					last_sync: this.lastSyncTime || ''
				},
				complete: function () {
					self.pendingPollRequest = null;
				},
				success: function (response) {
					self.consecutiveErrors = 0;

					if (response.success) {
						// Update sync time
						self.lastSyncTime = response.server_time;

						if (response.messages && response.messages.length > 0) {
							self.consecutiveEmptyFetches = 0;
							self.lastMessageTime = Date.now();

							let hasNewIncoming = false;
							const incomingMessages = [];

							response.messages.forEach(function (msg) {
								if (msg.status === 'deleted') {
									const $msg = $('.forumax-chat-message[data-message-id="' + msg.id + '"]');
									if ($msg.length) {
										$msg.fadeOut(300, function () { $(this).remove(); });
									}
									self.messages = self.messages.filter(function (m) { return m.id !== msg.id; });
								} else {
									incomingMessages.push(msg);
									if (!msg.is_own && self.sentMessageIds.indexOf(msg.id) === -1) {
										hasNewIncoming = true;
									}
								}
							});

							if (incomingMessages.length > 0) {
								self.mergeMessages(incomingMessages);
								self.renderMessages();
								self.scrollToBottom();
							}

							if (hasNewIncoming) {
								self.playSound();
							}

							self.markAsRead(self.currentConversation.userId);
						} else {
							self.consecutiveEmptyFetches++;
						}
						self.adjustPollingInterval();
					}
				},
				error: function (jqXHR, textStatus) {
					if (textStatus !== 'abort') {
						self.pendingPollRequest = null;
						self.consecutiveErrors++;
						self.adjustPollingInterval();
					}
				}
			});
		},

		/**
		 * Play notification sound
		 */
		playSound: function () {
			if (!this.isWindowFocused || !this.isOpen) {
				try {
					const AudioContext = window.AudioContext || window.webkitAudioContext;
					if (AudioContext) {
						const ctx = new AudioContext();
						const osc = ctx.createOscillator();
						const gain = ctx.createGain();
						osc.connect(gain);
						gain.connect(ctx.destination);
						osc.frequency.value = 800;
						osc.type = 'sine';
						gain.gain.setValueAtTime(0.1, ctx.currentTime);
						gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.1);
						osc.start(ctx.currentTime);
						osc.stop(ctx.currentTime + 0.1);
					}
				} catch (e) {
					console.debug('Sound error:', e);
				}
			}
		},

		/**
		 * Position the author hover card adaptively
		 */
		/**
		 * Position hover card
		 */
		positionHoverCard: function ($wrap) {
			let $card = $wrap.find('.forumax-author-hover-card');

			// If card is already in portal, find it there
			if (!$card.length) {
				$card = $('#forumax-hover-portal .forumax-author-hover-card');
			}

			if (!$card.length) return;

			// 1. Prepare portal
			let $portal = $('#forumax-hover-portal');
			if (!$portal.length) {
				$portal = $('<div id="forumax-hover-portal"></div>').appendTo('body');
			}

			// 2. Hide immediately to prevent "jumping" or "shirking"
			// We use direct CSS for maximum speed and to avoid jQuery re-flows
			$card.removeClass('is-visible').css({
				'display': 'block',
				'visibility': 'hidden',
				'opacity': '0',
				'position': 'absolute',
				'top': '-9999px',
				'left': '0',
				'transform': 'none',
				'margin': '0',
				'pointer-events': 'none'
			});

			// 3. Move to portal (Always)
			if (!$card.parent().is($portal)) {
				$card.appendTo($portal);
			}

			// 4. Measure and Calculate
			const wrapOffset = $wrap.offset();
			const wrapWidth = $wrap.outerWidth();
			const wrapHeight = $wrap.outerHeight();
			const cardWidth = $card.outerWidth();
			const cardHeight = $card.outerHeight();

			const scrollTip = $(window).scrollTop();
			const windowHeight = $(window).height();
			const spaceAbove = wrapOffset.top - scrollTip;
			const spaceBelow = windowHeight - (wrapOffset.top + wrapHeight - scrollTip);

			let finalTop = 0;
			let finalLeft = wrapOffset.left + (wrapWidth / 2) - (cardWidth / 2);
			let isTop = false;

			// Vertical position
			if (spaceBelow < cardHeight + 20 && spaceAbove > spaceBelow) {
				isTop = true;
				finalTop = wrapOffset.top - cardHeight - 12;
			} else {
				isTop = false;
				finalTop = wrapOffset.top + wrapHeight + 12;
			}

			// Horizontal viewport protection
			const windowWidth = $(window).width();
			if (finalLeft < 10) finalLeft = 10;
			else if (finalLeft + cardWidth > windowWidth - 10) finalLeft = windowWidth - cardWidth - 10;

			// 5. Update classes for arrow direction
			if (isTop) {
				$card.removeClass('is-bottom').addClass('is-top');
			} else {
				$card.removeClass('is-top').addClass('is-bottom');
			}

			// 6. Set final coordinates and reveal
			$card.css({
				'top': finalTop + 'px',
				'left': finalLeft + 'px',
				'visibility': 'visible',
				'opacity': '1',
				'pointer-events': 'auto'
			}).addClass('is-visible');
		},

		/**
		 * Hide card
		 */
		returnHoverCard: function ($wrap) {
			const $card = $('.forumax-author-hover-card.is-visible');
			if (!$card.length) return;

			// Reset visibility first to prevent "shirking" during move
			$card.css({
				'visibility': 'hidden',
				'opacity': '0',
				'pointer-events': 'none'
			}).removeClass('is-visible is-bottom is-top');

			// Return to wrap if possible, otherwise hide in portal
			if ($wrap && $wrap.length) {
				$card.appendTo($wrap).css({
					'display': '',
					'top': '',
					'left': '',
					'position': ''
				});
			} else {
				$card.css('display', 'none');
			}
		},

		/**
		 * Escape HTML entities
		 */
		escapeHtml: function (text) {
			if (!text) return '';
			const div = document.createElement('div');
			div.textContent = text;
			return div.innerHTML;
		},

		/**
		 * Merge new messages into state with strict deduplication and sorting
		 */
		mergeMessages: function (newMessages) {
			if (!Array.isArray(newMessages)) return;

			const messageMap = {};
			this.messages.forEach(function (msg) {
				messageMap[msg.id] = msg;
			});

			newMessages.forEach(function (msg) {
				// Filter out temporary IDs if we already have a real ID
				if (typeof msg.id === 'string' && msg.id.startsWith('temp-')) {
					// Only add if not already present
					if (!messageMap[msg.id]) {
						messageMap[msg.id] = msg;
					}
				} else {
					// Use real numeric ID
					const id = parseInt(msg.id);
					if (!isNaN(id)) {
						messageMap[id] = msg;
					}
				}
			});

			// Convert back to array and sort by ID
			// Note: temp IDs will look like strings and real IDs like numbers
			// We handle this by ensuring temporal consistency
			this.messages = Object.values(messageMap).sort(function (a, b) {
				const idA = typeof a.id === 'string' ? 999999999 + parseInt(a.id.split('-')[1]) : parseInt(a.id);
				const idB = typeof b.id === 'string' ? 999999999 + parseInt(b.id.split('-')[1]) : parseInt(b.id);
				return idA - idB;
			});
		}
	};

	// Store reference for external access
	var self = ForumaxChat;

	// Initialize on document ready
	$(document).ready(function () {
		ForumaxChat.init();
	});

	// Expose to global scope for potential extensions
	window.ForumaxChat = ForumaxChat;

})(jQuery);
