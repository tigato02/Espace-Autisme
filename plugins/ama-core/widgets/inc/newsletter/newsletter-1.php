<div class="newsletter-form-widget aj-newsletter-form-widget">
    <form action="#" class="ama_subscribe_form mailchimp subscription-form" method="post">
        <div class="form-group">
            <input type="text"
				<?php if ( ! empty( $settings['input_placeholder'] ) ): ?>
                    placeholder="<?php echo $settings['input_placeholder'] ?>"
				<?php endif; ?>>
            <button class="action_btn" type="submit"><?php echo $btn_label; ?></button>
        </div>
    </form>
    <p class="mchimp-errmessage text-danger" style="display: none;"></p>
    <p class="mchimp-sucmessage text-success" style="display: none;"></p>
</div>

<script>
    ;(function ($) {
        "use strict";
        $(document).ready(function () {

            $(".mailchimp").ajaxChimp({
                callback: mailchimpCallback,
                url:
                    "<?php echo esc_js( $settings['action_url'] ) ?>", //Replace this with your own mailchimp post URL. Don't remove the "". Just paste the url inside "".
            });

            $(".memail").on("focus", function () {
                $(".mchimp-errmessage").fadeOut();
                $(".mchimp-sucmessage").fadeOut();
            });
            $(".memail").on("keydown", function () {
                $(".mchimp-errmessage").fadeOut();
                $(".mchimp-sucmessage").fadeOut();
            });
            $(".memail").on("click", function () {
                $(".memail").val("");
            });

            function mailchimpCallback(resp) {
                if (resp.result === "success") {
                    $(".mchimp-errmessage").hide();
                    $(".mchimp-sucmessage").html(resp.msg).fadeIn(1000);
                }

                if (resp.result === "error") {
                    $(".mchimp-errmessage").html(resp.msg).fadeIn(1000);
                }
            }
        });
    })(jQuery)
</script>
