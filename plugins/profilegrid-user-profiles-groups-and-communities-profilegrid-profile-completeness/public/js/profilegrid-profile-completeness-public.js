 
jQuery( document ).ready(function() {
 var pmDomColor = jQuery(".pmagic").find("a").css('color');
    jQuery(".pm-color").css('color', pmDomColor);
    jQuery( ".pg-profile-progress span" ).css('background', pmDomColor); 
});
