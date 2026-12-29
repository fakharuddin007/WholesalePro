# WholesalePro — Permission Matrix (Day 2 evidence)

| Capability | Guest | Retail customer | Applicant (pending) | Wholesale buyer | Admin |
|---|---|---|---|---|---|
| View home / categories | Yes | Yes | Yes | Yes | Yes |
| View protected products | No | No | No | Yes (own group) | Yes |
| View wholesale prices | No | No | No | Yes | Yes |
| Submit wholesale application | Yes | Yes | — | — | — |
| Add to cart / bulk order | No | Retail only | No | Yes | Yes |
| Request quote | No | No | No | Yes | Yes |
| Reorder previous order | No | No | No | Yes | Yes |
| Approve / reject applications | No | No | No | No | Yes |
| Manage products / stock | No | No | No | No | Yes |
| View reports / audit log | No | No | No | No | Yes |

Rules: every restriction is enforced server-side (SRS FR-05, FR-18).
Direct URL or API access must not bypass role checks. Prices must
never leak to guests, retail customers, or pending applicants.
