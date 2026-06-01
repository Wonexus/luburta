# Runbook — E001 Store Platform Foundation Provisioning

Operator-executed steps for the **external / account-bound** tasks of epic E001 (the parts an automated agent cannot do: registrar, Hostinger, Cloudflare, and on-host WordPress configuration). Domain: **luburta.com**. Do these in order. **Deadline: luburta.com must resolve to the new host before the IONOS plan lapses (~2026-07-01).**

Settings to apply are in [`/src/config/settings.md`](../../src/config/settings.md).

## Prerequisites you provide
- Registrar account holding (or able to register) **luburta.com**
- Hostinger account (Cloud Startup tier recommended for WooCommerce; Cloudways is the fallback)
- Cloudflare account (free plan)

---

## Phase 1 — Local tooling (developer machine) — *covers T003, T021*
The repo already contains `/src`, `.gitignore`, `composer.json`, and `phpcs.xml`.
1. Install **PHP 8.2+** and **Composer** locally.
2. From the repo root: `composer install` (installs PHPCS + WordPress Coding Standards). *(T003)*
3. Run lint: `composer lint` (PHPCS over `/src`). Fix any violations. *(T021)*

## Phase 2 — Domain + Cloudflare edge — *T004, T005, T006*
1. **T004** — Register/confirm **luburta.com** at the registrar.
2. **T005** — In Cloudflare, add `luburta.com` as a zone; enable proxied DNS, TLS (Full/Strict), CDN, and the **managed WordPress ruleset**.
3. **T006** — At the registrar, set the domain's nameservers to the Cloudflare-provided pair. Verify resolution (`dig luburta.com NS`) **well before 2026-07-01**.

## Phase 3 — Host + environments — *T007, T008, T009*
1. **T007** — Provision the Hostinger managed WordPress **production** environment.
2. **T008** — Create **staging** as a one-click clone of production.
3. **T009** — Set the **PHP runtime to 8.2+** on BOTH production and staging.

## Phase 4 — DNS cutover + TLS — *T010*
1. **T010** — Point Cloudflare DNS records (A/CNAME) at the Hostinger origin. Confirm **valid HTTPS** (publicly-trusted, unexpired, TLS 1.2+) serves both production and staging. *(Verifies SC-001/SC-002.)*

## Phase 5 — WordPress + WooCommerce — *T011, T012, T013, T014*
1. **T011** — Ensure WordPress (current supported release, 6.x+) is installed on both environments.
2. **T012** — Install + activate **WooCommerce** on both.
3. **T013** — Set WooCommerce base settings: **USD currency, US base/selling location**.
4. **T014** — Install the **Astra** parent theme on both.

## Phase 6 — Deploy custom code — *T016, T017, T019*
1. **T016** — Upload `/src/themes/luburta-child/` to `wp-content/themes/luburta-child/` and **activate** it (after Astra parent is present).
2. **T017** — Install the **Code Snippets** plugin; enable **file-based mode** pointing at the deployed `/src/snippets/` (AD-001).
3. **T019** — Confirm `luburta-bootstrap.php` loads (view page source for `<!-- luburta-bootstrap snippet loaded -->`). *(Verifies SC-006.)*

## Phase 7 — Staging protection + validation — *T020, T022, T023, T024*
1. **T020** — Protect staging: add `noindex` (X-Robots-Tag/robots) AND basic auth or IP allowlist; ensure staging cannot place a real charged order (AD-002, TR-012). *(Verifies SC-008.)*
2. **T022** — Smoke-test SC-001/002/003: prod + staging reachable over valid HTTPS; Cloudflare headers/ruleset active; luburta.com resolves to the new host.
3. **T023** — Smoke-test SC-004/005: create a sample WooCommerce product (USD, US base location); confirm the `luburta-child` theme renders the storefront shell.
4. **T024** — Smoke-test SC-006/007/008: `/src` theme + snippet load; a staging preview change is NOT reflected on production; staging is noindex/auth and cannot place a real order.

---

## Done criteria (E001)
All success criteria SC-001…SC-008 pass; `/src` deployed; staging protected; luburta.com live on the new host with valid TLS before 2026-07-01. Then mark the remaining tasks complete in `specs/00001-store-platform-foundation/tasks.md` and run `/sddp-qc`.
