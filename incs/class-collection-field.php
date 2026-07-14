<?php
/**
 * Collection field object
 *
 * @package WindmillData
 */

namespace WindmillData;

if ( class_exists( __NAMESPACE__ . '\CollectionField' ) ) {
	return;
}

/**
 * Collection field object
 */
class CollectionField {
	//
	// Private Properties.
	//

	/**
	 * Field name. Follows MySQL column nameing rules
	 *
	 * @var string
	 */
	private $name;

	/**
	 * Field data type. Options are as follows:
	 *
	 * - bool
	 * - int
	 * - float
	 * - string
	 * - date
	 *
	 * @var string
	 */
	private $type;

	/**
	 * Maximum number of characters. null or negative value for max size. Only applicable to `string` type
	 *
	 * @var int|null
	 */
	private $characters = null;

	/**
	 * Whether the field is nullable. Default true
	 *
	 * @var bool
	 */
	private $nullable = true;

	/**
	 * Default field value
	 *
	 * @var mixed
	 */
	private $default = null;

	//
	// Static Properties.
	//

	/**
	 * Boolean type string
	 *
	 * @var string
	 */
	public static $bool = 'bool';

	/**
	 * Integer type string
	 *
	 * @var string
	 */
	public static $int = 'int';

	/**
	 * Float type string
	 *
	 * @var string
	 */
	public static $float = 'float';

	/**
	 * Double type string
	 *
	 * @var string
	 */
	public static $double = 'double';

	/**
	 * String type string
	 *
	 * @var string
	 */
	public static $string = 'string';

	/**
	 * VarChar type string
	 *
	 * @var string
	 */
	public static $varchar = 'varchar';

	/**
	 * Date type string
	 *
	 * @var string
	 */
	public static $date = 'date';

	/**
	 * DateTime type string
	 *
	 * @var string
	 */
	public static $datetime = 'datetime';

	/**
	 * Regex pattern for matching invalid field name characters
	 *
	 * @var string
	 */
	public static $name_pattern = '/[^a-zA-Z0-9_$ ]/';

	//
	// Public Methods.
	//

	/**
	 * Construct new collection field
	 *
	 * `$args` has the following optional fields:
	 *
	 * - `'characters' => string`: Max character size for field value. null or negative value for max size.
	 * - `'nullable'   => bool`: Whether the field is nullable. Default true.
	 * - `'default'    => mixed`: Default field value.
	 *
	 * @param string $name Field name.
	 * @param string $type Field type.
	 * @param array  $args Optional. Type arguments.
	 */
	public function __construct( $name, $type, $args = array() ) {
		$this->set_name( $name );
		$this->set_type( $type );

		if ( isset( $args['characters'] ) ) {
			$this->set_characters( $args['characters'] );
		}

		if ( isset( $args['nullable'] ) ) {
			$this->set_nullable( $args['nullable'] );
		}

		if ( isset( $args['default'] ) ) {
			$this->set_default( $args['default'] );
		}
	}

	/**
	 * Generate sanitized SQL string for field object
	 *
	 * @return string|false SQL string, False otherwise
	 */
	public function generate_sql(): string|false {
		if ( ! self::valid_field_name( $this->name ) ) {
			return false;
		}

		if ( ! self::valid_field_type( $this->type ) ) {
			return false;
		}

		$default_value = $this->parse_field_default();

		$field_name     = '`' . $this->name . '` ';
		$field_type     = self::type_sql( $this->type );
		$field_default  = ( false === $default_value ) ? '' : " DEFAULT $default_value";
		$field_nullable = $this->nullable ? '' : ' NOT NULL';

		if ( $this->type === self::$string || $this->type === self::$varchar ) {
			if ( empty( $this->characters ) || $this->characters < 0 ) {
				$field_type = 'TEXT';
			} else {
				$field_type = 'VARCHAR(' . strval( min( $this->characters, 65535 ) ) . ')';
			}
		}

		return $field_name . $field_type . $field_default . $field_nullable;
	}

	//
	// Private methods.
	//

	/**
	 * Parse and sanitize field default value
	 *
	 * @return string|false False if invalid default value
	 */
	private function parse_field_default(): string|false {
		if ( ! self::valid_field_default( $this->type, $this->default ) ) {
			return false;
		}

		if ( $this->type === self::$bool ) {
			if ( is_string( $this->default ) ) {
				$default_value = trim( strtolower( $this->default ) );

				if ( 'true' === $default_value ) {
					return '1';
				}

				if ( 'false' === $default_value ) {
					return '0';
				}

				return boolval( intval( $default_value ) ) ? '1' : '0';
			}

			return boolval( $this->default ) ? '1' : '0';
		}

		if ( $this->type === self::$int ) {
			return strval( intval( $this->default ) );
		}

		if ( $this->type === self::$float || $this->type === self::$double ) {
			return strval( floatval( $this->default ) );
		}

		if ( $this->type === self::$string || $this->type === self::$varchar ) {
			$default_value = substr( strval( $this->default ), 0, boolval( $this->characters ) ? $this->characters : -1 );
			return "'" . esc_sql( $default_value ) . "'";
		}

		if ( $this->type === self::$date || $this->type === self::$datetime ) {
			return "'" . esc_sql( strval( $default_value ) ) . "'";
		}

		return false;
	}

	//
	// Getter methods.
	//

	/**
	 * Get field name value
	 *
	 * @return string
	 */
	public function get_name() {
		return $this->name;
	}

	/**
	 * Get field type value
	 *
	 * @return string
	 */
	public function get_type() {
		return $this->type;
	}

	/**
	 * Get field characters value
	 *
	 * @return ?int
	 */
	public function get_characters() {
		return $this->characters;
	}

	/**
	 * Get field nullable value
	 *
	 * @return bool
	 */
	public function get_nullable() {
		return $this->nullable;
	}

	/**
	 * Get field default value
	 *
	 * @return mixed
	 */
	public function get_default() {
		return $this->default;
	}

	//
	// Setter Methods.
	//

	/**
	 * Set field name value
	 *
	 * @param string $value Field name value.
	 *
	 * @return null|false False if value is invalid
	 */
	public function set_name( $value ) {
		$_name = trim( strval( $value ) );

		if ( ! self::valid_field_name( $_name ) ) {
			return false;
		}

		$this->name = $_name;
	}

	/**
	 * Set field type value
	 *
	 * @param string $value Field type value.
	 *
	 * @return null|false False if value is invalid
	 */
	public function set_type( $value ) {
		$_type = trim( strtolower( strval( $value ) ) );

		if ( ! self::valid_field_type( $_type ) ) {
			return false;
		}

		$this->type = $_type;
	}

	/**
	 * Set field characters value
	 *
	 * @param int|null $value Field characters value.
	 */
	public function set_characters( $value ): void {
		$this->characters = empty( $value ) ? null : intval( $value );
	}

	/**
	 * Set field nullable value
	 *
	 * @param bool $value Field nullable value.
	 */
	public function set_nullable( $value ): void {
		$this->nullable = boolval( $value );
	}

	/**
	 * Set field default value
	 *
	 * @param mixed $value Field default value.
	 *
	 * @return null|false False if value is invalid
	 */
	public function set_default( $value ) {
		if ( ! self::valid_field_default( $this->type, $value ) ) {
			return false;
		}

		$this->default = $value;
	}

	//
	// Static Methods.
	//

	/**
	 * Get array of valid field type string values
	 *
	 * @return array
	 */
	public static function field_types() {
		return array(
			self::$bool,
			self::$int,
			self::$float,
			self::$double,
			self::$string,
			self::$varchar,
			self::$date,
			self::$datetime,
		);
	}

	/**
	 * Check whether a field name string is valid
	 *
	 * @param string $name Field name.
	 *
	 * @return bool
	 */
	public static function valid_field_name( $name ) {
		return is_string( $name ) && ! empty( $name ) && ! boolval( preg_match( self::$name_pattern, $name ) );
	}

	/**
	 * Get array of all invalid characters in a field name string
	 *
	 * @param string $name Field name.
	 *
	 * @return string[]
	 */
	public static function get_invalid_name_chars( $name ): array {
		if ( ! is_string( $name ) ) {
			return array();
		}

		$matches = array();
		preg_match_all( self::$name_pattern, $name, $matches );
		return ( isset( $matches[0] ) && is_array( $matches[0] ) ) ? $matches[0] : array();
	}

	/**
	 * Check whether a field type string is valid
	 *
	 * @param string $type Field Type string.
	 *
	 * @return bool
	 */
	public static function valid_field_type( $type ): bool {
		if ( ! is_string( $type ) ) {
			return false;
		}

		return in_array(
			$type,
			self::field_types(),
			true
		);
	}

	/**
	 * Check whether a field default value is valid for a field type value
	 *
	 * @param string $type Field type value.
	 * @param mixed  $default_value Field default type.
	 *
	 * @return bool
	 */
	public static function valid_field_default( $type, $default_value ): bool {
		if ( ! self::valid_field_type( $type ) ) {
			return false;
		}

		if ( $type === self::$bool ) {
			if ( is_string( $default_value ) ) {
				$default_value = trim( strtolower( $default_value ) );
				return is_numeric( $default_value ) || in_array( $default_value, array( 'true', 'false' ), true );
			}

			return is_bool( $default_value ) || is_numeric( $default_value );
		}

		if ( $type === self::$int ) {
			return is_numeric( $default_value );
		}

		if ( $type === self::$float || $type === self::$double ) {
			return is_numeric( $default_value );
		}

		if ( $type === self::$string || $type === self::$varchar ) {
			return is_string( $default_value ) || is_numeric( $default_value );
		}

		if ( $type === self::$date || $type === self::$datetime ) {
			return is_string( $default_value );
		}

		return false;
	}

	/**
	 * Get sql string for a field type value.
	 *
	 * @param string $type Field type value.
	 *
	 * @return string|false Type string, false otherwise.
	 */
	public static function type_sql( $type ): string|false {
		if ( ! is_string( $type ) ) {
			return false;
		}

		$_type = trim( strtolower( $type ) );

		switch ( $_type ) {
			case self::$bool:
				return 'BOOL';

			case self::$int:
				return 'INT';

			case self::$float:
				return 'DOUBLE';

			case self::$double:
				return 'DOUBLE';

			case self::$string:
				return 'VARCHAR';

			case self::$varchar:
				return 'VARCHAR';

			case self::$date:
				return 'DATETIME';

			case self::$datetime:
				return 'DATETIME';
		}

		return false;
	}

	/**
	 * Construct new boolean collection field type.
	 *
	 * @param string $name Field name.
	 * @param array  $args See `__construct` for `$args` options.
	 *
	 * @return CollectionField
	 */
	public static function bool( $name, $args = array() ) {
		return new self( $name, self::$bool, $args );
	}

	/**
	 * Construct new boolean collection field type.
	 *
	 * @param string $name Field name.
	 * @param array  $args See `__construct` for `$args` options.
	 *
	 * @return CollectionField
	 */
	public static function int( $name, $args = array() ) {
		return new self( $name, self::$int, $args );
	}

	/**
	 * Construct new boolean collection field type.
	 *
	 * @param string $name Field name.
	 * @param array  $args See `__construct` for `$args` options.
	 *
	 * @return CollectionField
	 */
	public static function float( $name, $args = array() ) {
		return new self( $name, self::$float, $args );
	}

	/**
	 * Construct new boolean collection field type.
	 *
	 * @param string $name Field name.
	 * @param array  $args See `__construct` for `$args` options.
	 *
	 * @return CollectionField
	 */
	public static function string( $name, $args = array() ) {
		return new self( $name, self::$string, $args );
	}

	/**
	 * Construct new boolean collection field type.
	 *
	 * @param string $name Field name.
	 * @param array  $args See `__construct` for `$args` options.
	 *
	 * @return CollectionField
	 */
	public static function date( $name, $args = array() ) {
		return new self( $name, self::$date, $args );
	}
}
