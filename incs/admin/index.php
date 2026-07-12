<?php
/**
 * Windmill admin page
 *
 * @package WindmillData
 */

namespace WindmillData\Admin;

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

require_once ABSPATH . 'wp-admin/admin-header.php';
?>

<div class="wrap">
	<h1 class="wp-heading-inline">
		<?php
		// Display page title.

		echo esc_html( get_admin_page_title() );
		?>
	</h1>
</div>

<?php
require_once ABSPATH . 'wp-admin/admin-footer.php';
?>
