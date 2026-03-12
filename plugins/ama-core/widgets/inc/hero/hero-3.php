<section class="banner-area-5 ama_search_hero pt-lg-120 pt-55 pb-120 has_search">
    <?php if ( $settings['is_banner_shape'] ): ?>
    <div class="banner-shapes">
        <div class="shape">
            <img data-parallax="{&quot;x&quot;: -100, &quot;y&quot;: 0, &quot;rotateZ&quot;:0}" src="<?php echo W_IMAGES ?>home_four/banner-shape-1.png" alt="shape" style="transform:translate3d(0px, 0px, 0px) rotateX(0deg) rotateY(0deg) rotateZ(0deg) scaleX(1) scaleY(1) scaleZ(1); -webkit-transform:translate3d(0px, 0px, 0px) rotateX(0deg) rotateY(0deg) rotateZ(0deg) scaleX(1) scaleY(1) scaleZ(1); ">
        </div>
        <div class="shape">
            <img data-parallax="{&quot;x&quot;: 100, &quot;y&quot;: 0, &quot;rotateZ&quot;:0}" src="<?php echo W_IMAGES ?>/home_four/banner-shape-2.png" alt="shape" style="transform:translate3d(0.029px, 0px, 0px) rotateX(0deg) rotateY(0deg) rotateZ(0deg) scaleX(1) scaleY(1) scaleZ(1); -webkit-transform:translate3d(0.029px, 0px, 0px) rotateX(0deg) rotateY(0deg) rotateZ(0deg) scaleX(1) scaleY(1) scaleZ(1); ">
        </div>
    </div>
    <?php endif;?>

    <div class="container">
        <div class="row pt-120 pb-30">
            <div class="col-lg-9 doc_banner_content search-banner-light text-center mx-auto pt-20">
                <?php
                    if ( ! empty( $title ) ) {
                    echo sprintf( '<%1$s class="banner-title-h1 mb-4">%2$s</%1$s>', $title_tag, $title );
                }
                ?>
                <form action="<?php echo esc_url( home_url( '/' ) ) ?>" class="header_search_form-3 mx-auto">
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
                    <?php include( 'ajax-search-results.php' ); ?>
                    <?php include 'keywords.php' ?>
                </form>


            </div>
        </div>
    </div>
</section>

<script>

    //----- Search blog
    function searchBlogTab() {
        let keyword = jQuery('#searchInput').val()
        let noresult = jQuery('#ama-search-result').attr('data-noresult')

        jQuery('#blog-search-results').show()
        jQuery('#forum-search-results').hide()

        jQuery.ajax({
            url: ama_local_object.ajaxurl,
            type: 'post',
            data: {action: 'ama_blog_search_results', keyword: keyword},
            success: function (data) {
                if (data.length > 0) {
                    jQuery('#blog-search-results').html(data)
                } else {
                    var data_error = '<h5>' + noresult + '</h5>'
                    jQuery('#blog-search-results').addClass('ajax-search').html(data_error)
                }
            }
        })
    }

    //------search forum
    function searchForumTab() {
        let keyword = jQuery('#searchInput').val();
        let noresult = jQuery('#ama-search-result').attr('data-noresult');
        jQuery('#blog-search-results').hide();
        // jQuery('.blog-search-results').hide();
        jQuery('.all-search-results').hide();
        jQuery('#forum-search-results').show();

        jQuery.ajax({
            url: ama_local_object.ajaxurl,
            type: 'post',
            data: {action: 'ama_forum_search_results', keyword: keyword},
            success: function (data) {
                if (data.length > 0) {
                    jQuery('#forum-search-results').html(data);
                } else {
                    var data_error = '<h5>' + noresult + '</h5>';
                    jQuery('#forum-search-results').addClass('ajax-search').html(data_error);
                }
            }
        })
    }

    function fetchResults() {
        let keyword = jQuery('#searchInput').val();
        let noresult = jQuery('#ama-search-result').attr('data-noresult');
        jQuery('#ama-search-result').show();
        jQuery('.all-search-results').show();
        if (keyword == "") {
            jQuery('#ama-search-result').removeClass('ajax-search').html("")
        } else {
            jQuery.ajax({
                url: ama_local_object.ajaxurl,
                type: 'post',
                data: {action: 'ama_search_data_fetch', keyword: keyword},
                beforeSend: function () {
                    jQuery(".spinner").css('display', 'block');
                },
                success: function (data) {
                    if (data.length > 748) {
                        jQuery('#ama-search-result').addClass('ajax-search').html(data);
                        jQuery(".spinner").hide();
                    } else {
                        console.log(data.length);
                        var data_error = '<h5>' + noresult + '</h5>'
                        jQuery('.all-search-results').addClass('ajax-search').html(data_error)
                    }
                }
            })
        }
    }

    function searchAllTab() {
        jQuery('#all-search-results').show()
        jQuery('#forum-search-results').hide()
        jQuery('#blog-search-results').hide()
        jQuery('.blog-search-results').show()
        jQuery('.all-search-results').show();
    }
</script>