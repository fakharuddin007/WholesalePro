# WholesalePro — Data Model and ERD (Day 3)

SRS Day 03: define the data model for wholesale profile, approval,
groups, pricing and quotes. Design only — no tables are created today.
Implementation starts from Day 4 onwards in the `wholesalepro-core`
plugin.

## Design principles

1. **WooCommerce owns products and orders.** Products, prices, stock,
   carts and orders stay in WooCommerce tables. We never copy them into
   our own tables, so there is one source of truth.
2. **Our plugin owns only wholesale-specific data**: who applied, who
   approved them, which group they belong to, tier pricing rules,
   quotes, and the audit trail.
3. **Prices never leak.** Wholesale prices are resolved server-side for
   an approved buyer only (SRS FR-05, FR-18). Nothing in this model
   stores a wholesale price where a guest, retail customer or pending
   applicant could read it.
4. **Every important change is auditable.** Approvals, rejections,
   group changes and quote decisions write an `audit_events` row.

## Entities

### wholesale_profiles
One row per user who applied for wholesale access.
`id`, `user_id` (FK to WordPress user), `business_name`,
`business_type`, `tax_id` (optional), `phone`, `city`,
`status` (`pending` / `approved` / `rejected` / `suspended`),
`group_id` (FK, set on approval), `created_at`, `updated_at`.

### approval_requests
One row per application review, so re-applications keep their history.
`id`, `profile_id` (FK), `reviewed_by` (admin user id, null while
pending), `decision` (`pending` / `approved` / `rejected`),
`reason` (required on rejection), `created_at`, `decided_at`.

### customer_groups
Pricing/catalogue groups an approved buyer can belong to
(e.g. Standard Wholesale, Premium Wholesale).
`id`, `name`, `description`, `min_order_qty`, `min_order_amount`,
`created_at`.

### price_tiers
Quantity-based price rules. A rule applies to a product (optionally a
whole category) for one group.
`id`, `group_id` (FK), `product_id` (WooCommerce product, nullable),
`category_id` (nullable), `min_qty`, `unit_price`, `created_at`.
Price resolution order: product tier → category tier → regular price,
always checked server-side for the logged-in approved buyer.

### quotes
A buyer's request for a negotiated price on a set of items.
`id`, `profile_id` (FK), `status` (`requested` / `quoted` /
`accepted` / `declined` / `expired`), `buyer_note`, `admin_note`,
`valid_until`, `created_at`, `updated_at`.

### quote_items
Lines inside a quote.
`id`, `quote_id` (FK), `product_id`, `qty`, `requested_price`
(nullable), `offered_price` (set by admin).

### audit_events
Append-only history of sensitive actions.
`id`, `actor_user_id`, `event_type` (e.g. `application_approved`,
`application_rejected`, `group_changed`, `quote_quoted`),
`entity_type`, `entity_id`, `details` (JSON), `created_at`.
Rows are never edited or deleted from the UI.

### stock_alerts
Back-in-stock requests from approved buyers.
`id`, `profile_id` (FK), `product_id`, `notified_at` (null until the
alert email is sent), `created_at`.

## ERD

```mermaid
erDiagram
    WP_USER ||--o| WHOLESALE_PROFILE : "applies as"
    WHOLESALE_PROFILE ||--o{ APPROVAL_REQUEST : "reviewed in"
    CUSTOMER_GROUP ||--o{ WHOLESALE_PROFILE : "contains"
    CUSTOMER_GROUP ||--o{ PRICE_TIER : "priced by"
    WHOLESALE_PROFILE ||--o{ QUOTE : "requests"
    QUOTE ||--|{ QUOTE_ITEM : "contains"
    WHOLESALE_PROFILE ||--o{ STOCK_ALERT : "subscribes"
    WP_USER ||--o{ AUDIT_EVENT : "acts in"
```

WooCommerce product and order tables are referenced by id
(`product_id`) but not duplicated in this model.

## Status flow (application)

`pending` → admin approves → `approved` (+ group assigned) or
admin rejects with a reason → `rejected` (buyer may re-apply, which
creates a new `approval_requests` row). An approved buyer can later be
`suspended` by admin; suspension immediately hides wholesale prices
and catalogue, enforced server-side.
