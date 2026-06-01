---
adr_id: ADR-0005
status: accepted
date: 2026-06-01
tags: [build-approach, maintainability]
supersedes: []
superseded_by: ""
related_artifacts: [specs/prd.md, specs/sad.md]
---

# ADR-0005: Configuration-first, off-the-shelf build approach with minimal custom code

## Status

Accepted.

## Context

The operator is a solo non-expert; the priority is cheapest-capable with low maintenance, and the store must launch before the IONOS plan lapses (~2026-07-01). The user's directive: use off-the-shelf whenever possible, and remain open to custom work only when required. A decision is needed now on how much of the store is assembled from off-the-shelf components versus custom-developed, because it sets the maintenance, update-breakage, and QC/testing burden the solo operator will carry going forward.

## Decision Drivers

- Minimize build and maintenance cost.
- Reduce update-breakage surface.
- Reduce QC/testing burden.
- Speed to launch.

## Considered Options

### Option A: Configuration-first — off-the-shelf plugins plus a light child theme for branding, custom code snippets only when a requirement cannot be met off-the-shelf

- **Pros**: cheapest, fastest, lowest maintenance, smallest custom surface.
- **Cons**: capability is bounded by chosen plugins; differentiation comes mainly from design/branding and configuration.

### Option B: Off-the-shelf plus moderate custom features

- **Pros**: more differentiation.
- **Cons**: more code to maintain and test on every update.

### Option C: Custom-developed theme and features

- **Pros**: maximum uniqueness and control.
- **Cons**: far more effort, cost, and maintenance; not advisable for a solo non-expert.

## Decision Outcome

Chosen option: **Configuration-first, off-the-shelf approach** — standard plugins/theme (e.g., an Astra child theme, Rank Math SEO, Wordfence security, a caching plugin + Cloudflare, native WooCommerce Tax) deliver the cheapest, fastest, lowest-maintenance path with the smallest custom surface. All custom code — child-theme template overrides, snippets, and configuration-as-code — resides under the `/src` directory. Custom code is added only when a concrete requirement cannot be satisfied off-the-shelf, and stays isolated in the child theme/snippets so core and theme updates remain safe.

## Consequences

### Positive

- Minimal maintenance and attack/test surface.
- Fast, cheap launch.
- Safe updates because customization is isolated.

### Negative

- Capability ceiling is set by the chosen plugins.
- Some niche needs may later require custom snippets.

### Neutral

- The approach scales by adding plugins or isolated snippets rather than re-architecting.

## Links

- Related ADR-0001 (architecture style).
- project-instructions `/src` source-layout policy.
- PRD product principles (cheapest-capable, low maintenance) (specs/prd.md, specs/sad.md).
