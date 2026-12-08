# ALBOR

A foundation for building bespoke, premium WooCommerce storefronts on native WordPress block themes.

- **ALBOR Base** ([theme/](theme/)) is a neutral, installable block theme. It provides design tokens, patterns, template parts, WooCommerce styling and a documented customization contract.
- **ALBOR Client** is one child theme per client, kept in its own repository. [examples/albor-client-starter/](examples/albor-client-starter/) shows how a completely different storefront is built without touching Base.
- **ALBOR Core** is an optional companion plugin. It does not exist yet and will be added only when a feature needs it.

WooCommerce remains the commerce engine. Production sites need only the theme ZIPs: no Node, Docker or build step.

**Status:** 0.2.0, Phase 1 (design system and global storefront). See [ROADMAP.md](ROADMAP.md).

## Quick start

Requires Docker and Node.js ≥ 22.13.

```sh
npm install
npx playwright install chromium
npm run env:start     # http://localhost:8888  (admin / password — local only)
npm run demo:init
npm run test:e2e
npm run package       # dist/albor-0.2.0.zip, dist/albor-client-starter-0.2.0.zip
```

## Documentation

- [Development setup and commands](docs/development/setup.md)
- [Architecture overview](docs/architecture/overview.md)
- [Customization contract (for child themes)](docs/architecture/customization-contract.md)
- [Architecture decisions](docs/decisions/)
- [Contributing](CONTRIBUTING.md) · [Changelog](CHANGELOG.md) · [Third-party licenses](THIRD-PARTY-LICENSES.md)

## Supported versions

Tested: WordPress 7.1.5, WooCommerce 11.3.1, PHP 8.3. Declared minimums: WordPress 7.0, PHP 8.1 (not yet tested; see ADR 0003).

## License

GPL-2.0-or-later. Shopify Dawn is used as a visual reference only; no Dawn code or assets are included.
