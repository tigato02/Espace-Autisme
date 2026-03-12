function profile_magic_frontend_group_validation()
{
       jQuery('.errortext').html('');
	jQuery('.errortext').hide();
	jQuery('.all_error_text').html('');
	jQuery('input').removeClass('warning');
	jQuery('select').removeClass('warning');
	jQuery('number').removeClass('warning');
        
    jQuery('#pm_add_group .pm_required').each(function (index, element) {
		var value = jQuery(this).children('input').val();
		var value = jQuery.trim(value);
		if (value == "") {
			jQuery(this).children('input').addClass('warning');
			jQuery(this).children('.errortext').html(pm_error_object.required_field);
			jQuery(this).children('.errortext').show();
		}
	});
        
    jQuery('#pm_add_group #group_limit_message_html .pm_textarea_required').each(function (index, element) { //Validation for number type custom field
		var value = tinyMCE.get('group_limit_message').getContent();
		var value2 = jQuery.trim(value);
		if (value2== "") {
			jQuery(this).children('.errortext').html(pm_error_object.required_field);
			jQuery(this).children('.errortext').show();
		}
		else
		{
			jQuery(this).children('.errortext').html('');
			jQuery(this).children('.errortext').hide();
		}
		
	});
        
         jQuery('#pm_add_group #success_message_html .pm_textarea_required').each(function (index, element) { //Validation for number type custom field
		var value = tinyMCE.get('success_message').getContent();
		var value2 = jQuery.trim(value);
		if (value2== "") {
			jQuery(this).children('.errortext').html(pm_error_object.required_field);
			jQuery(this).children('.errortext').show();
		}
		else
		{
			jQuery(this).children('.errortext').html('');
			jQuery(this).children('.errortext').hide();
		}
		
	});
        
        
        
        var b = '';
	 jQuery('#pm_add_group .errortext').each(function () {
		var a = jQuery(this).html();
		b = a + b;
	});
        
        jQuery('#pm_add_group .all_errors').html(b);
	var error = jQuery('#pm_add_group .all_errors').html();
	if (error == '') {
		return true;
	} else {
		return false;
	}
        
}

function pm_group_option_showhide(obj,primary,secondary,trinary)
{	
	a = jQuery(obj).is(':checked');
	if (a == true)
	 {
		jQuery('#'+primary).show(500);
		if(secondary!='')
		{
			jQuery('#'+secondary).hide(500);
		}
		if(trinary!='')
		{
			jQuery('#'+trinary).hide(500);
		}
		
		if(obj.id=='is_group_limit')
		{
			jQuery('#pg_grouplimit_max_number .pm-field-input').addClass('pm_required');
			jQuery('#group_limit_message_html .pm-field-input').addClass('pm_textarea_required');
		}
		if(obj.id=='show_success_message')
		{
                    jQuery('#success_message_html .pm-field-input').addClass('pm_textarea_required');
		}
		
		
	}
	else 
	{
		jQuery('#'+primary).hide(500);
		if(secondary!='')
		{
			jQuery('#'+secondary).show(500);
		}
		if(trinary!='')
		{
			jQuery('#'+trinary).show(500);
		}
                if(obj.id=='is_group_limit')
		{
			jQuery('#pg_grouplimit_max_number .pm-field-input').removeClass('pm_required');
			jQuery('#group_limit_message_html .pm-field-input').removeClass('pm_textarea_required');
		}
		if(obj.id=='show_success_message')
		{
                    jQuery('#success_message_html .pm-field-input').removeClass('pm_textarea_required');
		}
		
	}
	
}
