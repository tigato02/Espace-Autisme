jQuery(document).ready(function ($) {

    // Relocate reactions next to Agree/Disagree buttons
    $('.forumax-reactions-wrapper').each(function () {
        var $reactions = $(this);
        var $prevVoting = $reactions.prev('.bbpc-agree-disagree-buttons');
        if ($prevVoting.length) {
            $prevVoting.append($reactions);
            $prevVoting.addClass('forumax-voting-merged');
        }
    });

    // --- Reaction Logic ---
    const reactionTypes = forumax_emoji.reaction_types || {
        'like': { icon: '👍', label: 'Like' },
        'dislike': { icon: '👎', label: 'Dislike' },
        'love': { icon: '❤️', label: 'Love' },
        'haha': { icon: '😂', label: 'Haha' },
        'wow': { icon: '😮', label: 'Wow' },
        'sad': { icon: '😢', label: 'Sad' },
        'angry': { icon: '😡', label: 'Angry' }
    };

    const defaultLabel = forumax_emoji.default_react_label || 'React';

    /**
     * Central function to handle reactions via AJAX
     */
    function triggerReaction(postId, reaction, $wrapper, $triggerBtn) {
        if ($triggerBtn.hasClass('processing')) return;
        $triggerBtn.addClass('processing');

        const $display = $wrapper.find('.forumax-reactions-display');

        $.ajax({
            url: forumax_emoji.ajax_url,
            type: 'POST',
            data: {
                action: 'forumax_pro_reaction',
                post_id: postId,
                reaction: reaction,
                nonce: forumax_emoji.nonce
            },
            success: function (response) {
                if (response.success) {
                    const data = response.data;
                    const reactions = data.reactions;
                    const userReaction = data.user_reaction;

                    // Rebuild Display (the inline count badges)
                    $display.empty();
                    let totalCount = 0;
                    $.each(reactions, function (key, count) {
                        if (reactionTypes[key] && count > 0) {
                            totalCount += count;
                            $display.append(
                                '<span class="reaction-count-item" data-reaction="' + key + '">' +
                                reactionTypes[key].icon + ' <span class="count">' + count + '</span></span>'
                            );
                        }
                    });

                    // Update Main Button UI
                    const $mainBtn = $wrapper.find('.forumax-main-react-btn');
                    const $mainIcon = $mainBtn.find('.react-icon');
                    const $mainText = $mainBtn.find('.react-text');
                    let $totalBadge = $mainBtn.find('.forumax-total-reacts-count');

                    // Update main button data attribute for color overrides
                    $mainBtn.attr('data-user-reaction', userReaction || '');

                    if (userReaction && reactionTypes[userReaction]) {
                        $mainIcon.html(reactionTypes[userReaction].icon);
                        $mainText.html(reactionTypes[userReaction].label);
                    } else {
                        $mainIcon.html('👍');
                        $mainText.html(defaultLabel);
                    }

                    // Update or Add total count badge
                    if (totalCount > 0) {
                        if ($totalBadge.length) {
                            $totalBadge.text(totalCount);
                        } else {
                            $mainBtn.append('<span class="forumax-total-reacts-count">' + totalCount + '</span>');
                        }
                    } else {
                        $totalBadge.remove();
                    }

                    // Update Popup State
                    $wrapper.find('.forumax-reaction-option').removeClass('active');
                    if (userReaction) {
                        // Mark the specific button as active in popup
                        $wrapper.find('.forumax-reaction-option[data-reaction="' + userReaction + '"]').addClass('active');

                        // Set cookie for guest persistence
                        if (!forumax_emoji.is_user_logged_in) {
                            document.cookie = "forumax_reaction_" + postId + "=" + userReaction + "; path=/; max-age=31536000";
                        }
                    } else {
                        // Cleared
                        if (!forumax_emoji.is_user_logged_in) {
                            document.cookie = "forumax_reaction_" + postId + "=; path=/; max-age=0";
                        }
                    }

                } else {
                    console.log('Reaction failed:', response);
                }
            },
            error: function (xhr, status, error) {
                console.log('Reaction error:', error);
            },
            complete: function () {
                $triggerBtn.removeClass('processing');
                // Briefly hide popup if it was a direct reaction click
                if ($triggerBtn.hasClass('forumax-reaction-option')) {
                    $wrapper.find('.forumax-reaction-popup').css('pointer-events', 'none');
                    setTimeout(() => {
                        $wrapper.find('.forumax-reaction-popup').css('pointer-events', '');
                    }, 500);
                }
            }
        });
    }

    // 1. Click Handler for Main Button (Facebook Style)
    $(document).on('click', '.forumax-main-react-btn', function (e) {
        // Prevent trigger if they actually clicked the tray (though unlikely due to CSS)
        if ($(e.target).closest('.forumax-reaction-popup').length) return;

        const $btn = $(this);
        const $wrapper = $btn.closest('.forumax-reactions-wrapper');
        const postId = $wrapper.data('post-id');
        const currentUserReaction = $btn.attr('data-user-reaction');

        // Logic: 
        // - If user has NO reaction -> Toggle "Like"
        // - If user HAS a reaction -> Toggle OFF whatever they have
        const targetReaction = currentUserReaction ? currentUserReaction : 'like';

        triggerReaction(postId, targetReaction, $wrapper, $btn);
    });

    // 2. Click Handler for Popup Options
    $(document).on('click', '.forumax-reaction-option', function (e) {
        e.preventDefault();
        e.stopPropagation(); // Stop from bubble to main button

        const $btn = $(this);
        const $wrapper = $btn.closest('.forumax-reactions-wrapper');
        const postId = $wrapper.data('post-id');
        const reaction = $btn.data('reaction');

        triggerReaction(postId, reaction, $wrapper, $btn);
    });

});