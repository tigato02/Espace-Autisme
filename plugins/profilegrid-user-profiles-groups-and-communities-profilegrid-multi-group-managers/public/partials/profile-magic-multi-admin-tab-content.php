<div id="pg-edit-admins" class="pm-blog-desc-wrap pm-difl pm-section-content">
    <div class="pg-group-setting-blog">
        <input type="hidden" id="pg-groupid" name="pg-groupid" value="<?php echo esc_attr($gid); ?>" />
        <div id="pg-group-setting-admins-batch" class="pg-group-setting-member-batch pm-dbfl pm-pad10" style="display:none;">
<!--            <div class="pm-difl pg-group-setting-blog-link"><a onclick="pg_edit_admin_bulk_popup('admins', 'remove_admin_bulk', '<?php echo $gid; ?>')" class="pm-remove"><?php _e('Remove', 'profilegrid-multi-group-managers'); ?></a></div>-->
            <div class="pm-difl pg-group-setting-blog-link"><a onclick="pg_edit_admin_bulk_popup('admins', 'message_admins_bulk', '<?php echo $gid; ?>')"><?php _e('Message', 'profilegrid-multi-group-managers'); ?></a></div>
        </div>
        <div class="pg-group-setting-head pm-dbfl" id="pg-members-setting-head">
            <div class="pg-group-sorting-ls pg-members-sortby pm-difl ">
                <div class="pg-sortby-alpha pm-difl">
                    Sort by
                    <span class="pg-sort-dropdown pm-border">
                        <select class="pg-custom-select" name="admin_sort_by" id="admin_sort_by" onchange="pm_filter_admins(1)">
                            <option value="name_asc"><?php _e('Alphabetically A-Z', 'profilegrid-multi-group-managers'); ?></option>
                            <option value="name_desc"><?php _e('Alphabetically Z-A', 'profilegrid-multi-group-managers'); ?></option>
                            <option value="latest_first"><?php _e('Latest First', 'profilegrid-multi-group-managers'); ?></option>
                            <option value="oldest_first"><?php _e('Oldest First', 'profilegrid-multi-group-managers'); ?></option>
                            <option value="suspended"><?php _e('Suspended', 'profilegrid-multi-group-managers'); ?></option>
                        </select>
                    </span>
                </div>
            </div>
            <div class="pg-group-sorting-rs pm-difr">
                <div class="pm-difl pg-members-sortby">&nbsp;</div>
                <div class="pm-difl pg-add-member"><a onclick="pg_edit_admin_popup('admins','add_admin','','<?php echo $gid;?>')"><?php _e('Add','profilegrid-multi-group-managers');?></a></div> 
                <div class=" pg-member-search pm-difl"><input type="text" name="admin_search" id="admin_search" placeholder="<?php _e('Search', 'profilegrid-multi-group-managers'); ?>" onkeyup="pm_filter_admins(1)"></div>
            </div>
        </div>

        <div class="" id="pm-edit-admin-member-html-container">
            <?php
            $pmrequests = new Profilegrid_Group_Multi_Admins_Request();
            $pmrequests->pm_get_all_admins_from_group($gid, $pagenum = 1);
            ?>
        </div>
    </div>
</div>
