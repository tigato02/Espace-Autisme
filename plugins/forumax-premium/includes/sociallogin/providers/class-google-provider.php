<?php
/**
 * Google Social Login Provider
 *
 * @package Forumax_Pro
 * @subpackage SocialLogin
 */

// Exit if accessed directly
namespace Forumax_Pro\SocialLogin\Providers;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Forumax_Pro\SocialLogin\Providers\Google_Provider' ) ) {

	/**
	 * Google Provider Class
	 */
	class Google_Provider {

		/**
		 * Provider name
		 *
		 * @var string
		 */
		private $provider_name = 'google';

		/**
		 * Initialize the provider
		 */
		public function init() {
			\add_action( 'init', array( $this, 'handle_callback' ) );
		}

		/**
		 * Authenticate user with Google
		 *
		 * @param string $redirect_to Optional redirect URL
		 * @param int    $is_popup    Optional popup flag
		 * @return string|\WP_Error Redirect URL on success, \WP_Error on failure
		 */
		public function authenticate( $redirect_to = '', $is_popup = 0 ) {
			$options = \get_option( 'bbp_core_settings', array() );

			$p_enabled = isset( $options['social_login_google_enabled'] ) ? $options['social_login_google_enabled'] : false;
			if ( ! $p_enabled && isset( $options['social_login_google'] ) && \is_array( $options['social_login_google'] ) ) {
				$p_enabled = isset( $options['social_login_google']['social_login_google_enabled'] ) ? $options['social_login_google']['social_login_google_enabled'] : false;
			}

			if ( ! $p_enabled ) {
				return new \WP_Error( 'google_disabled', \esc_html__( 'Google login is not enabled', 'forumax-pro' ) );
			}

			$credentials = $this->get_credentials();
			$client_id     = $credentials['client_id'];
			$client_secret = $credentials['client_secret'];

			if ( empty( $client_id ) || empty( $client_secret ) ) {
				return new \WP_Error( 'google_config_missing', \esc_html__( 'Google credentials are not configured', 'forumax-pro' ) );
			}

			// Build authorization URL
			$state = \wp_create_nonce( 'google_login_state' );
			if ( ! empty( $redirect_to ) || ! empty( $is_popup ) ) {
				$state .= ':' . \base64_encode( \json_encode( array(
					'redirect_to' => $redirect_to,
					'is_popup'    => $is_popup,
				) ) );
			}

			$auth_url = 'https://accounts.google.com/o/oauth2/v2/auth?' . \http_build_query( array(
				'client_id'     => $client_id,
				'redirect_uri'  => $this->get_redirect_uri(),
				'scope'         => 'openid email profile',
				'response_type' => 'code',
				'state'         => $state,
			) );

			return $auth_url;
		}

		/**
		 * Handle OAuth callback
		 */
		public function handle_callback() {
			if ( ! isset( $_GET['code'] ) || ! isset( $_GET['state'] ) || ! isset( $_GET['provider'] ) ) {
				return;
			}

			if ( $_GET['provider'] !== $this->provider_name ) {
				return;
			}

			$state_parts = \explode( ':', \sanitize_text_field( \wp_unslash( $_GET['state'] ) ) );
			$state_nonce = isset( $state_parts[0] ) ? $state_parts[0] : '';
			$state_data  = isset( $state_parts[1] ) ? \json_decode( \base64_decode( $state_parts[1] ), true ) : array();

			$redirect_to = isset( $state_data['redirect_to'] ) ? $state_data['redirect_to'] : '';
			$is_popup    = isset( $state_data['is_popup'] ) ? (int) $state_data['is_popup'] : 0;

			if ( ! \wp_verify_nonce( $state_nonce, 'google_login_state' ) ) {
				\wp_die( \esc_html__( 'Invalid state parameter', 'forumax-pro' ) );
			}

			$credentials   = $this->get_credentials();
			$client_id     = $credentials['client_id'];
			$client_secret = $credentials['client_secret'];

			// Exchange authorization code for access token
			$token_response = \wp_remote_post( 'https://oauth2.googleapis.com/token', array(
				'body' => array(
					'client_id'     => $client_id,
					'client_secret' => $client_secret,
					'code'          => \sanitize_text_field( \wp_unslash( $_GET['code'] ) ),
					'grant_type'    => 'authorization_code',
					'redirect_uri'  => $this->get_redirect_uri(),
				),
			) );

			if ( \is_wp_error( $token_response ) ) {
				\wp_die( \esc_html__( 'Failed to get access token', 'forumax-pro' ) );
			}

			$token_data = \json_decode( \wp_remote_retrieve_body( $token_response ), true );

			if ( isset( $token_data['error'] ) ) {
				\wp_die( \esc_html__( 'Token error: ', 'forumax-pro' ) . \esc_html( $token_data['error'] ) );
			}

			// Get user info
			$user_response = \wp_remote_get( 'https://www.googleapis.com/oauth2/v2/userinfo', array(
				'headers' => array(
					'Authorization' => 'Bearer ' . $token_data['access_token'],
				),
			) );

			if ( \is_wp_error( $user_response ) ) {
				\wp_die( \esc_html__( 'Failed to get user info', 'forumax-pro' ) );
			}

			$user_data = \json_decode( \wp_remote_retrieve_body( $user_response ), true );

			if ( ! isset( $user_data['email'] ) ) {
				\wp_die( \esc_html__( 'Email not provided by Google', 'forumax-pro' ) );
			}

			// Process user login/registration
			$this->process_user( $user_data, $redirect_to, $is_popup );
		}

		/**
		 * Process user data and login/register
		 *
		 * @param array  $user_data   User data from Google
		 * @param string $redirect_to Optional redirect URL
		 * @param int    $is_popup    Optional popup flag
		 */
		private function process_user( $user_data, $redirect_to = '', $is_popup = 0 ) {
			$email     = $user_data['email'];
			$name      = isset( $user_data['name'] ) ? $user_data['name'] : '';
			$google_id = $user_data['id'];

			// Check if user exists by email
			$user = \get_user_by( 'email', $email );

			if ( ! $user ) {
				// Check if user exists by Google ID
				$user = \get_users( array(
					'meta_key'   => 'google_user_id',
					'meta_value' => $google_id,
					'number'     => 1,
				) );

				$user = ! empty( $user ) ? $user[0] : false;
			}

			if ( ! $user ) {
				// Create new user
				$username = $this->generate_username( $email, $name );

				$user_id = \wp_create_user( $username, \wp_generate_password(), $email );

				if ( \is_wp_error( $user_id ) ) {
					\wp_die( \esc_html__( 'Failed to create user account', 'forumax-pro' ) );
				}

				$user = \get_user_by( 'id', $user_id );

				// Set display name
				\wp_update_user( array(
					'ID'           => $user_id,
					'display_name' => $name,
					'first_name'   => isset( $user_data['given_name'] ) ? $user_data['given_name'] : '',
					'last_name'    => isset( $user_data['family_name'] ) ? $user_data['family_name'] : '',
				) );

				// Store Google user ID
				\update_user_meta( $user_id, 'google_user_id', $google_id );
				\update_user_meta( $user_id, 'social_login_provider', 'google' );

			} else {
				// Update existing user meta
				\update_user_meta( $user->ID, 'google_user_id', $google_id );
				\update_user_meta( $user->ID, 'social_login_provider', 'google' );
			}

			// Log the user in
			\wp_set_auth_cookie( $user->ID, true );
			\wp_set_current_user( $user->ID );

			// Redirect to appropriate page
			$redirect_to = ! empty( $redirect_to ) ? \esc_url_raw( $redirect_to ) : \home_url();

			if ( $is_popup ) {
				?>
				<script type="text/javascript">
					if (window.opener) {
						window.opener.location.href = '<?php echo \esc_js( $redirect_to ); ?>';
						window.close();
					} else {
						window.location.href = '<?php echo \esc_js( $redirect_to ); ?>';
					}
				</script>
				<?php
				exit;
			}

			\wp_safe_redirect( $redirect_to );
			exit;
		}

		/**
		 * Get Google credentials from options
		 *
		 * @return array
		 */
		private function get_credentials() {
			$options = \get_option( 'bbp_core_settings', array() );

			$client_id     = isset( $options['social_login_google_client_id'] ) ? $options['social_login_google_client_id'] : '';
			$client_secret = isset( $options['social_login_google_client_secret'] ) ? $options['social_login_google_client_secret'] : '';

			if ( empty( $client_id ) && isset( $options['social_login_google'] ) && \is_array( $options['social_login_google'] ) ) {
				$client_id     = isset( $options['social_login_google']['social_login_google_client_id'] ) ? $options['social_login_google']['social_login_google_client_id'] : '';
				$client_secret = isset( $options['social_login_google']['social_login_google_client_secret'] ) ? $options['social_login_google']['social_login_google_client_secret'] : '';
			}

			return array(
				'client_id'     => $client_id,
				'client_secret' => $client_secret,
			);
		}

		/**
		 * Generate unique username
		 *
		 * @param string $email User email
		 * @param string $name  User name
		 * @return string
		 */
		private function generate_username( $email, $name ) {
			// Try to use name first
			$username = \sanitize_user( \str_replace( ' ', '', $name ), true );

			if ( ! \username_exists( $username ) ) {
				return $username;
			}

			// Fallback to email prefix
			$email_parts = \explode( '@', $email );
			$username    = $email_parts[0];

			if ( ! \username_exists( $username ) ) {
				return $username;
			}

			// Add numbers if needed
			$i = 1;
			while ( \username_exists( $username . $i ) ) {
				$i++;
			}

			return $username . $i;
		}

		/**
		 * Get redirect URI for OAuth
		 *
		 * @return string
		 */
		private function get_redirect_uri() {
			return \add_query_arg( array(
				'provider' => $this->provider_name,
			), \wp_login_url() );
		}
	}
}
