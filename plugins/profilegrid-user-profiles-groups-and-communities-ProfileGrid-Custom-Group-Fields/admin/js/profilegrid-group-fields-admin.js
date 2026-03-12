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

})( jQuery );

function add_pm_group_option() {
var b = '<li class="pm_radio_option_field" id="pg_remove_group_fields"><input type="text" name="group_options[group_option_label][]" placeholder="' + pm_custom_group_fields_error_object.field_label +'" value=""><span class="pm_remove_field" onClick="remove_pm_group_option(this)">' + pm_custom_group_fields_error_object.delete +'</span><textarea name="group_options[group_option_value][]" placeholder="' + pm_custom_group_fields_error_object.field_value +'"  ></textarea></li>';
jQuery('#group_fields_option_html ul#group_option_ul_li_field').append(b);
}

function remove_pm_group_option(a)
{
	jQuery(a).parent('li#pg_remove_group_fields').remove();
}

function add_pm_other_option()
{
var a = '<li class="pm_group_option_field"><input type="text" value="' + pm_custom_group_fields_error_object.thier_answer +'" disabled><span class="removefield" onClick="remove_pm_other_option(this)">Delete</span><input type="hidden" name="group_options[group_option_value][]" value="chl_group" /></li>';
jQuery('#pm_radio_field_other_option_html').append(a);
jQuery('.pm_add_other_button').hide();	
}

function remove_pm_other_option(a)
{
	jQuery(a).parent('li').remove();	
	jQuery('.pm_add_other_button').show();
}