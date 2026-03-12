<?php
/**
 * Ajax actions for Forumax
 *
 * @package Forumax
 */

defined( 'ABSPATH' ) || exit;

defined( 'ABSPATH' ) || exit;

/**
 * All Search results
 */
add_action( 'wp_ajax_forumax_search_data_fetch', 'forumax_search_data_fetch' );
add_action( 'wp_ajax_nopriv_forumax_search_data_fetch', 'forumax_search_data_fetch' );

/**
 * Fetch search data.
 */
function forumax_search_data_fetch() {

	// Check nonce.
	check_ajax_referer( 'forumax-nonce', 'nonce' );

	$opt                = get_option( 'bbpc_opt' );
	$is_ajax_search_tab = $opt['is_ajax_search_tab'] ?? '';

	// Sanitize keyword.
	$keyword   = isset( $_POST['keyword'] ) ? sanitize_text_field( $_POST['keyword'] ) : '';
	$post_type = isset( $_POST['post_type'] ) ? sanitize_text_field( $_POST['post_type'] ) : '';

	// Determine which post types to query.
	if ( ! empty( $post_type ) ) {
		$query_post_types = array( $post_type );
	} elseif ( class_exists( 'bbPress' ) ) {
		$query_post_types = array( 'forum', 'topic' );
	} else {
		$query_post_types = array( 'post' );
	}

	// Main results query.
	$results = new \WP_Query( array(
		'post_type'      => $query_post_types,
		's'              => $keyword,
		'posts_per_page' => 10,
	) );

	$results_count = $results->found_posts;

	if ( $results_count > 0 ) {
		$nsoresult = 'data-result=';
	} else {
		$nsoresult = 'data-noresult=';
	}

	?>
	<div class="tab-item active all-active" <?php echo esc_attr( $nsoresult . 'No-Results-Found' ); ?>></div>
	<?php

	echo '<div class="bbpc-search-results-wrapper">';
	echo '<div class="search-results-tab forum show" id="search-forum-results">';

	if ( $results->have_posts() ) :
		// Group results by post type.
		$grouped = array();
		while ( $results->have_posts() ) :
			$results->the_post();
			$type = get_post_type();
			if ( ! isset( $grouped[ $type ] ) ) {
				$grouped[ $type ] = array();
			}
			$grouped[ $type ][] = array(
				'id'    => get_the_ID(),
				'title' => get_the_title(),
				'url'   => get_the_permalink(),
			);
		endwhile;
		wp_reset_postdata();

		// Render grouped results.
		$type_labels = array(
			'forum' => __( 'Forums', 'forumax' ),
			'topic' => __( 'Topics', 'forumax' ),
			'docs'  => __( 'Documentation', 'forumax' ),
			'post'  => __( 'Posts', 'forumax' ),
		);

		foreach ( $grouped as $type => $posts ) :
			$label = isset( $type_labels[ $type ] ) ? $type_labels[ $type ] : ucfirst( $type );
			echo '<h2 class="bbpc-search-title">' . esc_html( $label ) . '</h2>';
			foreach ( $posts as $post_item ) :
				?>
				<div class="search-result-item forum" onclick="document.location='<?php echo esc_url( $post_item['url'] ); ?>'">
					<a href="<?php echo esc_url( $post_item['url'] ); ?>">
						<?php echo esc_html( $post_item['title'] ); ?>
					</a>
				</div>
				<?php
			endforeach;
		endforeach;
	endif;

	echo '</div>';
	echo '<h5 class="not-found-text">' . esc_html__( 'Not Found Result!', 'forumax' ) . '</h5>';
	echo '</div>';
	wp_die();
}

/**
 * Forum Search results
 */
add_action( 'wp_ajax_forumax_search_data_forum', 'forumax_search_data_forum' );
add_action( 'wp_ajax_nopriv_forumax_search_data_forum', 'forumax_search_data_forum' );

/**
 * Search data forum.
 */
function forumax_search_data_forum() {

	// Check nonce
	check_ajax_referer( 'forumax-nonce', 'nonce' );

	// Sanitize keyword
	$keyword = isset( $_POST['keyword'] ) ? sanitize_text_field( $_POST['keyword'] ) : '';

	// Forums query
	if ( class_exists( 'bbPress' ) ) :

		echo '<div class="search-results-tab show" id="search-forum-results">';
		
		$forum = new WP_Query( [
			'post_type'      => 'forum',
			's'              => $keyword,
			'posts_per_page' => 5,
		] );

		if ( $forum->have_posts() ) :
			echo '<h2 class="bbpc-search-title">' . esc_html__( 'Forums', 'forumax' ) . '</h2>';
			while ( $forum->have_posts() ) : $forum->the_post();
				?>
				<div class="search-result-item forum" onclick="document.location='<?php echo esc_url( get_the_permalink( get_the_ID() ) ); ?>'">
					<a href="<?php echo esc_url( get_the_permalink( get_the_ID() ) ); ?>">
						<?php the_title(); ?>
					</a>
				</div>
				<?php
			endwhile;
			wp_reset_postdata();
		endif;

		$topics = new WP_Query( [
			'post_type'      => 'topic',
			's'              => $keyword,
			'posts_per_page' => 5,
		] );

		if ( $topics->have_posts() ) :
			echo '<h2 class="bbpc-search-title">' . esc_html__( 'Topics', 'forumax' ) . '</h2>';
			while ( $topics->have_posts() ) : $topics->the_post();
				?>
				<div class="search-result-item forum" onclick="document.location='<?php echo esc_url( get_the_permalink( get_the_ID() ) ); ?>'">
					<a href="<?php echo esc_url( get_the_permalink( get_the_ID() ) ); ?>">
						<?php the_title(); ?>
					</a>
				</div>
				<?php
			endwhile;
			wp_reset_postdata();
		endif;
		echo '</div>';
	endif;
	wp_die();
}

/**
 * AJAX handler to fetch forums for Gutenberg block editor
 * Used by the Single Forum block to populate the forum selector dropdown
 */
add_action( 'wp_ajax_bbpc_get_forums', 'forumax_get_forums_ajax' );

/**
 * Get forums ajax.
 */
function forumax_get_forums_ajax() {
	// Verify nonce for security
	check_ajax_referer( 'forumax-nonce', 'nonce' );

	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_send_json_error( 'Unauthorized' );
	}

	// Get all forums
	$forums = new \WP_Query( [
		'post_type'      => 'forum',
		'posts_per_page' => -1,
		'orderby'        => 'title',
		'order'          => 'ASC',
	] );

	$forum_list = [];

	if ( $forums->have_posts() ) {
		while ( $forums->have_posts() ) {
			$forums->the_post();
			$forum_list[] = [
				'id'    => get_the_ID(),
				'title' => get_the_title(),
			];
		}
		wp_reset_postdata();
	}

	wp_send_json_success( $forum_list );
}


/**
 * Loading Post
 */
add_action( 'wp_ajax_forumax_loading_post', 'forumax_loading_post' );
add_action( 'wp_ajax_nopriv_forumax_loading_post', 'forumax_loading_post' );

/**
 * Loading forum posts
 *
 * @return void
 */
function forumax_loading_post() {
	// Check nonce
	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'forumax-nonce' ) ) {
		wp_die( '-1' );
	}

	$type    = isset( $_POST['type'] ) ? sanitize_text_field( wp_unslash( $_POST['type'] ) ) : '';
	$post_in = isset( $_POST['a_t_id'] ) ? sanitize_text_field( wp_unslash( $_POST['a_t_id'] ) ) : '';
	$count   = isset( $_POST['count'] ) ? sanitize_text_field( wp_unslash( $_POST['count'] ) ) : '';
	$parent  = isset( $_POST['parent'] ) ? sanitize_text_field( wp_unslash( $_POST['parent'] ) ) : '';

	$paged = ( get_query_var( 'paged' ) ) ? absint( get_query_var( 'paged' ) ) : 1;
	$q     = [
		'post_type'           => 'topic',
		'post_parent'         => $parent,
		'order'               => 'DESC',
		'orderby'             => 'post_date',
		'post_status'         => 'publish',
		'posts_per_page'      => get_option( '_bbp_topics_per_page', 10 ),
		'ignore_sticky_posts' => 1,
	];

	if ( 'author' === $type ) {
		$auth_ids = [
			'author' => $post_in,
		];
		$q        = array_merge( $q, $auth_ids );
	} elseif ( 'tag' === $type ) {
		$tax_query[] = [
			'taxonomy' => 'topic-tag',
			'field'    => 'term_id',
			'terms'    => $post_in,
		];
	}

	$tax_query[] = [
		'taxonomy' => 'post_format',
		'field'    => 'slug',
		'terms'    => [ 'post-format-quote', 'post-format-link' ],
		'operator' => 'NOT IN',
	];

	if ( ! empty( $tax_query ) ) {
		$tax_query = array_merge( [ 'relation' => 'AND' ], $tax_query );
		$q         = array_merge( $q, [ 'tax_query' => $tax_query ] );
	}

	$query = new WP_Query( $q );

	if ( $query->have_posts() ) :
		echo '<div class="community-posts-wrapper bb-radius">';
		while ( $query->have_posts() ) : $query->the_post();
			global $post;
			$author_id      = $post->post_author;
			$parent_post_id = $parent;
			$favoriters     = get_post_meta( get_the_ID(), '_bbp_favorite', true );
			$favorite_count = ! empty( $favoriters ) ? $favoriters[0] : '0';
			$get_reply      = get_post_meta( get_the_ID(), '_bbp_reply_count', true );
			$_reply_count   = isset( $get_reply ) && ! empty( $get_reply ) ? $get_reply : 0;
			?>
            <div class="community-post style-two <?php the_author_meta( 'user_nicename', $author_id ); ?>">
                <div class="post-content">
                    <div class="author-avatar">
						<?php
						echo bbp_get_topic_author_link(
							[
								'post_id' => get_the_ID(),
								'type'    => 'avatar',
								'size'    => 40,
							]
						);
						?>
                    </div>
                    <div class="entry-content">
						<?php the_title( sprintf( '<a href="%s" rel="bookmark"> <h3 class="post-title">', esc_url( get_permalink() ) ), '</h3></a>' ); ?>
                        <ul class="meta">
                            <li>
								<?php echo get_the_post_thumbnail( bbp_get_topic_forum_id(), [ 40, 40 ] ); ?>
                                <a href="<?php echo get_permalink( bbp_get_topic_forum_id() ); ?>">
									<?php echo get_the_title( bbp_get_topic_forum_id() ); ?>
                                </a>
                            </li>
                            <li><i class="icon_clock_alt"></i> <?php bbp_topic_post_date( get_the_ID() ); ?> </li>
                        </ul>
                    </div>
                </div>
                <div class="post-meta-wrapper">
                    <ul class="post-meta-info">
                        <li><a href="#"><i class="icon_chat_alt"></i><?php echo esc_html( $_reply_count ); ?></a></li>
                        <li><a href="#"><i class="icon_star"></i><?php echo esc_html( $favorite_count ); ?></a></li>
                    </ul>
                </div>
            </div>
		<?php
		endwhile;
		wp_reset_postdata();

		echo '</div>';
	else :
		echo '<div class="community-post-error bug">';
		echo '<div class="error-content">';
		echo '<svg height="40" class="forumax-error error-icon" viewBox="0 0 24 24" version="1.1" width="40" aria-hidden="true"><path d="M12 7a.75.75 0 01.75.75v4.5a.75.75 0 01-1.5 0v-4.5A.75.75 0 0112 7zm1 9a1 1 0 11-2 0 1 1 0 012 0z"></path><path fill-rule="evenodd" d="M12 1C5.925 1 1 5.925 1 12s4.925 11 11 11 11-4.925 11-11S18.075 1 12 1zM2.5 12a9.5 9.5 0 1119 0 9.5 9.5 0 01-19 0z"></path></svg>';
		echo '<h3 class="error">' . esc_html__( 'Oops! No results matched your search.', 'forumax' ) . '</h3>';
		echo '<p class="error">' . esc_html__( 'You could search again.', 'forumax' ) . '</p>';
		echo '</div>';
		echo '</div>';
	endif;

	wp_die();
}

/**
 * Filter posts by status (open/closed)
 *
 * @return void
 */
add_action( 'wp_ajax_forumax_open_post', 'forumax_open_post' );
add_action( 'wp_ajax_nopriv_forumax_open_post', 'forumax_open_post' );

/**
 * Open post.
 */
function forumax_open_post() {

	// Check nonce
	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'forumax-nonce' ) ) {
		wp_die( '-1' );
	}

	$is_queried_obj = is_singular( 'forum' ) ? get_queried_object_id() : false;
	$type           = isset( $_POST['type'] ) ? sanitize_text_field( wp_unslash( $_POST['type'] ) ) : '';
	$post_in        = isset( $_POST['a_t_id'] ) ? sanitize_text_field( wp_unslash( $_POST['a_t_id'] ) ) : '';
	$count          = isset( $_POST['count'] ) ? sanitize_text_field( wp_unslash( $_POST['count'] ) ) : '';
	$parent         = isset( $_POST['parent'] ) ? sanitize_text_field( wp_unslash( $_POST['parent'] ) ) : '';
	$userid         = isset( $_POST['userid'] ) ? sanitize_text_field( wp_unslash( $_POST['userid'] ) ) : '';

	$paged = ( get_query_var( 'paged' ) ) ? absint( get_query_var( 'paged' ) ) : 1;
	$q     = [
		'post_type'           => 'topic',
		'post_parent'         => $parent,
		'order'               => 'DESC',
		'orderby'             => 'post_date',
		'posts_per_page'      => get_option( '_bbp_topics_per_page', 10 ),
		'ignore_sticky_posts' => 1,
		'author'              => $userid,
	];

	if ( 'open' === $type ) {
		$status = [
			'post_status' => 'publish',
		];
		$q      = array_merge( $q, $status );
	} elseif ( 'closed' === $type ) {
		$status = [
			'post_status' => 'closed',
		];
		$q      = array_merge( $q, $status );
	}

	$tax_query[] = [
		'taxonomy' => 'post_format',
		'field'    => 'slug',
		'terms'    => [ 'post-format-quote', 'post-format-link' ],
		'operator' => 'NOT IN',
	];

	if ( ! empty( $tax_query ) ) {
		$tax_query = array_merge( [ 'relation' => 'AND' ], $tax_query );
		$q         = array_merge( $q, [ 'tax_query' => $tax_query ] );
	}

	$query = new WP_Query( $q );
	if ( $query->have_posts() ) :
		echo '<div class="community-posts-wrapper bb-radius">';
		while ( $query->have_posts() ) : $query->the_post();
			global $post;
			$author_id = $post->post_author;
			//$parent_post_id = get_post_meta( get_the_ID(), '_bbp_topic_id', true );
			$parent_post_id = $parent;
			$favoriters     = get_post_meta( get_the_ID(), '_bbp_favorite', true );
			$favorite_count = ! empty( $favoriters ) ? $favoriters[0] : '0';
			$get_reply      = get_post_meta( get_the_ID(), '_bbp_reply_count', true );
			$_reply_count   = isset( $get_reply ) && ! empty( $get_reply ) ? $get_reply : 0;
			?>

            <div class="community-post style-two <?php the_author_meta( 'user_nicename', $author_id ); ?>">
                <div class="post-content">
                    <div class="author-avatar">
						<?php
						echo bbp_get_topic_author_link(
							[
								'post_id' => get_the_ID(),
								'type'    => 'avatar',
								'size'    => 40,
							]
						);
						?>
                    </div>
                    <div class="entry-content">
						<?php the_title( sprintf( '<a href="%s" rel="bookmark"> <h3 class="post-title">', get_permalink() ), '</h3></a>' ); ?>
                        <ul class="meta">
                            <li>
								<?php echo get_the_post_thumbnail( bbp_get_topic_forum_id(), [ 40, 40 ] ); ?>
                                <a href="<?php echo get_permalink( bbp_get_topic_forum_id() ); ?>">
									<?php echo get_the_title( bbp_get_topic_forum_id() ); ?>
                                </a>
                            </li>
                            <li><i class="icon_clock_alt"></i> <?php bbp_topic_post_date( get_the_ID() ); ?> </li>
                        </ul>
                    </div>
                </div>
                <div class="post-meta-wrapper">
                    <ul class="post-meta-info">
                        <li><a href="#"><i class="icon_chat_alt"></i><?php echo esc_html( $_reply_count ); ?></a></li>
                        <li><a href="#"><i class="icon_star"></i><?php echo esc_html( $favorite_count ); ?></a></li>
                    </ul>
                </div>
            </div>
		<?php
		endwhile;
		wp_reset_postdata();

		echo '</div>';
	else :
		echo '<div class="community-post-error bug">';
		echo '<div class="error-content">';
		echo '<svg height="40" class="forumax-error error-icon" viewBox="0 0 24 24" version="1.1" width="40" aria-hidden="true"><path d="M12 7a.75.75 0 01.75.75v4.5a.75.75 0 01-1.5 0v-4.5A.75.75 0 0112 7zm1 9a1 1 0 11-2 0 1 1 0 012 0z"></path><path fill-rule="evenodd" d="M12 1C5.925 1 1 5.925 1 12s4.925 11 11 11 11-4.925 11-11S18.075 1 12 1zM2.5 12a9.5 9.5 0 1119 0 9.5 9.5 0 01-19 0z"></path></svg>';
		echo '<h3 class="error">' . esc_html__( 'Oops! No results matched your search.', 'forumax' ) . '</h3>';
		echo '<p class="error">' . esc_html__( 'You could search again.', 'forumax' ) . '</p>';
		echo '</div>';
		echo '</div>';
	endif;
	wp_die();
}

/**
 * Sort posts
 *
 * @return void
 */
add_action( 'wp_ajax_forumax_loading_sort_post', 'forumax_loading_sort_post' );
add_action( 'wp_ajax_nopriv_forumax_loading_sort_post', 'forumax_loading_sort_post' );

/**
 * Loading sort post.
 */
function forumax_loading_sort_post() {

	// Check nonce
	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'forumax-nonce' ) ) {
		wp_die( '-1' );
	}

	$sort   = isset( $_POST['sort'] ) ? sanitize_text_field( wp_unslash( $_POST['sort'] ) ) : '';
	$parent = isset( $_POST['parent'] ) ? sanitize_text_field( wp_unslash( $_POST['parent'] ) ) : '';

	$paged = ( get_query_var( 'paged' ) ) ? absint( get_query_var( 'paged' ) ) : 1;
	$q     = [
		'post_type'           => 'topic',
		'post_parent'         => $parent,
		'post_status'         => 'publish',
		'posts_per_page'      => get_option( '_bbp_topics_per_page', 10 ),
		'ignore_sticky_posts' => 1,
	];

	if ( 'newest_posts' === $sort ) {
		$newest_posts = [
			'order' => 'DESC',
		];
		$q            = array_merge( $q, $newest_posts );
	} elseif ( 'oldest_posts' === $sort ) {
		$oldest_posts = [
			'order' => 'ASC',
		];
		$q            = array_merge( $q, $oldest_posts );
	} elseif ( 'comment_count' === $sort ) {
		$comment_count = [
			'meta_key' => '_bbp_reply_count',
			'orderby'  => 'meta_value_num',
			'order'    => 'DESC',
		];
		$q             = array_merge( $q, $comment_count );
	} elseif ( 'comment_date' === $sort ) {
		$comment_count = [
			'meta_key'  => '_bbp_reply_count',
			'meta_type' => 'NUMERIC',
			'orderby'   => 'meta_value_num',
			'order'     => 'ASC',
		];
		$q             = array_merge( $q, $comment_count );
	} elseif ( 'recent_updated_post' === $sort ) {
		$post_date = [
			'orderby' => 'post_modified',
			'order'   => 'DESC',
		];
		$q         = array_merge( $q, $post_date );
	} elseif ( 'last_recent_updated_post' === $sort ) {
		$post_modified = [
			'orderby' => 'post_modified',
			'order'   => 'ASC',
		];
		$q             = array_merge( $q, $post_modified );
	}

	$tax_query[] = [
		'taxonomy' => 'post_format',
		'field'    => 'slug',
		'terms'    => [ 'post-format-quote', 'post-format-link' ],
		'operator' => 'NOT IN',
	];

	if ( ! empty( $tax_query ) ) {
		$tax_query = array_merge( [ 'relation' => 'AND' ], $tax_query );
		$q         = array_merge( $q, [ 'tax_query' => $tax_query ] );
	}

	$query = new WP_Query( $q );
	if ( $query->have_posts() ) :
		echo '<div class="community-posts-wrapper bb-radius">';
		while ( $query->have_posts() ) : $query->the_post();
			global $post;

			$author_id      = $post->post_author;
			$parent_post_id = $parent;
			$favoriters     = get_post_meta( get_the_ID(), '_bbp_favorite', true );
			$favorite_count = ! empty( $favoriters ) ? $favoriters[0] : '0';
			$get_reply      = get_post_meta( get_the_ID(), '_bbp_reply_count', true );
			$_reply_count   = isset( $get_reply ) && ! empty( $get_reply ) ? $get_reply : 0;
			?>
            <div class="community-post style-two <?php the_author_meta( 'user_nicename', $author_id ); ?>">
                <div class="post-content">
                    <div class="author-avatar">
						<?php
						echo bbp_get_topic_author_link(
							[
								'post_id' => get_the_ID(),
								'type'    => 'avatar',
								'size'    => 40,
							]
						);
						?>
                    </div>
                    <div class="entry-content">
						<?php the_title( sprintf( '<a href="%s" rel="bookmark"> <h3 class="post-title">', esc_url( get_permalink() ) ), '</h3></a>' ); ?>
                        <ul class="meta">
                            <li>
								<?php
								if ( get_the_post_thumbnail_url( $parent_post_id ) ) :
									?>
                                    <img src="<?php echo get_the_post_thumbnail_url( $parent_post_id ); ?>"
                                         alt="<?php echo get_the_title( $parent_post_id ); ?>">
								<?php
								endif;
								?>
                                <a href="<?php echo get_permalink( $parent_post_id ); ?>"> <?php echo get_the_title( $parent_post_id ); ?> </a>
                            </li>
                            <li><i class="icon_clock_alt"></i> <?php bbp_topic_post_date( get_the_ID() ); ?> </li>
                        </ul>
                    </div>
                </div>
                <div class="post-meta-wrapper">
                    <ul class="post-meta-info">
                        <li><a href="#"><i class="icon_chat_alt"></i><?php echo esc_html( $_reply_count ); ?></a></li>
                        <li><a href="#"><i class="icon_star"></i><?php echo esc_html( $favorite_count ); ?></a></li>
                    </ul>
                </div>
            </div>
		<?php endwhile;
		wp_reset_postdata();

		echo '</div>';
	else :
		echo '<div class="community-post-error bug">';
		echo '<div class="error-content">';
		echo '<svg height="40" class="forumax-error error-icon" viewBox="0 0 24 24" version="1.1" width="40" aria-hidden="true"><path d="M12 7a.75.75 0 01.75.75v4.5a.75.75 0 01-1.5 0v-4.5A.75.75 0 0112 7zm1 9a1 1 0 11-2 0 1 1 0 012 0z"></path><path fill-rule="evenodd" d="M12 1C5.925 1 1 5.925 1 12s4.925 11 11 11 11-4.925 11-11S18.075 1 12 1zM2.5 12a9.5 9.5 0 1119 0 9.5 9.5 0 01-19 0z"></path></svg>';
		echo '<h3 class="error">' . esc_html__( 'Oops! No results matched your search.', 'forumax' ) . '</h3>';
		echo '<p class="error">' . esc_html__( 'You could search again.', 'forumax' ) . '</p>';
		echo '</div>';
		echo '</div>';
	endif;

	wp_die();
}
