<?php
/**
 * Initialize plugin
 *
 * @package WindmillData
 */

namespace WindmillData\Setup;

use function WindmillData\Database\upgrade_collections_table;

/** Setup plugin database tables */
function install_database() {
	upgrade_collections_table();
}

// Install database on plugin activation.
register_activation_hook( WINDMILL_DATA_PLUGIN_FILE, __NAMESPACE__ . '\install_database' );
