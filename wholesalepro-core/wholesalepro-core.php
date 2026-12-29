<?php
/**
 * Plugin Name: WholesalePro Core
 * Description: B2B wholesale rules for WholesalePro — buyer approval, role-based catalogue/pricing, tier pricing, minimum order, quotes, bulk order and reorder. Custom plugin, no paid extensions.
 * Version: 0.1.0
 * Author: Hammad Bin Munir
 * Requires at least: 6.0
 * Requires PHP: 8.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // No direct access.
}

define( 'WHOLESALEPRO_CORE_VERSION', '0.1.0' );

// Activation: create default options (roles and tables come in later milestones).
register_activation_hook( __FILE__, function () {
	if ( false === get_option( 'wholesalepro_core_settings' ) ) {
		add_option( 'wholesalepro_core_settings', array(
			'version' => WHOLESALEPRO_CORE_VERSION,
		) );
	}
} );
