# Software Architecture Document: Luburta

> Date: 2026-06-01 | Status: Draft

## Purpose and Scope

Luburta is a brand-owned, US-focused online store selling the founder's own edgy/political-humor designs on apparel and accessories, produced on demand by Printify. This document defines the reusable project-level architecture: a configuration-first WooCommerce store on IONOS Managed WordPress, integrated with Printify for fulfillment and Stripe for payments, run by a solo non-expert operator on a cheapest-capable budget. Scope is the storefront system and its external integrations; it excludes feature-level implementation detail.

## Technical Context

**Language/Version**: PHP 8.2+ (WordPress runtime); custom code limited to child-theme PHP, plus JS/CSS and configuration  
**Primary Dependencies**: WordPress 6.x+, WooCommerce, official Printify-for-WooCommerce plugin, WooCommerce Stripe Gateway, Astra child theme, Rank Math (SEO), Wordfence (security), a caching plugin, native WooCommerce Tax (TaxJar engine)<br>
**Storage**: MySQL/MariaDB (provisioned and managed by IONOS); media on host filesystem served via IONOS SSL/CDN  
**Testing**: Staging-environment manual verification + Stripe test-mode checkout; PHP lint for child-theme snippets; no heavy automated suite (configuration-first)<br>
**Target Platform**: IONOS Managed WordPress (WooCommerce-capable tier; Hostinger/Cloudways as fallback); browser-based storefront on domain luburta.org  
**Project Type**: web — single managed-CMS e-commerce site, configuration-first<br>
**Performance Goals**: Core Web Vitals "good" at mobile p75 — LCP < 2.5 s, INP < 200 ms, CLS < 0.1; checkout responsive despite Printify-plugin latency  
**Constraints**: solo non-expert operator; cheapest-capable budget (~≤$15/mo fixed at launch); new IONOS Managed WordPress plan on a new domain (luburta.org); political-content payment-processor risk; PCI-DSS SAQ-A; US-primary  
**Scale/Scope**: small catalog, low launch volume, single store, organic traffic; validation targets of first 10 then 50–100 sales

## System Scope and Context

Primary users are US shoppers buying statement merchandise and the solo founder who manages the catalog. The store owns the brand and customer relationship; production, shipping, and tracking are delegated to Printify; card processing is delegated to Stripe. Discovery is organic (search and social) because there is no existing audience and no paid advertising at launch.

### C4 System Context

```mermaid
C4Context
    title System Context
    Person(shopper, "US Shopper", "Buys merch")
    Person(admin, "Founder", "Runs store")
    System(store, "Luburta Store", "WooCommerce store")
    System_Ext(printify, "Printify", "POD fulfillment")
    System_Ext(stripe, "Stripe", "Payments")
    System_Ext(search, "Search & Social", "Organic discovery")
    Rel(shopper, store, "Browses & buys")
    Rel(admin, store, "Manages catalog")
    Rel(store, printify, "Sends orders")
    Rel(printify, store, "Syncs products & status")
    Rel(store, stripe, "Processes payments")
    Rel(shopper, search, "Discovers via")
    Rel(search, store, "Refers traffic")
```

### C4 Container View

```mermaid
C4Container
    title Container View
    Person(shopper, "US Shopper")
    Person(admin, "Founder")
    System_Boundary(store, "Luburta Store") {
        Container(web, "Storefront", "WordPress + Astra", "Browse, cart, checkout")
        Container(woo, "WooCommerce Core", "WP plugin", "Catalog, orders, tax")
        Container(printifyc, "Printify Connector", "WP plugin", "Product & order sync")
        Container(stripec, "Stripe Gateway", "WP plugin", "Hosted checkout")
        ContainerDb(db, "Store Database", "MySQL/MariaDB", "Orders & content")
    }
    System_Ext(printify, "Printify", "POD fulfillment")
    System_Ext(stripe, "Stripe", "Payments")
    System_Ext(tax, "WooCommerce Tax", "Tax calc")
    Rel(shopper, web, "Uses")
    Rel(admin, woo, "Manages")
    Rel(web, woo, "Calls")
    Rel(woo, db, "Read/write")
    Rel(woo, printifyc, "Publishes & routes")
    Rel(printifyc, printify, "Syncs")
    Rel(web, stripec, "Checkout")
    Rel(stripec, stripe, "Tokenized payment")
    Rel(woo, tax, "Calculates tax")
```

## Solution Strategy and Architecture Style

- **Architecture Style**: Configuration-first traditional WooCommerce monolith on managed WordPress (theme + plugins). See {SAD:ADR-0001}, {SAD:ADR-0005}.
- **Source Code Location**: All project source code must reside in the `/src` directory — here, the child theme, code snippets, and configuration-as-code.
- **Why this style fits**: It is the cheapest-capable, lowest-maintenance path that preserves full content/brand/customer ownership for a niche that marketplaces restrict. Off-the-shelf plugins cover catalog, payments, SEO, security, and tax, keeping the custom surface tiny for a solo non-expert.
- **Alternatives considered**: Headless WooCommerce (rejected — cost/complexity, multiple failure points); hosted SaaS / Shopify (rejected at launch — cost, weaker ownership); marketplace-only / Etsy (rejected at launch — content restrictions, marketplace owns the customer; kept as a deferred discovery option); self-managed VPS (rejected — server-admin/security burden, see {SAD:ADR-0006}).

## Key Runtime Flows and Failure Paths

### Primary Flow — Browse to Fulfilled Order

```mermaid
sequenceDiagram
    participant Shopper as US Shopper
    participant Web as Storefront
    participant Woo as WooCommerce
    participant Stripe as Stripe
    participant Printify as Printify
    Shopper->>Web: Browse product (synced from Printify)
    Shopper->>Web: Checkout
    Web->>Stripe: Redirect to hosted checkout
    Stripe-->>Web: Payment confirmed (webhook)
    Web->>Woo: Create paid order
    Woo->>Printify: Submit order for production
    Printify-->>Woo: Production & tracking status
    Woo-->>Shopper: Order & shipping updates
```

### Failure Paths

- Stripe freeze or outage -> orders paused; execute the backup-processor activation runbook ({SAD:ADR-0004}); notify admin.
- Printify plugin breaks publishing/checkout after an update -> staging-gated updates catch it pre-production; roll back; Printify dashboard remains the fulfillment source of truth ({SAD:ADR-0003}).
- Printify order-submit failure or outage -> retry; if persistent, place the order manually from the Printify dashboard.
- Host downtime -> rely on IONOS managed-host SLA and daily backups; communicate delivery expectations.
- Content/IP takedown by a processor or Printify -> prevented by the pre-publish compliance gate; remove the offending listing and remediate.
- Data loss/corruption -> restore from daily host backup or offsite UpdraftPlus copy (RPO ≤ 24 h).

## Deployment and Infrastructure View

```mermaid
flowchart TB
    Shopper["US Shopper (Browser)"] --> Edge["IONOS Edge<br>SSL / CDN"]
    subgraph Host["IONOS Managed WordPress"]
        Runtime["PHP Runtime<br>WordPress + WooCommerce"]
        DB["MySQL / MariaDB<br>Store data"]
        Backups["Daily Backups<br>+ offsite UpdraftPlus"]
    end
    Edge --> Runtime
    Runtime --> DB
    Runtime --> Backups
    Runtime --> Printify["Printify API<br>fulfillment"]
    Runtime --> Stripe["Stripe<br>hosted checkout"]
    Runtime --> Tax["WooCommerce Tax<br>calculation"]
```

## Cross-Cutting Concerns

### Security

Card data never touches the site: Stripe hosted/redirect Checkout keeps the store PCI-DSS **SAQ-A** eligible, and third-party scripts are kept off the checkout page to meet PCI-DSS 4.0 client-side requirements ({SAD:ADR-0004}). WordPress is hardened with admin two-factor authentication, least-privilege roles, login-attempt limiting and firewall via Wordfence, TLS everywhere (IONOS-managed SSL), and secrets held in host/WordPress configuration rather than code. A pre-publish content/IP compliance review gate is a first-class control: every design is checked against payment-processor (hate/violence/intolerance), Printify (harassment/defamation/IP), and right-of-publicity/trademark lines before listing.

### Reliability

Target ≥ 99.9% availability on the IONOS managed-host SLA. Resilience rests on staging-gated updates (mitigating the fragile Printify plugin), daily host backups plus an independent offsite copy (RPO ≤ 24 h), and a documented payment backup-activation runbook so a Stripe freeze does not permanently halt sales. The Printify dashboard is the authoritative fulfillment record, so a store outage does not lose in-flight orders.

### Observability

WooCommerce order logs and the Stripe dashboard track transactions; host uptime monitoring and the IONOS panel cover availability and traffic; Google Search Console and a web-analytics tool track Core Web Vitals, SEO, conversion, and traffic sources (critical for the organic-only strategy); plugin error logging surfaces Printify/Stripe sync issues.

### Data Management

The MySQL store holds products, orders, and customer records; Printify owns production data; Stripe owns card data. Customer PII is minimized and handled by WooCommerce/Stripe with basic GDPR/CCPA hygiene (privacy policy, data-deletion on request). Backups give RPO ≤ 24 h; retention follows legal/tax needs. WordPress/WooCommerce schema migrations are handled by the platform's own update routines, tested on staging first.

### Integration Strategy

All integrations are off-the-shelf: the Printify connector syncs products, variants, images, orders, and tracking; the Stripe gateway handles hosted checkout and payment webhooks; native WooCommerce Tax (TaxJar engine) calculates US sales tax; IONOS provides managed SSL and CDN/caching at the edge. The Printify dashboard is the fulfillment source of truth; the store treats connector data as a cache of it.

### Operations

Owner-operated, two environments (production + staging). Releases are configuration changes (plugins, theme, settings) validated on staging before promotion; minor core/plugin updates auto-apply, major updates are staged first. Customer support and refunds follow Printify's returns policy (defect/damage reprints only). A new IONOS Managed WordPress plan and a fresh domain (luburta.org) are provisioned; the prior IONOS plan is allowed to lapse.

## Quality Attributes

| Attribute | Target | Measurement | Notes |
|-----------|--------|-------------|-------|
| Performance | LCP < 2.5 s, INP < 200 ms, CLS < 0.1 (mobile p75) | PageSpeed Insights / Search Console CrUX | Checkout latency risk from the Printify plugin; mitigate with caching + IONOS CDN |
| Reliability | ≥ 99.9% uptime; RPO ≤ 24 h | Host SLA + uptime monitor; backup logs | Payment backup-activation runbook for freeze events |
| Security | PCI-DSS SAQ-A; 0 card data on-site; admin 2FA enforced | Stripe SAQ-A attestation; Wordfence scans | PCI-DSS 4.0 checkout-script discipline |
| Maintainability | Minimal custom code; all major updates pass staging first | Plugin count; staging smoke-test pass | Custom code isolated in child theme/snippets under `/src` |
| Scalability | Serve small catalog + organic traffic; scale via host tier/cache | Traffic & resource monitoring | Upgrade IONOS tier or migrate to Hostinger/Cloudways if needed |
| Cost | ≤ ~$15/mo fixed at launch | Monthly invoice review | Printify Free, native tax, free-tier plugins; model IONOS pricing on renewal |

## Architecture Decision Records

Project-level architectural decisions are maintained as standalone MADR files under `specs/adrs/`. This table is a navigational index — full decision records live in the linked files.

| ADR ID | Title | Status | Date | Supersedes | File |
|--------|-------|--------|------|------------|------|
| ADR-0001 | Own a traditional WooCommerce monolith on managed WordPress | accepted | 2026-06-01 | — | [0001-owned-woocommerce-monolith.md](adrs/0001-owned-woocommerce-monolith.md) |
| ADR-0002 | Budget managed WordPress hosting over self-managed VPS or IONOS renewal | superseded | 2026-06-01 | — | [0002-managed-wordpress-hosting.md](adrs/0002-managed-wordpress-hosting.md) |
| ADR-0003 | Printify Free with the official Printify-for-WooCommerce integration | accepted | 2026-06-01 | — | [0003-printify-woocommerce-fulfillment-integration.md](adrs/0003-printify-woocommerce-fulfillment-integration.md) |
| ADR-0004 | Stripe primary with SAQ-A hosted checkout and a backup-activation resilience plan | accepted | 2026-06-01 | — | [0004-stripe-payments-and-resilience.md](adrs/0004-stripe-payments-and-resilience.md) |
| ADR-0005 | Configuration-first, off-the-shelf build approach with minimal custom code | accepted | 2026-06-01 | — | [0005-configuration-first-build-approach.md](adrs/0005-configuration-first-build-approach.md) |
| ADR-0006 | IONOS Managed WordPress on a new domain (luburta.org) | accepted | 2026-06-01 | ADR-0002 | [0006-ionos-managed-wordpress-new-domain.md](adrs/0006-ionos-managed-wordpress-new-domain.md) |

<!-- Rows are managed by the ADR Author subagent. Do not embed full decision prose here. -->

## Risks, Assumptions, Constraints, and Open Questions

### Risks

- **Printify plugin instability** (~2.8/5): checkout latency and post-update publish breakage threaten conversion and uptime — mitigated by staging-gated updates and treating the Printify dashboard as source of truth.
- **Payment deplatforming**: political content raises Stripe freeze risk; PayPal is not an independent fallback (same content policy) — mitigated by the backup-activation runbook and frequent payouts.
- **No edge WAF layer**: with IONOS-only edge (no Cloudflare), DDoS/WAF protection leans on IONOS plus Wordfence at the application layer — accept and monitor; revisit Cloudflare if attacked.
- **IONOS renewal escalation**: intro pricing rises on renewal — model TCO on renewal; Hostinger/Cloudways remain fallbacks.
- **Locked-down Managed WordPress**: some IONOS Managed WordPress tiers restrict plugins/file access — verify WooCommerce, plugin install, SFTP, PHP 8.2+, and staging before committing.
- **Organic-only traffic ramp**: owned store + no audience = months to traction; this is the dominant go-to-market risk — revisit adding a marketplace discovery channel if traction is slow.
- **IP / right-of-publicity**: politicians' likenesses/slogans on commercial merch carry legal exposure; parody is not an automatic shield — original caricature only, plus a one-time IP review.
- **Correlated takedown**: one non-compliant design could trigger processor freeze + Printify removal + social ban together — the pre-publish compliance gate is the primary control.
- **Thin margins / future tax cost**: payment + base + shipping erode margin; multi-state nexus would force a paid tax tool (~$1k+/yr).

### Assumptions

- Hosting is IONOS Managed WordPress (WooCommerce-capable tier) on domain luburta.org; Hostinger/Cloudways are documented fallbacks.
- Printify Free tier and the official connector at launch; Premium deferred until ~17+ orders/mo.
- Stripe-only at launch with a documented backup-activation plan; native WooCommerce Tax for calculation.
- US-primary market; domain luburta.org registered at IONOS; the prior IONOS plan/domain is allowed to lapse.
- Configuration-first build; the managed host owns server security, patching, and backups.

### Constraints

- Solo non-expert operator; minimize server administration (no self-managed VPS).
- Cheapest-capable budget (~≤$15/mo fixed at launch).
- Prior IONOS plan lapses ~2026-07-01 — stand up the new IONOS plan + luburta.org before then to avoid a gap.
- PCI-DSS SAQ-A only (no cardholder data on-site).
- Designs must stay within payment-processor, Printify, and IP/right-of-publicity policy lines.
- All custom code resides under `/src` (child theme, snippets, config).

### Open Questions

- Which IONOS Managed WordPress tier comfortably runs WooCommerce (plugin install, SFTP/file access, PHP 8.2+, staging) — verify before ordering.
- Fallback hosting if IONOS Managed WordPress proves too constrained or renewal jumps: Hostinger or Cloudways.
- Which high-risk specialist processor to pre-vet for the backup-activation plan.
- Trigger point and tooling for multi-state sales-tax compliance once economic nexus applies.
- Timing/budget for the one-time IP/right-of-publicity legal review before scaling political-figure designs.

## Project Context Baseline Updates

- **Custom-code convention**: All custom code lives under `/src` as an Astra child theme plus file-based Code Snippets (not database-only), keeping customization version-controlled and update-safe.
- **Staging hygiene**: Non-production environments are protected with search-engine noindex plus authentication/IP allowlist; promotions carry code/config only — never WooCommerce order/customer tables.
- **Edge baseline**: IONOS-managed SSL and CDN front the WordPress origin (no Cloudflare); Wordfence provides the application-layer WAF.
