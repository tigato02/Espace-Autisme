<?php
$dbhandler = new PM_DBhandler;
$pmrequests = new PM_request;
$path =  plugin_dir_url(__FILE__);
$identifier = 'SETTINGS';
?>

<div class="uimagic">
  <form name="pm_demo_import" id="pm_demo_import" method="post" action="<?php echo admin_url( 'admin-ajax.php' );?>">
    <!-----Dialogue Box Starts----->
    <div class="content">
      <div class="uimheader">
        <?php _e( 'Import Demo Content','profilegrid-demo-content' ); ?>
      </div>
     
      <div class="uimsubheader">
        <?php
		echo _e('Running the Demo multiple times may result in duplicate Users and Groups.','profilegrid-demo-content');
		?>
      </div>
    
        <div class="uimrow">
        <div class="uimfield">
          <?php _e( 'Choose Number of groups','profilegrid-demo-content' ); ?>
        </div>
        <div class="uiminput">
            <select name="group_count">
                <?php for($i=1;$i<=10;$i++): ?>
                <option value="<?php echo $i;?>"><?php echo $i; ?></option> 
                <?php endfor;?>
            </select>
            
        </div>
        <div class="uimnote"><?php _e("Set maximum number of demo groups you wish to create.",'profilegrid-demo-content');?></div>
      </div>
        
      <div class="uimrow">
        <div class="uimfield">
          <?php _e( 'Number of Members in each Group','profilegrid-demo-content' ); ?>
        </div>
        <div class="uiminput">
            <select name="members_count">
                <?php for($i=1;$i<17;$i++): ?>
                <option value="<?php echo $i;?>"><?php echo $i; ?></option> 
                <?php endfor;?>
            </select>
            
        </div>
        <div class="uimnote"><?php _e("Set maximum number of demo users within each demo group.",'profilegrid-demo-content');?></div>
      </div>
        
 
      <div class="buttonarea"> 
          <a href="admin.php?page=pm_settings">
        <div class="cancel">&#8592; &nbsp;
          <?php _e('Cancel','profilegrid-demo-content');?>
        </div>
        </a>
         <?php wp_nonce_field('pm_demo_import'); ?>
           <input type="hidden" name="action" value="pm_demo_content" id="action" />
           <input type="submit" value="<?php _e('Import','profilegrid-demo-content');?>" name="submit_demo_content" id="submit_demo_content" onclick="return pm_demo_content()" />
        <div id="pm_import_demo_loader" style="display:none;">
            <img src="<?php echo $path;?>images/ajax-loader.gif" />
        </div>
        
      </div>
    </div>
   
  </form>
    

    <div id="pm_import_hidden_field" class="pg-demo-content-notification" style="display:none;">
     
    </div> 
    
</div>
