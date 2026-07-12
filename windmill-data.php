<?php
/**
 * Windmill Data
 *
 * @package           WindmillData
 * @author            Max Caplan
 * @copyright         2026 Max Caplan
 * @license           GPL-2.0-or-later
 *
 * @wordpress-plugin
 * Plugin Name:       Windmill Data
 * Description:       Customizable data management WordPress plugin.
 * Version:           0.1.0
 * Requires at least: 6.9
 * Requires PHP:      8.3
 * Author:            Max Caplan
 * Author URI:        https://maxcaplan.com
 * Text Domain:       windmill-data
 * License:           GPL-3.0
 * License URI:       http://www.gnu.org/licenses/gpl-3.0.txt
 */

/**
 * Prevent direct file access for plugin
 * https://developer.wordpress.org/plugins/plugin-basics/best-practices/#avoiding-direct-file-access
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Define plugin global constants.
 */
define( 'WINDMILL_DATA_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'WINDMILL_DATA_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'WINDMILL_DATA_PLUGIN_FILE', __FILE__ );
define( 'WINDMILL_DATA_PLUGIN_BASE', plugin_basename( __FILE__ ) );
define( 'WINDMILL_DATA_UPLOADS_DIR', wp_upload_dir()['basedir'] . '/windmill-data/' );
define( 'WINDMILL_DATA_UPLOADS_URL', wp_upload_dir()['baseurl'] . '/windmill-data/' );

define( 'WINDMILL_DATA_PREFIX', 'windmill_data_' );

define( 'WINDMILL_DATA_DB_VERSION', 1 );
define( 'WINDMILL_DATA_DB_VERSION_KEY', 'windmill_data_version' );

define( 'WINDMILL_DATA_COLLECTIONS_TABLE_SUFFIX', 'collections' );
define( 'WINDMILL_DATA_COLLECTION_ITEMS_TABLE_SUFFIX', 'collection_items' );

/**
 * Require plugin includes.
 */

require_once WINDMILL_DATA_PLUGIN_DIR . 'incs/collections.php';
require_once WINDMILL_DATA_PLUGIN_DIR . 'incs/setup/index.php';
require_once WINDMILL_DATA_PLUGIN_DIR . 'incs/enqueue/index.php';
