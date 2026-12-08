# 0004 — Translatable text lives in PHP patterns

**Context.** Block templates and template parts (`.html`) are static. They cannot call `__()`.

**Decision.** Any customer-facing text goes in a PHP pattern under `patterns/` using the theme's text domain (`albor` for Base, the child's own domain for clients). Templates reference it with `<!-- wp:pattern {"slug":"albor/..."} /-->`. Header and footer parts are a single pattern reference each.

**Consequences.** Strings are extractable (`wp i18n make-pot`, already generated in `theme/languages/albor.pot`). When a merchant edits a part in the Site Editor, the pattern is expanded into the saved database copy. From then on the merchant's copy no longer follows theme updates (see the customization contract).
