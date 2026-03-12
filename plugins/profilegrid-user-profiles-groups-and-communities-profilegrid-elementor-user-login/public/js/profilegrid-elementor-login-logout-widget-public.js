 (function (jQuery) {
    'use strict';
 })(jQuery); 
 
      function pg_elementor_login()
      {
       
          if(jQuery('#pm_elementor_login_form #elementor-login-email').val().trim()!='' && jQuery('#pm_elementor_login_form #elementor-login-password').val()!='')
    {
   jQuery("#pm_elementor_login_form").ajaxForm({
        success: function (response) 
        {
            if (response =="1")
            {
               if (jQuery('#redirect_url').val()!="0")
               {
                window.location = jQuery('#redirect_url').val();
               }
               else
               {
                jQuery('#elementor-login-error').html("Logged in Successfully");
               }
            }
            else
            {
                 jQuery('#elementor-login-error').html(response);
            }
         
       //jQuery('#elementor-login-error').html(response);
  }
    }).submit();
    }
     else
    {
       jQuery('#elementor-login-error').html('Please Enter the Username or Password!');
    }
      }
      
      