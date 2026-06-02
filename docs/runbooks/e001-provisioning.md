# Runbook — E001 Store Platform Foundation Provisioning

Operator-executed steps for the **external / account-bound** tasks of epic E001 (the parts an automated agent can't do: IONOS account, plan, domain, and on-host WordPress configuration). Host: **IONOS Managed WordPress** (ADR-0006). Domain: **luburta.org**. No Cloudflare — IONOS provides SSL/CDN. Do these in order. **Deadline: stand up the new IONOS plan + luburta.org before the prior IONOS plan lapses (~2026-07-01)** to avoid a gap.

Settings to apply are in [`/src/config/settings.md`](../../src/config/settings.md).

## Prerequisites you provide
- An IONOS account
- Payment method for the IONOS plan + domain

---

## Phase 1 — Local tooling (developer machine) — *covers T003, T021*
The repo already contains `/src`, `.gitignore`, `composer.json`, and `phpcs.xml`.
1. Install **PHP 8.2+** and **Composer** locally.
2. From the repo root: `composer install` (installs PHPCS + WordPress Coding Standards). *(T003)*
3. Run lint: `composer lint` (PHPCS over `/src`). Fix any violations. *(T021)*

## Phase 2 — IONOS plan + domain — *T004, T007*
1. **T004** — In IONOS, register/confirm the domain **luburta.org**.
2. **T007** — Order an IONOS **Managed WordPress** plan on a **WooCommerce-capable tier**. Before paying, verify it allows: WooCommerce, plugin/theme installs, SFTP/file access, PHP 8.2+, and ideally staging + daily backups (see settings.md). Record the **intro + renewal price** in settings.md.

## Phase 3 — Domain, TLS, environments — *T003-side, T005, T006, T008, T009, T010*
1. **T005 / T010** — Point **luburta.org** at the IONOS Managed WordPress site; enable the **IONOS-managed SSL certificate** and CDN. (No Cloudflare; IONOS provides DNS/TLS/CDN.)
2. **T006** — Confirm DNS: `nslookup luburta.org` resolves to the IONOS site. Do this **with margin before 2026-07-01**.
3. **T008** — Create/enable the **staging** environment (IONOS one-click clone, if the tier provides it).
4. **T009** — Set **PHP 8.2+** on production (and staging).
5. **T010 (verify)** — Confirm **valid HTTPS** (publicly-trusted, unexpired, TLS 1.2+) serves luburta.org and staging. *(Verifies SC-001/SC-002.)*

## Phase 4 — WordPress + WooCommerce — *T011, T012, T013, T014*
1. **T011** — Ensure WordPress (current supported release, 6.x+) is installed on both environments.
2. **T012** — Install + activate **WooCommerce** on both.
3. **T013** — Set WooCommerce base settings: **USD currency, US base/selling location**.
4. **T014** — Install the **Astra** parent theme on both.

## Phase 5 — Deploy custom code — *T016, T017, T019*
1. **T016** — Upload `/src/themes/luburta-child/` to `wp-content/themes/luburta-child/` (SFTP) and **activate** it (after Astra parent is present).
2. **T017** — Install the **Code Snippets** plugin; enable **file-based mode** pointing at the deployed `/src/snippets/` (AD-001).
3. **T019** — Confirm `luburta-bootstrap.php` loads (view page source for `<!-- luburta-bootstrap snippet loaded -->`). *(Verifies SC-006.)*

## Phase 6 — Staging protection + validation — *T020, T022, T023, T024*
1. **T020** — Protect staging: add `noindex` (X-Robots-Tag/robots) AND basic auth or IP allowlist; ensure staging cannot place a real charged order (AD-002, TR-012). *(Verifies SC-008.)*
2. **T022** — Smoke-test SC-001/002/003: prod + staging reachable over valid HTTPS (IONOS SSL); luburta.org resolves to the IONOS site.
3. **T023** — Smoke-test SC-004/005: create a sample WooCommerce product (USD, US base location); confirm the `luburta-child` theme renders the storefront shell.
4. **T024** — Smoke-test SC-006/007/008: `/src` theme + snippet load; a staging preview change is NOT reflected on production; staging is noindex/auth and cannot place a real order.

---

## Done criteria (E001)
All success criteria SC-001…SC-008 pass; `/src` deployed; staging protected; **luburta.org** live on IONOS with valid TLS before the prior IONOS plan lapses. Then mark the remaining tasks complete in `specs/00001-store-platform-foundation/tasks.md` and run `/sddp-qc`.
