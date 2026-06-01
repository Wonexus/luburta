---
adr_id: ADR-0004
status: accepted
date: 2026-06-01
tags: [payments, security, reliability, pci]
supersedes: []
superseded_by: ""
related_artifacts: [specs/prd.md, specs/sad.md]
---

# ADR-0004: Stripe primary with SAQ-A hosted checkout and a backup-activation resilience plan

## Status

Accepted.

## Context

Payments are launch-blocking. Selling political/edgy merchandise carries a real risk of payment-processor account freezes or deplatforming. PayPal's acceptable-use policy bars "promotion of hate, violence, racial or other forms of intolerance" with a $2,500-per-violation clause, and both Stripe and PayPal have deplatformed political actors; Stripe is the most permissive mainstream processor for non-hateful satire. The store must keep PCI scope minimal and avoid paying for redundant processors before there are sales. The user chose "Stripe-only at launch + a documented backup-activation plan."

## Decision Drivers

- Keep cardholder data off-site to stay PCI-DSS SAQ-A eligible.
- Use the most permissive mainstream processor for the niche.
- Minimize cost at launch.
- Maintain a credible resilience path against a freeze.

## Considered Options

### Option A: Stripe primary via WooCommerce Stripe gateway (hosted/redirect Checkout, SAQ-A) + Stripe-only at launch with a documented backup-activation plan

- **Pros**: lowest PCI scope; $0 extra at launch; a clear switch-on runbook if frozen (pre-vetted high-risk specialist).
- **Cons**: a freeze means a short scramble to activate the backup; a single live processor at launch.

### Option B: Stripe + PayPal live now

- **Pros**: instant redundancy; low cost; easy setup.
- **Cons**: PayPal carries the same or worse content-policy risk ($2,500/violation) — not a truly independent fallback for political content.

### Option C: Stripe + high-risk specialist (e.g., PaymentCloud) live from day one

- **Pros**: genuine independent resilience immediately.
- **Cons**: higher fees, monthly cost, and possible reserves before any sales.

## Decision Outcome

Chosen option: **Stripe primary via WooCommerce Stripe gateway (hosted/redirect Checkout, SAQ-A) + Stripe-only at launch with a documented backup-activation plan** — it delivers the lowest PCI scope (PCI-DSS SAQ-A, no cardholder data on-site) at $0 extra cost while preserving a credible resilience path. Run Stripe-only at launch; pre-vet a high-risk specialist (e.g., PaymentCloud) and document a switch-on runbook to activate if Stripe freezes. Supporting controls: enforce admin two-factor authentication, take frequent payouts to limit funds exposed to a hold, and publish a clear store content policy. Keep all third-party scripts off the checkout page to preserve SAQ-A and meet PCI-DSS 4.0 client-side requirements.

## Consequences

### Positive

- Lowest PCI scope (no cardholder data on-site).
- No premature processor cost.
- A documented resilience plan with a pre-vetted high-risk specialist.
- Reduced freeze exposure via frequent payouts.

### Negative

- Residual single-live-processor risk at launch.
- Manual switchover effort if frozen.
- PayPal explicitly excluded as a fallback for content-policy reasons.

### Neutral

- A high-risk specialist can be promoted to live redundancy once volume justifies the cost.

## Links

- Related ADR-0001 (architecture style).
- PRD capabilities CAP-003 (checkout & payments) and CAP-005 (compliance & policies) (specs/prd.md).
- PRD payment risks (specs/prd.md, specs/sad.md).
