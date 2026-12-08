# 0001 — Three-layer architecture

**Context.** ALBOR serves a first paying client, but the goal is a reusable foundation for many bespoke storefronts. A single "finished" theme would push client-specific code into the shared base, or force clients into a recoloured demo.

**Decision.**
1. **ALBOR Base** (`theme/`, slug `albor`): a neutral, installable block theme. It provides tokens, patterns, template parts, WooCommerce styling and documented extension points. It has a working default storefront and no client code.
2. **ALBOR Core** (optional plugin): not created. It is introduced only when a real feature needs logic or data that must survive a theme switch (custom data, integrations, justified endpoints). The ADR that introduces it must name that feature.
3. **ALBOR Client** (child theme per client, separate repository): built on Base through native WordPress child-theme inheritance. `examples/albor-client-starter/` is the reference.

WooCommerce stays the commerce engine in every layer.

**Consequences.** Base changes become API changes for every client (see ADR 0006). Client repos pin a Base version and upgrade deliberately. No custom template engine or page builder: overrides use WordPress's own child-theme resolution.
