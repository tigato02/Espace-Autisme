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
				<div class="col-lg-9 doc_banner_content search-banner-light text-center mx-auto ">
					<form action="<?php echo esc_url( home_url( '/' ) ) ?>" role="search" method="get" class="header_search_form-5 mx-auto">
						<div class="header_search_form_info">
							<div class="form-group">
								<div class="input-wrapper d-flex flex-row">
									<?php if ( class_exists( 'bbpress' ) ) : ?>
										<?php if ( bbp_is_search_results() ) : ?>
											<input type="hidden" name="action" value="bbp-search-request"/>
										<?php endif; ?>
									<?php endif; ?>

									<input type="search" id="searchInput" name="s" placeholder="<?php echo esc_attr( $placeholder ) ?>"
									       autocomplete="off" value="<?php echo get_search_query() ?>"/>
									<button type="submit"><i class="icon_search"></i></button>
								</div>

								<?php get_template_part( 'template-parts/header-elements/search-banner/ajax-search-results' ); ?>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</section>
<?php
include( 'breadcrumb.php' );