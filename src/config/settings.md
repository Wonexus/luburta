# Luburta — Store Settings Reference

Canonical configuration values to apply when provisioning and configuring the WordPress + WooCommerce platform (epic E001). Apply identically on production and staging unless noted. Host decision: see ADR-0006 (IONOS Managed WordPress).

## Identity

| Setting | Value |
|---|---|
| Domain | **luburta.org** |
| Production URL | https://luburta.org |
| Staging URL | IONOS-provided staging subdomain (or `staging.luburta.org`) |
| Brand | Luburta |

## Platform

| Setting | Value | Requirement |
|---|---|---|
| Host | **IONOS Managed WordPress** (WooCommerce-capable tier); Hostinger/Cloudways fallback | TR-001, ADR-0006 |
| PHP version | 8.2+ (both environments) | TR-011 |
| WordPress | current supported release (6.x or later) | TR-005 |
| Edge / SSL / CDN | **IONOS-managed** SSL + CDN (DNS at IONOS) — no Cloudflare | TR-003 |
| TLS | publicly-trusted, unexpired, TLS 1.2+ | TR-002 |
| App-layer WAF | Wordfence | DDR-006 |

## WooCommerce base settings

| Setting | Value | Requirement |
|---|---|---|
| Currency | USD ($) | TR-006 |
| Base/selling location | United States | TR-006 |
| Selling locations | United States (primary) | per PRD (US-primary) |

## Theme & custom code

| Item | Value | Requirement |
|---|---|---|
| Parent theme | Astra | TR-007 |
| Active theme | `luburta-child` (from `/src/themes/luburta-child/`) | TR-007, TR-008 |
| Snippets | Code Snippets plugin, **file-based mode** → `/src/snippets/` | TR-009, AD-001 |

## Staging protection (TR-012, AD-002)

- `X-Robots-Tag: noindex` (or robots noindex) on all staging responses, AND
- HTTP basic auth or IP allowlist in front of staging, AND
- staging must not be able to complete a real (charged) order.

## IONOS Managed WordPress — verify before ordering (open question)

The chosen Managed WordPress tier must allow: **WooCommerce**, **plugin + theme installs** (WooCommerce, Astra, Code Snippets, Rank Math, Wordfence), **SFTP/file access** (to deploy `/src`), **PHP 8.2+**, and ideally **staging + daily backups**. Bump tiers if the cheapest plan fails these.

## Cost

- Record the IONOS plan's **intro AND renewal** price here once ordered: `intro: $___/mo`, `renews: $___/mo`.
- Set a calendar reminder ~30 days before renewal (the renewal jump is the main cost risk).

## Deadline

Stand up the new IONOS plan + **luburta.org** before the **prior IONOS plan lapses (~2026-07-01)** to avoid a gap. (No cross-provider migration — everything stays within IONOS.)

> Note: if the canonical domain changes from luburta.org, update this file and `README.md` before provisioning.
