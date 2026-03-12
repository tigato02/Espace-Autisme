<?php
$blog_columns       = ! empty( $settings['blog_columns'] ) ? $settings['blog_columns'] : '4';
$author_id          = get_post_field( 'post_author', get_the_ID() );
$author_name        = get_the_author_meta( 'display_name', $author_id );
?>

<section class="forum-blog-area">
    <div class="container">
        <div class="row gy-4 gy-lg-0">
			<?php while ( $posts->have_posts() ): $posts->the_post(); ?>
                <div class="col-lg-<?php echo esc_attr( $blog_columns ); ?> col-sm-6">
                    <div class="blog_grid_post shadow-sm wow fadeInUp">
						<?php the_post_thumbnail( 'ama_370x236' ); ?>
                        <div class="grid_post_content">
                            <div class="post_tag">
                                <span>
                                    <i class="icon_calendar"></i>
                                    <?php the_time( get_option( 'date_format' ) ); ?>
                                </span>
                                <a href="<?php ama_helper()->first_category_link(); ?>">
                                    <i class="icon_tag_alt"></i>
									<?php ama_helper()->first_category(); ?>
                                </a>
                            </div>
                            <a href="<?php the_permalink(); ?>">
                                <h4 class="b_title"><?php the_title(); ?></h4>
                            </a>
                            <p><?php ama_helper()->limit_letter( get_the_excerpt(), 100, '...' ) ?></p>
                            <div class="media post_author">
                                <div class="round_img">
									<?php echo get_avatar( $author_id, 40 ) ?>
                                </div>
                                <div class="media-body author_text">
                                    <h4>
                                        <a href="<?php echo get_author_posts_url( $author_id ); ?>">
											<?php echo esc_html( $author_name ); ?>
                                        </a>
                                    </h4>
                                    <div class="date"><?php echo get_the_date( get_option( 'date_format' ) ); ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
			    <?php
			endwhile;

			if ( $settings['blog_pagination'] == 'yes' ) {
				echo '<div class="col-lg-12 aj-blog-pagi">';
				echo '<nav class="navigation pagination">';
				echo paginate_links(
					array(
						'type'      => 'plain',
						'prev_text' => '<i class="arrow_carrot-left"></i>',
						'next_text' => '<i class="arrow_carrot-right"></i>',
						'current'   => max( 1, get_query_var( 'paged' ) ),
						'total'     => $posts->max_num_pages
					)
				);

				echo '</nav>';
				echo '</div>';
			}

			wp_reset_postdata();
			?>
        </div>
    </div>
</section>