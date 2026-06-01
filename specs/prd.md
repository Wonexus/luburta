# Product Requirements Document: Luburta

> Date: 2026-06-01 | Status: Draft

## Product Overview

Luburta is a direct-to-consumer online store selling the founder's own edgy, political-humor designs on apparel and accessories (t-shirts, hoodies, mugs, totes, stickers), fulfilled on demand via Printify. It is a brand-owned storefront — not a marketplace listing — targeting US shoppers who buy opinionated, funny merchandise. Value: a self-controlled sales channel where the founder owns the brand, customer relationship, and content, with no inventory risk because every item is printed only after it sells.

## Vision and Why Now

Build a self-owned, defensible home for political-humor merchandise that the founder fully controls — brand, catalog, customer, and content rules — rather than renting space on a marketplace that can restrict or remove this category.

Why now:
- The founder's IONOS hosted-WordPress subscription lapses around 2026-07-01, forcing a platform decision this cycle. Rather than renew at a higher rate, the decision is to stand up a purpose-built store.
- Political-humor content is frequently restricted on marketplaces (Etsy, Amazon, TikTok Shop) and throttled on social platforms; owning the storefront reduces deplatforming exposure for this specific category.
- Print-on-demand removes inventory and upfront-capital risk, making a solo, low-budget launch viable.

## Problem Statement

The founder has designs but no sales channel they control. Marketplaces that offer built-in traffic also impose content policies that disproportionately restrict political/edgy merchandise and own the customer relationship. The cost of not solving this: designs generate no revenue, the lapsing hosting plan is wasted spend, and any audience built on a restrictive platform can be lost without recourse.

## Background and Evidence

- **POD economics**: Typical POD net margins run 20–40% (target 30%+); items are produced per-order, so there is no inventory risk. Printify Free tier costs $0/mo (full base price); Premium (~$39/mo or ~$25/mo annual) only pays off above ~17 orders/mo — so Free is correct at launch.
- **Category fit for an owned store**: Marketplace channels (Walmart, TikTok Shop) explicitly prohibit derogatory designs of political figures; Etsy/Amazon enforce content rules unevenly. An owned WooCommerce-class store removes the marketplace-takedown vector for borderline content.
- **No-audience reality**: An owned store has near-zero built-in discovery. Organic-only acquisition in a saturated niche realistically takes months, not weeks, and depends on listing/SEO quality and short-form social.
- **Hosting**: Self-managed VPS is the cheapest sticker price but the most expensive in time and security risk for a non-expert; budget *managed* WordPress hosting (~$3–5/mo intro, higher on renewal) is the cheapest-capable owned-store path. IONOS renewal pricing typically jumps 2–14x after the intro term.
- **Payment risk**: PayPal's acceptable-use policy bars "promotion of hate, violence, racial or other forms of intolerance" with a $2,500-per-violation clause; both Stripe and PayPal have de-platformed political actors. Stripe is the most permissive mainstream processor for non-hateful satire.
- Evidence and pricing were gathered via market research on 2026-06-01; sources are catalogued in the research record referenced under Handoff Guidance. Pricing and platform policies are volatile — see Open Questions.

## Target Users, Stakeholders, and Core Personas

### Target Users

- US-based shoppers who buy political-humor / edgy statement apparel and accessories, typically as self-expression or as gifts.

### Stakeholders

- **Founder/operator** (solo): designer, merchandiser, store admin, customer support, and brand owner.
- **Fulfillment partner**: Printify and its print providers (production, shipping, defect handling).
- **Payment processor(s)**: gatekeeper to revenue; a content-policy risk holder.
- **Platform/policy bodies**: hosting provider, social platforms (organic reach), and US tax authorities.

### Core Personas

- **The Statement Buyer** — wants a funny, pointed design that matches their views; values that it's not generic mass-market; price-sensitive but pays for the right joke; expects clear shipping timelines.
- **The Gift Buyer** — buying for someone with strong opinions; needs easy browsing by theme and confidence the item arrives on time and looks as pictured.
- **The Founder (internal persona)** — non-expert in server administration; budget-constrained; needs the store to be low-maintenance, low fixed cost, and resilient to single-point platform/processor failures.

## User Needs / Jobs To Be Done

- "When I find a design that nails how I feel, let me buy it quickly and trust it will arrive looking right." (Statement Buyer)
- "Help me browse by theme/topic so I can find the perfect opinionated gift." (Gift Buyer)
- "Show me honest shipping times so I'm not surprised." (all buyers)
- "Let me run and grow the store cheaply, without managing servers or risking sudden takedowns/freezes." (Founder)
- "Keep my designs compliant enough to stay online and get paid, without dulling the brand." (Founder)

## Product Principles or UX Principles

- **Own the channel**: prioritize founder control of brand, customer, and content over borrowed marketplace traffic.
- **Cheapest-capable, not cheapest-sticker**: minimize fixed cost while avoiding hidden time/security/maintenance burdens (no self-managed servers).
- **Compliance by design**: every design clears a content/IP check before publish — staying online and paid is a product requirement, not an afterthought.
- **Honest expectations**: shipping times, returns limits, and what the buyer is purchasing are stated plainly to protect conversion and trust.
- **Resilience over single points of failure**: no single processor, platform, or print provider should be able to take the business fully offline without a fallback.
- **Validate cheaply**: treat early sales as fast, low-cost experiments on which designs/themes work.

## Scope Summary

Launch a US-facing, brand-owned online store (owned-store-from-day-one) on low-maintenance managed hosting, selling Printify-fulfilled edgy/political-humor apparel and accessories, acquired organically (SEO + free social), with built-in safeguards for content compliance, IP, and payment-processor resilience. Marketplace channels and paid acquisition are explicitly out of scope for launch.

### In-Scope Capabilities

- A public, US-facing storefront presenting the design catalog with browse/search by theme.
- Turning designs into purchasable POD products synced from Printify (variants, pricing, imagery).
- Secure checkout and payment capture, with processor-resilience built in.
- Order routing to Printify and customer-visible order/shipping status with honest delivery expectations.
- A content-compliance and IP-safeguard step plus required store policy pages (shipping, returns, content).
- Organic discoverability: SEO-ready listings and shareable product pages.
- Brand identity, customer support / post-purchase handling, and basic sales/validation analytics.

### Out-of-Scope Items

- Marketplace channels at launch (Etsy, Amazon, eBay, TikTok Shop, Walmart) — recorded as a deferred discovery option, not built now.
- Paid advertising of any kind at launch (also constrained: major platforms restrict/ban paid political ads).
- Self-managed VPS / self-hosted infrastructure — rejected as too high-maintenance and risky for a solo non-expert.
- Renewing the lapsing IONOS plan — to be allowed to lapse rather than renewed at the higher rate.
- Printify Premium subscription — deferred until order volume clears the ~17 orders/mo break-even.
- Holding inventory, custom/personalized print runs, wholesale, and international fulfillment beyond incidental.

## Product Capability Map

Project-level execution anchors used by `specs/project-plan.md`. Capability clusters, not feature-level user stories.

| Capability ID | Capability | Priority | Outcome |
|---------------|------------|----------|---------|
| CAP-001 | Storefront & catalog | P1 | US-facing store presents the design catalog with browse/search by theme. |
| CAP-002 | Printify design-to-product catalog | P1 | Designs become purchasable products (variants, pricing, imagery) synced from Printify. |
| CAP-003 | Checkout & payments | P1 | Shoppers can pay securely; payment setup is resilient to processor holds/freezes. |
| CAP-004 | Fulfillment & order status | P1 | Orders route to Printify; customers see status and honest delivery expectations. |
| CAP-005 | Compliance, IP safeguard & store policies | P1 | Each design clears content/IP review; required policy pages published; staying online/paid protected. |
| CAP-006 | Organic discoverability | P1 | Listings and product pages are SEO-ready and shareable so the store can earn organic traffic. |
| CAP-007 | Brand identity & merchandising | P2 | Consistent Luburta branding and theme-based collections that read as an intentional brand. |
| CAP-008 | Customer support & post-purchase | P2 | Inquiries, defect/reprint claims, and refunds handled per Printify policy. |
| CAP-009 | Analytics & design validation | P2 | Sales, conversion, traffic source, and margin are tracked to validate which designs sell. |
| CAP-010 | Catalog growth & release cadence | P3 | Evergreen + topical design mix and a new-drop rhythm sustain demand between news cycles. |

## Success Metrics / KPIs / Desired Outcomes

| Metric | Target | Why It Matters | Measurement Window |
|--------|--------|----------------|--------------------|
| Time to first sale | ≤ 90 days from launch | Validates the store transacts and organic discovery works at all | First 90 days |
| First validated sales | ≥ 10 sales, then ≥ 50–100 | Confirms listings convert and surfaces winning designs/themes | First 6 months |
| Net profit margin per item | ≥ 30% after base cost, fees, shipping | POD margins are thin; pricing must leave real profit | Ongoing, monthly |
| Store conversion rate | ≥ 1.5–2% | Owned-store baseline; below this signals listing/traffic problems | Monthly once traffic exists |
| Reprint/defect & refund rate | Low and stable | Quality and support cost erode thin margins | Ongoing, monthly |
| Payment continuity | No unresolved processor freeze halting sales | A freeze with no fallback stops all revenue | Ongoing |
| Catalog of compliant listings | ~50–100 SEO'd listings | Organic discovery needs listing breadth in a saturated niche | First 6–12 months |

## Assumptions

- The store is built on low-maintenance budget *managed* WordPress/WooCommerce-class hosting (specifics decided in system design), not a self-managed VPS and not an IONOS renewal.
- Printify Free tier is used at launch; Premium is reconsidered only after ~17+ orders/mo.
- Primary market is the US; Etsy/marketplace channels handle their own tax remittance and are not used at launch, so the owned store handles its own US sales-tax obligations once nexus applies.
- Acquisition is organic-only at launch (SEO + free social); no ad budget is assumed.
- Designs are the founder's own original art; no licensed third-party IP is assumed.
- The founder operates solo and needs the store to run with minimal ongoing technical maintenance.

## Constraints

- **Operator**: solo, non-expert in server administration → minimize technical maintenance; avoid self-hosted infrastructure.
- **Budget**: minimize fixed monthly cost; favor $0-fixed components (Printify Free) and cheap managed hosting.
- **Hard date**: IONOS plan lapses ~2026-07-01 — the new path must be chosen and stood up before then.
- **No audience**: the chosen channel supplies no built-in traffic; organic ramp is the only funded path and is realistically multi-month.
- **Payment-processor policy**: PayPal's hate/intolerance clause ($2,500/violation) and discretionary freezes constrain processor choice; designs must stay clear of hate/violence/harassment lines to remain payable.
- **Content/IP boundaries**: parody on commercial merch has weakened legal protection (post–*Jack Daniel's*, 2023); no logos, registered slogans, or lifted photos; satire of ideas, not defamation of named individuals.
- **Geography of integrations**: US-only marketplace integrations (TikTok Shop, eBay, Amazon) limit any future channel expansion by region.

## Dependencies

- **Printify** (and its print providers): product catalog, fulfillment, shipping, defect/refund handling, and content/IP policy enforcement.
- **Managed hosting provider**: store availability, security, backups, updates.
- **Payment processor(s)**: Stripe as primary candidate plus a vetted backup; revenue is fully dependent on processor continuity.
- **Social platforms & search engines**: the sole (organic) discovery surface; subject to political-content throttling.
- **US tax handling**: sales-tax collection/remittance once economic nexus applies on owned-store sales.

## Risks

- **Go-to-market (HIGH)**: owned store + organic-only + no audience is the slowest traffic combination; first sales may take months and are not guaranteed. *Mitigation candidate (open): add Etsy or a marketplace as a discovery channel.*
- **Payment freeze (HIGH)**: a processor can hold funds 90–180 days or close the account over political content with little notice; single-processor reliance could halt the business. *Mitigation: Stripe primary + standby backup; clear content policy; frequent payouts.*
- **Correlated takedown (HIGH)**: one design read as hate/harassment could trigger processor freeze + Printify removal + social ban simultaneously. *Mitigation: pre-publish content/IP review against all three policy lines.*
- **IP / right-of-publicity (MODERATE-HIGH)**: politicians' names/likenesses/slogans on commercial merch carry trademark and publicity exposure; parody is not an automatic shield. *Mitigation: original caricature, no logos/registered slogans/photos; one-time IP attorney review.*
- **Niche volatility & seasonality**: topical designs age fast with the news cycle; demand spikes around US election cycles (2026 midterms, 2028) and troughs between. *Mitigation: maintain evergreen edgy SKUs alongside topical drops.*
- **Audience polarization / backlash**: political humor alienates part of the market and invites coordinated reporting. *Mitigation: diversify channels/processors; keep within policy lines.*
- **Thin margins**: base cost + payment fees + shipping can erase profit if pricing is careless.
- **Hosting renewal traps**: managed-hosting intro prices rise on renewal; cost must be modeled on renewal, not intro.

## Open Questions

- **Niche focus**: the theme is "edgy / political humor" on apparel + accessories, but a specific sub-niche/positioning is not yet decided — a focused niche is a pre-launch decision (differentiation in a saturated category depends on it).
- **Discovery mitigation**: should a marketplace (e.g., Etsy) be added purely as a discovery channel given owned-store + organic-only has no built-in traffic? Currently out of scope; flagged for reconsideration if organic traction is slow.
- **Hosting selection**: which specific managed-WordPress host (cheapest-capable, renewal-aware) — a system-design decision.
- **Payment processor pairing**: confirm Stripe primary + which backup; whether a high-risk specialist is needed if frozen.
- **Legal review**: timing/budget for a one-time IP/right-of-publicity attorney consult before scaling political-figure designs.
- **Sales-tax setup**: threshold monitoring and collection mechanism for owned-store US sales.

## Release or Validation Approach

- **Launch (MVP)**: stand up the owned store with P1 capabilities (catalog, Printify products, checkout/payments, fulfillment/status, compliance & policies, organic discoverability) before IONOS lapses; seed with an initial compliant catalog.
- **Validate cheaply**: treat the first weeks as design experiments — publish a breadth of SEO'd listings, watch for the first 10 sales, then push toward 50–100 to identify winning themes.
- **Validation gates**: at least one design sustaining ≥30% net margin; conversion ≥1.5–2% once traffic exists; low/stable defect/refund rate; no unresolved payment freeze.
- **Iterate**: double down on validated themes (CAP-010), add brand/merchandising and analytics depth (P2), and revisit deferred options (marketplace discovery channel, Printify Premium) only when volume/economics justify them.

## Domain Glossary / Terminology

- **POD (Print on Demand)**: items printed/shipped per individual order; no inventory held.
- **Printify**: the POD platform/marketplace of print providers used for fulfillment.
- **Owned store**: a storefront the founder controls (vs. a marketplace listing); here, a WooCommerce-class site.
- **Marketplace**: a third-party platform with built-in buyers (Etsy, Amazon, eBay, TikTok Shop) — out of scope at launch.
- **Managed hosting**: hosting where the provider handles updates, security, and backups.
- **Right of publicity**: a person's state-law right to control commercial use of their name/likeness.
- **Economic nexus**: the sales threshold that triggers a US state sales-tax obligation.
- **Evergreen vs topical**: designs with lasting appeal vs designs tied to current events.

## Handoff Guidance

Context that downstream architecture design or governance work must preserve.

- **Product intent to preserve**: a low-maintenance, low-fixed-cost, founder-owned US store for edgy/political-humor POD merch; control of brand, customer, and content is the reason the owned-store path was chosen over marketplaces.
- **Scope boundaries to respect**: owned store from day one; Printify Free tier; organic-only acquisition; US-primary; no marketplace channels, no paid ads, no self-managed VPS, no IONOS renewal at launch.
- **Critical constraints**: solo non-expert operator (minimal maintenance); IONOS lapse ~2026-07-01 deadline; payment-processor and content/IP compliance are launch-blocking, not optional.
- **Open decisions needing technical input**: specific managed-WordPress host (cheapest-capable, renewal-aware); payment-processor primary+backup pairing and resilience design; SEO/structured-data approach; US sales-tax collection mechanism. Research record from 2026-06-01 (channel/cost comparison and niche risk analysis with sources) should inform `specs/sad.md`.

## Project Context Baseline Updates

- [Reusable project-level product context promoted from downstream runs]
