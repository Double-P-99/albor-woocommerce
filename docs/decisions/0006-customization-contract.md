# 0006 — Customization contract and versioning

**Decision.** ALBOR Base publishes a contract, documented in [customization-contract.md](../architecture/customization-contract.md): preset slugs, `--wp--custom--albor--*` properties, `albor-*` class names, pattern and part slugs, the `albor` style handle, and hooks. Base follows SemVer against that contract:

- **Patch:** fixes with no contract change.
- **Minor:** additive (new tokens, patterns, hooks). Existing children keep working.
- **Major:** removing or renaming anything in the contract, or changing its meaning.

Anything not in the contract (internal markup, selectors not prefixed `albor-`, private functions) can change in any release.

**Consequences.** The parent/child E2E run is the regression gate for the contract. Client repositories pin a Base version and upgrade after running their own suite. Parent updates are never auto-deployed to production client sites.
