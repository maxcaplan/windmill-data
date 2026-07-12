<?php
/**
 * Plugin file enqueuing
 *
 * @package WindmillData
 */

namespace WindmillData\Enqueue;

/**
 * Enqueue admin styles hook.
 */
function enqueue_admin_styles() {
	if ( ! is_admin() ) {
		return;
	}

	$asset_meta = get_asset_meta( WINDMILL_DATA_PLUGIN_DIR . 'build/css/admin.asset.php' );
	if ( is_null( $asset_meta ) ) {
		return;
	}

	$style_handle = 'windmill-data-admin-style';

	wp_enqueue_style(
		$style_handle,
		WINDMILL_DATA_PLUGIN_URL . 'build/css/admin.css',
		$asset_meta['dependencies'],
		$asset_meta['version']
	);

	$css = "@font-face {
		font-family: WindmillAdminIcons;
		src:
			url('" . WINDMILL_DATA_PLUGIN_URL . 'generated/icons.woff' . "') format('woff'),
			url('" . WINDMILL_DATA_PLUGIN_URL . 'generated/icons.woff2' . "') format('woff2');
	}";

	wp_add_inline_style( $style_handle, $css );
}

add_action( 'admin_enqueue_scripts', __NAMESPACE__ . '\enqueue_admin_styles' );

/**
 * Try to get an asset meta file at a given path
 *
 * @param string $asset_path Path to asset meta file.
 * @return array|null
 */
function get_asset_meta( $asset_path ) {
	if ( ! is_readable( $asset_path ) ) {
		return null;
	}
	return include $asset_path;
}
