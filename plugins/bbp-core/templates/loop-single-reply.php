<?php
/**
 * Replies Loop - Single Reply
 *
 * @package    bbPress
 * @subpackage Theme
 */

// Exit if accessed directly
defined( 'ABSPATH' ) || exit;
?>

<div id="post-<?php bbp_reply_id(); ?>" <?php bbp_reply_class( get_the_ID(), array( 'forum-comment' ) ); ?>>
	<?php do_action( 'bbp_theme_before_reply_author_details' ); ?>
    <div class="forum-post-top">
        <div class="bbp-author-wrap">
			<?php
            // Reply author Avatar
			bbp_reply_author_link(
				array(
					'sep'       => '',
					'show_role' => false,
					'type'      => 'avatar',
					'size'      => 40
				)
			);
			?>
            <div class="forum-post-author">
                <div class="topic-author frmx-d-flex frmx-mb-1">
                    <?php
                    // Reply author Name
                    bbp_reply_author_link(
                        array(
                            'sep'       => '',
                            'show_role' => false,
                            'type'      => 'name',
                        )
                    );
                    ?>
                    <div class="author-badge badge <?php echo sanitize_title( forumax_get_bbp_reply_user_role( bbp_get_reply_id() ) ) ?>">
                        <?php forumax_bbp_user_role_icon(); ?>
                        <span> <?php echo forumax_get_bbp_reply_user_role( bbp_get_reply_id() ) ?> </span>
                    </div>
                </div>
                <div class="forum-author-meta meta">
                    <a href="<?php the_permalink(); ?>" title="<?php bbp_topic_post_date(); ?>">
			            <?php bbp_reply_post_date(get_the_ID(), true); ?>
                    </a>
                </div>
                <?php do_action( 'bbp_theme_after_reply_author_details' ); ?>
            </div>
        </div>
        <!-- Reply right side actions -->
        <div class="reply-admin-links">
            <?php
            echo forumax_get_reply_admin_links()
            ?>
        </div>
    </div>
    <div class="comment-content">
		<?php
        do_action( 'bbp_theme_before_reply_content' );
		bbp_reply_content();
		do_action( 'bbp_theme_after_reply_content' );
        ?>
    </div>
</div>