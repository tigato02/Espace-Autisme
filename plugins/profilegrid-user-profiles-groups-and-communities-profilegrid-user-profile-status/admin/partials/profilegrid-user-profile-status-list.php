<?php
$dbhandler = new PM_DBhandler;
$pmrequests = new PM_request;
$textdomain = $this->profile_magic;
$path =  plugin_dir_url(__FILE__); 
$identifier = 'PROLABELS';
$pagenum = filter_input(INPUT_GET, 'pagenum');
$pagenum = isset($pagenum) ? absint($pagenum) : 1;
$limit = 20; // number of rows in page
$offset = ( $pagenum - 1 ) * $limit;
$i = 1 + $offset;
$totalemails = $dbhandler->pm_count($identifier);
$emails =  $dbhandler->get_all_result($identifier,'*',1,'results',$offset,$limit,'id');
$num_of_pages = ceil( $totalemails/$limit);
$pagination = $dbhandler->pm_get_pagination($num_of_pages,$pagenum);
if(isset($_GET['selected']))
{
	$selected = filter_input(INPUT_GET, 'selected', FILTER_DEFAULT, FILTER_REQUIRE_ARRAY);
        $count_selected =  count($selected);
	foreach($selected as $tid)
	{
                $exist_tmpl = $pmrequests->pg_check_email_template_if_used_in_any_group($tid);
                if($exist_tmpl!=false)
                {
                    if($count_selected>1)
                    {
                        $msg = __('One or more email templates you are trying to delete are being used for notifications by a group. Please disassociate them before attempting to delete.','profilegrid-user-profile-status');
                    }
                    else
                    {
                        $msg = sprintf(__('The Email Template you are trying to delete is being used for notifications by group %s. Disassociate the template before deleting.','profilegrid-user-profile-status'),$exist_tmpl);
                    }  
                } 
                else
                {
                    $dbhandler->remove_row($identifier,'id',$tid,'%d');
                }
		
	}
	
        wp_redirect( esc_url_raw('admin.php?page=pm_email_templates') );exit;
}

?>

<div class="pmagic"> 
  
  <!-----Operationsbar Starts----->
  <form name="profile_label_manager" id="profile_label_manager" action="" method="get">
    <input type="hidden" name="page" value="pm_profile_labels_menu" />
    <input type="hidden" name="pagenum" value="<?php echo $pagenum;?>" />
    <div class="operationsbar">
      <div class="pmtitle">
        <?php _e('Profile Labels','profilegrid-user-profile-status');?>
      </div>
      <div class="nav">
        <ul>
          <li><a href="admin.php?page=pm_profile_label">
            <?php _e('New Label','profilegrid-user-profile-status');?>
            </a></li>
            <li class="pm_action_button"><a>
                  <input type="submit" name="delete" value="<?php _e('Delete','profilegrid-user-profile-status');?>" onclick="return check_is_tmpl_associate();" />
            </a></li>
<!--            <li><a href="https://profilegrid.co/documentation/email-templates/" target="_blank">
            <?php _e('Help','profilegrid-user-profile-status');?>
            </a></li>-->
            <div id="pm_import_user_loader" style="display:none;">
              <img src="<?php echo $path;?>images/ajax-loader.gif" />
          </div>
        </ul>
      </div>
    </div>
    <!--------Operationsbar Ends-----> 
    
    <!-------Contentarea Starts-----> 
    
    <!----Table Wrapper---->
    <?php if(isset($emails) && !empty($emails)):?>
    <div class="pmagic-table"> 
      
      <!----Sidebar---->
      
      <table class="pg-email-list">
        <tr>
          <th>&nbsp;</th>
            <th>&nbsp;</th>
          <th><?php _e('SR','profilegrid-user-profile-status');?></th>
          <th><?php _e('Label Title','profilegrid-user-profile-status');?></th>
          <th><?php _e('Border Color','profilegrid-user-profile-status');?></th>
          <th><?php _e('Fill Color','profilegrid-user-profile-status');?></th>
          <th><?php _e('Action','profilegrid-user-profile-status');?></th>
        </tr>
        <?php
	 	
			foreach($emails as $email)
			{
				?>
        <tr>
            <td><input type="checkbox" name="selected[]" class="pg-selected-email-tmpl" value="<?php echo $email->id; ?>" /></td>
          <td><i class="fa fa-envelope" aria-hidden="true"></i></td>
          <td><?php echo $i;?></td>
          <td><?php echo $email->label_title;?></td>
          <td><?php echo $email->border_color;?></td>
          <td><?php echo $email->fill_color;?></td>
          <td><a href="admin.php?page=pm_profile_label&id=<?php echo $email->id;?>">
<!--              <i class="fa fa-eye" aria-hidden="true"></i>-->
            <?php _e('Edit','profilegrid-user-profile-status');?>
            </a></td>
        </tr>
        <?php $i++; }?>
      </table>
    </div>
    
    <?php echo $pagination;?>
    <?php else:?>
	<div class="pg-uim-notice"><?php _e('You haven’t created any email templates yet. Why don’t you go ahead and create one now!','profilegrid-user-profile-status');?></div>
	<?php endif;?>
  </form>
</div>
