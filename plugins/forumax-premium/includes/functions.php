<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Same topic vote counter ajax [Single topic]
 *
 * @return void
 */
function bbpc_same_topic_voting() {
	check_ajax_referer( 'forumax-nonce', 'nonce' );

	$post_id    = isset( $_POST['post_id'] ) ? intval( $_POST['post_id'] ) : 0;
	$vote_count = isset( $_POST['bbpc_same_topic_voting'] ) ? intval( $_POST['bbpc_same_topic_voting'] ) : 0;

	$prev_value = get_post_meta( $post_id, '_bbpc_same_topic_voting_count', true );
	$prev_value = (int) $prev_value;
	$vote_count = $vote_count + $prev_value;
	update_post_meta( $post_id, '_bbpc_same_topic_voting_count', $vote_count );

	wp_send_json_success();
}

add_action( 'wp_ajax_bbpc_same_topic_voting', 'bbpc_same_topic_voting' );
add_action( 'wp_ajax_nopriv_bbpc_same_topic_voting', 'bbpc_same_topic_voting' );

/**
 * Mini profile content
 *
 */
function bbpc_mini_profile_content() {
	if ( class_exists( 'bbPress' ) && is_user_logged_in() && function_exists( 'forumax_is_premium' ) ) {

		$last_post_time = bbp_get_user_last_posted( bbp_get_current_user_id() );
		$last_activity  = ! empty( $last_post_time ) ? bbp_get_time_since( $last_post_time, false, true ) : esc_html__( 'No activity', 'forumax-pro' );

		return '<div class="bbpc-mini-profile-wrapper" style="display:none">
		<div class="bbpc-mini-profile-head">
			<div class="bbpc-mini-profile-avatar">
				<img src="' . esc_url( get_avatar_url( get_current_user_id(), 32 ) ) . '" alt="avatar">
			</div>
			<div class="bbpc-mini-profile-name">
				<a href="' . esc_url( bbp_get_user_profile_url( bbp_get_current_user_id() ) ) . '">' . esc_html( get_the_author_meta( 'display_name', get_current_user_id() ) ) . '</a>
				<p>' . wp_kses_post( bbp_get_user_display_role( bbp_get_current_user_id() ) ) . '</p>
			</div>
		</div>
		<div class="bbpc-mini-middle"> 
			<p>
			<span>' . esc_html__( 'Last activity:', 'forumax-pro' ) . '</span><span> ' . $last_activity . '</span></p>
			<p><span>' . esc_html__( 'Topics Started:', 'forumax-pro' ) . '</span> <span>' . esc_html( bbp_get_user_topic_count( bbp_get_current_user_id() ) ) . '</span></p>
			<p><span>' . esc_html__( 'Replies Created:', 'forumax-pro' ) . '</span> <span>' . esc_html( bbp_get_user_reply_count( bbp_get_current_user_id() ) ) . '</span></p>
		</div>
		<div class="bbpc-min-profile-links">
			<ul>
				<li>
					<a href="' . esc_url( bbp_get_user_topics_created_url( bbp_get_current_user_id() ) ) . '">' . esc_html__( 'Topics', 'forumax-pro' ) . '</a>
				</li>
				<li>
					<a href="' . esc_url( bbp_get_user_replies_created_url( bbp_get_current_user_id() ) ) . '">' . esc_html__( 'Replies', 'forumax-pro' ) . '</a>
				</li>
				<li>
					<a href="' . esc_url( bbp_get_user_engagements_url( bbp_get_current_user_id() ) ) . '">' . esc_html__( 'Engagements', 'forumax-pro' ) . '</a>
				</li>
				<li>
					<a href="' . esc_url( bbp_get_favorites_permalink( bbp_get_current_user_id() ) ) . '">' . esc_html__( 'Favorites', 'forumax-pro' ) . '</a>
				</li>
				<li>
					<a href="' . esc_url( bbp_get_subscriptions_permalink( bbp_get_current_user_id() ) ) . '">' . esc_html__( 'Subscriptions', 'forumax-pro' ) . '</a>
				</li>
				<li>
					<a href="' . esc_url( bbp_get_user_profile_edit_url( bbp_get_current_user_id() ) ) . '">' . esc_html__( 'Edit', 'forumax-pro' ) . '</a>
				</li>
			</ul>
			<ul class="bbpc-user-logout">
				<li>
					<a href="' . esc_url( wp_logout_url( home_url() ) ) . '">' . esc_html__( 'Logout', 'forumax-pro' ) . '</a>
				</li>
			</ul>
		</div>
		</div>';
	}
}

/**
 * Retrieves an array of post IDs based on the provided query arguments.
 *
 * @param array $args Query arguments to fetch posts, following WP_Query parameters.
 *
 * @return array An array of post IDs retrieved from the query, filtered to exclude empty values.
 */
function bbpc_get_post_ids_from_query( $args ) {
	$post_ids = [];

	$query = new WP_Query( $args );

	while ( $query->have_posts() ) {
		$query->the_post();
		$post_ids[] = get_the_ID();
	}

	wp_reset_postdata();

	return array_filter( $post_ids );
}

/**
 * Creates a notification when a topic is marked as resolved.
 *
 * This function performs the following tasks:
 * - Removes any existing notification for the re-opened topic.
 * - Inserts a new notification for the solved topic.
 *
 * The notification includes the user who marked the topic as solved,
 * the solved topic details, and the list of subscribers to notify.
 *
 * @return void
 */
function bbpc_create_notification_by_solve() {
	check_ajax_referer( 'forumax-nonce', 'nonce' );

	$post_id = isset( $_POST['post_id'] ) ? intval( $_POST['post_id'] ) : 0;

	if ( empty( $post_id ) ) {
		wp_send_json_error( [ 'message' => 'Invalid post ID' ] );
	}

	// Remove existing re-opened topic
	$args = [
		'post_type'      => 'bbpc-notification',
		'posts_per_page' => -1,
		'meta_query'     => [
			'relation' => 'AND',
			[
				'key'     => 'post_id',
				'value'   => $post_id,
				'compare' => '='
			],
			[
				'key'     => 'submission_type',
				'value'   => 're-opened',
				'compare' => '='
			]
		]
	];

	$remove_posts = new WP_Query( $args );

	if ( $remove_posts->have_posts() ) {
		while ( $remove_posts->have_posts() ) {
			$remove_posts->the_post();
			wp_delete_post( get_the_ID(), true ); // Delete posts, 'true' skips the trash
		}
		wp_reset_postdata();
	}

	// Insert solved topic
	$current_user      = get_userdata( get_current_user_id() );
	$user_display_name = $current_user->display_name;
	$user_url          = get_author_posts_url( $current_user->ID );

	$topic = get_post( $post_id );

	$topic_title = $topic->post_title;
	$author_id   = $topic->post_author ?? '';

	$topic_id_meta  = get_post_meta( $post_id, '_bbp_topic_id', true );
	$subscriber_ids = bbpc_subscriber_list( $topic_id_meta );

	/* translators: 1: User link, 2: Link to post, 3: Topic title, 4: Closing link to post */
	$post_content = sprintf(
		esc_html__( '%1$s %2$smarked your topic %3$s as solved%4$s', 'forumax-pro' ),
		sprintf( '<a href="%s"><b>%s</b></a>', esc_url( $user_url ), esc_html( $user_display_name ) ),
		'<a href="' . esc_url( get_permalink( $post_id ) ) . '">',
		'<b>' . esc_html( $topic_title ) . '</b>',
		'</a>'
	);

	$post_data = [
		'post_title'   => $post_content,
		'post_content' => '',
		'post_status'  => 'publish',
		'post_type'    => 'bbpc-notification',
		'post_author'  => $author_id
	];

	$solved_topic_id = wp_insert_post( $post_data );

	if ( $solved_topic_id ) {
		update_post_meta( $solved_topic_id, 'current_post_author', $current_user->ID );
		update_post_meta( $solved_topic_id, 'post_id', $post_id );
		update_post_meta( $solved_topic_id, 'subscriber_ids', $subscriber_ids );
		update_post_meta( $solved_topic_id, 'submission_type', 'resolved' );
	}

	wp_send_json_success();
}

add_action( 'wp_ajax_create_notification_by_solve', 'bbpc_create_notification_by_solve' );
add_action( 'wp_ajax_nopriv_create_notification_by_solve', 'bbpc_create_notification_by_solve' );

/**
 * Handles the creation and management of notifications for unsolved or re-opened topics.
 *
 * This method performs the following operations:
 * - Removes notifications for topics marked as resolved if they exist.
 * - Creates a new notification when a topic is re-opened, associating it with the appropriate user, topic,
 *   and subscription metadata.
 * - Inserts the re-opened topic notification as a new post of the specific 'bbpc-notification' post type.
 *
 * The function ensures that the notification system reflects changes in topic statuses and updates
 * subscribed users accordingly.
 *
 * @return void
 */
function bbpc_create_notification_by_unsolved() {
	check_ajax_referer( 'forumax-nonce', 'nonce' );

	$post_id = isset( $_POST['post_id'] ) ? intval( $_POST['post_id'] ) : 0;

	if ( empty( $post_id ) ) {
		wp_send_json_error( [ 'message' => 'Invalid post ID' ] );
	}

	// Remove if exists solved topic
	$args = [
		'post_type'      => 'bbpc-notification',
		'posts_per_page' => -1,
		'meta_query'     => [
			'relation' => 'AND',
			[
				'key'     => 'post_id',
				'value'   => $post_id,
				'compare' => '='
			],
			[
				'key'     => 'submission_type',
				'value'   => 'resolved',
				'compare' => '='
			]
		]
	];

	$remove_posts = new WP_Query( $args );

	if ( $remove_posts->have_posts() ) {
		while ( $remove_posts->have_posts() ) {
			$remove_posts->the_post();
			wp_delete_post( get_the_ID(), true ); // Delete posts, 'true' skips the trash
		}
		wp_reset_postdata();
	}

	// Insert re-opened topic
	$current_user      = get_userdata( get_current_user_id() );
	$user_display_name = $current_user->display_name;
	$user_url          = get_author_posts_url( $current_user->ID );

	$topic = get_post( $post_id );

	$topic_title = $topic->post_title;
	$author_id   = $topic->post_author ?? '';

	$topic_id_meta  = get_post_meta( $post_id, '_bbp_topic_id', true );
	$subscriber_ids = bbpc_subscriber_list( $topic_id_meta );

	/* translators: 1: User link, 2: Link to post, 3: Topic title, 4: Closing link to post */
	$post_content = sprintf(
		esc_html__( '%1$s %2$sre-opened your topic %3$s%4$s', 'forumax-pro' ),
		sprintf( '<a href="%s"><b>%s</b></a>', esc_url( $user_url ), esc_html( $user_display_name ) ),
		'<a href="' . esc_url( get_permalink( $post_id ) ) . '">',
		'<b>' . esc_html( $topic_title ) . '</b>',
		'</a>'
	);

	$post_data = [
		'post_title'   => $post_content,
		'post_content' => '',
		'post_status'  => 'publish',
		'post_type'    => 'bbpc-notification',
		'post_author'  => $author_id
	];

	$solved_topic_id = wp_insert_post( $post_data );

	if ( $solved_topic_id ) {
		update_post_meta( $solved_topic_id, 'current_post_author', $current_user->ID );
		update_post_meta( $solved_topic_id, 'post_id', $post_id );
		update_post_meta( $solved_topic_id, 'subscriber_ids', $subscriber_ids );
		update_post_meta( $solved_topic_id, 'submission_type', 're-opened' );
	}
	wp_send_json_success();
}

add_action( 'wp_ajax_create_notification_by_unsolved', 'bbpc_create_notification_by_unsolved' );
add_action( 'wp_ajax_nopriv_create_notification_by_unsolved', 'bbpc_create_notification_by_unsolved' );

/**
 * Retrieves a list of subscriber IDs for a given post.
 *
 * @param int $post_id The ID of the post for which to retrieve the subscriber list.
 *
 * @return string A comma-separated list of subscriber user IDs.
 */
function bbpc_subscriber_list( $post_id ) {
	$subscribers = bbp_get_users_for_object( $post_id, '_bbp_subscription' );
	// get parent author
	$parent_author = get_post_field( 'post_author', $post_id );

	if ( ! empty( $subscribers ) ) {
		$subscriber_ids = ',' . implode( ',', $subscribers ) . ',';
	} else {
		$subscriber_ids = '';
	}

	return $subscriber_ids;
}

/**
 * Generates the HTML output for a notification list item based on a given post ID.
 *
 * @param int $post_id The ID of the post for which the notification is generated.
 *
 * @return void Outputs the HTML structure for the notification directly.
 */
function bbpc_notification_lists( $post_id ) {
	$target_id = get_post_meta( $post_id, 'post_id', true );
	$permalink = get_permalink( $target_id );
	$permalink = add_query_arg( 'notification_id', $post_id, $permalink );
	$read = get_post_meta( $post_id, 'read_by_user_' . get_current_user_id(), true );
	$class = 'read' !== $read ? 'bbpc-notify-unread' : '';
	$anonymous = get_post_meta( $target_id, '_bbp_anonymous_name', true );
	$avatar_id = $anonymous ? $post_id : get_post_meta( $post_id, 'current_post_author', true );
	$title = get_the_title( $post_id );
	$time = bbp_get_time_since( get_post( $post_id )->post_date, false, true );

	printf(
		'<a href="%s" class="bbpc-notification-item bbpc-notification-link %s" data-post-id="%d">
            <div class="bbpc-notify-author">%s</div>
            <div class="bbpc-notify-content">
                <p>%s</p>
                <span>%s</span>
            </div>%s
        </a>',
		esc_url( $permalink ),
		esc_attr( $class ),
		intval( $post_id ),
		get_avatar( $avatar_id, 24 ),
		strip_tags( wp_kses_post( $title ) ),
		strip_tags( wp_kses_post( $time ) ),
		'read' !== $read ? '<span class="bbpc-notify-read"></span>' : ''
	);
}

/**
 * Get all the notification item ids
 *
 * @return array
 */
function bbpc_notification_ids() {

	$exclude_posts_args = [
		'post_type'      => 'bbpc-notification',
		'posts_per_page' => -1,
		'meta_query'     => [
			'relation' => 'OR',
			[
				'key'     => 'current_post_author',  // Replace with your custom meta key
				'value'   => get_current_user_id(), // Current user's ID
				'compare' => '='
			]
		]
	];

	$author_posts_args = [
		'post_type'      => 'bbpc-notification',
		'posts_per_page' => -1,
		'author'         => get_current_user_id()
	];

	$subscriber_posts_args = [
		'post_type'      => 'bbpc-notification',
		'posts_per_page' => -1,
		'meta_query'     => [
			'relation' => 'OR',
			[
				'key'     => 'subscriber_ids', // Replace with the actual meta key where subscriber IDs are stored
				'value'   => get_current_user_id(), // Check if the current user's ID is in the subscribers list
				'compare' => 'like'
			]
		]
	];

	$excluded_posts = bbpc_get_post_ids_from_query( $exclude_posts_args );
	$author_ids     = bbpc_get_post_ids_from_query( $author_posts_args );
	$subscriber_ids = bbpc_get_post_ids_from_query( $subscriber_posts_args );

	$myIds        = array_merge( $author_ids, $subscriber_ids );
	$filtered_ids = array_diff( $myIds, $excluded_posts );

	return $filtered_ids;
}

/**
 * Get all the notifications where current user is mentioned
 *
 * @return array
 */
function bbpc_mentioned_notifications() {
	$current_user_id = get_current_user_id();

	// Get posts that have _mentioned_users meta field
	$all_posts_args = [
		'post_type'      => 'bbpc-notification',
		'posts_per_page' => -1
	];

	$all_posts 			= get_posts( $all_posts_args );
	$mentioned_post_ids = [];

	foreach ( $all_posts as $post ) {
		$mentioned_users = get_post_meta( $post->ID, '_mentioned_users', true );

		// Skip if no _mentioned_users meta exists
		if ( empty( $mentioned_users ) ) {
			continue;
		}

		$mentioned_user_ids = [];
		if ( is_array( $mentioned_users ) ) {
			// Direct array format
			$mentioned_user_ids = array_map( 'intval', $mentioned_users );
		} elseif ( is_string( $mentioned_users ) ) {
			// Try to unserialize first (in case it's a serialized array)
			$unserialized = maybe_unserialize( $mentioned_users );
			if ( is_array( $unserialized ) ) {
				$mentioned_user_ids = array_map( 'intval', $unserialized );
			} else {
				// Handle comma-separated string like "1,5,10"
				$mentioned_user_ids = array_map( 'intval', array_map( 'trim', explode( ',', $mentioned_users ) ) );
			}
		} elseif ( is_numeric( $mentioned_users ) ) {
			// Single user ID
			$mentioned_user_ids = [ intval( $mentioned_users ) ];
		}

		// Remove any zero or invalid values
		$mentioned_user_ids = array_filter( $mentioned_user_ids );

		// ONLY include posts where current user ID is found in _mentioned_users
		if ( in_array( $current_user_id, $mentioned_user_ids ) ) {
			$mentioned_post_ids[] = $post->ID;
		}
	}

	return $mentioned_post_ids; // Returns ONLY posts where current user is mentioned
}

/**
 * Get all relevant notification IDs sorted by unread status, then date.
 *
 * @return array Sorted array of notification post IDs.
 */
function frmx_get_sorted_notification_ids() {
	$current_user_id = get_current_user_id();
	$notification_ids = array_merge( (array) bbpc_notification_ids(), (array) bbpc_mentioned_notifications() );

	if ( empty( $notification_ids ) ) {
		return [];
	}

	// Filter by target post status (must be publish)
	foreach ( $notification_ids as $key => $id ) {
		$target_id = get_post_meta( $id, 'post_id', true );
		if ( 'publish' !== get_post_status( $target_id ) ) {
			unset( $notification_ids[ $key ] );
		}
	}

	if ( empty( $notification_ids ) ) {
		return [];
	}

	// Query to get read status and date
	$query = new WP_Query( [
		'post_type'      => 'bbpc-notification',
		'post__in'       => $notification_ids,
		'posts_per_page' => -1,
		'fields'         => 'ids', // We'll still need meta, so maybe not just IDs
	] );

	$unread_ids = [];
	$read_ids   = [];
	$id_dates   = [];

	if ( $query->have_posts() ) {
		foreach ( $query->posts as $post_obj_id ) {
			$read_by_user = get_post_meta( $post_obj_id, 'read_by_user_' . $current_user_id, true );
			$post_date    = get_the_date( 'Y-m-d H:i:s', $post_obj_id );
			$id_dates[ $post_obj_id ] = $post_date;

			if ( 'read' !== $read_by_user ) {
				$unread_ids[] = $post_obj_id;
			} else {
				$read_ids[] = $post_obj_id;
			}
		}
	}

	// Sort each group by date DESC
	$sort_by_date = function( $a, $b ) use ( $id_dates ) {
		return strtotime( $id_dates[ $b ] ) - strtotime( $id_dates[ $a ] );
	};

	usort( $unread_ids, $sort_by_date );
	usort( $read_ids, $sort_by_date );

	return array_merge( $unread_ids, $read_ids );
}


//Render the notifications.
function bbpc_notification_render() {
	$opt 				= get_option( 'bbp_core_settings' );
	$head_opt 			= $opt['bbpc_notification_head_opt'] ?? '';
	$head_opt_text 		= $opt['bbpc_notification_head_text'] ?? esc_html__( 'Alerts', 'forumax-pro' );
	$sticky_head 		= ( $opt['bbpc_notification_head_sticky'] ?? '' ) ? 'bbpc-sticky-head' : '';
	$notification_ids	= frmx_get_sorted_notification_ids();

	$notification_count = count( $notification_ids );
	ob_start();
	?>
	<div class="bbpc-notification-wrap" data-offset="3" data-total="<?php echo esc_attr( $notification_count ); ?>" style="display:none">

		<?php
		if ( $head_opt ) :
			?>
			<div class="bbpc-notification-header <?php echo esc_attr( $sticky_head ); ?>">
				<?php echo esc_html( $head_opt_text ); ?>
			</div>
			<?php
		endif;

		if ( ! empty( $notification_ids ) ) :
			?>
			<div class="bbpc-notification-list">
				<?php
				$query = new WP_Query( [
					'post_type'      => 'bbpc-notification',
					'post__in'       => $notification_ids,
					'posts_per_page' => 3,
					'orderby'        => 'post__in'
				] );

				while ( $query->have_posts() ) :
					$query->the_post();
					bbpc_notification_lists( get_the_ID() );
				endwhile;
				wp_reset_postdata();

				if ( count( $notification_ids ) > 3 ) :
					?>
					<div class="bbpc-notification-footer">
						<button class="bbpc-load-more-notifications button">
							<?php esc_html_e( 'See previous notifications', 'forumax-pro' ); ?>
						</button>
					</div>
					<?php
				endif;
				?>
			</div>
			<?php
		else :
			?>
			<div class="bbpc-no-new-notification">
				<?php echo esc_html__( 'You have no recent notification', 'forumax-pro' ); ?>
			</div>
			<?php
		endif;
		?>
	</div>
	<?php
	return ob_get_clean();
}

/**
 * Handles the AJAX request to load more notifications.
 * @return void
 */
function bbpc_load_more_notifications_ajax() {
	check_ajax_referer( 'forumax-nonce', 'nonce' );

	$offset   = isset( $_POST['offset'] ) ? intval( $_POST['offset'] ) : 0;
	$per_page = 3;
	$notification_ids = frmx_get_sorted_notification_ids();

	$query = new WP_Query( [
		'post_type'      => 'bbpc-notification',
		'post__in'       => $notification_ids,
		'posts_per_page' => $per_page,
		'orderby'        => 'post__in',
		'offset'         => $offset,
	] );

	ob_start();
	while ( $query->have_posts() ) : $query->the_post();
		bbpc_notification_lists( get_the_ID() );
	endwhile;
	wp_reset_postdata();

	$html = ob_get_clean();
	$has_more = ( $query->found_posts > $offset + $per_page );

	wp_send_json( [
		'html'       => $html,
		'has_more'   => $has_more,
		'new_offset' => $offset + $per_page,
	] );
}
add_action( 'wp_ajax_bbpc_load_more_notifications', 'bbpc_load_more_notifications_ajax' );
add_action( 'wp_ajax_nopriv_bbpc_load_more_notifications', 'bbpc_load_more_notifications_ajax' );


/**
 * Notification unread items counter
 */
function bbpc_notification_unread_count() {
	ob_start();

	$notification_ids	= array_merge( (array) bbpc_notification_ids(), (array) bbpc_mentioned_notifications() );

	foreach ( $notification_ids as $key => $id ) {
		if ( 'publish' !== get_post_status( get_post_meta( $id, 'post_id', true ) ) ) {
			unset( $notification_ids[ $key ] );
		}
	}

	if ( ! empty( $notification_ids ) ) {

		$opt            = get_option( 'bbp_core_settings' );
		$unread_counter = $opt['bbpc_notification_unread_counter'] ?? '';

		if ( true === (bool) $unread_counter ) {
			$query = new  WP_Query( [
				'post_type'      => 'bbpc-notification',
				'post__in'       => $notification_ids,
				'posts_per_page' => -1,
				'orderby'        => 'date',
				'order'          => 'DESC'
			] );

			$unread_ids = [];
			while ( $query->have_posts() ) : $query->the_post();
				$read_by_user = get_post_meta( get_the_ID(), 'read_by_user_' . get_current_user_id(), true );
				if ( 'read' !== $read_by_user ) {
					$unread_ids[] = get_the_ID();
				}
			endwhile;

			$count_number = count( $unread_ids );
			if ( $count_number > 0 ) {
				echo '<sup>' . esc_html( $count_number ) . '</sup>';
			}
		}
	}

	return ob_get_clean();
}

/**
 * Creates a notification post for a subscribed topic or forum, notifying users about new submissions.
 *
 * This function generates a new post of the custom post type 'bbpc-notification' and adds metadata related
 * to the topic or forum submission, including subscriber information and submission details.
 *
 * @return void
 */
function bbpc_create_notification_post() {
	check_ajax_referer( 'forumax-nonce', 'nonce' );

	$current_user      = get_userdata( get_current_user_id() );
	$user_display_name = $current_user->display_name;
	$user_url          = get_author_posts_url( $current_user->ID );

	$post_id   = isset( $_POST['post_id'] ) ? intval( $_POST['post_id'] ) : 0;
	$author_id = $current_user->ID ?? '';

	$topic       = get_post( $post_id );
	$topic_title = $topic->post_title;

	$forum_id_meta = get_post_meta( $post_id, '_bbp_forum_id', true );
	$topic_id_meta = get_post_meta( $post_id, '_bbp_topic_id', true );

	if ( 'topic' === get_post_type( $post_id ) ) {
		$submission_type = 'topic';
		$subscriber_ids  = bbpc_subscriber_list( $topic_id_meta );
		$forum_id        = bbp_get_topic_forum_id( $post_id );

	} elseif ( 'forum' === get_post_type( $post_id ) ) {
		$submission_type = 'forum';
		$subscriber_ids  = bbpc_subscriber_list( $forum_id_meta );
		$forum_id        = $post_id;
	} else {
		// Fallback or error? defaulting variables to avoid undefined warnings if needed.
		$submission_type = '';
		$subscriber_ids  = '';
		$forum_id        = 0;
	}

	/* translators: 1: User link, 2: Post link start, 3: Submission type, 4: Topic title, 5: Post link end */
	$post_content = sprintf(
		esc_html__( '%1$s %2$ssubscribed to your %3$s %4$s%5$s', 'forumax-pro' ),
		sprintf( '<a href="%s"><b>%s</b></a>', esc_url( $user_url ), esc_html( $user_display_name ) ),
		'<a href="' . esc_url( get_permalink( $post_id ) ) . '">',
		'<b>' . esc_html( $submission_type ) . '</b>',
		'<b>' . esc_html( $topic_title ) . '</b>',
		'</a>'
	);

	$post_author = get_post( $post_id );
	$post_author = $post_author->post_author;

	// Create a new post in your custom post type
	$post_data = [
		'post_title'   => $post_content,
		'post_content' => '',
		'post_status'  => 'publish',
		'post_type'    => 'bbpc-notification',
		'post_author'  => $post_author
	];

	$subscribed_post_id = wp_insert_post( $post_data );

	if ( $subscribed_post_id ) {
		update_post_meta( $subscribed_post_id, 'current_post_author', $author_id );
		update_post_meta( $subscribed_post_id, 'post_id', $post_id );
		update_post_meta( $subscribed_post_id, 'parent_forum_id', $forum_id );
		update_post_meta( $subscribed_post_id, 'submission_type', $submission_type );
		update_post_meta( $subscribed_post_id, 'subscriber_ids', $subscriber_ids );
	}

	wp_send_json_success();
}

add_action( 'wp_ajax_create_notification_post', 'bbpc_create_notification_post' );
add_action( 'wp_ajax_nopriv_create_notification_post', 'bbpc_create_notification_post' );

/**
 * Removes notification posts based on specific criteria.
 *
 * This function deletes posts of the type 'bbpc-notification' that match the
 * specified meta query conditions, including the current user as post author,
 * a specific post ID, and a 'submission_type' not equal to 'resolved'.
 * The posts are permanently deleted without being sent to the trash.
 *
 * @return void
 */
function bbpc_remove_notification_post() {
	check_ajax_referer( 'forumax-nonce', 'nonce' );

	$post_id = isset( $_POST['post_id'] ) ? intval( $_POST['post_id'] ) : 0;

	if ( empty( $post_id ) ) {
		wp_send_json_error( [ 'message' => 'Invalid post ID' ] );
	}

	$args = [
		'post_type'      => 'bbpc-notification',
		'posts_per_page' => -1,
		'meta_query'     => [
			'relation' => 'AND',
			[
				'key'     => 'current_post_author',
				'value'   => get_current_user_id(),
				'compare' => '='
			],
			[
				'key'     => 'post_id',
				'value'   => $post_id,
				'compare' => '='
			],
			[
				'key'     => 'submission_type',
				'value'   => 'resolved',
				'compare' => '!='
			]
		]
	];

	$remove_posts = new WP_Query( $args );

	if ( $remove_posts->have_posts() ) {
		while ( $remove_posts->have_posts() ) {
			$remove_posts->the_post();
			wp_delete_post( get_the_ID(), true ); // Delete posts, 'true' skips the trash
		}
		wp_reset_postdata();
	}
	wp_send_json_success();
}

add_action( 'wp_ajax_remove_notification_post', 'bbpc_remove_notification_post' );
add_action( 'wp_ajax_nopriv_remove_notification_post', 'bbpc_remove_notification_post' );


/**
 * Mark a post as read
 */
add_action( 'wp_ajax_bbpc_mark_post_as_read', 'bbpc_mark_post_as_read' );
add_action( 'wp_ajax_nopriv_bbpc_mark_post_as_read', 'bbpc_mark_post_as_read' );

/**
 * Handles marking a notification as read when the 'notification_id' query parameter is present.
 *
 * Checks if the 'notification_id' parameter exists in the URL and if the current user is logged in.
 * If both conditions are met, it updates the post meta to mark the notification as read for the user.
 *
 * @return void
 */
function bbpc_handle_notification_read() {

	if ( isset( $_GET['notification_id'] ) && is_user_logged_in() ) {
		$post_id = intval( $_GET['notification_id'] );
		$user_id = get_current_user_id();

		// Update the post's "read" status in post_meta
		update_post_meta( $post_id, 'read_by_user_' . $user_id, 'read' );

		// Clear cache to ensure subsequent queries see the update
		clean_post_cache( $post_id );

		// Redirect to clean URL
		wp_redirect( remove_query_arg( 'notification_id' ) );
		exit;
	}
}
add_action( 'template_redirect', 'bbpc_handle_notification_read' );

/**
 * Marks a specific post as read for the current user.
 *
 * @return void Outputs a confirmation message indicating the post has been marked as read and terminates script execution.
 */
function bbpc_mark_post_as_read() {
	check_ajax_referer( 'forumax-nonce', 'nonce' );

	$post_id = isset( $_POST['post_id'] ) ? intval( $_POST['post_id'] ) : 0;
	$user_id = get_current_user_id();

	// Update the post's "read" status in post_meta
	update_post_meta( $post_id, 'read_by_user_' . $user_id, 'read' );

	// Return a response if needed
	wp_send_json_success( [ 'message' => esc_html__( 'Post marked as read', 'forumax-pro' ) ] );
}

/**
 * Retrieves the authors of all replies.
 *
 * @return array Array of reply authors indexed by reply ID.
 */
function bbpc_reply_authors() {
	$authors   = [];
	$post_type = function_exists( 'bbp_get_reply_post_type' ) ? bbp_get_reply_post_type() : 'reply';

	$replies = get_posts( [
		'post_type'      => $post_type,
		'posts_per_page' => -1,
		'post_status'    => 'publish',
	] );

	if ( $replies ) {
		foreach ( $replies as $reply ) {
			$reply_id             = $reply->ID; // reply ID
			$author_id            = $reply->post_author;
			$authors[ $reply_id ] = get_the_author_meta( 'user_login', $author_id );
		}
	}

	return $authors;
}

/**
 * Send email to mentioned users in reply
 *
 * @param int $reply_id The reply ID.
 *
 * @return void
 */
function bbpc_send_mention_emails_once( $reply_id ) {

	// Only send if reply is published
	if ( 'publish' !== get_post_status( $reply_id ) ) {
		return;
	}

	// Only send once
	if ( get_post_meta( $reply_id, '_mention_email_sent', true ) ) {
		return;
	}

	$mentioned_users = get_post_meta( $reply_id, '_mentioned_users', true );
	if ( empty( $mentioned_users ) || ! is_array( $mentioned_users ) ) {
		return;
	}

	$reply_author = bbp_get_reply_author_display_name( $reply_id );
	$topic_title  = bbp_get_topic_title( bbp_get_reply_topic_id( $reply_id ) );
	$reply_url    = bbp_get_reply_url( $reply_id );

	foreach ( $mentioned_users as $user_id ) {
		$user = get_userdata( $user_id );
		if ( $user && ! empty( $user->user_email ) ) {
			/* translators: %s: Topic title */
			$subject = sprintf( __( 'You were mentioned in a reply on "%s"', 'forumax-pro' ), $topic_title );
			/* translators: 1: User display name, 2: Reply author, 3: Topic title, 4: Reply URL */
			$message = sprintf(
				__( "Hello %1\$s,\n\nYou were mentioned by %2\$s in a reply on the topic \"%3\$s\".\n\nView the reply: %4\$s", 'forumax-pro' ),
				$user->display_name,
				$reply_author,
				$topic_title,
				$reply_url
			);
			wp_mail( $user->user_email, $subject, $message );
		}
	}

	// Mark as sent
	update_post_meta( $reply_id, '_mention_email_sent', 1 );
}

/**
 * Trigger email sending when a pending reply is published
 *
 * @param string  $new_status New post status.
 * @param string  $old_status Old post status.
 * @param WP_Post $post       Post object.
 */
function bbpc_trigger_mention_email( $new_status, $old_status, $post ) {
	if ( function_exists( 'bbp_get_reply_post_type' ) && $post->post_type !== bbp_get_reply_post_type() ) {
		return;
	}

	// Only trigger when moving to publish
	if ( 'publish' === $new_status && in_array( $old_status, [ 'pending', 'draft' ], true ) ) {
		$mentioned_users = get_post_meta( $post->ID, '_mentioned_users', true );
		if ( ! empty( $mentioned_users ) && is_array( $mentioned_users ) ) {
			bbpc_send_mention_emails_once( $post->ID );
		}
	}
}
add_action( 'transition_post_status', 'bbpc_trigger_mention_email', 10, 3 );
