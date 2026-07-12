<?php
/**
 * Plugin data page collections view
 *
 * @package WindmillData
 */

namespace WindmillData\Admin\Data;

use WindmillData\Collections_List_Table;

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

// Init collections table.

require_once WINDMILL_DATA_PLUGIN_DIR . 'incs/class-collections-list-table.php';

$windmill_data_collections_list_table = new Collections_List_Table();

$windmill_data_total_pages = $windmill_data_collections_list_table->get_pagination_arg( 'total_pages' );
$windmill_data_pagenum     = $windmill_data_collections_list_table->get_pagenum();

$windmill_data_collections_list_table->prepare_items();

if ( $windmill_data_pagenum > $windmill_data_total_pages && $windmill_data_total_pages > 0 ) {
	wp_redirect( add_query_arg( 'paged', $windmill_data_total_pages ) );
	exit;
}

add_screen_option(
	'per_page',
	array(
		'default' => 20,
		'option'  => WINDMILL_DATA_PREFIX . 'edit_collections_per_page',
	)
);

require_once ABSPATH . 'wp-admin/admin-header.php';
?>

<div class="wrap">
	<h1 class="wp-heading-inline">Collections</h1>

	<?php
	if ( current_user_can( 'manage_options' ) ) {
		$windmill_data_current_url = set_url_scheme( 'http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'] );
		$windmill_data_current_url = remove_query_arg( array( 'paged', 'orderby', 'order' ), $windmill_data_current_url );

		printf(
			'<a href="%1$s" class="page-title-action">Add Collection</a>',
			esc_url(
				add_query_arg(
					array(
						'view' => 'add-collection',
					),
					$windmill_data_current_url
				)
			)
		);
	}
	?>

	<?php
	// Display search result subtitle.

	if ( isset( $_REQUEST['s'] ) && strlen( $_REQUEST['s'] ) ) {
		echo '<span class="subtitle">';
		printf(
			/* translators: %s: Search query. */
			__( 'Search results for: %s' ),
			'<strong>' . esc_html( wp_unslash( $_REQUEST['s'] ) ) . '</strong>'
		);
		echo '</span>';
	}
	?>

	<hr class="wp-header-end">

	<?php
	// Dislpay view options.

	$windmill_data_collections_list_table->views();
	?>

	<form id="posts-filter" method="POST">
		<?php
		// Display search box.

		$windmill_data_collections_list_table->search_box( __( 'Search Collections', 'windmill-data' ), 'collection' );
		?>

		<?php
		// Display collections table.

		$windmill_data_collections_list_table->display();
		?>

	</form>

	<div id="ajax-response"></div>
	<div class="clear"></div>
</div>

<?php
require_once ABSPATH . 'wp-admin/admin-footer.php';
?>
