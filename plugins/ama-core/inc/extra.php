<?php
add_image_size( 'ama_350x245', 350, 245, true ); // Blog Thumbnail
add_image_size( 'ama_60x61', 60, 61, true ); // Blog Thumbnail
add_image_size( 'ama_70x70', 70, 70, true ); // Recent posts thumbnail

/**
 * Elementor URL field output
 * @param $settings_key
 * @param bool $echo
 * @return string
 */
function ama_el_btn( $settings_key, $echo = true ) {
	if ( $echo == true ) {
		echo $settings_key['is_external'] == true ? 'target="_blank"' : '';
		echo $settings_key['nofollow'] == true ? ' rel="nofollow" ' : '';
		echo ! empty( $settings_key['url'] ) ? ' href="' . esc_url( $settings_key['url'] ) . '" ' : '';
	} else {
		$output  = $settings_key['is_external'] == true ? ' target="_blank" ' : '';
		$output .= $settings_key['nofollow'] == true ? ' rel="nofollow" ' : '';
		$output .= ! empty( $settings_key['url'] ) ? ' href="' . esc_url( $settings_key['url'] ) . '" ' : '';
		return $output;
	}
}

// Icon Array
function ama_icon_array( $k, $replace = 'icon', $separator = '-' ) {
	$v = [];
	foreach ( $k as $kv ) {
		$kv  = str_replace( $separator, ' ', $kv );
		$kv  = str_replace( $replace, '', $kv );
		$v[] = ucwords( $kv );
	}
	return array_combine( $k, $v );
}


// Social Share
function ama_social_share() {  ?>
	<div class="social_icon">
		<?php esc_html_e( 'Share:', 'ama-core' ); ?>
		<ul class="list-unstyled f_social_icon">
			<li><a href="https://facebook.com/sharer/sharer.php?u=<?php the_permalink(); ?>" target="_blank"><i class="social_facebook"></i></a></li>
			<li><a href="https://twitter.com/intent/tweet?text=<?php the_permalink(); ?>" target="_blank"><i class="social_twitter"></i></a></li>
			<li><a href="https://www.pinterest.com/pin/create/button/?url=<?php the_permalink(); ?>" target="_blank"><i class="social_pinterest"></i></a></li>
			<li><a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php the_permalink(); ?>" target="_blank"><i class="social_linkedin"></i></a></li>
		</ul>
	</div>
	<?php
}

add_filter( 'gettext', 'ama_enter_title' );
function ama_enter_title( $input ) {
	global $post_type;
	if ( is_admin() && 'Enter title here' == $input && 'team' == $post_type ) {
		return 'Enter here the team member name';
	}
	return $input;
}

// Category array
function ama_cat_array( $term = 'category' ) {
	$cats             = get_terms(
		[
			'taxonomy'   => $term,
			'hide_empty' => true,
		]
	);
	$cat_array        = [];
	$cat_array['all'] = esc_html__( 'All', 'ama-core' );
	foreach ( $cats as $cat ) {
		$cat_array[ $cat->slug ] = $cat->name;
	}
	return $cat_array;
}

/**
 * Make slug text
 */
function ama_get_slug( $text ) {
	// replace non letter or digits by -
	$text = preg_replace( '~[^\pL\d]+~u', '-', $text );

	// transliterate
	$text = iconv( 'utf-8', 'us-ascii//TRANSLIT', $text );

	// remove unwanted characters
	$text = preg_replace( '~[^-\w]+~', '', $text );

	// trim
	$text = trim( $text, '-' );

	// remove duplicate -
	$text = preg_replace( '~-+~', '-', $text );

	// lowercase
	$text = strtolower( $text );

	if ( empty( $text ) ) {
		return 'n-a';
	}

	return $text;
}

/**
 * Social Links
 */
function amacore_social_links() {
	$opt = get_option( 'ama_opt' );
	?>
	<?php if ( ! empty( $opt['facebook'] ) ) { ?>
		<li>
			<a href="<?php echo esc_url( $opt['facebook'] ); ?>"><i class="social_facebook" aria-hidden="true"></i></a>
		</li>
	<?php } ?>

	<?php if ( ! empty( $opt['twitter'] ) ) { ?>
		<li>
			<a href="<?php echo esc_url( $opt['twitter'] ); ?>"><i class="social_twitter" aria-hidden="true"></i></a>
		</li>
	<?php } ?>

	<?php if ( ! empty( $opt['instagram'] ) ) { ?>
		<li>
			<a href="<?php echo esc_url( $opt['instagram'] ); ?>">
				<i class="social_instagram" aria-hidden="true"></i>
			</a>
		</li>
	<?php } ?>

	<?php if ( ! empty( $opt['linkedin'] ) ) { ?>
		<li>
			<a href="<?php echo esc_url( $opt['linkedin'] ); ?>">
				<i class="social_linkedin" aria-hidden="true"></i>
			</a>
		</li>
	<?php } ?>

	<?php if ( ! empty( $opt['youtube'] ) ) { ?>
		<li>
			<a href="<?php echo esc_url( $opt['youtube'] ); ?>">
				<i class="social_youtube" aria-hidden="true"></i>
			</a>
		</li>
	<?php } ?>

	<?php if ( ! empty( $opt['github'] ) ) { ?>
		<li>
			<a href="<?php echo esc_url( $opt['github'] ); ?>">
				<i class="social_github" aria-hidden="true"></i>
			</a>
		</li>
	<?php } ?>

	<?php if ( ! empty( $opt['dribbble'] ) ) { ?>
		<li>
			<a href="<?php echo esc_url( $opt['dribbble'] ); ?>">
				<i class="social_dribbble" aria-hidden="true"></i>
			</a>
		</li>
		<?php
	}
}

/**
 * Day link to archive page
 **/
function amacore_day_link() {
	$archive_year  = get_the_time( 'Y' );
	$archive_month = get_the_time( 'm' );
	$archive_day   = get_the_time( 'd' );
	echo get_day_link( $archive_year, $archive_month, $archive_day );
}

/**
 * Posts Arraty
 * @param object Post Type
 */
function ama_get_posts( $post_type = 'forum' ) {
	$posts = get_pages(
		[
			'post_type' => $post_type,
			'parent'    => 0,
		]
	);

	$posts_array = [];

	if ( $posts ) {
		foreach ( $posts as $post ) {
			$posts_array[ $post->ID ] = $post->post_title;
		}
	}

	return $posts_array;
}

/**
 * Limit letter
 * @param $string
 * @param $limit_length
 * @param string $suffix
 */
function ama_core_limit_letter( $string, $limit_length, $suffix = '...' ) {
	if ( strlen( $string ) > $limit_length ) {
		echo strip_shortcodes( substr( $string, 0, $limit_length ) . $suffix );
	} else {
		echo strip_shortcodes( esc_html( $string ) );
	}
}


/**
 * Post Share Options
 */
function amacore_social_share() {
	$opt             = get_option( 'ama_opt' );
	$is_social_share = isset( $opt['is_social_share'] ) ? $opt['is_social_share'] : '';
	if ( $is_social_share == '1' ) :
		?>
		<div class="blog_social text-center">
			<?php if ( ! empty( $opt['share_title'] ) ) : ?>
				<h5><?php echo wp_kses_post( $opt['share_title'] ); ?></h5>
			<?php endif; ?>
			<ul class="list-unstyled f_social_icon">
				<li><a href="https://facebook.com/sharer/sharer.php?u=<?php the_permalink(); ?>" target="_blank"><i class="social_facebook"></i></a></li>
				<li><a href="https://twitter.com/intent/tweet?text=<?php the_permalink(); ?>" target="_blank"><i class="social_twitter"></i></a></li>
				<li><a href="https://www.pinterest.com/pin/create/button/?url=<?php the_permalink(); ?>" target="_blank"><i class="social_pinterest"></i></a></li>
				<li><a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php the_permalink(); ?>" target="_blank"><i class="social_linkedin"></i></a></li>
			</ul>
		</div>
		<?php
	endif;
}

// Arrow icon left right position
function amacore_arrow_left_right() {
	$arrow_icon = is_rtl() ? 'arrow_left' : 'arrow_right';
	echo esc_attr( $arrow_icon );
}

/**
 * Elementor Title tags
 */
function ama_el_title_tags() {
	return [
		'h1'   => __( 'H1', 'ama-core' ),
		'h2'   => __( 'H2', 'ama-core' ),
		'h3'   => __( 'H3', 'ama-core' ),
		'h4'   => __( 'H4', 'ama-core' ),
		'h5'   => __( 'H5', 'ama-core' ),
		'h6'   => __( 'H6', 'ama-core' ),
		'div'  => __( 'Div', 'ama-core' ),
		'span' => __( 'Span', 'ama-core' ),
		'p'    => __( 'Paragraph', 'ama-core' ),
	];
}

/**
 * Get Default Image Elementor
 * @param $settins_key
 * @param string $class
 * @param string $alt
 */
function ama_el_image( $settings_key = '', $alt = '', $class = '', $atts = [] ) {
	if ( ! empty( $settings_key['id'] ) ) {
		echo wp_get_attachment_image( $settings_key['id'], 'full', '', [ 'class' => $class ] );
	} elseif ( ! empty( $settings_key['url'] ) && empty( $settings_key['id'] ) ) {
		$class = ! empty( $class ) ? "class='$class'" : '';
		$attss = '';
		//echo print_r($atts);
		if ( ! empty( $atts ) ) {
			foreach ( $atts as $k => $att ) {
				$attss .= "$k=" . "'$att'";
			}
		}
		echo "<img src='{$settings_key['url']}' $class alt='$alt' $attss>";
	}
}

/**
 * @param string $post_type
 * @param int $limit
 * @param string $search
 * @return array
 */
function ama_get_query_post_list( $post_type = 'any', $limit = -1, $search = '' ) {
	global $wpdb;
	$where = '';
	$data  = [];

	if ( -1 == $limit ) {
		$limit = '';
	} elseif ( 0 == $limit ) {
		$limit = 'limit 0,1';
	} else {
		$limit = $wpdb->prepare( ' limit 0,%d', esc_sql( $limit ) );
	}

	if ( 'any' === $post_type ) {
		$in_search_post_types = get_post_types( [ 'exclude_from_search' => false ] );
		if ( empty( $in_search_post_types ) ) {
			$where .= ' AND 1=0 ';
		} else {
			$where .= " AND {$wpdb->posts}.post_type IN ('" . join(
				"', '",
				array_map( 'esc_sql', $in_search_post_types )
			) . "')";
		}
	} elseif ( ! empty( $post_type ) ) {
		$where .= $wpdb->prepare( " AND {$wpdb->posts}.post_type = %s", esc_sql( $post_type ) );
	}

	if ( ! empty( $search ) ) {
		$where .= $wpdb->prepare( " AND {$wpdb->posts}.post_title LIKE %s", '%' . esc_sql( $search ) . '%' );
	}

	$query   = "select post_title,ID  from $wpdb->posts where post_status = 'publish' $where $limit";
	$results = $wpdb->get_results( $query );
	if ( ! empty( $results ) ) {
		foreach ( $results as $row ) {
			$data[ $row->ID ] = $row->post_title;
		}
	}
	return $data;
}

/**
 * Get all elementor page templates
 * @param  null  $type
 * @return array
 */
function ama_get_el_templates( $type = null ) {
	$options = [];

	if ( $type ) {
		$args              = [
			'post_type'      => 'elementor_library',
			'posts_per_page' => -1,
		];
		$args['tax_query'] = [
			[
				'taxonomy' => 'elementor_library_type',
				'field'    => 'slug',
				'terms'    => $type,
			],
		];

		$page_templates = get_posts( $args );

		if ( ! empty( $page_templates ) && ! is_wp_error( $page_templates ) ) {
			foreach ( $page_templates as $post ) {
				$options[ $post->ID ] = $post->post_title;
			}
		}
	} else {
		$options = ama_get_query_post_list( 'elementor_library' );
	}

	return $options;
}

/**
 * Post order order by
 */
function ama_order_by() {
	$orderby = [
		'none'          => esc_html__( 'None', 'ama-core' ),
		'ID'            => esc_html__( 'ID', 'ama-core' ),
		'author'        => esc_html__( 'Author', 'ama-core' ),
		'title'         => esc_html__( 'Title', 'ama-core' ),
		'name'          => esc_html__( 'Name', 'ama-core' ),
		'type'          => esc_html__( 'Type', 'ama-core' ),
		'date'          => esc_html__( 'Date', 'ama-core' ),
		'modified'      => esc_html__( 'Modified', 'ama-core' ),
		'parent'        => esc_html__( 'Parent', 'ama-core' ),
		'rand'          => esc_html__( 'Random', 'ama-core' ),
		'comment_count' => esc_html__( 'Comment Count', 'ama-core' ),
		'relevance'     => esc_html__( 'Relevance', 'ama-core' ),
		'menu_order'    => esc_html__( 'Menu Order', 'ama-core' ),
	];
	return $orderby;
}

/* Upload SVG Image */
add_filter(
	'upload_mimes',
	function ( $mimes ) {
		$mimes['svg'] = 'image/svg+xml';
		return $mimes;
	}
);

if ( ! function_exists( 'ama_rtl') ) {
	function ama_rtl(): string {
		return is_rtl() ? 'true' : 'false';
	}
}