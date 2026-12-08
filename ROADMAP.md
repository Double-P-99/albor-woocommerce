# ALBOR roadmap

ALBOR is a foundation for bespoke WooCommerce storefronts: **Base** (neutral parent theme), **Client** (child theme per client, separate repo), and an optional **Core** plugin when a real feature needs one. Each phase needs explicit approval before it starts.

| Phase | Scope | Status |
|---|---|---|
| 0 | Foundation | **Done** (PR #1, CI green) |
| 1 | Design system and global storefront (Base) | **Delivered, pending owner review** — approved 2026-12-06 |
| 2 | Product discovery | — |
| 3 | Product experience | — |
| 4 | Cart and checkout | — |
| 5 | Merchant experience | — |
| 6 | Production readiness, 1.0.0 | — |

## Phase 0 — Foundation (revised acceptance criteria)

| # | Criterion | Status |
|---|---|---|
| 1 | Repository structure: `theme/`, `examples/albor-client-starter/`, `scripts/`, `docs/`, `tests/` | ✅ |
| 2 | Agent definitions in `.claude/agents/` with file ownership | ✅ |
| 3 | Development, architecture, contract and ADR docs | ✅ |
| 4 | Docker environment starts (`npm run env:start`) | ✅ verified on Windows 11 + Docker Desktop |
| 5 | WordPress loads locally | ✅ |
| 6 | WooCommerce installed and active | ✅ 11.3.1 |
| 7 | ALBOR Base recognised and active as a block theme | ✅ |
| 8 | Site Editor opens | ✅ automated test (asserts the ALBOR header renders in the canvas) |
| 9 | Homepage renders | ✅ automated + visual check at 375/1440 |
| 10 | Demo products available (simple, variable, sale, out-of-stock, categories, pages) | ✅ idempotent, guard verified |
| 11 | Product pages render with WooCommerce defaults | ✅ |
| 12 | Child theme demonstrates inheritance, tokens, typography, palette, homepage override, header override, stylesheet, pattern | ✅ |
| 13 | Same parent supports a significantly different design without parent changes | ✅ visual check + E2E asserts |
| 14 | Parent/child regression tests execute and pass | ✅ (current parent × current starter only) |
| 15 | Smoke tests execute and pass | ✅ |
| 16 | No unexpected PHP errors | ✅ `test:e2e` fails on any PHP error logged during the run (proven by injecting a warning). Zero logged across both themes. |
| 17 | Both theme ZIPs build independently with correct root | ✅ verified entries |
| 18 | Known issues documented | ✅ see below |
| 19 | CI configured | ✅ executed on GitHub: lint, e2e and package green |

### Known issues and limitations (updated in Phase 1)

An independent QA pass (separate agent, executed checks) found no blockers. Its majors (a CI JSON check that could pass falsely, and an e2e PHP-error check that could not fail) and five minors are fixed. Remaining minors are listed below.


- **Windows performance:** about 5–6 s per uncached page on a Windows-filesystem checkout. Playwright runs with 2 workers and a 60 s timeout because of this. The fix (WSL2 checkout) is documented but not verified.
- **CI:** runs on GitHub (lint, e2e, package); green on PR #1.
- **Declared but untested:** WP 7.0, PHP 8.1/8.2. Only WP 7.1.5 + PHP 8.3 were tested.
- **ZIP install not exercised.** The ZIP structure is verified, but the ZIPs have not been installed through wp-admin's uploader on a clean site.
- **Accessibility:** focus styles, landmarks, skip link (core) and reduced motion are in place. The axe WCAG A/AA scan runs in E2E for both themes (ADR 0009). No Lighthouse or manual screen-reader audit yet.
- **Starter hero:** leaves an empty colour block on mobile (placeholder for an image). There is a ~24px gap above the starter hero.
- **wp-env quirks:** config changes drop uploads (seed repairs this); an intermittent "Environment not initialized" message appears right after restart.
- **Theme activation after `wp-env reset`:** the first `wp theme activate` after a fresh install exits 0 but does not take effect (reproduced twice). This is probably WooCommerce's first-load installer, but unproven. Mitigated: `demo:init` re-activates ALBOR and `test:e2e` activates themes explicitly.
- **Fresh-install log noise (upstream):** WP-CLI activating WooCommerce on an empty DB logs a `wp_woocommerce_attribute_taxonomies` DB error and a `woocommerce` early-textdomain notice. These are not from ALBOR. `test:e2e` checks only log lines written during its own run. WP-CLI also hit a 128 MB memory fatal after reset; fixed with `WP_MEMORY_LIMIT=512M` in the dev env.
- **Translations:** POT files generated; no Spanish `.po`/`.mo` yet (Phase 5).
- **QA minors not fixed:** (a) translated strings inside block-comment JSON in header/footer patterns could break if a translation contains a backslash (low risk); (b) PHPCS accepts both text domains in every file instead of per directory; (c) locally the whole repo is browsable under `/wp-content/albor-dev/` (local only, never deployed); (d) core search block: before JS loads, the collapsed header search input is focusable while `aria-hidden` (WordPress core behaviour, not yet worked around).
- **npm audit:** 14 advisories in dev-only transitive dependencies of wp-env (ADR 0008).

## Phase 1 — Design system and global storefront (approved 2026-12-06, in progress)

1. Typography decision: choose and bundle one OFL typeface locally, or confirm system stacks. Fluid type scale review.
2. Header: announcement bar part, mobile header layout (fix wrap and icon alignment), accessible dropdown navigation, logo support, sticky option as a block style.
3. Footer: multi-column pattern, social links, newsletter integration point (markup only, no provider).
4. Homepage patterns: image banner, image with text, rich text, multicolumn, collection list.
5. Style variations: 1–2 `styles/*.json` to prove the token contract within Base.
6. Contract: document the new tokens, class names and patterns; bump the contract version.
7. Quality: add an axe accessibility check to E2E, viewports 768/1024, stylelint for CSS.
8. Client starter: extend it to cover every new extension point so it keeps working as the regression fixture.

### Phase 1 acceptance criteria

| # | Criterion | Status |
|---|---|---|
| 1 | Typeface decided and bundled locally, fluid scale reviewed | ✅ Instrument Sans (OFL, local woff2); fluid 375–1440px; asserted in E2E (`@base` font loaded, `@child` font dropped) |
| 2 | Announcement bar, logo support, mobile header without wrap, accessible dropdowns, sticky block style | ✅ E2E: site title on one line at 375/768/1024/1440 (both themes); keyboard dropdown (Enter opens, Tab enters, Escape closes and returns focus) at 768/1024/1440; overlay palette at 375; sticky asserted on the starter |
| 3 | Footer: multi-column, social links, newsletter integration point (markup only) | ✅ visual check; links are placeholders (see below) |
| 4 | Homepage patterns: image banner, image with text, rich text, multicolumn, collection list | ✅ all five registered; Base front page uses three (collection list, image banner, multicolumn), the starter reuses `albor/collection-list`; `albor/image-text` and `albor/rich-text` are inserter-only and not rendered by any E2E page |
| 5 | 1–2 style variations prove the token contract | ✅ `ink`, `linen`; checked by the wave-1 agent, not covered by E2E |
| 6 | Contract documented and versioned | ✅ contract 0.2, Base 0.2.0, starter 0.2.0, CHANGELOG |
| 7 | axe in E2E, viewports 768/1024, stylelint | ✅ ADR 0009; CI updated (not yet run on GitHub for this branch) |
| 8 | Client starter exercises every new extension point | ✅ announcement bar, `albor-sticky`, `albor-announcement` override, `albor/collection-list`, own text domain; overlay colours and 375px title wrap fixed |
| 9 | Lint, E2E (both themes), no PHP errors, ZIPs build | ✅ 2026-12-07 local run: lint clean (PHPCS 16/16, stylelint); `test:e2e` albor 35 passed / 5 skipped, starter 35 passed / 5 skipped, no PHP errors; both ZIPs build (0.2.0). Visual check at 375/768/1024/1440 |

### Known issues and limitations (Phase 1)

- **Sticky header pins the announcement bar too.** `albor-sticky` makes the whole header template part sticky, so the announcement bar stays on screen and costs vertical space on mobile.
- **Logo and title both show** once a site logo is set (header and footer). Merchants remove one in the Site Editor; no automatic switch.
- **Footer links are placeholders:** social links point to the networks' home pages and the newsletter button to `#` until the merchant edits them.
- **No italic font file:** Instrument Sans ships upright only, so browsers synthesize italics.
- **Mini-cart drawer fix copies WooCommerce's 0.3s timing.** If WooCommerce changes its slide-out duration, the `visibility` delay in `albor.css` must follow.
- **Disabled-button fix covers only `.wp-element-button`** (`.woocommerce .button.wp-element-button`). Other disabled buttons keep WooCommerce's opacity dimming.
- **stylelint 18 / Node floor:** pinned to stylelint 17 because 18 needs Node `^22.22.2` and the repo allows `>=22.13` (ADR 0009). Decision on bumping the Node floor is pending with the owner.
- **Style variations untested in E2E**, and with a child active WordPress also offers Base's Ink/Linen variations, which would replace the child's contract colours if a merchant picks one.
