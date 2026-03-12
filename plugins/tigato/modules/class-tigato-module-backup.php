<?php

if (!defined('ABSPATH')) {
    exit;
}

class Tigato_Module_Backup extends Tigato_Module {

    private $backup_dir;

    public function get_name() {
        return 'Sauvegarde et Restauration';
    }

    public function get_description() {
        return 'Permet de créer et restaurer des sauvegardes de la base de données et des fichiers (wp-content).';
    }

    public function get_slug() {
        return 'tigato-backup';
    }

    public function init() {
        $upload_dir = wp_upload_dir();
        $this->backup_dir = trailingslashit($upload_dir['basedir']) . 'tigato_backups';
        
        add_action('admin_init', [$this, 'handle_actions']);
    }

    public function render_admin_page() {
        // Ensure backup directory exists
        if (!file_exists($this->backup_dir)) {
            wp_mkdir_p($this->backup_dir);
            file_put_contents($this->backup_dir . '/index.php', '<?php // Silence is golden');
            file_put_contents($this->backup_dir . '/.htaccess', 'deny from all');
        }

        $sql_backups = glob($this->backup_dir . '/*.sql');
        $zip_backups = glob($this->backup_dir . '/*.zip');
        $backups = array_merge(is_array($sql_backups) ? $sql_backups : [], is_array($zip_backups) ? $zip_backups : []);

        ?>
        <div class="wrap">
            <h1><?php echo esc_html($this->get_name()); ?></h1>

            <?php if (isset($_GET['message'])): ?>
                <?php if ($_GET['message'] === 'backup_success'): ?>
                    <div class="notice notice-success is-dismissible"><p>Sauvegarde de la base de données créée avec succès.</p></div>
                <?php elseif ($_GET['message'] === 'file_backup_success'): ?>
                    <div class="notice notice-success is-dismissible"><p>Sauvegarde des fichiers (wp-content) créée avec succès.</p></div>
                <?php elseif ($_GET['message'] === 'restore_success'): ?>
                    <div class="notice notice-success is-dismissible"><p>Restauration effectuée avec succès. Veuillez vous reconnecter si nécessaire.</p></div>
                <?php elseif ($_GET['message'] === 'error'): ?>
                    <div class="notice notice-error is-dismissible"><p>Une erreur s'est produite lors de l'opération.</p></div>
                <?php elseif ($_GET['message'] === 'error_zip'): ?>
                    <div class="notice notice-error is-dismissible"><p>Erreur : L'extension ZipArchive n'est pas activée sur votre serveur PHP ou la création de l'archive a échoué.</p></div>
                <?php endif; ?>
            <?php endif; ?>

            <div style="display: flex; gap: 20px; flex-wrap: wrap; margin-top: 20px;">
                <!-- DB Backup Box -->
                <div style="background: #fff; padding: 20px; border: 1px solid #ccd0d4; flex: 1; min-width: 300px;">
                    <h2>Créer une sauvegarde (Base de données)</h2>
                    <form method="post" action="">
                        <?php wp_nonce_field('tigato_backup_action', 'tigato_backup_nonce'); ?>
                        <p>Créer une sauvegarde complète de la base de données actuelle en fichier SQL.</p>
                        <input type="submit" name="tigato_do_backup" class="button button-primary" value="Sauvegarder la base de données">
                    </form>
                </div>

                <!-- Files Backup Box -->
                <div style="background: #fff; padding: 20px; border: 1px solid #ccd0d4; flex: 1; min-width: 300px;">
                    <h2>Créer une sauvegarde (Fichiers)</h2>
                    <form method="post" action="">
                        <?php wp_nonce_field('tigato_backup_action', 'tigato_backup_nonce'); ?>
                        <p>Créer une sauvegarde (ZIP) de votre dossier <strong>wp-content</strong> (plugins, thèmes, uploads...).</p>
                        <input type="submit" name="tigato_do_file_backup" class="button button-primary" value="Sauvegarder les fichiers">
                    </form>
                </div>
            </div>

            <div style="background: #fff; padding: 20px; border: 1px solid #ccd0d4; margin-top: 20px;">
                <h2>Restaurer une sauvegarde</h2>
                <p><strong>Attention :</strong> La restauration d'une sauvegarde écrasera les données actuelles (base de données ou fichiers) selon ce que vous choisissez de restaurer.</p>
                <table class="wp-list-table widefat fixed striped">
                    <thead>
                        <tr>
                            <th>Fichier</th>
                            <th>Type</th>
                            <th>Date</th>
                            <th>Taille</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($backups)): ?>
                            <tr><td colspan="5">Aucune sauvegarde trouvée.</td></tr>
                        <?php else: ?>
                            <?php 
                            // Sort backups by modified time (newest first)
                            usort($backups, function($a, $b) {
                                return filemtime($b) - filemtime($a);
                            });
                            
                            foreach ($backups as $backup): 
                                $filename = basename($backup);
                                $extension = pathinfo($filename, PATHINFO_EXTENSION);
                                $type = ($extension === 'sql') ? 'Base de données' : 'Fichiers (wp-content)';
                                $size = size_format(filesize($backup));
                                $date = date_i18n(get_option('date_format') . ' ' . get_option('time_format'), filemtime($backup));
                                $restore_url = wp_nonce_url(admin_url('admin.php?page=' . $this->get_slug() . '&action=restore&file=' . urlencode($filename)), 'tigato_restore_' . $filename);
                                $delete_url = wp_nonce_url(admin_url('admin.php?page=' . $this->get_slug() . '&action=delete&file=' . urlencode($filename)), 'tigato_delete_' . $filename);
                            ?>
                                <tr>
                                    <td><strong><?php echo esc_html($filename); ?></strong></td>
                                    <td><span class="dashicons <?php echo $extension === 'sql' ? 'dashicons-database' : 'dashicons-media-archive'; ?>"></span> <?php echo esc_html($type); ?></td>
                                    <td><?php echo esc_html($date); ?></td>
                                    <td><?php echo esc_html($size); ?></td>
                                    <td>
                                        <a href="<?php echo esc_url($restore_url); ?>" class="button button-secondary" onclick="return confirm('Êtes-vous sûr de vouloir remplacer vos données actuelles par cette sauvegarde ? Ceci effacera l\'état actuel.');">Restaurer</a>
                                        <a href="<?php echo esc_url($delete_url); ?>" class="button button-link-delete" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette sauvegarde ?');" style="color: #a00;">Supprimer</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php
    }

    public function handle_actions() {
        if (!current_user_can('manage_options')) return;

        // Handle DB Backup
        if (isset($_POST['tigato_do_backup']) && check_admin_referer('tigato_backup_action', 'tigato_backup_nonce')) {
            if ($this->perform_db_backup()) {
                wp_redirect(admin_url('admin.php?page=' . $this->get_slug() . '&message=backup_success'));
                exit;
            } else {
                wp_redirect(admin_url('admin.php?page=' . $this->get_slug() . '&message=error'));
                exit;
            }
        }

        // Handle File Backup
        if (isset($_POST['tigato_do_file_backup']) && check_admin_referer('tigato_backup_action', 'tigato_backup_nonce')) {
            if ($this->perform_file_backup()) {
                wp_redirect(admin_url('admin.php?page=' . $this->get_slug() . '&message=file_backup_success'));
                exit;
            } else {
                wp_redirect(admin_url('admin.php?page=' . $this->get_slug() . '&message=error_zip'));
                exit;
            }
        }

        // Handle Restore
        if (isset($_GET['page']) && $_GET['page'] === $this->get_slug() && isset($_GET['action']) && $_GET['action'] === 'restore' && isset($_GET['file'])) {
            $filename = sanitize_text_field($_GET['file']);
            if (isset($_GET['_wpnonce']) && wp_verify_nonce($_GET['_wpnonce'], 'tigato_restore_' . $filename)) {
                
                $extension = pathinfo($filename, PATHINFO_EXTENSION);
                $success = false;

                if ($extension === 'sql') {
                    $success = $this->perform_db_restore($filename);
                } elseif ($extension === 'zip') {
                    $success = $this->perform_file_restore($filename);
                }

                if ($success) {
                    wp_redirect(admin_url('admin.php?page=' . $this->get_slug() . '&message=restore_success'));
                    exit;
                } else {
                    wp_redirect(admin_url('admin.php?page=' . $this->get_slug() . '&message=error'));
                    exit;
                }
            }
        }

        // Handle Delete
        if (isset($_GET['page']) && $_GET['page'] === $this->get_slug() && isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['file'])) {
            $filename = sanitize_text_field($_GET['file']);
            if (isset($_GET['_wpnonce']) && wp_verify_nonce($_GET['_wpnonce'], 'tigato_delete_' . $filename)) {
                $file_path = $this->backup_dir . '/' . $filename;
                if (file_exists($file_path)) {
                    unlink($file_path);
                }
                wp_redirect(admin_url('admin.php?page=' . $this->get_slug()));
                exit;
            }
        }
    }

    private function perform_db_backup() {
        set_time_limit(0); 

        global $wpdb;
        $tables = $wpdb->get_results('SHOW TABLES', ARRAY_N);
        $sql_dump = "-- Sauvegarde de la base de données Tigato\n";
        $sql_dump .= "-- Date: " . current_time('mysql') . "\n\n";
        
        $sql_dump .= "SET FOREIGN_KEY_CHECKS=0;\n";
        $sql_dump .= "SET SQL_MODE=\"NO_AUTO_VALUE_ON_ZERO\";\n";
        $sql_dump .= "SET time_zone = \"+00:00\";\n\n";

        foreach ($tables as $table) {
            $table_name = $table[0];
            $create_table = $wpdb->get_row("SHOW CREATE TABLE `$table_name`", ARRAY_N);
            $sql_dump .= "DROP TABLE IF EXISTS `$table_name`;\n";
            $sql_dump .= $create_table[1] . ";\n\n";

            $rows = $wpdb->get_results("SELECT * FROM `$table_name`", ARRAY_A);
            if (!empty($rows)) {
                foreach ($rows as $row) {
                    $vals = array();
                    foreach ($row as $val) {
                        if ($val === null) {
                            $vals[] = "NULL";
                        } else {
                            $val = addslashes($val);
                            $val = str_replace("\n", "\\n", $val);
                            $val = str_replace("\r", "\\r", $val);
                            $vals[] = "'" . $val . "'";
                        }
                    }
                    $sql_dump .= "INSERT INTO `$table_name` VALUES (" . implode(", ", $vals) . ");\n";
                }
            }
            $sql_dump .= "\n\n";
        }

        $sql_dump .= "SET FOREIGN_KEY_CHECKS=1;\n";

        $filename = 'db_backup_' . date('Y-m-d_H-i-s') . '.sql';
        $file_path = $this->backup_dir . '/' . $filename;

        return (file_put_contents($file_path, $sql_dump) !== false);
    }

    private function perform_db_restore($filename) {
        set_time_limit(0);

        global $wpdb;
        $file_path = $this->backup_dir . '/' . $filename;

        if (!file_exists($file_path)) return false;

        $sql_dump = file_get_contents($file_path);
        if (empty($sql_dump)) return false;

        $queries = array();
        $query = '';
        $in_string = false;
        $string_char = '';
        $len = strlen($sql_dump);

        for ($i = 0; $i < $len; $i++) {
            $char = $sql_dump[$i];
            
            if ($in_string) {
                if ($char === $string_char) {
                    $escaped = false;
                    $j = $i - 1;
                    while ($j >= 0 && $sql_dump[$j] === '\\') {
                        $escaped = !$escaped;
                        $j--;
                    }
                    if (!$escaped) {
                        $in_string = false;
                    }
                }
                $query .= $char;
            } else {
                if ($char === "'" || $char === '"') {
                    $in_string = true;
                    $string_char = $char;
                    $query .= $char;
                } elseif ($char === ';') {
                    $queries[] = trim($query);
                    $query = '';
                } else {
                    $query .= $char;
                }
            }
        }
        
        if (trim($query) !== '') {
            $queries[] = trim($query);
        }

        $wpdb->query('SET FOREIGN_KEY_CHECKS = 0');

        foreach ($queries as $q) {
            if (empty($q) || strpos($q, '--') === 0) continue;
            $wpdb->query($q);
        }

        $wpdb->query('SET FOREIGN_KEY_CHECKS = 1');

        return true;
    }

    private function perform_file_backup() {
        if (!extension_loaded('zip')) {
            return false;
        }

        set_time_limit(0); 

        $filename = 'files_backup_' . date('Y-m-d_H-i-s') . '.zip';
        $file_path = $this->backup_dir . '/' . $filename;

        $zip = new ZipArchive();
        if ($zip->open($file_path, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            return false;
        }

        $source = realpath(WP_CONTENT_DIR);
        $backup_realpath = realpath($this->backup_dir);

        $files = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($source, RecursiveDirectoryIterator::SKIP_DOTS),
            RecursiveIteratorIterator::SELF_FIRST
        );

        foreach ($files as $file) {
            $realpath = $file->getRealPath();

            if (strpos($realpath, $backup_realpath) === 0) {
                continue;
            }

            $relativePath = substr($realpath, strlen($source) + 1);

            if ($file->isDir()) {
                $zip->addEmptyDir($relativePath);
            } else if ($file->isFile()) {
                $zip->addFile($realpath, $relativePath);
            }
        }

        return $zip->close();
    }

    private function perform_file_restore($filename) {
        if (!extension_loaded('zip')) {
            return false;
        }

        set_time_limit(0);

        $file_path = $this->backup_dir . '/' . $filename;
        if (!file_exists($file_path)) return false;

        $zip = new ZipArchive;
        if ($zip->open($file_path) === TRUE) {
            $zip->extractTo(WP_CONTENT_DIR);
            $zip->close();
            return true;
        }

        return false;
    }
}

// Ensure the module is properly registered into Tigato
add_action('tigato_init_modules', function($tigato) {
    $tigato->register_module('Tigato_Module_Backup');
});
