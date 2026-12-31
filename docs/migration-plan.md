# WholesalePro — Database Migration Plan

**Document Reference:** SRS-MSAI-012 (Section 8.1 & NFR-05, NFR-10)  
**Milestone:** Day 03 — Data Model Definition  
**Target Engine:** MySQL / MariaDB (via WordPress `dbDelta()` in custom plugin activation hook)

## 1. Execution Order (Dependency-Safe)
Tables must be created in the following order so all logical foreign key relationships resolve cleanly:

1. `{$wpdb->prefix}wholesalepro_customer_groups` (no external custom FKs)
2. `{$wpdb->prefix}wholesalepro_wholesale_profiles` (references `wp_users`, `wp_customer_groups`)
3. `{$wpdb->prefix}wholesalepro_approval_requests` (references `wp_wholesale_profiles`, `wp_users`)
4. `{$wpdb->prefix}wholesalepro_price_tiers` (references WooCommerce products/variants, `wp_customer_groups`)
5. `{$wpdb->prefix}wholesalepro_customer_prices` (references `wp_users`, WooCommerce products/variants)
6. `{$wpdb->prefix}wholesalepro_quotes` (references `wp_users`)
7. `{$wpdb->prefix}wholesalepro_quote_items` (references `wp_quotes`, WooCommerce products/variants)
8. `{$wpdb->prefix}wholesalepro_stock_alerts` (references WooCommerce products/variants)
9. `{$wpdb->prefix}wholesalepro_audit_events` (references `wp_users`)

## 2. Idempotency & Repeatable Migrations
- All table definitions use WordPress `dbDelta()` with `CREATE TABLE IF NOT EXISTS` semantics.
- A schema version option (`wholesalepro_db_version`) is stored in `wp_options`.
- Migrations run safely on both:
  - **Empty database** (fresh checkout / Day 20 handover check)
  - **Seeded database** (existing Day 02 sample products remain untouched)

## 3. Data Integrity & Deletion Policy
- **Primary Keys:** Every table uses `BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY`.
- **Timestamps:** Every mutable entity includes `created_at` and `updated_at`.
- **Soft Delete / Retention:** `wp_wholesale_profiles`, `wp_approval_requests`, `wp_quotes`, and `wp_audit_events` are retained for audit history; status flags handle lifecycle transitions instead of hard deletion.
- **Hard Delete:** Only temporary/draft cart or test records may be hard-deleted via explicit admin cleanup.

## 4. Rollback Strategy
- On plugin deactivation: keep tables and data intact to prevent accidental data loss.
- On explicit test reset (`uninstall.php` with `WP_UNINSTALL_PLUGIN` check): drop custom tables in **reverse order** (9 down to 1) and remove `wholesalepro_db_version` from `wp_options`.

## 5. Verification (Day 04)
Activate plugin on a fresh local install, confirm all 9 tables exist, deactivate/reactivate and confirm no data loss or duplicate tables, then record screenshots as evidence.
