# 0003 — Pinned platform versions

Verified against wordpress.org and npm on 2026-12-06:

| Component | Version | Where pinned |
|---|---|---|
| WordPress | 7.1.5 | `.wp-env.json` `core` (zip URL) |
| WooCommerce | 11.3.1 | `.wp-env.json` `plugins` (zip URL) |
| PHP (dev/CI) | 8.3 | `.wp-env.json` `phpVersion`, CI |
| MariaDB | wp-env default (`lts`) | — |
| Node.js | ≥ 22.13 (required by wp-env 12) | `package.json` `engines` |
| @wordpress/env | 12.3.0 | `package.json` (exact) + lockfile |
| @playwright/test | 1.65.2 | `package.json` (exact) + lockfile |
| adm-zip | 0.6.1 | `package.json` (exact) + lockfile |
| WPCS / PHPCompatibilityWP | resolved in `composer.lock` | `composer.json` |

Dev env sets `WP_MEMORY_LIMIT=512M`: WP-CLI exhausted 128 MB on the first command after a fresh install.

**Declared support** (theme headers): WordPress ≥ 7.0, tested to 7.1, PHP ≥ 8.1.
**Actually tested:** WP 7.1.5 + WC 11.3.1 + PHP 8.3 only. PHP 8.1/8.2 and WP 7.0 are declared but untested. A CI matrix is needed before 1.0 to back that claim.

Upgrades are deliberate: bump the pin, run the full suite, record the result in CHANGELOG.
