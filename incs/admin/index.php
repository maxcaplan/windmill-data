<?php
/**
 * Windmill admin overview page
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

/**
 * Render a card for a windmill plugin
 *
 * @param string $title Title of plugin.
 * @param string $description Description of plugin.
 * @param string $actions Array of card link actions of format `label => href`.
 * @param string $dashicon Name of dashicon to display in card header.
 */
function render_plugin_card( $title, $description, $actions = array(), $dashicon = '' ) {
	$actions_html = '';

	if ( ! empty( $actions ) ) {
		$actions_html = '<ul class="windmill-overview-card__actions-list">';

		foreach ( $actions as $action_label => $action_href ) {
			$actions_html .= sprintf(
				'<li><a class="button" href="%2$s">%1$s</a></li>',
				esc_html( $action_label ),
				esc_url( $action_href )
			);
		}

		$actions_html .= '</ul>';
	}

	$dashicon_html = '';

	if ( ! empty( $dashicon ) ) {
		$dashicon_html = sprintf(
			' <span class="dashicons %1s"></span>',
			esc_html( $dashicon )
		);
	}

	printf(
		'
		<li class="postbox">
			<div class="postbox-header">
				<h2 class="hndle">%1$s%4$s</h2>
			</div>

			<div class="inside">
				<p>%2$s</p>
				%3$s
			</div>
		</li>
		',
		esc_html( $title ),
		esc_html( $description ),
		$actions_html,
		$dashicon_html
	);
}

/**
 * Render cards for data returned from `windmill_admin_plugin_cards` filter
 */
function render_plugin_cards() {
	$plugin_card_data = apply_filters( 'windmill_admin_plugin_cards', array() );

	if ( ! is_array( $plugin_card_data ) || empty( $plugin_card_data ) ) {
		return;
	}

	foreach ( $plugin_card_data as $card_key => $card_data ) {
		if ( is_array( $card_data ) ) {
			$args = wp_parse_args(
				$card_data,
				array(
					'title'       => $card_key,
					'description' => '',
					'actions'     => array(),
					'icon'        => '',
				)
			);

			render_plugin_card(
				$args['title'],
				$args['description'],
				$args['actions'],
				$args['icon']
			);
		}
	}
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

	<ul id="dashboard-widgets" class="windmill-data-plugins-list metabox-holder">
		<?php render_plugin_cards(); ?>
	</ul>
</div>

<?php
require_once ABSPATH . 'wp-admin/admin-footer.php';
?>
