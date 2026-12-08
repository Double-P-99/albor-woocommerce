# 0009 — Quality tooling: axe, viewports, stylelint

Supersedes the "No stylelint/eslint yet" bullet of [0008](0008-tooling-choices.md). The rest of 0008 still applies.

## Accessibility (axe)

- `@axe-core/playwright` (exact pin) in `tests/e2e/a11y.spec.ts`. It scans the homepage, shop archive, a variable product, the cart with an item, and a regular page. It runs for both themes through `npm run test:e2e`, at 375 and 1440 px.
- Tags: `wcag2a`, `wcag2aa`, `wcag21a`, `wcag21aa`, `wcag22aa`. Best-practice rules are not enforced.
- **Violation policy:** the test **fails on critical, serious and moderate** violations. Minor ones are attached to the test as annotations and logged, but do not fail it. Moderate is blocking because the Base baseline had zero moderate WCAG violations when this was added, and it is cheaper to hold zero than to reach it later. Every enforced rule is a WCAG A/AA criterion, so a moderate finding is still a conformance failure.
- **Exclusions:** only for core or WooCommerce markup that ALBOR can neither fix nor mitigate from Base CSS or markup. Each entry in the spec's `KNOWN` list must name the rule id, the exact selector, the reason, and the upstream version. Rule-wide disabling is not allowed. If Base CSS can mitigate an upstream bug, mitigate it rather than excluding it.
- The scan waits for `networkidle`, and the cart scan waits for the Store API to finish rendering, so axe checks hydrated markup and not loading skeletons.
- axe catches only part of real issues. Keyboard path, focus order, screen reader and reduced-motion review stay manual for visual changes.

## Viewports

Playwright projects `mobile-375`, `tablet-768`, `laptop-1024` and `desktop-1440`. The 768 and 1024 projects run only `smoke.spec.ts`, because layout breakpoints are what changes there. axe and the Site Editor check run at 375 and 1440 only, to keep the slow Windows runtime reasonable (about 1.6 min per theme with 2 workers, measured 2026-12-06).

## CSS lint

- `stylelint` with `stylelint-config-standard`, exact pins, run by `npm run lint:css` on `theme/assets/css/` and `examples/albor-client-starter/assets/css/`. `npm run lint` runs PHP and CSS. CI runs it in the `lint` job.
- Overrides: `selector-class-pattern` allows BEM (`block__element--modifier`), and `custom-property-pattern` allows the `--` segments WordPress generates (`--wp--custom--albor--*`). Both are naming conventions WordPress itself uses, not defects.
- `stylelint-config-standard` was chosen over `@wordpress/stylelint-config` because it has a smaller dependency tree and needs no SCSS plugin, and there is little CSS to lint.
- **Version pin:** stylelint 17.x, not 18. stylelint 18 requires Node `^22.22.2`, but the repo allows `>=22.13` (ADR 0003) and contributors run 22.16. Move to 18 together with a Node floor bump.
