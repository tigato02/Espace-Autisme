jQuery(document).on('click','.groups-widget-pagination ul li .page-numbers',function(e){
    e.preventDefault();
    var link = jQuery(this).attr("href");
    if(link !== undefined)
    {	var view = jQuery(this).parent().parent().parent().data('view');
		var sort_by = jQuery(this).parent().parent().parent().data('sort');
		var limit = jQuery(this).parent().parent().parent().data('limit');
		var search = '';
		var parentSelector = jQuery(this).parent().parent().parent().parent();
        var pagenum =link.split('pagenum=')[1];
        pm_get_all_groups_widget(view, pagenum, limit, sort_by, search, parentSelector);
    }
});
      
function pm_get_all_groups_widget(view, pagenum, limit, sortby, search, parentSelector){
	jQuery(parentSelector).html('<div class="pm-loader"></div>');
    var pmDomColor = jQuery(".pmagic").find("a").css('color');
    jQuery(".pm-loader").css('border-top-color', pmDomColor);    
    var data = {action: 'pm_get_all_groups_widget',sortby:sortby,view:view,search:search,pagenum:pagenum,limit:limit};
    jQuery.post(pm_ajax_object.ajax_url, data, function (response) {
        jQuery(parentSelector).html(response);
        pg_primary_ajustment_during_ajax();
        var pmDomColor = jQuery(".pmagic").find("a").css('color');
        jQuery(".pm-color").css('color', pmDomColor);
        jQuery( ".page-numbers.current" ).addClass( "pm-bg" ).css('background', pmDomColor); 
    });
   
}

jQuery(document).on('click','.elementor-user-widget-pagination ul li .page-numbers',function(e){
    e.preventDefault();
    var link = jQuery(this).attr("href");
    if(link !== undefined)
    {   var view = jQuery(this).parent().parent().parent().data('view');
        var sortby = jQuery(this).parent().parent().parent().data('sortby');
        var limit = jQuery(this).parent().parent().parent().data('limit');
        var gid = jQuery(this).parent().parent().parent().data('gid');
        var description = jQuery(this).parent().parent().parent().data('description');
        var parentSelector = jQuery(this).closest('#pm_result_pane_user');
        var pagenum =link.split('pagenum=')[1];
        pm_get_all_users_widget(pagenum, limit, sortby, gid, view, description, parentSelector);
    }
});
function pm_get_all_users_widget(pagenum, limit, sortby, gid, view, description, parentSelector){
    jQuery(parentSelector).html('<div class="pm-loader"></div>');
    var pmDomColor = jQuery(".pmagic").find("a").css('color');
    jQuery(".pm-loader").css('border-top-color', pmDomColor);

    var data = {action: 'pm_get_all_users_widget',member_sort_by:sortby,pagenum:pagenum,limit:limit,gid:gid,view:view,description:description};
    jQuery.post(pm_ajax_object.ajax_url, data, function (response) {
        jQuery(parentSelector).html(response);
        jQuery("#pm_result_pane").html(response);
        pg_primary_ajustment_during_ajax();
        var pmDomColor = jQuery(".pmagic").find("a").css('color');
        jQuery(".pm-color").css('color', pmDomColor);
        jQuery( ".page-numbers.current" ).addClass( "pm-bg" ).css('background', pmDomColor); 
    });
}     