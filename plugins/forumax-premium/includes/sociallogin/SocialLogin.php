<?php
namespace Forumax_Pro\SocialLogin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Forumax_Pro\SocialLogin\SocialLogin' ) ) {

	/**
	 * Main Social Login Class
	 */
	class SocialLogin {

		/**
		 * Instance of this class
		 *
		 * @var SocialLogin
		 */
		private static $instance = null;

		/**
		 * Supported providers
		 *
		 * @var array
		 */
		private $providers = array(
			'google'   => 'Google',
			'facebook' => 'Facebook',
			'twitter'  => 'X',
		);

		/**
		 * Get instance of this class
		 *
		 * @return SocialLogin
		 */
		public static function get_instance() {
			if ( null === self::$instance ) {
				self::$instance = new self();
			}
			return self::$instance;
		}

		/**
		 * Constructor
		 */
		private function __construct() {
			$this->init();
		}

		/**
		 * Initialize the social login system
		 */
		private function init() {
			// Check if social login is enabled
			if ( ! $this->is_enabled() ) {
				return;
			}

			// Load required files
			$this->load_dependencies();

			// Initialize hooks
			$this->init_hooks();
		}

		/**
		 * Load required files
		 */
		private function load_dependencies() {
			require_once __DIR__ . '/providers/class-google-provider.php';
			require_once __DIR__ . '/providers/class-facebook-provider.php';
			require_once __DIR__ . '/providers/class-twitter-provider.php';
		}

		/**
		 * Initialize hooks
		 */
		private function init_hooks() {
			$this->init_providers();
			\add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_scripts' ) );
			\add_action( 'login_form', array( $this, 'add_social_buttons' ) );
			\add_action( 'forumax_login_form_social_buttons', array( $this, 'add_social_buttons' ) );

			// AJAX handlers
			\add_action( 'wp_ajax_social_login', array( $this, 'handle_social_login' ) );
			\add_action( 'wp_ajax_nopriv_social_login', array( $this, 'handle_social_login' ) );
		}

		/**
		 * Check if social login is enabled globally and at least one provider is active
		 *
		 * @return bool
		 */
		private function is_enabled() {
			// Check license
			if ( ! \function_exists( 'forumax_is_promax' ) || ! \forumax_is_promax() ) {
				return false;
			}

			// Check global enablement
			if ( ! \function_exists( 'forumax_get_opt' ) || ! \forumax_get_opt( 'social_login_enabled' ) ) {
				return false;
			}

			// Check if at least one provider is enabled
			return $this->is_any_provider_enabled();
		}

		/**
		 * Check if any social provider is enabled
		 *
		 * @return bool
		 */
		private function is_any_provider_enabled() {
			foreach ( $this->providers as $key => $name ) {
				if ( $this->is_provider_enabled( $key ) ) {
					return true;
				}
			}
			return false;
		}

		/**
		 * Check if a specific provider is enabled
		 *
		 * @param string $key Provider key (google, facebook, twitter)
		 * @return bool
		 */
		private function is_provider_enabled( $key ) {
			if ( ! \function_exists( 'forumax_get_opt' ) ) {
				return false;
			}

			$p_enabled = \forumax_get_opt( 'social_login_' . $key . '_enabled' );

			// Check nested fieldset if not found at top level
			if ( ! $p_enabled ) {
				$fieldset = \forumax_get_opt( 'social_login_' . $key );
				if ( is_array( $fieldset ) && isset( $fieldset[ 'social_login_' . $key . '_enabled' ] ) ) {
					$p_enabled = $fieldset[ 'social_login_' . $key . '_enabled' ];
				}
			}

			return (bool) $p_enabled;
		}

		/**
		 * Initialize social providers
		 */
		public function init_providers() {
			$providers_to_init = array();

			foreach ( $this->providers as $key => $name ) {
				if ( $this->is_provider_enabled( $key ) ) {
					$providers_to_init[ $key ] = $name;
				}
			}

			// Initialize enabled providers
			foreach ( $providers_to_init as $key => $name ) {
				$class_name = 'Forumax_Pro\\SocialLogin\\Providers\\' . \ucfirst( $key ) . '_Provider';
				if ( \class_exists( $class_name ) ) {
					$provider = new $class_name();
					$provider->init();
				}
			}
		}

		/**
		 * Enqueue scripts and styles
		 */
		public function enqueue_scripts() {
			if ( ! $this->is_login_page() ) {
				return;
			}

			\wp_enqueue_style( 'frmx-social-login', BBPCPRO_ASSETS . '/css/social-login.css', array(), BBPCPRO_VERSION );

			\wp_enqueue_script( 'frmx-social-login', BBPCPRO_ASSETS . '/js/social-login.js', array( 'jquery' ), BBPCPRO_VERSION, true );

			\wp_localize_script( 'frmx-social-login', 'frmx_social_login', array(
				'ajax_url' => \admin_url( 'admin-ajax.php' ),
				'nonce'    => \wp_create_nonce( 'social_login_nonce' ),
				'i18n'     => array(
					'error_generic' => \esc_html__( 'Something went wrong. Please try again.', 'forumax-pro' ),
				),
			) );
		}

		/**
		 * Check if current page is a login page
		 *
		 * @return bool
		 */
		private function is_login_page() {
			return ( \function_exists('bbp_is_login') && \bbp_is_login() ) ||
				   \is_page_template( 'page-templates/login.php' ) ||
				   isset( $_GET['login'] ) ||
				   ( isset( $_POST['wp-submit'] ) && isset( $_POST['log'] ) ) ||
				   \doing_action( 'login_form' ) ||
				   \doing_action( 'forumax_login_form_social_buttons' ) ||
				   ( \function_exists( 'bbp_is_single_topic' ) && \bbp_is_single_topic() ) ||
				   ( \function_exists( 'bbp_is_forum_archive' ) && \bbp_is_forum_archive() ) ||
				   ( \function_exists( 'bbp_is_single_forum' ) && \bbp_is_single_forum() ) ||
				   ( \is_a( \get_post(), 'WP_Post' ) && \has_shortcode( \get_post()->post_content, 'forumax_login_form' ) );
			}

		/**
		 * Add social login buttons to login form
		 */
		public function add_social_buttons() {
			if ( ! $this->is_enabled() ) {
				return;
			}

			$enabled_providers = array();
			foreach ( $this->providers as $key => $name ) {
				if ( $this->is_provider_enabled( $key ) ) {
					$enabled_providers[ $key ] = $name;
				}
			}

			if ( empty( $enabled_providers ) ) {
				return;
			}
			?>
			<div class="frmx-social-login">
				<div class="frmx-social-login-separator">
					<span><?php \esc_html_e( 'Or login with', 'forumax-pro' ); ?></span>
				</div>
				<div class="frmx-social-login-buttons">
					<?php foreach ( $enabled_providers as $key => $name ) : ?>
						<button type="button" class="frmx-social-login-btn frmx-social-login-<?php echo \esc_attr( $key ); ?>" data-provider="<?php echo \esc_attr( $key ); ?>" title="<?php echo \esc_attr( $name ); ?>">
							<span class="frmx-social-login-icon frmx-social-login-icon-<?php echo \esc_attr( $key ); ?>"></span>
						</button>
					<?php endforeach; ?>
				</div>
			</div>
			<?php
		}

		/**
		 * Handle social login AJAX request
		 */
		public function handle_social_login() {
			\check_ajax_referer( 'social_login_nonce', 'nonce' );

			$provider    = isset( $_POST['provider'] ) ? \sanitize_text_field( \wp_unslash( $_POST['provider'] ) ) : '';
			$redirect_to = isset( $_POST['redirect_to'] ) ? \esc_url_raw( \wp_unslash( $_POST['redirect_to'] ) ) : '';
			$is_popup    = isset( $_POST['is_popup'] ) ? (int) $_POST['is_popup'] : 0;

			if ( empty( $provider ) || ! \array_key_exists( $provider, $this->providers ) ) {
				\wp_send_json_error( array( 'message' => \esc_html__( 'Invalid provider', 'forumax-pro' ) ) );
			}

			$class_name = 'Forumax_Pro\\SocialLogin\\Providers\\' . \ucfirst( $provider ) . '_Provider';
			if ( ! \class_exists( $class_name ) ) {
				\wp_send_json_error( array( 'message' => \esc_html__( 'Provider not available', 'forumax-pro' ) ) );
			}

			$provider_instance = new $class_name();
			$result            = $provider_instance->authenticate( $redirect_to, $is_popup );

			if ( \is_wp_error( $result ) ) {
				\wp_send_json_error( array( 'message' => $result->get_error_message() ) );
			}

			\wp_send_json_success( array( 'redirect' => $result ) );
		}

		/**
		 * Get available providers
		 *
		 * @return array
		 */
		public function get_providers() {
			return $this->providers;
		}
	}
}
