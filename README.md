# Digitalkompetenz.nrw — WordPress theme

Block theme for the Digitalkompetenz.nrw landing page. The repository root is the theme directory (`dk-theme`); `docker-compose.yml` and this file are only used for local development and are ignored by WordPress.

No build step. PHP, CSS and the block JavaScript are shipped as they are written, so a checkout is a working theme.

Design source: the [Figma file](https://www.figma.com/design/fSsiBJT81Yii8RVvR5BPX2/Digitalkompetenz.nrw). The two reference frames the implementation is measured against are the desktop page (node `904-2580`, 1728px wide) and the mobile page (node `928-3209`, 402px wide).

## Local development

Requires Docker.

```bash
docker compose up -d
```

Open `http://localhost:8090`, run the WordPress installer, then activate **DK Theme** under Design → Themes. The port comes from `WP_PORT` in `.env` (8080 if unset).

The repository is bind-mounted into the container as `wp-content/themes/dk-theme`, so edits to PHP, CSS or block JS are live on the next reload. `WP_DEVELOPMENT_MODE=theme` is set in the compose file, which switches off `theme.json` caching — token changes appear immediately instead of after a cache flush.

Two things to know before wondering why a change has no effect:

- **Patterns are copied, not referenced.** Inserting a pattern writes its markup into the post content. Editing the pattern file afterwards changes nothing on pages that already contain it — re-insert the pattern, or edit the page.
- **Inline styles from block attributes beat the stylesheet.** A `style.spacing.padding` attribute in pattern markup renders as `style="padding-…"` on the element, which no rule in `assets/dk.css` can override. Section spacing therefore belongs in the stylesheet (see [Section rhythm](#section-rhythm)), not in the pattern's block attributes.

## Releasing a version

The theme is delivered as a ZIP and uploaded through the WordPress admin. No server access, no plugin.

1. **Bump `Version:` in `style.css`.** WordPress compares this header against the installed theme and only offers *Ersetzen* when it is higher, so every release gets a bump. Minor (`0.8.x` → `0.9.0`) for a batch of features or a design change, patch (`0.9.0` → `0.9.1`) for a fix on top of one.
2. **Commit the work, then the bump separately** — one commit per topic, plus a `Bump theme version to X.Y.Z` commit. The ZIP is built from `HEAD`, so anything uncommitted is not in it.
3. **Build the ZIP onto the Desktop:**

   ```bash
   git archive --format=zip --prefix=dk-theme/ \
     -o ~/Desktop/dk-theme-$(grep -m1 '^Version:' style.css | awk '{print $2}').zip HEAD
   ```

   Every release ZIP lives in `~/Desktop`, never in the repository — `*.zip` is git-ignored so a build cannot be committed by accident. `docker-compose.yml`, `README.md` and the `.git*` files are excluded from the archive via `.gitattributes`; `notes/` and `wireframes/` are git-ignored and therefore absent as well.

4. **Install or update:** Design → Themes → **Theme hochladen** → select the ZIP → *Installieren* → *Ersetzen*.

Activate once under Design → Themes → **DK Theme**. The theme lives in `wp-content/themes/dk-theme`; make sure `wp-content` is a persistent volume so it survives container recreation.

`DK_THEME_VERSION` is read from the `style.css` header at runtime and used as the `ver` of every enqueued stylesheet, so bumping the version also busts the CSS cache.

### Content upgrades

Inserting a pattern copies its blocks into the page, so a later change to a pattern file does not reach pages that already exist. When a release has to change stored content — 0.10.0 turned the hero lead into an `h2` and gave the standard call-to-action buttons a `title` — `dk_theme_upgrade_content()` in `functions.php` rewrites the affected blocks once on the next admin request, through the block parser and `wp_update_post()`, so every touched page keeps a revision. The option `dk_theme_content_version` records the version that has run; the routine can be dropped once every installation is past it.

## Design tokens

Everything visual is defined in `theme.json`; `assets/dk.css` consumes the generated custom properties and adds no colors or sizes of its own.

- **Content width** — `contentSize` and `wideSize` are `88.3125rem` (1413px), the content width of the design. Root padding is `clamp(1.5625rem, 6vw, 9.875rem)` (25px → 158px), which reproduces the design's gutters: below ~1570px the padding sets the margin, above it the centred 1413px column does.
- **Colors** — the palette slugs are the design's names: `primary` (#005d9f), `contrast` (#363634), `surface` (#e6e6e6), plus `cyan`, `green`, `yellow`, `red`, `pink`, `pink-soft`, `grey`, `base`.
- **Font sizes** — `x-small` … `xxx-large`, Barlow in four weights from `assets/fonts`.
- **`custom.radius`** — `button` 10px, `card` 24px, `media` 40px, `pill` 100px → `--dk-radius-*` shorthands are used in the block stylesheets.
- **`custom.space`** — `block` and `before-band`, see below.

### Spacing scale

`spacingSizes` is a rhythm scale, not a neutral t-shirt scale: the top three sizes have a defined role and should be used for that role only.

| Slug | Value | mobile → desktop | Role |
|---|---|---|---|
| 20 | `0.75rem` | 12 | inside components |
| 30 | `1.25rem` | 20 | inside components |
| 40 | `1.5rem` | 24 | default `blockGap` |
| 50 | `2.5rem` | 40 | between elements in a block |
| 60 | `clamp(1.75rem, 3.5vw, 3.75rem)` | 28 → 60 | a plain section's own inset (half a boundary) |
| 70 | `clamp(3.5rem, 7vw, 7.5rem)` | 56 → 120 | a tinted band's inset; the inset next to a full-bleed image band |
| 80 | `clamp(3.5rem, 9vw, 7.5rem)` | 56 → 120 | unused, kept free |

Plus two custom properties for spacing that is not a section inset:

| Token | Value | mobile → desktop | Role |
|---|---|---|---|
| `--wp--custom--space--block` | `clamp(3rem, 5.8vw, 6.25rem)` | 48 → 100 | between the blocks stacked inside a tinted band |
| `--wp--custom--space--before-band` | `clamp(3rem, 5.1vw, 5.5rem)` | 48 → 88 | the teaser section's bottom inset, where the design asks for more air ahead of the grey band |

## Section rhythm

The page is a stack of full-width sections and each section owns its vertical inset, so the whitespace at a boundary is the **sum of the two adjacent insets**. That is how the design is built too — its section frames sit flush against each other and all the air comes from their padding. Four rules produce it:

- **Plain section** (no background: three steps, audience tabs, teasers) — `padding-block: var(--wp--preset--spacing--60)`. Two of them make one boundary: 56px mobile, 120px desktop.
- **Tinted band** (`.dk-band`, `.dk-cta`, `.dk-hero`) — `padding-block: var(--wp--preset--spacing--70)`, 56/120 inside the tint.
- **Stacked bands** — consecutive `.dk-band` sections read as one band: `.dk-band + .dk-band` drops its top padding and `.dk-band:has(+ .dk-band)` uses `--wp--custom--space--block` as its bottom padding, so the blocks inside are 48/100 apart while the band's outer inset stays 56/120.
- **A plain section next to a full-bleed image band** carries the whole boundary itself, because the band's own inset is inside the image: the three-steps section opens with `spacing--70` after the hero, and the teaser section closes with `--wp--custom--space--before-band` before the grey band.

Grid gaps within a section are literal design values, not tokens: steps 34px → 10px, teasers 44px → 59px, logo cards 20px.

What this produces, verified by measuring a rendered page against both Figma frames (mobile / desktop, design value in brackets):

| | mobile | desktop |
|---|---|---|
| hero → first section | 56 (56) | 120 (95) |
| between plain sections | 56 (52–64) | 120 (120) |
| band inset / between blocks in a band | 56 / 48 (44 / 48) | 120 / 100 (120 / 100) |
| teasers → grey band | 104 (92) | 208 (208.6) |
| audience card height | 605 (605) | 700 (700) |
| CTA band | 406 (406) | 604 (604) |
| footer | 194 (179) | 140 (140) |
| AI note | 106 (106) | 106 (106) |

Where the design contradicts itself — its mobile section insets are 8, 20, 44 and 56px depending on the section — the theme uses one value per role instead.

## Styles

`assets/dk.css` is the single stylesheet. It is enqueued on the front end and, together with `assets/editor.css`, through `add_editor_style()`, so the editor canvas matches the front end.

- Class names are prefixed `dk-` and follow the section they belong to: `.dk-hero`, `.dk-hero__text`, `.dk-band`, `.dk-audience__card`.
- Per-block stylesheets for core blocks live in `assets/blocks/<block>.css` (button, columns, details, group, quote) and are attached with `wp_enqueue_block_style()`, so they only load on pages that use the block.
- Custom blocks carry their own `style.css` and `editor.css`, declared in their `block.json`.
- Source files carry no comments. Reasoning belongs in the commit message.

Overlays on image bands (hero, CTA) are built as `::before`/`::after` gradients over a CSS background image; the design's equivalent layers are rotated and masked rectangles in Figma, so the gradients are matched by measuring the tint the design adds and reproducing that, not by copying the geometry.

## Patterns

One file per page section in `patterns/`, registered automatically by WordPress from the file header:

```php
/**
 * Title: Hero
 * Slug: dk-theme/hero
 * Categories: dk-sections
 * Keywords: hero, intro, start, einstieg
 * Description: …
 * Viewport Width: 1400
 */
```

`dk-sections` is the theme's own inserter category (`Inserter: no` hides a pattern, as in `header.php` and `footer.php`). Patterns are PHP, so labels go through `esc_html__()` and asset URLs through `get_theme_file_uri()`; repeated markup (logo cards, teasers, steps) is generated from an array at the top of the file.

A new section pattern should: wrap everything in one `alignfull` group, give that group a `dk-<section>` class, and leave vertical spacing to `assets/dk.css` — no `style.spacing.padding` block attributes, for the reason given under [Local development](#local-development).

## Blocks

Five blocks in `blocks/`, registered by iterating the directory in `functions.php`:

| Block | What it does |
|---|---|
| `dk/tabs` + `dk/tab` | the audience pill toggle: parent renders the tab strip and the panels, children hold the panel content |
| `dk/menu` | renders a registered menu location (see [Menus](#menus)) |
| `dk/text-and-image` | text-media section |
| `dk/lesezeit` | reading time |

There is no bundler: `index.js` (editor) and `view.js` (front end) are hand-written for the browser, and the `*.asset.php` files next to them list the script dependencies that a build would otherwise generate — `wp-blocks`, `wp-element`, … for the editor script, `@wordpress/interactivity` for the view script. Adding a dependency means editing that array.

`dk/tabs` uses the Interactivity API and is written to degrade: the tab strip is hidden and every panel is visible until the store hydrates and sets `is-ready` on the root, so without JavaScript a reader gets all three panels instead of one third of the content behind dead controls. Because `supports.interactivity` is true, WordPress processes the directives server-side and *removes* any attribute whose `data-wp-bind--…` expression it cannot resolve — hand-written `aria-selected`/`tabindex` fallbacks in `render.php` would be deleted, which is why the progressive-enhancement story lives in CSS.

## Menus

The header and footer links come from menu locations, not from blocks in the Site Editor. After activating the theme:

1. **Design → Menüs** — create the menus and their entries.
2. Assign them under *Anzeigeorte*. With Polylang active there is one slot per language:

   | Slot | Menu |
   |---|---|
   | Hauptnavigation Deutsch | header, German |
   | Hauptnavigation English | header, English |
   | Footer Deutsch | footer, German |
   | Footer English | footer, English |

An unassigned slot renders nothing, and the block shows a notice in the editor. Menu names are free — only the assignment matters.

The `dk/menu` block reads a slot; its *Anzeigeort* is set in the block sidebar. It is already placed in the header and footer patterns.

## Language-specific template parts

A template part gets a language variant by adding `-<language>` to its file name: `parts/header.html` would be the German version, `parts/header-en.html` the English one, and on an English page the theme swaps the slug before the block renders. The variant has to be registered in `theme.json` under `templateParts` to appear in the editor. No part currently ships with a variant; the mechanism is there for when one is needed.

Both variants are edited separately under **Design → Editor → Vorlagen → Allgemein**. The default language needs no suffix, and a part without a variant is used for every language.

## Translations

Page content is translated per page: the German page and the English page are separate posts, each edited on its own. The theme only contributes a handful of its own strings — the AI note, the navigation landmarks and the mobile menu button.

Those live in `languages/`:

```
languages/dk-theme.pot   template, regenerate with: wp i18n make-pot . languages/dk-theme.pot
languages/en_US.po       English translation
languages/en_US.mo       compiled, this is the file WordPress reads
```

A theme's own language folder uses `{locale}.mo`, not `{textdomain}-{locale}.mo` — the latter only applies under `wp-content/languages/themes/`. After editing the `.po`, recompile with `msgfmt -o languages/en_US.mo languages/en_US.po`.

Strings that reach the front end must be resolved while rendering, not on `init`: the language is only known once the query has been parsed, so anything registered earlier is baked in the default language.

## Accessibility

The site is built to BITV / WCAG AA, which constrains a few implementation choices:

- Text must survive 200% zoom without loss of content or function — layout that would clip instead of wrap is not an option. The audience pill toggle, for example, uses a three-column grid whose segments grow taller rather than a single nowrap row.
- White text on the image bands sits over a scrim; changing a scrim's opacity is a contrast decision, not only a visual one.
- `dk/tabs` implements the tablist pattern: `role="tab"`/`role="tabpanel"`, `aria-controls`/`aria-labelledby`, arrow-key navigation, visible focus outlines, and the no-JS fallback described above.
- Every decorative or AI-generated image carries the disclosure the project requires (`patterns/ai-disclosure.php` and the badge in the hero).

## Checking a change against the design

Screenshots of the running sandbox can be compared with the Figma frames directly, but two details matter on macOS:

- A headless Chrome window cannot be narrower than roughly 500px, so `--window-size=390,…` does *not* give a 390px layout. Load the page in an `<iframe>` of the target width inside a local wrapper file and screenshot that instead — the iframe gets a true 402px (or 320px) viewport.
- `--virtual-time-budget` is needed for the background images to be painted before the shot is taken.

For measuring rather than eyeballing, classifying each pixel row of a full-page screenshot as "white", "surface grey" or "content" turns the render into a list of band heights, which is what the table under [Section rhythm](#section-rhythm) was checked against. Colour differences (a missing gradient, a scrim that is too dark) are best compared as the delta a layer adds — sample the same relative coordinates in both images and subtract the baseline above the gradient — because the two photos are cropped differently.

## Layout

```
style.css              theme header, single source of the version
theme.json             design tokens, editor settings, template parts
functions.php          setup, enqueues, block and pattern registration, Polylang glue
templates/             block templates (front-page, page, page-landing, index)
parts/                 header, footer (each a one-line wrapper around its pattern)
patterns/              page sections, one file each
blocks/                custom blocks (tabs, tab, menu, text-and-image, lesezeit)
assets/dk.css          the stylesheet
assets/editor.css      editor-only additions
assets/blocks/         per-core-block styles
assets/images|fonts
languages/             .pot, .po, .mo
docker-compose.yml     local sandbox (dev only, not shipped)
```
