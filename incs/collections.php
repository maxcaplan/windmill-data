<?php
/**
 * Windmill Data collections API
 *
 * @package windimll-data
 */

namespace WindmillData;

require_once WINDMILL_DATA_PLUGIN_DIR . 'incs/class-collection.php';


/**
 * Get the name of collections table
 *
 * @global wpdb $wpdb WordPress database abstraction object.
 *
 * @return string Table name
 */
function get_collections_table_name() {
	global $wpdb;
	return esc_sql( $wpdb->prefix . WINDMILL_DATA_PREFIX . WINDMILL_DATA_COLLECTIONS_TABLE_SUFFIX );
}

/**
 * Get the name of collection items table
 *
 * @global wpdb $wpdb WordPress database abstraction object.
 *
 * @return string Table name
 */
function get_collection_items_table_name() {
	global $wpdb;
	return esc_sql( $wpdb->prefix . WINDMILL_DATA_PREFIX . WINDMILL_DATA_COLLECTION_ITEMS_TABLE_SUFFIX );
}

/**
 * Setup database for collections
 *
 * @global wpdb $wpdb WordPress database abstraction object.
 */
function install_collections() {
	global $wpdb;

	// Create collections table.
	if ( ! _create_collections_table() ) {
		error_log( 'Windmill Data: failed to create collections database table "' . get_collections_table_name() . '"' );
		return false;
	}

	// Create collection items table.
	if ( ! _create_collection_items_table() ) {
		error_log( 'Windmill Data: failed to create collection items database table "' . get_collection_items_table_name() . '"' );
		return false;
	}

	// Set plugin database version option.
	if ( false === update_option( WINDMILL_DATA_DB_VERSION_KEY, WINDMILL_DATA_DB_VERSION ) ) {
		error_log( 'Windmill Data: failed to set "' . WINDMILL_DATA_DB_VERSION_KEY . '" option' );
		return false;
	}

	return true;
}

/**
 * Upgrade database schemas for collections
 *
 * @global wpdb $wpdb WordPress database abstraction object.
 */
function upgrade_collections() {
	global $wpdb;

	$table_exists = function ( $table_name ) use ( $wpdb ) {
		return $wpdb->get_var(
			$wpdb->prepare( 'SHOW TABLES LIKE %s', $table_name )
		) === $table_name;
	};

	$tables_exist = $table_exists( get_collections_table_name() ) ||
					$table_exists( get_collection_items_table_name() );

	$installed_version = intval( get_option( WINDMILL_DATA_DB_VERSION_KEY ) );

	if ( ! $tables_exist && $installed_version <= 0 ) {
		return install_collections();
	}

	if ( WINDMILL_DATA_DB_VERSION === $installed_version ) {
		return install_collections();
	}

	error_log( 'Windmill Data: unknown plugin database version found "' . $installed_version . '"' );
	return false;
}

/**
 * Create database collections table
 *
 * @global wpdb $wpdb WordPress database abstraction object.
 *
 * @return bool Whether the table was created.
 */
function _create_collections_table() {
	global $wpdb;

	$table_name = get_collections_table_name();

	$charset_collate = $wpdb->get_charset_collate();

	// Table creation query.
	$sql = "CREATE TABLE $table_name (
		id mediumint(9) NOT NULL AUTO_INCREMENT,
		table_name text NOT NULL,
		name varchar(256) NOT NULL,
		description text,
		PRIMARY KEY  (id)
	) $charset_collate;";

	// Run query.
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	dbDelta( $sql );

	// Check table was created.
	return $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_name ) ) === $table_name;
}

/**
 * Create database collection items table
 *
 * @global wpdb $wpdb WordPress database abstraction object.
 */
function _create_collection_items_table() {
	global $wpdb;

	$table_name = get_collection_items_table_name();

	$charset_collate = $wpdb->get_charset_collate();

	// Table creation query.
	$sql = "CREATE TABLE $table_name (
		id mediumint(9) NOT NULL AUTO_INCREMENT,
		table_name text NOT NULL,
		item_id mediumint(9) NOT NULL,
		PRIMARY KEY  (id)
	) $charset_collate;";

	// Run query.
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	dbDelta( $sql );

	// Check table was created.
	return $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_name ) ) === $table_name;
}

/**
 * Retrieves collections in database.
 *
 * The return type varies depending on the value passed to `$args['fields']`.
 *
 * The following will result in an array of objects being returned:
 *
 * - 'all'
 * - unset
 *
 * The following will result in an int being returned:
 *
 * - 'count'
 *
 * @param array $_args Optional. Array of query arguments.
 *
 * @global wpdb $wpdb WordPress database abstraction object.
 *
 * @return Collection[]|int Array of collections or count of collections
 */
function get_collections( $_args = array() ) {
	global $wpdb;

	$args = wp_parse_args(
		$_args,
		array(
			'fields'  => '',
			'page'    => '',
			'number'  => '',
			'offset'  => '',
			'orderby' => '',
			'order'   => '',
			'search'  => '',
		)
	);

	$collections_table_name = get_collections_table_name();
	$items_table_name       = get_collection_items_table_name();

	$orderby = parse_collections_orderby( $args['orderby'] );
	$order   = parse_collections_order( $args['order'] );

	$count = 'count' === $args['fields'];

	$_number = intval( $args['number'] );
	$_offset = intval( $args['offset'] );

	$number = ( $_number <= 0 ) ? 20 : $_number;
	$offset = ( $_offset <= 0 ) ? null : $_offset;

	$search = get_collections_search_sql( $args['search'] );

	$select_clause = $count ? 'SELECT t.id' : 'SELECT t.*, IFNULL(tt.count, 0) AS `tt.count`';
	$from_clause   = "FROM $collections_table_name AS t";
	$join_clause   = $count ? '' : "LEFT JOIN (
			SELECT $items_table_name.table_name, COUNT(*) AS count FROM $items_table_name GROUP BY $items_table_name.table_name
		) AS tt ON tt.table_name = t.table_name";
	$where_clause  = $search ? "WHERE $search" : '';
	$order_clause  = "ORDER BY $orderby $order";
	$limit_clause  = empty( $offset ) ? $wpdb->prepare( 'LIMIT %d', $number ) : $wpdb->prepare( 'LIMIT %d, %d', $offset, $number );

	$request =
		"$select_clause
		$from_clause
		$join_clause
		$where_clause
		$order_clause
		$limit_clause;";

	$results = $wpdb->get_results( $request );

	if ( $wpdb->last_error ) {
		error_log( "Windmill Data: failed to get collections '$wpdb->last_error'" );
		return array();
	}

	$collections = parse_collections( $results );

	if ( empty( $collections ) ) {
		return $count ? 0 : array();
	}

	if ( ! is_array( $collections ) ) {
		return $count ? 1 : array( $collections );
	}

	return $count ? count( $collections ) : $collections;
}

/**
 * Count how many collections there are.
 *
 * @return int
 */
function count_collections() {
	return get_collections( array( 'fields' => 'count' ) );
}

/**
 * Retrieves a collection by id in database.
 *
 * The fields param determins what data is gotten for the collection as follows:
 *
 * - 'all' (default): All data fields
 * - 'id': Just the id data field
 *
 * @param int    $id Id of collection to get.
 * @param string $fields Optional. What fields to get for collection.
 *
 * @global wpdb $wpdb WordPress database abstraction object.
 *
 * @return Collection
 */
function get_collection( $id, $fields = 'all' ) {
	global $wpdb;

	if ( ! isset( $id ) || empty( $id ) ) {
		return;
	}

	$collections_table_name = get_collections_table_name();
	$items_table_name       = get_collection_items_table_name();

	$collection_id = intval( $id );

	$all_fields = strtolower( $fields ) === 'all';

	$select_clause = $all_fields ? 'SELECT t.*, IFNULL(tt.count, 0) AS `tt.count`' : 'SELECT t.id';
	$from_clause   = "FROM $collections_table_name AS t";
	$join_clause   = $all_fields ? "LEFT JOIN (
			SELECT $items_table_name.table_name, COUNT(*) AS count FROM $items_table_name GROUP BY $items_table_name.table_name
		) AS tt ON tt.table_name = t.table_name" : '';
	$where_clause  = $wpdb->prepare( 'WHERE t.id = %d', $collection_id );

	$request =
		"$select_clause
		$from_clause
		$join_clause
		$where_clause;";

	$results = $wpdb->get_results( $request );

	if ( $wpdb->last_error ) {
		error_log( "Windmill Data: failed to get collections '$wpdb->last_error'" );
		return;
	}

	$collections = parse_collections( $results );

	if ( empty( $collections ) ) {
		return;
	}

	if ( ! is_array( $collections ) ) {
		return $collections;
	}

	return $collections[0];
}

/**
 * Check if a collection exists for a given id
 *
 * @param int $id Id of collection to check for.
 *
 * @return bool
 */
function collection_exists( $id ) {
	$colection  = get_collection( $id, 'id' );
	return ! empty( $colection );
}

/**
 * Parse and sanitize the orderby key for collections
 *
 * @param string $orderby_raw Alias for the field to order by.
 *
 * @return string Value to be used in ORDER clause.
 */
function parse_collections_orderby( $orderby_raw ) {
	if ( ! is_string( $orderby_raw ) || empty( $orderby_raw ) ) {
		return 't.name';
	}

	$_orderby = trim( strtolower( $orderby_raw ) );

	if ( in_array( $_orderby, array( 'name', 'description' ), true ) ) {
		return "t.$_orderby";
	}

	if ( in_array( $_orderby, array( 'count' ), true ) ) {
		return "tt.$_orderby";
	}

	return 't.name';
}

/**
 * Parse and sanitize the order key for collections
 *
 * @param string $order_raw Alias for the sort order.
 *
 * @return string Value to be used in ORDER clause.
 */
function parse_collections_order( $order_raw ) {
	if ( ! is_string( $order_raw ) || empty( $order_raw ) || 'ASC' !== strtoupper( $order_raw ) ) {
		return 'DESC';
	}

	return 'ASC';
}

/**
 * Parse and sanitize collections data
 *
 * @param array $collections_raw Collections data or array of collections data.
 *
 * @return Collection|Collection[]
 */
function parse_collections( $collections_raw ) {
	if ( ( ! is_array( $collections_raw ) && ! is_object( $collections_raw ) ) || empty( $collections_raw ) ) {
		return;
	}

	$_collections_raw = (array) $collections_raw;

	$is_list = array_keys( $_collections_raw ) === range( 0, count( $_collections_raw ) - 1 );

	if ( ! $is_list ) {
		return _parse_collection( $_collections_raw );
	}

	$collections = array();

	foreach ( $_collections_raw as $key => $value ) {
		$collection = _parse_collection( $value );

		if ( isset( $collection ) ) {
			array_push( $collections, $collection );
		}
	}

	if ( empty( $collections ) ) {
		return;
	}

	return $collections;
}

/**
 * Parse and sanitize an individual collection data
 *
 * @param array $collection_raw Collection data.
 *
 * @return Collection
 */
function _parse_collection( $collection_raw ) {
	if ( ( ! is_array( $collection_raw ) && ! is_object( $collection_raw ) ) || empty( $collection_raw ) ) {
		return;
	}

	$_collection_raw = (array) $collection_raw;

	$fields = array();

	foreach ( $_collection_raw as $key => $value ) {
		$_key = strtolower( $key );

		if ( 'id' === $_key ) {
			$fields[ $_key ] = max( intval( $value ), 0 );
		} elseif ( 'table_name' === $_key ) {
			$fields[ $_key ] = strval( $value );
		} elseif ( 'name' === $_key ) {
			$fields[ $_key ] = strval( $value );
		} elseif ( 'description' === $_key ) {
			$fields[ $_key ] = strval( $value );
		} elseif ( 'tt.count' === $_key || 'count' === $_key ) {
			$fields['count'] = max( intval( $value ), 0 );
		}
	}

	if ( empty( $fields ) ) {
		return;
	}

	return new Collection( $fields );
}

/**
 * Generate sanitized sql string for a search term for collections
 *
 * @param string $search_raw Search string.
 *
 * @global wpdb $wpdb WordPress database abstraction object.
 *
 * @return string|false Search sql string, false otherwise
 */
function get_collections_search_sql( $search_raw ) {
	global $wpdb;

	if ( ! is_string( $search_raw ) || empty( $search_raw ) ) {
		return false;
	}

	$like = '%' . $wpdb->esc_like( $search_raw ) . '%';

	return $wpdb->prepare( '(t.name LIKE %s)', $like );
}
