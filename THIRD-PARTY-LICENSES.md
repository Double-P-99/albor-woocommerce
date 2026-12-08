# Third-party licenses

## Shipped in the theme ZIPs

| Asset | License | Location |
|---|---|---|
| Instrument Sans (variable woff2), © 2022 The Instrument Sans Project Authors | SIL Open Font License 1.1 | `theme/assets/fonts/` (licence text: `OFL-InstrumentSans.txt`). Base ZIP only; the client starter uses system stacks. |

Everything else is original:
- Images: `screenshot.png` files are captures of the themes themselves, showing only synthetic content.
- License: GPL-2.0-or-later (`LICENSE` in each theme).

## Development only (not shipped)

| Package | License | Use |
|---|---|---|
| @wordpress/env | GPL-2.0-or-later | Docker dev environment |
| @playwright/test | Apache-2.0 | E2E tests |
| adm-zip | MIT | Packaging |
| @axe-core/playwright | MPL-2.0 | Accessibility scan in E2E |
| stylelint, stylelint-config-standard | MIT | CSS lint |
| wp-coding-standards/wpcs | MIT | PHPCS rules |
| phpcompatibility/phpcompatibility-wp | LGPL-3.0-or-later | PHPCS rules |
| dealerdirect/phpcodesniffer-composer-installer | MIT | PHPCS plugin installer |

WordPress (GPL-2.0-or-later) and WooCommerce (GPL-3.0-or-later) are runtime platforms downloaded by wp-env. They are not redistributed here.

Shopify Dawn is a visual reference only. No Dawn code, CSS, templates, assets or docs are used.
