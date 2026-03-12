<section class="banner-area-7 has_search sbnr-global">
		<?php if ( $snbr_shapes == 'yes' ): ?>
			<div class="banner-shapes">
				<div class="shape">
					<img data-parallax='{"x": 50, "y": 0, "rotateZ":0}' src="<?php echo AMA_DIR_IMG ?>/add-question/banner-shape-1.png" alt="shape"/>
				</div>
				<div class="shape">
					<img data-parallax='{"x": 50, "y": 0, "rotateZ":0}' src="<?php echo AMA_DIR_IMG ?>/add-question/banner-shape-2.png" alt="shape"/>
				</div>
				<div class="shape">
					<img data-parallax='{"x": 50, "y": 0, "rotateZ":0}' src="<?php echo AMA_DIR_IMG ?>/add-question/banner-shape-3.png" alt="shape"/>
				</div>
				<div class="shape">
					<img data-parallax='{"x": 50, "y": 0, "rotateZ":0}' src="<?php echo AMA_DIR_IMG ?>/add-question/banner-shape-4.png" alt="shape"/>
				</div>
			</div>
		<?php endif; ?>

		<div class="container">
			<div class="row">
				<div class="col-lg-9 doc_banner_content search-banner-light text-center mx-auto">
                    <div class="container">
                        <div class="aj-titlebar text-center">
                            <h1 class="text-center"><?php echo $settings['title']; ?></h1>
                        </div>
                    </div>
				</div>
			</div>
		</div>
	</section>
<?php
include( 'breadcrumb.php' );