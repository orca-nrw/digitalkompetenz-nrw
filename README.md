# Digitalkompetenz.nrw — WordPress theme

Block theme for the Digitalkompetenz.nrw landing page. The repository root is the theme directory (`dk-theme`); `docker-compose.yml` and this file are only used for local development and are ignored by WordPress.

## Deploying the theme

The theme is delivered as a ZIP and uploaded through the WordPress admin. No server access, no plugin.

Build the ZIP from a tagged commit:

```bash
git archive --format=zip --prefix=dk-theme/ -o dk-theme-$(grep -m1 '^Version:' style.css | awk '{print $2}').zip HEAD
```

Development files (`docker-compose.yml`, `README.md`, `.git*`) are excluded via `.gitattributes`.

Install or update on the target instance: Design → Themes → **Theme hochladen** → select the ZIP → Installieren. For an update WordPress compares versions and offers **Ersetzen**; the `Version:` header in `style.css` must be higher than the installed one, so bump it for every release.

Activate once under Design → Themes → **DK Theme**. The theme lives in `wp-content/themes/dk-theme`; make sure `wp-content` is a persistent volume so it survives container recreation.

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

The `dk/menu` block reads a slot; its *Anzeigeort* is set in the block sidebar. It is already placed in the header template part and the footer pattern.

## Language-specific template parts

A template part gets a language variant by adding `-<language>` to its file name. `parts/social.html` is the German version, `parts/social-en.html` the English one; on an English page the theme swaps the slug before the block renders. The variant has to be registered in `theme.json` under `templateParts` to appear in the editor.

Both variants are edited separately under **Design → Editor → Vorlagen → Allgemein**. The default language needs no suffix, and a part without a variant is used for every language.

## Translations

Page content is translated per page: the German page and the English page are separate posts, each edited on its own. The theme only contributes a handful of its own strings — the footer label, the AI note, the navigation landmarks and the mobile menu button.

Those live in `languages/`:

```
languages/dk-theme.pot   template, regenerate with: wp i18n make-pot . languages/dk-theme.pot
languages/en_US.po       English translation
languages/en_US.mo       compiled, this is the file WordPress reads
```

A theme's own language folder uses `{locale}.mo`, not `{textdomain}-{locale}.mo` — the latter only applies under `wp-content/languages/themes/`. After editing the `.po`, recompile with `msgfmt -o languages/en_US.mo languages/en_US.po`.

Strings that reach the front end must be resolved while rendering, not on `init`: the language is only known once the query has been parsed, so anything registered earlier is baked in the default language.

## Local development

Requires Docker.

```bash
docker compose up -d
```

Open `http://localhost:8080`, run the WordPress installer, then activate **DK Theme** under Design → Themes. Set `WP_PORT` in a `.env` file to use a different port.

## Layout

```
style.css          theme header
theme.json         design tokens and editor settings
templates/         block templates
parts/             header, footer
patterns/          page sections
blocks/            custom blocks
assets/            images, fonts
```
