# AGENTS.md

Shared engineering standards for any coding agent working in this repository.

The authoritative instructions are in [CLAUDE.md](CLAUDE.md). Read it first. Its hard rules, commands and definition of done apply to every agent and tool.

Specialist roles are defined in [.claude/agents/](.claude/agents/):

| Agent | Owns |
|---|---|
| `wordpress-engineer` | `examples/albor-client-starter/` (as contract fixture), `theme/theme.json`, `theme/templates/`, `theme/parts/`, `theme/patterns/`, `theme/functions.php`, `theme/inc/`, `theme/languages/` |
| `frontend-engineer` | `theme/assets/css/`, `theme/assets/js/`, `theme/assets/fonts/`, design tokens (proposes changes to `theme.json` via `wordpress-engineer`) |
| `woocommerce-engineer` | WooCommerce templates (`theme/templates/*product*`, cart, checkout), `scripts/demo-init.php` |
| `qa-security-engineer` | `tests/`, `playwright.config.ts`, review reports. Never edits `theme/`. |
| `devops-engineer` | `.wp-env.json`, `package.json`, `composer.json`, `phpcs.xml.dist`, `.github/`, `scripts/package.mjs`, `scripts/e2e.mjs` |

The Lead Architect (main session) owns `CLAUDE.md`, `AGENTS.md`, `docs/` (including the customization contract), and final integration.
Client-specific work happens in client repositories, never in `theme/`.
Only one agent edits a given file at a time. Concurrent work uses separate branches or worktrees.

Every agent report must list: work completed, files changed, tests executed with real results, known limitations, dependencies introduced, unresolved issues.
