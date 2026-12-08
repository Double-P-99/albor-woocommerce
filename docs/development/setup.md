# Development setup

## Prerequisites

| Tool | Version | Notes |
|---|---|---|
| Docker | Docker Desktop (Windows/macOS) or Docker Engine (Linux) | Must be running |
| Node.js | ≥ 22.13 | Required by @wordpress/env 12 |
| Git | any recent | |

PHP and Composer are **not** needed on the host. They run inside the wp-env container.

**Windows:** this works from a normal Windows checkout (verified), but pages take about 5–6 s each because Docker bind-mounts the NTFS files. For normal speed, clone the repo inside the WSL2 filesystem (`\wsl$\Ubuntu\home\you\...`) and run npm from WSL. That setup has not been verified yet.

## First run

```sh
npm install
npx playwright install chromium
npm run env:start      # ~2–5 min first time; activates albor
npm run demo:init      # seeds the synthetic store
npm run test:e2e       # parent + child E2E
```

- Storefront: http://localhost:8888
- Admin: http://localhost:8888/wp-admin, user `admin`, password `password` (wp-env defaults, **local only**)

## Commands

| Command | What it does |
|---|---|
| `npm run env:start` | Start containers, activate `albor` |
| `npm run env:stop` | Stop containers (data kept) |
| `npm run env:status` | URLs, ports, state |
| `npm run env:logs` | Last 100 lines of `logs/debug.log` (PHP log, written into the repo mount, git-ignored) |
| `npm run env:destroy` | Delete containers **and the local database** |
| `npm run wp -- <args>` | WP-CLI, e.g. `npm run wp -- theme activate albor-client-starter` |
| `npm run demo:init` | Idempotent demo seed (refuses to run outside local/development) |
| `npm run lint` | `lint:php` then `lint:css` |
| `npm run lint:php` | PHPCS (WPCS + PHPCompatibility) on both themes and scripts |
| `npm run lint:css` | stylelint on `theme/assets/css/` and the client starter's CSS |
| `npm run composer -- <args>` | Composer inside the container |
| `npm run test:e2e` | Playwright against `albor`, then `albor-client-starter`; restores `albor`; **fails if PHP logged any error during the run**. Includes the axe WCAG scan and viewports 375/768/1024/1440 (ADR 0009) |
| `npx playwright test` | Playwright against whatever theme is active (no theme switching) |
| `npx playwright test tests/e2e/a11y.spec.ts --project=desktop-1440` | Only the axe scan, one viewport, active theme |
| `npm run package` | `dist/albor-<v>.zip` and `dist/albor-client-starter-<v>.zip`, with structure checks |

## Debugging

`WP_DEBUG` is on and `WP_DEBUG_DISPLAY` is off, so errors go to `logs/debug.log` (`WP_DEBUG_LOG` points into the repo mount), not the page. An absent or empty file means no PHP errors were logged.

## Pattern cache

`.wp-env.json` sets `WP_DEVELOPMENT_MODE` to `theme` (local env only, never in a shipped theme). WordPress then skips the theme pattern cache, so a new file in `patterns/` renders immediately. Without it (for example on a staging site), clear the cache after adding a pattern file:

```sh
npm run wp -- eval 'wp_get_theme()->delete_pattern_cache();'
```

## Known environment quirks

- Changing `.wp-env.json` and restarting recreates WordPress files (uploads are lost) but keeps the database. Re-run `npm run demo:init`; it regenerates missing images.
- After `wp-env reset`, `npm run env:start` may not leave ALBOR active (the activation silently doesn't stick). `npm run demo:init` fixes it. Check with `npm run wp -- option get stylesheet`.
- A fresh database logs a WooCommerce DB error and an early-textdomain notice while WP-CLI activates WooCommerce. This is upstream. `test:e2e` checks only lines written during its own run, so this does not affect it.
- `wp-env run` occasionally reports "Environment not initialized" right after a restart. Retrying works. The cause has not been diagnosed.
