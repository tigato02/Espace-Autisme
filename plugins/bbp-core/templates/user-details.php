<?php

/**
 * User Details
 *
 * @package bbPress
 * @subpackage Theme
 */

// Exit if accessed directly
defined( 'ABSPATH' ) || exit;

do_action( 'bbp_template_before_user_details' ); ?>

<div class="frmx-col-md-3 user-details-box">
    <div class="bbp-single-user-details bg-<?php echo forumax_get_opt('user_bg') ?>">
        <div id="bbp-user-avatar">
            <span class="vcard">
                <?php
                // get bbpress user avatar url
                $user = bbp_get_displayed_user_field( 'user_email', 'raw' );
                ?>
                <a class="url fn n" href="<?php echo get_avatar_url( $user, 500 ); ?>" title="<?php bbp_displayed_user_field( 'display_name' ); ?>" rel="me">
                    <?php echo get_avatar( $user, apply_filters( 'bbp_single_user_details_avatar_size', 250 ) ); ?>
                </a>
            </span>
        </div>

        <?php do_action( 'bbp_template_before_user_details_menu_items' ); ?>

        <div id="bbp-user-navigation">
            <ul>
                <li class="<?php if ( bbp_is_single_user_profile() ) : ?>current<?php endif; ?>">
                    <span class="vcard bbp-user-profile-link">
                        <a class="url fn n" href="<?php bbp_user_profile_url(); ?>" title="<?php printf( esc_attr__( "%s's Profile", 'forumax' ), bbp_get_displayed_user_field( 'display_name' ) ); ?>" rel="me">
                            <?php esc_html_e( 'Profile', 'forumax' ); ?>
                        </a>
                    </span>
                </li>

                <li class="<?php if ( bbp_is_single_user_topics() ) : ?>current<?php endif; ?>">
                    <span class="bbp-user-topics-created-link">
                        <a href="<?php bbp_user_topics_created_url(); ?>" title="<?php printf( esc_attr__( "%s's Topics Started", 'forumax' ), bbp_get_displayed_user_field( 'display_name' ) ); ?>">
                            <?php esc_html_e( 'Topics Started', 'forumax' ); ?>
                        </a>
                    </span>
                </li>

                <li class="<?php if ( bbp_is_single_user_replies() ) : ?>current<?php endif; ?>">
                    <span class="bbp-user-replies-created-link">
                        <a href="<?php bbp_user_replies_created_url(); ?>" title="<?php printf( esc_attr__( "%s's Replies Created", 'forumax' ), bbp_get_displayed_user_field( 'display_name' ) ); ?>">
                            <?php esc_html_e( 'Replies Created', 'forumax' ); ?>
                        </a>
                    </span>
                </li>

                <?php if ( bbp_is_engagements_active() ) : ?>
                    <li class="<?php if ( bbp_is_single_user_engagements() ) : ?>current<?php endif; ?>">
                        <span class="bbp-user-engagements-created-link">
                            <a href="<?php bbp_user_engagements_url(); ?>" title="<?php printf( esc_attr__( "%s's Engagements", 'forumax' ), bbp_get_displayed_user_field( 'display_name' ) ); ?>">
                                <?php esc_html_e( 'Engagements', 'forumax' ); ?>
                            </a>
                        </span>
                    </li>
                <?php endif; ?>

                <?php if ( bbp_is_favorites_active() ) : ?>
                    <li class="<?php if ( bbp_is_favorites() ) : ?>current<?php endif; ?>">
                        <span class="bbp-user-favorites-link">
                            <a href="<?php bbp_favorites_permalink(); ?>" title="<?php printf( esc_attr__( "%s's Favorites", 'forumax' ), bbp_get_displayed_user_field( 'display_name' ) ); ?>">
                                <?php esc_html_e( 'Favorites', 'forumax' ); ?>
                            </a>
                        </span>
                    </li>
                <?php endif; ?>

                <?php if ( bbp_is_user_home() || current_user_can( 'edit_user', bbp_get_displayed_user_id() ) ) : ?>

                    <?php if ( bbp_is_subscriptions_active() ) : ?>
                        <li class="<?php if ( bbp_is_subscriptions() ) : ?>current<?php endif; ?>">
                            <span class="bbp-user-subscriptions-link">
                                <a href="<?php bbp_subscriptions_permalink(); ?>" title="<?php printf( esc_attr__( "%s's Subscriptions", 'forumax' ), bbp_get_displayed_user_field( 'display_name' ) ); ?>">
                                    <?php esc_html_e( 'Subscriptions', 'forumax' ); ?>
                                </a>
                            </span>
                        </li>
                    <?php endif; ?>

                    <li class="<?php if ( bbp_is_single_user_edit() ) : ?>current<?php endif; ?>">
                        <span class="bbp-user-edit-link">
                            <a href="<?php bbp_user_profile_edit_url(); ?>" title="<?php printf( esc_attr__( "Edit %s's Profile", 'forumax' ), bbp_get_displayed_user_field( 'display_name' ) ); ?>">
                                <?php esc_html_e( 'Edit', 'forumax' ); ?>
                            </a>
                        </span>
                    </li>

                <?php endif; ?>
            </ul>

            <?php do_action( 'bbp_template_after_user_details_menu_items' ); ?>
        </div>
    </div>
</div>

<?php do_action( 'bbp_template_after_user_details' );
