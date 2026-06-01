# Luburta — Store Settings Reference

Canonical configuration values to apply when provisioning and configuring the WordPress + WooCommerce platform (epic E001). Apply identically on production and staging unless noted.

## Identity

| Setting | Value |
|---|---|
| Domain | **luburta.com** |
| Production URL | https://luburta.com |
| Staging URL | https://staging.luburta.com (or host-provided staging subdomain) |
| Brand | Luburta |

## Platform

| Setting | Value | Requirement |
|---|---|---|
| Host | Hostinger managed WordPress (Cloudways fallback) | TR-001 |
| PHP version | 8.2+ (both environments) | TR-011 |
| WordPress | current supported release (6.x or later) | TR-005 |
| Edge | Cloudflare (DNS, TLS, CDN, managed WordPress ruleset) | TR-003 |
| TLS | publicly-trusted, unexpired, TLS 1.2+ | TR-002 |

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

## Deadline

New domain (luburta.com) must resolve to the new host **before the IONOS plan lapses (~2026-07-01)**.

> Note: if the canonical domain changes from luburta.com, update this file and `README.md` before provisioning.
