<?php
/**
 * WholesalePro uninstall: only runs when the plugin is DELETED from
 * wp-admin (not on deactivate). Drops the 9 custom tables in reverse
 * order, removes the custom roles and plugin options.
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit; // No direct access.
}

global $wpdb;

$p = $wpdb->prefix . 'wholesalepro_';

$tables = array(
	'audit_events',
	'stock_alerts',
	'quote_items',
	'quotes',
	'customer_prices',
	'price_tiers',
	'approval_requests',
	'wholesale_profiles',
	'customer_groups',
);

foreach ( $tables as $table ) {
	// Table names are fixed strings above; no user input.
	$wpdb->query( "DROP TABLE IF EXISTS {$p}{$table}" ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
}

remove_role( 'wholesale_applicant' );
remove_role( 'wholesale_buyer' );

delete_option( 'wholesalepro_db_version' );
delete_option( 'wholesalepro_core_settings' );
