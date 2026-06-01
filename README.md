# Luburta

Brand-owned print-on-demand store selling Luburta's edgy/political-humor designs on apparel and accessories, fulfilled via Printify. Built configuration-first on managed WordPress + WooCommerce.

- **Domain**: luburta.com
- **Stack**: WordPress + WooCommerce + Astra (child theme), Printify, Stripe, Cloudflare. See [specs/sad.md](specs/sad.md).
- **Governance**: [project-instructions.md](project-instructions.md)

## Repository layout

This repo holds **only custom code and project artifacts** — never WordPress core, plugins, uploads, or secrets (those are host-managed; see `.gitignore`).

```
/src
  themes/luburta-child/   # Astra child theme — all presentation customization
  snippets/               # file-based Code Snippets (version-controlled)
  config/                 # store settings reference (settings.md)
/docs/runbooks/           # operational + provisioning runbooks
/specs/                   # SDD artifacts (PRD, SAD, DOD, project plan, features)
composer.json, phpcs.xml  # PHPCS + WordPress Coding Standards tooling
```

## How `/src` maps to the live site

`/src/themes/luburta-child/` is deployed as the active WordPress theme; `/src/snippets/*.php` are loaded by the Code Snippets plugin in **file-based mode**. Promote changes staging → production (code/config only — never order/customer tables). Full deploy process: epic E012.

## Provisioning

The platform (host, domain, Cloudflare, WordPress/WooCommerce install) is provisioned per [docs/runbooks/e001-provisioning.md](docs/runbooks/e001-provisioning.md). Those steps require external accounts (registrar, Hostinger, Cloudflare) and are performed by the operator.
