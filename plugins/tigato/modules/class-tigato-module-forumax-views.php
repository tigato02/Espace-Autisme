<?php

if (!defined('ABSPATH')) {
    exit;
}

class Tigato_Module_Forumax_Views extends Tigato_Module {

    public function get_name() {
        return 'Forumax - Vues Personnalisées';
    }

    public function get_description() {
        return 'Ajoute des vues "Mes sujets", "Mes réponses", et "Populaires" dans le filtre de tri de Forumax.';
    }

    public function get_slug() {
        return 'tigato-forumax-views';
    }

    public function has_admin_page() {
        return false; // No complex settings needed, just active.
    }

    public function init() {
        // Obtenir le chemin absolu du dossier des templates du plugin
        add_filter('bbp_get_template_stack', [$this, 'add_template_path']);

        // Intercepter la requête AJAX de Forumax pour les tris personnalisés
        add_action('pre_get_posts', [$this, 'intercept_forumax_ajax_query']);
    }

    /**
     * Ajoute le chemin de nos templates dans la pile de bbPress
     */
    public function add_template_path($stack) {
        $tigato_templates = trailingslashit(TIGATO_DIR) . 'templates/bbpress';
        
        // S'assurer que notre dossier vient en priorité avant le dossier de base du plugin bbPress
        // mais après le thème enfant/parent si on voulait. Ici on le met haut dans la pile.
        array_unshift($stack, $tigato_templates);
        
        return $stack;
    }

    /**
     * Modifie les arguments de WP_Query à la volée lors de l'appel AJAX de tri
     */
    public function intercept_forumax_ajax_query($query) {
        // S'assurer qu'on est dans une requête AJAX et que c'est celle de Forumax
        if (wp_doing_ajax() && isset($_POST['action']) && $_POST['action'] === 'forumax_loading_sort_post') {
            
            if (!isset($_POST['sort'])) return;
            $sort = sanitize_text_field($_POST['sort']);
            
            // S'assurer que c'est bien la requête principale pour les topics de Forumax
            if ($query->get('post_type') === 'topic') {
                
                if ($sort === 'my_topics' && is_user_logged_in()) {
                    $query->set('author', get_current_user_id());
                    $query->set('order', 'DESC');
                } 
                
                elseif ($sort === 'my_replies' && is_user_logged_in()) {
                    global $wpdb;
                    $user_id = get_current_user_id();
                    // Récupérer tous les IDs des topics où l'utilisateur a répondu
                    $topic_ids = $wpdb->get_col($wpdb->prepare("
                        SELECT DISTINCT post_parent 
                        FROM {$wpdb->posts} 
                        WHERE post_author = %d 
                        AND post_type = 'reply' 
                        AND post_status = 'publish'
                    ", $user_id));

                    if (empty($topic_ids)) {
                        $topic_ids = [0]; // Aucun résultat
                    }

                    $query->set('post__in', $topic_ids);
                    $query->set('orderby', 'post_modified');
                    $query->set('order', 'DESC');
                } 
                
                elseif ($sort === 'popular_topics') {
                    $query->set('meta_key', '_bbp_reply_count');
                    $query->set('orderby', 'meta_value_num');
                    $query->set('order', 'DESC');
                }
            }
        }
    }
}

// Enregistrement du module
add_action('tigato_init_modules', function($tigato) {
    if (class_exists('bbPress') || class_exists('Forumax')) {
        $tigato->register_module('Tigato_Module_Forumax_Views');
    }
});
