<?php
namespace Forumax_Pro\Blocks;

use WP_Query;

class Register {
	public function __construct() {
		add_action( 'init', [ $this, 'blocks_init' ] );
		add_action( 'enqueue_block_editor_assets', [ $this, 'enqueue_editor_assets' ] );
	}

	/**
	 * Enqueue assets for the Gutenberg block editor
	 * This ensures the AJAX URL is available for block scripts
	 */
	public function enqueue_editor_assets() {
		wp_localize_script( 'wp-edit-post', 'bbpc_editor_config', [
			'ajaxurl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'forumax-nonce' ),
		] );
	}

	public function blocks_init() {
		// Only register if bbp-core hasn't already registered this block.
		if ( \WP_Block_Type_Registry::get_instance()->is_registered( 'bbp-core/forum-ajax' ) ) {
			return;
		}

		register_block_type( __DIR__ . '/../../build/forum-ajax', [
			'render_callback' => [ $this, 'render_forum_ajax' ],
		] );
	}

	public function render_forum_ajax( $attributes, $content ) {
		try {
			if ( ! wp_style_is( 'bbpc-el-widgets', 'registered' ) ) {
				if ( defined( 'FORUMAX_FRONT_ASS' ) ) {
					wp_register_style( 'bbpc-el-widgets', FORUMAX_FRONT_ASS . 'css/el-widgets.css' );
				}
			}

			wp_enqueue_style( 'bbpc-el-widgets' );

			$ppp2        = isset( $attributes['ppp2'] ) ? $attributes['ppp2'] : 9;
			$order       = isset( $attributes['order'] ) ? $attributes['order'] : 'ASC';
			$filter_btns = isset( $attributes['filter_btns'] ) ? $attributes['filter_btns'] : true;

			// Styling attributes
			$forum_title_color        = isset( $attributes['forum_title_color'] ) ? $attributes['forum_title_color'] : '';
			$forum_title_hover_color  = isset( $attributes['forum_title_hover_color'] ) ? $attributes['forum_title_hover_color'] : '';
			$forum_meta_color         = isset( $attributes['forum_meta_color'] ) ? $attributes['forum_meta_color'] : '';
			$parent_forum_color       = isset( $attributes['parent_forum_color'] ) ? $attributes['parent_forum_color'] : '';
			$parent_forum_color_hover = isset( $attributes['parent_forum_color_hover'] ) ? $attributes['parent_forum_color_hover'] : '';

			// Sanitize color values (allow hex and rgba formats)
			$sanitize_css_color = function( $color ) {
				$color = trim( (string) $color );
				if ( empty( $color ) ) {
					return '';
				}
				if ( preg_match( '/^#([A-Fa-f0-9]{3}|[A-Fa-f0-9]{6})$/', $color ) ) {
					return $color;
				}
				if ( preg_match( '/^rgba?\(\s*\d+\s*,\s*\d+\s*,\s*\d+(?:\s*,\s*(0|1|0?\.\d+))?\s*\)$/', $color ) ) {
					return $color;
				}
				return '';
			};

			$forum_title_color        = $sanitize_css_color( $forum_title_color );
			$forum_title_hover_color  = $sanitize_css_color( $forum_title_hover_color );
			$forum_meta_color         = $sanitize_css_color( $forum_meta_color );
			$parent_forum_color       = $sanitize_css_color( $parent_forum_color );
			$parent_forum_color_hover = $sanitize_css_color( $parent_forum_color_hover );

			$unique_id = uniqid( 'bbpc-forum-' );

			// Check constants
			if ( ! defined( 'BBPCPRO_VEND' ) || ! defined( 'BBPCPRO_JS' ) || ! defined( 'BBPCPRO_VERSION' ) ) {
				return 'Constants missing';
			} else {
				// Enqueue styles/scripts
				if ( ! wp_style_is( 'elegant-icon', 'registered' ) ) {
					wp_register_style( 'elegant-icon', BBPCPRO_VEND . '/elegant-icon/style.css' );
				}
				if ( ! wp_script_is( 'bbpc-ajax', 'registered' ) ) {
					wp_register_script( 'bbpc-ajax', BBPCPRO_JS . '/ajax.js', array( 'jquery' ), BBPCPRO_VERSION, true );
				}

				wp_enqueue_style( 'elegant-icon' );
				wp_enqueue_script( 'bbpc-ajax' );
			}
			
			// Inline Styles
			$style = "<style>";
			if ( $forum_title_color ) {
				$style .= "#{$unique_id} .single-forum-post-widget .post-title a { color: {$forum_title_color}; }";
			}
			if ( $forum_title_hover_color ) {
				$style .= "#{$unique_id} .single-forum-post-widget .post-title a:hover { color: {$forum_title_hover_color}; }";
			}
			if ( $forum_meta_color ) {
				$style .= "#{$unique_id} .single-forum-post-widget .post-info .author, #{$unique_id} .single-forum-post-widget .post-info .post-time { color: {$forum_meta_color}; }";
			}
			if ( $parent_forum_color ) {
				$style .= "#{$unique_id} .post-content .post-category a { color: {$parent_forum_color}; }";
			}
			if ( $parent_forum_color_hover ) {
				$style .= "#{$unique_id} .post-content .post-category a:hover { color: {$parent_forum_color_hover}; }";
			}
			$style .= "</style>";

			$topics = new WP_Query( array(
				'post_type'      => 'topic',
				'posts_per_page' => $ppp2,
				'order'          => $order,
			) );

			// Caching and pre-fetching
			if ( $topics->have_posts() ) {
				$topic_ids = wp_list_pluck( $topics->posts, 'ID' );
				$author_ids = wp_list_pluck( $topics->posts, 'post_author' );

				// Prime the caches for topics and authors
				update_postmeta_cache( $topic_ids );
				update_user_caches( $author_ids );

				// Pre-fetch parent forum data
				$forum_ids = [];
				foreach ( $topic_ids as $topic_id ) {
					if ( function_exists('bbp_get_topic_forum_id') ) {
						$forum_id = bbp_get_topic_forum_id( $topic_id );
						if ( $forum_id ) {
							$forum_ids[] = $forum_id;
						}
					}
				}

				if ( ! empty( $forum_ids ) ) {
					$unique_forum_ids = array_unique( $forum_ids );
					$forums = get_posts( [
						'post_type' => 'forum',
						'post__in'  => $unique_forum_ids,
						'numberposts' => -1,
					] );

					if ( ! empty( $forums ) ) {
						update_postmeta_cache( wp_list_pluck( $forums, 'ID' ) );
					}
				}
			}

			$wrapper_attributes = get_block_wrapper_attributes( [
				'class' => 'forum-post-widget',
				'id'    => $unique_id,
			] );

			ob_start();
			echo $style;
			?>

			<div <?php echo $wrapper_attributes; ?> data_id="<?php echo esc_attr( $unique_id ); ?>">

				<?php if ( $filter_btns ) : ?>
					<div class="post-filter-widget mb-20">
						<div class="single-filter-item">
							<a href="#" id="all_filt" data-forum="all" class="data-active">
								<i class="icon_grid-2x2"></i><?php esc_html_e( 'All', 'forumax-pro' ) ?>
							</a>
						</div>
						<div class="single-filter-item">
							<a href="#" id="populer_filt" data-forum="popular">
								<i class="icon_easel"></i><?php esc_html_e( 'Popular', 'forumax-pro' ) ?>
							</a>
						</div>
						<div class="single-filter-item">
							<a href="#" id="featured_filt" data-forum="featured">
								<i class="icon_ribbon_alt"></i><?php esc_html_e( 'Featured', 'forumax-pro' ) ?>
							</a>
						</div>
						<div class="single-filter-item">
							<a href="#" id="recent_filt" data-forum="recent">
								<i class="icon_clock_alt"></i><?php esc_html_e( 'Recent', 'forumax-pro' ) ?>
							</a>
						</div>
						<div class="single-filter-item">
							<a href="#" id="unloved_filt" data-forum="unloved">
								<i class="icon_close_alt2"></i><?php esc_html_e( 'Unloved', 'forumax-pro' ) ?>
							</a>
						</div>
						<div class="single-filter-item">
							<a href="#" id="loved_filt" data-forum="loved">
								<i class="icon_check_alt2"></i><?php esc_html_e( 'Loved', 'forumax-pro' ) ?>
							</a>
						</div>
					</div>
				<?php endif; ?>

				<div id="aj-post-filter-widget">
					<?php
					while ( $topics->have_posts() ) : $topics->the_post();
						$topic_id   = get_the_ID();
						$vote_count = get_post_meta( $topic_id, "bbpv-votes", true );
						
						// Safe get forum ID
						$forum_id = function_exists('bbp_get_topic_forum_id') ? bbp_get_topic_forum_id( $topic_id ) : 0;
						// Safe get forum title
						$forum_title = '';
						if ( $forum_id ) {
							if ( function_exists('bbp_get_forum_title') ) {
								$forum_title = bbp_get_forum_title( $forum_id );
							}
						}
						?>
						<div class="single-forum-post-widget">
							<div class="post-content">
								<div class="post-title">
									<h6><a href="<?php the_permalink(); ?>"> <?php the_title() ?> </a></h6>
								</div>
								<div class="post-info">
									<div class="author">
										<?php if ( defined('BBPCPRO_IMG') ): ?>
										<img src="<?php echo esc_url( BBPCPRO_IMG . '/forum_tab/user-circle-alt.svg' ); ?>" alt="<?php esc_attr_e( 'User circle alt icon', 'forumax-pro' ); ?>">
										<?php endif; ?>
										<?php
										if ( function_exists('bbp_get_topic_author_link') ) {
											echo wp_kses_post( bbp_get_topic_author_link(
												array(
													'post_id' => $topic_id,
													'type'    => 'name'
												)
											) );
										}
										?>
									</div>

									<div class="post-time">
										<?php if ( defined('BBPCPRO_IMG') ): ?>
										<img src="<?php echo esc_url( BBPCPRO_IMG . '/forum_tab/time-outline.svg' ); ?>"
											alt="<?php esc_attr_e( 'Time outline icon', 'forumax-pro' ); ?>">
										<?php endif; ?>
										<?php 
											// Use topic last active time, fallback to forum last active time, checking existence
											if ( function_exists('bbp_topic_last_active_time') ) {
												bbp_topic_last_active_time( $topic_id );
											} elseif ( function_exists('bbp_forum_last_active_time') ) {
												bbp_forum_last_active_time( $forum_id );
											}
										?>
									</div>
								</div>

								<div class="post-category">
									<a href="<?php echo esc_url( get_the_permalink( $forum_id ) ); ?>">
										<?php echo get_the_post_thumbnail( $forum_id ); ?>
										<?php echo esc_html( $forum_title ); ?>
									</a>
								</div>
							</div>
							<div class="post-reach">
								<div class="post-view">
									<?php if ( defined('BBPCPRO_IMG') ): ?>
									<img src="<?php echo esc_url( BBPCPRO_IMG . '/forum_tab/eye-outline.svg' ); ?>" alt="<?php esc_attr_e( 'Eye outline icon', 'forumax-pro' ); ?>">
									<?php endif; ?>

									<?php
									if ( function_exists('bbp_topic_view_count') ) {
										bbp_topic_view_count( $topic_id );
									}
									echo '&nbsp;';
									esc_html_e( 'Views', 'forumax-pro' );
									?>
								</div>
								<div class="post-like">
									<?php if ( defined('BBPCPRO_IMG') ): ?>
									<img src="<?php echo esc_url( BBPCPRO_IMG . '/forum_tab/thumbs-up-outline.svg' ); ?>"
										alt="<?php esc_attr_e( 'Thumbs-up outline icon', 'forumax-pro' ); ?>">
									<?php endif; ?>

									<?php
									if ( $vote_count ) {
										echo esc_html( $vote_count );
									} else {
										echo "0";
									}

									echo '&nbsp;';
									esc_html_e( 'Likes', 'forumax-pro' );
									?>
								</div>
								<div class="post-comment">
									<?php if ( defined('BBPCPRO_IMG') ): ?>
									<img src="<?php echo esc_url( BBPCPRO_IMG . '/forum_tab/chatbubbles-outline.svg' ); ?>"
										alt="<?php esc_attr_e( 'Chat bubbles icon', 'forumax-pro' ); ?>">
									<?php endif; ?>
									<?php
									if ( function_exists('bbp_topic_reply_count') ) {
										bbp_topic_reply_count( $topic_id );
									}
									echo '&nbsp;';
									esc_html_e( 'Replies', 'forumax-pro' );
									?>
								</div>
							</div>
						</div>
						<?php
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			</div>
			<?php
			return ob_get_clean();
		} catch ( \Throwable $e ) {
			return '<div>Error rendering block: ' . esc_html( $e->getMessage() ) . '</div>';
		}
	}

}
