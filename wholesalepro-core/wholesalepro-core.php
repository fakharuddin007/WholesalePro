<?php
/**
 * Plugin Name: WholesalePro Core
 * Description: B2B wholesale rules for WholesalePro — buyer approval, role-based catalogue/pricing, tier pricing, minimum order, quotes, bulk order and reorder. Custom plugin, no paid extensions.
 * Version: 0.2.0
 * Author: Hammad Bin Munir
 * Requires at least: 6.0
 * Requires PHP: 8.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // No direct access.
}

define( 'WHOLESALEPRO_CORE_VERSION', '0.2.0' );
define( 'WHOLESALEPRO_DB_VERSION', '1.0.0' );

require_once plugin_dir_path( __FILE__ ) . 'includes/roles.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/activator.php';

// Activation (Day 04): create the 9 custom tables, the two wholesale
// roles, default customer groups and default options. Safe to re-run:
// dbDelta() and the seed check never delete or duplicate existing data.
register_activation_hook( __FILE__, function () {
	wholesalepro_create_tables();
	wholesalepro_create_roles();
	wholesalepro_seed_default_groups();

	if ( false === get_option( 'wholesalepro_core_settings' ) ) {
		add_option( 'wholesalepro_core_settings', array(
			'version' => WHOLESALEPRO_CORE_VERSION,
		) );
	}
} );

// Deactivation intentionally does nothing: tables, roles and data stay
// intact so nothing is lost by accident. Only uninstall.php (explicit
// plugin deletion in wp-admin) removes them.
