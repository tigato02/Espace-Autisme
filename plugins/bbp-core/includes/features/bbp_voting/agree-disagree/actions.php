<?php
// Handle 'Agree' vote for logged-in users
function forumax_handle_agree()
{
    check_ajax_referer('forumax-nonce', 'nonce');

    $topic_id = intval($_POST['topic_id']);
    $user_id = get_current_user_id();

    if (!$user_id) {
        wp_send_json_error('User not logged in.');
        return;
    }

    // Check if the user has already voted
    $user_vote = get_user_meta($user_id, '_bbpc_vote_' . $topic_id, true);

    if ($user_vote === 'agree') {
        // If user has already agreed, remove the agree vote
        $agree_count = get_post_meta($topic_id, '_bbpc_agree_count', true) ?: 0;
        update_post_meta($topic_id, '_bbpc_agree_count', --$agree_count);

        // Remove the vote tracking
        delete_user_meta($user_id, '_bbpc_vote_' . $topic_id);
    } else {
        // If user had previously disagreed, remove 'disagree' first
        if ($user_vote === 'disagree') {
            $disagree_count = get_post_meta($topic_id, '_bbpc_disagree_count', true) ?: 0;
            update_post_meta($topic_id, '_bbpc_disagree_count', --$disagree_count);
        }

        // Add agree vote
        $agree_count = get_post_meta($topic_id, '_bbpc_agree_count', true) ?: 0;
        update_post_meta($topic_id, '_bbpc_agree_count', ++$agree_count);

        // Track the new vote as 'agree'
        update_user_meta($user_id, '_bbpc_vote_' . $topic_id, 'agree');
    }

    wp_send_json_success(array(
        'agree_count' => get_post_meta($topic_id, '_bbpc_agree_count', true),
        'disagree_count' => get_post_meta($topic_id, '_bbpc_disagree_count', true)
    ));
}
add_action('wp_ajax_bbpc_agree', 'forumax_handle_agree');


// Handle 'Disagree' vote for logged-in users
function forumax_handle_disagree()
{
    check_ajax_referer('forumax-nonce', 'nonce');

    $topic_id = intval($_POST['topic_id']);
    $user_id = get_current_user_id();

    if (!$user_id) {
        wp_send_json_error('User not logged in.');
        return;
    }

    // Check if the user has already voted
    $user_vote = get_user_meta($user_id, '_bbpc_vote_' . $topic_id, true);

    if ($user_vote === 'disagree') {
        // If user has already disagreed, remove the disagree vote
        $disagree_count = get_post_meta($topic_id, '_bbpc_disagree_count', true) ?: 0;
        update_post_meta($topic_id, '_bbpc_disagree_count', --$disagree_count);

        // Remove the vote tracking
        delete_user_meta($user_id, '_bbpc_vote_' . $topic_id);
    } else {
        // If user had previously agreed, remove 'agree' first
        if ($user_vote === 'agree') {
            $agree_count = get_post_meta($topic_id, '_bbpc_agree_count', true) ?: 0;
            update_post_meta($topic_id, '_bbpc_agree_count', --$agree_count);
        }

        // Add disagree vote
        $disagree_count = get_post_meta($topic_id, '_bbpc_disagree_count', true) ?: 0;
        update_post_meta($topic_id, '_bbpc_disagree_count', ++$disagree_count);

        // Track the new vote as 'disagree'
        update_user_meta($user_id, '_bbpc_vote_' . $topic_id, 'disagree');
    }

    wp_send_json_success(array(
        'agree_count' => get_post_meta($topic_id, '_bbpc_agree_count', true),
        'disagree_count' => get_post_meta($topic_id, '_bbpc_disagree_count', true)
    ));
}
add_action('wp_ajax_bbpc_disagree', 'forumax_handle_disagree');


// Shortcode to display votings
function forumax_display_geo_votings($atts)
{
    $atts = shortcode_atts(array(
        'type' => 'liked',
    ), $atts);
    ob_start();

    $user_id = get_current_user_id();
    $topic_id = [];
    $agree_voting = [];
    $disagree_voting = [];

    if ($user_id) {
        global $wpdb;
        $results = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT meta_key, meta_value FROM $wpdb->usermeta WHERE user_id = %d AND meta_key LIKE %s",
                $user_id,
                $wpdb->esc_like('_bbpc_vote_') . '%'
            )
        );

        $voted_topics_map = [];
        $all_voted_ids    = [];

        foreach ($results as $meta) {
            $tid = str_replace('_bbpc_vote_', '', $meta->meta_key);
            if (is_numeric($tid)) {
                $tid                    = intval($tid);
                $all_voted_ids[]        = $tid;
                $voted_topics_map[$tid] = $meta->meta_value;
            }
        }

        if (!empty($all_voted_ids)) {
            $args = array(
                'post_type'      => 'topic',
                'post__in'       => $all_voted_ids,
                'posts_per_page' => -1,
                'fields'         => 'ids',
            );
            $query = new WP_Query($args);

            if ($query->have_posts()) {
                foreach ($query->posts as $p_id) {
                    if (isset($voted_topics_map[$p_id])) {
                        if ($voted_topics_map[$p_id] === 'agree') {
                            $agree_voting[] = $p_id;
                        } elseif ($voted_topics_map[$p_id] === 'disagree') {
                            $disagree_voting[] = $p_id;
                        }
                    }
                }
            }
        }
    }

    $single_agree_voting = '';
    $single_disagree_voting = '';

    if (count($agree_voting) === 1) {
        $single_agree_voting = 'single-topic-wrap';
    }
    if (count($disagree_voting) === 1) {
        $single_disagree_voting = 'single-topic-wrap';
    }

    if (!empty($agree_voting) || !empty($disagree_voting)) {
        if ($atts['type'] == 'liked' && !empty($agree_voting)) {

            echo '<div class="bbpc-voting-heading">' . esc_html__('Liked Topics', 'forumax') . '</div>';

            echo '<div class="bbpc-voting-liked-wrap ' . esc_attr($single_agree_voting) . '">';
            foreach ($agree_voting as $agree_voting_id) {
                $agree_count = get_post_meta($agree_voting_id, '_bbpc_agree_count', true) ?: 0;
                ?>
                <div class="bbpc-voting-liked">
                    <a href="<?php echo esc_url(get_the_permalink($agree_voting_id)); ?>">
                        <?php echo esc_html(get_the_title($agree_voting_id)); ?>
                        <span class="bbpc-agree-disagree-counter-wrap">
                            <span id="bbpc-agree-count-<?php echo esc_attr($agree_voting_id); ?>">
                                <img src="<?php echo esc_url(FORUMAX_IMG . 'icon/thumbs-up.svg'); ?>"
                                    alt="<?php esc_attr_e('Thumbs up icon', 'forumax') ?>" />
                                <?php echo esc_html($agree_count); ?>
                            </span>
                        </span>
                    </a>
                </div>
                <?php
            }
            echo '</div>';
        }

        if ($atts['type'] == 'disliked' && !empty($disagree_voting)) {
            echo '<div class="bbpc-voting-heading">' . esc_html__('Disliked Topics', 'forumax') . '</div>';

            echo '<div class="bbpc-voting-liked-wrap ' . esc_attr($single_disagree_voting) . '">';
            foreach ($disagree_voting as $disagree_voting_id) {

                $disagree_count = get_post_meta($disagree_voting_id, '_bbpc_disagree_count', true) ?: 0;
                ?>

                <div class="bbpc-voting-liked">
                    <a href="<?php echo esc_url(get_the_permalink($disagree_voting_id)); ?>"><?php echo esc_html(get_the_title($disagree_voting_id)); ?>

                        <span class="bbpc-agree-disagree-counter-wrap">
                            <span id="bbpc-disagree-count-<?php echo esc_attr($disagree_voting_id); ?>">
                                <img src="<?php echo esc_url(FORUMAX_IMG . 'icon/thumbs-down.svg'); ?>"
                                    alt="<?php esc_attr_e('Thumbs down icon', 'forumax') ?>" />
                                <?php echo esc_html($disagree_count); ?>
                            </span>
                        </span>
                    </a>
                </div>
                <?php
            }
            echo '</div>';
        }
    } else {
        echo "<div class='bbpc-no-voting-wrap'>" . esc_html__("You don't have votes!", 'forumax') . "</div>";
    }

    wp_enqueue_style('bbpc');
    wp_enqueue_style('bbpc-pro-frontend');

    return ob_get_clean();
}
add_shortcode('bbpc_geo_votings', 'forumax_display_geo_votings');

// Add Agree/Disagree buttons content
add_action('bbp_theme_after_topic_content', function () {
    if (class_exists('BBP_Core')) {
        return;
    }

    // Set default values if options are not set
    $reaction_condition = forumax_get_opt('reaction_display_condition', 'always');
    $topic_conditional_count = 0;

    // Check if the reaction condition is based on reply count
    if ($reaction_condition === 'has_replies') {
        $topic_conditional_count = absint(forumax_get_opt('reaction_display_condition_count', 0));
    }

    // Check if topic meets the reply count condition for showing reactions
    if (forumax_get_reply_count() >= $topic_conditional_count) {

        // Handle login URL if user is not logged in
        $login_url = '';
        if (!is_user_logged_in()) {
            $login_url = 'data-login="' . esc_url(wp_login_url(get_permalink())) . '"';
        }

        // Enqueue the voting script
        wp_enqueue_script('bbpc-voting');

        $has_same_topic = false;

        // Check if the user is premium and the same topic voting is enabled
        if (function_exists('forumax_is_premium') && forumax_is_premium() && function_exists('forumax_get_opt') && forumax_get_opt('same_topic_voting') == true) {
            $has_same_topic = true;
            echo '<div class="bbpc-footer-actions">';
        }

        // Begin outputting the agree/disagree buttons
        ?>
        <div class="bbpc-agree-disagree-buttons">
            <?php

            // Fetch the current user ID and topic ID
          //  $user_id = get_current_user_id();
          //  $topic_id = get_the_ID();
          //  $topic_id = absint($topic_id); // Sanitize the topic ID
    
            // Determine if the user has voted (using user meta for logged-in users or cookies for guests)
          //  $user_vote = '';
          //  if ($user_id) {
          //      $user_vote = get_user_meta($user_id, '_bbpc_vote_' . $topic_id, true);
          //  }

            // Get vote counts (agree/disagree)
           // $agree_count = absint(get_post_meta($topic_id, '_bbpc_agree_count', true) ?: 0);
            //$disagree_count = absint(get_post_meta($topic_id, '_bbpc_disagree_count', true) ?: 0);

            // Determine which button is active based on the user's vote
            // $agree_active_class = ($user_vote === 'agree') ? 'active' : '';
           // $disagree_active_class = ($user_vote === 'disagree') ? 'active' : '';

            // Output Agree button
          //  echo '<button ' . wp_kses_post($login_url) . ' class="bbpc-agree-button ' . esc_attr($agree_active_class) . '" data-type="like" data-topic="' . esc_attr($topic_id) . '">' . '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-thumbs-up w-4 h-4"><path d="M7 10v12"></path><path d="M15 5.88 14 10h5.83a2 2 0 0 1 1.92 2.56l-2.33 8A2 2 0 0 1 17.5 22H4a2 2 0 0 1-2-2v-8a2 2 0 0 1 2-2h2.76a2 2 0 0 0 1.79-1.11L12 2h0a3.13 3.13 0 0 1 3 3.88Z"></path></svg>' . esc_html__('Agree', 'forumax') . '<span class="bbpc-reactions-btn-counter" id="bbpc-agree-count-' . esc_attr($topic_id) . '">' . esc_html($agree_count) . '</span></button>';
            // echo '<span class="bbpc-reactions-btn-counter" id="bbpc-agree-count-' . esc_attr($topic_id) . '">' . esc_html($agree_count) . '</span>';
    
            // Output Disagree button
           // echo '<button ' . wp_kses_post($login_url) . ' class="bbpc-disagree-button ' . esc_attr($disagree_active_class) . '" data-type="dislike" data-topic="' . esc_attr($topic_id) . '">' . '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-thumbs-down w-4 h-4"><path d="M17 14V2"></path><path d="M9 18.12 10 14H4.17a2 2 0 0 1-1.92-2.56l2.33-8A2 2 0 0 1 6.5 2H20a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2h-2.76a2 2 0 0 0-1.79 1.11L12 22h0a3.13 3.13 0 0 1-3-3.88Z"></path></svg>' . esc_html__('Disagree', 'forumax') . '<span class="bbpc-reactions-btn-counter" id="bbpc-disagree-count-' . esc_attr($topic_id) . '">' . esc_html($disagree_count) . '</span></button>';
            // echo '<span class="bbpc-reactions-btn-counter" id="bbpc-disagree-count-' . esc_attr($topic_id) . '">' . esc_html($disagree_count) . '</span>';
    
            echo '</div>'; // Close agree-disagree-buttons div
    }
}, 98);
