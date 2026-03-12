function wall_setting_validation()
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
		if (value == 0 || value2== "") {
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
			return false;
		}
             return false;
}