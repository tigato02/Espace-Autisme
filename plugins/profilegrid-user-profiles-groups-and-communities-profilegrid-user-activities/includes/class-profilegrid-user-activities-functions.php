<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
class Profilegrid_User_Activities_Functions
{
    public function user_activities_image($activity)
    {
        $dbhandler = new PM_DBhandler;
        $pmrequests = new PM_request;
        $type = $activity->type;
        $image='';
        switch($type)
        {
            case 'user':
                $image = get_avatar($activity->uid,50,'',false,array('class'=>'pm-user user-profile-image','force_display'=>true));
                break;
            case 'group':
                $row = $dbhandler->get_row('GROUPS',$activity->gid);
                $image = $pmrequests->profile_magic_get_group_icon($row);
                break;
            case 'blog':
            case 'group_wall':
                $meta = maybe_unserialize($activity->meta);
                $postid = $meta['post_id'];
                $image = get_the_post_thumbnail($postid);
                break;
        }
        return $image;
    }
    public function users_activities_html($limit,$order,$groups)
    {
            $dbhandler = new PM_DBhandler;
            $pmrequests = new PM_request;
            $identifier = 'ACTIVITIES';  
            $offset = 0;
            if($groups=='all')
            {
                $where = 1;
            }
            else
            {
                $where = array('gid'=>$groups);
            }
            $sort = ($order=='desc')?true:false;
            $id = 'pg_activities_'. rand(0,1000);
            $speed = ($dbhandler->get_global_option_value('pm_speed_user_activities')=="")?300:$dbhandler->get_global_option_value('pm_speed_user_activities');
            $activities = $dbhandler->get_all_result($identifier,'*',$where,'results', $offset, $limit,'id',$sort);
            echo '<div id="'.$id.'" class="pg-user-activities pg-activities-box"> <ul style="margin-top:0px">';
            if(isset($activities) && !empty($activities)):
            foreach($activities as $activity)
            {
                $avatar = $this->user_activities_image($activity);
                $timestamp = $activity->timestamp; // Assuming $activity->timestamp is a Unix timestamp
                $dt = get_date_from_gmt($timestamp, 'Y-m-d H:i:s');
                echo '<li>'
                . '<div class="pg-user-activity-content">'
                  . '<div class="pg-user-activity-avatar">'.$avatar.'</div>'
                        .'<div class="pg-user-activity-header">'
                    .$activity->activities.''
                        . '<div class="pg-user-activity-time-since">'.sprintf( _x( '%s ago' , '%s = human-readable time difference','profilegrid-user-profiles-groups-and-communities' ), human_time_diff( strtotime($dt), current_time( 'timestamp' ) ) ).'</div>'
                         .'</div>'
                  
                        . '</div>'
                        . '</li>';
            }
            else:
                echo '<div class="pg-info-error">'.__('There is no activity track yet.','profilegrid-user-activities').'</div>';
            endif;
            echo '</ul></div>';
            //return $activities_id; 
            ?>
            <script>
            jQuery('#<?php echo $id;?>').vTicker({ 
                speed: <?php echo $speed;?>,
               pause: 3000,
               showItems:<?php echo $limit;?>,
               animation: 'fade',
               mousePause: true,
               direction: 'down',
                height: 0,
            });
            </script>
<?php

    }
    
}


