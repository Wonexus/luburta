---
adr_id: ADR-0006
status: accepted
date: 2026-06-01
tags: [hosting, deployment, infrastructure]
supersedes: [ADR-0002]
superseded_by: ""
related_artifacts: [specs/prd.md, specs/sad.md, specs/dod.md]
---

# ADR-0006: IONOS Managed WordPress on a new domain (luburta.org)

## Status

Accepted. Supersedes [ADR-0002](0002-managed-wordpress-hosting.md).

## Context

ADR-0002 chose Hostinger managed WordPress with a Cloudflare edge and planned to let the existing IONOS plan lapse. The solo non-expert operator has since decided to stay within IONOS — ordering a NEW IONOS **Managed WordPress** plan and registering a NEW domain (**luburta.org**) — and to forgo Cloudflare in favor of IONOS-native SSL/CDN, keeping everything in one familiar managed dashboard at low cost. This reverses the host and edge decisions and needs to be recorded before provisioning (epic E001).

## Decision Drivers

- Cheapest-capable managed hosting (no self-managed VPS).
- A single familiar dashboard for a non-expert.
- A fresh IONOS plan at intro pricing sidesteps the prior renewal-jump concern.
- Minimal moving parts (no cross-provider DNS cutover, no migration).

## Considered Options

### Option A: IONOS Managed WordPress (WooCommerce-capable tier) + new domain luburta.org + IONOS-native SSL/CDN

- **Pros**: One managed dashboard, familiar to the operator; cheap intro pricing; no cross-provider cutover; no migration.
- **Cons**: Edge/CDN/DDoS and WAF depend entirely on IONOS (no Cloudflare layer); IONOS renewal pricing must be watched; Managed WordPress plans can be more locked-down (must confirm WooCommerce, plugin/theme install, SFTP/file access, PHP 8.2+, staging).

### Option B: Hostinger managed WordPress + Cloudflare free edge (the superseded ADR-0002)

- **Pros**: Predictable budget host; free Cloudflare TLS/CDN/WAF.
- **Cons**: A new provider to learn; cross-provider DNS cutover; leaving IONOS.

### Option C: Self-managed VPS

- **Pros**: Cheapest sticker.
- **Cons**: Server admin/security burden — unsuitable for a non-expert (already rejected in ADR-0002).

### Option D: Cloudways

- **Pros**: Predictable price.
- **Cons**: Another new provider; not needed given the IONOS decision (retained as a documented fallback).

## Decision Outcome

Chosen option: **IONOS Managed WordPress on a new domain (luburta.org) with IONOS-native SSL/CDN, no Cloudflare** — order a WooCommerce-capable Managed WordPress tier (verify it permits WooCommerce, plugin/theme installs, SFTP/file access, PHP 8.2+, and ideally staging + daily backups). Model the new plan's intro AND renewal price and set a renewal reminder. Hostinger/Cloudways remain documented fallbacks if IONOS Managed WordPress proves too constrained for WooCommerce.

## Consequences

### Positive

- Single familiar managed dashboard.
- Low intro cost.
- No cross-provider cutover or content migration.
- Fewer moving parts for a solo operator.

### Negative

- No Cloudflare WAF/CDN/DDoS layer — edge protection and caching rely on IONOS.
- IONOS renewal price must be monitored.
- Locked-down Managed WordPress tiers may restrict plugins/file access (must verify before committing).

### Neutral

- The `/src` child theme, file-based snippets, WooCommerce, Stripe, and Printify layers are host-agnostic and unchanged.

## Links

- Supersedes [ADR-0002](0002-managed-wordpress-hosting.md).
- Related [ADR-0001](0001-owned-woocommerce-monolith.md) (architecture style), [ADR-0005](0005-configuration-first-build-approach.md) (build approach).
- PRD constraints — cheapest-capable, non-expert ([specs/prd.md](../prd.md)).
- DOD DDR-001 (environments) ([specs/dod.md](../dod.md)).
