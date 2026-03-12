<?php

if (!defined('ABSPATH')) {
    exit;
}

abstract class Tigato_Module {
    
    public function __construct() {
        // Module initialization
        $this->init();

        // Register submenu if the module has an admin page
        if ($this->has_admin_page()) {
            add_action('admin_menu', [$this, 'add_submenu_page'], 10);
        }
    }

    // Initialize triggers, hooks, etc.
    abstract public function init();

    // Module name
    abstract public function get_name();

    // Module description
    abstract public function get_description();

    // Module slug for routing
    abstract public function get_slug();

    // Does this module have its own admin page?
    public function has_admin_page() {
        return true;
    }

    public function add_submenu_page() {
        add_submenu_page(
            'tigato',
            $this->get_name(),
            $this->get_name(),
            'manage_options',
            $this->get_slug(),
            [$this, 'render_admin_page']
        );
    }

    // Render the module's admin page
    public function render_admin_page() {
        echo '<div class="wrap"><h1>' . esc_html($this->get_name()) . '</h1><p>Page non configurée.</p></div>';
    }
}
