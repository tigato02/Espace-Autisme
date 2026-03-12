<section class="banner-area-3 ama_search_hero has_search">
    <div class="banner-shapes">
		<?php
			if ( $settings['is_banner_shape'] ): ?>
                <div class="shape">
                    <img data-parallax='{"x": -60, "y": 0}' src="<?php echo W_IMAGES ?>home_two/banner-shape-1.png"
                         alt="shape">
                </div>
                <div class="shape">
                    <img data-parallax='{"x": -20, "y": 0}' src="<?php echo W_IMAGES ?>home_two/banner-shape-2.png"
                         alt="shape">
                </div>
                <div class="shape">
                    <img data-parallax='{"x": 60, "y": 0}' src="<?php echo W_IMAGES ?>home_two/banner-shape-3.png"
                         alt="shape">
                </div>
                <div class="shape">
                    <img data-parallax='{"x": 40, "y": 0}' src="<?php echo W_IMAGES ?>home_two/banner-shape-4.png"
                         alt="shape">
                </div>
                <div class="shape">
                    <img data-parallax='{"x": 200, "y": 90, "rotateY":700}'
                         src="<?php echo W_IMAGES ?>home_two/banner-shape-5.png"
                         alt="shape">
                </div>
                <div class="shape">
                    <img data-parallax='{"x": 200, "y": 70, "rotateZ":700}'
                         src="<?php echo W_IMAGES ?>home_two/banner-shape-6.png"
                         alt="shape">
                </div>
                <div class="shape">
                    <img data-parallax='{"x": -150, "y": 90, "rotateZ":0}'
                         src="<?php echo W_IMAGES ?>home_two/banner-shape-7.png"
                         alt="shape">
                </div>
                <div class="shape">
                    <img data-parallax='{"x": -200, "y": 90, "rotateX":700}'
                         src="<?php echo W_IMAGES ?>home_two/banner-shape-8.png"
                         alt="shape">
                </div>
                <div class="shape">
                    <img data-parallax='{"x": -150, "y": 90, "rotateZ":0}'
                         src="<?php echo W_IMAGES ?>home_two/banner-shape-9.png"
                         alt="shape">
                </div>
                <div class="shape">
                    <img data-parallax='{"x": -200, "y": 70, "rotateX":700}'
                         src="<?php echo W_IMAGES ?>home_two/banner-shape-10.png"
                         alt="shape">
                </div>
			<?php endif; ?>
    </div>
    <div class="container">
        <div class="row doc_banner_content">
            <div class="col-12">
				<?php
					if ( ! empty( $title ) ){
                        echo sprintf( '<%1$s class="banner-title-h1">%2$s</%1$s>', $title_tag, $title );
					}
				?>
				<?php if ( ! empty( $subtitle ) ): ?>
                    <p class="banner-text-p"><?php echo $subtitle; ?></p>
				<?php endif; ?>
            </div>
            <div class="col-lg-8 mx-auto">
                <div class="banner-search-box">
                    <form action="<?php echo esc_url( home_url( '/' ) ) ?>" role="search" method="get">
                        <div class="input-wrapper">
                            <input placeholder="<?php echo $settings['placeholder'] ?>" type="search" id="searchInput"
                                   autocomplete="off" name="s">
                            <button type="submit" class="search-btn"><?php echo $submit_label ?></button>
                        </div>
                        
                        <?php include 'ajax-search-results.php'; ?>
					    <?php include 'keywords.php' ?>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>