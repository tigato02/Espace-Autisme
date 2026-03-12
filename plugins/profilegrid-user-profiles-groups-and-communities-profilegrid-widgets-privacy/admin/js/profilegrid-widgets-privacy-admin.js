(function( $ ) {
	'use strict';

})( jQuery );

function get_privacy_option_id(id)
{
    
    if( parseInt(id.value) != 10 )
    {
        jQuery(".uimradio #pg_widgets_privacy_roles_html").slideUp(500);  
    }
    else
    {
        jQuery(".uimradio #pg_widgets_privacy_roles_html").slideDown(500);
    }
    if( parseInt(id.value) != 9 )
    {
        jQuery(".uimradio #pg_widgets_privacy_groups_html").slideUp(500);   
    }
    else
    {
        jQuery(".uimradio #pg_widgets_privacy_groups_html").slideDown(500);
    }
    if( parseInt(id.value) != 8 )
    { 
        jQuery(".uimradio #pg_widgets_privacy_users_html").slideUp(500);
    }
    else
    {
        jQuery(".uimradio #pg_widgets_privacy_users_html").slideDown(500);   
    }
    
    
}