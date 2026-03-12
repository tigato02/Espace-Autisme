<section class="page_breadcrumb">
    <div class="container">
        <div class="row">
            <div class="col-lg-9 col-md-8">
                <nav aria-label="breadcrumb">
					<?php ama_post_breadcrumbs(); ?>
                </nav>
            </div>
            <div class="col-lg-3 col-md-4">
                <span class="date">
                    <i class="<?php echo is_rtl() ? 'icon_quotations' : 'icon_clock_alt'; ?>"></i>
                    <?php esc_html_e( 'Updated on', 'ama' ); ?>
	                <?php ama_modified_date(); ?>
                </span>
            </div>
        </div>
    </div>
</section>