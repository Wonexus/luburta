---
adr_id: ADR-0002
status: superseded
date: 2026-06-01
tags: [hosting, deployment, infrastructure]
supersedes: []
superseded_by: ADR-0006
related_artifacts: [specs/prd.md, specs/sad.md]
---

# ADR-0002: Budget managed WordPress hosting over self-managed VPS or IONOS renewal

## Status

Superseded by [ADR-0006](0006-ionos-managed-wordpress-new-domain.md).

## Context

The founder's IONOS hosted-WordPress plan lapses ~2026-07-01, forcing a hosting decision now. The store must be cheapest-capable and runnable by a solo non-expert who cannot safely operate server infrastructure. The user delegated the specific vendor choice to the architect with a "cheapest-capable" instruction.

## Decision Drivers

- Cheapest total cost including renewal pricing.
- Minimal server-maintenance and security burden for a non-expert.
- Adequate WooCommerce performance (Core Web Vitals).
- Included SSL, automated backups, and a staging environment for safe updates.

## Considered Options

### Option A: Budget managed WordPress host — Hostinger (Cloud Startup tier for WooCommerce), with Cloudways as a predictable-price alternative

- **Pros**: Provider manages OS/security/updates/backups/SSL; beginner-friendly control panel; WooCommerce-optimized; ~$11/mo on renewal; staging for safe updates.
- **Cons**: Intro-to-renewal price gap; slightly slower than premium hosts.

### Option B: Self-managed VPS ($5-12/mo sticker)

- **Pros**: Cheapest sticker price; maximum control.
- **Cons**: Owner owns OS patching, security, backups, caching, uptime, troubleshooting — high time and security risk for a non-expert; cheapest sticker but most expensive in time/risk.

### Option C: Renew IONOS

- **Pros**: Continuity.
- **Cons**: Renewal pricing typically jumps 2-14x after the intro term with no advantage over a fresh managed host.

### Option D: SiteGround (GrowBig)

- **Pros**: Fastest WooCommerce load times; polished support.
- **Cons**: Renewal jumps to ~$30/mo, conflicting with the cheapest-capable priority.

## Decision Outcome

Chosen option: **Option A: Budget managed WordPress host — Hostinger (Cloud Startup tier for WooCommerce), with Cloudways as a predictable-price alternative** — Hostinger budget managed WordPress (Cloud Startup tier for WooCommerce) is selected, with Cloudways documented as the predictable-price fallback if renewal escalation or performance becomes a concern. Model total cost of ownership on renewal pricing, not intro pricing. Let the IONOS plan lapse rather than renew.

## Consequences

### Positive

- Low maintenance; provider-managed security, backups, and SSL.
- Beginner-friendly; predictable-ish low cost.
- Staging enables safe updates (important given fragile Printify plugin).

### Negative

- Price rises after the intro term.
- Performance slightly behind premium hosts.
- Some lock-in to the host control panel.

### Neutral

- WordPress portability and offsite backups keep migration to Cloudways/another host feasible if needed.

## Links

- Related [ADR-0001](0001-architecture-style.md) (architecture style).
- PRD constraints — IONOS lapse ~2026-07-01, cheapest-capable, solo non-expert ([specs/prd.md](../prd.md)).
