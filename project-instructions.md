<!-- template-version: 2 -->
# Luburta Project Instructions

## Core Principles

### I. Own the Channel

The store MUST remain a brand-owned WooCommerce storefront — never a marketplace listing — keeping brand, customer relationship, and content under the owner's control. — Political-humor merchandise is frequently restricted on marketplaces and social platforms; owning the channel is the project's primary defense against deplatforming.

### II. Compliance by Design

Every design MUST pass a pre-publish content/IP review (payment-processor, Printify, and right-of-publicity/trademark lines) before it is listed, and the store MUST stay within PCI SAQ-A scope. — Staying online and able to take payment is launch-critical for a restricted niche; a single non-compliant listing can trigger a correlated processor freeze, Printify removal, and platform ban.

### III. Cheapest-Capable and Low-Maintenance

Solutions MUST favor configuration over custom code and managed services over self-managed infrastructure, minimizing fixed cost and ongoing maintenance. — A solo, non-expert, budget-constrained operator cannot safely run servers or maintain bespoke software; off-the-shelf-first keeps the store sustainable.

### IV. Agent Output Style

All agent output MUST be concise and outcome-oriented. This principle supersedes any verbose defaults.

- **Progress reports**: Facts and outcomes only — no narration, no restating the task.
- **Artifacts**: Emit required sections only — no preamble paragraphs, no summary epilogues.
- **Reasoning**: Omit unless the user asks "why" or the decision is non-obvious.
- **Errors / blockers**: State the problem, the attempted fix, and the result — nothing else.
- **Phase-boundary reports**: ≤ 5 bullet points.
- **Preserve without compressing**: Artifact template structure and required sections; explicit decision / registration / validation guidance in shared skills; delegation constraints and sub-agent role definitions; existing size limits (spec ≤ 1000 KB, research ≤ 400 KB, stories ≤ 200 words).

### V. Resilience Over Single Points of Failure

No single payment processor, plugin, host, or print provider may be able to take the business fully offline without a documented fallback. — Payment freezes, fragile plugins, and host outages are known risks; a backup-activation path and tested restores keep revenue and data recoverable.

### VI. Honest Customer Expectations

Shipping times, returns limits, and what the buyer is purchasing MUST be stated plainly. — Print-on-demand has longer fulfillment timelines and defect-only returns; clear expectations protect conversion, trust, and support cost.

## Technology Stack

- **Language/Runtime**: PHP 8.2+ on the WordPress 6.x–7.x runtime; custom code limited to child-theme PHP plus JS/CSS and configuration
- **Frameworks**: WordPress + WooCommerce; official Printify-for-WooCommerce connector; WooCommerce Stripe Gateway (hosted/redirect); Astra child theme; Rank Math (SEO); Wordfence (security); native WooCommerce Tax
- **Storage**: MySQL/MariaDB (provisioned and managed by the host); media on host filesystem served via IONOS SSL/CDN
- **Infrastructure**: IONOS Managed WordPress (WooCommerce-capable tier; Hostinger/Cloudways fallback); IONOS-managed DNS/TLS/CDN; Wordfence app-layer WAF; daily host backups + UpdraftPlus offsite to Google Drive

## Testing & Quality Policy

<!-- Keywords recognised by QC: lint, static analysis, code quality, coverage, security, vulnerability, OWASP, WCAG, accessibility, benchmark, performance -->

- **Coverage Target**: none — the store is configuration-first with minimal custom code, so a coverage percentage is not meaningful
- **Required QC Categories**: linting / static analysis (PHP, WordPress Coding Standards); security scanning (PCI SAQ-A posture, hardening, no card data on-site, no third-party scripts on checkout); performance (Core Web Vitals)
- **Test Strategy**: Critical-path validation on staging with Stripe test-mode — checkout, catalog publish, and order routing — before promoting to production; manual storefront smoke tests; PHP lint for any `/src` code. No automated coverage requirement.
- **Linting / Formatting**: PHP lint + WordPress Coding Standards (PHPCS) on `/src` (child theme + snippets)

## Source Code Layout

- **Policy**: ENFORCE_SRC_ROOT
- **Convention**: All project source code (child theme, code snippets, configuration-as-code) MUST live under `/src`. It is promoted to the managed WordPress site via staging-gated deployment; never promote WooCommerce order/customer database tables from staging to production.

## Development Workflow

- **Branching**: Feature branches from `main`, squash merge
- **Commit Convention**: Conventional Commits (`feat`, `fix`, `docs`, `chore`, …)
- **CI Requirements**: PHP lint clean and a passing staging smoke-test (including a Stripe test-mode checkout) before `/src` is promoted to production; secrets are never committed

## Security & Compliance

- **PCI**: Maintain PCI-DSS SAQ-A — Stripe MUST run in hosted/redirect mode so no cardholder data touches the site; keep third-party scripts off the checkout page; verify PCI-DSS 4.0.1 obligations (MFA, script integrity, ASV scans) with Stripe and the acquirer.
- **Hardening**: TOTP 2FA on all admin surfaces; least-privilege roles; login-attempt limiting; layered WAF (IONOS edge + Wordfence).
- **Secrets**: Stripe and deploy credentials live only in host/WordPress config or pipeline secret stores — never in `/src` or Git.
- **Content/IP**: Apply the pre-publish content/IP review gate to every design; use original caricature only (no logos, registered slogans, or lifted photos).

## Governance

- Project instructions supersede all other documentation and practices.
- Amendments require a version bump with ISO-dated changelog entry.
- All implementations MUST pass the Instructions Check gate during planning.
- Complexity beyond these principles MUST be justified and documented.
- Any `project-instructions.md` violation is CRITICAL severity.
- No design is published, and no payment configuration ships, without clearing the Compliance by Design gate (Principle II).

### Changelog

- **1.0.1** (2026-06-01): Technology Stack host/edge updated from Hostinger + Cloudflare to IONOS Managed WordPress with IONOS-native SSL/CDN (per ADR-0006).

**Version**: 1.0.1 | **Last Amended**: 2026-06-01
