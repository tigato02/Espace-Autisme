(function( $ ) {
	'use strict';

	/**
	 * All of the code for your admin-facing JavaScript source
	 * should reside in this file.
	 *
	 * Note: It has been assumed you will write jQuery code here, so the
	 * $ function reference has been prepared for usage within the scope
	 * of this function.
	 *
	 * This enables you to define handlers, for when the DOM is ready:
	 *
	 * $(function() {
	 *
	 * });
	 *
	 * When the window is loaded:
	 *
	 * $( window ).load(function() {
	 *
	 * });
	 *
	 * ...and/or other possibilities.
	 *
	 * Ideally, it is not considered best practise to attach more than a
	 * single DOM-ready or window-load handler for a particular page.
	 * Although scripts in the WordPress core, Plugins and Themes may be
	 * practising this, we should strive to set a better example in our own work.
	 */
        
        
        
    $('.profile_fields').select2({
        placeholder: pm_error_object.select_field_completeness,
        language: {
        noResults: function() {
        return pm_error_object.completeness_no_fields;
      },
    },
        templateResult: formatOptions
        });
        function formatOptions (state) {
          if (!state.id) { return state.text; }
           var $state = $(
           '<span> ' + state.text + '</span>'
          );
          return $state;
        }
    $('.select2-container').on('click', function() {
        $(".select2-dropdown--below").parent().addClass("pm_select2_dropdown");
  });

})( jQuery );


function add_completeness_validation()
{
	jQuery('.errortext').html('');
	jQuery('.errortext').hide();
	jQuery('.all_error_text').html('');
	jQuery('input').removeClass('warning');
	jQuery('select').removeClass('warning');
	jQuery('number').removeClass('warning');
	
	
	
	jQuery('.pm_select_required').each(function (index, element) { //Validation for number type custom field
		var value = jQuery(this).children('select').val();
		var value2 = jQuery.trim(value);
		if (value == "" || value2== "") {
			jQuery(this).children('.errortext').html(pm_error_object.required_field);
			jQuery(this).children('.errortext').show();
			jQuery(this).children('select').addClass('warning');
		}
	});
	
	var b = '';
		b = jQuery('.errortext').each(function () {
			var a = jQuery(this).html();
			b = a + b;
			jQuery('.all_error_text').html(b);
		});
		var error = jQuery('.all_error_text').html();
		if (error == '') {
			return true;
		} else {
                        
                    
                    jQuery('.errortext').each(function () {
			var a = jQuery(this).html();
                        if(a!='')
                        {
                            var elOffset = jQuery(this).parents('.uimrow').offset().top;
                             
                            jQuery('html,body').animate({
                               scrollTop:  elOffset - 50
                           }, 'slow');
                            return false;
                        }
                        
                        });
                        
                        
			return false;
		}
}

