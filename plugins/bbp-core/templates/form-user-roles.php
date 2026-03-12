<?php

/**
 * User Roles Profile Edit Part
 *
 * @package bbPress
 * @subpackage Theme
 */

// Exit if accessed directly
defined( 'ABSPATH' ) || exit;
?>

<div class="frmx-row frmx-gap-3">
    <div class="frmx-col-md-6">
        <?php bbp_edit_user_blog_role(); ?>
    </div>

    <div class="frmx-col-md-6">
        <?php bbp_edit_user_forums_role(); ?>
    </div>
</div>
