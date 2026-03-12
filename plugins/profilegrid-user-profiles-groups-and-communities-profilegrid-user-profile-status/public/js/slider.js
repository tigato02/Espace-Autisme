jQuery.fn.interSlider = function(options){
	
	var settings = jQuery.extend({
		delay: 3000,
		fadeTime:500,
		pauseOnHover : false,
		showNavigation:false,
		transitionEffect:"fadeIn"
	}, options );
        
	var isPaused = false;
        var time = 0;
	var images = new Array();
	var slider=this;
        var initindex = 0;
	this.addClass('interSlider');
	var sources = this.find('.pg-status-slide');
	this.find('pg-status-slide').remove().promise().done(function(){
		slider.addClass('loading');
	});
	
	
	//lazy loading of images
	jQuery.each(sources,function(index){
			images.push(this);	
	}).promise().done(function(){
		slider.removeClass('loading');
		jQuery.each(images,function(index){
			slider.find('li').eq(index).append(this).hide(0);
		});
	});
	
	var repeat;
	var startSlider = function(){
            
		if(slider.find('li:visible').length==0){
		
			slider.find('li').first().append(images[0]).hide(0).fadeIn(settings.fadeTime,function(){
				addProgressBar(0);
				animateProgressBar(0);
			});
		} else {
		clearInterval(repeat);
		repeat = setInterval(startSlider,settings.delay+settings.fadeTime*2);
                //console.log(repeat);
			var index = slider.find('li:visible').index();
                        
                       // console.log(index);
			slider.find('li').eq(index).fadeOut(settings.fadeTime,function(){
				removeProgressBars();
                                var viewer_id = slider.find('li').eq(index).data('uid');
                                var status_id = slider.find('li').eq(index).data('statusid');
                                var statusuid = slider.find('li').eq(index).data('statusuid');
                                //console.log(viewer_id);
                               // console.log(status_id);
                                if(viewer_id!=statusuid)
                                {
                                    pg_add_user_status_views(status_id,viewer_id);
                                }
				addProgressBar((index+1)%slider.find('li').length);
				slider.find('li').eq((index+1)%slider.find('li').length).fadeIn(settings.fadeTime,function(){
				animateProgressBar((index+1)%slider.find('li').length);
				});
                                
                                if(index==slider.find('li').length-1)
                                {
                                    clearTimeout(startSlider);
                                    clearInterval(repeat);
                                    removeProgressBars();
                                    jQuery(".pg-status-user-seen").removeClass('pg-user-visit');
                                    jQuery('.pm-status-popup-mask, #pm-view-status-dialog').hide();
                                    jQuery('#pm-show-profile-image').removeClass('pm-has-unseen-status');
                                    
                                }
                                
			});
                        
                       
		}
                 if(!isPaused) {
                    time++;
                   
                 }
                 
	}
	var initSlider = function(){
		repeat = setInterval(startSlider,settings.delay+settings.fadeTime);
		setTimeout(startSlider,0);
	}
	setTimeout(initSlider,0);
	jQuery(' .pm-popup-close').on('click', function(e) {
            clearTimeout(startSlider);
            clearInterval(repeat);
            removeProgressBars();
            jQuery(".pg-status-user-seen").removeClass('pg-user-visit');
             jQuery('.pm-status-popup-mask, #pm-view-status-dialog').hide();
            });
	
	var removeProgressBars=function(){
		slider.find('li .pg-status-slide div').find('.progressbar_container').remove();
	}
	var addProgressBar = function(index){
		slider.find('li .pg-status-slide div').eq(index).append(jQuery('<div class="progressbar_container"><div class="progressBar"></div></div>'));
	}
	var animateProgressBar = function(index){
		slider.find('li .pg-status-slide div').eq((index)%slider.find('li .pg-status-slide div').length).find('.progressBar').animate({width:"100%"},settings.delay,"linear");
               
        }
	
//	jQuery(document).on({
//		"mouseenter":function(){
//                    isPaused = true;
//                    slider.find('.progressBar').animate().stop();
//                    clearTimeout(startSlider);
//                    clearInterval(repeat);
//                   
//                    //slider.find(this).stop().show().fadeTo(settings.delay,1);
//		},
//		"mouseleave":function(){
//                    isPaused = false;
//                    //alert(time);
//                    slider.find('.progressBar').animate({width:"100%"},settings.delay - time*1000,"linear");
//                    repeat = setInterval(startSlider,settings.delay - time*1000 );
//                    //console.log(settings.delay - time*1000);
//                }
//	},'.interSlider li');
        
       
}

function pg_add_user_status_views(status_id,viewer_id)
{

    var data = {action: 'pm_update_user_status_views',status_id:status_id,viewer_id:viewer_id};
    jQuery.post(pm_ajax_object.ajax_url, data, function (response) {
        console.log(response);
    });
}
