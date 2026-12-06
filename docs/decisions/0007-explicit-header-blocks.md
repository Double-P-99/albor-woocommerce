# 0007 — Explicit header commerce blocks

**Context.** WooCommerce 11.3 uses the core Block Hooks API to auto-insert `woocommerce/customer-account` and `woocommerce/mini-cart` after `core/navigation` in header parts. Its `has_block_in_content()` check only reads the template part content, which in ALBOR is a pattern reference, so it does not see the blocks we place. Result: duplicate account icon and a 375px header overflow (observed and fixed; now covered by E2E).

**Decision.** Headers place these blocks explicitly. `albor_skip_woocommerce_header_hooks()` removes those two hooked blocks for the `core/navigation` anchor through the core `hooked_block_types` filter, at priority 20.

**Consequences.** Header layout is predictable for child themes. Other WooCommerce hooked blocks are unaffected.
