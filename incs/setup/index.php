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
		30
	);
}

add_action( 'admin_menu', __NAMESPACE__ . '\add_admin_menu_page' );

/**
 * Add plugin data submenu page
 */
function add_data_submenu_page() {
	add_submenu_page(
		'windmill',
		'Windmill',
		'Overview',
		'manage_options',
		'windmill',
		__NAMESPACE__ . '\admin_page_html'
	);

	add_submenu_page(
		'windmill',
		'Data',
		'Data',
		'manage_options',
		'data',
		__NAMESPACE__ . '\data_page_html'
	);
}

add_action( 'admin_menu', __NAMESPACE__ . '\add_data_submenu_page' );

/**
 * Add plugin card to Windmill admin page
 *
 * @param array $cards Plugin cards data.
 *
 * @return array
 */
function add_windmill_admin_plugin_card( $cards ) {
	$actions = array(
		__( 'View Collections', 'windmill-data' ) => add_query_arg(
			array( 'page' => 'data' ),
			admin_url( 'admin.php' )
		),
	);

	$cards['data'] = array(
		'title'       => __( 'Data', 'windmill-data' ),
		'description' => __( 'Customizable data management', 'windmill-data' ),
		'actions'     => $actions,
		'icon'        => 'dashicons-database',
	);
	return $cards;
}

add_filter( 'windmill_admin_plugin_cards', __NAMESPACE__ . '\add_windmill_admin_plugin_card' );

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
