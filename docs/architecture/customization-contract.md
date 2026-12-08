# ALBOR Base customization contract

**Contract version: 0.2 (ALBOR Base 0.2.0; pre-1.0, may change in minor releases until 1.0.0).** After 1.0.0, everything listed here follows SemVer (ADR 0006). Anything *not* listed is internal and may change in any release.

This page is for developers building a client child theme on ALBOR Base. The working reference is [`examples/albor-client-starter/`](../../examples/albor-client-starter/).

## 1. Child theme setup

```css
/* style.css */
Theme Name: Client Name
Template: albor
Text Domain: client-name
```

A child needs only `style.css`. Everything else is optional and overrides the parent file with the same path.

## 2. Design tokens (theme.json)

WordPress merges the child's `theme.json` over the parent's. Rules:

| You set in the child | Result |
|---|---|
| `settings.color.palette` | **Replaces** the whole palette. Keep the contract slugs below so Base patterns keep their colours. Add your own slugs freely. |
| `settings.typography.fontFamilies` | Replaces the whole list, **including its `fontFace` entries**. Keep `sans` (body). Add display faces under new slugs. See Fonts below. |
| `settings.custom.albor.*` | Merged key by key. Override only what you need. |
| `styles.*` | Merged. Child values win. |

**Contract colour slugs:** `base`, `base-2`, `contrast`, `contrast-2`, `border`, `sale`.
**Contract font family slugs:** `sans`. (`serif` exists in Base as a convenience system stack but is not part of the contract.)
**Contract font size slugs:** `x-small`, `small`, `medium`, `large`, `x-large`, `xx-large`.

**Fluid type range:** `settings.typography.fluid` scales between **375px and 1440px** viewports. `x-small` and `small` are fixed; the others are fluid with these bounds: `medium` 1–1.0625rem, `large` 1.25–1.5rem, `x-large` 1.75–2.25rem, `xx-large` 2.25–3.75rem. The values are not contract (they may be tuned in a minor release); the slugs and the range are. A child that redefines `fontSizes` replaces the list and must keep the slugs.
**Contract spacing slugs:** `20`, `30`, `40`, `50`, `60`, `70`.

Each becomes a CSS property, for example `--wp--preset--color--contrast` or `--wp--preset--spacing--50`.

**Custom properties** (`settings.custom.albor` → `--wp--custom--albor--*`):

| Property | Default | Used for |
|---|---|---|
| `--wp--custom--albor--border-width` | `1px` | Header and footer dividers |
| `--wp--custom--albor--border-color` | `var(--wp--preset--color--border)` | Dividers |
| `--wp--custom--albor--focus-color` | `var(--wp--preset--color--contrast)` | `:focus-visible` outline |
| `--wp--custom--albor--focus-width` | `2px` | `:focus-visible` outline |
| `--wp--custom--albor--transition` | `0.2s ease` | Interactive transitions |
| `--wp--custom--albor--header--background` | `var(--wp--preset--color--base)` | Header background |

**Accessibility is your responsibility once you change tokens.** Keep 4.5:1 contrast for text and 3:1 for the focus outline against its background.

### Fonts

- Base bundles **Instrument Sans** (variable woff2, weights 400–700, widths 75–100%, upright only; OFL, licence in `theme/assets/fonts/OFL-InstrumentSans.txt`) as the `sans` family, loaded locally from the parent directory with `font-display: swap`. There is no italic file, so browsers synthesize italics.
- A child that sets `settings.typography.fontFamilies` **replaces the parent's list, so the parent's Instrument Sans `@font-face` is no longer printed** and the file is not downloaded (verified with `?wp_theme_preview=albor-client-starter`; asserted in E2E). To keep it, copy the parent's `sans` entry, including `fontFace`, into the child. A `src` of `file:./assets/fonts/...` resolves against the **child** directory, so either ship the file in the child or point `src` at the parent's file URL.
- To add a typeface in a child, put woff2 files in the child's `assets/fonts/` and declare them with `fontFace` in the child `theme.json`. Use only GPL-compatible or OFL licences and record the licence in the client repository. Do not load fonts from remote services.

## 3. Templates, parts and patterns

Resolution is native WordPress: a file in the child at the same path replaces the parent's.

| Slug | Type | Notes |
|---|---|---|
| `index`, `front-page`, `page` | templates | WooCommerce templates (single-product, archive-product, cart, checkout…) currently come from WooCommerce itself. Base will add its own in Phases 2–4. |
| `header`, `footer` | parts (areas `header`, `footer`) | Each is a single pattern reference. |
| `albor/header`, `albor/footer` | patterns | Structural, hidden from inserter. |
| `albor/announcement-bar` | pattern (categories `header`, `banner`) | Full-width store message strip. Used at the top of `albor/header`; reusable in a child header (the starter does). |
| `albor/hero`, `albor/featured-products`, `albor/no-results` | patterns | Reusable in client templates (the starter reuses `albor/featured-products`). |
| `albor/image-banner` (`banner`), `albor/image-text` (`media`, `text`), `albor/rich-text` (`text`), `albor/multicolumn` (`text`), `albor/collection-list` (`woo-commerce`) | homepage patterns | Inserter-visible and reusable in client templates (the starter reuses `albor/collection-list`). `albor/collection-list` lists top-level `product_cat` terms with `core/terms-query`. Base `front-page` composes hero, collection-list, featured-products, image-banner and multicolumn. |

Client patterns use the client's own slug prefix (`client-name/...`) and text domain.

**Class names** with the `albor-` prefix are stable hooks for client CSS. Naming follows `albor-<component>[__<element>][--<modifier>]`.

| Class | Element |
|---|---|
| `albor-announcement` | Announcement bar group |
| `albor-header` | Header group (background and bottom border from the header tokens) |
| `albor-header__brand` | Group holding site logo and site title |
| `albor-header__search` | Icon-only header search block |
| `albor-footer` | Footer group |
| `albor-footer__columns` | Footer grid (5 areas: brand, Shop, Customer care, Contact, Newsletter) |
| `albor-footer__brand` | Footer logo, title and tagline |
| `albor-footer__social` | Footer social links (icons follow the text colour unless an icon colour is set) |
| `albor-footer__newsletter` | Newsletter integration point: heading, text and a button linking to an external sign-up page. Markup only, no provider |

Colours on these elements come from block colour classes (`has-*-color`), which WordPress outputs with `!important`. Change colours through tokens or block settings, and use CSS on these classes for everything else (the starter overrides `albor-announcement` typography).

### Block styles

| Block | Style name | Class | Effect |
|---|---|---|---|
| `core/group` | `albor-sticky` (label "Sticky header") | `is-style-albor-sticky` | When applied to a group that is a direct child of a template part, that template part becomes `position: sticky` (below the admin bar on wide screens). In the header this pins everything inside the header part, including the announcement bar. Opt-in: Base does not apply it; the starter does. |

### Style variations

`theme/styles/ink.json` (dark) and `theme/styles/linen.json` redefine only the contract colour slugs. They prove that Base patterns follow the tokens. WordPress also offers the parent's variations when a child is active (verified: with the starter active, `WP_Theme_JSON_Resolver::get_style_variations()` returns Ink and Linen). Choosing one applies its palette over the child's contract slugs; slugs the variation does not define (such as the starter's `accent`) keep the child value. A child can add its own variations in its `styles/` folder (precedence between same-named parent and child files is not yet verified). The variation file names and titles are not contract.

## 4. Assets

- Base enqueues one stylesheet, handle **`albor`**, always from the parent directory. A child cannot shadow it by adding a file at the same path. This is deliberate, so parent updates still deliver fixes.
- A child enqueues its own stylesheet and scripts with `array( 'albor' )` as a dependency, so they load after Base. See the starter's `functions.php`.
- Base ships no JavaScript in 0.2.0. Future Base scripts will be conditionally loaded per block or template.

## 5. Hooks

| Hook | Type | Purpose |
|---|---|---|
| `albor_skip_woocommerce_header_hooks` | function on `hooked_block_types` (priority 20) | Stops WooCommerce auto-inserting account and mini-cart blocks after navigation (ADR 0007). A child that *wants* the auto-insertion can `remove_filter( 'hooked_block_types', 'albor_skip_woocommerce_header_hooks', 20 );`. |

No custom ALBOR actions or filters exist yet. They are added only when a client needs an extension point that native WordPress mechanisms (template overrides, theme.json, enqueue order) cannot provide.

## 6. Site Editor customizations and updates

| What | Stored | Survives a parent or child theme update? |
|---|---|---|
| Template, part and pattern files in the themes | Theme files | Replaced by the update (that is the point of updating) |
| Templates and parts edited in the Site Editor | Database (`wp_template`, `wp_template_part`, scoped to the **active** theme's slug) | **Yes.** The database copy wins over files, so it also **stops receiving** updates to that template from the theme. |
| Global Styles edited in the Site Editor | Database (`wp_global_styles`, per active theme) | Yes, layered on top of the theme.json values |
| Navigation menus, pages, products, WooCommerce settings | Database | Yes |

Consequences:
- After a parent update, a template the merchant customised **does not change**. "Reset" in the Site Editor (Templates → ⋮ → Reset) brings back the file version and discards the merchant's edits.
- Switching from Base to a child (or between children) does not carry Site Editor template edits across, because they are keyed to the theme slug.
- Before upgrading Base on a client site, list customised templates (`wp post list --post_type=wp_template,wp_template_part`) and check them against the changelog.

## 7. Versioning

- Base follows SemVer from 1.0.0 (ADR 0006). The `Version:` header in `theme/style.css` is the source of truth.
- Client repos record the Base version they were tested against (the starter does it in a comment at the end of its `style.css`) and upgrade only after running their own E2E suite. Parent updates are never auto-deployed to production client stores.
