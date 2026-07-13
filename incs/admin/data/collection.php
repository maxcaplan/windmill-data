<?php

/**
 * Plugin data page collection view
 *
 * @package WindmillData
 */

namespace WindmillData\Admin\Data;

use function WindmillData\get_collection;

require_once WINDMILL_DATA_PLUGIN_DIR . 'incs/class-collection.php';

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

if ( ! current_user_can( 'manage_options' ) ) {
	wp_die(
		'<h1>' . __( 'You need a higher level of permission.' ) . '</h1>',
		403
	);
}

$windmill_data_current_url  = set_url_scheme( 'http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'] );
$windmill_data_redirect_url = esc_url( remove_query_arg( array( 'paged', 'orderby', 'order', 'view', 'collection-id' ), $windmill_data_current_url ) );

$windmill_data_collection_id = isset( $_GET['collection-id'] ) ? intval( $_GET['collection-id'] ) : null;

$windmill_data_collection = get_collection( $windmill_data_collection_id );

if ( empty( $windmill_data_collection ) ) {
	wp_die(
		'<h1>' . __( 'Collection Not Found', 'windmill-data' ) . '</h1>',
		404
	);
}

?>

<div class="wrap">
	<h1 class="wp-heading-inline">
		<?php echo 'Collection: ' . $windmill_data_collection->name; ?>
	</h1>
</div>
