# ALBOR roadmap

ALBOR is a foundation for bespoke WooCommerce storefronts: **Base** (neutral parent theme), **Client** (child theme per client, separate repo), and an optional **Core** plugin when a real feature needs one. Each phase needs explicit approval before it starts.

| Phase | Scope | Status |
|---|---|---|
| 0 | Foundation | **Done, pending owner review** |
| 1 | Design system and global storefront (Base) | Not started — needs approval |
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
| 19 | CI configured | ⚠️ written, **not executed** (nothing pushed) |

### Known issues and limitations (Phase 0)

An independent QA pass (separate agent, executed checks) found no blockers. Its majors (a CI JSON check that could pass falsely, and an e2e PHP-error check that could not fail) and five minors are fixed. Remaining minors are listed below.


- **Windows performance:** about 5–6 s per uncached page on a Windows-filesystem checkout. Playwright runs with 2 workers and a 60 s timeout because of this. The fix (WSL2 checkout) is documented but not verified.
- **CI not run.** The workflow (lint, e2e, package) has never executed on GitHub.
- **Declared but untested:** WP 7.0, PHP 8.1/8.2. Only WP 7.1.5 + PHP 8.3 were tested.
- **ZIP install not exercised.** The ZIP structure is verified, but the ZIPs have not been installed through wp-admin's uploader on a clean site.
- **Accessibility:** focus styles, landmarks, skip link (core) and reduced motion are in place. No axe/Lighthouse audit has been run yet (Phase 6, sooner if wanted).
- **Header polish:** at 375px the search icon sits slightly high and the site title wraps to two lines. The starter's hero leaves an empty colour block on mobile (placeholder for an image). There is a ~24px gap above the starter hero.
- **wp-env quirks:** config changes drop uploads (seed repairs this); an intermittent "Environment not initialized" message appears right after restart.
- **Theme activation after `wp-env reset`:** the first `wp theme activate` after a fresh install exits 0 but does not take effect (reproduced twice). This is probably WooCommerce's first-load installer, but unproven. Mitigated: `demo:init` re-activates ALBOR and `test:e2e` activates themes explicitly.
- **Fresh-install log noise (upstream):** WP-CLI activating WooCommerce on an empty DB logs a `wp_woocommerce_attribute_taxonomies` DB error and a `woocommerce` early-textdomain notice. These are not from ALBOR. `test:e2e` checks only log lines written during its own run. WP-CLI also hit a 128 MB memory fatal after reset; fixed with `WP_MEMORY_LIMIT=512M` in the dev env.
- **Translations:** POT files generated; no Spanish `.po`/`.mo` yet (Phase 5).
- **QA minors not fixed:** (a) translated strings inside block-comment JSON in header/footer patterns could break if a translation contains a backslash (low risk); (b) PHPCS accepts both text domains in every file instead of per directory; (c) locally the whole repo is browsable under `/wp-content/albor-dev/` (local only, never deployed); (d) core search block: before JS loads, the collapsed header search input is focusable while `aria-hidden` (WordPress core behaviour, not yet worked around).
- **Not yet tested:** 768 and 1024 px viewports, axe audit.
- **npm audit:** 14 advisories in dev-only transitive dependencies of wp-env (ADR 0008).

## Phase 1 — Design system and global storefront (proposed, needs approval)

1. Typography decision: choose and bundle one OFL typeface locally, or confirm system stacks. Fluid type scale review.
2. Header: announcement bar part, mobile header layout (fix wrap and icon alignment), accessible dropdown navigation, logo support, sticky option as a block style.
3. Footer: multi-column pattern, social links, newsletter integration point (markup only, no provider).
4. Homepage patterns: image banner, image with text, rich text, multicolumn, collection list.
5. Style variations: 1–2 `styles/*.json` to prove the token contract within Base.
6. Contract: document the new tokens, class names and patterns; bump the contract version.
7. Quality: add an axe accessibility check to E2E, viewports 768/1024, stylelint for CSS.
8. Client starter: extend it to cover every new extension point so it keeps working as the regression fixture.
