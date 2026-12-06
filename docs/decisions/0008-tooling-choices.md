# 0008 — Tooling choices

- **PHPCS** (WPCS 3 + PHPCompatibilityWP) via Composer. Locally it runs inside the wp-env CLI container (`npm run lint`), so contributors need no host PHP. CI uses `setup-php`. The repo root is mounted at `wp-content/albor-dev` for this.
- **Packaging** with `adm-zip` (already a wp-env dependency, MIT), pinned directly. No `zip` binary needed, so it works the same on Windows, macOS and Linux.
- **Fonts:** system font stacks in Phase 0, so there are no font files or remote requests. Local woff2 (OFL) via theme.json `fontFace` is the documented path for clients and for Base in Phase 1 if a typeface is chosen.
- **No JS build step yet.** Base ships no JavaScript. `@wordpress/scripts` is added when the first script or custom block needs it.
- **No stylelint/eslint yet.** There is one small CSS file per theme and no JS. Add these with the first real frontend work in Phase 1.
- **npm audit:** 14 advisories (6 high), all transitive through `@wordpress/env` / `@wp-playground/cli`. These are dev-only and never shipped. `npm audit fix --force` would break wp-env, so it is not applied. Re-check when bumping wp-env.
