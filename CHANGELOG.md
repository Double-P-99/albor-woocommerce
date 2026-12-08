# Changelog

All notable changes to ALBOR Base and the client starter. Format: [Keep a Changelog](https://keepachangelog.com/). Versioning: SemVer (see docs/decisions/0006).

## [Unreleased]

## [0.2.0] — Phase 1 design system and global storefront (unreleased, not tagged)

Customization contract 0.1 → 0.2. Additive only: no contract slug, class or handle was removed or renamed.

### Added
- Instrument Sans (OFL, variable woff2, bundled locally) as the `sans` family. Fluid type between 375 and 1440px; `xx-large` minimum 2.25rem; site title uses its own clamp.
- Patterns: `albor/announcement-bar`, `albor/image-banner`, `albor/image-text`, `albor/rich-text`, `albor/multicolumn`, `albor/collection-list`. Base `front-page` now composes hero, collection-list, featured-products, image-banner and multicolumn.
- Header: announcement bar, site logo and brand group (`albor-header__brand`). Footer rewritten into five areas with social links and a markup-only newsletter integration point.
- Contract classes: `albor-announcement`, `albor-header__brand`, `albor-footer__columns`, `albor-footer__brand`, `albor-footer__social`, `albor-footer__newsletter`.
- Block style `albor-sticky` on `core/group` (`is-style-albor-sticky`), opt-in sticky header.
- Style variations `styles/ink.json` and `styles/linen.json`.
- Quality tooling (ADR 0009): axe WCAG A/AA scan in E2E, viewports 768 and 1024, stylelint. E2E covers keyboard dropdown navigation, the mobile overlay palette and single-line site title.
- Demo seed adds a "Collections" submenu to the demo navigation (idempotent).
- Local env sets `WP_DEVELOPMENT_MODE=theme`, so new pattern files render without clearing the pattern cache.
- Client starter 0.2.0: reuses the announcement bar and `albor/collection-list`, applies `albor-sticky`, overrides `albor-announcement` in its CSS, records the Base version it was tested against.

### Changed
- Contract docs: fonts section (a child that redefines `fontFamilies` drops the parent's font file), fluid range, new classes, block style and variations.

### Fixed
- Closed WooCommerce mini-cart drawer is no longer tabbable (`visibility: hidden` after the slide-out).
- Disabled add-to-cart button (`.wp-element-button`) keeps AA contrast instead of opacity dimming.
- Empty media slot in Media & Text shows a placeholder instead of collapsing.
- Client starter: mobile menu overlay used a white panel on the dark design; site title wrapped to two lines at 375px.

## [0.1.0] — Phase 0 foundation (unreleased, not tagged)

### Added
- ALBOR Base block theme: theme.json design tokens, `--wp--custom--albor--*` properties, index/front-page/page templates, header/footer parts, hero/featured-products/no-results patterns, focus and reduced-motion CSS.
- `albor-client-starter` example child theme demonstrating token, typography, header, homepage, CSS and pattern overrides.
- wp-env environment (WordPress 7.1.5, WooCommerce 11.3.1, PHP 8.3), idempotent local-only demo seed.
- Playwright smoke and parent/child regression suite; Site Editor check.
- PHPCS (WPCS 3), packaging for both themes, GitHub Actions CI (not yet run).

### Fixed (during development)
- Duplicate account icon and 375px header overflow caused by WooCommerce block hooks (ADR 0007).
