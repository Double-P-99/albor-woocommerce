# Changelog

All notable changes to ALBOR Base and the client starter. Format: [Keep a Changelog](https://keepachangelog.com/). Versioning: SemVer (see docs/decisions/0006).

## [Unreleased]

## [0.1.0] — Phase 0 foundation (unreleased, not tagged)

### Added
- ALBOR Base block theme: theme.json design tokens, `--wp--custom--albor--*` properties, index/front-page/page templates, header/footer parts, hero/featured-products/no-results patterns, focus and reduced-motion CSS.
- `albor-client-starter` example child theme demonstrating token, typography, header, homepage, CSS and pattern overrides.
- wp-env environment (WordPress 7.1.5, WooCommerce 11.3.1, PHP 8.3), idempotent local-only demo seed.
- Playwright smoke and parent/child regression suite; Site Editor check.
- PHPCS (WPCS 3), packaging for both themes, GitHub Actions CI (not yet run).

### Fixed (during development)
- Duplicate account icon and 375px header overflow caused by WooCommerce block hooks (ADR 0007).
