# WholesalePro — Architecture Decision Record (Day 3)

## ADR-1: Custom plugin + child theme, no paid extensions
The SRS requires a full free build. All wholesale logic lives in the
`wholesalepro-core` plugin; presentation tweaks live in the
`wholesalepro-child` theme (child of Twenty Twenty-Five). Paid
plugins, paid hosting and real payment processing are out of scope;
payment/shipping are sandbox adapters only.

## ADR-2: WooCommerce stays the source of truth for products/orders
We do not duplicate product, stock or order data into custom tables.
Custom tables hold only wholesale-specific state (profiles, groups,
tiers, quotes, audit). This keeps catalogue, cart and checkout
behaviour standard and avoids price/stock drift between two copies.

## ADR-3: Server-side enforcement of every restriction
Hiding a price in the template is not enough. Role and group checks
run server-side on catalogue, product, cart, quote and API paths, so
direct URLs cannot bypass them (SRS FR-05, FR-18). Guests, retail
customers and pending applicants never receive wholesale prices in
any response.

## ADR-4: Price resolution order
For an approved buyer: product-level tier for their group →
category-level tier for their group → regular price. Minimum order
quantity/amount come from the buyer's group and are validated in the
cart server-side.

## ADR-5: Audit everything sensitive
Approvals, rejections, suspensions, group changes and quote
decisions append an `audit_events` row with actor, entity and
details. The audit log is read-only in the admin UI.

## ADR-6: Local-first, evidence-based delivery
The store runs locally (XAMPP) per the SRS delivery boundary.
Progress is proven with screenshots, daily reports and Git commits
to the company repository — no hosting is required for submission.
