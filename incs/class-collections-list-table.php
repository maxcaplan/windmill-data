<?php
/**
 * List Table API: Windmill Data collections class
 *
 * @package WindmillData
 */

namespace WindmillData;

if ( class_exists( __NAMESPACE__ . '\Collections_List_Table' ) ) {
	return;
}

if ( ! class_exists( __NAMESPACE__ . '\WP_List_Table' ) ) {
	require_once WINDMILL_DATA_PLUGIN_DIR . 'incs/class-list-table.php';
}

/** Display windmill data collections as a list table */
class Collections_List_Table extends WP_List_Table {

	/**
	 * Args for collection query.
	 *
	 * @var array
	 */
	public $callback_args;

	/**
	 * Checks the current user’s permissions.
	 *
	 * @return bool
	 */
	public function ajax_user_can() {
		return current_user_can( 'manage_options' );
	}

	/**
	 * Gets a list of columns.
	 *
	 * @return string[]
	 */
	public function get_columns() {
		return array(
			'name'        => _x( 'Name', 'collection name', 'windmill-data' ),
			'description' => __( 'Description', 'windmill-data' ),
			'table_name'  => _x( 'Table Name', 'collection table name', 'windmill-data' ),
			'posts'       => _x( 'Count', 'Number/count of collection items', 'windmill-data' ),
		);
	}

	/**
	 * Gets a list of sortable columns.
	 *
	 * @return array
	 */
	public function get_sortable_columns() {
		return array(
			'name'        => array( 'name', false, _x( 'Name', 'collection name', 'windmill-data' ), __( 'Table ordered by Name.', 'windmill-data' ), 'asc' ),
			'description' => array( 'description', false, __( 'Description', 'windmill-data' ), __( 'Table ordered by Description.', 'windmill-data' ) ),
			'posts'       => array( 'count', false, _x( 'Count', 'Number/count of collection items', 'windmill-data' ), __( 'Table ordered by Items Count.', 'windmill-data' ) ),
		);
	}

	/**
	 * Prepares the list of items for displaying.
	 */
	public function prepare_items(): void {
		$this->_column_headers = array(
			$this->get_columns(),
			array(),
			$this->get_sortable_columns(),
			'name',
		);

		$per_page = $this->get_items_per_page( WINDMILL_DATA_PREFIX . 'edit_collections_per_page', 20 );
		$page     = $this->get_pagenum();

		$args = array(
			'page'   => $page,
			'number' => $per_page,
			'offset' => ( $page - 1 ) * $per_page,
		);

		if ( ! empty( $_REQUEST['orderby'] ) ) {
			$args['orderby'] = trim( wp_unslash( $_REQUEST['orderby'] ) );
		}

		if ( ! empty( $_REQUEST['order'] ) ) {
			$args['order'] = trim( wp_unslash( $_REQUEST['order'] ) );
		}

		if ( ! empty( $_REQUEST['s'] ) ) {
			$args['search'] = trim( wp_unslash( $_REQUEST['s'] ) );
		}

		// Save collection query args.
		$this->callback_args = $args;

		require_once WINDMILL_DATA_PLUGIN_DIR . 'incs/collections.php';

		// Get collections.
		$this->items = get_collections( $args );

		// Set pagination arguments.
		$this->set_pagination_args(
			array(
				'total_items' => count_collections(),
				'per_page'    => $per_page,
			)
		);
	}

	/**
	 * Render name column
	 *
	 * @param Collection $collection Row collection.
	 *
	 * @return string
	 */
	public function column_name( $collection ): string {
		$_name = esc_html( strval( $collection->name ) );
		$id    = $collection->id;

		$name = $_name;

		if ( ! empty( $id ) ) {
			$current_url = set_url_scheme( 'http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'] );
			$current_url = remove_query_arg( array( 'paged', 'orderby', 'order' ), $current_url );

			$name = sprintf(
				'<a href="%1$s">%2$s</a>',
				esc_url(
					add_query_arg(
						array(
							'view'          => 'collection',
							'collection-id' => $id,
						),
						$current_url
					)
				),
				$_name
			);
		}

		return "<strong>$name</strong><br/>";
	}

	/**
	 * Render description column
	 *
	 * @param Collection $collection Row collection.
	 *
	 * @return string
	 */
	public function column_description( $collection ): string {
		$description = esc_html( strval( $collection->description ) );

		if ( ! empty( $description ) ) {
			return $description;
		} else {
			return '<span aria-hidden="true">&#8212;</span><span class="screen-reader-text">' .
				/* translators: Hidden accessibility text. */
				__( 'No description' ) .
			'</span>';
		}
	}

	/**
	 * Render table name column
	 *
	 * @param Collection $collection Row collection.
	 *
	 * @return string
	 */
	public function column_table_name( $collection ): string {
		$table_name = esc_html( strval( $collection->table_name ) );
		return $table_name;
	}

	/**
	 * Render posts column
	 *
	 * @param Collection $collection Row collection.
	 *
	 * @return string
	 */
	public function column_posts( $collection ): string {
		$count = number_format_i18n( $collection->count );
		return $count;
	}

	/**
	 * Message to be displayed when there are no items.
	 *
	 * @return string
	 */
	public function no_items() {
		return _e( 'No collections found.', 'windmill-data' );
	}

	/**
	 * Retrieves the list of bulk actions available for this table.
	 *
	 * @return string[]
	 */
	protected function get_bulk_actions(): array {
		return array();
	}

	/**
	 * Gets the name of the default primary column.
	 *
	 * @return string
	 */
	protected function get_default_primary_column_name() {
		return 'name';
	}
}
