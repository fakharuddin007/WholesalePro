# WholesalePro — Wireframes & User Flows (Day 2 evidence)

## Pages (wireframe layout)
1. Home: header (logo, Shop, Cart, Checkout, My account) -> hero
   "WholesalePro — B2B wholesale for approved buyers" -> category cards
   (Beverages, Snacks, Personal Care, Household) -> featured products
   -> footer.
2. Shop / Catalogue: left filters (category, search), product grid.
   Each card: image, name, pack size, price (approved buyers only),
   stock status, Add to cart / Request quote.
3. Product detail: image, name, SKU, pack/MOQ, tier price table,
   quantity box, Add to cart, Request quote, description.
4. Wholesale application: business name, contact person, email, phone,
   city, business type, expected monthly volume, notes -> Submit.
   Success message: "Application received. Status: Pending approval."
5. Cart / Bulk order: line items with quantity editing, MOQ warnings,
   order minimum progress, subtotal, shipping estimate, checkout.
6. Quote request: selected items + quantities + notes -> submit ->
   status page (New / Reviewed / Quoted / Closed).
7. My account: profile, application status, orders, quotes, reorder.
8. Admin: dashboard (orders, quotes, stock alerts), applications queue
   (approve / reject / request info), products, reports.

## User flows
- Visitor: Home -> Shop (prices hidden) -> Apply for wholesale account
  -> pending state -> admin approves -> buyer sees prices.
- Approved buyer: Login -> Catalogue with tier prices -> bulk add /
  quote -> cart validation (MOQ + order minimum) -> test payment ->
  order created -> reorder later with current price/stock check.
- Admin: Login -> review applications -> approve + assign group ->
  manage products/stock -> review quotes -> update order status ->
  reports.
