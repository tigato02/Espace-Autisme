<?php

/**
 * Single Forum Content Part
 *
 * @package bbPress
 * @subpackage Theme
 */

// Exit if accessed directly
defined('ABSPATH') || exit;

$has_sidebar = is_active_sidebar('forum_archive_sidebar');
$main_column = $has_sidebar ? '8' : '12';
?>
<div class="frmx-row frmx-sidebar-<?php echo esc_attr(forumax_get_opt('sidebar_position', 'right')); ?>">
    <div class="frmx-col-lg-<?php echo esc_attr($main_column); ?>">

        <?php do_action('bbp_template_before_single_forum'); ?>

        <?php if (post_password_required()): ?>

            <?php bbp_get_template_part('form', 'protected'); ?>

        <?php else: ?>

            <?php bbp_single_forum_description(); ?>

            <?php if (bbp_has_forums()): ?>

                <?php bbp_get_template_part('loop', 'forums'); ?>

            <?php endif; ?>

            <?php if (!bbp_is_forum_category() && bbp_has_topics()): ?>

                <?php bbp_get_template_part('loop', 'topics'); ?>

                <?php bbp_get_template_part('form', 'topic'); ?>

            <?php elseif (!bbp_is_forum_category()): ?>

                <?php bbp_get_template_part('feedback', 'no-topics'); ?>

                <?php bbp_get_template_part('form', 'topic'); ?>

            <?php endif; ?>

        <?php endif; ?>

        <?php do_action('bbp_template_after_single_forum'); ?>
    </div>

    <?php if ($has_sidebar): ?>
        <div class="frmx-col-lg-4">
            <aside class="forum-sidebar">
                <?php dynamic_sidebar('forum_archive_sidebar'); ?>
            </aside>
        </div>
    <?php endif; ?>
</div>