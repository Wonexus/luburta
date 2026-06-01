---
adr_id: ADR-0003
status: accepted
date: 2026-06-01
tags: [integration, fulfillment, printify]
supersedes: []
superseded_by: ""
related_artifacts: [specs/prd.md, specs/sad.md]
---

# ADR-0003: Printify Free with the official Printify-for-WooCommerce integration

## Status

Accepted.

## Context

Luburta's products are produced on demand by Printify. WooCommerce needs product/variant/image and order synchronization with Printify. The store launches at low volume on the cheapest tier; the operator is a solo non-expert. A fulfillment integration decision is needed now to enable catalog publishing and automated order routing at launch.

## Decision Drivers

- $0 fixed fulfillment cost at launch.
- Automated product/variant/image publishing and order routing.
- Printify owns production/shipping/tracking/defect handling.
- Acceptable for low launch volume.

## Considered Options

### Option A: Official "Printify for WooCommerce" plugin + Printify Free tier

- **Pros**: free; official; auto-publishes products/variants/images/descriptions; routes orders to Printify; Printify Free supports up to 5 stores.
- **Cons**: plugin quality is weak (~2.8/5): shipping-rate calculation bugs (tends to pull only a standard rate), jQuery calls can slow cart/checkout by 2-3s, and publish failures have been reported after WordPress/WooCommerce updates.

### Option B: Third-party connector (e.g., Order Desk)

- **Pros**: more robust order routing.
- **Cons**: added monthly cost; more setup complexity.

### Option C: Manual product entry / manual order forwarding

- **Pros**: no plugin dependency.
- **Cons**: not scalable; error-prone.

## Decision Outcome

Chosen option: **Official "Printify for WooCommerce" plugin + Printify Free tier** — it is the only option that delivers $0 fixed fulfillment cost with automated product/variant/image publishing and order routing while letting Printify own production and shipping, accepting the plugin's known limitations with explicit mitigations: gate every WordPress/WooCommerce/plugin update through the staging environment before production; treat the Printify dashboard as the fulfillment source of truth; monitor cart/checkout performance for plugin-induced latency; keep an alternate provider (e.g., Printful) configured as a fallback. Reconsider Printify Premium only after roughly 17+ orders/month clears its break-even.

## Consequences

### Positive

- $0 fulfillment cost.
- Automated catalog sync.
- No inventory risk.
- Printify handles production and shipping.

### Negative

- The plugin is a load-bearing reliability risk — checkout latency can hurt Core Web Vitals and conversion, and updates can break publishing.
- Shipping-rate calculation is limited.

### Neutral

- Printify Premium and alternate providers remain available as the store scales.

## Links

- Related ADR-0001 (architecture style).
- PRD capabilities CAP-002 (Printify catalog) and CAP-004 (fulfillment & order status) (specs/prd.md).
- SAD risk register (specs/sad.md).
