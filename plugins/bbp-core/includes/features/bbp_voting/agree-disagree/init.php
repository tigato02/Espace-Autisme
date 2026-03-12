<?php 
// Add Agree/Disagree buttons counters
function forumax_get_reply_count(){
    ob_start(); 
    bbp_topic_reply_count(get_the_ID());
    return ob_get_clean();
}

// add a menu inside bbpress profile 
add_action('bbp_template_after_user_details_menu_items', function() {
    ?>
    <ul>
        <li class="bbp-user-votings-wrap">
            <span>
                <a href="<?php echo esc_url( bbp_user_profile_url() . '?bbpc-voting=true' ); ?>"
                title="<?php
                   
                    echo esc_attr(
                        sprintf(  /* translators: %s: Display name of the user */
                            __( "%s's Votings", 'forumax' ),
                            bbp_get_displayed_user_field( 'display_name' )
                        )
                    );
                ?>">
                    <?php esc_html_e( 'Reactions', 'forumax' ); ?>
                </a>
            </span>
        </li>
    </ul>
    <?php
});

// Display the voting content
function forumax_geo_voting_content(){
    ob_start();
    echo do_shortcode("[bbpc_geo_votings type='liked']") . do_shortcode("[bbpc_geo_votings type='disliked']");
    return ob_get_clean();
}  

// Display the voting content in profile content section
add_action( 'bbp_template_before_user_wrapper', function(){
    $forumax_voting = $_GET['forumax-voting'] ?? '';
    if ( $forumax_voting == true ) {        
        if ( get_current_user_id() != bbp_get_displayed_user_field( 'ID' ) ) {      
			wp_enqueue_style( 'bbpc' );
            ?>
            <script>
                ;(function($){
                    $(document).ready(function(){
                        $('#bbp-user-navigation ul li').removeClass('current');
                        $('.bbp-user-votings-wrap').addClass('current');
                        $('#bbp-user-body').html("<div class='forumax-no-voting-wrap'> You must logged in to view your votes! </div>");
                        $('.forumax-no-voting-wrap:not(:last-child)').remove();
                    });
                })(jQuery);
            </script>
            <?php 
        } else {
            $voting_content = forumax_geo_voting_content();
            $voting_content = wp_json_encode($voting_content);            
			wp_enqueue_style( 'bbpc' );
            ?>
            <script>
                ;(function($){
                    $(document).ready(function(){
                        $('#bbp-user-navigation ul li').removeClass('current');
                        $('.bbp-user-votings-wrap').addClass('current');
                        $('#bbp-user-body').html(
                            <?php echo wp_json_encode( $voting_content ); ?>
                        );
                        $('.forumax-no-voting-wrap:not(:last-child)').remove();
                    });
                })(jQuery);
            </script>
            <?php
        }
    }    
} );

