<?php
$author_id = get_post_field( 'post_author', get_the_ID() );
$author_name        = get_the_author_meta( 'display_name', $author_id );
?>
<section class="latest-news-area">
    <div class="container">
        <div class="news-slider" data-rtl="<?php echo esc_attr(ama_rtl()) ?>">
			<?php
            while ( $posts->have_posts() ): $posts->the_post(); ?>
                <div class="single-news-widget blog_grid_post shadow-sm wow fadeInUp">
                    <div class="img-content">
						<?php the_post_thumbnail( 'ama_350x245' ); ?>
                    </div>
                    <div class="grid_post_content p-4">
                        <div class="post_tag">
                                <span><i class="icon_calendar"></i>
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
			    <?php
			endwhile;
			wp_reset_postdata();
			?>
        </div>
    </div>
</section>

<script type="text/javascript">

    ;(function ($) {
        "use strict";

        $(document).ready(function () {
            if ($('.news-slider').length) {
                let dataRtlBlog = $('.news-slider').data("rtl");
                $('.news-slider').slick({
                    autoplay: true,
                    slidesToShow: 3,
                    slidesToScroll: 3,
                    autoplaySpeed: 3000,
                    speed: 1000,
                    dots: true,
                    arrows: false,
                    infinite: true,
                    rtl: dataRtlBlog,
                    responsive: [
                        {
                            breakpoint: 1200,
                            settings: {
                                slidesToShow: 2,
                                slidesToScroll: 2,
                            },
                        },
                        {
                            breakpoint: 670,
                            settings: {
                                slidesToShow: 1,
                                slidesToScroll: 1,
                            },
                        },
                    ],
                });
            }
        });

    })(jQuery);

</script>