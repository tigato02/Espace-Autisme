(function( $ ) {
	'use strict';

})( jQuery );

function my_user_first_function(val1)
{
    if(val1.value == 1)
    {
        jQuery('#pm_user_all_groups').prop('checked', false);
    }
    
    
}
function my_user_function(val2)
{
    if(val2.value == 1)
    {
        jQuery('#pm_allow_selected_user_group_type').prop('checked', false);
        jQuery('#pm_selected_users_html').slideUp('slow');
    }
    
}