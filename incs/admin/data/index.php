<?php
/**
 * Plugin data submenu page
 *
 * @package WindmillData
 */

namespace WindmillData\Admin\Data;

use function WindmillData\collection_exists;


/**
 * Prevent direct file access for plugin
 * https://developer.wordpress.org/plugins/plugin-basics/best-practices/#avoiding-direct-file-access
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! is_admin() ) {
	return;
}

/** Render html depending on page view param */
function render_page_view() {
	$view              = isset( $_GET['view'] ) ? $_GET['view'] : '';
	$collection_id     = isset( $_GET['collection-id'] ) ? $_GET['collection-id'] : '';
	$collection_exists = empty( $collection_id ) ? false : collection_exists( intval( $collection_id ) );

	if ( 'collection' === $view && ! empty( $collection_id ) && $collection_exists && current_user_can( 'manage_options' ) ) {
		require WINDMILL_DATA_PLUGIN_DIR . 'incs/admin/data/collection.php';
	} else {
		require WINDMILL_DATA_PLUGIN_DIR . 'incs/admin/data/collections.php';
	}
}

render_page_view();
