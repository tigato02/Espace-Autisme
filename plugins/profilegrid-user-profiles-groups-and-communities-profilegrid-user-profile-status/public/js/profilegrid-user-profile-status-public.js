var statusIndex = 1;
(function( $ ) {
    'use strict';
    
    
     $('#pm-change-status').click(function() {
        callPmPopup("#pm-change-status");
         var pmDomColor = jQuery(".pmagic").find("a").css('color');
         jQuery('#add_status_form .pg-add-status-bg-wrap .pg-status-type input[type=radio]:checked ~ label').css('background-color',pmDomColor);
    });
    
    $('#pm-show-profile-image #pm-change-image').click(function(){
        callPmPopup("#pm-show-profile-image");
    });
    
    
     $('#pm-view-status').click(function() {
       var speed = parseInt(pm_slider_obj.pm_profile_status_appearance_time);
       if(speed==0)
       {
         showuserstatus(statusIndex);
       }
       else
       {
           $('#pg-status-slider').interSlider({
                delay: speed
            });
       }
        callPmPopupStatus("#pm-view-status");
        
    });
    
    $('input[name="status_type"]').click(function(){
        var pmDomColor = jQuery(".pmagic").find("a").css('color');
        jQuery('#add_status_form .pg-add-status-bg-wrap .pg-status-type input[type=radio] ~ label').css('background-color','#E4E4E4');
         jQuery('#add_status_form .pg-add-status-bg-wrap .pg-status-type input[type=radio]:checked ~ label').css('background-color',pmDomColor);
        var statustype = $("input[name='status_type']:checked").val();
        if(statustype=='text')
        {
            $('#pg-status-text-options').show();
            $('#pg-status-image-options').hide();
            $("#add_status_form .pg-add-status-bg-wrap .pg-status-type label").addClass("test");
 
        }
        else
        {
             $('#pg-status-text-options').hide();
             $('#pg-status-image-options').show();
             $("#add_status_form .pg-add-status-bg-wrap .pg-status-type label").removeClass("test");
    
          
        }
    });
 
      $('input[name="background_color"]').click(function(){
        var bgcolor = $("input[name='background_color']:checked").val();
        $('#status_text').css('background-color',bgcolor);
    });
   
   
    
    $('#status_text').on('keyup', function(e) {
    var that = $(this),
        textLength = that.val().length;
    
    if(textLength < 30) {
       that.css('font-size', '70px');
    }else if(textLength < 40) {
        that.css('font-size', '60px');
    }else if(textLength < 70) {
        that.css('font-size', '30px');
    } else if(textLength < 90) {
         that.css('font-size', '20px');
    } else  {
         that.css('font-size', '16px');
    } 
 
});


$('#status_image').bind('change', function () {
  var filename = $("#status_image").val();
  if (/^\s*$/.test(filename)) {
    $(".pg-status-file-upload").removeClass('pg-image-active');
    $("#pg-noFile").text("No file chosen..."); 
  }
  else {
    $(".pg-status-file-upload").addClass('pg-image-active');
    $("#pg-noFile").text(filename.replace("C:\\fakepath\\", "")); 
  }
});

    var pmDomColor = $(".pmagic").find("a").css('color');
    $(".pg-file-select-button").css('background', pmDomColor);
    $(".pg-choose-status-image").css('border-color',pmDomColor);
    $(".pg-status-seen").css('background', pmDomColor);
    $(".pm-group-view .pm-profile-image.pm-has-unseen-status").css('border-color',pmDomColor);
    
   $('.pg-status-seen').click(function() {
        $(this).parent('li').children(".pg-status-user-seen").toggleClass('pg-user-visit');
    });
   
    
      $('.pg-status-delete svg').click(function() {
      $(this).closest(".pg-status-delete").find('.pg-status-delete-button').toggle();
    });
    


$(document).ready(function(){

 $(".pg-status-delete-icon").click(function(){
 $(this).closest('.pg-status-delete').find('.pg-status-delete-button').toggleClass("pg-status-hide");
 
 });

});

jQuery(' .pmstatus_popup_close').on('click', function(e) {
            jQuery(".pg-status-user-seen").removeClass('pg-user-visit');
             jQuery('.pm-status-popup-mask, #pm-view-status-dialog').hide();
});

    
})( jQuery );





function plusUserStatus(n) {
  showuserstatus(statusIndex += n);
}

function showuserstatus(n) {

  var i;
  var x = jQuery('#pg-status-slider').children('li');
  if (n > x.length) {statusIndex = 1}
  if (n < 1) {statusIndex = x.length}
  for (i = 0; i < x.length; i++) {

    jQuery('#pg-status-slider').children('li').eq(i).hide();
  }
  jQuery('#pg-status-slider').children('li').eq(statusIndex-1).fadeIn(1000); 
    var viewer_id = jQuery('#pg-status-slider').children('li').eq(statusIndex-1).data('uid');
    var status_id = jQuery('#pg-status-slider').children('li').eq(statusIndex-1).data('statusid');
    var statusuid = jQuery('#pg-status-slider').children('li').eq(statusIndex-1).data('statusuid');
                               
    if(viewer_id!=statusuid)
    {
         pg_add_user_status_views(status_id,viewer_id);
    }
    
   
//  alert(slideIndex);
}

function pg_validate_user_status()
{
    jQuery('.errortext').html('');
    jQuery('.errortext').hide();
    jQuery('.all_errors').html('');
    jQuery('.warning').removeClass('warning');
    var statustype = jQuery("input[name='status_type']:checked").val();
    if(statustype=='text')
    {
        var text = jQuery("#status_text").val();
        var value = jQuery.trim(text);
        if (value == "") {
                jQuery("#status_text").addClass('warning');
                jQuery(".pm-status-field").children('.errortext').html(pm_error_object.required_field);
                jQuery(".pm-status-field").children('.errortext').show();
                return false;
        }
        else
        {
            jQuery('#add_status').attr('disabled','disabled');
            return true;
        }
        
    }
    else
    {
        var filename = jQuery("#status_image").val();
        if (/^\s*$/.test(filename)) {
          jQuery(".pg-choose-status-image").children('.errortext').html(pm_error_object.required_field);
	  jQuery(".pg-choose-status-image").children('.errortext').show();
          return false;
        }
        else
        {
            
		var val = filename.toLowerCase();
		var allowextensions = 'jpg|jpeg|png|gif';
		allowextensions = allowextensions.toLowerCase();
		var regex = new RegExp("(.*?)\.(" + allowextensions + ")$");
		if(!(regex.test(val)) && val!="") 
                {
                    jQuery(".pg-choose-status-image").children('.errortext').html(pm_error_object.file_type);
                    jQuery(".pg-choose-status-image").children('.errortext').show();
                    return false;
		}
                else
                {
                    jQuery('#add_status').attr('disabled','disabled');
                    return true;
                }
        }
        
    }
    
   
    
}

function pg_reset_status_form()
{
    jQuery('#pg-status-text-options').hide();
    jQuery('#pg-status-image-options').show();
    jQuery("#add_status_form .pg-add-status-bg-wrap .pg-status-type label").removeClass("test");
    jQuery('#add_status_form .pg-add-status-bg-wrap .pg-status-type input[type=radio]:checked ~ label').removeAttr('style');
    jQuery("#add_status_form").trigger("reset");
}

function pg_delete_user_status(status_id)
{
    var data = {action: 'pm_delete_user_status',status_id:status_id};
    jQuery.post(pm_ajax_object.ajax_url, data, function (response) {
        window.location.reload();
    });
}

function callPmPopupStatus(dialog) {
    var pmId = dialog + "-dialog";
    jQuery(pmId).siblings('.pm-status-popup-mask').show();
    jQuery(pmId).show();
    jQuery('.pm-status-popup-container').css("animation", "pm-popup-in 0.3s ease-out 1");
}