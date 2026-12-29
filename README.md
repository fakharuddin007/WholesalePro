# WholesalePro

WooCommerce B2B & Wholesale Commerce Platform — MoinSystems AI internship project (SRS-MSAI-012).

A wholesale store for approved business buyers only: wholesale registration with admin approval, role-based catalogue and pricing, tier pricing, minimum order rules, quote requests, bulk ordering and reorder. Built locally with WordPress + WooCommerce and a custom plugin. No paid extensions.

**Intern:** Hammad Bin Munir
**Duration:** 29 Dec 2026 – 29 Jan 2027 (20 working days)
**Environment:** Local / test only. No live payments, no production data.

## Local setup (Windows, XAMPP)

1. Install XAMPP (Apache + MySQL) — installed on D drive: `D:\xampp`
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Place WordPress in `D:\xampp\htdocs\wholesalepro`
4. Create a MySQL database named `wholesalepro` in `localhost/phpmyadmin`
5. Open `localhost/wholesalepro` and complete the WordPress installation
   (database `wholesalepro`, username `root`, blank password — local only).
6. Install and activate WooCommerce from Plugins → Add New. Skip guided setup extras.
7. Copy the `wholesalepro-core` folder from this repo into
   `wp-content/plugins/` and activate it.

## Repository structure

- `wholesalepro-core/` — custom plugin (all wholesale business rules live here)
- `docs/` — reports, SRS notes, architecture and evidence
- `docs/reports/` — daily progress reports with screenshot evidence

## Daily workflow

Pull → work locally → test on localhost → commit with a clear message → push.
Daily progress is reported with evidence. Secrets, database files and
`wp-config.php` are never committed (see `.gitignore`).

## Status

- Day 1 (29 Dec 2026): SRS studied; local environment running
  (XAMPP + WordPress + WooCommerce). See `docs/reports/`.
