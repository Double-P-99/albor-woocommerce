# 0002 — wp-env with a single local instance

**Context.** The brief asks for development and testing instances. In `@wordpress/env` 12.3.0 the built-in tests instance (`testsEnvironment`, `testsPort`, `env.tests`) is **deprecated** and prints a warning on start. The supported replacement is a second config file passed with `--config`.

**Decision.**
- `testsEnvironment: false`. One instance on :8888.
- Local E2E runs against the dev instance after `npm run demo:init`. The seed is idempotent, so tests do not depend on manual content.
- CI starts a fresh environment per run, which acts as the clean test instance.
- `npm run test:e2e` runs the suite twice, once with `albor` and once with `albor-client-starter` active, and always restores `albor`.

**Consequences.** Local tests can be affected by manual edits to the dev site. If that becomes a problem, add `.wp-env.test.json` (different ports) and `wp-env --config .wp-env.test.json`. That is a small change; it is not done yet because nothing needs it.

**Also observed:** changing `.wp-env.json` recreates the WordPress files volume (uploads are lost) but keeps the database. The demo seed repairs missing images for this reason.
