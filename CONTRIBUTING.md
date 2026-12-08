# Contributing

1. Read [CLAUDE.md](CLAUDE.md) (rules and definition of done) and [docs/decisions/](docs/decisions/).
2. Set up: [docs/development/setup.md](docs/development/setup.md).
3. Work on a branch. Keep changes to `theme/` generic: no client names, assets or branding. Client work belongs in a client repository's child theme.
4. Before opening a PR: `npm run lint`, `npm run test:e2e`, `npm run env:logs` (no new PHP errors), and a visual check at 375/768/1024/1440 px for visual changes.
5. Contract changes (anything in [the customization contract](docs/architecture/customization-contract.md)) need a CHANGELOG entry and the right SemVer bump. Breaking changes need a major version after 1.0.
6. Architectural changes need an ADR.

By contributing you agree your work is licensed GPL-2.0-or-later.
