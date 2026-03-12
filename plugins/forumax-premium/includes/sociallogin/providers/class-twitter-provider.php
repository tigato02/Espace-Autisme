<?php
/**
 * Twitter Social Login Provider
 *
 * @package Forumax_Pro
 * @subpackage SocialLogin
 */

// Exit if accessed directly
namespace Forumax_Pro\SocialLogin\Providers;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Forumax_Pro\SocialLogin\Providers\Twitter_Provider' ) ) {

	/**
	 * Twitter Provider Class
	 */
	class Twitter_Provider {

		/**
		 * Provider name
		 *
		 * @var string
		 */
		private $provider_name = 'twitter';

		/**
		 * Initialize the provider
		 */
		public function init() {
			\add_action( 'init', array( $this, 'handle_callback' ) );
		}

		/**
		 * Authenticate user with Twitter
		 *
		 * @param string $redirect_to Optional redirect URL
		 * @param int    $is_popup    Optional popup flag
		 * @return string|\WP_Error Redirect URL on success, \WP_Error on failure
		 */
		public function authenticate( $redirect_to = '', $is_popup = 0 ) {
			$options = \get_option( 'bbp_core_settings', array() );

			$p_enabled = isset( $options['social_login_twitter_enabled'] ) ? $options['social_login_twitter_enabled'] : false;
			if ( ! $p_enabled && isset( $options['social_login_twitter'] ) && \is_array( $options['social_login_twitter'] ) ) {
				$p_enabled = isset( $options['social_login_twitter']['social_login_twitter_enabled'] ) ? $options['social_login_twitter']['social_login_twitter_enabled'] : false;
			}

			if ( ! $p_enabled ) {
				return new \WP_Error( 'twitter_disabled', \esc_html__( 'Twitter login is not enabled', 'forumax-pro' ) );
			}

			$credentials = $this->get_credentials();
			$api_key     = $credentials['api_key'];
			$api_secret  = $credentials['api_secret'];

			if ( empty( $api_key ) || empty( $api_secret ) ) {
				return new \WP_Error( 'twitter_config_missing', \esc_html__( 'Twitter credentials are not configured', 'forumax-pro' ) );
			}

			// Step 1: Get request token
			$request_token_url = 'https://api.twitter.com/oauth/request_token';
			$oauth_callback    = $this->get_redirect_uri();

			if ( ! empty( $redirect_to ) ) {
				$oauth_callback = \add_query_arg( 'redirect_to', \base64_encode( $redirect_to ), $oauth_callback );
			}

			if ( ! empty( $is_popup ) ) {
				$oauth_callback = \add_query_arg( 'is_popup', 1, $oauth_callback );
			}

			$oauth_params = array(
				'oauth_callback'         => $oauth_callback,
				'oauth_consumer_key'     => $api_key,
				'oauth_nonce'           => \wp_create_nonce( 'twitter_oauth_' . \time() ),
				'oauth_signature_method' => 'HMAC-SHA1',
				'oauth_timestamp'       => \time(),
				'oauth_version'         => '1.0',
			);

			$oauth_params['oauth_signature'] = $this->generate_oauth_signature( 'POST', $request_token_url, $oauth_params, $api_secret );

			$header = $this->build_oauth_header( $oauth_params );

			$response = \wp_remote_post( $request_token_url, array(
				'headers' => array( 'Authorization' => $header ),
			) );

			if ( \is_wp_error( $response ) ) {
				return new \WP_Error( 'twitter_request_token_failed', \esc_html__( 'Failed to get Twitter request token', 'forumax-pro' ) );
			}

			\parse_str( \wp_remote_retrieve_body( $response ), $token_data );

			if ( ! isset( $token_data['oauth_token'] ) ) {
				return new \WP_Error( 'twitter_token_missing', \esc_html__( 'Twitter request token not received', 'forumax-pro' ) );
			}

			// Store request token secret in session/transient
			\set_transient( 'twitter_oauth_token_secret_' . $token_data['oauth_token'], $token_data['oauth_token_secret'], 300 ); // 5 minutes

			// Step 2: Redirect to Twitter for authorization
			$auth_url = 'https://api.twitter.com/oauth/authorize?' . \http_build_query( array(
				'oauth_token' => $token_data['oauth_token'],
			) );

			return $auth_url;
		}

		/**
		 * Handle OAuth callback
		 */
		public function handle_callback() {
			if ( ! isset( $_GET['oauth_token'] ) || ! isset( $_GET['oauth_verifier'] ) || ! isset( $_GET['provider'] ) ) {
				return;
			}

			if ( $_GET['provider'] !== $this->provider_name ) {
				return;
			}

			$oauth_token = $_GET['oauth_token'];
			$oauth_verifier = $_GET['oauth_verifier'];

			// Get stored token secret
			$oauth_token_secret = \get_transient( 'twitter_oauth_token_secret_' . $oauth_token );

			if ( ! $oauth_token_secret ) {
				\wp_die( \esc_html__( 'Twitter OAuth token secret not found or expired', 'forumax-pro' ) );
			}

			// Delete the transient
			\delete_transient( 'twitter_oauth_token_secret_' . $oauth_token );

			$credentials = $this->get_credentials();
			$api_key     = $credentials['api_key'];
			$api_secret  = $credentials['api_secret'];

			$redirect_to = isset( $_GET['redirect_to'] ) ? \base64_decode( \sanitize_text_field( \wp_unslash( $_GET['redirect_to'] ) ) ) : '';
			$is_popup    = isset( $_GET['is_popup'] ) ? (int) $_GET['is_popup'] : 0;

			// Step 3: Exchange request token for access token
			$access_token_url = 'https://api.twitter.com/oauth/access_token';

			$oauth_params = array(
				'oauth_consumer_key'     => $api_key,
				'oauth_nonce'           => \wp_create_nonce( 'twitter_access_' . \time() ),
				'oauth_signature_method' => 'HMAC-SHA1',
				'oauth_timestamp'       => \time(),
				'oauth_token'           => $oauth_token,
				'oauth_version'         => '1.0',
			);

			$oauth_params['oauth_signature'] = $this->generate_oauth_signature( 'POST', $access_token_url, $oauth_params, $api_secret, $oauth_token_secret );

			$header = $this->build_oauth_header( $oauth_params );

			$response = \wp_remote_post( $access_token_url, array(
				'headers' => array( 'Authorization' => $header ),
				'body'    => array( 'oauth_verifier' => $oauth_verifier ),
			) );

			if ( \is_wp_error( $response ) ) {
				\wp_die( \esc_html__( 'Failed to get Twitter access token', 'forumax-pro' ) );
			}

			\parse_str( \wp_remote_retrieve_body( $response ), $access_token_data );

			if ( ! isset( $access_token_data['oauth_token'] ) || ! isset( $access_token_data['oauth_token_secret'] ) ) {
				\wp_die( \esc_html__( 'Twitter access token not received', 'forumax-pro' ) );
			}

			// Get user info
			$this->get_user_info( $access_token_data['oauth_token'], $access_token_data['oauth_token_secret'], $api_key, $api_secret, $redirect_to, $is_popup );
		}

		/**
		 * Get user info from Twitter
		 *
		 * @param string $oauth_token
		 * @param string $oauth_token_secret
		 * @param string $api_key
		 * @param string $api_secret
		 * @param string $redirect_to
		 * @param int    $is_popup
		 */
		private function get_user_info( $oauth_token, $oauth_token_secret, $api_key, $api_secret, $redirect_to = '', $is_popup = 0 ) {
			$user_info_url = 'https://api.twitter.com/1.1/account/verify_credentials.json';

			$oauth_params = array(
				'oauth_consumer_key'     => $api_key,
				'oauth_nonce'           => \wp_create_nonce( 'twitter_user_' . \time() ),
				'oauth_signature_method' => 'HMAC-SHA1',
				'oauth_timestamp'       => \time(),
				'oauth_token'           => $oauth_token,
				'oauth_version'         => '1.0',
			);

			$oauth_params['oauth_signature'] = $this->generate_oauth_signature( 'GET', $user_info_url, $oauth_params, $api_secret, $oauth_token_secret );

			$header = $this->build_oauth_header( $oauth_params );

			$response = \wp_remote_get( $user_info_url, array(
				'headers' => array( 'Authorization' => $header ),
			) );

			if ( \is_wp_error( $response ) ) {
				\wp_die( \esc_html__( 'Failed to get Twitter user info', 'forumax-pro' ) );
			}

			$user_data = \json_decode( \wp_remote_retrieve_body( $response ), true );

			if ( ! isset( $user_data['id'] ) ) {
				\wp_die( \esc_html__( 'Twitter user ID not received', 'forumax-pro' ) );
			}

			// Process user login/registration
			$this->process_user( $user_data, $oauth_token, $redirect_to, $is_popup );
		}

		/**
		 * Process user data and login/register
		 *
		 * @param array  $user_data   User data from Twitter
		 * @param string $oauth_token
		 * @param string $redirect_to Optional redirect URL
		 * @param int    $is_popup    Optional popup flag
		 */
		private function process_user( $user_data, $oauth_token, $redirect_to = '', $is_popup = 0 ) {
			$twitter_id = $user_data['id'];
			$name = isset( $user_data['name'] ) ? $user_data['name'] : '';
			$screen_name = isset( $user_data['screen_name'] ) ? $user_data['screen_name'] : '';

			// Twitter doesn't always provide email, so we'll create a placeholder
			$email = isset( $user_data['email'] ) ? $user_data['email'] : $screen_name . '@twitter.local';

			// Check if user exists by Twitter ID
			$user = \get_users( array(
				'meta_key'   => 'twitter_user_id',
				'meta_value' => $twitter_id,
				'number'     => 1,
			) );

			$user = ! empty( $user ) ? $user[0] : false;

			if ( ! $user ) {
				// Create new user
				$username = $this->generate_username( $screen_name, $name );

				$user_id = \wp_create_user( $username, \wp_generate_password(), $email );

				if ( \is_wp_error( $user_id ) ) {
					\wp_die( \esc_html__( 'Failed to create user account', 'forumax-pro' ) );
				}

				$user = \get_user_by( 'id', $user_id );

				// Set display name
				\wp_update_user( array(
					'ID'           => $user_id,
					'display_name' => $name,
				) );

				// Store Twitter user data
				\update_user_meta( $user_id, 'twitter_user_id', $twitter_id );
				\update_user_meta( $user_id, 'twitter_screen_name', $screen_name );
				\update_user_meta( $user_id, 'social_login_provider', 'twitter' );

			} else {
				// Update existing user meta
				\update_user_meta( $user->ID, 'twitter_user_id', $twitter_id );
				\update_user_meta( $user->ID, 'twitter_screen_name', $screen_name );
				\update_user_meta( $user->ID, 'social_login_provider', 'twitter' );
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
		 * Generate OAuth signature
		 *
		 * @param string $method
		 * @param string $url
		 * @param array  $oauth_params
		 * @param string $consumer_secret
		 * @param string $token_secret
		 * @return string
		 */
		private function generate_oauth_signature( $method, $url, $oauth_params, $consumer_secret, $token_secret = '' ) {
			$base_string = $method . '&' . \rawurlencode( $url ) . '&';

			// Sort parameters
			\ksort( $oauth_params );

			$params = array();
			foreach ( $oauth_params as $key => $value ) {
				$params[] = $key . '=' . \rawurlencode( $value );
			}

			$base_string .= \rawurlencode( \implode( '&', $params ) );

			$signing_key = \rawurlencode( $consumer_secret ) . '&' . \rawurlencode( $token_secret );

			return \base64_encode( \hash_hmac( 'sha1', $base_string, $signing_key, true ) );
		}

		/**
		 * Get Twitter credentials from options
		 *
		 * @return array
		 */
		private function get_credentials() {
			$options = \get_option( 'bbp_core_settings', array() );

			$api_key    = isset( $options['social_login_twitter_api_key'] ) ? $options['social_login_twitter_api_key'] : '';
			$api_secret = isset( $options['social_login_twitter_api_secret'] ) ? $options['social_login_twitter_api_secret'] : '';

			if ( empty( $api_key ) && isset( $options['social_login_twitter'] ) && \is_array( $options['social_login_twitter'] ) ) {
				$api_key     = isset( $options['social_login_twitter']['social_login_twitter_api_key'] ) ? $options['social_login_twitter']['social_login_twitter_api_key'] : '';
				$api_secret  = isset( $options['social_login_twitter']['social_login_twitter_api_secret'] ) ? $options['social_login_twitter']['social_login_twitter_api_secret'] : '';
			}

			return array(
				'api_key'    => $api_key,
				'api_secret' => $api_secret,
			);
		}

		/**
		 * Build OAuth header
		 *
		 * @param array $oauth_params
		 * @return string
		 */
		private function build_oauth_header( $oauth_params ) {
			$header = 'OAuth ';

			$parts = array();
			foreach ( $oauth_params as $key => $value ) {
				$parts[] = $key . '="' . \rawurlencode( $value ) . '"';
			}

			$header .= \implode( ', ', $parts );

			return $header;
		}

		/**
		 * Generate unique username
		 *
		 * @param string $screen_name Twitter screen name
		 * @param string $name        User name
		 * @return string
		 */
		private function generate_username( $screen_name, $name ) {
			// Try to use screen name first
			$username = \sanitize_user( $screen_name, true );

			if ( ! \username_exists( $username ) ) {
				return $username;
			}

			// Try name
			$username = \sanitize_user( \str_replace( ' ', '', $name ), true );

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
