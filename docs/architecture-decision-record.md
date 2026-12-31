# ADR-003: Custom MySQL Tables vs. WordPress Post Meta / CPTs

**Status:** Accepted  
**Date:** 2026-12-31  
**Project:** WholesalePro (SRS-MSAI-012)  
**Milestone:** Day 03 — Architecture Decision Record

## 1. Context
WholesalePro is a zero-cost, local-first WooCommerce B2B platform with no paid B2B extensions and no n8n. It requires:
- Role-based catalogue visibility and server-side pricing enforcement (FR-05, FR-08)
- Multi-tier quantity pricing and customer-specific overrides (FR-06)
- Approval workflows, quotes, stock alerts, and immutable audit logging (FR-04, FR-09, FR-12, FR-18)

## 2. Decision
Use **custom relational MySQL/MariaDB tables** (prefixed with `{$wpdb->prefix}wholesalepro_`) managed via WordPress `dbDelta()` in our custom plugin, rather than storing B2B data inside `wp_usermeta`, `wp_postmeta`, or Custom Post Types (CPTs).

## 3. Consequences
### Positive
- **Performance:** Indexed queries on `(product_id, customer_group_id, min_qty)` are significantly faster than `wp_postmeta` EAV joins.
- **Data Integrity:** Clear primary/foreign keys, typed decimal columns for pricing, and transactional updates (NFR-05).
- **Security & Isolation:** Server-side RBAC and ownership checks are enforced directly in repository queries before returning data (NFR-01, NFR-03).
- **Auditability:** `wp_audit_events` stays isolated and append-only.

### Negative / Trade-offs
- Requires writing a small custom migration script and repository layer in Day 04 (instead of relying on WP UI builders).
- Slightly more initial SQL planning up front.

## 4. Alternatives Rejected
- **Paid B2B WooCommerce Plugins:** Rejected due to zero-cost internship policy (Section 3.2).
- **WordPress `wp_usermeta` / `wp_postmeta` only:** Rejected because complex tier pricing queries and audit trails become slow and fragile in key-value meta tables.
- **n8n External Workflows:** Explicitly prohibited by engineering policy (Section 3.2).
