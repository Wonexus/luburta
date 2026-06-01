---
adr_id: ADR-0001
status: accepted
date: 2026-06-01
tags: [architecture-style, platform]
supersedes: []
superseded_by: ""
related_artifacts: [specs/prd.md, specs/sad.md]
---

# ADR-0001: Own a traditional WooCommerce monolith on managed WordPress

## Status

Accepted.

## Context

Luburta is a brand-owned US store selling the founder's own edgy/political-humor print-on-demand (Printify) apparel & accessories. The approved PRD (specs/prd.md) chose an owned WooCommerce-class store from day one because marketplaces (Etsy, Amazon, TikTok Shop, Walmart) frequently restrict political/edgy content and own the customer relationship. The operator is solo and a non-expert in server administration; priority is cheapest-capable with minimal maintenance. A foundational architecture-style decision is needed now (before the IONOS plan lapses ~2026-07-01).

## Decision Drivers

- Content control / deplatforming resilience for a restricted niche.
- Ownership of brand and customer relationship.
- Cheapest-capable total cost.
- Low maintenance burden for a solo non-expert.
- Ability to grow catalog and traffic over time.

## Considered Options

### Option A: Traditional WooCommerce monolith on managed WordPress (theme + plugins, minimal custom code)

- **Pros**: cheapest and simplest; full content/brand/customer ownership; huge plugin ecosystem; single deployable; minimal custom code surface.
- **Cons**: owner is responsible for updates/security/performance and must self-drive organic traffic; WordPress+WooCommerce is a single failure domain.

### Option B: Headless WooCommerce (decoupled JS frontend + WP/Woo backend)

- **Pros**: front-end performance/UX flexibility.
- **Cons**: ~3x complexity (separate frontend + API + backend), roughly $25k-$75k to build vs $5k-$15k traditional, multiple failure points — untenable for a non-expert solo founder.

### Option C: Hosted SaaS storefront (Shopify)

- **Pros**: fastest, zero server management, strong POD ecosystem.
- **Cons**: ~$39/mo+, weaker content control and ownership; rejected in the PRD for launch.

### Option D: Marketplace-only (Etsy)

- **Pros**: built-in buyer traffic.
- **Cons**: content restrictions on political merch, marketplace owns the customer; rejected in the PRD for launch (recorded there as a deferred discovery option).

## Decision Outcome

Chosen option: **Traditional WooCommerce monolith on managed WordPress** — it is the cheapest-capable, lowest-maintenance path that preserves full content/brand/customer ownership for a restricted niche, and avoids the cost/complexity of headless and the content/ownership limits of SaaS or marketplaces.

## Consequences

### Positive

- Lowest fixed cost.
- Full ownership and content control.
- Vast plugin ecosystem covers most needs off-the-shelf.
- Small custom-code surface.
- Single, well-understood deployment model.

### Negative

- Owner owns updates, security, performance, and must self-generate organic traffic (no built-in marketplace discovery).
- The WP/Woo monolith is a single failure domain.

### Neutral

- Most differentiation comes from design/branding and configuration rather than bespoke engineering.

## Links

- PRD capabilities CAP-001..CAP-006 (specs/prd.md).
- Related ADR-0002 (hosting model).
- Related ADR-0005 (build approach).
