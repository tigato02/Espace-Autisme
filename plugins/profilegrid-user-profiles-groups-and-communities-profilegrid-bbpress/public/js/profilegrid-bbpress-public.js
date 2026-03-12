(function( $ ) {
	'use strict';
   $( "#bbpress_forum_container").tabs(); 
 })( jQuery );
 
 function load_more_pg_bbpress_topics(uid,pagenum)
 {
    jQuery('.pg-bbpress-topics-load-post').children('span').hide();
    jQuery('.pg-bbpress-topics-load-post').children('.pm-loader').show();
     var data = {action: 'pm_load_pg_bbpress_topics',uid: uid,pagenum:pagenum};
        jQuery.post(pm_ajax_object.ajax_url, data, function (response) {
        if(response)
        {
            //xalert(response);
            jQuery('.pg-bbpress-topics-load-post').remove();
            jQuery('#pg_bbpress_topic_started').append(response);
            var pmdomcolor = pm_get_dom_color();
            jQuery('.pm-loader').css('border-top-color',pmdomcolor);
        }
    });
 }
 
 function load_more_pg_bbpress_replies(uid,pagenum)
 {
    jQuery('.pg-bbpress-replies-load-post').children('span').hide();
    jQuery('.pg-bbpress-replies-load-post').children('.pm-loader').show();
     var data = {action: 'pm_load_pg_bbpress_replies',uid: uid,pagenum:pagenum};
        jQuery.post(pm_ajax_object.ajax_url, data, function (response) {
        if(response)
        {
            //xalert(response);
            jQuery('.pg-bbpress-replies-load-post').remove();
            jQuery('#pg_bbpress_replies_created').append(response);
            var pmdomcolor = pm_get_dom_color();
            jQuery('.pm-loader').css('border-top-color',pmdomcolor);
        }
    });
 }
 
 function load_more_pg_bbpress_favorites(uid,pagenum)
 {
    jQuery('.pg-bbpress-favorites-load-post').children('span').hide();
    jQuery('.pg-bbpress-favorites-load-post').children('.pm-loader').show();
     var data = {action: 'pm_load_pg_bbpress_favorites',uid: uid,pagenum:pagenum};
        jQuery.post(pm_ajax_object.ajax_url, data, function (response) {
        if(response)
        {
            //xalert(response);
            jQuery('.pg-bbpress-favorites-load-post').remove();
            jQuery('#pg_bbpress_favorites').append(response);
            var pmdomcolor = pm_get_dom_color();
            jQuery('.pm-loader').css('border-top-color',pmdomcolor);
        }
    });
 }
 
 function pg_remove_user_favorite_topic(a,uid,topic_id,pagenum)
 {
    jQuery(a).html('<div class="pm-loader"></div>');
    var pmdomcolor = pm_get_dom_color();
    jQuery('.pm-loader').css('border-top-color',pmdomcolor);
    var data = {action: 'pm_remove_bbpress_favorite_topic',uid: uid,topic_id:topic_id,pagenum:pagenum};
    jQuery.post(pm_ajax_object.ajax_url, data, function (response) {
        if(response)
        {
            pg_update_favorite_topic_count(uid);
            jQuery('#pg_bbpress_favorites').html(response);
            var pmdomcolor = pm_get_dom_color();
            jQuery('.pm-loader').css('border-top-color',pmdomcolor);
        }
    });
 }
 
 function pg_update_favorite_topic_count(uid)
 {
      var data = {action: 'pg_update_favorite_topic_count',uid: uid};
    jQuery.post(pm_ajax_object.ajax_url, data, function (response) {
        if(response)
        {
            jQuery('#pg_bbpress_total_favorites').html(response);
        }
    });
 }
 
 function pg_update_subscribed_count(uid)
 {
      var data = {action: 'pg_update_user_subscribed_count',uid: uid};
    jQuery.post(pm_ajax_object.ajax_url, data, function (response) {
        if(response)
        {
            jQuery('#pg_bbpress_total_subscription').html(response);
        }
    });
 }
 
 function load_more_pg_bbpress_subscribed(uid,pagenum)
 {
    jQuery('.pg-bbpress-subscribed-load-post').children('span').hide();
    jQuery('.pg-bbpress-subscribed-load-post').children('.pm-loader').show();
     var data = {action: 'pm_load_pg_bbpress_subscribed',uid: uid,pagenum:pagenum};
        jQuery.post(pm_ajax_object.ajax_url, data, function (response) {
        if(response)
        {
            //xalert(response);
            jQuery('.pg-bbpress-subscribed-load-post').remove();
            jQuery('#pg_bbpress_subscribed').append(response);
            var pmdomcolor = pm_get_dom_color();
            jQuery('.pm-loader').css('border-top-color',pmdomcolor);
        }
    });
 }
 
 function pg_remove_user_subscribed_topic(a,uid,topic_id,pagenum)
 {
    jQuery(a).html('<div class="pm-loader"></div>');
    var pmdomcolor = pm_get_dom_color();
    jQuery('.pm-loader').css('border-top-color',pmdomcolor);
    var data = {action: 'pm_remove_bbpress_subscribed_topic',uid: uid,topic_id:topic_id,pagenum:pagenum};
    jQuery.post(pm_ajax_object.ajax_url, data, function (response) {
        if(response)
        {
            pg_update_subscribed_count(uid);
            jQuery('#pg_bbpress_subscribed').html(response);
            var pmdomcolor = pm_get_dom_color();
            jQuery('.pm-loader').css('border-top-color',pmdomcolor);
        }
    });
 }