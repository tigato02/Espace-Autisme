<?php

	namespace AmaCore\WpWidgets;

	use WP_Widget;

// Newsletter
	class Ama_Newsletter extends WP_Widget {

		public function __construct() {

			// Add Widget scripts
			add_action('admin_enqueue_scripts', array($this, 'scripts'));

			parent::__construct( 'ama_newsletter', esc_html__( '(Ama) Newsletter', 'ama-core' ), array(
				'description' => esc_html__( 'Ama newsletter widget.', 'ama-core' ),
				'classname'   => 'ama_newsletter'
			) );
		}

		public function scripts(){
			wp_enqueue_script( 'media-upload' );
			wp_enqueue_media();
			wp_enqueue_script('our_admin', plugins_url('/assets/js/our_admin.js',__FILE__), array('jquery'));
		}

		// Front End
		public function widget( $args, $instance ) {

			if ( ! isset( $args['widget_id'] ) ) {
				$args['widget_id'] = $this->id;
			}

			$title      = ( ! empty( $instance['title'] ) ) ? $instance['title'] : '';
			$subtitle   = ( ! empty( $instance['subtitle'] ) ) ? $instance['subtitle'] : esc_html__( 'Join with your email address', 'ama-core' );
			$image = ( ! empty( $instance['image'] ) ) ? $instance['image'] : '';
			$action_url = ( ! empty( $instance['action_url'] ) ) ? $instance['action_url'] : '';


			echo $args['before_widget'];

			if ( $title ) {
				echo $args['before_title'] . $title . $args['after_title'];
			}

			?>
			<?php if($image): ?>
            <a href="<?php echo home_url('/') ?>">
                <img src="<?php echo esc_url($image); ?>" alt="logo">
            </a>
			<?php endif; ?>

            <p class="f-text mt-55"><?php echo $subtitle ?></p>
            <div class="footer-sub-form-2">
                <form action="#" class="mailchimp-wid subscribe-form" method="post">
                    <div class="form-inp-container">
                        <input type="email" name="email" id="semail" class="wemail"
                               placeholder="<?php echo esc_attr__( 'email@example.com', 'ama-core' ); ?>">
                        <button class="action_btn" type="submit">
							<?php echo esc_html__( 'Join Now', 'ama-core' ); ?>
                        </button>
                    </div>
                </form>
                <p class="mchimp-errmsg" style="display: none;"></p>
                <p class="mchimp-sucmsg" style="display: none;"></p>
            </div>

            <script>
                ;(function ($) {
                    "use strict";
                    $(document).ready(function () {

                        $(".mailchimp-wid").ajaxChimp({
                            callback: mailchimpCallback,
                            url:
                                "<?php echo esc_js( $action_url ) ?>", //Replace this with your own mailchimp post URL. Don't remove the "". Just paste the url inside "".
                        });

                        $(".wemail").on("focus", function () {
                            $(".mchimp-errmsg").fadeOut();
                            $(".mchimp-sucmsg").fadeOut();
                        });

                        $(".wemail").on("keydown", function () {
                            $(".mchimp-errmsg").fadeOut();
                            $(".mchimp-sucmsg").fadeOut();
                        });

                        $(".wemail").on("click", function () {
                            $(".wemail").val("");
                        });

                        function mailchimpCallback(resp) {
                            if (resp.result === "success") {
                                $(".mchimp-errmsg").hide();
                                $(".mchimp-sucmsg").html(resp.msg).fadeIn(1000);
                            }

                            if (resp.result === "error") {
                                $(".mchimp-errmsg").html(resp.msg).fadeIn(1000);
                            }
                        }
                    });
                })(jQuery)
            </script>

			<?php
			echo $args['after_widget'];
		}

		public function form( $instance ) {
			$title      = isset( $instance['title'] ) ? esc_attr( $instance['title'] ) : '';
			$subtitle   = isset( $instance['subtitle'] ) ? esc_attr( $instance['subtitle'] ) : '';
			$image      = isset( $instance['image'] ) ? esc_attr( $instance['image'] ) : '';
			$action_url = isset( $instance['action_url'] ) ? esc_attr( $instance['action_url'] ) : '';
			?>

            <p>
                <label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Title:', 'ama-core' ); ?></label>
                <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"
                       name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text"
                       value="<?php echo esc_attr( $title ); ?>"/>
            </p>

            <p>
                <label for="<?php echo $this->get_field_id( 'image' ); ?>"><?php _e( 'Logo:' ); ?></label>
                <input class="widefat" id="<?php echo $this->get_field_id( 'image' ); ?>" name="<?php echo $this->get_field_name( 'image' ); ?>" type="text" value="<?php echo esc_url( $image ); ?>" />
                <button class="upload_image_button button button-primary"><?php esc_html_e('Upload Image','ama-core'); ?></button>
            </p>

            <p>
                <label for="<?php echo esc_attr( $this->get_field_id( 'action_url' ) ); ?>"><?php echo esc_html__( 'Enter the Action URL here:', 'ama-core' ); ?></label>
                <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'action_url' ) ); ?>"
                       name="<?php echo esc_attr( $this->get_field_name( 'action_url' ) ); ?>" type="text"
                       value="<?php echo esc_attr( $action_url ); ?>"/>
            </p>

			<?php
		}

		// Update Data
		public function update( $new_instance, $old_instance ) {
			$instance               = $old_instance;
			$instance['title']      = sanitize_text_field( $new_instance['title'] );
			$instance['subtitle']   = sanitize_text_field( $new_instance['subtitle'] );
			$instance['image']      = sanitize_text_field( $new_instance['image'] );
			$instance['action_url'] = sanitize_text_field( $new_instance['action_url'] );

			return $instance;
		}

	}

