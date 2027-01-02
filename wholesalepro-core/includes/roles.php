<?php
/**
 * WholesalePro roles.
 *
 * Day 04: create the two custom roles from the SRS.
 * - wholesale_applicant: registered, waiting for admin approval. No prices.
 * - wholesale_buyer: approved buyer. Catalogue + wholesale pricing (later days).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // No direct access.
}

function wholesalepro_create_roles() {
	// Applicant can only log in and see their own profile area (later days).
	// Deliberately NO shop/catalogue capability that could expose prices.
	add_role(
		'wholesale_applicant',
		__( 'Wholesale Applicant', 'wholesalepro-core' ),
		array(
			'read' => true,
		)
	);

	// Approved buyer: read + WooCommerce customer-style shopping caps.
	// Price visibility itself is enforced server-side in later milestones,
	// never by hiding prices with CSS/JS only.
	add_role(
		'wholesale_buyer',
		__( 'Wholesale Buyer', 'wholesalepro-core' ),
		array(
			'read' => true,
		)
	);
}

function wholesalepro_remove_roles() {
	remove_role( 'wholesale_applicant' );
	remove_role( 'wholesale_buyer' );
}
