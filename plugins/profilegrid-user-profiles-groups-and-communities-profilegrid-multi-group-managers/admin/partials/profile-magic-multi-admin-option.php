<?php
$dbhandler = new PM_DBhandler;
$pmrequests = new PM_request;
$id = filter_input(INPUT_GET, 'id');

if($id == 0)
{
    $group_leaders = array();
    $secondary_admins = array();
    $primary_admin = array();
}
else
{
    $identifier = 'GROUPS';
    $row = $dbhandler->get_row($identifier,$id);
    $group_leaders = maybe_unserialize($row->group_leaders);
    
    if(isset($group_leaders['primary']))
    {
        $primary_admin[] = $group_leaders['primary'];
    }
    else
    {
        $primary_admin = array();
    }
    
    if(is_array($group_leaders))
    {
        $secondary_admins =  array_diff($group_leaders, $primary_admin);
    }
    else
    {
        $secondary_admins = array();
    }
}

$meta_query_array = $pmrequests->pm_get_user_meta_query( array('gid'=>$id));
$args = array('key' => 'pm_group','value' => sprintf(':"%s";',$id),'compare' => 'like');
$user_query =  $dbhandler->pm_get_all_users_ajax('',$meta_query_array);
$total_users = $user_query->get_total();
$gp_users = $user_query->get_results();
?>
 <div class="uimrow">
                <div class="uimfield">
            <?php _e('Primary Manager:', 'profilegrid-multi-group-managers'); ?>
                </div>
                <div class="uiminput pm_primary_admin">
                    <select name="group_leaders[primary]" class="group_leader_primary" style="width:50%">
                        <option></option>
                        <?php foreach ($gp_users as $gp_user)
                        {
                            $path =  plugin_dir_url(__FILE__);
                            $avatarid = $pmrequests->profile_magic_get_user_field_value($gp_user->ID,'pm_user_avatar');
                            if(isset($avatarid) && $avatarid!='')
                            {
                                     $pm_avatar =  wp_get_attachment_url($avatarid,array($size,$size),false,$args);
                                     if(!empty($pm_avatar))
                                     {
                                            $default_avatar_path = $pm_avatar;	 
                                     }              
                            }
                            else
                            {
                                   $default_avatar_path = $path.'images/default-user.png';
                            } 
                            ?>
                        <option value="<?php echo $gp_user->ID; ?>" <?php if(isset($primary_admin[0]) && $primary_admin[0] == $gp_user->ID) echo 'selected'; ?>><?php echo $gp_user->user_login; ?></option>                
                        <?php } ?>
                    </select>
                    <div class="errortext"></div>
                    <div class="user_name_error"></div>
                </div>
                <div class="uimnote"><?php _e('Select from existing users. Start typing for real-time search.', 'profilegrid-multi-group-managers'); ?></div>
            </div>


 <div class="uimrow">
        <div class="uimfield">
    <?php _e('Secondary Managers:', 'profilegrid-multi-group-managers'); ?>
        </div>
        <div class="uiminput pm_secondary_admin">
            <select name="group_leaders[]" class="group_leader_secondary" multiple="multiple">
                <option></option>
                <?php foreach ($gp_users as $gp_user): ?>
                    <option value="<?php echo $gp_user->ID; ?>" <?php if (in_array($gp_user->ID, $secondary_admins)) echo 'selected'; ?>  data-img="<?php echo $default_avatar_path; ?>"><?php echo $gp_user->user_login; ?></option>                
    <?php endforeach; ?>
            </select>
            <div class="errortext"></div>
            <div class="user_name_error"></div>
        </div>
        <div class="uimnote"><?php _e('Select from existing users. Start typing for real-time search.', 'profilegrid-multi-group-managers'); ?></div>
    </div>      