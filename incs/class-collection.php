<?php
/**
 * Collection object class
 *
 * @package WindmillData
 */

namespace WindmillData;

if ( class_exists( __NAMESPACE__ . '\Collection' ) ) {
	return;
}

/**
 * Collection object
 */
class Collection {

	/**
	 * Collection ID
	 *
	 * @var int
	 */
	public $id;

	/**
	 * Collection table name
	 *
	 * @var string
	 */
	public $table_name;

	/**
	 * Collection display name
	 *
	 * @var string
	 */
	public $name;

	/**
	 * Collection description
	 *
	 * @var string
	 */
	public $description;

	/**
	 * Number of items in collection
	 *
	 * @var int
	 */
	public $count = 0;

	/**
	 * Constructor
	 *
	 * @param array $collection Collection assosiative array.
	 */
	public function __construct( $collection ) {
		if ( array_key_exists( 'id', $collection ) ) {
			$this->id = $collection['id'];
		}

		if ( array_key_exists( 'table_name', $collection ) ) {
			$this->table_name = $collection['table_name'];
		}

		if ( array_key_exists( 'name', $collection ) ) {
			$this->name = $collection['name'];
		}

		if ( array_key_exists( 'description', $collection ) ) {
			$this->description = $collection['description'];
		}

		if ( array_key_exists( 'count', $collection ) ) {
			$this->count = ( intval( $collection['count'] ) < 0 ) ? 0 : intval( $collection['count'] );
		}
	}
}
