# Implementation Plan: Store Platform Foundation

**Branch**: `00001-store-platform-foundation` | **Date**: 2026-06-01 | **Spec**: [spec.md](spec.md)

## Summary

**Goal**: Provision the IONOS Managed WordPress + WooCommerce platform (production + staging) on the new domain luburta.org, ready for catalog and checkout work.  
**Approach**: Configuration-first IONOS Managed WordPress + Astra child theme; IONOS-managed SSL/CDN; all custom code in `/src` via file-based snippets. See ADR-0001, ADR-0005, ADR-0006.  
**Key Constraint**: luburta.org live on the new IONOS plan before the prior IONOS plan lapses (~2026-07-01); non-expert operator, cheapest-capable, no self-managed VPS.

## Technical Context

**Language/Version**: PHP 8.2+ (WordPress current supported release, 6.x or later)  
**Primary Dependencies**: WordPress, WooCommerce, Astra child theme, Code Snippets (file-based); IONOS SSL/CDN — baseline from `specs/sad.md`  
**Storage**: MySQL/MariaDB (host-managed; schema not designed here)  
**Testing**: Staging smoke tests + WP-CLI checks; PHPCS + WordPress Coding Standards  
**Target Platform**: IONOS Managed WordPress (WooCommerce-capable tier; Hostinger/Cloudways fallback)  
**Project Type**: web  
**Project Mode**: greenfield  
**Performance Goals**: Core Web Vitals "good" at mobile p75 (LCP < 2.5s, INP < 200ms, CLS < 0.1)  
**Constraints**: cheapest-capable (~≤$15/mo), non-expert, PCI SAQ-A preserved, luburta.org on IONOS live before prior-IONOS lapse 2026-07-01  
**Scale/Scope**: small catalog, low launch volume, single store

## Instructions Check

*GATE: Must pass before Phase 0 research. Re-check after Phase 1 design.*

| Gate (project-instructions) | Status | Evidence |
|---|---|---|
| I. Own the Channel | PASS | Brand-owned WooCommerce store (TR-005) |
| II. Compliance by Design | PASS (deferred) | PCI/content-IP owned by E004/E006; no payment/publish here |
| III. Cheapest-Capable & Low-Maintenance | PASS | Managed host, config-first, no VPS (Constraints, AD-001) |
| IV. Agent Output Style | PASS | Plan emits required sections only |
| V. Resilience | PASS | Cloudways fallback (AD-003, Risk); backups/monitoring → E013/E014 |
| VI. Honest Customer Expectations | N/A | Customer-facing copy is E006 scope |
| Source Layout — ENFORCE_SRC_ROOT | PASS | All custom code under `/src` (TR-008/009) |
| Security & Compliance (PCI/secrets) | PASS (scoped) | HTTPS (TR-002), secrets gitignored (HINT-003); full hardening in E006 |
| Technology Stack | PASS | PHP 8.2+, WP/WooCommerce, IONOS Managed WordPress |

**Gate result**: PASS — no violations; Complexity Tracking not required.

## Architecture

```mermaid
C4Container
  title Container View — Store Platform Foundation
  Person(owner, "Owner", "Admin")
  System_Boundary(store, "Luburta Store") {
    Container(web, "Storefront", "WordPress + Astra child", "Pages, theme")
    Container(woo, "WooCommerce", "WP plugin", "Store engine")
    ContainerDb(db, "Store DB", "MySQL", "Settings, content")
    Container(stg, "Staging", "WP clone", "Pre-prod")
  }
  System_Ext(ionos, "IONOS", "Managed WP, SSL/CDN, domain")
  Rel(owner, web, "Manages")
  Rel(ionos, web, "Hosts + fronts")
  Rel(ionos, stg, "Hosts")
  Rel(web, woo, "Runs")
  Rel(woo, db, "Reads/writes")
```

## Architecture Decisions

Feature-local tradeoffs only. Project-wide decisions live in standalone ADRs — referenced by ID.

| ID | Decision | Options Considered | Chosen | Rationale |
|----|----------|--------------------|--------|-----------|
| AD-001 | Custom-code management | functions.php only / must-use plugin / Code Snippets (file-based) | Code Snippets, file-based under `/src` | Version-controlled, update-safe, non-expert-friendly; realizes ADR-0005 |
| AD-002 | Staging exposure protection | noindex only / HTTP auth only / both | Both (robots noindex + basic auth or IP allowlist) | Satisfies TR-012; blocks indexing and real orders on staging |
| AD-003 | DNS/TLS/CDN provider | Cloudflare / third-party / IONOS-native | IONOS-managed SSL+CDN | Stays within IONOS (one dashboard); aligns with ADR-0006 |

## Data Model Summary

N/A — no persistent data. This epic configures WooCommerce's own schema; no new entities are designed.

## API Surface Summary

N/A — no API surface. Infrastructure provisioning only; IONOS host/domain/SSL APIs are vendor-managed, not designed here.

## Testing Strategy

| Tier | Tool | Scope | Mock Boundary | Install |
|------|------|-------|---------------|---------|
| Static Analysis | PHPCS + WordPress Coding Standards | `/src` child theme + snippets | — | `composer require --dev wp-coding-standards/wpcs phpcsstandards/phpcsutils` |
| Unit | N/A — config-first, negligible custom logic | — | — | — |
| Integration | Staging smoke tests + WP-CLI | Env reachability, WooCommerce admin, theme active, snippet load | External IONOS host | Manual checklist; `wp` CLI (host-provided) |
| Security | PHPCS WP-Security ruleset + manual TLS/secrets/staging review; Wordfence scan | HTTPS, secrets gitignored, staging noindex/auth | — | Wordfence (WP plugin); PHPCS configured above |
| Coverage | N/A — no coverage target (config-first) | — | — | — |

## Error Handling Strategy

N/A — infrastructure provisioning epic with no application error surface. IONOS host/domain/SSL failures are handled operationally (see Risk Mitigation); checkout/error UX is delivered in E004.

## Integration Points

| Spec Reference | System/Service | Technical Approach | Contract |
|----------------|----------------|--------------------|----------|
| IP-001 | E002 Printify catalog | Running WooCommerce ready for the connector | WP plugin layer |
| IP-002 | E004 Checkout | WooCommerce + US base settings available | WooCommerce settings |
| IP-003 | E012 Deploy workflow | `/src` + staging environment produced | Git + SFTP |
| IP-004 | E013/E014 Backups/Monitoring | Running host and site | Host + plugins |
| IP-005 | IONOS | DNS/TLS/CDN + domain (luburta.org) | IONOS dashboard |
| IP-006 | IONOS Managed WordPress | Provision plan + staging | IONOS dashboard |

## Risk Mitigation

| Risk (from spec) | Likelihood | Impact | Mitigation | Owner |
|-------------------|------------|--------|------------|-------|
| Hosting renewal price escalation | H | M | Model IONOS TCO on renewal; Hostinger/Cloudways fallback; calendar reminder 30d pre-renewal | Owner/Infra |
| Domain/DNS setup timing | M | H | Register luburta.org + set IONOS DNS/SSL early; verify resolution well before 2026-07-01 | Owner/Infra |
| Staging overwrite discipline | M | H | Code/config-only promotion; never push DB/order tables; staging behind auth + noindex (AD-002); full process in E012 | Owner/Infra |

## Requirement Coverage Map

| Req ID | Component(s) | File Path(s) | Notes |
|--------|--------------|--------------|-------|
| TR-001 | IONOS Managed WordPress (prod+staging) | IONOS dashboard (config) | Order plan; enable staging |
| TR-002 | IONOS-managed SSL | IONOS config | HTTPS on both environments |
| TR-003 | IONOS edge (DNS/TLS/CDN) | IONOS config | IONOS SSL + CDN enabled |
| TR-004 | IONOS domain + DNS | IONOS config | Register luburta.org + resolve before 2026-07-01 |
| TR-005 | WordPress + WooCommerce | host/WordPress install | Install core + WooCommerce both envs |
| TR-006 | WooCommerce settings | WooCommerce config | USD currency, US base location |
| TR-007 | Astra child theme | `/src/themes/luburta-child/` | Install + activate child theme |
| TR-008 | `/src` source root | `/src/` (repo) | Child theme + snippets versioned |
| TR-009 | Code Snippets (file-based) | `/src/snippets/` + plugin | Enable file-based mode (AD-001) |
| TR-010 | Host staging | host staging (config) | One-click staging clone |
| TR-011 | PHP runtime | host PHP setting (config) | Set PHP 8.2+ both envs |
| TR-012 | Staging protection | staging config + AD-002 | noindex + auth/IP allowlist |

## Project Structure

### Source Code

```text
/src
  themes/
    luburta-child/          # Astra child theme (TR-007)
      style.css
      functions.php
      screenshot.png
  snippets/                 # file-based code snippets (TR-009)
    .gitkeep
  config/                   # documented WP/WooCommerce settings, wp-cli notes
    settings.md
composer.json               # PHPCS/WPCS dev tooling
phpcs.xml                   # WordPress Coding Standards ruleset
.gitignore                  # excludes wp-config.php, secrets, WP core, uploads
README.md                   # provisioning + staging→prod notes
```

WordPress core, plugins, and uploads are host-managed and NOT version-controlled; only `/src` custom code lives in the repo.

## Implementation Hints

- **[HINT-001]** Order: Register luburta.org and set IONOS DNS/SSL first — must resolve before the prior IONOS plan lapses (~2026-07-01).
- **[HINT-002]** Order: Provision the host and set PHP 8.2+ before installing WooCommerce to avoid version-mismatch breakage.
- **[HINT-003]** Constraint: Add `wp-config.php`, secrets, WP core, and uploads to `.gitignore` — only `/src` is versioned; no secrets in Git.
- **[HINT-004]** Gotcha: Enable Code Snippets "file-based" mode so snippets live in `/src`; DB-only snippets are not version-controlled (AD-001).
- **[HINT-005]** Gotcha: Protect staging with noindex + auth/IP allowlist before content goes live so it isn't indexed or used for real orders (TR-012, AD-002).
