/**
 * Forumax Pro - Notification Dropdown Enhancement
 * 
 * Features:
 * - Infinite scroll loading
 * - Tab filtering (All/Replies/Topics)
 * - Mark all as read
 * - Smooth animations
 * 
 * @package forumax-pro
 */
;(function ($) {
    'use strict';

    // State management
    const NotificationManager = {
        isLoading: false,
        currentFilter: 'all',
        offset: 10,
        hasMore: true,

        /**
         * Initialize the notification system
         */
        init: function () {
            this.cacheElements();
            this.bindEvents();
            this.updateLoadMoreState();
        },

        /**
         * Cache DOM elements
         */
        cacheElements: function () {
            this.$dropdown = $('.notification-dropdown');
            this.$scrollContainer = $('#notification-scroll-container');
            this.$notificationList = $('#notification-list');
            this.$loadingIndicator = this.$dropdown.find('.notification-loading');
            this.$endMessage = this.$dropdown.find('.notification-end');
            this.$tabs = this.$dropdown.find('.notification-tab');
        },

        /**
         * Bind all events
         */
        bindEvents: function () {
            const self = this;

            // Infinite scroll
            this.$scrollContainer.on('scroll', function () {
                self.handleScroll();
            });

            // Tab filtering
            this.$tabs.on('click', function (e) {
                e.preventDefault();
                self.handleTabClick($(this));
            });

            // Mark all as read
            $('#mark-all-read').on('click', function (e) {
                e.preventDefault();
                self.markAllAsRead();
            });

            // Reset state when dropdown opens
            $(document).on('click', '.easydocs-notification .header-notify-icon', function () {
                // Small delay to ensure dropdown is visible
                setTimeout(function () {
                    if (self.$dropdown.is(':visible')) {
                        self.updateLoadMoreState();
                    }
                }, 100);
            });
        },

        /**
         * Handle scroll event for infinite loading
         */
        handleScroll: function () {
            if (this.isLoading || !this.hasMore) {
                return;
            }

            const scrollContainer = this.$scrollContainer[0];
            const scrollTop = scrollContainer.scrollTop;
            const scrollHeight = scrollContainer.scrollHeight;
            const clientHeight = scrollContainer.clientHeight;

            // Load more when 80% scrolled
            if (scrollTop + clientHeight >= scrollHeight * 0.8) {
                this.loadMoreNotifications();
            }
        },

        /**
         * Load more notifications via Ajax
         */
        loadMoreNotifications: function () {
            const self = this;
            
            if (this.isLoading) {
                return;
            }

            const nonce = this.$dropdown.data('nonce');
            const total = parseInt(this.$dropdown.data('total'), 10);

            // Check if we've loaded all
            if (this.offset >= total) {
                this.hasMore = false;
                this.showEndMessage();
                return;
            }

            this.isLoading = true;
            this.$loadingIndicator.show();

            $.ajax({
                url: forumax_local_object.ajaxurl,
                type: 'POST',
                data: {
                    action: 'forumax_load_more_notifications',
                    nonce: nonce,
                    offset: this.offset,
                    filter: this.currentFilter
                },
                success: function (response) {
                    if (response.success && response.data.html) {
                        self.$notificationList.append(response.data.html);
                        self.offset += 10;
                        self.hasMore = response.data.has_more;

                        if (!self.hasMore) {
                            self.showEndMessage();
                        }
                    }
                },
                error: function () {
                    console.error('Failed to load more notifications');
                },
                complete: function () {
                    self.isLoading = false;
                    self.$loadingIndicator.hide();
                }
            });
        },

        /**
         * Handle tab click for filtering
         */
        handleTabClick: function ($tab) {
            const filter = $tab.data('filter');

            if (filter === this.currentFilter) {
                return;
            }

            // Update active state
            this.$tabs.removeClass('is-active');
            $tab.addClass('is-active');
            
            this.currentFilter = filter;
            this.filterNotifications(filter);
        },

        /**
         * Filter notifications by type
         */
        filterNotifications: function (filter) {
            const $items = this.$notificationList.find('.notify-item');

            if (filter === 'all') {
                $items.show();
            } else if (filter === 'replies') {
                $items.hide().filter('[data-type="reply"]').show();
            } else if (filter === 'topics') {
                $items.hide().filter('[data-type="closed"], [data-type="solved"]').show();
            }

            // Reset scroll position
            this.$scrollContainer.scrollTop(0);
            
            // Update load more state
            this.updateLoadMoreState();
        },

        /**
         * Mark all notifications as read
         */
        markAllAsRead: function () {
            const $items = this.$notificationList.find('.notify-item.is-unread');
            
            $items.removeClass('is-unread').addClass('notification-fade-out');
            
            // Visual feedback
            setTimeout(function () {
                $items.removeClass('notification-fade-out');
            }, 300);

            // Show toast notification
            this.showToast('All notifications marked as read');
        },

        /**
         * Show end message when all notifications are loaded
         */
        showEndMessage: function () {
            this.$loadingIndicator.hide();
            this.$endMessage.show();
        },

        /**
         * Update load more state based on visible items
         */
        updateLoadMoreState: function () {
            const total = parseInt(this.$dropdown.data('total'), 10);
            this.hasMore = this.offset < total;
            
            if (!this.hasMore) {
                this.$endMessage.show();
            } else {
                this.$endMessage.hide();
            }
        },

        /**
         * Show toast notification
         */
        showToast: function (message) {
            // Create toast if doesn't exist
            let $toast = $('.notification-toast');
            if (!$toast.length) {
                $toast = $('<div class="notification-toast"></div>').appendTo('body');
            }

            $toast.text(message).addClass('is-visible');

            setTimeout(function () {
                $toast.removeClass('is-visible');
            }, 2500);
        }
    };

    // Initialize when document is ready
    $(document).ready(function () {
        // Only initialize if notification dropdown exists
        if ($('.notification-dropdown').length) {
            NotificationManager.init();
        }
    });

})(jQuery);
