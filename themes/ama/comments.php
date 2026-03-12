<?php
/**
 * The template for displaying comments
 *
 * This is the template that displays the area of the page that contains both the current comments
 * and the comment form.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package ama
 */

/*
 * If the current post is protected by a password and
 * the visitor has not yet entered the password we will
 * return early without loading the comments.
 */
if ( post_password_required() ) {
	return;
}

$is_comments = have_comments() ? ' have_comments' : ' no_comments';
?>

<?php if ( have_comments() ) : ?>
	<div class="comment_inner <?php echo esc_attr( $is_comments ); ?>" id="comments">
		<h2 class="c_head"> <?php ama_comment_count( get_the_ID() ); ?> </h2>
		<ul class="comment_box list-unstyled">
			<?php
			wp_list_comments(
				[
					'style'      => 'ul',
					'short_ping' => true,
					'walker'     => new Ama_Walker_Comment(),
				]
			);
			the_comments_navigation();
			?>
		</ul>
	</div>
<?php endif; ?>


<?php if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) : ?>
	<div class="blog_comment_box <?php echo esc_attr( $is_comments ); ?>">
		<p class="no-comments alert alert-warning"><?php esc_html_e( 'Comments are closed.', 'ama' ); ?></p>
	</div>
	<?php endif; ?>

	<?php
	$commenter   = wp_get_current_commenter();
	$req         = get_option( 'require_name_email' );
	$aria_req    = ( $req ? " aria-required='true'" : '' );
	$label       = '<label class="floating-label">';
	$input_class = '<div class="floating-input">';
	$fields      = [
		'author' => '<div class="col-md-6 form-group">' . $input_class . '<input type="text" class="form-control" name="author" id="name" placeholder="'.esc_attr__('Full Name *', 'ama').'" value="' . esc_attr( $commenter['comment_author'] ) . '" ' . $aria_req . '>'
					. $label . esc_html__( 'Full Name *', 'ama' ) . '</label></div></div>',
		'email'  => '<div class="col-md-6 form-group">' . $input_class . '<input type="email" class="form-control" name="email" id="email" placeholder="'.esc_attr__('Email *', 'ama').'" value="' . esc_attr( $commenter['comment_author_email'] )
					. '" ' . $aria_req . '>' . $label . esc_html__( 'Email *', 'ama' ) . '</label></div></div>',
		'url'    => '<div class="col-md-12 form-group">' . $input_class . '<input type="url" class="form-control" name="url" placeholder="'.esc_attr__('Website (Optional)', 'ama').'" value="' . esc_attr( $commenter['comment_author_url'] ) . '">' . $label
					. esc_html__( 'Website (Optional)', 'ama' ) . '</label></div></div>',
	];

	$comments_args = [
		'fields'               => apply_filters( 'comment_form_default_fields', $fields ),
		'class_form'           => 'get_quote_form row g-3',
		'class_submit'         => 'btn action_btn thm_btn',
		'title_reply_before'   => '<h2 class="c_head" id="reply-title">',
		'title_reply'          => esc_html__( 'Leave a Comment', 'ama' ),
		'title_reply_after'    => '</h2>',
		'comment_notes_before' => '',
		'comment_field'        => '<div class="col-md-12 form-group"><div class="floating-input"><textarea name="comment" id="comment" class="form-control message" placeholder="'.esc_attr__('Comment', 'ama').'"></textarea><label class="floating-label">' . esc_html__( 'Comment', 'ama' ) . '</label></div></div>',
		'comment_notes_after'  => '',
		'class_container'      => 'comment-respond blog_comment_box' . esc_attr( $is_comments ),
	];

	comment_form( $comments_args );
	?>
