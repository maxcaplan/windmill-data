<?php
/**
 * Initialize plugin
 *
 * @package WindmillData
 */

namespace WindmillData\Setup;

use function WindmillData\upgrade_collections;

/** Setup plugin database tables */
function install_database() {
	upgrade_collections();
}

// Install database on plugin activation.
register_activation_hook( WINDMILL_DATA_PLUGIN_FILE, __NAMESPACE__ . '\install_database' );

/**
 * Add plugin top level menu page
 */
function add_admin_menu_page() {
	add_menu_page(
		'Windmill',
		'Windmill',
		'manage_options',
		'windmill',
		__NAMESPACE__ . '\admin_page_html',
		'',
		75
	);
}

/**
 * Add plugin data submenu page
 */
function add_data_submenu_page() {
	add_submenu_page(
		'windmill',
		'Data',
		'Data',
		'manage_options',
		'data',
		__NAMESPACE__ . '\data_page_html'
	);
}

/**
 * Plugin admin menu page html
 */
function admin_page_html() {
	require WINDMILL_DATA_PLUGIN_DIR . 'incs/admin/index.php';
}

/**
 * Plugin data submenu page html
 */
function data_page_html() {
	require WINDMILL_DATA_PLUGIN_DIR . 'incs/admin/data/index.php';
}

add_action( 'admin_menu', __NAMESPACE__ . '\add_admin_menu_page' );
add_action( 'admin_menu', __NAMESPACE__ . '\add_data_submenu_page' );
