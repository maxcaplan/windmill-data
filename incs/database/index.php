<?php
/**
 * Plugin database functions
 *
 * @package WindmillData
 */

namespace WindmillData\Database;

/**
 * Get the table name of plugin database collections table
 *
 * @return string Table name
 */
function get_collections_table_name() {
	global $wpdb;
	return $wpdb->prefix . WINDMILL_DATA_TABLE_PREFIX . WINDMILL_DATA_COLLECTIONS_TABLE_SUFFIX;
}

/** Create database table for plugin data collections */
function create_collections_table() {
	global $wpdb;

	$table_name = get_collections_table_name();

	$charset_collate = $wpdb->get_charset_collate();

	// Table creation query.
	$sql = "CREATE TABLE $table_name (
		id mediumint(9) NOT NULL AUTO_INCREMENT,
		created datetime DEFAULT '0000-00-00 00:00:00' NOT NULL,
		modified datetime,
		table_name text NOT NULL,
		data_name varchar(256) NOT NULL,
		PRIMARY KEY  (id)
	) $charset_collate;";

	// Run query.
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	print_r( dbDelta( $sql ) );

	// Check table was created.
	if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_name ) ) !== $table_name ) {
		error_log( 'Windmill Data: failed to create collections database table "' . $table_name . '"' );
	}

	// Set plugin database version option.
	if ( false === update_option( WINDMILL_DATA_DB_VERSION_KEY, WINDMILL_DATA_DB_VERSION ) ) {
		error_log( 'Windmill Data: failed to set "' . WINDMILL_DATA_DB_VERSION_KEY . '" option' );
	}
}

/** Upgrade database table schemas for plugin data collections */
function upgrade_collections_table() {
	global $wpdb;

	$table_name = get_collections_table_name();

	// Create collections table if it doesn't exist.
	if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_name ) ) !== $table_name ) {
		create_collections_table();
		return;
	}
}
