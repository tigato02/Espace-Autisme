<?php
/**
 * Plugin Name: Tigato General
 * Description: Un plugin couteau suisse multifonction pour ajouter des fonctionnalités sur mesure selon les besoins.
 * Version: 2.0
 * Author: Antigravity
 */

if (!defined('ABSPATH')) {
    exit;
}

define('TIGATO_DIR', plugin_dir_path(__FILE__));
define('TIGATO_URL', plugin_dir_url(__FILE__));

class Tigato {
    private static $instance = null;
    public $modules = [];

    public static function get_instance() {
        if (self::$instance == null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        $this->load_dependencies();
        
        // Wait until plugins are loaded to load modules, or do it immediately if ready.
        add_action('plugins_loaded', [$this, 'load_modules']);
        
        add_action('admin_menu', [$this, 'add_main_menu'], 9);
    }

    private function load_dependencies() {
        require_once TIGATO_DIR . 'includes/class-tigato-module.php';
    }

    public function load_modules() {
        $modules_dir = TIGATO_DIR . 'modules/';
        if (!file_exists($modules_dir)) {
            wp_mkdir_p($modules_dir);
        }

        // Load all PHP files in modules directory
        foreach (glob($modules_dir . '*.php') as $file) {
            require_once $file;
        }

        // Initialize registered modules
        do_action('tigato_init_modules', $this);
    }
    
    public function register_module($module_class) {
        if (class_exists($module_class) && is_subclass_of($module_class, 'Tigato_Module')) {
            $this->modules[$module_class] = new $module_class();
        }
    }

    public function add_main_menu() {
        add_menu_page(
            'Tigato',
            'Tigato',
            'manage_options',
            'tigato',
            [$this, 'main_page'],
            'dashicons-admin-tools',
            65
        );
    }

    public function main_page() {
        ?>
        <div class="wrap">
            <h1>Tigato - Le Couteau Suisse</h1>
            <p>Bienvenue dans Tigato. Ce plugin est conçu de manière modulaire. Vous pouvez ajouter de nouvelles fonctionnalités dans le dossier <code>modules/</code>.</p>
            
            <div style="display: flex; gap: 20px; flex-wrap: wrap; margin-top: 20px;">
                <?php foreach ($this->modules as $module): ?>
                    <div style="background: #fff; padding: 20px; border: 1px solid #ccd0d4; flex: 1; min-width: 300px; border-left: 4px solid #0073aa;">
                        <h2><?php echo esc_html($module->get_name()); ?></h2>
                        <p><?php echo esc_html($module->get_description()); ?></p>
                        <?php if ($module->has_admin_page()): ?>
                            <a href="<?php echo esc_url(admin_url('admin.php?page=' . $module->get_slug())); ?>" class="button button-primary">Gérer</a>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
                
                <div style="background: #f9f9f9; padding: 20px; border: 1px dashed #ccd0d4; flex: 1; min-width: 300px; display: flex; align-items: center; justify-content: center; flex-direction: column;">
                    <span class="dashicons dashicons-plus" style="font-size: 40px; width: 40px; height: 40px; color: #ccc;"></span>
                    <p style="color: #666; margin-top: 10px; font-weight: bold;">Prêt à accueillir de nouveaux modules</p>
                    <p style="font-size: 13px; color: #999; text-align: center;">Ajoutez simplement un fichier PHP dans le dossier <code>modules/</code> qui étend la classe <code>Tigato_Module</code>.</p>
                </div>
            </div>
        </div>
        <?php
    }
}

function tigato() {
    return Tigato::get_instance();
}

tigato();
