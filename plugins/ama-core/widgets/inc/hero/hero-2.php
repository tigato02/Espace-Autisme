<section class="banner-area-4 ama_search_hero has_search">
	<?php if ( $settings['is_banner_shape'] ): ?>
    <div class="banner-shapes">
        <div class="shape">
            <img data-parallax='{"x": 50, "y": 0, "rotateZ":0}' src="<?php echo W_IMAGES ?>home_three/banner-shape-1.png" alt="shape">
        </div>
        <div class="shape">
            <img data-parallax='{"x":50 , "y": 0, "rotateZ":0}' src="<?php echo W_IMAGES ?>home_three/banner-shape-2.png" alt="shape">
        </div>
        <div class="shape">
            <img data-parallax='{"x": 250, "y": 0, "rotateZ":0}' src="<?php echo W_IMAGES ?>home_three/banner-shape-3.png" alt="shape">
        </div>
		<?php endif; ?>

    </div>
    <div class="container">
        <div class="row pt-120 pb-30">
            <div class="col-lg-9 doc_banner_content search-banner-light text-center mx-auto pt-20">
				<?php
	            if ( ! empty( $title ) ) {
                    echo sprintf( '<%1$s class="banner-title-h1 mb-4">%2$s</%1$s>', $title_tag, $title );
	            }
	            ?>
                <form action="<?php echo esc_url( home_url( '/' ) ) ?>" class="header_search_form-2 mx-auto">
                    <div class="header_search_form_info">
                        <div class="form-group">
                            <div class="input-wrapper">
                                <i class="icon_search"></i>
                                <input type="search" id="searchInput" autocomplete="off" name="s" placeholder="<?php echo esc_attr( $settings['placeholder'] ) ?>">

                                <!-- Ajax Search Loading Spinner -->
								<?php include( 'search-spinner.php' ); ?>

                                <!-- WPML Language Code -->
								<?php if ( defined( 'ICL_LANGUAGE_CODE' ) ) : ?>
                                <input type="hidden" name="lang" value="<?php echo( ICL_LANGUAGE_CODE ); ?>"/>
								<?php endif; ?>
                            </div>
                        </div>
                    </div>
					<?php include 'ajax-search-results.php'; ?>
					<?php include 'keywords.php' ?>
                </form>

            </div>
        </div>
    </div>
</section>