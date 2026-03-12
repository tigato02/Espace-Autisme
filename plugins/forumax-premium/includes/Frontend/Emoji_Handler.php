<?php
namespace Forumax_Pro\Frontend;

class Emoji_Handler
{
    /**
     * Static flag to prevent duplicate hooks when multiple instances are created
     *
     * @var bool
     */
    private static $hooks_added = false;

    public function __construct()
    {
        // Only add hooks once to prevent duplicate reactions
        if ( self::$hooks_added ) {
            return;
        }
        self::$hooks_added = true;

        add_action('wp_enqueue_scripts', [$this, 'enqueue_scripts']);

        // 1. Add reactions logic
        // Note: Topic reactions are rendered inside Frontend_Actions::same_topic_voting_button()
        // to display inside the bahire wrapper div
        if (function_exists('forumax_get_opt')) {
            if (forumax_get_opt('replies_react_voting') == true) {
                add_action('bbp_theme_after_reply_content', [$this, 'render_reactions'], 99);
            }
        }

        // Ajax for reactions
        add_action('wp_ajax_forumax_pro_reaction', [$this, 'handle_reaction']);
        add_action('wp_ajax_nopriv_forumax_pro_reaction', [$this, 'handle_reaction']);
    }

    public function enqueue_scripts()
    {
        // Only load on bbPress pages
        if ( ! function_exists( 'is_bbpress' ) || ! is_bbpress() ) {
            return;
        }

        // Use BBPCPRO constants as defined in the main plugin file
        wp_enqueue_style('forumax-emoji-css', BBPCPRO_CSS . '/emoji.css', [], BBPCPRO_VERSION);
        wp_enqueue_script('forumax-emoji-js', BBPCPRO_JS . '/emoji-picker.js', ['jquery'], BBPCPRO_VERSION, true);

        wp_localize_script('forumax-emoji-js', 'forumax_emoji', [
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('forumax_emoji_nonce'),
            'is_user_logged_in' => is_user_logged_in(),
            'default_react_label' => __('React', 'forumax-pro'),
            'reaction_types' => $this->get_reaction_types(),
        ]);
    }

    /**
     * Get all reaction types (defaults + custom)
     * 
     * @return array
     */
    public function get_reaction_types()
    {
        static $cache = null;

        if ( $cache !== null ) {
            return $cache;
        }

        $default_reactions = [
            'like' => ['icon' => '👍', 'label' => __('Like', 'forumax-pro')],
            'dislike' => ['icon' => '👎', 'label' => __('Dislike', 'forumax-pro')],
            'love' => ['icon' => '❤️', 'label' => __('Love', 'forumax-pro')],
            'haha' => ['icon' => '😂', 'label' => __('Haha', 'forumax-pro')],
            'wow' => ['icon' => '😮', 'label' => __('Wow', 'forumax-pro')],
            'sad' => ['icon' => '😢', 'label' => __('Sad', 'forumax-pro')],
            'angry' => ['icon' => '😡', 'label' => __('Angry', 'forumax-pro')]
        ];

        if (function_exists('forumax_get_opt')) {
            $settings_reactions = forumax_get_opt('reactions', []);
            if (!empty($settings_reactions) && is_array($settings_reactions)) {
                $reaction_types = [];
                foreach ($settings_reactions as $item) {
                    if (!empty($item['icon']) && !empty($item['label'])) {
                        $slug = sanitize_title($item['label']);
                        if (empty($slug)) {
                            $slug = 'reaction-' . crc32($item['label']);
                        }
                        $reaction_types[$slug] = [
                            'icon' => $item['icon'],
                            'label' => $item['label']
                        ];
                    }
                }
                // Return settings-based reactions if not empty
                if (!empty($reaction_types)) {
                    $cache = $reaction_types;
                    return $cache;
                }
            }
        }

        $cache = $default_reactions;
        return $cache;
    }

    public function render_reactions()
    {

        $post_id = get_the_ID();

        // Ensure we get the correct ID inside loops (Topic vs Reply)
        if (function_exists('bbp_get_reply_id') && bbp_is_reply($post_id)) {
            $post_id = bbp_get_reply_id();
        } elseif (function_exists('bbp_get_topic_id') && bbp_is_topic($post_id)) {
            $post_id = bbp_get_topic_id();
        }

        $label_text = __('React', 'forumax-pro');
        $post_type = get_post_type($post_id);

        if (function_exists('forumax_get_opt')) {
            if ('reply' === $post_type) {
                $label_text = forumax_get_opt('replies_react_label', __('React', 'forumax-pro'));
            } elseif ('topic' === $post_type) {
                $label_text = forumax_get_opt('topics_react_label', __('React', 'forumax-pro'));
            }

            // Final fallback if everything else fails or it's another post type
            if (empty($label_text) || $label_text === __('React', 'forumax-pro')) {
                // Try fetching by current filter as a last resort
                if ('bbp_theme_after_reply_content' === current_filter()) {
                    $label_text = forumax_get_opt('replies_react_label', __('React', 'forumax-pro'));
                } elseif ('bbp_theme_after_topic_content' === current_filter()) {
                    $label_text = forumax_get_opt('topics_react_label', __('React', 'forumax-pro'));
                }
            }
        }

        if (empty($label_text)) {
            $label_text = __('React', 'forumax-pro');
        }

        $reactions = get_post_meta($post_id, '_forumax_reactions', true) ?: [];
        $current_user_id = get_current_user_id();
        $user_reaction = '';

        if (is_user_logged_in()) {
            $user_reaction = get_post_meta($post_id, '_forumax_user_reaction_' . $current_user_id, true);
        } else {
            $cookie_name = 'forumax_reaction_' . $post_id;
            $user_reaction = isset($_COOKIE[$cookie_name]) ? $_COOKIE[$cookie_name] : '';
        }

        // Reaction types (defaults + custom)
        $reaction_types = $this->get_reaction_types();
        $total_count = array_sum($reactions);
        $user_reaction_data = isset($reaction_types[$user_reaction]) ? $reaction_types[$user_reaction] : null;
        ?>
        <div class="forumax-reactions-wrapper" data-post-id="<?php echo esc_attr($post_id); ?>">
            <!-- Inline reaction counts -->
            <div class="forumax-reactions-display">
                <?php foreach ($reactions as $key => $count): ?>
                    <?php if (isset($reaction_types[$key]) && $count > 0): ?>
                        <span class="reaction-count-item" data-reaction="<?php echo esc_attr($key); ?>">
                            <?php echo esc_html($reaction_types[$key]['icon']); ?>
                            <span class="count"><?php echo esc_html($count); ?></span>
                        </span>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>

            <div class="forumax-react-btn-group">
                <button type="button"
                    class="forumax-main-react-btn"
                    data-user-reaction="<?php echo esc_attr($user_reaction); ?>">

                    <span class="react-icon">
                        <?php echo $user_reaction_data ? esc_html($user_reaction_data['icon']) : '👍'; ?>
                    </span>

                    <?php if ($total_count > 0): ?>
                        <span class="forumax-total-reacts-count">
                            <?php echo esc_html($total_count); ?>
                        </span>
                    <?php endif; ?>

                </button>

                <div class="forumax-reaction-popup">
                    <?php foreach ($reaction_types as $key => $data): ?>
                        <button type="button"
                            class="forumax-reaction-option <?php echo ($user_reaction === $key) ? 'active' : ''; ?>"
                            data-reaction="<?php echo esc_attr($key); ?>"
                            title="<?php echo esc_attr($data['label']); ?>">
                            <?php echo esc_html($data['icon']); ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php
    }

    public function handle_reaction() {
        // Check nonce first
        if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'forumax_emoji_nonce')) {
            wp_send_json_error('Invalid nonce');
        }

        if (!function_exists('forumax_is_premium') || !forumax_is_premium()) {
            wp_send_json_error('Promax required');
        }

        $post_id = intval($_POST['post_id']);
        $new_reaction = sanitize_text_field($_POST['reaction']);
        $current_user_id = get_current_user_id();

        $prev_reaction = '';

        if (is_user_logged_in()) {
            $prev_reaction = get_post_meta($post_id, '_forumax_user_reaction_' . $current_user_id, true);
        } else {
            $cookie_name = 'forumax_reaction_' . $post_id;
            if (isset($_COOKIE[$cookie_name])) {
                $prev_reaction = $_COOKIE[$cookie_name];
            }
        }

        $reactions = get_post_meta($post_id, '_forumax_reactions', true) ?: [];

        if ($prev_reaction === $new_reaction) {
            // Toggle off
            if (isset($reactions[$prev_reaction])) {
                $reactions[$prev_reaction] = max(0, $reactions[$prev_reaction] - 1);
            }
            $current_reaction = ''; // Removed
        } else {
            // Change or Add
            if ($prev_reaction && isset($reactions[$prev_reaction])) {
                $reactions[$prev_reaction] = max(0, $reactions[$prev_reaction] - 1);
            }
            if (!isset($reactions[$new_reaction])) {
                $reactions[$new_reaction] = 0;
            }
            $reactions[$new_reaction]++;
            $current_reaction = $new_reaction;
        }

        // Cleanup empty counts
        foreach ($reactions as $k => $v) {
            if ($v <= 0) {
                unset($reactions[$k]);
            }
        }

        update_post_meta($post_id, '_forumax_reactions', $reactions);

        if (is_user_logged_in()) {
            if ($current_reaction) {
                update_post_meta($post_id, '_forumax_user_reaction_' . $current_user_id, $current_reaction);
            } else {
                delete_post_meta($post_id, '_forumax_user_reaction_' . $current_user_id);
            }
        }

        wp_send_json_success([
            'reactions' => $reactions,
            'user_reaction' => $current_reaction
        ]);
    }
}
