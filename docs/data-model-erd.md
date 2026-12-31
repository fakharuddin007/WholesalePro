# WholesalePro — Entity Relationship Diagram (ERD) & Data Model

**Document Reference:** SRS-MSAI-012 (Section 8)  
**Milestone:** Day 03 — Data Model Definition  
**Environment:** Local WordPress + WooCommerce (MySQL / MariaDB)

## 1. Conceptual ER Diagram (Mermaid)

```mermaid
erDiagram
    wp_users ||--o| wp_wholesale_profiles : "has"
    wp_customer_groups ||--o{ wp_wholesale_profiles : "classifies"
    wp_wholesale_profiles ||--o{ wp_approval_requests : "submits"
    wp_users ||--o{ wp_approval_requests : "reviews"
    wp_customer_groups ||--o{ wp_price_tiers : "defines"
    wp_price_tiers }o--|| wp_posts : "applies_to_product"
    wp_users ||--o{ wp_customer_prices : "receives"
    wp_quotes ||--|{ wp_quote_items : "contains"
    wp_users ||--o{ wp_quotes : "requests"
    wp_posts ||--o{ wp_stock_alerts : "triggers"
    wp_users ||--o{ wp_audit_events : "performs"

    wp_customer_groups {
        bigint id PK
        varchar name
        varchar slug
        text permissions_scope
        decimal min_order_amount
        datetime created_at
        datetime updated_at
    }

    wp_wholesale_profiles {
        bigint id PK
        bigint user_id FK
        bigint customer_group_id FK
        varchar company_name
        varchar tax_id
        varchar business_phone
        varchar status "pending|approved|rejected|info_requested"
        datetime created_at
        datetime updated_at
    }

    wp_approval_requests {
        bigint id PK
        bigint wholesale_profile_id FK
        bigint reviewer_id FK
        varchar decision "pending|approved|rejected|info_requested"
        text reason
        datetime reviewed_at
        datetime created_at
        datetime updated_at
    }

    wp_price_tiers {
        bigint id PK
        bigint product_id FK
        bigint variant_id FK "nullable"
        bigint customer_group_id FK
        int min_qty
        int max_qty "nullable"
        decimal tier_price
        datetime created_at
        datetime updated_at
    }

    wp_customer_prices {
        bigint id PK
        bigint user_id FK
        bigint product_id FK
        bigint variant_id FK "nullable"
        decimal special_price
        datetime created_at
        datetime updated_at
    }

    wp_quotes {
        bigint id PK
        bigint user_id FK
        varchar status "draft|submitted|reviewed|approved|rejected"
        text buyer_notes
        text admin_response
        decimal total_estimated
        datetime created_at
        datetime updated_at
    }

    wp_quote_items {
        bigint id PK
        bigint quote_id FK
        bigint product_id FK
        bigint variant_id FK "nullable"
        int qty
        decimal unit_price
        datetime created_at
    }

    wp_stock_alerts {
        bigint id PK
        bigint product_id FK
        int threshold_qty
        int current_qty
        varchar status "open|acknowledged|resolved"
        datetime created_at
        datetime updated_at
    }

    wp_audit_events {
        bigint id PK
        bigint actor_id FK
        varchar object_type
        bigint object_id
        varchar action
        json metadata
        varchar correlation_id
        datetime created_at
    }
```

## 2. Entity Summary
- **Customer Groups (`wp_customer_groups`)**: Defines buyer tiers (e.g., Retail, Silver Wholesale, Gold Wholesale) and minimum order rules.
- **Wholesale Profiles (`wp_wholesale_profiles`)**: Stores B2B business details linked 1:1 with `wp_users`.
- **Approval Requests (`wp_approval_requests`)**: Tracks every review, approval, rejection, or info request with actor, reason, and timestamp (FR-04).
- **Price Tiers (`wp_price_tiers`)**: Quantity-breakpoint pricing per product/variant and customer group (FR-06).
- **Customer Prices (`wp_customer_prices`)**: Negotiated overrides for specific approved buyers (FR-06).
- **Quotes & Quote Items (`wp_quotes`, `wp_quote_items`)**: Supports B2B quote requests, line items, and admin responses (FR-09).
- **Stock Alerts (`wp_stock_alerts`)**: Tracks low-stock threshold breaches for dashboard and Mailpit alerts (FR-12).
- **Audit Events (`wp_audit_events`)**: Immutable log of pricing access, role changes, quote updates, and imports (FR-18).

## 3. Design Principles
1. WooCommerce owns products, stock, carts and orders — one source of truth, never copied.
2. The custom plugin owns only wholesale data: profiles, approvals, groups, tier/customer pricing, quotes, stock alerts, audit.
3. Prices never leak: wholesale prices resolve server-side for approved buyers only (FR-05, FR-08, FR-18).
4. Every approval, rejection, group change and quote decision writes an audit event.
5. Day 03 is design only — no tables are created today; implementation starts Day 04 in the wholesalepro-core plugin.

## 4. SRS Traceability
FR-03 registration -> wholesale_profiles; FR-04 approval -> approval_requests; FR-05/FR-08 roles/catalogue -> customer_groups + profiles; FR-06 pricing -> price_tiers + customer_prices; FR-09 quotes -> quotes + quote_items; FR-12 stock alerts -> stock_alerts; FR-18 audit -> audit_events.
