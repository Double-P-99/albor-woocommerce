# Architecture overview

```
┌────────────────────────────────────────────────────────────┐
│ ALBOR Client (child theme, one repo per client)            │
│ tokens · templates · parts · patterns · CSS/JS · assets    │
├────────────────────────────────────────────────────────────┤
│ ALBOR Base (theme/, slug "albor")                          │
│ theme.json tokens · patterns · parts · WC styling · hooks  │
├────────────────────────────────────────────────────────────┤
│ ALBOR Core (optional plugin) — not created; see ADR 0001   │
├────────────────────────────────────────────────────────────┤
│ WooCommerce blocks + APIs (cart, checkout, orders, stock)  │
│ WordPress block theme engine, Site Editor, theme.json      │
└────────────────────────────────────────────────────────────┘
```

## Layers

- **WordPress + WooCommerce** own all commerce behaviour. ALBOR never re-implements cart, checkout, payments, orders, inventory or auth.
- **ALBOR Base** is presentation plus documented extension points. It is neutral, installable on its own, and gives a functional default storefront. Contract: [customization-contract.md](customization-contract.md).
- **ALBOR Client** is a child theme. It can replace anything Base provides using native WordPress inheritance. It never requires changes to Base. If a client needs something Base can't support, the fix is a new generic extension point in Base, never client code in Base.
- **ALBOR Core** is introduced only when a feature needs data or logic that must survive a theme switch.

## Repository (this repo = foundation)

```
theme/                          ALBOR Base, ships as dist/albor-<v>.zip
examples/albor-client-starter/  reference child, ships as dist/albor-client-starter-<v>.zip
scripts/                        demo-init.php, package.mjs, e2e.mjs (never shipped)
tests/e2e/                      Playwright; runs against Base and the starter
docs/                           architecture, decisions (ADRs), development
.claude/agents/                 specialist agent definitions
```

Production client projects live in their own repositories. They contain only the child theme (plus client-specific tooling) and install a pinned Base version.

## Production footprint

A store needs only the theme ZIP(s) and WooCommerce. No Node.js, Docker, Composer or build step runs on production. Everything under `scripts/`, `tests/`, `node_modules/`, `vendor/` and the dotfiles stays in the repo.

## Rendering flow (Phase 0)

1. WordPress resolves the template: child file → parent file → WooCommerce's block template (for product, shop, cart and checkout).
2. Templates reference parts. Parts reference patterns, which hold the translatable text.
3. Styles come from merged theme.json (core → Base → child → database Global Styles), then `albor.css`, then the child's CSS.
