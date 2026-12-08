# ALBOR — Claude Code project instructions

This file is authoritative for Claude Code in this repository. `AGENTS.md` points here; keep them consistent.

## What this is

ALBOR is a foundation for bespoke, premium WooCommerce storefronts (GPL-2.0-or-later). Three layers (ADR 0001):

- **ALBOR Base** — `theme/`, slug `albor`, text domain `albor`. Neutral, brand-agnostic, independently installable block theme.
- **ALBOR Client** — one child theme per client in its **own repository**. `examples/albor-client-starter/` is the reference and the regression fixture.
- **ALBOR Core** — optional plugin. **Do not create it** unless a concrete feature needs logic or data that must survive a theme switch, and an ADR names that feature.

Shopify Dawn is a visual/functional reference only: never copy, port or translate its code, CSS, Liquid, assets or docs.
**Client-specific code, names, assets or branding never go into `theme/`.** If a client needs something Base cannot support, add a generic extension point to Base (with a contract entry) instead.

## Current phase

Phase 1 (design system and global storefront) was approved by the owner on 2026-12-06 and is in progress on branch `phase-1-design-system`. **Do not start Phase 2 without explicit approval.**
See `ROADMAP.md`.

## Layout

- `theme/` — ALBOR Base. Ships as `dist/albor-<v>.zip`. Production code only.
- `examples/albor-client-starter/` — reference child theme. Ships separately. Must keep working with every Base change.
- `scripts/` — dev tooling (demo init, packaging). Never shipped.
- `tests/e2e/` — Playwright tests.
- `docs/architecture/customization-contract.md` — the public API of Base for child themes. Changing anything in it is a SemVer-relevant change (ADR 0006).
- `docs/decisions/` — ADRs. Read them before changing architecture; add one when you change it.
- `.claude/agents/` — specialist agent definitions.

## Hard rules

- Native WordPress/WooCommerce first. No Elementor, Divi, ACF, Bootstrap, Tailwind, jQuery, or frontend frameworks (React only for Gutenberg blocks, with an ADR).
- No custom checkout, cart state, payment, order, inventory or auth logic. Use WooCommerce blocks/APIs.
- Never invent WooCommerce block names, hooks or APIs — verify against the installed plugin
  (`npm run wp -- eval "print_r(array_keys(WP_Block_Type_Registry::get_instance()->get_all_registered()));"`).
- `theme.json` is the source of design tokens. CSS in `theme/assets/css/` only for what theme.json cannot express.
- Customer-facing strings must be translatable (`albor` domain). Block templates (`.html`) cannot hold translatable text:
  put text in a PHP pattern under `theme/patterns/` and reference it with `<!-- wp:pattern {"slug":"albor/..."} /-->`.
- Escape output, sanitize input, check capabilities and nonces. No new public endpoints without an ADR.
- No remote fonts, CDNs or tracking scripts by default.
- Base assets load from the parent directory (`get_parent_theme_file_uri`). Children depend on the `albor` style handle.
- No custom template engine, page builder or theme-options framework. Merchants edit through the Site Editor.
- Never hardcode currency, tax or country values.
- Do not report a test as passing unless it was executed and passed. Paste real output.
- Do not commit, push, publish or deploy without the owner's explicit request.

## Commands

```sh
npm install                 # once
npm run env:start           # boot WordPress + WooCommerce (Docker), activates albor
npm run demo:init           # seed synthetic demo store (local env only, idempotent)
npm run test:e2e            # Playwright, run against albor then albor-client-starter (restores albor)
npm run lint                # PHPCS (WordPress Coding Standards) inside the wp-env container
npm run package             # dist/albor-<v>.zip + dist/albor-client-starter-<v>.zip
npm run env:logs            # tail logs/debug.log (PHP errors; test:e2e fails on new ones)
npm run wp -- <args>        # WP-CLI
npm run env:stop
```

Local URLs: storefront http://localhost:8888, admin http://localhost:8888/wp-admin (`admin` / `password`, local only).

## Definition of done for any change

1. `npm run lint` clean.
2. `npm run test:e2e` passes for **both** parent and child (actually executed).
3. `npm run env:logs` shows no new PHP notices/warnings/fatals from `albor`.
4. Checked at 375 / 768 / 1024 / 1440 px when the change is visual.
5. ADR added if an architectural decision was made; contract doc + CHANGELOG updated if the contract changed.
