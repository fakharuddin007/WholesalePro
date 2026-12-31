# Day 3 Notes — Data Model, ERD, Migration Plan, Architecture

Date: 30 Dec 2026 (prepared ahead on 29 Dec because 30 Dec is a busy day)

## Done
- Data model defined for wholesale profiles, approval requests,
  customer groups, price tiers, quotes + quote items, audit events
  and stock alerts: `docs/data-model-erd.md` (with ERD diagram).
- Migration plan written: plugin activation creates tables with
  `dbDelta()`, schema versioning, additive changes, no data loss on
  deactivation: `docs/migration-plan.md`.
- Architecture decisions recorded (free build, WooCommerce as source
  of truth, server-side enforcement, price resolution order, audit,
  local-first delivery): `docs/architecture-decision-record.md`.

## Key decisions
- Products/orders are never copied out of WooCommerce; custom tables
  hold wholesale state only.
- Wholesale prices are resolved server-side for approved buyers only.

## Next (Day 4)
- Plugin structure: activation hook creating the tables above,
  Wholesale Applicant / Wholesale Buyer roles, secure configuration.
