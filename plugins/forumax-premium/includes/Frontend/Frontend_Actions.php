<?php
namespace Forumax_Pro\Frontend;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Frontend_Actions
{
    /**
     * Constructor
     */
    public function __construct()
    {
        add_action('bbp_theme_after_topic_content', [$this, 'same_topic_voting_button'], 99, 1);
        add_filter('bbp_new_topic_pre_insert', [$this, 'new_topic_insert'], 10, 1);
        add_filter('bbp_new_topic_redirect_to', [$this, 'new_topic_redirect_to'], 10, 1);
        add_filter('bbp_get_single_forum_description', [$this, 'get_single_forum_description'], 10, 1);
        add_action('bbp_theme_before_topic_form_submit_wrapper', [$this, 'add_anonymous_checkbox']);
        add_action('wp_insert_post', [$this, 'anonymous_topic'], 10, 3);
        add_action('bbp_theme_before_reply_form_submit_wrapper', [$this, 'add_anonymous_checkboxs']);
        add_action('wp_insert_post', [$this, 'anonymous_reply']);

        add_filter('wp_nav_menu_items', [$this, 'mini_profile_navigation'], 10, 2);
        add_filter('wp_nav_menu_items', [$this, 'notification_navigation'], 10, 2);

        add_action('bbp_new_topic', [$this, 'create_notification_post_on_new_topic'], 10, 4);
        add_action('bbp_new_reply', [$this, 'create_notification_post_on_new_topic'], 10, 4);
        add_action('bbp_new_reply', [$this, 'save_notification_mention_meta'], 10, 7);

        add_action('bbp_template_after_user_details_menu_items', [$this, 'notification_menu']);
        add_action('bbp_template_after_user_details_menu_items', [$this, 'chat_history_menu']);
        add_action('bbp_template_before_user_wrapper', [$this, 'notification_content']);
        add_action('bbp_template_before_replies_loop', [$this, 'render_reply_timeline']);
        add_action('wp_enqueue_scripts', [$this, 'enqueue_pro_assets'], 1000);
    }

    /**
     * Enqueue Pro assets on all single topic pages for all users
     */
    public function enqueue_pro_assets()
    {
        if (function_exists('bbp_is_single_topic') && bbp_is_single_topic()) {
            wp_enqueue_style('bbpc-pro-frontend');
            wp_enqueue_script('bbpc-pro-frontend');
        }
    }

    /**
     * Same topic vote counter button [Single topic]
     */
    public function same_topic_voting_button()
    {
        $has_same_topic_voting = function_exists('forumax_is_premium') && forumax_is_premium() && function_exists('forumax_get_opt') && true == forumax_get_opt('same_topic_voting');
        $has_react_voting = function_exists('forumax_get_opt') && true == forumax_get_opt('topics_react_voting');

        // Return early if both features are disabled
        if (!$has_same_topic_voting && !$has_react_voting) {
            return;
        }

        wp_enqueue_style('bbpc-pro-frontend');
        wp_enqueue_script('bbpc-pro-frontend');

        $opt = get_option('bbp_core_settings');
        $reaction_condition = $opt['reaction_display_condition'] ?? 'always';
        $topic_conditional_count = 0;

        // Check if the reaction condition is based on reply count
        if ('has_replies' === $reaction_condition) {
            $topic_conditional_count = absint($opt['reaction_display_condition_count'] ?? 0);
        }
        $has_reactions = false;
        if (function_exists('forumax_get_reply_count') && (int) forumax_get_reply_count() >= $topic_conditional_count) {
            $has_reactions = true;
        }

        // Start wrapper div
        echo '<div class="frmx-reaction-topic-wrap">';

        // Render Same Topic Voting button if enabled
        if ($has_same_topic_voting) {
            $voting_options = forumax_get_opt('same_topic_settings');
            $voting_label = $voting_options['same_topic_voting_label'] ?? __('I have the same question', 'forumax-pro');
            $voting_success = $voting_options['same_topic_voting_success'] ?? __('Updated vote successfully', 'forumax-pro');
            $voting_count_meta = get_post_meta(get_the_ID(), '_bbpc_same_topic_voting_count', true);
            $counter_meta_int = (int) $voting_count_meta;
            $voting_counter = $counter_meta_int < 1 ? 0 : $counter_meta_int;
            ?>
            <div class="<?php if (false === $has_reactions) {
                echo 'absolute';
            } ?> bbpc-same-topic-voting-wrap">
                <button class="bbpc-same-topic-btn" data-post-id="<?php echo esc_attr(get_the_ID()); ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-message-square w-4 h-4">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                    </svg>
                    <?php echo esc_html($voting_label); ?>
                    (<span class="bbpc-same-topic-counter-wrap" data-post-id="<?php echo esc_attr(get_the_ID()); ?>">
                        <?php echo esc_html($voting_counter); ?></span>)
                </button>
                <span class="bbpc-same-topic-counter screen-reader-text"
                    data-post-id="<?php echo esc_attr(get_the_ID()); ?>">0</span>
            </div>
            <div class="same-topic-voting-notice">
                <?php echo esc_html($voting_success); ?>
            </div>
            <?php
        }

        // Render topic reactions if enabled (independently of same_topic_voting)
        if ($has_react_voting) {
            $emoji_handler = new \Forumax_Pro\Frontend\Emoji_Handler();
            $emoji_handler->render_reactions();
        }

        // Close wrapper div
        echo '</div>';

        if (true === $has_reactions && $has_same_topic_voting) {
            echo '</div>';
        }
    }

    /**
     * Add mini profile to menu
     */
    public function mini_profile_navigation($items, $args)
    {

        if (class_exists('bbPress') && is_user_logged_in() && function_exists('forumax_is_premium') && forumax_is_premium() && function_exists('forumax_get_opt') && true == forumax_get_opt('bbpc_mini_profile')) {

            wp_enqueue_style('bbpc-pro-frontend');
            wp_enqueue_script('bbpc-pro-frontend');

            // Get the menu ID of the selected location
            $opt = get_option('bbp_core_settings');
            $profile_location = $opt['bbpc_profile_location']['location_option'] ?? '';
            $menu_wrapper = $opt['bbpc_profile_location']['location_selector'] ?? '';

            // Check if the menu ID matches the desired location
            if (!empty($menu_wrapper)) {
                ?>
                <script>
                    jQuery(document).ready(function ($) {
                        // Check if the menu has the desired class
                        if ($('<?php echo esc_js($$menu_wrapper); ?>').length) {
                            // Append the new list item after the existing li items
                            $('<?php echo esc_js($$menu_wrapper); ?>').append('<li class="bbpc-mini-profile"><a href="javascript:void(0);">' + bbpc_pro_localize_script.bbpc_mini_profile_avatar + '</a>' + bbpc_pro_localize_script.bbpc_mini_profile_content + '</li>');
                            // remove all without first item
                            $('<?php echo esc_js($$menu_wrapper); ?> li.bbpc-mini-profile').not(':first').remove();
                        }
                    });
                </script>
                <?php
            } elseif (!empty($profile_location) && $args->theme_location == $profile_location) {
                $items .= '<li class="bbpc-mini-profile"><a href="javascript:void(0);">' . get_avatar(get_current_user_id(), 32) . '</a>' . bbpc_mini_profile_content() . '</li>';
            }
        }
        return $items;
    }

    // Auto approval off for bbpress topic
    public function new_topic_insert($topic_data)
    {
        if (class_exists('bbPress') && function_exists('forumax_get_opt') && false == forumax_get_opt('is_auto_approval_topics') && function_exists('forumax_is_premium') && forumax_is_premium()) {
            $topic_data['post_status'] = 'pending';
        }
        return $topic_data;
    }

    /**
     * Redirect to previous page after topic creation
     */
    public function new_topic_redirect_to($redirect_to)
    {
        if (function_exists('forumax_get_opt') && false == forumax_get_opt('is_auto_approval_topics') && function_exists('forumax_is_premium')) {
            if (!class_exists('bbPress')) {
                return $redirect_to;
            }
            if (!empty($_SERVER['HTTP_REFERER'])) {
                $redirect_to = $_SERVER['HTTP_REFERER'] ?? '';
            }
            if (!empty($redirect_to)) {
                $redirect_to = add_query_arg(['pending' => '1'], $redirect_to);
            }
        }
        return $redirect_to;
    }

    /**
     * Add notice to forum description
     */
    public function get_single_forum_description($notices)
    {
        if (
            function_exists('forumax_get_opt')
            && forumax_get_opt('is_auto_approval_topics') === false
            && function_exists('forumax_is_premium')
            && forumax_is_premium()
        ) {
            // Get the notice text (already translated)
            $topic_pending_notice = forumax_get_opt(
                'topic_pending_notice',
                __('Your topic is awaiting moderation.', 'forumax-pro')
            );

            if (!empty($_GET['pending'])) {
                return '<div class="bbp-template-notice info"><ul><li class="bbp-forum-description">'
                    . esc_html($topic_pending_notice)
                    . '</li></ul></div>';
            }

            return $notices;
        }

        return $notices;
    }


    /**
     * Add Anonymous checkbox to topic form
     */
    public function add_anonymous_checkbox()
    {
        if (function_exists('forumax_get_opt') && forumax_get_opt('anonymous_topic') && is_user_logged_in() && function_exists('forumax_is_premium') && forumax_is_premium()) {
            echo '<p>';
            echo '<label for="anonymous_topic">';
            echo '<input type="checkbox" id="anonymous_topic" name="_bbp_anonymous_name" value="1" /> ';
            echo esc_html(forumax_get_opt('anonymous_topic_label', __('Post Anonymously', 'forumax-pro')));
            echo '</label>';
            echo '</p>';
        }
    }

    /**
     * Save Anonymous checkbox value [ Topic ]
     */
    public function anonymous_topic($post_id, $post, $update)
    {
        if (function_exists('forumax_get_opt') && forumax_get_opt('anonymous_topic') && is_user_logged_in() && function_exists('forumax_is_premium') && forumax_is_premium()) {
            if (!isset($_POST['_bbp_anonymous_name'])) {
                return;
            }
            update_post_meta($post_id, '_bbp_anonymous_name', __('Anonymous', 'forumax-pro'));
        }
    }

    /**
     * Add Anonymous checkbox to reply form
     */
    public function add_anonymous_checkboxs()
    {
        if (is_user_logged_in() && function_exists('forumax_get_opt') && forumax_get_opt('anonymous_reply') && function_exists('forumax_is_premium') && forumax_is_premium()) {
            echo '<p>';
            echo '<label for="anonymous_reply">';
            echo '<input type="checkbox" id="anonymous_reply" name="anonymous_reply" value="1" /> ';
            echo esc_html(forumax_get_opt('anonymous_reply_label', __('Post Anonymously', 'forumax-pro')));
            echo '</label>';
            echo '</p>';
        }
    }

    /**
     * Save Anonymous checkbox value [ Reply ]
     */
    public function anonymous_reply($post_id)
    {
        if (function_exists('forumax_get_opt') && forumax_get_opt('anonymous_reply') && is_user_logged_in() && function_exists('forumax_is_premium') && forumax_is_premium()) {
            if (!isset($_POST['anonymous_reply'])) {
                return;
            }
            update_post_meta($post_id, '_bbp_anonymous_name', 'Anonymous');
        }
    }

    public function notification_navigation($items, $args)
    {

        if (class_exists('bbPress') && is_user_logged_in() && forumax_is_premium() && forumax_get_opt('bbpc_notification')) {

            wp_enqueue_style('bbpc-pro-frontend');
            wp_enqueue_script('bbpc-pro-frontend');

            // Get the menu ID of the selected location
            $opt = get_option('bbp_core_settings');
            $avatar = $opt['bbpc_notification_avatar'] ?? '';
            $img_url = !empty($avatar['url']) ? $avatar['url'] : BBPCPRO_IMG . '/notification.svg';

            $profile_location = $opt['bbpc_notification_location']['location_option'] ?? '';
            $menu_wrapper = $opt['bbpc_notification_location']['location_selector'] ?? '';

            // Check if the menu ID matches the desired location        
            if (!empty($menu_wrapper)) {
                ?>
                <script>
                    jQuery(document).ready(function ($) {
                        // Check if the menu has the desired class
                        if ($('<?php echo esc_js($menu_wrapper); ?>').length) {
                            // Append the new list item after the existing li items
                            $('<?php echo esc_js($menu_wrapper); ?>').append('<li class="bbpc-nav-notification"><a href="javascript:void(0);"><img width="23px" height="23px" src="' + bbpc_pro_localize_script.bbpc_notification_avatar + '">' + bbpc_pro_localize_script.bbpc_notification_unread_count + '</a>' + bbpc_pro_localize_script.bbpc_notification_render + '</li>');
                            // remove all without first item
                            $('<?php echo esc_js($menu_wrapper); ?> li.bbpc-nav-notification').not(':first').remove();
                        }
                    });
                </script>
                <?php
            } elseif (!empty($profile_location) && $args->theme_location == $profile_location) {
                $items .= '<li class="bbpc-nav-notification"><a href="javascript:void(0);"><img width="23px" height="23px" src="' . $img_url . '">' . bbpc_notification_unread_count() . '</a>' . bbpc_notification_render() . '</li>';
            }
        }
        return $items;
    }

    /**
     * Create notification with topic and reply creation
     */
    public function create_notification_post_on_new_topic($topic_id, $forum_id, $anonymous_data, $author_id)
    {

        $topic = get_post($topic_id);
        $topic_content = $topic->post_content ?? '';
        $topic_content = wp_trim_words($topic_content, 10, '...');
        $parent_topic_id = get_post_meta($topic_id, '_bbp_topic_id', true);
        $topic_title = get_the_title($parent_topic_id);

        $current_user = get_userdata(get_current_user_id());
        $user_display = $current_user->display_name;
        $user_url = get_author_posts_url($current_user->ID);

        $anonymous = get_post_meta($topic_id, '_bbp_anonymous_name', true);
        $user_display_name = !empty($anonymous) ? $anonymous : $user_display;
        $user_url = !empty($anonymous) ? 'javascript:void(0)' : $user_url;

        $forum_id_meta = get_post_meta($topic_id, '_bbp_forum_id', true);
        $topic_id_meta = get_post_meta($topic_id, '_bbp_topic_id', true);

        $user_link       = sprintf( '<a href="%s"><b>%s</b></a>', esc_url( $user_url ), esc_html( $user_display_name ) );
        $post_link_start = '<a href="' . esc_url( get_permalink( $topic->ID ) ) . '">';
        $post_link_end   = '</a>';
        $title_text      = '';

        if ( 'topic' === get_post_type( $topic_id ) ) {
            $submission_type = 'topic';
            $subscriber_ids  = bbpc_subscriber_list( $forum_id_meta );
            $title_text      = get_the_title( $forum_id );
            $title_html      = '<b>' . esc_html( $title_text ) . '</b>';

            /* translators: 1: User link, 2: Post link, 3: Forum title, 4: Closing post link */
            $post_content = sprintf(
                esc_html__( '%1$s %2$scommented to your forum %3$s%4$s', 'forumax-pro' ),
                $user_link,
                $post_link_start,
                $title_html,
                $post_link_end
            );

        } elseif ( 'reply' === get_post_type( $topic_id ) ) {
            $submission_type = 'reply';
            $subscriber_ids  = bbpc_subscriber_list( $topic_id_meta );
            $title_text      = $topic_title;
            $title_html      = '<b>' . esc_html( $title_text ) . '</b>';

            /* translators: 1: User link, 2: Post link, 3: Topic title, 4: Closing post link */
            $post_content = sprintf(
                esc_html__( '%1$s %2$sreplied to your topic %3$s%4$s', 'forumax-pro' ),
                $user_link,
                $post_link_start,
                $title_html,
                $post_link_end
            );

        } else {
            $submission_type = 'forum';
            $subscriber_ids  = '';
            /* translators: 1: User link, 2: Post link, 3: Closing post link */
            $post_content = sprintf(
                esc_html__( '%1$s %2$ssubscribed to your reply%3$s', 'forumax-pro' ),
                $user_link,
                $post_link_start,
                $post_link_end
            );
        }

        //  post author
        $author_id = get_post_field('post_author', $topic_id);
        $parent_author = get_post_field('post_author', $forum_id);

        $notification_post = [
            'post_title' => $post_content,
            'post_content' => '',
            'post_status' => 'publish',
            'post_type' => 'bbpc-notification',
            'post_author' => $parent_author
        ];

        // Insert the post and get its ID
        $notification_post_id = wp_insert_post($notification_post);

        if ($notification_post_id) {
            // Add post meta for the forum that is the parent of this topic
            update_post_meta( $notification_post_id, 'post_id', $topic_id );
            update_post_meta( $notification_post_id, 'parent_forum_id', $forum_id );
            update_post_meta( $notification_post_id, 'submission_type', $submission_type );
            update_post_meta( $notification_post_id, '_bbpc_subscriber_ids', $subscriber_ids );
            update_post_meta( $notification_post_id, 'current_post_author', $author_id );
        }

        // Check mentions
        if (preg_match_all('/@([A-Za-z0-9_\-]+)/', $topic_content, $matches)) {
            $mentioned_user_ids = [];
            foreach ($matches[1] as $username) {
                $user = get_user_by('login', $username);
                if ($user) {
                    $mentioned_user_ids[] = $user->ID;
                }
            }

            if ( ! empty( $mentioned_user_ids ) ) {
                // Save mentioned user IDs to the main notification
                /* translators: 1: User link, 2: Title */
                $mention_content = sprintf(
                    esc_html__( '%1$s mentioned you in a reply in %2$s', 'forumax-pro' ),
                    $user_link,
                    '<b>' . esc_html( $title_text ) . '</b>'
                );

                $mention_post = [
                    'post_title'   => $mention_content,
                    'post_content' => '',
                    'post_status'  => 'publish',
                    'post_type'    => 'bbpc-notification',
                    'post_author'  => 'anonymus', // author = the one who mentioned
                ];

                $mention_post_id = wp_insert_post($mention_post);
                if ($mention_post_id) {
                    update_post_meta($mention_post_id, 'post_id', $topic_id);
                    update_post_meta($mention_post_id, 'submission_type', $submission_type);
                    update_post_meta($mention_post_id, '_mentioned_users', $mentioned_user_ids[0]);
                    update_post_meta($mention_post_id, 'current_post_author', $current_user->ID);
                }
            }
        }
    }

    /**
     * Forumax notification menu item in author page
     */
    public function notification_menu() {

        if (get_current_user_id() !== bbp_get_displayed_user_field('ID')) {
            return;
        }

        ?>
        <ul>
            <li class="bbp-user-notification-link">
                <span>
                    <a href="<?php bbp_user_profile_url(); ?>?bbpc-notification=true" title="
                    <?php
                    echo sprintf( /* translators: %s: user name */
                        esc_attr__("%s's notifications", 'forumax-pro'),
                        esc_html(bbp_get_displayed_user_field('display_name'))
                    );
                    ?>">
                        <?php esc_html_e('Notifications', 'forumax-pro'); ?>
                    </a> 
                </span>
            </li>
        </ul>
        <?php
    }

    /**
     * Forumax Chat History menu item
     */
    public function chat_history_menu()
    {
        if (get_current_user_id() !== bbp_get_displayed_user_field('ID')) {
            return;
        }

        if (!function_exists('forumax_is_promax') || !forumax_is_promax()) {
            return;
        }

        ?>
        <ul>
            <li class="bbp-user-chat-history-link">
                <span>
                    <a href="<?php bbp_user_profile_url(); ?>?bbpc-chat-history=true"
                        title="<?php esc_attr_e('Chat History', 'forumax-pro'); ?>">
                        <?php esc_html_e('Chat History', 'forumax-pro'); ?>
                    </a>
                </span>
            </li>
        </ul>
        <?php
    }

    /**
     * Forumax notification content in author page
     */
    public function notification_content()
    {

        if (get_current_user_id() !== bbp_get_displayed_user_field('ID')) {
            return;
        }

        // Use a safe check for the GET parameter
        $notification = isset($_GET['bbpc-notification']) ? $_GET['bbpc-notification'] : '';

        if (true == $notification) {
            $current_theme = wp_get_theme();
            ?>
            <div class="notification-wrapper <?php echo esc_attr($current_theme->get('Name')); ?>">
                <?php
                if (!is_user_logged_in()) {
                    esc_html_e('You must login to view your notifications', 'forumax-pro');
                } else {
                    echo wp_kses_post(bbpc_notification_render());
                }
                ?>
            </div>

            <script>
                jQuery(document).ready(function ($) {

                    var notificationWrapper = $('.notification-wrapper');
                    var userBody = $('#bbp-user-body,.bbp-user-body');

                    userBody.append(notificationWrapper);
                    userBody.children('div').not('.notification-wrapper').remove();

                    setTimeout(function () {
                        notificationWrapper.show();
                        $('.bbp-user-notification-link').addClass('current');
                    }, 500);

                    $('.bbp-user-profile-link').parent().removeClass('current');
                });        
            </script>

        <?php
        }
    }

    /**
     * Save mention meta data for replies
     */
    function save_notification_mention_meta($reply_id, $topic_id, $forum_id, $anonymous_data, $reply_author, $is_edit, $reply_to)
    {
        $reply_content = bbp_get_reply_content($reply_id);
        $autoapprove = (function_exists('forumax_get_opt') && function_exists('forumax_is_premium')) ? forumax_get_opt('is_auto_approval_replies') : 0;
        $is_attachment = $autoapprove === '1' ? forumax_get_opt('is_attachment_replies') : 0;

        if (preg_match('/<img[^>]+src=/', $reply_content)) {
            $autoapprove = (int) $is_attachment;
        }

        if (1 == $autoapprove) {
            wp_update_post([
                'ID' => $reply_id,
                'post_status' => 'publish'
            ]);
            bbpc_send_mention_emails_once($reply_id);
        } else {
            wp_update_post([
                'ID' => $reply_id,
                'post_status' => 'pending'
            ]);
            set_transient('bbpc_reply_pending_notice_' . get_current_user_id(), $reply_id, 30);
        }

        // Look for @username mentions
        if (preg_match_all('/@([A-Za-z0-9_\-]+)/', $reply_content, $matches)) {
            $mentioned_users = [];
            foreach ($matches[1] as $username) {
                $user = get_user_by('login', $username);
                if ($user) {
                    $mentioned_users[] = $user->ID;
                }
            }
            if (!empty($mentioned_users)) {
                update_post_meta($reply_id, '_mentioned_users', $mentioned_users);
            }
        }

        // Send email immediately if published
        if ('publish' === get_post_status($reply_id)) {
            bbpc_send_mention_emails_once($reply_id);
        }
    }

    /**
     * Render reply timeline navigation
     */
    public function render_reply_timeline() {
        // Pro feature enabled check
        if ( ! forumax_get_opt( 'reply_timeline_enabled' ) ) {
            return;
        }

        // Don't show on user profile pages
        if ( function_exists( 'bbp_is_single_user' ) && bbp_is_single_user() ) {
            return;
        }

        // Only on single topic page (not topic archives)
        if ( ! function_exists( 'bbp_is_single_topic' ) || ! bbp_is_single_topic() ) {
            return;
        }

        $topic_id    = get_the_ID();
        $reply_count = bbp_get_topic_reply_count( $topic_id );

        // Query all replies for this topic to get their dates
        $replies_query = new \WP_Query( [
            'post_type'      => bbp_get_reply_post_type(),
            'post_parent'    => $topic_id,
            'posts_per_page' => -1,
            'post_status'    => 'publish',
            'orderby'        => 'date',
            'order'          => 'ASC',
            'fields'         => 'ids',
        ] );

        $reply_dates = [];
        $start_date  = '';
        $end_date    = '';

        if ( $replies_query->have_posts() ) {
            $reply_ids = $replies_query->posts;

            foreach ( $reply_ids as $index => $reply_id ) {
                $post_date     = get_post_field( 'post_date', $reply_id );
                $timestamp     = strtotime( $post_date );
                $formatted     = date_i18n( 'M j, Y', $timestamp );
                $short_date    = date_i18n( 'M j', $timestamp );

                $reply_dates[] = [
                    'id'         => $reply_id,
                    'date'       => $formatted,
                    'short_date' => $short_date,
                    'index'      => $index,
                ];

                // Set start and end dates
                if ( 0 === $index ) {
                    $start_date = $short_date;
                }
                $end_date = $short_date;
            }
        }

        wp_reset_postdata();

        wp_enqueue_style( 'bbpc-pro-frontend' );
        wp_enqueue_script( 'bbpc-pro-frontend' );
        ?>

        <div class="frmx-timeline-marker"
            data-topic-id="<?php echo esc_attr( $topic_id ); ?>"
            data-reply-count="<?php echo esc_attr( $reply_count ); ?>"
            data-start-date="<?php echo esc_attr( $start_date ); ?>"
            data-end-date="<?php echo esc_attr( $end_date ); ?>"
            data-reply-dates="<?php echo esc_attr( wp_json_encode( $reply_dates ) ); ?>"
            hidden></div>
        <?php
    }

}
