(function( $ ) {
	'use strict';
         var pmDomColor = $(".pmagic").children("a").css('color');
        $(".pg-group-wall-comment-thread").css('border-left-color', pmDomColor);
        $(".pg-group-wall-comments-count svg").css('fill', pmDomColor);
        $(".pm-section-nav-horizental .pm-border-slide").css('background', pmDomColor);
        
//        var showTotalChar = 250, showChar = pm_group_wall_error_object.more, hideChar = pm_group_wall_error_object.less;
//        $('.pg-show').each(function() {
//            var content = $(this).text();
//            if (content.length > showTotalChar) {
//                var con = content.substr(0, showTotalChar);
//                var hcon = content.substr(showTotalChar, content.length - showTotalChar);
//                var txt= con +  '<span class="dots">...</span><span class="morectnt"><span>' + hcon + '</span>&nbsp;&nbsp;<a href="" class="showmoretxt">' + showChar + '</a></span>';
//                $(this).html(txt);
//            }
//        });
//        
//        $(".showmoretxt").click(function() {
//            if ($(this).hasClass("sample")) {
//                $(this).removeClass("sample");
//                $(this).text(showChar);
//            } else {
//                $(this).addClass("sample");
//                $(this).text(hideChar);
//            }
//            $(this).parent().prev().toggle();
//            $(this).prev().toggle();
//            return false;
//        });

})( jQuery );


function load_more_pg_walls(uid,pagenum)
{
    jQuery('.pg-group-wall-load-post span').hide();
    jQuery('.pg-group-wall-load-post .pm-loader').show();
    var data = {action: 'pm_load_pg_walls', 'uid': uid,'page':pagenum};
    
    jQuery.post(pm_ajax_object.ajax_url, data, function (response) {
        if(response)
        {
            jQuery('.pg-group-wall-load-post').remove();
            jQuery('.pg-group-wall-wrap').append(response);
            var pmDomColor = jQuery(".pmagic").children("a").css('color');
            jQuery(".pm-color").css('color', pmDomColor);
            jQuery(".pg-group-wall-comment-thread").css('border-left-color', pmDomColor);
            jQuery(".pg-group-wall-comments-count svg").css('fill', pmDomColor);
            jQuery(".pm-section-nav-horizental .pm-border-slide").css('background', pmDomColor);
        
            jQuery(function() 
            {
                var showTotalChar = 250, showChar = pm_group_wall_error_object.more, hideChar = pm_group_wall_error_object.less;
                jQuery('.pg-show').each(function() 
                {
                    var content = jQuery(this).text();
                    if (content.length > showTotalChar) {
                    var con = content.substr(0, showTotalChar);
                    var hcon = content.substr(showTotalChar, content.length - showTotalChar);
                    var txt= con +  '<span class="dots">...</span><span class="morectnt"><span>' + hcon + '</span>&nbsp;&nbsp;<a href="" class="showmoretxt">' + showChar + '</a></span>';
                    jQuery(this).html(txt);
                    }
                });
                jQuery(".showmoretxt").click(function() 
                {
                    if (jQuery(this).hasClass("sample")) {
                    jQuery(this).removeClass("sample");
                    jQuery(this).text(showChar);
                    } else {
                    jQuery(this).addClass("sample");
                    jQuery(this).text(hideChar);
                    }
                    jQuery(this).parent().prev().toggle();
                    jQuery(this).prev().toggle();
                    return false;
                });
             });
        
        
        }
    });
}

function load_more_pg_walls_comments(postid,totalcomments,gid,pagenum,a)
{
    var parentdiv = jQuery(a).parent('.pg-group-wall-more-btn');
    jQuery(a).hide();
    jQuery(parentdiv).children('.pm-loader').show();
    var data = {action: 'pm_load_pg_walls_comments',postid: postid,page:pagenum,gid:gid,totalcomments:totalcomments};
    
    jQuery.post(pm_ajax_object.ajax_url, data, function (response) {
        if(response)
        {
            //xalert(response);
            jQuery(parentdiv).parent('.pg-group-wall-comment-threads').append(response);
            jQuery(parentdiv).remove();
            var pmDomColor = jQuery(".pmagic").children("a").css('color');
            jQuery(".pg-group-wall-comment-thread").css('border-left-color', pmDomColor);
            jQuery(".pg-group-wall-comments-count svg").css('fill', pmDomColor);
            jQuery(".pm-section-nav-horizental .pm-border-slide").css('background', pmDomColor);
        }
    });
}

function pg_delte_wall_confirm(message)
{
    if(confirm(message))
    {
        return true;
    }
    else
    {
        return false;
    }

}
    //Profile Page Popup
 function pg_open_comment_form(id)
 {
    jQuery(id).show();
    jQuery(".pm-popup-mask").show();
    jQuery(".pm-popup-close ").click(function(){
    jQuery (".pm-popup-mask, .pg-gw-comment-form").hide();
          
          
      }); 
 }

function profile_magic_wallpost_validation()
{
    jQuery('.errortext').html('');
    jQuery('.errortext').hide();
    jQuery('.all_errors').html('');
    jQuery('.pm-warning').removeClass('pm-warning');
    
    jQuery('.pm_select_required').each(function (index, element) {
		var value = jQuery(this).children('select').val();
		var value = jQuery.trim(value);
		if (value == "") {
			jQuery(this).children('select').addClass('pm-warning');
			jQuery(this).children('.errortext').html(pm_error_object.required_field);
			jQuery(this).children('.errortext').show();
		}
	});
	
	jQuery('.pm_textarearequired').each(function (index, element) {
		var value = jQuery(this).val();
		var value = jQuery.trim(value);
		if (value == "") {
			jQuery(this).addClass('warning');
			jQuery(this).parents('.pm-field-input').children('.errortext').html(pm_error_object.required_field);
			jQuery(this).parents('.pm-field-input').children('.errortext').show();
		}
	});
        
        var all_errors = '';
	jQuery('.errortext').each(function () {
		var a = jQuery(this).html();
		all_errors = a + all_errors;
	});
        
        jQuery('.all_errors').html(all_errors);
	var error = jQuery('.all_errors').html();
	if (error == '') {
             jQuery('input[name="pg_wall_submit"]').attr('disabled','disabled');
		return true;
	} else {
		return false;
	}
}