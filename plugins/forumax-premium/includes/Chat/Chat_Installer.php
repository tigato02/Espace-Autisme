<?php
/**
 * Chat Installer
 *
 * Handles database table creation and updates for the chat system.
 *
 * @package Forumax_Pro\Chat
 */

namespace Forumax_Pro\Chat;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Chat_Installer
 *
 * Creates and manages the chat messages database table.
 */
class Chat_Installer {

	/**
	 * Database table name (without prefix).
	 *
	 * @var string
	 */
	const TABLE_NAME = 'forumax_chat_messages';

	/**
	 * Database version for schema updates.
	 *
	 * @var string
	 */
	const DB_VERSION = '1.0.1';

	/**
	 * Option key for storing database version.
	 *
	 * @var string
	 */
	const DB_VERSION_OPTION = 'forumax_chat_db_version';

	/**
	 * Install the chat database table.
	 *
	 * @return void
	 */
	public static function install() {
		self::create_tables();
		self::update_db_version();
	}

	/**
	 * Create the chat messages table.
	 *
	 * @return void
	 */
	private static function create_tables() {
		global $wpdb;

		$table_name      = $wpdb->prefix . self::TABLE_NAME;
		$charset_collate = $wpdb->get_charset_collate();

		$sql = "CREATE TABLE {$table_name} (
			id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
			sender_id bigint(20) UNSIGNED NOT NULL,
			receiver_id bigint(20) UNSIGNED NOT NULL,
			message longtext,
			attachment_url varchar(500) DEFAULT NULL,
			attachment_type varchar(50) DEFAULT NULL,
			attachment_name varchar(255) DEFAULT NULL,
			reply_to_id bigint(20) UNSIGNED DEFAULT NULL,
			likes int(11) UNSIGNED DEFAULT 0,
			liked_by longtext DEFAULT NULL,
			status varchar(20) DEFAULT 'active' NOT NULL,
			created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
			updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
			read_at datetime DEFAULT NULL,
			PRIMARY KEY (id),
			KEY sender_id (sender_id),
			KEY receiver_id (receiver_id),
			KEY created_at (created_at),
			KEY status (status),
			KEY updated_at (updated_at),
			KEY conversation (sender_id, receiver_id, created_at)
		) {$charset_collate};";

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		dbDelta( $sql );
	}

	/**
	 * Update the database version option.
	 *
	 * @return void
	 */
	private static function update_db_version() {
		update_option( self::DB_VERSION_OPTION, self::DB_VERSION );
	}

	/**
	 * Check if database needs updating.
	 *
	 * @return bool
	 */
	public static function needs_update() {
		$current_version = get_option( self::DB_VERSION_OPTION, '0' );
		return version_compare( $current_version, self::DB_VERSION, '<' );
	}

	/**
	 * Get the full table name with prefix.
	 *
	 * @return string
	 */
	public static function get_table_name() {
		global $wpdb;
		return $wpdb->prefix . self::TABLE_NAME;
	}

	/**
	 * Uninstall - drop the table (use with caution).
	 *
	 * @return void
	 */
	public static function uninstall() {
		global $wpdb;

		$table_name = self::get_table_name();

		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$wpdb->query( "DROP TABLE IF EXISTS {$table_name}" );

		delete_option( self::DB_VERSION_OPTION );
	}
}
