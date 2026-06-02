# Deployment & Operations Document: Luburta

> Date: 2026-06-01 | Status: Draft

## Deployment Summary and Context

Luburta is a solo-operated WooCommerce store on IONOS Managed WordPress (see `specs/sad.md`). Operations are deliberately lightweight: a single managed-CMS site, no containers or custom infrastructure, run by one non-expert owner on a cheapest-capable budget. The operational priorities are: stay online and able to take payment, deploy changes safely past a fragile fulfillment plugin, recover quickly from data loss, and keep designs within payment/Printify/IP policy. This document covers deployment workflow, environments, observability, reliability, operational security, and ownership; it references architecture decisions (ADR-0001, ADR-0003…0006) rather than restating them.

## Environment Strategy

| Environment | Purpose | Promotion Gate | Data Strategy | Parity with Prod |
|-------------|---------|---------------|---------------|------------------|
| Staging | Validate updates, plugin changes, and `/src` edits before going live | Owner smoke-test of storefront + checkout passes | Copy of prod (host clone); never push order/customer tables back | High |
| Production | Live storefront and real orders | Owner release approval after staging check | Real orders/customers; authoritative for sales | Baseline |

Local development (e.g., LocalWP) is intentionally not adopted; IONOS Managed WordPress one-click staging is the single pre-production environment.

### Environment Flow

```mermaid
flowchart LR
    Git["Git repo<br>/src (theme + snippets)"] --> Staging["Staging<br>IONOS one-click clone"]
    Staging -->|"Owner smoke-test"| Prod["Production<br>Live store"]
    Prod -.->|"Daily backup"| Drive["Google Drive<br>offsite"]
```

### Feature Flags and Progressive Rollout

- **Feature flags**: None — overkill at this scale. New products are gated with WooCommerce draft/published status; risky changes are validated on staging first.
- **Rollout strategy**: Staging-gated promote. Catalog changes roll out per product; code/config changes promote staging → production in one step during a low-traffic window.
- **Rollback trigger**: Broken checkout/storefront after an update → redeploy last-good `/src`, deactivate the offending plugin, or restore from backup.

## Deployment Targets and Packaging

- **Deployment model**: Configuration-first managed WordPress site; no build artifact. "Deployment" = promoting plugin/theme settings and `/src` files (child theme + snippets) to production.
- **Build artifact**: N/A (no compiled bundle). `/src` is plain PHP/JS/CSS deployed as files.
- **Container registry**: N/A — no containers.
- **Image tagging**: N/A; `/src` is versioned by Git commit SHA.
- **Vulnerability scanning**: Keep WordPress/WooCommerce/plugins/theme updated; Wordfence malware + file-integrity scanning provides the practical dependency-risk check.
- **App store distribution**: N/A.
- **Edge/CDN**: IONOS-managed SSL + CDN (DNS at IONOS); Wordfence application-layer WAF. No Cloudflare.

## CI/CD Pipeline Design

### Pipeline Stages

```mermaid
flowchart LR
    Commit["Commit /src<br>to Git"] --> Lint["PHP lint<br>(optional)"]
    Lint --> DeployS["Deploy to Staging<br>SFTP / host file mgr"]
    DeployS --> Smoke["Smoke test<br>storefront + checkout"]
    Smoke --> Promote["Promote to Production<br>SFTP / host file mgr"]
```

- **Pipeline tooling**: Git for version control; SFTP / host file manager to deploy (DDR-002). Optional simple GitHub Action to push `/src` to staging later.
- **IaC approach**: None — infrastructure is fully managed by IONOS; nothing to provision as code.
- **Deployment method**: Manual push (staging-gated). Code/config only — never push WooCommerce order/customer DB tables from staging.
- **Rollback automation**: Manual — redeploy last-good `/src` from Git or restore from backup.
- **Zero-downtime strategy**: N/A at this scale; brief change windows during low US traffic. IONOS CDN cache serves pages during short blips.
- **Secrets in pipeline**: SFTP/host credentials in GitHub Actions secrets if automation is added; never committed. Stripe keys live only in `wp-config.php`/WP admin.

## Infrastructure and Hosting

- **Cloud provider**: IONOS Managed WordPress (WooCommerce-capable tier); Hostinger/Cloudways documented fallback (ADR-0006).
- **Compute model**: PaaS-style managed WordPress (shared/cloud hosting) — no VMs, containers, or orchestration to manage.
- **Networking**: DNS, TLS certificates, and CDN provided by IONOS for the new domain **luburta.org**; Wordfence application-layer WAF. The new IONOS plan + luburta.org are provisioned before the prior IONOS plan lapses (~2026-07-01); no cross-provider cutover.
- **Storage infrastructure**: Host-managed MySQL/MariaDB + filesystem uploads; daily host backups plus offsite UpdraftPlus copies to Google Drive.
- **Cost estimation**: ~$15–$35/mo steady state (host renewal dominant).
- **Budget constraints**: ~≤$15/mo target at launch; calendar reminder ~30 days before the IONOS renewal (the largest cost jump).

### Infrastructure Diagram

```mermaid
flowchart TB
    Users["US Shoppers<br>+ Owner (admin)"] --> Edge["IONOS Edge<br>DNS / TLS / CDN"]
    subgraph Host["IONOS Managed WordPress"]
        App["WordPress + WooCommerce<br>PHP runtime"]
        DB["MySQL / MariaDB<br>store data"]
        HostBak["Daily host backups"]
    end
    Edge --> App
    App --> DB
    App --> HostBak
    App --> Printify["Printify API"]
    App --> Stripe["Stripe hosted checkout"]
    App --> Tax["WooCommerce Tax"]
    App -.->|"UpdraftPlus daily"| Drive["Google Drive<br>offsite backup"]
```

## Observability and Monitoring

### Logging
- **Approach**: WordPress debug logging kept off in production (enabled only when diagnosing); Wordfence activity/audit log for security and admin actions.
- **Aggregation**: Host log viewer + Wordfence dashboard; no external log platform (not warranted).
- **Retention**: Host/plugin defaults (short hot retention); export manually if needed for an incident.

### Metrics
- **Application metrics**: Orders, conversion, and failed-payment counts via WooCommerce + Stripe dashboards.
- **Infrastructure metrics**: CPU/memory/disk/bandwidth and cache/traffic via the IONOS panel.
- **DORA metrics**: Largely N/A at solo scale (designed for team delivery pipelines). The only useful proxy is an informal change-fail note: "did the last staged update break checkout?"
- **Tooling**: IONOS panel + Google Search Console (Core Web Vitals/SEO) + GA4 (conversion).

### Tracing
- **Distributed tracing**: N/A — single managed-CMS monolith.
- **Correlation**: WooCommerce order IDs and Stripe payment IDs are the cross-system correlation keys.

### Alerting
- **Alert routing**: Email only (free) — UptimeRobot (site + checkout URL down), Wordfence (security/malware), Stripe (payment failures/disputes), WooCommerce (new/failed orders).
- **On-call schedule**: Single owner, best-effort; no rotation.
- **Escalation policy**: On host/infra issues, open an IONOS support ticket; on payment freeze, execute the backup-processor activation runbook (ADR-0004).

### SLI/SLO
| Service | SLI | SLO Target | Error Budget | Measurement |
|---------|-----|------------|-------------|-------------|
| Storefront | Availability | 99.5%/month | ~3.6 h/month | UptimeRobot uptime probe |
| Checkout | Checkout page reachable | 99.5%/month | ~3.6 h/month | UptimeRobot synthetic on checkout URL |
| Product pages | LCP (mobile p75) | < 2.5 s | n/a (perf signal) | Search Console / PageSpeed CrUX |

Error budgets are advisory "should I worry?" thresholds — no formal burn-rate policy at this scale.

## Reliability Engineering

- **Availability target**: 99.5% realistic on managed hosting (no redundancy/HA); do not promise four-nines.
- **RPO**: ≤ 24 h (daily host + daily UpdraftPlus→Google Drive). Caveat: orders placed between backups can be lost on restore — reconcile against the Stripe dashboard (authoritative for captured payments) after any restore.
- **RTO**: ≤ 4 h for a full owner-performed restore with runbook in hand.

### Disaster Recovery
- **Backup strategy**: Two independent daily copies — host backups + UpdraftPlus (DB + uploads + `/src`) to Google Drive (DDR-003).
- **Failover mechanism**: None (single host) — recovery is restore-based, not failover.
- **DR testing cadence**: Quarterly restore to staging; verify DB integrity, uploads, and `/src` return. Untested backups are not backups.

### Capacity and Scaling
- **Scaling approach**: Vertical — upgrade IONOS tier or migrate to Hostinger/Cloudways; IONOS CDN caching absorbs read traffic.
- **Scaling triggers**: Sustained slow TTFB, host resource limits, or traffic spikes (e.g., an election-cycle surge).
- **Load testing**: Light/manual before any anticipated traffic spike; not a routine practice at launch.

### Incident Management
- **Incident process**: Detect (alert) → triage → mitigate (rollback `/src`, deactivate plugin, restore backup, or activate backup processor) → resolve → brief written note.
- **Runbook location**: Git repo under `/docs/runbooks/` as markdown — accessible even when the site is down.
- **Postmortem policy**: Lightweight, blameless self-note for any checkout-down or data-loss incident; update the relevant runbook.

### Production Readiness Review
- Offsite + host backups configured and a test restore completed.
- UptimeRobot monitors (site + checkout URL) live; Wordfence, Stripe, and WooCommerce email alerts firing.
- TOTP 2FA enabled on WordPress admin, IONOS, Stripe, and GitHub.
- Core runbooks written (site down, checkout broken, restore, payment freeze, compromise, compliance gate).
- Payment backup-processor activation runbook ready (ADR-0004).
- New IONOS plan + luburta.org live before the prior IONOS plan lapses.
- Pre-publish content/IP compliance gate defined and in use.

## Security and Compliance in Operations

### Supply Chain Security
- **SBOM generation**: N/A.
- **Dependency scanning**: Keep WordPress/WooCommerce/plugins/theme current; Wordfence file-integrity + malware scanning; minimize plugin count.
- **Artifact signing**: N/A.

### Runtime Security
- **WAF / DDoS protection**: IONOS-provided edge/DDoS protection layered with Wordfence (firewall, rate limiting) at the application layer.
- **Intrusion detection**: Wordfence file-change and malware scanning with email alerts.
- **Network policies**: Host-managed; no custom network layer.

### Secrets Management
- **Secrets store**: Stripe API keys in `wp-config.php`/WP admin only; SFTP/deploy credentials in GitHub Actions secrets if automation is added.
- **Rotation policy**: Manual — rotate immediately on any suspected compromise; otherwise periodic review.
- **Access pattern**: Loaded from `wp-config.php`/plugin settings at runtime. `wp-config.php` and key patterns are git-ignored — no secrets in `/src` or Git.

### Compliance
- **Applicable frameworks**: PCI-DSS **SAQ-A** (keep Stripe in full hosted/redirect mode to stay in scope-minimal SAQ-A and avoid SAQ A-EP). Note: PCI-DSS 4.0.1 may extend MFA, payment-page script-integrity (req 6.4.3/11.6.1), and ~quarterly ASV-scan obligations to SAQ-A merchants — applicability for a pure Stripe-redirect store is contested and acquirer-dependent (open question). US sales tax handled per `specs/sad.md`.
- **Audit logging**: Wordfence/activity-log plugin records admin and security events.
- **Infrastructure access control**: Least-privilege WordPress roles (no superfluous admins), TOTP 2FA everywhere, login-attempt limiting, user-enumeration blocked, XML-RPC disabled if unused.

## Operational Ownership and Processes

- **Production ownership model**: "You build it, you run it" — single owner-operator.
- **On-call structure**: Solo, best-effort; alerts to email; IONOS support ticket for infra escalation.
- **Change management**: Staging-gated, self-approved; code/config changes only promoted after a storefront + checkout smoke test.
- **Release approval**: Manual self-approval in a low-traffic window; always back up immediately before a staged major update.
- **Documentation expectations**: Runbooks and this DOD live in the Git repo; update the runbook after any incident.

### Operational Maturity Roadmap

| Phase | Focus | Key Milestones |
|-------|-------|---------------|
| Crawl | Safe manual ops | Host + offsite backups with tested restore; UptimeRobot + email alerts; staging-gated deploys; core runbooks written |
| Walk | Lighter, faster, safer | Scripted/GitHub Actions deploy to staging; quarterly DR drills; CWV/conversion dashboards; more-frequent DB backups if order volume rises |
| Run | Resilience + cost control | Consider IONOS CDN/caching tuning, automated Stripe reconciliation, UpdraftPlus incremental backups; FinOps review at each IONOS renewal |

## Cost Considerations

- **Estimated monthly cost**: ~$15–$35/mo steady state.
- **Major cost drivers**: IONOS plan renewal (dominant), domain luburta.org (~$10–20/yr), optional premium plugins (e.g., UpdraftPlus Premium ~$70/yr). Stripe fees (~2.9% + $0.30/txn) are variable COGS, not fixed.
- **Cost optimization levers**: Free tiers (UptimeRobot, Wordfence, GitHub, UpdraftPlus, GA4/Search Console); renewal-aware tier choice; IONOS CDN caching to stay within tier.
- **Cost monitoring**: Calendar reminder ~30 days before the IONOS renewal; no cloud-billing alarms needed (Google Drive offsite avoids per-GB backup billing).

## Deployment Decisions

### DDR-001: Managed WordPress hosting with host one-click staging

- **Status**: Accepted
- **Context**: Solo non-expert, cheapest-capable, no infrastructure to provision (ADR-0006).
- **Decision**: Run production + one host-provided staging environment on IONOS Managed WordPress; no local dev, no containers, no IaC.
- **Rationale**: Lowest operational overhead; staging enables safe testing of the fragile Printify plugin.
- **Alternatives Considered**: Local + staging (more sync overhead); edit-on-prod (too risky); self-managed infra (rejected in ADR-0006).
- **Tradeoffs**: Simplicity over flexibility/redundancy.
- **Consequences**: No HA/failover; recovery is restore-based.

### DDR-002: Git-versioned `/src` with staging-gated SFTP deployment

- **Status**: Accepted
- **Context**: `/src` (child theme + snippets) needs safe, reversible promotion to live.
- **Decision**: Keep `/src` in Git; deploy to staging via SFTP/host file manager, smoke-test, then promote to production. Code/config only — never push WooCommerce order/customer DB tables from staging. Optional GitHub Action to staging later.
- **Rationale**: Versioned and reversible with minimal tooling for a non-expert; avoids the host "push to live" full-overwrite trap that destroys orders.
- **Alternatives Considered**: Full CI/CD pipeline (overkill); WP-admin Code Snippets as system of record (not reproducible).
- **Tradeoffs**: A few manual steps per release vs. automation.
- **Consequences**: Releases are deliberate and traceable; DB/content changes are made directly on prod.

### DDR-003: Dual daily backups (host + UpdraftPlus → Google Drive)

- **Status**: Accepted
- **Context**: Restore-based DR; risk of losing orders between backups.
- **Decision**: Daily host backups plus daily UpdraftPlus (DB + uploads + `/src`) to Google Drive; RPO ≤24h, RTO ≤4h; quarterly test restore to staging; reconcile orders against the Stripe dashboard after any restore.
- **Rationale**: Two independent copies; Google Drive is free and easy for a non-expert.
- **Alternatives Considered**: Host-only backups (single point of failure); S3 (more setup); Dropbox (smaller free tier).
- **Tradeoffs**: Free UpdraftPlus is schedule-based, not real-time.
- **Consequences**: Up to 24h of orders may need Stripe reconciliation after a restore.

### DDR-004: Lightweight email-only observability

- **Status**: Accepted
- **Context**: One-person operation; no budget or need for an APM/on-call stack.
- **Decision**: UptimeRobot (site + checkout URL) + IONOS panel + Search Console/GA4 + Wordfence + Stripe/WooCommerce emails, all routed to email.
- **Rationale**: Free, sufficient signal, no tooling to maintain.
- **Alternatives Considered**: Paid APM/tracing (overkill); SMS/Slack routing (deferred).
- **Tradeoffs**: Slower awareness than SMS/push if email isn't watched.
- **Consequences**: Owner must check email regularly; SMS can be added later.

### DDR-005: Update and maintenance cadence

- **Status**: Accepted
- **Context**: The Printify plugin can break checkout/publishing on updates.
- **Decision**: Auto-apply minor core/low-risk plugin updates; stage and manually test major core/WooCommerce and all Printify-plugin updates; back up immediately before any staged major update; apply during a low-traffic window.
- **Rationale**: Balances security currency with checkout stability.
- **Alternatives Considered**: Auto-update everything (checkout-break risk); manual everything (security lag).
- **Tradeoffs**: Some manual effort on major updates.
- **Consequences**: Checkout-critical updates are gated; minor security patches stay current.

### DDR-006: Operational security and PCI posture

- **Status**: Accepted
- **Context**: Card payments + political content + solo operator.
- **Decision**: TOTP 2FA on all admin surfaces; IONOS-provided edge protection + Wordfence layered WAF; least-privilege roles; secrets out of Git; keep Stripe in full-redirect mode to preserve PCI SAQ-A; verify PCI-DSS 4.0.1 script-integrity/ASV/MFA obligations with Stripe and the acquirer.
- **Rationale**: Minimizes PCI scope and account-takeover risk with free tooling.
- **Alternatives Considered**: Embedded Stripe Elements (raises PCI scope to SAQ A-EP); SMS 2FA (SIM-swap risk).
- **Tradeoffs**: Redirect checkout is slightly less seamless than embedded fields.
- **Consequences**: Lowest compliance burden; one open verification item with the acquirer.

## Risks, Assumptions, Constraints, and Open Questions

### Risks

- Printify-for-WooCommerce plugin fragility (~2.8/5) breaking checkout/publishing on update — highest-likelihood incident; mitigated by DDR-005 staging gate.
- Order loss between backups, especially on a staging→prod overwrite or restore — mitigated by Stripe reconciliation (DDR-003).
- IONOS renewal price shock — mitigated by renewal reminder; Hostinger/Cloudways fallback.
- No Cloudflare edge layer — DDoS/WAF leans on IONOS + Wordfence; revisit if attacked.
- PCI SAQ-A scope creep under PCI-DSS 4.0.1 (script integrity / ASV / MFA) — open verification item.
- Single operator = single point of failure (illness/vacation raises MTTR).

### Assumptions

- Low order volume initially → 24h RPO and ~4h RTO are acceptable; revisit as volume grows.
- The owner can perform a documented restore in ~4h with the runbook in hand.
- The Stripe dashboard is authoritative for captured payments and is reconciled after any restore.
- Free tiers (UptimeRobot, Wordfence, GitHub, UpdraftPlus) remain sufficient and free in 2026.

### Constraints

- No redundancy/HA on managed hosting → 99.5–99.9% realistic, not four-nines.
- Host staging "push to live" is a full overwrite, not a selective merge.
- UpdraftPlus Free is schedule-based, not real-time.
- Stripe must remain in hosted/redirect mode to preserve SAQ-A.
- New IONOS plan + luburta.org provisioned before the prior IONOS plan lapses (~2026-07-01).

### Open Questions

- Exact PCI-DSS 4.0.1 obligations (script-integrity monitoring, ASV scans, MFA) for a pure Stripe-redirect SAQ-A store — confirm with Stripe and the acquirer.
- Which IONOS Managed WordPress tier supports WooCommerce, plugin installs, and SFTP/file access — verify before ordering.
- Whether to add UpdraftPlus Premium incremental / more-frequent DB backups once order volume rises.
- Whether to add SMS/push alerting for checkout-down beyond email.
