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


 
jQuery('#pm_lables').select2({
    width: 'resolve',
   placeholder: 'Select an option',
   templateSelection: formatState,
   templateResult: formatState
});

jQuery('#pm_dashboard_user_label').select2({
    width: 'resolve',
   placeholder: 'Select an option',
   templateSelection: formatState,
   templateResult: formatState
});


jQuery('#pm_user_label').select2({
    width: 'resolve',
   placeholder: 'Select an option',
   templateSelection: formatState2,
   templateResult: formatState2
});

})( jQuery );

jQuery('.pm_color_input').wpColorPicker();


function formatState(state,container) 
{
  
      if (!state.id) { return state.text; }
      jQuery(container).css({'background':state.element.dataset.fill_color,'color':state.element.dataset.border_color,'border':'1px solid '+state.element.dataset.border_color,'width':'auto','float':'left','margin':'5px','padding':'5px'});
     // return $state;
     
     return state.text;
 }

function formatState2(state,container) 
{
  
      if (!state.id) { return state.text; }
      jQuery(container).css({'background':state.element.dataset.fill_color,'color':state.element.dataset.border_color,'border':'1px solid '+state.element.dataset.border_color});
     // return $state;
     
     return state.text;
 }


function autocomplete_labels_list()
{
    var autocomplete_request = null;
    jQuery("#receipent_field").autocomplete({
         appendTo: "#pm-autocomplete",
        source: function (request, response) 
                {
                        if (autocomplete_request != null) 
                        {
                            autocomplete_request.abort();
                        }

                        var name = jQuery("#receipent_field").val();
                        if(name.charAt(0)=="@")
                        {
                            name = name.substr(1);
                            var data = {'action': 'pm_autocomplete_user_search', 'name': name};
                            autocomplete_request = jQuery.post(pm_ajax_object.ajax_url, data, function (resp) {
                                    if (resp) 
                                    {
                                        var x = jQuery.parseJSON(resp);
                                        response(x);
                                        jQuery("#pm-autocomplete ul li").attr("tabindex",'0');
                                    }
                                    else
                                    {
                                       // console.log("err in autocomplete field");
                                    }
                                });
                    }
                },
        minLength: 1,
        select: function (event, ui) 
                {
                    event.preventDefault();
                    jQuery("#receipent_field").attr("value", "@"+ui.item.label);
                    jQuery("#receipent_field_rid").val(ui.item.id);
                    activate_thread_with_uid(ui.item.id,0);
                    
                }
        
    });
}

