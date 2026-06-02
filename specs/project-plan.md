---
created: 2026-06-01
prd_source: specs/prd.md
sad_source: specs/sad.md
dod_source: specs/dod.md
---

# Project Implementation Plan

**Product**: Luburta | **Created**: 2026-06-01 | **Status**: Draft | **Total Epics**: 14 (P1: 7, P2: 6, P3: 1) | **Waves**: 5

A prioritized, dependency-ordered decomposition of the Luburta print-on-demand store into epics. Each epic is an independently deliverable increment intended to run as one feature-delivery pass. P1 epics (E001–E007) together yield a working, demonstrable MVP: a buyable, launchable, discoverable store.

## Epic Checklist

### Wave 1 — Platform Foundation

> No dependencies. Blocks every later epic. Must be live before the current hosting plan lapses (~2026-07-01).

- [ ] E001 [P1] [TECHNICAL] {SAD:ADR-0001,ADR-0005,ADR-0006}{DOD:DDR-001} Store platform foundation — IONOS Managed WordPress prod+staging, IONOS SSL/CDN + luburta.org, WP/WooCommerce/Astra child theme, /src scaffold

### Wave 2 — Catalog, Trust & Operational Setup

> Depend only on E001. Operational epics (E012–E014) are parallel-safe; E002 and E006 both modify the live site and should be sequenced. The E006 review gate must be in place before E002 publishes live products.

- [ ] E002 [P1] [TECHNICAL] {SAD:ADR-0003}{PRD:CAP-002} Printify catalog integration — connector sync of products, variants, images, pricing
- [ ] E006 [P1] [PRODUCT] {PRD:CAP-005}{DOD:DDR-006} Compliance, IP and policies — pre-publish review gate, policy pages, PCI/2FA hardening
- [ ] E012 [P2] [OPERATIONAL] [P] {DOD:DDR-002,DDR-005} Deployment and update workflow — Git /src, staging→prod promote, update cadence
- [ ] E013 [P2] [OPERATIONAL] [P] {DOD:DDR-003} Backups and disaster recovery — host + UpdraftPlus→Drive, tested restore
- [ ] E014 [P2] [OPERATIONAL] [P] {DOD:DDR-004} Monitoring and alerting — UptimeRobot, Wordfence/Stripe/Woo email alerts

### Wave 3 — Buyable Store

> Depend on the catalog (E002). Both modify the single WooCommerce store — sequence E003 then E004.

- [ ] E003 [P1] [PRODUCT] {PRD:CAP-001} Storefront and catalog browsing — pages, navigation, browse/search by theme
- [ ] E004 [P1] [PRODUCT] {PRD:CAP-003}{SAD:ADR-0004} Checkout and payments — Woo checkout, Stripe redirect (SAQ-A), tax calc

### Wave 4 — Fulfillment, Discovery & Growth

> Depend on a browsable store and/or live checkout. All mutate the same site; a solo operator works these sequentially.

- [ ] E005 [P1] [PRODUCT] {PRD:CAP-004}{SAD:ADR-0003} Order fulfillment and status — paid orders to Printify, status + delivery expectations
- [ ] E007 [P1] [PRODUCT] {PRD:CAP-006} Organic discoverability and SEO — Rank Math, structured data, sitemaps, shareable pages
- [ ] E008 [P2] [PRODUCT] {PRD:CAP-007} Brand identity and merchandising — branding, collections, about page
- [ ] E010 [P2] [PRODUCT] {PRD:CAP-009} Analytics and design validation — GA4/Search Console, sales/conversion/margin tracking
- [ ] E011 [P3] [PRODUCT] {PRD:CAP-010} Catalog growth and cadence — evergreen+topical mix, new-drop process

### Wave 5 — Post-Purchase

> Depends on fulfillment (E005).

- [ ] E009 [P2] [PRODUCT] {PRD:CAP-008} Customer support and returns — contact, defect/refund handling per Printify

## Dependency Diagram

```mermaid
graph LR
    M0((Start)) -->|E001| M1[Platform<br>ready]
    M1 -->|E002| M2[Catalog<br>synced]
    M1 -->|E006| MC[Compliance<br>ready]
    M1 -->|E012| MOps[Ops<br>hardened]
    M1 -->|E013| MOps
    M1 -->|E014| MOps
    M2 -->|E003| M3[Store<br>browsable]
    M3 -->|E004| M4[Checkout<br>live]
    M4 -->|E005| M5[Fulfillment<br>live]
    M3 -->|E007| M6[Discoverable]
    M3 -->|E008| M7[Brand<br>ready]
    M4 -->|E010| M8[Analytics<br>live]
    M2 -->|E011| M9[Catalog<br>growth]
    M5 -->|E009| M10[Support<br>live]
    M5 --> LAUNCH{{MVP launch}}
    M6 --> LAUNCH
    MC --> LAUNCH
```

## Execution Wave Summary

| Wave | Epics | All Parallel? | Notes |
|------|-------|---------------|-------|
| 1 | E001 | n/a (single) | Foundation; blocks all later work; domain live before hosting lapse |
| 2 | E002, E006, E012, E013, E014 | Partial | E012–E014 parallel-safe (external/infra); E002 & E006 modify the live site → serialize; E006 gate precedes live E002 publishing |
| 3 | E003, E004 | No | Both mutate the single WooCommerce store; sequence E003 → E004 |
| 4 | E005, E007, E008, E010, E011 | No | All mutate the same site; solo operator works sequentially |
| 5 | E009 | n/a (single) | Post-purchase support |

## Parallel Execution Guidance

**Independent Epics**
- E012 (Git repo + deploy process), E013 (backup configuration), and E014 (external uptime/alert services) operate largely outside the live store database and can proceed alongside catalog/content work in Wave 2.

**Integration Risks**
- E002 and E005 both rely on the Printify connector (ADR-0003); connector/setting changes in E005 can affect E002 catalog sync — coordinate connector config.
- E004 and E014 both touch the Stripe checkout surface; wire the checkout-URL monitor only after checkout is stable.
- E007 adds SEO/structured-data plugins that can affect page rendering validated in E003 — re-check key pages after E007.

**Shared Resource Conflicts**
- All PRODUCT and TECHNICAL epics mutate one WordPress site (database + configuration + theme). Treat the production and staging sites as a shared mutable resource: make code/config changes via staging, and never promote WooCommerce order/customer tables from staging to production.

## Epic Details

### E001 — Store platform foundation
- **Category**: TECHNICAL · **Priority**: P1
- **Source**: {SAD:ADR-0001,ADR-0005,ADR-0006}{DOD:DDR-001}
- **Scope**: Provision an IONOS Managed WordPress plan with production and staging environments, configure IONOS DNS/TLS/CDN for the new domain luburta.org, and install WordPress + WooCommerce with an Astra child theme. Establish the `/src` structure (child theme + file-based snippets) as the home for all custom code.
- **Actors**: Owner/admin
- **Key entities**: Site configuration, child theme, staging clone
- **Depends on**: none
- **Dependency contracts**: none
- **Depended on by**: all epics
- **Produces (shared)**: Running WP+WooCommerce store (prod+staging); Astra child theme + `/src` scaffold; IONOS SSL/CDN edge
- **Constraints**: IONOS Managed WordPress (WooCommerce-capable tier; Hostinger/Cloudways fallback); luburta.org live on the new IONOS plan before the prior IONOS plan lapses (~2026-07-01); configuration-first, minimal custom code
- **Acceptance criteria**:
  - [ ] Production and staging environments are live and reachable over HTTPS on the new domain
  - [ ] WordPress + WooCommerce + Astra child theme installed with base store settings (USD, US base location)
  - [ ] `/src` holds the child theme and a file-based snippets location under version control
  - [ ] IONOS provides DNS, TLS, and CDN for luburta.org
- **Specify input**: Description — "Stand up the IONOS Managed WordPress + WooCommerce platform with prod/staging, IONOS SSL/CDN, and the new domain luburta.org, ready for catalog and checkout work." Actors — Owner. Key entities — site config, child theme. Depends on artifacts — specs/sad.md (ADR-0001/0005/0006), specs/dod.md (DDR-001). Constraints — IONOS Managed WordPress, luburta.org live before prior-IONOS lapse, `/src` layout.
- **Pipeline hints**: skip_clarify

### E002 — Printify catalog integration
- **Category**: TECHNICAL · **Priority**: P1
- **Source**: {SAD:ADR-0003}{PRD:CAP-002} (cross-cutting: integration infra + catalog capability)
- **Scope**: Install and configure the official Printify-for-WooCommerce connector and publish the founder's designs as WooCommerce products with variants, images, and pricing synced from Printify. The Printify dashboard remains the fulfillment source of truth.
- **Actors**: Owner; Printify
- **Key entities**: Product, Variant, connector mapping
- **Depends on**: E001
- **Dependency contracts**: needs running WP+WooCommerce + child theme from E001
- **Depended on by**: E003, E004, E005, E007, E011
- **Produces (shared)**: WooCommerce Product catalog; Printify connector/sync
- **Constraints**: Printify Free tier; fragile connector — validate on staging before publishing; pricing must preserve ≥30% net margin after fees/shipping
- **Acceptance criteria**:
  - [ ] Connector authenticated; selected designs published as WooCommerce products with correct variants/images
  - [ ] Product prices preserve the target margin and reflect Printify base cost
  - [ ] A published product renders correctly on staging before promotion to production
  - [ ] Printify dashboard confirmed as the authoritative fulfillment record
- **Specify input**: Description — "Integrate the official Printify connector and publish designs as WooCommerce products with synced variants, images, and margin-aware pricing." Actors — Owner, Printify. Key entities — Product, Variant. Depends on artifacts — specs/sad.md (ADR-0003), specs/prd.md (CAP-002), specs/dod.md (DDR-005 update gate). Constraints — Free tier, staging-gated, margin target.
- **Pipeline hints**: lightweight

### E006 — Compliance, IP and policies
- **Category**: PRODUCT · **Priority**: P1
- **Source**: {PRD:CAP-005}{DOD:DDR-006}
- **Scope**: Establish the pre-publish content/IP review gate (a checklist against payment-processor, Printify, and right-of-publicity/trademark lines), publish required store policy pages (shipping, returns, content, privacy/cookie), and apply the PCI SAQ-A operational posture (Stripe full-redirect, admin TOTP 2FA, login hardening).
- **Actors**: Owner
- **Key entities**: Compliance checklist, policy pages
- **Depends on**: E001
- **Dependency contracts**: needs site from E001; the review gate is applied when E002 publishes live products (process dependency)
- **Depended on by**: E002 (publishing gate), E011, MVP launch
- **Produces (shared)**: Compliance review checklist (runbook); policy pages; hardened admin
- **Constraints**: Stripe must stay in hosted/redirect mode (SAQ-A); designs must clear hate/violence/harassment and IP/likeness lines; verify PCI-DSS 4.0.1 obligations with the acquirer
- **Acceptance criteria**:
  - [ ] Pre-publish content/IP review checklist documented and applied to every design
  - [ ] Shipping, returns, content, and privacy/cookie policy pages published
  - [ ] Admin TOTP 2FA, least-privilege roles, and login limiting enabled
  - [ ] Stripe confirmed in full-redirect mode to preserve SAQ-A
- **Specify input**: Description — "Stand up the content/IP compliance gate, store policy pages, and the SAQ-A security posture that make the store safe to launch and keep paid." Actors — Owner. Key entities — compliance checklist, policy pages. Depends on artifacts — specs/prd.md (CAP-005), specs/dod.md (DDR-006), specs/sad.md (ADR-0004). Constraints — SAQ-A redirect, content/IP policy lines.

### E012 — Deployment and update workflow
- **Category**: OPERATIONAL · **Priority**: P2 · **Parallel-safe**
- **Source**: {DOD:DDR-002,DDR-005}
- **Scope**: Put `/src` under Git, establish the SFTP/host promote process from staging to production (code/config only), and codify the update cadence (auto minor; staged major + Printify plugin).
- **Actors**: Owner
- **Depends on**: E001
- **Dependency contracts**: needs prod/staging + `/src` from E001
- **Produces (shared)**: Deploy process/runbook; update cadence policy
- **Constraints**: Host "push to live" is a full overwrite — never promote DB/order tables
- **Acceptance criteria**:
  - [ ] `/src` versioned in Git with documented staging→prod promote steps
  - [ ] Update cadence policy recorded (auto minor; staged major + Printify plugin)
  - [ ] A test change is promoted staging→prod without affecting order data
- **Specify input**: Description — "Establish a Git-versioned, staging-gated deploy and update process for the child theme and snippets." Depends on artifacts — specs/dod.md (DDR-002, DDR-005). Constraints — no DB/order-table promotion.
- **Pipeline hints**: skip_clarify, skip_checklist, lightweight

### E013 — Backups and disaster recovery
- **Category**: OPERATIONAL · **Priority**: P2 · **Parallel-safe**
- **Source**: {DOD:DDR-003}
- **Scope**: Configure host daily backups plus UpdraftPlus daily offsite to Google Drive (DB + uploads + `/src`), and perform a test restore to staging. Document RPO ≤24h / RTO ≤4h and post-restore Stripe order reconciliation.
- **Actors**: Owner
- **Depends on**: E001
- **Dependency contracts**: needs running site from E001
- **Produces (shared)**: Backup schedule; restore runbook
- **Constraints**: UpdraftPlus Free is schedule-based; orders between backups may need Stripe reconciliation
- **Acceptance criteria**:
  - [ ] Host + UpdraftPlus→Google Drive daily backups running (DB+uploads+`/src`)
  - [ ] A test restore to staging completes successfully
  - [ ] Restore runbook documents RPO/RTO and post-restore Stripe reconciliation
- **Specify input**: Description — "Set up dual daily backups to Google Drive and a tested restore path with documented RPO/RTO." Depends on artifacts — specs/dod.md (DDR-003). Constraints — offsite to Google Drive, quarterly restore test.
- **Pipeline hints**: skip_clarify, skip_checklist, lightweight

### E014 — Monitoring and alerting
- **Category**: OPERATIONAL · **Priority**: P2 · **Parallel-safe**
- **Source**: {DOD:DDR-004}
- **Scope**: Set up UptimeRobot for site and checkout-URL uptime, enable Wordfence/Stripe/WooCommerce email alerts, and wire the IONOS panel analytics + Search Console for availability and Core Web Vitals. Email-only routing.
- **Actors**: Owner
- **Depends on**: E001 (checkout-URL monitor added once E004 is live)
- **Dependency contracts**: needs running site from E001; checkout monitor consumes the checkout URL from E004
- **Produces (shared)**: Monitoring + alert configuration
- **Constraints**: free tiers; email-only routing
- **Acceptance criteria**:
  - [ ] UptimeRobot monitors the site (and checkout URL once live) with email alerts
  - [ ] Wordfence, Stripe, and WooCommerce email alerts enabled and verified
  - [ ] IONOS panel analytics + Search Console report availability and CWV
- **Specify input**: Description — "Stand up free uptime/security/payment monitoring with email alerts and CWV reporting." Depends on artifacts — specs/dod.md (DDR-004). Constraints — free tiers, email routing.
- **Pipeline hints**: skip_clarify, skip_checklist, lightweight

### E003 — Storefront and catalog browsing
- **Category**: PRODUCT · **Priority**: P1
- **Source**: {PRD:CAP-001}
- **Scope**: Configure the customer-facing storefront — home, shop, product, and cart pages — with navigation and browse/search by theme using the Astra child theme. Ensure a responsive, fast layout suitable for mobile shoppers.
- **Actors**: Shopper, Owner
- **Key entities**: Product (from E002), storefront pages, menus
- **Depends on**: E001, E002
- **Dependency contracts**: needs Product catalog from E002; child theme from E001
- **Depended on by**: E004, E007, E008, E010, E011
- **Produces (shared)**: Storefront pages/navigation
- **Constraints**: Core Web Vitals targets (LCP < 2.5s); lightweight theme, minimal plugins
- **Acceptance criteria**:
  - [ ] Home, shop, product, and cart pages render the catalog with the Luburta layout
  - [ ] Shoppers can browse and search/filter products by theme
  - [ ] Storefront is responsive and meets the mobile CWV LCP target on key pages
- **Specify input**: Description — "Configure the storefront pages, navigation, and theme-based browsing for the catalog." Actors — Shopper, Owner. Key entities — Product, pages. Depends on artifacts — specs/prd.md (CAP-001), E002 catalog. Constraints — CWV targets.

### E004 — Checkout and payments
- **Category**: PRODUCT · **Priority**: P1
- **Source**: {PRD:CAP-003}{SAD:ADR-0004}
- **Scope**: Configure WooCommerce checkout with the Stripe gateway in hosted/redirect mode (PCI SAQ-A) and native WooCommerce Tax for US sales-tax calculation. Verify test and live transactions and failed-payment handling.
- **Actors**: Shopper, Stripe
- **Key entities**: Order, Customer, Payment
- **Depends on**: E001, E002
- **Dependency contracts**: needs Product catalog from E002; Woo/Stripe base from E001
- **Depended on by**: E005, E010, E014
- **Produces (shared)**: Order/Customer entities; Stripe checkout + webhooks
- **Constraints**: Stripe full-redirect to preserve SAQ-A; Stripe-only at launch with a documented backup-activation plan; no third-party scripts on checkout
- **Acceptance criteria**:
  - [ ] Checkout completes a Stripe test-mode purchase end to end
  - [ ] US sales tax is calculated at checkout via WooCommerce Tax
  - [ ] Failed/declined payments are handled gracefully and surfaced to the shopper
  - [ ] Checkout uses hosted/redirect Stripe (no card data on-site)
- **Specify input**: Description — "Configure Stripe hosted checkout and US tax calculation with verified end-to-end purchase and failure handling." Actors — Shopper, Stripe. Key entities — Order, Customer. Depends on artifacts — specs/prd.md (CAP-003), specs/sad.md (ADR-0004), E002 catalog. Constraints — SAQ-A redirect, Stripe-only launch.

### E005 — Order fulfillment and status
- **Category**: PRODUCT · **Priority**: P1
- **Source**: {PRD:CAP-004}{SAD:ADR-0003}
- **Scope**: Route paid orders to Printify for production and surface order and shipping status to customers with honest delivery expectations. Handle order-submit retries and the Printify-dashboard fallback.
- **Actors**: Shopper, Printify, Owner
- **Key entities**: Order, Fulfillment, Tracking
- **Depends on**: E002, E004
- **Dependency contracts**: needs Printify connector from E002; paid Order from E004
- **Depended on by**: E009
- **Produces (shared)**: Fulfillment routing; order-status surface
- **Constraints**: production/shipping timelines stated honestly; Printify dashboard is the fulfillment source of truth
- **Acceptance criteria**:
  - [ ] A paid order is automatically submitted to Printify for production
  - [ ] Customers see order status and tracking plus clear delivery-time expectations
  - [ ] A failed order submission retries and falls back to manual Printify entry
- **Specify input**: Description — "Route paid orders to Printify and expose order/shipping status with honest delivery expectations and a manual fallback." Actors — Shopper, Printify. Key entities — Order, Fulfillment. Depends on artifacts — specs/prd.md (CAP-004), specs/sad.md (ADR-0003), E004 orders. Constraints — Printify dashboard authoritative.
- **Pipeline hints**: lightweight

### E007 — Organic discoverability and SEO
- **Category**: PRODUCT · **Priority**: P1
- **Source**: {PRD:CAP-006}
- **Scope**: Install and configure Rank Math, add product/page SEO and structured data, generate sitemaps, and make product pages shareable on social. This is the sole traffic channel given organic-only acquisition.
- **Actors**: Shopper, search engines, Owner
- **Key entities**: Product (from E002), listing metadata
- **Depends on**: E002, E003
- **Dependency contracts**: needs published storefront/listings from E003; Products from E002
- **Depended on by**: E008, E011
- **Produces (shared)**: SEO config, sitemaps, structured data
- **Constraints**: organic-only; avoid checkout-page third-party scripts; CWV supports ranking
- **Acceptance criteria**:
  - [ ] Rank Math configured with titles/meta and product structured data
  - [ ] XML sitemap generated and submitted to Search Console
  - [ ] Product pages render rich social-share previews (Open Graph)
- **Specify input**: Description — "Configure SEO, structured data, sitemaps, and social-share previews for organic discovery." Actors — Shopper, search engines. Key entities — Product, metadata. Depends on artifacts — specs/prd.md (CAP-006), E003 storefront. Constraints — organic-only, no checkout scripts.

### E008 — Brand identity and merchandising
- **Category**: PRODUCT · **Priority**: P2
- **Source**: {PRD:CAP-007}
- **Scope**: Apply consistent Luburta branding (logo, palette, voice), build theme-based collections, and add an about/brand-story page so the store reads as an intentional brand rather than a generic POD shop.
- **Actors**: Shopper, Owner
- **Key entities**: Branding assets, collections, about page
- **Depends on**: E003
- **Dependency contracts**: needs storefront pages from E003
- **Produces (shared)**: Branding assets; collections; about page
- **Constraints**: consistent with the Luburta edgy/political-humor voice
- **Acceptance criteria**:
  - [ ] Logo, palette, and typography applied consistently via the child theme
  - [ ] Theme-based collections group products for browsing
  - [ ] About/brand page communicates the Luburta voice
- **Specify input**: Description — "Apply Luburta branding, build collections, and add a brand-story page." Depends on artifacts — specs/prd.md (CAP-007), E003 storefront.

### E010 — Analytics and design validation
- **Category**: PRODUCT · **Priority**: P2
- **Source**: {PRD:CAP-009}
- **Scope**: Wire GA4 and Search Console, and track sales, conversion, margin, and traffic source so winning designs can be identified against the validation gates (first 10, then 50–100 sales).
- **Actors**: Owner
- **Key entities**: Order (from E004), traffic/conversion metrics
- **Depends on**: E003, E004
- **Dependency contracts**: needs storefront from E003 and transactions/Orders from E004
- **Produces (shared)**: Analytics dashboards; validation metrics
- **Constraints**: privacy/cookie compliance; lightweight tracking to protect CWV
- **Acceptance criteria**:
  - [ ] GA4 + Search Console capturing traffic, conversion, and CWV
  - [ ] A simple report shows sales, conversion, margin, and traffic source per design
  - [ ] Validation gates (first-N-sales, ≥30% margin, ≥1.5–2% conversion) are trackable
- **Specify input**: Description — "Wire analytics and a validation report to identify winning designs against PRD gates." Depends on artifacts — specs/prd.md (CAP-009), E004 transactions. Constraints — privacy compliance.
- **Pipeline hints**: lightweight

### E011 — Catalog growth and cadence
- **Category**: PRODUCT · **Priority**: P3
- **Source**: {PRD:CAP-010}
- **Scope**: Establish a repeatable new-drop process mixing evergreen edgy designs with topical ones to smooth election-cycle seasonality, plus ongoing merchandising of collections.
- **Actors**: Owner
- **Key entities**: Product, collection, release schedule
- **Depends on**: E002, E003
- **Dependency contracts**: needs catalog from E002 and storefront from E003; reuses the E006 compliance gate
- **Produces (shared)**: Release-cadence process; evergreen/topical mix
- **Constraints**: every new design passes the E006 compliance gate
- **Acceptance criteria**:
  - [ ] A documented new-drop process (cadence, compliance gate, publish steps)
  - [ ] An evergreen-vs-topical design mix defined to smooth seasonality
  - [ ] At least one new collection released through the process
- **Specify input**: Description — "Define and run a compliant new-drop cadence balancing evergreen and topical designs." Depends on artifacts — specs/prd.md (CAP-010), E002 catalog, E006 gate.

### E009 — Customer support and returns
- **Category**: PRODUCT · **Priority**: P2
- **Source**: {PRD:CAP-008}
- **Scope**: Provide a contact/support path and handle post-purchase inquiries, defect/reprint claims, and refunds per Printify's returns policy (defect/damage only). Document the support runbook.
- **Actors**: Shopper, Owner, Printify
- **Key entities**: Order (from E005), support request, refund
- **Depends on**: E005
- **Dependency contracts**: needs Orders/Fulfillment from E005
- **Produces (shared)**: Support process; returns handling
- **Constraints**: Printify accepts only defect/damage reprints — change-of-mind returns are the seller's call/cost
- **Acceptance criteria**:
  - [ ] A contact/support channel is available to customers
  - [ ] Defect/damage reprint and refund flow follows Printify policy
  - [ ] Support runbook documents response and reconciliation steps
- **Specify input**: Description — "Provide customer support and a Printify-aligned defect/refund process with a runbook." Depends on artifacts — specs/prd.md (CAP-008), E005 fulfillment. Constraints — Printify returns policy.
- **Pipeline hints**: lightweight

## Coverage Validation

### PRD Capability Coverage

| Capability | Epic(s) |
|------------|---------|
| CAP-001 | E003 |
| CAP-002 | E002 |
| CAP-003 | E004 |
| CAP-004 | E005 |
| CAP-005 | E006 |
| CAP-006 | E007 |
| CAP-007 | E008 |
| CAP-008 | E009 |
| CAP-009 | E010 |
| CAP-010 | E011 |

### SAD Decision Coverage (accepted ADRs)

| ADR | Epic(s) |
|-----|---------|
| ADR-0001 | E001 |
| ADR-0006 | E001 | (supersedes ADR-0002) |
| ADR-0003 | E002, E005 |
| ADR-0004 | E004 |
| ADR-0005 | E001 |

### DOD Decision Coverage (DDRs)

| DDR | Epic(s) |
|-----|---------|
| DDR-001 | E001 |
| DDR-002 | E012 |
| DDR-003 | E013 |
| DDR-004 | E014 |
| DDR-005 | E012 (cadence), E002 (publish gate) |
| DDR-006 | E006 |

### Uncovered Items

None. All PRD capabilities, accepted ADRs, and DDRs map to at least one epic.

## Shared Artifact Surface

### Shared Data Entities

| Entity | Introduced by | Consumed by |
|--------|---------------|-------------|
| Product / Variant | E002 | E003, E004, E007, E011 |
| Order | E004 | E005, E009, E010, E014 |
| Customer | E004 | E009, E010 |

### API Surfaces

| Surface | Introduced by | Consumed by |
|---------|---------------|-------------|
| Printify connector sync | E002 | E005 |
| Stripe checkout + webhooks | E004 | E005, E014 |
| WooCommerce Tax calculation | E004 | (checkout) |

### Libraries / Modules

| Module | Introduced by | Consumed by |
|--------|---------------|-------------|
| Astra child theme + `/src` snippets | E001 | all epics |
| Compliance review checklist (runbook) | E006 | E002, E011 |
| SEO config / structured data | E007 | E008, E011 |

## Wave Transition Protocol

Before starting a wave, verify the prior wave is complete:

- All epics in the prior wave have passed their quality checks and are marked complete.
- The technical context (stack, integrations, constraints) reflects anything changed during the prior wave.
- Shared artifacts the next wave depends on are produced and available (e.g., Product catalog before storefront; Orders before fulfillment).
- Each pending epic's dependency contracts are satisfiable from completed work.
- For Wave 2 → 3: the compliance review gate (E006) is operating before any products are published live (E002).
- For Wave 3 → 4: checkout (E004) is verified end to end before fulfillment (E005) and analytics (E010) consume Orders.
