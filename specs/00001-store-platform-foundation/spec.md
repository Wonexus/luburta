---
feature_branch: "00001-store-platform-foundation"
created: "2026-06-01"
input: "E001 Stand up the IONOS Managed WordPress + WooCommerce platform with prod/staging, IONOS SSL/CDN, and the new domain luburta.org, ready for catalog and checkout work"
spec_type: "technical"
spec_maturity: "draft"
epic_id: "E001"
epic_sources: "{SAD:ADR-0001,ADR-0002,ADR-0005}{DOD:DDR-001}"
---

# Feature Specification: Store Platform Foundation

**Feature Branch**: `00001-store-platform-foundation`  
**Created**: 2026-06-01  
**Status**: Draft  
**Spec Type**: technical  
**Spec Maturity**: draft  
**Epic ID**: E001  
**Epic Sources**: {SAD:ADR-0001,ADR-0002,ADR-0005}{DOD:DDR-001}  
**Product Document**: specs/prd.md

## Problem Statement *(mandatory)*

The founder's current IONOS-hosted WordPress plan lapses around 2026-07-01, and there is no owned storefront yet to sell Luburta's Printify designs. Until a low-maintenance, cheapest-capable platform is provisioned, no catalog, checkout, or fulfillment work can begin and the lapsing plan becomes wasted spend. This foundation stands up the managed WordPress + WooCommerce platform — production and staging — on a new domain so every later capability has a place to live, and so the brand-owned store exists before the old plan expires.

## Scope *(mandatory)*

### Included

- Provision an IONOS Managed WordPress plan with separate production and staging environments.
- Register the domain luburta.org with IONOS-managed DNS, TLS, and CDN.
- Install WordPress and WooCommerce with US-oriented base store settings and an Astra child theme.
- Establish the `/src` source structure (child theme + file-based snippets) under version control as the home for all custom code.

### Excluded

- Product catalog and Printify integration — delivered in E002.
- Checkout and payment processing — delivered in E004.
- Backups, monitoring, and deployment automation — delivered in E012/E013/E014; only the staging clone and `/src` scaffold are established here.
- Security hardening (admin 2FA, WAF tuning) and compliance/policy pages — delivered in E006; only strong admin credentials are set here.
- Migrating content from the existing IONOS site — this is a fresh start, no migration.

### Edge Cases & Boundaries

- Domain DNS propagation lag colliding with the IONOS lapse date — register and propagate DNS early with margin.
- Managed-host "push to live" overwriting production data — establish code/config-only promotion discipline (full process formalized in E012).
- PHP or WordPress version mismatch breaking WooCommerce — pin PHP 8.2+ and current supported WordPress/WooCommerce releases.
- Staging environment being indexed by search engines or publicly purchasable — block staging from indexing and/or require authentication.

## Technical Objectives *(mandatory for technical specs only)*

### Objective 1 - Managed hosting, environments, and edge (Priority: P1)

Provision an IONOS Managed WordPress plan with distinct production and staging environments, register the new domain (luburta.org), and serve it over IONOS-managed SSL/CDN so both environments are reachable over valid HTTPS before the prior IONOS plan lapses.

**Why this priority**: Foundation that blocks everything — no store, catalog, or checkout can exist without a reachable, low-maintenance host and domain.

**Rationale**: The architecture baseline mandates managed hosting (not a self-managed VPS) with staging for safe updates, on a new IONOS Managed WordPress plan and a new domain (luburta.org) — the prior IONOS plan is allowed to lapse.

**Deliverables**:
- IONOS Managed WordPress plan with production and staging environments
- Registered domain luburta.org with IONOS-managed DNS/TLS/CDN
- Valid TLS certificates serving both environments over HTTPS

**Validation Criteria**:
1. **Given** the provisioned host, **When** the production and staging URLs are requested, **Then** both return a successful response over valid HTTPS.
2. **Given** IONOS SSL/CDN in front of the site, **When** response headers are inspected, **Then** traffic is served over HTTPS with TLS terminated and the IONOS CDN active.
3. **Given** the prior IONOS plan lapse date, **When** DNS is checked before that date, **Then** luburta.org resolves to the new IONOS site.

### Objective 2 - WordPress and WooCommerce platform (Priority: P1)

Install and configure WordPress and WooCommerce with US-oriented base store settings and an Astra child theme, producing an empty but operational store ready for catalog and checkout work.

**Why this priority**: The commerce platform itself is the core capability every product epic builds on.

**Rationale**: WooCommerce on WordPress is the chosen owned-store engine; the Astra child theme is the low-maintenance branding surface.

**Deliverables**:
- WordPress (current supported release, 6.x or later) + WooCommerce installed and operational on production and staging
- WooCommerce base configuration (USD currency, US base/selling location)
- Active Astra child theme rendering the storefront shell

**Validation Criteria**:
1. **Given** the installed platform, **When** an administrator opens the WooCommerce admin, **Then** a sample product can be created and saved with USD pricing.
2. **Given** the store base settings, **When** the store address/location is reviewed, **Then** the base country is the United States with USD currency.
3. **Given** the Astra child theme is active, **When** the storefront is loaded, **Then** the child theme renders (not the default parent theme).

### Objective 3 - Source structure and custom-code layout (Priority: P1)

Establish the `/src` structure (child theme + file-based code snippets) under version control as the single, update-safe home for all custom code.

**Why this priority**: A version-controlled `/src` is the prerequisite for safe, staging-gated change delivery in later epics and enforces the project's source-layout policy.

**Rationale**: Custom code must be isolated from core/plugin updates and reproducible; file-based snippets (not database-only) keep customization in version control.

**Deliverables**:
- `/src` child theme directory under version control
- File-based code-snippet location under `/src`, version-controlled
- The child theme and at least one file-based snippet loading on the running site

**Validation Criteria**:
1. **Given** the `/src` child theme in version control, **When** the site loads, **Then** the child theme is the active theme.
2. **Given** a file-based snippet committed under `/src`, **When** the site loads, **Then** the snippet executes (verifiable by a benign, observable effect).
3. **Given** the repository, **When** a check is run for custom PHP outside `/src`, **Then** none exists — all custom code resides under the `/src` child theme and snippet directories.

### Technical Constraints

- IONOS Managed WordPress (WooCommerce-capable tier; Hostinger/Cloudways as documented fallback); model cost on renewal pricing, not intro pricing.
- Configuration-first: no bespoke application code beyond the child theme and snippets.
- PHP 8.2+ on the WordPress (6.x or later) runtime on both environments.
- luburta.org must be live and resolving on the new IONOS plan before the prior IONOS plan lapses (~2026-07-01).
- No self-managed VPS; the host owns server security, patching, and backups.

## Integration Points *(mandatory for technical and operational specs)*

- **IP-001**: E002 (Printify catalog integration) depends on the running WooCommerce installation produced here, via the WordPress plugin layer.
- **IP-002**: E004 (Checkout and payments) depends on WooCommerce and its US base settings from this epic.
- **IP-003**: E012 (Deployment and update workflow) depends on the `/src` structure and the staging environment established here.
- **IP-004**: E013/E014 (Backups, Monitoring) depend on the running host and site established here.
- **IP-005**: This epic depends on IONOS for DNS/TLS/CDN and domain registration (luburta.org).
- **IP-006**: This epic depends on IONOS Managed WordPress (Hostinger/Cloudways fallback) for compute, storage, and the staging environment.

## Requirements *(mandatory)*

### Technical Requirements *(technical specs only)*

- **TR-001**: System MUST provide a managed WordPress host with separate production and staging environments.
- **TR-002**: System MUST serve both production and staging over HTTPS using a publicly-trusted, unexpired TLS 1.2+ certificate on the project's domain or subdomain.
- **TR-003**: System MUST provide DNS, TLS, and CDN via IONOS for luburta.org.
- **TR-004**: System MUST register luburta.org and resolve it to the new IONOS site before the prior IONOS plan lapses (~2026-07-01).
- **TR-005**: System MUST run WordPress (current supported release, 6.x or later) with WooCommerce installed and operational on both environments.
- **TR-006**: System MUST configure WooCommerce base settings with USD currency and a US base/selling location.
- **TR-007**: System MUST install and activate an Astra child theme for all branding and customization.
- **TR-008**: System MUST keep all custom code (child theme, snippets, configuration) under `/src` in version control.
- **TR-009**: System MUST use file-based execution for code snippets so they are version-controlled, not stored only in the database.
- **TR-010**: System MUST provide a staging environment that is a clone of production content and configuration at provisioning time, for previewing changes before promotion.
- **TR-011**: System MUST run PHP 8.2 or later on both environments.
- **TR-012**: System MUST keep the staging environment out of public search indexing (a noindex signal and/or an authentication wall) and MUST prevent it from completing a real (charged) order.

### Key Entities *(include for product or technical specs if feature involves data)*

- **Site Configuration**: WordPress/WooCommerce settings (currency, base location, theme, environment URLs) defining store behavior.
- **Child Theme**: The Astra-based theme under `/src` holding all presentation customization.
- **Staging Environment**: A non-production clone of the site used to validate changes before promotion.
- **Domain / DNS Zone**: luburta.org and its IONOS-managed records (DNS, TLS, CDN).

## Assumptions & Risks *(mandatory)*

### Assumptions

- The new domain is luburta.org, registered at IONOS.
- IONOS Managed WordPress is the chosen host (Hostinger/Cloudways fallback) per the architecture baseline.
- The IONOS Managed WordPress tier provides one-click staging, SSL, and daily backups (verify before ordering).
- No content or data migration from the prior IONOS site is required.
- Provisioning can be completed before the prior IONOS plan lapses (~2026-07-01).

### Risks

- **Hosting renewal price escalation** *(likelihood: high, impact: medium)*: IONOS intro pricing rises on renewal — model TCO on renewal; keep Hostinger/Cloudways as a fallback.
- **Domain/DNS setup timing** *(likelihood: medium, impact: high)*: luburta.org DNS/SSL must be live before the prior IONOS plan lapses — set up early with margin.
- **Staging overwrite discipline** *(likelihood: medium, impact: high)*: misusing the host "push to live" overwrite could destroy production data — restrict promotion to code/config (process formalized in E012).

## Implementation Signals *(mandatory)*

- `EXTERNAL-SERVICE` — IONOS Managed WordPress (plan, domain luburta.org, SSL/CDN) must be ordered and configured.
- `NEW-CONFIG` — Host environments (production + staging), WordPress/WooCommerce base settings (USD, US location), and IONOS DNS/TLS/CDN configuration.
- `NEW-CONFIG` — `/src` child theme and file-based snippet scaffold placed under version control.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001** [OBJ1]: Both the production and staging URLs return a successful response over valid HTTPS on the project domain.
- **SC-002** [OBJ1]: DNS, TLS, and CDN are served by IONOS for luburta.org, confirmed via HTTPS and response headers.
- **SC-003** [OBJ1]: luburta.org resolves to the new IONOS site before the prior IONOS plan lapse date (~2026-07-01).
- **SC-004** [OBJ2]: An administrator can create and save a sample WooCommerce product with USD pricing and a US base location.
- **SC-005** [OBJ2]: The Astra child theme is active and renders the storefront shell (not the parent/default theme).
- **SC-006** [OBJ3]: The `/src` child theme and at least one file-based snippet are committed to version control and load on the running site.
- **SC-007** [OBJ1]: Staging mirrors production such that a preview change is visible on staging without affecting production.
- **SC-008** [OBJ1]: The staging environment returns a noindex signal (or sits behind authentication) and cannot complete a real charged order.

## Glossary *(include when spec introduces 2+ domain-specific terms)*

| Term | Definition |
|------|------------|
| Managed WordPress hosting | Hosting where the provider handles server OS, security patching, SSL, and backups, so the owner manages only the site. |
| WooCommerce | The WordPress e-commerce plugin that turns the site into an online store (catalog, cart, checkout, orders). |
| Child theme | A theme that inherits from a parent theme (Astra) and holds all customization so parent/core updates stay safe. |
| Staging environment | A non-production clone of the site used to test changes before promoting them to the live store. |
| `/src` | The repository directory that holds all project custom code (child theme, snippets, configuration). |
| IONOS edge | IONOS-provided DNS, TLS, and CDN in front of the WordPress site (no Cloudflare); Wordfence handles the app-layer WAF. |

## Compliance Check

**Verdict**: PASS — no project-instructions violations (CRITICAL gate clear).
**Audited against**: project-instructions.md v1.0.0 (2026-06-01); AGENTS.md lifecycle/phase gates.
**Lifecycle state**: Specify phase; only spec.md present — correct gate state.

| Governance Item | Verdict | Evidence |
|-----------------|---------|----------|
| I. Own the Channel | PASS | Brand-owned WooCommerce storefront; no marketplace (Scope, Obj 2, TR-005). |
| II. Compliance by Design | PASS (deferred) | Content/IP + PCI owned by E004/E006; no payment config or design publish here. |
| III. Cheapest-Capable & Low-Maintenance | PASS | Managed host, no VPS; config-first, no bespoke app code (TR-001/008/009; Constraints). |
| IV. Agent Output Style | PASS | Required sections only; within size limits. |
| V. Resilience | PASS | Cloudways fallback documented; backups/monitoring deferred to E013/E014. |
| VI. Honest Customer Expectations | N/A | Customer-facing copy is E006 scope; no conflict. |
| Technology Stack | PASS | PHP 8.2+, WP 6.x+ + WooCommerce, Astra child theme, IONOS Managed WordPress (TR-005/007/011; Constraints). |
| Source Layout (ENFORCE_SRC_ROOT) | PASS | All custom code under /src; file-based snippets (TR-008/009; Obj 3 VC#3). |
| Security & Compliance | PASS (scoped) | Hardening/2FA/WAF tuning + content/IP deferred to E006; no secrets in /src; no card-data handling in scope. |
| Governance / Lifecycle | PASS | Correct phase gate; P1 objectives independently testable. |

**Violations**: None.

**Advisory (non-blocking)**:
- A1: WAF tuning deferred to E006 — consistent; Glossary "basic WAF/DDoS" wording is accurate.
- A2: Code/config-only promotion discipline noted (Edge Cases / Risks); full process formalized in E012.
