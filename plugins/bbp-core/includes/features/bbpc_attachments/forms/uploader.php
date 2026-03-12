<fieldset class="bbp-form upload-attachments-form ">
	<legend><?php esc_html_e( 'Upload Attachments', 'forumax' ); ?></legend>
	<div class="bbp-template-notice">
		<p>
			<?php
			$size = $file_size < 1024 ? $file_size . ' KB' : floor( $file_size / 1024 ) . ' MB';			
			printf( /* translators: %s: Allowed file upload size */
				esc_html__( 'Maximum file size allowed is %s.', 'forumax' ),
				esc_html( $size )
			);
			?>
		</p>
	</div>
	<p class="bbp-attachments-form">
		<label for="bbp_topic_tags">
			<?php esc_html_e( 'Attachments', 'forumax' ); ?>:
		</label><br/>
		<div class="bbpc_attachments">
			<input type="file" size="40" name="bbpc_attachment[]">
			<a class="bbpc-attachment-addfile" href="#">
				<?php esc_html_e( '+ Add another file', 'forumax' ); ?>
			</a>
		</div>
	</p>
</fieldset>

