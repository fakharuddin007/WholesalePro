# Day 04 Notes — Plugin Structure, Tables and Roles

**Milestone:** SRS Day 04 — plugin structure (activation hook, secure configuration, roles)
**Plugin:** wholesalepro-core v0.2.0

## What was built
- Activation hook creates the 9 custom tables from the Day 03 data model
  (`docs/data-model-erd.md`) in the dependency-safe order of
  `docs/migration-plan.md`, using WordPress `dbDelta()`.
- Table prefix: `{$wpdb->prefix}wholesalepro_` (e.g. `wp_wholesalepro_quotes`).
- Custom roles: `wholesale_applicant` (pending approval, `read` only — no
  price/catalogue access) and `wholesale_buyer` (approved buyer).
- Default customer groups seeded once: Retail, Silver Wholesale, Gold Wholesale.
- Schema version stored in `wholesalepro_db_version` option (1.0.0).

## Safety rules
- Re-activation is idempotent: `dbDelta()` creates only what is missing and
  the group seed runs only when the table is empty. No data loss, no duplicates.
- Deactivation changes nothing. Only `uninstall.php` (explicit plugin
  deletion, guarded by `WP_UNINSTALL_PLUGIN`) drops tables in reverse order,
  removes roles and deletes plugin options.
- No secrets in code or repo; configuration stays in wp-config / options.

## Verification (evidence screenshots)
1. XAMPP Apache + MySQL running.
2. WholesalePro Core active, version 0.2.0.
3. phpMyAdmin shows all 9 `wp_wholesalepro_*` tables.
4. Role dropdown shows Wholesale Applicant + Wholesale Buyer.
5. Storefront loads normally.
6. Deactivate → reactivate: still 9 tables, no duplicates.
7. GitHub Desktop after commit + push.
