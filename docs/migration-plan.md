# WholesalePro — Migration Plan (Day 3)

How the Day 3 data model becomes real tables, safely and repeatably.

## Approach

- Tables are created by the `wholesalepro-core` plugin on activation
  using WordPress `dbDelta()`, with the site table prefix
  (e.g. `wp_wholesale_profiles`). No manual SQL in phpMyAdmin.
- A schema version option (`wholesalepro_schema_version`) records
  which version is installed. On plugin load, if the stored version
  is older than the code version, the upgrade routine runs once.
- Each migration is additive first (new tables/columns). Destructive
  changes (dropping a column) only happen in a later version after
  the data is confirmed unused, and are noted in the changelog.
- Deactivation does **not** delete data. Uninstall cleanup is a
  separate, explicit step so an accidental deactivate cannot lose
  applications, quotes or audit history.

## Order of creation

1. `customer_groups` (no dependencies)
2. `wholesale_profiles` (references user + group)
3. `approval_requests` (references profile)
4. `price_tiers` (references group; product/category by id)
5. `quotes`, then `quote_items`
6. `audit_events`, `stock_alerts`

## Verification after migration

- All eight tables exist with the site prefix.
- Re-activating the plugin runs cleanly a second time (idempotent —
  `dbDelta` only applies differences).
- A test application creates one profile row with status `pending`
  and no group; no wholesale price is visible to that user.
- No secrets, passwords or database dumps are committed to Git —
  only the migration code.
