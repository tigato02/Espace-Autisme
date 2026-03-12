; (function ($) {
    $(document).ready(function () {

        // Mini Profile
        $('.bbpc-mini-profile').click(function () {
            $(this).toggleClass('active');

            $('.bbpc-mini-profile-wrapper').click(function (event) {
                event.stopPropagation();
            });

            $(document).mouseup(function (e) {
                var container = $(".bbpc-mini-profile");
                if (!container.is(e.target) && container.has(e.target).length === 0) {
                    container.removeClass('active');
                }
            });

            var profile_size = $('.bbpc-mini-profile-wrapper').width();
            var left_spacer = $('.bbpc-mini-profile-wrapper').offset().left;
            var right_spacer = $(window).width() - ($('.bbpc-mini-profile-wrapper').offset().left + $('.bbpc-mini-profile-wrapper').outerWidth());

            if (left_spacer < profile_size) {
                $('.bbpc-mini-profile-wrapper').addClass('position-left');
            }
            if (right_spacer < profile_size) {
                $('.bbpc-mini-profile-wrapper').removeClass('position-left');
            }
        });

        function bbpc_subscription() {
            $('.subscription-toggle').on('click', function () {
                // Make an AJAX request
                var post_id = $(this).attr('data-bbp-object-id');
                post_id = parseInt(post_id);

                // if this parent not is-subscribed
                if (!$(this).parent().hasClass('is-subscribed')) {
                    $.ajax({
                        type: 'POST',
                        url: bbpc_pro_localize_script.ajaxurl,
                        data: {
                            action: 'create_notification_post',
                            post_id: post_id,
                            nonce: bbpc_pro_localize_script.nonce
                        },
                        success: function (data) {
                            bbpc_unsubscription();
                            console.log('success');
                        }
                    });
                }
            });
        }
        bbpc_subscription();

        function bbpc_unsubscription() {
            $('.subscription-toggle').on('click', function () {
                // Make an AJAX request
                var post_id = $(this).attr('data-bbp-object-id');
                post_id = parseInt(post_id);

                // if this parent not is-subscribed
                if ($(this).parent().hasClass('is-subscribed')) {
                    $.ajax({
                        type: 'POST',
                        url: bbpc_pro_localize_script.ajaxurl,
                        data: {
                            action: 'remove_notification_post',
                            post_id: post_id,
                            nonce: bbpc_pro_localize_script.nonce
                        },
                        success: function (data) {
                            bbpc_subscription();
                            console.log('success');
                        }
                    });
                }
            });
        }
        bbpc_unsubscription();

        function bbpc_solved() {

            $(".bbp-admin-links a[href*='?solve_topic']").on("click", function () {

                $.ajax({
                    type: 'POST',
                    url: bbpc_pro_localize_script.ajaxurl,
                    data: {
                        action: 'create_notification_by_solve',
                        post_id: bbpc_pro_localize_script.bbpc_current_topic_id,
                        nonce: bbpc_pro_localize_script.nonce
                    },
                    success: function (data) {
                        bbpc_unsolved();
                    }
                });

            });
        }
        bbpc_solved();

        function bbpc_unsolved() {
            $(".bbp-admin-links a[href*='?unsolve_topic']").on("click", function () {

                $.ajax({
                    type: 'POST',
                    url: bbpc_pro_localize_script.ajaxurl,
                    data: {
                        action: 'create_notification_by_unsolved',
                        post_id: bbpc_pro_localize_script.bbpc_current_topic_id,
                        nonce: bbpc_pro_localize_script.nonce
                    },
                    success: function (data) {
                        bbpc_solved();
                    }
                });

            });
        }
        bbpc_unsolved();

        // Function to get reply author IDs
        function bbpc_get_reply_author_ids(replyId) {
            if (typeof bbpc_pro_localize_script !== 'undefined'
                && bbpc_pro_localize_script.bbpc_reply_authors[replyId]) {
                return bbpc_pro_localize_script.bbpc_reply_authors[replyId];
            }
            return null;
        }

        // Transform "Reply" <li> items
        $('.bbp-admin-dropdown-menu ul.list li.option, .bbp-reply-header .bbp-admin-links .bbp-reply-to-link').each(function () {
            let $this = $(this);

            // Use data-value if exists, otherwise fallback to href
            let dataValue = $this.attr('data-value') || $this.attr('href');
            let text = $.trim($this.text());

            if (text === "Reply" && dataValue && dataValue.includes("#new-post")) {
                let postIdMatch = dataValue.match(/bbp_reply_to=(\d+)/);

                if (postIdMatch && postIdMatch[1]) {
                    let replyId = postIdMatch[1];
                    let author = bbpc_get_reply_author_ids(replyId);

                    $this.attr('data-id', replyId);
                    if (author) {
                        $this.attr('data-author', author);
                    }
                    $this.removeAttr('data-value');
                    $this.addClass('bbp-reply-to-link');
                }
            }
        });

        // Handle click on transformed Reply link
        $('.bbp-admin-dropdown-menu ul.list, .bbp-reply-header .bbp-admin-links').on('click', '.bbp-reply-to-link', function (e) {
            e.preventDefault();
            e.stopPropagation();

            let replyId = $(this).data('id');
            let username = $(this).data('author') || 'admin';

            // set hidden input
            $('#bbp_reply_to').val(replyId);

            // scroll to form
            $('html, body').animate({
                scrollTop: $('.bbp-reply-form').offset().top - 100
            }, 500);

            // insert @mention
            if (typeof tinymce !== "undefined" && tinymce.get("bbp_reply_content")) {
                let editor = tinymce.get("bbp_reply_content");
                editor.focus();
                editor.selection.setContent('@' + username + '<br/><br/>');
            } else {
                let textarea = $('#bbp_reply_content');
                textarea.val('@' + username + '\n\n' + textarea.val()).focus();
            }
        });

        /**
         * Real-time notification polling with optimized intervals.
         *
         * Uses exponential backoff and Page Visibility API to reduce
         * server load. Polling pauses when the tab is not visible and
         * resets to the base interval when the tab regains focus.
         */
        function startNotificationPolling() {
            if ( typeof bbpc_pro_localize_script === 'undefined' ) {
                return;
            }

            var baseInterval  = 30000;  // 30 seconds base interval.
            var maxInterval   = 120000; // 120 seconds max interval.
            var currentInterval = baseInterval;
            var lastCount     = null;
            var isPolling     = false;
            var pollTimer     = null;

            /**
             * Fetch the unread notification count and update the badge.
             */
            function fetchNotificationCount() {
                // Prevent overlapping requests.
                if ( isPolling ) {
                    return;
                }

                isPolling = true;

                $.ajax({
                    type: 'POST',
                    url: bbpc_pro_localize_script.ajaxurl,
                    global: false,
                    data: {
                        action: 'bbpc_get_notification_count'
                    },
                    success: function ( data ) {
                        var $wrapper = $( '.bbpc-nav-notification a' );
                        var $oldSup = $wrapper.find( 'sup' );

                        if ( ! data ) {
                            $oldSup.remove();
                        } else {
                            if ( $oldSup.length ) {
                                $oldSup.replaceWith( data );
                            } else {
                                $wrapper.append( data );
                            }
                        }

                        // Exponential backoff when count is unchanged.
                        if ( data === lastCount ) {
                            currentInterval = Math.min(
                                currentInterval * 2,
                                maxInterval
                            );
                        } else {
                            currentInterval = baseInterval;
                        }

                        lastCount = data;
                    },
                    complete: function () {
                        isPolling = false;
                        schedulePoll();
                    }
                });
            }

            /**
             * Schedule the next polling cycle using setTimeout.
             */
            function schedulePoll() {
                if ( pollTimer ) {
                    clearTimeout( pollTimer );
                }

                pollTimer = setTimeout( fetchNotificationCount, currentInterval );
            }

            /**
             * Handle tab visibility changes. Pause polling when hidden,
             * resume with a fresh request when visible.
             */
            $( document ).on( 'visibilitychange', function () {
                if ( document.hidden ) {
                    // Pause polling when tab is not visible.
                    if ( pollTimer ) {
                        clearTimeout( pollTimer );
                        pollTimer = null;
                    }
                } else {
                    // Reset interval and poll immediately on tab focus.
                    currentInterval = baseInterval;
                    fetchNotificationCount();
                }
            });

            // Start the first poll.
            fetchNotificationCount();
        }
        startNotificationPolling();

    });
})(jQuery);

/**
* Voting button for single topic  
* Function to set a cookie
*/

function setCookie(name, value, daysToExpire) {
    var date = new Date();
    date.setTime(date.getTime() + (daysToExpire * 24 * 60 * 60 * 1000));
    var expires = "expires=" + date.toUTCString();
    document.cookie = name + "=" + value + "; " + expires + "; path=/";
}

// Function to check if a cookie exists
function getCookie(name) {
    var value = "; " + document.cookie;
    var parts = value.split("; " + name + "=");
    if (parts.length === 2) return parts.pop().split(";").shift();
}

// Function to check if the user has already voted
function hasVoted(postId) {
    return getCookie("voted_" + postId) === "true";
}

// Function to update button text based on voting status
function updateButtonText(postId) {
    var button = document.querySelector('.bbpc-same-topic-btn[data-post-id="' + postId + '"]');
    if (hasVoted(postId)) {
        setTimeout(function () {
            button.classList.add("voted");
        }, 2000);
    }
}

// Function to update vote counter
function updateVoteCounter(postId) {
    var counter = document.querySelector('.bbpc-same-topic-counter[data-post-id="' + postId + '"]');
    var count = parseInt(counter.textContent);

    if (hasVoted(postId)) {
        count++;
    } else {
        count--;
    }
    counter.textContent = count;
}

function bbpc_same_topic_ajax(postId, value) {
    updateButtonText(postId);
    updateVoteCounter(postId);

    jQuery.ajax({
        type: "POST",
        url: bbpc_pro_localize_script.ajaxurl,
        data: {
            action: 'bbpc_same_topic_voting',
            post_id: postId,
            bbpc_same_topic_voting: value,
            nonce: bbpc_pro_localize_script.nonce
        },
        success: function (data) {
            console.log(data);
            jQuery('.bbpc-same-topic-btn[data-post-id="' + postId + '"]').removeClass('voted').removeClass('cookie-voted');
            jQuery('.bbpc-same-topic-counter-wrap[data-post-id="' + postId + '"]').text(parseInt(jQuery('.bbpc-same-topic-counter-wrap[data-post-id="' + postId + '"]').text()) + value);
            jQuery('.same-topic-voting-notice').fadeIn();
            setTimeout(function () {
                jQuery('.same-topic-voting-notice').fadeOut();
            }, 2000);
        },
        error: function (errorThrown) {
            console.log(errorThrown);
        }
    });
}

document.addEventListener('click', function (event) {
    if (event.target.classList.contains('bbpc-same-topic-btn')) {
        var postId = event.target.getAttribute('data-post-id');

        if (!hasVoted(postId)) {
            setCookie("voted_" + postId, "true", 30);
            bbpc_same_topic_ajax(postId, +1);
        } else {
            document.cookie = "voted_" + postId + "=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;";
            bbpc_same_topic_ajax(postId, -1);
        }
    }
});

// Update button text and vote counter on page load
document.addEventListener('DOMContentLoaded', function () {
    var voteButtons = document.querySelectorAll('.bbpc-same-topic-btn');
    for (var i = 0; i < voteButtons.length; i++) {
        var postId = voteButtons[i].getAttribute('data-post-id');
        updateButtonText(postId);
        updateVoteCounter(postId);
    }
});

/**
 * Reply Timeline Navigation - Vertical Pipeline Design
 */
; (function ($) {
    $(document).ready(function () {
        var $marker = $('.frmx-timeline-marker');
        if ($marker.length === 0) {
            return;
        }

        // Read PHP-provided data from data attributes
        var phpStartDate = $marker.data('start-date') || '';
        var phpEndDate = $marker.data('end-date') || '';
        var phpReplyDates = $marker.data('reply-dates') || [];

        // Create a lookup map for reply dates by ID
        var replyDateMap = {};
        if (phpReplyDates && phpReplyDates.length) {
            for (var i = 0; i < phpReplyDates.length; i++) {
                replyDateMap['post-' + phpReplyDates[i].id] = phpReplyDates[i];
            }
        }

        // --- STEP 1: Find actual reply items globally (Theme-Agnostic) ---
        var selectors = {
            replies: [
                '.forum-comment', 'div.type-reply', 'li.bbp-heading + li',
                '.bbp-reply-wrapper', '.bbp-reply-header', '.bbp-body > .bbp-reply',
                '.bbp-reply', '.reply-item', '.bbp-reply-item', '.comment-item'
            ],
            date: [
                '.forum-author-meta a[title]', '.bbp-reply-post-date a[title]',
                '.bbp-reply-permalink', 'a.bbp-reply-permalink',
                'span.bbp-reply-post-date', '.bbp-reply-post-date', '.post-date'
            ]
        };

        var $replyElements = null;

        // Try known selectors first
        for (var i = 0; i < selectors.replies.length; i++) {
            var $found = $(selectors.replies[i]).filter(':visible');
            if ($found.length > 0) {
                $replyElements = $found;
                break;
            }
        }

        // Fallback: Search for the standard 'post-[ID]' pattern
        if (!$replyElements || $replyElements.length === 0) {
            var $allPosts = $('[id^="post-"]').filter(function () {
                var id = $(this).attr('id');
                return /post-\d+/.test(id) && $(this).is(':visible');
            });

            if ($allPosts.length > 0) {
                $replyElements = $allPosts;
            }
        }

        if (!$replyElements || $replyElements.length === 0) {
            return;
        }

        // --- STEP 2: Identify the best container ---
        var $reply1 = $replyElements.eq(0);
        var $replyResult = $reply1.parent();

        // Adjust for lists or bbPress headers
        if ($reply1.prop('tagName') === 'LI') {
            $replyResult = $reply1.closest('ul, ol');
        } else if ($reply1.hasClass('bbp-reply-header')) {
            $replyResult = $reply1.closest('.bbp-replies, #bbpress-forums, .reply-result');
        }

        if ($replyResult.length === 0) $replyResult = $reply1.parent();

        // Get all replies and group by month
        var replies = [];
        var monthGroups = {};

        // Month names for parsing (fallback only)
        var monthsFull = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
        var monthsShort = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];

        $replyElements.each(function (index) {
            var $reply = $(this);
            var replyId = $reply.attr('id') || 'reply-' + index;
            var monthKey = "";
            var dateTitle = "";

            // First, try to get date from PHP-provided data
            if (replyDateMap[replyId]) {
                dateTitle = replyDateMap[replyId].date || '';
                monthKey = replyDateMap[replyId].short_date || '';
            }

            // Fallback: parse from DOM if PHP data not available
            if (!monthKey) {
                var $dateEl = null;

                // Find date element
                for (var i = 0; i < selectors.date.length; i++) {
                    var $foundDate = $reply.find(selectors.date[i]);
                    if ($foundDate.length > 0) {
                        $dateEl = $foundDate;
                        break;
                    }
                }

                // Fallback date element
                if (!$dateEl) {
                    $dateEl = $reply.find('a, span, time').filter(function () {
                        var txt = ($(this).attr('title') || $(this).text()).trim();
                        return /202|201|ago|days|months|years/i.test(txt);
                    }).first();
                }

                dateTitle = $dateEl ? ($dateEl.attr('title') || $dateEl.text().trim()) : 'Recently';

                // Parse Date
                var monthName = "";
                var day = "";

                // Try standard formats first: Jan 6, 2026 or 6 Jan 2026
                var dMatch = dateTitle.match(/([A-Za-z]+)\s+(\d+),\s+(\d+)/);
                if (dMatch) {
                    monthName = dMatch[1];
                    day = dMatch[2];
                } else {
                    dMatch = dateTitle.match(/(\d+)\s+([A-Za-z]+)\s+(\d+)/);
                    if (dMatch) {
                        day = dMatch[1];
                        monthName = dMatch[2];
                    } else {
                        // Search for any month name in string
                        for (var m = 0; m < 12; m++) {
                            if (dateTitle.toLowerCase().includes(monthsFull[m].toLowerCase()) || dateTitle.toLowerCase().includes(monthsShort[m].toLowerCase())) {
                                monthName = monthsShort[m];
                                break;
                            }
                        }
                        var dayMatch = dateTitle.match(/\b\d{1,2}\b/);
                        if (dayMatch) day = dayMatch[0];
                    }
                }

                // Fallback: Use current date
                if (!monthName) {
                    var now = new Date();
                    monthName = monthsShort[now.getMonth()];
                    day = now.getDate().toString();
                }

                if (!day) day = "1";

                // Enforce Short Month Name (3 chars)
                monthName = monthName.substring(0, 3);
                monthKey = monthName + ' ' + day;
            }

            var replyData = {
                id: replyId,
                date: dateTitle,
                element: $reply,
                index: index + 1,
                monthKey: monthKey
            };

            replies.push(replyData);
            if (!monthGroups[monthKey]) monthGroups[monthKey] = [];
            monthGroups[monthKey].push(replyData);
        });

        // Helper: Format date string to "Jan 6"
        function formatMonth(dateStr) {
            if (!dateStr) return '';
            var match = dateStr.match(/([A-Za-z]+)\s+(\d+),\s+(\d+)/);
            if (match) {
                return match[1].substring(0, 3) + ' ' + match[2];
            }
            match = dateStr.match(/(\d+)\s+([A-Za-z]+)\s+(\d+)/);
            if (match) {
                return match[2].substring(0, 3) + ' ' + match[1];
            }
            return dateStr;
        }

        var totalReplies = replies.length;

        // Use PHP-provided start/end dates if available, otherwise fallback to parsed data
        var startMonth = phpStartDate || replies[0].monthKey;
        var endMonth = phpEndDate || replies[totalReplies - 1].monthKey;

        // Build Timeline HTML (Matching user snippet structure)
        var pipelineHTML = `
			<div class="frmx-pipeline-timeline">
				<div class="pipeline-container">
					<div class="pipeline-start-point">
						<div class="point-dot"></div>
						<div class="point-text">
							<span class="month">${startMonth}</span>
						</div>
					</div>
					<div class="pipeline-line"></div>
					<div class="pipeline-indicator">
						<div class="timeline-scroller">
							<div class="timeline-handle"></div>
							<div class="timeline-scroller-content">
								<div class="timeline-replies"></div>
								<div class="timeline-ago"></div>
							</div>
						</div>
					</div>
					<div class="pipeline-end-point">
						<div class="point-dot"></div>
						<div class="point-text">
							<span class="month">${endMonth}</span>
						</div>
					</div>
				</div>
			</div>
		`;


        // Identify the proper wrapper to append TO
        var $timelineWrapper = $replyResult;
        if ($replyResult.is('ul, ol')) {
            $timelineWrapper = $replyResult.parent();
            // If parent is body or main, might be too high up. Ideally we want the container.
            if ($timelineWrapper.length === 0 || $timelineWrapper.is('body')) {
                // Wrap it if no suitable container
                $replyResult.wrap('<div class="forumax-replies-wrapper" style="position:relative;"></div>');
                $timelineWrapper = $replyResult.parent();
            }
        }

        // Identify the proper wrapper to append TO
        var $timelineWrapper = $replyResult;
        if ($replyResult.is('ul, ol')) {
            $timelineWrapper = $replyResult.parent();
            // If parent is body or main, might be too high up. Ideally we want the container.
            if ($timelineWrapper.length === 0 || $timelineWrapper.is('body')) {
                // Wrap it if no suitable container
                $replyResult.wrap('<div class="forumax-replies-wrapper" style="position:relative;"></div>');
                $timelineWrapper = $replyResult.parent();
            }
        }

        // REMOVED: Enforcement of relative positioning on existing wrappers to avoid breaking layout.
        // The sticky logic handles viewport-relative positioning independently.


        // Ensure parent has position: relative for absolute timeline
        if (!$timelineWrapper.css('position') || $timelineWrapper.css('position') === 'static') {
            $timelineWrapper.css('position', 'relative');
        }
        $timelineWrapper.append(pipelineHTML);

        var $pipeline = $('.frmx-pipeline-timeline');
        var $indicator = $('.pipeline-indicator');
        var $repliesLabel = $('.timeline-replies');
        var $agoLabel = $('.timeline-ago');
        var $monthItems = $('.pipeline-month');

        // Lerp Animation State
        var lerpState = {
            targetPct: 0,
            visualPct: 0,
            isAnimating: false,
            isInitialized: false
        };

        // Logic: Calculate target position and update data
        var replyRanges = []; // Stores RELATIVE ranges (start from 0)

        function calculateReplyRanges() {
            replyRanges = [];
            if (!replies.length) return;

            // Calculate total height by summing each individual reply's outerHeight(true)
            var totalHeight = 0;
            for (var i = 0; i < replies.length; i++) {
                totalHeight += replies[i].element.outerHeight(true);
            }

            var pipeHeight = $('.frmx-pipeline-timeline').outerHeight() || 0;
            var clampPadding = 25;

            // Helper to translate linear percentage (0-100) to clamped visual percentage
            function getClampedPos(linearPct) {
                if (pipeHeight <= clampPadding * 2) return linearPct;
                var minPct = (clampPadding / pipeHeight) * 100;
                var maxPct = ((pipeHeight - clampPadding) / pipeHeight) * 100;
                return minPct + (linearPct / 100) * (maxPct - minPct);
            }

            if (totalHeight <= 0) return;

            // Calculate ranges based on cumulative height segments
            var currentHeightAcc = 0;
            for (var i = 0; i < replies.length; i++) {
                var r = replies[i];
                var h = r.element.outerHeight(); // Height MINUS margins for display
                var hWithMargin = r.element.outerHeight(true); // Total height WITH margins for ranges

                // startPct is the percentage position before this item (using accumulation)
                var startPct = (currentHeightAcc / totalHeight) * 100;
                // itemPct is the percentage of content height relative to total height
                var itemPct = (h / totalHeight) * 100;
                // endPct for range boundary uses the full height with margins
                var endPct = ((currentHeightAcc + hWithMargin) / totalHeight) * 100;

                replyRanges.push({
                    index: i,
                    relStart: currentHeightAcc,
                    relEnd: currentHeightAcc + hWithMargin,
                    height: h, // Content height for display
                    percentage: itemPct.toFixed(2),
                    cumulativeStart: startPct,
                    cumulativeEnd: endPct
                });

                currentHeightAcc += hWithMargin;
            }
        }

        function updatePipelineData() {
            var scrollTop = $(window).scrollTop();
            var windowHeight = $(window).height();

            // Use the wrapper we identified earlier
            var $timelineWrapper = $('.frmx-pipeline-timeline').parent();
            if ($timelineWrapper.length === 0) return;

            // STRICT BOUNDARIES: Use the actual reply elements, NOT the wrapper
            // This prevents the timeline from sliding down into the form area
            var $first = replies[0].element;
            var $last = replies[replies.length - 1].element;

            var firstItemTop = $first.offset().top;
            var lastItemBottom = $last.offset().top + $last.outerHeight(true);

            // 1. Sticky Widget Positioning (Live calculations to stay aligned)
            var rect = $timelineWrapper[0].getBoundingClientRect(); // Wrapper bounds for X axis
            var pipeHeight = $pipeline.outerHeight();
            var halfPipe = pipeHeight / 2;
            var baseTop = windowHeight / 2;

            var viewportMiddle = scrollTop + (windowHeight / 2);
            var currentTop = baseTop;

            // CLAMPING: Ensure the center of the pipeline stays within [FirstTop, LastBottom]
            // If viewportMiddle is ABOVE the list, lock to top
            if (viewportMiddle - halfPipe < firstItemTop) {
                currentTop = (firstItemTop - scrollTop) + halfPipe;
            }
            // If viewportMiddle is BELOW the list...
            // "sticky until cross the bottom of the all replies"
            // We want full containment. Widget bottom aligns with List bottom.
            else if (viewportMiddle + halfPipe > lastItemBottom) {
                currentTop = (lastItemBottom - scrollTop) - halfPipe;
            }
            // Otherwise, it's centered in viewport (standard sticky behavior)

            // CSS handles timeline positioning now (sticky/fixed)

            // Visibility: Show ONLY when the viewport overlaps with the reply ranges
            if (scrollTop + windowHeight > firstItemTop && scrollTop < lastItemBottom) {
                $pipeline.addClass('is-visible');
            } else {
                $pipeline.removeClass('is-visible');
            }

            // 2. Counter Logic (Using Relative Ranges)
            // Activation Point: Strict "After height scrolled"
            // Use top of viewport + tiny 10px buffer

            // Use viewport center to determine which reply is active
            var viewportCenter = scrollTop + (windowHeight / 2);
            var activeIndex = 0;
            var found = false;
            for (var i = 0; i < replies.length; i++) {
                var $reply = replies[i].element;
                var replyTop = $reply.offset().top;
                var replyBottom = replyTop + $reply.outerHeight(true);
                if (viewportCenter >= replyTop && viewportCenter < replyBottom) {
                    activeIndex = i;
                    found = true;
                    break;
                }
            }
            if (!found) {
                if (viewportCenter < replies[0].element.offset().top) {
                    activeIndex = 0;
                } else {
                    activeIndex = replies.length - 1;
                }
            }

            // Calculate where we are relative to the start of the list within the document
            var relativePos = viewportCenter - firstItemTop;

            var currentReplyInfo = replies[activeIndex];

            // 3. Update Indicator (Continuous Smooth Scrolling)
            // Use cumulative percentage from replyRanges for accurate marker-based positioning
            var linearPct = 0;
            if (replyRanges.length > 0 && found) {
                var range = replyRanges[activeIndex];
                // Calculate progress within the current reply (0 to 1)
                var progressInReply = 0;
                if (range.relEnd - range.relStart > 0) {
                    progressInReply = (relativePos - range.relStart) / (range.relEnd - range.relStart);
                    progressInReply = Math.max(0, Math.min(1, progressInReply)); // Clamp 0-1
                }
                // Interpolate between cumulativeStart and cumulativeEnd
                linearPct = range.cumulativeStart + (progressInReply * (range.cumulativeEnd - range.cumulativeStart));
            } else if (relativePos < 0) {
                linearPct = 0;
            } else {
                linearPct = 100;
            }

            // Translate linear scroll percentage to clamped visual percentage
            function getClampedTarget(pct) {
                if (pipeHeight <= 25 * 2) return pct;
                var minPct = (25 / pipeHeight) * 100;
                var maxPct = ((pipeHeight - 25) / pipeHeight) * 100;
                return minPct + (pct / 100) * (maxPct - minPct);
            }

            lerpState.targetPct = getClampedTarget(linearPct);

            // Initialization: catch up instantly on the first run
            if (!lerpState.isInitialized) {
                lerpState.visualPct = lerpState.targetPct;
                lerpState.isInitialized = true;

                var yPos = (lerpState.visualPct * $pipeline.height() / 100);
                $indicator.css('transform', 'translateY(calc(-50% + ' + yPos + 'px))');
            }
        }

        // Calculate once.
        calculateReplyRanges();

        // Debounced resize handler to avoid expensive recalculations.
        var resizeTimer = null;
        $(window).on('resize', function () {
            if ( resizeTimer ) {
                clearTimeout( resizeTimer );
            }
            resizeTimer = setTimeout( function () {
                calculateReplyRanges();
                updatePipelineData();
            }, 150 );
        });

        // The Smooth Animation Loop (Lerp) - Self-terminating.
        // Stops when the animation settles to avoid burning CPU at 60fps.
        var animationRunning = false;

        function animateTimeline() {
            var diff = lerpState.targetPct - lerpState.visualPct;

            if (Math.abs(diff) > 0.005) {
                lerpState.visualPct += diff * 0.08;
                var yPos = (lerpState.visualPct * $pipeline.height() / 100);
                $indicator.css('transform', 'translateY(calc(-50% + ' + yPos + 'px))');
            } else {
                // Animation has settled — stop the loop.
                animationRunning = false;
            }

            // Update text when the bead crosses a marker.
            var pipeHeight = $pipeline.outerHeight();
            var currentVisualPct = lerpState.visualPct;

            function getClampedPos(linearPct) {
                if (pipeHeight <= 25 * 2) return linearPct;
                var minPct = (25 / pipeHeight) * 100;
                var maxPct = ((pipeHeight - 25) / pipeHeight) * 100;
                return minPct + (linearPct / 100) * (maxPct - minPct);
            }

            var activeIdx = 0;
            for (var i = 0; i < replyRanges.length; i++) {
                var markerPos = getClampedPos(replyRanges[i].cumulativeStart);
                if (currentVisualPct >= markerPos - 0.5) {
                    activeIdx = i;
                } else {
                    break;
                }
            }

            if (replyRanges[activeIdx]) {
                var info = replies[activeIdx];
                $repliesLabel.text((activeIdx + 1) + ' / ' + totalReplies);
                $agoLabel.text(info.monthKey);
            }

            // Continue only if still animating.
            if ( animationRunning ) {
                requestAnimationFrame(animateTimeline);
            }
        }

        /**
         * Start the animation loop if it is not already running.
         */
        function startAnimationLoop() {
            if ( ! animationRunning ) {
                animationRunning = true;
                requestAnimationFrame(animateTimeline);
            }
        }

        // Start animation loop.
        startAnimationLoop();

        // Throttled scroll handler — runs at most once per animation frame.
        var scrollTicking = false;
        $(window).on('scroll', function () {
            if ( ! scrollTicking ) {
                scrollTicking = true;
                requestAnimationFrame( function () {
                    updatePipelineData();
                    startAnimationLoop();
                    scrollTicking = false;
                });
            }
        });


        // Click to scroll handling (if months were interactive list items)
        // Since monthItems selector might be empty in this specific HTML structure, this is conditional.
        if ($monthItems.length) {
            $monthItems.on('click', function () {
                var monthKey = $(this).data('month');
                if (monthGroups[monthKey] && monthGroups[monthKey][0]) {
                    var firstReply = monthGroups[monthKey][0];
                    $('html, body').animate({
                        scrollTop: firstReply.element.offset().top - 100
                    }, 800);
                }
            });
        }

        // Init
        updatePipelineData();
    });
})(jQuery);
