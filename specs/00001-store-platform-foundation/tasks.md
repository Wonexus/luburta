---
description: "Task list for E001 Store Platform Foundation"
---

# Tasks: Store Platform Foundation

**Input**: Design documents from `specs/00001-store-platform-foundation/`
**Prerequisites**: `plan.md` (required), `spec.md` (required)

**Tests**: Not requested. Testing policy is staging smoke-tests + Stripe test-mode + PHPCS/WPCS lint (config-first, no TDD, no coverage target). Validation tasks (lint + staging smoke verification) replace failing-test-first tasks.

**Organization**: Technical spec — grouped by objective (`OBJ#`) with `{TR-###}` requirement tags. Most tasks are configuration/provisioning actions on external systems (host control panel, Cloudflare dashboard, registrar, WooCommerce settings); only the child theme and snippets are code under `/src`.

## Project Mode

`Greenfield` — provisions a managed WordPress host and SaaS (Hostinger, Cloudflare, registrar) and scaffolds a new `/src` repo. Setup phase is warranted for repo scaffolding and PHPCS tooling.

## Epic / Capability Map *(OPTIONAL)*

- `[OBJ1]` → Managed hosting, environments, and edge (host prod+staging, domain, Cloudflare DNS/TLS/CDN)
- `[OBJ2]` → WordPress + WooCommerce platform (core install, US base settings, Astra child theme)
- `[OBJ3]` → Source structure and custom-code layout (`/src` child theme + file-based snippets)

## Notes

- Single-WordPress-site shared-resource constraint: tasks mutating the same site/config are sequential (not `[P]`). Provisioning/external-config tasks on distinct systems (registrar vs Cloudflare vs repo) may be `[P]`.
- No `data-model.md` / `contracts/` and the Requirement Coverage Map names file paths but not symbols → no `→ exports:` / `← T###:` annotations are emitted.
- Order-sensitive HINTs are encoded as `after:T###` cross-phase edges: domain+DNS before host cutover (HINT-001); PHP 8.2+ before WooCommerce (HINT-002); file-based snippets mode (HINT-004); staging protection before content goes live (HINT-005).

## Phase 1: Setup (Repository / Workspace Delta)

- [X] T001 Initialize Git repository at repo root and scaffold the `/src` tree (`/src/themes/`, `/src/snippets/`, `/src/config/`) with `README.md`
- [X] T002 Add `.gitignore` excluding `wp-config.php`, secrets/credentials, WordPress core, plugins, and `uploads/` so only `/src` is versioned
- [ ] T003 [P] Add PHPCS + WordPress Coding Standards dev tooling via `composer require --dev wp-coding-standards/wpcs phpcsstandards/phpcsutils` and commit `composer.json`/`phpcs.xml`

---

## Phase 2: Managed hosting, environments, and edge (Priority: P1) 🎯 MVP

- [ ] T004 [P] [OBJ1] {TR-004} Register the new domain at the registrar and record it in `/src/config/settings.md`
- [ ] T005 [OBJ1] {TR-003} Create the Cloudflare zone for the domain and enable DNS/TLS/CDN with the managed WordPress ruleset, in the Cloudflare dashboard after:T004
- [ ] T006 [OBJ1] {TR-004} Delegate the domain nameservers at the registrar to Cloudflare and verify resolution well before 2026-07-01 after:T005 [COMPLETES TR-004]
- [ ] T007 [P] [OBJ1] {TR-001} Provision the Hostinger managed WordPress production environment in the host control panel
- [ ] T008 [OBJ1] {TR-010} Create the staging environment as a one-click clone of production in the host control panel after:T007
- [ ] T009 [OBJ1] {TR-011} Set the PHP runtime to 8.2+ on both production and staging in the host control panel after:T008
- [ ] T010 [OBJ1] {TR-002} Point Cloudflare DNS records to the host origin and confirm valid HTTPS/TLS serves production and staging after:T006,T009 [COMPLETES TR-002]

---

## Phase 3: WordPress and WooCommerce platform (Priority: P1)

- [ ] T011 [OBJ2] {TR-005} Verify/install WordPress (current supported release, 6.x or later) core on production and staging via the host panel after:T009
- [ ] T012 [OBJ2] {TR-005} Install and activate WooCommerce on production and staging via WordPress admin after:T011 [COMPLETES TR-005]
- [ ] T013 [OBJ2] {TR-006} Configure WooCommerce base settings (USD currency, US base/selling location) in WooCommerce settings after:T012 [COMPLETES TR-006]
- [ ] T014 [P] [OBJ2] {TR-007} Install the Astra parent theme on production and staging via WordPress admin after:T011

---

## Phase 4: Source structure and custom-code layout (Priority: P1)

- [X] T015 [P] [OBJ3] {TR-007,TR-008} Author the Astra child theme (`style.css`, `functions.php`, `screenshot.png`) in `/src/themes/luburta-child/` and commit it
- [ ] T016 [OBJ3] {TR-007} Upload and activate the `luburta-child` theme on production and staging via WordPress admin after:T014,T015 [COMPLETES TR-007]
- [ ] T017 [OBJ3] {TR-009} Install the Code Snippets plugin and enable file-based mode pointing at `/src/snippets/` (AD-001) after:T012
- [X] T018 [P] [OBJ3] {TR-008,TR-009} Add a benign observable file-based snippet in `/src/snippets/luburta-bootstrap.php` and commit it under `/src` [COMPLETES TR-009]
- [ ] T019 [OBJ3] {TR-008} Load the committed snippet on production and staging via Code Snippets file-based mode and confirm execution after:T017,T018 [COMPLETES TR-008]

---

## Phase 5: Staging protection & validation (Cross-Cutting)

- [ ] T020 [OBJ1] {TR-012} Protect staging with robots noindex plus basic auth or IP allowlist (AD-002) in the host/staging config before content goes live after:T008 [COMPLETES TR-012]
- [ ] T021 [P] Run PHPCS/WPCS lint over `/src` (child theme + snippets) and fix reported violations after:T015,T018
- [ ] T022 Staging smoke-test SC-001/SC-002/SC-003: prod + staging reachable over valid HTTPS, Cloudflare headers/managed ruleset active, domain resolves to new host after:T010,T006
- [ ] T023 Smoke-test SC-004/SC-005: save a sample WooCommerce product (USD, US base location) and confirm the Astra child theme renders the storefront shell after:T013,T016
- [ ] T024 Smoke-test SC-006/SC-007/SC-008: /src theme + snippet load, staging preview not reflected on prod, staging noindex/auth and cannot place a real order after:T019,T020

---

## Dependencies

Setup (Phase 1) → OBJ1 (Phase 2) → OBJ2 (Phase 3) → OBJ3 (Phase 4) → Staging protection & validation (Phase 5)

- HINT-001: T004→T005→T006 (domain + Cloudflare DNS early, before the 2026-07-01 IONOS lapse) precede host cutover at T010.
- HINT-002: T009 (PHP 8.2+) precedes WooCommerce install at T012.
- HINT-003: T002 `.gitignore` excludes secrets/wp-config/core before any commit.
- HINT-004/AD-001: T017 enables Code Snippets file-based mode before T019 loads the snippet.
- HINT-005/AD-002/TR-012: T020 protects staging before validation and before content goes live.
- Tasks marked `[P]` run in parallel within their phase; none `[P]`-batched with a task they reference via `after:T###`.

## Requirement Coverage

| Req | Tasks |
|-----|-------|
| TR-001 | T007 |
| TR-002 | T010 |
| TR-003 | T005 |
| TR-004 | T004, T006 |
| TR-005 | T011, T012 |
| TR-006 | T013 |
| TR-007 | T014, T015, T016 |
| TR-008 | T015, T018, T019 |
| TR-009 | T017, T018 |
| TR-010 | T008 |
| TR-011 | T009 |
| TR-012 | T020 |

| Success Criterion | Verification Task |
|-------------------|-------------------|
| SC-001, SC-002, SC-003 | T022 |
| SC-004, SC-005 | T023 |
| SC-006, SC-007, SC-008 | T024 |
