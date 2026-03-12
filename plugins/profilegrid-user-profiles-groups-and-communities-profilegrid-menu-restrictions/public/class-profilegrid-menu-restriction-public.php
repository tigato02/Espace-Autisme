<?php

/**
 * The public-facing functionality of the plugin.
 *
 * @link       http://example.com
 * @since      1.0.0
 *
 * @package    Profilegrid_Menu_Restriction
 * @subpackage Profilegrid_Menu_Restriction/public
 */

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the profilegrid menu restriction, version, and two examples hooks for how to
 * enqueue the public-facing stylesheet and JavaScript.
 *
 * @package    Profilegrid_Menu_Restriction
 * @subpackage Profilegrid_Menu_Restriction/public
 * @author     Your Name <email@example.com>
 */
class Profilegrid_Menu_Restriction_Public {

    /**
     * The ID of this plugin.
     *
     * @since    1.0.0
     * @access   private
     * @var      string    $profilegrid_menu_restriction    The ID of this plugin.
     */
    private $profilegrid_menu_restriction;

    /**
     * The version of this plugin.
     *
     * @since    1.0.0
     * @access   private
     * @var      string    $version    The current version of this plugin.
     */
    private $version;
    private $pg_block_context;
    private $pg_group_leader_cache = array();

    /**
     * Initialize the class and set its properties.
     *
     * @since    1.0.0
     * @param      string    $profilegrid_menu_restriction       The name of the plugin.
     * @param      string    $version    The version of this plugin.
     */
    public function __construct($profilegrid_menu_restriction, $version) {
        $this->profilegrid_menu_restriction = $profilegrid_menu_restriction;
        $this->version = $version;
        $this->pg_block_context = null;
    }

    /**
     * Register the stylesheets for the public-facing side of the site.
     *
     * @since    1.0.0
     */
    public function enqueue_styles() {

        /**
         * This function is provided for demonstration purposes only.
         *
         * An instance of this class should be passed to the run() function
         * defined in Profilegrid_Menu_Restriction_Loader as all of the hooks are defined
         * in that particular class.
         *
         * The Profilegrid_Menu_Restriction_Loader will then create the relationship
         * between the defined hooks and the functions defined in this
         * class.
         */
        wp_enqueue_style($this->profilegrid_menu_restriction, plugin_dir_url(__FILE__) . 'css/profilegrid-menu-restriction-public.css', array(), $this->version, 'all');
    }

    /**
     * Register the JavaScript for the public-facing side of the site.
     *
     * @since    1.0.0
     */
    public function enqueue_scripts() {

        /**
         * This function is provided for demonstration purposes only.
         *
         * An instance of this class should be passed to the run() function
         * defined in Profilegrid_Menu_Restriction_Loader as all of the hooks are defined
         * in that particular class.
         *
         * The Profilegrid_Menu_Restriction_Loader will then create the relationship
         * between the defined hooks and the functions defined in this
         * class.
         */
        wp_enqueue_script($this->profilegrid_menu_restriction, plugin_dir_url(__FILE__) . 'js/profilegrid-menu-restriction-public.js', array('jquery'), $this->version, false);
    }

    public function pg_restrict_menu_items($items) {
        if (class_exists('Profile_Magic') ) 
            {
            $pmrequests = new PM_request;
            $currnt_loggedin_user = wp_get_current_user();
            $gids = get_user_meta($currnt_loggedin_user->ID, 'pm_group', true);
            $gid = $pmrequests->pg_filter_users_group_ids($gids);
            $leaders = array();
            $child_menu_item = array();
            $group_leaders = array();
            $non_loggedin_status='';
            //print_r(is_user_logged_in());
            if ( is_user_logged_in() ) 
            {
                $status = is_user_logged_in();
            } 
            else 
            {
                $status = is_user_logged_in();
            }
             
            if (!empty($items)) {
                $pg_visible = true;
                if (isset($item->menu_item_parent) && in_array($item->menu_item_parent, $child_menu_item)) {
                    $pg_visible = false;
                }
                foreach ($items as $key => $item) {  
                    
                    $saved_meta = get_post_meta($items[$key]->ID, 'pg_nav_menu_visibility_option', true);
                    $saved_group_meta = get_post_meta($items[$key]->ID, 'pg_nav_menu_selected_groups', true);
                    $saved_groups = unserialize($saved_group_meta);
                    //@$visibility = metadata_exists('nav_menu_item', $items[$key]->ID, 'pg_nav_menu_visibility_option');
                    //@$groups = metadata_exists('nav_menu_item', $items[$key]->ID, 'pg_nav_menu_selected_groups');
                   //echo $saved_meta.'-';
                    $visibility = false;
                    $groups = false;
                    if (is_object($item) && isset($item->ID)) {
                        $item_id = $item->ID;

                        $visibility_meta = get_post_meta($item_id, 'pg_nav_menu_visibility_option', true);
                        $groups_meta = get_post_meta($item_id, 'pg_nav_menu_selected_groups', true);

                        $visibility = !empty($visibility_meta);
                        $groups = !empty($groups_meta);
                    }
                    $group_leaders = array();
                    if (!empty($saved_groups)):
                        foreach ($saved_groups as $g) {
                            $leaders = $pmrequests->pg_get_group_leaders($g);
                            foreach ($leaders as $leader) {
                                $group_leaders[] = $leader;
                            }
                        }
                    endif;
                    //print_r($saved_groups);
                    if (!empty($saved_group_meta) && !empty($saved_meta) && $saved_meta !=4 && $saved_meta !=5  && $saved_meta !=6 ) {
                        
                        switch ($saved_meta) {
 
                            case 1: $pg_visible = array_intersect($gid, $saved_groups) && $status  ? true : false;
                                break;

                            case 2: $pg_visible = !array_intersect($gid, $saved_groups) && $status ? true : false;
                                break;

                            case 3: $pg_visible = (in_array($currnt_loggedin_user->ID, $group_leaders) && $status) || current_user_can('administrator') ? true : false;
                                break;
                           
                            default: $pg_visible = ($status == 0 && $visibility == 0 && $groups == 0) ? true : false;
                                break;
                        }
                    } else { //echo $saved_meta.'-'.$item->ID.'|';
                        if($saved_meta || $saved_group_meta)
                        {
                            switch ($saved_meta) {
                                case 4: $pg_visible = $status ? true : false;
                                    break;
                                case 5: $pg_visible = $status ? false : true;
                                    break;
                                case 6: $pg_visible = true ;
                                    break;
                                default: $pg_visible = ($status == 0 && $visibility == 0 && $groups == 0) ? true : false;
                                    break;
                            }
                        }
                        else 
                        {
                            $pg_visible = true;    
                        }
                        
                        
                    }
                   
                    if (!$pg_visible) {
                        if (isset($item->ID)) {
                            $child_menu_item[] = $item->ID;
                        }
                        unset($items[$key]);
                    }
                }
            }
            return $items;
        }
    }

    public function pg_restrict_block_navigation( $block_content, $block ) {
        // Block-theme-only fallback for Navigation blocks; classic menus use wp_get_nav_menu_items.
        if ( is_admin() || ! function_exists( 'wp_is_block_theme' ) || ! wp_is_block_theme() ) {
            return $block_content;
        }

        if ( empty( $block['blockName'] ) || ! in_array( $block['blockName'], array( 'core/navigation-link', 'core/navigation-submenu' ), true ) ) {
            return $block_content;
        }

        $restriction = $this->pg_get_block_restriction_rule( $block );
        if ( empty( $restriction ) ) {
            return $block_content;
        }

        $visible = $this->pg_is_visible_for_restriction( $restriction['visibility'], $restriction['groups'] );
        if ( $visible ) {
            return $block_content;
        }

        return '';
    }

    private function pg_get_block_restriction_rule( $block ) {
        $attrs = isset( $block['attrs'] ) && is_array( $block['attrs'] ) ? $block['attrs'] : array();
        $class_name = isset( $attrs['className'] ) ? $attrs['className'] : '';
        $visibility = '';
        $groups = array();

        if ( isset( $attrs['pgMenuVisibility'] ) ) {
            $visibility = (string) absint( $attrs['pgMenuVisibility'] );
        }

        if ( isset( $attrs['pgMenuGroups'] ) ) {
            $groups = $this->pg_normalize_groups( $attrs['pgMenuGroups'] );
        }

        if ( empty( $visibility ) && empty( $groups ) && ! empty( $class_name ) ) {
            if ( preg_match( '/\bpg-menu-item-id-(\d+)\b/', $class_name, $matches ) ) {
                $item_id = absint( $matches[1] );
                if ( $item_id ) {
                    $visibility = get_post_meta( $item_id, 'pg_nav_menu_visibility_option', true );
                    $groups = $this->pg_normalize_groups( get_post_meta( $item_id, 'pg_nav_menu_selected_groups', true ) );
                }
            }

            if ( empty( $visibility ) && preg_match( '/\bpg-menu-visibility-(\d+)\b/', $class_name, $matches ) ) {
                $visibility = (string) absint( $matches[1] );
            }

            if ( empty( $groups ) && preg_match( '/\bpg-menu-groups-([0-9_-]+)\b/', $class_name, $matches ) ) {
                $groups = $this->pg_normalize_groups( $matches[1] );
            }
        }

        if ( empty( $visibility ) && empty( $groups ) ) {
            return array();
        }

        return array(
            'visibility' => $visibility,
            'groups' => $groups,
        );
    }

    private function pg_is_visible_for_restriction( $visibility_meta, $groups_meta ) {
        $context = $this->pg_get_block_context();
        if ( empty( $context ) ) {
            return true;
        }

        $status = $context['status'];
        $gid = $context['gid'];
        $user_id = $context['user_id'];

        $saved_meta = $visibility_meta;
        $saved_group_meta = $groups_meta;
        $saved_groups = $this->pg_normalize_groups( $saved_group_meta );

        $visibility = ! empty( $saved_meta );
        $groups = ! empty( $saved_group_meta );
        $pg_visible = true;

        if ( ! empty( $saved_groups ) ) {
            $group_leaders = $this->pg_get_group_leaders( $saved_groups, $context['pmrequests'] );
        } else {
            $group_leaders = array();
        }

        if ( ! empty( $saved_group_meta ) && ! empty( $saved_meta ) && ! in_array( (string) $saved_meta, array( '4', '5', '6' ), true ) ) {
            switch ( (string) $saved_meta ) {
                case '1':
                    $pg_visible = array_intersect( $gid, $saved_groups ) && $status ? true : false;
                    break;
                case '2':
                    $pg_visible = ! array_intersect( $gid, $saved_groups ) && $status ? true : false;
                    break;
                case '3':
                    $pg_visible = ( in_array( $user_id, $group_leaders, true ) && $status ) || current_user_can( 'administrator' ) ? true : false;
                    break;
                default:
                    $pg_visible = ( $status == 0 && $visibility == 0 && $groups == 0 ) ? true : false;
                    break;
            }
        } else {
            if ( $saved_meta || $saved_group_meta ) {
                switch ( (string) $saved_meta ) {
                    case '4':
                        $pg_visible = $status ? true : false;
                        break;
                    case '5':
                        $pg_visible = $status ? false : true;
                        break;
                    case '6':
                        $pg_visible = true;
                        break;
                    default:
                        $pg_visible = ( $status == 0 && $visibility == 0 && $groups == 0 ) ? true : false;
                        break;
                }
            } else {
                $pg_visible = true;
            }
        }

        return $pg_visible;
    }

    private function pg_get_block_context() {
        if ( $this->pg_block_context !== null ) {
            return $this->pg_block_context;
        }

        if ( ! class_exists( 'Profile_Magic' ) ) {
            $this->pg_block_context = array();
            return $this->pg_block_context;
        }

        $pmrequests = new PM_request;
        $current_user = wp_get_current_user();
        $gids = get_user_meta( $current_user->ID, 'pm_group', true );
        $gid = $pmrequests->pg_filter_users_group_ids( $gids );
        if ( ! is_array( $gid ) ) {
            $gid = array_filter( array( $gid ) );
        }

        $this->pg_block_context = array(
            'pmrequests' => $pmrequests,
            'user_id' => $current_user->ID,
            'gid' => $gid,
            'status' => is_user_logged_in(),
        );

        return $this->pg_block_context;
    }

    private function pg_get_group_leaders( $group_ids, $pmrequests ) {
        $leaders = array();
        foreach ( $group_ids as $group_id ) {
            $group_id = absint( $group_id );
            if ( ! $group_id ) {
                continue;
            }
            if ( ! isset( $this->pg_group_leader_cache[ $group_id ] ) ) {
                $this->pg_group_leader_cache[ $group_id ] = $pmrequests->pg_get_group_leaders( $group_id );
            }
            if ( ! empty( $this->pg_group_leader_cache[ $group_id ] ) ) {
                $leaders = array_merge( $leaders, $this->pg_group_leader_cache[ $group_id ] );
            }
        }

        if ( empty( $leaders ) ) {
            return array();
        }

        return array_unique( array_map( 'absint', $leaders ) );
    }

    private function pg_normalize_groups( $groups ) {
        if ( empty( $groups ) ) {
            return array();
        }

        if ( is_string( $groups ) ) {
            $groups = maybe_unserialize( $groups );
        }

        if ( is_string( $groups ) ) {
            $groups = preg_split( '/[,_-]+/', $groups );
        }

        if ( ! is_array( $groups ) ) {
            $groups = array( $groups );
        }

        $groups = array_map( 'absint', $groups );
        $groups = array_filter( $groups );

        return array_values( $groups );
    }
}
