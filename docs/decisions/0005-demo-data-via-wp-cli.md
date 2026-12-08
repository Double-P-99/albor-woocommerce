# 0005 — Demo store via WP-CLI script

**Decision.** `scripts/demo-init.php`, run by `npm run demo:init` (`wp eval-file`).

- **Never shipped.** It lives outside `theme/`, so it is not in the ZIP and can't run on a merchant site.
- **Guarded.** It exits unless `wp_get_environment_type()` is `local` or `development`. Verified: running it with `WP_ENVIRONMENT_TYPE=production` prints "Refusing to seed demo data" and exits 1.
- **Idempotent.** Products are keyed by SKU, terms and pages by name or slug. Existing items are skipped, never overwritten. Images are regenerated if their files are missing.
- **Synthetic.** 5 simple + 2 variable products, 3 categories, global Size/Color attributes, one sale item, one out-of-stock product, one out-of-stock variation, About/Contact pages, WooCommerce pages, a Main navigation menu. Images are plain colour tiles generated with GD, so there are no third-party assets.
- It also sets local store options: coming-soon mode off, tracking off, postname permalinks.

**Not chosen:** WooCommerce's sample CSV importer (it brings third-party images and is harder to keep idempotent), and a theme-bundled starter-content importer (deferred to Phase 5, where it must be merchant-triggered and non-destructive).
