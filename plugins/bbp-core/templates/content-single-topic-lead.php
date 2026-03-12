<?php

/**
 * Single Topic Lead Content Part
 *
 * @package bbPress
 * @subpackage Theme
 */

// Exit if accessed directly

defined('ABSPATH') || exit;
do_action('bbp_template_before_lead_topic');
?>
<div class="main-post">
    <div class="topic-content-wrapper">

        <div class="forum-post-top">
            <div class="bbp-author-wrap">
                <div class="author-avatar bbp-author-link">
                    <?php
                    echo bbp_get_topic_author_link(array(
                        'post_id' => get_the_ID(),
                        'size' => 40,
                        'type' => 'avatar'
                    ));
                    ?>
                </div>

                <div class="forum-post-author">
                    <div class="topic-author author-flex author-gap">
                        <?php
                        echo bbp_get_topic_author_link(array(
                            'post_id' => get_the_ID(),
                            'type' => 'name'
                        ));
                        ?>
                        <div class="author-badge badge <?php echo sanitize_title(forumax_get_bbp_user_role()) ?>">
                            <?php forumax_bbp_user_role_icon(); ?>
                            <span><?php echo forumax_get_bbp_user_role(); ?></span>
                        </div>
                    </div>

                    <div class="forum-author-meta meta">
                        <a href="<?php the_permalink(); ?>" title="<?php bbp_topic_post_date(); ?>">
                            <?php bbp_topic_post_date(get_the_ID(), true); ?>
                        </a>
                        <span class="dot"></span>
                        <a href="#topic-<?php bbp_topic_id(); ?>-replies" class="replies-count">
                            <?php forumax_topic_reply_count();
                            esc_html_e(' Replies'); ?>
                        </a>
                    </div>
                </div>
            </div>

            <div class="action-button-container">
                <?php
                if ( is_user_logged_in() ) :
                    bbp_topic_subscription_link( array(
                        'before'      => '',
                        'after'       => '',
                        'unsubscribe' => esc_html__( 'Subscribed', 'forumax' ),
                    ));
                else:
                    if ( get_option('_bbp_enable_subscriptions') == 1 && forumax_get_opt('is_topic_subscription') == 1 ) :
                            ?>
                            <span id="subscription-toggle">
                                <a class="subscription-login-btn">
                                    <?php echo esc_html( forumax_get_opt('logout_subscription_btn') ); ?>
                                </a>
                            </span>
                            <span class="subscription-login-modal">
                                <span class="subscription-login-modal-inner">
                                    <span class="subscription-login-modal-close">&times;</span>
                                    <h2><?php echo esc_html( forumax_get_opt('subscription_modal_title') ); ?></h2>
                                    <p><?php echo esc_html( forumax_get_opt('subscription_modal_subtitle') ); ?></p>
                                    <div class="frmx-subscription-login-form">
                                        <form method="post" action="<?php bbp_wp_login_action( array( 'context' => 'login_post' ) ); ?>" class="bbp-login-form">
                                            <fieldset class="bbp-form">
                                                <legend><?php esc_html_e( 'Log In', 'forumax' ); ?></legend>

                                                <div class="bbp-username">
                                                    <label for="frmx-subscription-user-login"><?php esc_html_e( 'Username', 'forumax' ); ?>: </label>
                                                    <input type="text" name="log" value="" size="20" maxlength="100" id="frmx-subscription-user-login" autocomplete="off" />
                                                </div>

                                                <div class="bbp-password">
                                                    <label for="frmx-subscription-user-pass"><?php esc_html_e( 'Password', 'forumax' ); ?>: </label>
                                                    <input type="password" name="pwd" value="" size="20" id="frmx-subscription-user-pass" autocomplete="off" />
                                                </div>

                                                <div class="bbp-remember-me">
                                                    <input type="checkbox" name="rememberme" value="forever" id="frmx-subscription-rememberme" />
                                                    <label for="frmx-subscription-rememberme"><?php esc_html_e( 'Keep me signed in', 'forumax' ); ?></label>
                                                </div>

                                                <?php do_action( 'login_form' ); ?>

                                                <div class="bbp-submit-wrapper">
                                                    <button type="submit" name="user-submit" id="frmx-subscription-user-submit" class="button submit user-submit fill-brand"><?php esc_html_e( 'Log In', 'forumax' ); ?></button>
                                                    <?php bbp_user_login_fields(); ?>
                                                </div>
                                            </fieldset>
                                        </form>
                                    </div>
                                </span>
                            </span>
                            <?php
                        endif;
                    endif;
                ?>
            </div>
        </div>

        <div class="q-title">
            <span class="question-icon" title="Question">
                <?php echo esc_html(forumax_get_opt('topic_title_prefix', 'Q:')); ?>
            </span>
            <h1>
                <?php
                the_title();
                do_action('bbpc-resolved-topics');
                ?>
            </h1>
        </div>
        
        <div class="forum-post-content">
            <?php do_action('bbp_theme_after_topic_author_details'); ?>
            <div class="test">
                <div class="content editor-content">
                    <?php do_action('bbp_theme_before_topic_content'); ?>
                    <?php bbp_topic_content(); ?>
                    <?php do_action('bbp_theme_after_topic_content'); ?>
                </div>

                <div class="forum-post-btm meta">
                    <?php if (bbp_get_topic_tag_list(get_the_ID())): ?>
                        <div class="taxonomy forum-post-tags">
                            <?php
                            bbp_topic_tag_list( get_the_ID(), array(
                                'before' => '<i class="icon_tags_alt"></i> <strong>' . esc_html__('Tagged:&nbsp;', 'forumax') . '</strong> <span class="tags">',
                                'after'  => '</span>',
                                'sep'    => ''
                            ));
                            ?>
                        </div>
                    <?php endif; ?>

                    <?php echo forumax_topic_social_share() ?>

                </div>

                <div class="action-button-container action-btns">
                    <?php if (is_user_logged_in()): ?>
                        <ul class="bbp-admin-links admin-links-flex">
                            <?php
                            bbp_topic_admin_links(array(
                                'before' => '<li>',
                                'after' => '</li>',
                                'sep' => '</li><li>'
                            ));
                            ?>
                        </ul>
                    <?php endif; ?>

                    <?php
                    bbp_topic_favorite_link(array(
                        'before' => '',
                    ));
                    ?>
                </div>
            </div>

        </div>

    </div>
</div>

<?php
do_action('bbp_template_after_lead_topic');