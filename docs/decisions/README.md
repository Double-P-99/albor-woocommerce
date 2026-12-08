# Architecture Decision Records

One decision per file. Status is Accepted unless stated. To change a decision, add a new ADR that supersedes it.

| # | Decision |
|---|---|
| [0001](0001-three-layer-architecture.md) | Three layers: ALBOR Base theme, optional ALBOR Core plugin, per-client child themes |
| [0002](0002-wp-env-single-instance.md) | wp-env with a single local instance; E2E runs per theme against it |
| [0003](0003-pinned-platform-versions.md) | Pinned WordPress, WooCommerce, PHP and Node versions |
| [0004](0004-translatable-text-in-patterns.md) | Translatable text lives in PHP patterns, not .html templates |
| [0005](0005-demo-data-via-wp-cli.md) | Demo store via an idempotent, local-only WP-CLI script outside the theme |
| [0006](0006-customization-contract.md) | Public customization contract and semantic versioning for ALBOR Base |
| [0007](0007-explicit-header-blocks.md) | Header commerce blocks are explicit; WooCommerce block hooks are filtered |
| [0008](0008-tooling-choices.md) | Tooling: PHPCS in container, adm-zip packaging, system fonts, no JS build step yet |
| [0009](0009-quality-tooling.md) | Quality tooling: axe WCAG A/AA scan in E2E, viewports 375/768/1024/1440, stylelint |
