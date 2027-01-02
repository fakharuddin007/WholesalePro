<?php
/**
 * WholesalePro activation: create the 9 custom tables from the Day 03
 * data model / migration plan (docs/data-model-erd.md, docs/migration-plan.md).
 *
 * Safe to run again: dbDelta() only creates what is missing or updates
 * the schema, it does not delete existing rows. Deactivating the plugin
 * keeps all tables and data (see uninstall.php for the explicit reset).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // No direct access.
}

function wholesalepro_create_tables() {
	global $wpdb;

	require_once ABSPATH . 'wp-admin/includes/upgrade.php';

	$charset_collate = $wpdb->get_charset_collate();
	$p               = $wpdb->prefix . 'wholesalepro_';

	$sql = array();

	// 1. Customer groups (tiers + minimum order rules).
	$sql[] = "CREATE TABLE {$p}customer_groups (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		name varchar(100) NOT NULL,
		slug varchar(100) NOT NULL,
		permissions_scope text NULL,
		min_order_amount decimal(12,2) NOT NULL DEFAULT 0.00,
		created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
		updated_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
		PRIMARY KEY  (id),
		UNIQUE KEY slug (slug)
	) $charset_collate;";

	// 2. Wholesale profiles (B2B business details, 1:1 with wp_users).
	$sql[] = "CREATE TABLE {$p}wholesale_profiles (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		user_id bigint(20) unsigned NOT NULL,
		customer_group_id bigint(20) unsigned NULL,
		company_name varchar(190) NOT NULL,
		tax_id varchar(100) NULL,
		business_phone varchar(50) NULL,
		status varchar(30) NOT NULL DEFAULT 'pending',
		created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
		updated_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
		PRIMARY KEY  (id),
		UNIQUE KEY user_id (user_id),
		KEY customer_group_id (customer_group_id),
		KEY status (status)
	) $charset_collate;";

	// 3. Approval requests (every review decision, FR-04).
	$sql[] = "CREATE TABLE {$p}approval_requests (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		wholesale_profile_id bigint(20) unsigned NOT NULL,
		reviewer_id bigint(20) unsigned NULL,
		decision varchar(30) NOT NULL DEFAULT 'pending',
		reason text NULL,
		reviewed_at datetime NULL,
		created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
		updated_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
		PRIMARY KEY  (id),
		KEY wholesale_profile_id (wholesale_profile_id),
		KEY decision (decision)
	) $charset_collate;";

	// 4. Price tiers (quantity-breakpoint pricing, FR-06).
	$sql[] = "CREATE TABLE {$p}price_tiers (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		product_id bigint(20) unsigned NOT NULL,
		variant_id bigint(20) unsigned NULL,
		customer_group_id bigint(20) unsigned NOT NULL,
		min_qty int(11) NOT NULL DEFAULT 1,
		max_qty int(11) NULL,
		tier_price decimal(12,2) NOT NULL,
		created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
		updated_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
		PRIMARY KEY  (id),
		KEY product_id (product_id),
		KEY customer_group_id (customer_group_id)
	) $charset_collate;";

	// 5. Customer prices (negotiated overrides per buyer, FR-06).
	$sql[] = "CREATE TABLE {$p}customer_prices (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		user_id bigint(20) unsigned NOT NULL,
		product_id bigint(20) unsigned NOT NULL,
		variant_id bigint(20) unsigned NULL,
		special_price decimal(12,2) NOT NULL,
		created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
		updated_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
		PRIMARY KEY  (id),
		KEY user_id (user_id),
		KEY product_id (product_id)
	) $charset_collate;";

	// 6. Quotes (FR-09).
	$sql[] = "CREATE TABLE {$p}quotes (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		user_id bigint(20) unsigned NOT NULL,
		status varchar(30) NOT NULL DEFAULT 'draft',
		buyer_notes text NULL,
		admin_response text NULL,
		total_estimated decimal(12,2) NOT NULL DEFAULT 0.00,
		created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
		updated_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
		PRIMARY KEY  (id),
		KEY user_id (user_id),
		KEY status (status)
	) $charset_collate;";

	// 7. Quote items.
	$sql[] = "CREATE TABLE {$p}quote_items (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		quote_id bigint(20) unsigned NOT NULL,
		product_id bigint(20) unsigned NOT NULL,
		variant_id bigint(20) unsigned NULL,
		qty int(11) NOT NULL DEFAULT 1,
		unit_price decimal(12,2) NOT NULL DEFAULT 0.00,
		created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
		PRIMARY KEY  (id),
		KEY quote_id (quote_id),
		KEY product_id (product_id)
	) $charset_collate;";

	// 8. Stock alerts (FR-12).
	$sql[] = "CREATE TABLE {$p}stock_alerts (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		product_id bigint(20) unsigned NOT NULL,
		threshold_qty int(11) NOT NULL DEFAULT 0,
		current_qty int(11) NOT NULL DEFAULT 0,
		status varchar(30) NOT NULL DEFAULT 'open',
		created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
		updated_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
		PRIMARY KEY  (id),
		KEY product_id (product_id),
		KEY status (status)
	) $charset_collate;";

	// 9. Audit events (immutable log, FR-18).
	$sql[] = "CREATE TABLE {$p}audit_events (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		actor_id bigint(20) unsigned NULL,
		object_type varchar(100) NOT NULL,
		object_id bigint(20) unsigned NULL,
		action varchar(100) NOT NULL,
		metadata longtext NULL,
		correlation_id varchar(64) NULL,
		created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
		PRIMARY KEY  (id),
		KEY actor_id (actor_id),
		KEY object_type (object_type),
		KEY action (action)
	) $charset_collate;";

	foreach ( $sql as $statement ) {
		dbDelta( $statement );
	}

	update_option( 'wholesalepro_db_version', WHOLESALEPRO_DB_VERSION );
}

function wholesalepro_seed_default_groups() {
	global $wpdb;

	$table = $wpdb->prefix . 'wholesalepro_customer_groups';
	$count = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table}" ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- table name only.

	if ( $count > 0 ) {
		return; // Already seeded; never duplicate on re-activation.
	}

	$groups = array(
		array( 'Retail', 'retail', 0 ),
		array( 'Silver Wholesale', 'silver-wholesale', 0 ),
		array( 'Gold Wholesale', 'gold-wholesale', 0 ),
	);

	foreach ( $groups as $group ) {
		$wpdb->insert(
			$table,
			array(
				'name'             => $group[0],
				'slug'             => $group[1],
				'min_order_amount' => $group[2],
			),
			array( '%s', '%s', '%f' )
		);
	}
}
