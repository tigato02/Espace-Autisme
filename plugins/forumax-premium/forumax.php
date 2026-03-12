<?php

/**
 * Plugin Name: Forumax Pro (Premium)
 * Description: Power-up the Forumax plugin with advanced controls and features
 * Plugin URI: https://forumax.spider-themes.net/
 * Author: spider-themes
 * Author URI: http://spider-themes.net/
 * Text Domain: forumax-pro
 * Version: 2.2.1
 * Update URI: https://api.freemius.com
 * License: GPL2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */
if ( !defined( 'ABSPATH' ) ) {
    exit;
}
/**
 * Check if Forumax (bbp-core) plugin is active
 * Forumax Pro requires the base Forumax plugin to function
 */
function forumax_pro_check_dependencies() {
    // Check if Forumax class exists (bbp-core is active)
    if ( !class_exists( 'Forumax' ) ) {
        // Deactivate this plugin
        deactivate_plugins( plugin_basename( __FILE__ ) );
        // Show error message
        add_action( 'admin_notices', 'forumax_pro_dependency_notice' );
        // Prevent the plugin from loading further
        return false;
    }
    return true;
}

/**
 * Display admin notice when Forumax (bbp-core) is not active
 */
function forumax_pro_dependency_notice() {
    ?>
	<div class="notice notice-error">
		<p>
			<strong><?php 
    esc_html_e( 'Forumax Pro', 'forumax-pro' );
    ?></strong>
			<?php 
    esc_html_e( ' requires the ', 'forumax-pro' );
    ?>
			<strong><?php 
    esc_html_e( 'Forumax', 'forumax-pro' );
    ?></strong>
			<?php 
    esc_html_e( ' plugin to be installed and activated.', 'forumax-pro' );
    ?>
		</p>
		<p>
			<?php 
    esc_html_e( 'Please install and activate Forumax first, then try activating Forumax Pro again.', 'forumax-pro' );
    ?>
		</p>
	</div>
	<?php 
    // Remove the "Plugin activated" notice if it exists
    if ( isset( $_GET['activate'] ) ) {
        unset($_GET['activate']);
    }
}

// Run dependency check before loading the plugin
add_action( 'plugins_loaded', 'forumax_pro_check_dependencies', 1 );
// Also check on activation
register_activation_hook( __FILE__, function () {
    if ( !class_exists( 'Forumax' ) ) {
        // Deactivate immediately
        deactivate_plugins( plugin_basename( __FILE__ ) );
        // Show error and exit
        wp_die( '<h1>' . esc_html__( 'Forumax Plugin Required', 'forumax-pro' ) . '</h1>' . '<p>' . esc_html__( 'Forumax Pro requires the Forumax plugin to be installed and activated.', 'forumax-pro' ) . '</p>' . '<p>' . esc_html__( 'Please install and activate Forumax first, then try activating Forumax Pro again.', 'forumax-pro' ) . '</p>', esc_html__( 'Plugin Dependency Error', 'forumax-pro' ), array(
            'back_link' => true,
        ) );
    }
} );
if ( !function_exists( 'bc_fs' ) ) {
    // Create a helper function for easy SDK access.
    function bc_fs() {
        global $bc_fs;
        if ( !isset( $bc_fs ) ) {
            // Include Freemius SDK.
            require_once dirname( __FILE__ ) . '/vendor/fs/start.php';
            $bc_fs = fs_dynamic_init( [
                'id'                => '10864',
                'slug'              => 'forumax',
                'type'              => 'plugin',
                'public_key'        => 'pk_41277ad11125f6e2a1b4e66f40164',
                'is_premium'        => true,
                'is_premium_only'   => false,
                'has_addons'        => false,
                'has_paid_plans'    => true,
                'wp_org_gatekeeper' => 'OA7#BoRiBNqdf52FvzEf!!074aRLPs8fspif$7K1#4u4Csys1fQlCecVcUTOs2mcpeVHi#C2j9d09fOTvbC0HloPT7fFee5WdS3G',
                'trial'             => [
                    'days'               => 14,
                    'is_require_payment' => true,
                ],
                'menu'              => [
                    'slug'       => 'forumax',
                    'first-path' => 'plugins.php',
                    'contact'    => false,
                    'support'    => false,
                ],
                'is_live'           => true,
            ] );
        }
        return $bc_fs;
    }

    // Init Freemius.
    bc_fs()->add_filter( 'deactivate_on_activation', '__return_false' );
    // Signal that SDK was initiated.
    do_action( 'bc_fs_loaded' );
}
// Disable CSF customizer integration to prevent memory issues
add_filter( 'csf_bbp_core_settings_args', function ( $args ) {
    $args['show_in_customizer'] = false;
    return $args;
} );
if ( !class_exists( 'Forumax_Pro' ) ) {
    require_once __DIR__ . '/vendor/autoload.php';
    /**
     * Class BBPCOREPRO
     */
    class Forumax_Pro {
        /**
         * BbpcorePro Version
         *
         * Holds the version of the plugin.
         *
         * @var string The plugin version.
         */
        const version = '2.2.1';

        /**
         * Constructor.
         *
         * Initialize the Bbpcore plugin
         *
         * @access public
         */
        public function __construct() {
            $this->define_constants();
            $this->core_includes();
            register_activation_hook( __FILE__, [$this, 'activate'] );
            add_action( 'plugins_loaded', [$this, 'init_plugin'] );
            add_action( 'elementor/editor/before_enqueue_scripts', [$this, 'enqueue_elementor_editor_styles'] );
        }

        public function enqueue_elementor_editor_styles() {
            wp_enqueue_style( 'bbp_single_widgets', BBPCPRO_ASSETS . '/css/elementor-editor.css' );
        }

        /**
         * Include Files
         *
         * Load core files required to run the plugin.
         *
         * @access public
         */
        public function core_includes() {
            require_once __DIR__ . '/includes/functions.php';
            require_once __DIR__ . '/includes/shortcodes/shortcodes.php';
            include_once ABSPATH . 'wp-admin/includes/plugin.php';
            require_once __DIR__ . '/includes/notices.php';
            require_once __DIR__ . '/includes/Blocks/Register.php';
            // Include Social Login system
            require_once __DIR__ . '/includes/sociallogin/SocialLogin.php';
        }

        /**
         * Define constants
         */
        public function define_constants() {
            define( 'BBPCPRO_VERSION', self::version );
            define( 'BBPCPRO_FILE', __FILE__ );
            define( 'BBPCPRO_PATH', __DIR__ );
            define( 'BBPCPRO_URL', plugins_url( '', BBPCPRO_FILE ) );
            define( 'BBPCPRO_ASSETS', BBPCPRO_URL . '/assets' );
            define( 'BBPCPRO_CSS', BBPCPRO_URL . '/assets/css' );
            define( 'BBPCPRO_JS', BBPCPRO_URL . '/assets/js' );
            define( 'BBPCPRO_FRONT_CSS', BBPCPRO_URL . '/assets/css/frontend' );
            define( 'BBPCPRO_IMG', BBPCPRO_URL . '/assets/images' );
            define( 'BBPCPRO_VEND', BBPCPRO_URL . '/assets/vendors' );
        }

        /**
         * Initializes a singleton instances
         *
         * @return void
         */
        public static function init() {
            static $instance = false;
            if ( !$instance ) {
                $instance = new self();
            }
            return $instance;
        }

        /**
         * Initializes the plugin
         *
         * @return void
         */
        public function init_plugin() {
            new Forumax_Pro\Blocks\Register();
            // Initialize Social Login
            \Forumax_Pro\SocialLogin\SocialLogin::get_instance();
            if ( is_admin() ) {
                new Forumax_Pro\Admin\Admin_Actions();
                new Forumax_Pro\Admin\Notifications();
                // Initialize Analytics (available for all, gated by plan in render)
                require_once __DIR__ . '/includes/Admin/Analytics.php';
                new Forumax_Pro\Admin\Analytics();
                // AJAX requests count as admin, but we need Emoji Handler for reaction handling
                if ( wp_doing_ajax() && function_exists( 'forumax_is_promax' ) && forumax_is_promax() ) {
                    require_once __DIR__ . '/includes/Frontend/Emoji_Handler.php';
                    new Forumax_Pro\Frontend\Emoji_Handler();
                    // Initialize RealTimeAlerts Actions for AJAX
                    require_once __DIR__ . '/includes/RealTimeAlerts/RealTimeAlerts_Actions.php';
                    new \Forumax_Pro\RealTimeAlerts\RealTimeAlerts_Actions();
                }
                // Initialize AJAX Reply handler (Promax only).
                if ( wp_doing_ajax() && function_exists( 'forumax_is_promax' ) && forumax_is_promax() ) {
                    require_once __DIR__ . '/includes/Frontend/Ajax_Reply.php';
                    new Forumax_Pro\Frontend\Ajax_Reply();
                    // Load Frontend_Actions during AJAX so that hooks for
                    // auto-approval, notifications, and @mentions fire correctly.
                    new Forumax_Pro\Frontend\Frontend_Actions();
                }
            } else {
                new Forumax_Pro\Frontend\Frontend_Actions();
                new Forumax_Pro\Frontend\Assets();
                if ( function_exists( 'forumax_is_promax' ) && forumax_is_promax() ) {
                    require_once __DIR__ . '/includes/Frontend/Emoji_Handler.php';
                    new Forumax_Pro\Frontend\Emoji_Handler();
                    // Initialize RealTimeAlerts Actions for frontend
                    require_once __DIR__ . '/includes/RealTimeAlerts/RealTimeAlerts_Actions.php';
                    new \Forumax_Pro\RealTimeAlerts\RealTimeAlerts_Actions();
                }
            }
            // Initialize Chat System
            if ( function_exists( 'forumax_is_promax' ) && forumax_is_promax() ) {
                require_once __DIR__ . '/includes/Chat/Chat.php';
                \Forumax_Pro\Chat\Chat::instance();
            }
            // Elementor Block & Page Template Library
            if ( did_action( 'elementor/loaded' ) ) {
                require_once __DIR__ . '/includes/template_library/Template_Library.php';
                new Forumax_Pro\inc\template_library\Template_Library();
            }
            // Hooks for Media Library Restrictions and Uploads
            add_action( 'wp_ajax_bbp_eib_upload', [$this, 'handle_eib_upload'] );
            add_filter(
                'user_has_cap',
                [$this, 'grant_upload_caps'],
                10,
                4
            );
            add_action( 'admin_menu', [$this, 'restrict_media_library'] );
            add_action( 'admin_init', [$this, 'block_media_access'] );
            add_action( 'pre_get_posts', [$this, 'filter_media_library'] );
        }

        /**
         * Do stuff upon plugin activation
         */
        public function activate() {
            //Insert the installation time into the database
            $installed = get_option( 'BbpCorePro_installed' );
            if ( !$installed ) {
                update_option( 'BbpCorePro_installed', time() );
            }
            update_option( 'BbpCorePro_version', 'BBPCPRO_VERSION' );
        }

        /**
         * Handle file upload via AJAX
         */
        public function handle_eib_upload() {
            check_ajax_referer( 'forumax-nonce', 'nonce' );
            if ( !current_user_can( 'upload_files' ) ) {
                wp_send_json_error( [
                    'message' => esc_html__( 'Permission denied', 'forumax-pro' ),
                ] );
            }
            if ( empty( $_FILES['file'] ) ) {
                wp_send_json_error( [
                    'message' => esc_html__( 'No file provided', 'forumax-pro' ),
                ] );
            }
            $file = $_FILES['file'];
            // Check allowed MIME types
            $allowed = [
                'image/jpeg',
                'image/png',
                'image/jpg',
                'image/webp'
            ];
            if ( !in_array( $file['type'], $allowed, true ) ) {
                wp_send_json_error( [
                    'message' => esc_html__( 'Invalid file type. Only JPG, JPEG, PNG, WEBP allowed.', 'forumax-pro' ),
                ] );
            }
            require_once ABSPATH . 'wp-admin/includes/file.php';
            $overrides = [
                'test_form' => false,
            ];
            $movefile = wp_handle_upload( $file, $overrides );
            if ( $movefile && !isset( $movefile['error'] ) ) {
                wp_send_json_success( [
                    'url' => $movefile['url'],
                ] );
            } else {
                $error_message = ( isset( $movefile['error'] ) ? $movefile['error'] : esc_html__( 'Upload failed', 'forumax-pro' ) );
                wp_send_json_error( [
                    'message' => $error_message,
                ] );
            }
        }

        /**
         * Grant or revoke upload_files capability based on bbp_core_settings
         *
         * @param array   $allcaps All the capabilities of the user.
         * @param array   $caps    Primitive capabilities.
         * @param array   $args    Arguments.
         * @param WP_User $user    The user object.
         * @return array
         */
        public function grant_upload_caps(
            $allcaps,
            $caps,
            $args,
            $user
        ) {
            if ( !in_array( 'upload_files', $caps, true ) ) {
                return $allcaps;
            }
            // If the user already has upload_files capability (e.g. Administrator, Editor, Author),
            // do not revoke it. Only grant for bbPress roles that don't already have it.
            if ( !empty( $allcaps['upload_files'] ) ) {
                return $allcaps;
            }
            static $cache = [];
            $user_id = $user->ID;
            if ( isset( $cache[$user_id] ) ) {
                if ( $cache[$user_id] ) {
                    $allcaps['upload_files'] = true;
                }
                return $allcaps;
            }
            static $opt = null;
            if ( null === $opt ) {
                $opt = get_option( 'bbp_core_settings' );
            }
            if ( empty( $opt['users_can_upload'] ) ) {
                $cache[$user_id] = false;
                return $allcaps;
            }
            // bbPress roles mapping
            $roles_map = [
                'bbp_keymaster'   => 'keymaster',
                'bbp_moderator'   => 'moderator',
                'bbp_participant' => 'participant',
                'bbp_spectator'   => 'spectator',
                'bbp_blocked'     => 'blocked',
            ];
            $grant = false;
            foreach ( $roles_map as $wp_role => $bbp_role ) {
                if ( in_array( $bbp_role, $opt['users_can_upload'], true ) && in_array( $wp_role, $user->roles, true ) ) {
                    $grant = true;
                    break;
                }
            }
            if ( $grant ) {
                $allcaps['upload_files'] = true;
            }
            $cache[$user_id] = $grant;
            return $allcaps;
        }

        /**
         * Remove Media Library menu for non-admin roles
         */
        public function restrict_media_library() {
            if ( (current_user_can( 'bbp_participant' ) || current_user_can( 'subscriber' )) && !current_user_can( 'manage_options' ) ) {
                remove_menu_page( 'upload.php' );
                // Removes "Media" from sidebar
            }
        }

        /**
         * Block direct access to Media Library page
         */
        public function block_media_access() {
            global $pagenow;
            if ( 'upload.php' === $pagenow && (current_user_can( 'bbp_participant' ) || current_user_can( 'subscriber' )) && !current_user_can( 'manage_options' ) ) {
                wp_redirect( admin_url() );
                exit;
            }
        }

        /**
         * Restrict media modal/library to only user’s own uploads
         *
         * @param WP_Query $query The query object.
         */
        public function filter_media_library( $query ) {
            // Applies only in admin + media queries
            if ( is_admin() && 'attachment' === $query->get( 'post_type' ) && !current_user_can( 'manage_options' ) ) {
                $query->set( 'author', get_current_user_id() );
            }
        }

    }

}
/**
 * @return BBPCore|false
 */
if ( !function_exists( 'bbpcorepro' ) ) {
    /**
     * Load bbpcore
     *
     * Main instance of bbpcore
     *
     */
    function bbpcorepro() {
        // Only initialize if dependency check passed
        if ( class_exists( 'Forumax' ) ) {
            return Forumax_Pro::init();
        }
        return false;
    }

    /**
     * Kick of the plugin
     * Only if Forumax (bbp-core) is active
     */
    if ( class_exists( 'Forumax' ) ) {
        bbpcorepro();
    }
}