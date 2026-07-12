<?php
/**
 * Plugin data submenu page
 *
 * @package WindmillData
 */

namespace WindmillData\Admin\Data;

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
	$view          = isset( $_GET['view'] ) ? $_GET['view'] : '';
	$collection_id = isset( $_GET['collection-id'] ) ? $_GET['collection-id'] : '';

	if ( 'collection' === $view && ! empty( $collection_id ) ) {
		require WINDMILL_DATA_PLUGIN_DIR . 'incs/admin/data/collection.php';
	} else {
		require WINDMILL_DATA_PLUGIN_DIR . 'incs/admin/data/collections.php';
	}
}

render_page_view();
